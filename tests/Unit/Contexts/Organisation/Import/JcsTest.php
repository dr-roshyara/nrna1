<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Infrastructure\Import\Jcs\Jcs;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsArray;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsNode;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsNull;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsObject;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsRefused;
use App\Contexts\Organisation\Infrastructure\Import\Jcs\JcsString;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 1 (PBDIGIT-433; D-457 Q-S5-7 (a); plan Rev 2.1 §6.3; caveat B): the RESTRICTED RFC 8785 serialisation —
 * objects, arrays, strings and null over printable-ASCII member names — on a typed tree, never on PHP arrays.
 *
 * Every expected output below is written by hand from the RFC 8785 rules (§3.2.2: ECMAScript JSON.stringify string
 * serialisation — escape `"`, `\`, \b \t \n \f \r, other U+0000–U+001F as lower-case \u00xx, everything else literal,
 * including `/`, DEL, U+2028/U+2029 and supplementary-plane characters; §3.2.3: members sorted by UTF-16 code units,
 * which for ASCII names is byte order; no whitespace). The implementation is never compared with itself.
 *
 * This is "RFC 8785 for this subset", never unrestricted JCS: numbers and booleans do not exist in the tree.
 */
final class JcsTest extends TestCase
{
    private static function s(string $v): JcsString
    {
        return JcsString::of($v);
    }

    private static function jcs(JcsNode $n): string
    {
        return Jcs::serialise($n);
    }

    public function test_members_are_sorted_by_byte_order_of_ascii_names(): void
    {
        $o = JcsObject::of([['b', self::s('1')], ['a', self::s('2')], ['Z', self::s('3')], ['_', self::s('4')]]);

        $this->assertSame('{"Z":"3","_":"4","a":"2","b":"1"}', self::jcs($o));
    }

    public function test_a_prefix_sorts_before_its_extension(): void
    {
        $o = JcsObject::of([['packageFingerprint', self::s('x')], ['package', self::s('y')]]);

        $this->assertSame('{"package":"y","packageFingerprint":"x"}', self::jcs($o));
    }

    public function test_numeric_looking_names_stay_object_members_and_sort_as_strings(): void
    {
        $this->assertSame('{"0":"x"}', self::jcs(JcsObject::of([['0', self::s('x')]])), '{"0":"x"} stays an object (never a PHP list)');
        $this->assertSame('{"10":"a","9":"b"}', self::jcs(JcsObject::of([['9', self::s('b')], ['10', self::s('a')]])), 'byte order, not numeric order');
    }

    public function test_empty_object_and_empty_array_are_distinct(): void
    {
        $this->assertSame('{}', self::jcs(JcsObject::of([])));
        $this->assertSame('[]', self::jcs(JcsArray::of([])));
        $this->assertSame('[{},[]]', self::jcs(JcsArray::of([JcsObject::of([]), JcsArray::of([])])));
    }

    public function test_arrays_keep_their_order_and_null_is_null(): void
    {
        $this->assertSame('["b","a",null]', self::jcs(JcsArray::of([self::s('b'), self::s('a'), JcsNull::get()])));
        $this->assertSame('null', self::jcs(JcsNull::get()));
    }

    public function test_nested_objects_are_sorted_at_every_level_and_no_whitespace_is_emitted(): void
    {
        $o = JcsObject::of([
            ['rows', JcsArray::of([JcsObject::of([['b', JcsNull::get()], ['a', self::s('x y')]])])],
            ['package', self::s('p')],
        ]);

        $this->assertSame('{"package":"p","rows":[{"a":"x y","b":null}]}', self::jcs($o));
    }

    /** @return iterable<string, array{string, string}> every U+0000 … U+001F, by the RFC 8785 / ECMAScript rule */
    public static function controlCharacters(): iterable
    {
        $short = [0x08 => '\b', 0x09 => '\t', 0x0A => '\n', 0x0C => '\f', 0x0D => '\r'];
        for ($c = 0; $c <= 0x1F; $c++) {
            yield sprintf('U+%04X', $c) => [chr($c), '"' . ($short[$c] ?? sprintf('\u%04x', $c)) . '"'];
        }
    }

    #[DataProvider('controlCharacters')]
    public function test_each_control_character_is_escaped_as_the_rfc_requires(string $char, string $expected): void
    {
        $this->assertSame($expected, self::jcs(self::s($char)));
    }

    /** @return iterable<string, array{string, string}> */
    public static function literalOrEscaped(): iterable
    {
        yield 'quotation mark' => ['"', '"\""'];
        yield 'reverse solidus' => ['\\', '"\\\\"'];
        yield 'solidus stays literal' => ['/', '"/"'];
        yield 'DEL stays literal' => ["\x7F", "\"\x7F\""];
        yield 'U+2028 stays literal' => ["\u{2028}", "\"\u{2028}\""];
        yield 'U+2029 stays literal' => ["\u{2029}", "\"\u{2029}\""];
        yield 'latin-1 letter literal' => ["\u{00F6}", "\"\u{00F6}\""];
        yield 'BMP letter literal' => ["\u{20AC}", "\"\u{20AC}\""];
        yield 'supplementary plane literal (no surrogate escape)' => ["\u{1F600}", "\"\u{1F600}\""];
        yield 'mixed' => ["a\"b\\c/d\n", '"a\"b\\\\c/d\n"'];
    }

    #[DataProvider('literalOrEscaped')]
    public function test_string_content_is_escaped_exactly_as_the_rfc_requires(string $value, string $expected): void
    {
        $this->assertSame($expected, self::jcs(self::s($value)));
    }

    /** @return iterable<string, array{\Closure(): JcsNode}> */
    public static function refused(): iterable
    {
        yield 'invalid UTF-8 value' => [static fn () => JcsString::of("\xC3\x28")];
        yield 'encoded surrogate (CESU) value' => [static fn () => JcsString::of("\xED\xA0\x80")];
        yield 'overlong encoding value' => [static fn () => JcsString::of("\xC0\xAF")];
        yield 'non-ASCII member name' => [static fn () => JcsObject::of([["\u{00F6}", JcsNull::get()]])];
        yield 'control character member name' => [static fn () => JcsObject::of([["\r", JcsNull::get()]])];
        yield 'empty member name' => [static fn () => JcsObject::of([['', JcsNull::get()]])];
        yield 'duplicate member names' => [static fn () => JcsObject::of([['a', JcsNull::get()], ['a', JcsString::of('x')]])];
        // RFC 8785 §3.2.3's sorting example uses non-ASCII (and control-character) member names; the restricted subset
        // REFUSES it rather than sort it (S5V-2). Reconstructed from the RFC text by Session A; to be confirmed against it.
        yield 'RFC 8785 §3.2.3 example object' => [static fn () => JcsObject::of([
            ["\u{20AC}", JcsString::of('Euro Sign')],
            ["\r", JcsString::of('Carriage Return')],
            ["\u{FB33}", JcsString::of('Hebrew Letter Dalet With Dagesh')],
            ['1', JcsString::of('One')],
            ["\u{1F600}", JcsString::of('Emoji: Grinning Face')],
            ["\u{0080}", JcsString::of('Control')],
            ["\u{00F6}", JcsString::of('Latin Small Letter O With Diaeresis')],
        ])];
    }

    /** @param \Closure(): JcsNode $build */
    #[DataProvider('refused')]
    public function test_values_outside_the_subset_are_refused(\Closure $build): void
    {
        $this->expectException(JcsRefused::class);
        self::jcs($build());
    }

    public function test_numbers_and_booleans_cannot_enter_the_tree(): void
    {
        // D-458 (S5S1-1): refused with JcsRefused at run time (formerly a strict_types TypeError, which depended on the caller)
        foreach ([1, 1.5, true, false, ['x'], new \stdClass()] as $value) {
            try {
                JcsString::of($value);
                $this->fail('a non-string reached the tree: ' . get_debug_type($value));
            } catch (JcsRefused) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_a_member_value_must_be_a_node(): void
    {
        $this->expectException(JcsRefused::class);
        JcsObject::of([['a', 'not-a-node']]);   // @phpstan-ignore argument.type
    }

    // ---- D-458: the Step 1 review's minor findings S5S1-1 … S5S1-3, and each UTF-8 safeguard on its own

    /** @return iterable<string, array{\Closure(): mixed}> */
    public static function nonStringsFromANonStrictCaller(): iterable
    {
        yield 'int into JcsString' => [static fn () => \Tests\Unit\Contexts\Organisation\Import\Support\NonStrictJcsCaller::jcsString(1)];
        yield 'true into JcsString' => [static fn () => \Tests\Unit\Contexts\Organisation\Import\Support\NonStrictJcsCaller::jcsString(true)];
        yield 'float into JcsString' => [static fn () => \Tests\Unit\Contexts\Organisation\Import\Support\NonStrictJcsCaller::jcsString(1.5)];
        yield 'int member number' => [static fn () => \Tests\Unit\Contexts\Organisation\Import\Support\NonStrictJcsCaller::packageRow(1)];
        yield 'false reason' => [static fn () => \Tests\Unit\Contexts\Organisation\Import\Support\NonStrictJcsCaller::snapshotOutcome(false)];
        yield 'int package id' => [static fn () => \Tests\Unit\Contexts\Organisation\Import\Support\NonStrictJcsCaller::packageId(7)];
    }

    /** S5S1-1: a number or boolean is refused at run time, even from a file without strict_types */
    #[DataProvider('nonStringsFromANonStrictCaller')]
    public function test_numbers_and_booleans_are_refused_even_without_strict_types(\Closure $call): void
    {
        $this->expectException(JcsRefused::class);
        $call();
    }

    /** S5S1-2: member names containing `"` and `\` are escaped, and sorted by their raw bytes (0x22 < 0x5C) */
    public function test_member_names_with_quote_and_backslash_are_escaped_and_sorted_by_raw_bytes(): void
    {
        $o = JcsObject::of([['a\\b', self::s('2')], ['a"b', self::s('1')]]);

        $this->assertSame('{"a\"b":"1","a\\\\b":"2"}', self::jcs($o));
    }

    /** @return iterable<string, array{list<mixed>}> */
    public static function malformedMembers(): iterable
    {
        yield 'a name without a node' => [[['a']]];
        yield 'a bare node' => [[JcsNull::get()]];
        yield 'three elements' => [[['a', JcsNull::get(), 'extra']]];
        yield 'keyed pair' => [[['name' => 'a', 'node' => JcsNull::get()]]];
        yield 'a non-string name' => [[[7, JcsNull::get()]]];
    }

    /** S5S1-3: a malformed member entry is refused with JcsRefused (never a PHP warning) */
    #[DataProvider('malformedMembers')]
    public function test_a_malformed_member_entry_is_refused(array $members): void
    {
        $this->expectException(JcsRefused::class);
        JcsObject::of($members);
    }

    /** UTF-8 safeguard 1 alone: construction refuses invalid UTF-8 (the serialiser never sees it) */
    public function test_construction_alone_refuses_invalid_utf8(): void
    {
        $this->expectException(JcsRefused::class);
        JcsString::of("\xC3\x28");
    }

    /** UTF-8 safeguard 2 alone: the serialiser refuses invalid UTF-8 even if construction was bypassed */
    public function test_serialisation_alone_refuses_invalid_utf8_that_bypassed_construction(): void
    {
        $bypassed = (\Closure::bind(static fn (): JcsString => new JcsString("\xC3\x28"), null, JcsString::class))();

        $this->expectException(JcsRefused::class);
        self::jcs($bypassed);
    }

    public function test_the_same_tree_built_in_a_different_insertion_order_serialises_identically(): void
    {
        $a = JcsObject::of([['x', self::s('1')], ['y', JcsArray::of([self::s('a')])], ['z', JcsNull::get()]]);
        $b = JcsObject::of([['z', JcsNull::get()], ['x', self::s('1')], ['y', JcsArray::of([self::s('a')])]]);

        $this->assertSame(self::jcs($a), self::jcs($b));
        $this->assertSame(self::jcs($a), self::jcs($a), 'deterministic on repeat');
    }
}
