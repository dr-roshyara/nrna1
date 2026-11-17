<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

use App\Contexts\Membership\Application\Organisational\Ports\GroupAppendPort;
use App\Contexts\Membership\Application\Organisational\Ports\GroupAppendResult;
use App\Contexts\Membership\Application\Organisational\Ports\GroupMarker;
use App\Contexts\Membership\Application\Organisational\Push\PushReceipt;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * The group append on the ROUTED organisation's own database (PBDIGIT-354 S2-6c; D-233, as RoutedPushReceiptStore). The
 * members, the marker and the receipt all live on that one connection, so one transaction covers them. Any other
 * organisation, or none → NotTheRoutedOrganisation.
 */
final class RoutedGroupAppend implements GroupAppendPort
{
    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    public function appendAll(TenantId $tenant, ?GroupMarker $marker, array $appends, PushReceipt $receipt): GroupAppendResult
    {
        $db = $this->connections->connectionFor($tenant);

        return (new PostgresGroupAppend($db, new PostgresMemberRepository($db, new PostgresLedgerClockReader())))->appendAll($tenant, $marker, $appends, $receipt);
    }
}
