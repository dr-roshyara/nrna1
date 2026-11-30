<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\InvalidCalendarValue;

/**
 * S-5 (plan Rev 2.1 §5.0, §5.1): a register date is exactly ISO `YYYY-MM-DD` naming a real calendar date (Organisation's
 * own CalendarDate). No time zone, no conversion (D-398 TD-2); a period ("2020") or another format is not a date.
 */
final class IsoDate
{
    public static function parse(?string $value): ?CalendarDate
    {
        if ($value === null || preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $value, $m) !== 1) {
            return null;
        }
        try {
            return CalendarDate::of((int) $m[1], (int) $m[2], (int) $m[3]);
        } catch (InvalidCalendarValue) {
            return null;
        }
    }
}
