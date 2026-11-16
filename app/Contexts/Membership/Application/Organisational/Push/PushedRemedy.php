<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/** PBDIGIT-354 S2-6 (D-206 route 2; GC-17): the tribunal determination and the remedy Governance applied (RemedyApplied). */
final readonly class PushedRemedy
{
    public function __construct(public string $determinationRef, public string $remedyPartRef)
    {
        if (trim($determinationRef) === '' || trim($remedyPartRef) === '') {
            throw new \InvalidArgumentException('A remedy names its determination and remedy part.');
        }
    }
}
