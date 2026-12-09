<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/**
 * PBDIGIT-445 K-4a.2 (D-542): one interval of a member's standing, exactly as Membership states it: half-open
 * `[from, to)`, civil dates 'YYYY-MM-DD'; `to = null` is open-ended. Published; raw (plan §5, Q-8).
 */
final readonly class ScopeInterval
{
    public function __construct(
        public string $from,
        public ?string $to,
    ) {
    }
}
