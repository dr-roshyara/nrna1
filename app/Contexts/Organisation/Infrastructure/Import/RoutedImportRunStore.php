<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportRunStore;
use App\Contexts\Organisation\Application\Import\Ports\RunInputs;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 3.3 (D-460; S-3's pattern): the run history on the ROUTED organisation's own database only — the SAME
 * routed connection the run lock proves ownership on, so a protected run write executes on the lock-holding backend.
 */
final class RoutedImportRunStore implements ImportRunStore
{
    public function __construct(private readonly RoutedOrganisationConnection $connections)
    {
    }

    public function interruptStale(TenantId $organisation, string $package): int
    {
        return $this->on($organisation)->interruptStale($organisation, $package);
    }

    public function open(TenantId $organisation, string $package, RunState $state, ?string $reason, RunInputs $inputs): string
    {
        return $this->on($organisation)->open($organisation, $package, $state, $reason, $inputs);
    }

    public function end(TenantId $organisation, string $package, string $run, RunState $to, ?string $reason): bool
    {
        return $this->on($organisation)->end($organisation, $package, $run, $to, $reason);
    }

    public function runs(TenantId $organisation, string $package): array
    {
        return $this->on($organisation)->runs($organisation, $package);
    }

    private function on(TenantId $organisation): PostgresImportRunStore
    {
        return new PostgresImportRunStore($this->connections->connectionFor($organisation));
    }
}
