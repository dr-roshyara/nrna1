<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Ports;

use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** PBDIGIT-354 S2-6 (D-258): whose record holds a fact: an annulment by Membership fact reference names only the fact. */
interface MemberOfFactPort
{
    public function memberOf(TenantId $tenant, FactId $fact): ?MemberId;
}
