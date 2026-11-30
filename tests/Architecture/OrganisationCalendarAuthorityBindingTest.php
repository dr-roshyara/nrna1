<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * S-6e (PBDIGIT-419; D-452; S-6 plan R-4 "replaced, never deleted"): REPLACES OrganisationCalendarAuthorityAbsenceTest
 * (D-376, which held while no authority existed). Exactly ONE production CalendarAuthority exists — the decided
 * Governance-backed adapter — and the Organisation provider binds the port to it; the adapter depends only on
 * Governance PUBLISHED language and Organisation / Shared types (D-376, D-433 Q-1), never on Identity, Platform or a
 * bootstrap claim (D-391 (5); the "bootstrap binding is never read" property is structural, plan Rev 2.1 §5.5).
 *
 * Verifies: the implementers under app/ (text scan, comments stripped), the provider's binding line, the adapter's
 * imports and code. Does NOT verify: behaviour (unit and PostgreSQL tests do), or indirect declarations built in strings.
 */
final class OrganisationCalendarAuthorityBindingTest extends TestCase
{
    private const PORT = 'app/Contexts/Organisation/Application/Calendar/Ports/CalendarAuthority.php';
    private const ADAPTER = 'app/Contexts/Organisation/Infrastructure/Calendar/GovernanceFoundingRegistrarCalendarAuthority.php';
    private const PROVIDER = 'app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php';

    private static function code(string $path): string
    {
        $code = '';
        foreach (token_get_all((string) file_get_contents($path)) as $token) {
            if (is_array($token) && in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                continue;
            }
            $code .= is_array($token) ? $token[1] : $token;
        }

        return $code;
    }

    public function test_the_authority_port_exists(): void
    {
        $this->assertFileExists(dirname(__DIR__, 2) . '/' . self::PORT);
    }

    public function test_exactly_one_class_under_app_implements_the_calendar_authority_and_it_is_the_decided_adapter(): void
    {
        $root = dirname(__DIR__, 2);
        $implementers = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/app", \FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            if (preg_match('/\bimplements\b[^{]*\bCalendarAuthority\b/', self::code($file->getPathname())) === 1) {
                $implementers[] = substr($file->getPathname(), strlen($root) + 1);
            }
        }

        $this->assertSame([self::ADAPTER], $implementers, 'D-452 / R-4: exactly the decided adapter implements CalendarAuthority');
    }

    public function test_the_organisation_provider_binds_the_port_to_the_adapter(): void
    {
        $code = self::code(dirname(__DIR__, 2) . '/' . self::PROVIDER);

        $this->assertMatchesRegularExpression('/->bind\(\s*CalendarAuthority::class\s*,\s*GovernanceFoundingRegistrarCalendarAuthority::class\s*\)/', $code);
        $this->assertSame(1, preg_match_all('/CalendarAuthority::class\s*,/', $code), 'one binding of the port, nowhere else in the provider');
    }

    /** S6EI-6 (D-453): no other provider or configuration file in app/ or config/ binds or names the port by class */
    public function test_nothing_else_in_app_or_config_binds_the_port(): void
    {
        $root = dirname(__DIR__, 2);
        $others = [];
        foreach (['app', 'config'] as $top) {
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/$top", \FilesystemIterator::SKIP_DOTS)) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }
                $path = substr($file->getPathname(), strlen($root) + 1);
                if ($path !== self::PROVIDER && preg_match('/\bCalendarAuthority::class\b/', self::code($file->getPathname())) === 1) {
                    $others[] = $path;
                }
            }
        }

        $this->assertSame([], $others, 'D-452: the port is bound once, in the Organisation provider');
    }

    public function test_the_adapter_imports_only_governance_published_language_and_organisation_and_shared_types(): void
    {
        preg_match_all('/^use\s+([^;]+);/m', self::code(dirname(__DIR__, 2) . '/' . self::ADAPTER), $m);
        $this->assertNotSame([], $m[1]);
        foreach ($m[1] as $import) {
            $allowed = in_array($import, ['App\Contexts\Governance\Application\Organisational\FoundingRegistrarQuery'], true)
                || str_starts_with($import, 'App\Contexts\Governance\Application\Organisational\PublishedLanguage\\')
                || preg_match('/^App\\\\Contexts\\\\Organisation\\\\(Application|Domain)\\\\/', $import) === 1
                || str_starts_with($import, 'App\Contexts\Shared\\');
            $this->assertTrue($allowed, "the calendar authority may not depend on $import (D-376, D-433 Q-1)");
        }
    }

    public function test_the_adapter_never_consults_identity_platform_or_a_bootstrap_claim(): void
    {
        $this->assertDoesNotMatchRegularExpression('/Identity|Platform|Bootstrap|Claim/i', self::code(dirname(__DIR__, 2) . '/' . self::ADAPTER),
            'D-391 (5): the bootstrap binding is never cited as authority; R names the person, Governance gives the authority');
    }
}
