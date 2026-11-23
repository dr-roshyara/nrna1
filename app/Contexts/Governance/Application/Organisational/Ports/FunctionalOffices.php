<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Application\Organisational\FunctionalAct;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1d-2: a read port for AuthorityCheck: the offices of this organisation whose kind and scope are exactly the act's
 * (the editor offices of a series, the moderator offices of a forum). Reads only; never inside the decision transaction.
 */
interface FunctionalOffices
{
    /** @return list<Position> */
    public function officesFor(TenantId $organisation, FunctionalAct $act): array;
}
