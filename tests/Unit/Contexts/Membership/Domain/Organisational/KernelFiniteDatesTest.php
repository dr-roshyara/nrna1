<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Membership\Domain\Organisational;

use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\Member;
use App\Contexts\Membership\Domain\Organisational\PeriodId;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Membership\Domain\Organisational\Support\MemberHistory;

/**
 * PBDIGIT-388 T-6 (D-292): the kernel refuses an infinite effective or decision date ITSELF, in every decide method
 * that takes them. The command layer refuses them too
 * (`MembershipCommandHandlersTest::test_a_command_cannot_express_an_infinite_effective_or_decision_date`), but the
 * kernel must not rely on its callers. P-O-4 found the four `requireFiniteDates` calls unproven. A programming error,
 * not a business refusal: `InvalidArgumentException` with the kernel's exact message.
 */
final class KernelFiniteDatesTest extends TestCase
{
    private const MESSAGE = 'The effective date and the decision date must be finite.';

    /** @return iterable<string, array{0: \Closure(Member, TimePoint, TimePoint): mixed}> */
    public static function decideMethods(): iterable
    {
        yield 'decideRenew' => [static fn (Member $m, TimePoint $effective, TimePoint $decision) => $m->decideRenew(
            FactId::fromString('R1'), $effective, $decision, TimePoint::of(200), MemberHistory::provenance())];
        yield 'decideSuspend' => [static fn (Member $m, TimePoint $effective, TimePoint $decision) => $m->decideSuspend(
            FactId::fromString('S1'), $effective, $decision, TimePoint::infinity(), MemberHistory::provenance())];
        yield 'decideRestore' => [static fn (Member $m, TimePoint $effective, TimePoint $decision) => $m->decideRestore(
            FactId::fromString('R2'), FactId::fromString('S0'), $effective, $decision, MemberHistory::provenance())];
        yield 'decideHeldExclusionEnd' => [static fn (Member $m, TimePoint $effective, TimePoint $decision) => $m->decideHeldExclusionEnd(
            FactId::fromString('gov:x'), PeriodId::fromString('A1'), $decision, $effective, TimePoint::of(60), MemberHistory::provenance(), Instant::of(7_000))];
    }

    private static function member(): Member
    {
        $h = MemberHistory::start();
        $h->commit($h->admit('A1', 1, 100));

        return $h->member;
    }

    /** @param \Closure(Member, TimePoint, TimePoint): mixed $decide */
    #[DataProvider('decideMethods')]
    public function test_an_infinite_effective_date_is_refused_by_the_kernel(\Closure $decide): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(self::MESSAGE);

        $decide(self::member(), TimePoint::infinity(), TimePoint::of(50));
    }

    /** @param \Closure(Member, TimePoint, TimePoint): mixed $decide */
    #[DataProvider('decideMethods')]
    public function test_an_infinite_decision_date_is_refused_by_the_kernel(\Closure $decide): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(self::MESSAGE);

        $decide(self::member(), TimePoint::of(50), TimePoint::infinity());
    }
}
