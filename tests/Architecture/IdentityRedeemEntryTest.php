<?php

declare(strict_types=1);

namespace Tests\Architecture;

use App\Contexts\Identity\Infrastructure\Http\RedemptionEntryPermitted;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-419 S-6d (plan §15.4; D-244, D-327: I-3 is development and test only): the redemption page's lock and its
 * shape.
 * - the lock is closed in every environment except local / testing, WHATEVER the switch says, and closed when the
 *   switch is off;
 * - the controller reaches Identity only through its application service RedeemClaim: no `DB::`, no Identity table,
 *   no Infrastructure store, and it never logs (the typed code must not reach a log).
 */
final class IdentityRedeemEntryTest extends TestCase
{
    private const CONTROLLER = 'app/Contexts/Identity/Infrastructure/Http/RedeemClaimController.php';

    public function test_the_lock_opens_only_in_local_or_testing_and_only_when_switched_on(): void
    {
        foreach (['production', 'staging', 'prod', '', 'Production', 'local ', 'testing2'] as $environment) {
            $this->assertFalse((new RedemptionEntryPermitted($environment, true))->permitted(), "'{$environment}' with the switch on");
        }
        foreach (['local', 'testing'] as $environment) {
            $this->assertFalse((new RedemptionEntryPermitted($environment, false))->permitted(), "{$environment}, switched off");
            $this->assertTrue((new RedemptionEntryPermitted($environment, true))->permitted(), "{$environment}, switched on");
        }
    }

    public function test_the_controller_uses_only_redeem_claim_and_never_the_database_or_a_log(): void
    {
        $code = '';
        foreach (token_get_all((string) file_get_contents(dirname(__DIR__, 2) . '/' . self::CONTROLLER)) as $t) {
            $code .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
        }

        $this->assertStringContainsString('RedeemClaim', $code);
        foreach (self::FORBIDDEN as $forbidden) {
            $this->assertDoesNotMatchRegularExpression($forbidden, $code, $forbidden);
        }
    }

    /**
     * review S6d-7: everything that would keep the typed code (old input, validation's flash, the session) or reach the
     * store or a log directly; and S6d-5: the code is read from the request BODY only (never `input()`, which merges
     * the query string).
     */
    private const FORBIDDEN = [
        '/\bDB::/', '/identity_[a-z_]+/', '/Infrastructure\\\\Postgres/', '/\bLog::|logger\(|->log\(|error_log\(/',
        '/->flash\(/', '/withInput\(/', '/->validate\(|validator\(|Validator::/', '/session\(|->session\(\)/',
        '/->with\(\s*[\'"]code/', '/->input\(/', '/->query\(/', '/\$request->code\b/',
    ];

    public function test_the_forbidden_patterns_each_catch_their_case(): void
    {
        $cases = ['DB::table("x")', 'identity_claims', 'Infrastructure\\PostgresClaims', 'Log::info("x")', '$r->session()->flash("x", 1)',
            'back()->withInput()', '$request->validate([])', 'session()->put("k", 1)', 'back()->with("code", $c)',
            '$request->input("code")', '$request->query("code")', '$request->code'];
        foreach (self::FORBIDDEN as $i => $pattern) {
            $this->assertMatchesRegularExpression($pattern, $cases[$i], "pattern {$i} catches its case");
        }
        $this->assertDoesNotMatchRegularExpression('/->input\(/', '$request->request->get("code")', 'the body-only read is allowed');
    }
}
