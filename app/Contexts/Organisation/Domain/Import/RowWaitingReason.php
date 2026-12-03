<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/**
 * S-5 Step 5, slice 5.1 (PBDIGIT-433; plan Rev 1.4.1 §C.7; D-491): the closed set of reasons a row WAITS; a later run
 * executes it again. The string values are stored in `org_import_row_results.result` and never change.
 */
enum RowWaitingReason: string
{
    case PersonStoreUnavailable = 'person-store-unavailable';
    case ReferencePending = 'reference-pending';
    case PersonConcurrentChange = 'person-concurrent-change';
    case AuthorityDate = 'authority-date';
    case AuthorityBoundary = 'authority-boundary';
    case MembershipConcurrentModification = 'membership-concurrent-modification';
    case MembershipRecordTimeUnavailable = 'membership-record-time-unavailable';
    case MembershipUnavailable = 'membership-unavailable';
}
