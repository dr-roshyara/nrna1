<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

use App\Contexts\Membership\Application\Organisational\Ports\PushReceiptStorePort;
use App\Contexts\Membership\Application\Organisational\Push\PushReceipt;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * The push receipts on the ROUTED organisation's own database (PBDIGIT-354 S2-6a; D-233, as RoutedMemberRepository):
 * PostgresPushReceiptStore per call on Platform's published RoutedOrganisationConnection. Any other organisation, or
 * none → NotTheRoutedOrganisation; nothing central or legacy is read.
 */
final class RoutedPushReceiptStore implements PushReceiptStorePort
{
    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    public function record(TenantId $tenant, PushReceipt $receipt): void
    {
        (new PostgresPushReceiptStore($this->connections->connectionFor($tenant)))->record($tenant, $receipt);
    }

    public function outcomeOf(TenantId $tenant, string $partId): ?PushReceipt
    {
        return (new PostgresPushReceiptStore($this->connections->connectionFor($tenant)))->outcomeOf($tenant, $partId);
    }
}
