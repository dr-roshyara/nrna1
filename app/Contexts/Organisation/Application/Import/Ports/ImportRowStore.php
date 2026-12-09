<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Organisation\Domain\Import\RowResult;
use App\Contexts\Organisation\Domain\Import\RowWaitingReason;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 5, slice 5.1 (PBDIGIT-433; plan Rev 1.4.1 §D; D-491): a package's write-ahead intents and row results in the
 * organisation's OWN database (migration 500600).
 *
 * **Every write is made only inside `ImportLock::protect`** (one proven transaction on the lock-holding backend); the
 * store opens no transaction of its own. S-3, Identity and S-4 are never called inside it. Reads need no lock.
 * - At most ONE kept intent per (organisation, package, row); `freeze` is first-writer-wins.
 * - An intent is released only by `releaseWithResult` (an S-4 refusal): release and result are written together or not at
 *   all. A released intent never returns.
 * - Results are append-only; a row's latest result is its highest `seq`.
 */
interface ImportRowStore
{
    /** The row's kept (unreleased) intent, or null. */
    public function keptIntent(TenantId $organisation, string $package, string $row): ?StoredRowIntent;

    /** Freezes $intent unless the row already has a kept intent; returns the kept intent, whoever wrote it (first writer wins). */
    public function freeze(TenantId $organisation, string $package, string $row, string $run, RowIntent $intent): StoredRowIntent;

    /**
     * Compare-and-set: releases the row's kept intent $intentId and appends its result in the SAME transaction. False, and
     * nothing written, when that intent is no longer kept. Refused outside a transaction (it must run inside `protect`).
     */
    public function releaseWithResult(TenantId $organisation, string $package, string $row, string $run, string $intentId,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry): bool;

    /** Appends a result (seq = the row's highest + 1) and returns its seq. $intentId is the intent it cites, or null. */
    public function appendResult(TenantId $organisation, string $package, string $row, string $run,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry, ?string $intentId): int;

    /** @return list<RowResultRecord> each row's latest result with its cited intent, in row-id order */
    public function latestResults(TenantId $organisation, string $package): array;

    /** @return list<StoredRowIntent> the package's kept intents, in row-id order */
    public function keptIntents(TenantId $organisation, string $package): array;
}
