<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Application\Organisational\FunctionalAct;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1d-2 (D-360): a read port for AuthorityCheck: the newsletter editor offices of the act's series (an adapter may
 * return more; the caller decides exactly, unit included). Reads only; never inside the decision transaction.
 */
interface FunctionalOffices
{
    /** @return list<Position> */
    public function officesFor(TenantId $organisation, FunctionalAct $act): array;
}
