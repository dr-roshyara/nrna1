<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval;

/** PBDIGIT-359 (design §14): one reason a run is refused: a stable code, the migration concerned (or ''), a message. */
final class Violation
{
    public function __construct(public readonly string $code, public readonly string $migration, public readonly string $message)
    {
    }
}
