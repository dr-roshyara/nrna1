<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import\Jcs;

/**
 * S-5 (PBDIGIT-433; D-398 TD-1; D-457 Q-S5-7 (a); plan Rev 2.1 §6.3; caveat B): **RFC 8785 for a restricted subset** —
 * objects, arrays, strings and null, with printable-ASCII member names. Never claimed as unrestricted JCS: numbers and
 * booleans have no node type, so ECMAScript number serialisation (RFC 8785 §3.2.2.3) never arises.
 *
 * - Objects: members sorted by name (byte order = UTF-16 order for ASCII), `{"name":value,…}`, no whitespace.
 * - Arrays: element order kept, `[a,b]`, no whitespace.
 * - Strings: ECMAScript JSON.stringify escaping — `"`, `\`, \b \t \n \f \r, other U+0000–U+001F as lower-case `\u00xx`;
 *   everything else literal (`/`, DEL, U+2028, U+2029, supplementary-plane characters). PHP's json_encode gives exactly
 *   that with the flags below; JSON_INVALID_UTF8_SUBSTITUTE is never used, so invalid UTF-8 throws.
 * - No Unicode normalisation (RFC 8785 performs none).
 */
final class Jcs
{
    private const STRING_FLAGS = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_LINE_TERMINATORS | JSON_THROW_ON_ERROR;

    public static function serialise(JcsNode $node): string
    {
        return match (true) {
            $node instanceof JcsNull => 'null',
            $node instanceof JcsString => self::string($node->value),
            $node instanceof JcsArray => '[' . implode(',', array_map(self::serialise(...), $node->items)) . ']',
            $node instanceof JcsObject => '{' . implode(',', array_map(
                static fn (array $m): string => self::string($m[0]) . ':' . self::serialise($m[1]),
                $node->members,
            )) . '}',
            default => throw new JcsRefused('Unknown JCS node: ' . $node::class),
        };
    }

    private static function string(string $value): string
    {
        try {
            return json_encode($value, self::STRING_FLAGS);
        } catch (\JsonException $e) {
            throw new JcsRefused('A JCS string must be valid UTF-8.', 0, $e);
        }
    }
}
