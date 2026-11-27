<?php

declare(strict_types=1);

namespace Tests\Architecture;

use App\Contexts\Identity\Infrastructure\EnvironmentBootstrapClaimsPermitted;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-419 S-6a (D-244 (4), D-427 (3), D-428 (4), D-429 DD-5 (1)): bootstrap claims are locked in production.
 *
 * Verifies:
 * 1. the only class under app/ that implements BootstrapClaimsPermitted is EnvironmentBootstrapClaimsPermitted, so no
 *    permissive adapter can be swapped in without failing here;
 * 2. IdentityServiceProvider binds the port to that adapter, built from the application's environment and the
 *    `identity.bootstrap_claims.enabled` setting;
 * 3. the adapter answers "no" in production whatever the setting says, and "yes" only in local / testing with the
 *    setting on;
 * 4. IssueBootstrapClaim asks the port before it reaches the store.
 * Does NOT verify: indirect declarations (a class name built in a string), or bindings made outside app/. Like the other
 * architecture scans, it is a text scan with comments stripped.
 */
final class IdentityBootstrapProductionLockTest extends TestCase
{
    private const PORT = 'BootstrapClaimsPermitted';
    private const ADAPTER = 'app/Contexts/Identity/Infrastructure/EnvironmentBootstrapClaimsPermitted.php';
    private const PROVIDER = 'app/Contexts/Identity/Infrastructure/Providers/IdentityServiceProvider.php';
    private const SERVICE = 'app/Contexts/Identity/Application/IssueBootstrapClaim.php';

    private static function root(): string
    {
        return dirname(__DIR__, 2);
    }

    private static function code(string $relative): string
    {
        $source = (string) file_get_contents(self::root() . '/' . $relative);
        $out = '';
        foreach (token_get_all($source) as $t) {
            $out .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
        }

        return $out;
    }

    public function test_only_the_environment_adapter_implements_the_port(): void
    {
        $implementers = [];
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(self::root() . '/app', \FilesystemIterator::SKIP_DOTS)) as $file) {
            if (!str_ends_with($file->getFilename(), '.php')) {
                continue;
            }
            $relative = substr($file->getPathname(), strlen(self::root()) + 1);
            if (preg_match('/\bimplements\b[^{]*\b' . self::PORT . '\b/', self::code($relative)) === 1) {
                $implementers[] = $relative;
            }
        }

        $this->assertSame([self::ADAPTER], $implementers);
    }

    public function test_the_provider_binds_the_port_to_the_environment_adapter(): void
    {
        $provider = self::code(self::PROVIDER);

        $this->assertMatchesRegularExpression(
            '/bind\(\s*BootstrapClaimsPermitted::class\s*,[^;]*new\s+EnvironmentBootstrapClaimsPermitted\(\s*\(string\)\s*\$app->environment\(\)\s*,[^;]*config\(\s*\'identity\.bootstrap_claims\.enabled\'\s*\)/s',
            $provider,
        );
    }

    public function test_production_is_always_refused_and_only_local_or_testing_with_the_setting_is_permitted(): void
    {
        foreach (['production', 'staging', 'prod', 'Production', ''] as $environment) {
            $this->assertFalse((new EnvironmentBootstrapClaimsPermitted($environment, true))->permitted(), $environment);
        }
        $this->assertTrue((new EnvironmentBootstrapClaimsPermitted('local', true))->permitted());
        $this->assertTrue((new EnvironmentBootstrapClaimsPermitted('testing', true))->permitted());
        $this->assertFalse((new EnvironmentBootstrapClaimsPermitted('local', false))->permitted());
    }

    public function test_the_service_asks_the_lock_before_the_store(): void
    {
        $service = self::code(self::SERVICE);
        $lock = strpos($service, '->permitted()');
        $store = strpos($service, '->issueBootstrap(');

        $this->assertNotFalse($lock, 'IssueBootstrapClaim consults BootstrapClaimsPermitted');
        $this->assertNotFalse($store);
        $this->assertLessThan($store, $lock);
    }
}
