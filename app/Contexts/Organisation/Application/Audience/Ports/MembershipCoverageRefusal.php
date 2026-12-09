<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Audience\Ports;

/**
 * PBDIGIT-445 K-4a.1 (plan Rev 2.2 §5; D-539): why Membership did not answer — one case per C2 refusal, no more.
 * - BoundaryNotClosed: τ lies beyond what the ledger has closed (the reading carries closedThrough when there is one);
 * - SourceNotLedger: Membership's ledger is not the source of truth for this organisation now;
 * - CrossOrganisation: the call was not made inside a routed operation for this organisation.
 */
enum MembershipCoverageRefusal
{
    case BoundaryNotClosed;
    case SourceNotLedger;
    case CrossOrganisation;
}
