<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork;
use App\Contexts\Governance\Application\Organisational\Ports\OrganRepository;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAct;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAuthorityPort;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Domain\Organisational\CompetenceKind;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\Part;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1b-3 (D-297; GTS §3, §6.3): records a Resolution and announces it (`ResolutionRecorded`). The organ decides; the
 * registrar records (D-148). An asserted citation's rules document must be on file (GTS §3). Whether an evaluation
 * suffices for a later act is AuthorityCheck's question (S3-1d); `PartApplied` / `PartInapplicable` are not in S3-1b.
 */
final readonly class RecordResolutionHandler
{
    private RecordingPipeline $pipeline;

    public function __construct(private OrganRepository $organs, private ResolutionRepository $resolutions, private FiledDocuments $documents, GovernanceUnitOfWork $unitOfWork, RecordingAuthorityPort $authority)
    {
        $this->pipeline = new RecordingPipeline($unitOfWork, $authority);
    }

    public function handle(RecordResolution $c): GovernanceOutcome
    {
        $organisation = TenantId::fromString($c->tenantId);

        return $this->pipeline->run($organisation, IdempotencyKey::fromString($c->idempotencyKey), $c->fingerprint(),
            Recording::request($organisation, $c->recorder, $c->recordingAuthority, $c->recordedOn, RecordingAct::RecordResolution, $c->idempotencyKey),
            function () use ($organisation, $c): Changes|ApplicationRefusal|GovernanceOutcome {
                $id = ResolutionId::fromString($c->resolutionId);
                if ($this->resolutions->findResolution($organisation, $id) !== null) {
                    return ApplicationRefusal::IdAlreadyUsed;
                }
                $organ = $this->organs->findOrgan($organisation, OrganId::fromString($c->organId));
                if ($organ === null) {
                    return ApplicationRefusal::UnknownOrgan;
                }
                $sitting = SittingRef::of($c->sittingRef, Day::of($c->sittingDate), $c->sittingEvidenceRef);
                $recorder = PersonRef::fromString($c->recorder);
                $authority = PositionId::fromString($c->recordingAuthority);
                $parts = [];
                foreach ($c->parts as $input) {
                    if ($input->evaluation->kind === CompetenceKind::Asserted && !$this->documents->isFiled($organisation, $input->evaluation->version)) {
                        return GovernanceOutcome::refused(ApplicationRefusal::DocumentNotFiled, $input->evaluation->version);
                    }
                    $type = PartType::tryFrom($input->type) ?? throw new \InvalidArgumentException('Unknown part type: ' . $input->type);
                    $parts[] = Part::of(PartId::fromString($input->partId), $type, $input->content, Day::of($input->effectiveOn),
                        $input->evaluation->toDomain($organisation, $sitting, $recorder, $authority));
                }
                $resolution = Resolution::record($id, $organisation, $organ->id(), $sitting, Day::of($c->decisionDate), $c->procedureEvidence,
                    $recorder, $authority, $parts, $organ);

                return new Changes(resolutions: [$resolution], events: [$resolution->recordedEvent()]);
            });
    }
}
