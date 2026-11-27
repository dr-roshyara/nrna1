<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\Console;

use App\Contexts\Platform\Infrastructure\DedicatedProvisioningProcess;
use App\Contexts\Platform\Infrastructure\FoundingRecordsInDedicatedProcess;
use App\Contexts\Platform\Infrastructure\FoundingSubmissionCodec;
use App\Contexts\Platform\Infrastructure\OrganisationDatabasePreparer;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Console\Command;

/**
 * PBDIGIT-345 task 5b: the DEDICATED PROVISIONING PROCESS of one organisation (founding step 3). Started by
 * ProcessOrganisationProvisioner; an administrator does not run it by hand (founding is driven by FoundOrganisation).
 * Exit 0 = prepared; otherwise exit 1 and one line on stderr saying why (never a credential).
 *
 * PBDIGIT-419 S-6c-1 (D-433 Q-4): `--founding-records` is founding step 6 in the same dedicated process. The submission
 * (founding documents, the registrar's delivery address) is read from STANDARD INPUT only and held in memory; it is
 * never echoed, logged or written. The one error line names the cause only (never bytes, an address or a code).
 */
final class PrepareOrganisationDatabaseCommand extends Command
{
    protected $signature = 'platform:prepare-organisation-database {organisation : the organisation id (UUID)}
        {--repair : task 11 (E-4): re-apply the organisation migration set to a migration-failed organisation}
        {--founding-records : PBDIGIT-419 S-6c-1: founding step 6; the submission is read from standard input}';

    protected $description = 'Founding step 3: prepare one organisation\'s own database (its dedicated process).';

    public function handle(OrganisationDatabasePreparer $preparer, FoundingRecordsInDedicatedProcess $founding): int
    {
        try {
            $id = TenantId::fromString((string) $this->argument('organisation'));
            DedicatedProvisioningProcess::enter($id);
            if ($this->option('founding-records')) {
                $founding->write($id, FoundingSubmissionCodec::decode((string) file_get_contents('php://stdin')));

                return self::SUCCESS;
            }
            $this->option('repair') ? $preparer->repair($id) : $preparer->prepare($id);
        } catch (\Throwable $e) {
            $this->getOutput()->getErrorStyle()->writeln(str_replace(["\r", "\n"], ' ', $e::class . ': ' . $e->getMessage()));

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
