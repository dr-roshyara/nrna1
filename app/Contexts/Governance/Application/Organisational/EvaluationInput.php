<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Governance\Domain\Organisational\CompetenceKind;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\RuleCitation;
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * A part's competence evaluation as the registrar records it (GTS §3). For **asserted**, the sitting, recorder and
 * recording authority are NOT supplied here: they are the Resolution's own, so they cannot disagree.
 */
final readonly class EvaluationInput
{
    /** @param array<string, string> $conditions */
    private function __construct(
        public CompetenceKind $kind,
        public string $ruleRef,
        public string $version,
        public ?string $fingerprint = null,
        public ?string $attachmentUnitId = null,
        public array $conditions = [],
        public ?string $diagnostic = null,
    ) {
    }

    /** @param array<string, string> $conditions */
    public static function workedOut(string $grantProvision, string $grantVersion, array $conditions): self
    {
        return new self(CompetenceKind::WorkedOut, $grantProvision, $grantVersion, conditions: $conditions);
    }

    /** The cited provision, its rules-document version (on file) and fingerprint, and the organ's unit it covers. */
    public static function asserted(string $provision, string $documentVersion, string $fingerprint, string $attachmentUnitId): self
    {
        return new self(CompetenceKind::Asserted, $provision, $documentVersion, $fingerprint, $attachmentUnitId);
    }

    public static function gapDeclared(string $ruleRef, string $policyVersion, string $diagnostic): self
    {
        return new self(CompetenceKind::GapDeclared, $ruleRef, $policyVersion, diagnostic: $diagnostic);
    }

    public static function contradiction(string $ruleRef, string $policyVersion, string $diagnostic): self
    {
        return new self(CompetenceKind::Contradiction, $ruleRef, $policyVersion, diagnostic: $diagnostic);
    }

    public function toDomain(TenantId $organisation, SittingRef $sitting, PersonRef $recorder, PositionId $recordingAuthority): CompetenceEvaluation
    {
        return match ($this->kind) {
            CompetenceKind::Asserted => CompetenceEvaluation::asserted(RuleCitation::of($this->ruleRef, $this->version, (string) $this->fingerprint), $sitting,
                $recorder, $recordingAuthority, UnitRef::of($organisation->value(), (string) $this->attachmentUnitId)),
            CompetenceKind::WorkedOut => CompetenceEvaluation::workedOut($this->ruleRef, $this->version, $this->conditions),
            CompetenceKind::GapDeclared => CompetenceEvaluation::gapDeclared($this->ruleRef, $this->version, (string) $this->diagnostic),
            CompetenceKind::Contradiction => CompetenceEvaluation::contradiction($this->ruleRef, $this->version, (string) $this->diagnostic),
        };
    }
}
