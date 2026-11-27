<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\Ports;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (§9.2 6c; D-433 Q-5): the organisation person reference R that Identity issues for a local entry
 * of the organisation (idempotent on (O, entry)). Returns R's value (32 hex). Answered by Identity's IssueReference.
 */
interface RegistrarReferences
{
    public function referenceFor(TenantId $organisation, string $entry): string;
}
