<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

use App\Contexts\Organisation\Application\Calendar\CalendarStoreUnavailable;
use App\Contexts\Organisation\Application\Calendar\Ports\EstablishedExistenceRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationClock;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\VersionedTimeZone;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRules;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRulesUnusable;
use App\Contexts\Organisation\Domain\Calendar\EstablishmentBasis;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PL-13 published query (plan v4.1 §6; D-369, D-371, D-374). Two INDEPENDENT methods; each reads exactly one aggregate,
 * so no snapshot across the two is needed or promised. No defaults: never UTC, the server's or a user's zone, the
 * legacy column, the joining date or a period. Answers are published types only; no domain type crosses.
 *
 * Bound by `OrganisationServiceProvider` (PL-13 P2; development and test only, D-288).
 *
 * PL-13 P2 (plan Rev 2.3 §3 P2, a named additive change to the published contract): `today()` answers the local date
 * at the organisation's own "now", its database's clock (D-418). A zone or date the installed rules cannot use
 * (`ZoneRulesUnusable`) is `Unavailable` (R2-3); `NotTheRoutedOrganisation` from a routed repository propagates (I-6).
 *
 * PL-13 O-1 (PBDIGIT-448; plan Rev 1.5.2; D-551, D-552 — a second named additive change to the published contract):
 * `now()` answers the organisation's "now" as an instant (`OrganisationNowAnswer`, epoch microseconds), read from the
 * same database clock, after the routed time-zone history read. `today()`, `localDateAt()` and
 * `establishedExistence()` are unchanged.
 */
final class OrganisationCalendarQuery
{
    public function __construct(
        private readonly OrganisationTimeZoneRepository $timeZones,
        private readonly EstablishedExistenceRepository $existences,
        private readonly ZoneRules $zoneRules,
        private readonly OrganisationClock $clock,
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

        return $this->localDateIn($stored, Instant::fromEpochMicros($epochMicros));
    }

    /**
     * The organisation's "today": the local date at its database's clock reading (D-418). The time-zone history is read
     * FIRST, so routing is checked before the clock is read (R2-10); the clock is read once.
     */
    public function today(TenantId $organisation): LocalDateAnswer
    {
        try {
            $stored = $this->timeZones->find($organisation);
        } catch (CalendarStoreUnavailable) {
            return LocalDateAnswer::refused(CalendarRefusal::Unavailable);
        }
        if ($stored === null) {
            return LocalDateAnswer::refused(CalendarRefusal::NotEstablished);
        }
        try {
            $now = $this->clock->now();
        } catch (CalendarStoreUnavailable) {
            return LocalDateAnswer::refused(CalendarRefusal::Unavailable);
        }

        return $this->localDateIn($stored, $now);
    }

    /**
     * PL-13 O-1 (PBDIGIT-448): the organisation's "now", its database's clock reading (D-418), as an instant. The
     * time-zone history is read FIRST: it is the only thing that ties `$organisation` to the routed clock (O1P-2), so
     * routing is checked before the clock is read; no stored zone → NotEstablished and the clock is NOT read (D-551
     * Q-O1-1). The clock is read once. The zone itself is not consulted (an instant needs none): never BeforeCalendar.
     */
    public function now(TenantId $organisation): OrganisationNowAnswer
    {
        try {
            $stored = $this->timeZones->find($organisation);
        } catch (CalendarStoreUnavailable) {
            return OrganisationNowAnswer::refused(CalendarRefusal::Unavailable);
        }
        if ($stored === null) {
            return OrganisationNowAnswer::refused(CalendarRefusal::NotEstablished);
        }
        try {
            $now = $this->clock->now();
        } catch (CalendarStoreUnavailable) {
            return OrganisationNowAnswer::refused(CalendarRefusal::Unavailable);
        }

        return OrganisationNowAnswer::at($now->epochMicros());
    }

    private function localDateIn(VersionedTimeZone $stored, Instant $instant): LocalDateAnswer
    {
        $setting = $stored->timeZone->settingAt($instant);
        if ($setting === null) {
            return LocalDateAnswer::refused(CalendarRefusal::BeforeCalendar);
        }
        try {
            $date = $this->zoneRules->localDateOf($setting->zoneId, $instant);
        } catch (ZoneRulesUnusable) {
            return LocalDateAnswer::refused(CalendarRefusal::Unavailable);
        }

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
