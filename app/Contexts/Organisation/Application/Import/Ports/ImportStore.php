<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 (PBDIGIT-433; plan Rev 2.1 §6.1, §6.6; D-455): Organisation's store of submitted register packages — per
 * organisation, ONE snapshot per package, append-only (never changed after it is stored, D-388).
 */
interface ImportStore
{
    public function find(TenantId $organisation, string $package): ?StoredSubmission;

    /** @throws ImportStoreConflict when the package id is already stored for this organisation (a concurrent submission) */
    public function save(TenantId $organisation, RegisterPackage $package, string $packageFingerprint, ValidationSnapshot $snapshot, string $snapshotFingerprint): void;
}
