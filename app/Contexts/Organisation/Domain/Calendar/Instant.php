<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Calendar;

/**
 * PL-13 P1 (plan v4.1 §3, C-4): Organisation's own instant, an integer number of microseconds since
 * 1970-01-01T00:00:00Z. No time zone and no arithmetic. Membership's `Instant` is Membership's type and is not used
 * here (rule A-3); adapters translate at the boundary in later slices.
 */
final readonly class Instant
{
    private function __construct(private int $epochMicros)
    {
    }

    public static function fromEpochMicros(int $epochMicros): self
    {
        return new self($epochMicros);
    }

    public function epochMicros(): int
    {
        return $this->epochMicros;
    }

    public function isBefore(self $other): bool
    {
        return $this->epochMicros < $other->epochMicros;
    }

    public function equals(self $other): bool
    {
        return $this->epochMicros === $other->epochMicros;
    }
}
