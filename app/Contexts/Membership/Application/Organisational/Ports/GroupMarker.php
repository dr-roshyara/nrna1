<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Ports;

/** PBDIGIT-354 S2-6c (D-177 M-8): the database-unique key of an indivisible group, (resolutionId, groupId), and the part that applies it. */
final readonly class GroupMarker
{
    public function __construct(public string $resolutionId, public string $groupId, public string $partId)
    {
        if (trim($resolutionId) === '' || trim($groupId) === '' || trim($partId) === '') {
            throw new \InvalidArgumentException('A group marker names the resolution, the group and the part.');
        }
    }
}
