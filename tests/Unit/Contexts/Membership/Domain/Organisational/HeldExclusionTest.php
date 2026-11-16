<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Membership\Domain\Organisational;

use App\Contexts\Membership\Domain\Organisational\End;
use App\Contexts\Membership\Domain\Organisational\EndKind;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\PeriodId;
use App\Contexts\Membership\Domain\Organisational\Provenance;
use App\Contexts\Membership\Domain\Organisational\RefusalReason;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Membership\Domain\Organisational\Support\MemberHistory;

/**
 * PBDIGIT-354 S2-6b-2: D-205's SECOND exception (D-270; D-246): executing a held Governance exclusion.
 * - The End takes effect on the held effective date, AFTER the organ's decision date; it is recorded on or after that
 *   date, never before; the organ's provenance and its adoption instant are kept (not the execution's).
 * - Only an exclusion, only a decision provenance, only a genuinely future part: everything else keeps D-205 (3).
 * Day ordinals. The member: admitted at 1, period A1 [1, ∞), term [1, 100). The organ decided on 50, effective 60.
 */
final class HeldExclusionTest extends TestCase
{
    private static function t(int $o): TimePoint
    {
        return TimePoint::of($o);
    }

    private static function admitted(): MemberHistory
    {
        $h = MemberHistory::start();
        $h->commit($h->admit('A1', 1, 100));

        return $h;
    }

    private static function execute(MemberHistory $h, int $recording = 60, int $decision = 50, int $effective = 60, ?Provenance $provenance = null, string $period = 'A1'): \App\Contexts\Membership\Domain\Organisational\Decision
    {
        return $h->member->decideHeldExclusionEnd(FactId::fromString('gov:part-x'), PeriodId::fromString($period), self::t($decision), self::t($effective),
            self::t($recording), $provenance ?? Provenance::decision('board'), Instant::of(7_000));
    }

    public function test_d270_on_its_date_the_held_exclusion_ends_the_period_with_the_organs_decision_kept(): void
    {
        $h = self::admitted();

        $decision = self::execute($h);

        $this->assertTrue($decision->isAccepted());
        $end = $decision->fact();
        $this->assertInstanceOf(End::class, $end);
        $this->assertSame(['exclusion', 60, 'A1'], [$end->kind()->value(), $end->effectiveAt()->ordinal(), $end->period()->value()]);
        $this->assertSame('board', $end->provenance()->actorOrSource(), "the organ's provenance, not the executor's");
        $this->assertSame(7_000, $end->decidedAt()?->ordinal(), 'decided when the organ adopted it, not when executed');
        $h->commit($decision);
        $this->assertTrue($h->member->resolve()->isMember(self::t(59)));
        $this->assertFalse($h->member->resolve()->isMember(self::t(60)));
    }

    public function test_d270_late_execution_still_takes_effect_on_the_held_date(): void
    {
        $this->assertSame(60, self::execute(self::admitted(), recording: 75)->fact()->effectiveAt()->ordinal());
    }

    public function test_d270_execution_before_the_effective_date_is_refused(): void
    {
        $this->assertSame(RefusalReason::ExecutionBeforeEffectiveDate, self::execute(self::admitted(), recording: 59)->refusal());
    }

    public function test_d270_the_exception_covers_only_a_genuinely_future_part(): void
    {
        foreach ([[60, 60], [61, 60]] as [$decided, $effective]) {
            try {
                self::execute(self::admitted(), decision: $decided, effective: $effective);
                $this->fail('a part that is not future is an ordinary exclusion (decideEnd), never this exception');
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_d270_the_exception_covers_only_an_organs_decision(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        self::execute(self::admitted(), provenance: Provenance::attested('import', 'legacy-row-1'));
    }

    public function test_the_period_must_still_be_open_and_exist_on_the_date(): void
    {
        $h = self::admitted();
        $h->commit($h->member->decideEnd(FactId::fromString('E0'), PeriodId::fromString('A1'), self::t(55), self::t(55),
            EndKind::fromString(EndKind::RESIGNATION), Provenance::decision('P1')));

        $this->assertSame(RefusalReason::PeriodAlreadyEnded, self::execute($h)->refusal());
        $this->assertSame(RefusalReason::PeriodNotFound, self::execute(self::admitted(), period: 'NOPE')->refusal());
    }

    public function test_d205_every_ordinary_end_still_refuses_an_effective_date_after_its_decision(): void
    {
        $refused = self::admitted()->member->decideEnd(FactId::fromString('E9'), PeriodId::fromString('A1'), self::t(60), self::t(50),
            EndKind::fromString(EndKind::EXCLUSION), Provenance::decision('board'));

        $this->assertSame(RefusalReason::EffectiveDateAfterDecisionDate, $refused->refusal(), 'no global relaxation: only the dedicated decision is the exception');
    }
}
