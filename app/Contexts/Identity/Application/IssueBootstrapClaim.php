<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Application;

use App\Contexts\Identity\Application\Ports\BootstrapClaimsPermitted;
use App\Contexts\Identity\Application\Ports\BootstrapClaimStore;
use App\Contexts\Identity\Application\Ports\ClaimCodes;
use App\Contexts\Identity\Domain\ClaimWindow;

/**
 * PBDIGIT-419 S-6a, I-6 (I-TDD-02 §6.2, §9; D-196, D-198 … D-200, D-385, D-427 … D-429): provisioning, acting for O at
 * founding step 6c, issues the founding registrar's bootstrap claim for R. The ONLY claim issued without an officer:
 * no Governance evidence is checked (D-196). The claim binds identity only and confers no constitutional authority;
 * the registrar's authority comes from the recorded founding decision (D-148, D-391).
 * Order: the production lock (DD-5 (1)) → the store. The window is the platform default, 14 days (D-199): O's rules
 * cannot be read through Governance before `operational`. The code is returned ONCE, to the caller who delivers it
 * (§9.2 6d, S-6c); a retry never returns it.
 * Not checked here: "O is in provisioning" is the provisioning caller's precondition (S-6c).
 */
final class IssueBootstrapClaim
{
    public function __construct(
        private readonly BootstrapClaimsPermitted $lock,
        private readonly BootstrapClaimStore $store,
        private readonly ClaimCodes $codes,
    ) {
    }

    /** @throws IdentityUnavailable Identity cannot answer: refused, never guessed */
    public function issue(IssueBootstrapClaimCommand $command): ClaimOutcome
    {
        if (!$this->lock->permitted()) {
            $this->store->recordRefusal($command->organisation, null, ClaimRefusal::BootstrapNotPermitted);

            return ClaimOutcome::refused(ClaimRefusal::BootstrapNotPermitted);
        }

        return $this->store->issueBootstrap($command->organisation, $command->registrarRef, $command->foundingDecisionRef,
            $command->bootstrapOpId, $this->codes->generate(), ClaimWindow::fromRules(null));
    }
}
