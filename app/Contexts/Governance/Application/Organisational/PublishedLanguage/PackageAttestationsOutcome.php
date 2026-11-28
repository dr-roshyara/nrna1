<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

/**
 * GB-4 (PBDIGIT-425; D-397, D-405, D-443): the closed outcome set of the by-package read.
 * - `none`: no attestation of the package is recorded (the boundary was closed);
 * - `consistent`: at least one attestation, all with the same package fingerprint (other differences are reported, not
 *   classified, Q-G2);
 * - `conflicting`: different package fingerprints for the same package id (D-397);
 * - `unknown`: with a reason, `boundary-not-closed` (transient) or `basis-not-established` (fail closed).
 */
enum PackageAttestationsOutcome: string
{
    case None = 'none';
    case Consistent = 'consistent';
    case Conflicting = 'conflicting';
    case Unknown = 'unknown';
}
