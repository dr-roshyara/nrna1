<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S3-1b (D-297): reads a recorded Resolution of ONE organisation (never changed, GD-1). Adapter and DecisionLog: S3-1c. */
interface ResolutionRepository
{
    public function findResolution(TenantId $organisation, ResolutionId $id): ?Resolution;
}
