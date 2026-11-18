<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** Governance S3-1a (D-157 GTS §6.3): a domain event of the Organ aggregate. */
final readonly class OrganEstablished
{
    public function __construct(public OrganId $organ, public TenantId $organisation, public Day $from, public Basis $basis)
    {
    }
}
