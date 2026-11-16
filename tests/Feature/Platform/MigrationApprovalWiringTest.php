<?php

declare(strict_types=1);

namespace Tests\Feature\Platform;

use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalGate;
use App\Contexts\Platform\Infrastructure\MigrationApproval\ApprovedMigrator;
use App\Contexts\Platform\Infrastructure\MigrationApproval\GuardedMigrateCommand;
use App\Contexts\Platform\Infrastructure\MigrationApproval\GuardedWipeCommand;
use App\Contexts\Platform\Infrastructure\OrganisationMigrations;
use Illuminate\Database\Console\Migrations\FreshCommand;
use Illuminate\Database\Console\Migrations\MigrateCommand;
use Illuminate\Database\Console\Migrations\RefreshCommand;
use Illuminate\Database\Console\Migrations\ResetCommand;
use Illuminate\Database\Console\Migrations\RollbackCommand;
use Illuminate\Database\Console\WipeCommand;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

/**
 * PBDIGIT-359 M-20 / T12 / T13 (database-free): every application route to a migration reaches the GUARDED objects.
 * - `migrator` and `Migrator::class` are one instance, an ApprovedMigrator (an unaliased Migrator::class would
 *   autowire a fresh, unguarded migrator);
 * - the commands Artisan runs, and the ones that receive a migrator, hold that instance;
 * - provisioning's OrganisationMigrations holds it;
 * - no application code constructs a Migrator itself.
 */
final class MigrationApprovalWiringTest extends TestCase
{
    public function test_m20_the_migrator_and_its_class_alias_are_one_guarded_instance(): void
    {
        $m = app('migrator');

        $this->assertInstanceOf(ApprovedMigrator::class, $m);
        $this->assertSame($m, app(Migrator::class));
        $this->assertSame($m, app('migrator'));
        $this->assertInstanceOf(MigrationApprovalGate::class, app(MigrationApprovalGate::class));
    }

    public function test_m20_the_commands_artisan_runs_are_the_guarded_ones_and_share_the_guarded_migrator(): void
    {
        $all = Artisan::all();

        $this->assertInstanceOf(GuardedMigrateCommand::class, $all['migrate']);
        $this->assertInstanceOf(GuardedWipeCommand::class, $all['db:wipe']);
        $this->assertInstanceOf(GuardedMigrateCommand::class, app(MigrateCommand::class));
        $this->assertInstanceOf(GuardedWipeCommand::class, app(WipeCommand::class));
        foreach ([FreshCommand::class, RefreshCommand::class, ResetCommand::class, RollbackCommand::class, MigrateCommand::class] as $class) {
            $migrator = (fn () => $this->migrator ?? null)->call(app($class));
            if ($migrator !== null) {
                $this->assertSame(app('migrator'), $migrator, $class);
            }
        }
    }

    public function test_m20_provisioning_receives_the_guarded_migrator(): void
    {
        $o = app(OrganisationMigrations::class);

        $this->assertSame(app('migrator'), (fn () => $this->migrator)->call($o));
    }

    public function test_m20_no_application_code_constructs_a_migrator_itself(): void
    {
        $offenders = [];
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(base_path('app'), \FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }
            $src = (string) file_get_contents($file->getPathname());
            if (preg_match('/new\s+\\\\?(Illuminate\\\\Database\\\\Migrations\\\\)?Migrator\s*\(/', $src) === 1
                && !str_ends_with($file->getPathname(), 'MigrationApproval/ApprovedMigrator.php')) {
                $offenders[] = substr($file->getPathname(), strlen(base_path()) + 1);
            }
        }

        $this->assertSame([], $offenders);
    }

    public function test_m08_destructive_commands_are_not_prohibited_in_the_testing_environment(): void
    {
        $this->assertFalse((fn () => static::$prohibitedFromRunning ?? false)->call(new WipeCommand()));
    }
}
