<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S3-1b (D-297): reads an Organ of ONE organisation. Writes go through `GovernanceUnitOfWork::commit`. Adapter: S3-1c. */
interface OrganRepository
{
    public function findOrgan(TenantId $organisation, OrganId $id): ?Organ;
}
