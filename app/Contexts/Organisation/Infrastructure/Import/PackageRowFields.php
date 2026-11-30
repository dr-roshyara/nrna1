<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

/**
 * S-5 (plan Rev 2.1 §5.0): the six fields of one register row EXACTLY as fingerprinted — the closed schema. Values are
 * the submitted strings (or null), unvalidated here: validation is the snapshot's job; the fingerprint covers what was
 * submitted. Only `row` is never null (it identifies the row within the package).
 */
final readonly class PackageRowFields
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
