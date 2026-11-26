<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Published;

/**
 * PL-13 published language (plan v4.1 §6; D-371): the organisation's established-existence date and its basis, or a
 * refusal. It exposes no evidence reference, conflict declaration, actor or recording time; those stay with
 * Organisation's record. The evidence behind it is referenced, never verified, by the platform (D-148, D-372).
 */
final readonly class EstablishedExistenceAnswer
{
    private function __construct(
        private ?int $year,
        private ?int $month,
        private ?int $day,
        private ?ExistenceBasis $basis,
        private ?CalendarRefusal $refusal,
    ) {
    }

    public static function established(int $year, int $month, int $day, ExistenceBasis $basis): self
    {
        return new self($year, $month, $day, $basis, null);
    }

    public static function refused(CalendarRefusal $refusal): self
    {
        return new self(null, null, null, null, $refusal);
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

    public function basis(): ?ExistenceBasis
    {
        return $this->basis;
    }
}
