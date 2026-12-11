<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\ParticipationRuleAnswer;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\ParticipationRule;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1d-4 (plan 20261123-0904 §3 item 4; K-7 `ParticipationRuleAsAt`; D-161, D-168, D-347, D-357): which participation
 * rule applies in organisation O on day d, as known now.
 *
 * 1. Close, then read the knowledge boundary (S3-1d-1; D-357: the query moment only). Not closed → REFUSED (GQ-2):
 *    an incomplete view must never look like "no written rule, so the default".
 * 2. Closed → the platform default (D-161), labelled (D-168): written organisation rules cannot be recorded before
 *    S3-2, so no stored rule can exist to override it. When S3-2 adds them, this is where they are read.
 * The day comes from the caller (no calendar here; PL-13 serves the callers' "today").
 */
final readonly class ParticipationRuleAsAt
{
    public function __construct(private KnowledgeBoundaryQuery $knowledge)
    {
    }

    public function forOrganisation(TenantId $organisation, Day $day): ParticipationRuleAnswer
    {
        $boundary = $this->knowledge->asKnownNow($organisation);
        if (!$boundary->isClosed()) {
            return ParticipationRuleAnswer::refused($boundary->closedThrough, $day->ordinal(), $boundary->state->value);
        }
        $rule = ParticipationRule::platformDefault();

        // The Domain rule is mapped to the published answer's primitives here (X-2; PBDIGIT-447 G-1b).
        return ParticipationRuleAnswer::answered((int) $boundary->closedThrough, $day->ordinal(), $rule->source, $rule->label,
            $rule->toReceiveNewsletters->value, $rule->toPost->value, $rule->toRead->value);
    }
}
