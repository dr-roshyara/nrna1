<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Ports;

use App\Contexts\Membership\Application\Organisational\Push\HeldPart;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-354 S2-6b (D-246): future Governance parts held OUTSIDE the ledger, in the organisation's own database.
 * - Insert-only, one per (organisation, part): hold() of a part already held keeps the first (redelivery).
 * - Whether a held part is still waiting is NOT stored here: it waits while the part has no final outcome
 *   (PushReceiptStorePort). The one-final-outcome-per-part rule is the compare-and-swap between a cancelling
 *   annulment (D-259, D-272) and the executor (S2-6b-2): exactly one final outcome can be recorded.
 */
interface HeldPartStorePort
{
    public function hold(TenantId $tenant, HeldPart $held): void;

    public function find(TenantId $tenant, string $partId): ?HeldPart;
}
