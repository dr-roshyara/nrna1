<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\Ports;

use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (§9.2 6b; D-148; D-433 Q-6): records the founding registrar named by the founding decision, from
 * the filed statutes and naming decision. Recording it again with the same evidence is fine; a refusal throws.
 * Answered by Governance's BootstrapFoundingRegistrar. `person` is the registrar's reference R (Q-6).
 */
interface FoundingRegistrars
{
    /** @throws FoundingStepRefused */
    public function record(TenantId $organisation, string $office, string $person, string $fromDate, string $statutesRef, string $namingDecisionRef): void;
}
