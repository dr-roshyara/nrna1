<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval\Ports;

use App\Contexts\Platform\Application\MigrationApproval\ApprovalManifest;
use App\Contexts\Platform\Application\MigrationApproval\InvalidApprovalManifest;

/** PBDIGIT-359 (D-252): loads the manifest ONLY after its signature verifies against the deployed public key. */
interface ApprovalManifestSource
{
    /** @throws InvalidApprovalManifest when unreadable, malformed, unsigned or wrongly signed */
    public function load(): ApprovalManifest;
}
