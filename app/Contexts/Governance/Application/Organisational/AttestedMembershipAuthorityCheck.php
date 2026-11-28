<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityAnswer;
use App\Contexts\Governance\Domain\Organisational\CompetenceKind;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * First-working-journey S-2a-2, C-2 (D-355, D-396, D-403 … D-406): the `record-attested-membership` authority answer
 * for ONE cited register attestation, as known now: "does attest part (r, p) authorise recording attested memberships
 * for exactly (P, fP, V, fV) on day d?". The authority is the organ's part itself (D-355): no person, no term.
 *
 * 1. A malformed request (an empty id, a negative day) throws \InvalidArgumentException before any read.
 * 2. Close, then read the knowledge boundary (D-357, D-366); read the ONE cited part of THIS organisation (D-403).
 * 3. Exact match with the caller's values (D-397); nothing is computed; the reference date is never compared (D-398).
 * 4. d ≥ the part's effective day and d ≥ the organ's decision day (D-406 rules 3, 4). **No upper bound** (rule 5).
 * 5. Competence (D-300, D-405): worked out or asserted authorises; a declared gap stays undetermined; a contradiction
 *    never authorises.
 *
 * C-2's own closed reason set (it means something only within this question; R4-10):
 * | reason                       | verdict       | transient?                                              |
 * | `boundary-not-closed`        | Unknown       | yes: a retry may succeed                                |
 * | `basis-not-established`      | Unknown       | no: the stored content does not read                    |
 * | `competence-undetermined`    | Unknown       | no: a recorded gap; only a new resolution changes it    |
 * | `no-such-attestation`        | NotAuthorised | no                                                      |
 * | `attestation-does-not-match` | NotAuthorised | no                                                      |
 * | `conflicting-attestations`   | NotAuthorised | no: the package id carries different fingerprints (GB-4, D-443) |
 * | `part-not-yet-in-effect`     | NotAuthorised | no for this d; a later d may succeed                    |
 * | `before-decision`            | NotAuthorised | no for this d; a d on or after the decision day may     |
 * | `competence-not-established` | NotAuthorised | no                                                      |
 *
 * Obligations of every consumer (plan rev 6 §7):
 * - **Since GB-4 (D-443 Q-G1 = A), Authorised also means "no package-fingerprint conflict known at this answer's
 *   boundary"**: the package's attestations are read within the same single close. It is still not a promise about later
 *   attestations (D-357): ask again at execution. The full list is the separate published read RegisterPackageAttestations.
 * - Pass the fingerprints you **recomputed** from the package you hold, never values copied from the lookup (D-398).
 * - **Impose your own upper bound on d** (D-406 (6); for Membership, D-205 (1)). **Governance does not enforce, and
 *   does not claim to enforce, any downstream temporal rule** (D-406 (9)). Repeated questions are answered again (rule 8).
 * - Ask outside your own transaction: the boundary close refuses to run inside an open one.
 * - Carry the reason unchanged (D-405).
 */
final readonly class AttestedMembershipAuthorityCheck
{
    public function __construct(
        private KnowledgeBoundaryQuery $knowledge,
        private ResolutionRepository $resolutions,
    ) {
    }

    /** @throws \InvalidArgumentException a malformed request (I-12), before any read */
    public function check(TenantId $organisation, string $resolutionRef, string $partRef, string $package, string $packageFingerprint,
        string $snapshot, string $snapshotFingerprint, int $day): AuthorityAnswer
    {
        $resolution = ResolutionId::fromString($resolutionRef);
        $part = PartId::fromString($partRef);
        $evaluatedFor = Day::of($day);

        $reading = (new AttestationCitationReader($this->knowledge, $this->resolutions))->read($organisation, $resolution, $part);
        $through = $reading->boundary->closedThrough;
        if (!$reading->isKnown()) {
            return AuthorityAnswer::unknown($through, $reading->boundary->state->value);
        }
        if ($reading->isUnreadable()) {
            return AuthorityAnswer::unknown($through, 'basis-not-established');   // D-357: never Authorised from what cannot be read
        }
        if (!$reading->isFound()) {
            // the citation is supplied by the caller and knowledge is complete (G-Q1 (d)): a sound negative
            return AuthorityAnswer::notAuthorised($through, 'no-such-attestation');
        }

        // D-397, D-398: exact equality with the caller's (recomputed) values; nothing is computed, the reference date is not compared
        if (!$reading->attestation->attests($package, $packageFingerprint, $snapshot, $snapshotFingerprint)) {
            return AuthorityAnswer::notAuthorised($through, 'attestation-does-not-match');
        }

        // GB-4 (D-443 Q-G1 = A, §8a): the package's other attestations, read WITHIN THE SAME closed boundary — no second
        // close, never the public by-package read (D-366: one question, one close). Different package fingerprints for this
        // package id refuse (D-397); unreadable evidence of this package fails closed (Q-G3)
        $packageAttestations = (new PackageAttestationReader($this->resolutions))->readWithin($reading->boundary, $organisation, $package);
        if ($packageAttestations === null) {
            return AuthorityAnswer::unknown($through, 'basis-not-established');
        }
        if (count(array_unique(array_map(static fn ($a): string => $a->packageFingerprint, $packageAttestations))) > 1) {
            return AuthorityAnswer::notAuthorised($through, 'conflicting-attestations');
        }

        // D-406 rules 3, 4: on or after the part's effective day AND the organ's decision day (inclusive); no upper bound (rule 5)
        $part = $reading->part;
        $resolution = $reading->resolution;
        if ($evaluatedFor->isBefore($part->effectiveOn)) {
            return AuthorityAnswer::notAuthorised($through, 'part-not-yet-in-effect');
        }
        if ($evaluatedFor->isBefore($resolution->decisionDate())) {
            return AuthorityAnswer::notAuthorised($through, 'before-decision');
        }

        // D-300, D-405: only worked out or asserted authorises; a declared gap stays undetermined (D-181); a contradiction never authorises
        $evaluation = $part->evaluation;
        if ($evaluation->kind === CompetenceKind::GapDeclared) {
            return AuthorityAnswer::unknown($through, 'competence-undetermined');
        }
        if (!$evaluation->isAuthorising()) {
            return AuthorityAnswer::notAuthorised($through, 'competence-not-established');
        }

        return AuthorityAnswer::authorisedByPart((int) $through, $resolution->id()->value(), $part->id->value(), $resolution->decider()->value(),
            $evaluation->kind->value, $evaluation->ruleRef(), $evaluation->policyVersion(), $evaluation->citation?->fingerprint,
            $resolution->sitting()->ref, $evaluatedFor->ordinal(), $resolution->decisionDate()->ordinal(), $part->effectiveOn->ordinal());
    }
}
