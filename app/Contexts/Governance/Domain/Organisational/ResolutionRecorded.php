<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** Governance S3-1b-3 (D-157 GTS §6.3): a Resolution was recorded, by whom, for which organ, date, sitting and parts. */
final readonly class ResolutionRecorded
{
    /** @param list<PartId> $parts */
    public function __construct(
        public ResolutionId $resolution,
        public TenantId $organisation,
        public OrganId $decider,
        public Day $decisionDate,
        public SittingRef $sitting,
        public array $parts,
        public PersonRef $recorder,
        public PositionId $recordingAuthority,
    ) {
    }
}
