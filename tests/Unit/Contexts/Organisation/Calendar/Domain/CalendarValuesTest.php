<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Domain;

use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\ConflictDeclaration;
use App\Contexts\Organisation\Domain\Calendar\EvidenceRef;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\InvalidCalendarValue;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** PL-13 P1 value types (plan v4.1 §3; D-375, D-371, D-372). */
final class CalendarValuesTest extends TestCase
{
    public function test_an_instant_is_an_integer_of_microseconds_and_compares_by_value(): void
    {
        $a = Instant::fromEpochMicros(1_000_000);
        $b = Instant::fromEpochMicros(1_000_001);

        $this->assertSame(1_000_000, $a->epochMicros());
        $this->assertTrue($a->isBefore($b));
        $this->assertFalse($b->isBefore($a));
        $this->assertFalse($a->isBefore($a));
        $this->assertTrue($a->equals(Instant::fromEpochMicros(1_000_000)));
    }

    public function test_a_valid_calendar_date_keeps_its_parts_and_compares_lexicographically(): void
    {
        $leap = CalendarDate::of(2024, 2, 29);

        $this->assertSame([2024, 2, 29], [$leap->year(), $leap->month(), $leap->day()]);
        $this->assertTrue(CalendarDate::of(2024, 2, 28)->isBefore($leap));
        $this->assertTrue(CalendarDate::of(2023, 12, 31)->isBefore(CalendarDate::of(2024, 1, 1)));
        $this->assertFalse($leap->isBefore($leap));
        $this->assertTrue($leap->equals(CalendarDate::of(2024, 2, 29)));
    }

    /** @return iterable<string, array{int, int, int}> */
    public static function invalidDates(): iterable
    {
        yield 'not a leap year' => [2023, 2, 29];
        yield 'month 13' => [2024, 13, 1];
        yield 'day 0' => [2024, 1, 0];
        yield 'year 0 (D-375 bound)' => [0, 1, 1];
        yield 'year 10000 (D-375 bound)' => [10000, 1, 1];
    }

    #[DataProvider('invalidDates')]
    public function test_an_invalid_date_or_one_outside_the_representation_bound_is_refused(int $y, int $m, int $d): void
    {
        $this->expectException(InvalidCalendarValue::class);
        CalendarDate::of($y, $m, $d);
    }

    public function test_the_representation_bound_includes_years_1_and_9999(): void
    {
        $this->assertSame(1, CalendarDate::of(1, 1, 1)->year());
        $this->assertSame(9999, CalendarDate::of(9999, 12, 31)->year());
    }

    public function test_an_empty_zone_id_is_refused_and_a_zone_id_is_trimmed(): void
    {
        $this->assertSame('Test/Plus02', ZoneId::fromString('  Test/Plus02 ')->value());
        $this->expectException(InvalidCalendarValue::class);
        ZoneId::fromString('   ');
    }

    public function test_an_empty_evidence_reference_is_refused(): void
    {
        $this->assertSame('doc-1', EvidenceRef::fromString('doc-1')->value());
        $this->expectException(InvalidCalendarValue::class);
        EvidenceRef::fromString('');
    }

    public function test_a_known_conflict_must_reference_the_conflicting_evidence(): void
    {
        $known = ConflictDeclaration::known(EvidenceRef::fromString('doc-9'));
        $this->assertTrue($known->isKnown());
        $this->assertSame(['doc-9'], array_map(static fn (EvidenceRef $r): string => $r->value(), $known->conflictingRefs()));
        $this->assertFalse(ConflictDeclaration::noneKnown()->isKnown());
        $this->assertSame([], ConflictDeclaration::noneKnown()->conflictingRefs());

        $this->expectException(InvalidCalendarValue::class);
        ConflictDeclaration::known();
    }
}
