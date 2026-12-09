<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportRunRecord;
use App\Contexts\Organisation\Application\Import\Ports\ImportRunStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreIntegrityFailure;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreUnavailable;
use App\Contexts\Organisation\Application\Import\Ports\RunInputs;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;

/**
 * S-5 Step 3.3 (PBDIGIT-433; D-460; plan Rev 2.1 §6.2): the run history in the organisation's OWN database
 * (`org_import_runs`; migration 2026_11_30_500400). Called only inside ImportLock::protect, so it runs in the protected
 * transaction on the lock-holding backend; it opens no transaction of its own.
 * - Transitions are compare-and-set (`… WHERE state = 'running'`): a run that lost its lock can never overwrite
 *   `interrupted`. The database also refuses any other transition, a second `running` run of a package, and any delete.
 * - Database failures → ImportStoreUnavailable with the database error kept (the classifier reads its SQLSTATE, F4); a
 *   stored row this code cannot read, or a unique rule it does not expect → ImportStoreIntegrityFailure (fail closed).
 */
final class PostgresImportRunStore implements ImportRunStore
{
    public function __construct(private readonly Connection $db)
    {
    }

    public function interruptStale(TenantId $organisation, string $package): int
    {
        return $this->write(fn (): int => $this->db->update(
            "UPDATE org_import_runs SET state = 'interrupted', ended_at = clock_timestamp()
              WHERE organisation_id = ? AND package = ? AND state = 'running'",
            [$organisation->value(), $package],
        ));
    }

    /**
     * Slice 4.3 (D-479; migration 500500): the run names its importer and cited part; the database's trigger requires
     * all three and its CHECK applies the run-input rule. S5S3F-6: the `INSERT … RETURNING` is read on the WRITE
     * connection (`useReadPdo: false`); inside `protect` Laravel already used it, so this changes no behaviour.
     */
    public function open(TenantId $organisation, string $package, RunState $state, ?string $reason, RunInputs $inputs): string
    {
        return $this->write(fn (): string => (string) $this->db->selectOne(
            "INSERT INTO org_import_runs (organisation_id, package, state, reason, ended_at, importer, resolution_ref, part_ref)
             VALUES (?, ?, ?, ?, CASE WHEN ? = 'running' THEN NULL ELSE clock_timestamp() END, ?, ?, ?) RETURNING run_id",
            [$organisation->value(), $package, $state->value, $reason, $state->value,
                $inputs->importer->value(), $inputs->resolutionRef, $inputs->partRef],
            useReadPdo: false,
        )->run_id);
    }

    public function end(TenantId $organisation, string $package, string $run, RunState $to, ?string $reason): bool
    {
        return $this->write(fn (): bool => $this->db->update(
            "UPDATE org_import_runs SET state = ?, reason = ?, ended_at = clock_timestamp()
              WHERE organisation_id = ? AND package = ? AND run_id = ?::uuid AND state = 'running'",
            [$to->value, $reason, $organisation->value(), $package, $run],
        ) === 1);
    }

    public function runs(TenantId $organisation, string $package): array
    {
        try {
            $rows = $this->db->select('SELECT run_id, package, state, reason FROM org_import_runs WHERE organisation_id = ? AND package = ? ORDER BY started_at, run_id',
                [$organisation->value(), $package]);
        } catch (QueryException|\PDOException $e) {
            throw new ImportStoreUnavailable('The import run history cannot be read.', 0, $e);
        }

        return array_map(static function (object $r): ImportRunRecord {
            $state = RunState::tryFrom((string) $r->state) ?? throw new ImportStoreIntegrityFailure('A stored run state is not a known state (fail closed).');

            return new ImportRunRecord((string) $r->run_id, (string) $r->package, $state, $r->reason === null ? null : (string) $r->reason);
        }, $rows);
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
                throw new ImportStoreIntegrityFailure('A run rule this store does not expect refused the write (fail closed).', 0, $e);
            }
            throw new ImportStoreUnavailable('The import run history cannot be written.', 0, $e);
        } catch (\PDOException $e) {
            throw new ImportStoreUnavailable('The import run history cannot be written.', 0, $e);
        }
    }
}
