<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar\Ports;

use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;

/**
 * PL-13 P1 (plan v4.1 §5, C-3): the time-zone rules. Whether a zone exists, and the local calendar date of an instant
 * in that zone. P1 has only a fixed-offset test double with fictional ids; the real (IANA) adapter is P2.
 */
interface ZoneRules
{
    public function isKnown(ZoneId $zone): bool;

    public function localDateOf(ZoneId $zone, Instant $instant): CalendarDate;
}
