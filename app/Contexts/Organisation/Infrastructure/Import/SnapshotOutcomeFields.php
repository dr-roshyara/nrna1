<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

/** S-5 (plan Rev 2.1 §6.1): one row's validation outcome exactly as fingerprinted; `reason` is always present (null when none). */
final readonly class SnapshotOutcomeFields
{
    public function __construct(
        public string $row,
        public string $outcome,
        public ?string $reason,
    ) {
    }
}
