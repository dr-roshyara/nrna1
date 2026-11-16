<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalGate;
use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalRefused;
use App\Contexts\Platform\Application\MigrationApproval\Violation;
use Illuminate\Database\Console\Migrations\MigrateCommand;

/**
 * PBDIGIT-359 (design §5 T1, T2, T10; §10): `migrate`, bound in place of Laravel's command. Before Laravel prepares the
 * database (which would create the `migrations` table), it:
 * - refuses a schema dump (--schema-path, or database/schema/<connection>-schema.*) on a protected database;
 * - with --pretend: refuses only if it would create the history table on a protected database (D-256);
 * - otherwise approves the WHOLE pending set of the paths this command will run (the early check).
 * The migrator checks again when it runs (the hard layer), so a route that skips this command is still guarded.
 * A command subclass, not a CommandStarting listener: Laravel dispatches that event only when it reroutes Symfony's
 * console events (not while running unit tests), so a listener would be a guard that can be absent.
 */
class GuardedMigrateCommand extends MigrateCommand
{
    protected function prepareDatabase()
    {
        $migrator = $this->migrator;
        if (!$migrator instanceof ApprovedMigrator) {
            throw new MigrationApprovalRefused("connection '" . (string) $this->option('database') . "'", [new Violation('MA-GUARD', '', 'the migrator is not the guarded one')]);
        }
        $connection = $migrator->resolveConnection($this->option('database'));
        if (is_file($this->schemaPath($connection)) || $this->option('schema-path')) {
            app(MigrationApprovalGate::class)->assertMayLoadSchemaDump((string) $connection->getName());
        }
        if ($this->option('pretend')) {
            $migrator->assertMayPretend();
        } else {
            $migrator->assertApprovedFor($this->getMigrationPaths());
        }

        parent::prepareDatabase();
    }

    protected function loadSchemaState()
    {
        $connection = $this->migrator->resolveConnection($this->option('database'));
        if (is_file($this->schemaPath($connection))) {
            app(MigrationApprovalGate::class)->assertMayLoadSchemaDump((string) $connection->getName());
        }

        parent::loadSchemaState();
    }
}
