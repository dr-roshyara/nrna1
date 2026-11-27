<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Application\Ports;

use App\Contexts\Identity\Application\ClaimOutcome;
use App\Contexts\Identity\Application\ClaimRefusal;
use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Domain\ClaimCode;
use App\Contexts\Identity\Domain\ClaimWindow;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6a, I-6 (I-TDD-02 §4 INV-CLM-2 … -6, §5 BootstrapSlot, §6.2 bootstrap row, §9.3): the founding
 * registrar's bootstrap claim, ONE central transaction:
 * 1. locks in the global order: BootstrapSlot (O) (inserted if absent), ClaimSlot (O, R), then every bootstrap claim
 *    row of O in state `issued` (active or expired), by ClaimId;
 * 2. idempotency on (O, bootstrapOpId) → AlreadyIssued, no code (INV-CLM-5);
 * 3. one t_check = clock_timestamp();
 * 4. BootstrapSlot.redeemedAt is null (INV-CLM-2), R unbound (INV-ID-6), no active ordinary claim for R (INV-CLM-1);
 * 5. revokes every locked bootstrap row (a deliberate reissue; INV-CLM-4) and creates the new claim.
 * Redemption is the shared ClaimStore::redeem. Replace and Revoke never apply to bootstrap claims.
 */
interface BootstrapClaimStore
{
    /** @throws IdentityUnavailable */
    public function issueBootstrap(TenantId $organisation, OrganisationPersonRef $ref, string $foundingDecisionRef, string $bootstrapOpId, ClaimCode $code, ClaimWindow $window): ClaimOutcome;

    /** Content-free audit of a refusal decided before the store (§15: reason only). @throws IdentityUnavailable */
    public function recordRefusal(TenantId $organisation, ?string $claimId, ClaimRefusal $reason): void;
}
