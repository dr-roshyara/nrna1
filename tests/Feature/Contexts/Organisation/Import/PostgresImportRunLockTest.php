<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\FailureClass;
use App\Contexts\Organisation\Application\Import\ImportRunLifecycle;
use App\Contexts\Organisation\Application\Import\Ports\FailureClassifier;
use App\Contexts\Organisation\Application\Import\Ports\ImportLease;
use App\Contexts\Organisation\Application\Import\Ports\ImportLock;
use App\Contexts\Organisation\Application\Import\Ports\ImportLockLost;
use App\Contexts\Organisation\Application\Import\Ports\ImportRunStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\LockRelease;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Organisation\Infrastructure\Import\JcsPackageFingerprint;
use App\Contexts\Organisation\Infrastructure\Import\PostgresSessionImportLock;
use App\Contexts\Organisation\Infrastructure\Import\RoutedImportRunStore;
use App\Contexts\Platform\Domain\DatabaseLocator;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;

/**
 * S-5 Step 3.3 (PBDIGIT-433; D-460; plan Rev 2.1 §6.2; caveat A, evidence 08): the run lock and the minimum run
 * lifecycle on REAL PostgreSQL (the throwaway harness only). "Process 1" is the production-routed organisation
 * connection; "process 2" is a second, independent Laravel connection (its own backend) to the same organisation
 * database, routed by a test-only RoutedOrganisationConnection; "the observer" is a raw PDO session.
 *
 * THE INVARIANT: a protected S-5 write runs only when the backend executing it owns the (O, P) advisory lock. The proof
 * is the FIRST statement inside the write's own transaction (Laravel never reconnects inside a transaction; BEGIN may).
 */
final class PostgresImportRunLockTest extends ImportPostgresTestCase
{
    private const PROCESS_TWO = 's5_process_two';

    private ?\PDO $observer = null;

    protected function setUp(): void
    {
        parent::setUp();
        $this->route(self::A);
        $config = $this->db(self::A)->getConfig();
        unset($config['name']);
        config(['database.connections.' . self::PROCESS_TWO => $config]);
        DB::purge(self::PROCESS_TWO);
        foreach (['pkg-1', 'pkg-2'] as $package) {
            $p = self::goldenPackage($package);
            $fp = new JcsPackageFingerprint();
            $v = self::goldenSnapshot($p, $fp->package($p));
            app(ImportStore::class)->save(self::org(self::A), $p, $fp->package($p), $v, $fp->snapshot($v));
        }
    }

    protected function tearDown(): void
    {
        $this->observer = null;
        DB::purge(self::PROCESS_TWO);
        parent::tearDown();
    }

    private function observer(): \PDO
    {
        return $this->observer ??= (function (): \PDO {
            $p = $this->factory->parameters(new DatabaseLocator('test-cluster', 'platform_pg_org_a', 'env:ORG_TEST'));

            return new \PDO("pgsql:host={$p['host']};port={$p['port']};dbname={$p['database']}", $p['username'], $p['password'],
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
        })();
    }

    private function processTwo(): Connection
    {
        return DB::connection(self::PROCESS_TWO);
    }

    private function routedTo(Connection $connection): RoutedOrganisationConnection
    {
        return new class($connection) implements RoutedOrganisationConnection {
            public function __construct(private readonly Connection $connection)
            {
            }

            public function connectionFor(TenantId $organisation): Connection
            {
                if ($organisation->value() !== '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60') {
                    throw new NotTheRoutedOrganisation('test routing: organisation A only');
                }

                return $this->connection;
            }
        };
    }

    private function lockTwo(): PostgresSessionImportLock
    {
        return new PostgresSessionImportLock($this->routedTo($this->processTwo()));
    }

    private function lifecycleTwo(): ImportRunLifecycle
    {
        $routed = $this->routedTo($this->processTwo());

        return new ImportRunLifecycle(new PostgresSessionImportLock($routed), new RoutedImportRunStore($routed));
    }

    private function lifecycle(): ImportRunLifecycle
    {
        return app(ImportRunLifecycle::class);
    }

    /** The plan's key (§6.2), computed here from the namespace text — independently of the adapter. $organisation is used AS GIVEN. */
    private function expectedKey(string $organisation, string $package): int
    {
        return (int) $this->observer()->query("SELECT hashtextextended('organisation:s5-import:' || " . $this->observer()->quote($organisation)
            . " || ':' || " . $this->observer()->quote($package) . ', 0) AS k')->fetch()['k'];
    }

    /** @return list<int> the pids holding advisory key $key in organisation A's database (seen by the observer) */
    private function holders(int $key): array
    {
        $rows = $this->observer()->query("SELECT pid FROM pg_locks WHERE locktype = 'advisory' AND granted AND objsubid = 1
            AND database = (SELECT oid FROM pg_database WHERE datname = current_database())
            AND classid = (({$key} >> 32) & 4294967295)::oid AND objid = ({$key} & 4294967295)::oid")->fetchAll();

        return array_map(static fn ($r) => (int) $r['pid'], $rows);
    }

    private function pidOf(Connection $c): int
    {
        return (int) $c->selectOne('SELECT pg_backend_pid() AS p')->p;
    }

    private function terminate(int $pid): void
    {
        $this->observer()->query("SELECT pg_terminate_backend({$pid})");
        for ($i = 0; $i < 50 && (int) $this->observer()->query("SELECT count(*) FROM pg_stat_activity WHERE pid = {$pid}")->fetchColumn() > 0; $i++) {
            usleep(20_000);
        }
    }

    private function runRows(): int
    {
        return (int) $this->observer()->query('SELECT count(*) FROM org_import_runs')->fetchColumn();
    }

    // ---- acquisition, key, scope ------------------------------------------------------------------------------------

    public function test_acquire_takes_the_session_lock_on_the_routed_backend_under_the_namespaced_deterministic_key(): void
    {
        $lease = app(ImportLock::class)->acquire(self::org(self::A), 'pkg-1');
        self::assertInstanceOf(ImportLease::class, $lease);

        self::assertSame([$this->pidOf($this->db(self::A))], $this->holders($this->expectedKey(self::A, 'pkg-1')), 'held by THIS backend under the plan key');
        self::assertSame([], $this->holders($this->expectedKey(self::A, 'pkg-2')), 'another package is not locked');
        self::assertSame([], $this->holders($this->expectedKey(self::B, 'pkg-1')), 'the organisation is part of the key');
        self::assertSame([], $this->holders($this->expectedKey(strtoupper(self::A), 'pkg-1')), 'the organisation is lower-cased (§6.7)');
        self::assertSame($this->expectedKey(self::A, 'pkg-1'), $this->expectedKey(self::A, 'pkg-1'));
        self::assertSame(LockRelease::Released, app(ImportLock::class)->release($lease));
        self::assertSame([], $this->holders($this->expectedKey(self::A, 'pkg-1')));
    }

    public function test_the_same_session_cannot_acquire_a_lock_it_already_holds(): void
    {
        // advisory locks are re-entrant per session: two runs in ONE process must still exclude each other
        $lock = app(ImportLock::class);
        self::assertNotNull($lock->acquire(self::org(self::A), 'pkg-1'));
        self::assertNull($lock->acquire(self::org(self::A), 'pkg-1'));
        self::assertSame([$this->pidOf($this->db(self::A))], $this->holders($this->expectedKey(self::A, 'pkg-1')));
    }

    public function test_another_session_is_refused_while_the_lock_is_held_and_acquires_after_release(): void
    {
        $lease = app(ImportLock::class)->acquire(self::org(self::A), 'pkg-1');
        self::assertNull($this->lockTwo()->acquire(self::org(self::A), 'pkg-1'));
        self::assertSame(LockRelease::Released, app(ImportLock::class)->release($lease));
        self::assertNotNull($this->lockTwo()->acquire(self::org(self::A), 'pkg-1'));
        self::assertSame([$this->pidOf($this->processTwo())], $this->holders($this->expectedKey(self::A, 'pkg-1')));
    }

    public function test_independent_packages_lock_independently(): void
    {
        self::assertNotNull(app(ImportLock::class)->acquire(self::org(self::A), 'pkg-1'));
        self::assertNotNull($this->lockTwo()->acquire(self::org(self::A), 'pkg-2'));
        self::assertNull($this->lockTwo()->acquire(self::org(self::A), 'pkg-1'));
    }

    public function test_the_lock_is_isolated_by_organisation_and_routing(): void
    {
        try {
            app(ImportLock::class)->acquire(self::org(self::B), 'pkg-1');
            self::fail('a lock was taken for an organisation that is not routed');
        } catch (NotTheRoutedOrganisation) {
        }
        self::assertNotNull(app(ImportLock::class)->acquire(self::org(self::A), 'pkg-1'));
        $this->route(self::B);
        self::assertNotNull(app(ImportLock::class)->acquire(self::org(self::B), 'pkg-1'), "B's own database, B's own lock");
    }

    // ---- the ownership proof on the writing backend ------------------------------------------------------------------

    public function test_a_protected_operation_runs_in_one_transaction_on_the_backend_that_holds_the_lock(): void
    {
        $lock = app(ImportLock::class);
        $lease = $lock->acquire(self::org(self::A), 'pkg-1');
        $seen = $lock->protect($lease, fn () => [$this->pidOf($this->db(self::A)), $this->db(self::A)->transactionLevel(),
            app(ImportRunStore::class)->open(self::org(self::A), 'pkg-1', RunState::Running, null)]);

        self::assertSame($this->holders($this->expectedKey(self::A, 'pkg-1')), [$seen[0]], 'the writing backend is the lock holder');
        self::assertSame(1, $seen[1], 'inside exactly one transaction');
        self::assertSame(1, $this->runRows());
    }

    public function test_a_lease_never_acquired_authorises_nothing_while_another_session_holds_the_lock(): void
    {
        self::assertNotNull($this->lockTwo()->acquire(self::org(self::A), 'pkg-1'));
        $forged = new ImportLease(self::org(self::A), 'pkg-1');
        $ran = false;
        try {
            app(ImportLock::class)->protect($forged, function () use (&$ran) { $ran = true; });
            self::fail('a forged lease authorised a protected operation');
        } catch (ImportLockLost) {
        }
        self::assertFalse($ran);
    }

    public function test_a_released_lease_authorises_nothing(): void
    {
        $lock = app(ImportLock::class);
        $lease = $lock->acquire(self::org(self::A), 'pkg-1');
        $lock->release($lease);
        try {
            $lock->protect($lease, fn () => app(ImportRunStore::class)->open(self::org(self::A), 'pkg-1', RunState::Running, null));
            self::fail('a released lease authorised a write');
        } catch (ImportLockLost) {
        }
        self::assertSame(0, $this->runRows());
    }

    public function test_session_loss_is_detected_and_the_silently_reconnected_session_writes_nothing(): void
    {
        $lock = app(ImportLock::class);
        $lease = $lock->acquire(self::org(self::A), 'pkg-1');
        $this->terminate($this->pidOf($this->db(self::A)));

        try {
            $lock->protect($lease, fn () => app(ImportRunStore::class)->open(self::org(self::A), 'pkg-1', RunState::Running, null));
            self::fail('a protected write ran after the session that held the lock was lost');
        } catch (ImportLockLost) {
        }
        self::assertSame(0, $this->runRows());
        self::assertSame([], $this->holders($this->expectedKey(self::A, 'pkg-1')), 'the session end released the lock');
        self::assertNotNull($this->lockTwo()->acquire(self::org(self::A), 'pkg-1'));
    }

    public function test_session_loss_right_after_the_proof_stops_the_write_instead_of_reconnecting(): void
    {
        $lock = app(ImportLock::class);
        $lease = $lock->acquire(self::org(self::A), 'pkg-1');
        $name = $this->db(self::A)->getName();
        $pid = $this->pidOf($this->db(self::A));
        $armed = true;
        // the session dies right AFTER the ownership proof has run, BEFORE the protected write (once)
        DB::listen(function (QueryExecuted $q) use (&$armed, $name, $pid): void {
            if ($armed && $q->connectionName === $name && str_contains($q->sql, 'pg_locks')) {
                $armed = false;
                $this->terminate($pid);
            }
        });

        $classified = null;
        try {
            $lock->protect($lease, fn () => app(ImportRunStore::class)->open(self::org(self::A), 'pkg-1', RunState::Running, null));
            self::fail('the write ran after the session died');
        } catch (\Throwable $e) {
            $classified = app(FailureClassifier::class)->classify($e);
        }
        // The write died WITH its session. A terminated backend reports 57P01 (or class 08 when the socket is already gone):
        // Fatal or Transient for that write, never LockLost-as-success — and the run can write nothing more (below).
        self::assertContains($classified, [FailureClass::Fatal, FailureClass::Transient]);
        self::assertSame(0, $this->runRows(), 'nothing written on a new backend');
        try {
            $lock->protect($lease, fn () => null);
            self::fail('the lost lock still authorised an operation');
        } catch (ImportLockLost) {
        }
    }

    public function test_release_after_session_loss_never_releases_another_sessions_lock(): void
    {
        $lock = app(ImportLock::class);
        $lease = $lock->acquire(self::org(self::A), 'pkg-1');
        $this->terminate($this->pidOf($this->db(self::A)));
        self::assertNotNull($this->lockTwo()->acquire(self::org(self::A), 'pkg-1'));

        self::assertSame(LockRelease::NotHeld, $lock->release($lease));
        self::assertSame([$this->pidOf($this->processTwo())], $this->holders($this->expectedKey(self::A, 'pkg-1')));
    }

    public function test_an_unverifiable_release_ends_the_session_so_postgresql_frees_the_lock(): void
    {
        $lock = app(ImportLock::class);
        $lease = $lock->acquire(self::org(self::A), 'pkg-1');
        $heldBy = $this->pidOf($this->db(self::A));
        $this->db(self::A)->beforeExecuting(static function (string $sql): void {
            if (str_contains($sql, 'pg_advisory_unlock')) {
                throw new \RuntimeException('planted: the release statement cannot be executed');
            }
        });

        self::assertSame(LockRelease::SessionEnded, $lock->release($lease));
        for ($i = 0; $i < 50 && $this->holders($this->expectedKey(self::A, 'pkg-1')) !== []; $i++) {
            usleep(20_000);
        }
        self::assertSame([], $this->holders($this->expectedKey(self::A, 'pkg-1')), "the session {$heldBy} ended; PostgreSQL freed the lock");
    }

    public function test_an_unexpected_database_error_inside_protection_rolls_back_and_fails_closed(): void
    {
        $lock = app(ImportLock::class);
        $lease = $lock->acquire(self::org(self::A), 'pkg-1');
        try {
            $lock->protect($lease, function () {
                app(ImportRunStore::class)->open(self::org(self::A), 'pkg-1', RunState::Running, null);
                $this->db(self::A)->select('SELECT * FROM s5_no_such_table');
            });
            self::fail('the error was swallowed');
        } catch (\Throwable $e) {
            self::assertSame(FailureClass::Fatal, app(FailureClassifier::class)->classify($e));
        }
        self::assertSame(0, $this->runRows(), 'the earlier write in the same protected operation was rolled back');
        self::assertSame([$this->pidOf($this->db(self::A))], $this->holders($this->expectedKey(self::A, 'pkg-1')), 'the lock is still held');
    }

    public function test_a_protected_operation_refuses_to_run_inside_an_outer_transaction(): void
    {
        $lock = app(ImportLock::class);
        $lease = $lock->acquire(self::org(self::A), 'pkg-1');
        $this->db(self::A)->beginTransaction();
        try {
            $lock->protect($lease, fn () => null);
            self::fail('a protected operation ran inside a transaction it does not own');
        } catch (\LogicException $e) {
            self::assertStringContainsString('opens its own transaction', $e->getMessage());
        } finally {
            $this->db(self::A)->rollBack();
        }
    }

    // ---- run lifecycle ----------------------------------------------------------------------------------------------

    public function test_a_concurrent_run_of_the_same_package_is_refused_and_records_nothing(): void
    {
        $result = $this->lifecycle()->underLock(self::org(self::A), 'pkg-1', function (ImportLease $lease) {
            $run = $this->lifecycle()->open($lease, RunState::Running, null);
            $second = $this->lifecycleTwo()->underLock(self::org(self::A), 'pkg-1', fn () => self::fail('two runs executed concurrently'));
            self::assertFalse($second->acquired);
            self::assertSame('run-in-progress', $second->refusal);
            self::assertSame(1, $this->runRows(), 'the refused attempt wrote nothing (D-460 (b))');
            self::assertTrue($this->lifecycle()->end($lease, $run, RunState::Completed, null));

            return $run;
        });
        self::assertTrue($result->acquired);
        self::assertSame(LockRelease::Released, $result->release);
        self::assertSame([], $this->holders($this->expectedKey(self::A, 'pkg-1')), 'released after a normal run');
        $runs = app(ImportRunStore::class)->runs(self::org(self::A), 'pkg-1');
        self::assertSame([RunState::Completed], array_map(static fn ($r) => $r->state, $runs));
    }

    public function test_the_lock_is_released_after_a_run_that_throws(): void
    {
        try {
            $this->lifecycle()->underLock(self::org(self::A), 'pkg-1', function (ImportLease $lease) {
                $this->lifecycle()->open($lease, RunState::Running, null);
                throw new \DomainException('the run failed');
            });
            self::fail('the exception was swallowed');
        } catch (\DomainException) {
        }
        self::assertSame([], $this->holders($this->expectedKey(self::A, 'pkg-1')));
        self::assertNotNull($this->lockTwo()->acquire(self::org(self::A), 'pkg-1'));
    }

    public function test_a_crashed_run_is_marked_interrupted_by_the_next_run_and_can_no_longer_write(): void
    {
        // process 2 takes the lock, opens a run and "crashes" (its session dies with the run still `running`)
        $lockTwo = $this->lockTwo();
        $leaseTwo = $lockTwo->acquire(self::org(self::A), 'pkg-1');
        $lifecycleTwo = new ImportRunLifecycle($lockTwo, new RoutedImportRunStore($this->routedTo($this->processTwo())));
        $crashed = $lifecycleTwo->open($leaseTwo, RunState::Running, null);
        $this->terminate($this->pidOf($this->processTwo()));

        $result = $this->lifecycle()->underLock(self::org(self::A), 'pkg-1', function (ImportLease $lease) {
            return $this->lifecycle()->open($lease, RunState::Running, null);
        });
        self::assertSame(1, $result->interrupted);

        try {
            $lifecycleTwo->end($leaseTwo, $crashed, RunState::Completed, null);
            self::fail('the crashed run overwrote its interruption');
        } catch (ImportLockLost) {
        }
        $states = [];
        foreach (app(ImportRunStore::class)->runs(self::org(self::A), 'pkg-1') as $run) {
            $states[$run->runId] = $run->state;
        }
        self::assertSame(RunState::Interrupted, $states[$crashed]);
        self::assertSame(RunState::Running, $states[$result->value]);
    }

    public function test_ending_a_run_is_compare_and_set_from_running(): void
    {
        $this->lifecycle()->underLock(self::org(self::A), 'pkg-1', function (ImportLease $lease) {
            $run = $this->lifecycle()->open($lease, RunState::Running, null);
            self::assertTrue($this->lifecycle()->end($lease, $run, RunState::Failed, 'own-store-failure'));
            self::assertFalse($this->lifecycle()->end($lease, $run, RunState::Completed, null), 'a second end finds no running run');
            $refused = $this->lifecycle()->open($lease, RunState::Refused, 'package-integrity');
            self::assertFalse($this->lifecycle()->end($lease, $refused, RunState::Completed, null));
        });
        $runs = app(ImportRunStore::class)->runs(self::org(self::A), 'pkg-1');
        self::assertSame([[RunState::Failed, 'own-store-failure'], [RunState::Refused, 'package-integrity']],
            array_map(static fn ($r) => [$r->state, $r->reason], $runs));
    }

    // ---- the database's own run rules -------------------------------------------------------------------------------

    public function test_the_database_keeps_run_history_append_only_and_allows_only_the_planned_transitions(): void
    {
        $db = $this->db(self::A);
        $insert = 'INSERT INTO org_import_runs (organisation_id, package, state, reason, ended_at) VALUES (?, ?, ?, ?, ?)';
        $this->assertRefusedByDatabase($db, $insert, [self::A, 'pkg-1', 'completed', null, '2026-11-30 10:00:00+00'], 'P0001', 'opens only as running or refused');
        $this->assertRefusedByDatabase($db, $insert, [self::A, 'no-such-package', 'running', null, null], '23503', 'org_import_runs_package_fk');
        $db->insert($insert, [self::A, 'pkg-1', 'running', null, null]);
        $this->assertRefusedByDatabase($db, $insert, [self::A, 'pkg-1', 'running', null, null], '23505', 'org_import_runs_one_running');
        $this->assertRefusedByDatabase($db, $insert, [self::A, 'pkg-1', 'refused', null, '2026-11-30 10:00:00+00'], '23514', 'org_import_runs_reason');

        $db->update("UPDATE org_import_runs SET state = 'completed', ended_at = clock_timestamp() WHERE package = 'pkg-1'");
        $this->assertRefusedByDatabase($db, "UPDATE org_import_runs SET state = 'running', ended_at = NULL", [], 'P0001', 'leaves only the running state');
        $this->assertRefusedByDatabase($db, "UPDATE org_import_runs SET package = 'pkg-2'", [], 'P0001', 'identity never changes');
        $this->assertRefusedByDatabase($db, 'DELETE FROM org_import_runs', [], 'P0001', 'never removed');
        $this->assertRefusedByDatabase($db, 'TRUNCATE org_import_runs', [], 'P0001', 'never removed');
    }
}
