<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Application;

use App\Contexts\Identity\Application\Ports\AccountDirectory;
use App\Contexts\Identity\Application\Ports\CurrentAccount;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-349 I-4 (I-TDD-02 §7 R-1; plan DD-1 … DD-8, D-363): the signed-in person's own reference R in organisation O.
 * Chain: session (CurrentAccount) → ACTIVE Account → canonical Person (AccountDirectory) → BindingResolution.
 * - Reads only: it never mints a reference or creates a binding (DD-1). (AccountDirectory may create the Person
 *   record on an account's first use, D-226; that is not a reference and not a binding.)
 * - No e-mail, no users.id as R, no request parameter (DD-2); only O's R (DD-3); read once, never cached (DD-4).
 * - Unavailable refuses, with no fallback (DD-5); Ambiguous refuses (DD-6).
 * Platform contexts use ActingContextRef instead, which DOES mint a context reference: never use it here.
 */
final readonly class ActingRef
{
    public function __construct(
        private CurrentAccount $current,
        private AccountDirectory $accounts,
        private BindingResolution $resolution,
    ) {
    }

    public function for(TenantId $organisation): ActingRefAnswer
    {
        $account = $this->current->accountId();
        if ($account === null) {
            return ActingRefAnswer::refused(ActingRefRefusal::NotSignedIn);
        }
        try {
            $person = $this->accounts->activePersonOf($account);
        } catch (IdentityUnavailable) {
            return ActingRefAnswer::resolved(BindingAnswer::of(BindingState::Unavailable));
        }
        if ($person === null) {
            return ActingRefAnswer::refused(ActingRefRefusal::AccountNotActive);
        }

        return ActingRefAnswer::resolved($this->resolution->forPerson($person, $organisation));
    }
}
