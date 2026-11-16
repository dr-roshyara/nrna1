<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Ports;

use App\Contexts\Membership\Application\Organisational\Push\PushReceipt;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-354 S2-6 (D-248): the parts' outcomes, in the organisation's own database. Append-only.
 * - record(): a FINAL outcome is recorded at most once per part (the first stands; a second is ignored);
 *   non-final rows (target-not-yet-applied, conflicting-duplicate) may repeat.
 * - outcomeOf(): the part's final outcome, or null.
 */
interface PushReceiptStorePort
{
    public function record(TenantId $tenant, PushReceipt $receipt): void;

    public function outcomeOf(TenantId $tenant, string $partId): ?PushReceipt;
}
