<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People\Ports;

use App\Contexts\Organisation\Domain\People\PersonEntry;

/**
 * S-3 (S3P-13): a fresh, opaque entry E for a new person record. Never derived from the member number, the name or the
 * import origin — Identity keeps E in its central table (D-101: kept within the organisation).
 */
interface PersonEntryGenerator
{
    public function next(): PersonEntry;
}
