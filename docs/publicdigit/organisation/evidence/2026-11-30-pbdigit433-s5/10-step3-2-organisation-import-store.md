# 10: Step 3.2: Organisation-owned persistence and the development/test migration (D-459)

**Scope:** Step 3.2 only (the Principal's Step 3 progress review, under D-459). Steps 3.3, 3.4 and 3.5 were not started. No merge, no push, no production migration.
**Where it ran:** the isolated harness (`scripts/testing/membership-pg.sh`; `postgres:15@sha256:7da5d534…`). Every run printed "PBDIGIT-324 Membership PostgreSQL guard: cluster system_identifier and current_database() = 'membership_pg_isolated' confirmed." Never the development database. Synthetic `.test` data only.
**EKS:** no EKS output was received for this step (see `docs/pks/2026-11-30-eks-instruction-disclosure-observation.md`).

## Files
- **Migration:**
  - `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_11_30_500300_create_organisation_import.php`;
  - the tables `org_import_packages` and `org_import_package_rows`;
  - append-only triggers and deferred completeness triggers;
  - forward-only.
- **Store:** `app/Contexts/Organisation/Infrastructure/Import/{PostgresImportStore, RoutedImportStore}.php`.
- **Port exceptions:** `app/Contexts/Organisation/Application/Import/Ports/{ImportStoreIntegrityFailure, ImportStoreUnavailable}.php`.
- **Bindings:** `OrganisationServiceProvider`: `PackageFingerprint → JcsPackageFingerprint` and `ImportStore → RoutedImportStore`. These are bindings only; there is no production caller.
- **Tests:** `tests/Feature/Contexts/Organisation/Import/{ImportPostgresTestCase, PostgresImportStoreTest, PostgresSubmitRegisterPackageTest}.php`.
- **Guide:** `developer_guide/organisation/08_s5_step3_submission_and_import_store.md`.

## The Principal's requirements → proof
| Requirement | Proof (test) |
|---|---|
| Immutable, append-only at database level | `test_a_stored_package_and_its_rows_are_never_changed_or_removed`: 9 cases (UPDATE, DELETE and TRUNCATE on both tables), each refused with SQLSTATE P0001 "recorded once". `test_no_row_can_be_added_to_a_stored_package`. |
| Reconstruction recomputes and verifies both fingerprints and fails closed | `test_reading_recomputes_both_fingerprints_and_fails_closed_on_any_tampering`: 16 tamper cases written below the triggers (as the harness superuser, `session_replication_role = replica`). Each gives `ImportStoreIntegrityFailure`. |
| Package, rows and snapshot stored atomically | `test_save_is_atomic_a_failure_on_a_later_row_leaves_nothing_stored` (a planted database fault on the second row leaves 0 packages and 0 rows). `test_a_package_without_its_rows_cannot_be_committed` (the deferred completeness trigger). |
| Isolation by organisation | `test_each_organisation_sees_only_its_own_packages_and_may_reuse_a_package_id`; `test_the_routed_store_refuses_any_organisation_but_the_routed_one_and_any_call_outside_routing` (`NotTheRoutedOrganisation`); `test_rows_of_another_organisation_cannot_exist_in_this_database` (23503, FK `org_import_packages_organisation_fk`). |
| Snapshot id is an identifier only | Stored, returned and fingerprinted (the golden round trip gives `snap-001`). A changed id is refused by the trigger, and below the trigger it fails the fp(V) recompute. Through the real store, a re-submission naming `snap-other` returns `snap-001` unchanged (`PostgresSubmitRegisterPackageTest`). No lookup by snapshot id exists. |
| Golden fingerprints | The routed round trip reproduces fp(P) `sha256:15a3eb65…292c` and fp(V) `sha256:a3b65f55…a035`, the golden values of Step 1. |
| Nothing stored that the content does not give | `test_the_store_never_stores_a_fingerprint_or_binding_that_the_content_does_not_give` (3 cases); `test_the_store_never_stores_a_snapshot_of_another_package`. |

## RED (before any production code)
`Tests: 39, Assertions: 2, Errors: 37, Failures: 2.` Every one has the expected reason:
- **31 cases:** Class `…\Infrastructure\Import\PostgresImportStore` not found.
- **6 cases:** relation `org_import_packages` / `org_import_package_rows` does not exist.
- **4 cases:** Target `[…\Ports\ImportStore]` is not instantiable.

There were two test-side corrections before RED was reached, both in the tests only:
- a helper named `count()` overrode PHPUnit's final method;
- the column `row` was renamed `row_id`, because `ROW` is an SQL keyword.

Prepared statements cannot carry several SQL commands, so the tamper helper takes a list.

## GREEN
- **First GREEN run: 42 of 43 passed.** It exposed a **real defect**. A row value with a NUL character (`"Ada\0Example"`, which the Domain accepts) **saved without error**. PostgreSQL text cannot hold NUL, and libpq passes text parameters NUL-terminated. The test was tightened to expect `ImportStoreIntegrityFailure` ("cannot be stored faithfully"; RED), then the store's guard made it GREEN.
- **The same run flagged 16 tests as risky:** they asserted only by catching an exception. Each now asserts the message too.
- **Final:** Import feature directory (with the Step 3.0 premise tests): `OK, but there were issues! Tests: 46, Assertions: 126, Deprecations: 1`. The single deprecation was already there in the Step 3.0 premise run (evidence 08).

## Planted faults (each reverted by copying back the GREEN file)
After the faults, the GREEN hashes were restored: store `d1ba24f873ab45d8…`, migration `57b70e2717a93a12…`. `grep PLANTED app/` finds 0.

| Fault | Result |
|---|---|
| F1: fp(P) not compared on read | caught: 4 tamper cases (row field, contact, value made null, reference date) |
| F2: fp(V) not compared on read | caught: 4 (outcome, reason, snapshot id, stored fp(V)) |
| F3: validation version not checked on read | caught: 1 ("the validation version"). **Only this check catches it:** V is rebuilt with this code's version, so fp(V) still matches. |
| F4: no coherence check before save | caught: 4 (three incoherent saves and a snapshot of another package) |
| F5: save outside one transaction | caught: 32. The deferred completeness trigger then refuses every package committed alone, so **the database enforces atomicity independently of the adapter**. |
| F6: UPDATE/DELETE triggers removed | caught: 8 (schema test and seven forbidden changes) |
| F7: completeness triggers removed | caught: 3 (schema, added row, package without rows) |
| F8: duplicate package id mapped to "unavailable" instead of a conflict | caught: 1 (conflict test) |

## Regression
- **Organisation unit:** `OK (332 tests, 690 assertions)`.
- **Architecture suite (worktree):** `Tests: 469, Assertions: 2862, Errors: 72`, all SQLSTATE[08006] (no PostgreSQL outside the harness), 0 failures. This is the known worktree baseline. The migration-set guard (`OrganisationMigrationSetTest`) passes with the new migration.
- **Organisation feature directory on the harness** (not in the default suite): `OK, but there were issues! Tests: 111, Assertions: 367, Deprecations: 1`.
- **Full default PostgreSQL suite:** `Tests: 815, Assertions: 20217, Failures: 15`. This is the pre-existing PBDIGIT-432 set: 14 Platform routing tests and 1 Membership timing test (`PostgresGroupSizeBoundTest::test_c3_…`).
  - **Run on their own with this change,** the 14 Platform tests pass (`Tests: 43 … Failures: 1`, the timing test only), so they depend on order.
  - No Organisation test fails.

## Disclosed limits and findings
1. **NUL characters** are refused by the store as an integrity failure, an exception rather than a submission refusal. **Recommendation:** in a later authorised slice, the Domain `PackageRow` should also refuse NUL, so the submitter gets `package-refused`. Not done here (scope).
2. **A consistent forgery is not detected by the store:** content and both stored fingerprints rewritten together pass the recompute. The attestation comparison (C-1, at execution) is what catches it.
3. **Snapshot ids are not unique across packages** of one organisation. They are identifiers only, there is no lookup by snapshot, and the attestation cites the package too. This is a question for the Principal if uniqueness is wanted.
4. **`ImportStoreUnavailable` wraps the database error** (kept as `previous`). The run's exception policy (§6.2 allow-list by SQLSTATE) must read `previous`. That belongs to Steps 3.3 and 4.
5. **`find` reads the package head and its rows in two statements under READ COMMITTED.** This is safe because a package and its rows commit together and never change.
6. **Steps 3.0 and 3.1 shipped without a developer guide.** Guide 08 now covers 3.0 to 3.2.
