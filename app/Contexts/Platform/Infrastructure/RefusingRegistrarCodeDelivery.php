<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure;

use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Platform\Application\Ports\RegistrarCodeDelivery;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (D-429 DD-5 (2)): the DEFAULT delivery of the founding registrar's code, in every environment:
 * it refuses. No real delivery channel is decided (production bootstrap claims stay prohibited, D-244 (4), D-428).
 * The refusal leaves the operation undelivered, so a later run with a delivery reissues the code (§9.3).
 */
final class RefusingRegistrarCodeDelivery implements RegistrarCodeDelivery
{
    public function accepts(#[\SensitiveParameter] string $address): bool
    {
        return false;   // review S6c1-8: so no code is ever requested without a delivery
    }

    public function deliver(TenantId $organisation, #[\SensitiveParameter] string $address, #[\SensitiveParameter] string $code): void
    {
        throw new FoundingStepRefused('No delivery of the founding registrar\'s code is configured; nothing was sent.');
    }
}
