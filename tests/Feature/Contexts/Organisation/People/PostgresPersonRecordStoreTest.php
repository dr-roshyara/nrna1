<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\People;

use App\Contexts\Organisation\Application\People\PersonRecordConflict;
use App\Contexts\Organisation\Application\People\PersonRecordConflictKind;
use App\Contexts\Organisation\Application\People\PersonRecordIntegrityFailure;
use App\Contexts\Organisation\Application\People\PersonStoreUnavailable;
use App\Contexts\Organisation\Domain\People\ContactEmail;
use App\Contexts\Organisation\Domain\People\ContactSource;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use App\Contexts\Organisation\Infrastructure\People\PostgresPersonRecordRepository;

/**
 * S-3 store (plan Rev 2 §5.5; D-413; S3P-4, S3P-6, S3P-7): the repository's round trip and its mapping of database
 * refusals, on organisation A's real database.
 */
final class PostgresPersonRecordStoreTest extends PeoplePostgresTestCase
{
    private function store(string $organisation = self::A): PostgresPersonRecordRepository
    {
        return new PostgresPersonRecordRepository($this->db($organisation));
    }

    public function test_a_record_round_trips_exactly_and_is_found_by_entry_key_origin_number_and_reference(): void
    {
        $p = self::person(self::A, 'person:1', 'key-1', '007', 'p1@example.test', 'pkg-001', 'row-1');
        $this->store()->save($p, null);
        $v = $this->store()->find(self::org(self::A), PersonEntry::fromString('person:1'));
        self::assertSame(1, $v->version);
        $v->record->attachPersonRef(IssuedPersonRef::fromString(str_repeat('a1', 16)));
        $this->store()->save($v->record, 1);

        $r = $this->store()->find(self::org(self::A), PersonEntry::fromString('person:1'));
        self::assertSame(2, $r->version);
        self::assertSame(['person:1', 'key-1', 'Synthetic Person', '007', 'p1@example.test', 'pkg-001', 'row-1', str_repeat('a1', 16)],
            [$r->record->entry()->value(), $r->record->recordingKey()->value(), $r->record->name()?->value(), $r->record->memberNumber()?->value(),
                $r->record->contactEmail()?->value(), $r->record->importOrigin()?->package, $r->record->importOrigin()?->row, $r->record->personRef()?->value()]);
        self::assertSame(ContactSource::RecordPerson, $r->record->contactSource());
        $o = self::org(self::A);
        self::assertSame('person:1', $this->store()->findByRecordingKey($o, RecordingKey::fromString('key-1'))?->record->entry()->value());
        self::assertSame('person:1', $this->store()->findByImportOrigin($o, ImportOrigin::of('pkg-001', 'row-1'))?->record->entry()->value());
        self::assertSame('person:1', $this->store()->findByMemberNumber($o, MemberNumber::fromString('007'))?->record->entry()->value());
        self::assertNull($this->store()->findByMemberNumber($o, MemberNumber::fromString('7')), 'exact equality: 007 is not 7');
        self::assertSame('person:1', $this->store()->findByReference($o, IssuedPersonRef::fromString(str_repeat('a1', 16)))?->entry()->value());
    }

    public function test_a_contact_change_replaces_the_address_and_marks_when_and_by_which_command_q_s3_7a(): void
    {
        $this->store()->save(self::person(self::A, 'person:1', 'key-1', contact: 'old@example.test'), null);
        $v = $this->store()->find(self::org(self::A), PersonEntry::fromString('person:1'));
        $v->record->setContactEmail(ContactEmail::fromString('new@example.test'));
        $this->store()->save($v->record, $v->version);

        $row = $this->db(self::A)->selectOne("SELECT contact_email, contact_set_by, contact_set_at FROM org_person_records WHERE entry = 'person:1'");
        self::assertSame(['new@example.test', 'set-contact-email'], [$row->contact_email, $row->contact_set_by]);
        self::assertNotNull($row->contact_set_at);
        $all = json_encode($this->db(self::A)->select('SELECT * FROM org_person_records'));
        self::assertStringNotContainsString('old@example.test', (string) $all, 'the old address is not kept');
    }

    public function test_a_number_assigned_later_is_stored_once(): void
    {
        $this->store()->save(self::person(self::A, 'person:1', 'key-1'), null);
        $v = $this->store()->find(self::org(self::A), PersonEntry::fromString('person:1'));
        $v->record->assignMemberNumber(MemberNumber::fromString('42'));
        $this->store()->save($v->record, $v->version);

        self::assertSame('42', $this->store()->find(self::org(self::A), PersonEntry::fromString('person:1'))->record->memberNumber()?->value());
    }

    /** S3P-6: every database refusal is mapped to its kind; nothing leaks as a raw query error. */
    public function test_database_refusals_are_mapped_to_their_kinds_s3p6(): void
    {
        $this->store()->save(self::person(self::A, 'person:1', 'key-1', '007', package: 'pkg-001', row: 'row-1'), null);
        foreach ([
            'the number' => [self::person(self::A, 'person:2', 'key-2', '007'), PersonRecordConflictKind::MemberNumberTaken],
            'the key' => [self::person(self::A, 'person:3', 'key-1'), PersonRecordConflictKind::AlreadyRecorded],
            'the origin' => [self::person(self::A, 'person:4', 'key-4', package: 'pkg-001', row: 'row-1'), PersonRecordConflictKind::AlreadyRecorded],
            'the entry' => [self::person(self::A, 'person:1', 'key-5'), PersonRecordConflictKind::AlreadyRecorded],
        ] as $what => [$record, $kind]) {
            try {
                $this->store()->save($record, null);
                self::fail("{$what}: accepted");
            } catch (PersonRecordConflict $e) {
                self::assertSame($kind, $e->kind, $what);
            }
        }
        $v = $this->store()->find(self::org(self::A), PersonEntry::fromString('person:1'));
        try {
            $this->store()->save($v->record, $v->version + 7);
            self::fail('a stale version was accepted');
        } catch (PersonRecordConflict $e) {
            self::assertSame(PersonRecordConflictKind::StaleVersion, $e->kind);
        }
        self::assertSame(1, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_person_records')->n, 'nothing written');
    }

    public function test_a_reference_already_on_another_record_is_an_integrity_failure(): void
    {
        foreach (['person:1' => 'key-1', 'person:2' => 'key-2'] as $entry => $key) {
            $this->store()->save(self::person(self::A, $entry, $key), null);
        }
        $first = $this->store()->find(self::org(self::A), PersonEntry::fromString('person:1'));
        $first->record->attachPersonRef(IssuedPersonRef::fromString(str_repeat('c3', 16)));
        $this->store()->save($first->record, $first->version);
        $second = $this->store()->find(self::org(self::A), PersonEntry::fromString('person:2'));
        $second->record->attachPersonRef(IssuedPersonRef::fromString(str_repeat('c3', 16)));

        $this->expectException(PersonRecordIntegrityFailure::class);
        $this->store()->save($second->record, $second->version);
    }

    public function test_an_unreachable_store_is_unavailable_for_every_method(): void
    {
        $store = new PostgresPersonRecordRepository($this->unreachable('s3-unreachable'));
        $o = self::org(self::A);
        foreach ([
            fn () => $store->find($o, PersonEntry::fromString('person:1')),
            fn () => $store->findByRecordingKey($o, RecordingKey::fromString('k')),
            fn () => $store->findByImportOrigin($o, ImportOrigin::of('p', 'r')),
            fn () => $store->findByMemberNumber($o, MemberNumber::fromString('1')),
            fn () => $store->findByReference($o, IssuedPersonRef::fromString(str_repeat('a', 32))),
            fn () => $store->save(self::person(self::A, 'person:1', 'key-1'), null),
        ] as $i => $call) {
            try {
                $call();
                self::fail("call {$i}: expected PersonStoreUnavailable");
            } catch (PersonStoreUnavailable) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_the_registrar_record_is_stored_without_name_number_or_contact(): void
    {
        $this->store()->save(PersonRecord::adoptFoundingRegistrar(self::org(self::A)), null);

        $r = $this->store()->find(self::org(self::A), PersonEntry::foundingRegistrar())->record;
        self::assertSame([null, null, null, null], [$r->name(), $r->memberNumber(), $r->contactEmail(), $r->importOrigin()]);
    }
}
