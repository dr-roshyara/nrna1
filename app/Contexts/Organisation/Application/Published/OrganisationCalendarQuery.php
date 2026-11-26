<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

use App\Contexts\Organisation\Application\Calendar\CalendarStoreUnavailable;
use App\Contexts\Organisation\Application\Calendar\Ports\EstablishedExistenceRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRules;
use App\Contexts\Organisation\Domain\Calendar\EstablishmentBasis;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PL-13 published query (plan v4.1 §6; D-369, D-371, D-374). Two INDEPENDENT methods; each reads exactly one aggregate,
 * so no snapshot across the two is needed or promised. No defaults: never UTC, the server's or a user's zone, the
 * legacy column, the joining date or a period. Answers are published types only; no domain type crosses.
 *
 * Not bound in any provider in P1: its first consumer (P3) wires it.
 */
final class OrganisationCalendarQuery
{
    public function __construct(
        private readonly OrganisationTimeZoneRepository $timeZones,
        private readonly EstablishedExistenceRepository $existences,
        private readonly ZoneRules $zoneRules,
    ) {
    }

    /** The local date at $epochMicros (microseconds since 1970-01-01T00:00:00Z); reads the time-zone history only. */
    public function localDateAt(TenantId $organisation, int $epochMicros): LocalDateAnswer
    {
        try {
            $stored = $this->timeZones->find($organisation);
        } catch (CalendarStoreUnavailable) {
            return LocalDateAnswer::refused(CalendarRefusal::Unavailable);
        }
        if ($stored === null) {
            return LocalDateAnswer::refused(CalendarRefusal::NotEstablished);
        }

        $instant = Instant::fromEpochMicros($epochMicros);
        $setting = $stored->timeZone->settingAt($instant);
        if ($setting === null) {
            return LocalDateAnswer::refused(CalendarRefusal::BeforeCalendar);
        }
        $date = $this->zoneRules->localDateOf($setting->zoneId, $instant);

        return LocalDateAnswer::date($date->year(), $date->month(), $date->day());
    }

    /** The established-existence date and basis; reads the existence record only. */
    public function establishedExistence(TenantId $organisation): EstablishedExistenceAnswer
    {
        try {
            $existence = $this->existences->find($organisation);
        } catch (CalendarStoreUnavailable) {
            return EstablishedExistenceAnswer::refused(CalendarRefusal::Unavailable);
        }
        if ($existence === null) {
            return EstablishedExistenceAnswer::refused(CalendarRefusal::NotEstablished);
        }

        $date = $existence->date();
        $basis = match ($existence->basis()) {
            EstablishmentBasis::FoundingEstablished => ExistenceBasis::FoundingEstablished,
            EstablishmentBasis::ExistenceEstablished => ExistenceBasis::ExistenceEstablished,
        };

        return EstablishedExistenceAnswer::established($date->year(), $date->month(), $date->day(), $basis);
    }
}
