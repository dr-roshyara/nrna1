<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\Ports;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (I-TDD-02 §9.3, R8-02): provisioning's own step log of bootstrap operations. Each operation id is
 * recorded BEFORE Identity is called, so a retry reuses it; a later deliberate reissue starts a new one. It holds no
 * address, no code and no document (D-166): only the op id and whether its code was delivered.
 */
interface FoundingStepLog
{
    /** @return array{opId: string, delivered: bool}|null the organisation's latest bootstrap operation */
    public function currentBootstrapOperation(TenantId $organisation): ?array;

    /** Records and returns a new operation id. */
    public function startBootstrapOperation(TenantId $organisation): string;

    public function markDelivered(TenantId $organisation, string $opId): void;
}
