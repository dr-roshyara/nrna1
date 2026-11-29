<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Doubles;

use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAct;
use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAuthority;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * Test double (D-376): the test chooses the answer and records what was asked, including the instant the handler
 * passed (S-6e, D-452 Q-E1 (a)). It is NOT a production authority and verifies nobody; the one production
 * implementation is `GovernanceFoundingRegistrarCalendarAuthority` (OrganisationCalendarAuthorityBindingTest).
 * `$onAsk` lets a test observe what had already happened when the question was asked (e.g. no repository call yet).
 */
final class StubCalendarAuthority implements CalendarAuthority
{
    /** @var list<array{TenantId, ActorId, CalendarAct, Instant}> */
    public array $asked = [];

    /** @param (\Closure(): void)|null $onAsk */
    public function __construct(private readonly bool $answer, private readonly ?\Closure $onAsk = null)
    {
    }

    public function mayRecord(TenantId $organisation, ActorId $actor, CalendarAct $act, Instant $at): bool
    {
        $this->asked[] = [$organisation, $actor, $act, $at];
        if ($this->onAsk !== null) {
            ($this->onAsk)();
        }

        return $this->answer;
    }
}
