<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

use App\Contexts\Organisation\Application\People\PersonCommandOutcome as O;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Domain\People\ContactEmail;
use App\Contexts\Organisation\Domain\People\InvalidPersonValue;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecordRefused;

/**
 * S-3 SetContactEmail (D-354; D-446 Q-S3-7a, Q-S3-11): set or replace the contact in place — the old address is not
 * kept, only the change marker; the founding registrar's record takes no contact (its .test address is never stored).
 */
final readonly class SetContactEmailHandler
{
    public function __construct(private PersonRecordRepository $repository)
    {
    }

    public function handle(SetContactEmail $command): PersonCommandResult
    {
        try {
            $entry = PersonEntry::fromString($command->entry);
            $contact = ContactEmail::fromString($command->contactEmail);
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
                $changed = $record->setContactEmail($contact);
            } catch (PersonRecordRefused) {
                return PersonCommandResult::forRecord(O::NotPermittedForThisRecord, $record);
            }
            if (!$changed) {
                return PersonCommandResult::forRecord(O::Unchanged, $record);
            }
            $this->repository->save($record, $stored->version);
        } catch (PersonRecordConflict) {
            return PersonCommandResult::of(O::ConcurrentChange);
        } catch (PersonStoreUnavailable) {
            return PersonCommandResult::of(O::StoreUnavailable);
        }

        return PersonCommandResult::forRecord(O::Set, $record);
    }
}
