<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval\Console;

use App\Contexts\Platform\Application\MigrationApproval\InvalidApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalPolicy;
use App\Contexts\Platform\Application\MigrationApproval\MigrationScope;
use App\Contexts\Platform\Application\MigrationApproval\PendingMigration;
use App\Contexts\Platform\Application\MigrationApproval\Ports\ApprovalManifestSource;
use App\Contexts\Platform\Infrastructure\MigrationApproval\MigrationInventory;
use Illuminate\Console\Command;

/**
 * PBDIGIT-359 (design §17): a pre-deployment check that touches no database. It verifies the manifest's signature
 * against the DEPLOYED public key and that every migration file on disk is covered (listed, same bytes, right scope).
 * It does not run or approve anything; `migrate` and provisioning enforce the rule themselves.
 */
final class CheckManifestCommand extends Command
{
    protected $signature = 'platform:migrations:check';
    protected $description = 'PBDIGIT-359: verify the signed manifest against the deployed key and every migration file on disk';

    public function handle(ApprovalManifestSource $source, MigrationInventory $inventory): int
    {
        try {
            $manifest = $source->load();
        } catch (InvalidApprovalManifest $e) {
            $this->error("[{$e->code_}] {$e->getMessage()}");

            return self::FAILURE;
        }
        $policy = new MigrationApprovalPolicy();
        $violations = [];
        foreach ([MigrationScope::Central, MigrationScope::Organisation] as $scope) {
            $pending = [];
            foreach ($inventory->files() as $path => $fileScope) {
                if ($fileScope === $scope) {
                    $pending[] = new PendingMigration(basename($path, '.php'), hash_file('sha256', $path) ?: null);
                }
            }
            $violations = [...$violations, ...$policy->verdict($pending, $manifest, $scope)->violations()];
        }
        foreach ($violations as $v) {
            $this->line("[{$v->code}] {$v->migration}: {$v->message}");
        }
        if ($violations !== []) {
            $this->error(count($violations) . ' migration file(s) are not covered by the signed manifest.');

            return self::FAILURE;
        }
        $this->info(sprintf('Signature verified; all %d migration files covered (manifest SHA-256 %s).', count($inventory->files()), $manifest->digest()));

        return self::SUCCESS;
    }
}
