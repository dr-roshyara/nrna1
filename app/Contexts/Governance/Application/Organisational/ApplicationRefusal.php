<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/** Why the application layer refused a command (domain rules refuse with a `Violation`). */
enum ApplicationRefusal: string
{
    case IdempotencyKeyReused = 'idempotency_key_reused';
    case RecordingNotAuthorised = 'recording_not_authorised';
    case DocumentNotFiled = 'document_not_filed';
    case FoundingRegistrarAlreadyRecorded = 'founding_registrar_already_recorded';
    case UnknownOrgan = 'unknown_organ';
    case UnknownPosition = 'unknown_position';
    case UnknownResolution = 'unknown_resolution';
    case IdAlreadyUsed = 'id_already_used';
    case ConcurrentChange = 'concurrent_change';                         // S3-1c (F-1): another write won the race; nothing recorded, retry
    /** D-66, D-145: abolition and the organ's end end terms as rule effects; a caller cannot claim them */
    case ReasonIsARuleEffect = 'reason_is_a_rule_effect';
    /** D-300: the cited resolution part's competence is neither worked out nor asserted (a gap or a contradiction) */
    case CompetenceNotEstablished = 'competence_not_established';
    /** D-301: a joint committee is detached from a unit, or ended, only on a resolution part, never on evidence alone */
    case JointCommitteeNeedsAResolution = 'joint_committee_needs_a_resolution';
}
