<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * S-6e (PBDIGIT-419; D-356; D-452 Q-E2; plan Rev 2.1 §5.5, S6EV-6, S6EV-13): the Organisation context converts an
 * instant to a local date in ONE place — `PhpIanaZoneRules`, behind the `ZoneRules` port. No other Organisation file
 * builds a `DateTimeZone`, calls `setTimezone` or builds a `DateTimeImmutable` from an epoch; and the named exception's
 * zone literal `Etc/GMT+12` appears only in the calendar authority adapter (D-452 Q-E2: not a precedent).
 *
 * Verifies: a text scan of app/Contexts/Organisation (comments stripped). Does NOT verify: arithmetic on integers that
 * imitates an offset (the adapter's unit test with a spy ZoneRules covers the authority day).
 */
final class OrganisationCalendarConversionGuardTest extends TestCase
{
    private const CONVERTER = 'app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php';
    private const AUTHORITY = 'app/Contexts/Organisation/Infrastructure/Calendar/GovernanceFoundingRegistrarCalendarAuthority.php';

    /** @return array<string, string> path → code without comments */
    private static function organisationCode(): array
    {
        $root = dirname(__DIR__, 2);
        $out = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/app/Contexts/Organisation", \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $code = '';
            foreach (token_get_all((string) file_get_contents($file->getPathname())) as $t) {
                $code .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
            }
            $out[substr($file->getPathname(), strlen($root) + 1)] = $code;
        }

        return $out;
    }

    public function test_only_the_zone_rules_adapter_converts_instants_to_local_dates(): void
    {
        $offenders = [];
        foreach (self::organisationCode() as $path => $code) {
            if ($path === self::CONVERTER) {
                continue;
            }
            if (preg_match('/\bDateTimeZone\b|->setTimezone\s*\(|DateTimeImmutable\s*\(\s*[\'"]@/', $code) === 1) {
                $offenders[] = $path;
            }
        }

        $this->assertSame([], $offenders, 'D-356: one instant-to-date conversion, through ZoneRules only');
    }

    public function test_the_named_exception_zone_appears_only_in_the_calendar_authority(): void
    {
        $holders = [];
        foreach (self::organisationCode() as $path => $code) {
            if (str_contains($code, 'Etc/GMT+12')) {
                $holders[] = $path;
            }
        }

        $this->assertSame([self::AUTHORITY], $holders, 'D-452 Q-E2: the UTC−12 rule is a single-purpose exception, not a precedent');
    }
}
