<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\Ports;

use App\Contexts\Platform\Application\FoundingSubmission;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (D-433 Q-4): runs founding step 6 in the organisation's DEDICATED provisioning process, routed to
 * that one organisation. The submission travels in memory only (the child's standard input), never through storage.
 * A refusal or failure inside is reported as FoundingStepRefused or ProvisioningFailed, without bytes or address.
 */
interface FoundingRecordsProvisioner
{
    public function record(TenantId $organisation, FoundingSubmission $submission): void;
}
