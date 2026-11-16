<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

/** PBDIGIT-354 S2-6 (D-248): what Membership did with a part. `held` and `cancelled` arrive with S2-6b (D-246, D-259). */
enum PushOutcomeStatus: string
{
    case Applied = 'applied';
    case Inapplicable = 'inapplicable';
    case ConflictingDuplicate = 'conflicting-duplicate';
}
