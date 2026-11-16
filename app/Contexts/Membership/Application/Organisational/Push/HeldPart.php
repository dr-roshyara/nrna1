<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/**
 * PBDIGIT-354 S2-6b (D-246, D-270): a future Governance exclusion waiting for its effective date, with the membership
 * record it concerns (resolved when it was held; the subject must be a member to be held).
 */
final readonly class HeldPart
{
    public function __construct(public PushedPart $part, public string $memberId)
    {
        if ($part->kind !== PushedPartKind::Exclusion || !$part->isFuture()) {
            throw new \InvalidArgumentException('Only a future exclusion is held (D-246, D-270, D-271).');
        }
        if (trim($memberId) === '') {
            throw new \InvalidArgumentException('A held part names its membership record.');
        }
    }
}
