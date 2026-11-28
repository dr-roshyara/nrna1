<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\People\Application\Doubles;

use App\Contexts\Organisation\Application\People\Ports\PersonEntryGenerator;
use App\Contexts\Organisation\Domain\People\PersonEntry;

/** S-3 test double: person:0001, person:0002, … */
final class SequencePersonEntryGenerator implements PersonEntryGenerator
{
    private int $n = 0;

    public function next(): PersonEntry
    {
        return PersonEntry::fromString(sprintf('person:%04d', ++$this->n));
    }
}
