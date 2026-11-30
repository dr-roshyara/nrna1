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

    /** Compare-and-set: true only if the run was still `running` and now is $to. */
    public function end(TenantId $organisation, string $run, RunState $to, ?string $reason): bool;

    /** @return list<ImportRunRecord> in the order the runs were opened */
    public function runs(TenantId $organisation, string $package): array;
}
