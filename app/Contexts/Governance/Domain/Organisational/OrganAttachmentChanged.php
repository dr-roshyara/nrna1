<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** Governance S3-1a (D-157 GTS §6.3): a domain event of the Organ aggregate. */
final readonly class OrganAttachmentChanged
{
    public function __construct(public OrganId $organ, public UnitRef $unit, public Day $on, public bool $attached, public Basis $basis)
    {
    }
}
