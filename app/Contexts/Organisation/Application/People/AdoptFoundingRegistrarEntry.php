<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S-3 (D-433 Q-5; D-446 Q-S3-6): adopt the founding registrar's entry `founding:registrar` as a person record. */
final readonly class AdoptFoundingRegistrarEntry
{
    public function __construct(public TenantId $organisation)
    {
    }
}
