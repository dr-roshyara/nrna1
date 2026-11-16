<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Platform;

use App\Contexts\Membership\Application\Organisational\IdempotencyKey;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Membership\Domain\Organisational\PersonRef;
use App\Contexts\Membership\Domain\Organisational\Provenance;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Membership\Infrastructure\Organisational\LedgerClockReader;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberRepository;
use App\Contexts\Platform\Application\Ports\RegisteredOrganisations;
use App\Contexts\Platform\Application\Ports\ServedOrganisationRepository;
use App\Contexts\Platform\Application\ResolvedOrganisation;
use App\Contexts\Platform\Domain\CounterpartyVerification;
use App\Contexts\Platform\Domain\DatabaseLocator;
use App\Contexts\Platform\Domain\FoundingApplication;
use App\Contexts\Platform\Domain\OperationalReadiness;
use App\Contexts\Platform\Domain\ServedOrganisation;
use App\Contexts\Platform\Domain\ServiceOperationGrant;
use App\Contexts\Platform\Infrastructure\EnvironmentDatabaseLogin;
use App\Contexts\Platform\Infrastructure\OrganisationConnectionFactory;
use App\Contexts\Platform\Infrastructure\OrganisationMigrations;
use App\Contexts\Platform\Infrastructure\PostgresRegisteredOrganisations;
use App\Contexts\Platform\Infrastructure\PostgresServedOrganisationRepository;
use App\Contexts\Platform\Infrastructure\Queue\OrganisationJobDispatcher;
use App\Contexts\Platform\Infrastructure\Queue\RelayOrganisationOutbox;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;
use Tests\Isolated\Pbdigit274\Support\DatabaseIdentityGuard;
use Tests\Support\Membership\TestGovernancePartProducer;
use Tests\Support\MembershipPgIsolatedDatabase;
use Tests\Support\PlatformPgIsolatedDatabases;
use Tests\Support\ScriptedLedgerClockReader;

/**
 * PBDIGIT-354 S2-6a end to end (D-257; platform guide 09): a v1 `governance.membership-part` written to organisation
 * A's OWN outbox is delivered by A's relay job, through a real `queue:work organisation` worker, inside A's context, to
 * Membership's listener, which applies it through the PRODUCTION wiring (routed repository, receipts, fact lookup).
 * - an applied part: fact and receipt in A only; the outbox row completed;
 * - an unreadable part (version 2): recorded inapplicable; completed;
 * - an unidentifiable part and an S2-6a deferral (future part): the delivery fails, the relay will retry; nothing recorded;
 * - a redelivery (a second outbox row, same payload): one fact, one receipt.
 */
final class MembershipPushThroughRelayTest extends MembershipPostgresTestCase
{
    private const A = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    private const B = '1c8f6b41-5d2e-4e6f-8b4a-3e6d9f2a5b71';

    private OrganisationConnectionFactory $factory;
    private PostgresServedOrganisationRepository $registry;
    private int $tick = 0;

    protected function setUp(): void
    {
        if (!PlatformPgIsolatedDatabases::isIsolatedRun(getenv())) {
            $this->markTestSkipped(PlatformPgIsolatedDatabases::SKIP_REASON);
        }
        parent::setUp();
        PlatformPgIsolatedDatabases::register(getenv());
        PlatformPgIsolatedDatabases::reset();
        Artisan::call('migrate', ['--database' => 'platform_central', '--force' => true, '--path' => [
            'database/migrations/2026_03_05_000014_create_standard_laravel_tables.php',
            'database/migrations/2026_11_13_170000_create_platform_served_organisations.php',
            'database/migrations/2026_11_14_310000_add_founding_application_to_platform_served_organisations.php',
            'database/migrations/2026_11_14_320000_create_organisation_jobs_table.php',
        ]]);
        $s = DatabaseIdentityGuard::connectionSettings(getenv(), MembershipPgIsolatedDatabase::CREDENTIAL_PREFIX);
        $this->factory = new OrganisationConnectionFactory(
            ['test-cluster' => ['host' => $s['host'], 'port' => $s['port'], 'sslmode' => 'prefer']],
            new EnvironmentDatabaseLogin(['ORG_TEST_USERNAME' => $s['username'], 'ORG_TEST_PASSWORD' => $s['password']]),
        );
        $this->registry = new PostgresServedOrganisationRepository(DB::connection('platform_central'));
        foreach ([self::A => 'platform_pg_org_a', self::B => 'platform_pg_org_b'] as $id => $database) {
            $locator = new DatabaseLocator('test-cluster', $database, 'env:ORG_TEST');
            $context = $this->factory->establish(new ResolvedOrganisation(TenantId::fromString($id), $locator));   // test setup only
            app(OrganisationMigrations::class)->apply($context);
            $context->connection->insert('INSERT INTO organisation_identity (id) VALUES (?)', [$id]);
            $this->factory->release($context);
            $this->registry->add(self::operational($id, $locator));
        }
        $this->app->instance(OrganisationConnectionFactory::class, $this->factory);
        $this->app->instance(ServedOrganisationRepository::class, $this->registry);
        $this->app->instance(RegisteredOrganisations::class, new PostgresRegisteredOrganisations(DB::connection('platform_central')));
        // the production repository reads the ledger clock: strictly increasing, after the admission (recorded at …123)
        $this->app->instance(LedgerClockReader::class, new ScriptedLedgerClockReader(fn (): int => 1_760_000_100_000_000 + 1_000_000 * $this->tick++));
        config(['queue.connections.organisation.connection' => 'platform_central']);
    }

    protected function tearDown(): void
    {
        foreach (array_keys(DB::getConnections()) as $name) {
            DB::disconnect($name);
        }
        parent::tearDown();
    }

    private static function operational(string $id, DatabaseLocator $locator): ServedOrganisation
    {
        $o = ServedOrganisation::register(TenantId::fromString($id), new FoundingApplication('founding-evidence:test', '7e6d5c4b-3a29-4180-9f8e-7d6c5b4a3921', ['1a2b3c4d-5e6f-4a7b-8c9d-0e1f2a3b4c5d']));
        $o->recordCounterpartyVerified(new CounterpartyVerification('agreement:' . $id));
        $o->recordServiceOperationGrant(new ServiceOperationGrant('terms-2026-11', new \DateTimeImmutable('2026-11-14T10:00:00Z'), 'account:1', [str_repeat('a', 64)]));
        $o->startProvisioning();
        $o->assignLocator($locator);
        $o->markSchemaCurrent();
        $o->markOperational(new OperationalReadiness(true, true, true, 1));

        return $o;
    }

    private static function org(string $id): Connection
    {
        return DB::connection($id === self::A ? 'platform_org_a' : 'platform_org_b');
    }

    private static function admit(string $organisation, string $member): void
    {
        $repo = new PostgresMemberRepository(self::org($organisation), new ScriptedLedgerClockReader(static fn (): int => 1_760_000_000_000_123));
        $t = TenantId::fromString($organisation);
        $m = $repo->create($t, MemberId::fromString($member), PersonRef::fromString('person-' . $member))->member();
        $repo->append($t, $m->id(), $m->decideAdmit(FactId::fromString('A-' . $member), TimePoint::of(20_000), TimePoint::of(20_000), TimePoint::infinity(),
            Provenance::decision('registrar', null, 'decl-fixture')), IdempotencyKey::fromString('k-' . $member), 'fp-' . $member);
    }

    private function relay(string $organisation): void
    {
        app(OrganisationJobDispatcher::class)->dispatch(new RelayOrganisationOutbox(TenantId::fromString($organisation)));
        Artisan::call('queue:work', ['connection' => 'organisation', '--once' => true]);
    }

    /** @return list<string> status:attempts per PUSHED-PART outbox row (admissions and Ends also write their C1 events there) */
    private static function outbox(string $organisation): array
    {
        return array_map(static fn ($r) => "{$r->status}:{$r->attempts}", self::org($organisation)->select(
            "SELECT status, attempts FROM outbox_events WHERE event_type = 'governance.membership-part' ORDER BY created_at, id"));
    }

    /** @return list<string> */
    private static function receipts(string $organisation): array
    {
        return array_map(static fn ($r) => "{$r->part_id}:{$r->status}" . ($r->reason === null ? '' : "({$r->reason})"),
            self::org($organisation)->select('SELECT part_id, status, reason FROM org_membership_push_receipts ORDER BY seq'));
    }

    /** @return list<string> */
    private static function facts(string $organisation): array
    {
        return array_map(static fn ($r) => "{$r->kind}:{$r->fact_id}", self::org($organisation)->select('SELECT kind, fact_id FROM org_membership_facts ORDER BY membership_id, seq'));
    }

    public function test_a_pushed_exclusion_is_applied_in_its_organisation_through_the_relay(): void
    {
        self::admit(self::A, 'M1');
        self::admit(self::B, 'M1');
        TestGovernancePartProducer::write(self::org(self::A), self::A);

        $this->relay(self::A);

        $this->assertSame(['admit:A-M1', 'end:gov:part-x'], self::facts(self::A));
        $this->assertSame(['part-x:applied'], self::receipts(self::A));
        $this->assertSame(['completed:0'], self::outbox(self::A));
        $this->assertSame(['admit:A-M1'], self::facts(self::B), 'B untouched');
        $this->assertSame([], self::receipts(self::B));
    }

    public function test_a_redelivery_applies_once(): void
    {
        self::admit(self::A, 'M1');
        $payload = TestGovernancePartProducer::write(self::org(self::A), self::A);
        TestGovernancePartProducer::write(self::org(self::A), self::A, $payload);

        $this->relay(self::A);

        $this->assertSame(['admit:A-M1', 'end:gov:part-x'], self::facts(self::A));
        $this->assertSame(['part-x:applied'], self::receipts(self::A));
        $this->assertSame(['completed:0', 'completed:0'], self::outbox(self::A));
    }

    public function test_an_unreadable_part_is_recorded_inapplicable_and_the_delivery_completes(): void
    {
        self::admit(self::A, 'M1');
        TestGovernancePartProducer::write(self::org(self::A), self::A, ['version' => 2]);

        $this->relay(self::A);

        $this->assertSame(['part-x:inapplicable(unsupported-version)'], self::receipts(self::A));
        $this->assertSame(['completed:0'], self::outbox(self::A));
        $this->assertSame(['admit:A-M1'], self::facts(self::A));
    }

    public function test_an_unidentifiable_part_fails_the_delivery_and_records_nothing(): void
    {
        self::admit(self::A, 'M1');
        TestGovernancePartProducer::write(self::org(self::A), self::A, ['partId' => '']);

        $this->relay(self::A);

        $this->assertSame(['pending:1'], self::outbox(self::A), 'retried later by the relay, then failed for operators');
        $this->assertSame([], self::receipts(self::A));
        $this->assertSame(['admit:A-M1'], self::facts(self::A));
    }

    /** S2-6b-1 (D-246, D-270): replaces the S2-6a interim deferral. A future part is HELD through the real wiring; the delivery completes. */
    public function test_a_future_part_is_held_through_the_relay_and_the_delivery_completes(): void
    {
        self::admit(self::A, 'M1');
        TestGovernancePartProducer::write(self::org(self::A), self::A, ['partId' => 'part-future', 'effectiveDate' => '2024-12-01']);

        $this->relay(self::A);

        $this->assertSame(['completed:0'], self::outbox(self::A));
        $this->assertSame(['part-future:held'], self::receipts(self::A));
        $this->assertSame(['admit:A-M1'], self::facts(self::A), 'nothing enters the ledger before the date');
        $this->assertSame(1, (int) self::org(self::A)->selectOne('SELECT count(*) AS n FROM org_membership_held_parts')->n);
    }
}
