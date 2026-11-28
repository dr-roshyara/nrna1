<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

use App\Contexts\Organisation\Application\People\PersonCommandOutcome as O;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Domain\People\InvalidPersonValue;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecordRefused;

/**
 * S-3 AssignMemberNumber (D-413; D-446 Q-S3-10): a number may be assigned once to a record that has none, and only if
 * no other record holds — or ever held — it; afterwards it never changes. A concurrent winner is mapped (S3P-6).
 */
final readonly class AssignMemberNumberHandler
{
    public function __construct(private PersonRecordRepository $repository)
    {
    }

    public function handle(AssignMemberNumber $command): PersonCommandResult
    {
        try {
            $entry = PersonEntry::fromString($command->entry);
            $number = MemberNumber::fromString($command->memberNumber);
        } catch (InvalidPersonValue) {
            return PersonCommandResult::of(O::InvalidInput);
        }
        try {
            $stored = $this->repository->find($command->organisation, $entry);
            if ($stored === null) {
                return PersonCommandResult::of(O::NoSuchRecord);
            }
            $record = $stored->record;
            try {
                $changed = $record->assignMemberNumber($number);
            } catch (PersonRecordRefused) {
                return PersonCommandResult::forRecord(O::RecordAlreadyHasANumber, $record);
            }
            if (!$changed) {
                return PersonCommandResult::forRecord(O::Unchanged, $record);
            }
            $holder = $this->repository->findByMemberNumber($command->organisation, $number);
            if ($holder !== null && !$holder->record->entry()->equals($entry)) {
                return PersonCommandResult::of(O::MemberNumberHeldByAnotherRecord);
            }
            $this->repository->save($record, $stored->version);
        } catch (PersonRecordConflict $conflict) {
            return PersonCommandResult::of($conflict->kind === PersonRecordConflictKind::MemberNumberTaken ? O::MemberNumberHeldByAnotherRecord : O::ConcurrentChange);
        } catch (PersonStoreUnavailable) {
            return PersonCommandResult::of(O::StoreUnavailable);
        }

        return PersonCommandResult::forRecord(O::Assigned, $record);
    }
}
