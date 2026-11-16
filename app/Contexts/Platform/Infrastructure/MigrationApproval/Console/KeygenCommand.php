<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval\Console;

use Illuminate\Console\Command;

/**
 * PBDIGIT-359 (D-252): makes the Human Arb Chief's Ed25519 key pair, on the Human Arb Chief's own machine.
 * The SECRET key is written only OUTSIDE the repository, mode 0600, never over an existing file; the PUBLIC key is
 * printed for deployment (MIGRATION_APPROVAL_PUBLIC_KEY). The secret key is never printed.
 */
final class KeygenCommand extends Command
{
    protected $signature = 'platform:migrations:keygen {--out= : absolute path of the new SECRET key file, outside the repository}';
    protected $description = 'PBDIGIT-359: make the migration-approval key pair (secret key to a file outside the repository; public key printed)';

    public function handle(): int
    {
        $out = (string) $this->option('out');
        if (!SecretKeyPath::isAcceptable($out, base_path(), $reason)) {
            $this->error("Refused: {$reason}");

            return self::FAILURE;
        }
        if (file_exists($out)) {
            $this->error("Refused: {$out} exists; a key file is never overwritten.");

            return self::FAILURE;
        }
        $pair = sodium_crypto_sign_keypair();
        $secret = base64_encode(sodium_crypto_sign_secretkey($pair));
        $public = base64_encode(sodium_crypto_sign_publickey($pair));
        sodium_memzero($pair);
        $old = umask(0077);
        try {
            if (file_put_contents($out, $secret . "\n", LOCK_EX) === false) {
                $this->error("Refused: cannot write {$out}.");

                return self::FAILURE;
            }
        } finally {
            umask($old);
        }
        chmod($out, 0600);
        $this->info("Secret key written to {$out} (0600). Keep it offline; never commit, copy to a server, or share it.");
        $this->line('Deploy the PUBLIC key with the application environment:');
        $this->line("MIGRATION_APPROVAL_PUBLIC_KEY={$public}");

        return self::SUCCESS;
    }
}
