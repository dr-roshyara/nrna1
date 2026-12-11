<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

use App\Contexts\Governance\Domain\Organisational\ParticipationRule;

/**
 * S3-1d-4: Governance's published K-7 answer (M-TDD-01 rev 4 :64; D-216). Consumers (Communication for the newsletter
 * audience, Deliberation for posting) store it as the rule they acted on.
 *
 * - Answered: `source` and `label` ("platform default (D-161)", D-168), and the standing each act requires, as strings
 *   (`in-force-and-not-suspended` | `belonging`), for the `day` asked.
 * - Refused: `reason` (boundary-not-closed | history-not-kept); no rule at all (GQ-2: never the default by absence).
 * - `closedThrough`: the knowledge boundary read (epoch µs of the organisation database's clock), in both cases.
 */
final readonly class ParticipationRuleAnswer
{
    private function __construct(
        public ?string $reason,
        public ?int $closedThrough,
        public ?int $day,
        public ?string $source = null,
        public ?string $label = null,
        public ?string $toReceiveNewsletters = null,
        public ?string $toPost = null,
        public ?string $toRead = null,
        public ?ParticipationVerdict $verdict = null,   // STEP 0 SCAFFOLD: declared, never set — replaced in GREEN
    ) {
    }

    public static function answered(int $closedThrough, int $day, ParticipationRule $rule): self
    {
        return new self(null, $closedThrough, $day, $rule->source, $rule->label,
            $rule->toReceiveNewsletters->value, $rule->toPost->value, $rule->toRead->value);
    }

    public static function refused(?int $closedThrough, string $reason): self
    {
        return new self($reason, $closedThrough, null);
    }

    public function isAnswered(): bool
    {
        return $this->reason === null;
    }
}
