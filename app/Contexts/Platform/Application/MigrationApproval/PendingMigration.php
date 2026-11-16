<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval;

/** PBDIGIT-359: a migration about to run: its Laravel name and the SHA-256 of its exact bytes (null = unreadable). */
final class PendingMigration
{
    public function __construct(public readonly string $name, public readonly ?string $sha256)
    {
    }
}
