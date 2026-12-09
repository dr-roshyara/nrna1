<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\PackageFingerprint;
use App\Contexts\Organisation\Application\Import\Ports\StoredSubmission;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Platform\Infrastructure\Published\RoutedOrganisationConnection;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 3.2 (PBDIGIT-433; D-459; S-3's pattern): the import store in production, on the ROUTED organisation's own
 * database only, through Platform's published RoutedOrganisationConnection — asked on EVERY call, so any other
 * organisation, or a call outside a routed operation, is `NotTheRoutedOrganisation` and nothing is read or written.
 */
final class RoutedImportStore implements ImportStore
{
    public function __construct(
        private readonly RoutedOrganisationConnection $connections,
        private readonly PackageFingerprint $fingerprints,
    ) {
    }

    public function find(TenantId $organisation, string $package): ?StoredSubmission
    {
        return $this->on($organisation)->find($organisation, $package);
    }

    public function save(TenantId $organisation, RegisterPackage $package, string $packageFingerprint, ValidationSnapshot $snapshot, string $snapshotFingerprint): void
    {
        $this->on($organisation)->save($organisation, $package, $packageFingerprint, $snapshot, $snapshotFingerprint);
    }

    private function on(TenantId $organisation): PostgresImportStore
    {
        return new PostgresImportStore($this->connections->connectionFor($organisation), $this->fingerprints);
    }
}
