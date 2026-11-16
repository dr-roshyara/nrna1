<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\GateDecision;
use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalGate;
use App\Contexts\Platform\Application\MigrationApproval\MigrationApprovalRefused;
use App\Contexts\Platform\Application\MigrationApproval\PendingMigration;
use App\Contexts\Platform\Application\MigrationApproval\Violation;
use Closure;
use Illuminate\Database\Migrations\Migrator;
use RuntimeException;
use Throwable;

/**
 * PBDIGIT-359 (design §9, §10; D-251 … D-256): Laravel's migrator, guarded. It is THE `migrator` singleton (Laravel
 * binds Migrator::class to it too), so every route that runs a migration through the application reaches it:
 * `migrate` with any --path / --database, Artisan::call, the legacy installer, and organisation provisioning.
 *
 * - runPending(): the WHOLE pending set is approved before parent::runPending runs the first one (M-09). Not an event
 *   listener: Laravel's MigrationsStarted carries no file list and is dispatched only if a dispatcher exists.
 * - rollback() / reset(): refused on a protected database (refresh, reset and rollback all come here).
 * - D-255: on a protected database each executed migration leaves a row in `platform_migration_executions` in THAT
 *   database. A protected run is refused (MA-EVIDENCE) unless the table exists or the set itself creates it; rows made
 *   before the table exists are kept and written as soon as it does. The row is written after Laravel logs the
 *   migration (not atomically with the DDL; design §15's stated limit).
 * - --pretend is allowed without approval (D-256): Laravel then runs nothing.
 */
class ApprovedMigrator extends Migrator
{
    public const EVIDENCE_TABLE = 'platform_migration_executions';
    public const CENTRAL_EVIDENCE = '2026_11_16_380000_create_platform_migration_executions';
    public const ORGANISATION_EVIDENCE = '2026_11_16_300500_create_platform_migration_executions';

    private Closure $gate;
    private ?GateDecision $decision = null;
    /** @var list<array<string, string>> */
    private array $records = [];

    /** @param Closure(): MigrationApprovalGate $gate resolved at each check, so configuration is read when it is used */
    public static function decorating(Migrator $migrator, Closure $gate): self
    {
        $guarded = new self($migrator->repository, $migrator->resolver, $migrator->files, $migrator->events);
        $guarded->gate = $gate;
        $guarded->paths = $migrator->paths;
        $guarded->output = $migrator->output;

        return $guarded;
    }

    private function gate(): MigrationApprovalGate
    {
        return ($this->gate)();
    }

    /** the connection this migrator acts on now (--database, usingConnection(), or the default) */
    public function target(): string
    {
        return (string) $this->resolveConnection($this->connection)->getName();
    }

    public function runPending(array $migrations, array $options = [])
    {
        if (($options['pretend'] ?? false) === true || $migrations === []) {
            return parent::runPending($migrations, $options);
        }
        $this->decision = $this->approve($migrations);
        $this->records = [];
        try {
            parent::runPending($migrations, $options);
        } catch (Throwable $e) {
            $this->flushRecords();
            $this->decision = null;
            throw $e;
        }
        $this->flushRecords();
        $this->decision = null;
        if ($this->records !== []) {
            throw new RuntimeException('PBDIGIT-359: migrations ran but their execution records could not be written (no ' . self::EVIDENCE_TABLE . ' table).');
        }
    }

    /**
     * The early check, before ANY bookkeeping change (the command calls it before creating the `migrations` table;
     * provisioning before creating the organisation's history). Same rule as runPending.
     *
     * @param list<string> $paths
     */
    public function assertApprovedFor(array $paths): void
    {
        $ran = $this->repositoryExists() ? $this->repository->getRan() : [];
        $this->approve($this->pendingMigrations($this->getMigrationFiles($paths), $ran));
    }

    /** --pretend changes nothing, except that Laravel would create the history table first: refused on a protected database without one */
    public function assertMayPretend(): void
    {
        if (!$this->repositoryExists() && $this->gate()->isProtected($this->target())) {
            throw new MigrationApprovalRefused($this->gate()->describe($this->target()), [new Violation('MA-PRETEND', '', '--pretend on a protected database needs an existing migrations table (it would create one)')]);
        }
    }

    public function rollback($paths = [], array $options = [])
    {
        if (($options['pretend'] ?? false) !== true) {
            $this->gate()->assertMayRunDestructive($this->target(), 'migrate:rollback');
        }

        return parent::rollback($paths, $options);
    }

    public function reset($paths = [], $pretend = false)
    {
        if ($pretend !== true) {
            $this->gate()->assertMayRunDestructive($this->target(), 'migrate:reset');
        }

        return parent::reset($paths, $pretend);
    }

    protected function runUp($file, $batch, $pretend)
    {
        parent::runUp($file, $batch, $pretend);
        if ($pretend || $this->decision === null || !$this->decision->protected) {
            return;
        }
        $name = $this->getMigrationName($file);
        if (!in_array($name, $this->repository->getRan(), true)) {
            return;   // skipped by shouldRun(): nothing executed, nothing to record
        }
        $this->records[] = [
            'migration' => $name,
            'sha256' => (string) hash_file('sha256', $file),
            'manifest_sha256' => (string) $this->decision->manifestDigest,
            'approval_ref' => (string) $this->decision->approvalRefOf($name),
            'executed_by' => self::operator(),
        ];
        $this->flushRecords();
    }

    /** @param list<string> $files */
    private function approve(array $files): GateDecision
    {
        $target = $this->target();
        $pending = array_map(fn (string $f): PendingMigration => new PendingMigration(
            $this->getMigrationName($f),
            is_file($f) && is_readable($f) ? (hash_file('sha256', $f) ?: null) : null,
        ), array_values($files));
        $decision = $this->gate()->check($target, $pending);
        if ($decision->protected && $pending !== [] && !$this->evidenceTableExists()) {
            $names = array_map(static fn (PendingMigration $p): string => $p->name, $pending);
            if (!in_array(self::CENTRAL_EVIDENCE, $names, true) && !in_array(self::ORGANISATION_EVIDENCE, $names, true)) {
                throw new MigrationApprovalRefused($this->gate()->describe($target), [new Violation('MA-EVIDENCE', '', 'the database has no ' . self::EVIDENCE_TABLE . ' table and this run does not create it')]);
            }
        }

        return $decision;
    }

    private function evidenceTableExists(): bool
    {
        return $this->resolveConnection($this->connection)->getSchemaBuilder()->hasTable(self::EVIDENCE_TABLE);
    }

    private function flushRecords(): void
    {
        if ($this->records === [] || !$this->evidenceTableExists()) {
            return;
        }
        $this->resolveConnection($this->connection)->table(self::EVIDENCE_TABLE)->insert($this->records);
        $this->records = [];
    }

    private static function operator(): string
    {
        if (function_exists('posix_geteuid') && function_exists('posix_getpwuid')) {
            $user = posix_getpwuid(posix_geteuid());
            if (is_array($user) && ($user['name'] ?? '') !== '') {
                return (string) $user['name'];
            }
        }

        return (string) (getenv('USER') ?: 'unknown');
    }
}
