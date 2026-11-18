<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Domain\Organisational\BasisKind;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\Organ;

/**
 * D-301 (F-2 B), within D-296: a JOINT committee (attached to more than one unit on the day of the act) is detached
 * from a unit, or ended, only on a recorded resolution part, whose competence `BasisResolver` then checks (D-300).
 * Evidence alone does not settle it. A committee with one unit may still be recorded from evidence (D-148).
 */
final class JointCommitteeBasis
{
    public static function refusal(Organ $organ, Day $on, BasisInput $basis): ?ApplicationRefusal
    {
        if ($basis->kind !== BasisKind::ResolutionPart && count($organ->attachmentsAt($on)) > 1) {
            return ApplicationRefusal::JointCommitteeNeedsAResolution;
        }

        return null;
    }
}
