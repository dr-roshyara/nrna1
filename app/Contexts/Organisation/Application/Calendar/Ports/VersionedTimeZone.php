<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar\Ports;

use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;

/** PL-13 P1 (plan v4.1 §4.3, F-1): a stored time-zone history together with the version it was read at. */
final readonly class VersionedTimeZone
{
    public function __construct(public OrganisationTimeZone $timeZone, public int $version)
    {
    }
}
