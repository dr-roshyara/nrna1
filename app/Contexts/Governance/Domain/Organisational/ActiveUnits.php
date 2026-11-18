<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * Governance S3-1a (D-276): the answer of Organisation's `UnitsAsAt` read port for one organisation and one date, as
 * the application layer obtained it. The domain only checks against it; it never asks.
 */
final readonly class ActiveUnits
{
    /** @param list<UnitRef> $units */
    private function __construct(public TenantId $organisation, public Day $day, private array $units)
    {
    }

    public static function asAt(TenantId $organisation, Day $day, UnitRef ...$units): self
    {
        return new self($organisation, $day, $units);
    }

    /** @return list<UnitRef> the active units in the answer (S3-1b: the `UnitsAsAt` contract reads them) */
    public function units(): array
    {
        return $this->units;
    }

    public function contains(UnitRef $unit): bool
    {
        foreach ($this->units as $u) {
            if ($u->equals($unit)) {
                return true;
            }
        }

        return false;
    }
}
