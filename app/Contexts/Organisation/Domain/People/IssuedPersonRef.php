<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\People;

/**
 * S-3 (D-446 Q-S3-4 a): the reference R that Identity issued for this record's entry (32 lower-case hex). Organisation
 * stores it as a reference only — it never resolves R to a Person (only Identity does, context map :373) and never
 * invents one.
 */
final readonly class IssuedPersonRef
{
    private function __construct(private string $value)
    {
        if (preg_match('/^[0-9a-f]{32}$/D', $value) !== 1) {
            throw new InvalidPersonValue('An issued person reference is 32 lower-case hexadecimal characters.');
        }
    }

    public static function fromString(string $value): self
    {
        return new self($value);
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
