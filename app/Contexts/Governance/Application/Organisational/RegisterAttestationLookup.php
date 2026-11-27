<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\RegisterAttestationAnswer;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * First-working-journey S-2a-2, C-1 (D-396, D-403, D-407): the published lookup of ONE cited register attestation
 * (resolution id + part id) in ONE organisation, as known now.
 * - Descriptive only: **Found is not authority** (C-2, AttestedMembershipAuthorityCheck, is), and never a statement
 *   that no other attestation of the package exists (D-403: no search, no conflict detection).
 * - A malformed citation (an empty id) throws \InvalidArgumentException before any read.
 * - Ask outside your own transaction: the boundary close refuses to run inside an open one.
 */
final readonly class RegisterAttestationLookup
{
    public function __construct(
        private KnowledgeBoundaryQuery $knowledge,
        private ResolutionRepository $resolutions,
    ) {
    }

    /** @throws \InvalidArgumentException a malformed citation (I-12), before any read */
    public function find(TenantId $organisation, string $resolutionRef, string $partRef): RegisterAttestationAnswer
    {
        $resolution = ResolutionId::fromString($resolutionRef);
        $part = PartId::fromString($partRef);

        $reading = (new AttestationCitationReader($this->knowledge, $this->resolutions))->read($organisation, $resolution, $part);
        $through = $reading->boundary->closedThrough;
        if (!$reading->isKnown()) {
            return RegisterAttestationAnswer::unknown($through, $reading->boundary->state->value);
        }
        if ($reading->isUnreadable()) {
            return RegisterAttestationAnswer::unknown($through, 'basis-not-established');
        }
        if (!$reading->isFound()) {
            return RegisterAttestationAnswer::notFound($through);
        }
        $resolution = $reading->resolution;
        $part = $reading->part;
        $attestation = $reading->attestation;
        $evaluation = $part->evaluation;

        return RegisterAttestationAnswer::found((int) $through, $resolution->id()->value(), $part->id->value(),
            $attestation->package, $attestation->packageFingerprint, $attestation->referenceDate, $attestation->snapshot,
            $attestation->snapshotFingerprint, $attestation->validationVersion, $resolution->decider()->value(), $resolution->sitting()->ref,
            $resolution->decisionDate()->ordinal(), $part->effectiveOn->ordinal(), $evaluation->kind->value, $evaluation->ruleRef(),
            $evaluation->policyVersion(), $evaluation->citation?->fingerprint);
    }
}
