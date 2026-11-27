<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

/**
 * PL-13 P3a (plan Rev 2.3 §3 P3a; D-412, D-415, D-375; invariants I-1, I-2): THE one conversion between a calendar
 * date and a Governance Day ordinal (`Domain\Organisational\Day`).
 *
 * - **Day 0 = 0001-01-01** (D-412); days are non-negative; 1970-01-01 is day 719 162.
 * - The proleptic Gregorian calendar, years 1 … 9999 (D-375): day 0 … 3 652 058 (9999-12-31).
 * - An invalid or unsupported date or day is refused with `InvalidArgumentException`; nothing is normalised.
 * - Pure integer arithmetic (the days-from-civil method, counted from 0000-03-01 so that every leap day falls at the
 *   end of its year): no clock, no time zone, no organisation, no framework and no PHP calendar extension.
 *
 * Published from Governance Application (D-415) so that consumers (Membership S-4, Governance P3b) never import
 * Governance Infrastructure. Any other date ↔ Day arithmetic in `app/` is forbidden (GovernanceDayConversionGuardTest).
 */
final class GovernanceDays
{
    private const FIRST_YEAR = 1;
    private const LAST_YEAR = 9999;
    private const DAYS_PER_400_YEARS = 146097;
    private const MARCH_FIRST_OF_YEAR_ZERO_TO_DAY_ZERO = 306;   // 0000-03-01 … 0001-01-01
    private const LAST_DAY = 3652058;                            // 9999-12-31

    private function __construct()
    {
    }

    /** The Governance Day ordinal of the calendar date $year-$month-$day. */
    public static function dayOf(int $year, int $month, int $day): int
    {
        if ($year < self::FIRST_YEAR || $year > self::LAST_YEAR) {
            throw new \InvalidArgumentException("Year {$year} is outside 1 … 9999.");
        }
        if ($month < 1 || $month > 12) {
            throw new \InvalidArgumentException("Month {$month} is not a calendar month.");
        }
        if ($day < 1 || $day > self::daysInMonth($year, $month)) {
            throw new \InvalidArgumentException("{$year}-{$month}-{$day} is not a calendar date.");
        }

        $y = $month <= 2 ? $year - 1 : $year;                 // the year counted from 1 March
        $era = intdiv($y, 400);                               // $y ≥ 0 for every supported date
        $yearOfEra = $y - $era * 400;
        $monthFromMarch = ($month + 9) % 12;                  // March = 0 … February = 11
        $dayOfYear = intdiv(153 * $monthFromMarch + 2, 5) + $day - 1;
        $dayOfEra = $yearOfEra * 365 + intdiv($yearOfEra, 4) - intdiv($yearOfEra, 100) + $dayOfYear;

        return $era * self::DAYS_PER_400_YEARS + $dayOfEra - self::MARCH_FIRST_OF_YEAR_ZERO_TO_DAY_ZERO;
    }

    /** @return array{0:int,1:int,2:int} [year, month, day] of the Governance Day ordinal $governanceDay. */
    public static function dateOf(int $governanceDay): array
    {
        if ($governanceDay < 0 || $governanceDay > self::LAST_DAY) {
            throw new \InvalidArgumentException("Day {$governanceDay} is outside 0 … " . self::LAST_DAY . ' (0001-01-01 … 9999-12-31).');
        }

        $fromMarchFirst = $governanceDay + self::MARCH_FIRST_OF_YEAR_ZERO_TO_DAY_ZERO;
        $era = intdiv($fromMarchFirst, self::DAYS_PER_400_YEARS);
        $dayOfEra = $fromMarchFirst - $era * self::DAYS_PER_400_YEARS;
        $yearOfEra = intdiv($dayOfEra - intdiv($dayOfEra, 1460) + intdiv($dayOfEra, 36524) - intdiv($dayOfEra, 146096), 365);
        $dayOfYear = $dayOfEra - ($yearOfEra * 365 + intdiv($yearOfEra, 4) - intdiv($yearOfEra, 100));
        $monthFromMarch = intdiv(5 * $dayOfYear + 2, 153);
        $day = $dayOfYear - intdiv(153 * $monthFromMarch + 2, 5) + 1;
        $month = $monthFromMarch < 10 ? $monthFromMarch + 3 : $monthFromMarch - 9;
        $year = $yearOfEra + $era * 400 + ($month <= 2 ? 1 : 0);

        return [$year, $month, $day];
    }

    private static function daysInMonth(int $year, int $month): int
    {
        if ($month === 2) {
            return ($year % 4 === 0 && $year % 100 !== 0) || $year % 400 === 0 ? 29 : 28;
        }

        return in_array($month, [4, 6, 9, 11], true) ? 30 : 31;
    }
}
