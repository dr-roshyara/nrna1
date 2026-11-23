<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Infrastructure\Organisational;

use App\Contexts\Governance\Application\Organisational\BoundaryReading;
use App\Contexts\Governance\Application\Organisational\Ports\GovernanceKnowledge;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1d-1: the production GovernanceKnowledge, on the ROUTED organisation's own database only (Platform's published
 * RoutedOrganisationConnection, asked on every call: NotTheRoutedOrganisation for any other organisation or none).
 */
final class RoutedGovernanceKnowledge implements GovernanceKnowledge
{
    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    public function closeThenRead(TenantId $organisation): BoundaryReading
    {
        return (new PostgresGovernanceKnowledge($this->connections->connectionFor($organisation)))->closeThenRead($organisation);
    }
}
