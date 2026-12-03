<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportRowStore;
use App\Contexts\Organisation\Application\Import\Ports\StoredRowIntent;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Organisation\Domain\Import\RowResult;
use App\Contexts\Organisation\Domain\Import\RowWaitingReason;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 5, slice 5.1 (PBDIGIT-433; plan Rev 1.4.1 §D; D-491; precedent `RoutedImportRunStore`): the import rows on the
 * ROUTED organisation's own database only — the SAME routed connection the run lock proves ownership on, so a protected
 * row write executes on the lock-holding backend.
 */
final class RoutedImportRowStore implements ImportRowStore
{
    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    public function keptIntent(TenantId $organisation, string $package, string $row): ?StoredRowIntent
    {
        return $this->on($organisation)->keptIntent($organisation, $package, $row);
    }

    public function freeze(TenantId $organisation, string $package, string $row, string $run, RowIntent $intent): StoredRowIntent
    {
        return $this->on($organisation)->freeze($organisation, $package, $row, $run, $intent);
    }

    public function releaseWithResult(TenantId $organisation, string $package, string $row, string $run, string $intentId,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry): bool
    {
        return $this->on($organisation)->releaseWithResult($organisation, $package, $row, $run, $intentId, $result, $reason, $entry);
    }

    public function appendResult(TenantId $organisation, string $package, string $row, string $run,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry, ?string $intentId): int
    {
        return $this->on($organisation)->appendResult($organisation, $package, $row, $run, $result, $reason, $entry, $intentId);
    }

    public function latestResults(TenantId $organisation, string $package): array
    {
        return $this->on($organisation)->latestResults($organisation, $package);
    }

    public function keptIntents(TenantId $organisation, string $package): array
    {
        return $this->on($organisation)->keptIntents($organisation, $package);
    }

    private function on(TenantId $organisation): PostgresImportRowStore
    {
        return new PostgresImportRowStore($this->connections->connectionFor($organisation));
    }
}
