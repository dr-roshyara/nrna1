<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\FunctionalAct;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\Ports\FunctionalOffices;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\Ports\FoundingRegistrarRepository;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceUnitOfWork;
use App\Contexts\Governance\Application\Organisational\Ports\OrganRepository;
use App\Contexts\Governance\Application\Organisational\Ports\PositionRepository;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1c (D-335; D-233): the Governance ports in production, on the ROUTED organisation's own database only, through
 * Platform's published RoutedOrganisationConnection (NotTheRoutedOrganisation for any other organisation, or outside a
 * routed operation: nothing central or legacy is ever read).
 *
 * Bound `scoped` (one instance per request or queued job, reset between them) for all five ports, and it keeps ONE
 * PostgresGovernanceStore per organisation for its lifetime: a version read through one port is the version the commit
 * checks through another, and no loaded object or version survives into the next request or job.
 */
final class RoutedGovernanceStore implements OrganRepository, PositionRepository, ResolutionRepository, FoundingRegistrarRepository, GovernanceUnitOfWork, FunctionalOffices
{
    /** @var array<string, PostgresGovernanceStore> */
    private array $stores = [];

    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    private function on(TenantId $organisation): PostgresGovernanceStore
    {
        $connection = $this->connections->connectionFor($organisation);   // refuses any other organisation, every call

        return $this->stores[$organisation->value()] ??= new PostgresGovernanceStore($connection);
    }

    public function findOrgan(TenantId $organisation, OrganId $id): ?Organ
    {
        return $this->on($organisation)->findOrgan($organisation, $id);
    }

    public function findPosition(TenantId $organisation, PositionId $id): ?Position
    {
        return $this->on($organisation)->findPosition($organisation, $id);
    }

    public function positionsOfOrgan(TenantId $organisation, OrganId $organ): array
    {
        return $this->on($organisation)->positionsOfOrgan($organisation, $organ);
    }

    public function officesFor(TenantId $organisation, FunctionalAct $act): array
    {
        return $this->on($organisation)->officesFor($organisation, $act);
    }

    public function findResolution(TenantId $organisation, ResolutionId $id): ?Resolution
    {
        return $this->on($organisation)->findResolution($organisation, $id);
    }

    /** GB-4: on the routed organisation's own database only (another organisation raises, as findResolution does). */
    public function findResolutionsAttestingPackage(TenantId $organisation, string $package): array
    {
        return $this->on($organisation)->findResolutionsAttestingPackage($organisation, $package);
    }

    public function findFoundingRegistrar(TenantId $organisation): ?FoundingRegistrar
    {
        return $this->on($organisation)->findFoundingRegistrar($organisation);
    }

    public function recall(TenantId $organisation, IdempotencyKey $key): ?string
    {
        return $this->on($organisation)->recall($organisation, $key);
    }

    public function decide(TenantId $organisation, \Closure $work): mixed
    {
        return $this->on($organisation)->decide($organisation, $work);   // the routing refusal is asked first, every call
    }

    public function commit(TenantId $organisation, IdempotencyKey $key, string $fingerprint, Changes $changes, ?string $recordingEvidence): void
    {
        $this->on($organisation)->commit($organisation, $key, $fingerprint, $changes, $recordingEvidence);
    }
}
