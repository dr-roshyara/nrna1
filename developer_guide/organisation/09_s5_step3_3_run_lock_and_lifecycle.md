# 09: S-5 Step 3.3: the run lock, the ownership proof and the minimum run lifecycle

> **Status:** Step 3.3 of S-5 (PBDIGIT-433), implemented test-first on branch `organisation/s5-thin-import-coordinator` under **D-460**. Development and test only.
> - **Awaiting the Principal's Step 3.3 review.**
> - Steps 3.4 and 3.5 are **not authorised by this step**.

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
$held = $db->selectOne(KEY . 'SELECT ' . HELD_HERE . ' AS held FROM k', [keyName($o, $p)])->held;
if (!$held) throw new ImportLockLost(...);                // nothing ran
$result = $operation();                                   // same transaction, same backend
$db->commit();
```
- **`HELD_HERE`** checks `pg_locks` for `locktype = 'advisory'`, `granted`, **`pid = pg_backend_pid()`**, this database, and `classid` / `objid` equal to the key's two 32-bit halves with `objsubid = 1`.
- **On any exception,** the transaction is rolled back. If even the rollback fails, the session is closed, which also resets Laravel's transaction count.
- **`release`:** `pg_advisory_unlock` gives `Released` or `NotHeld`. After a lost session, the reconnected backend holds nothing, so another session's lock is never released. If the release statement itself fails, the session is disconnected and the result is `SessionEnded`: PostgreSQL frees every lock of an ended session.

### The run lifecycle
```php
$result = $lifecycle->underLock($o, $package, function (ImportLease $lease) use ($lifecycle) {
    $run = $lifecycle->open($lease, RunState::Running, null);       // Step 4: after its pre-checks (or Refused + reason)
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
- **A failed commit or rollback ends the session,** so the run loses its lock and stops. This fails safe and is disclosed.
- **A lost COMMIT has an unknown outcome.** The lock was held for as long as that backend lived, so the invariant holds. The run treats it as a failure.
- **A database error from a write on a dying session is `57P01` (Fatal) or class `08` (Transient).** Either way, the next protected operation is refused with `ImportLockLost`.
- **The migration-set guard reads "FROM word" as a table name,** so the trigger's message avoids that wording. The guard was not changed.

**Traceability:** PBDIGIT-433 · D-457, D-459, **D-460** (F4, F5, (a) to (c)) · plan §6.2, §7 · evidence `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/08…11`.
