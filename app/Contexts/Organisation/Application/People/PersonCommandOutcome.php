<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

/** S-3 (D-446; plan Rev 2 §5.3): the closed set of outcomes of the person-record commands. */
enum PersonCommandOutcome: string
{
    case Recorded = 'recorded';
    case RecordedReferencePending = 'recorded-reference-pending';
    case AlreadyRecorded = 'already-recorded';
    case MemberNumberHeldByAnotherRecord = 'member-number-held-by-another-record';
    case InvalidInput = 'invalid-input';
    case StoreUnavailable = 'store-unavailable';
    case Issued = 'issued';
    case AlreadyIssued = 'already-issued';
    case NoSuchRecord = 'no-such-record';
    case IdentityUnavailable = 'identity-unavailable';
    case Set = 'set';
    case Unchanged = 'unchanged';
    case NotPermittedForThisRecord = 'not-permitted-for-this-record';
    case ConcurrentChange = 'concurrent-change';
    case Assigned = 'assigned';
    case RecordAlreadyHasANumber = 'record-already-has-a-number';
    case Adopted = 'adopted';
    case AdoptedReferencePending = 'adopted-reference-pending';
    case AlreadyAdopted = 'already-adopted';
}
