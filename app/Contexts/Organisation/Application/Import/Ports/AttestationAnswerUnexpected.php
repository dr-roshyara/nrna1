<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

/**
 * S-5 Step 4 (plan Rev 2.3 §C, §F; S4P-7, S4R-8; D-473 G4): Governance answered something Organisation does not
 * interpret — a reason outside the two listed, an incomplete Found, or (unreachable today, by construction) an outcome
 * case added later. **Fail closed:** thrown, never turned into an answer; it propagates and nothing is recorded for it
 * (plan §F: Fatal).
 */
final class AttestationAnswerUnexpected extends \RuntimeException
{
}
