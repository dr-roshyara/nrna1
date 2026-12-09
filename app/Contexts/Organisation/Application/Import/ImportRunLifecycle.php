<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportLease;
use App\Contexts\Organisation\Application\Import\Ports\ImportLock;
use App\Contexts\Organisation\Application\Import\Ports\ImportRunStore;
use App\Contexts\Organisation\Application\Import\Ports\LockRelease;
use App\Contexts\Organisation\Application\Import\Ports\RunInputs;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 3.3 (PBDIGIT-433; D-460; plan Rev 2.1 §6.2): the minimum run lifecycle — the guard and the run history.
 *
 * - `underLock`: take the (O, P) session lock; without it → `refused (run-in-progress)`, NOTHING written (D-460 (b)), the
 *   body never runs. With it: first mark stale `running` runs `interrupted` (§6.2 "immediately after the lock is taken,
 *   before the checks"), then run the body, then ALWAYS release — after a normal and after a throwing body. The verified
 *   release outcome is REPORTED on the normal path only; when the body throws, its exception propagates and the release
 *   outcome is not returned (S5S3-6, S5S3F-3).
 * - `open` / `end`: every run write goes through ImportLock::protect, i.e. is executed only by the backend that owns the
 *   lock. `end` is compare-and-set from `running`; a lost CAS is reported, never assumed.
 *
 * The pre-checks (Step 4) and the rows (Step 5) are not here: Step 4's handler will open the run as `running` or
 * `refused` after its pre-checks.
 */
final readonly class ImportRunLifecycle
{
    public function __construct(
        private ImportLock $lock,
        private ImportRunStore $runs,
    ) {
    }

    /**
     * @template T
     * @param \Closure(ImportLease): T $body
     */
    public function underLock(TenantId $organisation, string $package, \Closure $body): LockedRun
    {
        $lease = $this->lock->acquire($organisation, $package);
        if ($lease === null) {
            return LockedRun::refused('run-in-progress');
        }
        $release = LockRelease::NotHeld;
        try {
            $interrupted = $this->lock->protect($lease, fn (): int => $this->runs->interruptStale($organisation, $package));
            $value = $body($lease);
        } finally {
            $release = $this->lock->release($lease);
        }

        return LockedRun::ran($value, $interrupted, $release);
    }

    /** Slice 4.3 (D-479): every opened run names its importer and cited part; `RunInputs` has already validated them. */
    public function open(ImportLease $lease, RunState $state, ?string $reason, RunInputs $inputs): string
    {
        if (!$state->opensRun()) {
            throw new \InvalidArgumentException("A run opens only as running or refused, not {$state->value}.");
        }
        self::assertReason($state, $reason);

        return $this->lock->protect($lease, fn (): string => $this->runs->open($lease->organisation, $lease->package, $state, $reason, $inputs));
    }

    public function end(ImportLease $lease, string $run, RunState $to, ?string $reason): bool
    {
        if (!RunState::Running->canEndAs($to)) {
            throw new \InvalidArgumentException("A running run ends only as completed, completed-with-waiting, failed or interrupted, not {$to->value}.");
        }
        self::assertReason($to, $reason);

        // S5S3-1 (D-461): scoped to the lease's package — the lock of one package never ends another package's run
        return $this->lock->protect($lease, fn (): bool => $this->runs->end($lease->organisation, $lease->package, $run, $to, $reason));
    }

    private static function assertReason(RunState $state, ?string $reason): void
    {
        if ($state->requiresReason() !== ($reason !== null)) {
            throw new \InvalidArgumentException($state->requiresReason()
                ? "A {$state->value} run names its reason."
                : "A {$state->value} run carries no reason.");
        }
    }
}
