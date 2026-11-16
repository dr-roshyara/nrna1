<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\MigrationScope;
use Illuminate\Database\Migrations\Migrator;

/**
 * PBDIGIT-359 (D-254): every migration file the application can run, with its scope, found exactly as Laravel finds
 * them (one `*_*.php` glob per path, no recursion):
 * - central: the migrator's registered paths (loadMigrationsFrom) plus database/migrations, as `migrate` does;
 * - organisation: config organisation_routing.migration_paths, as provisioning does.
 */
final class MigrationInventory
{
    /** @param list<string> $organisationPaths */
    public function __construct(private readonly Migrator $migrator, private readonly string $centralPath, private readonly array $organisationPaths)
    {
    }

    /** @return array<string, MigrationScope> absolute path => scope */
    public function files(): array
    {
        $files = [];
        foreach ([...$this->migrator->paths(), $this->centralPath] as $path) {
            foreach (array_keys($this->migrator->getMigrationFiles([$path])) as $name) {
                $files[realpath("{$path}/{$name}.php") ?: "{$path}/{$name}.php"] = MigrationScope::Central;
            }
        }
        foreach ($this->organisationPaths as $path) {
            foreach (array_keys($this->migrator->getMigrationFiles([$path])) as $name) {
                $files[realpath("{$path}/{$name}.php") ?: "{$path}/{$name}.php"] = MigrationScope::Organisation;
            }
        }
        ksort($files, SORT_STRING);

        return $files;
    }
}
