<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Calendar;

use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * PL-13 P1 aggregate (plan v4.1 §4.2; D-371, D-372, D-373): the founding registrar's determination, from evidence,
 * of a date on which the organisation is established to have existed, with its basis.
 *
 * - Shape only: a valid date, a basis, at least one supporting reference, a conflict declaration. It judges no
 *   evidence and adjudicates no conflict (D-148, D-372). No input accepts a period, a year or a joining date, and
 *   nothing here computes a date (D-371, D-373).
 * - RECORD-ONCE is an EP-01 RESTRICTION (D-378), enforced by the application and guaranteed by the repository's atomic
 *   `add`; it is NOT a permanent invariant of this aggregate, pending a correction or challenge procedure.
 */
final readonly class EstablishedExistence
{
    /** @param non-empty-list<EvidenceRef> $supportingRefs */
    private function __construct(
        private TenantId $organisation,
        private CalendarDate $date,
        private EstablishmentBasis $basis,
        private array $supportingRefs,
        private ConflictDeclaration $conflictDeclaration,
        private ActorId $recordedBy,
        private Instant $recordedAt,
    ) {
    }

    /** @param list<EvidenceRef> $supportingRefs */
    public static function record(
        TenantId $organisation,
        CalendarDate $date,
        EstablishmentBasis $basis,
        array $supportingRefs,
        ConflictDeclaration $conflictDeclaration,
        ActorId $recordedBy,
        Instant $recordedAt,
    ): self {
        if ($supportingRefs === []) {
            throw new InvalidCalendarValue('Established existence cites at least one supporting evidence reference (D-371).');
        }

        return new self($organisation, $date, $basis, array_values($supportingRefs), $conflictDeclaration, $recordedBy, $recordedAt);
    }

    public function organisation(): TenantId
    {
        return $this->organisation;
    }

    public function date(): CalendarDate
    {
        return $this->date;
    }

    public function basis(): EstablishmentBasis
    {
        return $this->basis;
    }

    /** @return non-empty-list<EvidenceRef> */
    public function supportingRefs(): array
    {
        return $this->supportingRefs;
    }

    public function conflictDeclaration(): ConflictDeclaration
    {
        return $this->conflictDeclaration;
    }

    public function recordedBy(): ActorId
    {
        return $this->recordedBy;
    }

    public function recordedAt(): Instant
    {
        return $this->recordedAt;
    }
}
