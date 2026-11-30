<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/**
 * S-5 (D-392 (4)(9), D-413; D-457 Q-S5-9 (b); plan Rev 2.1 §5.1 rules 6–7): who holds a member number today, as the
 * Application layer establishes it from S-3 before validation. `OwnRecord` = the person record created from THIS
 * (package, row) (its import origin), so a re-validation after an earlier run does not hold its own work.
 */
enum NumberHolding
{
    case OwnRecord;
    case OtherRecord;
}
