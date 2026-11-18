<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork;
use App\Contexts\Governance\Application\Organisational\Ports\PositionRepository;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAct;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAuthorityPort;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\TenureEndReason;
use App\Contexts\Governance\Domain\Organisational\TenureId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1b-2 (D-297): ends a term. D-24: a vacancy needs a recorded Resolution part. **Abolition (D-66) and the organ's
 * end (D-145) are rule effects applied by the domain, never reasons a caller may claim.**
 */
final readonly class EndTenureHandler
{
    private RecordingPipeline $pipeline;
    private BasisResolver $bases;

    public function __construct(private PositionRepository $positions, ResolutionRepository $resolutions, GovernanceUnitOfWork $unitOfWork, RecordingAuthorityPort $authority)
    {
        $this->pipeline = new RecordingPipeline($unitOfWork, $authority);
        $this->bases = new BasisResolver($resolutions);
    }

    public function handle(EndTenure $c): GovernanceOutcome
    {
        $organisation = TenantId::fromString($c->tenantId);
        $reason = TenureEndReason::tryFrom($c->reason) ?? throw new \InvalidArgumentException('Unknown end reason: ' . $c->reason);

        return $this->pipeline->run($organisation, IdempotencyKey::fromString($c->idempotencyKey), $c->fingerprint(),
            Recording::request($organisation, $c->recorder, $c->recordingAuthority, $c->recordedOn, RecordingAct::EndTenure, $c->idempotencyKey),
            function () use ($organisation, $c, $reason): Changes|ApplicationRefusal {
                if ($reason === TenureEndReason::Abolition || $reason === TenureEndReason::OrganEnded) {
                    return ApplicationRefusal::ReasonIsARuleEffect;
                }
                $position = $this->positions->findPosition($organisation, PositionId::fromString($c->positionId));
                if ($position === null) {
                    return ApplicationRefusal::UnknownPosition;
                }
                $basis = $this->bases->resolve($organisation, $c->basis);
                if (!$basis instanceof Basis) {
                    return $basis;
                }
                $position->endTenure(TenureId::fromString($c->tenureId), Day::of($c->on), $reason, $basis);

                return new Changes(positions: [$position], events: $position->releaseEvents());
            });
    }
}
