# 28: Step 5, slice 5.1 — the row store and migration 500600

## Scope and authority
- **D-491** (the Principal, 2026-12-03): plan Rev 1.4.1 approved; **slice 5.1 ONLY** authorised, test-first.
  - **Built:** `RowIntent`, `RowResult`, `RowWaitingReason`, `RunFailureReason`, the `ImportRowStore` port, `StoredRowIntent` and `RowResultRecord`, `PostgresImportRowStore`, `RoutedImportRowStore`, migration 500600, the provider binding, tests.
  - **Not built (not authorised):** slices 5.2–5.6 (the recorder, executor, handover, report, close-out). No merge, no push, no production migration, no production use.
- **Two decisions of the Principal taken during the slice (2026-12-03, AskUserQuestion):**
  1. **"Add 2 record types":** `Ports/StoredRowIntent` and `Ports/RowResultRecord`, a **disclosed extension of the S5G-7 list** (plan §H). The port's answers need them; the precedent is `ImportRunRecord`.
  2. **"Edit both to CASCADE":** a **disclosed extension of the §H file list** with two accepted Step 3 tests (§E below).
- **Baseline:** worktree `organisation/s5-thin-import-coordinator` at `674c1e241`; clean before the slice.
- **Harness:** `scripts/testing/membership-pg.sh`, image `postgres:15@sha256:7da5d534…a822`, server 15.19 (Debian 15.19-1.pgdg13+2). Synthetic data only.
- **EKS:** no EKS input was received.

## A. Files (full SHA-256 at the commit of this evidence)
| File | Kind | sha256 |
|---|---|---|
| `app/Contexts/Organisation/Domain/Import/RowIntent.php` | new (§H) | `16f9c05a2dac1f0b6e36734123c223af12571ab843ea8672c0e35207161e5e73` |
| `app/Contexts/Organisation/Domain/Import/RowResult.php` | new (§H) | `3eca5b076567f6b50e3b96a163fb4a98dd16a1866d68bf9eb0cbeae204b80efb` |
| `app/Contexts/Organisation/Domain/Import/RowWaitingReason.php` | new (§H) | `c892f9c1883b4d9b10bfa9831f25912d86711e98554dbc64520e07bfc6cdfa61` |
| `app/Contexts/Organisation/Domain/Import/RunFailureReason.php` | new (§H) | `6923ec676c00bf95631a62776bc6b3eb5ce51022a332d2358b138865b61398cf` |
| `app/Contexts/Organisation/Application/Import/Ports/ImportRowStore.php` | new (§H) | `7e865ebb8037b86312f40a40db169eaaa8bf5e21904403f5493faad3410f493e` |
| `app/Contexts/Organisation/Application/Import/Ports/StoredRowIntent.php` | new (**S5G-7 extension**, decision 1) | `d6735fa57a3fc02ea920a80c1c9aba50a945fe4e2875988d88298884f61a2c45` |
| `app/Contexts/Organisation/Application/Import/Ports/RowResultRecord.php` | new (**S5G-7 extension**, decision 1) | `fe77a0dc4111bf19b9fc8f11e0f8bca3fbe5a612f17d4196dad5a37d3cbbbeb3` |
| `app/Contexts/Organisation/Infrastructure/Import/PostgresImportRowStore.php` | new (§H) | `385cf063b31434f5e89e19379f6d58ba1bd44939d176d716c2af0b355b71f3ee` |
| `app/Contexts/Organisation/Infrastructure/Import/RoutedImportRowStore.php` | new (§H) | `f56e053e12383cbcfa6f6b37b26e9d38fde5f77643550f38964d8cdb08c7ca1a` |
| `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php` | edited (§H): + `ImportRowStore` → `RoutedImportRowStore`, docblock line | `80885970d42745417f1c9ebb872a6830558802dc50ee18fa352f6db557f70794` |
| `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_12_04_500600_create_organisation_import_rows.php` | new (§H; date part fixed at RED: `2026_12_04`) | `269576b2e76e991a68567ee0ac7a074aa25c3be98a4ec3563ebed66ea527f58b` |
| `tests/Unit/Contexts/Organisation/Import/RowIntentTest.php` | new (§H) | `e9c8a44b4cd05080e6079be2bf500b9664ad2da684318ab6e8bb4fa0f86bd4bb` |
| `tests/Unit/Contexts/Organisation/Import/RowReasonSetsTest.php` | new (§H) | `9df768b93577c702a97c18e4552c28c1ab0b53b6b09ae3b34c05adbabd3f5e1f` |
| `tests/Feature/Contexts/Organisation/Import/PostgresImportRowStoreTest.php` | new (§H; 23 tests) | `05489210df9735d77d272fff12343bad6b78c9652b1bc4cdf7c89252b68f4066` |
| `tests/Feature/Contexts/Organisation/Import/PostgresImportStoreTest.php` | edited (**§H extension**, decision 2): one statement + a two-line comment | `d7b4b64e998d411400c284b8056700c98f71f514735087d3e1903328630b478e` |
| `tests/Feature/Contexts/Organisation/Import/PostgresImportRunLockTest.php` | edited (**§H extension**, decision 2): one statement + a two-line comment | `db41932ebc28aa9b8ccc336825cc40c73a81e6c622686e933183bb88281d16da` |
| `developer_guide/organisation/12_s5_step5_attested_import_execution.md`, `00_index.md` | guide 12 (slice 5.1 part) and index row | — |

- **No Membership, Governance or Identity file. No published-language change. No R3 path.** Every production path is under `app/Contexts/Organisation/`.

## B. Design as built (plan §C.3, §C.7, §D)
- **`RowIntent`** (Domain, final readonly, private constructor + `of`): the 16 fields of §C.3 in that order, carried byte for byte. Only FORM is checked: references non-blank and unpadded; citation fingerprints `^sha256:[0-9a-f]{64}$`; the reference date an ISO calendar date (`IsoDate::parse`). `initialTermUnlimited()` is always `false`, `note()` always `null`.
- **Closed sets** (§C.7): `RowResult` 6 values, `RowWaitingReason` 8, `RunFailureReason` 7; each pinned by `cases()` with its count; every `RunFailureReason` value matches the runs CHECK `^[a-z][a-z0-9-]{0,63}$`; no final value equals a waiting value.
- **Migration 500600** (two tables, both keyed by `organisation_id`):
  - `org_import_row_intents`: PK `(organisation_id, intent_id)`; `UNIQUE (organisation_id, package, row_id, intent_id)`; partial unique index `org_import_row_intents_one_kept` WHERE `released_at IS NULL`; FKs to `org_import_package_rows` (row) and `org_import_runs` (run); CHECKs on the fingerprints, the recorder fingerprint, `initial_term_unlimited = false` and `released_at >= frozen_at`. Trigger: every column immutable; `released_at` only null → value, once; DELETE and TRUNCATE refused.
  - `org_import_row_results`: PK `(organisation_id, package, row_id, seq)`; `seq >= 1`; FKs to the row, the run and the intent of the **same organisation, package and row**; `kind`/`result` CHECK over the §C.7 values; `reason` format CHECK `^[a-z][a-z0-9_-]{0,63}$` (F11-7: format only, no vocabulary). Trigger refuses UPDATE, DELETE and TRUNCATE.
  - NOT NULL exactly as §D: nullable only `initial_term_until`, `released_at` (intents) and `reason`, `entry`, `intent_id` (results).
  - `down()` throws ("… is forward-only: import history is never dropped (S-5)").
- **`PostgresImportRowStore`** (precedent `PostgresImportRunStore`): no transaction of its own; writes only inside `ImportLock::protect`.
  - `freeze`: `INSERT … ON CONFLICT (organisation_id, package, row_id) WHERE released_at IS NULL DO NOTHING`, then re-read → first writer wins.
  - `releaseWithResult`: `\LogicException` when no transaction is open; compare-and-set `… AND released_at IS NULL`; 0 rows → `false`, nothing written; otherwise the result in the same transaction.
  - `appendResult`: one `INSERT … SELECT coalesce(max(seq), 0) + 1 … RETURNING seq` per row.
  - `latestResults`: `DISTINCT ON (row_id COLLATE "C")` highest `seq`, with the cited intent (released or kept) read by id; `keptIntents` in row-id order.
  - Failures: 23505 → `ImportStoreIntegrityFailure`; other database errors → `ImportStoreUnavailable` (error kept); an unreadable stored row → `ImportStoreIntegrityFailure` (fail closed). No raw `QueryException` leaves the store.
- **`RoutedImportRowStore`**: the routed organisation connection, the same the lock proves ownership on.

### Disclosed readings
1. **The recorder-fingerprint CHECK.** §D says the intent "fingerprints and citation fingerprints match `^sha256:[0-9a-f]{64}$`". The recorder fingerprint is S-4's own command fingerprint, `<label>:<64 hex>` (e.g. `record-attested:…`), so a sha256 CHECK on it would refuse every real intent. **Applied:** `^sha256:` on the two citation fingerprints; `^[a-z][a-z-]*:[0-9a-f]{64}$` on the recorder fingerprint (constraint `org_import_row_intents_recorder_fingerprint`), in the Domain type and in the database alike.
2. **`cited_package`.** The intent's citation `package` is stored as its own column next to the row key's `package`, byte for byte; no rule ties them (none is in §D).
3. **Trigger wording (R21-6).** `IS DISTINCT FROM OLD` was read by `OrganisationMigrationSetTest` as a table `old`; the trigger compares the composite values (`kept <> OLD`; PostgreSQL treats two NULL fields as equal when comparing composite values). Proven by the release of an intent with a NULL `initial_term_until` (accepted) and the changes refused (P0001).

## C. RED → GREEN
- **Unit RED:** 36 tests failing only with "Class … not found". **GREEN:** `OK (36 tests, 49 assertions)`.
- **PostgreSQL RED** (evidence dir `pg-red2`): `Tests: 22, Assertions: 6, Errors: 16, Failures: 6` — every one for the right reason: `ImportRowStore` not instantiable, `org_import_row_intents`/`org_import_row_results` do not exist (42P01), the migration file missing. The set-up (packages saved, runs opened) ran. *(A first attempt never ran: the test had a helper named `run()`, PHPUnit's final method — a test defect, fixed by renaming to `runOf()`; not counted as RED.)*
- **First GREEN attempt:** 18 of 22; the 4 failures had one cause, `DISTINCT ON` must match the initial `ORDER BY` (42P10) → `DISTINCT ON (row_id COLLATE "C")`.
- **GREEN:** `Tests: 22, Assertions: 121`; after the decision-2 case, 23 tests (in the directory run, §D).
- **What the PostgreSQL test proves:** freeze round trip (all fields, NULL term); first writer wins; release + result together, the CAS lost → `false` and no second result; atomic: a result refused by its CHECK rolls the release back; refused outside a transaction; `seq` 1,2,3 per row and 1 for another row; the latest per row with its intent; two-organisation isolation (B's store and database see none of A's rows; B freezes its own); each trigger refusal (P0001 + message); PK, partial index, FKs (23505/23503 + constraint name), CHECKs (23514 + name), NOT NULL (23502 + column, and `information_schema`); forward-only `down()`; a database failure surfaces as a store exception, never a raw `QueryException`; a plain TRUNCATE of either parent refused 0A000 by the new FKs.

## D. Planted faults (each reverted; hash before/after)
Clean hashes (before every fault): migration `269576b2…f58b`, store `f005eb17…372f` (before the §F message rewording; the final store hash is in §A).

| # | Fault (exact change) | File hash with the fault | Caught by |
|---|---|---|---|
| F1 | trigger: `IF OLD.released_at IS NOT NULL OR NEW.released_at IS NULL OR kept <> OLD` → `IF kept <> OLD` | `1990880848edb7f8e3942058535c9477c4d9d86e9235378b2da8a9bd992584b6` | `test_an_intent_never_changes_and_is_released_only_once` ("the database accepted: UPDATE … released_at …") |
| F2 | store: removed the `transactionLevel() === 0` → `\LogicException` guard in `releaseWithResult` | `2fc3c40896e9458f6907079479cdc0121777ca530df9c45f0110de93773ab5a0` | `test_release_with_result_refuses_to_run_outside_a_transaction` |
| F3 | store: `seq` allocated per package (`AND r.row_id = ?` and its binding removed) | `3a996265b72458ebd3d5d64bf4a136a5ebca85ea0b7607cb234166dd7c97cb6a` | `test_results_are_appended_with_rising_seq_…` |
| F4 | store: release CAS without `AND released_at IS NULL` | `353e93c82628e3d28a5062a910e72aa79b65ed8643f8b6c5fe566d8973f2ab65` | `test_release_is_compare_and_set_and_a_lost_one_writes_nothing` (the trigger refuses; surfaced as `ImportStoreUnavailable`) |

After each revert `sha256sum -c` of all 14 slice files: all OK; the clean run after F4: `Tests: 22, Assertions: 121`.

## E. Regression and the stop condition met
- **Organisation PostgreSQL directory, first run:** `Tests: 220, Failures: 2` — two **accepted** Step 3 tests pin P0001 on a plain TRUNCATE of a parent table:
  - `PostgresImportRunLockTest::test_the_database_keeps_run_history_append_only_…` (`TRUNCATE org_import_runs`);
  - `PostgresImportStoreTest::test_a_stored_package_and_its_rows_are_never_changed_or_removed` data set "truncate rows" (`TRUNCATE org_import_package_rows`).
  - **Cause:** the FKs §D requires make PostgreSQL refuse the plain TRUNCATE with 0A000 ("cannot truncate a table referenced in a foreign key constraint") **before** the BEFORE TRUNCATE triggers. The tables stay protected; only the SQLSTATE changed.
  - **Stop:** both files are outside §H; work stopped and the Principal was asked. **Decision 2 ("Edit both to CASCADE"):** each statement becomes `TRUNCATE … CASCADE` (precedent: `PostgresImportStoreTest` `'truncate package' => 'TRUNCATE org_import_packages CASCADE'`, set when 500400 added its FK), so the parent's own trigger still refuses with P0001 and its message; the plain TRUNCATE's 0A000 is pinned in `PostgresImportRowStoreTest`.
- **Organisation PostgreSQL directory, after:** `OK, but there were issues! Tests: 221, Assertions: 882, Deprecations: 1` (the deprecation is `config/database.php:66` `PDO::MYSQL_ATTR_SSL_CA`, PHP 8.5; not this slice).
- **Organisation unit suite:** `OK (605 tests, 1274 assertions)`.
- **`OrganisationMigrationSetTest`:** first run 1 failure (§B reading 3, `references 'old'`); after: `OK (4 tests, 30 assertions)`.
- **Architecture suite:** first run 1 failure — `OrganisationCalendarConversionGuardTest` flagged `PostgresImportRowStore.php`: the message text `calendar date (fail closed)` matched the guard's `date(` pattern (a false positive in my own text; the guard was not touched). Message reworded to `… not an ISO calendar day; fail closed.` After: `Tests: 487, Assertions: 2897, Errors: 72, Skipped: 1`, **0 failures**; the 72 errors are all SQLSTATE 08006 (no connection) — **not run, never "passed"**.
- **`bootstrap/cache/services.php`:** regenerated by the test runs and restored with `git checkout` after each; not committed.

## F. Not done
- Slices 5.2–5.6; the full default suite (5.6); no Membership/Governance/Identity change; no merge, push, deployment, production migration or production data. **Slice 5.1 stops here for its independent review.**
