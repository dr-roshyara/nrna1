<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Calendar;

/**
 * PL-13 P1 (plan v4.1 §3, C-3): a time-zone identifier, non-empty and trimmed. Whether the zone EXISTS is checked by
 * the application through its `ZoneRules` port before any domain call; the domain holds no zone database.
 */
final readonly class ZoneId
{
    private function __construct(private string $value)
    {
    }

    public static function fromString(string $value): self
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            throw new InvalidCalendarValue('A zone id is not empty.');
        }

        return new self($trimmed);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
