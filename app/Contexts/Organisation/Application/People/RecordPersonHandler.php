<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

use App\Contexts\Organisation\Application\People\PersonCommandOutcome as O;
use App\Contexts\Organisation\Application\People\Ports\PersonEntryGenerator;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Application\People\Ports\PersonReferences;
use App\Contexts\Organisation\Domain\People\ContactEmail;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\InvalidPersonValue;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonName;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;

/**
 * S-3 RecordPerson (PBDIGIT-427; D-392, D-413, D-446; plan Rev 2 §5.3).
 *
 * 1. Shape: an invalid value, or half an import origin → `invalid-input`; nothing read or written.
 * 2. Idempotent on the caller's recording key (S3P-5), then on the import origin → `already-recorded` (the same E).
 * 3. A member number held by another record — now or ever (numbers are never removed) → refused, nothing written (D-413).
 * 4. Create the record with a fresh, opaque E (S3P-13); a concurrent writer's win is mapped, never leaked (S3P-6).
 * 5. AFTER the commit, outside the store's transaction, ask Identity for R (ReferenceCompletion) → `recorded`, or
 *    `recorded-reference-pending` when Identity cannot answer (no R is invented; retry with IssuePersonReference).
 *
 * Not wired to any actor-facing entry point: only Organisation's own application services call it (S-5; Q-S3-9).
 */
final readonly class RecordPersonHandler
{
    public function __construct(
        private PersonRecordRepository $repository,
        private PersonReferences $references,
        private PersonEntryGenerator $entries,
    ) {
    }

    public function handle(RecordPerson $command): PersonCommandResult
    {
        try {
            $key = RecordingKey::fromString($command->recordingKey);
            $name = $command->name === null ? null : PersonName::fromString($command->name);
            $number = $command->memberNumber === null ? null : MemberNumber::fromString($command->memberNumber);
            $contact = $command->contactEmail === null ? null : ContactEmail::fromString($command->contactEmail);
            // S3I-2: the registrar's reserved key is never a caller's — refused before any lookup, so a replay can never
            // return the registrar's record (plan §7: RecordPerson never yields founding:registrar)
            if ($key->value() === PersonRecord::REGISTRAR_RECORDING_KEY
                || ($command->importPackage === null) !== ($command->importRow === null)) {
                return PersonCommandResult::of(O::InvalidInput);
            }
            $origin = $command->importPackage === null ? null : ImportOrigin::of($command->importPackage, (string) $command->importRow);
        } catch (InvalidPersonValue) {
            return PersonCommandResult::of(O::InvalidInput);
        }
        $organisation = $command->organisation;

        try {
            $existing = $this->repository->findByRecordingKey($organisation, $key)
                ?? ($origin === null ? null : $this->repository->findByImportOrigin($organisation, $origin));
            if ($existing !== null) {
                return PersonCommandResult::forRecord(O::AlreadyRecorded, $existing->record);
            }
            if ($number !== null && $this->repository->findByMemberNumber($organisation, $number) !== null) {
                return PersonCommandResult::of(O::MemberNumberHeldByAnotherRecord);
            }
            $record = PersonRecord::record($organisation, $this->entries->next(), $key, $name, $number, $contact, $origin);
            try {
                $this->repository->save($record, null);
            } catch (PersonRecordConflict $conflict) {
                if ($conflict->kind === PersonRecordConflictKind::MemberNumberTaken) {
                    return PersonCommandResult::of(O::MemberNumberHeldByAnotherRecord);
                }
                $winner = $this->repository->findByRecordingKey($organisation, $key)
                    ?? ($origin === null ? null : $this->repository->findByImportOrigin($organisation, $origin));
                if ($winner === null) {
                    throw $conflict;   // a conflict nobody can explain is not an outcome
                }

                return PersonCommandResult::forRecord(O::AlreadyRecorded, $winner->record);
            }
        } catch (PersonStoreUnavailable) {
            return PersonCommandResult::of(O::StoreUnavailable);
        }

        [$completed, $status] = (new ReferenceCompletion($this->repository, $this->references))->complete($organisation, $record->entry());

        return $status === ReferenceCompletion::ISSUED || $status === ReferenceCompletion::ALREADY_HAD
            ? PersonCommandResult::forRecord(O::Recorded, $completed ?? $record)
            : PersonCommandResult::forRecord(O::RecordedReferencePending, $record);
    }
}
