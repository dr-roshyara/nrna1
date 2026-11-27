<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Calendar;

use App\Contexts\Organisation\Application\Calendar\Ports\EstablishedExistenceRepository;
use App\Contexts\Organisation\Domain\Calendar\EstablishedExistence;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2, I-6; D-233, D-339): the established-existence port in production, on the ROUTED
 * organisation's own database only, through Platform's published RoutedOrganisationConnection — asked on EVERY call,
 * so any other organisation, or a call outside a routed operation, is `NotTheRoutedOrganisation`.
 * (See RoutedOrganisationTimeZoneRepository for why there are two routed adapters.)
 */
final class RoutedEstablishedExistenceRepository implements EstablishedExistenceRepository
{
    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    public function find(TenantId $organisation): ?EstablishedExistence
    {
        return (new PostgresEstablishedExistenceRepository($this->connections->connectionFor($organisation)))->find($organisation);
    }

    public function add(EstablishedExistence $existence): void
    {
        (new PostgresEstablishedExistenceRepository($this->connections->connectionFor($existence->organisation())))->add($existence);
    }
}
