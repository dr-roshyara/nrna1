<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/** Command (S3-1b; GTS §6.3): record that an office of an organ was created. */
final readonly class CreatePosition
{
    public function __construct(
        public string $tenantId,
        public string $positionId,
        public string $organId,
        public PositionKindInput $kind,
        public bool $exclusive,
        public int $from,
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
        return Recording::fingerprint('create-position', get_object_vars($this));
    }
}
