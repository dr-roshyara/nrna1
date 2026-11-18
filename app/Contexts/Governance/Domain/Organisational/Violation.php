<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** Governance S3-1a (D-294): the invariants a Governance act may break. Each names its rule. */
enum Violation: string
{
    case OrganNeedsAUnit = 'organ_needs_a_unit';                         // G-I7
    case UnitNotActive = 'unit_not_active';                              // G-I7
    case OtherOrganisation = 'other_organisation';                       // isolation
    case ActiveUnitsMismatch = 'active_units_mismatch';                  // the answer must be for the act's date and organisation
    case AlreadyAttached = 'already_attached';
    case NotAttached = 'not_attached';
    case OrganEnded = 'organ_ended';
    case BeforeEstablishment = 'before_establishment';
    case JointOrganUnitEndUndecided = 'joint_organ_unit_end_undecided';  // D-145 does not decide it: fail closed
}
