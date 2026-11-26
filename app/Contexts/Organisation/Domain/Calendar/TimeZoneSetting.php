<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Calendar;

use App\Contexts\Shared\Domain\ValueObjects\ActorId;

/** PL-13 P1 (plan v4.1 §4.1): one entry of an organisation's time-zone history. Never rewritten (D-369). */
final readonly class TimeZoneSetting
{
    public function __construct(
        public ZoneId $zoneId,
        public Instant $effectiveFrom,
        public ?string $reason,
        public ActorId $recordedBy,
        public Instant $recordedAt,
    ) {
    }
}
