<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\MigrationApproval\Ports;

use App\Contexts\Platform\Application\MigrationApproval\MigrationScope;

/** PBDIGIT-359 (D-253, design §13): what kind of database a named connection reaches. */
interface ProtectedDatabaseClassifier
{
    /** environment not local/testing, OR the target database carries the marker; may throw (the gate then treats it as protected) */
    public function isProtected(string $connection): bool;

    /** approval is enforced on PostgreSQL connections only; a protected non-PostgreSQL target is refused */
    public function supportsApproval(string $connection): bool;

    public function scopeOf(string $connection): MigrationScope;

    /** for messages: connection and database name, never credentials */
    public function describe(string $connection): string;
}
