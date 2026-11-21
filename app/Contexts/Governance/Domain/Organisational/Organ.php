<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * Governance S3-1a (D-294; plan D-278 §5; accepted design D-157 GTS §6.1; round 7): a committee (organ) of one
 * organisation.
 *
 * Invariants:
 * - **G-I7:** an organ is attached to at least one unit, and **every attachment is a unit active on the date it is
 *   made** (checked against Organisation's `UnitsAsAt` answer, D-276). Units are referenced (`UnitRef`, D-280), never
 *   owned.
 * - **Isolation:** every unit belongs to the organ's own organisation.
 * - **Round 7:** detaching the last unit ends the organ.
 * - **D-145:** an organ ends with its only unit (rule effect). For a joint organ the rule is not decided, so the act
 *   fails closed.
 * - Nothing is edited: attachments and the end are dated facts (history kept).
 * - **B-1** (independent S3-1b review 2026-11-19; corrective amendment authorised by the Principal, Option A): one
 *   unit has at most one attachment period at a time: a unit listed twice at establishment is refused
 *   (`DuplicateUnit`), and a new period overlapping a recorded one of the same unit is refused
 *   (`AttachmentPeriodOverlaps`). Units are therefore counted once, so round 7 and D-145 see the real unit count.
 *
 * An organ grants no authority by being higher in a hierarchy (D-167, D-291). Authority comes only from offices,
 * tenures and resolutions (S3-1a-2, S3-1a-3; AuthorityCheck in S3-1d).
 */
final class Organ
{
    /** @var list<array{unit: UnitRef, from: Day, until: ?Day}> */
    private array $attachments = [];
    private ?Day $endedOn = null;
    /** @var list<object> */
    private array $events = [];

    private function __construct(private readonly OrganId $id, private readonly TenantId $organisation, private readonly Day $establishedOn)
    {
    }

    /** @param list<UnitRef> $units */
    public static function establish(OrganId $id, TenantId $organisation, array $units, Day $from, Basis $basis, ActiveUnits $active): self
    {
        if ($units === []) {
            throw new GovernanceRuleViolation(Violation::OrganNeedsAUnit);
        }
        $organ = new self($id, $organisation, $from);
        foreach ($units as $i => $unit) {
            $organ->requireAttachable($unit, $from, $active);
            foreach (array_slice($units, 0, $i) as $earlier) {
                if ($earlier->equals($unit)) {
                    throw new GovernanceRuleViolation(Violation::DuplicateUnit);
                }
            }
        }
        foreach ($units as $unit) {
            $organ->attachments[] = ['unit' => $unit, 'from' => $from, 'until' => null];
        }
        $organ->events[] = new OrganEstablished($id, $organisation, $from, $basis);

        return $organ;
    }

    /**
     * S3-1c, D-332: rebuild from the stored facts, exactly. **Only the persistence decoder calls this** (architecture
     * guard `GovernanceReconstitutionGuardTest`). No business rule is re-run and no other context is asked (Organisation's
     * `UnitsAsAt` answer of the original day is history, not re-checked). Only STRUCTURAL consistency is checked; a
     * history no sequence of acts could produce is refused. No event is raised.
     *
     * @param list<StoredAttachment> $attachments
     */
    public static function reconstitute(OrganId $id, TenantId $organisation, Day $establishedOn, array $attachments, ?Day $endedOn): self
    {
        $fail = static fn (string $reason): InconsistentStoredRecord => new InconsistentStoredRecord('organ ' . $id->value(), $reason);
        if ($attachments === []) {
            throw $fail('no attachment (G-I7)');
        }
        if ($endedOn !== null && $endedOn->isBefore($establishedOn)) {
            throw $fail('ended before establishment');
        }
        $organ = new self($id, $organisation, $establishedOn);
        foreach ($attachments as $i => $a) {
            if ($a->unit->organisationId() !== strtolower($organisation->value())) {
                throw $fail('a unit of another organisation');
            }
            if ($a->from->isBefore($establishedOn)) {
                throw $fail('an attachment before establishment');
            }
            if ($a->until !== null && !$a->from->isBefore($a->until)) {
                throw $fail('an empty attachment period');
            }
            if ($endedOn !== null && $endedOn->isBefore($a->from)) {
                throw $fail('an attachment after the end');
            }
            foreach (array_slice($attachments, 0, $i) as $earlier) {
                if ($earlier->unit->equals($a->unit)
                    && ($earlier->until === null || $a->from->isBefore($earlier->until))
                    && ($a->until === null || $earlier->from->isBefore($a->until))) {
                    throw $fail('overlapping periods of one unit (B-1)');
                }
            }
            $organ->attachments[] = ['unit' => $a->unit, 'from' => $a->from, 'until' => $a->until];
        }
        $organ->endedOn = $endedOn;

        return $organ;
    }

    /**
     * D-337 (Principal, 2026-11-20, "Option A"): once this committee's END IS RECORDED, no new office or term may be
     * recorded in it afterwards, whatever its proposed effective date (the order of recording decides; no automatic
     * correction). Callers invoke it after all their existing checks, so those reasons keep precedence:
     * `Position::create` after OrganNotActive and OtherOrganisation; the term path (StartTenureHandler) after
     * OrganNotActive and `Position::startTenure`'s own checks (PositionAbolished, …). F-R1 of the F-01 re-review.
     */
    public function requireNoRecordedEnd(): void
    {
        if ($this->endedOn !== null) {
            throw new GovernanceRuleViolation(Violation::OrganEnded);
        }
    }

    public function establishedOn(): Day
    {
        return $this->establishedOn;
    }

    /** @return list<StoredAttachment> S3-1c: the recorded attachment history, in recording order, for the persistence encoder. Read-only. */
    public function storedAttachments(): array
    {
        return array_map(static fn (array $a): StoredAttachment => new StoredAttachment($a['unit'], $a['from'], $a['until']), $this->attachments);
    }

    public function id(): OrganId
    {
        return $this->id;
    }

    public function organisation(): TenantId
    {
        return $this->organisation;
    }

    public function endedOn(): ?Day
    {
        return $this->endedOn;
    }

    public function isActiveAt(Day $day): bool
    {
        return !$day->isBefore($this->establishedOn) && ($this->endedOn === null || $day->isBefore($this->endedOn));
    }

    /** @return list<UnitRef> */
    public function attachmentsAt(Day $day): array
    {
        if (!$this->isActiveAt($day)) {
            return [];
        }
        $out = [];
        foreach ($this->attachments as $a) {
            if (!$day->isBefore($a['from']) && ($a['until'] === null || $day->isBefore($a['until']))) {
                $out[] = $a['unit'];
            }
        }

        return $out;
    }

    public function attach(UnitRef $unit, Day $on, Basis $basis, ActiveUnits $active): void
    {
        $this->requireOpenOn($on);
        $this->requireAttachable($unit, $on, $active);
        if ($this->isAttachedAt($unit, $on)) {
            throw new GovernanceRuleViolation(Violation::AlreadyAttached);
        }
        // B-1: the new period [on, open) overlaps a recorded period of the same unit unless that period ended on or before `on`
        foreach ($this->attachments as $a) {
            if ($a['unit']->equals($unit) && ($a['until'] === null || $on->isBefore($a['until']))) {
                throw new GovernanceRuleViolation(Violation::AttachmentPeriodOverlaps);
            }
        }
        $this->attachments[] = ['unit' => $unit, 'from' => $on, 'until' => null];
        $this->events[] = new OrganAttachmentChanged($this->id, $unit, $on, true, $basis);
    }

    /** Round 7: detaching the last unit ends the organ on the same day. */
    public function detach(UnitRef $unit, Day $on, Basis $basis): void
    {
        $this->requireOpenOn($on);
        $this->requireNoLaterFact($on);
        $index = $this->openAttachmentIndex($unit, $on);
        if ($index === null) {
            throw new GovernanceRuleViolation(Violation::NotAttached);
        }
        $this->attachments[$index]['until'] = $on;
        $this->events[] = new OrganAttachmentChanged($this->id, $unit, $on, false, $basis);
        if ($this->attachmentsAt($on) === []) {
            $this->endedOn = $on;
            $this->events[] = new OrganEnded($this->id, $on, $basis);
        }
    }

    public function end(Day $on, Basis $basis): void
    {
        $this->requireOpenOn($on);
        $this->requireNoLaterFact($on);
        $this->endedOn = $on;
        $this->events[] = new OrganEnded($this->id, $on, $basis);
    }

    /**
     * D-145, when neither the deciding act nor the written rules say otherwise: an organ ends with its ONLY unit.
     * For a joint organ (several units) the consequence is not decided, so this fails closed and changes nothing.
     */
    public function unitEnded(UnitRef $unit, Day $on): void
    {
        $this->requireOpenOn($on);
        if (!$this->isAttachedAt($unit, $on)) {
            throw new GovernanceRuleViolation(Violation::NotAttached);
        }
        if (count($this->attachmentsAt($on)) > 1) {
            throw new GovernanceRuleViolation(Violation::JointOrganUnitEndUndecided);
        }
        $this->detach($unit, $on, Basis::ruleEffect('D-145'));
    }

    /** @return list<object> the events recorded since the last call */
    public function releaseEvents(): array
    {
        $events = $this->events;
        $this->events = [];

        return $events;
    }

    /**
     * D-304: an end or a detachment may not be dated before a unit change already recorded (a later attachment, or a
     * later detachment). Later facts are never rewritten; a genuine correction needs its own process.
     */
    private function requireNoLaterFact(Day $on): void
    {
        foreach ($this->attachments as $a) {
            if ($on->isBefore($a['from']) || ($a['until'] !== null && $on->isBefore($a['until']))) {
                throw new GovernanceRuleViolation(Violation::LaterFactRecorded);
            }
        }
    }

    private function requireOpenOn(Day $on): void
    {
        if ($this->endedOn !== null) {
            throw new GovernanceRuleViolation(Violation::OrganEnded);
        }
        if ($on->isBefore($this->establishedOn)) {
            throw new GovernanceRuleViolation(Violation::BeforeEstablishment);
        }
    }

    private function requireAttachable(UnitRef $unit, Day $on, ActiveUnits $active): void
    {
        if (!$active->organisation->equals($this->organisation) || !$active->day->equals($on)) {
            throw new GovernanceRuleViolation(Violation::ActiveUnitsMismatch);
        }
        if ($unit->organisationId() !== strtolower($this->organisation->value())) {
            throw new GovernanceRuleViolation(Violation::OtherOrganisation);
        }
        if (!$active->contains($unit)) {
            throw new GovernanceRuleViolation(Violation::UnitNotActive);
        }
    }

    private function isAttachedAt(UnitRef $unit, Day $on): bool
    {
        return $this->openAttachmentIndex($unit, $on) !== null;
    }

    private function openAttachmentIndex(UnitRef $unit, Day $on): ?int
    {
        foreach ($this->attachments as $i => $a) {
            if ($a['unit']->equals($unit) && !$on->isBefore($a['from']) && ($a['until'] === null || $on->isBefore($a['until']))) {
                return $i;
            }
        }

        return null;
    }
}
