<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\AttestedPart;
use App\Contexts\Organisation\Domain\Import\PreCheckRefusal;

/**
 * S-5 Step 4, slice 4.4 (PBDIGIT-433; plan Rev 2.3 §C, §F; D-482): the outcome of one Step 4 attempt. An INTERIM,
 * non-published result: Step 5 will continue inside the same lock body from a pass (plan §C "Handover to Step 5").
 *
 * - `run-in-progress`: the lock was held elsewhere; nothing read, nothing recorded. A new attempt may succeed later.
 * - `package-unknown`: a well-formed id that was never submitted; nothing recorded (G5).
 * - `refused(reason, run)`: a pre-check refused; the refused run is recorded with its inputs. Only the REASON is
 *   stored; retryability is derived from it (`PreCheckRefusal::retryable()`).
 * - `pre-checks-passed(attested, today)`: every pre-check passed; **no run is opened** (G3). `attested` is the exact
 *   part the C-1 read returned (R42-5); `today` serves the date checks only (Step 5 captures its own, Q-S5-6 (d)).
 * `interrupted` counts the stale `running` runs marked `interrupted` right after the lock (0 when not acquired).
 */
final readonly class PreCheckResult
{
    private const RUN_IN_PROGRESS = 'run-in-progress';
    private const PACKAGE_UNKNOWN = 'package-unknown';
    private const REFUSED = 'refused';
    private const PASSED = 'pre-checks-passed';

    private function __construct(
        public string $outcome,
        public ?PreCheckRefusal $refusal,
        public ?string $run,
        public ?AttestedPart $attested,
        public ?CalendarDate $today,
        public int $interrupted,
    ) {
    }

    public static function runInProgress(): self
    {
        return new self(self::RUN_IN_PROGRESS, null, null, null, null, 0);
    }

    public static function packageUnknown(): self
    {
        return new self(self::PACKAGE_UNKNOWN, null, null, null, null, 0);
    }

    public static function refused(PreCheckRefusal $reason, string $run): self
    {
        return new self(self::REFUSED, $reason, $run, null, null, 0);
    }

    public static function passed(AttestedPart $attested, CalendarDate $today): self
    {
        return new self(self::PASSED, null, null, $attested, $today, 0);
    }

    public function withInterrupted(int $interrupted): self
    {
        return new self($this->outcome, $this->refusal, $this->run, $this->attested, $this->today, $interrupted);
    }

    public function isRunInProgress(): bool
    {
        return $this->outcome === self::RUN_IN_PROGRESS;
    }

    public function isPackageUnknown(): bool
    {
        return $this->outcome === self::PACKAGE_UNKNOWN;
    }

    public function isRefused(): bool
    {
        return $this->outcome === self::REFUSED;
    }

    public function isPassed(): bool
    {
        return $this->outcome === self::PASSED;
    }

    /** Whether a NEW attempt may succeed later (no automatic retry exists). Derived, never stored. */
    public function retryable(): bool
    {
        return match ($this->outcome) {
            self::RUN_IN_PROGRESS => true,
            self::REFUSED => $this->refusal?->retryable() ?? false,
            default => false,
        };
    }
}
