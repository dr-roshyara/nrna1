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
        foreach (['/\bDB::/', '/identity_[a-z_]+/', '/Infrastructure\\\\Postgres/', '/\bLog::|logger\(|->log\(|error_log\(/', '/->flash\(\s*[\'"]code/'] as $forbidden) {
            $this->assertDoesNotMatchRegularExpression($forbidden, $code, $forbidden);
        }
    }
}
