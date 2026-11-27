<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure;

use App\Contexts\Identity\Application\IssueBootstrapClaim;
use App\Contexts\Identity\Application\IssueBootstrapClaimCommand;
use App\Contexts\Identity\Application\IssueReference;
use App\Contexts\Identity\Domain\LocalEntryRef;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Platform\Application\FoundingStepRefused;
use App\Contexts\Platform\Application\Ports\BootstrapClaims;
use App\Contexts\Platform\Application\Ports\BootstrapIssue;
use App\Contexts\Platform\Application\Ports\RegistrarReferences;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6c-1 (D-433 Q-5, Q-6; I-TDD-02 §9.2 6c): Platform's founding ports answered by IDENTITY's own
 * application services — IssueReference (the organisation person reference R for a local entry, idempotent) and
 * IssueBootstrapClaim (S-6a; production-locked, D-430) — never by Identity's tables. Consumer-owned ports, the adapter
 * in Platform Infrastructure (the pattern of IdentityBindingsAdapter); guarded by PlatformIdentityBoundaryTest and
 * recorded in the architecture-ratchet baseline under D-433.
 *
 * The code is passed on ONCE, to the caller who delivers it; a refusal names its reason only.
 * IdentityUnavailable is not caught: Identity cannot answer, so step 6 fails (fail closed) and is repeated later.
 */
final class IdentityFoundingRegistrar implements RegistrarReferences, BootstrapClaims
{
    /** Identity's ClaimRefusal values that mean "the registrar has already redeemed" (S-6a: INV-CLM-2; INV-ID-6) */
    private const ALREADY_REDEEMED = ['bootstrap-redeemed', 'reference-bound'];

    public function __construct(
        private readonly IssueReference $references,
        private readonly IssueBootstrapClaim $claims,
    ) {
    }

    public function referenceFor(TenantId $organisation, string $entry): string
    {
        return $this->references->issue($organisation, LocalEntryRef::fromString($entry))->value();
    }

    public function issue(TenantId $organisation, string $person, string $foundingDecisionRef, string $bootstrapOpId): BootstrapIssue
    {
        $outcome = $this->claims->issue(new IssueBootstrapClaimCommand($organisation, OrganisationPersonRef::fromString($person), $foundingDecisionRef, $bootstrapOpId));

        return match (true) {
            $outcome->status === 'issued' => BootstrapIssue::issued($outcome->code->value()),
            $outcome->status === 'already-issued' => BootstrapIssue::alreadyIssued(),
            // review S6c1-2: the registrar already redeemed the bootstrap code (INV-CLM-2) or R is already bound: nothing is
            // left to deliver. A distinct answer, not a refusal (the refusal reasons are compared by value: no new import)
            in_array($outcome->refusal?->value, self::ALREADY_REDEEMED, true) => BootstrapIssue::alreadyRedeemed(),
            default => throw new FoundingStepRefused(sprintf('The founding registrar\'s bootstrap claim was refused (%s).', $outcome->refusal?->value ?? $outcome->status)),
        };
    }
}
