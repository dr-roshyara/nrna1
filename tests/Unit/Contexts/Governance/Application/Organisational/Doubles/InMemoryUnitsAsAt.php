<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational\Doubles;

use App\Contexts\Governance\Application\Organisational\Ports\UnitsAsAt;
use App\Contexts\Governance\Domain\Organisational\ActiveUnits;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** Test double for Organisation's read port (D-276). The real adapters are S3-1c (interim, root only) and S4. */
final class InMemoryUnitsAsAt implements UnitsAsAt
{
    /** @var list<array{unit: UnitRef, from: int, until: ?int}> */
    private array $units = [];

    public function activate(UnitRef $unit, int $from, ?int $until = null): void
    {
        $this->units[] = ['unit' => $unit, 'from' => $from, 'until' => $until];
    }

    public function asAt(TenantId $organisation, Day $day): ActiveUnits
    {
        $active = [];
        foreach ($this->units as $u) {
            if ($u['unit']->organisationId() === strtolower($organisation->value()) && $u['from'] <= $day->ordinal()
                && ($u['until'] === null || $day->ordinal() < $u['until'])) {
                $active[] = $u['unit'];
            }
        }

        return ActiveUnits::asAt($organisation, $day, ...$active);
    }
}
