<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\People;

/**
 * S-3 (S3P-5; D-446): the caller's idempotency key for creating a person record — the same key always means the same
 * record, so a retry never creates a second record that no matching rule could ever detect (D-392 (10)).
 * 1–128 printable ASCII characters.
 */
final readonly class RecordingKey
{
    private function __construct(private string $value)
    {
        if (preg_match('/^[\x21-\x7E]{1,128}$/D', $value) !== 1) {
            throw new InvalidPersonValue('A recording key is 1 to 128 printable ASCII characters.');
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
