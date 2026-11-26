<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar\Ports;

use App\Contexts\Organisation\Domain\Calendar\Instant;

/**
 * PL-13 P1 (plan v4.1 §5, C-1): the application's clock. Each command reads it ONCE and uses that one instant for
 * every timestamp it writes; callers never supply an instant (D-374). No production adapter in P1.
 */
interface OrganisationClock
{
    public function now(): Instant;
}
