<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * First-working-journey S-2a-1 (D-400; D-387, D-397 … D-399): what an attest-register-package resolution part attests,
 * as six defined fields of its content (the D-361 EditorDesignation pattern).
 *
 * - `package`, `snapshot`: Organisation's ids of the immutable register package and its validation snapshot
 *   (1–128 characters, no whitespace).
 * - `packageFingerprint`, `snapshotFingerprint`: `sha256:` + 64 lowercase hex (D-398 TD-1). **Governance checks the
 *   format only**: Organisation defines the canonical serialisation and computes both; S-5 recomputes and verifies.
 * - `referenceDate`: ISO `YYYY-MM-DD`, a real calendar date: the date as of which the Organisation declares the
 *   register true (D-398 TD-2). No time zone, no calendar conversion, no comparison with the decision date.
 * - `validationVersion`: the validation rules version (non-empty, no whitespace).
 *
 * Governance holds **no package rows, contacts, member numbers or other personal data** (D-389, D-392). An attest part
 * without all six well-formed fields is refused when recorded (Resolution::record); `fromPart` returns null for it.
 * Recording only: no uniqueness, selection, supersession or withdrawal (D-397, D-399).
 */
final readonly class RegisterAttestation
{
    public const PACKAGE = 'package';
    public const PACKAGE_FINGERPRINT = 'packageFingerprint';
    public const REFERENCE_DATE = 'referenceDate';
    public const SNAPSHOT = 'snapshot';
    public const SNAPSHOT_FINGERPRINT = 'snapshotFingerprint';
    public const VALIDATION_VERSION = 'validationVersion';

    // `D`: `$` is the end of the string, never "before a trailing newline"
    private const IDENTIFIER = '/^\S{1,128}$/D';
    private const FINGERPRINT = '/^sha256:[0-9a-f]{64}$/D';
    private const ISO_DATE = '/^(\d{4})-(\d{2})-(\d{2})$/D';
    private const VERSION = '/^\S+$/D';

    private function __construct(
        public string $package,
        public string $packageFingerprint,
        public string $referenceDate,
        public string $snapshot,
        public string $snapshotFingerprint,
        public string $validationVersion,
    ) {
    }

    /** The attestation stated by an attest-register-package part; null for another part type or an incomplete one. */
    public static function fromPart(Part $part): ?self
    {
        if ($part->type !== PartType::AttestRegisterPackage) {
            return null;
        }
        $value = static fn (string $field): string => (string) ($part->content[$field] ?? '');

        $package = $value(self::PACKAGE);
        $packageFingerprint = $value(self::PACKAGE_FINGERPRINT);
        $referenceDate = $value(self::REFERENCE_DATE);
        $snapshot = $value(self::SNAPSHOT);
        $snapshotFingerprint = $value(self::SNAPSHOT_FINGERPRINT);
        $validationVersion = $value(self::VALIDATION_VERSION);

        if (preg_match(self::IDENTIFIER, $package) !== 1 || preg_match(self::IDENTIFIER, $snapshot) !== 1
            || preg_match(self::FINGERPRINT, $packageFingerprint) !== 1 || preg_match(self::FINGERPRINT, $snapshotFingerprint) !== 1
            || preg_match(self::VERSION, $validationVersion) !== 1 || !self::isCalendarDate($referenceDate)) {
            return null;
        }

        return new self($package, $packageFingerprint, $referenceDate, $snapshot, $snapshotFingerprint, $validationVersion);
    }

    private static function isCalendarDate(string $value): bool
    {
        if (preg_match(self::ISO_DATE, $value, $m) !== 1) {
            return false;
        }

        return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
    }
}
