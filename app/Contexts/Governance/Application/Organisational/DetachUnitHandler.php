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
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1b-2 (D-297): detaches an organ from a unit on the given basis. For a joint committee this is how a formal
 * resolution (or the recorded constitutional effect) keeps it for its remaining units (D-296). Detaching the last unit
 * ends the organ, and D-145 ends its offices in the same commit.
 */
final readonly class DetachUnitHandler
{
    private RecordingPipeline $pipeline;
    private BasisResolver $bases;
    private OrganEndEffect $organEnd;

    public function __construct(private OrganRepository $organs, PositionRepository $positions, ResolutionRepository $resolutions, GovernanceUnitOfWork $unitOfWork, RecordingAuthorityPort $authority)
    {
        $this->pipeline = new RecordingPipeline($unitOfWork, $authority);
        $this->bases = new BasisResolver($resolutions);
        $this->organEnd = new OrganEndEffect($positions);
    }

    public function handle(DetachUnit $c): GovernanceOutcome
    {
        $organisation = TenantId::fromString($c->tenantId);

        return $this->pipeline->run($organisation, IdempotencyKey::fromString($c->idempotencyKey), $c->fingerprint(),
            Recording::request($organisation, $c->recorder, $c->recordingAuthority, $c->recordedOn, RecordingAct::DetachUnit, $c->idempotencyKey),
            function () use ($organisation, $c): Changes|ApplicationRefusal {
                $organ = $this->organs->findOrgan($organisation, OrganId::fromString($c->organId));
                if ($organ === null) {
                    return ApplicationRefusal::UnknownOrgan;
                }
                $joint = JointCommitteeBasis::refusal($organ, Day::of($c->on), $c->basis);
                if ($joint !== null) {
                    return $joint;
                }
                $basis = $this->bases->resolve($organisation, $c->basis);
                if (!$basis instanceof Basis) {
                    return $basis;
                }
                $organ->detach(UnitRef::of($c->tenantId, $c->unitId), Day::of($c->on), $basis);

                return $this->organEnd->changes($organisation, $organ);
            });
    }
}
