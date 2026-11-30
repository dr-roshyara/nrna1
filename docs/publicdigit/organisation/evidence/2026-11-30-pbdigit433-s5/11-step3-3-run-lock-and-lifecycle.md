# 11: Step 3.3: the run lock, the ownership proof and the minimum run lifecycle (D-460)

**Scope:** Step 3.3 only (D-460). Steps 3.4 and 3.5 were not started. No merge, no push, no production migration.
**Where it ran:** the isolated harness (`scripts/testing/membership-pg.sh`; `postgres:15@sha256:7da5d534…`). Every run printed the PBDIGIT-324 guard line (cluster `system_identifier` and `current_database()` confirmed). Never the development database. Synthetic `.test` data only.
**EKS:** no briefing was requested for this step (plan Rev 2.1 already approved; the Organisation context has no package). No EKS hook reminder was received. The EKS-117 instruction in `.claude/CLAUDE.md` was noted and reported to the human.

## Files
- **Domain:** `Domain/Import/RunState.php`.
- **Application:**
  - `Application/Import/{ImportRunLifecycle, LockedRun, FailureClass}.php`;
  - `Application/Import/Ports/{ImportLock, ImportLease, ImportLockLost, LockRelease, ImportRunStore, ImportRunRecord, FailureClassifier}.php`.
- **Infrastructure:** `Infrastructure/Import/{PostgresSessionImportLock, PostgresImportRunStore, RoutedImportRunStore, SqlStateFailureClassifier}.php`.
- **Migration:** `Infrastructure/Database/OrganisationMigrations/2026_11_30_500400_create_organisation_import_runs.php` (a NEW file, per D-460 (a)).
- **Bindings:** `OrganisationServiceProvider` (`ImportLock`, `ImportRunStore`, `FailureClassifier`). Bindings only; no production caller.
- **Tests:**
  - `tests/Unit/Contexts/Organisation/Import/{RunStateTest, SqlStateFailureClassifierTest, ImportRunLifecycleTest, ImportLockKeyNameTest}.php`;
  - `tests/Feature/Contexts/Organisation/Import/PostgresImportRunLockTest.php`.
- **Guide:** `developer_guide/organisation/09_s5_step3_3_run_lock_and_lifecycle.md`.

## Laravel source evidence (vendor, Laravel 12)
- **`Illuminate/Database/Connection.php:972-981` (`handleQueryException`):** `if ($this->transactions >= 1) { throw $e; }`, so there is no reconnect inside a transaction.
- **`Illuminate/Database/Concerns/ManagesTransactions.php:185-194` (`handleBeginTransactionException`):** on a lost connection it calls `reconnect()` and then BEGIN again, which may be on a new backend.
- **`Connection.php:1314-1321` (`setPdo`) and `:1038-1041` (`disconnect`):** these reset the transaction count to 0.
- **Consequence:** the ownership proof is the first statement inside the write's own transaction.

## RED (before production code)
- **Unit:** the files could not load: `Interface "…\Application\Import\Ports\ImportLock" not found`.
- **PostgreSQL:** `Tests: 19, Assertions: 1, Errors: 18, Failures: 1`. Every reason is expected:
  - 13: `Target class […\Ports\ImportLock] does not exist`;
  - 3: `Target class […\ImportRunLifecycle] does not exist`;
  - 2: `Class …\PostgresSessionImportLock not found`;
  - 1: `relation "org_import_runs" does not exist` (got 42P01, not P0001).
- **Key-name gap (found while choosing O7):** `ImportLockKeyNameTest` was written later, test-first. Its RED: `Call to undefined method …PostgresSessionImportLock::keyName()`.

## GREEN
- **Unit (Step 3.3 files):** `OK (76 tests, 118 assertions)`, then `OK (79 tests, 121 assertions)` with the 3 key-name tests.
- **First PostgreSQL run:** `19 tests, Failures: 1, Risky: 1`. Both were test defects:
  - the key helper lower-cased its own input, so the upper-case check compared a key with itself;
  - one test asserted only by catching an exception.

  Fixed in the tests. Then the Import directory passed: `Tests: 65, Assertions: 199`.
- **A pin corrected:** I had pinned the session-loss write's class as Transient without re-running. The O3 and O4 runs showed it is **Fatal**: a terminated backend reports SQLSTATE **57P01**, which is not on the allow-list. The assertion now accepts Fatal or Transient and still requires that nothing was written and that the next protected operation raises `ImportLockLost`. GREEN re-run: `19 tests, 73 assertions`, OK.
- **Migration-set guard:** the full Architecture run then had **1 failure**: `OrganisationMigrationSetTest` read "from running" in the trigger's message as a table reference. **The message was reworded; the guard was not changed** (same blind spot as S-3's `IS DISTINCT FROM` note). The filtered guard run is OK.

## Planted faults (each reverted; GREEN hashes restored: lock `c8095bfabd5ae6fe…`, classifier `cb97c72bf8e21778…`, lifecycle `1d5f26649c373f03…`; `grep PLANTED app/` → 0)
| Fault | Caught by |
|---|---|
| O1: ownership check removed | 5 PostgreSQL tests (forged lease, released lease, session loss, loss after the proof, crashed run) |
| O2: the check accepts a lock held by ANY session (= a proof from another connection) | forged lease while process 2 holds the lock (+1) |
| **O3: the proof before BEGIN** | **"loss right after the proof": `nothing written on a new backend — Failed asserting that 1 is identical to 0`**. The write landed on the silently reconnected backend without the lock. This is the hazard itself, demonstrated. (The first O3 run failed only on the unverified pin above; it was re-run after that fix.) |
| O4: no release after a normal run | 2 unit tests; PostgreSQL "concurrent run … released after a normal run" |
| O5: no release when the body throws | 2 unit tests; PostgreSQL "released after a run that throws" |
| O6: acquisition ignores PostgreSQL's refusal | 4 PostgreSQL tests (same session, other session, independent packages, concurrent run) |
| O7: organisation not lower-cased | unit `test_upper_and_lower_case_forms_of_one_organisation_name_the_same_lock`. The PostgreSQL tests stayed green, which shows the gap was real before this test existed. |
| O7b: no namespace in the key | 1 unit, 6 PostgreSQL |
| O8: package ignored in the key | 2 unit, 7 PostgreSQL (incl. independent packages) |
| O9: class 23 treated as transient | 3 unit cases (23505, 23503, 23514) |
| O10: proof fails, operation proceeds | 5 PostgreSQL |
| O11: `end` without compare-and-set | "compare-and-set from running". The database trigger then refuses the second end, so the result is an error, never `false`. (The first O11 attempt was malformed PHP and is discarded; it was re-run correctly.) |

## Regression (after the final rewording)
- **Organisation unit:** `OK (411 tests, 811 assertions)`.
- **Organisation PostgreSQL directory** (not in the default suite): `OK, but there were issues! Tests: 130, Assertions: 440, Deprecations: 1`. The single deprecation is the same one seen since Step 3.0.
- **Architecture suite:** `Tests: 469, Assertions: 2863, Errors: 72` and **0 failures**. **All 72 errors carry SQLSTATE[08006]** (no PostgreSQL outside the harness; counted per error block: 72 of 72, 0 other). `OrganisationMigrationSetTest` alone: OK (4 tests).
- **Full default PostgreSQL suite:** `Tests: 815, Assertions: 20235, Failures: 15`.
  - **The failure names are identical to the Step 3.2 full run** (evidence 10), with none added and none gone:
    - `PostgresGroupSizeBoundTest::test_c3_…` (timing);
    - `MembershipThroughRoutingTest`: `t12`, `t7`;
    - `OrganisationEntryHttpTest`: `identity_unavailable…`, `t15` ×3, `t1`;
    - `OrganisationEntryRealBindingsTest`: `t15`, `t1`;
    - `OrganisationOutboxRelayTest::t6`;
    - `OutageAndRecoveryTest`: `t11` ×3, `t18`.
  - **Proof that they are the PBDIGIT-432 set, with the 3.3 code:** those 6 files run alone give `Tests: 43, Failures: 1`. The 14 Platform tests pass, so they depend on test order. The 1 failure is the timing test (3.56 s against a 2.0 s budget; it times a Membership group write that touches no import table).
  - PBDIGIT-432 describes this set (14 order-dependent Platform tests and 1 timing budget) but lists no names.
  - **No Organisation test fails.**

## Disclosed limits
1. **A failed commit or rollback ends the session.** The run loses its lock and stops. This fails safe.
2. **A lost COMMIT has an unknown outcome.** The lock was held while that backend lived, so the invariant holds. The run treats it as a failure. Reconciliation belongs to Step 5 (the frozen intent).
3. **The lock protects Organisation-database writes only.** A Membership call (Step 5) is NOT inside this transaction; its safety rests on the frozen idempotent intent (plan §6.2).
4. **`release()` throws `NotTheRoutedOrganisation`** when called outside routing (a programming error); database failures never throw.
5. **The "loss right after the proof" test uses a `DB::listen` hook,** and the release-failure test uses `beforeExecuting`. Both are test-only; there is no production seam.
6. **The importer and the cited part are not on the run yet** (D-460 (c), Step 4).
