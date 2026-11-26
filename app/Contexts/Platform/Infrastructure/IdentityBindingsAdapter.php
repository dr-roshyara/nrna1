<?php

declare(strict_types=1);

namespace App\Contexts\Platform\Infrastructure;

use App\Contexts\Identity\Application\BindingResolution;
use App\Contexts\Identity\Application\BindingState;
use App\Contexts\Identity\Application\IdentityUnavailable;
use App\Contexts\Identity\Application\Ports\AccountDirectory;
use App\Contexts\Identity\Domain\AccountId;
use App\Contexts\Platform\Application\Ports\BindingsUnavailable;
use App\Contexts\Platform\Application\Ports\IdentityBindings;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-349 I-4 step 5 (D-363 (3), (4); DD-8): Platform's IdentityBindings port, answered by Identity through its
 * AccountDirectory and its ONE binding rule (BindingResolution, the same rule R-1 uses). Lives in Platform
 * Infrastructure like IdentityContactAccounts and IdentitySignedInAccount; reads no Identity table itself
 * (PlatformIdentityBoundaryTest; each import recorded in the ratchet baseline).
 * The question is about the GIVEN account (not the session): exactly one reference → true; none, two or more
 * (Ambiguous), unknown or inactive account → false; Identity unavailable or a malformed id → BindingsUnavailable.
 * A binding grants routing only (ISO-7): never membership, access or authority.
 */
final readonly class IdentityBindingsAdapter implements IdentityBindings
{
    public function __construct(
        private AccountDirectory $accounts,
        private BindingResolution $resolution,
    ) {
    }

    public function isBound(string $accountId, TenantId $organisation): bool
    {
        try {
            $person = $this->accounts->activePersonOf(AccountId::fromString($accountId));
        } catch (IdentityUnavailable | \InvalidArgumentException $e) {
            throw new BindingsUnavailable('Identity could not check the account\'s binding.', 0, $e);
        }
        if ($person === null) {
            return false;
        }
        $answer = $this->resolution->forPerson($person, $organisation);
        if ($answer->state === BindingState::Unavailable) {
            throw new BindingsUnavailable('Identity could not read the bindings.');
        }

        return $answer->isBound();
    }
}
