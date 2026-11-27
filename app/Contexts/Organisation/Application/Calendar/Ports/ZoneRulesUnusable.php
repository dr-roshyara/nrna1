<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar\Ports;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2, §6 A; R2-3, N-5): the installed zone rules cannot give a local date for this zone
 * and instant: the zone is no longer in the installed tzdb, or the local year falls outside 1 … 9999 (D-375).
 * It is an operational fault, not "none": the published query answers `CalendarRefusal::Unavailable`, never a default
 * zone. The adapter that raises it writes the operator warning (Infrastructure), so this Application never logs.
 */
final class ZoneRulesUnusable extends \RuntimeException
{
}
