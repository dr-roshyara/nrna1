<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

use App\Contexts\Membership\Application\Organisational\Ports\MemberOfFactPort;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** PBDIGIT-354 S2-6a (D-258): PostgresMemberOfFact on the ROUTED organisation's own database (D-233); any other → refused. */
final class RoutedMemberOfFact implements MemberOfFactPort
{
    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    public function membersOf(TenantId $tenant, FactId $fact): array
    {
        return (new PostgresMemberOfFact($this->connections->connectionFor($tenant)))->membersOf($tenant, $fact);
    }
}
