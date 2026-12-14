<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

use App\Contexts\Governance\Domain\Organisational\StandingRequirement;

/**
 * S3-1d-4: Governance's published K-7 answer (M-TDD-01 rev 4 :64; D-216). Consumers (Communication for the newsletter
 * audience, Deliberation for posting) store it as the rule they acted on.
 *
 * - `verdict` (S3-1d G-1, PBDIGIT-447; D-368 F5): `answered` or `refused` — explicit, never inferred from nulls.
 * - Answered: `source` and `label` ("platform default (D-161)", D-168), and the standing each act requires, as strings
 *   (`in-force-and-not-suspended` | `belonging`), for the `day` asked.
 * - Refused: `reason` (`boundary-not-closed`: the knowledge boundary has not reached the moment of the question) and
 *   the `day` asked (F5); no rule at all (GQ-2: never the default by absence).
 * - `closedThrough`: the knowledge boundary read (epoch µs of the organisation database's clock), in both cases.
 *
 * **The standing labels and Membership's facts (D-368 F6; D-551 Q-G1-2 (a)).** The labels stay D-161's. They name a
 * requirement; Governance computes no standing. Two owners' facts travel through one channel, Organisation's K-4, which
 * does not merge them (revision 1.3 §18.1, CH-32); the consumer computes:
 * - `in-force-and-not-suspended` = the consumer-computed `InForceUnrestricted` (in force and not suspended on the day,
 *   from Membership's C1/C2 in-force and suspension intervals, forwarded unchanged by K-4);
 * - `belonging` = the person belongs to the unit on the day — Organisation's belonging fact (K-4/T-2), which counts only
 *   while a membership covers them (I-6), including lapsed and suspended members (D-161: they can still read).
 * **The rule carries standing only. For newsletters, belonging and scope (which unit's members) are applied by the
 * consumer through K-4's scope**, never by this answer.
 *
 * The published factories take primitives only (X-2; parameter names match the properties, RC-8), so a consumer's test
 * double can build either answer; each standing is validated against D-161's values (an unknown one is a programming
 * error). Named additive change "S3-1d G-1 (PBDIGIT-447)": `verdict`, and the day in a refusal (the two factory
 * signatures changed; their only caller is `ParticipationRuleAsAt`).
 */
final readonly class ParticipationRuleAnswer
{
    private function __construct(
        public ParticipationVerdict $verdict,
        public ?string $reason,
        public ?int $closedThrough,
        public int $day,
        public ?string $source = null,
        public ?string $label = null,
        public ?string $toReceiveNewsletters = null,
        public ?string $toPost = null,
        public ?string $toRead = null,
    ) {
    }

    public static function answered(int $closedThrough, int $day, string $source, string $label, string $toReceiveNewsletters, string $toPost, string $toRead): self
    {
        foreach ([$toReceiveNewsletters, $toPost, $toRead] as $standing) {
            if (StandingRequirement::tryFrom($standing) === null) {
                throw new \InvalidArgumentException('Unknown standing requirement (D-161 values only).');
            }
        }

        return new self(ParticipationVerdict::Answered, null, $closedThrough, $day, $source, $label, $toReceiveNewsletters, $toPost, $toRead);
    }

    public static function refused(?int $closedThrough, int $day, string $reason): self
    {
        return new self(ParticipationVerdict::Refused, $reason, $closedThrough, $day);
    }

    public function isAnswered(): bool
    {
        return $this->verdict === ParticipationVerdict::Answered;
    }
}
