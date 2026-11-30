<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/**
 * S-5 (PBDIGIT-433; plan Rev 2.1 §5.0): one register row exactly as submitted — the closed six-field schema. Values are
 * raw strings or null; their meaning is judged by RegisterValidation (§5.1), never here. The row id is checked by the
 * package (§5.0).
 */
final readonly class PackageRow
{
    public function __construct(
        public string $row,
        public ?string $memberNumber,
        public ?string $name,
        public ?string $startDate,
        public ?string $termEnd,
        public ?string $contactEmail,
    ) {
    }
}
