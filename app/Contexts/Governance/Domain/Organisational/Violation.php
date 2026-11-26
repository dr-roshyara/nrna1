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
    // S3-1a-2: Position and Tenure
    case OrganNotActive = 'organ_not_active';
    case WrongOrgan = 'wrong_organ';
    case OrganNotEnded = 'organ_not_ended';
    case PositionAbolished = 'position_abolished';
    case BeforeCreation = 'before_creation';
    case EmptyTenure = 'empty_tenure';
    case DuplicateTenure = 'duplicate_tenure';
    case ExclusiveOfficeOccupied = 'exclusive_office_occupied';          // G-I1
    case TenureNotFound = 'tenure_not_found';
    case TenureAlreadyEnded = 'tenure_already_ended';                    // D-24: never revived
    case VacancyNeedsADecision = 'vacancy_needs_a_decision';             // D-24
    // S3-1a-3: Resolution, Part, CompetenceEvaluation, Correction
    case ResolutionNeedsAPart = 'resolution_needs_a_part';
    case DuplicatePart = 'duplicate_part';
    case PartNotFound = 'part_not_found';
    case AttachmentNotCovering = 'attachment_not_covering';              // asserted: the organ's unit on the decision date
    case SittingMismatch = 'sitting_mismatch';                           // asserted: this Resolution's sitting
    case RecorderMismatch = 'recorder_mismatch';                         // asserted: this Resolution's recorder
    case NothingToCorrect = 'nothing_to_correct';
    case CorrectionNeedsEvidence = 'correction_needs_evidence';          // GC-7
    // D-304: an end, detachment or abolition may not be dated before a fact already recorded
    case LaterFactRecorded = 'later_fact_recorded';
    // B-1 (independent S3-1b review 2026-11-19; correction authorised by the Principal): one unit, one period at a time
    case DuplicateUnit = 'duplicate_unit';                               // a unit listed twice at establishment
    case AttachmentPeriodOverlaps = 'attachment_period_overlaps';        // a new period would overlap a recorded one
    // D-361: a designate-editor part names the person, the series and the unit
    case EditorDesignationIncomplete = 'editor_designation_incomplete';
    // S-2a-1 (D-400, D-398): an attest-register-package part states all six attestation fields, well formed
    case RegisterAttestationIncomplete = 'register_attestation_incomplete';
}
