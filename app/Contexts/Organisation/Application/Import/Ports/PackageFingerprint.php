<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;

/**
 * S-5 (PBDIGIT-433; D-398 TD-1; D-457; plan Rev 2.1 §6.6; S5S1-7): Organisation's fingerprints of a package and of its
 * snapshot — `sha256:` + 64 lower-case hex digits over the restricted-RFC 8785 bytes of the closed schemas. The SAME
 * implementation serves submission and execution (recompute). Speaks Domain types only (never Infrastructure).
 */
interface PackageFingerprint
{
    public function package(RegisterPackage $package): string;

    public function snapshot(ValidationSnapshot $snapshot): string;
}
