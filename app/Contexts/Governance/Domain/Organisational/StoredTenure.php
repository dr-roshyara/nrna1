<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * S3-1c (D-332): one recorded tenure of an office, as stored: planned `until` and recorded `endedOn` are kept apart.
 * S3-1d-2 (D-358): with its basis. Null only for a term recorded before the basis was stored: its validity cannot be
 * established, so it never authorises (D-357).
 */
final readonly class StoredTenure
{
    public function __construct(public TenureId $id, public PersonRef $holder, public Day $from, public ?Day $until, public ?Day $endedOn, public ?Basis $basis = null)
    {
    }
}
