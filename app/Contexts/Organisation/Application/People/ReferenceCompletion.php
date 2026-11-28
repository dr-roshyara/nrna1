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
    public const CONCURRENT_CHANGE = 'concurrent-change';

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
        // S3I-3: a stale version (a concurrent completion, or a concurrent contact change) is re-read; if R is not yet
        // stored, the save is retried ONCE on the fresh version; if it loses again → concurrent-change (never "store
        // unavailable"). Identity's R for this entry is the same R on every call (idempotent issuance).
        $current = $stored;
        for ($attempt = 1; ; $attempt++) {
            $record = $current->record;
            $record->attachPersonRef($ref);
            try {
                $this->repository->save($record, $current->version);

                return [$record, self::ISSUED];
            } catch (PersonRecordConflict) {
                try {
                    $now = $this->repository->find($organisation, $entry);
                } catch (PersonStoreUnavailable) {
                    return [self::withoutReference($current->record), self::STORE_UNAVAILABLE];
                }
                if ($now === null) {
                    return [null, self::STORE_UNAVAILABLE];
                }
                if ($now->record->personRef() !== null) {
                    return [$now->record, self::ALREADY_HAD];
                }
                if ($attempt >= 2) {
                    return [$now->record, self::CONCURRENT_CHANGE];
                }
                $current = $now;
            } catch (PersonStoreUnavailable) {
                return [self::withoutReference($record), self::STORE_UNAVAILABLE];
            }
        }
    }

    private static function withoutReference(PersonRecord $record): PersonRecord
    {
        return PersonRecord::reconstitute($record->organisation(), $record->entry(), $record->recordingKey(), $record->name(), $record->memberNumber(),
            $record->contactEmail(), $record->contactSource(), $record->importOrigin(), null);
    }
}
