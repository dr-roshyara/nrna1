<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\FiledDocuments;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1b (D-297; D-148; GTS §5): records the founding registrar once per organisation. **The platform only checks that
 * both documents are filed**; it creates no authority, and this claim is not checked with the registrar's recording
 * act kind (GTS §5; D-178, D-195). Later changes of registrar are the organisation's own decisions.
 */
final readonly class BootstrapFoundingRegistrarHandler
{
    private RecordingPipeline $pipeline;

    public function __construct(private FoundingRegistrarRepository $registrars, private FiledDocuments $documents, GovernanceUnitOfWork $unitOfWork)
    {
        $this->pipeline = new RecordingPipeline($unitOfWork);
    }

    public function handle(BootstrapFoundingRegistrar $command): GovernanceOutcome
    {
        $organisation = TenantId::fromString($command->tenantId);

        return $this->pipeline->run($organisation, IdempotencyKey::fromString($command->idempotencyKey), $command->fingerprint(), null,
            function () use ($organisation, $command): Changes|ApplicationRefusal|GovernanceOutcome {
                if ($this->registrars->findFoundingRegistrar($organisation) !== null) {
                    return ApplicationRefusal::FoundingRegistrarAlreadyRecorded;
                }
                foreach ([$command->statutesRef, $command->namingDecisionRef] as $document) {
                    if (!$this->documents->isFiled($organisation, $document)) {
                        return GovernanceOutcome::refused(ApplicationRefusal::DocumentNotFiled, $document);
                    }
                }
                $registrar = FoundingRegistrar::recordFromEvidence($organisation, PositionId::fromString($command->office),
                    PersonRef::fromString($command->person), Day::of($command->from), $command->statutesRef, $command->namingDecisionRef);

                return new Changes(foundingRegistrar: $registrar, events: [$registrar->recordedEvent()]);
            });
    }
}
