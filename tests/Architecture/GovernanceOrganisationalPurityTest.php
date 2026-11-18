<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * Governance S3-1a (D-294, plan D-278; location D-277): the NEW Governance model lives in
 * `app/Contexts/Governance/Domain/Organisational/`, beside the frozen legacy committee / authority / approval code.
 *
 * - The new domain is pure PHP: no framework, persistence, HTTP, clock or randomness.
 * - It imports nothing but itself and the shared TenantId. In particular there are no legacy Governance classes and
 *   no other context's classes (Membership, Organisation, Election): units are referenced, never owned (D-276, D-280).
 * - D-277: there are no imports in either direction between the new model and the legacy one.
 */
final class GovernanceOrganisationalPurityTest extends TestCase
{
    private const DOMAIN = 'app/Contexts/Governance/Domain/Organisational';
    private const NAMESPACE = 'App\\Contexts\\Governance\\Domain\\Organisational';
    private const ALLOWED_IMPORTS = ['App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId'];
    private const NEW_MODEL = '/App\\\\Contexts\\\\Governance\\\\(Domain|Application|Infrastructure)\\\\Organisational\\\\/';
    private const APPLICATION = 'app/Contexts/Governance/Application/Organisational';
    private const APPLICATION_NAMESPACE = 'App\\Contexts\\Governance\\Application\\Organisational';
    private const FORBIDDEN = [
        '/Illuminate\\\\|Laravel\\\\|Eloquent|App\\\\Models\\\\|DB::|Carbon|DateTime|\\\\Http\\\\/',
        '/\b(?:time|date|now|rand|mt_rand|random_int|random_bytes|uniqid|microtime|hrtime)\s*\(/',
    ];

    /** @return array<string, string> relative path => code without comments */
    private static function sources(string $dir): array
    {
        $root = dirname(__DIR__, 2) . '/' . $dir;
        if (!is_dir($root)) {
            return [];
        }
        $out = [];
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
            $out[substr($file->getPathname(), strlen($root) + 1)] = $code;
        }

        return $out;
    }

    public function test_the_new_governance_domain_exists(): void
    {
        $this->assertNotSame([], self::sources(self::DOMAIN), 'D-277: the new model lives in ' . self::DOMAIN);
    }

    public function test_the_new_domain_imports_nothing_but_itself_and_the_shared_tenant_id(): void
    {
        $violations = [];
        foreach (self::sources(self::DOMAIN) as $file => $code) {
            preg_match_all('/^use\s+([^;]+);/m', $code, $m);
            foreach ($m[1] as $import) {
                if (!in_array($import, self::ALLOWED_IMPORTS, true) && !str_starts_with($import, self::NAMESPACE . '\\')) {
                    $violations[] = "$file: use $import";
                }
            }
        }

        $this->assertSame([], $violations);
    }

    public function test_the_new_domain_has_no_framework_persistence_http_clock_or_randomness(): void
    {
        $forbidden = [
            '/Illuminate\\\\|Laravel\\\\|Eloquent|App\\\\Models\\\\|DB::|Carbon|DateTime|\\\\Http\\\\/',
            '/\b(?:time|date|now|rand|mt_rand|random_int|random_bytes|uniqid|microtime|hrtime)\s*\(/',
        ];
        $violations = [];
        foreach (self::sources(self::DOMAIN) as $file => $code) {
            foreach ($forbidden as $pattern) {
                if (preg_match($pattern, $code, $m)) {
                    $violations[] = "$file: {$m[0]}";
                }
            }
        }

        $this->assertSame([], $violations);
    }

    /**
     * S3-1b (D-297): the new application layer exists and imports only itself, the new Governance domain and the shared
     * TenantId: no Laravel, no persistence, no clock, no legacy Governance, no other context (units come through the
     * `UnitsAsAt` port, D-276, D-280).
     */
    public function test_the_new_application_layer_imports_only_itself_the_new_domain_and_the_tenant_id(): void
    {
        $sources = self::sources(self::APPLICATION);
        $this->assertNotSame([], $sources, 'D-297: the application layer lives in ' . self::APPLICATION);
        $violations = [];
        foreach ($sources as $file => $code) {
            preg_match_all('/^use\s+([^;]+);/m', $code, $m);
            foreach ($m[1] as $import) {
                if (!in_array($import, self::ALLOWED_IMPORTS, true) && !str_starts_with($import, self::NAMESPACE . '\\')
                    && !str_starts_with($import, self::APPLICATION_NAMESPACE . '\\')) {
                    $violations[] = "$file: use $import";
                }
            }
            foreach (self::FORBIDDEN as $pattern) {
                if (preg_match($pattern, $code, $hit)) {
                    $violations[] = "$file: {$hit[0]}";
                }
            }
        }

        $this->assertSame([], $violations);
    }

    /** D-277: the frozen legacy Governance code never imports the new model (the other direction is the import test above). */
    public function test_the_legacy_governance_code_never_imports_the_new_model(): void
    {
        $violations = [];
        foreach (self::sources('app/Contexts/Governance') as $file => $code) {
            if (preg_match('#(^|/)Organisational/#', $file)) {
                continue;
            }
            if (preg_match(self::NEW_MODEL, $code, $m)) {
                $violations[] = "$file: {$m[0]}";
            }
        }

        $this->assertSame([], $violations);
    }
}
