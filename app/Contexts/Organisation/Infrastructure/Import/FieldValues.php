<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import;

use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsRefused;

/** S5S1-1 (D-458): run-time type checks for fingerprinted fields — a string (or null where allowed), never a coerced scalar. */
final class FieldValues
{
    public static function string(mixed $value, string $field): string
    {
        if (!is_string($value)) {
            throw new JcsRefused("The fingerprinted field '{$field}' is a string.");
        }

        return $value;
    }

    public static function nullableString(mixed $value, string $field): ?string
    {
        return $value === null ? null : self::string($value, $field);
    }
}
