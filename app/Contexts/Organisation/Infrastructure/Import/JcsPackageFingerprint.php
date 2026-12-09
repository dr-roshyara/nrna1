<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Organisation\Application\Import\Ports\PackageFingerprint;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RowOutcome;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;

/**
 * S-5 (D-457; plan Rev 2.1 §6.6): the PackageFingerprint port over Step 1's fingerprint contract (ImportFingerprints):
 * maps the Domain package and snapshot field by field onto the closed schemas, nothing added or dropped.
 */
final class JcsPackageFingerprint implements PackageFingerprint
{
    public function package(RegisterPackage $package): string
    {
        return ImportFingerprints::fingerprint(ImportFingerprints::package($package->id, $package->referenceDate,
            ...array_map(static fn (PackageRow $r): PackageRowFields => new PackageRowFields(
                $r->row, $r->memberNumber, $r->name, $r->startDate, $r->termEnd, $r->contactEmail), $package->rows())));
    }

    public function snapshot(ValidationSnapshot $snapshot): string
    {
        return ImportFingerprints::fingerprint(ImportFingerprints::snapshot($snapshot->id, $snapshot->packageId,
            $snapshot->packageFingerprint, $snapshot->validationVersion,
            ...array_map(static fn (RowOutcome $o): SnapshotOutcomeFields => new SnapshotOutcomeFields(
                $o->row, $o->kind->value, $o->reason), $snapshot->outcomes())));
    }
}
