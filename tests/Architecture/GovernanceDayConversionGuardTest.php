<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * PL-13 P3a (plan Rev 2.3 §5 I-2, §7 P3a-7; D-356 "no informal conversion", D-412): ONE conversion for Governance Day.
 *
 * No `app/` file other than `GovernanceDays` may contain the 0001-01-01 offset (719162, numeric separators removed)
 * or call the PHP calendar-extension conversions (`gregoriantojd`, `cal_to_jd`, `jdto…`).
 *
 * Allowlist, with reasons:
 * - Membership's `DateOrdinal` and `StorableValidTime` keep Membership's decided representation (EP-Q6 = T1: days since
 *   1970), which is not a Governance Day. A consumer that needs a Governance Day calls `GovernanceDays`.
 *
 * The scan works on PHP tokens: comments and doc comments are ignored, so documentation may name the offset.
 * **Blind spots (stated, left to review):** an offset computed at runtime (e.g. 719161 + 1), a conversion through
 * date-object arithmetic, reflection, `eval` or dynamically built function names are not detectable this way.
 */
final class GovernanceDayConversionGuardTest extends TestCase
{
    private const CANONICAL = 'app/Contexts/Governance/Application/Organisational/PublishedLanguage/GovernanceDays.php';

    private const ALLOWLIST = [
        'app/Contexts/Membership/Infrastructure/Organisational/DateOrdinal.php',
        'app/Contexts/Membership/Application/Organisational/Ports/StorableValidTime.php',
    ];

    /** @return list<string> one entry per forbidden token found in $code */
    public static function violations(string $code): array
    {
        $found = [];
        foreach (\PhpToken::tokenize($code) as $token) {
            if ($token->is([T_COMMENT, T_DOC_COMMENT])) {
                continue;
            }
            if ($token->is(T_LNUMBER) && str_replace('_', '', $token->text) === '719162') {
                $found[] = "offset {$token->text} on line {$token->line}";
            }
            if ($token->is([T_STRING, T_NAME_FULLY_QUALIFIED, T_NAME_QUALIFIED])) {
                $name = strtolower(ltrim((string) strrchr('\\' . $token->text, '\\'), '\\'));
                if ($name === 'gregoriantojd' || $name === 'cal_to_jd' || str_starts_with($name, 'jdto')) {
                    $found[] = "calendar function {$token->text} on line {$token->line}";
                }
            }
        }

        return $found;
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
            if ($relative === self::CANONICAL || in_array($relative, self::ALLOWLIST, true)) {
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
}
