<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 3.3 (PBDIGIT-433; D-460; plan Rev 2.1 §6.2): the run history of a package — history, not the guard. Writes
 * are made only inside ImportLock::protect (ImportRunLifecycle). Transitions are compare-and-set from `running`.
 */
interface ImportRunStore
{
    /** Marks every `running` run of the package `interrupted` (its process is gone: the caller holds the lock). */
    public function interruptStale(TenantId $organisation, string $package): int;

    /** Opens a run as `running` or `refused`; returns its id. */
    public function open(TenantId $organisation, string $package, RunState $state, ?string $reason): string;

    /**
     * Compare-and-set: true only if the run belongs to THIS package and was still `running`, and now is $to. A run of
     * another package is never touched (S5S3-1, D-461): the caller holds the lock of $package only.
     */
    public function end(TenantId $organisation, string $package, string $run, RunState $to, ?string $reason): bool;

    /** @return list<ImportRunRecord> in the order the runs were opened */
    public function runs(TenantId $organisation, string $package): array;
}
