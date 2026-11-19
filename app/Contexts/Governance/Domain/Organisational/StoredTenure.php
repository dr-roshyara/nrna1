<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** S3-1c (D-332): one recorded tenure of an office, as stored: planned `until` and recorded `endedOn` are kept apart. */
final readonly class StoredTenure
{
    public function __construct(public TenureId $id, public PersonRef $holder, public Day $from, public ?Day $until, public ?Day $endedOn)
    {
    }
}
