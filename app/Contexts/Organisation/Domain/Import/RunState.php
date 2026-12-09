<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/**
 * S-5 Step 3.3 (PBDIGIT-433; D-460; plan Rev 2.1 §6.2 "Run states"): the state of one import run of a package.
 *
 * A run is OPENED as `running` (the lock is taken and the pre-checks pass) or as `refused` (a pre-check failed; nothing
 * executed). Only a `running` run moves, and only to `completed`, `completed-with-waiting`, `failed` or `interrupted`
 * (marked by a later run that took the lock while this one was still `running`). Every other state is final. The
 * persisted state is history, not the guard: the guard is the session lock.
 */
enum RunState: string
{
    case Refused = 'refused';
    case Running = 'running';
    case Completed = 'completed';
    case CompletedWithWaiting = 'completed-with-waiting';
    case Failed = 'failed';
    case Interrupted = 'interrupted';

    public function opensRun(): bool
    {
        return $this === self::Running || $this === self::Refused;
    }

    public function canEndAs(self $to): bool
    {
        return $this === self::Running
            && ($to === self::Completed || $to === self::CompletedWithWaiting || $to === self::Failed || $to === self::Interrupted);
    }

    /** `refused` names its pre-check, `failed` its cause; no other state carries a reason. */
    public function requiresReason(): bool
    {
        return $this === self::Refused || $this === self::Failed;
    }
}
