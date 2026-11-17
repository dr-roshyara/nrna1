<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/** PBDIGIT-354 S2-6c: one fact of one membership record. Fact ids are unique per record only (Q-18), so both are named. */
final readonly class FactRef
{
    public function __construct(public string $memberId, public string $factId)
    {
        if (trim($memberId) === '' || trim($factId) === '') {
            throw new \InvalidArgumentException('A fact reference names the record and the fact.');
        }
    }
}
