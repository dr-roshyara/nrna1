<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

use App\Contexts\Membership\Application\Organisational\Ports\MemberOfFactPort;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\ConnectionInterface;

/**
 * PBDIGIT-354 S2-6a (D-258): every member of THIS organisation whose ledger holds the fact id. Fact ids are unique per
 * member only (`org_membership_facts` unique (organisation_id, membership_id, fact_id)), so several may hold one.
 */
final class PostgresMemberOfFact implements MemberOfFactPort
{
    public function __construct(private readonly ConnectionInterface $db)
    {
    }

    public function membersOf(TenantId $tenant, FactId $fact): array
    {
        return array_map(static fn ($r): MemberId => MemberId::fromString($r->membership_id), $this->db->select(
            'SELECT DISTINCT membership_id FROM org_membership_facts WHERE organisation_id = ? AND fact_id = ? ORDER BY membership_id',
            [$tenant->value(), $fact->value()],
        ));
    }
}
