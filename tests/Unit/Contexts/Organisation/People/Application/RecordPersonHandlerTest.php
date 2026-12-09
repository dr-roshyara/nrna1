<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\People\Application;

use App\Contexts\Organisation\Application\People\PersonCommandOutcome as O;
use App\Contexts\Organisation\Application\People\PersonRecordIntegrityFailure;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\FakePersonReferences;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\InMemoryPersonRecordRepository;

/**
 * S-3 RecordPerson (D-446; plan Rev 2 §5.3): idempotent on the caller's key (S3P-5) and on the import origin; a number
 * held by another record — now or ever — is refused (D-413); the record is committed FIRST and R requested after, outside
 * the store's transaction (D-389); Identity unavailable leaves the record waiting, with no invented R.
 */
final class RecordPersonHandlerTest extends PeopleTestCase
{
    public function test_a_person_is_recorded_and_then_given_identitys_reference(): void
    {
        $seenAtCall = null;
        $this->references->onCall = function ($org, PersonEntry $e) use (&$seenAtCall): void {
            $seenAtCall = $this->repository->find($org, $e);   // R is requested only after the record is committed
        };

        $r = $this->recordPerson();

        self::assertSame(O::Recorded, $r->outcome);
        self::assertSame('person:0001', $r->entry);
        self::assertSame(FakePersonReferences::for(self::t(), PersonEntry::fromString('person:0001')), $r->personRef);
        self::assertNotNull($seenAtCall, 'the record existed when Identity was asked');
        self::assertNull($seenAtCall->record->personRef(), 'and had no R yet');
        $stored = $this->repository->find(self::t(), PersonEntry::fromString('person:0001'))->record;
        self::assertSame(['007', 'ada@example.test', 'Ada Example', $r->personRef],
            [$stored->memberNumber()?->value(), $stored->contactEmail()?->value(), $stored->name()?->value(), $stored->personRef()?->value()]);
    }

    public function test_the_same_recording_key_returns_the_same_record_and_creates_no_second_s3p5(): void
    {
        $first = $this->recordPerson(package: null, row: null);
        $again = $this->recordPerson(package: null, row: null);

        self::assertSame([O::Recorded, O::AlreadyRecorded], [$first->outcome, $again->outcome]);
        self::assertSame($first->entry, $again->entry);
        self::assertSame($first->personRef, $again->personRef);
        self::assertSame(1, $this->repository->count());
    }

    public function test_the_same_import_origin_under_another_key_returns_the_existing_record(): void
    {
        $first = $this->recordPerson('key-1');
        $again = $this->recordPerson('key-2', number: null);

        self::assertSame(O::AlreadyRecorded, $again->outcome);
        self::assertSame($first->entry, $again->entry);
        self::assertSame(1, $this->repository->count());
    }

    /**
     * @return iterable<string, array{0: string, 1: ?string}> D-528: the two ways a replay finds the existing record; D-529
     * R8-2: and a first record WITHOUT a contact, so "write it only if none is stored" is caught too
     */
    public static function replays(): iterable
    {
        yield 'the same recording key' => ['key-1', 'ada@example.test'];
        yield 'the same import origin under another key' => ['key-2', 'ada@example.test'];
        yield 'the same recording key, no contact stored' => ['key-1', null];
        yield 'the same import origin under another key, no contact stored' => ['key-2', null];
    }

    /**
     * D-528 (S-5 slice 8.3, fault F83-P1; parent plan §6.5 "contacts only at creation", Q-S3-7a): a replay that carries
     * ANOTHER contact answers `already-recorded` and changes nothing: the stored contact, its source and the record's
     * version stay as they were. Changing a contact is `SetContactEmail`'s job, never `RecordPerson`'s.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('replays')]
    public function test_a_replay_with_another_contact_leaves_the_stored_contact_unchanged(string $key, ?string $firstContact): void
    {
        $first = $this->recordPerson('key-1', contact: $firstContact);
        $entry = PersonEntry::fromString((string) $first->entry);
        $before = $this->repository->find(self::t(), $entry)?->version;

        $again = $this->recordPerson($key, number: $key === 'key-1' ? '007' : null, contact: 'someone-else@example.test');

        self::assertSame([O::AlreadyRecorded, $first->entry], [$again->outcome, $again->entry]);
        $stored = $this->repository->find(self::t(), $entry);
        self::assertSame([$firstContact, $firstContact === null ? null : 'record-person', $before],
            [$stored?->record->contactEmail()?->value(), $stored?->record->contactSource()?->value, $stored?->version]);
    }

    /** D-413: a member number belongs to at most one record, for all time. */
    public function test_a_number_held_by_another_record_is_refused_and_nothing_is_written_d413(): void
    {
        $this->recordPerson('key-1', number: '007', row: 'row-1');

        $r = $this->recordPerson('key-2', number: '007', row: 'row-2');

        self::assertSame(O::MemberNumberHeldByAnotherRecord, $r->outcome);
        self::assertNull($r->entry);
        self::assertSame(1, $this->repository->count());
        self::assertSame(['person:0001'], $this->references->calls, 'no reference requested for a refused row');
    }

    /** S3P-6: two writers race for one number — the loser gets the decided outcome, never an error. */
    public function test_a_number_taken_by_a_concurrent_writer_is_refused_s3p6(): void
    {
        $this->repository->beforeSave = static function (InMemoryPersonRecordRepository $repo): void {
            $repo->save(PersonRecord::record(self::t(), PersonEntry::fromString('person:rival'), RecordingKey::fromString('rival'), null,
                MemberNumber::fromString('007'), null, ImportOrigin::of('pkg-002', 'row-9')), null);
        };

        $r = $this->recordPerson('key-1', number: '007');

        self::assertSame(O::MemberNumberHeldByAnotherRecord, $r->outcome);
        self::assertSame(1, $this->repository->count(), 'only the rival');
    }

    /** S3P-6: a concurrent writer with the same key wins; the loser re-reads and returns that record. */
    public function test_the_same_key_taken_by_a_concurrent_writer_returns_that_record_s3p6(): void
    {
        $this->repository->beforeSave = static function (InMemoryPersonRecordRepository $repo): void {
            $repo->save(PersonRecord::record(self::t(), PersonEntry::fromString('person:winner'), RecordingKey::fromString('key-1'), null, null, null, null), null);
        };

        $r = $this->recordPerson('key-1', number: null, package: null, row: null);

        self::assertSame(O::AlreadyRecorded, $r->outcome);
        self::assertSame('person:winner', $r->entry);
    }

    public function test_identity_unavailable_leaves_the_record_committed_and_waiting_with_no_invented_reference(): void
    {
        $this->references->unavailable = true;

        $r = $this->recordPerson();

        self::assertSame(O::RecordedReferencePending, $r->outcome);
        self::assertSame('person:0001', $r->entry);
        self::assertNull($r->personRef);
        self::assertNull($this->repository->find(self::t(), PersonEntry::fromString('person:0001'))->record->personRef());
    }

    public function test_an_unavailable_store_writes_nothing_and_asks_identity_nothing(): void
    {
        $this->repository->unavailable = true;

        $r = $this->recordPerson();

        self::assertSame(O::StoreUnavailable, $r->outcome);
        self::assertSame([], $this->references->calls);
    }

    public function test_invalid_input_writes_nothing(): void
    {
        foreach ([
            'number' => fn () => $this->recordPerson('k1', number: '0 07'),
            'contact' => fn () => $this->recordPerson('k2', contact: 'not-an-address'),
            'half an origin' => fn () => $this->recordPerson('k3', package: 'pkg-001', row: null),
            'blank name' => fn () => $this->recordPerson('k4', name: '  '),
            'key' => fn () => $this->recordPerson('a key'),
        ] as $what => $call) {
            self::assertSame(O::InvalidInput, $call()->outcome, $what);
        }
        self::assertSame(0, $this->repository->count());
        self::assertSame([], $this->references->calls);
    }

    /** Two records carrying one R would mean Identity's issuance is broken: fail closed, never an outcome. */
    public function test_a_reference_already_on_another_record_fails_closed(): void
    {
        $this->references->fixed = str_repeat('c3', 16);
        $this->recordPerson('key-1', row: 'row-1', number: '1');

        $this->expectException(PersonRecordIntegrityFailure::class);
        $this->recordPerson('key-2', row: 'row-2', number: '2');
    }

    public function test_the_entry_is_the_generators_never_derived_from_the_input_s3p13(): void
    {
        $r = $this->recordPerson('key-1', name: 'Ada Example', number: '007');

        self::assertSame('person:0001', $r->entry);
    }
}
