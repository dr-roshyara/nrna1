<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 3.3 (D-460): names the (organisation, package) lock a run asked for. **It carries NO authority:** holding a
 * lease object proves nothing. Every protected operation proves ownership again in PostgreSQL, on the backend that
 * executes it (ImportLock::protect). A forged, released or stale lease therefore authorises nothing.
 */
final readonly class ImportLease
{
    public function __construct(
        public TenantId $organisation,
        public string $package,
    ) {
    }
}
