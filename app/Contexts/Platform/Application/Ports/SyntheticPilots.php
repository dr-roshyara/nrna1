<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\Ports;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (D-427, D-428, D-433 Q-8): may founding step 6 run for this organisation? Only a synthetic pilot
 * in development or test: the environment is `local` or `testing` AND the organisation is on the configured allow-list
 * (empty by default). Fails closed. (The third gate, `provisioning`, is checked by the application.)
 */
interface SyntheticPilots
{
    public function permits(TenantId $organisation): bool;
}
