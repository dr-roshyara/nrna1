<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval\Console;

use App\Contexts\Platform\Application\MigrationApproval\ApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\InvalidApprovalManifest;
use App\Contexts\Platform\Infrastructure\MigrationApproval\ManifestBuilder;
use App\Contexts\Platform\Infrastructure\MigrationApproval\MigrationInventory;
use Illuminate\Console\Command;
use InvalidArgumentException;

/**
 * PBDIGIT-359 (D-254): writes the UNSIGNED draft manifest for review: every migration file of both sets. Unchanged
 * files keep their recorded approval; new or changed files take --ref / --by / --at (required when there are any).
 * It never signs: signing is the Human Arb Chief's act (platform:migrations:sign).
 */
final class DraftManifestCommand extends Command
{
    protected $signature = 'platform:migrations:manifest
        {--ref= : decision or story approving the new or changed migrations}
        {--by= : who approves them (D-251: the Human Arb Chief)}
        {--at= : approval date, YYYY-MM-DD}';
    protected $description = 'PBDIGIT-359: write the unsigned migration-approval manifest draft for review';

    public function handle(MigrationInventory $inventory, ManifestBuilder $builder): int
    {
        $path = (string) config('migration_approval.manifest');
        $previous = null;
        if (is_file($path)) {
            try {
                $previous = ApprovalManifest::fromJson((string) file_get_contents($path));
            } catch (InvalidApprovalManifest $e) {
                $this->error("Refused: the current manifest is invalid ({$e->getMessage()}); fix or remove it first.");

                return self::FAILURE;
            }
        }
        $given = array_filter(['ref' => $this->option('ref'), 'by' => $this->option('by'), 'at' => $this->option('at')], static fn ($v) => $v !== null);
        try {
            $draft = $builder->build($inventory->files(), base_path(), $previous, $given === [] ? null : $given + ['ref' => '', 'by' => '', 'at' => '']);
        } catch (InvalidArgumentException $e) {
            $this->error("Refused: {$e->getMessage()}");

            return self::FAILURE;
        }
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
        file_put_contents($path, $draft->bytes);
        $this->info(sprintf('Draft written to %s: %d entries; new or changed: %d. NOT signed.', $path, count(ApprovalManifest::fromJson($draft->bytes)->migrations()), count($draft->newOrChanged)));
        foreach ($draft->newOrChanged as $name) {
            $this->line("  new or changed: {$name}");
        }
        $this->line('Review every new or changed migration, then sign: php artisan platform:migrations:sign --key=<secret key file>');

        return self::SUCCESS;
    }
}
