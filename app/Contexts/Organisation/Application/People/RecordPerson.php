<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-3 (D-446): record a person in Organisation's own records. `recordingKey` is the caller's idempotency key (S3P-5);
 * the import origin is both-or-neither. Called only by Organisation's own application services (S-5) — Q-S3-9.
 */
final readonly class RecordPerson
{
    public function __construct(
        public TenantId $organisation,
        public string $recordingKey,
        public ?string $name,
        public ?string $memberNumber,
        public ?string $contactEmail,
        public ?string $importPackage,
        public ?string $importRow,
    ) {
    }
}
