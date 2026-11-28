<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * S-3 (D-446 Q-S3-9 a; S4's tripwire, extended to routes/ per the plan review): S-3's commands have NO actor-facing
 * entry point. Nothing in `app/` or `routes/` other than the handlers' own files names any of them, until S-5's
 * coordinator is authorised and added here deliberately.
 */
final class OrganisationPersonRecordCallerTest extends TestCase
{
    private const HANDLERS = ['RecordPersonHandler', 'IssuePersonReferenceHandler', 'SetContactEmailHandler', 'AssignMemberNumberHandler', 'AdoptFoundingRegistrarEntryHandler'];

    private const ALLOWED_DIR = 'app/Contexts/Organisation/Application/People/';

    public function test_nothing_in_app_or_routes_calls_s3s_commands_before_s5(): void
    {
        $root = dirname(__DIR__, 2);
        $callers = [];
        foreach (['app', 'routes'] as $top) {
            $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/$top", \FilesystemIterator::SKIP_DOTS));
            foreach ($files as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }
                $path = substr($file->getPathname(), strlen($root) + 1);
                if (str_starts_with($path, self::ALLOWED_DIR)) {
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
        $this->assertSame([], $callers, 'an S-3 command has a caller before S-5 is authorised (D-446 Q-S3-9)');
    }
}
