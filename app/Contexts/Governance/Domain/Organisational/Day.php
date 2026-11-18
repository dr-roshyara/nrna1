<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/** Governance S3-1a (D-294): an organisation-local calendar date, as a day ordinal (no clock in the domain). */
final readonly class Day
{
    private function __construct(private int $ordinal)
    {
        if ($ordinal < 0) {
            throw new \InvalidArgumentException('A day ordinal is not negative.');
        }
    }

    public static function of(int $ordinal): self
    {
        return new self($ordinal);
    }

    public function ordinal(): int
    {
        return $this->ordinal;
    }

    public function isBefore(self $other): bool
    {
        return $this->ordinal < $other->ordinal;
    }

    public function equals(self $other): bool
    {
        return $this->ordinal === $other->ordinal;
    }
}
