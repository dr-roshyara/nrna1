<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportLease;
use App\Contexts\Organisation\Application\Import\Ports\ImportLock;
use App\Contexts\Organisation\Application\Import\Ports\ImportLockLost;
use App\Contexts\Organisation\Application\Import\Ports\LockRelease;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;

/**
 * S-5 Step 3.3 (PBDIGIT-433; D-460 F5; plan Rev 2.1 §6.2 "Guard", S5V-5; caveat A, evidence 08): the run lock as a
 * PostgreSQL SESSION-level advisory lock on the ROUTED organisation connection (direct or session-pooled; never
 * transaction pooling).
 *
 * - **Key:** `hashtextextended('organisation:s5-import:' || lower(O) || ':' || P, 0)` — the plan's namespaced, deterministic
 *   64-bit key. Advisory locks are per database and each organisation has its own database, so O in the key is a second
 *   safeguard. A hash collision can only refuse or serialise an unrelated package; it can never grant ownership, because
 *   ownership is always proven anew.
 * - **acquire** (outside any transaction): ONE statement refuses when THIS backend already holds the key (advisory locks
 *   are re-entrant per session, so two runs in one process would otherwise both "acquire"), else `pg_try_advisory_lock`.
 * - **protect:** BEGIN — which Laravel may silently redo on a NEW backend after a lost session — then, as the FIRST
 *   statement inside the transaction, the proof "this key is held by pg_backend_pid()". Inside a transaction Laravel never
 *   reconnects (Connection::handleQueryException), so the proof and the write run on the SAME backend: if that backend
 *   dies after the proof, the write throws instead of running elsewhere. Not proven → ImportLockLost; the operation never
 *   runs. A failed rollback closes the session (nothing may continue on an unknown transaction state).
 *   **Only the proven transaction is committed (S5S3G-1):** the proof captures `pg_backend_pid()` and `txid_current()`;
 *   before COMMIT the level must be 1 AND the same pid and txid must still hold the exclusive lock. A protected operation
 *   must leave exactly its own proven transaction open and never manage transactions itself; otherwise it is refused
 *   (LogicException), what is still open is rolled back, and what it committed by itself stays committed.
 * - **release:** `pg_advisory_unlock` → Released or NotHeld (never another session's lock: a reconnected session holds
 *   nothing). If the release itself cannot be verified, the session is CLOSED, so PostgreSQL frees every lock it held →
 *   SessionEnded. Never throws for a database failure.
 * - No lock state is kept in PHP: a lease authorises nothing by itself.
 */
final class PostgresSessionImportLock implements ImportLock
{
    private const KEY = 'WITH k AS (SELECT hashtextextended(?, 0) AS v) ';
    // S5S3-5 (D-462): only an EXCLUSIVE lock counts — a shared lock on the same key (pg_advisory_lock_shared, mode
    // 'ShareLock') never proves ownership. (A transaction-level EXCLUSIVE lock is also 'ExclusiveLock'; held by this
    // backend it still excludes every other session for as long as the protecting transaction lasts.)
    private const HELD_HERE = "EXISTS (SELECT 1 FROM pg_locks l WHERE l.locktype = 'advisory' AND l.granted AND l.pid = pg_backend_pid()
        AND l.mode = 'ExclusiveLock' AND l.database = (SELECT d.oid FROM pg_database d WHERE d.datname = current_database())
        AND l.classid = ((k.v >> 32) & 4294967295)::oid AND l.objid = (k.v & 4294967295)::oid AND l.objsubid = 1)";

    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    public function acquire(TenantId $organisation, string $package): ?ImportLease
    {
        $db = $this->connections->connectionFor($organisation);
        if ($db->transactionLevel() > 0) {
            throw new \LogicException('The S-5 run lock is a session lock and is taken outside any transaction (plan Rev 2.1 §6.2).');
        }
        // S5S3-4 (D-462): on the WRITE connection (useReadPdo false) — the proof always runs there, inside a transaction
        $ok = (bool) $db->selectOne(self::KEY . 'SELECT CASE WHEN ' . self::HELD_HERE . ' THEN false ELSE pg_try_advisory_lock(k.v) END AS ok FROM k',
            [self::keyName($organisation, $package)], false)->ok;

        return $ok ? new ImportLease($organisation, $package) : null;
    }

    public function protect(ImportLease $lease, \Closure $operation): mixed
    {
        $db = $this->connections->connectionFor($lease->organisation);
        if ($db->transactionLevel() > 0) {
            throw new \LogicException('A protected S-5 operation opens its own transaction; it never runs inside another one.');
        }
        try {
            $db->beginTransaction();
        } catch (\Throwable $e) {
            throw new ImportLockLost('The run lock cannot be proven: no transaction could be opened.', 0, $e);
        }
        try {
            try {
                // the proof also captures WHICH transaction on WHICH backend it holds for (C2, D-463)
                $proof = $db->selectOne(self::KEY . 'SELECT ' . self::HELD_HERE . ' AS held, pg_backend_pid() AS pid, txid_current() AS tx FROM k',
                    [self::keyName($lease->organisation, $lease->package)], false);
                $held = (bool) $proof->held;
            } catch (\Throwable $e) {
                throw new ImportLockLost('The run lock cannot be proven on the executing session.', 0, $e);
            }
            if (!$held) {
                throw new ImportLockLost("The executing session does not hold the run lock of package '{$lease->package}'; nothing was done.");
            }
            $result = $operation();
            if ($db->transactionLevel() !== 1) {
                // S5S3-2 (D-461): the operation committed, rolled back or nested the protected transaction — its later
                // statements may have run OUTSIDE the proof (where Laravel reconnects silently); never report success
                throw new \LogicException('A protected S-5 operation must leave exactly its own transaction open (level ' . $db->transactionLevel()
                    . ' found); nothing is reported as done.');
            }
            // C2 (S5S3F-2, D-463): level 1 is not enough — an operation may have committed and begun a NEW transaction,
            // possibly on a silently reconnected backend without the lock. Only the proven transaction, on the proven
            // backend, still holding the exclusive lock, is committed.
            $same = (bool) $db->selectOne(self::KEY . 'SELECT (pg_backend_pid() = ?::int AND txid_current() = ?::bigint AND ' . self::HELD_HERE . ') AS same FROM k',
                [self::keyName($lease->organisation, $lease->package), (int) $proof->pid, (string) $proof->tx], false)->same;
            if (!$same) {
                throw new \LogicException('A protected S-5 operation must leave exactly its own transaction open (the proven transaction or backend '
                    . 'changed); nothing is reported as done.');
            }
            $db->commit();

            return $result;
        } catch (\Throwable $e) {
            self::abandon($db);
            throw $e;
        }
    }

    public function release(ImportLease $lease): LockRelease
    {
        $db = $this->connections->connectionFor($lease->organisation);
        try {
            $ok = (bool) $db->selectOne('SELECT pg_advisory_unlock(hashtextextended(?, 0)) AS ok', [self::keyName($lease->organisation, $lease->package)], false)->ok;   // write connection (S5S3-4)
        } catch (\Throwable) {
            $db->disconnect();   // unverifiable: end the session, PostgreSQL frees its locks

            return LockRelease::SessionEnded;
        }

        return $ok ? LockRelease::Released : LockRelease::NotHeld;
    }

    private static function abandon(Connection $db): void
    {
        if ($db->transactionLevel() === 0) {
            return;
        }
        try {
            $db->rollBack(0);   // EVERY level, including one an operation left open (S5S3-2)
        } catch (\Throwable) {
            $db->disconnect();   // unknown transaction state: end the session (this also resets Laravel's transaction count)
        }
    }

    /** The text hashed into the lock key: namespace, LOWER-CASE organisation (§6.7; TenantId keeps its case), package. */
    public static function keyName(TenantId $organisation, string $package): string
    {
        return 'organisation:s5-import:' . strtolower($organisation->value()) . ':' . $package;
    }
}
