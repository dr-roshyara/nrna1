<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * Governance S3-1a-2: why a tenure ended (D-157 GTS §4). The end of the holder's MEMBERSHIP is deliberately not a
 * reason: D-24 vacates a seat only by a formal decision.
 */
enum TenureEndReason: string
{
    case Resignation = 'resignation';
    case Death = 'death';                       // D-37: the rules decide when; the Basis carries it
    case Expiry = 'expiry';
    case VacatedByDecision = 'vacated-by-decision';   // D-24: needs a Resolution part
    case Abolition = 'abolition';               // D-66
    case OrganEnded = 'organ-ended';            // D-145
}
