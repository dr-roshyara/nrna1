<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Doubles;

use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAct;
use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAuthority;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * Test double (D-376): the test chooses the answer and records what was asked. It is NOT a production authority and
 * verifies nobody; no class under app/ implements CalendarAuthority (OrganisationCalendarAuthorityAbsenceTest).
 */
final class StubCalendarAuthority implements CalendarAuthority
{
    /** @var list<array{TenantId, ActorId, CalendarAct}> */
    public array $asked = [];

    public function __construct(private readonly bool $answer)
    {
    }

    public function mayRecord(TenantId $organisation, ActorId $actor, CalendarAct $act): bool
    {
        $this->asked[] = [$organisation, $actor, $act];

        return $this->answer;
    }
}
