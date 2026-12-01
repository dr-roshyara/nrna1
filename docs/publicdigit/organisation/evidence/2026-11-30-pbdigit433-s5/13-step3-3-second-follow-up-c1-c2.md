# 13: Step 3.3 second follow-up: conditions C1 and C2 of the follow-up review (D-463)

## Scope and authority
- **D-463** (the Principal, 2026-12-01): the follow-up `5df4cc501` is accepted with conditions; **C2 fixed now, test-first (option (a))**; C1 and S5S3F-3 fixed in the same follow-up; S5S3-13 stays open under observation.
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-01-pbdigit433-s5-step3-3-follow-up-independent-review.md` (`c645ce619`).
- **Branch:** `organisation/s5-thin-import-coordinator`, base `5df4cc501`.
- **Ran on:** the isolated harness only (the PBDIGIT-324 guard line was printed); synthetic data.
- **Not authorised:** Step 3.4, 3.5 and Steps 4 to 9; merge; push; deployment; production migration.
- **EKS:** no EKS input was received.

## C2 (S5S3F-2): the proven transaction, not just the level
- **The gap:** an operation that commits and then begins a NEW transaction is back at level 1, so the level check alone passes. Laravel may silently redo that BEGIN on a fresh backend without the lock.
- **The fix** (`PostgresSessionImportLock::protect`):
  - the ownership proof now also returns `pg_backend_pid()` and `txid_current()`;
  - before COMMIT, one statement (on the write connection) requires `pg_backend_pid() = proven pid AND txid_current() = proven txid AND <exclusive lock held here>`;
  - otherwise a `LogicException` ("must leave exactly its own transaction open (the proven transaction or backend changed)"), `rollBack(0)` of whatever is open, and nothing reported as done.
  - **The check runs inside the transaction,** so it and the COMMIT are on the same backend; Laravel never reconnects inside a transaction.

### RED (tests first, against `5df4cc501`)
`Tests: 28, Assertions: 100, Failures: 2`:
1. `test_an_operation_that_commits_and_begins_a_new_transaction_is_refused_and_its_new_writes_rolled_back`: "commit, begin, write was reported as a protected success".
2. `test_a_new_transaction_on_a_silently_reconnected_backend_is_never_committed_as_protected`: "a write on a reconnected backend without the lock was reported as a protected success". **This is the hazard itself, demonstrated on real PostgreSQL:** the operation committed, its backend was terminated, `beginTransaction()` reconnected silently, and the write would have been committed without the lock.

### GREEN
- **Import PostgreSQL directory:** `OK, but there were issues! Tests: 74, Assertions: 230, Deprecations: 1`.

### Planted faults (reverted by copying back the GREEN file; final hash `ce73aa0b81f5c2da…`; `grep PLANTED app/` → 0)
| Fault | Caught by |
|---|---|
| Q1: the identity check ignored | both C2 tests (2 failures) |
| Q2: the backend checked, `txid_current()` ignored | the same-backend "commit, begin, write" test (1 failure). On one backend the pid stays equal, so only the txid detects a new transaction. |

## C1 (S5S3F-1) and S5S3F-3: wording
- **Guide 09:** `protect` cannot undo what an operation committed itself (`$db->commit()`), nor any autocommit statement it ran afterwards, possibly on a reconnected backend without the lock. Those stay committed; `protect` only refuses to report success. **Protected operations must never manage transactions themselves.** Anything still open, including a new transaction the operation began, is rolled back.
- **`ImportRunLifecycle` docblock:** the verified release outcome is reported on the normal path only (S5S3-6).
- **Corrections recorded here, not rewritten in earlier evidence:** evidence 12 §2 (S5S3-2, "rolls back every level") and D-461's wording are accurate for levels left open, but not for an operation's own commit.

## Regression
- **Organisation unit:** `OK (411 tests, 811 assertions)`.
- **Organisation PostgreSQL directory:** `OK, but there were issues! Tests: 139, Assertions: 471, Deprecations: 1`. 0 failures, 0 errors, 0 skips.
- **Architecture suite:** `Tests: 469, Assertions: 2863, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`. **0 failures.** 72 of 72 errors carry SQLSTATE[08006] (no PostgreSQL outside the harness).
- **Full default PostgreSQL suite** (one run): `FAILURES! Tests: 815, Assertions: 20232, Failures: 15, Deprecations: 1`. **0 errors, 0 skips.**
  - **The 15 failure names are identical, by sorted-name diff, to evidence 12 §8** (the PBDIGIT-432 baseline): none added, none gone.
  - **S5S3-13 did not occur** (0 errors). Its cause is still not established; it stays under observation (D-463).

## Files changed
- `app/Contexts/Organisation/Infrastructure/Import/PostgresSessionImportLock.php`
- `app/Contexts/Organisation/Application/Import/ImportRunLifecycle.php` (docblock only)
- `tests/Feature/Contexts/Organisation/Import/PostgresImportRunLockTest.php` (+2 tests)
- `developer_guide/organisation/09_s5_step3_3_run_lock_and_lifecycle.md`
- this evidence and `SHA256SUMS`

**No new production files; no scope beyond D-463.**

## Remaining limitations
- **An operation that commits by itself** can leave committed work that `protect` cannot undo; it is refused, never reported as success. The rule "protected operations never manage transactions" is documented. Enforcing it statically is not part of D-463.
- **The live-server COMMIT-refusal behaviour** rests on the Laravel source (no test), unchanged from evidence 12.
- **Not addressed (observations, not conditions):** S5S3F-4 (session-level versus transaction-level exclusive lock, explained only by the order of statements), S5S3F-5 and S5S3F-6.
- **The lock covers Organisation-database writes only.** Membership's transaction is reconciled by Step 5's frozen intent.
