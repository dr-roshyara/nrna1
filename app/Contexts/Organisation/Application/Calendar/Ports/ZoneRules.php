<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar\Ports;

use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;

/**
 * PL-13 P1 (plan v4.1 §5, C-3): the time-zone rules. Whether a zone exists, and the local calendar date of an instant
 * in that zone. P1 has only a fixed-offset test double with fictional ids; the real (IANA) adapter is P2
 * (`Infrastructure\Calendar\PhpIanaZoneRules`).
 */
interface ZoneRules
{
    /** Whether the installed rules know this zone identifier (exact). Never writes a warning (R2-3). */
    public function isKnown(ZoneId $zone): bool;

    /**
     * The local calendar date of $instant in $zone.
     *
     * @throws ZoneRulesUnusable the only failure: the zone is no longer known to the installed rules, or the local year
     *                           falls outside 1 … 9999 (plan Rev 2.3 §3 P2, R2-3)
     */
    public function localDateOf(ZoneId $zone, Instant $instant): CalendarDate;
}
