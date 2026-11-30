<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import\Jcs;

/** S-5 (plan Rev 2.1 §6.3): a JSON string. Only valid UTF-8 is accepted (never substituted). */
final readonly class JcsString implements JcsNode
{
    private function __construct(public string $value)
    {
    }

    public static function of(string $value): self
    {
        if (!mb_check_encoding($value, 'UTF-8')) {
            throw new JcsRefused('A JCS string must be valid UTF-8.');
        }

        return new self($value);
    }
}
