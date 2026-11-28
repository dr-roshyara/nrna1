<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\People;

use App\Contexts\Organisation\Application\People\Ports\PersonEntryGenerator;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use Illuminate\Support\Str;

/** S-3 (S3P-13): `person:<uuid>` — opaque, never derived from a number, a name or an origin. */
final class UuidPersonEntryGenerator implements PersonEntryGenerator
{
    public function next(): PersonEntry
    {
        return PersonEntry::fromString('person:' . strtolower((string) Str::uuid()));
    }
}
