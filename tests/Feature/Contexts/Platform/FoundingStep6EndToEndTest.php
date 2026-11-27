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
            // PBDIGIT-419 S-6c-2a (D-436): the account tables, so the registrar can sign in and redeem on the S-6d page
            'database/migrations/2026_03_05_000001_create_uuid_organisations_table.php',
            'database/migrations/2026_03_05_000002_create_uuid_users_table.php',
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
        $this->assertStringNotContainsString(self::ADDRESS, $file, 'review S6c1-4: the address is used to deliver, never stored');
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

    // ---- PBDIGIT-419 S-6c-2a (D-436): the integrated A-2 evidence ----

    public function test_the_founding_registrar_redeems_the_delivered_code_on_the_redemption_page_and_r_is_bound_to_their_person(): void
    {
        // founding steps 1 … 6 for the synthetic pilot, as above: step 6 delivers the one-time code to the development file
        $this->provisioned($this->a, 'platform_pg_org_a');
        $this->step6($this->a);
        preg_match('/^code: (\S+)$/m', (string) file_get_contents($this->codes . '/' . $this->a . '.txt'), $m);
        $code = $m[1] ?? '';
        $this->assertNotSame('', $code, 'step 6 delivered a code');
        $r = trim((string) $this->reference($this->a));

        // the synthetic founding registrar: an ordinary, verified account (`.test` address), in the same central database
        $central = DB::connection('platform_central');
        $legacyOrg = (string) \Illuminate\Support\Str::uuid();
        $central->table('organisations')->insert(['id' => $legacyOrg, 'name' => 'synthetic accounts', 'slug' => 's6c2a-' . $legacyOrg, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        $accountId = (string) \Illuminate\Support\Str::uuid();
        $central->table('users')->insert(['id' => $accountId, 'organisation_id' => $legacyOrg, 'name' => 'Synthetic founding registrar', 'region' => 'x',
            'email' => "registrar-{$accountId}@synthetic-pilot.test", 'password' => 'x', 'email_verified_at' => now(), 'created_at' => now(), 'updated_at' => now()]);

        // the S-6d page, in this process, against the same central database (test configuration only)
        $default = config('database.default');
        config(['database.default' => 'platform_central', 'identity.redemption_entry.enabled' => true,
            'identity.redemption_throttle.client_key_secret' => 'test-throttle-secret-0123456789abcdef']);
        try {
            $registrar = \App\Models\User::query()->findOrFail($accountId);
            $this->actingAs($registrar)->from('/identity/claims/redeem')->post('/identity/claims/redeem', ['code' => $code])
                ->assertRedirect('/identity/claims/redeem')->assertSessionHas('success', 'redeemed')->assertSessionHasNoErrors();
        } finally {
            config(['database.default' => $default]);
        }

        // R of O is bound to the registrar's OWN Person; the bootstrap marker is set for ever (INV-CLM-2)
        $person = (new \App\Contexts\Identity\Infrastructure\PostgresAccountDirectory($central))
            ->activePersonOf(\App\Contexts\Identity\Domain\AccountId::fromString($accountId))?->value();
        $this->assertNotNull($person);
        $this->assertSame(1, $central->table('identity_bindings')->where('organisation_id', $this->a)->where('person_ref', $r)->where('person_id', $person)->count(),
            'the founding registrar\'s account is now R of O');
        $this->assertNotNull($central->table('identity_bootstrap_slots')->where('organisation_id', $this->a)->value('redeemed_at'));

        // a repeat of step 6 after the redemption issues and delivers nothing: the operation is marked delivered, so the
        // step ends before asking Identity. (The "already redeemed" answer for a crash between delivery and that mark,
        // review S6c1-2, is proven by IdentityFoundingRegistrarTest and FoundingStep6Test, not here.)
        $before = (string) file_get_contents($this->codes . '/' . $this->a . '.txt');
        $this->step6($this->a);
        $this->assertSame(1, (int) $central->selectOne("SELECT count(*) AS n FROM identity_claims WHERE organisation_id = ?::uuid AND kind = 'bootstrap'", [$this->a])->n);
        $this->assertSame($before, (string) file_get_contents($this->codes . '/' . $this->a . '.txt'));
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

    private function centralCount(string $sql): int
    {
        return (int) DB::connection('platform_central')->selectOne($sql, [$this->a])->n;
    }

    public function test_without_a_delivery_no_code_is_requested_and_the_next_run_issues_exactly_once(): void
    {
        // review S6c1-8: the refusal comes BEFORE the claim — no code exists that nobody can deliver
        $this->provisioned($this->a, 'platform_pg_org_a');
        $withDelivery = $this->childEnv;
        $this->childEnv['PLATFORM_DEV_REGISTRAR_CODE_DELIVERY'] = 'false';
        try {
            $this->step6($this->a);
            $this->fail('a code was "delivered" without a delivery');
        } catch (FoundingStepRefused $e) {
            $this->assertStringContainsString('No delivery', $e->getMessage());
        }
        $this->assertSame(0, $this->centralCount("SELECT count(*) AS n FROM identity_claims WHERE organisation_id = ?::uuid AND kind = 'bootstrap'"), 'no claim was requested');
        $this->assertSame(0, $this->centralCount('SELECT count(*) AS n FROM platform_founding_step_log WHERE organisation_id = ?::uuid'), 'no operation was started');
        $this->assertNotNull($this->reference($this->a), 'the registrar part (documents, R, registrar) is done and kept');

        $this->childEnv = $withDelivery;
        $this->step6($this->a);
        $this->assertSame(1, $this->centralCount("SELECT count(*) AS n FROM identity_claims WHERE organisation_id = ?::uuid AND kind = 'bootstrap'"), 'exactly one code, never a revoked one');
        $this->assertSame(1, $this->centralCount('SELECT count(*) AS n FROM platform_founding_step_log WHERE organisation_id = ?::uuid AND delivered_at IS NOT NULL'));
        $this->assertFileExists($this->codes . '/' . $this->a. '.txt');
    }

    public function test_a_second_run_for_the_same_organisation_while_one_holds_its_lock_is_refused_and_issues_nothing(): void
    {
        // review S6c1-1: step 6 runs under a per-organisation advisory lock on the central database. Here the test holds
        // that lock (standing in for a concurrent run); the child must refuse before any document, reference or code
        $this->provisioned($this->a, 'platform_pg_org_a');
        $central = DB::connection('platform_central');
        $this->assertTrue((bool) $central->selectOne("SELECT pg_try_advisory_lock(hashtextextended('platform:founding-step-6:' || ?, 0)) AS ok", [$this->a])->ok);
        try {
            $this->step6($this->a);
            $this->fail('a second concurrent run was not refused');
        } catch (FoundingStepRefused $e) {
            $this->assertStringContainsString('in progress', $e->getMessage());
        } finally {
            $central->selectOne("SELECT pg_advisory_unlock(hashtextextended('platform:founding-step-6:' || ?, 0)) AS ok", [$this->a]);
        }
        $this->assertSame(0, (int) $this->orgDb($this->a, 'platform_pg_org_a')->selectOne('SELECT count(*) AS n FROM gov_filed_documents')->n);
        $this->assertNull($this->reference($this->a));
        $this->assertSame(0, $this->centralCount("SELECT count(*) AS n FROM identity_claims WHERE organisation_id = ?::uuid"));

        // released: the step runs, and the lock is released again after it (a third run finds it free)
        $this->step6($this->a);
        $this->assertSame(1, $this->centralCount("SELECT count(*) AS n FROM identity_claims WHERE organisation_id = ?::uuid AND kind = 'bootstrap'"));
        $this->assertTrue((bool) $central->selectOne("SELECT pg_try_advisory_lock(hashtextextended('platform:founding-step-6:' || ?, 0)) AS ok", [$this->a])->ok, 'the child released its lock');
        $central->selectOne("SELECT pg_advisory_unlock(hashtextextended('platform:founding-step-6:' || ?, 0)) AS ok", [$this->a]);
    }

    public function test_a_repeat_with_changed_document_bytes_is_refused_and_changes_nothing(): void
    {
        // review S6c1-9: GB-1 filing is idempotent per reference; other bytes under the same reference are refused
        // (document_conflict), and nothing after the documents runs
        $this->provisioned($this->a, 'platform_pg_org_a');
        $this->step6($this->a);
        $before = (string) file_get_contents($this->codes . '/' . $this->a. '.txt');
        $other = "%PDF-1.7\n% other synthetic statutes (fictitious)\n";
        $changed = FoundingSubmission::of([
            ['ref' => 'doc:statutes', 'mediaType' => 'application/pdf', 'bytes' => $other, 'expectedFingerprint' => 'sha256:' . hash('sha256', $other)],
            ['ref' => 'doc:naming', 'mediaType' => 'application/pdf', 'bytes' => self::NAMING, 'expectedFingerprint' => 'sha256:' . hash('sha256', self::NAMING)],
        ], 'doc:statutes', 'doc:naming', 'registrar', '2026-11-27', self::ADDRESS);
        try {
            $this->step6($this->a, $changed);
            $this->fail('changed bytes under a filed reference were accepted');
        } catch (FoundingStepRefused $e) {
            // GB-1's reason for other bytes under a filed reference (the review expected idempotency_key_reused)
            $this->assertStringContainsString('document_conflict', $e->getMessage());
            $this->assertStringNotContainsString('other synthetic statutes', $e->getMessage());
        }
        $this->assertSame(1, $this->centralCount("SELECT count(*) AS n FROM identity_claims WHERE organisation_id = ?::uuid AND kind = 'bootstrap'"));
        $this->assertSame($before, (string) file_get_contents($this->codes . '/' . $this->a. '.txt'));
    }

    public function test_a_repeat_with_a_changed_office_or_date_is_refused_under_the_fixed_key_and_changes_nothing(): void
    {
        // review S6c1-9: the registrar's idempotency key is fixed per organisation, so other office / from values replay
        // under it and Governance refuses them (idempotency_key_reused) — fail closed; the recorded registrar stays
        $this->provisioned($this->a, 'platform_pg_org_a');
        $this->step6($this->a);
        $docs = [
            ['ref' => 'doc:statutes', 'mediaType' => 'application/pdf', 'bytes' => self::STATUTES, 'expectedFingerprint' => 'sha256:' . hash('sha256', self::STATUTES)],
            ['ref' => 'doc:naming', 'mediaType' => 'application/pdf', 'bytes' => self::NAMING, 'expectedFingerprint' => 'sha256:' . hash('sha256', self::NAMING)],
        ];
        foreach (['office' => ['chair', '2026-11-27'], 'date' => ['registrar', '2026-11-28']] as $what => [$office, $from]) {
            try {
                $this->step6($this->a, FoundingSubmission::of($docs, 'doc:statutes', 'doc:naming', $office, $from, self::ADDRESS));
                $this->fail("a changed {$what} was accepted");
            } catch (FoundingStepRefused $e) {
                $this->assertStringContainsString('idempotency_key_reused', $e->getMessage(), $what);
            }
        }
        $registrar = $this->orgDb($this->a, 'platform_pg_org_a')->select('SELECT office FROM gov_founding_registrars');
        $this->assertSame(['registrar'], array_map(static fn (object $r): string => $r->office, $registrar));
        $this->assertSame(1, $this->centralCount("SELECT count(*) AS n FROM identity_claims WHERE organisation_id = ?::uuid AND kind = 'bootstrap'"));
    }

    public function test_the_code_appears_in_no_refusal_and_in_no_application_log(): void
    {
        // review S6c1-7: the code reaches the delivery only; the child's own log and a later refusal never carry it
        $log = base_path('storage/logs/laravel.log');
        $offset = is_file($log) ? (int) filesize($log) : 0;
        $this->provisioned($this->a, 'platform_pg_org_a');
        $this->step6($this->a);
        preg_match('/^code: (\S+)$/m', (string) file_get_contents($this->codes . '/' . $this->a. '.txt'), $m);
        $code = $m[1] ?? '';
        $this->assertNotSame('', $code);
        try {
            $this->step6($this->a, self::submission('sha256:' . hash('sha256', 'other bytes')));
            $this->fail('a wrong fingerprint was accepted');
        } catch (FoundingStepRefused $e) {
            $this->assertStringNotContainsString($code, $e->getMessage());
        }
        $written = is_file($log) ? (string) file_get_contents($log, false, null, $offset) : '';
        $this->assertStringNotContainsString($code, $written, 'the code is not in the application log');
        $this->assertStringNotContainsString(self::ADDRESS, $written, 'nor is the address');
    }
}
