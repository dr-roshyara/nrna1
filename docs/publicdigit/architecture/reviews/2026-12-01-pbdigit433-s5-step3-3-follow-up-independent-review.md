# Independent review: PBDIGIT-433 S-5 Step 3.3 review follow-up (`5df4cc501`)

**Reviewer:** an independent, read-only review session. It did not write the code under review. **Date:** 2026-12-01.
**Authority of this document:** evidence and recommendation only. It accepts nothing and authorises nothing; the decision is the Principal's. This verdict does **not** authorise Step 3.4 or 3.5.
**EKS:** no EKS input was received. No briefing was requested, and no hook reminder appeared during this review.

---

## 1. Executive summary

The follow-up `5df4cc501` closes the three conditions of D-461 (S5S3-1, -2, -3) and the D-462 items (S5S3-4, -5, -6, -7, -8, -10). The code changes are small and targeted: 26 insertions and 12 deletions across 5 production files. Each change is pinned by a PostgreSQL test that I ran on the throwaway harness. I checked every claim against the Laravel 12.72 source; they hold:
- `selectOne(..., false)` uses the write PDO;
- `rollBack(0)` rolls the whole transaction back on the PDO;
- `disconnect()` resets the transaction counter.

None of the earlier Step 3.3 guarantees is weakened:
- the proof is still the first statement inside the write's own transaction;
- there is still no reconnect inside a transaction;
- the release semantics, the compare-and-set and the classifier are unchanged.

Reproduced results:
- Organisation unit tests: `OK (411 tests, 811 assertions)`.
- Organisation PostgreSQL directory: `OK, but there were issues! Tests: 137, Assertions: 465, Deprecations: 1`, which is 130 + 7 new tests, with no skips.
- Architecture suite: 72 errors, all of them `SQLSTATE[08006]`, and 0 failures.
- The current file hashes equal the "final hashes" recorded in evidence 12.
- Full default suite: `Tests: 815, Failures: 15`, with 0 errors and 0 skips. The 15 failure names are identical by sorted-name `diff` to evidence 12 §8 (the PBDIGIT-432 baseline). S5S3-13 did not recur, and its cause is still not established (§9).

I found **no BLOCKER and no MAJOR**. There are two **MINOR** findings, both about the S5S3-2 guard:
- **S5S3F-1:** guide 09 says "everything is rolled back". That is not true when the operation **committed** the protected transaction itself: protect can only refuse to report success, and it cannot undo what the operation committed.
- **S5S3F-2:** the guard checks the transaction **count**, not the transaction's **identity**. An operation that commits and then begins a new transaction gets back to level 1. Laravel may silently redo that new BEGIN on a fresh backend that holds no lock, and protect would then commit it and report success.

There are also four observations (S5S3F-3 to S5S3F-6).

**Verdict: ACCEPT WITH CONDITIONS.** The conditions (§13) are a guide correction (S5S3F-1) and, before Step 4/5 code passes any non-trivial operation to `protect`, a transaction-identity check or an explicit Principal acceptance of the limit (S5S3F-2).

## 2. Reviewed commits and worktree state

| Item | Value |
|---|---|
| Worktree | `../nrna1-s5`, branch `organisation/s5-thin-import-coordinator` |
| HEAD | `5df4cc501` (verified: `git rev-parse HEAD`); the only commit in `494fd4fcd..5df4cc501` |
| Base under review | `494fd4fcd` (Step 3.3), reviewed in `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-step3-3-independent-review.md` (`887bfe139`) |
| Diff | 11 files, +295/−21: 5 production files, 2 test files, guide 09 and its index, evidence 12 and `SHA256SUMS` |
| Worktree | **clean at the start of this review** (`git status --short` empty), so the earlier S5S3-12 drift is not in the commit. **After this review's test runs** the generated `bootstrap/cache/services.php` is modified again: Laravel regenerates the provider manifest when the application boots. This is the same drift as S5S3-12, caused by running tests, not by the follow-up. Because this review is read-only, I left the file as it is; whoever owns the worktree should restore it before the next commit |
| Evidence checksums | `sha256sum -c SHA256SUMS`: 01 to 12 all **OK**. Evidence 11 is unchanged by the commit, as intended |
| Fault restoration | `sha256sum`: `PostgresSessionImportLock.php` = `768f705c17c3422e8a3f…`; `PostgresImportRunStore.php` = `f76f1f74e2c8fd53…`. Both equal evidence 12's "final hashes", and the lock file equals its content at `5df4cc501`. `grep -rn PLANTED app` → 0 |

## 3. Scope

**In scope:**
- the diff `494fd4fcd..5df4cc501`;
- the surrounding Step 3.3 code the diff relies on;
- decisions D-461/D-462 (§11.258/§11.259 of the Organisation strategic discovery record);
- the PBDIGIT-433 story entry;
- the Laravel database layer.

**Out of scope:**
- Step 3.4/3.5;
- re-planting faults (forbidden by the commission);
- the development database.

**Source files inspected:**
- `app/Contexts/Organisation/Infrastructure/Import/PostgresSessionImportLock.php` (whole file)
- `app/Contexts/Organisation/Infrastructure/Import/PostgresImportRunStore.php` (whole file)
- `app/Contexts/Organisation/Infrastructure/Import/RoutedImportRunStore.php` (whole file)
- `app/Contexts/Organisation/Application/Import/ImportRunLifecycle.php` (whole file)
- `app/Contexts/Organisation/Application/Import/Ports/ImportRunStore.php`
- `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php` (bindings)
- `tests/Feature/Contexts/Organisation/Import/PostgresImportRunLockTest.php` (helpers and the 7 new tests), `tests/Feature/Contexts/Organisation/Import/ImportPostgresTestCase.php`, `tests/Feature/Contexts/Organisation/Calendar/OrganisationCalendarPostgresTestCase.php` (connection lifecycle per test)
- `tests/Unit/Contexts/Organisation/Import/ImportRunLifecycleTest.php`
- `developer_guide/organisation/09_s5_step3_3_run_lock_and_lifecycle.md`, `00_index.md`
- `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/12-step3-3-review-follow-up.md`, `SHA256SUMS`
- `vendor/laravel/framework/src/Illuminate/Database/Connection.php` (`selectOne`, `select`, `getPdoForSelect`, `getPdo`, `getReadPdo`, `setPdo`, `disconnect`, `run`, `beforeExecuting`, `executeBeginTransactionStatement`) and `Concerns/ManagesTransactions.php` (`beginTransaction`, `createTransaction`, `handleBeginTransactionException`, `commit`, `rollBack`, `performRollBack`, `handleRollBackException`). Framework version `12.72.0` (`Foundation/Application::VERSION`).

## 4. Methodology (exact commands and actual results)

| # | Command (in `../nrna1-s5`) | Result |
|---|---|---|
| 1 | `git rev-parse HEAD; git status --short; git diff --stat 494fd4fcd 5df4cc501; git diff 494fd4fcd 5df4cc501 -- app tests developer_guide` | HEAD `5df4cc501`, clean, the diff as in §2 |
| 2 | `php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation` | `OK (411 tests, 811 assertions)`. 0 failures, 0 errors, 0 skips, 0 deprecations |
| 3 | `php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture` | `ERRORS! Tests: 469, Assertions: 2863, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`. **0 failures.** Each of the 72 numbered error blocks carries `SQLSTATE[08006]`: no PostgreSQL is reachable outside the harness, so these are environmental, and no other error is present. Identical to evidence 12 §6 |
| 4 | Harness (pinned `postgres:15@sha256:7da5d534…`), path `tests/Feature/Contexts/Organisation` | `OK, but there were issues! Tests: 137, Assertions: 465, Deprecations: 1`; suite exit 0; 5 min 01 s; `system_identifier` printed (isolated cluster). 0 failures, 0 errors, 0 skips. Identical to evidence 12 §6 |
| 5 | Harness, full default suite (no path) | see §9 |
| 6 | `sha256sum` of the two adapters; `sha256sum -c SHA256SUMS`; `grep -rn PLANTED app` | see §2 |
| 7 | `grep` for callers of `ImportRunStore`, `->end(`, `new ImportLease(`; `grep Illuminate\|Facades` over Organisation Application/Domain | see §10 |

Before each harness run I confirmed that no harness container was running (`podman ps` empty). The two harness runs were sequential.

## 5. Per-finding closure assessment

### S5S3-1: `end` scoped to the lease's package: **CLOSED**
- **Code:**
  - The port is now `end(TenantId, string $package, string $run, …)` (`Ports/ImportRunStore.php:22-26`).
  - The UPDATE binds `organisation_id = ? AND package = ? AND run_id = ?::uuid AND state = 'running'` (`PostgresImportRunStore.php:49-56`).
  - `RoutedImportRunStore` forwards it unchanged (`:32-35`).
  - `ImportRunLifecycle::end` passes **`$lease->package`** (`ImportRunLifecycle.php:74`), so the package comes from the lease, not from a caller argument. The lease is also what `protect` proves ownership for: the same `keyName($lease->organisation, $lease->package)`. The proven key and the written package are therefore the same identity.
- **Alternate paths:**
  - `grep` finds no caller of `ImportRunStore::end` other than `ImportRunLifecycle::end` and the routed wrapper. `ImportRunStore` is container-bound (`OrganisationServiceProvider.php:73`), but nothing outside the lifecycle resolves it.
  - The port remains callable directly, outside `protect`, by future code. That was true before the follow-up and holds for `open`/`interruptStale` too. It is the general rule that run writes go through the lifecycle, not a bypass of the package binding.
  - `ImportLease` can be constructed by anyone, but a forged lease authorises nothing: the proof checks the executing backend, as already tested in 3.3.
- **Test:** `test_a_lease_of_one_package_cannot_end_a_running_run_of_another_package` (`PostgresImportRunLockTest.php:434`).
  - Process 2 holds `pkg-2` and opens a running run.
  - Process 1, with `pkg-1`'s lease, calls `end` on that run. It gets `false`, and the run is still `[Running]`.
  - This is exactly the test the review asked for. The unit fake now marks `:WRONG-PACKAGE` for any package other than `pkg-1`, and `ImportRunLifecycleTest.php:115` asserts the exact `end:completed:protected` sequence, so passing a wrong package would also fail at unit level.

### S5S3-2: `protect` refuses unless exactly its own transaction remains: **CLOSED as specified, with two residuals (S5S3F-1, S5S3F-2)**
- **Code (`PostgresSessionImportLock.php:83-96`, `:113-123`):**
  - After `$operation()` returns, `transactionLevel() !== 1` throws a `LogicException` *before* `commit()`.
  - The `catch` calls `abandon`. `abandon` returns at level 0; otherwise it calls `rollBack(0)`, and if that throws it calls `disconnect()`.
- **Laravel 12.72 (verified):**
  - `rollBack(0)` at level ≥ 1 → `performRollBack(0)` → `$pdo->rollBack()` if `inTransaction()`. This rolls back the whole transaction, including savepoints, and sets the counter to 0.
  - At level 0, `rollBack(0)` returns at once (`$toLevel >= $this->transactions`), and `abandon` returns even earlier.
  - `disconnect()` → `setPdo(null)` sets `$this->transactions = 0`.
- **Same connection:**
  - `transactionLevel()` is read on the same `Connection` object `$db` that ran BEGIN and the proof.
  - `RoutedImportRunStore` gets its connection from the same `RoutedOrganisationConnection::connectionFor`, which returns the routed context's single connection (3.3 review §6.8). So the counter describes the transaction that the protected writes ran in.
  - A write the operation makes on any other connection object is covered neither by the proof nor by this guard. That was already so in 3.3, by design.
- **A rollback failure cannot lead to an unproven later operation:**
  - If the rollback throws for a non-lost-connection reason, `handleRollBackException` rethrows *without* resetting the counter. `abandon` then disconnects, and that resets it.
  - The next `protect` opens a new transaction, and `reconnectIfMissingConnection` creates a new backend. That backend holds no lock, so the proof answers false and raises `ImportLockLost`.
  - Every `protect` proves anew, and no PHP-side state carries authority from one call to the next.
- **No weakening of the session lock:**
  - The guard only adds a refusal path before COMMIT.
  - Rolling back does not release a session-level advisory lock. `test_an_operation_that_leaves_a_nested_transaction_open_is_rolled_back_and_refused` asserts that the lock is still held by the same pid afterwards.
  - Only the disconnect path loses the lock, which fails safe and is unchanged from 3.3.
- **Behaviour by operation type:**
  - **Nested level left open:** fully rolled back (tested: 0 run rows, level 0, lock held).
  - **The operation rolled back:** refused, level 0 (tested).
  - **The operation committed:** refused, level 0 (tested), but **whatever it committed stays committed**. That includes any later statement it ran in autocommit, possibly on a silently reconnected backend. The code comment ("never report success") is accurate. Guide 09 ("everything is rolled back") is not; see S5S3F-1.
  - **The operation committed and then began a new transaction:** not detected; see S5S3F-2.
- **No new hazard:** the `LogicException` propagates through `underLock`'s `finally` (release still runs) and is classified as `Fatal` by the existing classifier. This is correct: it is a programming error, not a transient one.

### S5S3-3: errored proof and failed BEGIN tested: **CLOSED**
- **`test_an_errored_ownership_proof_is_lock_lost_and_nothing_runs` (`:484`):**
  - A `beforeExecuting` hook throws on any SQL containing `pg_locks`. It is registered *after* `acquire`, whose statement also contains `pg_locks`.
  - In Laravel 12, `run()` invokes the hooks before executing, outside the `QueryException` wrapping, so the `RuntimeException` reaches `protect`'s inner `catch` (`:77-79`) and becomes `ImportLockLost` with that cause.
  - The test asserts: the cause message, the operation not run, level 0, and 0 run rows (counted by the independent observer PDO).
  - The hook cannot leak into other tests: the base case establishes fresh contexts per test and disconnects every connection in `tearDown`.
- **`test_a_failed_begin_is_lock_lost_and_nothing_runs` (`:509`):**
  - The test replaces the PDO with a `PDO` subclass whose `beginTransaction()` throws `PDOException('planted: BEGIN refused')`.
  - `executeBeginTransactionStatement` calls `getPdo()->beginTransaction()`. The message is not a lost-connection message, so `handleBeginTransactionException` rethrows; `transactions++` is never reached. The result is `ImportLockLost` with that cause.
  - Assertions: operation not run, level 0, 0 rows.
  - The test is deterministic, and it uses an in-memory SQLite PDO only as a carrier for the throwing method.
- **Both tests passed at RED (disclosed).** That is expected, because they pin behaviour that already existed. Their sensitivity rests on the planted faults P3a/P3b, which I did not re-plant (§8). The disclosure is honest and does not pretend there was a RED.
- **"Invalid result" untestable:** reasonable. The proof `SELECT EXISTS(...) AS held FROM k` over a one-row CTE always returns exactly one boolean row. By code reading, an absent row would be a property read on `null` *inside* the `try`, so it either throws (and is caught) or yields `null` → `false`. Both fail closed. A unit test with a fake connection could pin this, but it is not required.

### S5S3-4: acquire/release on the write PDO: **CLOSED**
- `acquire` (`:57-58`) and `release` (`:103`) pass `false` as the third `selectOne` argument.
- Laravel 12.72: `selectOne($q, $b, $useReadPdo)` → `select` → `getPdoForSelect($useReadPdo)` → `$useReadPdo ? getReadPdo() : getPdo()`. So `false` is the write PDO.
- The proof (`:76`) keeps the default `true`. That is correct, because `getReadPdo()` returns `getPdo()` whenever `transactions > 0`, and the proof always runs inside the transaction.
- **Test `:532`:**
  - The test builds a connection `s5_split` with `read`/`write` host arrays (same host) and `sticky=false`.
  - Laravel's factory then creates two separate PDOs. The test asserts `getPdo() !== getReadPdo()`; two PDO objects are two PostgreSQL sessions. Asserting two different pids would be slightly more direct, but it is not needed.
  - It then asserts: the lock's holder is the writer's pid, `protect` succeeds, the release is `Released`, and the holders afterwards are empty.
  - At RED (evidence 12) the holder was the reader, which is consistent with the old default.
- Residual: the store's `open` uses `selectOne` (read by default) for its `INSERT … RETURNING`. This is safe inside `protect`; see S5S3F-6.

### S5S3-5: exclusive mode required: **CLOSED** (with the wording note S5S3F-4)
- `HELD_HERE` adds `l.mode = 'ExclusiveLock'` (`:42-44`).
- **Same key, same backend, consistent semantics:**
  - `acquire`, the proof and `release` all hash `keyName($organisation, $package)` with `hashtextextended(?, 0)`.
  - `acquire` and `release` run on the write PDO, and the proof runs on the write PDO inside the transaction, so all three use the same backend session.
  - `pg_try_advisory_lock(bigint)` takes a session-level lock in `ExclusiveLock` mode, which the proof now requires. `pg_advisory_unlock(bigint)` releases exactly that.
- **No legitimate case broken:**
  - The only lock the code takes is the exclusive session lock, and it matches.
  - The re-entrancy guard in `acquire` now ignores a shared lock held by the same session. That session would then also take the exclusive lock (a backend's own locks do not conflict). This is correct: a shared lock is not a run.
- **Test `:556`:** the routed session takes `pg_advisory_lock_shared` on the key, and `protect` with a matching lease raises `ImportLockLost`. If the operation ran, its `self::fail` would propagate as a non-`ImportLockLost` error and fail the test. At RED the shared lock authorised the operation (evidence 12).
- The guide note about transaction-level exclusive locks is accurate, but it is incomplete as a justification for D-462's "EXCLUSIVE **session** lock". See S5S3F-4.

### S5S3-6: release outcome on the throwing path; shared-session scope: **CLOSED in the guide, residual in a docblock (S5S3F-3)**
- Guide 09 now states both points (lines 113-114).
- The class docblock of `ImportRunLifecycle` (`:17-20`) still says "ALWAYS release … and report the verified release outcome". That is the very wording the 3.3 review cited.

### S5S3-7: commit-failure wording: **CLOSED**
- The guide distinguishes four cases: a COMMIT refused by a live server, a broken connection, an unknown COMMIT outcome, and lock loss by session termination.
- The live-server case matches the Laravel source: `commit()` throws from `getPdo()->commit()` before the counter changes, and `performRollBack(0)` is a no-op when `!inTransaction()`. The guide honestly marks it as untested.
- Evidence 11 is not rewritten. The correction is made in evidence 12 §2 instead, which is the right handling of history.

### S5S3-8: baseline failure names persisted: **CLOSED** (verification in §9)
- Evidence 12 §8 lists 15 fully qualified names.
- They match the 3.3 review's §16 list by class and test (t7, t12, t1, t15 ×3, `identity_unavailable…`, t1/t15 real bindings, t6, t11 ×3, t18, and `test_c3_…`). They also match PBDIGIT-432's per-file counts.
- Evidence 12 states the comparison was a sorted-name diff. I could not see that diff, but I compared the names myself against my own run (§9).

### S5S3-10: file additions recorded: **CLOSED**
- Evidence 12 §9 lists every Step 3.3 addition with a reason and cites D-461's recording.
- Evidence 12 §10 lists the follow-up's changed files. I confirmed with `git diff --stat` that it adds **no** new files.

### S5S3-13: Governance harness connection error: **kept open, not dismissed (correct)**
- Evidence 12 §7 says the error did not recur in its run and that its "cause is still **not established**; this run's absence of it is not proof of a cause". This is consistent with D-462.
- My own full run is reported in §9.

## 6. New findings

| ID | Severity | Title | Blocks closing 3.3? |
|---|---|---|---|
| S5S3F-1 | MINOR | Guide 09 overstates the S5S3-2 guard: "everything is rolled back" | No; condition C1 (documentation) |
| S5S3F-2 | MINOR | The S5S3-2 guard checks the transaction count, not its identity: commit-then-begin passes | No; condition C2 before Step 4/5 operations |
| S5S3F-3 | OBSERVATION | `ImportRunLifecycle` docblock still claims the release outcome is always reported | No |
| S5S3F-4 | OBSERVATION | D-462's "exclusive *session* lock" is met by the proof's position, not by the predicate; the guide does not say why | No |
| S5S3F-5 | OBSERVATION | No test pins the "operation committed its own writes" case | No (covered by C1 or C2) |
| S5S3F-6 | OBSERVATION | `PostgresImportRunStore::open` reads its `RETURNING` through the default (read) PDO | No |

### S5S3F-1: MINOR: guide 09 overstates the guard
- **Source:** `developer_guide/organisation/09_s5_step3_3_run_lock_and_lifecycle.md:59`: "That is refused with a `LogicException`, everything is rolled back, and nothing is reported as done." Evidence 12 §2 says "`abandon` rolls back **every** level", and D-461 says "else rolls back fully and refuses".
- **Evidence:**
  - An operation that calls `$db->commit()` at level 1 makes Laravel issue a real `COMMIT` on the PDO (`ManagesTransactions::commit`, `transactionLevel() == 1`). Its writes up to that point are durable. They ran under the proof, so the invariant held for them.
  - Any statement it runs afterwards runs in autocommit. Outside a transaction Laravel may silently reconnect, so such a statement may commit on a backend that holds no lock.
  - `protect` then finds level 0, throws, and `abandon` returns at once, because there is nothing to roll back.
  - The same holds for an operation that calls `rollBack()` and then writes.
  - The code comment (`PostgresSessionImportLock.php:85-86`, "never report success") is accurate. The guide sentence is not.
  - The `commit` branch of the test runs no writes, so the suite does not show this (S5S3F-5).
- **Consequence:** a Step 5 implementer reading the guide could believe that `protect` *prevents* an operation's self-committed writes. It only *detects* the misuse and refuses to report success. For the misuse cases, the guard is detective, not preventive.
- **Recommendation:** reword the guide: "an operation that left a nested level open is rolled back completely; an operation that committed or rolled back the protected transaction cannot be undone: anything it committed (including later autocommit statements, possibly on a reconnected backend without the lock) stays committed; `protect` only refuses to report success." Record the correction in the next evidence, not by rewriting evidence 12.
- **Blocks:** no. Condition C1.

### S5S3F-2: MINOR: count, not identity
- **Source:** `PostgresSessionImportLock.php:84` (`if ($db->transactionLevel() !== 1)`).
- **Evidence (Laravel 12.72 source):**
  - Suppose an operation calls `$db->commit()` (level 1 → 0, real COMMIT) and then `$db->beginTransaction()`. At level 0, `createTransaction()` runs `executeBeginTransactionStatement()`, and on a lost-connection error `handleBeginTransactionException` **reconnects and re-runs BEGIN on a new backend**. This is the silent-reconnect behaviour that 3.3's design rests on (caveat A, evidence 08).
  - The level is back to 1, so the guard passes, and `protect` commits the second transaction and returns the operation's result as a protected success.
  - Writes in that second transaction ran **without any proof**. If the session was lost in between, they ran on a backend that does not hold the lock.
  - The same applies to `DB::commit(); DB::beginTransaction();` written inside a helper the operation calls.
  - D-461's wording, "the operation left **exactly its own** transaction open", asks for identity. The implementation checks a PHP counter, which faithfully implements the 3.3 review's recommendation but not the full intent.
- **Consequence:** the invariant "a protected write runs only on the backend that owns the lock" depends again on operations being well behaved in one pattern. Today's operations (`interruptStale`, `open`, `end`) are single statements and unaffected. Step 5's multi-statement row writes are the exposure.
- **Recommendation (one of):**
  - (a) Make the proof statement also return `pg_backend_pid()` and `txid_current()`. Before `commit()`, run one statement on the same connection that checks both are unchanged and the key is still `HELD_HERE`. Refuse otherwise (rollback of the second transaction is possible because it is still open). Add a PostgreSQL test: an operation that commits, begins and writes is refused and its second-transaction write is absent.
  - (b) The Principal records the limit explicitly as accepted, with the rule that operations passed to `protect` never manage transactions. Ideally a test or architecture rule enforces that.
- **Blocks closing 3.3:** no. Condition C2: (a) or (b) before any Step 4/5 code passes a multi-statement or transaction-managing operation to `protect`.

### S5S3F-3: OBSERVATION: residual docblock wording (S5S3-6)
- **Source:** `app/Contexts/Organisation/Application/Import/ImportRunLifecycle.php:17-20`.
- **Evidence:** "then ALWAYS release … and report the verified release outcome". On a throwing body the outcome is not reported (guide 09:113 now says so). D-462 named "the guide and evidence wording", so the docblock is arguably outside the letter of the decision, but it is the same claim.
- **Recommendation:** align the docblock in the next authorised slice that touches the file. No separate commission is needed.

### S5S3F-4: OBSERVATION: "exclusive session lock" is met by position, not by predicate
- **Source:** `PostgresSessionImportLock.php:39-44`; guide 09:56; D-462 ("requires an EXCLUSIVE session lock").
- **Evidence:**
  - The predicate checks `mode = 'ExclusiveLock'`. A transaction-level `pg_advisory_xact_lock` on the same key would also appear as `ExclusiveLock`, which the code comment discloses. To my knowledge `pg_locks` has no column that separates session-level from transaction-level advisory locks; I did not check this on the server.
  - The session-level requirement is still met **by construction**. The proof is the first statement after BEGIN, so no transaction-level lock of the current transaction can exist yet, and those of earlier transactions were released when they ended. The one exception would be a `beganTransaction` listener or `beforeExecuting` hook taking such a lock, which no code does.
  - The comment's statement ("held by this backend it still excludes every other session for as long as the protecting transaction lasts") is true but beside the point.
- **Recommendation:** one sentence in guide 09 stating the by-construction argument. No code change.

### S5S3F-5: OBSERVATION: the committed-writes case is not pinned
- **Source:** `PostgresImportRunLockTest.php:449-463` (the `commit` closure performs no write).
- **Recommendation:** with C1 or C2(a), add a variant in which the operation writes a run row, commits, and then the test asserts the refusal *and* the persisted row (documenting the detective nature), or its absence under C2(a).

### S5S3F-6: OBSERVATION: `open` reads `RETURNING` via the default PDO
- **Source:** `PostgresImportRunStore.php:42-46` (`$this->db->selectOne("INSERT … RETURNING run_id", …)` with the default `useReadPdo = true`).
- **Evidence:** this is safe inside `protect`, because `getReadPdo()` returns the write PDO when `transactions > 0`. It would hit the reader only if the store were called outside a transaction under a read/write split, which no code does and which is already outside the invariant.
- **Recommendation:** none required. Optionally pass `false` for symmetry with S5S3-4.

## 7. DDD / hexagonal assessment
- **Ownership:** all changes are inside the Organisation bounded context, so ownership and the context map are unchanged.
- **Domain:** untouched.
- **Application:** the port signature gains `string $package`, and the lifecycle passes the lease's package. `grep 'Illuminate|Facades'` over `app/Contexts/Organisation/{Application,Domain}` gives 0 hits.
- **Infrastructure:**
  - the SQL and the Laravel `Connection` usage stay in the adapters;
  - the routed wrapper keeps S-3's pattern;
  - Platform is used only through the published `RoutedOrganisationConnection`.
- **No production caller:** outside `Organisation/{Application,Infrastructure}/Import`, only the provider binding references the run store or the lifecycle.
- **Scope:**
  - no Step 3.4/3.5 work, no new files, no migration change, no unrelated refactor;
  - the story entry (`PBDIGIT-433`, Step 3.3 line) records the follow-up as "awaiting the follow-up's independent review" and claims no acceptance.

## 8. Test, regression and planted-fault assessment

**The 7 new tests** (§5) assert the right properties:
- each asserts the refusal *and* the absence of side effects: run rows counted by an independent observer session, transaction level 0, and the lock holder where relevant;
- they are deterministic, with no timing waits added;
- per-test isolation comes from the base case's fresh contexts and full disconnect in `tearDown`.

Two minor test points, neither a finding:
- the split test purges `s5_split` only on the success path, but `tearDown` disconnects every connection anyway;
- the BEGIN test relies on Laravel's lost-connection message list not matching "planted: BEGIN refused", which is true for 12.72.

**RED:** the evidence 12 §3 RED (26 tests, 5 failures with the quoted messages) is consistent with the old code. In each case, the old code produces exactly the quoted failure:
- the cross-package UPDATE matched one row → `true`;
- commit at level 0 was silently accepted → no exception;
- a nested level → only the savepoint was committed → no exception;
- the lock was on the reader;
- a shared lock satisfied the mode-less predicate.

I cannot independently prove the test-first ordering, because RED and GREEN are in one commit.

**Planted faults (not re-planted; assessed from evidence 12 §5):**

| Fault | Plausible detector? | Assessment |
|---|---|---|
| P1: `end` without `package` | the cross-package test | yes: the UPDATE would match and return `true` |
| P2: no level check | the "ends the transaction itself" (×2 closures) and "nested" tests | yes: both fail without the check |
| P2b: abandon rolls back one level | the nested test | yes: `rollBack()` from level 2 rolls back only to the savepoint `trans2`, which undoes the run row, but level 1 stays open, so the test's `transactionLevel() === 0` assertion fails |
| P3a: errored proof assumed held | the errored-proof test | yes: `$ran` would become true |
| P3b: failed BEGIN ignored | the failed-BEGIN test | yes |
| P4: acquire on the reader | the split test | yes (the RED message shows exactly this) |
| P5: no mode filter | the shared-lock test | yes |

- **Restoration:** the current hashes of both adapters equal evidence 12's recorded final hashes (§2), and no `PLANTED` marker remains.
- No fault was planted for S5S3F-2 (commit-then-begin). It would not be caught today.

## 9. Baseline verification (S5S3-8) and full suite

**Command:** methodology #5: the harness with the pinned image and no path (the default `phpunit.membership-pg.xml` suites), run after #4 had finished, with no other harness running. `system_identifier` was printed, so the run was on the isolated cluster.

**Result:** `FAILURES! Tests: 815, Assertions: 20229, Failures: 15, Deprecations: 1`; `suite.exit` = 1.
- **0 errors, 0 skips.**
- Evidence 12 reported 20199 assertions and the 3.3 review 20222. Assertion counts vary between runs of this suite, while the test count (815) is identical. I did not investigate the variation; it does not affect the failure names.

**Verified, by name:**
- I extracted the 15 failure names from this run (`^N) ` lines of `suite.txt`) and the 15 names from evidence 12 §8, sorted both, and ran `diff`. They are **identical**: none added, none gone.
- They also match the 3.3 review's §16 list and PBDIGIT-432's per-file counts.

**Not verified:**
- I did not compare against evidence 11's raw log; only its listed names were available to the 3.3 review.
- I did not re-run the 6 affected files alone.
- I did not investigate the cause of the 15 baseline failures (PBDIGIT-432 owns them).

**S5S3-13:** the Governance isolation-connection error **did not recur** in this run (0 errors). As evidence 12 says, two clean runs do not establish its cause. It remains an **environmental limitation with an unknown cause**, not proven harmless. Note also that the default suite does not contain `tests/Feature/Contexts/Organisation`, so this run exercises the follow-up only through container bindings. The follow-up's own tests ran in #4.

## 10. Limitations (classified)

| Limitation | Classification | Note |
|---|---|---|
| S5S3-13, the Governance isolation-connection error in the 3.3 review's run | environmental limitation, **cause not established** | Not classified as harmless. See §9 for whether it recurred in this review's run |
| A COMMIT refused by a live server leaves the session and lock alive | test limitation | Established from the Laravel source (`commit` throws before the counter changes; `performRollBack(0)` is a no-op when `!inTransaction()`), not by a test |
| Membership's transaction is separate from the Organisation lock | accepted limitation (plan level) and an architectural concern carried to Step 5 | The lock protects Organisation-database writes only. Cross-database consistency depends on Step 5's frozen-intent reconciliation, which does not exist yet and must be reviewed when it does |
| The proof's "invalid result" case is untested | test limitation | It fails closed by code reading (§5, S5S3-3) |
| Commit-then-begin inside `protect` | actual defect (minor, latent) | S5S3F-2 |
| Guard described as preventive in guide 09 | actual defect (documentation) | S5S3F-1 |
| S5S3-11 (loose classification pin) | non-blocking observation | Unchanged; optional under D-462 |
| This review regenerated `bootstrap/cache/services.php` in the worktree by running tests (§2) | environmental side effect, not restored (read-only review) | |
| This review: no faults re-planted; one PostgreSQL image; one machine; test-first ordering not independently provable | review limitation | |

## 11. Verdict

**ACCEPT WITH CONDITIONS.**

D-461's conditions S5S3-1, -2 and -3 and D-462's items S5S3-4 to -8 and -10 are closed in code, tests and documentation, without weakening any Step 3.3 guarantee. There is no BLOCKER and no MAJOR. The two MINOR findings concern the S5S3-2 guard's documentation and its count-based check.

## 12. Conditions (specific, testable, proportionate)
- **C1 (S5S3F-1, documentation):** guide 09 states that `protect` cannot undo what an operation committed itself and only refuses to report success. The correction is recorded in the next evidence file. **Test:** the guide text; optionally the S5S3F-5 test variant. **Timing:** with the next authorised slice; it does not need its own commission.
- **C2 (S5S3F-2):** before any Step 4/5 code passes a multi-statement or transaction-managing operation to `protect`, one of:
  - (a) a transaction-identity check before COMMIT (the backend pid and `txid_current()` captured with the proof, re-checked together with `HELD_HERE`), with a PostgreSQL test in which "commit, begin, write" is refused and leaves no second-transaction write; or
  - (b) an explicit Principal decision accepting the limit, with the rule that protected operations never manage transactions.

**Recommended, non-conditional:** S5S3F-3 (docblock), S5S3F-4 (one guide sentence), S5S3F-6 (optional `false`).

## 13. Principal decision required
1. Accept, accept with conditions, or reject the follow-up (`5df4cc501`), and with it the closure of Step 3.3's conditions.
2. For C2, choose (a) a code fix or (b) an accepted limitation, and its timing (now, or before Step 4/5 use).
3. Whether S5S3-13 remains open under observation (this review's §9 result informs it).
4. **Step 3.4 remains unauthorised.** This review does not authorise it; whether and when to authorise it is a separate act.

## 14. Recommended next step
The Principal decides on this follow-up (§13). If accepted, C1 can be folded into the next authorised slice. C2 must be settled before Step 4/5 code relies on `protect` for non-trivial operations.

**Traceability:** PBDIGIT-433 · D-460, D-461, D-462 · review `2026-11-30-pbdigit433-s5-step3-3-independent-review.md` (`887bfe139`) · commits `494fd4fcd`, `5df4cc501` · evidence `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/11`, `12` · PBDIGIT-432.
