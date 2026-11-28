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

    /**
     * GB-4 (PBDIGIT-425; D-403, D-443): every recorded Resolution of ONE organisation holding at least one
     * `attest-register-package` part whose content names exactly this package id. Callers re-check each part.
     *
     * @return list<Resolution>
     */
    public function findResolutionsAttestingPackage(TenantId $organisation, string $package): array;
}
