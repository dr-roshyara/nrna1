<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure\MigrationApproval;

use App\Contexts\Platform\Application\MigrationApproval\MigrationScope;
use App\Contexts\Platform\Application\MigrationApproval\Ports\ProtectedDatabaseClassifier;
use App\Contexts\Platform\Infrastructure\OrganisationConnectionFactory;
use Closure;
use Throwable;

/**
 * PBDIGIT-359 (D-253, design §13). A target is PROTECTED when either signal says so:
 * 1. the environment is anything but exactly `local` or `testing` (config('app.env') defaults to `production` when
 *    APP_ENV is unset, so unset is protected);
 * 2. the target PostgreSQL database carries `publicdigit.migration_approval = 'required'`
 *    (`ALTER DATABASE … SET`, read with current_setting(…, true) on the TARGET connection).
 * A probe failure is NOT caught here: the gate treats it as protected (fail closed).
 *
 * The probe: fn(string $connection): array{driver: string, marker?: ?string, database?: string}.
 */
final class EnvironmentAndMarkerClassifier implements ProtectedDatabaseClassifier
{
    public const MARKER = 'publicdigit.migration_approval';
    public const MARKER_VALUE = 'required';
    private const UNPROTECTED_ENVIRONMENTS = ['local', 'testing'];

    public function __construct(private readonly string $environment, private readonly Closure $probe)
    {
    }

    public function isProtected(string $connection): bool
    {
        if (!in_array($this->environment, self::UNPROTECTED_ENVIRONMENTS, true)) {
            return true;
        }
        $facts = ($this->probe)($connection);

        return ($facts['marker'] ?? null) === self::MARKER_VALUE;
    }

    public function supportsApproval(string $connection): bool
    {
        return (($this->probe)($connection)['driver'] ?? null) === 'pgsql';
    }

    public function scopeOf(string $connection): MigrationScope
    {
        return OrganisationConnectionFactory::isOrganisationConnectionName($connection) ? MigrationScope::Organisation : MigrationScope::Central;
    }

    public function describe(string $connection): string
    {
        try {
            $database = ($this->probe)($connection)['database'] ?? null;
        } catch (Throwable) {
            $database = null;
        }

        return is_string($database) && $database !== '' ? "connection '{$connection}' (database '{$database}')" : "connection '{$connection}'";
    }
}
