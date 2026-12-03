<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Organisation\Domain\Import\RowResult;
use App\Contexts\Organisation\Domain\Import\RowWaitingReason;

/**
 * S-5 Step 5, slice 5.1 (PBDIGIT-433; plan Rev 1.4.1 §C.6, §D; D-491, a disclosed S5G-7 list extension): one stored
 * result of a row — final (`RowResult`) or waiting (`RowWaitingReason`) — with the run that wrote it, the step's own
 * refusal or outcome string, E where one exists, and the intent it cites (released or kept; null when none: steps a/b
 * and `changed-since-attestation`). Precedent: `ImportRunRecord`.
 */
final readonly class RowResultRecord
{
    public function __construct(
        public string $row,
        public int $seq,
        public string $runId,
        public RowResult|RowWaitingReason $result,
        public ?string $reason,
        public ?string $entry,
        public ?StoredRowIntent $intent,
    ) {
    }

    public function isFinal(): bool
    {
        return $this->result instanceof RowResult;
    }
}
