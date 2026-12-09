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

    /** S3I-5: exactly the five handler files (each names only itself) — not the whole directory, where S-5's coordinator may land */
    private const ALLOWED = [
        'app/Contexts/Organisation/Application/People/RecordPersonHandler.php',
        'app/Contexts/Organisation/Application/People/IssuePersonReferenceHandler.php',
        'app/Contexts/Organisation/Application/People/SetContactEmailHandler.php',
        'app/Contexts/Organisation/Application/People/AssignMemberNumberHandler.php',
        'app/Contexts/Organisation/Application/People/AdoptFoundingRegistrarEntryHandler.php',
    ];

    /**
     * S-5 Step 5, slice 5.3 (D-500; plan Rev 1.4.1 §H): S-5's executor is the ONE caller, and only of the two commands it
     * needs (step a `RecordPerson`, step b `IssuePersonReference`). Naming any other S-3 command still fails.
     */
    private const S5_EXECUTOR = 'app/Contexts/Organisation/Application/Import/ImportRowExecutor.php';
    private const S5_EXECUTOR_MAY_NAME = ['RecordPersonHandler', 'IssuePersonReferenceHandler'];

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
                if (in_array($path, self::ALLOWED, true)) {
                    continue;
                }
                $code = '';
                foreach (token_get_all((string) file_get_contents($file->getPathname())) as $t) {
                    $code .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
                }
                foreach (self::HANDLERS as $handler) {
                    if ($path === self::S5_EXECUTOR && in_array($handler, self::S5_EXECUTOR_MAY_NAME, true)) {
                        continue;
                    }
                    if (preg_match('/\b' . $handler . '\b/', $code) === 1) {
                        $callers[] = "$path → $handler";
                    }
                }
            }
        }
        $this->assertSame([], $callers, 'an S-3 command has a caller before S-5 is authorised (D-446 Q-S3-9)');
    }
}
