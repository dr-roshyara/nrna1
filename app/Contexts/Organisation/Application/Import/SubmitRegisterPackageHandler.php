<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStoreConflict;
use App\Contexts\Organisation\Application\Import\Ports\NumberHoldings;
use App\Contexts\Organisation\Application\Import\Ports\PackageFingerprint;
use App\Contexts\Organisation\Application\Import\Ports\StoredSubmission;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterPackageRefused;
use App\Contexts\Organisation\Domain\Import\RegisterValidation;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshotRefused;

/**
 * S-5 Step 3.1 (PBDIGIT-433; D-387, D-388, D-398, D-455, D-459; plan Rev 2.1 §6.1): submit ONE register package.
 *
 * 1. Build P (package-level rules, §5.0) — refused → nothing read or stored.
 * 2. fp(P) computed HERE from P (S5S2-8; never supplied).
 * 3. Already stored for this organisation? Same fp(P) → AlreadySubmitted, the stored P and its ONE snapshot returned
 *    unchanged (never re-validated, D-455); another fp(P) → refused `package-content-differs` (D-388).
 * 4. Read the number holdings (failures propagate — never "nobody holds it"), validate (§5.1), build V bound to P and
 *    fp(P), compute fp(V), store both. A concurrent submission of the same id is re-read as in 3.
 */
final readonly class SubmitRegisterPackageHandler
{
    public function __construct(
        private ImportStore $store,
        private NumberHoldings $holdings,
        private PackageFingerprint $fingerprints,
    ) {
    }

    public function handle(SubmitRegisterPackage $command): SubmissionReceipt
    {
        try {
            $package = RegisterPackage::submit($command->package, $command->referenceDate, ...$command->rows);
        } catch (RegisterPackageRefused) {
            return SubmissionReceipt::refused('package-refused');
        }
        $packageFingerprint = $this->fingerprints->package($package);

        $existing = $this->store->find($command->organisation, $package->id);
        if ($existing !== null) {
            return $this->againstStored($existing, $packageFingerprint);
        }

        $outcomes = RegisterValidation::validate($package, $this->holdings->of($command->organisation, $package));
        try {
            $snapshot = ValidationSnapshot::of($command->snapshot, $package, $packageFingerprint, $outcomes);
        } catch (ValidationSnapshotRefused) {
            return SubmissionReceipt::refused('snapshot-refused');
        }
        $snapshotFingerprint = $this->fingerprints->snapshot($snapshot);

        try {
            $this->store->save($command->organisation, $package, $packageFingerprint, $snapshot, $snapshotFingerprint);
        } catch (ImportStoreConflict $conflict) {
            $winner = $this->store->find($command->organisation, $package->id) ?? throw $conflict;

            return $this->againstStored($winner, $packageFingerprint);
        }

        return SubmissionReceipt::of(SubmissionOutcome::Submitted, new StoredSubmission($package, $packageFingerprint, $snapshot, $snapshotFingerprint));
    }

    private function againstStored(StoredSubmission $stored, string $packageFingerprint): SubmissionReceipt
    {
        return $stored->packageFingerprint === $packageFingerprint
            ? SubmissionReceipt::of(SubmissionOutcome::AlreadySubmitted, $stored)
            : SubmissionReceipt::refused('package-content-differs');
    }
}
