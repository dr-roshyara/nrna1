<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** Governance S3-1a (D-294): the reason a fact holds. There is no basis without its reference. */
final readonly class Basis
{
    private function __construct(public BasisKind $kind, private string $reference, private ?ResolutionId $resolution = null, private ?PartId $part = null)
    {
        if (trim($reference) === '') {
            throw new \InvalidArgumentException('A basis names its reference.');
        }
    }

    /** A part of a competent organ's Resolution. */
    public static function resolutionPart(ResolutionId $resolution, PartId $part): self
    {
        return new self(BasisKind::ResolutionPart, $resolution->value() . '/' . $part->value(), $resolution, $part);
    }

    /** S3-1d-2 (D-358): the cited resolution, for a resolution-part basis only (ids are opaque: never parsed from the reference). */
    public function resolutionId(): ?ResolutionId
    {
        return $this->resolution;
    }

    public function partId(): ?PartId
    {
        return $this->part;
    }

    /** The reference: the evidence (registrar record), the citation (rule effect), or "resolution/part" for display. */
    public function reference(): string
    {
        return $this->reference;
    }

    /** The effect of a written rule or decision, e.g. D-145 (a committee ends with its unit). */
    public static function ruleEffect(string $citation): self
    {
        return new self(BasisKind::RuleEffect, $citation);
    }

    /** Recorded by the registrar from evidence (D-148), and open to challenge. */
    public static function registrarRecord(string $evidenceRef): self
    {
        return new self(BasisKind::RegistrarRecord, $evidenceRef);
    }

    public function toString(): string
    {
        return $this->kind->value . ':' . $this->reference;
    }
}
