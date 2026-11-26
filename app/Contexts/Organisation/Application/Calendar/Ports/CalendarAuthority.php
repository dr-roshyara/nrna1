<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar\Ports;

use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PL-13 P1 (D-376, D-381): "may this actor record this calendar act for this organisation?". The authority basis is
 * the founding registrar named by the organisation's decision (D-148, D-381); how that is checked is NOT decided.
 *
 * **EP-01 has no production implementation** (no class under app/ implements this; guarded by
 * `tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php`). The calendar commands are therefore not wired
 * and fail closed outside tests. The production mechanism is a Principal decision, together with I-6.
 */
interface CalendarAuthority
{
    public function mayRecord(TenantId $organisation, ActorId $actor, CalendarAct $act): bool;
}
