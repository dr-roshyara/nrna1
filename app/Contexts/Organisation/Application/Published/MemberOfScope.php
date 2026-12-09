<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/**
 * PBDIGIT-445 K-4a.2 (D-542): one member of the scope at τ — the person reference R (32 lower-case hex, as Identity
 * issued it) and Membership's three statements, raw and kept apart. K-4 decides no right: a consumer applies its own
 * participation rule (K-7) to these intervals (plan §5, Q-8). No contact, name or number (D-101, T-4).
 */
final readonly class MemberOfScope
{
    /**
     * @param list<ScopeInterval> $coverage  contains the answer's local date (that is what makes R a member)
     * @param list<ScopeInterval> $inForce
     * @param list<ScopeInterval> $suspended
     */
    public function __construct(
        public string $personRef,
        public array $coverage,
        public array $inForce,
        public array $suspended,
    ) {
    }
}
