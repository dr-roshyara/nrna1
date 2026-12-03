<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreConflict;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreIntegrityFailure;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreUnavailable;
use App\Contexts\Organisation\Application\Import\Ports\StoredSubmission;
use App\Contexts\Organisation\Domain\Import\OutcomeKind;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RowOutcome;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Organisation\Infrastructure\Import\JcsPackageFingerprint;
use App\Contexts\Organisation\Infrastructure\Import\PostgresImportStore;
use App\Contexts\Organisation\Infrastructure\Import\RoutedImportStore;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * S-5 Step 3.2 (PBDIGIT-433; D-388, D-455, D-459; plan Rev 2.1 §6.1): Organisation's import store in the organisation's
 * OWN database. Proves, on real PostgreSQL:
 * - P, its rows and its ONE snapshot are stored ATOMICALLY and read back exactly (golden fp(P) and fp(V); row order);
 * - the stored rows are IMMUTABLE and APPEND-ONLY at database level (UPDATE, DELETE, TRUNCATE refused; no row added to
 *   or missing from a stored package — checked at commit);
 * - reading RECOMPUTES both fingerprints from the stored content and FAILS CLOSED on any difference (tamper below the
 *   triggers, as only a superuser of this throwaway cluster can);
 * - isolation by organisation (own database, organisation_identity FK, routed connection asked on every call);
 * - the snapshot id is an identifier only: stored and returned, never interpreted, never replaced.
 */
final class PostgresImportStoreTest extends ImportPostgresTestCase
{
    private function store(string $organisation): PostgresImportStore
    {
        return new PostgresImportStore($this->db($organisation), new JcsPackageFingerprint());
    }

    private function saveGolden(string $organisation, ?ImportStore $store = null): void
    {
        $package = self::goldenPackage();
        ($store ?? $this->store($organisation))->save(self::org($organisation), $package, self::GOLDEN_FP_P, self::goldenSnapshot($package), self::GOLDEN_FP_V);
    }

    private function rowsIn(Connection $db, string $table): int
    {
        return (int) $db->selectOne("SELECT count(*) AS n FROM {$table}")->n;
    }

    // ---- schema -----------------------------------------------------------------------------------------------------

    public function test_the_migration_creates_both_tables_with_their_named_rules_and_append_only_triggers(): void
    {
        $db = $this->db(self::A);
        $constraints = array_map(static fn ($r) => $r->conname, $db->select(
            "SELECT conname FROM pg_constraint WHERE conrelid IN ('org_import_packages'::regclass, 'org_import_package_rows'::regclass) ORDER BY conname"));
        foreach ([
            'org_import_packages_pk', 'org_import_packages_organisation_fk', 'org_import_packages_package_shape',
            'org_import_packages_snapshot_shape', 'org_import_packages_fingerprint_shape', 'org_import_packages_reference_date_shape',
            'org_import_packages_version_shape', 'org_import_packages_row_count',
            'org_import_package_rows_pk', 'org_import_package_rows_row_unique', 'org_import_package_rows_package_fk',
            'org_import_package_rows_outcome', 'org_import_package_rows_position',
        ] as $name) {
            self::assertContains($name, $constraints);
        }
        $triggers = array_map(static fn ($r) => $r->tgname, $db->select(
            "SELECT tgname FROM pg_trigger WHERE NOT tgisinternal AND tgrelid IN ('org_import_packages'::regclass, 'org_import_package_rows'::regclass) ORDER BY tgname"));
        self::assertSame([
            'org_import_package_rows_complete', 'org_import_package_rows_kept', 'org_import_package_rows_no_truncate',
            'org_import_packages_complete', 'org_import_packages_kept', 'org_import_packages_no_truncate',
        ], $triggers);
    }

    // ---- round trip ------------------------------------------------------------------------------------------------

    public function test_the_routed_store_saves_and_reads_back_the_golden_package_snapshot_and_both_fingerprints(): void
    {
        $this->route(self::A);
        $store = app(ImportStore::class);
        self::assertInstanceOf(RoutedImportStore::class, $store);
        $this->saveGolden(self::A, $store);

        $stored = $store->find(self::org(self::A), 'synthetic-pilot-2026-11');
        self::assertInstanceOf(StoredSubmission::class, $stored);
        self::assertSame(self::GOLDEN_FP_P, $stored->packageFingerprint);
        self::assertSame(self::GOLDEN_FP_V, $stored->snapshotFingerprint);
        self::assertSame(self::GOLDEN_FP_P, (new JcsPackageFingerprint())->package($stored->package));
        self::assertSame(self::GOLDEN_FP_V, (new JcsPackageFingerprint())->snapshot($stored->snapshot));
        self::assertEquals(self::goldenPackage(), $stored->package);
        self::assertEquals(self::goldenSnapshot(self::goldenPackage()), $stored->snapshot);
        self::assertSame('snap-001', $stored->snapshot->id);
        self::assertSame('organisation-import/v1', $stored->snapshot->validationVersion);
        self::assertSame(1, $this->rowsIn($this->db(self::A), 'org_import_packages'));
        self::assertSame(2, $this->rowsIn($this->db(self::A), 'org_import_package_rows'));
    }

    public function test_an_unknown_package_is_null(): void
    {
        self::assertNull($this->store(self::A)->find(self::org(self::A), 'never-submitted'));
    }

    public function test_rows_come_back_in_submitted_order_not_sorted(): void
    {
        $package = RegisterPackage::submit('order-1', '2026-11-01',
            new PackageRow('r-c', null, 'Cee Example', '2020-01-01', null, null),
            new PackageRow('r-a', null, 'Aa Example', '2020-01-01', null, null),
            new PackageRow('r-b', null, 'Bee Example', '2020-01-01', null, null),
        );
        $fp = new JcsPackageFingerprint();
        $snapshot = ValidationSnapshot::of('snap-order', $package, $fp->package($package), [
            RowOutcome::of('r-c', OutcomeKind::Held, 'member-number-missing'),
            RowOutcome::of('r-a', OutcomeKind::Held, 'member-number-missing'),
            RowOutcome::of('r-b', OutcomeKind::Held, 'member-number-missing'),
        ]);
        $this->store(self::A)->save(self::org(self::A), $package, $fp->package($package), $snapshot, $fp->snapshot($snapshot));

        $stored = $this->store(self::A)->find(self::org(self::A), 'order-1');
        self::assertSame(['r-c', 'r-a', 'r-b'], array_map(static fn (PackageRow $r) => $r->row, $stored->package->rows()));
        self::assertSame(['r-c', 'r-a', 'r-b'], array_map(static fn (RowOutcome $o) => $o->row, $stored->snapshot->outcomes()));
    }

    // ---- one package id, one snapshot, never replaced ---------------------------------------------------------------

    public function test_a_second_save_of_the_same_package_id_is_a_conflict_and_the_first_stays_unchanged(): void
    {
        $this->saveGolden(self::A);
        $other = RegisterPackage::submit('synthetic-pilot-2026-11', '2026-11-02', new PackageRow('r-009', null, null, '2020-01-01', null, null));
        $fp = new JcsPackageFingerprint();
        $snapshot = ValidationSnapshot::of('snap-002', $other, $fp->package($other), [RowOutcome::of('r-009', OutcomeKind::Held, 'member-number-missing')]);

        try {
            $this->store(self::A)->save(self::org(self::A), $other, $fp->package($other), $snapshot, $fp->snapshot($snapshot));
            self::fail('a second package with the same id was stored');
        } catch (ImportStoreConflict) {
        }
        $stored = $this->store(self::A)->find(self::org(self::A), 'synthetic-pilot-2026-11');
        self::assertSame(self::GOLDEN_FP_P, $stored->packageFingerprint);
        self::assertSame('snap-001', $stored->snapshot->id);
        self::assertSame(2, $this->rowsIn($this->db(self::A), 'org_import_package_rows'));
    }

    /** @return iterable<string, array{string, string, string}> */
    public static function incoherentSaves(): iterable
    {
        $zero = 'sha256:' . str_repeat('0', 64);
        yield 'a supplied fp(P) that the content does not give' => [$zero, self::GOLDEN_FP_P, self::GOLDEN_FP_V];
        yield 'a supplied fp(V) that the snapshot does not give' => [self::GOLDEN_FP_P, self::GOLDEN_FP_P, $zero];
        yield 'a snapshot bound to another fp(P)' => [self::GOLDEN_FP_P, $zero, self::GOLDEN_FP_V];
    }

    #[DataProvider('incoherentSaves')]
    public function test_the_store_never_stores_a_fingerprint_or_binding_that_the_content_does_not_give(string $fpP, string $snapshotBoundTo, string $fpV): void
    {
        $package = self::goldenPackage();
        try {
            $this->store(self::A)->save(self::org(self::A), $package, $fpP, self::goldenSnapshot($package, $snapshotBoundTo), $fpV);
            self::fail('an incoherent submission was stored');
        } catch (ImportStoreIntegrityFailure) {
        }
        self::assertSame(0, $this->rowsIn($this->db(self::A), 'org_import_packages'));
    }

    public function test_the_store_never_stores_a_snapshot_of_another_package(): void
    {
        $other = self::goldenPackage('another-package');
        $fp = new JcsPackageFingerprint();
        $snapshotOfOther = self::goldenSnapshot($other, $fp->package($other));
        try {
            $this->store(self::A)->save(self::org(self::A), self::goldenPackage(), self::GOLDEN_FP_P, $snapshotOfOther, $fp->snapshot($snapshotOfOther));
            self::fail('a snapshot of another package was stored');
        } catch (ImportStoreIntegrityFailure) {
        }
        self::assertSame(0, $this->rowsIn($this->db(self::A), 'org_import_packages'));
    }

    // ---- isolation --------------------------------------------------------------------------------------------------

    public function test_each_organisation_sees_only_its_own_packages_and_may_reuse_a_package_id(): void
    {
        $this->route(self::A);
        $this->saveGolden(self::A, app(ImportStore::class));

        $this->route(self::B);
        $storeB = app(ImportStore::class);
        self::assertNull($storeB->find(self::org(self::B), 'synthetic-pilot-2026-11'));
        $mine = RegisterPackage::submit('synthetic-pilot-2026-11', '2026-10-01', new PackageRow('r-b1', null, null, '2020-01-01', null, null));
        $fp = new JcsPackageFingerprint();
        $snapshot = ValidationSnapshot::of('snap-001', $mine, $fp->package($mine), [RowOutcome::of('r-b1', OutcomeKind::Held, 'member-number-missing')]);
        $storeB->save(self::org(self::B), $mine, $fp->package($mine), $snapshot, $fp->snapshot($snapshot));

        self::assertSame($fp->package($mine), $storeB->find(self::org(self::B), 'synthetic-pilot-2026-11')->packageFingerprint);
        $this->route(self::A);
        self::assertSame(self::GOLDEN_FP_P, app(ImportStore::class)->find(self::org(self::A), 'synthetic-pilot-2026-11')->packageFingerprint);
        self::assertSame(1, $this->rowsIn($this->db(self::A), 'org_import_packages'));
        self::assertSame(1, $this->rowsIn($this->db(self::B), 'org_import_packages'));
    }

    public function test_the_routed_store_refuses_any_organisation_but_the_routed_one_and_any_call_outside_routing(): void
    {
        $this->route(self::A);
        $store = app(ImportStore::class);
        foreach ([
            fn () => $store->find(self::org(self::B), 'synthetic-pilot-2026-11'),
            fn () => $this->saveGolden(self::B, $store),
        ] as $call) {
            try {
                $call();
                self::fail('another organisation was served');
            } catch (NotTheRoutedOrganisation) {
            }
        }
        $this->app->forgetInstance(\App\Contexts\Platform\Infrastructure\OrganisationContext::class);
        $this->app->forgetScopedInstances();
        try {
            app(ImportStore::class)->find(self::org(self::A), 'synthetic-pilot-2026-11');
            self::fail('a call outside routing was served');
        } catch (NotTheRoutedOrganisation) {
        }
        self::assertSame(0, $this->rowsIn($this->db(self::B), 'org_import_packages'));
    }

    public function test_rows_of_another_organisation_cannot_exist_in_this_database(): void
    {
        $this->assertRefusedByDatabase($this->db(self::A),
            "INSERT INTO org_import_packages (organisation_id, package, reference_date, package_fingerprint, row_count, snapshot, validation_version, snapshot_fingerprint)
             VALUES (?, 'p', '2026-11-01', ?, 1, 's', 'organisation-import/v1', ?)",
            [self::B, self::GOLDEN_FP_P, self::GOLDEN_FP_V], '23503', 'org_import_packages_organisation_fk');
    }

    // ---- immutable, append-only, complete ---------------------------------------------------------------------------

    /** @return iterable<string, array{string}> */
    public static function forbiddenChanges(): iterable
    {
        yield 'update package' => ["UPDATE org_import_packages SET reference_date = '2026-11-02'"];
        yield 'update package fingerprint' => ["UPDATE org_import_packages SET package_fingerprint = 'sha256:" . str_repeat('0', 64) . "'"];
        yield 'update snapshot id' => ["UPDATE org_import_packages SET snapshot = 'snap-999'"];
        yield 'delete package' => ['DELETE FROM org_import_packages'];
        yield 'truncate package' => ['TRUNCATE org_import_packages CASCADE'];
        yield 'update row field' => ["UPDATE org_import_package_rows SET name = 'Eve Example' WHERE row_id = 'r-001'"];
        yield 'update row outcome' => ["UPDATE org_import_package_rows SET outcome = 'importable', reason = NULL WHERE row_id = 'r-002'"];
        yield 'delete row' => ["DELETE FROM org_import_package_rows WHERE row_id = 'r-002'"];
        // CASCADE since 500600 (S-5 slice 5.1, D-491 + the Principal's §H extension): the row intents and results reference
        // the rows, so a plain TRUNCATE meets the FK guard (0A000) before this trigger (pinned in PostgresImportRowStoreTest)
        yield 'truncate rows' => ['TRUNCATE org_import_package_rows CASCADE'];
    }

    #[DataProvider('forbiddenChanges')]
    public function test_a_stored_package_and_its_rows_are_never_changed_or_removed(string $sql): void
    {
        $this->saveGolden(self::A);
        $this->assertRefusedByDatabase($this->db(self::A), $sql, [], 'P0001', 'recorded once');
        self::assertSame(self::GOLDEN_FP_V, $this->store(self::A)->find(self::org(self::A), 'synthetic-pilot-2026-11')->snapshotFingerprint);
    }

    public function test_no_row_can_be_added_to_a_stored_package(): void
    {
        $this->saveGolden(self::A);
        $this->assertRefusedByDatabase($this->db(self::A),
            "INSERT INTO org_import_package_rows (organisation_id, package, position, row_id, start_date, outcome) VALUES (?, 'synthetic-pilot-2026-11', 2, 'r-003', '2020-01-01', 'held')",
            [self::A], 'P0001', 'incomplete');
        self::assertSame(2, $this->rowsIn($this->db(self::A), 'org_import_package_rows'));
    }

    public function test_a_package_without_its_rows_cannot_be_committed(): void
    {
        $this->assertRefusedByDatabase($this->db(self::A),
            "INSERT INTO org_import_packages (organisation_id, package, reference_date, package_fingerprint, row_count, snapshot, validation_version, snapshot_fingerprint)
             VALUES (?, 'p', '2026-11-01', ?, 1, 's', 'organisation-import/v1', ?)",
            [self::A, self::GOLDEN_FP_P, self::GOLDEN_FP_V], 'P0001', 'incomplete');
        self::assertSame(0, $this->rowsIn($this->db(self::A), 'org_import_packages'));
    }

    public function test_save_is_atomic_a_failure_on_a_later_row_leaves_nothing_stored(): void
    {
        $db = $this->db(self::A);
        // a planted database fault on the SECOND row (test cluster only)
        $db->statement("CREATE FUNCTION test_fail_second_row() RETURNS trigger LANGUAGE plpgsql AS \$\$ BEGIN
            IF NEW.position = 1 THEN RAISE EXCEPTION 'planted fault on the second row'; END IF; RETURN NEW; END \$\$");
        $db->statement('CREATE TRIGGER test_fail_second_row BEFORE INSERT ON org_import_package_rows FOR EACH ROW EXECUTE FUNCTION test_fail_second_row()');

        try {
            $this->saveGolden(self::A);
            self::fail('the planted fault did not stop the save');
        } catch (ImportStoreUnavailable $e) {
            self::assertStringContainsString('planted fault', $e->getPrevious()?->getMessage() ?? '');
        }
        self::assertSame(0, $this->rowsIn($db, 'org_import_packages'));
        self::assertSame(0, $this->rowsIn($db, 'org_import_package_rows'));
        self::assertNull($this->store(self::A)->find(self::org(self::A), 'synthetic-pilot-2026-11'));
    }

    public function test_a_value_the_database_cannot_hold_fails_the_save_and_stores_nothing(): void
    {
        // A NUL character is valid UTF-8 (the Domain accepts it), but PostgreSQL text cannot hold it. Observed in this
        // step's first GREEN run: the save of "Ada\0Example" SUCCEEDED (libpq passes text parameters NUL-terminated, so
        // the value is cut at the NUL). The store refuses it before writing — fail closed, not retryable, disclosed.
        $package = RegisterPackage::submit('nul-1', '2026-11-01', new PackageRow('r-001', null, "Ada\0Example", '2020-01-01', null, null));
        $fp = new JcsPackageFingerprint();
        $snapshot = ValidationSnapshot::of('snap-nul', $package, $fp->package($package), [RowOutcome::of('r-001', OutcomeKind::Held, 'member-number-missing')]);
        try {
            $this->store(self::A)->save(self::org(self::A), $package, $fp->package($package), $snapshot, $fp->snapshot($snapshot));
            self::fail('a NUL character was stored');
        } catch (ImportStoreIntegrityFailure $e) {
            self::assertStringContainsString('cannot be stored faithfully', $e->getMessage());
        }
        self::assertSame(0, $this->rowsIn($this->db(self::A), 'org_import_packages'));
        self::assertSame(0, $this->rowsIn($this->db(self::A), 'org_import_package_rows'));
    }

    // ---- reconstruction recomputes both fingerprints and fails closed -----------------------------------------------

    /** @return iterable<string, array{string}> */
    public static function tampering(): iterable
    {
        yield 'a row field' => ["UPDATE org_import_package_rows SET name = 'Eve Example' WHERE row_id = 'r-001'"];
        yield 'a contact' => ["UPDATE org_import_package_rows SET contact_email = 'eve@synthetic-pilot.test' WHERE row_id = 'r-001'"];
        yield 'an empty value made null' => ["UPDATE org_import_package_rows SET term_end = NULL WHERE row_id = 'r-001'"];
        yield 'the reference date' => ["UPDATE org_import_packages SET reference_date = '2026-11-02'"];
        yield 'an outcome' => ["UPDATE org_import_package_rows SET outcome = 'importable', reason = NULL WHERE row_id = 'r-002'"];
        yield 'a reason' => ["UPDATE org_import_package_rows SET reason = 'member-number-held-elsewhere' WHERE row_id = 'r-002'"];
        yield 'the snapshot id' => ["UPDATE org_import_packages SET snapshot = 'snap-999'"];
        yield 'the validation version' => ["UPDATE org_import_packages SET validation_version = 'organisation-import/v2'"];
        yield 'the stored fp(P)' => ["UPDATE org_import_packages SET package_fingerprint = 'sha256:" . str_repeat('0', 64) . "'"];
        yield 'the stored fp(V)' => ["UPDATE org_import_packages SET snapshot_fingerprint = 'sha256:" . str_repeat('0', 64) . "'"];
        yield 'the row order' => [['UPDATE org_import_package_rows SET position = position + 10', 'UPDATE org_import_package_rows SET position = 11 - position']];
        yield 'a row removed' => ["DELETE FROM org_import_package_rows WHERE row_id = 'r-002'"];
        yield 'a row removed and the count adjusted' => [["DELETE FROM org_import_package_rows WHERE row_id = 'r-002'", 'UPDATE org_import_packages SET row_count = 1']];
        yield 'a row added' => ["INSERT INTO org_import_package_rows (organisation_id, package, position, row_id, start_date, outcome, reason)
            SELECT organisation_id, package, 2, 'r-003', '2020-01-01', 'held', 'member-number-missing' FROM org_import_packages"];
        yield 'a position gap' => ["UPDATE org_import_package_rows SET position = 5 WHERE row_id = 'r-002'"];
        yield 'an unreadable outcome kind' => [['ALTER TABLE org_import_package_rows DROP CONSTRAINT org_import_package_rows_outcome', "UPDATE org_import_package_rows SET outcome = 'accepted' WHERE row_id = 'r-001'"]];
    }

    /** @param string|list<string> $sql */
    #[DataProvider('tampering')]
    public function test_reading_recomputes_both_fingerprints_and_fails_closed_on_any_tampering(string|array $sql): void
    {
        $this->saveGolden(self::A);
        $this->tamper($this->db(self::A), ...(array) $sql);

        try {
            $this->store(self::A)->find(self::org(self::A), 'synthetic-pilot-2026-11');
            self::fail('a tampered package was returned');
        } catch (ImportStoreIntegrityFailure $e) {
            self::assertStringContainsString('fail closed', $e->getMessage());
        }
    }

    public function test_an_unreachable_store_is_unavailable_never_not_found(): void
    {
        $store = new PostgresImportStore($this->unreachable('s5_import_unreachable'), new JcsPackageFingerprint());
        try {
            $store->find(self::org(self::A), 'synthetic-pilot-2026-11');
            self::fail('an unreachable store answered');
        } catch (ImportStoreUnavailable $e) {
            self::assertInstanceOf(QueryException::class, $e->getPrevious());
        }
    }
}
