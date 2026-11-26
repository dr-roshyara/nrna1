<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Calendar;

/**
 * PL-13 P1 (plan v4.1 §3, C-4): a civil calendar date, with no time zone. Valid per the Gregorian calendar.
 *
 * The year range 1 … 9999 is a TECHNICAL REPRESENTATION BOUND, not a domain rule (D-375). No arithmetic here: the
 * conversion to Governance's `Day` belongs to Governance Infrastructure (P3).
 */
final readonly class CalendarDate
{
    private function __construct(private int $year, private int $month, private int $day)
    {
        if ($year < 1 || $year > 9999) {
            throw new InvalidCalendarValue('A calendar date has a year from 1 to 9999 (representation bound, D-375).');
        }
        if (!checkdate($month, $day, $year)) {
            throw new InvalidCalendarValue("$year-$month-$day is not a calendar date.");
        }
    }

    public static function of(int $year, int $month, int $day): self
    {
        return new self($year, $month, $day);
    }

    public function year(): int
    {
        return $this->year;
    }

    public function month(): int
    {
        return $this->month;
    }

    public function day(): int
    {
        return $this->day;
    }

    public function isBefore(self $other): bool
    {
        return [$this->year, $this->month, $this->day] < [$other->year, $other->month, $other->day];
    }

    public function equals(self $other): bool
    {
        return $this->year === $other->year && $this->month === $other->month && $this->day === $other->day;
    }
}
