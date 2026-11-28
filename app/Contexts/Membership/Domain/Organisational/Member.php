<?php

declare(strict_types=1);

namespace App\Contexts\Membership\Domain\Organisational;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * The Member aggregate (EM-VOC-001): one per (Person, Organisation), holding its
 * fact log. Its periods and status are derived by Resolution, never stored.
 *
 * Decisions are pure. They return Accepted(fact, basedOnVersion) or
 * Refused(reason), and never change this object. Appending is Slice 1a.
 */
final readonly class Member
{
    /** @param list<RecordedFact> $log */
    private function __construct(
        private MemberId $id,
        private PersonRef $holder,
        private TenantId $organisation,
        private array $log,
    ) {
        $previous = null;
        foreach ($log as $k => $recorded) {
            if ($recorded->seq() !== $k + 1) {
                throw new \InvalidArgumentException('The log must be in seq order 1..n.');
            }
            if ($previous !== null && $previous->isAfter($recorded->recordedAt())) {
                throw new \InvalidArgumentException('recordedAt must not decrease along seq.');
            }
            $previous = $recorded->recordedAt();
        }
        self::requireStructurallyValid(array_map(static fn (RecordedFact $r): Fact => $r->fact(), $log));
    }

    /**
     * COR-4 load validation (PBDIGIT-329, Q-3; roadmap V-1, V-14, V-15): the log must be one the kernel could have
     * decided, structurally. Every reference points to an earlier fact of this log and has the right kind; N-3 and
     * R-7 hold; a Correct's consequences name earlier admissions, one each. G* and the guards that depend on time
     * or authority are not re-run: a stored history is the record (R-12).
     *
     * @param list<Fact> $facts in seq order
     * @throws \InvalidArgumentException when the log is structurally invalid
     */
    private static function requireStructurallyValid(array $facts): void
    {
        /** @var array<string, Fact> $earlier */
        $earlier = [];
        foreach ($facts as $fact) {
            $id = $fact->id()->value();
            if (isset($earlier[$id])) {
                throw new \InvalidArgumentException("Stored log: fact id {$id} is used twice.");
            }
            if ($fact instanceof End || $fact instanceof Renew || $fact instanceof Suspend) {
                self::requireEarlier($earlier, $fact->period()->admitFactId(), $id, Admit::class);
            }
            if ($fact instanceof Restore) {
                self::requireEarlier($earlier, $fact->suspension(), $id, Suspend::class);
            }
            if ($fact instanceof ReversalFact) {
                $target = self::requireEarlier($earlier, $fact->target(), $id, Fact::class);
                if ($fact instanceof Annul && $target instanceof VoidFact) {
                    throw new \InvalidArgumentException("Stored log: Annul {$id} targets a Void (N-3).");
                }
                if ($fact instanceof Annul && $fact->provenance()->kind() !== ProvenanceKind::Decision) {
                    throw new \InvalidArgumentException("Stored log: Annul {$id} has no decision provenance (R-7).");
                }
                // Review F-3 (PO 2026-11-03): an Annul carries its decision instant (P-2) and sets aside only a decision (R-2).
                if ($fact instanceof Annul && $fact->decidedAt() === null) {
                    throw new \InvalidArgumentException("Stored log: Annul {$id} has no decidedAt.");
                }
                if ($fact instanceof Annul && $target->provenance()->kind() !== ProvenanceKind::Decision) {
                    throw new \InvalidArgumentException("Stored log: Annul {$id} targets a fact without decision provenance (R-2).");
                }
            }
            if ($fact instanceof Correct) {
                $target = self::requireEarlier($earlier, $fact->target(), $id, Fact::class);
                if ($target instanceof ReversalFact) {
                    throw new \InvalidArgumentException("Stored log: Correct {$id} targets an Annul or a Void (N-3).");
                }
                // Review F-3: g2 never trims the correction's own period (the period of its chain root).
                $root = $target;
                while ($root instanceof Correct) {
                    $root = $earlier[$root->target()->value()];
                }
                // S2-5b: D-237 lets only a Renew chain carry ∞; D-241 forbids correcting a Suspend.
                if ($fact->value()->isInfinite() && !$root instanceof Renew) {
                    throw new \InvalidArgumentException("Stored log: Correct {$id} is open-ended but does not correct a Renew (D-237).");
                }
                if ($root instanceof Suspend) {
                    throw new \InvalidArgumentException("Stored log: Correct {$id} corrects a Suspend (D-241).");
                }
                $ownPeriod = $root instanceof End ? $root->period()->admitFactId() : $root->id();
                $trimmed = [];
                foreach ($fact->consequences() as $consequence) {
                    $period = $consequence->period()->admitFactId();
                    if (isset($trimmed[$period->value()])) {
                        throw new \InvalidArgumentException("Stored log: Correct {$id} trims period {$period->value()} twice.");
                    }
                    $trimmed[$period->value()] = true;
                    self::requireEarlier($earlier, $period, $id, Admit::class);
                    if ($period->equals($ownPeriod)) {
                        throw new \InvalidArgumentException("Stored log: Correct {$id} trims its own period {$period->value()}.");
                    }
                }
            }
            $earlier[$id] = $fact;
        }
    }

    /**
     * @param array<string, Fact> $earlier
     * @param class-string<Fact> $kind
     */
    private static function requireEarlier(array $earlier, FactId $reference, string $by, string $kind): Fact
    {
        $fact = $earlier[$reference->value()] ?? null;
        if (!$fact instanceof $kind) {
            throw new \InvalidArgumentException("Stored log: {$by} refers to {$reference->value()}, which is not an earlier fact of the required kind.");
        }

        return $fact;
    }

    public static function fromLog(MemberId $id, PersonRef $holder, TenantId $organisation, RecordedFact ...$log): self
    {
        return new self($id, $holder, $organisation, array_values($log));
    }

    public function id(): MemberId
    {
        return $this->id;
    }

    public function holder(): PersonRef
    {
        return $this->holder;
    }

    public function organisation(): TenantId
    {
        return $this->organisation;
    }

    /** The version is the number of recorded facts; the next fact's seq is version + 1. */
    public function version(): int
    {
        return count($this->log);
    }

    /** @return list<RecordedFact> */
    public function log(): array
    {
        return $this->log;
    }

    public function resolve(): ResolvedMember
    {
        return Resolution::of($this->facts());
    }

    /**
     * What was known at instant τ: Resolution over the facts recorded up to τ.
     * A prefix of the log, because recordedAt does not decrease along seq (INV-14).
     */
    public function knownAt(Instant $tau): ResolvedMember
    {
        $known = array_filter($this->log, static fn (RecordedFact $r): bool => !$r->recordedAt()->isAfter($tau));

        return Resolution::of(array_values(array_map(static fn (RecordedFact $r): Fact => $r->fact(), $known)));
    }

    /**
     * @param TimePoint $decisionDate the caller-supplied calendar date of the decision (D-5(a) Z1); the domain
     *                                reads no clock and no time zone
     * @throws \InvalidArgumentException when effectiveAt or decisionDate is ∞ (invalid input, not a refusal)
     */
    public function decideAdmit(FactId $id, TimePoint $effectiveAt, TimePoint $decisionDate, ?TimePoint $initialTermUntil, Provenance $provenance, ?Instant $decidedAt = null): Decision
    {
        self::requireFiniteDates($effectiveAt, $decisionDate);
        if ($this->usesFactId($id)) {
            return Decision::refused(RefusalReason::DuplicateFactId);
        }
        if ($initialTermUntil !== null && !$effectiveAt->isBefore($initialTermUntil)) {
            return Decision::refused(RefusalReason::InvalidInitialTerm);
        }
        // D-1 = C1: exactly one recognised basis. A Provenance has exactly one kind; rule and attested are
        // bases in themselves, a decision needs its declaration reference.
        if ($provenance->kind() === ProvenanceKind::Decision && $provenance->declarationRef() === null) {
            return Decision::refused(RefusalReason::AdmissionBasisMissing);
        }
        if ($effectiveAt->isAfter($decisionDate)) {
            return Decision::refused(RefusalReason::EffectiveDateAfterDecisionDate);
        }

        return $this->accept(new Admit($id, $effectiveAt, $initialTermUntil, $provenance, $decidedAt));
    }

    /**
     * FWJ S-4 (D-384, D-388, D-439, D-440): record a membership from an attested register part — add-only. A holder who
     * already has a recorded fact is never overwritten: identical attested facts (start, term, citation) → already
     * recorded; anything else → held. Otherwise the Admit is decided exactly as decideAdmit decides it, with the
     * caller-supplied recording date as the decision date (D-205 (1)).
     *
     * @throws \InvalidArgumentException when the provenance is not an attested-part provenance
     */
    public function decideAttestedAdmit(FactId $id, TimePoint $effectiveAt, TimePoint $recordingDate, ?TimePoint $initialTermUntil, Provenance $provenance): Decision
    {
        $citation = $provenance->citation();
        if ($provenance->kind() !== ProvenanceKind::Attested || $citation === null) {
            throw new \InvalidArgumentException('An attested membership cites its attested part.');
        }
        $correspondence = $this->attestedCorrespondence($effectiveAt, $initialTermUntil, $citation);
        if ($correspondence !== null) {
            return Decision::refused($correspondence);
        }

        return $this->decideAdmit($id, $effectiveAt, $recordingDate, $initialTermUntil, $provenance);
    }

    /**
     * D-388 (D-440 (1)): how an attested row corresponds to this Member. Null when nothing is recorded yet; already
     * recorded when an attested Admit with the same start, term and citation exists; held otherwise.
     */
    public function attestedCorrespondence(TimePoint $effectiveAt, ?TimePoint $initialTermUntil, AttestedCitation $citation): ?RefusalReason
    {
        if ($this->log === []) {
            return null;
        }
        foreach ($this->facts() as $fact) {
            if ($fact instanceof Admit && $citation->equals($fact->provenance()->citation()) && $fact->effectiveAt()->equals($effectiveAt)
                && ($fact->initialTermUntil() === null ? $initialTermUntil === null : $initialTermUntil !== null && $fact->initialTermUntil()->equals($initialTermUntil))) {
                return RefusalReason::MembershipAlreadyRecorded;
            }
        }

        return RefusalReason::MembershipHeldDifferentFacts;
    }

    /**
     * @param TimePoint $decisionDate as in decideAdmit (D-5(a) Z1)
     * @throws \InvalidArgumentException as in decideAdmit
     */
    public function decideEnd(FactId $id, PeriodId $period, TimePoint $effectiveAt, TimePoint $decisionDate, EndKind $kind, Provenance $provenance, ?Instant $decidedAt = null): Decision
    {
        self::requireFiniteDates($effectiveAt, $decisionDate);
        if ($this->usesFactId($id)) {
            return Decision::refused(RefusalReason::DuplicateFactId);
        }
        $target = $this->resolve()->period($period);
        if ($target === null) {
            return Decision::refused(RefusalReason::PeriodNotFound);
        }
        if (!$target->baseClaim()->isOpenEnded()) {
            return Decision::refused(RefusalReason::PeriodAlreadyEnded);
        }
        if (!$target->baseClaim()->start()->isBefore($effectiveAt)) {
            return Decision::refused(RefusalReason::EndNotAfterPeriodStart);
        }
        if ($kind->isLegacy() && $provenance->kind() !== ProvenanceKind::Attested) {
            return Decision::refused(RefusalReason::LegacyEndRequiresAttestedHistory);
        }
        if ($effectiveAt->isAfter($decisionDate)) {
            return Decision::refused(RefusalReason::EffectiveDateAfterDecisionDate);
        }

        return $this->accept(new End($id, $period, $effectiveAt, $kind, $provenance, $decidedAt));
    }

    /**
     * S2-1 (D-163; accepted design D-177 §4): add a term segment [effectiveAt, until) to the period containing
     * effectiveAt. The caller never names the period: it is the latest-started period that has started by
     * effectiveAt, and it must not be formally ended at effectiveAt (lapsed is not ended, INV-3).
     * D-205 (3): like every fact but one, it may not take effect after its decision date.
     *
     * @param TimePoint $until finite, or ∞ for an open-ended term
     * @param TimePoint $decisionDate as in decideAdmit (D-5(a) Z1)
     * @throws \InvalidArgumentException as in decideAdmit
     */
    public function decideRenew(FactId $id, TimePoint $effectiveAt, TimePoint $decisionDate, TimePoint $until, Provenance $provenance, ?Instant $decidedAt = null): Decision
    {
        self::requireFiniteDates($effectiveAt, $decisionDate);
        if ($this->usesFactId($id)) {
            return Decision::refused(RefusalReason::DuplicateFactId);
        }
        if (!$effectiveAt->isBefore($until)) {
            return Decision::refused(RefusalReason::EmptySegment);
        }
        $target = $this->openPeriodAt($effectiveAt);
        if ($target instanceof RefusalReason) {
            return Decision::refused($target);
        }
        if ($effectiveAt->isAfter($decisionDate)) {
            return Decision::refused(RefusalReason::EffectiveDateAfterDecisionDate);
        }

        return $this->accept(new Renew($id, $target->id(), $effectiveAt, $until, $provenance, $decidedAt));
    }

    /**
     * S2-2 (D-163; accepted design D-177 §4, §16 C-2): restrict the member's rights from effectiveAt, until `until`
     * or, when it is ∞, until a Restore. Targets the period containing effectiveAt, which must be IN FORCE there
     * (ratified guard): a lapsed membership exercises no rights, so there is nothing to restrict (row 15).
     * It changes neither coverage, the term nor IsMember. D-205 (3): not after its decision date.
     *
     * @param TimePoint $until finite, or ∞ when the decision names no end
     * @param TimePoint $decisionDate as in decideAdmit (D-5(a) Z1)
     * @throws \InvalidArgumentException as in decideAdmit
     */
    public function decideSuspend(FactId $id, TimePoint $effectiveAt, TimePoint $decisionDate, TimePoint $until, Provenance $provenance, ?Instant $decidedAt = null): Decision
    {
        self::requireFiniteDates($effectiveAt, $decisionDate);
        if ($this->usesFactId($id)) {
            return Decision::refused(RefusalReason::DuplicateFactId);
        }
        if (!$effectiveAt->isBefore($until)) {
            return Decision::refused(RefusalReason::EmptyRestriction);
        }
        $target = $this->openPeriodAt($effectiveAt);
        if ($target instanceof RefusalReason) {
            return Decision::refused($target);
        }
        if (!$target->isInForce($effectiveAt)) {
            return Decision::refused(RefusalReason::NotInForce);
        }
        if ($effectiveAt->isAfter($decisionDate)) {
            return Decision::refused(RefusalReason::EffectiveDateAfterDecisionDate);
        }

        return $this->accept(new Suspend($id, $target->id(), $effectiveAt, $until, $provenance, $decidedAt));
    }

    /**
     * S2-2 (accepted design D-177 §4, rows 11–14, 15b): end the restriction of one live Suspend at effectiveAt.
     * - the suspension's period must be IN FORCE at effectiveAt (ratified guard); if the term lapsed meanwhile, the
     *   organisation renews first, then restores (row 15b);
     * - one live Restore per Suspend (AlreadyRestored);
     * - strictly inside the restriction: s.from < effectiveAt < s.until (OutsideRestriction). At or before its start
     *   there is nothing to end: that would be an Annul or a Void of the suspension.
     * D-205 (3): not after its decision date.
     *
     * @param TimePoint $decisionDate as in decideAdmit (D-5(a) Z1)
     * @throws \InvalidArgumentException as in decideAdmit
     */
    public function decideRestore(FactId $id, FactId $suspension, TimePoint $effectiveAt, TimePoint $decisionDate, Provenance $provenance, ?Instant $decidedAt = null): Decision
    {
        self::requireFiniteDates($effectiveAt, $decisionDate);
        if ($this->usesFactId($id)) {
            return Decision::refused(RefusalReason::DuplicateFactId);
        }
        $target = $this->fact($suspension);
        if ($target === null) {
            return Decision::refused(RefusalReason::TargetNotFound);
        }
        $facts = $this->facts();
        if (!$target instanceof Suspend || !Resolution::isLive($facts, $suspension)) {
            return Decision::refused(RefusalReason::NotSuspended);
        }
        $period = $this->resolve()->period($target->period());
        if ($period === null || !$period->isInForce($effectiveAt)) {
            return Decision::refused(RefusalReason::NotInForce);
        }
        foreach ($facts as $fact) {
            if ($fact instanceof Restore && $fact->suspension()->equals($suspension) && Resolution::isLive($facts, $fact->id())) {
                return Decision::refused(RefusalReason::AlreadyRestored);
            }
        }
        if (!$target->effectiveAt()->isBefore($effectiveAt) || !$effectiveAt->isBefore($target->until())) {
            return Decision::refused(RefusalReason::OutsideRestriction);
        }
        if ($effectiveAt->isAfter($decisionDate)) {
            return Decision::refused(RefusalReason::EffectiveDateAfterDecisionDate);
        }

        return $this->accept(new Restore($id, $suspension, $effectiveAt, $provenance, $decidedAt));
    }

    /**
     * "The period containing t" for Renew and Suspend (D-177 §4): the latest-started period that has started by t,
     * provided it is not formally ended at t (lapsed is not ended, INV-3). The caller never names the period.
     */
    private function openPeriodAt(TimePoint $t): ResolvedPeriod|RefusalReason
    {
        $target = null;
        foreach ($this->resolve()->periods() as $period) {
            $start = $period->baseClaim()->start();
            if (!$start->isAfter($t) && ($target === null || $start->isAfter($target->baseClaim()->start()))) {
                $target = $period;
            }
        }
        if ($target === null) {
            return RefusalReason::NoPeriodAt;
        }

        return $t->isBefore($target->baseClaim()->until()) ? $target : RefusalReason::PeriodEnded;
    }

    /**
     * S2-4a: execute a scheduled resignation. **D-205's first exception** (D-270 adds exactly one more:
     * decideHeldExclusionEnd): an End that may take effect after its decision. Its decision is the declaration (`decidedAt` stays the declaration's), its effective date is
     * the scheduled date, and it is recorded on or after that date, never before (D-205 (1), D-223; MI-1, MI-15).
     * Every other fact keeps "effective date not after decision date" (decideEnd and the others are unchanged).
     *
     * @param TimePoint $recordingDate the organisation-local date on which it is recorded (S2-4c: from the calendar)
     */
    public function decideScheduledResignationEnd(FactId $id, ScheduledResignation $declaration, TimePoint $recordingDate, ?Instant $recordedDecidedAt = null): Decision
    {
        if ($recordingDate->isInfinite()) {
            throw new \InvalidArgumentException('The recording date is finite.');
        }
        if ($this->usesFactId($id)) {
            return Decision::refused(RefusalReason::DuplicateFactId);
        }
        if ($declaration->state() !== ScheduledResignationState::Scheduled) {
            return Decision::refused(RefusalReason::DeclarationNotScheduled);
        }
        if ($recordingDate->isBefore($declaration->effectiveDate())) {
            return Decision::refused(RefusalReason::ExecutionBeforeEffectiveDate);
        }
        $target = $this->resolve()->period($declaration->period());
        if ($target === null) {
            return Decision::refused(RefusalReason::PeriodNotFound);
        }
        if (!$target->baseClaim()->isOpenEnded()) {
            return Decision::refused(RefusalReason::PeriodAlreadyEnded);   // the declaration is to be superseded (MI-3)
        }
        if (!$target->baseClaim()->start()->isBefore($declaration->effectiveDate())) {
            return Decision::refused(RefusalReason::EndNotAfterPeriodStart);
        }
        $stored = $declaration->provenance();
        $provenance = Provenance::decision($stored->actorOrSource(), $stored->authorityEvidence(), $declaration->id()->value());

        return $this->accept(new End($id, $declaration->period(), $declaration->effectiveDate(), EndKind::fromString(EndKind::RESIGNATION),
            $provenance, $declaration->decidedAt() ?? $recordedDecidedAt));
    }

    /**
     * PBDIGIT-354 S2-6b-2: execute a held Governance exclusion. **D-205's SECOND exception (D-270, amending D-205;
     * D-246):** the only other End that may take effect after its decision date. It is narrow by construction:
     * - only an exclusion, only on an organ's decision provenance, only for a genuinely future part
     *   (decisionDate < effectiveDate; anything else is an ordinary End through decideEnd and keeps D-205 (3));
     * - effective = the held effective date; decided = the organ's adoption ($decidedAt), never the execution;
     * - recorded on or after the effective date, never before (as MI-15c).
     *
     * @param TimePoint $recordingDate the organisation-local date on which it is recorded (from the calendar)
     * @throws \InvalidArgumentException outside the exception's scope (a programming error, never a business refusal)
     */
    public function decideHeldExclusionEnd(FactId $id, PeriodId $period, TimePoint $decisionDate, TimePoint $effectiveDate, TimePoint $recordingDate,
        Provenance $provenance, Instant $decidedAt): Decision
    {
        self::requireFiniteDates($effectiveDate, $decisionDate);
        if ($recordingDate->isInfinite()) {
            throw new \InvalidArgumentException('The recording date is finite.');
        }
        if (!$decisionDate->isBefore($effectiveDate)) {
            throw new \InvalidArgumentException('Only a future part is held (D-246); a part effective on or before its decision is an ordinary End.');
        }
        if ($provenance->kind() !== ProvenanceKind::Decision) {
            throw new \InvalidArgumentException("A held exclusion rests on an organ's decision (D-270).");
        }
        if ($this->usesFactId($id)) {
            return Decision::refused(RefusalReason::DuplicateFactId);
        }
        if ($recordingDate->isBefore($effectiveDate)) {
            return Decision::refused(RefusalReason::ExecutionBeforeEffectiveDate);
        }
        $target = $this->resolve()->period($period);
        if ($target === null) {
            return Decision::refused(RefusalReason::PeriodNotFound);
        }
        if (!$target->baseClaim()->isOpenEnded()) {
            return Decision::refused(RefusalReason::PeriodAlreadyEnded);
        }
        if (!$target->baseClaim()->start()->isBefore($effectiveDate)) {
            return Decision::refused(RefusalReason::EndNotAfterPeriodStart);
        }

        return $this->accept(new End($id, $period, $effectiveDate, EndKind::fromString(EndKind::EXCLUSION), $provenance, $decidedAt));
    }

    /** Correction contract §3.1 (C-1): set aside an earlier decision fact; liveness only (D-COR-5 (A)). */
    public function decideAnnul(FactId $id, FactId $target, Provenance $provenance, ?Instant $decidedAt): Decision
    {
        if ($this->usesFactId($id)) {
            return Decision::refused(RefusalReason::DuplicateFactId);
        }
        $targetFact = $this->fact($target);
        if ($targetFact === null) {
            return Decision::refused(RefusalReason::TargetNotFound);
        }
        if ($decidedAt === null) {
            return Decision::refused(RefusalReason::DecidedAtRequired);
        }
        // V-2 (CC §3.1, BR-9a): the Annul is itself a decision; rule or attested provenance cannot set a decision aside.
        if ($provenance->kind() !== ProvenanceKind::Decision) {
            return Decision::refused(RefusalReason::AnnulRequiresDecisionProvenance);
        }
        if ($targetFact instanceof VoidFact) {
            return Decision::refused(RefusalReason::AnnulOfVoidRefused);
        }
        if ($targetFact->provenance()->kind() !== ProvenanceKind::Decision) {
            return Decision::refused(RefusalReason::TargetHasNoDecisionProvenance);
        }
        if (!Resolution::isLive($this->facts(), $target)) {
            return Decision::refused(RefusalReason::TargetNotLive);
        }

        return $this->accept(new Annul($id, $target, $provenance, $decidedAt));
    }

    /** Correction contract §3.2 (C-1): record that an earlier fact never reflected reality; liveness only (D-COR-5 (A)). */
    public function decideVoid(FactId $id, FactId $target, Provenance $provenance, ?Instant $decidedAt = null): Decision
    {
        if ($this->usesFactId($id)) {
            return Decision::refused(RefusalReason::DuplicateFactId);
        }
        if ($this->fact($target) === null) {
            return Decision::refused(RefusalReason::TargetNotFound);
        }
        if (!Resolution::isLive($this->facts(), $target)) {
            return Decision::refused(RefusalReason::TargetNotLive);
        }

        return $this->accept(new VoidFact($id, $target, $provenance, $decidedAt));
    }

    /**
     * Correction contract §3.3 (C-2, PBDIGIT-327): replace the date of an earlier Admit, End or Correct (D-COR-3:
     * dates only). An annulled target is accepted and stays inert until revived (§10a Correct (5); P-6).
     *
     * @param TimePoint $decisionDate as in decideAdmit (D-5(a) Z1); P-5 applies the dating rule to the corrected date
     * @throws \InvalidArgumentException when the corrected date or the decision date is ∞ (invalid input, not a refusal)
     */
    public function decideCorrect(FactId $id, FactId $target, TimePoint $value, TimePoint $decisionDate, Provenance $provenance, ?Instant $decidedAt = null): Decision
    {
        // Guard 1 (C-2 order kept): invalid input first. D-237: ∞ is a valid value only for a Renew chain; the lookup is
        // pure, so every other target (or none) still throws before any refusal, as before S2-5b.
        $valueTarget = $value->isInfinite() ? $this->fact($target) : null;
        if ($decisionDate->isInfinite() || ($value->isInfinite() && ($valueTarget === null || !Resolution::rootOf($this->facts(), $target) instanceof Renew))) {
            throw new \InvalidArgumentException('The decision date is finite, and only a renewal\'s until may be corrected to open-ended (D-237).');
        }
        if ($this->usesFactId($id)) {
            return Decision::refused(RefusalReason::DuplicateFactId);
        }
        $targetFact = $this->fact($target);
        if ($targetFact === null) {
            return Decision::refused(RefusalReason::TargetNotFound);
        }
        if ($targetFact instanceof ReversalFact) {
            return Decision::refused(RefusalReason::CorrectionOfAnnulOrVoidRefused);
        }
        $facts = $this->facts();
        $root = Resolution::rootOf($facts, $target);
        // D-241 (Q-6 A): a Suspend's dates are not correctable in release 1 (Void and record again).
        if ($root instanceof Suspend) {
            return Decision::refused(RefusalReason::CorrectionOfSuspendNotPermitted);
        }
        // §10a Correct (4) and P-1: a voided target, or a chain whose root is voided, never reflected reality.
        if (Resolution::isVoided($facts, $target) || Resolution::isVoided($facts, $root->id())) {
            return Decision::refused(RefusalReason::CorrectOfVoidedFact);
        }
        if ($value->equals(Resolution::valueOf($facts, $target))) {
            return Decision::refused(RefusalReason::ValueUnchanged);
        }
        // D-237 (D-177 row 20) and D-242: a Correct of a Renew sets its `until`, never its start. Strictly after the start
        // (the segment not empty), or ∞; NOT bound by the decision date (a term's end is not an effective date). A term
        // never changes coverage, so there is nothing to trim.
        if ($root instanceof Renew) {
            return $root->effectiveAt()->isBefore($value)
                ? $this->accept(new Correct($id, $target, $value, $provenance, $decidedAt))
                : Decision::refused(RefusalReason::EmptySegment);
        }
        // D-177 row 14: a Correct of a Restore sets its date, under the Restore's own rules (decideRestore). A restriction
        // never changes coverage, so there is nothing to trim.
        if ($root instanceof Restore) {
            $refusal = $this->correctedRestoreRefusal($facts, $root, $value, $decisionDate);

            return $refusal === null ? $this->accept(new Correct($id, $target, $value, $provenance, $decidedAt)) : Decision::refused($refusal);
        }
        if (!$this->keepsPeriodOrdered($facts, $root, $value)) {
            return Decision::refused(RefusalReason::EndNotAfterPeriodStart);
        }
        if ($value->isAfter($decisionDate)) {
            return Decision::refused(RefusalReason::EffectiveDateAfterDecisionDate);
        }

        $candidate = new Correct($id, $target, $value, $provenance, $decidedAt);

        return $this->accept(new Correct($id, $target, $value, $provenance, $decidedAt, $this->trimConsequences($facts, $targetFact, $candidate)));
    }

    /**
     * D-177 row 14 (S2-5b): a Restore moved to $date must still be a Restore decideRestore would accept: its Suspend
     * live, the period in force at $date, strictly inside the restriction, not after the decision date (D-205).
     *
     * @param list<Fact> $facts
     */
    private function correctedRestoreRefusal(array $facts, Restore $restore, TimePoint $date, TimePoint $decisionDate): ?RefusalReason
    {
        $suspension = $this->fact($restore->suspension());
        if (!$suspension instanceof Suspend || !Resolution::isLive($facts, $suspension->id())) {
            return RefusalReason::NotSuspended;
        }
        $period = $this->resolve()->period($suspension->period());
        if ($period === null || !$period->isInForce($date)) {
            return RefusalReason::NotInForce;
        }
        if (!$suspension->effectiveAt()->isBefore($date) || !$date->isBefore($suspension->until())) {
            return RefusalReason::OutsideRestriction;
        }

        return $date->isAfter($decisionDate) ? RefusalReason::EffectiveDateAfterDecisionDate : null;
    }

    /**
     * g2, the trim policy (BD-REV = trim; contract §10a Correct (8)), frozen on the Correct (FP §12.4 option C):
     * - Δ: what the correction adds to its period's BaseClaim, less the cuts already on that period, is removed from
     *   every other period's current lifetime;
     * - inherited: a Correct of a Correct takes over its target's trims, clipped to the new BaseClaim.
     * At most one consequence per trimmed period (the union of both parts).
     *
     * @param list<Fact> $facts the log before the decision
     * @return list<TrimConsequence>
     */
    private function trimConsequences(array $facts, Fact $target, Correct $candidate): array
    {
        $after = [...$facts, $candidate];
        $period = Resolution::periodOfChain($after, $candidate);
        $claimAfter = Resolution::baseClaimOf($after, $period);
        $delta = $claimAfter
            ->without(Resolution::baseClaimOf($facts, $period))
            ->without(Resolution::liveCutOf($facts, $period));

        /** @var array<string, array{PeriodId, IntervalSet}> $removed */
        $removed = [];
        foreach (Resolution::of($facts)->periods() as $other) {
            if ($other->id()->equals($period)) {
                continue;
            }
            $removed[$other->id()->value()] = [$other->id(), $delta->intersectedWith($other->lifetime())];
        }
        if ($target instanceof Correct) {
            foreach ($target->consequences() as $inherited) {
                $key = $inherited->period()->value();
                $removed[$key] = [$inherited->period(), ($removed[$key][1] ?? IntervalSet::empty())->union($inherited->removed()->intersectedWith($claimAfter))];
            }
        }

        $consequences = [];
        foreach ($removed as [$trimmed, $interval]) {
            if (!$interval->isEmpty()) {
                $consequences[] = new TrimConsequence($trimmed, $interval);
            }
        }

        return $consequences;
    }

    /**
     * P-4: a corrected End stays after its period's current start (C-S0-1 carried over); a corrected Admit stays
     * before its period's live End, if it has one (the latest by seq; current value).
     *
     * @param list<Fact> $facts
     */
    private function keepsPeriodOrdered(array $facts, Fact $root, TimePoint $value): bool
    {
        if ($root instanceof End) {
            return Resolution::valueOf($facts, $this->admissionOf($root->period())->id())->isBefore($value);
        }
        if (!$root instanceof Admit) {
            throw new \LogicException('The root of a correction chain is an Admit or an End.');
        }
        $liveEnd = null;
        foreach ($facts as $fact) {
            if ($fact instanceof End && $fact->period()->equals($root->periodId()) && Resolution::isLive($facts, $fact->id())) {
                $liveEnd = $fact;
            }
        }

        return $liveEnd === null || $value->isBefore(Resolution::valueOf($facts, $liveEnd->id()));
    }

    private function admissionOf(PeriodId $period): Admit
    {
        foreach ($this->facts() as $fact) {
            if ($fact instanceof Admit && $fact->periodId()->equals($period)) {
                return $fact;
            }
        }
        throw new \LogicException('An End names the period of an Admit in the same log.');
    }

    /** G*: resolve the candidate F·f and accept iff no invariant is violated (contract §15). */
    private function accept(Fact $fact): Decision
    {
        $after = [...$this->facts(), $fact];
        $violations = InvariantSet::violations(Resolution::of($after));

        return $violations === []
            ? Decision::accepted($fact, $this->version(), $this->revivedTrims($after, $fact))
            : Decision::refused($violations[0]);
    }

    /**
     * CFC+ (contract §10a Correct (10)): the trims in force after the fact that were not in force before it, other than
     * the fact's own trims (those are PeriodTrimmed, not revivals). Identity is (cause, period).
     *
     * @param list<Fact> $after
     * @return list<TrimRevival>
     */
    private function revivedTrims(array $after, Fact $fact): array
    {
        $key = static fn (TrimRevival $t): string => $t->cause()->value() . "\0" . $t->period()->value();
        $before = array_flip(array_map($key, Resolution::trimsInForce($this->facts())));

        return array_values(array_filter(
            Resolution::trimsInForce($after),
            static fn (TrimRevival $t): bool => !isset($before[$key($t)]) && !$t->cause()->equals($fact->id()),
        ));
    }

    /** @return list<Fact> */
    private function facts(): array
    {
        return array_map(static fn (RecordedFact $r): Fact => $r->fact(), $this->log);
    }

    /**
     * Hardening H1-a / H1-b (PBDIGIT-271): a decision date is a calendar date and an Admit / End takes effect at
     * a finite time. ∞ stays legitimate for open-ended terms, so this is a precondition here, not a TimePoint rule.
     */
    private static function requireFiniteDates(TimePoint $effectiveAt, TimePoint $decisionDate): void
    {
        if ($effectiveAt->isInfinite() || $decisionDate->isInfinite()) {
            throw new \InvalidArgumentException('The effective date and the decision date must be finite.');
        }
    }

    private function usesFactId(FactId $id): bool
    {
        foreach ($this->log as $recorded) {
            if ($recorded->fact()->id()->equals($id)) {
                return true;
            }
        }

        return false;
    }

    private function fact(FactId $id): ?Fact
    {
        foreach ($this->log as $recorded) {
            if ($recorded->fact()->id()->equals($id)) {
                return $recorded->fact();
            }
        }

        return null;
    }
}
