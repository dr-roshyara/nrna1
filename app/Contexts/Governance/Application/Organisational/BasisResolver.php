<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\BasisKind;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * Turns a `BasisInput` into a domain `Basis`. A cited Resolution part must be **recorded in this organisation**
 * (unknown resolution: refused; unknown part: `PartNotFound`) and its competence must be **worked out or asserted**
 * (D-300; otherwise `CompetenceNotEstablished`). Whether that competence covers this particular act (action-type
 * matching, the deciding organ's authority) is not decided here: it is AuthorityCheck's question (S3-1d).
 */
final readonly class BasisResolver
{
    public function __construct(private ResolutionRepository $resolutions)
    {
    }

    public function resolve(TenantId $organisation, BasisInput $input): Basis|ApplicationRefusal
    {
        if ($input->kind === BasisKind::RegistrarRecord) {
            return Basis::registrarRecord((string) $input->evidenceRef);
        }
        $resolution = $this->resolutions->findResolution($organisation, ResolutionId::fromString((string) $input->resolutionId));
        if ($resolution === null) {
            return ApplicationRefusal::UnknownResolution;
        }

        $part = $resolution->part(PartId::fromString((string) $input->partId));
        // D-300 (F-1 A): only a worked-out or asserted competence can be a basis; a gap or a contradiction never is.
        if (!$part->evaluation->isAuthorising()) {
            return ApplicationRefusal::CompetenceNotEstablished;
        }

        return Basis::resolutionPart($resolution->id(), $part->id);
    }
}
