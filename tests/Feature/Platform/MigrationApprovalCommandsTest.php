<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Contexts\Platform\Application\MigrationApproval\ApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\MigrationScope;
use App\Contexts\Platform\Infrastructure\MigrationApproval\ManifestSigner;
use App\Contexts\Platform\Infrastructure\MigrationApproval\MigrationInventory;
use Tests\TestCase;

/**
 * PBDIGIT-359 (D-252, D-254; design §17): the operator commands, database-free.
 * - platform:migrations:keygen writes the SECRET key only outside the repository (0600, never overwritten) and prints
 *   the public key for deployment;
 * - platform:migrations:manifest writes an UNSIGNED draft of every migration file (central + organisation sets);
 * - platform:migrations:sign signs the manifest's exact bytes with a key file outside the repository;
 * - platform:migrations:check verifies the signature with the DEPLOYED key and that every file on disk is covered.
 * Paths are redirected to a temporary directory; no key or manifest is written into the repository.
 */
final class MigrationApprovalCommandsTest extends TestCase
{
    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dir = sys_get_temp_dir() . '/pbd-mac-' . bin2hex(random_bytes(6));
        mkdir($this->dir, 0700);
        config([
            'migration_approval.manifest' => "{$this->dir}/manifest.json",
            'migration_approval.signature' => "{$this->dir}/manifest.json.sig",
            'migration_approval.public_key' => null,
        ]);
    }

    protected function tearDown(): void
    {
        exec('rm -rf ' . escapeshellarg($this->dir));
        parent::tearDown();
    }

    private const APPROVAL = ['--ref' => 'D-254 baseline', '--by' => 'Human Arb Chief', '--at' => '2026-11-20'];

    public function test_keygen_writes_the_secret_key_outside_the_repository_only_and_prints_the_public_key(): void
    {
        $this->artisan('platform:migrations:keygen', ['--out' => base_path('storage/secret.key')])->assertFailed();
        $this->assertFileDoesNotExist(base_path('storage/secret.key'));

        $this->artisan('platform:migrations:keygen', ['--out' => "{$this->dir}/secret.key"])
            ->expectsOutputToContain('MIGRATION_APPROVAL_PUBLIC_KEY=')
            ->assertSuccessful();
        $this->assertSame('0600', substr(sprintf('%o', fileperms("{$this->dir}/secret.key")), -4));
        $this->assertSame(SODIUM_CRYPTO_SIGN_SECRETKEYBYTES, strlen((string) base64_decode(trim((string) file_get_contents("{$this->dir}/secret.key")), true)));

        $before = file_get_contents("{$this->dir}/secret.key");
        $this->artisan('platform:migrations:keygen', ['--out' => "{$this->dir}/secret.key"])->assertFailed();
        $this->assertSame($before, file_get_contents("{$this->dir}/secret.key"), 'never overwritten');
    }

    public function test_the_draft_lists_every_migration_file_of_both_sets_and_needs_an_approval(): void
    {
        $this->artisan('platform:migrations:manifest')->assertFailed();
        $this->assertFileDoesNotExist("{$this->dir}/manifest.json");

        $this->artisan('platform:migrations:manifest', self::APPROVAL)->assertSuccessful();

        $m = ApprovalManifest::fromJson((string) file_get_contents("{$this->dir}/manifest.json"));
        $files = app(MigrationInventory::class)->files();
        $this->assertCount(count($files), $m->migrations());
        $this->assertGreaterThan(200, count($files));
        $this->assertSame(MigrationScope::Organisation, $m->entry('2026_11_16_300500_create_platform_migration_executions')?->scope);
        $this->assertSame(MigrationScope::Central, $m->entry('2026_11_16_380000_create_platform_migration_executions')?->scope);
        $this->assertSame(MigrationScope::Organisation, $m->entry('2026_11_14_300000_create_organisation_identity')?->scope);
        $this->assertFileDoesNotExist("{$this->dir}/manifest.json.sig", 'the draft is never signed by the tool');
    }

    public function test_sign_then_check_with_the_deployed_key_passes_and_a_tampered_manifest_fails(): void
    {
        $this->artisan('platform:migrations:keygen', ['--out' => "{$this->dir}/secret.key"])->assertSuccessful();
        $secret = trim((string) file_get_contents("{$this->dir}/secret.key"));
        $public = base64_encode(sodium_crypto_sign_publickey_from_secretkey((string) base64_decode($secret, true)));
        $this->artisan('platform:migrations:manifest', self::APPROVAL)->assertSuccessful();

        $this->artisan('platform:migrations:sign', ['--key' => base_path('composer.json')])->assertFailed();
        $this->artisan('platform:migrations:sign', ['--key' => "{$this->dir}/secret.key"])->assertSuccessful();
        $this->assertTrue(ManifestSigner::verify((string) file_get_contents("{$this->dir}/manifest.json"), (string) file_get_contents("{$this->dir}/manifest.json.sig"), $public));

        $this->artisan('platform:migrations:check')->assertFailed();   // no deployed key
        config(['migration_approval.public_key' => $public]);
        $this->artisan('platform:migrations:check')->expectsOutputToContain('covered')->assertSuccessful();

        file_put_contents("{$this->dir}/manifest.json", str_replace('D-254 baseline', 'D-254 baselinE', (string) file_get_contents("{$this->dir}/manifest.json")));
        $this->artisan('platform:migrations:check')->expectsOutputToContain('MA-SIGNATURE')->assertFailed();
    }

    public function test_check_names_files_not_covered_by_the_signed_manifest(): void
    {
        $pair = sodium_crypto_sign_keypair();
        $bytes = json_encode(['format' => 1, 'entries' => []]) . "\n";
        file_put_contents("{$this->dir}/manifest.json", $bytes);
        file_put_contents("{$this->dir}/manifest.json.sig", ManifestSigner::sign($bytes, base64_encode(sodium_crypto_sign_secretkey($pair))));
        config(['migration_approval.public_key' => base64_encode(sodium_crypto_sign_publickey($pair))]);

        $this->artisan('platform:migrations:check')
            ->expectsOutputToContain('[MA-UNLISTED] 2026_11_16_380000_create_platform_migration_executions')
            ->assertFailed();
    }
}
