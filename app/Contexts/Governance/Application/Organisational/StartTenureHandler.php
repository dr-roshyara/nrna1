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
use App\Contexts\Governance\Domain\Organisational\GovernanceRuleViolation;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\TenureId;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1b-2 (D-297): starts a term in an office. **The office's organ must be active on the start day** (review gap 3):
 * the two aggregates are checked together here, because the Position alone does not see its organ's end.
 */
final readonly class StartTenureHandler
{
    private RecordingPipeline $pipeline;
    private BasisResolver $bases;

    public function __construct(private OrganRepository $organs, private PositionRepository $positions, ResolutionRepository $resolutions, GovernanceUnitOfWork $unitOfWork, RecordingAuthorityPort $authority)
    {
        $this->pipeline = new RecordingPipeline($unitOfWork, $authority);
        $this->bases = new BasisResolver($resolutions);
    }

    public function handle(StartTenure $c): GovernanceOutcome
    {
        $organisation = TenantId::fromString($c->tenantId);

        return $this->pipeline->run($organisation, IdempotencyKey::fromString($c->idempotencyKey), $c->fingerprint(),
            Recording::request($organisation, $c->recorder, $c->recordingAuthority, $c->recordedOn, RecordingAct::StartTenure, $c->idempotencyKey),
            function () use ($organisation, $c): Changes|ApplicationRefusal {
                $position = $this->positions->findPosition($organisation, PositionId::fromString($c->positionId));
                if ($position === null) {
                    return ApplicationRefusal::UnknownPosition;
                }
                $from = Day::of($c->from);
                $organ = $this->organs->findOrgan($organisation, $position->organ());
                if ($organ === null || !$organ->isActiveAt($from)) {
                    throw new GovernanceRuleViolation(Violation::OrganNotActive);
                }
                $basis = $this->bases->resolve($organisation, $c->basis);
                if (!$basis instanceof Basis) {
                    return $basis;
                }
                $position->startTenure(TenureId::fromString($c->tenureId), PersonRef::fromString($c->person), $from, $basis,
                    $c->until === null ? null : Day::of($c->until));
                // D-337: no term after the committee's end is recorded, whatever the date. After the office's own rules,
                // so an abolished office still answers PositionAbolished; nothing is committed on a refusal.
                $organ->requireNoRecordedEnd();

                return new Changes(positions: [$position], events: $position->releaseEvents());
            });
    }
}
