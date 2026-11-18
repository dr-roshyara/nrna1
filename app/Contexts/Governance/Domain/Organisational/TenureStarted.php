<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** Governance S3-1a-2 (D-157 GTS §6.3): a domain event of the Position aggregate. */
final readonly class TenureStarted
{
    public function __construct(public PositionId $position, public TenureId $tenure, public PersonRef $holder, public Day $from, public ?Day $until, public Basis $basis)
    {
    }
}
