<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** Governance S3-1a-3 (Governance completion §3.1): one part of a Resolution: what was decided, when it takes effect, and its competence evaluation. */
final readonly class Part
{
    /** @param array<string, string> $content what was decided */
    private function __construct(public PartId $id, public PartType $type, public array $content, public Day $effectiveOn, public CompetenceEvaluation $evaluation)
    {
        if ($content === []) {
            throw new \InvalidArgumentException('A part states what was decided.');
        }
    }

    /** @param array<string, string> $content */
    public static function of(PartId $id, PartType $type, array $content, Day $effectiveOn, CompetenceEvaluation $evaluation): self
    {
        return new self($id, $type, $content, $effectiveOn, $evaluation);
    }
}
