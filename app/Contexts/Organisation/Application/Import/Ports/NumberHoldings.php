<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Domain\Import\NumberHolding;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 (PBDIGIT-433; D-392, D-413; D-457 Q-S5-9 (b); plan Rev 2.1 §5.1 rules 6–7): who holds each of the package's
 * member numbers today, read from ORGANISATION's own person records (S-3; member numbers are Organisation's, D-392).
 * A number not in the result is held by nobody. A failure propagates — it never means "held by nobody".
 */
interface NumberHoldings
{
    /**
     * @return array<array-key, NumberHolding> member number → OwnRecord (created from this package and row) | OtherRecord.
     *         Keyed by the RAW submitted string; PHP stores a decimal-integer string such as "42" as the INTEGER key 42
     *         ("0042" stays a string). Look holdings up by the raw string (`$holdings[$raw]`, as RegisterValidation
     *         does): PHP converts both sides alike. Never compare keys strictly as strings (C1/S5S4-1, D-466).
     */
    public function of(TenantId $organisation, RegisterPackage $package): array;
}
