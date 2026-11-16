<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/**
 * PBDIGIT-354 S2-6 (D-248): what Membership did with a part.
 * S2-6b: `held` (a future part waiting outside the ledger, D-246; non-final) and `cancelled` (a held part set aside by
 * an annulment before its date, D-259, D-272; final; the reason names the cancelling part).
 */
enum PushOutcomeStatus: string
{
    case Applied = 'applied';
    case Inapplicable = 'inapplicable';
    case ConflictingDuplicate = 'conflicting-duplicate';
    case Held = 'held';
    case Cancelled = 'cancelled';
}
