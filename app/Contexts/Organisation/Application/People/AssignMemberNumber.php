<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S-3 (D-446 Q-S3-10): assign a member number, once, to a record that has none. */
final readonly class AssignMemberNumber
{
    public function __construct(public TenantId $organisation, public string $entry, public string $memberNumber)
    {
    }
}
