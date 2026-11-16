<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval;

/** PBDIGIT-359 (design §6): where an approved migration may run: the central database, or an organisation's own. */
enum MigrationScope: string
{
    case Central = 'central';
    case Organisation = 'organisation';
}
