<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * S3-1d-4 (K-7; D-161, D-168, D-347): the participation rule that applies in an organisation. An organisation's
 * written rule would override it (D-168), but written rules can only be recorded from S3-2; until then the only rule
 * is the PLATFORM DEFAULT, always labelled as such:
 * members in force and not suspended may post and receive newsletters; lapsed and suspended members may still read the
 * forums they belong to (D-161). The rule itself is unchanged here (D-347 decides where it is built, not a new policy).
 */
final readonly class ParticipationRule
{
    private function __construct(
        public string $source,
        public string $label,
        public StandingRequirement $toReceiveNewsletters,
        public StandingRequirement $toPost,
        public StandingRequirement $toRead,
    ) {
    }

    public static function platformDefault(): self
    {
        return new self(
            'platform-default-d161',
            'platform default (D-161)',
            StandingRequirement::InForceAndNotSuspended,
            StandingRequirement::InForceAndNotSuspended,
            StandingRequirement::Belonging,
        );
    }
}
