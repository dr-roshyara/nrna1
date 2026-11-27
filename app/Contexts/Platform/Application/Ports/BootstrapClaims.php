<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Application\Ports;

use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (§9.2 6c, §9.3; S-6a): issues the founding registrar's bootstrap claim for R under the given
 * operation id. The same op id again returns "already issued" with no code (INV-CLM-5); a new op id is a deliberate
 * reissue. A refusal throws. Answered by Identity's IssueBootstrapClaim (production-locked, D-430).
 */
interface BootstrapClaims
{
    /** @throws FoundingStepRefused */
    public function issue(TenantId $organisation, string $person, string $foundingDecisionRef, string $bootstrapOpId): BootstrapIssue;
}
