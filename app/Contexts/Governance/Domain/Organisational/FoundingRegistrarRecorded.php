<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** Governance S3-1b (D-148): the founding registrar was recorded from this evidence. */
final readonly class FoundingRegistrarRecorded
{
    public function __construct(
        public TenantId $organisation,
        public PositionId $office,
        public PersonRef $holder,
        public Day $from,
        public string $statutesRef,
        public string $namingDecisionRef,
    ) {
    }
}
