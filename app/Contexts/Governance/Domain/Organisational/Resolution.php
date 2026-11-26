<?php

declare(strict_types=1);

namespace App\Contexts\Governance\Domain\Organisational;

use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * Governance S3-1a-3 (D-294; plan D-278 §5; D-157 GTS §6.1; Governance completion §3): an organ's decision, recorded
 * by the registrar (recording is not deciding, D-148), with its parts and a competence evaluation per part.
 *
 * - **GD-1 / GC-5:** recorded once, never changed. The class is readonly and has no update or delete path.
 * - **D-12:** the deciding organ must be active on the decision date. Competence is evaluated on that date.
 * - **Asserted parts** name this Resolution's own sitting and recorder, and the organ's attachment to a unit it has on the
 *   decision date.
 * - **GC-7:** `correct()` returns a Correction of the record. The Resolution itself is untouched.
 *
 * Its position in the per-organisation DecisionLog (GD-11, GD-12) is persistence (S3-1c), not domain.
 */
final readonly class Resolution
{
    /**
     * @param list<string> $procedureEvidence
     * @param array<string, Part> $parts
     */
    private function __construct(
        private ResolutionId $id,
        private TenantId $organisation,
        private OrganId $decider,
        private SittingRef $sitting,
        private Day $decisionDate,
        private array $procedureEvidence,
        private PersonRef $recorder,
        private PositionId $recordingAuthority,
        private array $parts,
    ) {
    }

    /**
     * @param list<string> $procedureEvidence
     * @param list<Part> $parts
     */
    public static function record(ResolutionId $id, TenantId $organisation, OrganId $decider, SittingRef $sitting, Day $decisionDate,
        array $procedureEvidence, PersonRef $recorder, PositionId $recordingAuthority, array $parts, Organ $organ): self
    {
        if ($parts === []) {
            throw new GovernanceRuleViolation(Violation::ResolutionNeedsAPart);
        }
        if (!$organ->organisation()->equals($organisation)) {
            throw new GovernanceRuleViolation(Violation::OtherOrganisation);
        }
        if (!$organ->id()->equals($decider)) {
            throw new GovernanceRuleViolation(Violation::WrongOrgan);
        }
        if (!$organ->isActiveAt($decisionDate)) {
            throw new GovernanceRuleViolation(Violation::OrganNotActive);
        }
        $byId = [];
        foreach ($parts as $part) {
            if (isset($byId[$part->id->value()])) {
                throw new GovernanceRuleViolation(Violation::DuplicatePart);
            }
            self::requireConsistentAssertion($part->evaluation, $sitting, $recorder, $organ->attachmentsAt($decisionDate));
            // D-361: a designate-editor part names the person, the series and the unit (checked at recording only;
            // reconstitution never re-runs it, so parts recorded before the rule are still readable)
            if ($part->type === PartType::DesignateEditor && EditorDesignation::fromPart($part) === null) {
                throw new GovernanceRuleViolation(Violation::EditorDesignationIncomplete);
            }
            // S-2a-1 (D-400, D-398): an attest-register-package part states the six attestation fields, well formed
            // (checked at recording only, as D-361; reconstitution never re-runs it)
            if ($part->type === PartType::AttestRegisterPackage && RegisterAttestation::fromPart($part) === null) {
                throw new GovernanceRuleViolation(Violation::RegisterAttestationIncomplete);
            }
            $byId[$part->id->value()] = $part;
        }

        return new self($id, $organisation, $decider, $sitting, $decisionDate, $procedureEvidence, $recorder, $recordingAuthority, $byId);
    }

    /**
     * S3-1c, D-332: rebuild from the stored record, exactly. **Only the persistence decoder calls this** (architecture
     * guard). The organ's state on the decision date (active, its attachments) is history and is not re-checked; what
     * the record says about itself is: at least one part, unique part ids, an asserted part naming this Resolution's own
     * sitting and recorder.
     *
     * @param list<string> $procedureEvidence
     * @param list<Part> $parts
     */
    public static function reconstitute(ResolutionId $id, TenantId $organisation, OrganId $decider, SittingRef $sitting, Day $decisionDate,
        array $procedureEvidence, PersonRef $recorder, PositionId $recordingAuthority, array $parts): self
    {
        $fail = static fn (string $reason): InconsistentStoredRecord => new InconsistentStoredRecord('resolution ' . $id->value(), $reason);
        if ($parts === []) {
            throw $fail('no part');
        }
        $byId = [];
        foreach ($parts as $part) {
            if (isset($byId[$part->id->value()])) {
                throw $fail('a duplicate part id');
            }
            if ($part->evaluation->kind === CompetenceKind::Asserted
                && (!$part->evaluation->sitting?->equals($sitting) || !$part->evaluation->recorder?->equals($recorder))) {
                throw $fail('an asserted part naming another sitting or recorder');
            }
            $byId[$part->id->value()] = $part;
        }

        return new self($id, $organisation, $decider, $sitting, $decisionDate, $procedureEvidence, $recorder, $recordingAuthority, $byId);
    }

    public function id(): ResolutionId
    {
        return $this->id;
    }

    public function organisation(): TenantId
    {
        return $this->organisation;
    }

    public function decider(): OrganId
    {
        return $this->decider;
    }

    public function sitting(): SittingRef
    {
        return $this->sitting;
    }

    public function decisionDate(): Day
    {
        return $this->decisionDate;
    }

    /** @return list<string> */
    public function procedureEvidence(): array
    {
        return $this->procedureEvidence;
    }

    public function recorder(): PersonRef
    {
        return $this->recorder;
    }

    public function recordingAuthority(): PositionId
    {
        return $this->recordingAuthority;
    }

    public function part(PartId $id): Part
    {
        return $this->parts[$id->value()] ?? throw new GovernanceRuleViolation(Violation::PartNotFound);
    }

    /** @return list<Part> */
    public function parts(): array
    {
        return array_values($this->parts);
    }

    /** S3-1b-3 (GTS §6.3): the event announcing this recorded Resolution. */
    public function recordedEvent(): ResolutionRecorded
    {
        return new ResolutionRecorded($this->id, $this->organisation, $this->decider, $this->decisionDate, $this->sitting,
            array_map(static fn (Part $part): PartId => $part->id, $this->parts()), $this->recorder, $this->recordingAuthority);
    }

    /**
     * GC-7: a correction of the RECORD (the sitting, a part's citation), with evidence, by the recorder. Nothing about
     * what was decided can be expressed here.
     *
     * @param array<string, RuleCitation> $citations part id => corrected citation
     * @param list<string> $evidence
     */
    public function correct(CorrectionId $id, ?SittingRef $sitting, array $citations, array $evidence, PersonRef $recorder, PositionId $recordingAuthority): Correction
    {
        if ($sitting === null && $citations === []) {
            throw new GovernanceRuleViolation(Violation::NothingToCorrect);
        }
        if ($evidence === []) {
            throw new GovernanceRuleViolation(Violation::CorrectionNeedsEvidence);
        }
        $evaluations = [];
        foreach ($citations as $partId => $citation) {
            $evaluations[(string) $partId] = $this->part(PartId::fromString((string) $partId))->evaluation->withCorrectedCitation($citation);
        }

        return new Correction($id, $this->id, $sitting, $evaluations, $evidence, $recorder, $recordingAuthority);
    }

    /** @param list<UnitRef> $attachments the organ's units on the decision date */
    private static function requireConsistentAssertion(CompetenceEvaluation $evaluation, SittingRef $sitting, PersonRef $recorder, array $attachments): void
    {
        if ($evaluation->kind !== CompetenceKind::Asserted) {
            return;
        }
        if (!$evaluation->sitting?->equals($sitting)) {
            throw new GovernanceRuleViolation(Violation::SittingMismatch);
        }
        if (!$evaluation->recorder?->equals($recorder)) {
            throw new GovernanceRuleViolation(Violation::RecorderMismatch);
        }
        foreach ($attachments as $unit) {
            if ($evaluation->attachment !== null && $unit->equals($evaluation->attachment)) {
                return;
            }
        }
        throw new GovernanceRuleViolation(Violation::AttachmentNotCovering);
    }
}
