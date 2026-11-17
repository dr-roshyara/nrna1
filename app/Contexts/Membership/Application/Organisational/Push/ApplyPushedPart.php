<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Application\Organisational\Push;

use App\Contexts\Membership\Application\Organisational\ApplicationRefusal;
use App\Contexts\Membership\Application\Organisational\CommandOutcome;
use App\Contexts\Membership\Application\Organisational\DecideAndAppend;
use App\Contexts\Membership\Application\Organisational\IdempotencyKey;
use App\Contexts\Membership\Application\Organisational\Ports\AuthorityRequest;
use App\Contexts\Membership\Application\Organisational\Ports\AppendOutcome;
use App\Contexts\Membership\Application\Organisational\Ports\GroupAppendPort;
use App\Contexts\Membership\Application\Organisational\Ports\GroupMarker;
use App\Contexts\Membership\Application\Organisational\Ports\GroupMemberAppend;
use App\Contexts\Membership\Domain\Organisational\Renew;
use App\Contexts\Membership\Application\Organisational\Ports\HeldPartStorePort;
use App\Contexts\Membership\Application\Organisational\Ports\MemberOfFactPort;
use App\Contexts\Membership\Application\Organisational\Ports\MemberRepositoryPort;
use App\Contexts\Membership\Application\Organisational\Ports\MembershipAct;
use App\Contexts\Membership\Application\Organisational\Ports\PushReceiptStorePort;
use App\Contexts\Membership\Domain\Organisational\AuthorityEvidence;
use App\Contexts\Membership\Domain\Organisational\EndKind;
use App\Contexts\Membership\Domain\Organisational\FactId;
use App\Contexts\Membership\Domain\Organisational\Member;
use App\Contexts\Membership\Domain\Organisational\MemberId;
use App\Contexts\Membership\Domain\Organisational\PeriodId;
use App\Contexts\Membership\Domain\Organisational\PersonRef;
use App\Contexts\Membership\Domain\Organisational\Provenance;
use App\Contexts\Membership\Domain\Organisational\RefusalReason;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PBDIGIT-354 S2-6a (D-246 … D-249, D-257 … D-259): apply one Governance part to the ledger and record its outcome.
 *
 * 1. Another organisation's part: refused, never recorded (ISO-9).
 * 2. Its final outcome already recorded: same content → that outcome (nothing decided again); other content →
 *    conflicting duplicate, recorded beside the first, which stands.
 * 3. An evaluation a part may not be applied on → inapplicable(authority-not-established).
 * 4. Renewals (S2-6c) still throw: nothing recorded, the relay retries. S2-6b-1: a future exclusion is HELD outside the
 *    ledger (`held`, non-final; D-246, D-270); a future annulment is refused (D-271); an annulment by part of a held part
 *    cancels it (`cancelled` final; the annulment `applied` with no fact; D-259, D-272). Execution on the date: S2-6b-2.
 * 5. Decide through the SAME loop as every other act (DecideAndAppend). The authority answer is the part's own
 *    evaluation (PushedPartAuthority). The command key `governance-part:<partId>` commits with the fact, so "applied" is
 *    atomic; a receipt lost by a crash is rebuilt from the key on redelivery.
 * 6. Business refusals are recorded outcomes; technical failures throw (TransientPushFailure) and record nothing.
 */
final class ApplyPushedPart
{
    /**
     * D-177 C-3: above this many items a group is refused, never split. Measured 2026-11-17 (isolated PostgreSQL 15):
     * ~7.8 ms per item; 500 items held the organisation's membership writes for 3.9 s. 200 keeps one group under the
     * 2 s budget with margin (PostgresGroupSizeBoundTest; guide 42).
     */
    public const MAX_GROUP_SIZE = 200;
    private const GROUP_ATTEMPTS = 3;

    public function __construct(
        private readonly MemberRepositoryPort $repository,
        private readonly PushReceiptStorePort $receipts,
        private readonly MemberOfFactPort $facts,
        private readonly HeldPartStorePort $held,
        private readonly GroupAppendPort $group,
        private readonly int $maxGroupSize = self::MAX_GROUP_SIZE,
    ) {
    }

    public function apply(TenantId $tenant, PushedPart $part): PushOutcome
    {
        if ($part->organisationId !== $tenant->value()) {
            throw new PushedPartForAnotherOrganisation("Part {$part->partId} names another organisation; it is not applied here.");
        }
        $recorded = $this->receipts->outcomeOf($tenant, $part->partId);
        if ($recorded !== null) {
            return $recorded->contentFingerprint === $part->contentFingerprint
                ? $recorded->outcome
                : $this->record($tenant, $part, PushOutcome::conflictingDuplicate());
        }
        $held = $this->held->find($tenant, $part->partId);
        if ($held !== null) {   // S2-6b: a held part's identity rules, before anything is decided again
            return $held->part->contentFingerprint === $part->contentFingerprint
                ? PushOutcome::held($held->memberId)
                : $this->record($tenant, $part, PushOutcome::conflictingDuplicate());
        }
        if (!$part->competence->isApplicable()) {
            return $this->record($tenant, $part, PushOutcome::inapplicable('authority-not-established'));
        }
        if ($part->isFuture()) {
            return match ($part->kind) {
                PushedPartKind::Annulment => $this->record($tenant, $part, PushOutcome::inapplicable('annulment-has-no-future-date')),   // D-271
                PushedPartKind::Renewal => $this->record($tenant, $part, PushOutcome::inapplicable('renewal-has-no-future-date')),       // D-274
                PushedPartKind::Exclusion => $this->hold($tenant, $part),
            };
        }

        return match ($part->kind) {
            PushedPartKind::Exclusion => $this->record($tenant, $part, $this->exclude($tenant, $part)),
            PushedPartKind::Annulment => $this->record($tenant, $part, $this->annul($tenant, $part)),
            PushedPartKind::Renewal => $this->renew($tenant, $part),
        };
    }

    /** A part that could not be read: recorded once as inapplicable with its reason; the same identity rules as apply(). */
    public function reject(TenantId $tenant, RejectedPart $part): PushOutcome
    {
        if ($part->organisationId !== $tenant->value()) {
            throw new PushedPartForAnotherOrganisation("Part {$part->partId} names another organisation; it is not recorded here.");
        }
        $recorded = $this->receipts->outcomeOf($tenant, $part->partId);
        $outcome = match (true) {
            $recorded === null => PushOutcome::inapplicable($part->reason),
            $recorded->contentFingerprint === $part->contentFingerprint => $recorded->outcome,
            default => PushOutcome::conflictingDuplicate(),
        };
        if ($recorded === null || $outcome->status === PushOutcomeStatus::ConflictingDuplicate) {
            $this->receipts->record($tenant, new PushReceipt($part->partId, $part->contentFingerprint, $part->kind, $outcome));
        }

        return $outcome;
    }

    /**
     * S2-6b (D-246, D-270): a future exclusion waits outside the ledger. Its subject must be a member now (as an
     * immediate exclusion: `subject-not-member`, final); the period and the D-240 / D-245 checks are made when it is
     * executed on its date (S2-6b-2).
     */
    private function hold(TenantId $tenant, PushedPart $part): PushOutcome
    {
        $member = $this->repository->findByHolder($tenant, PersonRef::fromString((string) $part->personRef));
        if ($member === null) {
            return $this->record($tenant, $part, PushOutcome::inapplicable('subject-not-member'));
        }
        $this->held->hold($tenant, new HeldPart($part, $member->id()->value()));

        return $this->record($tenant, $part, PushOutcome::held($member->id()->value()));
    }

    /**
     * S2-6c (D-177 C-3, M-8; contract §4, §5, §8): a renewal part, ungrouped (one item) or an indivisible group, ALL OR
     * NOTHING. Every item is decided first (holder, kernel Renew with the part's evidence, the named period); one refusal
     * refuses the whole part and nothing is written. Then one group append: marker, every member, and the receipt in
     * one transaction. A concurrency conflict decides the whole group again (bounded); exhaustion is transient.
     */
    private function renew(TenantId $tenant, PushedPart $part): PushOutcome
    {
        if (count($part->items) > $this->maxGroupSize) {
            return $this->record($tenant, $part, PushOutcome::inapplicable('group-too-large'));   // never split (L-3)
        }
        $evidence = PushedPartAuthority::evidenceOf($part);
        $marker = $part->group === null ? null : new GroupMarker($part->resolutionId, $part->group->groupId, $part->partId);

        for ($attempt = 1; $attempt <= self::GROUP_ATTEMPTS; $attempt++) {
            $appends = [];
            $facts = [];
            $seen = [];
            foreach ($part->items as $i => $item) {
                $n = $i + 1;
                if (isset($seen[$item->personRef])) {
                    return $this->record($tenant, $part, PushOutcome::inapplicable("item-{$n}:duplicate-person"));
                }
                $seen[$item->personRef] = true;
                $member = $this->repository->findByHolder($tenant, PersonRef::fromString($item->personRef));
                if ($member === null) {
                    return $this->record($tenant, $part, PushOutcome::inapplicable("item-{$n}:subject-not-member"));
                }
                $decision = $member->decideRenew(FactId::fromString($part->itemFactId($n)), $part->effectiveDate, $part->decisionDate, $item->until,
                    Provenance::decision($part->organRef, $evidence), $part->adoptedAt);
                if (!$decision->isAccepted()) {
                    return $this->record($tenant, $part, PushOutcome::inapplicable("item-{$n}:refused:" . $decision->refusal()?->value));
                }
                $renew = $decision->fact();
                if (!$renew instanceof Renew || !$renew->period()->equals(PeriodId::fromString($item->periodRef))) {
                    return $this->record($tenant, $part, PushOutcome::inapplicable("item-{$n}:period-mismatch"));   // never another period than the organ named
                }
                $appends[] = new GroupMemberAppend($member->id(), $decision, IdempotencyKey::fromString($part->idempotencyKey() . '#' . $n), $part->contentFingerprint);
                $facts[] = new FactRef($member->id()->value(), $part->itemFactId($n));
            }
            $settled = $this->appendGroup($tenant, $part, $marker, $appends, $facts, 'item');
            if ($settled !== null) {
                return $settled;
            }
        }

        throw new TransientPushFailure("Part {$part->partId}: the group met concurrent changes {$attempt} times; the delivery is retried.");
    }

    /**
     * S2-6c-2 (D-273): an annulment by part whose target produced several facts (a grouped renewal) sets aside EVERY one,
     * in one all-or-nothing append. Each record decides its own Annul (fact id `gov:<partId>#<n>`, n = the target's
     * order); one refusal refuses the whole annulment (`target-<n>:<reason>`) and nothing is written.
     *
     * @param list<FactRef> $targets
     */
    private function annulAll(TenantId $tenant, PushedPart $part, array $targets): PushOutcome
    {
        $evidence = PushedPartAuthority::evidenceOf($part);
        for ($attempt = 1; $attempt <= self::GROUP_ATTEMPTS; $attempt++) {
            $appends = [];
            $facts = [];
            $seen = [];
            foreach ($targets as $i => $target) {
                $n = $i + 1;
                if (isset($seen[$target->memberId])) {
                    return PushOutcome::inapplicable("target-{$n}:duplicate-record");   // one Annul per record per append
                }
                $seen[$target->memberId] = true;
                $member = $this->repository->load($tenant, MemberId::fromString($target->memberId));
                if ($member === null) {
                    return PushOutcome::inapplicable("target-{$n}:target-not-found");
                }
                $id = $part->factId() . '#' . $n;
                $decision = $member->decideAnnul(FactId::fromString($id), FactId::fromString($target->factId), Provenance::decision($part->organRef, $evidence), $part->adoptedAt);
                if (!$decision->isAccepted()) {
                    return PushOutcome::inapplicable("target-{$n}:refused:" . $decision->refusal()?->value);
                }
                $appends[] = new GroupMemberAppend($member->id(), $decision, IdempotencyKey::fromString($part->idempotencyKey() . '#' . $n), $part->contentFingerprint);
                $facts[] = new FactRef($target->memberId, $id);
            }
            $settled = $this->appendGroup($tenant, $part, null, $appends, $facts, 'target');
            if ($settled !== null) {
                return $settled;
            }
        }

        throw new TransientPushFailure("Part {$part->partId}: the annulment met concurrent changes {$attempt} times; the delivery is retried.");
    }

    /**
     * The shared tail of renew() and annulAll(): one all-or-nothing append with the part's receipt. Returns the settled
     * outcome, or null when the whole group must be decided again (a concurrency conflict).
     *
     * @param list<GroupMemberAppend> $appends
     * @param list<FactRef> $facts
     */
    private function appendGroup(TenantId $tenant, PushedPart $part, ?GroupMarker $marker, array $appends, array $facts, string $label): ?PushOutcome
    {
        $outcome = PushOutcome::appliedTo($facts);
        $result = $this->group->appendAll($tenant, $marker, $appends, new PushReceipt($part->partId, $part->contentFingerprint, $part->kind, $outcome));

        if ($result->isAppended()) {
            return $outcome;
        }
        if ($result->kind === 'marker-taken') {
            $recorded = $this->receipts->outcomeOf($tenant, $part->partId);   // a concurrent delivery of this part won

            return $recorded !== null && $recorded->contentFingerprint === $part->contentFingerprint
                ? $recorded->outcome
                : $this->record($tenant, $part, PushOutcome::conflictingDuplicate());
        }
        if ($result->kind === 'refused') {
            return $this->record($tenant, $part, PushOutcome::inapplicable("{$label}-{$result->index}:refused:" . $result->refusal?->value));
        }
        if ($result->failure === AppendOutcome::IdempotencyKeyConflict) {
            return $this->record($tenant, $part, PushOutcome::conflictingDuplicate());
        }
        if (!in_array($result->failure, [AppendOutcome::ConcurrencyConflict, AppendOutcome::RecordTimeRefused], true)) {
            throw new TransientPushFailure("Part {$part->partId}: the group could not be appended ({$result->failure?->value}).");
        }

        return null;
    }

    private function exclude(TenantId $tenant, PushedPart $part): PushOutcome
    {
        $person = PersonRef::fromString((string) $part->personRef);
        $period = PeriodId::fromString((string) $part->periodRef);

        return $this->outcome($this->loop($part, MembershipAct::ExcludeMember)->run(
            $tenant,
            IdempotencyKey::fromString($part->idempotencyKey()),
            $part->contentFingerprint,
            static fn (?Member $member): AuthorityRequest => new AuthorityRequest(MembershipAct::ExcludeMember, $part->organRef, $person, $period,
                $part->decisionDate, null, $part->idempotencyKey(), partRef: $part->partId),
            fn (): ?Member => $this->repository->findByHolder($tenant, $person),
            static fn (Member $member, AuthorityEvidence $evidence) => $member->decideEnd(FactId::fromString($part->factId()), $period, $part->effectiveDate,
                $part->decisionDate, EndKind::fromString(EndKind::EXCLUSION), Provenance::decision($part->organRef, $evidence), $part->adoptedAt),
        ), 'subject-not-member');
    }

    /** D-258: by part (its recorded `applied` outcome names member and fact; D-247 when absent) or by fact reference. */
    private function annul(TenantId $tenant, PushedPart $part): PushOutcome
    {
        if ($part->targetPartId !== null) {
            $target = $this->receipts->outcomeOf($tenant, $part->targetPartId);
            if ($target === null) {
                $held = $this->held->find($tenant, $part->targetPartId);
                if ($held === null) {
                    return PushOutcome::inapplicable(PushOutcome::TARGET_NOT_YET_APPLIED);
                }
                // D-259, D-272: cancel the held part. One final outcome per part is the compare-and-swap: re-read which
                // final outcome stands (this cancellation, or the executor's, S2-6b-2).
                $this->receipts->record($tenant, new PushReceipt($held->part->partId, $held->part->contentFingerprint, $held->part->kind,
                    PushOutcome::cancelled($held->memberId, $part->partId)));
                $target = $this->receipts->outcomeOf($tenant, $part->targetPartId)
                    ?? throw new TransientPushFailure("The outcome of held part {$part->targetPartId} could not be read back.");
            }
            if ($target->outcome->status === PushOutcomeStatus::Cancelled) {
                return $target->outcome->reason === $part->partId
                    ? PushOutcome::applied((string) $target->outcome->memberId, [])   // D-272: the member, no fact
                    : PushOutcome::inapplicable('target-cancelled');
            }
            if ($target->outcome->status !== PushOutcomeStatus::Applied) {
                return PushOutcome::inapplicable('target-not-applied');
            }
            $refs = $target->outcome->factRefs();
            if ($refs === []) {
                return PushOutcome::inapplicable('target-has-no-fact');   // e.g. D-272's cancelling annulment wrote none
            }
            if (count($refs) > 1) {
                return $this->annulAll($tenant, $part, $refs);   // D-273: every fact the part produced, all or none
            }
            $memberId = MemberId::fromString($refs[0]->memberId);
            $targetFact = FactId::fromString($refs[0]->factId);
        } elseif ($part->targetPersonRef !== null) {
            // D-262: the person names the one membership record (unique per organisation); the fact is found inside it,
            // and the kernel refuses a fact that record does not hold (TargetNotFound).
            $targetFact = FactId::fromString((string) $part->targetFactRef);
            $holder = $this->repository->findByHolder($tenant, PersonRef::fromString($part->targetPersonRef));
            if ($holder === null) {
                return PushOutcome::inapplicable('target-not-found');
            }
            $memberId = $holder->id();
        } else {
            $targetFact = FactId::fromString((string) $part->targetFactRef);
            $holders = $this->facts->membersOf($tenant, $targetFact);
            if ($holders === []) {
                return PushOutcome::inapplicable('target-not-found');
            }
            if (count($holders) > 1) {
                return PushOutcome::inapplicable('target-ambiguous');   // Q-18: fact ids are unique per member only
            }
            $memberId = $holders[0];
        }

        return $this->outcome($this->loop($part, MembershipAct::AnnulMembershipAct)->run(
            $tenant,
            IdempotencyKey::fromString($part->idempotencyKey()),
            $part->contentFingerprint,
            static fn (?Member $member): AuthorityRequest => new AuthorityRequest(MembershipAct::AnnulMembershipAct, $part->organRef, $member?->holder(), null,
                $part->decisionDate, null, $part->idempotencyKey(), factRef: $targetFact->value(), partRef: $part->partId),
            fn (): ?Member => $this->repository->load($tenant, $memberId),
            static fn (Member $member, AuthorityEvidence $evidence) => $member->decideAnnul(FactId::fromString($part->factId()), $targetFact,
                Provenance::decision($part->organRef, $evidence), $part->adoptedAt),
        ), 'target-not-found');
    }

    private function loop(PushedPart $part, MembershipAct $act): DecideAndAppend
    {
        return new DecideAndAppend($this->repository, new PushedPartAuthority($part, $act));
    }

    private function outcome(CommandOutcome $command, string $whenMemberMissing): PushOutcome
    {
        if ($command->isAppended()) {
            return PushOutcome::applied($command->appended()->memberId()->value(), [$command->appended()->factId()->value()]);
        }
        $domain = $command->domainRefusal();
        if ($domain !== null) {
            return PushOutcome::inapplicable(match ($domain) {
                RefusalReason::ScheduledResignationTakesEffectFirst, RefusalReason::SupersededScheduledResignationTakesEffectFirst => 'pending-scheduled-resignation',
                RefusalReason::TargetNotLive => 'target-not-live',
                RefusalReason::TargetHasNoDecisionProvenance => 'target-not-decision',
                RefusalReason::TargetNotFound => 'target-not-found',
                default => 'refused:' . $domain->value,
            });
        }

        return match ($command->applicationRefusal()) {
            ApplicationRefusal::MemberNotFound => PushOutcome::inapplicable($whenMemberMissing),
            ApplicationRefusal::IdempotencyKeyConflict => PushOutcome::conflictingDuplicate(),
            ApplicationRefusal::ValidTimeNotStorable => PushOutcome::inapplicable('refused:valid_time_not_storable'),
            ApplicationRefusal::ConcurrentModification, ApplicationRefusal::RecordTimeUnavailable
                => throw new TransientPushFailure('The ledger could not take the part: ' . $command->applicationRefusal()->value . '. The delivery is retried.'),
            default => PushOutcome::inapplicable('authority-not-established'),
        };
    }

    private function record(TenantId $tenant, PushedPart $part, PushOutcome $outcome): PushOutcome
    {
        $this->receipts->record($tenant, new PushReceipt($part->partId, $part->contentFingerprint, $part->kind, $outcome));

        return $outcome;
    }
}
