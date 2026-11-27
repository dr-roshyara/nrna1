<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * PL-13 P2 (plan Rev 2.3 §7 P2-9, I-7; D-239, F-12): the organisation calendar never reads the legacy
 * `organisations.timezone` column. The local date comes only from the zone recorded in the calendar (IANA rules).
 *
 * Scope: the whole Organisation context, and Governance's Organisational Infrastructure (where P3b's adapter will
 * live; D-239 binds consumers too). Checks: the text `organisations.timezone`, a `->timezone` property access, or a
 * `'timezone'` / `"timezone"` key, in code with comments removed. PHP's `timezone_version_get()` and similar names are
 * not the column and are not flagged.
 * Does NOT verify: a column name built at runtime, or a read through another context's model. Left to review.
 */
final class OrganisationCalendarNoLegacyTimezoneTest extends TestCase
{
    private const SCANNED = [
        'app/Contexts/Organisation',
        'app/Contexts/Governance/Infrastructure/Organisational',
    ];

    /** Case-sensitive: the legacy column is lowercase `timezone`; the calendar's own `->timeZone` property is not it. */
    private const LEGACY_COLUMN = '/organisations\.timezone\b|->timezone\b|[\'"]timezone[\'"]/';

    public static function readsTheLegacyColumn(string $code): bool
    {
        $stripped = '';
        foreach (token_get_all($code) as $token) {
            if (is_array($token) && in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                continue;
            }
            $stripped .= is_array($token) ? $token[1] : $token;
        }

        return preg_match(self::LEGACY_COLUMN, $stripped) === 1;
    }

    public function test_no_scanned_file_reads_organisations_timezone(): void
    {
        $root = dirname(__DIR__, 2);
        $offenders = [];
        foreach (self::SCANNED as $dir) {
            self::assertDirectoryExists($root . '/' . $dir);
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root . '/' . $dir, \FilesystemIterator::SKIP_DOTS)) as $file) {
                if ($file->getExtension() === 'php' && self::readsTheLegacyColumn((string) file_get_contents($file->getPathname()))) {
                    $offenders[] = substr($file->getPathname(), strlen($root) + 1);
                }
            }
        }

        self::assertSame([], $offenders, 'D-239: the calendar never reads organisations.timezone (no default zone)');
    }

    public function test_self_test_detects_the_legacy_column_and_ignores_comments_and_tzdb_functions(): void
    {
        self::assertTrue(self::readsTheLegacyColumn('<?php $z = DB::table("organisations")->value("timezone");'));
        self::assertTrue(self::readsTheLegacyColumn('<?php $z = $organisation->timezone;'));
        self::assertTrue(self::readsTheLegacyColumn('<?php $z = DB::select("SELECT organisations.timezone FROM organisations");'));
        self::assertFalse(self::readsTheLegacyColumn("<?php\n// organisations.timezone is never read\n\$v = timezone_version_get();"));
        self::assertFalse(self::readsTheLegacyColumn('<?php $setting = $stored->timeZone->settingAt($t);'), 'the calendar aggregate property is not the column');
    }
}
