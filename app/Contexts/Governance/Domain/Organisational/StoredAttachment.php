<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** S3-1c (D-332): one recorded attachment period of an organ to a unit, [from, until), as stored. */
final readonly class StoredAttachment
{
    public function __construct(public UnitRef $unit, public Day $from, public ?Day $until)
    {
    }
}
