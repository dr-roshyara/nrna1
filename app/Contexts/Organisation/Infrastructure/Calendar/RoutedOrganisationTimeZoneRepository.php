<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Calendar;

use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\VersionedTimeZone;
use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PL-13 P2 (plan Rev 2.3 §3 P2, I-6; D-233, D-339): the time-zone port in production, on the ROUTED organisation's own
 * database only, through Platform's published RoutedOrganisationConnection — asked on EVERY call, so any other
 * organisation, or a call outside a routed operation, is `NotTheRoutedOrganisation` and nothing is read or written.
 *
 * (The plan named one `RoutedOrganisationCalendarStore` for both calendar ports; the two P1 ports both declare
 * `find(TenantId)` with different return types, so one class cannot implement both. Two routed adapters, same rule.)
 */
final class RoutedOrganisationTimeZoneRepository implements OrganisationTimeZoneRepository
{
    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    public function find(TenantId $organisation): ?VersionedTimeZone
    {
        return (new PostgresOrganisationTimeZoneRepository($this->connections->connectionFor($organisation)))->find($organisation);
    }

    public function save(OrganisationTimeZone $timeZone, ?int $expectedVersion): void
    {
        (new PostgresOrganisationTimeZoneRepository($this->connections->connectionFor($timeZone->organisation())))->save($timeZone, $expectedVersion);
    }
}
