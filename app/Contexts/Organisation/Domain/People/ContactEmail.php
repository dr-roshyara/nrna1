<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\People;

/**
 * S-3 (D-101, D-354): the contact address in Organisation's own person record — the address a newsletter is delivered
 * to. Never the login address (Identity's, D-102, D-179); never used to find or link a person (D-75, D-392 (10)).
 */
final readonly class ContactEmail
{
    private function __construct(private string $value)
    {
        if (strlen($value) > 254 || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidPersonValue('A contact e-mail must be a valid address.');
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
