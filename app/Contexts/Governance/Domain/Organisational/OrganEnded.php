<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** Governance S3-1a (D-157 GTS §6.3): a domain event of the Organ aggregate. */
final readonly class OrganEnded
{
    public function __construct(public OrganId $organ, public Day $on, public Basis $basis)
    {
    }
}
