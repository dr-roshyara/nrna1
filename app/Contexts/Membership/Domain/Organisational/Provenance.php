<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Domain\Organisational;

/**
 * Why a fact was recorded: a decision, a rule, or an attestation (RA-7).
 *
 * Slice 0 validates structure only. Whether a declaration or authority evidence
 * MUST be present is BD-CONSENT / LQ-1 / DS-4 (Slice 2). Resolution never reads it.
 */
final readonly class Provenance
{
    private function __construct(
        private ProvenanceKind $kind,
        private string $actorOrSource,
        private ?AuthorityEvidence $authorityEvidence,
        private ?string $declarationRef,
        private ?string $ruleRef,
        private ?string $ruleVersion,
        private ?string $importer,
        private ?string $note,
        private ?AttestedCitation $citation = null,
    ) {
        foreach ([$actorOrSource, $declarationRef, $ruleRef, $ruleVersion, $importer] as $value) {
            if ($value !== null && trim($value) === '') {
                throw new \InvalidArgumentException('Provenance fields cannot be empty.');
            }
        }
    }

    public static function decision(string $actor, ?AuthorityEvidence $authorityEvidence = null, ?string $declarationRef = null): self
    {
        return new self(ProvenanceKind::Decision, $actor, $authorityEvidence, $declarationRef, null, null, null, null);
    }

    public static function rule(string $ruleRef, string $ruleVersion): self
    {
        return new self(ProvenanceKind::Rule, $ruleRef, null, null, $ruleRef, $ruleVersion, null, null);
    }

    public static function attested(string $source, string $importer, ?string $note = null): self
    {
        return new self(ProvenanceKind::Attested, $source, null, null, null, null, $importer, $note);
    }

    /**
     * PBDIGIT-401 / FWJ S-4 (D-384, D-397, D-439 T-6): a membership recorded from an attested register part. The cited
     * part is the source; the authority evidence is the answer for `record-attested-membership` (D-396). This
     * provenance on the fact is S-4's import source record (T-6).
     */
    public static function attestedByPart(AttestedCitation $citation, string $importer, AuthorityEvidence $authorityEvidence, ?string $note = null): self
    {
        if (!$authorityEvidence->result()) {
            throw new \InvalidArgumentException('An attested membership rests on an authorisation, never on a refusal (review S4-14).');
        }

        return new self(ProvenanceKind::Attested, $citation->resolutionRef . '/' . $citation->partRef, $authorityEvidence, null, null, null, $importer, $note, $citation);
    }

    /** The attested part cited (S-4); null for every other provenance, including older attested history. */
    public function citation(): ?AttestedCitation
    {
        return $this->citation;
    }

    public function kind(): ProvenanceKind
    {
        return $this->kind;
    }

    /** The deciding actor (decision), the rule (rule) or the source (attested). */
    public function actorOrSource(): string
    {
        return $this->actorOrSource;
    }

    public function authorityEvidence(): ?AuthorityEvidence
    {
        return $this->authorityEvidence;
    }

    public function declarationRef(): ?string
    {
        return $this->declarationRef;
    }

    public function ruleRef(): ?string
    {
        return $this->ruleRef;
    }

    public function ruleVersion(): ?string
    {
        return $this->ruleVersion;
    }

    public function importer(): ?string
    {
        return $this->importer;
    }

    public function note(): ?string
    {
        return $this->note;
    }
}
