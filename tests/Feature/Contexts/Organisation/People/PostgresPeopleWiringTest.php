<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\People;

use App\Contexts\Identity\Domain\LocalEntryRef;
use App\Contexts\Identity\Application\IssueReference;
use App\Contexts\Identity\Infrastructure\PostgresIssuedReferences;
use App\Contexts\Organisation\Application\People\AdoptFoundingRegistrarEntry;
use App\Contexts\Organisation\Application\People\AdoptFoundingRegistrarEntryHandler;
use App\Contexts\Organisation\Application\People\PersonCommandOutcome as O;
use App\Contexts\Organisation\Application\People\Ports\PersonEntryGenerator;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord;
use App\Contexts\Organisation\Application\People\RecordPerson;
use App\Contexts\Organisation\Application\People\RecordPersonHandler;
use App\Contexts\Organisation\Application\Published\ContactStatus;
use App\Contexts\Organisation\Application\Published\PersonContactQuery;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use App\Contexts\Organisation\Infrastructure\People\PostgresPersonRecordRepository;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;

/**
 * S-3 through the PRODUCTION wiring (OrganisationServiceProvider; the routed organisation's own database; Identity's
 * real IssueReference on the central database): record → R; adoption → the SAME R Identity already issued (D-433 Q-5);
 * a real race on one number; routing isolation; the published contact read. Synthetic data only.
 */
final class PostgresPeopleWiringTest extends PeoplePostgresTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->route(self::A);
    }

    private function record(string $key, ?string $number, string $row, string $organisation = self::A): \App\Contexts\Organisation\Application\People\PersonCommandResult
    {
        $this->app->forgetScopedInstances();

        return $this->app->make(RecordPersonHandler::class)->handle(new RecordPerson(self::org($organisation), $key, 'Synthetic Person', $number,
            'person@example.test', 'pkg-001', $row));
    }

    public function test_a_person_is_recorded_in_the_routed_database_with_identitys_real_reference(): void
    {
        $r = $this->record('key-1', '007', 'row-1');

        self::assertSame(O::Recorded, $r->outcome);
        self::assertMatchesRegularExpression('/^person:[0-9a-f-]{36}$/', $r->entry, 'an opaque entry (S3P-13)');
        $again = (new IssueReference(new PostgresIssuedReferences(DB::connection())))->issue(self::org(self::A), LocalEntryRef::fromString($r->entry))->value();
        self::assertSame($again, $r->personRef, 'the stored R is the one Identity issues for (O, E), idempotently');
        self::assertSame(1, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_person_records')->n);
        self::assertSame(0, (int) $this->db(self::B)->selectOne('SELECT count(*) AS n FROM org_person_records')->n, "nothing in B's database");
    }

    /** S3P-13: E — kept by Identity in its CENTRAL table — never carries the number, the name or the origin. */
    public function test_the_entry_identity_keeps_centrally_carries_no_personal_data_s3p13(): void
    {
        $r = $this->record('key-1', 'M-4711', 'row-77');

        foreach (['M-4711', 'Synthetic', 'pkg-001', 'row-77', 'person@example.test'] as $personal) {
            self::assertStringNotContainsString($personal, $r->entry);
        }
        self::assertInstanceOf(PersonEntryGenerator::class, $this->app->make(PersonEntryGenerator::class));
    }

    /** D-433 Q-5, D-446 Q-S3-6: adopt, not a second — the R the founding step already obtained is the R stored. */
    public function test_adoption_stores_the_same_reference_the_founding_step_already_obtained_q_s3_6(): void
    {
        $founding = (new IssueReference(new PostgresIssuedReferences(DB::connection())))->issue(self::org(self::A), LocalEntryRef::fromString('founding:registrar'))->value();

        $a = $this->app->make(AdoptFoundingRegistrarEntryHandler::class)->handle(new AdoptFoundingRegistrarEntry(self::org(self::A)));
        $again = $this->app->make(AdoptFoundingRegistrarEntryHandler::class)->handle(new AdoptFoundingRegistrarEntry(self::org(self::A)));

        self::assertSame([O::Adopted, $founding], [$a->outcome, $a->personRef]);
        self::assertSame([O::AlreadyAdopted, $founding], [$again->outcome, $again->personRef]);
    }

    /** S3P-6, D-413: a rival commits the same number between the handler's check and its insert — the database decides. */
    public function test_a_real_race_on_one_number_ends_in_the_decided_outcome_s3p6(): void
    {
        $real = new PostgresPersonRecordRepository($this->db(self::A));
        $rival = function (): void {
            $this->db(self::A)->transaction(fn () => (new PostgresPersonRecordRepository($this->db(self::A)))->save(PersonRecord::record(self::org(self::A),
                PersonEntry::fromString('person:rival'), RecordingKey::fromString('rival'), null, MemberNumber::fromString('007'), null, ImportOrigin::of('pkg-002', 'row-9')), null));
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
                return $this->inner->findByRecordingKey($o, $k);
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
                    ($this->rival)();   // committed by another statement, after the check, before this insert
                }
                $this->inner->save($record, $expectedVersion);
            }
        };

        $r = (new RecordPersonHandler($racing, self::identity(), $this->app->make(PersonEntryGenerator::class)))
            ->handle(new RecordPerson(self::org(self::A), 'key-1', null, '007', null, 'pkg-001', 'row-1'));

        self::assertSame(O::MemberNumberHeldByAnotherRecord, $r->outcome);
        self::assertSame(['person:rival'], array_map(static fn ($x) => $x->entry, $this->db(self::A)->select('SELECT entry FROM org_person_records')));
    }

    public function test_the_routed_store_answers_only_for_the_routed_organisation(): void
    {
        $this->route(self::B);

        $this->expectException(NotTheRoutedOrganisation::class);
        $this->app->make(RecordPersonHandler::class)->handle(new RecordPerson(self::org(self::A), 'key-1', null, null, null, null, null));
    }

    public function test_the_published_contact_read_through_the_container(): void
    {
        $r = $this->record('key-1', '007', 'row-1');
        $this->app->forgetScopedInstances();
        $query = $this->app->make(PersonContactQuery::class);

        $a = $query->contactFor(self::org(self::A), $r->personRef);

        self::assertSame([ContactStatus::Contact, 'person@example.test'], [$a->status, $a->address]);
        self::assertSame(ContactStatus::UnknownPerson, $query->contactFor(self::org(self::A), str_repeat('0', 32))->status);
    }

    /**
     * PBDIGIT-445 K-4a.1 (plan Rev 2.2 §5 step 3; D-536 Q-1 (a), Q-B): `referencesCarried` lists every R the routed
     * organisation's person records carry, in ascending order, once each; a record without R is not listed. It is a
     * listing, not a lookup: it takes no name, contact or number. (A malformed stored R cannot exist: the schema's
     * `org_person_records_person_ref_shape` CHECK; a value that still did not read would be PersonStoreUnavailable.)
     */
    public function test_k4a1_references_carried_lists_every_r_of_the_routed_organisation_ascending(): void
    {
        $first = $this->record('key-1', '007', 'row-1')->personRef;
        $second = $this->record('key-2', '008', 'row-2')->personRef;
        $this->db(self::A)->insert("INSERT INTO org_person_records (organisation_id, entry, recording_key, version) VALUES (?, 'person:no-ref', 'key-no-ref', 1)", [self::A]);
        $this->app->forgetScopedInstances();

        $refs = array_map(static fn (IssuedPersonRef $r): string => $r->value(), $this->app->make(PersonRecordRepository::class)->referencesCarried(self::org(self::A)));

        $expected = [$first, $second];
        sort($expected);
        self::assertSame($expected, $refs, 'every R, ascending, once each; the record without R is not listed');
        self::assertSame(3, (int) $this->db(self::A)->selectOne('SELECT count(*) AS n FROM org_person_records')->n, 'three records, two carrying R');
    }

    public function test_k4a1_references_carried_of_an_organisation_without_records_is_empty(): void
    {
        $this->app->forgetScopedInstances();

        self::assertSame([], $this->app->make(PersonRecordRepository::class)->referencesCarried(self::org(self::A)));
    }

    public function test_k4a1_references_carried_answers_only_for_the_routed_organisation(): void
    {
        $this->record('key-1', '007', 'row-1');
        $this->route(self::B);
        $this->app->forgetScopedInstances();

        self::assertSame([], $this->app->make(PersonRecordRepository::class)->referencesCarried(self::org(self::B)), "B's own database holds no record");
        $this->expectException(NotTheRoutedOrganisation::class);
        $this->app->make(PersonRecordRepository::class)->referencesCarried(self::org(self::A));
    }

    /** PBDIGIT-445 K-4a.1: Organisation's coverage port is bound to its ONE adapter (a binding only; no production caller yet). */
    public function test_k4a1_the_membership_coverage_port_is_bound_to_its_single_adapter(): void
    {
        self::assertInstanceOf(\App\Contexts\Organisation\Infrastructure\Audience\MembershipCoverageAdapter::class,
            $this->app->make(\App\Contexts\Organisation\Application\Audience\Ports\MembershipCoveragePort::class));
    }
}
