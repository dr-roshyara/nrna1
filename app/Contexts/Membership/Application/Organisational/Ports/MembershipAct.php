<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Ports;

/**
 * The membership acts an actor may be authorised for, by Governance's act-kind names (D-163, D-208 §2; PBDIGIT-354
 * S2-3a, D-238). Never stored: a fact records the answer's evidence, not the request.
 *
 * - End asks by its kind: `record-resignation` or `record-death`.
 * - **`exclude-member` is absent on purpose:** an exclusion is pushed by Governance with its Resolution part (C-1b,
 *   S2-6). No office exercises it, so Membership never asks for it.
 * - Admission's `place-member(unit)` belongs to Organisation's slice (D-210 note 3).
 */
enum MembershipAct: string
{
    case Admit = 'admit-member';
    case RecordResignation = 'record-resignation';
    case RecordDeath = 'record-death';
    case Renew = 'renew-membership';
    case Suspend = 'suspend-membership';
    case Restore = 'restore-membership';
    /** D-206, D-208 §2 (S2-5a): correct a membership record; recording authority with evidence (pull). */
    case CorrectMembershipRecord = 'correct-membership-record';
    /** D-206, D-208 §2 (S2-5a): void a membership record; recording authority with evidence; reported, challengeable. */
    case VoidMembershipRecord = 'void-membership-record';
    /** D-208 §2.2 (S2-6, D-257): an organ's exclusion; PUSH only, with the Resolution part's competence as evidence. */
    case ExcludeMember = 'exclude-member';
    /** D-208 §2.5 (S2-6, D-206, D-258): annul a membership act, route 1 or 2; PUSH only. */
    case AnnulMembershipAct = 'annul-membership-act';
    /** FWJ S-4 (D-384, D-396, D-439): record a membership from an attested register part; Governance's act name. */
    case RecordAttested = 'record-attested-membership';
}
