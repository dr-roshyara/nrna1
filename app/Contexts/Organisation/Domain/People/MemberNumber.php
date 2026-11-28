<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\People;

/**
 * S-3 (D-392, D-413; D-446 Q-S3-1 a): the organisation's own member number — an organisation-local attribute of its
 * person record, NOT a global identifier, a PersonRef, a Membership id, a matching key or authority to merge (D-392).
 * Opaque: 1–64 printable ASCII characters (0x21–0x7E), stored exactly as supplied and compared by exact equality only
 * (case and leading zeros count: "007" ≠ "7"). A syntactically valid number is not thereby reliable (D-392 (9)).
 */
final readonly class MemberNumber
{
    private function __construct(private string $value)
    {
        if (preg_match('/^[\x21-\x7E]{1,64}$/D', $value) !== 1) {
            throw new InvalidPersonValue('A member number is 1 to 64 printable ASCII characters (D-446 Q-S3-1).');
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
