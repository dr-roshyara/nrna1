<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Ports;

use App\Contexts\Membership\Application\Organisational\Push\PushReceipt;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-354 S2-6c (D-177 C-3, H-2, M-8; contract §8): ONE transaction, all or nothing, in the H-2 order:
 * the organisation's ledger-clock row → the group marker (when given), before any append → per member: version
 * compare-and-set, record-time checks, append, outbox → the part's receipt. Anything refused rolls everything back.
 */
interface GroupAppendPort
{
    /** @param list<GroupMemberAppend> $appends in item order */
    public function appendAll(TenantId $tenant, ?GroupMarker $marker, array $appends, PushReceipt $receipt): GroupAppendResult;
}
