<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S-3 (D-446 Q-S3-7a): set or replace a record's contact e-mail. */
final readonly class SetContactEmail
{
    public function __construct(public TenantId $organisation, public string $entry, public string $contactEmail)
    {
    }
}
