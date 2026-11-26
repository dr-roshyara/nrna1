<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * PL-13 EP-01 (D-376, U-1; plan v4.1 §8): the authority to record calendar facts has NO production implementation in
 * EP-01, so the calendar commands cannot be wired outside tests.
 *
 * Verifies: no class under app/ declares `implements … CalendarAuthority`.
 * Does NOT verify: container bindings, the behaviour of test doubles, or any future production authority. It is a
 * text scan (comments stripped), so like the architecture ratchet it does not see indirect declarations (for example
 * a class name built inside a string).
 */
final class OrganisationCalendarAuthorityAbsenceTest extends TestCase
{
    private const PORT = 'app/Contexts/Organisation/Application/Calendar/Ports/CalendarAuthority.php';

    public function test_the_authority_port_exists(): void
    {
        $this->assertFileExists(dirname(__DIR__, 2) . '/' . self::PORT);
    }

    public function test_no_class_under_app_implements_the_calendar_authority(): void
    {
        $root = dirname(__DIR__, 2) . '/app';
        $offenders = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $code = '';
            foreach (token_get_all((string) file_get_contents($file->getPathname())) as $token) {
                if (is_array($token) && in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                    continue;
                }
                $code .= is_array($token) ? $token[1] : $token;
            }
            if (preg_match('/\bimplements\b[^{]*\bCalendarAuthority\b/', $code) === 1) {
                $offenders[] = substr($file->getPathname(), strlen(dirname(__DIR__, 2)) + 1);
            }
        }

        $this->assertSame([], $offenders, 'D-376: EP-01 has no production CalendarAuthority; test doubles live under tests/ only');
    }
}
