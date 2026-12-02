# 09: S-5 Step 3.3: the run lock, the ownership proof and the minimum run lifecycle

> **Status:** Step 3.3 of S-5 (PBDIGIT-433), implemented test-first on branch `organisation/s5-thin-import-coordinator` under **D-460**. Development and test only.
> - **Accepted with conditions (D-461).** The conditions S5S3-1 to S5S3-3 and the accepted observations S5S3-4 to S5S3-8 (D-462) are closed by the follow-up described here (evidence 12). That follow-up was accepted with conditions (D-463). Its C2 (transaction identity before commit) and C1 (wording) are fixed in the second follow-up (evidence 13). **Awaiting the Principal's decision on that.**
> - Steps 3.4 and 3.5 are **not authorised by this step**.
>
> **Current status (2026-12-01, Step 3.5 close-out audit, D-468):** Step 3.3 **accepted and closed** (D-464), after two follow-ups (D-461 to D-463) and the carry-over `53a666a8c`. The status lines above are kept as written at the time. Step 3 as a whole awaits its close-out review; Steps 4 to 9 are not authorised.

## Purpose
Only one run of a package (O, P) may execute at a time. More strictly: **a protected S-5 write runs only when the PostgreSQL backend executing it owns the (O, P) lock.** Step 3.0 proved why this needs care: after a lost session, Laravel silently reconnects, and the advisory lock is gone with the old session (caveat A, evidence 08).

## Where it fits
| Piece | Layer |
|---|---|
| `RunState` (six states and their transitions) | Domain `App\Contexts\Organisation\Domain\Import` |
| `ImportRunLifecycle`, `LockedRun`, `FailureClass` | Application `…\Application\Import` |
| Ports: `ImportLock`, `ImportLease`, `ImportLockLost`, `LockRelease`, `ImportRunStore`, `ImportRunRecord`, `FailureClassifier` | Application `…\Application\Import\Ports` |
| `PostgresSessionImportLock`, `PostgresImportRunStore`, `RoutedImportRunStore`, `SqlStateFailureClassifier` | Infrastructure `…\Infrastructure\Import` |
| Migration `2026_11_30_500400_create_organisation_import_runs.php` | Organisation's organisation-database set (D-460 (a)) |
| Bindings `ImportLock`, `ImportRunStore`, `FailureClassifier` | `OrganisationServiceProvider` (bindings only; no production caller) |

## Design decisions
| Decision | Source |
|---|---|
| **Session advisory lock** on the routed organisation connection; direct or session-pooled only, never transaction pooling | plan Rev 2.1 §6.2, S5V-5 |
| **Key:** `hashtextextended('organisation:s5-import:' \|\| lower(O) \|\| ':' \|\| P, 0)` | §6.2, §6.7 |
| **The proof is the FIRST statement inside the protected write's own transaction** | D-460 F5; Laravel source (below) |
| **Acquisition refuses a lock this session already holds.** PostgreSQL advisory locks are re-entrant per session. | found in Step 3.3 |
| **A lease authorises nothing; no lock state is kept in PHP** | D-460 F5 |
| **An unverifiable release ends the session** | D-460 F5 ("never claim an unverified release") |
| **An attempt without the lock writes nothing** (`refused (run-in-progress)` as a result only) | D-460 (b) |
| Importer and cited part are **not** on the run yet | D-460 (c): Step 4 |
| **Exceptions:** lock lost first, then integrity failure (fatal), then the allow-listed SQLSTATE of the underlying database error | D-460 F4; §6.2 S5V-1 |

### Why the proof must be inside the transaction (Laravel 12 source)
- **`Connection::handleQueryException`:** if `$this->transactions >= 1`, the exception is thrown and **never retried**. Inside a transaction there is no silent reconnect.
- **`ManagesTransactions::handleBeginTransactionException`:** on a lost connection it `reconnect()`s and **re-issues BEGIN on a new backend**.

**Hence the order:**
1. BEGIN (possibly on a new backend);
2. the proof on that same backend;
3. the operation.

If the session dies after the proof, the write throws instead of running elsewhere. Planted fault O3 (the proof before BEGIN) shows the hazard is real: the write then landed on the silently reconnected backend, **without the lock**.

## How it works
```php
// PostgresSessionImportLock::protect (abridged)
$db->beginTransaction();                                  // may reconnect: the proof below then fails
$proof = $db->selectOne(KEY . 'SELECT ' . HELD_HERE . ' AS held, pg_backend_pid() AS pid, txid_current() AS tx FROM k',
    [keyName($o, $p)], false);                            // write connection; captures WHICH backend and transaction
if (!$proof->held) throw new ImportLockLost(...);         // nothing ran
$result = $operation();                                   // same transaction, same backend
if ($db->transactionLevel() !== 1) throw new LogicException(...);              // S5S3-2
$same = $db->selectOne(KEY . 'SELECT (pg_backend_pid() = ? AND txid_current() = ? AND ' . HELD_HERE . ') AS same FROM k',
    [keyName($o, $p), $proof->pid, $proof->tx], false)->same;                  // C2: still the PROVEN transaction
if (!$same) throw new LogicException(...);                // rolled back what is open; nothing reported as done
$db->commit();
```
- **`HELD_HERE`** checks `pg_locks` for:
  - `locktype = 'advisory'` and `granted`;
  - **`pid = pg_backend_pid()`**;
  - **`mode = 'ExclusiveLock'`** (S5S3-5: a shared lock on the key is not ownership);
  - this database;
  - `classid` / `objid` equal to the key's two 32-bit halves, with `objsubid = 1`.
- **After the operation, `protect` requires two things before it commits:**
  1. `transactionLevel() === 1` (S5S3-2, D-461);
  2. **the proven transaction itself:** the same backend (`pg_backend_pid()`) and the same `txid_current()` captured with the ownership proof, still holding the exclusive lock (C2 / S5S3F-2, D-463). Level 1 alone cannot tell an operation that committed and began a NEW transaction, possibly on a silently reconnected backend without the lock.

  Either violation is refused with a `LogicException`, and nothing is reported as done.
  - **What can be undone:** anything still in an open transaction, including a new transaction the operation began, is rolled back (`rollBack(0)`).
  - **What cannot (C1 / S5S3F-1):** `protect` cannot undo what an operation committed itself (`$db->commit()`), nor any autocommit statement it ran afterwards, possibly on a reconnected backend without the lock. That stays committed; `protect` only refuses to report success. **Protected operations must therefore never manage transactions themselves.**
- **On any exception,** every level is rolled back (`rollBack(0)`). If even the rollback fails, the session is closed, which also resets Laravel's transaction count.
- **`acquire` and `release` run on the WRITE connection** (`useReadPdo: false`; S5S3-4). Under a read/write split, the lock would otherwise sit on the reader while the proof runs on the writer.
- **Ending a run is scoped to the lease's package** (`… AND package = ? AND run_id = ? AND state = 'running'`; S5S3-1, D-461). A run holding one package's lock can never end another package's run; a mismatch changes nothing and answers `false`, like a lost compare-and-set.
- **`release`:** `pg_advisory_unlock` gives `Released` or `NotHeld`. After a lost session, the reconnected backend holds nothing, so another session's lock is never released. If the release statement itself fails, the session is disconnected and the result is `SessionEnded`: PostgreSQL frees every lock of an ended session.

### The run lifecycle
```php
// since S-5 slice 4.3 (D-479, guide 11): every run names its importer and cited part
$inputs = new RunInputs(ActorId::fromString($importer), $resolutionRef, $partRef);   // built (and validated) before the lock
$result = $lifecycle->underLock($o, $package, function (ImportLease $lease) use ($lifecycle, $inputs) {
    $run = $lifecycle->open($lease, RunState::Running, null, $inputs);
    // … Step 5 executes rows here …
    $lifecycle->end($lease, $run, RunState::Completed, null);       // compare-and-set from `running`
});
// $result->acquired false → refusal 'run-in-progress'; else ->value, ->interrupted, ->release (verified)
```
- **`underLock` runs in this order:**
  1. acquire;
  2. under protection, mark stale `running` runs `interrupted` (§6.2: immediately after the lock, before the checks);
  3. run the body;
  4. in `finally`, release.
- **Database rules on `org_import_runs`:**
  - a run opens only as `running` or `refused`;
  - a `running` run ends only as `completed`, `completed-with-waiting`, `failed` or `interrupted`;
  - at most one `running` run per package (a partial unique index);
  - a reason exactly for `refused` and `failed`;
  - `ended_at` exactly when the run is no longer `running`;
  - a run is never deleted or truncated;
  - a run's package must be a stored package of this organisation (FK).

## Exception classification (`SqlStateFailureClassifier`)
| Chain contains | Class |
|---|---|
| `ImportLockLost` | LockLost (even when a connection error caused it) |
| `ImportStoreIntegrityFailure` | Fatal |
| a database error with SQLSTATE class `08`, or `40001`, `40P01`, `55P03`, `57014` | Transient |
| any other SQLSTATE (including `57P01`, the state a terminated backend reports), or no database error | Fatal |

`ImportStoreUnavailable` keeps the database error as `previous`; the classifier reads through it.

## Testing
- **Unit:** `RunStateTest`, `SqlStateFailureClassifierTest`, `ImportRunLifecycleTest` (fakes), `ImportLockKeyNameTest`.
- **PostgreSQL** (`PostgresImportRunLockTest`, on the harness only):
  - **"Process 2"** is a second Laravel connection with its own backend.
  - **"The observer"** is a raw PDO session that reads `pg_locks` and terminates backends.
  - **A `DB::listen` hook** kills the session right after the proof.
  - **A `beforeExecuting` hook** makes the release statement fail.

## Pitfalls
- **Never take or prove the lock inside an outer transaction.** `acquire` and `protect` refuse it (`LogicException`).
- **Never prove ownership outside the protected write's transaction** (fault O3).
- **Commit failures are not all alike (corrected by S5S3-7, D-462):**
  - **A COMMIT refused by a live server** (e.g. a deferred constraint): the transaction is already over. `abandon`'s `rollBack(0)` is a no-op that resets Laravel's counter, and **the session and its lock survive**. The exception propagates; nothing was committed. (This is established from the Laravel 12 source, `ManagesTransactions::commit` / `performRollBack`, by the independent review. No test exercises it yet.)
  - **A broken connection or a terminated backend:** the rollback throws, so `abandon` disconnects. The session is gone, PostgreSQL has released the lock (**lock loss by session termination**), and the next `protect` raises `ImportLockLost`.
  - **An unknown COMMIT outcome** (the connection broke during COMMIT): the write may or may not be committed. The lock was held for as long as that backend lived, so the invariant holds. The run treats it as a failure; reconciliation belongs to Step 5's frozen intent.
- **The release outcome is reported only on the normal path (S5S3-6).** When the body throws, `finally` still releases, but the exception propagates and the `LockRelease` value is not returned.
- **`SessionEnded` frees every lock of that session,** including another package's lock held by the same PHP process. That run's next protected write gets `ImportLockLost`. This fails safe.
- **A database error from a write on a dying session is `57P01` (Fatal) or class `08` (Transient).** Either way, the next protected operation is refused with `ImportLockLost`.
- **The migration-set guard reads "FROM word" as a table name,** so the trigger's message avoids that wording. The guard was not changed.

**Traceability:** PBDIGIT-433 · D-457, D-459, **D-460** (F4, F5, (a) to (c)), **D-461, D-462, D-463** (review conditions and observations) · plan §6.2, §7 · reviews `docs/publicdigit/architecture/reviews/2026-11-30-pbdigit433-s5-step3-3-independent-review.md` and `…/2026-12-01-pbdigit433-s5-step3-3-follow-up-independent-review.md` · evidence `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/08…13`.
