<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Application;

use App\Contexts\Organisation\Application\Calendar\CalendarCommandOutcome;
use App\Contexts\Organisation\Application\Calendar\EstablishTimeZone;
use App\Contexts\Organisation\Application\Calendar\EstablishTimeZoneHandler;
use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAct;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\FixedOffsetZoneRules;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\IncrementingClock;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryOrganisationTimeZoneRepository;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\StubCalendarAuthority;

/** Plan v4.1 §5 and §13 (#1, #2, #3, #11, #15, #16); D-374, D-376, D-377. */
final class EstablishTimeZoneHandlerTest extends TestCase
{
    private InMemoryOrganisationTimeZoneRepository $repo;
    private IncrementingClock $clock;

    protected function setUp(): void
    {
        $this->repo = new InMemoryOrganisationTimeZoneRepository();
        $this->clock = new IncrementingClock(F::micros('2026-01-10T12:00:00Z'));
    }

    private function handler(bool $allowed = true, ?StubCalendarAuthority $authority = null): EstablishTimeZoneHandler
    {
        return new EstablishTimeZoneHandler($this->clock, $authority ?? new StubCalendarAuthority($allowed), new FixedOffsetZoneRules(), $this->repo);
    }

    private static function command(string $zone = 'Test/Plus02'): EstablishTimeZone
    {
        return new EstablishTimeZone(F::orgA(), F::registrar(), $zone);
    }

    public function test_the_clock_is_read_exactly_once_and_that_instant_is_both_effective_from_and_recorded_at(): void
    {
        $this->assertSame(CalendarCommandOutcome::Recorded, $this->handler()->handle(self::command()));

        $this->assertSame(1, $this->clock->calls, 'one captured instant per command (C-1)');
        $setting = $this->repo->stored(F::orgA())?->settings()[0];
        $this->assertNotNull($setting);
        $this->assertSame(F::micros('2026-01-10T12:00:00Z'), $setting->effectiveFrom->epochMicros());
        $this->assertSame(F::micros('2026-01-10T12:00:00Z'), $setting->recordedAt->epochMicros(), 'a second clock read would differ by one second');
        $this->assertSame('Test/Plus02', $setting->zoneId->value());
    }

    public function test_establishing_twice_is_refused_and_the_first_history_is_kept(): void
    {
        $this->handler()->handle(self::command('Test/Plus02'));

        $this->assertSame(CalendarCommandOutcome::AlreadyEstablished, $this->handler()->handle(self::command('Test/Minus05')));
        $this->assertSame('Test/Plus02', $this->repo->stored(F::orgA())?->settings()[0]->zoneId->value());
        $this->assertCount(1, $this->repo->stored(F::orgA())?->settings() ?? []);
    }

    public function test_an_identical_retry_is_refused_as_already_established(): void
    {
        $this->handler()->handle(self::command());

        $this->assertSame(CalendarCommandOutcome::AlreadyEstablished, $this->handler()->handle(self::command()), 'EP-01: no idempotency key (F-5)');
    }

    public function test_an_unknown_zone_is_refused_and_nothing_is_written(): void
    {
        $this->assertSame(CalendarCommandOutcome::UnknownZone, $this->handler()->handle(self::command('Europe/Nowhere')));
        $this->assertNotContains('save', $this->repo->calls);
        $this->assertNull($this->repo->stored(F::orgA()));
    }

    public function test_an_empty_zone_is_an_invalid_shape(): void
    {
        $this->assertSame(CalendarCommandOutcome::InvalidShape, $this->handler()->handle(self::command('  ')));
        $this->assertSame([], $this->repo->calls);
    }

    public function test_a_denied_actor_is_refused_without_any_repository_call_and_the_question_was_asked(): void
    {
        $authority = new StubCalendarAuthority(false);

        $this->assertSame(CalendarCommandOutcome::NotAuthorised, $this->handler(authority: $authority)->handle(self::command()));
        $this->assertSame([], $this->repo->calls, 'no repository access on denial (F-3 c)');
        $this->assertCount(1, $authority->asked);
        $this->assertSame(CalendarAct::EstablishTimeZone, $authority->asked[0][2]);
        $this->assertTrue($authority->asked[0][0]->equals(F::orgA()));
        $this->assertTrue($authority->asked[0][1]->equals(F::registrar()));
    }

    public function test_s6e_the_authority_is_asked_with_the_one_instant_the_handler_read_and_before_any_repository_call(): void
    {
        $seenRepositoryCalls = null;
        $authority = new StubCalendarAuthority(true, function () use (&$seenRepositoryCalls): void {
            $seenRepositoryCalls = $this->repo->calls;
        });

        $this->assertSame(CalendarCommandOutcome::Recorded, $this->handler(authority: $authority)->handle(self::command()));

        $this->assertSame(1, $this->clock->calls, 'D-452 Q-E1 (a): no second clock read for the authority');
        $this->assertSame(F::micros('2026-01-10T12:00:00Z'), $authority->asked[0][3]->epochMicros(), 'the authority day is tied to the recorded instant');
        $this->assertSame([], $seenRepositoryCalls, 'the authority is asked before any repository access');
    }

    public function test_a_concurrent_establishment_that_wins_after_find_is_refused_by_the_port_not_by_find(): void
    {
        $this->repo->concurrentWriterBeforeSave = true;

        $this->assertSame(CalendarCommandOutcome::AlreadyEstablished, $this->handler()->handle(self::command('Test/Minus05')));
        $this->assertSame(['find', 'save'], $this->repo->calls, 'find passed; the port refused the write (F-1)');
    }

    public function test_an_unavailable_store_on_find_returns_unavailable_and_attempts_no_write(): void
    {
        $this->repo->unavailableOnFind = true;

        $this->assertSame(CalendarCommandOutcome::Unavailable, $this->handler()->handle(self::command()));
        $this->assertSame(['find'], $this->repo->calls);
    }

    public function test_an_unavailable_store_on_save_returns_unavailable_and_nothing_is_stored(): void
    {
        $this->repo->unavailableOnSave = true;

        $this->assertSame(CalendarCommandOutcome::Unavailable, $this->handler()->handle(self::command()));
        $this->assertNull($this->repo->stored(F::orgA()));
    }
}
