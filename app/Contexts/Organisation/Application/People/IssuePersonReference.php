<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S-3 (D-446): retry Identity's reference for a record that is waiting for one (resumable, idempotent). */
final readonly class IssuePersonReference
{
    public function __construct(public TenantId $organisation, public string $entry)
    {
    }
}
