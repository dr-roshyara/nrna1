<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

use App\Contexts\Organisation\Domain\Calendar\CalendarDate;

/**
 * S-5 Step 5, slice 5.1 (PBDIGIT-433; plan Rev 1.4.1 §C.3; D-491): the WRITE-AHEAD INTENT of one row — the full S-4
 * command in Organisation's own language, frozen once before it is sent, and resent verbatim until S-4 answers.
 *
 * - The values are carried byte for byte. Only their FORM is checked (references non-blank and unpadded, as S-4's
 *   `AttestedCitation` checks; citation fingerprints `sha256:<64 lowercase hex>`; the reference date an ISO calendar
 *   date). It decides no business rule.
 * - `recorderFingerprint` is S-4's own command fingerprint, computed by the adapter at freeze (`<label>:<64 hex>`, e.g.
 *   `record-attested:…`), so it is checked for that form, not for `sha256:`.
 * - `initialTermUnlimited` is always false and `note` always null (plan §C.3; S-4 refuses an unlimited term, T-5).
 * - The citation is exactly the part the C-1 read returned (R42-5). A kept intent's citation and importer govern its
 *   row on every later run (S5V-3).
 */
final readonly class RowIntent
{
    private const FINGERPRINT = '/^sha256:[0-9a-f]{64}$/D';
    private const RECORDER_FINGERPRINT = '/^[a-z][a-z-]*:[0-9a-f]{64}$/D';

    private function __construct(
        public string $personRef,
        public string $memberIdIfNew,
        public string $factId,
        public CalendarDate $effectiveAt,
        public ?CalendarDate $initialTermUntil,
        public CalendarDate $recordingDate,
        public string $resolutionRef,
        public string $partRef,
        public string $package,
        public string $packageFingerprint,
        public string $snapshot,
        public string $snapshotFingerprint,
        public string $referenceDate,
        public string $importer,
        public string $idempotencyKey,
        public string $recorderFingerprint,
    ) {
        foreach ([$personRef, $memberIdIfNew, $factId, $resolutionRef, $partRef, $package, $snapshot, $importer, $idempotencyKey] as $value) {
            if ($value === '' || $value !== trim($value)) {
                throw new \InvalidArgumentException('An import intent names every reference without blanks or padding.');
            }
        }
        foreach ([$packageFingerprint, $snapshotFingerprint] as $fingerprint) {
            if (preg_match(self::FINGERPRINT, $fingerprint) !== 1) {
                throw new \InvalidArgumentException('An import intent cites sha256 fingerprints (sha256:<64 lowercase hex>).');
            }
        }
        if (preg_match(self::RECORDER_FINGERPRINT, $recorderFingerprint) !== 1) {
            throw new \InvalidArgumentException('An import intent carries the recorder fingerprint as <label>:<64 lowercase hex>.');
        }
        if (IsoDate::parse($referenceDate) === null) {
            throw new \InvalidArgumentException('An import intent carries the register reference date as an ISO calendar date.');
        }
    }

    public static function of(
        string $personRef,
        string $memberIdIfNew,
        string $factId,
        CalendarDate $effectiveAt,
        ?CalendarDate $initialTermUntil,
        CalendarDate $recordingDate,
        string $resolutionRef,
        string $partRef,
        string $package,
        string $packageFingerprint,
        string $snapshot,
        string $snapshotFingerprint,
        string $referenceDate,
        string $importer,
        string $idempotencyKey,
        string $recorderFingerprint,
    ): self {
        return new self($personRef, $memberIdIfNew, $factId, $effectiveAt, $initialTermUntil, $recordingDate, $resolutionRef,
            $partRef, $package, $packageFingerprint, $snapshot, $snapshotFingerprint, $referenceDate, $importer, $idempotencyKey,
            $recorderFingerprint);
    }

    /** Always false: S-5 never sends an unlimited initial term (plan §C.3). */
    public function initialTermUnlimited(): bool
    {
        return false;
    }

    /** Always null: S-5 sends no note (parent plan §6.1 step 1). */
    public function note(): ?string
    {
        return null;
    }
}
