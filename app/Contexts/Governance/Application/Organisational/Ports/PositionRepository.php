<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S3-1b (D-297): reads Positions of ONE organisation. Writes go through `GovernanceUnitOfWork::commit`. Adapter: S3-1c. */
interface PositionRepository
{
    public function findPosition(TenantId $organisation, PositionId $id): ?Position;

    /** @return list<Position> every office of the organ (D-145 ends them with it) */
    public function positionsOfOrgan(TenantId $organisation, OrganId $organ): array;
}
