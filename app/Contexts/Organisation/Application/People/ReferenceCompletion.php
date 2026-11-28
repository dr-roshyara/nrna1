<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People;

use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Application\People\Ports\PersonReferences;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-3 (internal; D-446 Q-S3-4, plan Rev 2 §5.3): gives a COMMITTED record the reference R Identity issues for its entry,
 * and stores it. Runs only after the record's own commit, outside any store transaction — Identity's store is central,
 * so no transaction spans both (D-389: no cross-context atomicity). Identity unavailable → the record waits, no R is
 * invented; a later retry is idempotent (Identity's issuance is idempotent on (O, E)). A reference already on another
 * record is an integrity failure and propagates (fail closed).
 */
final readonly class ReferenceCompletion
{
    public const ISSUED = 'issued';
    public const ALREADY_HAD = 'already-had';
    public const IDENTITY_UNAVAILABLE = 'identity-unavailable';
    public const STORE_UNAVAILABLE = 'store-unavailable';

    public function __construct(private PersonRecordRepository $repository, private PersonReferences $references)
    {
    }

    /** @return array{0: ?PersonRecord, 1: string} the record as now stored (null only if it cannot be read) and what happened */
    public function complete(TenantId $organisation, PersonEntry $entry): array
    {
        try {
            $stored = $this->repository->find($organisation, $entry);
        } catch (PersonStoreUnavailable) {
            return [null, self::STORE_UNAVAILABLE];
        }
        if ($stored === null) {
            return [null, self::STORE_UNAVAILABLE];
        }
        if ($stored->record->personRef() !== null) {
            return [$stored->record, self::ALREADY_HAD];
        }
        try {
            $ref = $this->references->referenceFor($organisation, $entry);
        } catch (PersonReferenceUnavailable) {
            return [$stored->record, self::IDENTITY_UNAVAILABLE];
        }
        $record = $stored->record;
        $record->attachPersonRef($ref);
        try {
            $this->repository->save($record, $stored->version);
        } catch (PersonRecordConflict) {
            // a concurrent completion stored R first (Identity's R for this entry is the same R): read what is stored
            try {
                $now = $this->repository->find($organisation, $entry);
            } catch (PersonStoreUnavailable) {
                return [$stored->record, self::STORE_UNAVAILABLE];
            }

            return $now !== null && $now->record->personRef() !== null ? [$now->record, self::ALREADY_HAD] : [$now?->record, self::STORE_UNAVAILABLE];
        } catch (PersonStoreUnavailable) {
            return [PersonRecord::reconstitute($record->organisation(), $record->entry(), $record->recordingKey(), $record->name(), $record->memberNumber(),
                $record->contactEmail(), $record->contactSource(), $record->importOrigin(), null), self::STORE_UNAVAILABLE];
        }

        return [$record, self::ISSUED];
    }
}
