<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork;
use App\Contexts\Governance\Application\Organisational\Ports\OrganRepository;
use App\Contexts\Governance\Application\Organisational\Ports\PositionRepository;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAct;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAuthorityPort;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S3-1b-2 (D-297): creates an office (ordinary, newsletter editor or forum moderator) of a live organ. */
final readonly class CreatePositionHandler
{
    private RecordingPipeline $pipeline;
    private BasisResolver $bases;

    public function __construct(private OrganRepository $organs, private PositionRepository $positions, ResolutionRepository $resolutions, GovernanceUnitOfWork $unitOfWork, RecordingAuthorityPort $authority)
    {
        $this->pipeline = new RecordingPipeline($unitOfWork, $authority);
        $this->bases = new BasisResolver($resolutions);
    }

    public function handle(CreatePosition $c): GovernanceOutcome
    {
        $organisation = TenantId::fromString($c->tenantId);

        return $this->pipeline->run($organisation, IdempotencyKey::fromString($c->idempotencyKey), $c->fingerprint(),
            Recording::request($organisation, $c->recorder, $c->recordingAuthority, $c->recordedOn, RecordingAct::CreatePosition, $c->idempotencyKey),
            function () use ($organisation, $c): Changes|ApplicationRefusal {
                $organ = $this->organs->findOrgan($organisation, OrganId::fromString($c->organId));
                if ($organ === null) {
                    return ApplicationRefusal::UnknownOrgan;
                }
                $id = PositionId::fromString($c->positionId);
                if ($this->positions->findPosition($organisation, $id) !== null) {
                    return ApplicationRefusal::IdAlreadyUsed;
                }
                $basis = $this->bases->resolve($organisation, $c->basis);
                if (!$basis instanceof Basis) {
                    return $basis;
                }
                $position = Position::create($id, $c->kind->toDomain($organisation), $c->exclusive, Day::of($c->from), $basis, $organ);

                return new Changes(positions: [$position], events: $position->releaseEvents());
            });
    }
}
