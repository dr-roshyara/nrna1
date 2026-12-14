<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/**
 * PL-13 O-1 (PBDIGIT-448; plan Rev 1.5.2 §4, §4a; D-418, D-551, D-552): the organisation's "now" — an INSTANT, in
 * microseconds since 1970-01-01T00:00:00Z, read from the organisation database's clock — or a refusal in the calendar's
 * published vocabulary. An instant is zone-free: it exposes no time zone and no date; a consumer asks the local date of
 * it through `OrganisationCalendarQuery::localDateAt()`. Never `BeforeCalendar` (now() does not consult the zone
 * settings). The `LocalDateAnswer` model; no Domain type crosses.
 */
final readonly class OrganisationNowAnswer
{
    private function __construct(
        private ?int $epochMicros,
        private ?CalendarRefusal $refusal,
    ) {
    }

    public static function at(int $epochMicros): self
    {
        return new self($epochMicros, null);
    }

    public static function refused(CalendarRefusal $refusal): self
    {
        return new self(null, $refusal);
    }

    public function isRefused(): bool
    {
        return $this->refusal !== null;
    }

    public function epochMicros(): ?int
    {
        return $this->epochMicros;
    }

    public function refusal(): ?CalendarRefusal
    {
        return $this->refusal;
    }
}
