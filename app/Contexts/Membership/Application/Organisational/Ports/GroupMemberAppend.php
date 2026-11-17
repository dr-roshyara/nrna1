<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Ports;

use App\Contexts\Membership\Application\Organisational\IdempotencyKey;
use App\Contexts\Membership\Domain\Organisational\Decision;
use App\Contexts\Membership\Domain\Organisational\MemberId;

/** PBDIGIT-354 S2-6c: one member's accepted decision inside an all-or-nothing group append. */
final readonly class GroupMemberAppend
{
    public function __construct(public MemberId $memberId, public Decision $decision, public IdempotencyKey $key, public string $fingerprint)
    {
        if (!$decision->isAccepted()) {
            throw new \InvalidArgumentException('Only accepted decisions are appended.');
        }
    }
}
