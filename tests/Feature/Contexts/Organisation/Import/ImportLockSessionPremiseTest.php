<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Platform\Application\ResolvedOrganisation;
use App\Contexts\Platform\Domain\DatabaseLocator;
use App\Contexts\Platform\Infrastructure\EnvironmentDatabaseLogin;
use App\Contexts\Platform\Infrastructure\OrganisationConnectionFactory;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;
use Tests\Isolated\Pbdigit274\Support\DatabaseIdentityGuard;
use Tests\Support\MembershipPgIsolatedDatabase;
use Tests\Support\PlatformPgIsolatedDatabases;

/**
 * S-5 Step 3.0 (PBDIGIT-433; D-459; plan Rev 2.1 §6.2, §11a caveat A): the SESSION-LOCK PREMISE, proven on the isolated
 * harness BEFORE any lock code is written. It exercises PostgreSQL and Laravel themselves (no S-5 code), on the routed
 * organisation connection exactly as Platform's OrganisationConnectionFactory builds it:
 *
 *  1. a session-level advisory lock taken on the routed connection is held by that backend (pg_locks);
 *  2. the backend (pg_backend_pid) stays the same across the work a run does — plain statements, transactions opened and
 *     committed or rolled back (as S-3, S-4 and Governance's boundary close do) — and the lock survives them;
 *  3. a competing session cannot take the same key; a different key is independent;
 *  4. an explicit unlock frees it, after which the competitor takes it;
 *  5. SESSION LOSS: if the backend dies, Laravel silently reconnects on the next statement — a NEW backend that does NOT
 *     hold the lock. So "the connection works" proves nothing; only "pg_locks shows this key held by
 *     pg_backend_pid()" detects the loss. That check is the fail-closed detector the lock implementation must use.
 *
 * Premise of the deployment: a direct or session-pooled connection, never transaction pooling (plan §6.2, S5V-5).
 */
final class ImportLockSessionPremiseTest extends MembershipPostgresTestCase
{
    private const DATABASE = 'platform_pg_org_a';
    private OrganisationConnectionFactory $factory;
    private OrganisationContext $context;
    private DatabaseLocator $locator;

    protected function setUp(): void
    {
        if (!PlatformPgIsolatedDatabases::isIsolatedRun(getenv())) {
            $this->markTestSkipped(PlatformPgIsolatedDatabases::SKIP_REASON);
        }
        parent::setUp();
        PlatformPgIsolatedDatabases::register(getenv());
        PlatformPgIsolatedDatabases::reset();
        $s = DatabaseIdentityGuard::connectionSettings(getenv(), MembershipPgIsolatedDatabase::CREDENTIAL_PREFIX);
        $this->factory = new OrganisationConnectionFactory(
            ['test-cluster' => ['host' => $s['host'], 'port' => $s['port'], 'sslmode' => 'prefer']],
            new EnvironmentDatabaseLogin(['ORG_TEST_USERNAME' => $s['username'], 'ORG_TEST_PASSWORD' => $s['password']]),
        );
        $this->locator = new DatabaseLocator('test-cluster', self::DATABASE, 'env:ORG_TEST');
        $this->context = $this->factory->establish(new ResolvedOrganisation(TenantId::fromString('aaaaaaaa-1111-4111-8111-111111111111'), $this->locator));
    }

    protected function tearDown(): void
    {
        foreach (array_keys(DB::getConnections()) as $name) {
            DB::disconnect($name);
        }
        parent::tearDown();
    }

    /** A second, independent PostgreSQL session on the same organisation database (a competing process). */
    private function competitor(): \PDO
    {
        $p = $this->factory->parameters($this->locator);

        return new \PDO("pgsql:host={$p['host']};port={$p['port']};dbname={$p['database']}", $p['username'], $p['password'],
            [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
    }

    private function key(string $package): int
    {
        return (int) $this->context->connection->selectOne("SELECT hashtextextended('organisation:s5-import:' || ? || ':' || ?, 0) AS k",
            ['aaaaaaaa-1111-4111-8111-111111111111', $package])->k;
    }

    /** the fail-closed detector: is THIS key held by THIS connection's current backend? */
    private function heldByCurrentBackend(int $key): bool
    {
        return (bool) $this->context->connection->selectOne("SELECT EXISTS (SELECT 1 FROM pg_locks WHERE locktype = 'advisory' AND granted
                AND pid = pg_backend_pid() AND ((classid::bigint << 32) | objid::bigint) = ? AND objsubid = 1) AS held", [$key])->held;
    }

    private function pid(): int
    {
        return (int) $this->context->connection->selectOne('SELECT pg_backend_pid() AS p')->p;
    }

    public function test_the_lock_is_held_by_one_backend_for_the_whole_run_and_is_released_explicitly(): void
    {
        $db = $this->context->connection;
        $key = $this->key('synthetic-pilot-2026-11');
        $other = $this->competitor();

        // 1 acquire on the routed connection, outside any transaction
        $this->assertSame(0, $db->transactionLevel());
        $this->assertTrue((bool) $db->selectOne('SELECT pg_try_advisory_lock(?) AS ok', [$key])->ok);
        $pid = $this->pid();
        $this->assertTrue($this->heldByCurrentBackend($key));

        // 2 the work of a run: statements and committed / rolled-back transactions on the same connection
        $db->statement('CREATE TEMP TABLE s5_premise (n int)');
        $db->transaction(static fn () => $db->insert('INSERT INTO s5_premise VALUES (1)'));
        try {
            $db->transaction(static function () use ($db): void {
                $db->insert('INSERT INTO s5_premise VALUES (2)');
                throw new \RuntimeException('rolled back on purpose');
            });
        } catch (\RuntimeException) {
        }
        $this->assertSame(1, (int) $db->selectOne('SELECT count(*) AS n FROM s5_premise')->n, 'the temp table lives in this one session');
        $this->assertSame($pid, $this->pid(), 'session continuity: the same backend after the work');
        $this->assertTrue($this->heldByCurrentBackend($key), 'a session lock survives transactions (it is not transaction-scoped)');

        // 3 a competing session cannot take the same key; another key is independent
        $this->assertFalse((bool) $other->query("SELECT pg_try_advisory_lock({$key}) AS ok")->fetch()['ok']);
        $otherKey = $this->key('another-package');
        $this->assertTrue((bool) $other->query("SELECT pg_try_advisory_lock({$otherKey}) AS ok")->fetch()['ok']);
        $other->query("SELECT pg_advisory_unlock({$otherKey})");

        // 4 explicit unlock → the competitor takes it
        $this->assertTrue((bool) $db->selectOne('SELECT pg_advisory_unlock(?) AS ok', [$key])->ok);
        $this->assertFalse($this->heldByCurrentBackend($key));
        $this->assertTrue((bool) $other->query("SELECT pg_try_advisory_lock({$key}) AS ok")->fetch()['ok']);
        $other->query("SELECT pg_advisory_unlock({$key})");
    }

    public function test_session_loss_is_silent_to_laravel_and_detected_only_by_the_held_by_current_backend_check(): void
    {
        $db = $this->context->connection;
        $key = $this->key('synthetic-pilot-2026-11');
        $this->assertTrue((bool) $db->selectOne('SELECT pg_try_advisory_lock(?) AS ok', [$key])->ok);
        $pid = $this->pid();

        // the backend dies (a crash, a network cut, an administrator) — observed from a competing session
        $other = $this->competitor();
        $other->query("SELECT pg_terminate_backend({$pid})");
        usleep(200_000);

        // Laravel transparently reconnects on the next statement: the connection "works" …
        $newPid = $this->pid();
        $this->assertNotSame($pid, $newPid, 'a NEW backend after the silent reconnect');
        // … but the lock is gone: only the held-by-current-backend check reveals it (fail closed on false)
        $this->assertFalse($this->heldByCurrentBackend($key));
        // and the competitor can now take the key — so continuing would have broken mutual exclusion
        $this->assertTrue((bool) $other->query("SELECT pg_try_advisory_lock({$key}) AS ok")->fetch()['ok']);
        $other->query("SELECT pg_advisory_unlock({$key})");
    }

    public function test_the_lock_is_released_when_the_session_ends(): void
    {
        $db = $this->context->connection;
        $key = $this->key('synthetic-pilot-2026-11');
        $this->assertTrue((bool) $db->selectOne('SELECT pg_try_advisory_lock(?) AS ok', [$key])->ok);

        $this->factory->release($this->context);   // the run's connection is closed (end of operation, or a crashed worker)
        usleep(200_000);

        $other = $this->competitor();
        $this->assertTrue((bool) $other->query("SELECT pg_try_advisory_lock({$key}) AS ok")->fetch()['ok'], 'no lock outlives its session');
        $other->query("SELECT pg_advisory_unlock({$key})");
    }
}
