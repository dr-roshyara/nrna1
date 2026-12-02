<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Domain\Import\PreCheckRefusal;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 4, slice 4.2 (PBDIGIT-433; plan Rev 2.3 §C, D-476): the closed set of reasons a pre-check refuses, their
 * strings (stored as the refused run's reason) and whether a NEW run may succeed later. Retryability is derived, never
 * stored; there is no automatic retry. `run-in-progress` and `package-unknown` are results only, never reasons here.
 */
final class PreCheckRefusalTest extends TestCase
{
    /** reason string → retryable (plan §C table, verbatim) */
    private const TABLE = [
        'package-integrity' => false,
        'attestation-mismatch' => false,
        'attestation-unavailable' => true,
        'attestation-unreadable' => false,
        'conflicting-attestations' => false,
        'calendar-unavailable' => true,
        'no-organisation-today' => false,
        'reference-date-in-future' => true,
        'attestation-not-yet-in-effect' => true,
    ];

    public function test_every_reason_string_and_its_retryability_are_pinned(): void
    {
        $this->assertCount(9, PreCheckRefusal::cases(), 'a reason was added or removed: review the plan table first');
        $actual = [];
        foreach (PreCheckRefusal::cases() as $case) {
            $actual[$case->value] = $case->retryable();
        }
        $this->assertSame(self::TABLE, $actual);
    }

    public function test_results_that_are_never_recorded_are_not_reasons(): void
    {
        $this->assertNull(PreCheckRefusal::tryFrom('run-in-progress'));
        $this->assertNull(PreCheckRefusal::tryFrom('package-unknown'));
    }

    public function test_every_reason_fits_the_run_tables_reason_shape(): void
    {
        foreach (PreCheckRefusal::cases() as $case) {
            $this->assertMatchesRegularExpression('/^[a-z][a-z0-9-]{0,63}$/', $case->value, 'org_import_runs_reason (migration 500400)');
        }
    }
}
