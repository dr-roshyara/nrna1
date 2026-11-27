<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * First-working-journey S-2a-1 (D-400; D-387, D-397 … D-399): what an attest-register-package resolution part attests,
 * as six defined fields of its content (the D-361 EditorDesignation pattern).
 *
 * - `package`, `snapshot`: Organisation's ids of the immutable register package and its validation snapshot
 *   (1–128 printable ASCII characters 0x21–0x7E: no whitespace, no control or non-ASCII byte; F-1).
 * - `packageFingerprint`, `snapshotFingerprint`: `sha256:` + 64 lowercase hex (D-398 TD-1). **Governance checks the
 *   format only**: Organisation defines the canonical serialisation and computes both; S-5 recomputes and verifies.
 * - `referenceDate`: ISO `YYYY-MM-DD`, a real calendar date: the date as of which the Organisation declares the
 *   register true (D-398 TD-2). No time zone, no calendar conversion, no comparison with the decision date.
 * - `validationVersion`: the validation rules version (non-empty printable ASCII 0x21–0x7E; no maximum length; F-1).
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

    // `D`: `$` is the end of the string, never "before a trailing newline".
    // F-1 (Principal decision 2026-11-26): identifiers and the version are printable ASCII 0x21–0x7E only: no space,
    // no control character, no NUL, no non-ASCII byte (so no Unicode whitespace and no invalid UTF-8); 128 = characters = bytes
    private const IDENTIFIER = '/^[\x21-\x7E]{1,128}$/D';
    private const FINGERPRINT = '/^sha256:[0-9a-f]{64}$/D';
    private const ISO_DATE = '/^(\d{4})-(\d{2})-(\d{2})$/D';
    private const VERSION = '/^[\x21-\x7E]+$/D';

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

    /**
     * S-2a-2 (D-397, D-398): whether this attestation is of exactly this package and snapshot with exactly these
     * fingerprints. Exact string equality only: Governance never computes or normalises a fingerprint, and the
     * reference date is not part of the comparison (TD-2).
     */
    public function attests(string $package, string $packageFingerprint, string $snapshot, string $snapshotFingerprint): bool
    {
        return $this->package === $package
            && $this->packageFingerprint === $packageFingerprint
            && $this->snapshot === $snapshot
            && $this->snapshotFingerprint === $snapshotFingerprint;
    }

    private static function isCalendarDate(string $value): bool
    {
        if (preg_match(self::ISO_DATE, $value, $m) !== 1) {
            return false;
        }

        return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
    }
}
