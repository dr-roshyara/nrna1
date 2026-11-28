<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

/** S-3 (S3P-6): which store rule refused a save. */
enum PersonRecordConflictKind: string
{
    /** the entry, the recording key or the import origin already has a record */
    case AlreadyRecorded = 'already-recorded';
    /** the member number belongs to another record (D-413) */
    case MemberNumberTaken = 'member-number-taken';
    /** the record changed since it was read */
    case StaleVersion = 'stale-version';
}
