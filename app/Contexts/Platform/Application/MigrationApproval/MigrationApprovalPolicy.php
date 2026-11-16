<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval;

/**
 * PBDIGIT-359 (design §6, §7, §9; D-252): the rule, over the WHOLE pending set. Each pending migration must be
 * listed, readable, byte-identical to its approved SHA-256, and approved for the target's scope. Every violation is
 * reported; one is enough to refuse the set. Entries for migrations that are not pending are not consulted.
 */
final class MigrationApprovalPolicy
{
    /** @param list<PendingMigration> $pending */
    public function verdict(array $pending, ApprovalManifest $manifest, MigrationScope $scope): Verdict
    {
        $violations = [];
        foreach ($pending as $p) {
            $entry = $manifest->entry($p->name);
            if ($entry === null) {
                $violations[] = new Violation('MA-UNLISTED', $p->name, "{$p->name} is not in the approval manifest");
                continue;
            }
            if ($p->sha256 === null) {
                $violations[] = new Violation('MA-FILE', $p->name, "{$p->name}: the migration file cannot be read");
                continue;
            }
            if (!hash_equals($entry->sha256, $p->sha256)) {
                $violations[] = new Violation('MA-CHANGED', $p->name, sprintf('%s changed after approval (approved %s…, found %s…)', $p->name, substr($entry->sha256, 0, 12), substr($p->sha256, 0, 12)));
                continue;
            }
            if ($entry->scope !== $scope) {
                $violations[] = new Violation('MA-SCOPE', $p->name, "{$p->name} is approved for {$entry->scope->value} databases, not {$scope->value}");
            }
        }

        return new Verdict($violations);
    }
}
