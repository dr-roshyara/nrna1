<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Calendar;

use App\Contexts\Organisation\Application\Calendar\CalendarCommandOutcome;
use App\Contexts\Organisation\Application\Calendar\EstablishTimeZone;
use App\Contexts\Organisation\Application\Calendar\EstablishTimeZoneHandler;
use App\Contexts\Organisation\Application\Published\CalendarRefusal;
use App\Contexts\Organisation\Application\Published\OrganisationCalendarQuery;
use App\Contexts\Platform\Application\FoundingSubmission;
use App\Contexts\Platform\Application\FoundOrganisation;
use App\Contexts\Platform\Application\Ports\ContactAccounts;
use App\Contexts\Platform\Application\Ports\LegacyOrganisationRegister;
use App\Contexts\Platform\Application\Ports\ServedOrganisationRepository;
use App\Contexts\Platform\Application\RecordFoundingRecords;
use App\Contexts\Platform\Application\ResolutionService;
use App\Contexts\Platform\Application\ResolvedOrganisation;
use App\Contexts\Platform\Domain\CounterpartyVerification;
use App\Contexts\Platform\Domain\DatabaseLocator;
use App\Contexts\Platform\Domain\FoundingApplication;
use App\Contexts\Platform\Domain\ServiceOperationGrant;
use App\Contexts\Platform\Infrastructure\EnvironmentDatabaseLogin;
use App\Contexts\Platform\Infrastructure\EnvironmentSyntheticPilots;
use App\Contexts\Platform\Infrastructure\OrganisationConnectionFactory;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\PostgresOrganisationReadinessProbe;
use App\Contexts\Platform\Infrastructure\PostgresServedOrganisationRepository;
use App\Contexts\Platform\Infrastructure\ProcessOrganisationProvisioner;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;
use Tests\Isolated\Pbdigit274\Support\DatabaseIdentityGuard;
use Tests\Support\MembershipPgIsolatedDatabase;
use Tests\Support\PlatformPgIsolatedDatabases;

/**
 * S-6e END TO END (PBDIGIT-419; D-449; D-452; plan Rev 2.1 §7.4) on the isolated cluster: two synthetic organisations
 * are founded through S-6c-1's REAL path (steps 1–3, then step 6 in its dedicated child process: GB-1 filing,
 * Identity's R, BootstrapFoundingRegistrar with person = R), made operational through FoundOrganisation, and then the
 * calendar command runs through the PRODUCTION container: the bound CalendarAuthority (the Governance-backed adapter,
 * the published FoundingRegistrarQuery closing the real Governance boundary), the routed calendar store and the
 * organisation DATABASE's clock. No routing double (TestRouting) and no fixed clock.
 *
 * Routing (S6EV-9): `routed()` performs exactly the steps of Platform's E-2 job middleware (EstablishOrganisationContext:
 * resolve through the REGISTRY with the production ResolutionService, establish the organisation's own connection,
 * bind OrganisationContext for the operation, forget and release afterwards), because the calendar commands have no
 * production caller yet (D-452 Q-E4). The production ContainerRoutedOrganisation answers every routed adapter.
 *
 * "Nothing recorded" (S6EV-7): no row in any org_calendar_* table and no change in any gov_* table — EXCEPT
 * gov_decision_log_heads, which the boundary close writes by design.
 */
final class S6eCalendarAuthorityEndToEndTest extends MembershipPostgresTestCase
{
    private const STATUTES = "%PDF-1.7\n% synthetic statutes of the PublicDigit Synthetic Pilot (fictitious)\n\0\xff";
    private const NAMING = "%PDF-1.7\n% synthetic founding decision naming the registrar (fictitious)\n";

    private string $a;
    private string $b;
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
        $this->codes = sys_get_temp_dir() . '/pbdigit419-s6e-codes-' . bin2hex(random_bytes(5));
        $central = (string) DB::connection('platform_central')->getDatabaseName();
        // S6EV-7: BOTH synthetic organisations are allow-listed in the child process (the step-6 gate, D-433 Q-8)
        $this->childEnv = ['APP_ENV' => 'testing', 'DATABASE_URL' => '', 'DB_CONNECTION' => 'pgsql',
            'ORGANISATION_DB_CLUSTERS' => json_encode(['test-cluster' => ['host' => $s['host'], 'port' => (int) $s['port'], 'sslmode' => 'prefer']], JSON_THROW_ON_ERROR),
            'ORG_TEST_USERNAME' => (string) $s['username'], 'ORG_TEST_PASSWORD' => (string) $s['password'],
            'IDENTITY_BOOTSTRAP_CLAIMS_ENABLED' => 'true', 'PLATFORM_SYNTHETIC_PILOTS' => $this->a . ',' . $this->b,
            'PLATFORM_DEV_REGISTRAR_CODE_DELIVERY' => 'true', 'PLATFORM_DEV_REGISTRAR_CODE_DIRECTORY' => $this->codes];
        foreach (['DB_', 'DB_AUDIT_', 'DB_PGSQL_GEO_'] as $prefix) {
            $this->childEnv += [$prefix . 'HOST' => (string) $s['host'], $prefix . 'PORT' => (string) $s['port'], $prefix . 'DATABASE' => $central,
                $prefix . 'USERNAME' => (string) $s['username'], $prefix . 'PASSWORD' => (string) $s['password']];
        }
        // the production routing reads these: the registry on platform_central and this cluster's connections
        $this->app->instance(ServedOrganisationRepository::class, self::registry());
        $this->app->instance(OrganisationConnectionFactory::class, $this->factory);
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

    private function founding(): FoundOrganisation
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

        return new FoundOrganisation(self::registry(), $neverLegacy, new ProcessOrganisationProvisioner(base_path(), $this->childEnv),
            new PostgresOrganisationReadinessProbe(self::registry(), $this->factory, array_values((array) config('organisation_routing.migration_paths'))), $contacts);
    }

    /** S-6c-1's real path: steps 1–3, step 6 in its dedicated process, then operational. Returns R (Identity's reference). */
    private function found(string $id, string $database, string $registrarFrom): string
    {
        $o = TenantId::fromString($id);
        $f = $this->founding();
        $f->register($o, new FoundingApplication('founding-evidence:synthetic', '11111111-1111-4111-8111-111111111111', ['22222222-2222-4222-8222-222222222222']));
        $f->verifyCounterparty($o, new CounterpartyVerification('agreement:' . $id));
        $f->recordServiceOperationGrant($o, new ServiceOperationGrant('terms-2026-11', new \DateTimeImmutable('2026-11-27T10:00:00Z'), 'account:1', [str_repeat('a', 64)]));
        $f->startProvisioning($o);
        $f->provision($o, new DatabaseLocator('test-cluster', $database, 'env:ORG_TEST'));
        (new RecordFoundingRecords(self::registry(), new EnvironmentSyntheticPilots('testing', [$this->a, $this->b]), new ProcessOrganisationProvisioner(base_path(), $this->childEnv)))
            ->record($o, FoundingSubmission::of([
                ['ref' => 'doc:statutes', 'mediaType' => 'application/pdf', 'bytes' => self::STATUTES, 'expectedFingerprint' => 'sha256:' . hash('sha256', self::STATUTES)],
                ['ref' => 'doc:naming', 'mediaType' => 'application/pdf', 'bytes' => self::NAMING, 'expectedFingerprint' => 'sha256:' . hash('sha256', self::NAMING)],
            ], 'doc:statutes', 'doc:naming', 'registrar', $registrarFrom, 'registrar@synthetic-pilot.test'));
        $f->markOperational($o);

        $r = DB::connection('platform_central')->selectOne("SELECT ref FROM identity_issued_references WHERE organisation_id = ?::uuid AND entry_ref = 'founding:registrar'", [$id])?->ref;
        self::assertNotNull($r);

        return trim((string) $r);
    }

    /**
     * The steps of Platform's E-2 job middleware (EstablishOrganisationContext), for one operation routed to $id.
     *
     * @template T
     * @param \Closure(): T $operation
     * @return T
     */
    private function routed(string $id, \Closure $operation): mixed
    {
        $resolved = app(ResolutionService::class)->resolve($id);   // the REGISTRY decides: operational only
        $factory = app(OrganisationConnectionFactory::class);
        $context = $factory->establish($resolved);
        app()->instance(OrganisationContext::class, $context);
        try {
            return $operation();
        } finally {
            app()->forgetInstance(OrganisationContext::class);
            $factory->release($context);
        }
    }

    /**
     * Row counts of every org_calendar_* and gov_* table in organisation $id's own database, except the boundary head
     * (S6EV-7). Read-only inspection on a connection opened and released for this call only (the factory names the
     * connection after the organisation, so a routed operation's release would otherwise close it).
     *
     * @return array<string, int>
     */
    private function recorded(string $id, string $database): array
    {
        $context = $this->factory->establish(new ResolvedOrganisation(TenantId::fromString($id), new DatabaseLocator('test-cluster', $database, 'env:ORG_TEST')));
        try {
            $db = $context->connection;
            $out = [];
            foreach ($db->select("SELECT table_name FROM information_schema.tables WHERE table_schema = 'public'
                    AND (table_name LIKE 'org\\_calendar\\_%' OR table_name LIKE 'gov\\_%') AND table_name <> 'gov_decision_log_heads' ORDER BY table_name") as $t) {
                $out[$t->table_name] = (int) $db->selectOne("SELECT count(*) AS n FROM \"{$t->table_name}\"")->n;
            }

            return $out;
        } finally {
            $this->factory->release($context);
        }
    }

    private function establish(string $routedTo, string $for, string $actor, string $zone = 'Europe/Berlin'): CalendarCommandOutcome
    {
        return $this->routed($routedTo, static fn (): CalendarCommandOutcome => app(EstablishTimeZoneHandler::class)
            ->handle(new EstablishTimeZone(TenantId::fromString($for), ActorId::fromString($actor), $zone)));
    }

    public function test_only_the_founding_registrar_establishes_the_time_zone_then_today_answers_and_each_organisation_stays_isolated(): void
    {
        $rA = $this->found($this->a, 'platform_pg_org_a', '2020-01-01');
        $rB = $this->found($this->b, 'platform_pg_org_b', '2020-01-01');
        $beforeA = $this->recorded($this->a, 'platform_pg_org_a');
        $beforeB = $this->recorded($this->b, 'platform_pg_org_b');
        $this->assertSame(0, $beforeA['org_calendar_time_zones'] ?? -1, 'the calendar store exists and is empty');
        $this->assertGreaterThan(0, $beforeA['gov_founding_registrars'] ?? 0, 'the founding registrar is recorded (S-6c-1 path)');

        // (2) another person; (5) B's registrar acting on A, and A's registrar acting on B: refused, nothing recorded anywhere
        $this->assertSame(CalendarCommandOutcome::NotAuthorised, $this->establish($this->a, $this->a, 'R-someone-else-entirely'));
        $this->assertSame(CalendarCommandOutcome::NotAuthorised, $this->establish($this->a, $this->a, $rB));
        $this->assertSame(CalendarCommandOutcome::NotAuthorised, $this->establish($this->b, $this->b, $rA));
        $this->assertSame($beforeA, $this->recorded($this->a, 'platform_pg_org_a'));
        $this->assertSame($beforeB, $this->recorded($this->b, 'platform_pg_org_b'));

        // (6) routed to A, the command names B: the tenant mismatch propagates (D-452 D-S2 (b)), nothing recorded
        try {
            $this->establish($this->a, $this->b, $rB);
            $this->fail('expected NotTheRoutedOrganisation');
        } catch (NotTheRoutedOrganisation) {
        }
        $this->assertSame($beforeA, $this->recorded($this->a, 'platform_pg_org_a'));
        $this->assertSame($beforeB, $this->recorded($this->b, 'platform_pg_org_b'));

        // (7) inside an open transaction on the organisation's connection: the boundary close's LogicException propagates
        try {
            $this->routed($this->a, function () use ($rA): void {
                $connection = app(OrganisationContext::class)->connection;
                $connection->beginTransaction();
                try {
                    app(EstablishTimeZoneHandler::class)->handle(new EstablishTimeZone(TenantId::fromString($this->a), ActorId::fromString($rA), 'Europe/Berlin'));
                } finally {
                    $connection->rollBack();
                }
            });
            $this->fail('expected the boundary close to refuse inside an open transaction');
        } catch (\LogicException $e) {
            $this->assertStringContainsString('outside any open transaction', $e->getMessage());
        }
        $this->assertSame($beforeA, $this->recorded($this->a, 'platform_pg_org_a'));

        // (1) the registrar of A establishes Europe/Berlin through the production container; then A's today() answers
        $this->assertSame(CalendarCommandOutcome::Recorded, $this->establish($this->a, $this->a, $rA));
        $today = $this->routed($this->a, fn () => app(OrganisationCalendarQuery::class)->today(TenantId::fromString($this->a)));
        $this->assertFalse($today->isRefused(), 'after the registrar established the zone, today() answers a date');
        $this->assertNotNull($today->year());
        $this->assertSame(1, $this->recorded($this->a, 'platform_pg_org_a')['org_calendar_time_zones']);

        // isolation: B is untouched and still has no "today"
        $this->assertSame($beforeB, $this->recorded($this->b, 'platform_pg_org_b'));
        $todayB = $this->routed($this->b, fn () => app(OrganisationCalendarQuery::class)->today(TenantId::fromString($this->b)));
        $this->assertSame(CalendarRefusal::NotEstablished, $todayB->refusal());
    }

    /** (3) Before commencement. */
    public function test_before_commencement_the_registrar_is_refused_and_nothing_is_recorded(): void
    {
        // A's registrar commences in the future (S6EV-9: a future `from`, not a fixed clock)
        $rA = $this->found($this->a, 'platform_pg_org_a', '2099-01-01');
        $beforeA = $this->recorded($this->a, 'platform_pg_org_a');

        $this->assertSame(CalendarCommandOutcome::NotAuthorised, $this->establish($this->a, $this->a, $rA));

        $this->assertSame($beforeA, $this->recorded($this->a, 'platform_pg_org_a'));
        $todayA = $this->routed($this->a, fn () => app(OrganisationCalendarQuery::class)->today(TenantId::fromString($this->a)));
        $this->assertSame(CalendarRefusal::NotEstablished, $todayA->refusal());
    }

    /**
     * (4) A document not filed (plan §7.4; S6EI-4, D-453). S-6c-1's real path never produces this state (step 6 refuses
     * before recording a registrar when a document is refused), but it is reachable WITHOUT disabling any invariant:
     * gov_founding_registrars has no foreign key to gov_filed_documents and the append-only triggers block only
     * UPDATE / DELETE / TRUNCATE. So organisation C is taken through steps 1–3 and made operational WITHOUT step 6, and
     * its registrar row and only its statutes are INSERTED (test set-up, through C's own connection). The naming
     * decision is not filed → the registrar is refused, and nothing is recorded.
     */
    public function test_with_the_naming_decision_not_filed_the_registrar_is_refused_and_nothing_is_recorded(): void
    {
        $c = (string) \Illuminate\Support\Str::uuid();
        $o = TenantId::fromString($c);
        $f = $this->founding();
        $f->register($o, new FoundingApplication('founding-evidence:synthetic', '11111111-1111-4111-8111-111111111111', ['22222222-2222-4222-8222-222222222222']));
        $f->verifyCounterparty($o, new CounterpartyVerification('agreement:' . $c));
        $f->recordServiceOperationGrant($o, new ServiceOperationGrant('terms-2026-11', new \DateTimeImmutable('2026-11-27T10:00:00Z'), 'account:1', [str_repeat('a', 64)]));
        $f->startProvisioning($o);
        $f->provision($o, new DatabaseLocator('test-cluster', 'platform_pg_org_c', 'env:ORG_TEST'));
        $f->markOperational($o);

        $registrar = 'R-c-registrar-0123456789abcdef';
        $context = $this->factory->establish(new ResolvedOrganisation($o, new DatabaseLocator('test-cluster', 'platform_pg_org_c', 'env:ORG_TEST')));
        try {
            $context->connection->insert('INSERT INTO gov_founding_registrars (organisation_id, office, holder, from_day, statutes_ref, naming_decision_ref) VALUES (?, ?, ?, ?, ?, ?)',
                [$c, 'registrar', $registrar, \App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays::dayOf(2020, 1, 1), 'doc:statutes', 'doc:naming']);
            $context->connection->insert("INSERT INTO gov_filed_documents (organisation_id, document_ref, media_type, content, byte_length, fingerprint) VALUES (?, 'doc:statutes', 'application/pdf', decode(?, 'hex'), ?, ?)",
                [$c, bin2hex(self::STATUTES), strlen(self::STATUTES), 'sha256:' . hash('sha256', self::STATUTES)]);
        } finally {
            $this->factory->release($context);
        }
        $before = $this->recorded($c, 'platform_pg_org_c');
        $this->assertSame(1, $before['gov_founding_registrars']);
        $this->assertSame(1, $before['gov_filed_documents'], 'the statutes are filed; the naming decision is not');

        $this->assertSame(CalendarCommandOutcome::NotAuthorised, $this->establish($c, $c, $registrar));

        $this->assertSame($before, $this->recorded($c, 'platform_pg_org_c'));
        $today = $this->routed($c, fn () => app(OrganisationCalendarQuery::class)->today($o));
        $this->assertSame(CalendarRefusal::NotEstablished, $today->refusal());

        // control: once the naming decision IS filed (an append, which the invariants allow), the same registrar succeeds —
        // so the refusal above was caused by the missing document, not by the set-up
        $context = $this->factory->establish(new ResolvedOrganisation($o, new DatabaseLocator('test-cluster', 'platform_pg_org_c', 'env:ORG_TEST')));
        try {
            $context->connection->insert("INSERT INTO gov_filed_documents (organisation_id, document_ref, media_type, content, byte_length, fingerprint) VALUES (?, 'doc:naming', 'application/pdf', decode(?, 'hex'), ?, ?)",
                [$c, bin2hex(self::NAMING), strlen(self::NAMING), 'sha256:' . hash('sha256', self::NAMING)]);
        } finally {
            $this->factory->release($context);
        }
        $this->assertSame(CalendarCommandOutcome::Recorded, $this->establish($c, $c, $registrar));
        $this->assertFalse($this->routed($c, fn () => app(OrganisationCalendarQuery::class)->today($o))->isRefused());
    }
}
