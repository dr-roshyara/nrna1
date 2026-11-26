<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Platform;

use App\Contexts\Identity\Application\Ports\CurrentAccount;
use App\Contexts\Identity\Application\Ports\SessionActorRefs;
use App\Contexts\Identity\Application\RedeemClaim;
use App\Contexts\Identity\Application\RedeemClaimCommand;
use App\Contexts\Identity\Domain\AccountId;
use App\Contexts\Identity\Domain\ClaimWindow;
use App\Contexts\Identity\Domain\LocalEntryRef;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Identity\Infrastructure\PostgresAccountDirectory;
use App\Contexts\Identity\Infrastructure\PostgresClaims;
use App\Contexts\Identity\Infrastructure\PostgresIssuedReferences;
use App\Contexts\Identity\Infrastructure\PostgresRedemptionThrottle;
use App\Contexts\Identity\Infrastructure\R1SessionActorRefs;
use App\Contexts\Identity\Infrastructure\RandomClaimCodes;
use App\Contexts\Platform\Application\Ports\IdentityBindings;
use App\Contexts\Platform\Application\Ports\ServedOrganisationRepository;
use App\Contexts\Platform\Application\Ports\SignedInAccount;
use App\Contexts\Platform\Application\ResolvedOrganisation;
use App\Contexts\Platform\Domain\CounterpartyVerification;
use App\Contexts\Platform\Domain\DatabaseLocator;
use App\Contexts\Platform\Domain\FoundingApplication;
use App\Contexts\Platform\Domain\OperationalReadiness;
use App\Contexts\Platform\Domain\ServedOrganisation;
use App\Contexts\Platform\Domain\ServiceOperationGrant;
use App\Contexts\Platform\Infrastructure\EnvironmentDatabaseLogin;
use App\Contexts\Platform\Infrastructure\Http\OrganisationEntry;
use App\Contexts\Platform\Infrastructure\IdentityBindingsAdapter;
use App\Contexts\Platform\Infrastructure\OrganisationConnectionFactory;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\OrganisationMigrations;
use App\Contexts\Platform\Infrastructure\PostgresServedOrganisationRepository;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\Feature\Contexts\Membership\Organisational\MembershipPostgresTestCase;
use Tests\Isolated\Pbdigit274\Support\DatabaseIdentityGuard;
use Tests\Support\MembershipPgIsolatedDatabase;
use Tests\Support\PlatformPgIsolatedDatabases;

/**
 * PBDIGIT-349 I-4 step 6 (plan §3: "re-run PBDIGIT-345 T-1 and T-15 with the real adapter"): the same HTTP entry E-1 as
 * OrganisationEntryHttpTest, but WITHOUT a test double for IdentityBindings: the production wiring
 * (IdentityBindingsAdapter → AccountDirectory → BindingResolution → PostgresOrganisationBindings) answers, and the
 * account's bindings are created only by the real I-3 redemption.
 * Not repeated here: T-15 "a binding revoked after selection". Bindings are immutable and Identity has no unbinding
 * yet (out of I-4's scope, plan §3), so that case stays covered by the double in OrganisationEntryHttpTest.
 * The organisation set-up is copied from OrganisationEntryHttpTest (a final class), so both test the same entry.
 */
final class OrganisationEntryRealBindingsTest extends MembershipPostgresTestCase
{
    private const A = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    private const B = '1c8f6b41-5d2e-4e6f-8b4a-3e6d9f2a5b71';
    private const C = '2d7a5c30-4e3f-4d5e-9c5b-4f7e0a3b6c82';
    private const KEY = OrganisationEntry::SESSION_KEY;

    /** @var object{id: ?string} */
    private object $account;
    private string $bound;

    protected function setUp(): void
    {
        if (!PlatformPgIsolatedDatabases::isIsolatedRun(getenv())) {
            $this->markTestSkipped(PlatformPgIsolatedDatabases::SKIP_REASON);
        }
        parent::setUp();
        PlatformPgIsolatedDatabases::register(getenv());
        PlatformPgIsolatedDatabases::reset();
        Artisan::call('migrate', ['--database' => 'platform_central', '--force' => true, '--path' => [
            'database/migrations/2026_11_13_170000_create_platform_served_organisations.php',
            'database/migrations/2026_11_14_310000_add_founding_application_to_platform_served_organisations.php',
        ]]);
        $s = DatabaseIdentityGuard::connectionSettings(getenv(), MembershipPgIsolatedDatabase::CREDENTIAL_PREFIX);
        $factory = new OrganisationConnectionFactory(
            ['test-cluster' => ['host' => $s['host'], 'port' => $s['port'], 'sslmode' => 'prefer']],
            new EnvironmentDatabaseLogin(['ORG_TEST_USERNAME' => $s['username'], 'ORG_TEST_PASSWORD' => $s['password']]),
        );
        $registry = new PostgresServedOrganisationRepository(DB::connection('platform_central'));
        foreach ([self::A => 'platform_pg_org_a', self::B => 'platform_pg_org_b'] as $id => $database) {
            $locator = new DatabaseLocator('test-cluster', $database, 'env:ORG_TEST');
            $context = $factory->establish(new ResolvedOrganisation(TenantId::fromString($id), $locator));   // test setup only
            app(OrganisationMigrations::class)->apply($context);
            $context->connection->insert('INSERT INTO organisation_identity (id) VALUES (?)', [$id]);
            $factory->release($context);
            $registry->add(self::operational($id, $locator));
        }
        $registry->add(ServedOrganisation::register(TenantId::fromString(self::C), self::application()));   // pending

        $this->app->instance(OrganisationConnectionFactory::class, $factory);
        $this->app->instance(ServedOrganisationRepository::class, $registry);
        // NO IdentityBindings double: the production binding answers.

        $this->bound = self::realAccount();
        self::bindByRedemption($this->bound, self::A);
        self::bindByRedemption($this->bound, self::B);
        $this->account = new class implements SignedInAccount {
            public ?string $id = null;

            public function accountId(): ?string
            {
                return $this->id;
            }
        };
        $this->account->id = $this->bound;
        $this->app->instance(SignedInAccount::class, $this->account);

        $whoami = static fn (): array => [
            'organisation' => app(OrganisationContext::class)->connection->selectOne('SELECT id::text AS id FROM organisation_identity')->id,
        ];
        Route::middleware(['web', 'organisation.entry'])->group(static function () use ($whoami): void {
            Route::get('/_i4/whoami', $whoami);
            Route::get('/_i4/o/{organisation_id}/whoami', $whoami);
        });
    }

    protected function tearDown(): void
    {
        foreach (array_keys(DB::getConnections()) as $name) {
            DB::disconnect($name);
        }
        parent::tearDown();
    }

    /** An active legacy users row = an Account (D-226 §5a). */
    private static function realAccount(): string
    {
        $org = (string) Str::uuid();
        DB::table('organisations')->insert(['id' => $org, 'name' => 'i4', 'slug' => 'i4-' . $org, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        $id = (string) Str::uuid();
        DB::table('users')->insert(['id' => $id, 'organisation_id' => $org, 'name' => 'I4 user', 'region' => 'x', 'email' => "i4-{$id}@example.test",
            'password' => 'x', 'email_verified_at' => now(), 'created_at' => now(), 'updated_at' => now()]);

        return $id;
    }

    /** The real I-3 path: O issues R and a claim code; the signed-in account redeems it. */
    private static function bindByRedemption(string $account, string $organisation): OrganisationPersonRef
    {
        $o = TenantId::fromString($organisation);
        $r = (new PostgresIssuedReferences(DB::connection()))->issue($o, LocalEntryRef::fromString('entry-' . Str::random(8)));
        $code = (new RandomClaimCodes())->generate();
        $store = new PostgresClaims(DB::connection());
        $store->issue($o, $r, 'iss-' . Str::uuid(), $code, ClaimWindow::fromRules(null), 'req-' . Str::uuid());
        $signedIn = new class (AccountId::fromString($account)) implements CurrentAccount {
            public function __construct(private readonly AccountId $a)
            {
            }

            public function accountId(): ?AccountId
            {
                return $this->a;
            }
        };
        $throttle = new PostgresRedemptionThrottle(DB::connection(), perCode: 5, perClient: 10, windowSeconds: 900, clientKeySecret: 'i4-test-secret-0123456789abcdef');
        $out = (new RedeemClaim($signedIn, new PostgresAccountDirectory(DB::connection()), $store, $throttle))->redeem(new RedeemClaimCommand($code->value(), 'client-' . Str::random(6)));
        self::assertSame('bound', $out->status);

        return $r;
    }

    private static function application(): FoundingApplication
    {
        return new FoundingApplication('founding-evidence:test', '7e6d5c4b-3a29-4180-9f8e-7d6c5b4a3921', ['1a2b3c4d-5e6f-4a7b-8c9d-0e1f2a3b4c5d']);
    }

    private static function operational(string $id, DatabaseLocator $locator): ServedOrganisation
    {
        $o = ServedOrganisation::register(TenantId::fromString($id), self::application());
        $o->recordCounterpartyVerified(new CounterpartyVerification('agreement:' . $id));
        $o->recordServiceOperationGrant(new ServiceOperationGrant('terms-2026-11', new \DateTimeImmutable('2026-11-14T10:00:00Z'), 'account:1', [str_repeat('a', 64)]));
        $o->startProvisioning();
        $o->assignLocator($locator);
        $o->markSchemaCurrent();
        $o->markOperational(new OperationalReadiness(true, true, true, 1));

        return $o;
    }

    private function select(string $id): \Illuminate\Testing\TestResponse
    {
        return $this->post(route('platform.organisations.select'), ['organisation_id' => $id]);
    }

    public function test_production_wiring_answers_with_identitys_real_adapters(): void
    {
        $this->assertInstanceOf(IdentityBindingsAdapter::class, app(IdentityBindings::class), 'NoIdentityBindingsYet is replaced (D-363 (4))');
        $this->assertInstanceOf(R1SessionActorRefs::class, app(SessionActorRefs::class), 'NoActingRefYet is replaced (D-363 (1))');
    }

    public function test_t1_with_real_bindings_each_request_sees_only_the_selected_organisation(): void
    {
        $this->select(self::A)->assertNoContent();
        $this->get('/_i4/whoami')->assertOk()->assertExactJson(['organisation' => self::A]);

        $this->select(self::B)->assertNoContent();
        $this->get('/_i4/whoami')->assertOk()->assertExactJson(['organisation' => self::B]);

        $this->get('/_i4/o/' . self::A . '/whoami')->assertForbidden();   // switching the id while B is selected
        $this->assertNull(session(self::KEY), 'the selection is cleared');
    }

    public function test_t15_with_real_bindings_an_organisation_the_account_is_not_bound_to_is_refused(): void
    {
        $this->account->id = self::realAccount();   // signed in and active, but bound nowhere
        $this->select(self::A)->assertForbidden();
        $this->assertNull(session(self::KEY));

        $this->account->id = $this->bound;
        $this->select(self::C)->assertForbidden();   // bound to A and B only (and C is not operational)
    }

    public function test_t15_with_real_bindings_another_accounts_selection_and_a_forged_value_are_refused(): void
    {
        $this->select(self::A)->assertNoContent();
        $this->account->id = self::realAccount();   // another, unbound account presents the same session
        $this->get('/_i4/whoami')->assertForbidden();

        $this->account->id = $this->bound;
        $this->withSession([self::KEY => 'x\'; DROP TABLE organisations; --'])->get('/_i4/whoami')->assertForbidden();
        $this->assertNull(session(self::KEY));
    }
}
