<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\Ports;

use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (§9.2 6d; D-428 (8); D-429 DD-5 (2)): delivers the founding registrar's one-time code, once, to the
 * address in the submission; provisioning acts for the organisation. The DEFAULT binding refuses in every environment;
 * the development adapter (local / testing, with its flag) accepts `.test` addresses only and writes to a dedicated
 * file, and cannot be built in production. A refusal throws.
 */
interface RegistrarCodeDelivery
{
    /** @throws FoundingStepRefused */
    public function deliver(TenantId $organisation, string $address, string $code): void;
}
