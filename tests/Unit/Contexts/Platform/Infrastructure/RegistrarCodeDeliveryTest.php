<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Platform\Infrastructure;

use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Platform\Infrastructure\DevelopmentFileRegistrarCodeDelivery;
use App\Contexts\Platform\Infrastructure\EnvironmentSyntheticPilots;
use App\Contexts\Platform\Infrastructure\RefusingRegistrarCodeDelivery;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * PBDIGIT-419 S-6c-1 (D-428 (8), D-429 DD-5 (2), D-433 Q-8): delivering the founding registrar's code, and the
 * synthetic-pilot gate.
 * - the default delivery REFUSES, in every environment;
 * - the development delivery cannot be BUILT outside `local` / `testing`, accepts only addresses in the reserved `.test`
 *   domain (RFC 6761), and writes the code to a dedicated, owner-only file — never to a log;
 * - the gate permits only an allow-listed organisation, and only in `local` / `testing`.
 */
final class RegistrarCodeDeliveryTest extends TestCase
{
    private const O = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    private string $dir;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/pbdigit419-s6c1-' . bin2hex(random_bytes(5));
    }

    protected function tearDown(): void
    {
        foreach (glob($this->dir . '/*') ?: [] as $f) {
            unlink($f);
        }
        if (is_dir($this->dir)) {
            rmdir($this->dir);
        }
    }

    public function test_the_default_delivery_refuses_everywhere(): void
    {
        $this->expectException(FoundingStepRefused::class);
        (new RefusingRegistrarCodeDelivery())->deliver(TenantId::fromString(self::O), 'registrar@synthetic-pilot.test', 'CODE');
    }

    public function test_the_development_delivery_cannot_be_built_outside_local_or_testing(): void
    {
        foreach (['production', 'staging', 'Production', 'prod', ''] as $environment) {
            try {
                new DevelopmentFileRegistrarCodeDelivery($environment, $this->dir);
                $this->fail("built in '{$environment}'");
            } catch (\LogicException) {
                $this->addToAssertionCount(1);
            }
        }
        $this->assertFalse(is_dir($this->dir), 'nothing was created');
    }

    public function test_the_development_delivery_accepts_only_the_reserved_test_domain(): void
    {
        $delivery = new DevelopmentFileRegistrarCodeDelivery('testing', $this->dir);
        foreach (['registrar@example.com', 'registrar@synthetic-pilot.test.com', 'registrar@test', 'registrar@sub.example.org', 'not-an-address'] as $address) {
            try {
                $delivery->deliver(TenantId::fromString(self::O), $address, 'CODE-1');
                $this->fail("delivered to {$address}");
            } catch (FoundingStepRefused $e) {
                $this->assertStringNotContainsString('CODE-1', $e->getMessage(), 'a refusal never carries the code');
            }
        }
        $this->assertSame([], glob($this->dir . '/*') ?: [], 'nothing was written');
    }

    public function test_whether_a_delivery_is_possible_is_known_before_a_code_exists(): void
    {
        // review S6c1-8: asked before Identity issues anything
        $this->assertFalse((new RefusingRegistrarCodeDelivery())->accepts('registrar@synthetic-pilot.test'));
        $dev = new DevelopmentFileRegistrarCodeDelivery('testing', $this->dir);
        $this->assertTrue($dev->accepts('registrar@synthetic-pilot.test'));
        $this->assertFalse($dev->accepts('registrar@example.com'));
        $this->assertFalse($dev->accepts('not-an-address'));
    }

    public function test_a_directory_this_process_does_not_own_is_refused_not_chmod_ed(): void
    {
        // review S6c1-11: e.g. a shared /tmp (owned by root) configured by mistake
        $shared = sys_get_temp_dir();
        if (fileowner($shared) === posix_geteuid()) {
            $this->markTestSkipped('the temporary directory is owned by this user here');
        }
        $before = fileperms($shared);
        try {
            (new DevelopmentFileRegistrarCodeDelivery('testing', $shared))->deliver(TenantId::fromString(self::O), 'registrar@synthetic-pilot.test', 'CODE-1');
            $this->fail('wrote into a directory this process does not own');
        } catch (FoundingStepRefused) {
            $this->addToAssertionCount(1);
        }
        clearstatcache();
        $this->assertSame($before, fileperms($shared), 'its permissions are untouched');
        $this->assertFileDoesNotExist($shared . '/' . self::O . '.txt');
    }

    public function test_the_development_delivery_writes_the_code_to_an_owner_only_file_for_the_organisation(): void
    {
        $delivery = new DevelopmentFileRegistrarCodeDelivery('local', $this->dir);
        $delivery->deliver(TenantId::fromString(self::O), 'Registrar@Synthetic-Pilot.TEST', 'ABCDE-FGHJK');

        $file = $this->dir . '/' . self::O . '.txt';
        $this->assertFileExists($file);
        $this->assertStringContainsString('ABCDE-FGHJK', (string) file_get_contents($file));
        $this->assertStringNotContainsStringIgnoringCase('synthetic-pilot.test', (string) file_get_contents($file),
            'review S6c1-4 / D-433 Q-5: the address is used to deliver, never stored');
        $this->assertSame('0600', substr(sprintf('%o', fileperms($file)), -4), 'only the owner can read the code');
        $this->assertSame('0700', substr(sprintf('%o', fileperms($this->dir)), -4));

        $delivery->deliver(TenantId::fromString(self::O), 'registrar@synthetic-pilot.test', 'KLMNP-QRSTV');
        $this->assertStringNotContainsString('ABCDE-FGHJK', (string) file_get_contents($file), 'a reissued code replaces the revoked one');
    }

    public function test_the_gate_permits_only_an_allow_listed_organisation_in_local_or_testing(): void
    {
        $o = TenantId::fromString(self::O);
        $other = TenantId::fromString('1c8f6b41-5d2e-4e6f-8b4a-3e6d9f2a5b71');
        $this->assertTrue((new EnvironmentSyntheticPilots('testing', [self::O]))->permits($o));
        $this->assertTrue((new EnvironmentSyntheticPilots('local', [self::O]))->permits($o));
        foreach ([
            'production' => new EnvironmentSyntheticPilots('production', [self::O]),
            'staging' => new EnvironmentSyntheticPilots('staging', [self::O]),
            'empty allow-list' => new EnvironmentSyntheticPilots('testing', []),
        ] as $what => $gate) {
            $this->assertFalse($gate->permits($o), $what);
        }
        $this->assertFalse((new EnvironmentSyntheticPilots('testing', [self::O]))->permits($other), 'not on the list');
    }
}
