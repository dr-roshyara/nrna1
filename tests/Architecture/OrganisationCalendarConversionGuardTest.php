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
 * Verifies: a CASE-INSENSITIVE text scan of app/Contexts/Organisation (comments stripped) for the PHP and library ways to
 * turn an instant into a zoned date (S6EI-5, D-453): `DateTimeZone`, `setTimezone(`, `DateTime(…'@`/`DateTimeImmutable(…'@`,
 * `date_create(`/`date_create_immutable(`, `createFromFormat(`, `date(`/`gmdate(`/`localtime(`/`getdate(`, Carbon,
 * `IntlCalendar`, `IntlDateFormatter`; and any `Etc/GMT` literal outside the adapter (also catches a split
 * `'Etc/GMT' . '+12'`).
 * Does NOT verify: arithmetic on integers that imitates an offset, names built at run time (`new $class(…)`, variable
 * functions), or code outside app/Contexts/Organisation. The adapter's own day is covered by its unit test with a spy
 * ZoneRules (one call, exact zone and instant, a sentinel date that alone decides).
 */
final class OrganisationCalendarConversionGuardTest extends TestCase
{
    private const CONVERTER = 'app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php';
    private const AUTHORITY = 'app/Contexts/Organisation/Infrastructure/Calendar/GovernanceFoundingRegistrarCalendarAuthority.php';

    /** S6EI-5: case-insensitive (PHP class and function names are); `date(` only as a free function, not ->date( or ::date( */
    private const CONVERSION = '/\bDateTimeZone\b|->\s*setTimezone\s*\(|\bDateTime(?:Immutable)?\s*\(\s*[\'"]@|\bdate_create(?:_immutable)?\s*\('
        . '|\bcreateFromFormat\s*\(|(?<![\w$>:])(?<!function )(?:gm)?date\s*\(|\blocaltime\s*\(|\bgetdate\s*\(|\bCarbon\b|\bIntlCalendar\b|\bIntlDateFormatter\b/i';

    /** @return list<array{string, bool}> sample code → must the guard flag it? (the pattern's own self-test) */
    public static function samples(): array
    {
        return [
            ['$z = new \datetimezone("UTC");', true],
            ['$d->setTimeZone($z);', true],
            ['new \DateTime("@" . $s);', true],
            ['new \DateTimeImmutable(\'@\' . $s);', true],
            ['date_create("@1");', true],
            ['\DateTimeImmutable::createFromFormat("U", "1");', true],
            ['$x = gmdate("Y-m-d", $s);', true],
            ['$x = \date("Y", $s);', true],
            ['\Carbon\Carbon::now();', true],
            ['$c = \IntlCalendar::createInstance();', true],
            ['$this->zoneRules->localDateOf($zone, $at);', false],
            ['$e->date()->equals($x);', false],
            ['CalendarDate::of(2001, 6, 5);', false],
            ['public function date(): CalendarDate', false],
            ['public static function date(int $year, int $month, int $day): self', false],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('samples')]
    public function test_the_conversion_pattern_flags_what_it_must_and_nothing_else(string $code, bool $flagged): void
    {
        $this->assertSame($flagged, preg_match(self::CONVERSION, $code) === 1, $code);
    }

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
            if (preg_match(self::CONVERSION, $code) === 1) {
                $offenders[] = $path;
            }
        }

        $this->assertSame([], $offenders, 'D-356: one instant-to-date conversion, through ZoneRules only');
    }

    public function test_the_named_exception_zone_appears_only_in_the_calendar_authority(): void
    {
        $holders = [];
        foreach (self::organisationCode() as $path => $code) {
            if (stripos($code, 'Etc/GMT') !== false) {   // S6EI-5: any Etc/GMT literal, so a split '+12' is caught too
                $holders[] = $path;
            }
        }

        $this->assertSame([self::AUTHORITY], $holders, 'D-452 Q-E2: the UTC−12 rule is a single-purpose exception, not a precedent');
    }
}
