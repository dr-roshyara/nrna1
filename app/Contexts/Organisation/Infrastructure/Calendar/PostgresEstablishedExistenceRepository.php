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
 *   the stored row; a row they reject — or whose stored values have the wrong type (e.g. references `[1, null]`) — is
 *   `CalendarStoreUnavailable` (fail closed). The date is read as text (`to_char(…, 'YYYY-MM-DD')`), independent of
 *   the session's DateStyle.
 * - Error classes (review P2-6): a database failure (QueryException, PDOException) → `CalendarStoreUnavailable`; a
 *   stored row the rules or types reject → `CalendarStoreUnavailable`; anything else is a programming error and
 *   propagates (never disguised as an outage).
 * - `add` runs in a transaction: outside one, Laravel silently reconnects and retries some refused statements on a new
 *   session (evidence 05).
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
        } catch (QueryException|\PDOException $e) {
            throw new CalendarStoreUnavailable('The established-existence store cannot be read.', 0, $e);
        }
        if ($row === null) {
            return null;
        }

        try {
            [$year, $month, $day] = array_map('intval', explode('-', (string) $row->established_on));
            $refs = static function (string $json): array {
                $values = json_decode($json, true, 4, JSON_THROW_ON_ERROR);
                if (!is_array($values) || !array_is_list($values)) {
                    throw new \UnexpectedValueException('stored references are not a list');
                }

                return array_map(static function (mixed $ref): EvidenceRef {
                    if (!is_string($ref)) {
                        throw new \UnexpectedValueException('a stored reference is not text');
                    }

                    return EvidenceRef::fromString($ref);
                }, $values);
            };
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
        } catch (\UnexpectedValueException|\JsonException|\ValueError|\DomainException|\InvalidArgumentException $e) {
            // ValueError: an unknown basis; DomainException: the calendar's value rules and ActorId's refusal
            throw new CalendarStoreUnavailable('The stored established existence does not satisfy the calendar rules.', 0, $e);
        }
    }

    public function add(EstablishedExistence $existence): void
    {
        $date = $existence->date();
        $values = static fn (array $refs): string => json_encode(array_map(static fn (EvidenceRef $r): string => $r->value(), $refs), JSON_THROW_ON_ERROR);

        try {
            // In a transaction on purpose (evidence 05): no silent reconnect-and-retry on a new session.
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
        } catch (\PDOException $e) {
            throw new CalendarStoreUnavailable('The established-existence store cannot be written.', 0, $e);
        }
    }
}
