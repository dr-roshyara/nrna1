<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\People;

/**
 * S-3 (D-446): the entry E that identifies an Organisation person record — the local entry Identity's IssueReference
 * receives (1–128 non-space characters, Identity's LocalEntryRef shape). Identity stores E in its CENTRAL table, so E
 * never carries the member number, the name or the import origin (D-101; S3P-13): Organisation generates it opaquely.
 * The founding registrar's entry is the fixed `founding:registrar` (D-433 Q-5), adopted, never generated (Q-S3-6).
 */
final readonly class PersonEntry
{
    public const FOUNDING_REGISTRAR = 'founding:registrar';

    private function __construct(private string $value)
    {
        if (preg_match('/^\S{1,128}$/D', $value) !== 1) {
            throw new InvalidPersonValue('A person entry is 1 to 128 non-space characters.');
        }
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    public static function foundingRegistrar(): self
    {
        return new self(self::FOUNDING_REGISTRAR);
    }

    public function isFoundingRegistrar(): bool
    {
        return $this->value === self::FOUNDING_REGISTRAR;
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
