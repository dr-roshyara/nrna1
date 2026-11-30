<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

/**
 * S-5 (plan Rev 2.1 §6.1): one row's validation outcome exactly as fingerprinted; `reason` is always present (null when
 * none). S5S1-1 (D-458): checked at run time, never coerced from a non-strict caller.
 */
final readonly class SnapshotOutcomeFields
{
    public string $row;
    public string $outcome;
    public ?string $reason;

    public function __construct(mixed $row, mixed $outcome, mixed $reason)
    {
        $this->row = FieldValues::string($row, 'row');
        $this->outcome = FieldValues::string($outcome, 'outcome');
        $this->reason = FieldValues::nullableString($reason, 'reason');
    }
}
