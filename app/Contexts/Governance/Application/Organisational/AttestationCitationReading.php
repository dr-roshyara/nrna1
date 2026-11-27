<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Domain\Organisational\Part;
use App\Contexts\Governance\Domain\Organisational\RegisterAttestation;
use App\Contexts\Governance\Domain\Organisational\Resolution;

/**
 * S-2a-2 (internal; not published): what reading one cited register attestation gave, shared by C-1 and C-2 so that the
 * two never classify a citation differently (plan rev 6, PAF-7, I-13).
 */
final readonly class AttestationCitationReading
{
    private function __construct(
        public KnowledgeBoundary $boundary,
        public ?Resolution $resolution,
        public ?Part $part,
        public ?RegisterAttestation $attestation,
        private bool $unreadable = false,
    ) {
    }

    public static function unknown(KnowledgeBoundary $boundary): self
    {
        return new self($boundary, null, null, null);
    }

    public static function notFound(KnowledgeBoundary $boundary): self
    {
        return new self($boundary, null, null, null);
    }

    /** An attest part is cited, but its stored content does not read as a RegisterAttestation (fail-closed, D-357). */
    public static function unreadable(KnowledgeBoundary $boundary): self
    {
        return new self($boundary, null, null, null, true);
    }

    public function isUnreadable(): bool
    {
        return $this->unreadable;
    }

    public static function found(KnowledgeBoundary $boundary, Resolution $resolution, Part $part, RegisterAttestation $attestation): self
    {
        return new self($boundary, $resolution, $part, $attestation);
    }

    public function isKnown(): bool
    {
        return $this->boundary->isClosed();
    }

    public function isFound(): bool
    {
        return $this->part !== null;
    }
}
