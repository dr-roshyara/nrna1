# Independent review: PBDIGIT-433 S-5 Step 3.3 (run lock, ownership proof, minimum run lifecycle)

**Reviewer:** independent, read-only review session (did not write the code under review) · **Date:** 2026-11-30
**Authority of this document:** evidence and recommendation only. It accepts nothing and authorises nothing; the decision is the Principal's. Acceptance of Step 3.3 would **not** authorise Step 3.4 or 3.5.

---

## 1. Executive summary

Step 3.3 delivers what D-460 asked for. The core invariant ("a protected S-5 write runs only when the PostgreSQL backend executing it owns the (O, P) advisory lock") is enforced correctly. The enforcement holds up against Laravel 12's real reconnect behaviour, which I verified in the vendor source. Ownership is proven by the first statement inside each protected write's own transaction. A lost session cannot move that write to a new backend, because Laravel throws instead of reconnecting once `transactions >= 1`. The lease object carries no authority, and no lock flag lives in PHP. Release is verified, and an unverifiable release ends the session. Every run-history write goes through the proof. The database itself enforces the run rules.

I reproduced the implementer's figures exactly:
- Organisation unit tests: 411 tests, 811 assertions, OK.
- Organisation PostgreSQL directory on the throwaway harness: 130 tests, 440 assertions, 1 deprecation.
- Architecture suite: 72 errors, all `SQLSTATE[08006]`, and 0 failures.
- Full default PostgreSQL suite: the same 15 PBDIGIT-432 failures by name, plus one environmental harness connection error in Governance, whose directory passes alone (§16).

I found **no BLOCKER and no MAJOR**. Three **MINOR** findings concern defence in depth and test coverage of the guard:
- **S5S3-1:** `end` is not scoped to the lease's package.
- **S5S3-2:** `protect` does not verify that the operation left the transaction intact.
- **S5S3-3:** the two "verification errored" branches of `protect` are untested.

None of them is exploitable by any caller that exists today (there is no production caller), but Steps 4 and 5 will build on all three surfaces. The remaining items are observations and one accepted deviation.

**Verdict: ACCEPT WITH CONDITIONS.** The conditions are S5S3-1, S5S3-2 and S5S3-3, fixed test-first before Step 4/5 code calls `end`/`protect` with non-trivial operations (§20).

## 2. Reviewed commit and worktree state

| Item | Value |
|---|---|
| Worktree | `../nrna1-s5`, branch `organisation/s5-thin-import-coordinator` |
| HEAD | `494fd4fcd` (verified: `git log`), parent `f3077531d` (Step 3.2) |
| Commit scope | 26 files, +1789/−1. In `app/` the commit **only adds** (17 files, +720, 0 deletions); no unrelated refactoring |
| Uncommitted | `bootstrap/cache/services.php` (a generated provider cache: ordering and two added providers). Not part of the commit; it is environment drift, not Step 3.3 content (see S5S3-12) |
| Evidence checksums | `sha256sum -c SHA256SUMS` in the evidence folder: 08, 09, 10, 11 all **OK** |

## 3. Scope

**Reviewed:** the 17 production files of the commit:
- Domain `RunState`;
- Application `ImportRunLifecycle`, `LockedRun`, `FailureClass` and 7 ports;
- Infrastructure `PostgresSessionImportLock`, `PostgresImportRunStore`, `RoutedImportRunStore`, `SqlStateFailureClassifier`;
- the migration `2026_11_30_500400`;
- the provider bindings.

Also reviewed: the 5 test files, guide 09 with the index, evidence 11 with SHA256SUMS, the story's Step 3.3 entry, plan Rev 2.1 §6.2/§6.7/§7/§8/§10/§11/§13, D-457…D-460, PBDIGIT-432, and the Laravel 12.72 database layer under `vendor/laravel/framework/src/Illuminate/Database/`.

**Not reviewed:**
- Steps 1–3.2, except where 3.3 depends on them (the `org_import_packages` key, `ImportStoreUnavailable`/`ImportStoreIntegrityFailure`);
- Steps 3.4/3.5 (not started).

## 4. Method (exact commands and actual results)

All commands ran from the worktree root. PostgreSQL ran **only** on the throwaway harness, with new evidence directories in the session scratchpad. I planted no faults and modified no files except this report.

| # | Command | Result |
|---|---|---|
| 1 | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation` | **OK (411 tests, 811 assertions).** 0 failures, 0 errors, 0 skips, 0 deprecations |
| 2 | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | `Tests: 469, Assertions: 2863, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`. **Failures: 0.** I classified each error block (`grep -A2 '^[0-9]+) '`): **72 of 72 are `SQLSTATE[08006]`** (no PostgreSQL outside the harness), 0 other |
| 3 | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture --filter 'OrganisationMigrationSetTest\|Organisation.*Boundary\|OrganisationImport'` | **OK.** `Tests: 10, Assertions: 224, PHPUnit Deprecations: 5`. It includes `OrganisationMigrationSetTest` |
| 4 | `MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534… MEMBERSHIP_PG_EVIDENCE_DIR=<scratchpad>/review-33/pg-org bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation` | The guard line was printed: `PBDIGIT-324 … current_database() = 'membership_pg_isolated' confirmed`. **`OK, but there were issues! Tests: 130, Assertions: 440, Deprecations: 1`.** 0 failures, 0 errors, 0 skips; suite exit 0; 4 min 50 s |
| 5 | the same harness, without a path (full default suite), with the evidence directory `<scratchpad>/review-33/pg-full` | `ERRORS! Tests: 815, Assertions: 20222, Errors: 1, Failures: 15, Deprecations: 1`; suite exit 2. Details in §16 |
| 5b | the same harness with `tests/Feature/Contexts/Governance/Organisational` (to check #5's single error) | **`OK, but there were issues! Tests: 105, Assertions: 462, Deprecations: 1`**; suite exit 0 |
| 6 | `git show/diff/log`, `grep`, reading code, plan, decisions, guide, evidence, vendor | used throughout the findings below |

## 5. Findings

| ID | Severity | Title | Blocks 3.3 acceptance? |
|---|---|---|---|
| S5S3-1 | MINOR | `end` (compare-and-set) is not scoped to the lease's package | No; condition before Step 4/5 calls `end` |
| S5S3-2 | MINOR | `protect` does not verify that the operation left its transaction intact before committing | No; condition before Step 5 places multi-statement operations in `protect` |
| S5S3-3 | MINOR | The "BEGIN failed" and "proof statement errored" branches of `protect` are untested | No; condition (test only) |
| S5S3-4 | OBSERVATION | `acquire`/`release` use `selectOne` with the read PDO by default | No |
| S5S3-5 | OBSERVATION | The ownership proof does not check the lock mode or level | No |
| S5S3-6 | OBSERVATION | The verified release outcome is lost on the throwing path; `SessionEnded` ends every lock of the shared session | No |
| S5S3-7 | OBSERVATION | "A failed commit … ends the session" is overstated in guide 09 and evidence 11 | No |
| S5S3-8 | OBSERVATION | The "names identical to the Step 3.2 run" claim cannot be checked from evidence 10 | No |
| S5S3-9 | ACCEPTED DEVIATION | A new migration file `2026_11_30_500400` (plan §10 lists one file) | No (D-460 (a)) |
| S5S3-10 | OBSERVATION | Application/Infrastructure files not named in plan §10's file list are not flagged as deviations | No |
| S5S3-11 | OBSERVATION | The session-loss-after-proof test pins the write's class only loosely (Fatal or Transient) | No |
| S5S3-12 | OBSERVATION | The worktree is not clean (`bootstrap/cache/services.php`) | No |
| S5S3-13 | OBSERVATION | One harness connection error in this review's full-suite run (Governance, isolation guard) | No |

### S5S3-1 — MINOR — `end` is not scoped to the lease's package
- **Source:**
  - `app/Contexts/Organisation/Infrastructure/Import/PostgresImportRunStore.php:49-56` (`… WHERE organisation_id = ? AND run_id = ?::uuid AND state = 'running'`, with no `package`);
  - `app/Contexts/Organisation/Application/Import/ImportRunLifecycle.php:66-74`, where `end(ImportLease $lease, string $run, …)` passes `$lease->organisation` but never `$lease->package`;
  - the port `ImportRunStore::end(TenantId, string $run, …)` has no package parameter.
- **Evidence:**
  - `protect` proves ownership of the **lease's** (O, P1) lock, but the UPDATE accepts any run id of organisation O.
  - A run holding the lock of `pkg-1` can therefore end a `running` run of `pkg-2` while another process legitimately owns `pkg-2`'s lock.
  - The trigger allows it, because it checks only the state transition.
- **Consequence:** the invariant holds literally (the executing backend owns *a* lock), but the write targets a package whose lock it does not own. This is the same class of hazard the CAS was introduced to prevent. Today nothing reaches it: run ids are server-generated UUIDs and there is no production caller. Step 4/5 code will pass run ids around.
- **Recommendation:** add `AND package = ?` bound to `$lease->package` (port signature `end(TenantId, string $package, string $run, …)`). Pin it with a PostgreSQL test: process 1 holds `pkg-1`, process 2 holds `pkg-2` with a `running` run, and process 1's `end` on that run returns `false` and changes nothing.
- **Blocks acceptance:** no. Fix test-first before Step 4/5 use `end`.

### S5S3-2 — MINOR — `protect` does not verify that the operation left its transaction intact
- **Source:** `app/Contexts/Organisation/Infrastructure/Import/PostgresSessionImportLock.php:79-82`.
- **Evidence:**
  - After `$operation()`, `protect` calls `$db->commit()` unconditionally.
  - In Laravel 12, `commit()` with `transactionLevel() == 0` issues no COMMIT and sets the counter to `max(0, -1) = 0` without an error (`Concerns/ManagesTransactions.php`, `commit`).
  - Suppose an operation commits or rolls back the outer transaction itself (`$db->commit()`, `$db->rollBack()`, or a `DB::transaction` misuse that ends the outer level). Every statement it runs afterwards is then **outside** the protected transaction. Outside a transaction, Laravel *does* silently reconnect (`Connection::handleQueryException` → `tryAgainIfCausedByLostConnection`), so such a statement could run on a new backend **without the lock**, and `protect` would still return normally.
  - In the opposite case, an operation that leaves a nested level open makes `protect` commit only the savepoint and return with a transaction still open.
- **Consequence:** the invariant depends on every future operation (Step 5's row writes) being well behaved. Today's operations (`interruptStale`, `open`, `end`) are single statements and safe.
- **Recommendation:** after `$operation()`, require `$db->transactionLevel() === 1`. Otherwise abandon (rollback or disconnect) and throw a `LogicException`, so that nothing is reported as success. Add tests for an operation that commits and an operation that leaves a nested level open.
- **Blocks acceptance:** no. Fix before Step 5 places multi-statement operations inside `protect`.

### S5S3-3 — MINOR — the verification-error branches of `protect` are untested
- **Source:** `PostgresSessionImportLock.php:65-69` (BEGIN throws → `ImportLockLost`) and `:71-75` (the proof statement throws → `ImportLockLost`).
- **Evidence:**
  - No test makes BEGIN fail with a non-lost-connection error, or makes the proof statement itself throw.
  - O10 (evidence 11) plants only "proof **false**, operation proceeds".
  - In `test_session_loss_is_detected…` the BEGIN is silently redone on a new backend and the proof *returns false*. It does not throw.
  - So a fault that turns the `catch` at line 73 into "assume held" (or swallows it), or that lets the operation run after a BEGIN failure, would pass the whole suite.
- **Consequence:** the Principal-listed requirement "verification failure prevents write" is covered only for a negative proof result, not for an errored proof.
- **Recommendation:** a PostgreSQL test with a `beforeExecuting` hook (the pattern the release test already uses) that throws on the `pg_locks` statement. Assert `ImportLockLost`, operation not run, 0 run rows, transaction level 0. Optionally a unit-level fake connection for the BEGIN branch.
- **Blocks acceptance:** no (test-only condition).

### S5S3-4 — OBSERVATION — `acquire`/`release` read through the read PDO by default
- **Source:** `PostgresSessionImportLock.php:53` and `:93` (`selectOne(...)` with the default `$useReadPdo = true`).
- **Evidence:**
  - Outside a transaction, `Connection::getReadPdo()` returns a separate read PDO if the connection has a `read` configuration.
  - The lock would then be taken and released on the read backend, while the proof (inside a transaction) always runs on the write PDO.
  - I found no `read`/`sticky` configuration in Platform's connection factory (`grep` over `app/Contexts/Platform/Infrastructure`), so today there is one PDO.
- **Consequence:** if a read/write split were ever configured, every protected write would fail closed with `ImportLockLost`. This is safe but unusable. It is never unsafe.
- **Recommendation:** pass `useReadPdo: false` (or use `$db->getPdo()`-bound statements) for `acquire` and `release`.

### S5S3-5 — OBSERVATION — the proof does not check the lock mode or level
- **Source:** `PostgresSessionImportLock.php:39-41` (`HELD_HERE`).
- **Evidence:** the predicate checks `locktype`, `granted`, `pid`, database, `classid`/`objid`/`objsubid = 1`, but not `mode = 'ExclusiveLock'`. Two other locks would therefore satisfy it if taken by the same backend on the same key: a **shared** advisory lock (`pg_advisory_lock_shared`), or a **transaction-level** one (`pg_advisory_xact_lock`).
- **Consequence:** none today, because no code takes such a lock on the `organisation:s5-import:` namespace. Residual hardening only.
- **Recommendation:** add `AND l.mode = 'ExclusiveLock'`.

### S5S3-6 — OBSERVATION — release outcome on the throwing path; shared-session scope of `SessionEnded`
- **Source:** `ImportRunLifecycle.php:45-53`; `PostgresSessionImportLock.php:94-97`.
- **Evidence:**
  - When the body throws, `finally` still releases (tested, O5), but the verified `LockRelease` is discarded, because `LockedRun` is never built and the body's exception propagates.
  - Guide 09 and the class docblock say the lifecycle "ALWAYS release[s] … and report[s] the verified release outcome". It is reported only on the normal path.
  - Separately, `SessionEnded` disconnects the routed connection. That frees **every** lock of that session, including the lock of another package run concurrently in the same PHP process, which then gets `ImportLockLost` on its next protected write.
- **Consequence:** both effects fail safe. The first is a documentation imprecision and a small observability gap.
- **Recommendation:** state both in guide 09. If Step 5's report needs it, attach the release outcome to the propagated failure.

### S5S3-7 — OBSERVATION — "a failed commit … ends the session" is overstated
- **Source:** guide 09 "Pitfalls" bullet 3; evidence 11 "Disclosed limits" 1; `PostgresSessionImportLock.php:103-113`.
- **Evidence:**
  - In Laravel 12, `commit()` throws before decrementing the counter, so `abandon` calls `rollBack()`. `performRollBack` rolls back only if `$pdo->inTransaction()`.
  - When the server is alive and has refused the COMMIT (for example a deferred constraint), the transaction is already over. The rollback is a no-op, the counter resets, and the **session and its lock survive**.
  - Only when the connection is broken does the rollback throw, leading to `disconnect()`.
- **Consequence:** the behaviour is correct and arguably better than documented. Only the wording is overstated.
- **Recommendation:** reword the guide and evidence: "a failed commit on a broken connection, or a failed rollback, ends the session".

### S5S3-8 — OBSERVATION — the Step 3.2 name comparison is not checkable from the record
- **Source:** evidence 11 "Regression"; evidence 10 lines 63-66; PBDIGIT-432.
- **Evidence:**
  - Evidence 10 records counts and categories but no test names.
  - PBDIGIT-432 lists per-file counts (2/5/2/1/4 + 1 timing), not names.
  - The 15 names in evidence 11 match those **per-file counts exactly**, but "identical to the Step 3.2 full run, none added and none gone" rests on an unpersisted log.
  - My own full run is reported in §16.
- **Recommendation:** persist the failure name list (from the harness `suite.txt`) in PBDIGIT-432, or in the evidence folder, for future comparisons.

### S5S3-9 — ACCEPTED DEVIATION — a new migration file
- **Source:** `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_11_30_500400_create_organisation_import_runs.php`.
- **Evidence:**
  - Plan §10 lists one migration (`…500300…`). D-460 (a) explicitly decided a **new** file and left the accepted 3.2 migration unchanged.
  - The diff confirms `…500300…` is untouched.
  - The deviation is disclosed in the migration docblock, guide 09 and evidence 11.
- **Blocks acceptance:** no.

### S5S3-10 — OBSERVATION — file-level additions beyond plan §10's list are not flagged
- **Source:** plan §10 ("A path outside this list is a stop condition"); evidence 11 "Files".
- **Evidence:** §10 names `Ports/{…, ImportLock}`, `PostgresSessionImportLock` and `RunState` for this step. These files are not named:
  - Application: `ImportRunLifecycle`, `LockedRun`, `FailureClass`, and the ports `ImportLease`, `ImportLockLost`, `LockRelease`, `ImportRunStore`, `ImportRunRecord`, `FailureClassifier`;
  - Infrastructure: `PostgresImportRunStore`, `RoutedImportRunStore`, `SqlStateFailureClassifier`.

  All of them lie in the planned directories and tiers (Application R2, Infrastructure R1), inside Organisation. They are what §6.2 (run history, CAS, exception policy) needs, and Step 3.2 set the same precedent with its port exceptions. Evidence 11 lists them but does not call them a deviation.
- **Recommendation:** the Principal records them as within the plan's intent (or as an accepted deviation) when deciding on 3.3. Future evidence names file-level additions explicitly.

### S5S3-11 — OBSERVATION — a loose pin in the session-loss-after-proof test
- **Source:** `tests/Feature/Contexts/Organisation/Import/PostgresImportRunLockTest.php:283-285`.
- **Evidence:**
  - The write's classification is asserted as `Fatal` **or** `Transient`.
  - The binding assertions (0 rows written; the next `protect` throws `ImportLockLost`) are strong. O3 demonstrates the hazard, and I did not re-plant it.
  - The loose pin is disclosed in evidence 11 (the 57P01 correction).
- **Recommendation:** none required. If the class matters to Step 5's waiting policy, pin the exact class observed (57P01 → Fatal).

### S5S3-12 — OBSERVATION — the worktree is not clean
- **Source:** `bootstrap/cache/services.php` (uncommitted).
- **Evidence:** the diff is a regenerated provider manifest (it adds `GovernanceOrganisationalServiceProvider` and `OrganisationServiceProvider` to the list and renumbers). It is not part of `494fd4fcd`.
- **Recommendation:** discard or regenerate before the next commit. Do not commit it as part of a story.

### S5S3-13 — OBSERVATION — one harness connection error in the full-suite run
- **Source:** this review's full run (§16): `RoutedGovernanceStoreTest::test_a_command_through_the_production_wiring_records_in_the_routed_organisation_only` → `IsolatedDatabaseRefused: [connection_failed] Could not read current_database()` (the isolation guard in set-up).
- **Evidence:**
  - The default suite does not include the Organisation directory, so no Step 3.3 test ran there.
  - The Governance directory re-run alone passes (105 tests, OK).
  - Evidence 11's full run had 0 errors.
- **Consequence:** this looks like environmental flakiness of the harness, not a regression.
- **Recommendation:** none for 3.3. If it recurs, record it under PBDIGIT-432 or a new backlog item.

## 6. The lock invariant (verified)

1. **Proof position.**
   - `protect` refuses when `transactionLevel() > 0` (LogicException, tested).
   - Then `beginTransaction()`, and then, as the first statement, `HELD_HERE` with `pid = pg_backend_pid()`.
   - Then the operation, then `commit`.
2. **Laravel 12.72 behaviour** (vendor verified):
   - `Connection::handleQueryException` (`:972-981`) rethrows when `transactions >= 1`, so there is no reconnect between the proof and the write.
   - `ManagesTransactions::handleBeginTransactionException` reconnects on a lost connection and re-issues BEGIN, so BEGIN can land on a new backend, where the proof then fails.
   - `setPdo` resets `transactions = 0` and `disconnect` calls it, so the counter reset claimed in the guide holds.
   - Inside a transaction, `getReadPdo()` returns the write PDO, so the proof and the write share a backend (see S5S3-4 for outside).
3. **Session loss** after acquire is rejected by the proof (tested). Loss after the proof makes the write throw (tested, with O3 as the counter-proof).
4. **Outer-transaction refusal:** `acquire` and `protect` both refuse; `protect` is tested.
5. **The lease carries no authority:** a forged lease (another session holds the lock) and a released lease are both refused (tested). No PHP lock state exists; `ImportLease` is a readonly pair.
6. **Key** (`keyName`, `:116-119`; SQL `:38-41`):
   - deterministic `hashtextextended(text, 0)`;
   - namespace `organisation:s5-import:`;
   - organisation lower-cased per §6.7, package verbatim;
   - the 64-bit key split as `classid = (k >> 32) & 0xFFFFFFFF`, `objid = k & 0xFFFFFFFF`, `objsubid = 1`, which is PostgreSQL's representation of a `bigint` advisory key.

   The package shape (`^[A-Za-z0-9._-]{1,64}$`, 3.2 migration) excludes `:`, and O is a fixed-format UUID, so the text is unambiguous. A hash collision can only make an unrelated (O′, P′) refuse or serialise. It cannot grant, because the proof checks the same 64-bit key on the executing backend. Note that a collision would also *pass* the proof for a backend holding the colliding key; that grants nothing it does not already exclusively hold, so the plan §14 statement stands. Plan §6.2 writes `O` without `lower()`; §6.7 requires lower case, and the implementation follows §6.7 (consistent, documented).
7. **Same-session re-entrancy:** acquisition is one statement, `CASE WHEN held-here THEN false ELSE pg_try_advisory_lock END`. It is tested, and fault O6 is caught.
8. **Routing:** both adapters obtain the connection via Platform's published `RoutedOrganisationConnection` (`ContainerRoutedOrganisation::connectionFor` returns the routed context's single connection and refuses other organisations; tested).

**Conclusion:** the invariant holds, with the defence-in-depth gaps S5S3-1 and S5S3-2.

## 7. Session loss
- The silent reconnect at BEGIN is covered (`test_session_loss_is_detected…`: `ImportLockLost`, 0 rows, the lock gone, process 2 can acquire).
- Loss right after the proof is covered (`DB::listen` kills the backend after the `pg_locks` statement: the write throws, 0 rows, the next `protect` → `ImportLockLost`).
- Release after loss is covered (`NotHeld`, process 2's lock untouched).
- A crashed run is covered (process 2 terminated → the next run interrupts it; the crashed run's `end` → `ImportLockLost`).
- **Gap:** an errored proof is not covered (S5S3-3).

## 8. Release
- Normal release → `Released` (tested; holders empty).
- Not held → `NotHeld` (tested after session loss).
- An unverifiable release → `disconnect()` → `SessionEnded`, and the lock is freed as seen by an independent observer session (tested via `beforeExecuting`).
- `pg_advisory_unlock` acts only on the current session's locks, so another session's lock is never released (tested).
- `release` never throws for database failures. It throws `NotTheRoutedOrganisation` outside routing (disclosed limit 4, a programming error).
- The lifecycle releases in `finally` after a normal and a throwing body (unit and PostgreSQL; O4/O5 caught).
- See S5S3-6 for the throwing-path outcome and the shared-session scope.

## 9. Run lifecycle
- **States:** `RunState` has six states; `opensRun` = running|refused; `canEndAs` only from running to completed / completed-with-waiting / failed / interrupted; a reason exactly for refused/failed. This matches plan §6.2's table. `RunStateTest` pins the strings and the full transition matrix.
- **Database rules** (`…500400…`):
  - the state CHECK;
  - reason ⇔ refused/failed, with a reason shape regex;
  - `ended_at IS NULL` ⇔ running;
  - a partial unique index, one `running` run per (O, P);
  - an FK to `org_import_packages(organisation_id, package)` (the PK, verified);
  - a trigger: INSERT only as running/refused; UPDATE only from running to an end state, with identity immutable; DELETE and TRUNCATE refused.

  All of these are exercised in `test_the_database_keeps_run_history_append_only…` with the exact SQLSTATE and constraint names.
- **CAS:** `UPDATE … WHERE … state = 'running'`, returning `=== 1` (tested; O11 caught, the trigger making a second end an error). Missing package scope: S5S3-1.
- **Stale interruption:** done under `protect` immediately after acquire and before the body (§6.2). Tested on PostgreSQL with a terminated process 2.
- **D-460 (b):** an attempt without the lock returns `LockedRun::refused('run-in-progress')` and writes nothing (unit; PostgreSQL asserts the row count unchanged).
- **D-460 (c):** there are no importer/citation columns; they are deferred to Step 4.

## 10. Exception classification
`SqlStateFailureClassifier` applies, in order:
1. `ImportLockLost` anywhere in the chain → LockLost;
2. `ImportStoreIntegrityFailure` anywhere → Fatal;
3. the first `PDOException`/`QueryException` in the chain: its `errorInfo[0]`, else its code, and only if it has 5 characters → Transient for class `08` or `40001`/`40P01`/`55P03`/`57014`;
4. anything else → Fatal.

This matches plan §6.2 S5V-1 and D-460 F4. Reading through `ImportStoreUnavailable` is tested. `57P01` is Fatal (tested; consistent with the allow-list, which does not name it). The plain `RuntimeException`, `LogicException` and `TypeError` cases, and a wrapper without a database error, are all Fatal (tested). Fault O9 is caught.

The integration point (a run actually consulting the classifier) is Step 4/5's. It is not exercised by 3.3 beyond two PostgreSQL tests that classify real exceptions.

## 11. PostgreSQL tests (against the Principal's list)

| Requirement | Test(s) | Genuine? |
|---|---|---|
| acquire | `test_acquire_takes_the_session_lock…` (pid equals the routed backend, the plan key computed independently by the observer) | yes |
| refusal / concurrency | `test_another_session_is_refused…`, `test_a_concurrent_run…refused and records nothing` | yes (two real backends) |
| independent packages | `test_independent_packages_lock_independently` | yes |
| isolation | `test_the_lock_is_isolated_by_organisation_and_routing` | yes (routing refusal; B's own database) |
| key determinism / namespace / lower case | the acquire test, plus unit `ImportLockKeyNameTest` | yes (O7, O7b, O8 caught) |
| release, normal and exception | the concurrent-run test, `test_the_lock_is_released_after_a_run_that_throws` | yes |
| session termination / session loss / silent reconnect | `test_session_loss_is_detected…`, `…right_after_the_proof…`, the crashed-run test | yes |
| protected-write connection owns the lock | `test_a_protected_operation_runs…on the backend that holds the lock` (pid inside equals the holder, level 1) | yes |
| check on another connection | the forged-lease test (O2 caught) | yes |
| stale flag (no PHP state) | the forged and released lease tests | yes |
| verification failure prevents write | negative proof: yes (O1/O10); errored proof: **no** | partial (S5S3-3) |
| release failure | `test_an_unverifiable_release_ends_the_session…` | yes |
| CAS | `test_ending_a_run_is_compare_and_set_from_running` | yes (package scope missing, S5S3-1) |
| stale run | the crashed-run test | yes |
| unexpected DB error | `test_an_unexpected_database_error…rolls back and fails closed` | yes (an earlier write is rolled back; the lock is kept) |
| transient-only waiting | unit `SqlStateFailureClassifierTest` | yes (unit level; no waiting behaviour exists yet) |

**Determinism:**
- Termination waits up to 1 s (50 × 20 ms) for the backend to disappear, and the release test polls the same way. Both are bounded, and both passed in my run.
- Process 2 is a real second Laravel connection; the observer is a raw PDO session.
- My harness run: 130/130 green, which includes the 19 tests of this file. There were no skips.

## 12. Planted-fault assessment (evidence 11, not re-planted)
- O1–O11 and O7b are plausible and well chosen.
- **O3** (the proof before BEGIN → a write on the silently reconnected backend) is the key demonstration that the design choice matters, and it is consistent with the vendor code I read.
- O7 is candidly reported as caught only by the later unit test.
- O11's "error rather than false" is correctly explained by the trigger.
- The restoration hashes and `grep PLANTED app/ → 0` are recorded. I confirmed there is no `PLANTED` marker in the committed `app/`.
- **Missing faults:**
  - "errored proof treated as held" (S5S3-3);
  - "`end` across packages" (S5S3-1);
  - "the operation commits inside `protect`" (S5S3-2).

  None of these would be caught today.

## 13. Full regression
- The Organisation unit, Organisation PostgreSQL and Architecture figures reproduce evidence 11 exactly (§4).
- In the full default suite, the 15 failures have the same names as evidence 11's list (the PBDIGIT-432 set).
- My run adds one environmental connection error in a Governance test (S5S3-13). That test's directory passes alone, and the suite does not run any Step 3.3 test.

Details in §16.

## 14. Architecture (hexagonal DDD)
- **Domain:** `RunState` is a pure PHP enum, with no imports.
- **Application:** `ImportRunLifecycle`, `LockedRun`, `FailureClass` and the ports import only Organisation Application/Domain types and Shared `TenantId`. `grep` for `Illuminate|Facades|Eloquent|Membership|Identity\` gives **0 hits**. The ports live in `Application/Import/Ports`.
- **Infrastructure:**
  - the adapters use `Illuminate\Database\Connection`/`QueryException`, plus Platform's **published** `RoutedOrganisationConnection` (Infrastructure-to-Infrastructure, D-233 D-1);
  - there are no Membership/Identity references;
  - the SQLSTATE handling lives in Infrastructure (`SqlStateFailureClassifier`), with the port in Application, as F4 asks.
- **Ownership:** all of it is in the Organisation context, and the tables are in the organisation's own database.
- **No production caller:** outside `Organisation/{Application,Infrastructure}/Import` and the provider, `grep` finds no reference. Bindings only.
- **No unrelated refactoring:** the commit is purely additive in `app/`.
- The Architecture suite has 0 failures. The Organisation-filtered architecture tests are OK.

## 15. Migration
- The FK target `org_import_packages (organisation_id, package)` is that table's PK (verified in `…500300…`).
- `down()` is forward-only and throws.
- `CREATE OR REPLACE FUNCTION` is justified in a comment.
- The migration is not in the approval manifest (development/test only, D-288).
- The trigger message was reworded to avoid the `FROM <word>` heuristic of `OrganisationMigrationSetTest`, and the guard is unchanged. I confirmed the guard passes (§4 #3).

## 16. Full default PostgreSQL suite (this review)
**Command:** method #5 (harness, no path).
**Result:** `ERRORS! Tests: 815, Assertions: 20222, Errors: 1, Failures: 15, Deprecations: 1`; suite exit 2.

- **The 15 failures** are, by name, exactly the 15 listed in evidence 11, and they match PBDIGIT-432's per-file counts:
  - `PostgresGroupSizeBoundTest::test_c3_…`;
  - `MembershipThroughRoutingTest` t7, t12;
  - `OrganisationEntryHttpTest` t1, t15 ×3, `identity_unavailable…`;
  - `OrganisationEntryRealBindingsTest` t1, t15;
  - `OrganisationOutboxRelayTest` t6;
  - `OutageAndRecoveryTest` t11 ×3, t18.

  None was added and none is gone.
- **1 error, not present in evidence 11's run:** `RoutedGovernanceStoreTest::test_a_command_through_the_production_wiring_records_in_the_routed_organisation_only`. It raised `IsolatedDatabaseRefused: [connection_failed] Could not read current_database() (QueryException)`. This is the isolation guard of the test's set-up failing to connect, which happens before any test code runs. Assessment (S5S3-13):
  - **The default suite does not contain `tests/Feature/Contexts/Organisation` at all.** `phpunit.membership-pg.xml` defines Membership, Platform, Identity, ReferenceGeography and Governance suites only. So none of Step 3.3's tests, and none of its backend terminations, ran in this suite. Step 3.3's only reach into it is three container bindings that nothing in these suites resolves.
  - **The Governance PostgreSQL directory, re-run alone on a fresh harness, passed:** `OK, but there were issues! Tests: 105, Assertions: 462, Deprecations: 1`, suite exit 0.
  - **Conclusion:** a one-off harness connection failure, not a Step 3.3 regression. The evidence supports this; it does not prove it.

**Regression conclusion:** no Step 3.3 regression. The known PBDIGIT-432 set reproduces exactly, and the Organisation directory, which has to be run separately, is fully green (§4 #4).

## 17. Documentation and evidence
- Guide 09 matches the code, with these exceptions:
  - the "always … report the verified release outcome" wording (S5S3-6);
  - the failed-commit wording (S5S3-7).
- The guide snippets are abridged, but every snippet corresponds to committed code.
- The anonymity/messaging invariants are not touched.
- `00_index.md` maps 09.
- In evidence 11, the RED, GREEN, fault, regression and limits sections are consistent with what I could reproduce. The one unverifiable claim is S5S3-8.
- The story PBDIGIT-433 records 3.3 as implemented and awaiting review, and does not claim acceptance.
- Evidence 11's statement that no EKS briefing was requested is recorded. Checking it is outside this review's scope.

## 18. Limitations of this review
- I planted no faults, so the fault results are taken from evidence 11, checked for plausibility against the code.
- I could not independently confirm test-first ordering, because the RED state is a single commit and the RED results come from evidence 11.
- I did not test a read/write-split connection (S5S3-4), shared or transaction-level advisory locks (S5S3-5), or a COMMIT refused by a live server (S5S3-7). These conclusions come from reading the code and the Laravel vendor source.
- I used one PostgreSQL image (15, pinned digest), and the timing-sensitive waits ran on one machine.
- The full-suite comparison rests on one run on my side (§16).

## 19. Verdict
**ACCEPT WITH CONDITIONS.** I found no BLOCKER or MAJOR. The core lock-ownership invariant, release semantics, run lifecycle, database rules, classifier, layering and D-460 (a)–(c), F4 and F5 are implemented and genuinely tested on real PostgreSQL.

**Conditions** (test-first; before Step 4/5 code relies on the affected surface; they do not require reopening 3.3's design):
1. **S5S3-1:** scope `end` to the lease's package, with a cross-package PostgreSQL test.
2. **S5S3-2:** `protect` refuses to commit unless the operation left exactly its own transaction open, with tests.
3. **S5S3-3:** tests for an errored proof (and a failed BEGIN) leading to `ImportLockLost` with nothing written.

**Recommended, non-conditional:**
- S5S3-4 and S5S3-5 (hardening);
- S5S3-6 and S5S3-7 (documentation wording);
- S5S3-8 (persist the failure names);
- S5S3-10 (the Principal records the file-level additions);
- S5S3-12 (clean the worktree);
- S5S3-13 (watch for a recurrence of the harness connection error).

S5S3-9 is an accepted deviation (D-460 (a)).

## 20. Recommended next step
The Principal decides on Step 3.3 using this report and evidence 11. If accepted with conditions, Session A fixes S5S3-1 to S5S3-3 test-first as a small 3.3 follow-up (or as the first slice of the next authorised step), with the wording fixes folded into guide 09. **This review does not authorise Step 3.4 or 3.5;** they remain gated on a separate Principal act. No merge, push, production migration or deployment is implied.
