<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Domain\Import\RunState;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 3.3 (PBDIGIT-433; D-460; plan Rev 2.1 §6.2 "Run states"): the run state machine. A run is OPENED as
 * `running` (lock taken, pre-checks passed) or `refused` (a pre-check failed; nothing executed). Only a `running` run
 * moves, and only to `completed`, `completed-with-waiting`, `failed` or `interrupted`. Every other state is final.
 */
final class RunStateTest extends TestCase
{
    public function test_the_six_state_strings_are_pinned(): void
    {
        self::assertSame(
            ['refused', 'running', 'completed', 'completed-with-waiting', 'failed', 'interrupted'],
            array_map(static fn (RunState $s) => $s->value, RunState::cases()),
        );
    }

    public function test_a_run_opens_only_as_running_or_refused(): void
    {
        $opening = array_values(array_filter(RunState::cases(), static fn (RunState $s) => $s->opensRun()));
        self::assertSame([RunState::Refused, RunState::Running], $opening);
    }

    /** @return iterable<string, array{RunState, RunState, bool}> */
    public static function transitions(): iterable
    {
        foreach (RunState::cases() as $from) {
            foreach (RunState::cases() as $to) {
                $allowed = $from === RunState::Running
                    && in_array($to, [RunState::Completed, RunState::CompletedWithWaiting, RunState::Failed, RunState::Interrupted], true);
                yield "{$from->value} → {$to->value}" => [$from, $to, $allowed];
            }
        }
    }

    #[DataProvider('transitions')]
    public function test_only_a_running_run_moves_and_only_to_an_end_state(RunState $from, RunState $to, bool $allowed): void
    {
        self::assertSame($allowed, $from->canEndAs($to));
    }

    public function test_a_reason_is_required_exactly_for_refused_and_failed(): void
    {
        $needing = array_values(array_filter(RunState::cases(), static fn (RunState $s) => $s->requiresReason()));
        self::assertSame([RunState::Refused, RunState::Failed], $needing);
    }
}
