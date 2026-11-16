<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Membership\Domain\Organisational\TimePoint;

/**
 * PBDIGIT-354 S2-6 (D-257 §3; C-1b): Governance's competence evaluation of the part, carried as EVIDENCE. Membership
 * never re-evaluates it; it only asks whether the evaluation is one a part may be applied on: an authorisation whose
 * competence was worked out or asserted. Anything else (not authorised, a gap, a contradiction, a role) is not.
 */
final readonly class PushedCompetence
{
    public function __construct(
        public string $outcome,
        public ?CompetenceKind $kind,
        public string $provision,
        public string $provisionVersion,
        public TimePoint $evaluatedFor,
        public Instant $evaluatedAt,
        public string $fingerprint,
    ) {
    }

    public function isApplicable(): bool
    {
        return $this->outcome === 'authorised' && in_array($this->kind, [CompetenceKind::WorkedOut, CompetenceKind::Asserted], true);
    }
}
