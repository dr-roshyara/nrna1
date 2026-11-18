<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * Governance S3-1a-3 (D-157 GTS §3; Governance completion §3.1): the competence evaluation of ONE Resolution part,
 * fixed once recorded (GD-1). It is evaluated on the decision date (D-12).
 *
 * - **Asserted** (the normal case in release 1) cannot exist without its four elements: the provision cited (in a rules
 *   document on file, with version and fingerprint); the sitting; the recorder and their recording authority; and the
 *   organ's attachment to a covering unit.
 * - **GC-8:** `ruleRef()` and `policyVersion()` are retrievable for every kind.
 * - Only worked out and asserted authorise. Gap declared and contradiction are diagnostics.
 */
final readonly class CompetenceEvaluation
{
    /** @param array<string, string> $conditions */
    private function __construct(
        public CompetenceKind $kind,
        private string $ruleRefValue,
        private string $policyVersionValue,
        public ?RuleCitation $citation = null,
        public ?SittingRef $sitting = null,
        public ?PersonRef $recorder = null,
        public ?PositionId $recordingAuthority = null,
        public ?UnitRef $attachment = null,
        public array $conditions = [],
        public ?string $diagnostic = null,
    ) {
        if (trim($ruleRefValue) === '' || trim($policyVersionValue) === '') {
            throw new \InvalidArgumentException('A competence evaluation names its rule and policy version.');
        }
        if ($diagnostic !== null && trim($diagnostic) === '') {
            throw new \InvalidArgumentException('A diagnostic is not empty.');
        }
    }

    /** @param array<string, string> $conditions the evaluated conditions of a structured grant */
    public static function workedOut(string $grantProvision, string $grantVersion, array $conditions): self
    {
        return new self(CompetenceKind::WorkedOut, $grantProvision, $grantVersion, conditions: $conditions);
    }

    public static function asserted(RuleCitation $citation, SittingRef $sitting, PersonRef $recorder, PositionId $recordingAuthority, UnitRef $attachment): self
    {
        return new self(CompetenceKind::Asserted, $citation->provision, $citation->documentVersion, $citation, $sitting, $recorder, $recordingAuthority, $attachment);
    }

    public static function gapDeclared(string $ruleRef, string $policyVersion, string $diagnostic): self
    {
        return new self(CompetenceKind::GapDeclared, $ruleRef, $policyVersion, diagnostic: $diagnostic);
    }

    public static function contradiction(string $ruleRef, string $policyVersion, string $diagnostic): self
    {
        return new self(CompetenceKind::Contradiction, $ruleRef, $policyVersion, diagnostic: $diagnostic);
    }

    public function ruleRef(): string
    {
        return $this->ruleRefValue;
    }

    public function policyVersion(): string
    {
        return $this->policyVersionValue;
    }

    public function isAuthorising(): bool
    {
        return $this->kind === CompetenceKind::WorkedOut || $this->kind === CompetenceKind::Asserted;
    }

    /** GC-7: the SAME evaluation with a corrected citation, as a new record alongside the original (never re-run). */
    public function withCorrectedCitation(RuleCitation $citation): self
    {
        return new self($this->kind, $citation->provision, $citation->documentVersion, $citation, $this->sitting, $this->recorder,
            $this->recordingAuthority, $this->attachment, $this->conditions, $this->diagnostic);
    }
}
