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
}
