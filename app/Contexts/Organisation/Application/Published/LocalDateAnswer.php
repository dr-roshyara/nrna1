<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/**
 * PL-13 published language (plan v4.1 §6): the organisation's local calendar date at an instant, or a refusal. It
 * exposes only the date: no time zone. An answer for a FUTURE instant is provisional: a later setting can change it.
 */
final readonly class LocalDateAnswer
{
    private function __construct(
        private ?int $year,
        private ?int $month,
        private ?int $day,
        private ?CalendarRefusal $refusal,
    ) {
    }

    public static function date(int $year, int $month, int $day): self
    {
        return new self($year, $month, $day, null);
    }

    public static function refused(CalendarRefusal $refusal): self
    {
        return new self(null, null, null, $refusal);
    }

    public function isRefused(): bool
    {
        return $this->refusal !== null;
    }

    public function refusal(): ?CalendarRefusal
    {
        return $this->refusal;
    }

    public function year(): ?int
    {
        return $this->year;
    }

    public function month(): ?int
    {
        return $this->month;
    }

    public function day(): ?int
    {
        return $this->day;
    }
}
