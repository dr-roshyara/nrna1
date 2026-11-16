<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Membership\Application\Organisational\Push;

use App\Contexts\Membership\Application\Organisational\Ports\MemberOfFactPort;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** In-memory MemberOfFactPort for the S2-6a unit tests (single tenant): fact id → member id, seeded by the test. */
final class InMemoryMemberOfFact implements MemberOfFactPort
{
    /** @var array<string, string> */
    private array $map = [];

    public function map(string $fact, string $member): void
    {
        $this->map[$fact] = $member;
    }

    public function memberOf(TenantId $tenant, FactId $fact): ?MemberId
    {
        return isset($this->map[$fact->value()]) ? MemberId::fromString($this->map[$fact->value()]) : null;
    }
}
