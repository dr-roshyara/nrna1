<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * Governance S3-1a-3 (Governance completion §3.3; GC-7): a correction of a Resolution's RECORD to match the evidence,
 * e.g. a mistyped sitting date or a wrongly cited article. It references the original, which stays visible. It cannot
 * express a change of what was decided (type, content, effective date, decider, outcome): that needs a new decision. A
 * corrected citation yields a new evaluation **alongside** the original.
 */
final readonly class Correction
{
    /**
     * @param array<string, CompetenceEvaluation> $evaluations part id => the evaluation recorded alongside
     * @param list<string> $evidence
     */
    public function __construct(
        public CorrectionId $id,
        public ResolutionId $target,
        public ?SittingRef $correctedSitting,
        private array $evaluations,
        public array $evidence,
        public PersonRef $recorder,
        public PositionId $recordingAuthority,
    ) {
    }

    public function evaluationAlongside(PartId $part): ?CompetenceEvaluation
    {
        return $this->evaluations[$part->value()] ?? null;
    }
}
