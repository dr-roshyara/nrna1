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
 *
 * `accepts` (review S6c1-8) is asked BEFORE Identity issues a code, so a code is never requested that could not be
 * delivered (no issue / revoke / reissue churn).
 */
interface RegistrarCodeDelivery
{
    public function accepts(#[\SensitiveParameter] string $address): bool;

    /** @throws FoundingStepRefused */
    public function deliver(TenantId $organisation, #[\SensitiveParameter] string $address, #[\SensitiveParameter] string $code): void;
}
