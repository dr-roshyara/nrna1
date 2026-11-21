<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\UnitsAsAt;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Infrastructure\Organisational\InterimRootUnitsAsAt;
use App\Contexts\Organisation\Application\Published\RootUnitIdentity;
use App\Contexts\Platform\Application\Published\RoutedOrganisation;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Ramsey\Uuid\Uuid;
use Tests\Unit\Contexts\Governance\Application\Organisational\Ports\UnitsAsAtContractTestCase;

/**
 * S3-1c step 6 (D-276 A′, D-280; plan §4 item 7): the INTERIM UnitsAsAt adapter knows ONLY each organisation's root
 * unit, whose identity Organisation's published language derives from the organisation id. It passes the same contract
 * Organisation S4's adapter will pass. Explicit limitation: no other unit exists until S4; this is not Organisation
 * integration. Days before the organisation's registration are NOT refused yet (no Day ↔ calendar mapping, PL-13).
 */
final class InterimRootUnitsAsAtTest extends UnitsAsAtContractTestCase
{
    private const A = 'AAAAAAAA-1111-4111-8111-111111111111';
    private const B = 'bbbbbbbb-2222-4222-8222-222222222222';

    /** The routing double for D-339 (F-R4 option 3): the current organisation only; asking the registry FAILS the test. */
    private static function routedTo(?string $current): RoutedOrganisation
    {
        return new class ($current) implements RoutedOrganisation {
            public function __construct(private readonly ?string $current)
            {
            }

            public function current(): ?TenantId
            {
                return $this->current === null ? null : TenantId::fromString($this->current);
            }

            public function isRegistryRouted(TenantId $organisation): bool
            {
                throw new \LogicException('F-R4 option 3: the interim UnitsAsAt never reads the registry (it runs inside the decision lock).');
            }
        };
    }

    /**
     * Every real operation is routed to exactly ONE organisation (E-1 request, E-2 job attempt). The contract asks about
     * two organisations, so each question is answered as in an operation routed to the organisation asked.
     */
    protected function subject(): UnitsAsAt
    {
        return new class () implements UnitsAsAt {
            public function asAt(TenantId $organisation, Day $day): \App\Contexts\Governance\Domain\Organisational\ActiveUnits
            {
                return (new InterimRootUnitsAsAt(InterimRootUnitsAsAtTest::routingTo($organisation->value())))->asAt($organisation, $day);
            }
        };
    }

    /** @internal for the contract subject above */
    public static function routingTo(string $organisation): RoutedOrganisation
    {
        return self::routedTo($organisation);
    }

    public function test_f_r4_the_current_routed_organisation_is_answered_without_a_registry_read(): void
    {
        $units = (new InterimRootUnitsAsAt(self::routedTo(self::A)))->asAt(TenantId::fromString(self::A), Day::of(10))->units();

        $this->assertSame(RootUnitIdentity::rootUnitId(TenantId::fromString(self::A)), $units[0]->unitId());
    }

    public function test_f_r4_outside_any_routed_operation_nothing_is_answered(): void
    {
        $this->expectException(NotTheRoutedOrganisation::class);
        (new InterimRootUnitsAsAt(self::routedTo(null)))->asAt(TenantId::fromString(self::A), Day::of(10));
    }

    public function test_f_r4_another_organisation_than_the_routed_one_is_refused_without_a_registry_read(): void
    {
        $this->expectException(NotTheRoutedOrganisation::class);
        (new InterimRootUnitsAsAt(self::routedTo(self::A)))->asAt(TenantId::fromString(self::B), Day::of(10));
    }

    protected function twoOrganisations(): array
    {
        return [TenantId::fromString(self::A), TenantId::fromString(self::B)];
    }

    protected function anActiveDay(): Day
    {
        return Day::of(10);
    }

    public function test_the_only_unit_is_the_root_unit_derived_by_organisations_published_language(): void
    {
        $units = $this->subject()->asAt(TenantId::fromString(self::A), Day::of(10))->units();

        $this->assertCount(1, $units);
        $this->assertSame(strtolower(self::A), $units[0]->organisationId());
        $this->assertSame(RootUnitIdentity::rootUnitId(TenantId::fromString(self::A)), $units[0]->unitId());
    }

    public function test_the_root_unit_identity_is_a_fixed_uuid_v5_of_the_lower_case_organisation_id(): void
    {
        $expected = Uuid::uuid5(RootUnitIdentity::NAMESPACE, strtolower(self::A))->toString();

        $this->assertSame($expected, RootUnitIdentity::rootUnitId(TenantId::fromString(self::A)));
        $this->assertSame($expected, RootUnitIdentity::rootUnitId(TenantId::fromString(strtolower(self::A))), 'letter case does not matter');
        $this->assertNotSame($expected, RootUnitIdentity::rootUnitId(TenantId::fromString(self::B)));
        $this->assertSame(5, Uuid::fromString($expected)->getFields()->getVersion());
    }
}
