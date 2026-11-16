<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

use App\Contexts\Membership\Application\Organisational\Ports\HeldPartStorePort;
use App\Contexts\Membership\Application\Organisational\Push\HeldPart;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * Held parts on the ROUTED organisation's own database (PBDIGIT-354 S2-6b; D-233, as RoutedPushReceiptStore). Any other
 * organisation, or none → NotTheRoutedOrganisation; nothing central or legacy is read.
 */
final class RoutedHeldPartStore implements HeldPartStorePort
{
    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    public function hold(TenantId $tenant, HeldPart $held): void
    {
        (new PostgresHeldPartStore($this->connections->connectionFor($tenant)))->hold($tenant, $held);
    }

    public function find(TenantId $tenant, string $partId): ?HeldPart
    {
        return (new PostgresHeldPartStore($this->connections->connectionFor($tenant)))->find($tenant, $partId);
    }
}
