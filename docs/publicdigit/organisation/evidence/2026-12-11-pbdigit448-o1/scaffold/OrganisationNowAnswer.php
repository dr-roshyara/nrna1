<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/** STEP 0 SCAFFOLD (declarations only; no behaviour) — replaced in GREEN. */
final readonly class OrganisationNowAnswer
{
    private function __construct()
    {
    }

    public static function at(int $epochMicros): self
    {
        return new self();
    }

    public static function refused(CalendarRefusal $refusal): self
    {
        return new self();
    }

    public function isRefused(): bool
    {
        return false;
    }

    public function epochMicros(): ?int
    {
        return null;
    }

    public function refusal(): ?CalendarRefusal
    {
        return null;
    }
}
