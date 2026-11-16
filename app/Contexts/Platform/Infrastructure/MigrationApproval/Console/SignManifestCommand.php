<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval\Console;

use App\Contexts\Platform\Application\MigrationApproval\ApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\InvalidApprovalManifest;
use App\Contexts\Platform\Infrastructure\MigrationApproval\ManifestSigner;
use Illuminate\Console\Command;
use InvalidArgumentException;

/**
 * PBDIGIT-359 (D-251, D-252): the Human Arb Chief's approval act. Signs the manifest's EXACT bytes with the secret key
 * file (outside the repository) and writes the detached signature beside it. Signing a manifest approves every entry
 * in it: review first. Runs on the Human Arb Chief's machine only; the key never reaches a server.
 */
final class SignManifestCommand extends Command
{
    protected $signature = 'platform:migrations:sign {--key= : absolute path of the SECRET key file, outside the repository}';
    protected $description = 'PBDIGIT-359: sign the migration-approval manifest (the Human Arb Chief\'s approval act)';

    public function handle(): int
    {
        $key = (string) $this->option('key');
        if (!SecretKeyPath::isAcceptable($key, base_path(), $reason)) {
            $this->error("Refused: {$reason}");

            return self::FAILURE;
        }
        $manifest = (string) config('migration_approval.manifest');
        $bytes = is_file($manifest) ? file_get_contents($manifest) : false;
        $secret = is_file($key) ? file_get_contents($key) : false;
        if ($bytes === false || $secret === false) {
            $this->error('Refused: the manifest or the key file cannot be read.');

            return self::FAILURE;
        }
        try {
            $parsed = ApprovalManifest::fromJson($bytes);
            $signature = ManifestSigner::sign($bytes, $secret);
        } catch (InvalidApprovalManifest|InvalidArgumentException $e) {
            $this->error("Refused: {$e->getMessage()}");

            return self::FAILURE;
        } finally {
            sodium_memzero($secret);
        }
        file_put_contents((string) config('migration_approval.signature'), $signature . "\n");
        $this->info(sprintf('Signed %d entries; manifest SHA-256 %s.', count($parsed->migrations()), $parsed->digest()));

        return self::SUCCESS;
    }
}
