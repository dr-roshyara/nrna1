<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\Ports\ApprovalManifestSource;
use App\Contexts\Platform\Application\MigrationApproval\Ports\ProtectedDatabaseClassifier;
use Throwable;

/**
 * PBDIGIT-359 (design §9, §13, §14; D-251 … D-256): decides, for ONE target connection, whether a pending set may run.
 * FAIL CLOSED: a classifier error counts as protected; a manifest that cannot be loaded and verified refuses
 * everything; an unexpected error refuses without echoing its message (it may contain configuration).
 */
final class MigrationApprovalGate
{
    public function __construct(
        private readonly ApprovalManifestSource $manifests,
        private readonly ProtectedDatabaseClassifier $classifier,
        private readonly MigrationApprovalPolicy $policy = new MigrationApprovalPolicy(),
    ) {
    }

    public function isProtected(string $connection): bool
    {
        try {
            return $this->classifier->isProtected($connection);
        } catch (Throwable) {
            return true;
        }
    }

    /**
     * @param list<PendingMigration> $pending
     * @throws MigrationApprovalRefused
     */
    public function check(string $connection, array $pending): GateDecision
    {
        if (!$this->isProtected($connection)) {
            return GateDecision::unprotected();
        }
        $target = $this->describe($connection);
        try {
            if (!$this->classifier->supportsApproval($connection)) {
                throw new MigrationApprovalRefused($target, [new Violation('MA-CONNECTION', '', 'migrations on protected databases run on PostgreSQL connections only')]);
            }
            $manifest = $this->manifests->load();
            $verdict = $this->policy->verdict($pending, $manifest, $this->classifier->scopeOf($connection));
        } catch (MigrationApprovalRefused $e) {
            throw $e;
        } catch (InvalidApprovalManifest $e) {
            throw new MigrationApprovalRefused($target, [new Violation($e->code_, '', $e->getMessage())]);
        } catch (Throwable $e) {
            throw new MigrationApprovalRefused($target, [new Violation('MA-GUARD', '', 'the approval check failed (' . (new \ReflectionClass($e))->getShortName() . ')')]);
        }
        if (!$verdict->isApproved()) {
            throw new MigrationApprovalRefused($target, $verdict->violations());
        }

        return GateDecision::approved($manifest);
    }

    /** rollback, reset, refresh, fresh, wipe: never on a protected database (design §5 T9; §18: corrections go forward) */
    public function assertMayRunDestructive(string $connection, string $operation): void
    {
        if ($this->isProtected($connection)) {
            throw new MigrationApprovalRefused($this->describe($connection), [new Violation('MA-DESTRUCTIVE', '', "{$operation} is not allowed on a protected database; a correction is a new, approved forward migration")]);
        }
    }

    /** loading a schema dump creates tables without migration files (design §5 T10) */
    public function assertMayLoadSchemaDump(string $connection): void
    {
        if ($this->isProtected($connection)) {
            throw new MigrationApprovalRefused($this->describe($connection), [new Violation('MA-SCHEMA-DUMP', '', 'loading a schema dump is not allowed on a protected database')]);
        }
    }

    private function describe(string $connection): string
    {
        try {
            return $this->classifier->describe($connection);
        } catch (Throwable) {
            return "connection '{$connection}'";
        }
    }
}
