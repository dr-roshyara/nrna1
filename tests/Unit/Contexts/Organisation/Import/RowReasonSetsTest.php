<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Domain\Import\RowResult;
use App\Contexts\Organisation\Domain\Import\RowWaitingReason;
use App\Contexts\Organisation\Domain\Import\RunFailureReason;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 5, slice 5.1 (PBDIGIT-433; plan Rev 1.4.1 §C.7; D-491): the three closed reason sets, each pinned by its
 * `cases()` with the exact count and values, so that adding, removing or renaming a value fails a test (S5R-8). The
 * string values are stored and never change.
 */
final class RowReasonSetsTest extends TestCase
{
    public function test_row_result_is_the_closed_set_of_six_final_outcomes(): void
    {
        self::assertSame([
            'recorded',
            'already-recorded',
            'held',
            'refused-authority-basis-not-established',
            'refused-authority-competence-undetermined',
            'changed-since-attestation',
        ], array_map(static fn (RowResult $r): string => $r->value, RowResult::cases()));
    }

    public function test_row_waiting_reason_is_the_closed_set_of_eight_waiting_reasons(): void
    {
        self::assertSame([
            'person-store-unavailable',
            'reference-pending',
            'person-concurrent-change',
            'authority-date',
            'authority-boundary',
            'membership-concurrent-modification',
            'membership-record-time-unavailable',
            'membership-unavailable',
        ], array_map(static fn (RowWaitingReason $r): string => $r->value, RowWaitingReason::cases()));
    }

    public function test_run_failure_reason_is_the_closed_set_of_seven_values(): void
    {
        self::assertSame([
            'integrity',
            'idempotency-key-conflict',
            'conflicting-attestations',
            'attestation-contradicts-pre-check',
            'unlisted-answer',
            'own-store-failure',
            'unexpected-exception',
        ], array_map(static fn (RunFailureReason $r): string => $r->value, RunFailureReason::cases()));
    }

    /** Stored in `org_import_runs.reason`, whose CHECK is `^[a-z][a-z0-9-]{0,63}$` (migration 500400). */
    public function test_every_run_failure_reason_fits_the_run_reason_check(): void
    {
        foreach (RunFailureReason::cases() as $reason) {
            self::assertMatchesRegularExpression('/^[a-z][a-z0-9-]{0,63}$/D', $reason->value, $reason->name);
        }
    }

    /** A final outcome and a waiting reason are never the same stored string (the `result` column holds either). */
    public function test_final_and_waiting_values_never_collide(): void
    {
        $final = array_map(static fn (RowResult $r): string => $r->value, RowResult::cases());
        $waiting = array_map(static fn (RowWaitingReason $r): string => $r->value, RowWaitingReason::cases());

        self::assertSame([], array_values(array_intersect($final, $waiting)));
    }
}
