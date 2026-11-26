<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * First-working-journey S-1 (D-393; D-391 safeguard 5; technical contract TC-7): the founding registrar's recording
 * authority (G-1) is answered from Governance's own records only.
 *
 * Verifies: the adapter imports nothing but Governance and the shared kernel, and its code names no Identity,
 * Platform, bootstrap or claim concept, so a bootstrap binding can never be cited as authority.
 * Does NOT verify: container bindings (G-1 is not bound in S-1) or the behaviour of other recording paths.
 */
final class GovernanceRecordingAuthorityBoundaryTest extends TestCase
{
    private const ADAPTER = 'app/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthority.php';

    private static function code(): string
    {
        $path = dirname(__DIR__, 2) . '/' . self::ADAPTER;
        self::assertFileExists($path, 'G-1 adapter missing');
        $code = '';
        foreach (token_get_all((string) file_get_contents($path)) as $token) {
            if (is_array($token) && in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                continue;
            }
            $code .= is_array($token) ? $token[1] : $token;
        }

        return $code;
    }

    public function test_the_adapter_imports_only_governance_and_the_shared_kernel(): void
    {
        preg_match_all('/^use\s+([^;]+);/m', self::code(), $m);
        $this->assertNotSame([], $m[1]);
        foreach ($m[1] as $import) {
            $this->assertMatchesRegularExpression('/^App\\\\Contexts\\\\(Governance|Shared)\\\\/', $import, "G-1 may not depend on $import");
        }
    }

    public function test_the_adapter_never_consults_identity_platform_or_a_bootstrap_claim(): void
    {
        $this->assertDoesNotMatchRegularExpression('/Identity|Platform|Bootstrap|Claim/i', self::code(), 'D-391 (5): the bootstrap binding is never cited as authority');
    }
}
