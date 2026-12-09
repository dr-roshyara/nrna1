<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreConflict;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreIntegrityFailure;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreUnavailable;
use App\Contexts\Organisation\Application\Import\Ports\PackageFingerprint;
use App\Contexts\Organisation\Application\Import\Ports\StoredSubmission;
use App\Contexts\Organisation\Domain\Import\OutcomeKind;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterPackageRefused;
use App\Contexts\Organisation\Domain\Import\RegisterValidation;
use App\Contexts\Organisation\Domain\Import\RowOutcome;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshotRefused;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;

/**
 * S-5 Step 3.2 (PBDIGIT-433; D-388, D-455, D-459; plan Rev 2.1 §6.1): Organisation's submitted register packages in ITS
 * OWN database (`org_import_packages`, `org_import_package_rows`; see the migration), on the connection it is given.
 *
 * - **save** stores P, its rows and its ONE snapshot in ONE transaction (the database also refuses an incomplete package
 *   at commit). Before writing it recomputes fp(P) and fp(V) and checks the snapshot's binding to P: a value the
 *   content does not give is never stored (integrity failure), nor a value PostgreSQL cannot hold exactly (a NUL
 *   character). The package id already stored → ImportStoreConflict.
 * - **find** rebuilds P and V through the Domain's own constructors, then RECOMPUTES fp(P) and fp(V) and compares them
 *   with the stored ones. Any difference — a row missing, added or moved, a field, outcome, reason, snapshot id,
 *   validation version or stored fingerprint changed, a value the Domain refuses — is an ImportStoreIntegrityFailure:
 *   fail closed, never repaired, never re-validated.
 * - A database that cannot be read or written → ImportStoreUnavailable (never "not found"), the database error kept.
 * - The snapshot id is an identifier only: stored, returned and fingerprinted, never interpreted.
 */
final class PostgresImportStore implements ImportStore
{
    public function __construct(
        private readonly Connection $db,
        private readonly PackageFingerprint $fingerprints,
    ) {
    }

    public function find(TenantId $organisation, string $package): ?StoredSubmission
    {
        try {
            $head = $this->db->selectOne('SELECT * FROM org_import_packages WHERE organisation_id = ? AND package = ?', [$organisation->value(), $package]);
            if ($head === null) {
                return null;
            }
            $rows = $this->db->select('SELECT * FROM org_import_package_rows WHERE organisation_id = ? AND package = ? ORDER BY position', [$organisation->value(), $package]);
        } catch (QueryException|\PDOException $e) {
            throw new ImportStoreUnavailable('The import store cannot be read.', 0, $e);
        }

        return $this->reconstruct($head, $rows);
    }

    public function save(TenantId $organisation, RegisterPackage $package, string $packageFingerprint, ValidationSnapshot $snapshot, string $snapshotFingerprint): void
    {
        $this->assertCoherent($package, $packageFingerprint, $snapshot, $snapshotFingerprint);
        $org = $organisation->value();
        try {
            $this->db->transaction(function () use ($org, $package, $packageFingerprint, $snapshot, $snapshotFingerprint): void {
                $this->db->insert(
                    'INSERT INTO org_import_packages (organisation_id, package, reference_date, package_fingerprint, row_count, snapshot, validation_version, snapshot_fingerprint)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                    [$org, $package->id, $package->referenceDate, $packageFingerprint, count($package->rows()), $snapshot->id, $snapshot->validationVersion, $snapshotFingerprint],
                );
                $outcomes = $snapshot->outcomes();
                foreach ($package->rows() as $position => $row) {
                    $this->db->insert(
                        'INSERT INTO org_import_package_rows (organisation_id, package, position, row_id, member_number, name, start_date, term_end, contact_email, outcome, reason)
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                        [$org, $package->id, $position, $row->row, $row->memberNumber, $row->name, $row->startDate, $row->termEnd, $row->contactEmail,
                            $outcomes[$position]->kind->value, $outcomes[$position]->reason],
                    );
                }
            });
        } catch (QueryException $e) {
            if ((string) ($e->errorInfo[0] ?? $e->getCode()) === '23505') {
                // the constraint is read from the SERVER's first message line, never searched for in the whole message
                // (which also carries the bound values; S-3's S3I-1)
                if (self::violatedConstraint($e) === 'org_import_packages_pk') {
                    throw new ImportStoreConflict('The register package is already stored for this organisation.', 0, $e);
                }
                throw new ImportStoreIntegrityFailure('A unique rule this store does not know refused the write (fail closed).', 0, $e);
            }
            throw new ImportStoreUnavailable('The import store cannot be written.', 0, $e);
        } catch (\PDOException $e) {
            throw new ImportStoreUnavailable('The import store cannot be written.', 0, $e);
        }
    }

    /** Nothing is stored that the content does not give: both fingerprints recomputed, V bound to this P and fp(P). */
    private function assertCoherent(RegisterPackage $package, string $packageFingerprint, ValidationSnapshot $snapshot, string $snapshotFingerprint): void
    {
        if ($snapshot->packageId !== $package->id || $snapshot->packageFingerprint !== $packageFingerprint
            || $this->fingerprints->package($package) !== $packageFingerprint
            || $this->fingerprints->snapshot($snapshot) !== $snapshotFingerprint) {
            throw new ImportStoreIntegrityFailure('The package, its snapshot and their fingerprints do not agree; nothing is stored.');
        }
        // PostgreSQL text cannot hold NUL, and libpq would cut the value at it SILENTLY (step 3.2 GREEN run 1): refuse
        foreach ($package->rows() as $row) {
            foreach ([$row->row, $row->memberNumber, $row->name, $row->startDate, $row->termEnd, $row->contactEmail] as $value) {
                if ($value !== null && str_contains($value, "\0")) {
                    throw new ImportStoreIntegrityFailure('A row value contains a NUL character and cannot be stored faithfully; nothing is stored.');
                }
            }
        }
    }

    /** @param list<object> $rows */
    private function reconstruct(object $head, array $rows): StoredSubmission
    {
        if (count($rows) !== (int) $head->row_count) {
            throw new ImportStoreIntegrityFailure('A stored register package does not have its row count (fail closed).');
        }
        foreach ($rows as $i => $row) {
            if ((int) $row->position !== $i) {
                throw new ImportStoreIntegrityFailure('A stored register package has a gap in its row order (fail closed).');
            }
        }
        if ($head->validation_version !== RegisterValidation::VERSION) {
            throw new ImportStoreIntegrityFailure("A stored snapshot has validation version '{$head->validation_version}', which this code does not read (fail closed).");
        }
        try {
            $package = RegisterPackage::submit((string) $head->package, (string) $head->reference_date, ...array_map(
                static fn (object $r): PackageRow => new PackageRow($r->row_id, $r->member_number, $r->name, $r->start_date, $r->term_end, $r->contact_email),
                $rows,
            ));
            $outcomes = array_map(static function (object $r): RowOutcome {
                $kind = OutcomeKind::tryFrom((string) $r->outcome)
                    ?? throw new ImportStoreIntegrityFailure('A stored outcome is not a known outcome (fail closed).');

                return RowOutcome::of((string) $r->row_id, $kind, $r->reason);
            }, $rows);
            $snapshot = ValidationSnapshot::of((string) $head->snapshot, $package, (string) $head->package_fingerprint, $outcomes);
        } catch (RegisterPackageRefused|ValidationSnapshotRefused $e) {
            throw new ImportStoreIntegrityFailure('A stored register package or snapshot does not read under the Domain rules (fail closed).', 0, $e);
        }
        if ($this->fingerprints->package($package) !== $head->package_fingerprint) {
            throw new ImportStoreIntegrityFailure('A stored register package does not reproduce its fingerprint fp(P) (fail closed).');
        }
        if ($this->fingerprints->snapshot($snapshot) !== $head->snapshot_fingerprint) {
            throw new ImportStoreIntegrityFailure('A stored validation snapshot does not reproduce its fingerprint fp(V) (fail closed).');
        }

        return new StoredSubmission($package, (string) $head->package_fingerprint, $snapshot, (string) $head->snapshot_fingerprint);
    }

    /** The constraint named in the server's own first line ('ERROR:  duplicate key value violates unique constraint "…"'), or null. */
    private static function violatedConstraint(QueryException $e): ?string
    {
        $first = strtok((string) ($e->errorInfo[2] ?? ''), "\n");

        return is_string($first) && preg_match('/^ERROR:\s+duplicate key value violates unique constraint "([a-z0-9_]+)"$/', $first, $m) === 1 ? $m[1] : null;
    }
}
