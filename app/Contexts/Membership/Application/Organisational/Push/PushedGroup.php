<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/**
 * PBDIGIT-354 S2-6c (contract §3, D-177 C-3, M-8): an indivisible group. It travels as ONE part with all its items;
 * its key for idempotency is (resolutionId, groupId).
 */
final readonly class PushedGroup
{
    public function __construct(public string $groupId, public int $size)
    {
        if (trim($groupId) === '' || $size < 1) {
            throw new \InvalidArgumentException('A group names its id and a positive size.');
        }
    }
}
