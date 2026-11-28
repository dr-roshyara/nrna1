<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Domain\Organisational;

/**
 * PBDIGIT-401 / FWJ S-4 (D-397, D-398, D-439 T-6): the ONE attested register part a recorded membership rests on —
 * the resolution, the part, the package with its fingerprint, the snapshot with its fingerprint. Membership's own value:
 * opaque references and `sha256:` fingerprints, validated for form only; what they mean is the attesting side's.
 * A membership cites exactly one part (D-397); the fingerprints are the ones the caller recomputed (D-398).
 */
final readonly class AttestedCitation
{
    private const FINGERPRINT = '/^sha256:[0-9a-f]{64}$/D';

    private function __construct(
        public string $resolutionRef,
        public string $partRef,
        public string $package,
        public string $packageFingerprint,
        public string $snapshot,
        public string $snapshotFingerprint,
        /** D-440 (2): the day the register was declared true as of (TD-2), in Membership days; CALLER-SUPPLIED, stored for audit */
        public int $registerReferenceDate,
    ) {
        foreach ([$resolutionRef, $partRef, $package, $snapshot] as $ref) {
            if (trim($ref) === '' || $ref !== trim($ref)) {
                throw new \InvalidArgumentException('An attested citation names its resolution, part, package and snapshot.');
            }
        }
        foreach ([$packageFingerprint, $snapshotFingerprint] as $fingerprint) {
            if (preg_match(self::FINGERPRINT, $fingerprint) !== 1) {
                throw new \InvalidArgumentException('An attested citation carries sha256 fingerprints (sha256:<64 lowercase hex>).');
            }
        }
    }

    public static function of(string $resolutionRef, string $partRef, string $package, string $packageFingerprint, string $snapshot, string $snapshotFingerprint, int $registerReferenceDate): self
    {
        return new self($resolutionRef, $partRef, $package, $packageFingerprint, $snapshot, $snapshotFingerprint, $registerReferenceDate);
    }

    public function equals(?self $other): bool
    {
        return $other !== null && $this->resolutionRef === $other->resolutionRef && $this->partRef === $other->partRef
            && $this->package === $other->package && $this->packageFingerprint === $other->packageFingerprint
            && $this->snapshot === $other->snapshot && $this->snapshotFingerprint === $other->snapshotFingerprint
            && $this->registerReferenceDate === $other->registerReferenceDate;
    }
}
