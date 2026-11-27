<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

/**
 * PBDIGIT-420 GB-1 (D-431 G-2; D-398 TD-1): a document's fingerprint, `sha256:` followed by 64 lowercase hexadecimal
 * characters. Computed from the bytes (`ofBytes`); a fingerprint given by someone else (`fromString`) is only ever
 * COMPARED with a computed one, never trusted.
 */
final readonly class DocumentFingerprint
{
    private const FORMAT = '/^sha256:[0-9a-f]{64}$/';

    private function __construct(private string $value)
    {
    }

    public static function ofBytes(string $bytes): self
    {
        return new self('sha256:' . hash('sha256', $bytes));
    }

    public static function fromString(string $value): self
    {
        if (preg_match(self::FORMAT, $value) !== 1) {
            throw new \InvalidArgumentException('A document fingerprint is "sha256:" followed by 64 lowercase hexadecimal characters (D-398 TD-1).');
        }

        return new self($value);
    }

    public function equals(self $other): bool
    {
        return hash_equals($this->value, $other->value);
    }

    public function value(): string
    {
        return $this->value;
    }
}
