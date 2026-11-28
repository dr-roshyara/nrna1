<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

use App\Contexts\Organisation\Domain\People\PersonRecord;

/** S-3: a command's outcome, with the record's entry E and issued reference R where they exist. */
final readonly class PersonCommandResult
{
    private function __construct(public PersonCommandOutcome $outcome, public ?string $entry, public ?string $personRef)
    {
    }

    public static function of(PersonCommandOutcome $outcome): self
    {
        return new self($outcome, null, null);
    }

    public static function forRecord(PersonCommandOutcome $outcome, PersonRecord $record): self
    {
        return new self($outcome, $record->entry()->value(), $record->personRef()?->value());
    }
}
