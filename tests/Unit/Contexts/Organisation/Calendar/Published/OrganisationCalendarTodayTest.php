<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Published;

use App\Contexts\Organisation\Application\Calendar\CalendarStoreUnavailable;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\VersionedTimeZone;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRules;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRulesUnusable;
use App\Contexts\Organisation\Application\Published\CalendarRefusal;
use App\Contexts\Organisation\Application\Published\LocalDateAnswer;
use App\Contexts\Organisation\Application\Published\OrganisationCalendarQuery;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\FailingClock;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\FixedOffsetZoneRules;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\IncrementingClock;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryEstablishedExistenceRepository;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryOrganisationTimeZoneRepository;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2 "the published today", §6 A, §7 P2-7, P2-8; D-418, R2-3, R2-10): the additive
 * `OrganisationCalendarQuery::today()`. It reads the time-zone history first (the routed repository: a non-routed
 * organisation fails before any clock read), then the organisation's clock ONCE, then answers like `localDateAt`.
 * A zone or date the installed rules cannot use is `Unavailable`; never a default.
 */
final class OrganisationCalendarTodayTest extends TestCase
{
    private InMemoryOrganisationTimeZoneRepository $zones;

    protected function setUp(): void
    {
        $this->zones = new InMemoryOrganisationTimeZoneRepository();
    }

    private function query(OrganisationTimeZoneRepository $zones, object $clock, ?ZoneRules $rules = null): OrganisationCalendarQuery
    {
        return new OrganisationCalendarQuery($zones, new InMemoryEstablishedExistenceRepository(), $rules ?? new FixedOffsetZoneRules(), $clock);
    }

    private function establish(string $zone, string $atIso = '2026-01-10T12:00:00Z'): void
    {
        $this->zones->seed(OrganisationTimeZone::establish(F::orgA(), ZoneId::fromString($zone), F::registrar(), F::at($atIso)));
    }

    /** @param array{int,int,int} $ymd */
    private static function assertDate(array $ymd, LocalDateAnswer $answer): void
    {
        self::assertFalse($answer->isRefused(), 'expected a date');
        self::assertSame($ymd, [$answer->year(), $answer->month(), $answer->day()]);
    }

    public function test_today_is_the_local_date_at_the_clock_reading_and_the_clock_is_read_once(): void
    {
        $this->establish('Test/Plus02');
        $clock = new IncrementingClock(F::micros('2026-01-14T22:30:00Z'));   // 00:30 next day at UTC+2

        self::assertDate([2026, 1, 15], $this->query($this->zones, $clock)->today(F::orgA()));
        self::assertSame(1, $clock->calls);
    }

    public function test_a_clock_moved_across_local_midnight_changes_today(): void
    {
        $this->establish('Test/Plus02');

        self::assertDate([2026, 1, 14], $this->query($this->zones, new IncrementingClock(F::micros('2026-01-14T21:59:00Z')))->today(F::orgA()));
        self::assertDate([2026, 1, 15], $this->query($this->zones, new IncrementingClock(F::micros('2026-01-14T22:00:00Z')))->today(F::orgA()));
    }

    public function test_no_zone_established_is_not_established_and_the_clock_is_not_read(): void
    {
        $clock = new IncrementingClock(F::micros('2026-01-14T12:00:00Z'));
        $answer = $this->query($this->zones, $clock)->today(F::orgA());

        self::assertTrue($answer->isRefused());
        self::assertSame(CalendarRefusal::NotEstablished, $answer->refusal());
        self::assertSame(0, $clock->calls);
    }

    public function test_a_clock_reading_before_the_calendar_is_before_calendar(): void
    {
        $this->establish('Test/Plus02', '2026-01-10T12:00:00Z');
        $answer = $this->query($this->zones, new IncrementingClock(F::micros('2026-01-09T12:00:00Z')))->today(F::orgA());

        self::assertSame(CalendarRefusal::BeforeCalendar, $answer->refusal());
    }

    public function test_an_unreadable_store_or_clock_is_unavailable(): void
    {
        $this->zones->unavailableOnFind = true;
        self::assertSame(CalendarRefusal::Unavailable, $this->query($this->zones, new IncrementingClock(0))->today(F::orgA())->refusal());

        $this->zones->unavailableOnFind = false;
        $this->establish('Test/Plus02');
        self::assertSame(CalendarRefusal::Unavailable, $this->query($this->zones, new FailingClock())->today(F::orgA())->refusal());
    }

    public function test_a_zone_the_installed_rules_cannot_use_is_unavailable_for_today_and_for_local_date_at(): void
    {
        $this->establish('Test/Plus02');
        $unusable = new class implements ZoneRules {
            public function isKnown(ZoneId $zone): bool
            {
                return false;
            }

            public function localDateOf(ZoneId $zone, Instant $instant): CalendarDate
            {
                throw new ZoneRulesUnusable('zone no longer in the installed tzdb (test double)');
            }
        };
        $query = $this->query($this->zones, new IncrementingClock(F::micros('2026-01-14T12:00:00Z')), $unusable);

        self::assertSame(CalendarRefusal::Unavailable, $query->today(F::orgA())->refusal());
        self::assertSame(CalendarRefusal::Unavailable, $query->localDateAt(F::orgA(), F::micros('2026-01-14T12:00:00Z'))->refusal());
    }

    public function test_today_for_an_organisation_that_is_not_routed_propagates_before_any_clock_read(): void
    {
        $notRouted = new class implements OrganisationTimeZoneRepository {
            public function find(TenantId $organisation): ?VersionedTimeZone
            {
                throw new NotTheRoutedOrganisation('not the routed organisation (test double)');
            }

            public function save(OrganisationTimeZone $timeZone, ?int $expectedVersion): void
            {
                throw new NotTheRoutedOrganisation('not the routed organisation (test double)');
            }
        };
        $clock = new IncrementingClock(0);

        try {
            $this->query($notRouted, $clock)->today(F::orgA());
            self::fail('expected NotTheRoutedOrganisation');
        } catch (NotTheRoutedOrganisation) {
        }
        self::assertSame(0, $clock->calls, 'no clock read before the routing check (R2-10, I-6)');
    }

    public function test_the_store_failure_is_unavailable_never_an_exception_to_the_caller(): void
    {
        $this->zones->unavailableOnFind = true;

        $answer = $this->query($this->zones, new IncrementingClock(0))->localDateAt(F::orgA(), 0);

        self::assertSame(CalendarRefusal::Unavailable, $answer->refusal());
        self::assertTrue(class_exists(CalendarStoreUnavailable::class));
    }
}
