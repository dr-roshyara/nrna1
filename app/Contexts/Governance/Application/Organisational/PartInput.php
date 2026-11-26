<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/** One part of a Resolution as recorded: what was decided, when it takes effect, and its competence evaluation. */
final readonly class PartInput
{
    /** @param array<string, string> $content */
    public function __construct(
        public string $partId,
        /** a PartType value: create-office, appoint, end-term, designate-editor, designate-moderator, attest-register-package */
        public string $type,
        public array $content,
        public int $effectiveOn,
        public EvaluationInput $evaluation,
    ) {
    }
}
