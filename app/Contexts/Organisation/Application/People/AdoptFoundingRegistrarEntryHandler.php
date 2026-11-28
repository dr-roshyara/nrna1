<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

use App\Contexts\Organisation\Application\People\PersonCommandOutcome as O;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Application\People\Ports\PersonReferences;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;

/**
 * S-3 AdoptFoundingRegistrarEntry (D-433 Q-5: "S-3 must adopt this entry rather than create a second one"; D-446
 * Q-S3-6): idempotently creates the record whose entry is `founding:registrar` — no name, number or contact — and stores
 * the R Identity issues for it. Identity's issuance is idempotent on (O, founding:registrar), so this is the SAME R that
 * the founding step (S-6c-1) already obtained: adopted, not a second. Who calls it, and when, is the first caller's
 * (S-5 or S-6c-2b) — Q-S3-9.
 */
final readonly class AdoptFoundingRegistrarEntryHandler
{
    public function __construct(private PersonRecordRepository $repository, private PersonReferences $references)
    {
    }

    public function handle(AdoptFoundingRegistrarEntry $command): PersonCommandResult
    {
        $organisation = $command->organisation;
        $entry = PersonEntry::foundingRegistrar();
        $created = false;
        try {
            if ($this->repository->find($organisation, $entry) === null) {
                try {
                    $this->repository->save(PersonRecord::adoptFoundingRegistrar($organisation), null);
                    $created = true;
                } catch (PersonRecordConflict $conflict) {
                    if ($conflict->kind !== PersonRecordConflictKind::AlreadyRecorded) {
                        throw $conflict;
                    }
                    // S3I-2: a concurrent adoption explains the conflict only if the registrar's record now exists;
                    // anything else (e.g. the reserved key held by another record) is an integrity failure — fail closed
                    if ($this->repository->find($organisation, $entry) === null) {
                        throw new PersonRecordIntegrityFailure('The registrar\'s reserved recording key is held by another record.', 0, $conflict);
                    }
                }
            }
        } catch (PersonStoreUnavailable) {
            return PersonCommandResult::of(O::StoreUnavailable);
        }
        [$record, $status] = (new ReferenceCompletion($this->repository, $this->references))->complete($organisation, $entry);
        if ($record === null) {
            return PersonCommandResult::of(O::StoreUnavailable);
        }
        if (!$created) {
            // S3I-4: a replay says whether R is still pending
            return PersonCommandResult::forRecord($record->personRef() === null ? O::AdoptedReferencePending : O::AlreadyAdopted, $record);
        }

        return $status === ReferenceCompletion::ISSUED || $status === ReferenceCompletion::ALREADY_HAD
            ? PersonCommandResult::forRecord(O::Adopted, $record)
            : PersonCommandResult::forRecord(O::AdoptedReferencePending, $record);
    }
}
