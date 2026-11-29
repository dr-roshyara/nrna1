<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * S-6e (PBDIGIT-419; D-452 Q-E4 (a); plan Rev 2.1 §5.5, S6EV-2): the calendar commands have NO production caller. S-6e
 * binds the authority but proves it end to end in a test only (as S-6c-2a); the page (S-6e-2) or S-6c-2b adds a caller
 * deliberately, with its own authorisation, and changes this list.
 *
 * Matches the HANDLER class names only (word-bounded, comments stripped), so the `CalendarAct` enum cases and the
 * adapter, which share the command names, are not matched. Exact allow-list: the two handler files.
 */
final class OrganisationCalendarCallerTest extends TestCase
{
    private const HANDLERS = ['EstablishTimeZoneHandler', 'RecordEstablishedExistenceHandler'];

    private const ALLOWED = [
        'app/Contexts/Organisation/Application/Calendar/EstablishTimeZoneHandler.php',
        'app/Contexts/Organisation/Application/Calendar/RecordEstablishedExistenceHandler.php',
    ];

    public function test_nothing_in_app_or_routes_calls_the_calendar_commands_before_the_page_or_s6c2b(): void
    {
        $root = dirname(__DIR__, 2);
        $callers = [];
        foreach (['app', 'routes'] as $top) {
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/$top", \FilesystemIterator::SKIP_DOTS)) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }
                $path = substr($file->getPathname(), strlen($root) + 1);
                if (in_array($path, self::ALLOWED, true)) {
                    continue;
                }
                $code = '';
                foreach (token_get_all((string) file_get_contents($file->getPathname())) as $t) {
                    $code .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
                }
                foreach (self::HANDLERS as $handler) {
                    if (preg_match('/\b' . $handler . '\b/', $code) === 1) {
                        $callers[] = "$path → $handler";
                    }
                }
            }
        }

        $this->assertSame([], $callers, 'a calendar command has a production caller before the page or S-6c-2b is authorised (D-452 Q-E4)');
    }
}
