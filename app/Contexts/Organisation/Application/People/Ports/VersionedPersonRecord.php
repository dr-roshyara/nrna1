<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People\Ports;

use App\Contexts\Organisation\Domain\People\PersonRecord;

/** S-3: a stored person record with its optimistic version (as P2's VersionedTimeZone). */
final readonly class VersionedPersonRecord
{
    public function __construct(public PersonRecord $record, public int $version)
    {
    }
}
