<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval\Console;

/** PBDIGIT-359 (D-252): a secret-key path must be absolute and outside the repository, so it can never be committed. */
final class SecretKeyPath
{
    public static function isAcceptable(string $path, string $repository, ?string &$reason = null): bool
    {
        if ($path === '' || !str_starts_with($path, '/')) {
            $reason = 'give an absolute path for the secret key file (--out / --key)';

            return false;
        }
        $repo = rtrim((string) (realpath($repository) ?: $repository), '/') . '/';
        $dir = realpath(dirname($path)) ?: dirname($path);
        if (str_starts_with(rtrim($dir, '/') . '/', $repo)) {
            $reason = 'the secret key must live outside the repository';

            return false;
        }

        return true;
    }
}
