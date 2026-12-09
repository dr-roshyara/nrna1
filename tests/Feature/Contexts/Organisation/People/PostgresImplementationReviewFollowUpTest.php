<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\People;

use App\Contexts\Organisation\Application\People\PersonCommandOutcome as O;
use App\Contexts\Organisation\Application\People\PersonRecordConflict;
use App\Contexts\Organisation\Application\People\PersonRecordConflictKind;
use App\Contexts\Organisation\Application\People\Ports\PersonEntryGenerator;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord;
use App\Contexts\Organisation\Application\People\RecordPerson;
use App\Contexts\Organisation\Application\People\RecordPersonHandler;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use App\Contexts\Organisation\Infrastructure\People\PostgresPersonRecordRepository;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-3 implementation-review follow-up on PostgreSQL (D-447): S3I-1 (a refusal is mapped from the SERVER's constraint
 * name, never from payload text), S3I-6 (2) (a staged key race through the handler), S3I-6 (3) (an R-only save never
 * moves the contact marker).
 */
final class PostgresImplementationReviewFollowUpTest extends PeoplePostgresTestCase
{
    private function store(): PostgresPersonRecordRepository
    {
        return new PostgresPersonRecordRepository($this->db(self::A));
    }

    /** S3I-1: payload text that names a constraint cannot steer the mapping. */
    public function test_a_refusal_is_mapped_from_the_servers_constraint_never_from_payload_text_s3i1(): void
    {
        $this->store()->save(self::person(self::A, 'person:1', 'key-1'), null);
        foreach (['x org_person_records_ref_unique', 'x org_member_numbers_number_pk', 'x org_member_numbers_one_per_record'] as $i => $bait) {
            try {
                $this->store()->save(self::person(self::A, "person:bait{$i}", 'key-1', name: $bait), null);
                self::fail("{$bait}: a duplicate key was accepted");
            } catch (PersonRecordConflict $e) {
                self::assertSame(PersonRecordConflictKind::AlreadyRecorded, $e->kind, "{$bait} steered the mapping");
            }
        }
    }

    /** S3I-6 (2): a rival commits the same recording key between the handler's check and its insert → already-recorded. */
    public function test_a_staged_key_race_through_the_handler_returns_the_winner_s3i6(): void
    {
        $real = $this->store();
        $rival = function (): void {
            $this->store()->save(PersonRecord::record(self::org(self::A), PersonEntry::fromString('person:winner'), RecordingKey::fromString('key-1'), null, null, null, null), null);
        };
        $racing = new class ($real, $rival) implements PersonRecordRepository {
            private bool $fired = false;

            public function __construct(private readonly PersonRecordRepository $inner, private readonly \Closure $rival)
            {
            }

            public function find(TenantId $o, PersonEntry $e): ?VersionedPersonRecord
            {
                return $this->inner->find($o, $e);
            }

            public function findByRecordingKey(TenantId $o, RecordingKey $k): ?VersionedPersonRecord
            {
                return $this->fired ? $this->inner->findByRecordingKey($o, $k) : null;   // the stale pre-check
            }

            public function findByImportOrigin(TenantId $o, ImportOrigin $i): ?VersionedPersonRecord
            {
                return $this->inner->findByImportOrigin($o, $i);
            }

            public function findByMemberNumber(TenantId $o, MemberNumber $n): ?VersionedPersonRecord
            {
                return $this->inner->findByMemberNumber($o, $n);
            }

            public function findByReference(TenantId $o, IssuedPersonRef $r): ?PersonRecord
            {
                return $this->inner->findByReference($o, $r);
            }

            public function referencesCarried(TenantId $o): array
            {
                return $this->inner->referencesCarried($o);
            }

            public function save(PersonRecord $record, ?int $expectedVersion): void
            {
                if (!$this->fired) {
                    $this->fired = true;
                    ($this->rival)();
                }
                $this->inner->save($record, $expectedVersion);
            }
        };

        $r = (new RecordPersonHandler($racing, self::identity(), $this->app->make(PersonEntryGenerator::class)))
            ->handle(new RecordPerson(self::org(self::A), 'key-1', null, null, null, null, null));

        self::assertSame([O::AlreadyRecorded, 'person:winner'], [$r->outcome, $r->entry]);
    }

    /** S3I-6 (3): attaching R alone never moves contact_set_at (the marker records contact changes only). */
    public function test_an_r_only_save_keeps_the_contact_marker_s3i6(): void
    {
        $this->store()->save(self::person(self::A, 'person:1', 'key-1', contact: 'p@example.test'), null);
        $before = $this->db(self::A)->selectOne("SELECT contact_set_at FROM org_person_records WHERE entry = 'person:1'")->contact_set_at;
        usleep(2000);
        $v = $this->store()->find(self::org(self::A), PersonEntry::fromString('person:1'));
        $v->record->attachPersonRef(IssuedPersonRef::fromString(str_repeat('d4', 16)));
        $this->store()->save($v->record, $v->version);

        self::assertSame($before, $this->db(self::A)->selectOne("SELECT contact_set_at FROM org_person_records WHERE entry = 'person:1'")->contact_set_at);
    }
}
