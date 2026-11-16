<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Platform;

use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalRefused;
use App\Contexts\Platform\Application\ResolvedOrganisation;
use App\Contexts\Platform\Domain\DatabaseLocator;
use App\Contexts\Platform\Infrastructure\EnvironmentDatabaseLogin;
use App\Contexts\Platform\Infrastructure\MigrationApproval\ApprovedMigrator;
use App\Contexts\Platform\Infrastructure\MigrationApproval\ManifestSigner;
use App\Contexts\Platform\Infrastructure\OrganisationConnectionFactory;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\OrganisationMigrations;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;
use Tests\Isolated\Pbdigit274\Support\DatabaseIdentityGuard;
use Tests\Support\MembershipPgIsolatedDatabase;
use Tests\Support\PlatformPgIsolatedDatabases;

/**
 * PBDIGIT-359 (design §16; D-251 … D-256) on the isolated cluster. The environment is `testing`, so a database is
 * protected here ONLY by its marker (D-253 signal 2, M-16): `platform_pg_org_c` is a protected central-scope target;
 * `platform_pg_org_a` / `_b` are organisation databases reached through OrganisationConnectionFactory (scope
 * organisation). Keys are throwaway pairs made per test; the test plays the approver. Every refusal is checked for
 * "nothing changed": no table, no `migrations` row, no execution record, no up() called (a sentinel FILE, outside
 * the database, proves up() never ran).
 */
final class MigrationApprovalPostgresTest extends MembershipPostgresTestCase
{
    private const TARGET = 'platform_org_c';
    private const TARGET_DB = 'platform_pg_org_c';
    private const A = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    private const B = '1c8f6b41-5d2e-4e6f-8b4a-3e6d9f2a5b71';

    private string $dir;
    private string $migrations;
    private string $secret;
    private OrganisationConnectionFactory $factory;

    protected function setUp(): void
    {
        if (!PlatformPgIsolatedDatabases::isIsolatedRun(getenv())) {
            $this->markTestSkipped(PlatformPgIsolatedDatabases::SKIP_REASON);
        }
        parent::setUp();
        PlatformPgIsolatedDatabases::register(getenv());
        foreach (PlatformPgIsolatedDatabases::CONNECTIONS as $database) {
            $this->marker($database, false);
        }
        PlatformPgIsolatedDatabases::reset();

        $this->dir = sys_get_temp_dir() . '/pbd-ma-pg-' . bin2hex(random_bytes(6));
        $this->migrations = "{$this->dir}/migrations";
        mkdir($this->migrations, 0700, true);
        $pair = sodium_crypto_sign_keypair();
        $this->secret = base64_encode(sodium_crypto_sign_secretkey($pair));
        config([
            'migration_approval.manifest' => "{$this->dir}/manifest.json",
            'migration_approval.signature' => "{$this->dir}/manifest.json.sig",
            'migration_approval.public_key' => base64_encode(sodium_crypto_sign_publickey($pair)),
        ]);

        $s = DatabaseIdentityGuard::connectionSettings(getenv(), MembershipPgIsolatedDatabase::CREDENTIAL_PREFIX);
        $this->factory = new OrganisationConnectionFactory(
            ['test-cluster' => ['host' => $s['host'], 'port' => $s['port'], 'sslmode' => 'prefer']],
            new EnvironmentDatabaseLogin(['ORG_TEST_USERNAME' => $s['username'], 'ORG_TEST_PASSWORD' => $s['password']]),
        );

        // the target gets its execution-record table while still unprotected (the real central evidence migration)
        $this->artisan('migrate', ['--database' => self::TARGET, '--path' => 'database/migrations/' . ApprovedMigrator::CENTRAL_EVIDENCE . '.php', '--force' => true])->assertSuccessful();
        $this->marker(self::TARGET_DB, true);
    }

    protected function tearDown(): void
    {
        if (isset($this->dir)) {
            foreach (PlatformPgIsolatedDatabases::CONNECTIONS as $database) {
                $this->marker($database, false);
            }
            exec('rm -rf ' . escapeshellarg($this->dir));
        }
        foreach (array_keys(DB::getConnections()) as $name) {
            DB::disconnect($name);
        }
        parent::tearDown();
    }

    private function marker(string $database, bool $on): void
    {
        $sql = $on ? "ALTER DATABASE \"{$database}\" SET publicdigit.migration_approval = 'required'" : "ALTER DATABASE \"{$database}\" RESET publicdigit.migration_approval";
        DB::connection('platform_central')->statement($sql);
        foreach (PlatformPgIsolatedDatabases::CONNECTIONS as $connection => $db) {
            if ($db === $database) {
                DB::purge($connection);
            }
        }
        foreach (array_keys(DB::getConnections()) as $name) {
            if (str_starts_with($name, 'org_')) {
                DB::purge($name);
            }
        }
    }

    /** a test migration: creates table $table; its up() also leaves a sentinel file (proof it ran) */
    private function migration(string $name, string $table): string
    {
        $sentinel = "{$this->dir}/ran-{$name}";
        $path = "{$this->migrations}/{$name}.php";
        file_put_contents($path, <<<PHP
            <?php
            use Illuminate\\Database\\Migrations\\Migration;
            use Illuminate\\Support\\Facades\\Schema;
            return new class extends Migration {
                public function up(): void { file_put_contents('{$sentinel}', 'ran'); Schema::create('{$table}', function (\$t) { \$t->id(); }); }
                public function down(): void { Schema::dropIfExists('{$table}'); }
            };
            PHP);

        return $path;
    }

    /** @param array<string, array{0: string, 1?: string}> $approved name => [path, scope] */
    private function approve(array $approved): void
    {
        $entries = [];
        foreach ($approved as $name => $spec) {
            $entries[] = ['migration' => $name, 'scope' => $spec[1] ?? 'central', 'sha256' => hash_file('sha256', $spec[0]),
                'approval' => ['ref' => "TEST-{$name}", 'by' => 'test approver', 'at' => '2026-11-16']];
        }
        $bytes = json_encode(['format' => 1, 'entries' => $entries], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n";
        file_put_contents("{$this->dir}/manifest.json", $bytes);
        file_put_contents("{$this->dir}/manifest.json.sig", ManifestSigner::sign($bytes, $this->secret) . "\n");
    }

    private function migrate(string $connection = self::TARGET, array $extra = []): void
    {
        Artisan::call('migrate', ['--database' => $connection, '--path' => $this->migrations, '--realpath' => true, '--force' => true, ...$extra]);
    }

    private static function refusal(\Closure $f): MigrationApprovalRefused
    {
        try {
            $f();
        } catch (MigrationApprovalRefused $e) {
            return $e;
        }
        self::fail('expected MigrationApprovalRefused');
    }

    /** @return list<string> */
    private static function codes(MigrationApprovalRefused $e): array
    {
        return array_map(static fn ($v) => $v->code, $e->violations);
    }

    private static function hasTable(string $connection, string $table): bool
    {
        return (bool) DB::connection($connection)->selectOne('SELECT to_regclass(?) IS NOT NULL AS t', ["public.{$table}"])->t;
    }

    /** @return list<string> */
    private static function ran(string $connection): array
    {
        return self::hasTable($connection, 'migrations') ? array_map(static fn ($r) => $r->migration, DB::connection($connection)->select('SELECT migration FROM migrations ORDER BY id')) : [];
    }

    private static function evidence(string $connection): array
    {
        return DB::connection($connection)->select('SELECT migration, sha256, manifest_sha256, approval_ref, executed_by FROM platform_migration_executions ORDER BY id');
    }

    private function assertNothingChanged(array $ranBefore, string ...$tables): void
    {
        foreach ($tables as $t) {
            $this->assertFalse(self::hasTable(self::TARGET, $t), "{$t} must not exist");
            $this->assertFileDoesNotExist("{$this->dir}/ran-" . $t, 'up() must never be called');
        }
        $this->assertSame($ranBefore, self::ran(self::TARGET));
        $this->assertSame([], self::evidence(self::TARGET));
    }

    public function test_m01_m13_m14_m16_an_unlisted_migration_is_refused_on_a_marked_database_and_nothing_changes(): void
    {
        $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $this->approve([]);
        $before = self::ran(self::TARGET);

        $e = self::refusal(fn () => $this->migrate());

        $this->assertSame(['MA-UNLISTED'], self::codes($e));
        $this->assertStringContainsString("connection 'platform_org_c' (database 'platform_pg_org_c')", $e->getMessage());
        $this->assertFileDoesNotExist("{$this->dir}/ran-2026_12_01_000001_ma_one");
        $this->assertFalse(self::hasTable(self::TARGET, 'ma_one'));
        $this->assertSame($before, self::ran(self::TARGET));
        $this->assertSame([], self::evidence(self::TARGET));
    }

    public function test_m16_control_without_the_marker_the_testing_environment_runs_unlisted_migrations_as_today(): void
    {
        $this->marker(self::TARGET_DB, false);
        $this->migration('2026_12_01_000001_ma_one', 'ma_one');

        $this->migrate();

        $this->assertTrue(self::hasTable(self::TARGET, 'ma_one'));
        $this->assertSame([], self::evidence(self::TARGET), 'no execution record on an unprotected database');
    }

    public function test_m03_an_approved_set_runs_and_each_migration_leaves_one_execution_record(): void
    {
        $one = $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $two = $this->migration('2026_12_01_000002_ma_two', 'ma_two');
        $this->approve(['2026_12_01_000001_ma_one' => [$one], '2026_12_01_000002_ma_two' => [$two]]);
        $digest = hash_file('sha256', "{$this->dir}/manifest.json");

        $this->migrate();

        $this->assertTrue(self::hasTable(self::TARGET, 'ma_one'));
        $this->assertTrue(self::hasTable(self::TARGET, 'ma_two'));
        $rows = self::evidence(self::TARGET);
        $this->assertSame(['2026_12_01_000001_ma_one', '2026_12_01_000002_ma_two'], array_map(static fn ($r) => $r->migration, $rows));
        $this->assertSame(hash_file('sha256', $one), $rows[0]->sha256);
        $this->assertSame($digest, $rows[0]->manifest_sha256);
        $this->assertSame('TEST-2026_12_01_000002_ma_two', $rows[1]->approval_ref);
        $this->assertNotSame('', $rows[0]->executed_by);
    }

    public function test_m09_m15_three_pending_the_third_unlisted_none_runs_through_the_command(): void
    {
        $one = $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $two = $this->migration('2026_12_01_000002_ma_two', 'ma_two');
        $this->migration('2026_12_01_000003_ma_three', 'ma_three');
        $this->approve(['2026_12_01_000001_ma_one' => [$one], '2026_12_01_000002_ma_two' => [$two]]);
        $before = self::ran(self::TARGET);

        $e = self::refusal(fn () => $this->migrate());

        $this->assertSame(['MA-UNLISTED'], self::codes($e));
        $this->assertNothingChanged($before, 'ma_one', 'ma_two', 'ma_three');
    }

    public function test_m09_m15_the_migrator_itself_refuses_the_whole_set_when_reached_directly(): void
    {
        $one = $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $this->migration('2026_12_01_000002_ma_two', 'ma_two');
        $this->approve(['2026_12_01_000001_ma_one' => [$one]]);
        $before = self::ran(self::TARGET);
        $migrator = app('migrator');

        $e = self::refusal(fn () => $migrator->usingConnection(self::TARGET, fn () => $migrator->run([$this->migrations])));

        $this->assertSame(['MA-UNLISTED'], self::codes($e));
        $this->assertNothingChanged($before, 'ma_one', 'ma_two');
    }

    public function test_m02_a_migration_changed_after_approval_is_refused(): void
    {
        $one = $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $this->approve(['2026_12_01_000001_ma_one' => [$one]]);
        file_put_contents($one, file_get_contents($one) . "\n// changed\n");
        $before = self::ran(self::TARGET);

        $this->assertSame(['MA-CHANGED'], self::codes(self::refusal(fn () => $this->migrate())));
        $this->assertNothingChanged($before, 'ma_one');
    }

    public function test_m07_a_migration_renamed_after_approval_is_refused(): void
    {
        $one = $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $this->approve(['2026_12_01_000001_ma_one' => [$one]]);
        rename($one, "{$this->migrations}/2026_12_02_000001_ma_one.php");
        $before = self::ran(self::TARGET);

        $this->assertSame(['MA-UNLISTED'], self::codes(self::refusal(fn () => $this->migrate())));
        $this->assertNothingChanged($before, 'ma_one');
    }

    public function test_m17_a_manifest_edited_after_signing_refuses_everything(): void
    {
        $one = $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $this->approve(['2026_12_01_000001_ma_one' => [$one]]);
        file_put_contents("{$this->dir}/manifest.json", str_replace('test approver', 'self approver', (string) file_get_contents("{$this->dir}/manifest.json")));
        $before = self::ran(self::TARGET);

        $this->assertSame(['MA-SIGNATURE'], self::codes(self::refusal(fn () => $this->migrate())));
        $this->assertNothingChanged($before, 'ma_one');
    }

    public function test_m18_rollback_reset_refresh_fresh_and_wipe_are_refused_on_a_protected_database(): void
    {
        $one = $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $this->approve(['2026_12_01_000001_ma_one' => [$one]]);
        $this->migrate();
        $ran = self::ran(self::TARGET);

        foreach (['migrate:rollback', 'migrate:reset', 'migrate:refresh', 'migrate:fresh', 'db:wipe'] as $command) {
            $args = ['--database' => self::TARGET, '--force' => true];
            if (in_array($command, ['migrate:rollback', 'migrate:reset', 'migrate:refresh'], true)) {
                $args += ['--path' => $this->migrations, '--realpath' => true];
            }
            $e = self::refusal(static fn () => Artisan::call($command, $args));
            $this->assertSame(['MA-DESTRUCTIVE'], self::codes($e), $command);
            $this->assertTrue(self::hasTable(self::TARGET, 'ma_one'), "{$command} left the table");
            $this->assertSame($ran, self::ran(self::TARGET), "{$command} left the history");
        }
        $this->assertCount(1, self::evidence(self::TARGET));
    }

    public function test_m18_the_migrator_itself_refuses_rollback_and_reset_when_reached_directly(): void
    {
        $one = $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $this->approve(['2026_12_01_000001_ma_one' => [$one]]);
        $this->migrate();
        $migrator = app('migrator');

        $this->assertSame(['MA-DESTRUCTIVE'], self::codes(self::refusal(fn () => $migrator->usingConnection(self::TARGET, fn () => $migrator->rollback([$this->migrations])))));
        $this->assertSame(['MA-DESTRUCTIVE'], self::codes(self::refusal(fn () => $migrator->usingConnection(self::TARGET, fn () => $migrator->reset([$this->migrations])))));
        $this->assertTrue(self::hasTable(self::TARGET, 'ma_one'));
    }

    public function test_m19_a_schema_dump_is_refused_on_a_protected_database(): void
    {
        $one = $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $this->approve(['2026_12_01_000001_ma_one' => [$one]]);
        file_put_contents("{$this->dir}/dump.sql", "CREATE TABLE ma_from_dump (id int);\n");
        $before = self::ran(self::TARGET);

        $e = self::refusal(fn () => $this->migrate(self::TARGET, ['--schema-path' => "{$this->dir}/dump.sql"]));

        $this->assertSame(['MA-SCHEMA-DUMP'], self::codes($e));
        $this->assertFalse(self::hasTable(self::TARGET, 'ma_from_dump'));
        $this->assertNothingChanged($before, 'ma_one');
    }

    public function test_m21_pretend_needs_no_approval_and_changes_nothing(): void
    {
        $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $this->approve([]);
        $before = self::ran(self::TARGET);

        $this->migrate(self::TARGET, ['--pretend' => true]);

        $this->assertNothingChanged($before, 'ma_one');
    }

    public function test_m21_pretend_on_a_protected_database_without_a_history_is_refused_because_it_would_create_one(): void
    {
        $this->marker('platform_pg_org_b', true);
        $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $this->approve([]);

        $e = self::refusal(fn () => $this->migrate('platform_org_b', ['--pretend' => true]));

        $this->assertSame(['MA-PRETEND'], self::codes($e));
        $this->assertFalse(self::hasTable('platform_org_b', 'migrations'));
    }

    public function test_a_protected_database_without_its_execution_record_table_is_refused_unless_the_set_creates_it(): void
    {
        $this->marker('platform_pg_org_b', true);
        $one = $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $this->approve(['2026_12_01_000001_ma_one' => [$one]]);

        $e = self::refusal(fn () => $this->migrate('platform_org_b'));
        $this->assertSame(['MA-EVIDENCE'], self::codes($e));
        $this->assertFalse(self::hasTable('platform_org_b', 'ma_one'));
        $this->assertFalse(self::hasTable('platform_org_b', 'migrations'), 'refused before the history table is created');

        $evidence = "{$this->migrations}/" . ApprovedMigrator::CENTRAL_EVIDENCE . '.php';
        copy(base_path('database/migrations/' . ApprovedMigrator::CENTRAL_EVIDENCE . '.php'), $evidence);
        $this->approve(['2026_12_01_000001_ma_one' => [$one], ApprovedMigrator::CENTRAL_EVIDENCE => [$evidence]]);
        $this->migrate('platform_org_b');

        $this->assertTrue(self::hasTable('platform_org_b', 'ma_one'));
        $this->assertSame(['2026_11_16_380000_create_platform_migration_executions', '2026_12_01_000001_ma_one'], array_map(static fn ($r) => $r->migration, self::evidence('platform_org_b')), 'records made before the table existed are written once it does');
    }

    public function test_the_execution_record_is_append_only(): void
    {
        $one = $this->migration('2026_12_01_000001_ma_one', 'ma_one');
        $this->approve(['2026_12_01_000001_ma_one' => [$one]]);
        $this->migrate();

        foreach (['UPDATE platform_migration_executions SET approval_ref = \'x\'', 'DELETE FROM platform_migration_executions', 'TRUNCATE platform_migration_executions'] as $sql) {
            try {
                DB::connection(self::TARGET)->statement($sql);
                $this->fail("{$sql} must be refused");
            } catch (\Illuminate\Database\QueryException $e) {
                $this->assertStringContainsString('append-only', $e->getMessage());
            }
        }
        $this->assertCount(1, self::evidence(self::TARGET));
    }

    private function context(string $id, string $database): OrganisationContext
    {
        return $this->factory->establish(new ResolvedOrganisation(TenantId::fromString($id), new DatabaseLocator('test-cluster', $database, 'env:ORG_TEST')));
    }

    /** @return array<string, array{0: string, 1: string}> every file of the real organisation set, approved for $scope */
    private static function organisationSet(string $scope = 'organisation', ?string $except = null): array
    {
        $approved = [];
        foreach ((array) config('organisation_routing.migration_paths') as $p) {
            foreach (glob("{$p}/*_*.php") ?: [] as $file) {
                $name = basename($file, '.php');
                if ($name !== $except) {
                    $approved[$name] = [$file, $scope];
                }
            }
        }

        return $approved;
    }

    public function test_m10_provisioning_an_organisation_with_one_unapproved_file_creates_nothing_in_its_database(): void
    {
        $this->marker('platform_pg_org_a', true);
        $this->approve(self::organisationSet('organisation', '2026_11_14_300400_create_outbox_events'));
        $a = $this->context(self::A, 'platform_pg_org_a');

        $e = self::refusal(static fn () => app(OrganisationMigrations::class)->apply($a));

        $this->assertSame(['MA-UNLISTED'], self::codes($e));
        $this->assertStringContainsString("database 'platform_pg_org_a'", $e->getMessage());
        foreach (['migrations', 'organisation_identity', 'outbox_events', 'platform_migration_executions'] as $t) {
            $this->assertFalse(self::hasTable('platform_org_a', $t), "A has no {$t}");
        }
    }

    public function test_m11_a_fully_approved_organisation_set_applies_with_its_own_evidence_and_the_scope_is_enforced(): void
    {
        $this->marker('platform_pg_org_a', true);
        $this->approve(self::organisationSet('central'));
        $a = $this->context(self::A, 'platform_pg_org_a');
        $e = self::refusal(static fn () => app(OrganisationMigrations::class)->apply($a));
        $this->assertSame(['MA-SCOPE'], array_values(array_unique(self::codes($e))), 'central-scope approvals do not cover an organisation database');
        $this->assertFalse(self::hasTable('platform_org_a', 'migrations'));

        $this->approve(self::organisationSet());
        $applied = app(OrganisationMigrations::class)->apply($a);

        $this->assertNotEmpty($applied);
        $this->assertSame($applied, array_map(static fn ($r) => $r->migration, DB::connection($a->connection->getName())->select('SELECT migration FROM platform_migration_executions ORDER BY id')), 'every applied migration has its record, in its own database');
        $this->assertFalse(self::hasTable('platform_org_b', 'migrations'), 'B untouched');
        $this->assertSame([], self::evidence(self::TARGET), 'nothing recorded centrally or elsewhere');

        $b = $this->context(self::B, 'platform_pg_org_b');
        $this->approve([]);
        $this->assertNotEmpty(app(OrganisationMigrations::class)->apply($b), 'an unmarked organisation database in a testing environment is unprotected');
        $this->assertSame(0, (int) DB::connection($b->connection->getName())->selectOne('SELECT count(*) AS n FROM platform_migration_executions')->n);
    }
}
