<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Calendar;

use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAct;
use App\Contexts\Organisation\Application\Calendar\Ports\CalendarAuthority;
use App\Contexts\Organisation\Application\Calendar\Ports\EstablishedExistenceRepository;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationClock;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Calendar\ConflictDeclaration;
use App\Contexts\Organisation\Domain\Calendar\EstablishedExistence;
use App\Contexts\Organisation\Domain\Calendar\EstablishmentBasis;
use App\Contexts\Organisation\Domain\Calendar\EvidenceRef;
use App\Contexts\Organisation\Domain\Calendar\Instant;
use App\Contexts\Organisation\Domain\Calendar\InvalidCalendarValue;

/**
 * PL-13 P1 (plan v4.1 §4.2, §5, §10; D-371, D-372, D-376, D-378): record established existence.
 *
 * Order: (1) read the clock ONCE; (2) ask the authority; refusal → nothing read or written; (3) the shape (no evidence
 * is judged); (4) an early, friendly refusal if a record exists; (5) add through the port, whose atomic refusal is the
 * real record-once guarantee. A store failure → Unavailable, nothing written. Record-once is an EP-01 restriction.
 */
final class RecordEstablishedExistenceHandler
{
    public function __construct(
        private readonly OrganisationClock $clock,
        private readonly CalendarAuthority $authority,
        private readonly EstablishedExistenceRepository $repository,
    ) {
    }

    public function handle(RecordEstablishedExistence $command): CalendarCommandOutcome
    {
        try {
            $at = $this->clock->now();   // PL-13 P2: the organisation database's clock (D-418) can fail; nothing is written (F-6b)
        } catch (CalendarStoreUnavailable) {
            return CalendarCommandOutcome::Unavailable;
        }

        // D-452 Q-E1 (a): the authority is asked about the same instant that will be recorded; its exceptions propagate (D-S2)
        if (!$this->authority->mayRecord($command->organisation, $command->actor, CalendarAct::RecordEstablishedExistence, $at)) {
            return CalendarCommandOutcome::NotAuthorised;
        }

        $existence = $this->fromCommand($command, $at);
        if ($existence === null) {
            return CalendarCommandOutcome::InvalidShape;
        }

        try {
            if ($this->repository->find($command->organisation) !== null) {
                return CalendarCommandOutcome::AlreadyRecorded;
            }
            $this->repository->add($existence);
        } catch (AlreadyRecorded) {
            return CalendarCommandOutcome::AlreadyRecorded;
        } catch (CalendarStoreUnavailable) {
            return CalendarCommandOutcome::Unavailable;
        }

        return CalendarCommandOutcome::Recorded;
    }

    private function fromCommand(RecordEstablishedExistence $command, Instant $at): ?EstablishedExistence
    {
        $basis = $command->basis === null ? null : EstablishmentBasis::tryFrom($command->basis);
        if ($basis === null) {
            return null;
        }

        try {
            $conflictingRefs = array_map(static fn (string $ref): EvidenceRef => EvidenceRef::fromString($ref), $command->conflictingRefs);
            $declaration = match ($command->conflictDeclaration) {
                'none-known' => $conflictingRefs === [] ? ConflictDeclaration::noneKnown() : null,
                'known' => ConflictDeclaration::known(...$conflictingRefs),
                default => null,
            };
            if ($declaration === null) {
                return null;
            }

            return EstablishedExistence::record(
                $command->organisation,
                CalendarDate::of($command->year, $command->month, $command->day),
                $basis,
                array_map(static fn (string $ref): EvidenceRef => EvidenceRef::fromString($ref), $command->supportingRefs),
                $declaration,
                $command->actor,
                $at,
            );
        } catch (InvalidCalendarValue) {
            return null;
        }
    }
}
