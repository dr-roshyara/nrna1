<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Infrastructure\People;

use App\Contexts\Organisation\Application\People\PersonRecordConflict;
use App\Contexts\Organisation\Application\People\PersonRecordConflictKind;
use App\Contexts\Organisation\Application\People\PersonRecordIntegrityFailure;
use App\Contexts\Organisation\Application\People\PersonStoreUnavailable;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord;
use App\Contexts\Organisation\Domain\People\ContactEmail;
use App\Contexts\Organisation\Domain\People\ContactSource;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\InvalidPersonValue;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonName;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\Connection;
use Illuminate\Database\QueryException;

/**
 * S-3 (PBDIGIT-427; D-413, D-446; plan Rev 2 §5.2, §5.5): Organisation's person records in ITS OWN database
 * (`org_person_records`, `org_member_numbers`), on the connection it is given. The database enforces the invariants
 * (see the migration); this adapter maps its refusals to the port's kinds (S3P-6, P2's SQLSTATE 23505 precedent):
 * - unique violation on the member number → MemberNumberTaken; on the entry, recording key or origin → AlreadyRecorded;
 *   on one-number-per-record → StaleVersion (a concurrent assignment); on the issued reference → integrity failure
 *   (fail closed);
 * - any other database failure, or a stored row the domain's rules reject → PersonStoreUnavailable (never repaired).
 * Writes run in one transaction (P2 evidence 05: outside one, Laravel may silently reconnect and retry).
 * No lookup by name or contact exists (D-75, D-392 (10)).
 */
final class PostgresPersonRecordRepository implements PersonRecordRepository
{
    private const SELECT = 'SELECT p.*, n.member_number FROM org_person_records p
        LEFT JOIN org_member_numbers n ON n.organisation_id = p.organisation_id AND n.entry = p.entry WHERE p.organisation_id = ?';

    public function __construct(private readonly Connection $db)
    {
    }

    public function find(TenantId $organisation, PersonEntry $entry): ?VersionedPersonRecord
    {
        return $this->one($organisation, ' AND p.entry = ?', [$entry->value()]);
    }

    public function findByRecordingKey(TenantId $organisation, RecordingKey $key): ?VersionedPersonRecord
    {
        return $this->one($organisation, ' AND p.recording_key = ?', [$key->value()]);
    }

    public function findByImportOrigin(TenantId $organisation, ImportOrigin $origin): ?VersionedPersonRecord
    {
        return $this->one($organisation, ' AND p.import_package = ? AND p.import_row = ?', [$origin->package, $origin->row]);
    }

    public function findByMemberNumber(TenantId $organisation, MemberNumber $number): ?VersionedPersonRecord
    {
        return $this->one($organisation, ' AND n.member_number = ?', [$number->value()]);
    }

    public function findByReference(TenantId $organisation, IssuedPersonRef $ref): ?PersonRecord
    {
        return $this->one($organisation, ' AND p.person_ref = ?', [$ref->value()])?->record;
    }

    /** PBDIGIT-445 K-4a.1: every R carried, ascending (unique per organisation by `org_person_records_ref_unique`). */
    public function referencesCarried(TenantId $organisation): array
    {
        try {
            $rows = $this->db->select(
                'SELECT person_ref FROM org_person_records WHERE organisation_id = ? AND person_ref IS NOT NULL ORDER BY person_ref COLLATE "C"',
                [$organisation->value()],
            );
        } catch (QueryException|\PDOException $e) {
            throw new PersonStoreUnavailable('The person store cannot be read.', 0, $e);
        }
        try {
            return array_map(static fn (object $row): IssuedPersonRef => IssuedPersonRef::fromString($row->person_ref), $rows);
        } catch (InvalidPersonValue $e) {
            throw new PersonStoreUnavailable('A stored person reference does not read (fail closed; never repaired).', 0, $e);
        }
    }

    public function save(PersonRecord $record, ?int $expectedVersion): void
    {
        $org = $record->organisation()->value();
        $entry = $record->entry()->value();
        $contact = $record->contactEmail()?->value();
        $number = $record->memberNumber()?->value();
        try {
            $this->db->transaction(function () use ($record, $expectedVersion, $org, $entry, $contact, $number): void {
                if ($expectedVersion === null) {
                    $this->db->insert(
                        'INSERT INTO org_person_records (organisation_id, entry, recording_key, name, contact_email, contact_set_by, contact_set_at,
                            import_package, import_row, person_ref, version)
                         VALUES (?, ?, ?, ?, ?, ?, CASE WHEN ?::text IS NULL THEN NULL ELSE clock_timestamp() END, ?, ?, ?, 1)',
                        [$org, $entry, $record->recordingKey()->value(), $record->name()?->value(), $contact, $record->contactSource()?->value, $contact,
                            $record->importOrigin()?->package, $record->importOrigin()?->row, $record->personRef()?->value()],
                    );
                    if ($number !== null) {
                        $this->db->insert('INSERT INTO org_member_numbers (organisation_id, member_number, entry) VALUES (?, ?, ?)', [$org, $number, $entry]);
                    }

                    return;
                }
                $updated = $this->db->update(
                    'UPDATE org_person_records
                        SET contact_email = ?, contact_set_by = ?,
                            contact_set_at = CASE WHEN contact_email IS DISTINCT FROM ?::text THEN clock_timestamp() ELSE contact_set_at END,
                            person_ref = ?, version = version + 1
                      WHERE organisation_id = ? AND entry = ? AND version = ?',
                    [$contact, $record->contactSource()?->value, $contact, $record->personRef()?->value(), $org, $entry, $expectedVersion],
                );
                if ($updated !== 1) {
                    throw new PersonRecordConflict(PersonRecordConflictKind::StaleVersion);
                }
                $stored = $this->db->selectOne('SELECT member_number FROM org_member_numbers WHERE organisation_id = ? AND entry = ?', [$org, $entry]);
                if ($number !== null && $stored === null) {
                    $this->db->insert('INSERT INTO org_member_numbers (organisation_id, member_number, entry) VALUES (?, ?, ?)', [$org, $number, $entry]);
                } elseif ($stored !== null && $stored->member_number !== $number) {
                    throw new PersonRecordConflict(PersonRecordConflictKind::StaleVersion);   // a stored number never changes
                }
            });
        } catch (QueryException $e) {
            if ((string) ($e->errorInfo[0] ?? $e->getCode()) === '23505') {
                // S3I-1: the constraint is read from the SERVER's first message line and matched exactly — never by
                // searching the whole message, which also carries the bound values (payload text) and the DETAIL line
                $kind = match (self::violatedConstraint($e)) {
                    'org_member_numbers_number_pk' => PersonRecordConflictKind::MemberNumberTaken,
                    'org_member_numbers_one_per_record' => PersonRecordConflictKind::StaleVersion,
                    'org_person_records_pk', 'org_person_records_key_unique', 'org_person_records_origin_unique' => PersonRecordConflictKind::AlreadyRecorded,
                    'org_person_records_ref_unique' => throw new PersonRecordIntegrityFailure('Two person records would carry the same issued reference.', 0, $e),
                    default => throw new PersonRecordIntegrityFailure('A unique rule this store does not know refused the write (fail closed).', 0, $e),
                };
                throw new PersonRecordConflict($kind, $e);
            }
            throw new PersonStoreUnavailable('The person store cannot be written.', 0, $e);
        } catch (\PDOException $e) {
            throw new PersonStoreUnavailable('The person store cannot be written.', 0, $e);
        }
    }

    /** The constraint named in the server's own first line ('ERROR:  duplicate key value violates unique constraint "…"'), or null. */
    private static function violatedConstraint(QueryException $e): ?string
    {
        $first = strtok((string) ($e->errorInfo[2] ?? ''), "\n");

        return is_string($first) && preg_match('/^ERROR:\s+duplicate key value violates unique constraint "([a-z0-9_]+)"$/', $first, $m) === 1 ? $m[1] : null;
    }

    /** @param list<string> $bindings */
    private function one(TenantId $organisation, string $where, array $bindings): ?VersionedPersonRecord
    {
        try {
            $row = $this->db->selectOne(self::SELECT . $where, [$organisation->value(), ...$bindings]);
        } catch (QueryException|\PDOException $e) {
            throw new PersonStoreUnavailable('The person store cannot be read.', 0, $e);
        }
        if ($row === null) {
            return null;
        }
        try {
            return new VersionedPersonRecord(PersonRecord::reconstitute(
                $organisation,
                PersonEntry::fromString($row->entry),
                RecordingKey::fromString($row->recording_key),
                $row->name === null ? null : PersonName::fromString($row->name),
                $row->member_number === null ? null : MemberNumber::fromString($row->member_number),
                $row->contact_email === null ? null : ContactEmail::fromString($row->contact_email),
                $row->contact_set_by === null ? null : ContactSource::from($row->contact_set_by),
                $row->import_package === null ? null : ImportOrigin::of($row->import_package, (string) $row->import_row),
                $row->person_ref === null ? null : IssuedPersonRef::fromString($row->person_ref),
            ), (int) $row->version);
        } catch (InvalidPersonValue|\ValueError $e) {
            throw new PersonStoreUnavailable('A stored person record does not read (fail closed; never repaired).', 0, $e);
        }
    }
}
