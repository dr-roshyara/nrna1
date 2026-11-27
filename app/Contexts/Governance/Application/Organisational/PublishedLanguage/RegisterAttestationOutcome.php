<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational\PublishedLanguage;

/**
 * S-2a-2 C-1: what the lookup of one cited register attestation found, as known now.
 * - Found: the cited part is a well-formed register attestation in this organisation. **Found is not authority**:
 *   authority for `record-attested-membership` comes only from AttestedMembershipAuthorityCheck (C-2).
 * - NotFound: knowledge is complete (boundary closed) and no register attestation exists at the citation here.
 * - Unknown: the boundary is not closed, or the stored attestation cannot be read (fail-closed, D-357).
 */
enum RegisterAttestationOutcome: string
{
    case Found = 'found';
    case NotFound = 'not-found';
    case Unknown = 'unknown';
}
