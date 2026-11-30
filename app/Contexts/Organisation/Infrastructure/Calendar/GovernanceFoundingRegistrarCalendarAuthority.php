<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Calendar;

use App\Contexts\Governance\Application\Organisational\FoundingRegistrarQuery;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAct;
use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAuthority;
use App\Contexts\Organisation\Application\Calendar\Ports\ZoneRules;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\ZoneId;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-6e (PBDIGIT-419; D-416, D-433 Q-1 = A, Q-6; D-452): Organisation's ONE production CalendarAuthority — an
 * anti-corruption adapter towards Governance's PUBLISHED `FoundingRegistrarQuery`. Organisation's Domain and
 * Application import nothing of Governance (D-376); only this Infrastructure class does, and only published language.
 *
 * - **Acts (D-452 Q-E3 (a); D-381):** both calendar acts — establishing the time zone and recording the established
 *   existence — are answered by the founding-registrar rule.
 * - **Who (D-433 Q-6):** the ActorId value is R, which is the founding registrar's Governance PersonRef. The bootstrap
 *   binding is never consulted (D-391 (5)): R names the person, Governance's record gives the authority.
 * - **Which day (D-452 Q-E2 — a NAMED, SINGLE-PURPOSE EXCEPTION):** before the organisation has a time zone it has no
 *   local date, so the authority day is the calendar date of the handler's instant in `Etc/GMT+12` (UTC−12: the
 *   earliest local date on Earth), computed only through `ZoneRules::localDateOf`, then a Governance day
 *   (`GovernanceDays`). The check therefore never accepts an act before the registrar's commencement in any zone; a
 *   correct refusal can last up to 26 hours after local commencement (UTC+14), and a retry then succeeds. The exception
 *   narrowly overrides D-356 and D-426 (1) for THIS check only; it is not a precedent and never a fallback for today().
 * - **Failures (D-452 D-S2):** store failures, unusable zone rules, a tenant that is not the routed organisation and
 *   every other exception PROPAGATE; nothing is caught, so nothing becomes `true` or `false` by accident. The handlers
 *   ask before any write, so nothing is recorded.
 * - Asked outside any transaction (the Governance boundary close refuses to run inside one).
 *
 * Bound in `OrganisationServiceProvider`, development and test only (D-288). No production code calls the calendar
 * commands yet (caller tripwire, D-452 Q-E4).
 */
final class GovernanceFoundingRegistrarCalendarAuthority implements CalendarAuthority
{
    /** D-452 Q-E2: UTC−12 (POSIX sign: Etc/GMT+12 is twelve hours BEHIND UTC). Allowed in this file only. */
    private const EARLIEST_DATE_ZONE = 'Etc/GMT+12';

    public function __construct(
        private readonly FoundingRegistrarQuery $registrars,
        private readonly ZoneRules $zoneRules,
    ) {
    }

    public function mayRecord(TenantId $organisation, ActorId $actor, CalendarAct $act, Instant $at): bool
    {
        // S6EI-2 (D-453): ONLY the two decided acts (D-381; D-452 Q-E3), named explicitly with no default arm, so an act
        // added to the enum later is never authorised by accident: the unhandled match fails closed (\UnhandledMatchError)
        return match ($act) {
            CalendarAct::EstablishTimeZone, CalendarAct::RecordEstablishedExistence => $this->isFoundingRegistrarOn($organisation, $actor, $at),
        };
    }

    private function isFoundingRegistrarOn(TenantId $organisation, ActorId $actor, Instant $at): bool
    {
        $date = $this->zoneRules->localDateOf(ZoneId::fromString(self::EARLIEST_DATE_ZONE), $at);
        $day = GovernanceDays::dayOf($date->year(), $date->month(), $date->day());

        return $this->registrars->isFoundingRegistrar($organisation, $actor->value(), $day);
    }
}
