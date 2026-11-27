<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Platform;

use App\Contexts\Identity\Domain\ClaimCode;
use App\Contexts\Platform\Application\FoundingRefused;
use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Platform\Application\FoundingSubmission;
use App\Contexts\Platform\Application\FoundOrganisation;
use App\Contexts\Platform\Application\Ports\ContactAccounts;
use App\Contexts\Platform\Application\Ports\LegacyOrganisationRegister;
use App\Contexts\Platform\Application\RecordFoundingRecords;
use App\Contexts\Platform\Domain\CounterpartyVerification;
use App\Contexts\Platform\Domain\DatabaseLocator;
use App\Contexts\Platform\Domain\FoundingApplication;
use App\Contexts\Platform\Domain\ServiceOperationGrant;
use App\Contexts\Platform\Infrastructure\EnvironmentDatabaseLogin;
use App\Contexts\Platform\Infrastructure\EnvironmentSyntheticPilots;
use App\Contexts\Platform\Infrastructure\OrganisationConnectionFactory;
use App\Contexts\Platform\Infrastructure\PostgresOrganisationReadinessProbe;
use App\Contexts\Platform\Infrastructure\PostgresServedOrganisationRepository;
use App\Contexts\Platform\Infrastructure\ProcessOrganisationProvisioner;
use App\Contexts\Platform\Application\ResolvedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;
use Tests\Isolated\Pbdigit274\Support\DatabaseIdentityGuard;
use Tests\Support\MembershipPgIsolatedDatabase;
use Tests\Support\PlatformPgIsolatedDatabases;

/**
 * PBDIGIT-419 S-6c-1, founding step 6 END TO END on the isolated cluster (D-433 Q-4 … Q-8; I-TDD-02 §9.2–9.4):
 * the real child process (`platform:prepare-organisation-database --founding-records`), the real Governance (GB-1
 * filing, BootstrapFoundingRegistrar) in the organisation's own database, the real Identity (IssueReference,
 * IssueBootstrapClaim) and the founding step log in the central database, and the development code delivery.
 *
 * The CENTRAL database of both processes is `platform_central` (recreated for every test), with exactly the central
 * tables step 6 uses; the organisation database is a real one prepared by step 3 in its own child process.
 */
final class FoundingStep6EndToEndTest extends MembershipPostgresTestCase
{
    // fresh ids per test: this suite's central database is not reset between tests (migrate:fresh once per run)
    private string $a;
    private string $b;
    private const ADDRESS = 'registrar@synthetic-pilot.test';
    private const STATUTES = "%PDF-1.7\n% synthetic statutes of the PublicDigit Synthetic Pilot (fictitious)\n\0\xff";
    private const NAMING = "%PDF-1.7\n% synthetic founding decision naming the registrar (fictitious)\n";

    private OrganisationConnectionFactory $factory;
    /** @var array<string, string> */
    private array $childEnv;
    private string $codes;

    protected function setUp(): void
    {
        if (!PlatformPgIsolatedDatabases::isIsolatedRun(getenv())) {
            $this->markTestSkipped(PlatformPgIsolatedDatabases::SKIP_REASON);
        }
        parent::setUp();
        PlatformPgIsolatedDatabases::register(getenv());
        PlatformPgIsolatedDatabases::reset();
        $this->a = (string) \Illuminate\Support\Str::uuid();
        $this->b = (string) \Illuminate\Support\Str::uuid();
        // the central database of BOTH processes: platform_central, dropped and recreated for every test by reset(), with
        // exactly the central tables step 6 uses (the registry, Identity, the founding step log)
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--database' => 'platform_central', '--force' => true, '--path' => [
            'database/migrations/2026_11_13_170000_create_platform_served_organisations.php',
            'database/migrations/2026_11_14_310000_add_founding_application_to_platform_served_organisations.php',
            'database/migrations/2026_11_13_100000_create_identity_minimal_persons_and_context_refs.php',
            'database/migrations/2026_11_15_610000_create_identity_issued_references.php',
            'database/migrations/2026_11_15_620000_create_identity_claims_and_bindings.php',
            'database/migrations/2026_11_15_630000_identity_redemption_and_claim_cleanup_safety.php',
            'database/migrations/2026_11_27_640000_identity_bootstrap_claims.php',
            'database/migrations/2026_11_27_650000_create_platform_founding_step_log.php',
        ]]);
        $s = DatabaseIdentityGuard::connectionSettings(getenv(), MembershipPgIsolatedDatabase::CREDENTIAL_PREFIX);
        $this->factory = new OrganisationConnectionFactory(
            ['test-cluster' => ['host' => $s['host'], 'port' => $s['port'], 'sslmode' => 'prefer']],
            new EnvironmentDatabaseLogin(['ORG_TEST_USERNAME' => $s['username'], 'ORG_TEST_PASSWORD' => $s['password']]),
        );
        $this->codes = sys_get_temp_dir() . '/pbdigit419-s6c1-codes-' . bin2hex(random_bytes(5));
        $central = (string) DB::connection('platform_central')->getDatabaseName();
        $this->childEnv = ['APP_ENV' => 'testing', 'DATABASE_URL' => '', 'DB_CONNECTION' => 'pgsql',
            'ORGANISATION_DB_CLUSTERS' => json_encode(['test-cluster' => ['host' => $s['host'], 'port' => (int) $s['port'], 'sslmode' => 'prefer']], JSON_THROW_ON_ERROR),
            'ORG_TEST_USERNAME' => (string) $s['username'], 'ORG_TEST_PASSWORD' => (string) $s['password'],
            'IDENTITY_BOOTSTRAP_CLAIMS_ENABLED' => 'true', 'PLATFORM_SYNTHETIC_PILOTS' => $this->a,
            'PLATFORM_DEV_REGISTRAR_CODE_DELIVERY' => 'true', 'PLATFORM_DEV_REGISTRAR_CODE_DIRECTORY' => $this->codes];
        foreach (['DB_', 'DB_AUDIT_', 'DB_PGSQL_GEO_'] as $prefix) {
            $this->childEnv += [$prefix . 'HOST' => (string) $s['host'], $prefix . 'PORT' => (string) $s['port'], $prefix . 'DATABASE' => $central,
                $prefix . 'USERNAME' => (string) $s['username'], $prefix . 'PASSWORD' => (string) $s['password']];
        }
    }

    protected function tearDown(): void
    {
        foreach (glob($this->codes . '/*') ?: [] as $f) {
            unlink($f);
        }
        if (is_dir($this->codes)) {
            rmdir($this->codes);
        }
        foreach (array_keys(DB::getConnections()) as $name) {
            DB::disconnect($name);
        }
        parent::tearDown();
    }

    private static function registry(): PostgresServedOrganisationRepository
    {
        return new PostgresServedOrganisationRepository(DB::connection('platform_central'));
    }

    private function provisioner(): ProcessOrganisationProvisioner
    {
        return new ProcessOrganisationProvisioner(base_path(), $this->childEnv);
    }

    /** Steps 1 … 3 through the real FoundOrganisation (step 3 in its own child process). */
    private function provisioned(string $id, string $database): void
    {
        $neverLegacy = new class implements LegacyOrganisationRegister {
            public function contains(TenantId $id): bool
            {
                return false;
            }
        };
        $contacts = new class implements ContactAccounts {
            public function activeCount(array $accountIds): int
            {
                return 1;
            }
        };
        $founding = new FoundOrganisation(self::registry(), $neverLegacy, $this->provisioner(),
            new PostgresOrganisationReadinessProbe(self::registry(), $this->factory, array_values((array) config('organisation_routing.migration_paths'))), $contacts);
        $o = TenantId::fromString($id);
        $founding->register($o, new FoundingApplication('founding-evidence:synthetic', '11111111-1111-4111-8111-111111111111', ['22222222-2222-4222-8222-222222222222']));
        $founding->verifyCounterparty($o, new CounterpartyVerification('agreement:' . $id));
        $founding->recordServiceOperationGrant($o, new ServiceOperationGrant('terms-2026-11', new \DateTimeImmutable('2026-11-27T10:00:00Z'), 'account:1', [str_repeat('a', 64)]));
        $founding->startProvisioning($o);
        $founding->provision($o, new DatabaseLocator('test-cluster', $database, 'env:ORG_TEST'));
    }

    private static function submission(?string $namingFingerprint = null): FoundingSubmission
    {
        return FoundingSubmission::of([
            ['ref' => 'doc:statutes', 'mediaType' => 'application/pdf', 'bytes' => self::STATUTES, 'expectedFingerprint' => 'sha256:' . hash('sha256', self::STATUTES)],
            ['ref' => 'doc:naming', 'mediaType' => 'application/pdf', 'bytes' => self::NAMING, 'expectedFingerprint' => $namingFingerprint ?? 'sha256:' . hash('sha256', self::NAMING)],
        ], 'doc:statutes', 'doc:naming', 'registrar', '2026-11-27', self::ADDRESS);
    }

    private function step6(string $id, ?FoundingSubmission $submission = null): void
    {
        (new RecordFoundingRecords(self::registry(), new EnvironmentSyntheticPilots('testing', [$this->a, $this->b]), $this->provisioner()))
            ->record(TenantId::fromString($id), $submission ?? self::submission());
    }

    /** @return Connection organisation $id's own database (read-only inspection) */
    private function orgDb(string $id, string $database): Connection
    {
        return $this->factory->establish(new ResolvedOrganisation(TenantId::fromString($id), new DatabaseLocator('test-cluster', $database, 'env:ORG_TEST')))->connection;
    }

    private function reference(string $id): ?string
    {
        return DB::connection('platform_central')->selectOne("SELECT ref FROM identity_issued_references WHERE organisation_id = ?::uuid AND entry_ref = 'founding:registrar'", [$id])?->ref;
    }

    // ---- the whole step ----

    public function test_step_6_files_the_documents_records_the_registrar_as_r_and_delivers_the_bootstrap_code_once(): void
    {
        $this->provisioned($this->a, 'platform_pg_org_a');
        $this->step6($this->a);

        $org = $this->orgDb($this->a, 'platform_pg_org_a');
        $this->assertSame(['doc:naming', 'doc:statutes'], array_map(static fn (object $r): string => $r->document_ref,
            $org->select('SELECT document_ref FROM gov_filed_documents ORDER BY document_ref')), 'both founding documents filed (GB-1)');
        $r = $this->reference($this->a);
        $this->assertNotNull($r, 'Identity issued R for the entry founding:registrar (D-433 Q-5)');
        $registrar = $org->selectOne('SELECT office, holder, statutes_ref, naming_decision_ref FROM gov_founding_registrars');
        $this->assertSame(['registrar', trim($r), 'doc:statutes', 'doc:naming'], [$registrar->office, $registrar->holder, $registrar->statutes_ref, $registrar->naming_decision_ref],
            'the founding registrar is recorded with person = R (D-433 Q-6)');

        $claim = DB::connection('platform_central')->selectOne("SELECT claim_id, person_ref, state, code_hash, founding_decision_ref FROM identity_claims WHERE organisation_id = ?::uuid AND kind = 'bootstrap'", [$this->a]);
        $this->assertSame([trim($r), 'issued', 'doc:naming'], [trim($claim->person_ref), $claim->state, $claim->founding_decision_ref]);
        $file = (string) file_get_contents($this->codes . '/' . $this->a. '.txt');
        $this->assertStringContainsString(self::ADDRESS, $file);
        $this->assertMatchesRegularExpression('/^code: (\S+)$/m', $file);
        preg_match('/^code: (\S+)$/m', $file, $m);
        $this->assertSame($claim->code_hash, ClaimCode::fromString($m[1])->hash(), 'the delivered code is the issued claim\'s code');
        $log = DB::connection('platform_central')->select('SELECT op_id::text AS op_id, delivered_at FROM platform_founding_step_log WHERE organisation_id = ?::uuid', [$this->a]);
        $this->assertCount(1, $log);
        $this->assertNotNull($log[0]->delivered_at, 'the operation is marked delivered');

        // a repeat after the delivery: nothing new is issued or sent
        $before = $file;
        $this->step6($this->a);
        $this->assertSame(1, (int) DB::connection('platform_central')->selectOne("SELECT count(*) AS n FROM identity_claims WHERE organisation_id = ?::uuid AND kind = 'bootstrap'", [$this->a])->n);
        $this->assertSame($before, (string) file_get_contents($this->codes . '/' . $this->a. '.txt'), 'no second code is delivered');
        $this->assertSame(1, (int) DB::connection('platform_central')->selectOne('SELECT count(*) AS n FROM platform_founding_step_log WHERE organisation_id = ?::uuid', [$this->a])->n);
        $this->assertSame(2, (int) $org->selectOne('SELECT count(*) AS n FROM gov_filed_documents')->n);
    }

    public function test_an_organisation_not_on_the_allow_list_is_refused_inside_the_dedicated_process_and_nothing_is_written(): void
    {
        // the child's own gate (Q-8): its allow-list names only A; the parent is bypassed to reach the child directly
        $this->provisioned($this->b, 'platform_pg_org_b');
        try {
            $this->provisioner()->record(TenantId::fromString($this->b), self::submission());
            $this->fail('step 6 ran for an organisation not on the allow-list');
        } catch (FoundingStepRefused | FoundingRefused $e) {
            $this->assertStringContainsString('synthetic pilot', $e->getMessage());
            $this->assertStringNotContainsString(self::ADDRESS, $e->getMessage());
        }
        $this->assertSame(0, (int) $this->orgDb($this->b, 'platform_pg_org_b')->selectOne('SELECT count(*) AS n FROM gov_filed_documents')->n);
        $this->assertNull($this->reference($this->b));
        $this->assertFalse(is_file($this->codes . '/' . $this->b. '.txt'));
    }

    public function test_a_refused_document_stops_the_step_before_the_registrar_the_reference_and_the_code(): void
    {
        $this->provisioned($this->a, 'platform_pg_org_a');
        try {
            $this->step6($this->a, self::submission('sha256:' . hash('sha256', 'other bytes')));
            $this->fail('a wrong fingerprint was accepted');
        } catch (FoundingStepRefused $e) {
            $this->assertStringContainsString('fingerprint_mismatch', $e->getMessage());
            foreach ([self::ADDRESS, bin2hex(self::NAMING), 'synthetic founding decision'] as $secret) {
                $this->assertStringNotContainsString($secret, $e->getMessage(), 'no address or document content in the refusal');
            }
        }
        $org = $this->orgDb($this->a, 'platform_pg_org_a');
        $this->assertNull($org->selectOne('SELECT 1 FROM gov_founding_registrars'), 'no registrar after a refused document');
        $this->assertNull($this->reference($this->a), 'no reference: the sequence stopped at the documents');
        $this->assertSame(0, (int) DB::connection('platform_central')->selectOne("SELECT count(*) AS n FROM identity_claims WHERE organisation_id = ?::uuid", [$this->a])->n);
        $this->assertSame(0, (int) DB::connection('platform_central')->selectOne('SELECT count(*) AS n FROM platform_founding_step_log WHERE organisation_id = ?::uuid', [$this->a])->n);
        $this->assertFalse(is_file($this->codes . '/' . $this->a. '.txt'));
    }

    public function test_without_the_development_delivery_the_code_is_not_sent_and_the_next_run_reissues(): void
    {
        $this->provisioned($this->a, 'platform_pg_org_a');
        $withoutDelivery = $this->childEnv;
        $this->childEnv['PLATFORM_DEV_REGISTRAR_CODE_DELIVERY'] = 'false';
        try {
            $this->step6($this->a);
            $this->fail('a code was "delivered" without a delivery');
        } catch (FoundingStepRefused $e) {
            $this->assertStringContainsString('No delivery', $e->getMessage());
        }
        $first = DB::connection('platform_central')->selectOne("SELECT claim_id FROM identity_claims WHERE organisation_id = ?::uuid AND kind = 'bootstrap'", [$this->a])->claim_id;
        $this->assertNull(DB::connection('platform_central')->selectOne('SELECT delivered_at FROM platform_founding_step_log WHERE organisation_id = ?::uuid', [$this->a])->delivered_at);

        $this->childEnv = $withoutDelivery;
        $this->step6($this->a);
        $this->assertSame('revoked', DB::connection('platform_central')->selectOne('SELECT state FROM identity_claims WHERE claim_id = ?', [$first])->state, 'the undelivered code was revoked by the deliberate reissue (§9.3)');
        $this->assertSame(1, (int) DB::connection('platform_central')->selectOne("SELECT count(*) AS n FROM identity_claims WHERE organisation_id = ?::uuid AND kind = 'bootstrap' AND state = 'issued'", [$this->a])->n);
        $this->assertSame(2, (int) DB::connection('platform_central')->selectOne('SELECT count(*) AS n FROM platform_founding_step_log WHERE organisation_id = ?::uuid', [$this->a])->n);
        $this->assertFileExists($this->codes . '/' . $this->a. '.txt');
    }
}
