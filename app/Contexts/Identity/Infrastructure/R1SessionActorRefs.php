<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Infrastructure;

use App\Contexts\Identity\Application\ActingRef;
use App\Contexts\Identity\Application\BindingState;
use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Application\Ports\SessionActorRefs;
use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-349 I-4 step 3 (D-363 (1), Decision 1 A): the I-2 port `SessionActorRefs`, answered by R-1 (`ActingRef`).
 * Replaces `NoActingRefYet`; there is ONE R-1. The port's contract is kept: Bound → R; NotBound, Ambiguous and a
 * refused session (not signed in, account not active) → null, so the claim operation refuses as NotActing;
 * Unavailable → IdentityUnavailable (no fallback). A reference authorises nothing: issue, replace and revoke still
 * need valid Governance `manage-claims` evidence (AuthorityEvidenceCheck).
 */
final readonly class R1SessionActorRefs implements SessionActorRefs
{
    public function __construct(private ActingRef $actingRef)
    {
    }

    public function actingRef(TenantId $organisation): ?OrganisationPersonRef
    {
        $answer = $this->actingRef->for($organisation);
        if ($answer->binding === BindingState::Unavailable) {
            throw new IdentityUnavailable('R-1: Identity could not resolve the session\'s reference in the organisation.');
        }

        return $answer->isBound() ? $answer->ref() : null;
    }
}
