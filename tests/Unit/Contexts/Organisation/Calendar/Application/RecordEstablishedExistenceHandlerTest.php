<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Application;

use App\Contexts\Organisation\Application\Calendar\CalendarCommandOutcome;
use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAct;
use App\Contexts\Organisation\Application\Calendar\RecordEstablishedExistence;
use App\Contexts\Organisation\Application\Calendar\RecordEstablishedExistenceHandler;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\ConflictDeclaration;
use App\Contexts\Organisation\Domain\Calendar\EstablishedExistence;
use App\Contexts\Organisation\Domain\Calendar\EstablishmentBasis;
use App\Contexts\Organisation\Domain\Calendar\EvidenceRef;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Organisation\Calendar\CalendarFixtures as F;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\IncrementingClock;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\InMemoryEstablishedExistenceRepository;
use Tests\Unit\Contexts\Organisation\Calendar\Doubles\StubCalendarAuthority;

/** Plan v4.1 §4.2, §5, §10 and §13 (#7 … #11, #15, #16); D-371, D-372, D-373, D-376, D-378. */
final class RecordEstablishedExistenceHandlerTest extends TestCase
{
    private InMemoryEstablishedExistenceRepository $repo;
    private IncrementingClock $clock;

    protected function setUp(): void
    {
        $this->repo = new InMemoryEstablishedExistenceRepository();
        $this->clock = new IncrementingClock(F::micros('2026-01-10T12:00:00Z'));
    }

    private function handler(bool $allowed = true, ?StubCalendarAuthority $authority = null): RecordEstablishedExistenceHandler
    {
        return new RecordEstablishedExistenceHandler($this->clock, $authority ?? new StubCalendarAuthority($allowed), $this->repo);
    }

    /**
     * @param list<string> $supporting
     * @param list<string> $conflicting
     */
    private static function command(
        ?string $basis = 'existence-established',
        array $supporting = ['minutes-2001-06-05'],
        ?string $declaration = 'none-known',
        array $conflicting = [],
        int $year = 2001,
        int $month = 6,
        int $day = 5,
    ): RecordEstablishedExistence {
        return new RecordEstablishedExistence(F::orgA(), F::registrar(), $year, $month, $day, $basis, $supporting, $declaration, $conflicting);
    }

    public function test_existence_established_is_recorded_with_its_basis_and_one_captured_instant(): void
    {
        $this->assertSame(CalendarCommandOutcome::Recorded, $this->handler()->handle(self::command()));

        $e = $this->repo->stored(F::orgA());
        $this->assertNotNull($e);
        $this->assertSame(EstablishmentBasis::ExistenceEstablished, $e->basis());
        $this->assertTrue($e->date()->equals(CalendarDate::of(2001, 6, 5)));
        $this->assertSame(1, $this->clock->calls);
        $this->assertSame(F::micros('2026-01-10T12:00:00Z'), $e->recordedAt()->epochMicros());
    }

    public function test_founding_established_is_recorded_with_its_own_basis(): void
    {
        $this->handler()->handle(self::command(basis: 'founding-established', supporting: ['founding-protocol'], year: 1998, month: 3, day: 12));

        $this->assertSame(EstablishmentBasis::FoundingEstablished, $this->repo->stored(F::orgA())?->basis());
    }

    /** @return iterable<string, array{RecordEstablishedExistence}> */
    public static function invalidShapes(): iterable
    {
        yield 'no supporting reference' => [self::command(supporting: [])];
        yield 'an empty supporting reference' => [self::command(supporting: ['  '])];
        yield 'missing basis' => [self::command(basis: null)];
        yield 'unknown basis (a period is not a basis)' => [self::command(basis: 'founded-during-1998')];
        yield 'missing conflict declaration' => [self::command(declaration: null)];
        yield 'unknown conflict declaration' => [self::command(declaration: 'maybe')];
        yield 'known conflict without references' => [self::command(declaration: 'known', conflicting: [])];
        yield 'invalid date' => [self::command(year: 2023, month: 2, day: 29)];
    }

    #[DataProvider('invalidShapes')]
    public function test_an_invalid_shape_is_refused_and_nothing_is_written(RecordEstablishedExistence $command): void
    {
        $this->assertSame(CalendarCommandOutcome::InvalidShape, $this->handler()->handle($command));
        $this->assertNotContains('add', $this->repo->calls);
        $this->assertNull($this->repo->stored(F::orgA()));
    }

    public function test_both_conflict_declarations_are_stored_exactly_as_declared(): void
    {
        $this->handler()->handle(self::command(declaration: 'known', conflicting: ['letter-1999', 'register-extract']));
        $known = $this->repo->stored(F::orgA())?->conflictDeclaration();

        $this->assertTrue($known?->isKnown());
        $this->assertSame(['letter-1999', 'register-extract'], array_map(static fn (EvidenceRef $r): string => $r->value(), $known?->conflictingRefs() ?? []));

        $other = new InMemoryEstablishedExistenceRepository();
        (new RecordEstablishedExistenceHandler($this->clock, new StubCalendarAuthority(true), $other))
            ->handle(new RecordEstablishedExistence(F::orgB(), F::registrar(), 2001, 6, 5, 'existence-established', ['minutes'], 'none-known', []));
        $this->assertFalse($other->stored(F::orgB())?->conflictDeclaration()->isKnown());
    }

    public function test_conflicting_references_given_with_none_known_are_an_invalid_shape(): void
    {
        $this->assertSame(CalendarCommandOutcome::InvalidShape, $this->handler()->handle(self::command(declaration: 'none-known', conflicting: ['letter-1999'])));
    }

    public function test_a_second_recording_and_an_identical_retry_are_refused_as_already_recorded(): void
    {
        $this->handler()->handle(self::command());

        $this->assertSame(CalendarCommandOutcome::AlreadyRecorded, $this->handler()->handle(self::command(year: 1999)));
        $this->assertSame(CalendarCommandOutcome::AlreadyRecorded, $this->handler()->handle(self::command()), 'EP-01: no idempotency key (F-5)');
        $this->assertTrue($this->repo->stored(F::orgA())?->date()->equals(CalendarDate::of(2001, 6, 5)));
    }

    public function test_a_denied_actor_is_refused_without_any_repository_call(): void
    {
        $authority = new StubCalendarAuthority(false);

        $this->assertSame(CalendarCommandOutcome::NotAuthorised, $this->handler(authority: $authority)->handle(self::command()));
        $this->assertSame([], $this->repo->calls);
        $this->assertSame(CalendarAct::RecordEstablishedExistence, $authority->asked[0][2]);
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

    public function test_a_concurrent_recording_that_wins_after_find_is_refused_by_the_port_and_not_overwritten(): void
    {
        $winner = EstablishedExistence::record(F::orgA(), CalendarDate::of(1990, 1, 2), EstablishmentBasis::FoundingEstablished, [EvidenceRef::fromString('other')], ConflictDeclaration::noneKnown(), F::registrar(), Instant::fromEpochMicros(1));
        $this->repo->concurrentWriterBeforeAdd = $winner;

        $this->assertSame(CalendarCommandOutcome::AlreadyRecorded, $this->handler()->handle(self::command()));
        $this->assertSame(['find', 'add'], $this->repo->calls);
        $this->assertSame($winner, $this->repo->stored(F::orgA()));
    }

    public function test_an_unavailable_store_on_find_returns_unavailable_and_attempts_no_write(): void
    {
        $this->repo->unavailableOnFind = true;

        $this->assertSame(CalendarCommandOutcome::Unavailable, $this->handler()->handle(self::command()));
        $this->assertSame(['find'], $this->repo->calls);
    }

    public function test_an_unavailable_store_on_add_returns_unavailable_and_nothing_is_stored(): void
    {
        $this->repo->unavailableOnAdd = true;

        $this->assertSame(CalendarCommandOutcome::Unavailable, $this->handler()->handle(self::command()));
        $this->assertNull($this->repo->stored(F::orgA()));
    }
}
