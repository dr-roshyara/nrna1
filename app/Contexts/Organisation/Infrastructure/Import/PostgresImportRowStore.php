<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportRowStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreIntegrityFailure;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreUnavailable;
use App\Contexts\Organisation\Application\Import\Ports\RowResultRecord;
use App\Contexts\Organisation\Application\Import\Ports\StoredRowIntent;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\IsoDate;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Organisation\Domain\Import\RowResult;
use App\Contexts\Organisation\Domain\Import\RowWaitingReason;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;

/**
 * S-5 Step 5, slice 5.1 (PBDIGIT-433; plan Rev 1.4.1 §D; D-491): the write-ahead intents and row results in the
 * organisation's OWN database (migration 2026_12_04_500600). Writes are called only inside ImportLock::protect, so they
 * run in the protected transaction on the lock-holding backend; the store opens no transaction of its own.
 * - `freeze`: `INSERT … ON CONFLICT … WHERE released_at IS NULL DO NOTHING`, then a re-read: the first writer wins.
 * - `releaseWithResult`: compare-and-set on `released_at IS NULL`, then the result, in the caller's ONE transaction; it
 *   refuses to run outside a transaction, where the two writes could not be atomic.
 * - `seq` = the row's highest + 1, in the same statement as the insert (the (O, P) lock serialises writers; the primary
 *   key fails closed if that premise is ever broken).
 * - Precedent `PostgresImportRunStore`: database failures → ImportStoreUnavailable (the database error kept); a unique
 *   rule it does not expect, or a stored row it cannot read → ImportStoreIntegrityFailure (fail closed).
 */
final class PostgresImportRowStore implements ImportRowStore
{
    private const INTENT_COLUMNS = 'intent_id, row_id, run_id, released_at, person_ref, member_id_if_new, fact_id, effective_at,
        initial_term_until, recording_date, resolution_ref, part_ref, cited_package, package_fingerprint, snapshot,
        snapshot_fingerprint, reference_date, importer, idempotency_key, recorder_fingerprint';

    public function __construct(private readonly Connection $db)
    {
    }

    public function keptIntent(TenantId $organisation, string $package, string $row): ?StoredRowIntent
    {
        $found = $this->read(fn (): ?object => $this->db->selectOne(
            'SELECT ' . self::INTENT_COLUMNS . ' FROM org_import_row_intents
              WHERE organisation_id = ? AND package = ? AND row_id = ? AND released_at IS NULL',
            [$organisation->value(), $package, $row],
            useReadPdo: false,
        ));

        return $found === null ? null : self::intent($found);
    }

    public function freeze(TenantId $organisation, string $package, string $row, string $run, RowIntent $intent): StoredRowIntent
    {
        $this->write(fn (): bool => $this->db->insert(
            'INSERT INTO org_import_row_intents (organisation_id, package, row_id, run_id, person_ref, member_id_if_new, fact_id,
                effective_at, initial_term_until, recording_date, initial_term_unlimited, resolution_ref, part_ref, cited_package,
                package_fingerprint, snapshot, snapshot_fingerprint, reference_date, importer, idempotency_key, recorder_fingerprint)
             VALUES (?, ?, ?, ?::uuid, ?, ?, ?, ?::date, ?::date, ?::date, false, ?, ?, ?, ?, ?, ?, ?::date, ?, ?, ?)
             ON CONFLICT (organisation_id, package, row_id) WHERE released_at IS NULL DO NOTHING',
            [$organisation->value(), $package, $row, $run, $intent->personRef, $intent->memberIdIfNew, $intent->factId,
                self::iso($intent->effectiveAt), $intent->initialTermUntil === null ? null : self::iso($intent->initialTermUntil),
                self::iso($intent->recordingDate), $intent->resolutionRef, $intent->partRef, $intent->package,
                $intent->packageFingerprint, $intent->snapshot, $intent->snapshotFingerprint, $intent->referenceDate,
                $intent->importer, $intent->idempotencyKey, $intent->recorderFingerprint],
        ));

        return $this->keptIntent($organisation, $package, $row)
            ?? throw new ImportStoreIntegrityFailure('A frozen intent cannot be read back (fail closed).');
    }

    public function releaseWithResult(TenantId $organisation, string $package, string $row, string $run, string $intentId,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry): bool
    {
        if ($this->db->transactionLevel() === 0) {
            throw new \LogicException('A release and its result are written in ONE protected transaction; none is open.');
        }
        $released = $this->write(fn (): int => $this->db->update(
            'UPDATE org_import_row_intents SET released_at = clock_timestamp()
              WHERE organisation_id = ? AND package = ? AND row_id = ? AND intent_id = ?::uuid AND released_at IS NULL',
            [$organisation->value(), $package, $row, $intentId],
        ));
        if ($released !== 1) {
            return false;
        }
        $this->appendResult($organisation, $package, $row, $run, $result, $reason, $entry, $intentId);

        return true;
    }

    public function appendResult(TenantId $organisation, string $package, string $row, string $run,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry, ?string $intentId): int
    {
        return $this->write(fn (): int => (int) $this->db->selectOne(
            'INSERT INTO org_import_row_results (organisation_id, package, row_id, seq, run_id, kind, result, reason, entry, intent_id)
             SELECT ?, ?, ?, coalesce(max(r.seq), 0) + 1, ?::uuid, ?, ?, ?, ?, ?::uuid
               FROM org_import_row_results r WHERE r.organisation_id = ? AND r.package = ? AND r.row_id = ?
             RETURNING seq',
            [$organisation->value(), $package, $row, $run, $result instanceof RowResult ? 'final' : 'waiting', $result->value,
                $reason, $entry, $intentId, $organisation->value(), $package, $row],
            useReadPdo: false,
        )->seq);
    }

    public function latestResults(TenantId $organisation, string $package): array
    {
        $rows = $this->read(fn (): array => $this->db->select(
            'SELECT DISTINCT ON (row_id COLLATE "C") row_id, seq, run_id, kind, result, reason, entry, intent_id FROM org_import_row_results
              WHERE organisation_id = ? AND package = ? ORDER BY row_id COLLATE "C", seq DESC',
            [$organisation->value(), $package],
            useReadPdo: false,
        ));
        $ids = array_values(array_unique(array_filter(array_map(static fn (object $r) => $r->intent_id, $rows))));
        $intents = [];
        if ($ids !== []) {
            foreach ($this->read(fn (): array => $this->db->select(
                'SELECT ' . self::INTENT_COLUMNS . ' FROM org_import_row_intents
                  WHERE organisation_id = ? AND package = ? AND intent_id = ANY (?::uuid[])',
                [$organisation->value(), $package, '{' . implode(',', $ids) . '}'],
                useReadPdo: false,
            )) as $i) {
                $intents[(string) $i->intent_id] = self::intent($i);
            }
        }

        return array_map(static function (object $r) use ($intents): RowResultRecord {
            $value = (string) $r->result;
            $result = match ((string) $r->kind) {
                'final' => RowResult::tryFrom($value),
                'waiting' => RowWaitingReason::tryFrom($value),
                default => null,
            } ?? throw new ImportStoreIntegrityFailure('A stored row result is not a known result (fail closed).');
            $intent = null;
            if ($r->intent_id !== null) {
                $intent = $intents[(string) $r->intent_id]
                    ?? throw new ImportStoreIntegrityFailure('A row result cites an intent that cannot be read (fail closed).');
            }

            return new RowResultRecord((string) $r->row_id, (int) $r->seq, (string) $r->run_id, $result,
                $r->reason === null ? null : (string) $r->reason, $r->entry === null ? null : (string) $r->entry, $intent);
        }, $rows);
    }

    public function keptIntents(TenantId $organisation, string $package): array
    {
        return array_map(self::intent(...), $this->read(fn (): array => $this->db->select(
            'SELECT ' . self::INTENT_COLUMNS . ' FROM org_import_row_intents
              WHERE organisation_id = ? AND package = ? AND released_at IS NULL ORDER BY row_id COLLATE "C"',
            [$organisation->value(), $package],
            useReadPdo: false,
        )));
    }

    private static function intent(object $r): StoredRowIntent
    {
        try {
            $intent = RowIntent::of((string) $r->person_ref, (string) $r->member_id_if_new, (string) $r->fact_id,
                self::date($r->effective_at), $r->initial_term_until === null ? null : self::date($r->initial_term_until),
                self::date($r->recording_date), (string) $r->resolution_ref, (string) $r->part_ref, (string) $r->cited_package,
                (string) $r->package_fingerprint, (string) $r->snapshot, (string) $r->snapshot_fingerprint,
                (string) $r->reference_date, (string) $r->importer, (string) $r->idempotency_key, (string) $r->recorder_fingerprint);
        } catch (\InvalidArgumentException $e) {
            throw new ImportStoreIntegrityFailure('A stored intent cannot be read as an intent (fail closed).', 0, $e);
        }

        return new StoredRowIntent((string) $r->intent_id, (string) $r->row_id, (string) $r->run_id, $intent, $r->released_at !== null);
    }

    private static function date(mixed $value): CalendarDate
    {
        return IsoDate::parse(is_string($value) ? $value : null)
            ?? throw new ImportStoreIntegrityFailure('A stored intent date is not an ISO calendar day; fail closed.');
    }

    private static function iso(CalendarDate $date): string
    {
        return sprintf('%04d-%02d-%02d', $date->year(), $date->month(), $date->day());
    }

    /**
     * @template T
     * @param \Closure(): T $read
     * @return T
     */
    private function read(\Closure $read): mixed
    {
        try {
            return $read();
        } catch (QueryException|\PDOException $e) {
            throw new ImportStoreUnavailable('The import rows cannot be read.', 0, $e);
        }
    }

    /**
     * @template T
     * @param \Closure(): T $write
     * @return T
     */
    private function write(\Closure $write): mixed
    {
        try {
            return $write();
        } catch (QueryException $e) {
            if ((string) ($e->errorInfo[0] ?? $e->getCode()) === '23505') {
                throw new ImportStoreIntegrityFailure('An import-row rule this store does not expect refused the write (fail closed).', 0, $e);
            }
            throw new ImportStoreUnavailable('The import rows cannot be written.', 0, $e);
        } catch (\PDOException $e) {
            throw new ImportStoreUnavailable('The import rows cannot be written.', 0, $e);
        }
    }
}
