<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Doubles;

use App\Contexts\Organisation\Application\Calendar\CalendarStoreUnavailable;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationClock;
use App\Contexts\Organisation\Domain\Calendar\Instant;

/** PL-13 P2 test double: the organisation database's clock cannot be read (D-418; plan Rev 2.3 §6 A, I-5). */
final class FailingClock implements OrganisationClock
{
    public int $calls = 0;

    public function now(): Instant
    {
        $this->calls++;

        throw new CalendarStoreUnavailable('clock unavailable (test double)');
    }
}
