<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

use App\Contexts\Membership\Domain\Organisational\TimePoint;

/** PBDIGIT-354 S2-6c (contract §4): one member's renewal inside a renewal part. `until` ∞ = open-ended. */
final readonly class PushedRenewalItem
{
    public function __construct(public string $personRef, public string $periodRef, public TimePoint $until)
    {
        if (trim($personRef) === '' || trim($periodRef) === '') {
            throw new \InvalidArgumentException('A renewal item names the person and the period.');
        }
    }
}
