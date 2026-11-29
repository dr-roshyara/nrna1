<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar\Ports;

use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PL-13 P1 (D-376, D-381): "may this actor record this calendar act for this organisation, at this instant?". The
 * authority basis is the founding registrar named by the organisation's decision (D-148, D-381).
 *
 * - **`$at` is the instant the handler already read** from the organisation's clock (D-418; D-452 Q-E1 (a)): the
 *   authority day and the recorded instant are the same moment; the authority never reads a clock of its own.
 * - Asked before any repository access and outside any transaction (the Governance boundary close refuses to run
 *   inside one).
 * - `false` = not authorised (refused, or undetermined: the act waits). **Operational failures propagate** as
 *   exceptions and are never turned into an answer (D-452 D-S2).
 *
 * **One production implementation since S-6e (D-452):** `Infrastructure\Calendar\GovernanceFoundingRegistrarCalendarAuthority`,
 * bound in `OrganisationServiceProvider` (development and test only, D-288); guarded by
 * `tests/Architecture/OrganisationCalendarAuthorityBindingTest.php`. No production code calls the calendar commands
 * yet (caller tripwire, D-452 Q-E4).
 */
interface CalendarAuthority
{
    public function mayRecord(TenantId $organisation, ActorId $actor, CalendarAct $act, Instant $at): bool;
}
