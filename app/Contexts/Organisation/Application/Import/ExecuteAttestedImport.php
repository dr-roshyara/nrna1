<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Application\Import\Ports\RunInputs;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 4, slice 4.4 (PBDIGIT-433; plan Rev 2.3 §C "The command"; D-482): run the import of one attested package —
 * the stored package P, the cited attesting part (resolutionRef, partRef) and the importer (an opaque `ActorId`, D-387).
 *
 * **It validates itself, so a malformed command never exists and never reaches the lock** (S4P-8, S4R-6):
 * - package: `RegisterPackage::isPackageId` (the existing Domain rule) → otherwise `\InvalidArgumentException`.
 *   A WELL-FORMED but never submitted id is a valid command: the lock path answers `package-unknown` (G5);
 * - resolutionRef, partRef and the importer's value: the run-input rule, by building the `RunInputs` the run will carry
 *   (`\InvalidArgumentException`). The importer is already an `ActorId`: its own rule refused earlier, where it was built.
 * Governance still applies its own identifier rules when it reads; Organisation imports none of its types (D-460 (c)).
 */
final readonly class ExecuteAttestedImport
{
    public RunInputs $inputs;

    public function __construct(
        public TenantId $organisation,
        public string $package,
        string $resolutionRef,
        string $partRef,
        ActorId $importer,
    ) {
        if (!RegisterPackage::isPackageId($package)) {
            throw new \InvalidArgumentException('A package id matches ^[A-Za-z0-9._-]{1,64}$.');
        }
        $this->inputs = new RunInputs($importer, $resolutionRef, $partRef);
    }
}
