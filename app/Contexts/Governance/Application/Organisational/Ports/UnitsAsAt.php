<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Domain\Organisational\ActiveUnits;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * Governance S3-1b (D-297; D-276, D-280): Organisation's answer "which units of this organisation are active on this
 * day". **The answer belongs to Organisation**; Governance only reads it, never writes, and never generates a unit
 * identity. Declared here, where it is consumed; implemented by Organisation's adapters: the interim root-unit adapter
 * (S3-1c) and Organisation S4's. Every adapter must pass `UnitsAsAtContractTestCase`.
 */
interface UnitsAsAt
{
    public function asAt(TenantId $organisation, Day $day): ActiveUnits;
}
