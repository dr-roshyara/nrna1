<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

use App\Contexts\Membership\Application\Organisational\Ports\AuthorityCheckPort;
use App\Contexts\Membership\Application\Organisational\Ports\AuthorityDecision;
use App\Contexts\Membership\Application\Organisational\Ports\AuthorityRequest;
use App\Contexts\Membership\Application\Organisational\Ports\MembershipAct;
use App\Contexts\Membership\Domain\Organisational\AuthorityBasis;
use App\Contexts\Membership\Domain\Organisational\AuthorityEvidence;
use App\Contexts\Membership\Domain\Organisational\AuthorityOutcome;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-354 S2-6 (C-1b; D-257): the authority answer for a pushed part is the part's OWN competence evaluation,
 * recorded as evidence. Nobody is asked and nothing is re-evaluated: Membership has no second authority model.
 * Used only for a part whose evaluation is applicable (PushedCompetence::isApplicable), and only for the act the part
 * is (anything else is a programming error).
 * - actor = the organ; capacity = `organ:<organ>`; rule = the provision and its version;
 * - competenceVerified = the competence was worked out (an asserted one is recorded as not verified);
 * - basis: authorised, evaluated for the decision date, the part as decisionRef, the fingerprint and sitting as evidence
 *   (route 2 adds the determination and the remedy).
 */
final class PushedPartAuthority implements AuthorityCheckPort
{
    public function __construct(private readonly PushedPart $part, private readonly MembershipAct $act)
    {
    }

    public function check(TenantId $tenant, AuthorityRequest $request): AuthorityDecision
    {
        if ($request->act !== $this->act || !$this->part->competence->isApplicable()) {
            throw new \LogicException('A pushed part answers only for its own act, and only with an applicable evaluation.');
        }

        return AuthorityDecision::of(self::evidenceOf($this->part));
    }

    /** The part's own evaluation as authority evidence; also used when a held part is executed on its date (S2-6b-2). */
    public static function evidenceOf(PushedPart $part): AuthorityEvidence
    {
        if (!$part->competence->isApplicable()) {
            throw new \LogicException('Only an applicable evaluation is evidence.');
        }
        $c = $part->competence;
        $evidence = [$c->fingerprint, $part->sittingRef];
        if ($part->remedy !== null) {
            $evidence[] = 'determination:' . $part->remedy->determinationRef;
            $evidence[] = 'remedy:' . $part->remedy->remedyPartRef;
        }

        return AuthorityEvidence::of(
            $part->organRef,
            'organ:' . $part->organRef,
            $c->provision,
            $c->provisionVersion,
            true,
            $c->evaluatedAt,
            $c->kind === CompetenceKind::WorkedOut,
            AuthorityBasis::of(AuthorityOutcome::Authorised, null, $c->evaluatedFor, $c->kind, $part->partId, $evidence),
        );
    }
}
