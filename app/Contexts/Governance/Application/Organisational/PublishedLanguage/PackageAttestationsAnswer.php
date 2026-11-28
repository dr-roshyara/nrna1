<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

/**
 * GB-4 (PBDIGIT-425; D-397, D-403, D-405, D-407, D-443): the answer of the by-package read. `closedThrough` is the one
 * knowledge boundary it was read at (D-366); `attestations` are listed in a deterministic order (decision day,
 * resolution id, part id) and are empty unless the outcome is `consistent` or `conflicting`. "Consistent" never means
 * "no conflict will ever exist": the answer is as known at its own moment (D-357).
 */
final readonly class PackageAttestationsAnswer
{
    /** @param list<PackageAttestation> $attestations */
    private function __construct(
        public PackageAttestationsOutcome $outcome,
        public ?string $reason,
        public ?int $closedThrough,
        public string $package,
        public array $attestations,
    ) {
    }

    /** @param list<PackageAttestation> $attestations */
    public static function read(int $closedThrough, string $package, array $attestations): self
    {
        $fingerprints = array_unique(array_map(static fn (PackageAttestation $a): string => $a->packageFingerprint, $attestations));
        $outcome = match (true) {
            $attestations === [] => PackageAttestationsOutcome::None,
            count($fingerprints) > 1 => PackageAttestationsOutcome::Conflicting,
            default => PackageAttestationsOutcome::Consistent,
        };

        return new self($outcome, null, $closedThrough, $package, $attestations);
    }

    public static function unknown(?int $closedThrough, string $package, string $reason): self
    {
        return new self(PackageAttestationsOutcome::Unknown, $reason, $closedThrough, $package, []);
    }
}
