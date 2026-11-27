<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * PL-13 P3a (plan Rev 2.3 §5 I-2, §7 P3a-7; D-356 "no informal conversion", D-412): ONE conversion for Governance Day.
 *
 * No `app/` file may contain the 0001-01-01 offset 719162, or call a PHP calendar-extension conversion. **This
 * includes `GovernanceDays` itself** (review P3a-1): the canonical conversion is pure arithmetic from 0000-03-01 and
 * needs neither (D-415: no `calendar` extension).
 *
 * What counts as the offset (review P3a-3): an integer in any base or with separators (`719_162`, `0xAF93A`,
 * `0o2574472`, `02574472`, `0b…`), a float with that value (`719162.0`, `7.19162e5`), or the number standing alone in a
 * string or heredoc. What counts as a conversion: a call to `gregoriantojd`, `juliantojd`, `jewishtojd`, `frenchtojd`,
 * `unixtojd`, `jdtogregorian`, `jdtojulian`, `jdtojewish`, `jdtofrench`, `jdtounix`, `cal_to_jd` or `cal_from_jd`
 * (any case, plain or qualified). A method call, a static call or a definition with such a name is not a call to the
 * extension (review P3a-4).
 *
 * Exemptions, with reasons; each must still need its exemption (review P3a-2):
 * - Membership's `StorableValidTime` (`FIRST = -719_162`) is Membership's decided storage bound in its own
 *   representation (EP-Q6 = T1: days since 1970), not a Governance Day.
 * - Membership's `DateOrdinal`, also named by plan I-2, contains nothing the guard forbids, so it needs no exemption
 *   today and is scanned like every other file.
 *
 * The scan works on PHP tokens: comments and doc comments are ignored, so documentation may name the offset.
 * **Blind spots (stated, left to review):** an offset computed at runtime (e.g. 719161 + 1, or built from string
 * pieces), the number embedded in a longer word or interpolated string, a conversion through date-object arithmetic,
 * reflection, `eval`, `call_user_func` with a built name, or any other dynamically built function name.
 */
final class GovernanceDayConversionGuardTest extends TestCase
{
    private const CANONICAL = 'app/Contexts/Governance/Application/Organisational/PublishedLanguage/GovernanceDays.php';

    private const ALLOWLIST = [
        'app/Contexts/Membership/Application/Organisational/Ports/StorableValidTime.php',
    ];

    private const OFFSET = 719162;

    private const CALENDAR_CONVERSION = '/^(?:(?:gregorian|julian|jewish|french|unix)tojd|jdto(?:gregorian|julian|jewish|french|unix)|cal_(?:to|from)_jd)$/i';

    /** @return list<string> the files the scan skips: the allowlist only, never the canonical conversion */
    private static function exemptions(): array
    {
        return self::ALLOWLIST;
    }

    /** @return list<string> one entry per forbidden token found in $code */
    public static function violations(string $code): array
    {
        $found = [];
        $previous = null;   // the previous significant token
        foreach (\PhpToken::tokenize($code) as $token) {
            if ($token->is([T_COMMENT, T_DOC_COMMENT, T_WHITESPACE])) {
                continue;
            }
            if (self::isOffset($token)) {
                $found[] = "offset {$token->text} on line {$token->line}";
            }
            if ($token->is([T_STRING, T_NAME_FULLY_QUALIFIED, T_NAME_QUALIFIED])
                && !($previous !== null && $previous->is([T_OBJECT_OPERATOR, T_NULLSAFE_OBJECT_OPERATOR, T_DOUBLE_COLON, T_FUNCTION, T_CONST]))) {
                $name = ltrim((string) strrchr('\\' . $token->text, '\\'), '\\');
                if (preg_match(self::CALENDAR_CONVERSION, $name) === 1) {
                    $found[] = "calendar function {$token->text} on line {$token->line}";
                }
            }
            $previous = $token;
        }

        return $found;
    }

    private static function isOffset(\PhpToken $token): bool
    {
        if ($token->is(T_LNUMBER)) {
            $digits = strtolower(str_replace('_', '', $token->text));
            $value = match (true) {
                str_starts_with($digits, '0x') => hexdec(substr($digits, 2)),
                str_starts_with($digits, '0b') => bindec(substr($digits, 2)),
                str_starts_with($digits, '0o') => octdec(substr($digits, 2)),
                strlen($digits) > 1 && $digits[0] === '0' => octdec(substr($digits, 1)),
                default => (int) $digits,
            };

            return $value == self::OFFSET;
        }
        if ($token->is(T_DNUMBER)) {
            return (float) str_replace('_', '', $token->text) === (float) self::OFFSET;
        }
        if ($token->is([T_CONSTANT_ENCAPSED_STRING, T_ENCAPSED_AND_WHITESPACE])) {
            return preg_match('/(?<![0-9_])719_?162(?![0-9_])/', $token->text) === 1;
        }

        return false;
    }

    public function test_only_the_canonical_conversion_contains_the_governance_day_offset_or_calendar_functions(): void
    {
        $root = dirname(__DIR__, 2);
        $offenders = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root . '/app', \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $relative = substr($file->getPathname(), strlen($root) + 1);
            if (in_array($relative, self::exemptions(), true)) {
                continue;
            }
            foreach (self::violations((string) file_get_contents($file->getPathname())) as $violation) {
                $offenders[] = "{$relative}: {$violation}";
            }
        }

        self::assertSame([], $offenders, "A Governance Day conversion outside GovernanceDays (I-2, D-356):\n" . implode("\n", $offenders));
    }

    public function test_the_canonical_conversion_and_every_allowlisted_file_exist(): void
    {
        $root = dirname(__DIR__, 2);
        foreach ([self::CANONICAL, ...self::ALLOWLIST] as $path) {
            self::assertFileExists($root . '/' . $path, "the guard names a file that does not exist (stale guard): {$path}");
        }
    }

    public function test_self_test_detects_the_offset_with_and_without_separators_and_signs(): void
    {
        self::assertCount(1, self::violations('<?php $d = $x + 719162;'));
        self::assertCount(1, self::violations('<?php $d = $x + 719_162;'));
        self::assertCount(1, self::violations('<?php const FIRST = -719_162;'));
    }

    public function test_self_test_detects_calendar_extension_conversions_however_named(): void
    {
        self::assertCount(1, self::violations('<?php $j = gregoriantojd(1, 1, 1970);'));
        self::assertCount(1, self::violations('<?php $j = \gregoriantojd(1, 1, 1970);'));
        self::assertCount(1, self::violations('<?php $j = cal_to_jd(CAL_GREGORIAN, 1, 1, 1970);'));
        self::assertCount(1, self::violations('<?php $d = jdtogregorian($j);'));
        self::assertCount(1, self::violations('<?php $d = JDToJulian($j);'));
    }

    public function test_self_test_ignores_comments_and_unrelated_numbers(): void
    {
        self::assertSame([], self::violations("<?php\n// 1970-01-01 is day 719162\n/** 719_162 */\n\$x = 7191620 + 71916;"));
    }

    /** Review P3a-3: the offset in a string, a float or another integer base is the same offset. */
    public function test_self_test_detects_the_offset_as_a_string_a_float_or_in_another_base(): void
    {
        self::assertCount(1, self::violations('<?php $d = $x + (int) "719162";'), 'double-quoted string');
        self::assertCount(1, self::violations("<?php \$d = \$x + (int) '719162';"), 'single-quoted string');
        self::assertCount(1, self::violations("<?php \$s = <<<TXT\noffset 719162\nTXT;\n"), 'heredoc');
        self::assertCount(1, self::violations('<?php $d = $x + 719162.0;'), 'float');
        self::assertCount(1, self::violations('<?php $d = $x + 7.19162e5;'), 'float, exponent');
        self::assertCount(1, self::violations('<?php $d = $x + 0xAF93A;'), 'hexadecimal');
        self::assertCount(1, self::violations('<?php $d = $x + 0o2574472;'), 'octal (0o)');
        self::assertCount(1, self::violations('<?php $d = $x + 02574472;'), 'octal (leading 0)');
        self::assertCount(1, self::violations('<?php $d = $x + 0b10101111100100111010;'), 'binary');
    }

    /** Review P3a-3: every calendar-extension conversion, not only the three first named. */
    public function test_self_test_detects_every_calendar_extension_conversion(): void
    {
        foreach (['cal_from_jd', 'unixtojd', 'juliantojd', 'jewishtojd', 'frenchtojd', 'jdtounix', 'jdtojewish', 'jdtofrench'] as $function) {
            self::assertCount(1, self::violations("<?php \$r = {$function}(\$a);"), $function);
        }
    }

    /** Review P3a-4: a name that merely starts like a calendar function, a method or a definition is not a call to one. */
    public function test_self_test_does_not_flag_unrelated_identifiers_methods_or_definitions(): void
    {
        self::assertSame([], self::violations('<?php $t = $o->jdtoken(); $u = JDTOOL;'));
        self::assertSame([], self::violations('<?php $d = $o->gregoriantojd(1); $e = Foo::unixtojd(2); $f = $o?->jdtounix(3);'));
        self::assertSame([], self::violations('<?php class C { public function cal_to_jd() {} }'));
        self::assertSame([], self::violations('<?php $s = "day 7191620 or 719163";'));
    }

    /** Review P3a-1: the canonical conversion itself may not use the calendar extension or hard-code the offset. */
    public function test_the_canonical_conversion_itself_has_no_violation(): void
    {
        self::assertSame([], self::violations((string) file_get_contents(dirname(__DIR__, 2) . '/' . self::CANONICAL)));
        self::assertNotContains(self::CANONICAL, self::exemptions(), 'GovernanceDays must be scanned like every other file');
    }

    /** Review P3a-2: an exemption that is no longer needed is a stale exemption. */
    public function test_every_allowlisted_file_still_needs_its_exemption(): void
    {
        foreach (self::exemptions() as $path) {
            self::assertNotSame([], self::violations((string) file_get_contents(dirname(__DIR__, 2) . '/' . $path)), "stale exemption: {$path} no longer contains anything the guard forbids");
        }
    }
}
