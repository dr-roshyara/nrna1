<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

use App\Contexts\Organisation\Domain\Calendar\CalendarDate;

/**
 * S-5 Step 4 (PBDIGIT-433; plan Rev 2.3 §C, S4P-11; D-473): ONE attested register part, in Organisation's own
 * language, as Governance's published reads (C-1, GB-4) gave it.
 *
 * - The citation (`resolutionRef`, `partRef`) is held as plain strings: the types of the published C-1 contract
 *   (D-460 (c) as read by the Principal, D-473); Organisation imports no Governance identifier type.
 * - The six attested fields are carried **byte for byte**: no trim, no normalisation. Comparing them with the stored
 *   package and snapshot is the pre-checks' job (slice 4.2), never this value's.
 * - `decisionDate` / `effectiveDate` are Organisation calendar dates, converted from Governance day ordinals in
 *   Infrastructure only (the adapter, through Governance's published `GovernanceDays`).
 * - It states what was attested, not that it is authoritative: **found is not authority** (C-2 belongs to Step 5).
 */
final readonly class AttestedPart
{
    private function __construct(
        public string $resolutionRef,
        public string $partRef,
        public string $package,
        public string $packageFingerprint,
        public string $snapshot,
        public string $snapshotFingerprint,
        public string $referenceDate,
        public string $validationVersion,
        public CalendarDate $decisionDate,
        public CalendarDate $effectiveDate,
    ) {
    }

    public static function of(string $resolutionRef, string $partRef, string $package, string $packageFingerprint, string $snapshot,
        string $snapshotFingerprint, string $referenceDate, string $validationVersion, CalendarDate $decisionDate, CalendarDate $effectiveDate): self
    {
        return new self($resolutionRef, $partRef, $package, $packageFingerprint, $snapshot, $snapshotFingerprint, $referenceDate,
            $validationVersion, $decisionDate, $effectiveDate);
    }
}
