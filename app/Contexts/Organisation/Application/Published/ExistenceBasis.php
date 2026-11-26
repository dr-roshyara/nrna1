<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/**
 * PL-13 published language (plan v4.1 §6; D-371): the basis of the established-existence date. **Only
 * FoundingEstablished may be presented as "founded on"**; ExistenceEstablished means "existed on" that date.
 */
enum ExistenceBasis: string
{
    case FoundingEstablished = 'founding-established';
    case ExistenceEstablished = 'existence-established';
}
