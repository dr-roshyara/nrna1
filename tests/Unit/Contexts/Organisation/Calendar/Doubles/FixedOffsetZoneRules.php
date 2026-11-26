<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Doubles;

use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRules;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;

/**
 * Test double (plan v4.1 §9, C-6): FICTIONAL zone ids with fixed offsets. It proves selection and local-date logic
 * only. It does NOT verify real IANA zones, daylight saving or date-line behaviour (P2).
 */
final class FixedOffsetZoneRules implements ZoneRules
{
    /** @var array<string, int> fictional zone id => offset in minutes */
    private const OFFSETS = [
        'Test/Plus00' => 0,
        'Test/Plus02' => 120,
        'Test/Minus05' => -300,
    ];

    public function isKnown(ZoneId $zone): bool
    {
        return array_key_exists($zone->value(), self::OFFSETS);
    }

    public function localDateOf(ZoneId $zone, Instant $instant): CalendarDate
    {
        $seconds = intdiv($instant->epochMicros() - (($instant->epochMicros() % 1_000_000 + 1_000_000) % 1_000_000), 1_000_000)
            + self::OFFSETS[$zone->value()] * 60;
        [$year, $month, $day] = array_map('intval', explode('-', gmdate('Y-n-j', $seconds)));

        return CalendarDate::of($year, $month, $day);
    }
}
