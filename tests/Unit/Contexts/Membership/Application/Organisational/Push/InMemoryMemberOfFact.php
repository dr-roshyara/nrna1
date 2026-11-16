<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Membership\Application\Organisational\Push;

use App\Contexts\Membership\Application\Organisational\Ports\MemberOfFactPort;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** In-memory MemberOfFactPort for the S2-6a unit tests (single tenant): fact id → the members holding it, seeded by the test. */
final class InMemoryMemberOfFact implements MemberOfFactPort
{
    /** @var array<string, list<string>> */
    private array $map = [];

    public function map(string $fact, string $member): void
    {
        $this->map[$fact][] = $member;
    }

    public function membersOf(TenantId $tenant, FactId $fact): array
    {
        return array_map(static fn (string $m): MemberId => MemberId::fromString($m), $this->map[$fact->value()] ?? []);
    }
}
