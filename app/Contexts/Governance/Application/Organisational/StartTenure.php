<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/** Command (S3-1b; GTS §6.3): record that a person began holding an office. */
final readonly class StartTenure
{
    public function __construct(
        public string $tenantId,
        public string $positionId,
        public string $tenureId,
        public string $person,
        public int $from,
        /** the end of a fixed term (exclusive), or null */
        public ?int $until,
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
        return Recording::fingerprint('start-tenure', get_object_vars($this));
    }
}
