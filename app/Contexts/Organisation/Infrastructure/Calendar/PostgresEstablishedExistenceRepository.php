<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Calendar;

use App\Contexts\Organisation\Application\Calendar\AlreadyRecorded;
use App\Contexts\Organisation\Application\Calendar\CalendarStoreUnavailable;
use App\Contexts\Organisation\Application\Calendar\Ports\EstablishedExistenceRepository;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\ConflictDeclaration;
use App\Contexts\Organisation\Domain\Calendar\EstablishedExistence;
use App\Contexts\Organisation\Domain\Calendar\EstablishmentBasis;
use App\Contexts\Organisation\Domain\Calendar\EvidenceRef;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2, §6 A; I-4, I-5; D-371, D-378): an organisation's established existence in ITS OWN
 * database (`org_calendar_established_existence`), on the connection it is given.
 *
 * - `add` refuses ATOMICALLY with AlreadyRecorded when a record exists (the primary key, D-378) and never overwrites.
 * - `find` rebuilds the record through the domain's own factory (`EstablishedExistence::record`), so its rules re-check
 *   the stored row; a row they reject is `CalendarStoreUnavailable` (fail closed). The date is read as text
 *   (`to_char(…, 'YYYY-MM-DD')`), independent of the session's DateStyle.
 * - Any other database failure → `CalendarStoreUnavailable`.
 */
final class PostgresEstablishedExistenceRepository implements EstablishedExistenceRepository
{
    public function __construct(private readonly Connection $db)
    {
    }

    public function find(TenantId $organisation): ?EstablishedExistence
    {
        try {
            $row = $this->db->selectOne(
                "SELECT to_char(established_on, 'YYYY-MM-DD') AS established_on, basis, supporting_refs::text AS supporting_refs,
                        conflicting_refs::text AS conflicting_refs, recorded_by, recorded_at_us
                   FROM org_calendar_established_existence WHERE organisation_id = ?",
                [$organisation->value()],
            );
        } catch (\Throwable $e) {
            throw new CalendarStoreUnavailable('The established-existence store cannot be read.', 0, $e);
        }
        if ($row === null) {
            return null;
        }

        try {
            [$year, $month, $day] = array_map('intval', explode('-', (string) $row->established_on));
            $refs = static fn (string $json): array => array_map(
                static fn (string $ref): EvidenceRef => EvidenceRef::fromString($ref),
                json_decode($json, true, 4, JSON_THROW_ON_ERROR),
            );
            $conflicting = $refs((string) $row->conflicting_refs);

            return EstablishedExistence::record(
                $organisation,
                CalendarDate::of($year, $month, $day),
                EstablishmentBasis::from((string) $row->basis),
                $refs((string) $row->supporting_refs),
                $conflicting === [] ? ConflictDeclaration::noneKnown() : ConflictDeclaration::known(...$conflicting),
                ActorId::fromString((string) $row->recorded_by),
                Instant::fromEpochMicros((int) $row->recorded_at_us),
            );
        } catch (\Throwable $e) {
            throw new CalendarStoreUnavailable('The stored established existence does not satisfy the calendar rules.', 0, $e);
        }
    }

    public function add(EstablishedExistence $existence): void
    {
        $date = $existence->date();
        $values = static fn (array $refs): string => json_encode(array_map(static fn (EvidenceRef $r): string => $r->value(), $refs), JSON_THROW_ON_ERROR);

        try {
            // In a transaction on purpose: outside one, Laravel treats some refusals (e.g. SQLSTATE 25006, read-only) as
            // a lost connection and silently reconnects and RETRIES the statement on a new session. Inside one it never
            // does, so an operational refusal is reported as CalendarStoreUnavailable (evidence 05, PL-13 P2).
            $this->db->transaction(fn () => $this->db->insert(
                'INSERT INTO org_calendar_established_existence (organisation_id, established_on, basis, supporting_refs, conflicting_refs, recorded_by, recorded_at_us)
                 VALUES (?, ?::date, ?, ?::jsonb, ?::jsonb, ?, ?)',
                [
                    $existence->organisation()->value(),
                    sprintf('%04d-%02d-%02d', $date->year(), $date->month(), $date->day()),
                    $existence->basis()->value,
                    $values($existence->supportingRefs()),
                    $values($existence->conflictDeclaration()->conflictingRefs()),
                    $existence->recordedBy()->value(),
                    $existence->recordedAt()->epochMicros(),
                ],
            ));
        } catch (QueryException $e) {
            if ((string) ($e->errorInfo[0] ?? $e->getCode()) === '23505') {
                throw new AlreadyRecorded('established existence is already recorded for this organisation', 0, $e);
            }
            throw new CalendarStoreUnavailable('The established-existence store cannot be written.', 0, $e);
        } catch (\Throwable $e) {
            throw new CalendarStoreUnavailable('The established-existence store cannot be written.', 0, $e);
        }
    }
}
