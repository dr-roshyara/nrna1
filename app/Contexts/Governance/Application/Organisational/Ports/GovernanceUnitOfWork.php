<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1b (D-297): the one write path. `commit` stores the changes, their events, the idempotency key with its fingerprint
 * and the recording-authority evidence **atomically** (all or nothing), for ONE organisation. Adapter: S3-1c.
 */
interface GovernanceUnitOfWork
{
    /** @return ?string the fingerprint stored with this key, or null if the key is unknown */
    public function recall(TenantId $organisation, IdempotencyKey $key): ?string;

    public function commit(TenantId $organisation, IdempotencyKey $key, string $fingerprint, Changes $changes, ?string $recordingEvidence): void;

    /**
     * S3-1c Amendment 1 (F-01, A2; Principal-approved): run `$work` as ONE decision transaction for the organisation.
     * The organisation's DecisionLog head is locked BEFORE `$work` starts and held until it ends, so every read
     * `$work` makes sees the latest committed Governance state and no other Governance command of the organisation
     * can decide or commit meanwhile. A `commit()` called inside `$work` joins that transaction.
     *
     * Semantics: if `$work` returns after a successful `commit()`, the transaction commits; if it returns without one
     * (a refusal), or throws, everything is rolled back and nothing is recorded. Returns `$work`'s result; rethrows
     * what it throws. Never nested, and never inside a caller's open transaction (F-R2). No call to another context that
     * does I/O may happen inside `$work` while the lock is held; only in-process published facts are read (the interim
     * UnitsAsAt uses Platform's routed identity and Organisation's derived root unit, no registry read: D-339).
     *
     * @template T
     * @param \Closure(): T $work
     * @return T
     */
    public function decide(TenantId $organisation, \Closure $work): mixed;
}
