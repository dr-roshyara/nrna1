<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Application\Organisational\Ports\UnitsAsAt;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryUnitsAsAt;

/** The contract run against the test double, so that the double the command tests use behaves like a real adapter. */
final class InMemoryUnitsAsAtContractTest extends UnitsAsAtContractTestCase
{
    private InMemoryUnitsAsAt $units;

    protected function setUp(): void
    {
        $this->units = new InMemoryUnitsAsAt();
        $this->units->activate(UnitRef::of('aaaaaaaa-1111-4111-8111-111111111111', 'aaaaaaaa-0000-5000-8000-000000000001'), 0);
        $this->units->activate(UnitRef::of('bbbbbbbb-2222-4222-8222-222222222222', 'bbbbbbbb-0000-5000-8000-000000000001'), 0);
    }

    protected function subject(): UnitsAsAt
    {
        return $this->units;
    }

    protected function twoOrganisations(): array
    {
        return [TenantId::fromString('AAAAAAAA-1111-4111-8111-111111111111'), TenantId::fromString('bbbbbbbb-2222-4222-8222-222222222222')];
    }

    protected function anActiveDay(): Day
    {
        return Day::of(10);
    }
}
