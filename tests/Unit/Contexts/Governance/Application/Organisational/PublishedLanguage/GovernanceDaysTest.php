<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational\PublishedLanguage;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * PL-13 P3a (plan Rev 2.3 §3 P3a, §7 P3a; D-412, D-415, D-375; invariant I-1): the one conversion between a calendar
 * date and a Governance Day. Day 0 = 0001-01-01; days are non-negative; years 1 … 9999; the proleptic Gregorian
 * calendar. PHP's own date arithmetic is used here ONLY as an independent test oracle; the production class may not
 * use it (GovernanceOrganisationalPurityTest).
 */
final class GovernanceDaysTest extends TestCase
{
    private const LAST_DAY = 3_652_058; // 9999-12-31, checked against the oracle in test_the_last_supported_date

    /** The oracle: whole days from 0001-01-01 to y-m-d, by PHP's own calendar arithmetic (UTC, no clock). */
    private static function oracleDay(int $y, int $m, int $d): int
    {
        $utc = new \DateTimeZone('UTC');
        $origin = new \DateTimeImmutable('0001-01-01T00:00:00', $utc);
        $date = new \DateTimeImmutable(sprintf('%04d-%02d-%02dT00:00:00', $y, $m, $d), $utc);

        return (int) $origin->diff($date)->days;
    }

    /** @return array{0:int,1:int,2:int} */
    private static function oracleDate(int $day): array
    {
        $date = (new \DateTimeImmutable('0001-01-01T00:00:00', new \DateTimeZone('UTC')))->modify("+{$day} days");

        return [(int) $date->format('Y'), (int) $date->format('n'), (int) $date->format('j')];
    }

    public function test_day_zero_is_the_first_of_january_of_year_one(): void
    {
        self::assertSame(0, GovernanceDays::dayOf(1, 1, 1));
        self::assertSame([1, 1, 1], GovernanceDays::dateOf(0));
    }

    public function test_the_unix_epoch_is_day_719162(): void
    {
        self::assertSame(719162, GovernanceDays::dayOf(1970, 1, 1));
        self::assertSame([1970, 1, 1], GovernanceDays::dateOf(719162));
        self::assertSame(self::oracleDay(1970, 1, 1), GovernanceDays::dayOf(1970, 1, 1));
    }

    public function test_consecutive_dates_are_consecutive_days_across_month_and_year_ends(): void
    {
        self::assertSame(GovernanceDays::dayOf(1, 1, 31) + 1, GovernanceDays::dayOf(1, 2, 1));
        self::assertSame(GovernanceDays::dayOf(1, 12, 31) + 1, GovernanceDays::dayOf(2, 1, 1));
        self::assertSame(GovernanceDays::dayOf(2025, 12, 31) + 1, GovernanceDays::dayOf(2026, 1, 1));
        self::assertSame(GovernanceDays::dayOf(2024, 2, 29) + 1, GovernanceDays::dayOf(2024, 3, 1));
        self::assertSame(GovernanceDays::dayOf(2023, 2, 28) + 1, GovernanceDays::dayOf(2023, 3, 1));
    }

    /** @return iterable<string, array{int,int,int}> */
    public static function ordinaryAndLeapDates(): iterable
    {
        yield 'ordinary date' => [2026, 1, 15];
        yield 'leap day, divisible by 4' => [2024, 2, 29];
        yield 'leap day, divisible by 400' => [2000, 2, 29];
        yield 'first leap day of the calendar' => [4, 2, 29];
        yield 'day after a century non-leap February' => [1900, 3, 1];
        yield 'Gregorian reform date (proleptic, no gap)' => [1582, 10, 10];
        yield 'last day of a leap year' => [2024, 12, 31];
    }

    #[DataProvider('ordinaryAndLeapDates')]
    public function test_dates_agree_with_the_oracle_both_ways(int $y, int $m, int $d): void
    {
        $day = GovernanceDays::dayOf($y, $m, $d);

        self::assertSame(self::oracleDay($y, $m, $d), $day);
        self::assertSame([$y, $m, $d], GovernanceDays::dateOf($day));
    }

    /** @return iterable<string, array{int,int,int}> */
    public static function invalidDates(): iterable
    {
        yield '29 February of a century non-leap year' => [1900, 2, 29];
        yield '29 February of an ordinary year' => [2023, 2, 29];
        yield '31 April' => [2026, 4, 31];
        yield '30 February' => [2024, 2, 30];
        yield 'day 0' => [2026, 1, 0];
        yield 'day 32' => [2026, 1, 32];
        yield 'month 0' => [2026, 0, 1];
        yield 'month 13' => [2026, 13, 1];
        yield 'year 0' => [0, 1, 1];
        yield 'negative year' => [-1, 1, 1];
        yield 'year 10000' => [10000, 1, 1];
    }

    #[DataProvider('invalidDates')]
    public function test_an_invalid_or_unsupported_date_is_refused_never_normalised(int $y, int $m, int $d): void
    {
        $this->expectException(\InvalidArgumentException::class);

        GovernanceDays::dayOf($y, $m, $d);
    }

    public function test_the_last_supported_date(): void
    {
        self::assertSame(self::LAST_DAY, self::oracleDay(9999, 12, 31));
        self::assertSame(self::LAST_DAY, GovernanceDays::dayOf(9999, 12, 31));
        self::assertSame([9999, 12, 31], GovernanceDays::dateOf(self::LAST_DAY));
    }

    public function test_a_day_after_the_last_supported_date_is_refused(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        GovernanceDays::dateOf(self::LAST_DAY + 1);
    }

    public function test_a_negative_day_is_refused(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        GovernanceDays::dateOf(-1);
    }

    public function test_round_trip_over_the_first_years_and_their_leap_days(): void
    {
        for ($day = 0; $day <= 1_500; $day++) {   // years 1 … 5, incl. 0004-02-29
            $date = GovernanceDays::dateOf($day);
            self::assertSame(self::oracleDate($day), $date, "day {$day}");
            self::assertSame($day, GovernanceDays::dayOf(...$date), "day {$day}");
        }
    }

    public function test_round_trip_around_century_and_quadricentennial_boundaries(): void
    {
        foreach ([[1899, 12, 1], [1999, 12, 1], [2099, 12, 1], [2399, 12, 1], [9999, 11, 1]] as [$y, $m, $d]) {
            $start = self::oracleDay($y, $m, $d);
            for ($day = $start; $day <= min($start + 120, self::LAST_DAY); $day++) {
                $date = GovernanceDays::dateOf($day);
                self::assertSame(self::oracleDate($day), $date, "day {$day}");
                self::assertSame($day, GovernanceDays::dayOf(...$date), "day {$day}");
            }
        }
    }

    public function test_round_trip_sampled_across_the_whole_range(): void
    {
        for ($day = 0; $day <= self::LAST_DAY; $day += 997) {   // a prime stride: varied months and days
            $date = GovernanceDays::dateOf($day);
            self::assertSame(self::oracleDate($day), $date, "day {$day}");
            self::assertSame($day, GovernanceDays::dayOf(...$date), "day {$day}");
        }
    }
}
