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

    /**
     * S-6e (D-452 D-S1 (A); plan Rev 2.1 §5.5, S6EV-1): the rule moved into a shared Application class and a published
     * query now answers from it, so the guard is EXTENDED to both — replaced, never weakened. The G-1 file stays scanned.
     */
    private const SCANNED = [
        self::ADAPTER,
        'app/Contexts/Governance/Application/Organisational/FoundingRegistrarEligibility.php',
        'app/Contexts/Governance/Application/Organisational/FoundingRegistrarQuery.php',
    ];

    private static function code(string $relative): string
    {
        $path = dirname(__DIR__, 2) . '/' . $relative;
        self::assertFileExists($path, "$relative missing");
        $code = '';
        foreach (token_get_all((string) file_get_contents($path)) as $token) {
            if (is_array($token) && in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                continue;
            }
            $code .= is_array($token) ? $token[1] : $token;
        }

        return $code;
    }

    /** @return iterable<string, array{string}> */
    public static function scanned(): iterable
    {
        foreach (self::SCANNED as $path) {
            yield basename($path) => [$path];
        }
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('scanned')]
    public function test_the_adapter_imports_only_governance_and_the_shared_kernel(string $path): void
    {
        preg_match_all('/^use\s+([^;]+);/m', self::code($path), $m);
        $this->assertNotSame([], $m[1]);
        foreach ($m[1] as $import) {
            $this->assertMatchesRegularExpression('/^App\\\\Contexts\\\\(Governance|Shared)\\\\/', $import, basename($path) . " may not depend on $import");
        }
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('scanned')]
    public function test_the_adapter_never_consults_identity_platform_or_a_bootstrap_claim(string $path): void
    {
        $this->assertDoesNotMatchRegularExpression('/Identity|Platform|Bootstrap|Claim/i', self::code($path), 'D-391 (5): the bootstrap binding is never cited as authority');
    }
}
