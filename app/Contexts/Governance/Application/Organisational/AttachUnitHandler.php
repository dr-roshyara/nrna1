<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork;
use App\Contexts\Governance\Application\Organisational\Ports\OrganRepository;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAct;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAuthorityPort;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Application\Organisational\Ports\UnitsAsAt;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S3-1b-2 (D-297): attaches an organ to a further unit, active on that day (G-I7, D-276). */
final readonly class AttachUnitHandler
{
    private RecordingPipeline $pipeline;
    private BasisResolver $bases;

    public function __construct(private OrganRepository $organs, ResolutionRepository $resolutions, private UnitsAsAt $units, GovernanceUnitOfWork $unitOfWork, RecordingAuthorityPort $authority)
    {
        $this->pipeline = new RecordingPipeline($unitOfWork, $authority);
        $this->bases = new BasisResolver($resolutions);
    }

    public function handle(AttachUnit $c): GovernanceOutcome
    {
        $organisation = TenantId::fromString($c->tenantId);

        return $this->pipeline->run($organisation, IdempotencyKey::fromString($c->idempotencyKey), $c->fingerprint(),
            Recording::request($organisation, $c->recorder, $c->recordingAuthority, $c->recordedOn, RecordingAct::AttachUnit, $c->idempotencyKey),
            function () use ($organisation, $c): Changes|ApplicationRefusal {
                $organ = $this->organs->findOrgan($organisation, OrganId::fromString($c->organId));
                if ($organ === null) {
                    return ApplicationRefusal::UnknownOrgan;
                }
                $basis = $this->bases->resolve($organisation, $c->basis);
                if (!$basis instanceof Basis) {
                    return $basis;
                }
                $on = Day::of($c->on);
                $organ->attach(UnitRef::of($c->tenantId, $c->unitId), $on, $basis, $this->units->asAt($organisation, $on));

                return new Changes(organs: [$organ], events: $organ->releaseEvents());
            });
    }
}
