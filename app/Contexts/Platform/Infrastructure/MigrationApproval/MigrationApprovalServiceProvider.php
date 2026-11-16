<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalGate;
use App\Contexts\Platform\Application\MigrationApproval\Ports\ApprovalManifestSource;
use App\Contexts\Platform\Application\MigrationApproval\Ports\ProtectedDatabaseClassifier;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Console\Migrations\MigrateCommand;
use Illuminate\Database\Console\WipeCommand;
use Illuminate\Database\Migrations\Migrator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

/**
 * PBDIGIT-359 (design §9, §10): wires the migration-approval control. Owned by Platform; no other context changes.
 * - `migrator` → ApprovedMigrator (Laravel already binds Migrator::class to `migrator`, so both resolve to it; T12);
 * - `migrate` → GuardedMigrateCommand; `db:wipe` → GuardedWipeCommand (migrate:fresh wipes through it);
 * - in a protected ENVIRONMENT, Laravel's own prohibition of fresh / refresh / reset / rollback / wipe as well;
 * - the gate and its ports are resolved on each use, so configuration (key, paths) is read when it is used.
 * MigrationApprovalWiringTest proves every route resolves to these.
 */
final class MigrationApprovalServiceProvider extends ServiceProvider
{
    private const UNPROTECTED_ENVIRONMENTS = ['local', 'testing'];

    public function register(): void
    {
        $this->mergeConfigFrom(base_path('config/migration_approval.php'), 'migration_approval');

        $this->app->bind(ApprovalManifestSource::class, static fn (Application $app): ApprovalManifestSource => new SignedJsonManifestSource(
            (string) $app['config']->get('migration_approval.manifest'),
            (string) $app['config']->get('migration_approval.signature'),
            $app['config']->get('migration_approval.public_key'),
        ));
        $this->app->bind(ProtectedDatabaseClassifier::class, static fn (Application $app): ProtectedDatabaseClassifier => new EnvironmentAndMarkerClassifier(
            (string) $app['config']->get('app.env'),
            static function (string $name) use ($app): array {
                $connection = $app['db']->connection($name);
                $driver = $connection->getDriverName();

                return [
                    'driver' => $driver,
                    'database' => (string) $connection->getDatabaseName(),
                    'marker' => $driver === 'pgsql'
                        ? $connection->selectOne("SELECT current_setting('" . EnvironmentAndMarkerClassifier::MARKER . "', true) AS v")?->v
                        : null,
                ];
            },
        ));
        $this->app->bind(MigrationApprovalGate::class, static fn (Application $app): MigrationApprovalGate => new MigrationApprovalGate(
            $app->make(ApprovalManifestSource::class),
            $app->make(ProtectedDatabaseClassifier::class),
        ));
        $this->app->bind(MigrationInventory::class, static fn (Application $app): MigrationInventory => new MigrationInventory(
            $app['migrator'],
            database_path('migrations'),
            array_values((array) $app['config']->get('organisation_routing.migration_paths')),
        ));

        $this->app->extend('migrator', static fn (Migrator $migrator, Application $app): Migrator => $migrator instanceof ApprovedMigrator
            ? $migrator
            : ApprovedMigrator::decorating($migrator, static fn (): MigrationApprovalGate => $app->make(MigrationApprovalGate::class)));
        // Migrator::class needs no alias: Laravel binds it to $app['migrator'] (MigrationServiceProvider::registerMigrator),
        // so it resolves to this guarded instance. MigrationApprovalWiringTest proves it (mutant P19 is equivalent).

        $this->app->extend(MigrateCommand::class, static fn (MigrateCommand $command, Application $app): MigrateCommand => $command instanceof GuardedMigrateCommand
            ? $command
            : new GuardedMigrateCommand($app['migrator'], $app[Dispatcher::class]));
        $this->app->extend(WipeCommand::class, static fn (WipeCommand $command): WipeCommand => $command instanceof GuardedWipeCommand ? $command : new GuardedWipeCommand());
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([Console\KeygenCommand::class, Console\DraftManifestCommand::class, Console\SignManifestCommand::class, Console\CheckManifestCommand::class]);
        }
        DB::prohibitDestructiveCommands(!in_array((string) $this->app['config']->get('app.env'), self::UNPROTECTED_ENVIRONMENTS, true));
    }
}
