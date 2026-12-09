<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Audience\Ports;

/**
 * PBDIGIT-445 K-4a.1 (D-539): one interval exactly as Membership states it: half-open `[from, to)`, civil dates
 * 'YYYY-MM-DD'; `to = null` is open-ended. Raw: Organisation neither merges, clips nor interprets it (plan §5, Q-8).
 */
final readonly class CoverageSpan
{
    public function __construct(
        public string $from,
        public ?string $to,
    ) {
    }
}
