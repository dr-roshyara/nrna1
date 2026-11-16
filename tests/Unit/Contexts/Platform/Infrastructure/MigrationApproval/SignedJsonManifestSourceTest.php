<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Platform\Infrastructure\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\InvalidApprovalManifest;
use App\Contexts\Platform\Infrastructure\MigrationApproval\ManifestSigner;
use App\Contexts\Platform\Infrastructure\MigrationApproval\SignedJsonManifestSource;
use PHPUnit\Framework\TestCase;
use Tests\Unit\Contexts\Platform\Application\MigrationApproval\ApprovalManifestTest;

/**
 * PBDIGIT-359 (D-252, design §8; M-17): the manifest is trusted only if its detached Ed25519 signature verifies
 * against the DEPLOYED public key. Keys here are throwaway pairs generated per test; no key is in the repository.
 */
final class SignedJsonManifestSourceTest extends TestCase
{
    private string $dir;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/pbd-ma-' . bin2hex(random_bytes(6));
        mkdir($this->dir, 0700);
    }

    protected function tearDown(): void
    {
        foreach (glob($this->dir . '/*') ?: [] as $f) {
            unlink($f);
        }
        rmdir($this->dir);
    }

    /** @return array{string, string} [secret, public], base64 */
    private static function keys(): array
    {
        $pair = sodium_crypto_sign_keypair();

        return [base64_encode(sodium_crypto_sign_secretkey($pair)), base64_encode(sodium_crypto_sign_publickey($pair))];
    }

    private function write(string $bytes, ?string $secret): SignedJsonManifestSource
    {
        file_put_contents("{$this->dir}/manifest.json", $bytes);
        if ($secret !== null) {
            file_put_contents("{$this->dir}/manifest.json.sig", ManifestSigner::sign($bytes, $secret) . "\n");
        }

        return new SignedJsonManifestSource("{$this->dir}/manifest.json", "{$this->dir}/manifest.json.sig", null);
    }

    private static function code(\Closure $f): string
    {
        try {
            $f();
        } catch (InvalidApprovalManifest $e) {
            return $e->code_;
        }
        self::fail('expected InvalidApprovalManifest');
    }

    public function test_a_correctly_signed_manifest_loads(): void
    {
        [$secret, $public] = self::keys();
        $bytes = ApprovalManifestTest::json([ApprovalManifestTest::entry('a')]);
        $this->write($bytes, $secret);

        $m = (new SignedJsonManifestSource("{$this->dir}/manifest.json", "{$this->dir}/manifest.json.sig", $public))->load();

        self::assertSame(['a'], $m->migrations());
        self::assertSame(hash('sha256', $bytes), $m->digest());
    }

    public function test_m17_a_manifest_edited_after_signing_is_refused(): void
    {
        [$secret, $public] = self::keys();
        $bytes = ApprovalManifestTest::json([ApprovalManifestTest::entry('a')]);
        $this->write($bytes, $secret);
        file_put_contents("{$this->dir}/manifest.json", ApprovalManifestTest::json([ApprovalManifestTest::entry('a'), ApprovalManifestTest::entry('self-approved')]));

        self::assertSame('MA-SIGNATURE', self::code(fn () => (new SignedJsonManifestSource("{$this->dir}/manifest.json", "{$this->dir}/manifest.json.sig", $public))->load()));
    }

    public function test_m17_a_signature_by_another_key_is_refused(): void
    {
        [$secret] = self::keys();
        [, $otherPublic] = self::keys();
        $this->write(ApprovalManifestTest::json([]), $secret);

        self::assertSame('MA-SIGNATURE', self::code(fn () => (new SignedJsonManifestSource("{$this->dir}/manifest.json", "{$this->dir}/manifest.json.sig", $otherPublic))->load()));
    }

    public function test_m17_a_missing_signature_or_key_is_refused(): void
    {
        [, $public] = self::keys();
        $this->write(ApprovalManifestTest::json([]), null);

        self::assertSame('MA-SIGNATURE', self::code(fn () => (new SignedJsonManifestSource("{$this->dir}/manifest.json", "{$this->dir}/manifest.json.sig", $public))->load()));
        self::assertSame('MA-SIGNATURE', self::code(fn () => (new SignedJsonManifestSource("{$this->dir}/manifest.json", "{$this->dir}/manifest.json.sig", null))->load()));
        self::assertSame('MA-SIGNATURE', self::code(fn () => (new SignedJsonManifestSource("{$this->dir}/manifest.json", "{$this->dir}/manifest.json.sig", '  '))->load()));
        self::assertSame('MA-SIGNATURE', self::code(fn () => (new SignedJsonManifestSource("{$this->dir}/manifest.json", "{$this->dir}/manifest.json.sig", 'not base64!'))->load()));
        self::assertSame('MA-SIGNATURE', self::code(fn () => (new SignedJsonManifestSource("{$this->dir}/manifest.json", "{$this->dir}/manifest.json.sig", base64_encode('short')))->load()));
    }

    public function test_a_garbled_signature_file_is_refused(): void
    {
        [, $public] = self::keys();
        $this->write(ApprovalManifestTest::json([]), null);
        file_put_contents("{$this->dir}/manifest.json.sig", "%%%\n");

        self::assertSame('MA-SIGNATURE', self::code(fn () => (new SignedJsonManifestSource("{$this->dir}/manifest.json", "{$this->dir}/manifest.json.sig", $public))->load()));
    }

    public function test_an_unreadable_manifest_is_refused(): void
    {
        [, $public] = self::keys();

        self::assertSame('MA-MANIFEST', self::code(fn () => (new SignedJsonManifestSource("{$this->dir}/absent.json", "{$this->dir}/absent.json.sig", $public))->load()));
    }

    public function test_a_validly_signed_but_malformed_manifest_is_still_refused(): void
    {
        [$secret, $public] = self::keys();
        $this->write('{"format":1,"entries":[{"migration":"a"}]}', $secret);

        self::assertSame('MA-MANIFEST', self::code(fn () => (new SignedJsonManifestSource("{$this->dir}/manifest.json", "{$this->dir}/manifest.json.sig", $public))->load()));
    }

    public function test_the_signer_refuses_a_malformed_secret_key_without_echoing_it(): void
    {
        try {
            ManifestSigner::sign('x', base64_encode('not-a-key'));
            self::fail('expected a refusal');
        } catch (\InvalidArgumentException $e) {
            self::assertStringNotContainsString(base64_encode('not-a-key'), $e->getMessage());
        }
    }
}
