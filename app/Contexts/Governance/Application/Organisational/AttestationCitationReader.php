<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Domain\Organisational\GovernanceRuleViolation;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\RegisterAttestation;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-2a-2 (internal; not published; plan rev 6 §4): the one reading step C-1 and C-2 share (PAF-7).
 * Close, then read the knowledge boundary (D-357, D-366: as known now). Only when it is closed, read the ONE cited
 * resolution of THIS organisation and its ONE cited part (D-403: no search, no selection).
 */
final readonly class AttestationCitationReader
{
    public function __construct(private KnowledgeBoundaryQuery $knowledge, private ResolutionRepository $resolutions)
    {
    }

    public function read(TenantId $organisation, ResolutionId $resolutionId, PartId $partId): AttestationCitationReading
    {
        $boundary = $this->knowledge->asKnownNow($organisation);
        if (!$boundary->isClosed()) {
            return AttestationCitationReading::unknown($boundary);
        }
        $resolution = $this->resolutions->findResolution($organisation, $resolutionId);
        if ($resolution === null) {
            return AttestationCitationReading::notFound($boundary);
        }
        try {
            $part = $resolution->part($partId);
        } catch (GovernanceRuleViolation) {
            return AttestationCitationReading::notFound($boundary);
        }
        if ($part->type !== PartType::AttestRegisterPackage) {
            return AttestationCitationReading::notFound($boundary);   // another type is indistinguishable from none
        }
        $attestation = RegisterAttestation::fromPart($part);
        if ($attestation === null) {
            return AttestationCitationReading::unreadable($boundary);
        }

        return AttestationCitationReading::found($boundary, $resolution, $part, $attestation);
    }
}
