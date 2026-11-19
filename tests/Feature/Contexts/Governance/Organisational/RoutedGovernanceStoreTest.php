<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\ConcurrentChange;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork;
use App\Contexts\Governance\Application\Organisational\Ports\OrganRepository;
use App\Contexts\Governance\Application\Organisational\Ports\PositionRepository;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Infrastructure\Organisational\RoutedGovernanceStore;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1c step 3 (D-335; plan §4 items 2, 4; implementation note "a fresh store per command"): the production wiring.
 * - every Governance port resolves to ONE RoutedGovernanceStore per request or job (`scoped`), so a version read
 *   through one port is checked when another port commits; a new scope gets a new store;
 * - the store works only on the ROUTED organisation's own database (Platform's published RoutedOrganisationConnection):
 *   another organisation, or none, is refused before anything is read or written.
 */
final class RoutedGovernanceStoreTest extends GovernancePostgresTestCase
{
    private function routedTo(string $organisation): void
    {
        $this->app->forgetScopedInstances();
        $this->app->instance(OrganisationContext::class, $this->contexts[$organisation]);
    }

    protected function tearDown(): void
    {
        $this->app->forgetInstance(OrganisationContext::class);
        parent::tearDown();
    }

    public function test_all_ports_are_one_store_per_scope_and_a_new_scope_gets_a_new_one(): void
    {
        $this->routedTo(self::A);
        $ports = array_map(fn (string $port): object => $this->app->make($port),
            [OrganRepository::class, PositionRepository::class, ResolutionRepository::class, FoundingRegistrarRepository::class, GovernanceUnitOfWork::class]);

        $this->assertInstanceOf(RoutedGovernanceStore::class, $ports[0]);
        foreach ($ports as $port) {
            $this->assertSame($ports[0], $port);
        }
        $this->app->forgetScopedInstances();
        $this->assertNotSame($ports[0], $this->app->make(OrganRepository::class), 'a new request or job gets a fresh store');
    }

    public function test_a_command_through_the_production_wiring_records_in_the_routed_organisation_only(): void
    {
        $this->routedTo(self::A);
        $handler = new EstablishOrganHandler($this->app->make(OrganRepository::class), $this->app->make(ResolutionRepository::class), $this->units,
            $this->app->make(GovernanceUnitOfWork::class), $this->authority);

        self::assertRecorded($handler->handle(new EstablishOrgan(self::A, 'cc', [self::ROOT_A], 10, self::evidence(), 'P-registrar', 'registrar', 200, 'est-1')));

        $this->assertNotNull($this->store(self::A)->findOrgan(TenantId::fromString(self::A), OrganId::fromString('cc')));
        $this->assertSame(0, (int) $this->db(self::B)->selectOne('SELECT count(*) AS n FROM gov_organs')->n);
    }

    public function test_another_organisation_or_none_is_refused_before_anything_is_read_or_written(): void
    {
        $this->routedTo(self::A);
        $store = $this->app->make(GovernanceUnitOfWork::class);
        $before = $this->counts(self::B);

        foreach ([
            fn () => $store->recall(TenantId::fromString(self::B), IdempotencyKey::fromString('k')),
            fn () => $store->commit(TenantId::fromString(self::B), IdempotencyKey::fromString('k'), 'f', new Changes(), null),
            fn () => $this->app->make(OrganRepository::class)->findOrgan(TenantId::fromString(self::B), OrganId::fromString('cc')),
        ] as $call) {
            try {
                $call();
                $this->fail('another organisation must be refused');
            } catch (NotTheRoutedOrganisation) {
                $this->assertTrue(true);
            }
        }
        $this->assertSame($before, $this->counts(self::B));

        $this->app->forgetInstance(OrganisationContext::class);
        $this->app->forgetScopedInstances();
        $this->expectException(NotTheRoutedOrganisation::class);
        $this->app->make(OrganRepository::class)->findOrgan(TenantId::fromString(self::A), OrganId::fromString('cc'));
    }

    public function test_a_version_read_through_one_port_is_checked_when_another_port_commits(): void
    {
        $this->routedTo(self::A);
        self::assertRecorded((new EstablishOrganHandler($this->store(self::A), $this->store(self::A), $this->units, $this->store(self::A), $this->authority))
            ->handle(new EstablishOrgan(self::A, 'cc', [self::ROOT_A], 10, self::evidence(), 'P-registrar', 'registrar', 200, 'est-1')));
        $t = TenantId::fromString(self::A);
        $organ = $this->app->make(OrganRepository::class)->findOrgan($t, OrganId::fromString('cc'));

        $other = $this->store(self::A);   // another command, meanwhile
        $theirs = $other->findOrgan($t, OrganId::fromString('cc'));
        $theirs->end(Day::of(20), Basis::registrarRecord('e'));
        $other->commit($t, IdempotencyKey::fromString('theirs'), 'f', new Changes(organs: [$theirs]), null);

        $organ->end(Day::of(30), Basis::registrarRecord('e'));
        $this->expectException(ConcurrentChange::class);
        $this->app->make(GovernanceUnitOfWork::class)->commit($t, IdempotencyKey::fromString('mine'), 'f', new Changes(organs: [$organ]), null);
    }
}
