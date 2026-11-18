<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S3-1b (D-148): the organisation's founding registrar record, if one was recorded. Adapter: S3-1c. */
interface FoundingRegistrarRepository
{
    public function findFoundingRegistrar(TenantId $organisation): ?FoundingRegistrar;
}
