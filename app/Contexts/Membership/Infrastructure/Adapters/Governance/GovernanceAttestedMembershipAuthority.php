<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Adapters\Governance;

use App\Contexts\Governance\Application\Organisational\AttestedMembershipAuthorityCheck;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityVerdict;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Membership\Application\Organisational\Ports\AuthorityCheckPort;
use App\Contexts\Membership\Application\Organisational\Ports\AuthorityDecision;
use App\Contexts\Membership\Application\Organisational\Ports\AuthorityRequest;
use App\Contexts\Membership\Application\Organisational\Ports\MembershipAct;
use App\Contexts\Membership\Domain\Organisational\AuthorityBasis;
use App\Contexts\Membership\Domain\Organisational\AuthorityEvidence;
use App\Contexts\Membership\Domain\Organisational\AuthorityOutcome;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Domain\Organisational\Instant;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-401 / FWJ S-4 (D-396, D-397, D-398, D-405, D-406, D-412, D-439): Membership's anti-corruption adapter towards
 * Governance's published `AttestedMembershipAuthorityCheck` (S-2a-2, C-2). It answers `record-attested-membership`
 * ONLY; every other act is refused here without asking (this is not MEM-05). Only S-4's handler is given it
 * (a contextual binding); `AuthorityCheckPort` itself stays unbound.
 *
 * - The request's `at` is the caller's recording date in Membership days; Governance is asked for the same civil day in
 *   its own ordinal, through its published `GovernanceDays` (D-412: Governance day = Membership day + epoch offset).
 * - The citation's fingerprints are the caller's recomputed values (D-398), passed through unchanged.
 * - The verdict and Governance's reason are carried unchanged (D-405): Authorised → Authorised (with how competence was
 *   established), NotAuthorised → NotAuthorised, Unknown → Undetermined (fail closed). A competence kind Membership
 *   does not know is treated as undetermined, never as authorised.
 * - Membership's own upper bound on the day (D-205 (1)) is enforced by the handler and the Member, not here (D-406 (6)).
 * - Asked outside any transaction: DecideAndAppend checks authority before it appends.
 */
final class GovernanceAttestedMembershipAuthority implements AuthorityCheckPort
{
    /** The reason for every act other than `record-attested-membership` (this adapter answers that one only). */
    private const OTHER_ACTS = 'not-record-attested-membership';

    /** @param \Closure(): int $clock the check instant (microseconds since the Unix epoch) */
    public function __construct(private readonly AttestedMembershipAuthorityCheck $check, private readonly \Closure $clock)
    {
    }

    public function check(TenantId $tenant, AuthorityRequest $request): AuthorityDecision
    {
        $citation = $request->citation;
        if ($request->act !== MembershipAct::RecordAttested || $citation === null) {
            return $this->decision($request, AuthorityBasis::of(AuthorityOutcome::NotAuthorised, self::OTHER_ACTS, $request->at, null, null, []), 'membership:not-this-act', 'n/a');
        }
        $answer = $this->check->check($tenant, $citation->resolutionRef, $citation->partRef, $citation->package, $citation->packageFingerprint,
            $citation->snapshot, $citation->snapshotFingerprint, self::governanceDay($request->at->ordinal()));

        return $this->decision($request, self::basis($request, $answer), $answer->ruleRef ?? 'governance:record-attested-membership', $answer->policyVersion ?? 'n/a');
    }

    /**
     * The same civil day as a Governance ordinal. Membership day 0 is 1970-01-01; Governance counts from 0001-01-01; the
     * offset is taken from Governance's own published conversion, never hard-coded (D-412, D-415).
     */
    private static function governanceDay(int $membershipDay): int
    {
        return GovernanceDays::dayOf(1970, 1, 1) + $membershipDay;
    }

    private static function basis(AuthorityRequest $request, AuthorityAnswer $a): AuthorityBasis
    {
        $decisionRef = $a->resolutionRef !== null && $a->partRef !== null ? $a->resolutionRef . '/' . $a->partRef : null;
        if ($a->verdict === AuthorityVerdict::Authorised) {
            $kind = $a->competenceKind === null ? null : CompetenceKind::tryFrom($a->competenceKind);
            if ($kind === null) {
                return AuthorityBasis::of(AuthorityOutcome::Undetermined, 'competence-kind-not-recognised', $request->at, null, $decisionRef, []);
            }
            // review S4-8: Governance's days keep their unit in the label (gday = Governance ordinal, from 0001-01-01), and
            // the organ, the evaluated day (D-406 (2) echo) and the basis kind are kept
            $evidence = array_values(array_filter([
                $a->organRef === null ? null : 'organ:' . $a->organRef,
                $a->sittingRef === null ? null : 'sitting:' . $a->sittingRef,
                $a->day === null ? null : 'evaluated-gday:' . $a->day,
                $a->decisionDay === null ? null : 'decision-gday:' . $a->decisionDay,
                $a->effectiveDay === null ? null : 'effective-gday:' . $a->effectiveDay,
                $a->basisKind === null ? null : 'basis:' . $a->basisKind->value,
                $a->closedThrough === null ? null : 'closed-through:' . $a->closedThrough,
                $a->ruleDocumentFingerprint === null ? null : 'rule-document:' . $a->ruleDocumentFingerprint,
            ]));

            return AuthorityBasis::of(AuthorityOutcome::Authorised, null, $request->at, $kind, $decisionRef, $evidence);
        }
        $outcome = $a->verdict === AuthorityVerdict::NotAuthorised ? AuthorityOutcome::NotAuthorised : AuthorityOutcome::Undetermined;

        return AuthorityBasis::of($outcome, $a->reason ?? 'no-reason-given', $request->at, null, $decisionRef, []);
    }

    private function decision(AuthorityRequest $request, AuthorityBasis $basis, string $ruleRef, string $policyVersion): AuthorityDecision
    {
        $authorised = $basis->outcome() === AuthorityOutcome::Authorised;

        return AuthorityDecision::of(AuthorityEvidence::of($request->actor, 'attested-register-part', $ruleRef, $policyVersion, $authorised,
            Instant::of(($this->clock)()), $authorised, $basis));
    }
}
