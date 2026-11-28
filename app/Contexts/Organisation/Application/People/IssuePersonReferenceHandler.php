<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

use App\Contexts\Organisation\Application\People\PersonCommandOutcome as O;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Application\People\Ports\PersonReferences;
use App\Contexts\Organisation\Domain\People\InvalidPersonValue;
use App\Contexts\Organisation\Domain\People\PersonEntry;

/** S-3 IssuePersonReference (D-446): the resumable retry for a committed record still waiting for Identity's R. */
final readonly class IssuePersonReferenceHandler
{
    public function __construct(private PersonRecordRepository $repository, private PersonReferences $references)
    {
    }

    public function handle(IssuePersonReference $command): PersonCommandResult
    {
        try {
            $entry = PersonEntry::fromString($command->entry);
        } catch (InvalidPersonValue) {
            return PersonCommandResult::of(O::InvalidInput);
        }
        try {
            $stored = $this->repository->find($command->organisation, $entry);
        } catch (PersonStoreUnavailable) {
            return PersonCommandResult::of(O::StoreUnavailable);
        }
        if ($stored === null) {
            return PersonCommandResult::of(O::NoSuchRecord);
        }
        if ($stored->record->personRef() !== null) {
            return PersonCommandResult::forRecord(O::AlreadyIssued, $stored->record);
        }
        [$record, $status] = (new ReferenceCompletion($this->repository, $this->references))->complete($command->organisation, $entry);

        return match ($status) {
            ReferenceCompletion::ISSUED => PersonCommandResult::forRecord(O::Issued, $record),
            ReferenceCompletion::ALREADY_HAD => PersonCommandResult::forRecord(O::AlreadyIssued, $record),
            ReferenceCompletion::IDENTITY_UNAVAILABLE => PersonCommandResult::forRecord(O::IdentityUnavailable, $stored->record),
            ReferenceCompletion::CONCURRENT_CHANGE => PersonCommandResult::of(O::ConcurrentChange),   // S3I-3: retryable, correctly named
            default => PersonCommandResult::of(O::StoreUnavailable),
        };
    }
}
