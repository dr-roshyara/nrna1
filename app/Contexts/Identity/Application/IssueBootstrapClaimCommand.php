<?php

declare(strict_types=1);

namespace App\Contexts\Identity\Application;

use App\Contexts\Identity\Domain\OrganisationPersonRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-419 S-6a (I-TDD-02 §9.2 step 6c): IssueBootstrapClaim(O, R, foundingDecisionRef, bootstrapOpId).
 * - R: the registrar's reference, issued for O by IssueReference(O, E) just before;
 * - foundingDecisionRef: the founding decision naming the registrar (D-148); recorded as the claim's basis, it confers
 *   no authority (D-196, D-385);
 * - bootstrapOpId: provisioning's stable id for this issuance or deliberate reissue (R8-02), recorded in its own
 *   step log before the call; a retry reuses it.
 */
final readonly class IssueBootstrapClaimCommand
{
    private const TOKEN = '/^\S{1,128}$/';

    public function __construct(
        public TenantId $organisation,
        public OrganisationPersonRef $registrarRef,
        public string $foundingDecisionRef,
        public string $bootstrapOpId,
    ) {
        if (preg_match(self::TOKEN, $bootstrapOpId) !== 1) {
            throw new \InvalidArgumentException('A bootstrap operation id is 1 to 128 non-space characters.');
        }
        if (preg_match(self::TOKEN, $foundingDecisionRef) !== 1) {
            throw new \InvalidArgumentException('A founding decision reference is 1 to 128 non-space characters.');
        }
    }
}
