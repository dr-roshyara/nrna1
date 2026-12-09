<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/**
 * PBDIGIT-445 K-4a.2 (plan Rev 2.2 §5 step 6; D-536): the closed list of reasons `MembersOfScopeAsAt` gives no audience.
 * A refusal is never an empty audience (blueprint :185: a refusal means no send, never "not a member").
 */
enum MembersOfScopeRefusal: string
{
    /** K-4a answers the root only (D-354's interim form); units below it await S4. */
    case UnitNotSupported = 'unit-not-supported';
    case CalendarNotEstablished = 'calendar-not-established';
    case CalendarBeforeCalendar = 'calendar-before-calendar';
    case CalendarUnavailable = 'calendar-unavailable';
    /** τ lies beyond what Membership's ledger has closed; the answer carries closedThrough when there is one. */
    case BoundaryNotClosed = 'boundary-not-closed';
    case SourceNotLedger = 'source-not-ledger';
    case CrossOrganisation = 'cross-organisation';
    case PersonStoreUnavailable = 'person-store-unavailable';
}
