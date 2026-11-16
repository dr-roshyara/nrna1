<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Ports;

use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-354 S2-6 (D-258): whose record holds a fact, for an annulment by Membership fact reference.
 * Fact ids are unique PER MEMBER only (the ledger's unique index), so EVERY holder is returned. The use case applies
 * nothing unless there is exactly one (Q-18: how the published fact reference names one fact, open).
 */
interface MemberOfFactPort
{
    /** @return list<MemberId> */
    public function membersOf(TenantId $tenant, FactId $fact): array;
}
