<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

/** The caller's key for one intended command: a retry with the same key and the same command has no second effect. Scoped per organisation. */
final readonly class IdempotencyKey
{
    private function __construct(private string $value)
    {
        if (trim($value) === '') {
            throw new \InvalidArgumentException('IdempotencyKey cannot be empty.');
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
}
