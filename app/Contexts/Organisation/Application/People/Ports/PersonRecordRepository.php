<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\People\Ports;

use App\Contexts\Organisation\Application\People\PersonRecordConflict;
use App\Contexts\Organisation\Application\People\PersonRecordIntegrityFailure;
use App\Contexts\Organisation\Application\People\PersonStoreUnavailable;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-3 (D-446; plan Rev 2 §5.2): Organisation's person records, in the organisation's own database.
 *
 * The contract (the PostgreSQL store enforces it in the database itself):
 * - one record per entry, per recording key and per import origin;
 * - **a member number belongs to at most one record for all time** (D-413): numbers are never removed, so "ever held by
 *   another record" is the same as "held by another record now" — `findByMemberNumber` answers both;
 * - at most one number per record; one R per record and per organisation;
 * - `save($r, null)` creates; `save($r, $v)` updates from version $v (optimistic).
 *
 * Failures: `PersonRecordConflict` (a rule above, by kind), `PersonStoreUnavailable` (the store cannot answer; nothing
 * written), `PersonRecordIntegrityFailure` (one R on two records: fail closed, never an outcome).
 *
 * There is deliberately **no lookup by name or by contact address** (D-75, D-388, D-392 (10): no matching mechanism).
 */
interface PersonRecordRepository
{
    /** @throws PersonStoreUnavailable */
    public function find(TenantId $organisation, PersonEntry $entry): ?VersionedPersonRecord;

    /** @throws PersonStoreUnavailable */
    public function findByRecordingKey(TenantId $organisation, RecordingKey $key): ?VersionedPersonRecord;

    /** @throws PersonStoreUnavailable */
    public function findByImportOrigin(TenantId $organisation, ImportOrigin $origin): ?VersionedPersonRecord;

    /** The record that holds — and so the one that ever held — this number (D-413). @throws PersonStoreUnavailable */
    public function findByMemberNumber(TenantId $organisation, MemberNumber $number): ?VersionedPersonRecord;

    /** The record that carries this issued reference (for the published contact read). @throws PersonStoreUnavailable */
    public function findByReference(TenantId $organisation, IssuedPersonRef $ref): ?PersonRecord;

    /**
     * PBDIGIT-445 K-4a.1 (D-536 Q-1 (a), Q-B): every R this organisation's records carry, ascending, once each; a record
     * without R is not listed. The keys K-4 asks Membership about (INV-K). A listing, not a lookup: it finds no one by
     * name, contact or number, so it is not a matching mechanism (D-75, D-392 (10)).
     *
     * @return list<IssuedPersonRef>
     * @throws PersonStoreUnavailable
     */
    public function referencesCarried(TenantId $organisation): array;

    /** @throws PersonRecordConflict|PersonStoreUnavailable|PersonRecordIntegrityFailure */
    public function save(PersonRecord $record, ?int $expectedVersion): void;
}
