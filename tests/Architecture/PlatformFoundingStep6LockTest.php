<?php

declare(strict_types=1);

namespace Tests\Architecture;

use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-419 S-6c-1 (D-428 (4), (8); D-429 DD-5 (2); D-433 Q-8): founding step 6 is locked out of production.
 *
 * Verifies, as text scans with comments stripped (like the S-6a guard):
 * 1. only RefusingRegistrarCodeDelivery and DevelopmentFileRegistrarCodeDelivery implement RegistrarCodeDelivery, and
 *    only EnvironmentSyntheticPilots implements SyntheticPilots;
 * 2. `RegistrarCodeDelivery::class`, `SyntheticPilots::class` and `new DevelopmentFileRegistrarCodeDelivery(` /
 *    `new EnvironmentSyntheticPilots(` appear exactly once each, in PlatformServiceProvider;
 * 3. the provider builds both from the application environment, and the development delivery only behind the flag
 *    `platform.registrar_code_delivery.development_file.enabled`;
 * 4. the development delivery never logs (no Log, logger(), error_log) and the code-handling classes never echo;
 * 5. a planted bypass of each rule (tests/Fixtures/PlatformFoundingBypass) is found.
 * Does NOT verify: indirect declarations or bindings outside app/, config/, routes/, bootstrap/.
 */
final class PlatformFoundingStep6LockTest extends TestCase
{
    private const PROVIDER = 'app/Contexts/Platform/Infrastructure/Providers/PlatformServiceProvider.php';
    private const DEV = 'app/Contexts/Platform/Infrastructure/DevelopmentFileRegistrarCodeDelivery.php';

    private const RULES = [
        'L1 delivery port binding' => ['/\bRegistrarCodeDelivery::class\b/', self::PROVIDER],
        'L2 development delivery construction' => ['/\bnew\s+DevelopmentFileRegistrarCodeDelivery\s*\(/', self::PROVIDER],
        'L3 gate port binding' => ['/\bSyntheticPilots::class\b/', self::PROVIDER],
        'L4 gate construction' => ['/\bnew\s+EnvironmentSyntheticPilots\s*\(/', self::PROVIDER],
    ];

    private static function root(): string
    {
        return dirname(__DIR__, 2);
    }

    private static function strip(string $source): string
    {
        $out = '';
        foreach (token_get_all($source) as $t) {
            $out .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
        }

        return $out;
    }

    /** @return array<string, string> relative path => code (comments stripped) */
    private static function files(string $root, string $suffix): array
    {
        $out = [];
        foreach (['app', 'config', 'routes', 'bootstrap'] as $top) {
            if (!is_dir("$root/$top")) {
                continue;
            }
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator("$root/$top", \FilesystemIterator::SKIP_DOTS)) as $file) {
                $relative = substr($file->getPathname(), strlen($root) + 1);
                if (str_ends_with($file->getFilename(), $suffix) && !str_starts_with($relative, 'bootstrap/cache/')) {
                    $out[$relative] = self::strip((string) file_get_contents($file->getPathname()));
                }
            }
        }

        return $out;
    }

    /** @return list<string> */
    private static function findings(string $root, string $suffix): array
    {
        $found = [];
        foreach (self::files($root, $suffix) as $relative => $code) {
            foreach (self::RULES as $rule => [$pattern]) {
                $n = preg_match_all($pattern, $code);
                if ($n > 0) {
                    $found[] = "{$rule}: {$relative} ({$n})";
                }
            }
            if (preg_match('/\bimplements\b[^{]*\bRegistrarCodeDelivery\b/', $code) === 1) {
                $found[] = "L5 delivery implementation: {$relative}";
            }
            if (preg_match('/\bimplements\b[^{]*\bSyntheticPilots\b/', $code) === 1) {
                $found[] = "L6 gate implementation: {$relative}";
            }
        }
        sort($found);

        return $found;
    }

    public function test_only_the_provider_binds_and_builds_and_only_the_named_classes_implement(): void
    {
        $this->assertSame([
            'L1 delivery port binding: ' . self::PROVIDER . ' (1)',
            'L2 development delivery construction: ' . self::PROVIDER . ' (1)',
            'L3 gate port binding: ' . self::PROVIDER . ' (1)',
            'L4 gate construction: ' . self::PROVIDER . ' (1)',
            'L5 delivery implementation: ' . self::DEV,
            'L5 delivery implementation: app/Contexts/Platform/Infrastructure/RefusingRegistrarCodeDelivery.php',
            'L6 gate implementation: app/Contexts/Platform/Infrastructure/EnvironmentSyntheticPilots.php',
        ], self::findings(self::root(), '.php'));
    }

    public function test_the_provider_builds_both_from_the_environment_and_the_development_delivery_only_behind_its_flag(): void
    {
        $provider = self::strip((string) file_get_contents(self::root() . '/' . self::PROVIDER));

        $this->assertMatchesRegularExpression('/new\s+EnvironmentSyntheticPilots\(\s*\(string\)\s*\$app->environment\(\)\s*,/', $provider);
        $this->assertMatchesRegularExpression(
            "/config\\(\\s*'platform\\.registrar_code_delivery\\.development_file\\.enabled'\\s*\\)[^;]*\\?\\s*new\\s+DevelopmentFileRegistrarCodeDelivery\\(\\s*\\(string\\)\\s*\\\$app->environment\\(\\)/s",
            $provider, 'the development delivery is built only when its flag is on, and then from the environment (its constructor refuses production)');
        $this->assertMatchesRegularExpression('/:\s*new\s+RefusingRegistrarCodeDelivery\(\)/', $provider, 'otherwise: the refusing default');
    }

    public function test_the_default_code_directory_is_one_git_ignores(): void
    {
        // storage/app is NOT ignored in this repository (files under it are tracked); /storage/app/private/ is. A code
        // file must never be committable by accident.
        $config = (string) file_get_contents(self::root() . '/config/platform.php');
        $this->assertMatchesRegularExpression("#'/storage/app/private/dev-registrar-codes'#", $config);
        $this->assertMatchesRegularExpression('#^/storage/app/private/$#m', (string) file_get_contents(self::root() . '/.gitignore'));
    }

    public function test_the_development_delivery_never_logs_or_prints(): void
    {
        $this->assertDoesNotMatchRegularExpression('/\bLog::|\blogger\s*\(|\berror_log\s*\(|\b(echo|print|var_dump|print_r|dump|dd)\b/',
            self::strip((string) file_get_contents(self::root() . '/' . self::DEV)));
    }

    public function test_the_guard_finds_a_planted_bypass_of_every_rule(): void
    {
        $findings = self::findings(dirname(__DIR__) . '/Fixtures/PlatformFoundingBypass', '.php.fixture');
        foreach (array_merge(array_keys(self::RULES), ['L5 delivery implementation', 'L6 gate implementation']) as $rule) {
            $this->assertNotEmpty(array_filter($findings, static fn (string $f): bool => str_starts_with($f, "{$rule}: ")), "no planted bypass of '{$rule}' was found");
        }
    }
}
