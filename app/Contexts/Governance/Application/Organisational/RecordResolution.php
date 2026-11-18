<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/** Command (S3-1b-3; GTS §6.3): the registrar records an organ's decision, with its sitting, evidence and parts. */
final readonly class RecordResolution
{
    /**
     * @param list<string> $procedureEvidence
     * @param list<PartInput> $parts
     */
    public function __construct(
        public string $tenantId,
        public string $resolutionId,
        public string $organId,
        public string $sittingRef,
        public int $sittingDate,
        public string $sittingEvidenceRef,
        public int $decisionDate,
        public array $procedureEvidence,
        public array $parts,
        public string $recorder,
        public string $recordingAuthority,
        public int $recordedOn,
        public string $idempotencyKey,
    ) {
    }

    public function fingerprint(): string
    {
        return Recording::fingerprint('record-resolution', get_object_vars($this));
    }
}
