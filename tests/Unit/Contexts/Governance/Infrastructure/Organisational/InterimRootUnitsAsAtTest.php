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

    private static function routed(string ...$organisations): RoutedOrganisation
    {
        return new class (array_map('strtolower', $organisations)) implements RoutedOrganisation {
            public function __construct(private readonly array $routed)
            {
            }

            public function current(): ?TenantId
            {
                return $this->routed === [] ? null : TenantId::fromString($this->routed[0]);
            }

            public function isRegistryRouted(TenantId $organisation): bool
            {
                return in_array(strtolower($organisation->value()), $this->routed, true);
            }
        };
    }

    protected function subject(): UnitsAsAt
    {
        return new InterimRootUnitsAsAt(self::routed(self::A, self::B));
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

    public function test_an_organisation_that_is_not_the_routed_one_is_refused(): void
    {
        $this->expectException(NotTheRoutedOrganisation::class);
        (new InterimRootUnitsAsAt(self::routed(self::A)))->asAt(TenantId::fromString(self::B), Day::of(10));
    }
}
