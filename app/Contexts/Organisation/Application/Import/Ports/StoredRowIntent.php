<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Domain\Import\RowIntent;

/**
 * S-5 Step 5, slice 5.1 (PBDIGIT-433; plan Rev 1.4.1 §D; D-491, a disclosed S5G-7 list extension): one stored intent of
 * a row — its id, the run that froze it, and whether it was released (by an S-4 refusal). Precedent: `ImportRunRecord`.
 */
final readonly class StoredRowIntent
{
    public function __construct(
        public string $intentId,
        public string $row,
        public string $runId,
        public RowIntent $intent,
        public bool $released,
    ) {
    }
}
