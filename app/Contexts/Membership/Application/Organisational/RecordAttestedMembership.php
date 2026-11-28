<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational;

use App\Contexts\Membership\Domain\Organisational\AttestedCitation;

/**
 * PBDIGIT-401 / FWJ S-4 (D-384, D-389, D-439, D-440): record ONE row of an attested register as a membership fact — not
 * an admission. The caller (later S-5, Organisation's coordinator) supplies:
 * - `effectiveAt`, `recordingDate`: Membership day ordinals (days since 1970-01-01). `recordingDate` is the
 *   CALLER-SUPPLIED recording date (D-439 T-1; as in every Membership act) and the day the authority is evaluated for (T-2);
 * - `initialTermUntil`: the term's end, or null for "no term recorded" (D-390); `initialTermUnlimited` is refused (T-5);
 * - `citation`: the one attested part, with the fingerprints the caller recomputed (D-397, D-398) and the register's
 *   reference date (TD-2; CALLER-SUPPLIED, stored for audit, D-440 (2));
 * - `importer`, `note`: who imported the row, and an optional note (no personal data).
 * The caller must not wrap the call in a transaction: Governance's check refuses to run inside one (review S4-7).
 */
final readonly class RecordAttestedMembership
{
    public function __construct(
        public string $tenantId,
        public string $personRef,
        public string $memberIdIfNew,
        public string $factId,
        public int $effectiveAt,
        public int $recordingDate,
        public ?int $initialTermUntil,
        public bool $initialTermUnlimited,
        public AttestedCitation $citation,
        public string $importer,
        public ?string $note,
        public string $idempotencyKey,
    ) {
    }

    public function fingerprint(): string
    {
        $fields = get_object_vars($this);
        unset($fields['idempotencyKey']);
        $fields['citation'] = get_object_vars($this->citation);

        return 'record-attested:' . hash('sha256', json_encode($fields, JSON_THROW_ON_ERROR));
    }
}
