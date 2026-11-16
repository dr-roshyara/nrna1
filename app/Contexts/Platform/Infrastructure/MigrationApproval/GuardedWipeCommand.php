<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalGate;
use Illuminate\Database\Console\WipeCommand;

/**
 * PBDIGIT-359 (design §5 T9): `db:wipe`, bound in place of Laravel's command. It drops tables without the migrator,
 * so it is guarded itself; `migrate:fresh` wipes through this command and is refused with it. Laravel's own
 * prohibition (DB::prohibitDestructiveCommands, set in a protected environment) still applies first.
 */
class GuardedWipeCommand extends WipeCommand
{
    public function handle()
    {
        if (!$this->isProhibited()) {
            $database = $this->input->getOption('database');
            app(MigrationApprovalGate::class)->assertMayRunDestructive((string) app('db')->connection($database)->getName(), 'db:wipe');
        }

        return parent::handle();
    }
}
