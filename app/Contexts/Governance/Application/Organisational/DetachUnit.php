<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/** Command (S3-1b; GTS §6.3; D-296): record that an organ was detached from a unit. Detaching its last unit ends it (D-145). */
final readonly class DetachUnit
{
    public function __construct(
        public string $tenantId,
        public string $organId,
        public string $unitId,
        public int $on,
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
        return Recording::fingerprint('detach-unit', get_object_vars($this));
    }
}
