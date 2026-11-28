<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Infrastructure\Organisational;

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
 * INTERIM authority adapter (D-4 = A1, PO / ARB 2026-10-11; PBDIGIT-271). It introduces no policy of its own:
 *
 * - Admit mirrors the legacy MembershipPolicy::approveApplication rule (owner / admin).
 * - End is DENIED for every actor. No legacy ending rule exists to mirror (plan F9), and which authority
 *   may end a membership is an open decision of the authority owner (G-1). Nothing is inferred.
 * - Renew, Suspend and Restore (PBDIGIT-354 S2) are DENIED for every actor, for the same reason: no legacy rule to
 *   mirror; their authority belongs to the authority owner (DS-4). The match is total, so a new act kind is a
 *   decision here, never a crash.
 *
 * Every check records AuthorityEvidence. The adapter is replaced by the owning context's implementation
 * once the agreed replacement criterion (DS-4) is met. Not bound in the container in Slice 2a (2b, held).
 */
final class InterimRoleAuthority implements AuthorityCheckPort
{
    private const ADMIT_RULE = 'interim:legacy-MembershipPolicy:approveApplication';
    private const END_RULE = 'interim:unresolved:G-1';
    private const LIFECYCLE_RULE = 'interim:unresolved:authority-owner';
    private const POLICY_VERSION = 'interim-1';
    private const ADMITTING_ROLES = ['owner', 'admin'];

    /** @param \Closure(): int $clock the check instant (microseconds since the Unix epoch) */
    public function __construct(private readonly OrganisationRoleReader $roles, private readonly \Closure $clock)
    {
    }

    public function check(TenantId $tenant, AuthorityRequest $request): AuthorityDecision
    {
        $actor = $request->actor;
        $role = $this->roles->roleOf($tenant, $actor);
        [$ruleRef, $granted] = match ($request->act) {
            MembershipAct::Admit => [self::ADMIT_RULE, in_array($role, self::ADMITTING_ROLES, true)],
            MembershipAct::RecordResignation, MembershipAct::RecordDeath => [self::END_RULE, false],
            // PBDIGIT-354 S2-1 / S2-2: no legacy rule exists to mirror for these either; denied, nothing inferred.
            // (The vocabulary guard keeps other contexts' names out of this adapter: hence "authority owner".)
            MembershipAct::Renew, MembershipAct::Suspend, MembershipAct::Restore => [self::LIFECYCLE_RULE, false],
            // S2-5a (D-206): recording authority with evidence is the authority owner's to establish; denied here too.
            MembershipAct::CorrectMembershipRecord, MembershipAct::VoidMembershipRecord => [self::LIFECYCLE_RULE, false],
            // S2-6 (D-257): push only; the part carries the organ's competence. No role ever grants these here.
            MembershipAct::ExcludeMember, MembershipAct::AnnulMembershipAct => [self::LIFECYCLE_RULE, false],
            // FWJ S-4 (D-396, D-439): authority comes only from the cited attested part's own check; no role grants it
            MembershipAct::RecordAttested => [self::LIFECYCLE_RULE, false],
        };
        // S2-3a (D-238): the basis says what this is: a technical role check (interim role), or a denial and why.
        $basis = $granted
            ? AuthorityBasis::of(AuthorityOutcome::Authorised, null, $request->at, CompetenceKind::InterimRole, null, [])
            : AuthorityBasis::of(AuthorityOutcome::NotAuthorised, 'interim: no rule to mirror, or the role does not admit', $request->at, null, null, []);
        $evidence = AuthorityEvidence::of(
            $actor,
            'organisation_role:' . ($role ?? 'none'),
            $ruleRef,
            self::POLICY_VERSION,
            $granted,
            Instant::of(($this->clock)()),
            false,
            $basis,
        );

        return AuthorityDecision::of($evidence);
    }
}
