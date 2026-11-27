<?php

declare(strict_types=1);

namespace Tests\Architecture;

use App\Contexts\Platform\Application\MigrationApproval\ApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalGate;
use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalRefused;
use App\Contexts\Platform\Infrastructure\MigrationApproval\SignedJsonManifestSource;
use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalPolicy;
use App\Contexts\Platform\Application\MigrationApproval\MigrationScope;
use App\Contexts\Platform\Application\MigrationApproval\PendingMigration;
use App\Contexts\Platform\Application\MigrationApproval\Violation;
use App\Contexts\Platform\Infrastructure\MigrationApproval\ApprovedMigrator as GuardedMigrator;
use App\Contexts\Platform\Infrastructure\MigrationApproval\EnvironmentAndMarkerClassifier;
use App\Contexts\Platform\Infrastructure\OrganisationMigrations;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-420 GB-1, D-431 G-4: the EXISTING production lock (D-288, PBDIGIT-359) keeps GB-1 out of production; no new
 * security subsystem. The chain, each link verified against the real code and the repository's (UNSIGNED, D-288)
 * draft manifest (review GB1-5 corrected "signed"):
 * 1. the GB-1 table exists only where its migration ran; the migration is in the ORGANISATION migration set
 *    (config organisation_routing.migration_paths), which only OrganisationMigrations applies, through the GUARDED
 *    migrator (ApprovedMigrator);
 * 2. outside exactly `local` / `testing` every target is PROTECTED, without even probing it; an unset APP_ENV is
 *    `production` (config/app.php default; review GB1-10);
 * 3. on a protected target the GATE, as production wires it, refuses already when loading the manifest: there is no
 *    signature and no deployed key (MA-SIGNATURE). Even a signed copy of today's manifest would still refuse, because it
 *    does NOT list the GB-1 migration (the policy's MA-UNLISTED). Nothing runs either way;
 * 4. without the table, the adapter cannot answer "filed": it fails on the missing relation and never defaults to
 *    "filed" (proven on PostgreSQL in FiledDocumentsPostgresTest, against a database where the set never ran).
 * The planted counter-case shows the policy check is real: the SAME migration, listed with its true hash and the
 * organisation scope, would be approved. Signing such an entry is the Human Arb Chief's act alone.
 */
final class GovernanceFiledDocumentsProductionLockTest extends TestCase
{
    private const MIGRATION = '2026_11_27_400500_create_governance_filed_documents';
    private const FILE = 'app/Contexts/Governance/Infrastructure/Database/OrganisationMigrations/' . self::MIGRATION . '.php';

    private static function root(): string
    {
        return dirname(__DIR__, 2);
    }

    private static function pending(): PendingMigration
    {
        return new PendingMigration(self::MIGRATION, hash_file('sha256', self::root() . '/' . self::FILE));
    }

    public function test_the_migration_belongs_to_the_organisation_set_applied_only_through_the_guarded_migrator(): void
    {
        $this->assertFileExists(self::root() . '/' . self::FILE);
        $this->assertStringContainsString("'/app/Contexts/Governance/Infrastructure/Database/OrganisationMigrations'",
            (string) file_get_contents(self::root() . '/config/organisation_routing.php'));
        $constructor = (new \ReflectionClass(OrganisationMigrations::class))->getConstructor();
        $this->assertSame(GuardedMigrator::class, (string) $constructor->getParameters()[0]->getType(), 'the organisation set runs only through the approval-guarded migrator');
    }

    public function test_any_environment_but_local_or_testing_is_protected_without_probing(): void
    {
        $probe = static function (): array {
            throw new \LogicException('a non-local environment must be protected before any probe');
        };
        foreach (['production', 'staging', 'Production', 'prod'] as $environment) {
            $this->assertTrue((new EnvironmentAndMarkerClassifier($environment, \Closure::fromCallable($probe)))->isProtected('org_x'), $environment);
        }
    }

    public function test_the_repository_manifest_does_not_list_gb1_so_even_a_signed_copy_would_refuse_it(): void
    {
        $manifest = ApprovalManifest::fromJson((string) file_get_contents(self::root() . '/database/migration-approvals/manifest.json'));

        $this->assertNull($manifest->entry(self::MIGRATION));
        $verdict = (new MigrationApprovalPolicy())->verdict([self::pending()], $manifest, MigrationScope::Organisation);
        $this->assertFalse($verdict->isApproved());
        $this->assertSame(['MA-UNLISTED:' . self::MIGRATION], array_map(static fn (Violation $v): string => "{$v->code}:{$v->migration}", $verdict->violations()));
    }

    public function test_the_real_approval_gate_refuses_the_gb1_migration_on_a_protected_target(): void
    {
        // review GB1-5: the GATE, as production wires it — the real manifest source over the repository's manifest and
        // signature paths, and a protected classifier. D-288 keeps the manifest UNSIGNED, so the gate already refuses at
        // loading (MA-SIGNATURE: no signature, no deployed key), before the policy would say MA-UNLISTED.
        $root = self::root() . '/database/migration-approvals';
        $gate = new MigrationApprovalGate(
            new SignedJsonManifestSource("{$root}/manifest.json", "{$root}/manifest.json.sig", null),
            new EnvironmentAndMarkerClassifier('production', static fn (): array => ['driver' => 'pgsql']),
        );

        try {
            $gate->check('org_synthetic_pilot', [self::pending()]);
            $this->fail('the gate let the GB-1 migration run on a protected target');
        } catch (MigrationApprovalRefused $e) {
            $this->assertSame(['MA-SIGNATURE'], array_map(static fn (Violation $v): string => $v->code, $e->violations));
        }
    }

    public function test_an_unset_app_env_means_production(): void
    {
        // review GB1-10: "APP_ENV unset" is shown on the configuration default itself, not with an empty string
        $this->assertMatchesRegularExpression("/'env'\\s*=>\\s*env\\(\\s*'APP_ENV'\\s*,\\s*'production'\\s*\\)/",
            (string) file_get_contents(self::root() . '/config/app.php'));
    }

    public function test_counter_case_the_same_migration_listed_for_organisations_would_pass(): void
    {
        $listed = ApprovalManifest::fromJson(json_encode(['format' => 1, 'entries' => [[
            'migration' => self::MIGRATION, 'path' => self::FILE, 'scope' => 'organisation', 'sha256' => self::pending()->sha256,
            'approval' => ['ref' => 'counter-case only', 'by' => 'Human Arb Chief', 'at' => '2026-11-27'],
        ]]], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));

        $this->assertTrue((new MigrationApprovalPolicy())->verdict([self::pending()], $listed, MigrationScope::Organisation)->isApproved(),
            'the refusal above is caused by the missing entry, not by something else');
    }
}
