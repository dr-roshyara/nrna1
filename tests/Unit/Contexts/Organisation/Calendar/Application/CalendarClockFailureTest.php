<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Application;

use App\Contexts\Organisation\Application\Calendar\CalendarCommandOutcome;
use App\Contexts\Organisation\Application\Calendar\EstablishTimeZone;
use App\Contexts\Organisation\Application\Calendar\EstablishTimeZoneHandler;
use App\Contexts\Organisation\Application\Calendar\RecordEstablishedExistence;
use App\Contexts\Organisation\Application\Calendar\RecordEstablishedExistenceHandler;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\FailingClock;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\FixedOffsetZoneRules;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryEstablishedExistenceRepository;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryOrganisationTimeZoneRepository;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\StubCalendarAuthority;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2 "P1 application changes", §6 A, I-5; F-6b): with the organisation database's clock
 * (D-418) a clock read can fail. Both P1 commands then answer `Unavailable` and write nothing; the failure never
 * escapes as an exception.
 */
final class CalendarClockFailureTest extends TestCase
{
    public function test_establishing_a_time_zone_with_an_unreadable_clock_is_unavailable_and_writes_nothing(): void
    {
        $repo = new InMemoryOrganisationTimeZoneRepository();
        $handler = new EstablishTimeZoneHandler(new FailingClock(), new StubCalendarAuthority(true), new FixedOffsetZoneRules(), $repo);

        self::assertSame(CalendarCommandOutcome::Unavailable, $handler->handle(new EstablishTimeZone(F::orgA(), F::registrar(), 'Test/Plus02')));
        self::assertNull($repo->stored(F::orgA()));
        self::assertNotContains('save', $repo->calls);
    }

    public function test_recording_established_existence_with_an_unreadable_clock_is_unavailable_and_writes_nothing(): void
    {
        $repo = new InMemoryEstablishedExistenceRepository();
        $handler = new RecordEstablishedExistenceHandler(new FailingClock(), new StubCalendarAuthority(true), $repo);

        self::assertSame(
            CalendarCommandOutcome::Unavailable,
            $handler->handle(new RecordEstablishedExistence(F::orgA(), F::registrar(), 2001, 6, 5, 'existence-established', ['minutes'], 'none-known', [])),
        );
        self::assertNull($repo->stored(F::orgA()));
        self::assertNotContains('add', $repo->calls);
    }
}
