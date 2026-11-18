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
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S3-1b-2 (D-297): establishes an organ on units Organisation reports active on its establishment day (G-I7, D-276). */
final readonly class EstablishOrganHandler
{
    private RecordingPipeline $pipeline;
    private BasisResolver $bases;

    public function __construct(private OrganRepository $organs, ResolutionRepository $resolutions, private UnitsAsAt $units, GovernanceUnitOfWork $unitOfWork, RecordingAuthorityPort $authority)
    {
        $this->pipeline = new RecordingPipeline($unitOfWork, $authority);
        $this->bases = new BasisResolver($resolutions);
    }

    public function handle(EstablishOrgan $c): GovernanceOutcome
    {
        $organisation = TenantId::fromString($c->tenantId);

        return $this->pipeline->run($organisation, IdempotencyKey::fromString($c->idempotencyKey), $c->fingerprint(),
            Recording::request($organisation, $c->recorder, $c->recordingAuthority, $c->recordedOn, RecordingAct::EstablishOrgan, $c->idempotencyKey),
            function () use ($organisation, $c): Changes|ApplicationRefusal {
                $id = OrganId::fromString($c->organId);
                if ($this->organs->findOrgan($organisation, $id) !== null) {
                    return ApplicationRefusal::IdAlreadyUsed;
                }
                $basis = $this->bases->resolve($organisation, $c->basis);
                if (!$basis instanceof Basis) {
                    return $basis;
                }
                $from = Day::of($c->from);
                $units = array_map(static fn (string $unit): UnitRef => UnitRef::of($c->tenantId, $unit), $c->unitIds);
                $organ = Organ::establish($id, $organisation, $units, $from, $basis, $this->units->asAt($organisation, $from));

                return new Changes(organs: [$organ], events: $organ->releaseEvents());
            });
    }
}
