<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Calendar\Doubles;

use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationClock;
use App\Contexts\Organisation\Domain\Calendar\Instant;

/**
 * Test double (plan v4.1 §9, F-3): returns a DIFFERENT instant on every call and counts the calls, so a handler that
 * read the clock twice would store two different timestamps and fail the test.
 */
final class IncrementingClock implements OrganisationClock
{
    public int $calls = 0;

    public function __construct(private readonly int $startMicros, private readonly int $stepMicros = 1_000_000)
    {
    }

    public function now(): Instant
    {
        $value = $this->startMicros + $this->calls * $this->stepMicros;
        $this->calls++;

        return Instant::fromEpochMicros($value);
    }
}
