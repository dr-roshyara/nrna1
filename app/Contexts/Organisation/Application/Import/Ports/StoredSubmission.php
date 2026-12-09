<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;

/** S-5: a stored package with its one snapshot and both fingerprints, as stored at submission. */
final readonly class StoredSubmission
{
    public function __construct(
        public RegisterPackage $package,
        public string $packageFingerprint,
        public ValidationSnapshot $snapshot,
        public string $snapshotFingerprint,
    ) {
    }
}
