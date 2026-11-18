<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/** Command (S3-1b; GTS §6.3): record that an organ was established, attached to units of this organisation active on that day. */
final readonly class EstablishOrgan
{
    public function __construct(
        public string $tenantId,
        public string $organId,
        /** @var list<string> unit ids of this organisation, as Organisation reports them (D-276, D-280) */
        public array $unitIds,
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
        return Recording::fingerprint('establish-organ', get_object_vars($this));
    }
}
