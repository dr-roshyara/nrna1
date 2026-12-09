<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Audience\Ports;

use App\Contexts\Organisation\Domain\People\IssuedPersonRef;

/**
 * PBDIGIT-445 K-4a.1 (D-539): Membership's statement about one person reference at τ, in Organisation's own types.
 * A reference with no membership (or none known at τ) has three empty lists. The lists are kept apart: coverage,
 * in force and suspended are different statements (M-TDD-01 :205: lapse and suspension lie inside coverage).
 */
final readonly class MembershipCoverageItem
{
    /**
     * @param list<CoverageSpan> $coverage
     * @param list<CoverageSpan> $inForce
     * @param list<CoverageSpan> $suspended
     */
    public function __construct(
        public IssuedPersonRef $personRef,
        public array $coverage,
        public array $inForce,
        public array $suspended,
    ) {
    }
}
