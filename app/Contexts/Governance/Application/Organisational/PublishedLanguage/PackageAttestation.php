<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

/**
 * GB-4 (PBDIGIT-425; D-407, D-443 Q-G4): one recorded attestation of a package, as the by-package read publishes it —
 * the citation (resolution and part), the six attested fields and the decision / effective days (Governance ordinals).
 * Nothing else: never the recorder, the recording authority, the sitting date, minutes, evidence, the competence
 * evaluation or personal data.
 */
final readonly class PackageAttestation
{
    public function __construct(
        public string $resolutionRef,
        public string $partRef,
        public string $package,
        public string $packageFingerprint,
        public string $snapshot,
        public string $snapshotFingerprint,
        public string $referenceDate,
        public string $validationVersion,
        public int $decisionDay,
        public int $effectiveDay,
    ) {
    }
}
