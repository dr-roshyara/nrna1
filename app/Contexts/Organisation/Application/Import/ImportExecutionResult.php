<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Application\Import\Ports\LockRelease;
use App\Contexts\Organisation\Domain\Import\PreCheckRefusal;
use App\Contexts\Organisation\Domain\Import\RunState;

/**
 * S-5 Step 5, slice 5.4 (PBDIGIT-433; plan Rev 1.4.1 §C.5; D-489 S5G-3; D-504): what one `ExecuteAttestedImport` call
 * returns. Application only, not published. It replaces `PreCheckResult` as `handle()`'s return; `PreCheckResult` stays
 * internal to the handler.
 *
 * - `run-in-progress`, `package-unknown`, `refused(reason, run)`: the Step 4 outcomes, unchanged, with `PreCheckResult`'s
 *   accessors (`isRunInProgress`, `isPackageUnknown`, `isRefused`, `refusal`, `run`, `retryable`, `interrupted`).
 * - `executed(run, state, ended)`: the pass opened `run` (`running`) in the same lock and the executor ended it as
 *   `state`; `ended` is false when the end lost its compare-and-set (the run was no longer `running`). **No counts
 *   (D-504 G-1):** the counts per state and per waiting reason come from the report (slice 5.5) alone.
 * - `interrupted`: the stale `running` runs marked `interrupted` right after the lock (0 when not acquired).
 * - `release`: the verified lock release of THIS call (S5G-3): in the call result only, never persisted, never in the
 *   report, never affecting the run state. A value other than `Released` is information, not failure: `NotHeld` = the
 *   lock was lost after the last recorded write; `SessionEnded` = the release is unverified, and the session's end frees
 *   the lock. Null when the lock was not acquired.
 */
final readonly class ImportExecutionResult
{
    private const RUN_IN_PROGRESS = 'run-in-progress';
    private const PACKAGE_UNKNOWN = 'package-unknown';
    private const REFUSED = 'refused';
    private const EXECUTED = 'executed';

    private function __construct(
        public string $outcome,
        public ?PreCheckRefusal $refusal,
        public ?string $run,
        public ?RunState $state,
        public ?bool $ended,
        public int $interrupted,
        public ?LockRelease $release,
    ) {
    }

    public static function runInProgress(): self
    {
        return new self(self::RUN_IN_PROGRESS, null, null, null, null, 0, null);
    }

    /** A pre-check that did not pass: `package-unknown` or `refused(reason, run)`, as Step 4 decided it. */
    public static function fromPreCheck(PreCheckResult $pre): self
    {
        return match (true) {
            $pre->isPackageUnknown() => new self(self::PACKAGE_UNKNOWN, null, null, null, null, 0, null),
            $pre->isRefused() => new self(self::REFUSED, $pre->refusal, $pre->run, null, null, 0, null),
            default => throw new \LogicException("A pre-check outcome '{$pre->outcome}' is not a result of its own."),
        };
    }

    public static function executed(string $run, RunState $state, bool $ended): self
    {
        return new self(self::EXECUTED, null, $run, $state, $ended, 0, null);
    }

    /** What `underLock` adds after the body: the stale runs it marked and the verified release (S5G-3). */
    public function withLock(int $interrupted, LockRelease $release): self
    {
        return new self($this->outcome, $this->refusal, $this->run, $this->state, $this->ended, $interrupted, $release);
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

    public function isExecuted(): bool
    {
        return $this->outcome === self::EXECUTED;
    }

    /** Whether a NEW attempt may succeed later (no automatic retry exists). Derived, never stored; as `PreCheckResult`. */
    public function retryable(): bool
    {
        return match ($this->outcome) {
            self::RUN_IN_PROGRESS => true,
            self::REFUSED => $this->refusal?->retryable() ?? false,
            default => false,
        };
    }
}
