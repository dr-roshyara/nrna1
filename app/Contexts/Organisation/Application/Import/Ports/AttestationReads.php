<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 4 (PBDIGIT-433; plan Rev 2.3 §C "Port AttestationReads"; D-473): what the import needs to know about the
 * attestations of a package, in Organisation's language. Answered in production by Governance's PUBLISHED reads only
 * (C-1 for one cited part, GB-4 for every attestation of a package), through `GovernanceAttestationReads`.
 *
 * - **Ask outside any transaction** and for the **routed** organisation: Governance's reads close its knowledge
 *   boundary (their only write) and refuse an open transaction or another organisation. Those refusals, a malformed
 *   citation or package id refused by Governance, and an out-of-range day PROPAGATE unchanged.
 * - An answer Organisation cannot interpret (an unlisted reason, an incomplete Found) is never turned into an answer:
 *   `AttestationAnswerUnexpected` (fail closed, S4P-7).
 * - Reading is descriptive: **found is not authority** (C-2 is Step 5's concern).
 */
interface AttestationReads
{
    /** C-1: the one cited part (resolutionRef + partRef), as known now. */
    public function part(TenantId $organisation, string $resolutionRef, string $partRef): CitedPartAnswer;

    /** GB-4: every recorded attestation of $package, as known now. */
    public function ofPackage(TenantId $organisation, string $package): PackageAttestationsList;
}
