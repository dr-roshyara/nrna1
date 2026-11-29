<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar;

use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAct;
use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAuthority;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationClock;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRules;
use App\Contexts\Organisation\Domain\Calendar\InvalidCalendarValue;
use App\Contexts\Organisation\Domain\Calendar\OrganisationTimeZone;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;

/**
 * PL-13 P1 (plan v4.1 §5; D-374, D-376, D-377): establish the first time zone.
 *
 * Order: (1) read the clock ONCE; (2) ask the authority; refusal → nothing read or written; (3) the shape and the
 * zone's existence; (4) an early, friendly refusal if a history exists; (5) create through the port, whose contract is
 * the real guarantee (a concurrent winner → AlreadyEstablished). A store failure → Unavailable, nothing written.
 * Not called outside tests: since S-6e CalendarAuthority has one production implementation (D-452), but no production
 * code calls this handler until the page or S-6c-2b is authorised (caller tripwire, D-452 Q-E4).
 */
final class EstablishTimeZoneHandler
{
    public function __construct(
        private readonly OrganisationClock $clock,
        private readonly CalendarAuthority $authority,
        private readonly ZoneRules $zoneRules,
        private readonly OrganisationTimeZoneRepository $repository,
    ) {
    }

    public function handle(EstablishTimeZone $command): CalendarCommandOutcome
    {
        try {
            $at = $this->clock->now();   // PL-13 P2: the organisation database's clock (D-418) can fail; nothing is written (F-6b)
        } catch (CalendarStoreUnavailable) {
            return CalendarCommandOutcome::Unavailable;
        }

        // D-452 Q-E1 (a): the authority is asked about the same instant that will be recorded; its exceptions propagate (D-S2)
        if (!$this->authority->mayRecord($command->organisation, $command->actor, CalendarAct::EstablishTimeZone, $at)) {
            return CalendarCommandOutcome::NotAuthorised;
        }

        try {
            $zone = ZoneId::fromString($command->zoneId);
        } catch (InvalidCalendarValue) {
            return CalendarCommandOutcome::InvalidShape;
        }
        if (!$this->zoneRules->isKnown($zone)) {
            return CalendarCommandOutcome::UnknownZone;
        }

        try {
            if ($this->repository->find($command->organisation) !== null) {
                return CalendarCommandOutcome::AlreadyEstablished;
            }
            $this->repository->save(OrganisationTimeZone::establish($command->organisation, $zone, $command->actor, $at), null);
        } catch (ConcurrentChange) {
            return CalendarCommandOutcome::AlreadyEstablished;
        } catch (CalendarStoreUnavailable) {
            return CalendarCommandOutcome::Unavailable;
        }

        return CalendarCommandOutcome::Recorded;
    }
}
