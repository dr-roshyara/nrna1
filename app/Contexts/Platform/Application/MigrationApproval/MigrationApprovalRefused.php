<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval;

use RuntimeException;

/**
 * PBDIGIT-359 (design §14): the run is refused BEFORE anything executes. The message names the target (connection
 * and database name, never credentials) and every violation, with its stable code.
 */
final class MigrationApprovalRefused extends RuntimeException
{
    /** @param list<Violation> $violations */
    public function __construct(public readonly string $target, public readonly array $violations)
    {
        $lines = array_map(static fn (Violation $v): string => "  [{$v->code}] " . ($v->migration !== '' ? "{$v->migration}: " : '') . $v->message, $violations);
        parent::__construct("Migration approval refused on {$target}. Nothing was run.\n" . implode("\n", $lines)
            . "\nSee developer_guide/platform/14_migration_approval_control_design.md (PBDIGIT-359).");
    }
}
