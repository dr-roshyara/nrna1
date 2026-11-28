<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\People\Application;

use App\Contexts\Organisation\Application\People\PersonCommandOutcome as O;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\FakePersonReferences;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\InMemoryPersonRecordRepository;

/** S-3 IssuePersonReference, SetContactEmail, AssignMemberNumber, AdoptFoundingRegistrarEntry (D-446; plan Rev 2 §5.3). */
final class PersonRecordCommandsTest extends PeopleTestCase
{
    // IssuePersonReference — the resumable retry
    public function test_a_waiting_record_is_given_its_reference_on_retry_and_the_retry_is_idempotent(): void
    {
        $this->references->unavailable = true;
        $entry = $this->recordPerson()->entry;
        $this->references->unavailable = false;

        $issued = $this->issueReference($entry);
        $again = $this->issueReference($entry);

        self::assertSame([O::Issued, O::AlreadyIssued], [$issued->outcome, $again->outcome]);
        self::assertSame(FakePersonReferences::for(self::t(), PersonEntry::fromString($entry)), $issued->personRef);
        self::assertSame($issued->personRef, $again->personRef);
    }

    public function test_issuing_for_an_unknown_record_or_while_identity_is_down(): void
    {
        self::assertSame(O::NoSuchRecord, $this->issueReference('person:none')->outcome);
        $this->references->unavailable = true;
        $entry = $this->recordPerson()->entry;
        self::assertSame(O::IdentityUnavailable, $this->issueReference($entry)->outcome);
        self::assertSame(O::InvalidInput, $this->issueReference('not an entry')->outcome);
    }

    // SetContactEmail — Q-S3-7a, Q-S3-11
    public function test_a_contact_is_set_replaced_or_left_unchanged_q_s3_7a(): void
    {
        $entry = $this->recordPerson(contact: null)->entry;

        self::assertSame(O::Set, $this->setContact($entry, 'one@example.test')->outcome);
        self::assertSame(O::Unchanged, $this->setContact($entry, 'one@example.test')->outcome);
        self::assertSame(O::Set, $this->setContact($entry, 'two@example.test')->outcome);
        self::assertSame('two@example.test', $this->repository->find(self::t(), PersonEntry::fromString($entry))->record->contactEmail()?->value());
    }

    public function test_the_registrars_record_takes_no_contact_q_s3_11(): void
    {
        $this->adopt();

        self::assertSame(O::NotPermittedForThisRecord, $this->setContact('founding:registrar', 'registrar@example.test')->outcome);
        self::assertNull($this->repository->find(self::t(), PersonEntry::foundingRegistrar())->record->contactEmail());
    }

    public function test_set_contact_refusals(): void
    {
        self::assertSame(O::NoSuchRecord, $this->setContact('person:none', 'x@example.test')->outcome);
        $entry = $this->recordPerson()->entry;
        self::assertSame(O::InvalidInput, $this->setContact($entry, 'nope')->outcome);
        $this->repository->beforeSave = static function (InMemoryPersonRecordRepository $repo) use ($entry): void {
            $rival = $repo->find(self::t(), PersonEntry::fromString($entry));
            $rival->record->setContactEmail(\App\Contexts\Organisation\Domain\People\ContactEmail::fromString('rival@example.test'));
            $repo->save($rival->record, $rival->version);
        };
        self::assertSame(O::ConcurrentChange, $this->setContact($entry, 'mine@example.test')->outcome);
        $this->repository->unavailable = true;
        self::assertSame(O::StoreUnavailable, $this->setContact($entry, 'x@example.test')->outcome);
    }

    // AssignMemberNumber — Q-S3-10, D-413
    public function test_a_number_is_assigned_once_to_a_record_without_one_q_s3_10(): void
    {
        $entry = $this->recordPerson(number: null)->entry;

        self::assertSame(O::Assigned, $this->assignNumber($entry, '42')->outcome);
        self::assertSame(O::Unchanged, $this->assignNumber($entry, '42')->outcome);
        self::assertSame(O::RecordAlreadyHasANumber, $this->assignNumber($entry, '43')->outcome);
        self::assertSame('42', $this->repository->find(self::t(), PersonEntry::fromString($entry))->record->memberNumber()?->value());
    }

    public function test_a_number_ever_held_by_another_record_is_refused_d413(): void
    {
        $this->recordPerson('key-1', number: '42', row: 'row-1');
        $entry = $this->recordPerson('key-2', number: null, row: 'row-2')->entry;

        self::assertSame(O::MemberNumberHeldByAnotherRecord, $this->assignNumber($entry, '42')->outcome);
    }

    public function test_a_number_taken_concurrently_is_refused_s3p6(): void
    {
        $entry = $this->recordPerson(number: null)->entry;
        $this->repository->beforeSave = static function (InMemoryPersonRecordRepository $repo): void {
            $repo->save(PersonRecord::record(self::t(), PersonEntry::fromString('person:rival'), RecordingKey::fromString('rival'), null,
                MemberNumber::fromString('42'), null, ImportOrigin::of('pkg-9', 'row-9')), null);
        };

        self::assertSame(O::MemberNumberHeldByAnotherRecord, $this->assignNumber($entry, '42')->outcome);
    }

    public function test_assign_refusals(): void
    {
        self::assertSame(O::NoSuchRecord, $this->assignNumber('person:none', '1')->outcome);
        $entry = $this->recordPerson(number: null)->entry;
        self::assertSame(O::InvalidInput, $this->assignNumber($entry, '')->outcome);
    }

    // AdoptFoundingRegistrarEntry — Q-S3-6
    public function test_adoption_creates_the_registrars_record_with_the_reference_identity_already_issued_q_s3_6(): void
    {
        $r = $this->adopt();

        self::assertSame(O::Adopted, $r->outcome);
        self::assertSame('founding:registrar', $r->entry);
        // Identity's issuance is idempotent on (O, founding:registrar): the R S-6c-1 obtained is the R stored here
        self::assertSame(FakePersonReferences::for(self::t(), PersonEntry::foundingRegistrar()), $r->personRef);
        self::assertSame(['founding:registrar'], $this->references->calls);
    }

    public function test_adoption_is_idempotent_and_waits_when_identity_is_down(): void
    {
        $this->references->unavailable = true;
        self::assertSame(O::AdoptedReferencePending, $this->adopt()->outcome);
        $this->references->unavailable = false;

        $again = $this->adopt();

        self::assertSame(O::AlreadyAdopted, $again->outcome);
        self::assertSame(FakePersonReferences::for(self::t(), PersonEntry::foundingRegistrar()), $again->personRef, 'the waiting R is completed');
        self::assertSame(1, $this->repository->count());
    }

    public function test_adoption_raced_by_another_adoption_is_already_adopted(): void
    {
        $this->repository->beforeSave = static function (InMemoryPersonRecordRepository $repo): void {
            $repo->save(PersonRecord::adoptFoundingRegistrar(self::t()), null);
        };

        self::assertSame(O::AlreadyAdopted, $this->adopt()->outcome);
    }

    public function test_records_of_another_organisation_are_never_seen(): void
    {
        $entry = $this->recordPerson(org: self::OTHER)->entry;

        self::assertSame(O::NoSuchRecord, $this->setContact($entry, 'x@example.test')->outcome);
        self::assertSame(O::Recorded, $this->recordPerson()->outcome, 'the same key and number are free in another organisation');
    }
}
