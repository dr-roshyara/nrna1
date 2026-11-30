<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/** S-5 (plan Rev 2.1 §5.1, §6.1): one row's outcome; `reason` is null for importable rows, a fixed code otherwise. */
final readonly class RowOutcome
{
    private function __construct(public string $row, public OutcomeKind $kind, public ?string $reason)
    {
    }

    public static function of(string $row, OutcomeKind $kind, ?string $reason): self
    {
        return new self($row, $kind, $reason);
    }
}
