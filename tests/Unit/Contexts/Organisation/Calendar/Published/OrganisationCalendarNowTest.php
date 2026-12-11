<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Published;

use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationClock;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\VersionedTimeZone;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRules;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRulesUnusable;
use App\Contexts\Organisation\Application\Published\CalendarRefusal;
use App\Contexts\Organisation\Application\Published\OrganisationCalendarQuery;
use App\Contexts\Organisation\Application\Published\OrganisationNowAnswer;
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
 * PBDIGIT-448 O-1 (plan Rev 1.5.2 §4, §4a, §6; D-418, D-551 Q-O1-1 YES, D-552 GO-2): the additive published
 * `OrganisationCalendarQuery::now()`. It reads the time-zone history FIRST (the routing and established-organisation
 * check; no stored zone → NotEstablished and the clock is not read), then the organisation database's clock ONCE, and
 * answers the instant in epoch microseconds — no zone, no date, never a fallback, never BeforeCalendar.
 */
final class OrganisationCalendarNowTest extends TestCase
{
    /** Far from real time, so an implementation reading the application clock instead is caught (O1P-1). */
    private const FAR = '1987-03-04T05:06:07Z';

    private InMemoryOrganisationTimeZoneRepository $zones;

    protected function setUp(): void
    {
        $this->zones = new InMemoryOrganisationTimeZoneRepository();
    }

    private function query(OrganisationTimeZoneRepository $zones, OrganisationClock $clock, ?ZoneRules $rules = null): OrganisationCalendarQuery
    {
        return new OrganisationCalendarQuery($zones, new InMemoryEstablishedExistenceRepository(), $rules ?? new FixedOffsetZoneRules(), $clock);
    }

    private function establish(TenantId $organisation, string $zone = 'Test/Plus02', string $atIso = '1980-01-01T00:00:00Z'): void
    {
        $this->zones->seed(OrganisationTimeZone::establish($organisation, ZoneId::fromString($zone), F::registrar(), F::at($atIso)));
    }

    private static function notRoutedHistory(): OrganisationTimeZoneRepository
    {
        return new class implements OrganisationTimeZoneRepository {
            public function find(TenantId $organisation): ?VersionedTimeZone
            {
                throw new NotTheRoutedOrganisation('not the routed organisation (test double)');
            }

            public function save(OrganisationTimeZone $timeZone, ?int $expectedVersion): void
            {
                throw new NotTheRoutedOrganisation('not the routed organisation (test double)');
            }
        };
    }

    /** O-T1: the clock's reading, in epoch microseconds, from a fake clock fixed far from real time. */
    public function test_now_answers_the_organisation_clock_reading_in_epoch_microseconds(): void
    {
        $this->establish(F::orgA());

        $answer = $this->query($this->zones, new IncrementingClock(F::micros(self::FAR)))->now(F::orgA());

        self::assertFalse($answer->isRefused());
        self::assertNull($answer->refusal());
        self::assertSame(F::micros(self::FAR), $answer->epochMicros());
    }

    /** O-T2: routing is checked by the history read before the clock; the exception propagates; the clock is not read. */
    public function test_a_history_side_not_routed_organisation_propagates_before_any_clock_read(): void
    {
        $clock = new IncrementingClock(F::micros(self::FAR));

        try {
            $this->query(self::notRoutedHistory(), $clock)->now(F::orgA());
            self::fail('expected NotTheRoutedOrganisation');
        } catch (NotTheRoutedOrganisation) {
        }
        self::assertSame(0, $clock->calls, 'no clock read before the routed history read (O1P-2, R2-10)');
    }

    /** O-T2 (O1P-8): a clock-side NotTheRoutedOrganisation propagates too; it never becomes Unavailable. */
    public function test_a_clock_side_not_routed_organisation_propagates_and_is_never_unavailable(): void
    {
        $this->establish(F::orgA());
        $clock = new class implements OrganisationClock {
            public int $calls = 0;

            public function now(): Instant
            {
                $this->calls++;
                throw new NotTheRoutedOrganisation('not the routed organisation (test double)');
            }
        };

        try {
            $answer = $this->query($this->zones, $clock)->now(F::orgA());
            self::fail('expected NotTheRoutedOrganisation, got ' . ($answer->refusal()?->value ?? 'an instant'));
        } catch (NotTheRoutedOrganisation) {
        }
        self::assertSame(1, $clock->calls);
    }

    /** O-T3: an unreadable history is Unavailable (and the clock is not read). */
    public function test_an_unreadable_history_is_unavailable_and_the_clock_is_not_read(): void
    {
        $this->zones->unavailableOnFind = true;
        $clock = new IncrementingClock(F::micros(self::FAR));

        $answer = $this->query($this->zones, $clock)->now(F::orgA());

        self::assertSame(['find'], $this->zones->calls, 'the history is read first');
        self::assertTrue($answer->isRefused());
        self::assertSame(CalendarRefusal::Unavailable, $answer->refusal());
        self::assertNull($answer->epochMicros());
        self::assertSame(0, $clock->calls);
    }

    /** O-T3: an unreadable clock is Unavailable. */
    public function test_an_unreadable_clock_is_unavailable(): void
    {
        $this->establish(F::orgA());
        $clock = new FailingClock();

        $answer = $this->query($this->zones, $clock)->now(F::orgA());

        self::assertSame(1, $clock->calls, 'the clock was read');
        self::assertSame(CalendarRefusal::Unavailable, $answer->refusal());
        self::assertNull($answer->epochMicros());
    }

    /** O-T4 (Q-O1-1 YES): no stored time zone → NotEstablished, after the history read, and the clock is not read. */
    public function test_no_stored_time_zone_is_not_established_and_the_clock_is_not_read(): void
    {
        $clock = new IncrementingClock(F::micros(self::FAR));

        $answer = $this->query($this->zones, $clock)->now(F::orgA());

        self::assertSame(['find'], $this->zones->calls, 'the history is read');
        self::assertSame(CalendarRefusal::NotEstablished, $answer->refusal());
        self::assertSame(0, $clock->calls);
    }

    /** O-T5: the clock is read exactly once per call. */
    public function test_the_clock_is_read_exactly_once_per_call(): void
    {
        $this->establish(F::orgA());
        $clock = new IncrementingClock(F::micros(self::FAR));
        $query = $this->query($this->zones, $clock);

        $first = $query->now(F::orgA());
        self::assertSame(1, $clock->calls);
        $second = $query->now(F::orgA());
        self::assertSame(2, $clock->calls);
        self::assertSame(F::micros(self::FAR), $first->epochMicros());
        self::assertSame(F::micros(self::FAR) + 1_000_000, $second->epochMicros(), 'each call is one new reading');
    }

    /** O-T6 (Rule 9; O1P-2): A has a stored zone, B has none; now(A) answers, now(B) refuses and the clock is not read for B. */
    public function test_tenant_isolation_the_answer_depends_on_the_asked_organisation_history(): void
    {
        $this->establish(F::orgA());
        $clock = new IncrementingClock(F::micros(self::FAR));
        $query = $this->query($this->zones, $clock);

        $b = $query->now(F::orgB());
        self::assertSame(CalendarRefusal::NotEstablished, $b->refusal());
        self::assertSame(0, $clock->calls, 'no clock read for B');

        $a = $query->now(F::orgA());
        self::assertSame(F::micros(self::FAR), $a->epochMicros());
        self::assertSame(1, $clock->calls);
    }

    /** O-T10 (its now() half): a stored zone the installed rules cannot use is not consulted by now(); localDateAt refuses. */
    public function test_a_zone_the_installed_rules_cannot_use_does_not_stop_now_and_local_date_at_refuses_explicitly(): void
    {
        $this->establish(F::orgA());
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
        $query = $this->query($this->zones, new IncrementingClock(F::micros(self::FAR)), $unusable);

        $now = $query->now(F::orgA());
        self::assertFalse($now->isRefused());
        self::assertSame(F::micros(self::FAR), $now->epochMicros());
        self::assertSame(CalendarRefusal::Unavailable, $query->localDateAt(F::orgA(), (int) $now->epochMicros())->refusal());
    }

    /** §4a (X-8, FO1-5): a zone not yet in effect at the reading — now() answers (never BeforeCalendar); localDateAt reports it. */
    public function test_now_never_refuses_before_calendar_and_local_date_at_reports_it(): void
    {
        $this->establish(F::orgA(), 'Test/Plus02', '2026-01-10T12:00:00Z');
        $query = $this->query($this->zones, new IncrementingClock(F::micros(self::FAR)));

        $now = $query->now(F::orgA());
        self::assertFalse($now->isRefused());
        self::assertSame(F::micros(self::FAR), $now->epochMicros());
        self::assertSame(CalendarRefusal::BeforeCalendar, $query->localDateAt(F::orgA(), (int) $now->epochMicros())->refusal());
    }

    /** O-T9 (O1P-6, O1P-7): the answer is a published type with exactly the LocalDateAnswer-shaped API, no Domain type, no zone. */
    public function test_the_now_answer_is_a_published_type_exposing_no_domain_type_and_no_zone(): void
    {
        $class = OrganisationNowAnswer::class;
        self::assertStringStartsWith('App\\Contexts\\Organisation\\Application\\Published\\', $class);
        $reflection = new \ReflectionClass($class);
        self::assertTrue($reflection->isFinal());

        $public = array_map(static fn (\ReflectionMethod $m): string => $m->getName(), $reflection->getMethods(\ReflectionMethod::IS_PUBLIC));
        sort($public);
        self::assertSame(['at', 'epochMicros', 'isRefused', 'refusal', 'refused'], $public);
        self::assertSame([], $reflection->getProperties(\ReflectionProperty::IS_PUBLIC));
        foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
            self::assertDoesNotMatchRegularExpression('/zone|date|evidence|actor|recorded/i', $method->getName());
            self::assertStringNotContainsString('Domain\\', (string) $method->getReturnType(), "$class::{$method->getName()} returns a domain type");
            foreach ($method->getParameters() as $parameter) {
                self::assertStringNotContainsString('Domain\\', (string) $parameter->getType());
            }
        }

        $at = OrganisationNowAnswer::at(42);
        self::assertSame([false, 42, null], [$at->isRefused(), $at->epochMicros(), $at->refusal()]);
        $refused = OrganisationNowAnswer::refused(CalendarRefusal::NotEstablished);
        self::assertSame([true, null, CalendarRefusal::NotEstablished], [$refused->isRefused(), $refused->epochMicros(), $refused->refusal()]);
    }
}
