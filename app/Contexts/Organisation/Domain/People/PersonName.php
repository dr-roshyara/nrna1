<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\People;

/** S-3 (TC-8; D-446 Q-S3-3 ii): a person's name as supplied — optional on the record; when given, trimmed, 1–200 characters. */
final readonly class PersonName
{
    private string $value;

    private function __construct(string $value)
    {
        $trimmed = trim($value);
        if ($trimmed === '' || mb_strlen($trimmed) > 200) {
            throw new InvalidPersonValue('A name is 1 to 200 characters after trimming.');
        }
        $this->value = $trimmed;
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
