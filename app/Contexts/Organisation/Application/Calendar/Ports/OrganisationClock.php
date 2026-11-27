<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar\Ports;

use App\Contexts\Organisation\Application\Calendar\CalendarStoreUnavailable;
use App\Contexts\Organisation\Domain\Calendar\Instant;

/**
 * PL-13 P1 (plan v4.1 §5, C-1), corrected by PL-13 P2 to D-418: **the organisation database's clock**, never the
 * application server's clock. Each command reads it ONCE and uses that one instant for every timestamp it writes;
 * callers never supply an instant (D-374). Production adapter: `Infrastructure\Calendar\OrganisationDatabaseClock`.
 */
interface OrganisationClock
{
    /** @throws CalendarStoreUnavailable when the organisation database's clock cannot be read */
    public function now(): Instant;
}
