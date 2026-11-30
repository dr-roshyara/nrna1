<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\Import\Jcs;

/**
 * S-5 (plan Rev 2.1 §6.3): a JSON object, held as an ORDERED LIST of (name, node) pairs — never a PHP associative array,
 * whose keys PHP would turn into integers ("0", "10") and whose emptiness could not be told from an empty list.
 *
 * Member names are restricted to printable ASCII (U+0020 … U+007E): for those, RFC 8785's UTF-16 code-unit ordering is
 * byte order. Any other name (non-ASCII, a control character, empty) is refused rather than sorted wrongly; so are
 * duplicate names.
 */
final readonly class JcsObject implements JcsNode
{
    /** @param list<array{0: string, 1: JcsNode}> $members sorted by name (byte order) */
    private function __construct(public array $members)
    {
    }

    /** @param list<array{0: string, 1: JcsNode}> $members in any order */
    public static function of(array $members): self
    {
        $seen = [];
        $list = [];
        foreach ($members as $member) {
            // S5S1-3 (D-458): exactly a [name, node] pair, or JcsRefused — never a PHP warning
            if (!is_array($member) || !array_is_list($member) || count($member) !== 2) {
                throw new JcsRefused('A JCS member is exactly a [name, node] pair.');
            }
            [$name, $node] = $member;
            if (!is_string($name) || preg_match('/^[\x20-\x7E]+$/D', $name) !== 1) {
                throw new JcsRefused('A JCS member name is printable ASCII (the restricted subset).');
            }
            if (!$node instanceof JcsNode) {
                throw new JcsRefused("The JCS member '{$name}' is not a JCS node.");
            }
            if (isset($seen["\0" . $name])) {   // the NUL prefix keeps numeric-looking names as string keys
                throw new JcsRefused("The JCS member name '{$name}' is duplicated.");
            }
            $seen["\0" . $name] = true;
            $list[] = [$name, $node];
        }
        usort($list, static fn (array $a, array $b): int => strcmp($a[0], $b[0]));

        return new self($list);
    }
}
