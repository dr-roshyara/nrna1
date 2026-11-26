<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Application;

use App\Contexts\Identity\Application\Ports\AccountDirectory;
use App\Contexts\Identity\Application\Ports\CurrentAccount;
use App\Contexts\Identity\Application\Ports\OrganisationBindings;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-349 I-4 step 7 (plan §3; D-178 L-10): the organisations the SIGNED-IN person may pick, from Identity's own
 * bindings (incl. Persons merged into theirs, D-363 (2)). Ids only: names belong to Platform.
 * Listed = the one binding rule answers Bound there, so the list never offers an organisation the entry would refuse.
 * Not signed in or inactive → empty; unreadable → IdentityUnavailable (refused, never an empty guess).
 * No consumer yet: Platform has no picker port; wiring one is a later Platform step.
 */
final readonly class MyOrganisations
{
    public function __construct(
        private CurrentAccount $current,
        private AccountDirectory $accounts,
        private OrganisationBindings $bindings,
        private BindingResolution $resolution,
    ) {
    }

    /**
     * @return list<TenantId>
     * @throws IdentityUnavailable
     */
    public function forSession(): array
    {
        $account = $this->current->accountId();
        if ($account === null) {
            return [];
        }
        $person = $this->accounts->activePersonOf($account);
        if ($person === null) {
            return [];
        }
        $listed = [];
        foreach ($this->bindings->organisationsOf($person) as $organisation) {
            $answer = $this->resolution->forPerson($person, $organisation);
            if ($answer->state === BindingState::Unavailable) {
                throw new IdentityUnavailable('Identity could not read the bindings.');
            }
            if ($answer->isBound()) {
                $listed[] = $organisation;
            }
        }

        return $listed;
    }
}
