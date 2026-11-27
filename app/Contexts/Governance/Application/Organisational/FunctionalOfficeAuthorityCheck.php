<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\Ports\FunctionalOffices;
use App\Contexts\Governance\Application\Organisational\Ports\OrganRepository;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityBasisKind;
use App\Contexts\Governance\Domain\Organisational\BasisKind;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\EditorDesignation;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PositionKind;
use App\Contexts\Governance\Domain\Organisational\GovernanceRuleViolation;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\StoredTenure;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1d-2 (plan 20261123-0904 §3 item 2; thin slice §6.2; corrected by D-360): AuthorityCheck for the NEWSLETTER
 * EDITOR. Forum moderation is not part of this contract (deferred to the Forum phase).
 *
 * 1. Close, then read the knowledge boundary (S3-1d-1, `asKnownNow` only). Not closed → Unknown (GQ-1, G-Q1 (c)).
 * 2. The actor's own term on day d (`Position::termHeldBy`) in the editor office of exactly this series AND unit
 *    (`FunctionalAct::isCoveredBy`, F1), whose organ is active on d (D-145).
 * 3. The term's basis (D-358):
 *    - a resolution part: it must be a designate-editor part (F2; another type → NotAuthorised), in effect on d
 *      (F2; later → NotAuthorised), and its competence worked out or asserted → Authorised, with its citation
 *      (D-300, D-202); a gap or a contradiction → NotAuthorised (D-300);
 *    - a registrar record from evidence → Authorised as "recorded from evidence" (D-148);
 *    - no stored basis, an unknown resolution or part, or a rule effect → Unknown: validity cannot be established, so
 *      never Authorised (D-357, Q-S3D-4).
 * 4. No valid term → NotAuthorised. No software role is consulted (D-58, D-352).
 *    The part must also name THIS person, series and unit (D-361, `EditorDesignation`): another → NotAuthorised;
 *    a part recorded before that rule, naming nothing → Unknown.
 * These are the approved appointment-evidence checks (D-360, D-361), not general action-type matching (D-300 option
 * B stays undecided).
 */
final readonly class FunctionalOfficeAuthorityCheck
{
    public function __construct(
        private KnowledgeBoundaryQuery $knowledge,
        private FunctionalOffices $offices,
        private OrganRepository $organs,
        private ResolutionRepository $resolutions,
    ) {
    }

    public function check(TenantId $organisation, PersonRef $actor, FunctionalAct $act, Day $day): AuthorityAnswer
    {
        $boundary = $this->knowledge->asKnownNow($organisation);
        if (!$boundary->isClosed()) {
            return AuthorityAnswer::unknown($boundary->closedThrough, $boundary->state->value);
        }
        $through = $boundary->closedThrough;
        $unknown = null;
        $notAuthorised = 'no-valid-term';
        foreach ($this->offices->officesFor($organisation, $act) as $office) {
            if (!$act->isCoveredBy($office->kind())) {
                continue;   // the port is only a pre-selection; the act decides exactly
            }
            $term = $office->termHeldBy($actor, $day);
            if ($term === null) {
                continue;
            }
            $organ = $this->organs->findOrgan($organisation, $office->organ());
            if ($organ === null || !$organ->isActiveAt($day)) {
                continue;   // D-145: an office ends with its committee
            }
            $answer = $this->fromBasis($organisation, $through, $office->id()->value(), $office->kind(), $term, $day);
            if ($answer instanceof AuthorityAnswer) {
                return $answer;
            }
            if ($answer === 'basis-not-established') {
                $unknown = $answer;
            } else {
                $notAuthorised = $answer;
            }
        }

        return $unknown !== null ? AuthorityAnswer::unknown($through, $unknown) : AuthorityAnswer::notAuthorised($through, $notAuthorised);
    }

    /** @return AuthorityAnswer|string an Authorised answer, or the reason this term does not authorise */
    private function fromBasis(TenantId $organisation, ?int $through, string $positionRef, PositionKind $office, StoredTenure $term, Day $day): AuthorityAnswer|string
    {
        $basis = $term->basis;
        if ($basis?->kind === BasisKind::RegistrarRecord) {
            return AuthorityAnswer::authorised($through, $term->id->value(), $positionRef, 'recorded-from-evidence', $basis->reference(), null, null,
                AuthorityBasisKind::RegistrarRecord);
        }
        if ($basis?->kind !== BasisKind::ResolutionPart || $basis->resolutionId() === null || $basis->partId() === null) {
            return 'basis-not-established';
        }
        $resolution = $this->resolutions->findResolution($organisation, $basis->resolutionId());
        if ($resolution === null) {
            return 'basis-not-established';
        }
        try {
            $part = $resolution->part($basis->partId());
        } catch (GovernanceRuleViolation) {
            return 'basis-not-established';   // the cited part is not in the resolution
        }
        if ($part->type !== PartType::DesignateEditor) {
            return 'part-does-not-designate-an-editor';   // F2: a part about another act does not support an editor term
        }
        if ($day->isBefore($part->effectiveOn)) {
            return 'part-not-yet-in-effect';   // F2: in effect from its effective day, inclusive
        }
        // D-361: the part must name THIS person, series and unit; a part recorded before the rule names nothing
        $designation = EditorDesignation::fromPart($part);
        if ($designation === null) {
            return 'basis-not-established';
        }
        if (!$designation->designates($term->holder, $office)) {
            return 'part-designates-another-appointment';
        }
        $evaluation = $part->evaluation;
        if (!$evaluation->isAuthorising()) {
            return 'competence-not-established';
        }

        return AuthorityAnswer::authorised($through, $term->id->value(), $positionRef, $evaluation->kind->value,
            $evaluation->ruleRef() . ' (' . $evaluation->policyVersion() . ')', $basis->resolutionId()->value(), $basis->partId()->value(),
            AuthorityBasisKind::Tenure);
    }
}
