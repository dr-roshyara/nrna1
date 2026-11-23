<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * Governance S3-1a-2 (D-294; plan D-278 §5; accepted design D-157 GTS §6.1): an office of one organ, with its tenures
 * inside.
 *
 * Invariants:
 * - The office belongs to an organ **active on its creation date**.
 * - **G-I1:** an exclusive office has at most one holder on any date. Adjacent terms do not overlap.
 * - A tenure exists only with a **Basis** (by type), is never empty, and never starts before the office.
 * - **D-24:** a seat is vacated by a formal decision (`VacatedByDecision` needs a Resolution part). The end of a
 *   membership is not a reason. **An ended tenure is never revived.**
 * - **D-37:** death ends a tenure; when is the rules' matter, carried by the Basis.
 * - **D-66:** abolition ends an occupied tenure on its date, by rule effect, when the rules are silent.
 * - **D-145:** an office (functional or ordinary) and its tenures end with its organ.
 *
 * `holdersAt(d)` is the actual holder on a date: the input AuthorityCheck (S3-1d) evaluates for G-I4. **Holding an
 * office is not yet authority;** competence comes from the rules and resolutions (S3-1a-3, S3-1d).
 */
final class Position
{
    /** @var array<string, array{holder: PersonRef, from: Day, until: ?Day, endedOn: ?Day, basis: ?Basis}> */
    private array $tenures = [];
    private ?Day $abolishedOn = null;
    /** @var list<object> */
    private array $events = [];

    private function __construct(
        private readonly PositionId $id,
        private readonly OrganId $organ,
        private readonly TenantId $organisation,
        private readonly PositionKind $kind,
        private readonly bool $exclusive,
        private readonly Day $createdOn,
    ) {
    }

    public static function create(PositionId $id, PositionKind $kind, bool $exclusive, Day $from, Basis $basis, Organ $organ): self
    {
        if (!$organ->isActiveAt($from)) {
            throw new GovernanceRuleViolation(Violation::OrganNotActive);
        }
        if ($kind->unitScope !== null && $kind->unitScope->organisationId() !== strtolower($organ->organisation()->value())) {
            throw new GovernanceRuleViolation(Violation::OtherOrganisation);
        }
        // D-337: not after the committee's end is recorded, whatever the date. After ALL existing checks (F-R1), so
        // organ_not_active and other_organisation keep their precedence.
        $organ->requireNoRecordedEnd();
        $position = new self($id, $organ->id(), $organ->organisation(), $kind, $exclusive, $from);
        $position->events[] = new PositionCreated($id, $organ->id(), $kind, $exclusive, $from, $basis);

        return $position;
    }

    /**
     * S3-1c, D-332: rebuild from the stored facts, exactly. **Only the persistence decoder calls this** (architecture
     * guard). No business rule is re-run (the organ's state on the creation day is history); only STRUCTURAL
     * consistency is checked. No event is raised.
     *
     * @param list<StoredTenure> $tenures in recording order
     */
    public static function reconstitute(PositionId $id, OrganId $organ, TenantId $organisation, PositionKind $kind, bool $exclusive, Day $createdOn,
        array $tenures, ?Day $abolishedOn): self
    {
        $fail = static fn (string $reason): InconsistentStoredRecord => new InconsistentStoredRecord('position ' . $id->value(), $reason);
        if ($kind->unitScope !== null && $kind->unitScope->organisationId() !== strtolower($organisation->value())) {
            throw $fail('a unit scope of another organisation');
        }
        if ($abolishedOn !== null && $abolishedOn->isBefore($createdOn)) {
            throw $fail('abolished before creation');
        }
        $position = new self($id, $organ, $organisation, $kind, $exclusive, $createdOn);
        foreach ($tenures as $t) {
            if (isset($position->tenures[$t->id->value()])) {
                throw $fail('a duplicate tenure id');
            }
            if ($t->from->isBefore($createdOn)) {
                throw $fail('a tenure before creation');
            }
            if (($t->until !== null && !$t->from->isBefore($t->until)) || ($t->endedOn !== null && !$t->from->isBefore($t->endedOn))) {
                throw $fail('an empty tenure');
            }
            $record = ['holder' => $t->holder, 'from' => $t->from, 'until' => $t->until, 'endedOn' => $t->endedOn, 'basis' => $t->basis];
            $end = self::effectiveEnd($record);
            if ($abolishedOn !== null && ($end === null || $abolishedOn->isBefore($end))) {
                throw $fail('a tenure open after abolition');
            }
            if ($exclusive) {
                foreach ($position->tenures as $other) {
                    if (self::overlaps($other['from'], self::effectiveEnd($other), $t->from, $end)) {
                        throw $fail('two holders of an exclusive office (G-I1)');
                    }
                }
            }
            $position->tenures[$t->id->value()] = $record;
        }
        $position->abolishedOn = $abolishedOn;

        return $position;
    }

    public function isExclusive(): bool
    {
        return $this->exclusive;
    }

    public function createdOn(): Day
    {
        return $this->createdOn;
    }

    public function abolishedOn(): ?Day
    {
        return $this->abolishedOn;
    }

    /** @return list<StoredTenure> S3-1c: the recorded tenures, in recording order, for the persistence encoder. Read-only. */
    public function storedTenures(): array
    {
        $out = [];
        foreach ($this->tenures as $key => $t) {
            $out[] = new StoredTenure(TenureId::fromString((string) $key), $t['holder'], $t['from'], $t['until'], $t['endedOn'], $t['basis']);
        }

        return $out;
    }

    public function id(): PositionId
    {
        return $this->id;
    }

    public function organ(): OrganId
    {
        return $this->organ;
    }

    public function organisation(): TenantId
    {
        return $this->organisation;
    }

    public function kind(): PositionKind
    {
        return $this->kind;
    }

    public function isAbolishedAt(Day $day): bool
    {
        return $this->abolishedOn !== null && !$day->isBefore($this->abolishedOn);
    }

    /**
     * S3-1d-2: the term this person holds in this office on this day, if any (with its basis, D-358). The office's own
     * rule only: whether its organ is active is the caller's check (D-145); validity of the basis is AuthorityCheck's.
     * The same in-force rule as holdersAt (effectiveEnd). The first matching term in recording order is returned.
     */
    public function termHeldBy(PersonRef $holder, Day $day): ?StoredTenure
    {
        foreach ($this->tenures as $key => $t) {
            $end = self::effectiveEnd($t);
            if ($t['holder']->equals($holder) && !$day->isBefore($t['from']) && ($end === null || $day->isBefore($end))) {
                return new StoredTenure(TenureId::fromString((string) $key), $t['holder'], $t['from'], $t['until'], $t['endedOn'], $t['basis']);
            }
        }

        return null;
    }

    /** @return list<PersonRef> who actually holds the office on the date (G-I4 input) */
    public function holdersAt(Day $day): array
    {
        // No tenure starts before the office, and abolition closes every open tenure: the tenures alone decide.
        $out = [];
        foreach ($this->tenures as $t) {
            $end = self::effectiveEnd($t);
            if (!$day->isBefore($t['from']) && ($end === null || $day->isBefore($end))) {
                $out[] = $t['holder'];
            }
        }

        return $out;
    }

    public function startTenure(TenureId $id, PersonRef $holder, Day $from, Basis $basis, ?Day $until): void
    {
        if ($this->abolishedOn !== null) {
            throw new GovernanceRuleViolation(Violation::PositionAbolished);
        }
        if ($from->isBefore($this->createdOn)) {
            throw new GovernanceRuleViolation(Violation::BeforeCreation);
        }
        if ($until !== null && !$from->isBefore($until)) {
            throw new GovernanceRuleViolation(Violation::EmptyTenure);
        }
        if (isset($this->tenures[$id->value()])) {
            throw new GovernanceRuleViolation(Violation::DuplicateTenure);
        }
        if ($this->exclusive) {
            foreach ($this->tenures as $t) {
                if (self::overlaps($t['from'], self::effectiveEnd($t), $from, $until)) {
                    throw new GovernanceRuleViolation(Violation::ExclusiveOfficeOccupied);
                }
            }
        }
        $this->tenures[$id->value()] = ['holder' => $holder, 'from' => $from, 'until' => $until, 'endedOn' => null, 'basis' => $basis];
        $this->events[] = new TenureStarted($this->id, $id, $holder, $from, $until, $basis);
    }

    public function endTenure(TenureId $id, Day $on, TenureEndReason $reason, Basis $basis): void
    {
        $t = $this->tenures[$id->value()] ?? throw new GovernanceRuleViolation(Violation::TenureNotFound);
        $end = self::effectiveEnd($t);
        if ($t['endedOn'] !== null || ($end !== null && $end->isBefore($on))) {
            throw new GovernanceRuleViolation(Violation::TenureAlreadyEnded);
        }
        if (!$t['from']->isBefore($on)) {
            throw new GovernanceRuleViolation(Violation::EmptyTenure);
        }
        if ($reason === TenureEndReason::VacatedByDecision && $basis->kind !== BasisKind::ResolutionPart) {
            throw new GovernanceRuleViolation(Violation::VacancyNeedsADecision);
        }
        $this->close($id->value(), $on, $reason, $basis);
    }

    /** D-66, when the rules are silent: occupied tenures end on the abolition's effective date. */
    public function abolish(Day $on, Basis $basis): void
    {
        if ($this->abolishedOn !== null) {
            throw new GovernanceRuleViolation(Violation::PositionAbolished);
        }
        if ($on->isBefore($this->createdOn)) {
            throw new GovernanceRuleViolation(Violation::BeforeCreation);
        }
        $this->requireNoLaterTenureFact($on);
        $this->closeOpenTenures($on, TenureEndReason::Abolition, Basis::ruleEffect('D-66'));
        $this->abolishedOn = $on;
        $this->events[] = new PositionAbolished($this->id, $on, $basis);
    }

    /** D-145: the office and its tenures end with its organ, on the organ's end date. */
    public function organEnded(Organ $organ): void
    {
        if (!$organ->id()->equals($this->organ)) {
            throw new GovernanceRuleViolation(Violation::WrongOrgan);
        }
        $on = $organ->endedOn() ?? throw new GovernanceRuleViolation(Violation::OrganNotEnded);
        if ($this->abolishedOn !== null) {
            throw new GovernanceRuleViolation(Violation::PositionAbolished);
        }
        // D-304: the organ's end may not precede this office's creation or one of its recorded terms.
        if ($on->isBefore($this->createdOn)) {
            throw new GovernanceRuleViolation(Violation::LaterFactRecorded);
        }
        $this->requireNoLaterTenureFact($on);
        $rule = Basis::ruleEffect('D-145');
        $this->closeOpenTenures($on, TenureEndReason::OrganEnded, $rule);
        $this->abolishedOn = $on;
        $this->events[] = new PositionAbolished($this->id, $on, $rule);
    }

    /** @return list<object> the events recorded since the last call */
    public function releaseEvents(): array
    {
        $events = $this->events;
        $this->events = [];

        return $events;
    }

    /**
     * D-304: the office cannot end on `$on` if a term starts on or after it (it would stay open after the office ended),
     * or if a term's end was already recorded after it (that recorded end is never rewritten). A planned `until` is not
     * a recorded fact: abolition still ends the term early (D-66).
     */
    private function requireNoLaterTenureFact(Day $on): void
    {
        foreach ($this->tenures as $t) {
            if (!$t['from']->isBefore($on) || ($t['endedOn'] !== null && $on->isBefore($t['endedOn']))) {
                throw new GovernanceRuleViolation(Violation::LaterFactRecorded);
            }
        }
    }

    private function closeOpenTenures(Day $on, TenureEndReason $reason, Basis $basis): void
    {
        foreach ($this->tenures as $key => $t) {
            $end = self::effectiveEnd($t);
            if ($t['from']->isBefore($on) && ($end === null || $on->isBefore($end))) {
                $this->close($key, $on, $reason, $basis);
            }
        }
    }

    private function close(string $key, Day $on, TenureEndReason $reason, Basis $basis): void
    {
        $this->tenures[$key]['endedOn'] = $on;
        $this->events[] = new TenureEnded($this->id, TenureId::fromString($key), $on, $reason, $basis);
    }

    /** @param array{holder: PersonRef, from: Day, until: ?Day, endedOn: ?Day, basis: ?Basis} $t */
    private static function effectiveEnd(array $t): ?Day
    {
        if ($t['endedOn'] === null) {
            return $t['until'];
        }

        return $t['until'] !== null && $t['until']->isBefore($t['endedOn']) ? $t['until'] : $t['endedOn'];
    }

    /** Half-open intervals [aFrom, aUntil) and [bFrom, bUntil); null = open-ended. */
    private static function overlaps(Day $aFrom, ?Day $aUntil, Day $bFrom, ?Day $bUntil): bool
    {
        return ($aUntil === null || $bFrom->isBefore($aUntil)) && ($bUntil === null || $aFrom->isBefore($bUntil));
    }
}
