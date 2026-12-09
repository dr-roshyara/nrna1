<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * FWJ S-4 (D-439, D-440; review S4-4): S-4's recording date is supplied by the caller (T-1) and, until the organisation
 * has a "today" (S-6e), nothing proves it is not in the future — which would also step past Governance's lower bounds
 * (D-406 (3), (4)). The containment is that NOTHING in production calls S-4 until its authorised caller (S-5) exists.
 * This tripwire fails the moment any file in `app/` other than S-4's own files and its wiring names the handler.
 * When S-5 is authorised, its coordinator is added here deliberately, with the "recording date ≤ today" guard.
 */
final class MembershipAttestedRecordingCallerTest extends TestCase
{
    private const ALLOWED = [
        'app/Contexts/Membership/Application/Organisational/RecordAttestedMembershipHandler.php',
        'app/Contexts/Membership/Infrastructure/Providers/MembershipServiceProvider.php',
        // S-5 Step 5, slice 5.2 (D-494): the ONE authorised caller, Organisation's recorder adapter. The recording date
        // it sends is the pre-check's `today` frozen into the intent (D-489 S5G-2 (c)), so "recording date ≤ today"
        // holds by construction (plan Rev 1.4.1 §C.3, S5R-15); its only consumer is the executor (slice 5.3, S5G-6).
        'app/Contexts/Organisation/Infrastructure/Import/MembershipAttestedMembershipRecorder.php',
    ];

    public function test_nothing_in_app_calls_s4s_handler_before_s5(): void
    {
        $root = dirname(__DIR__, 2);
        $callers = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/app", \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $code = '';
            foreach (token_get_all((string) file_get_contents($file->getPathname())) as $t) {
                $code .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
            }
            $path = substr($file->getPathname(), strlen($root) + 1);
            if (preg_match('/\bRecordAttestedMembershipHandler\b/', $code) === 1 && !in_array($path, self::ALLOWED, true)) {
                $callers[] = $path;
            }
        }

        $this->assertSame([], $callers, 'S-4 has a caller before S-5 is authorised (D-439 T-1 containment)');
    }
}
