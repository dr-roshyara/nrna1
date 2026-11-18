<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/** Command (S3-1b; GTS §6.3): record that a term ended, with its reason (resignation, death, expiry, vacated-by-decision). */
final readonly class EndTenure
{
    public function __construct(
        public string $tenantId,
        public string $positionId,
        public string $tenureId,
        public int $on,
        /** a TenureEndReason value; "abolition" and "organ-ended" are rule effects and are refused (D-66, D-145) */
        public string $reason,
        public BasisInput $basis,
        public string $recorder,
        public string $recordingAuthority,
        /** the day the registrar records this (the fact itself may be older, D-148) */
        public int $recordedOn,
        public string $idempotencyKey,
    ) {
    }

    public function fingerprint(): string
    {
        return Recording::fingerprint('end-tenure', get_object_vars($this));
    }
}
