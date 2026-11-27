<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational;

use App\Contexts\Membership\Application\Organisational\Ports\AuthorityCheckPort;
use App\Contexts\Membership\Application\Organisational\Ports\AuthorityRequest;
use App\Contexts\Membership\Application\Organisational\Ports\MemberRepositoryPort;
use App\Contexts\Membership\Application\Organisational\Ports\MembershipAct;
use App\Contexts\Membership\Domain\Organisational\AuthorityEvidence;
use App\Contexts\Membership\Domain\Organisational\Decision;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\Member;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Membership\Domain\Organisational\PersonRef;
use App\Contexts\Membership\Domain\Organisational\Provenance;
use App\Contexts\Membership\Domain\Organisational\RefusalReason;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-401 / FWJ S-4 (D-384, D-388 … D-390, D-396 … D-398, D-439): Membership's published command for recording the
 * members of an attested register. Order, over the shared DecideAndAppend loop:
 * 1. refused before anyone is asked: an open-ended term (T-5, D-390), a start after the register's reference date
 *    (T-3), and a holder who already has a recorded membership (T-4, D-388: add-only, nothing overwritten; the holder
 *    is recognised by PersonRef only, never by names or contacts);
 * 2. the authority for `record-attested-membership`, evaluated for the recording date (T-2), citing the ONE part (D-397);
 * 3. the attested Admit, through the Member's own decideAdmit with the recording date as its decision date, which
 *    enforces D-205 (1): no membership takes effect after it is recorded (T-1).
 * The provenance on the fact (citation, importer, authority evidence) is S-4's import source record (T-6).
 */
final class RecordAttestedMembershipHandler
{
    private DecideAndAppend $loop;

    public function __construct(private readonly MemberRepositoryPort $repository, AuthorityCheckPort $authority)
    {
        $this->loop = new DecideAndAppend($repository, $authority);
    }

    public function handle(RecordAttestedMembership $command): CommandOutcome
    {
        $tenant = TenantId::fromString($command->tenantId);
        $person = PersonRef::fromString($command->personRef);
        $until = $command->initialTermUntil === null ? null : TimePoint::of($command->initialTermUntil);

        return $this->loop->run(
            $tenant,
            IdempotencyKey::fromString($command->idempotencyKey),
            $command->fingerprint(),
            static fn (?Member $existing): AuthorityRequest|RefusalReason => match (true) {
                $command->initialTermUnlimited => RefusalReason::OpenEndedTermNeedsDetermination,
                // D-205 (1) before anyone is asked and before a Member exists (decideAdmit checks it again)
                $command->effectiveAt > $command->recordingDate => RefusalReason::EffectiveDateAfterDecisionDate,
                $command->effectiveAt > $command->registerReferenceDate => RefusalReason::EffectiveDateAfterRegisterReferenceDate,
                // "already recorded" = a recorded fact, not merely a Member row (the loop creates the Member after the
                // authorisation, so an earlier run refused later may have left one without facts)
                $existing !== null && $existing->log() !== [] => RefusalReason::MembershipAlreadyRecorded,
                default => new AuthorityRequest(MembershipAct::RecordAttested, $command->importer, $person, null,
                    TimePoint::of($command->recordingDate), null, $command->idempotencyKey, citation: $command->citation),
            },
            fn (): ?Member => $this->repository->findByHolder($tenant, $person),
            static fn (Member $member, AuthorityEvidence $evidence): Decision => $member->decideAdmit(
                FactId::fromString($command->factId),
                TimePoint::of($command->effectiveAt),
                TimePoint::of($command->recordingDate),
                $until,
                Provenance::attestedByPart($command->citation, $command->importer, $evidence, $command->note),
            ),
            fn (): Member|ApplicationRefusal => $this->created($tenant, $person, MemberId::fromString($command->memberIdIfNew)),
        );
    }

    private function created(TenantId $tenant, PersonRef $person, MemberId $idIfNew): Member|ApplicationRefusal
    {
        $created = $this->repository->create($tenant, $idIfNew, $person);
        if ($created->isCreated()) {
            return $created->member();
        }

        return $this->repository->load($tenant, $created->existingMemberId()) ?? ApplicationRefusal::MemberNotFound;
    }
}
