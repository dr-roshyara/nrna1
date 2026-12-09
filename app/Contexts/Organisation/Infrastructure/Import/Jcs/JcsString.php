<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import\Jcs;

/** S-5 (plan Rev 2.1 §6.3): a JSON string. Only valid UTF-8 is accepted (never substituted). */
final readonly class JcsString implements JcsNode
{
    private function __construct(public string $value)
    {
    }

    /** `mixed`, checked at run time (S5S1-1, D-458): a non-strict caller must not turn 1 or true into "1" */
    public static function of(mixed $value): self
    {
        if (!is_string($value)) {
            throw new JcsRefused('A JCS string is a PHP string; numbers and booleans are outside the restricted subset.');
        }
        if (!mb_check_encoding($value, 'UTF-8')) {
            throw new JcsRefused('A JCS string must be valid UTF-8.');
        }

        return new self($value);
    }
}
