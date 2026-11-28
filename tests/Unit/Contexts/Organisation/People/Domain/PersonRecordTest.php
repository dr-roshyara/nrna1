<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\People\Domain;

use App\Contexts\Organisation\Domain\People\ContactEmail;
use App\Contexts\Organisation\Domain\People\ContactSource;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonName;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\PersonRecordRefused;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * S-3 (PBDIGIT-427; D-446): the PersonRecord aggregate — Organisation's own record of a person (D-101). Synthetic data.
 * The "a number belongs to one record for all time" rule (D-413) spans records, so it lives in the repository and the
 * database, not here; this aggregate holds the per-record rules (Q-S3-10, Q-S3-11, R set once, E fixed).
 */
final class PersonRecordTest extends TestCase
{
    private const ORG = 'aaaaaaaa-1111-4111-8111-111111111111';

    private static function record(?string $number = null, ?string $contact = null): PersonRecord
    {
        return PersonRecord::record(TenantId::fromString(self::ORG), PersonEntry::fromString('person:0001'), RecordingKey::fromString('key-1'),
            PersonName::fromString('Ada Example'), $number === null ? null : MemberNumber::fromString($number),
            $contact === null ? null : ContactEmail::fromString($contact), ImportOrigin::of('pkg-001', 'row-1'));
    }

    private static function ref(string $pair = 'a1'): IssuedPersonRef
    {
        return IssuedPersonRef::fromString(str_repeat($pair, 16));
    }

    public function test_a_recorded_person_carries_exactly_what_it_was_given(): void
    {
        $p = self::record('007', 'ada@example.test');

        self::assertSame(self::ORG, $p->organisation()->value());
        self::assertSame('person:0001', $p->entry()->value());
        self::assertSame('key-1', $p->recordingKey()->value());
        self::assertSame('Ada Example', $p->name()?->value());
        self::assertSame('007', $p->memberNumber()?->value());
        self::assertSame('ada@example.test', $p->contactEmail()?->value());
        self::assertSame(ContactSource::RecordPerson, $p->contactSource());
        self::assertSame(['pkg-001', 'row-1'], [$p->importOrigin()?->package, $p->importOrigin()?->row]);
        self::assertNull($p->personRef(), 'R is issued by Identity later, never invented');
    }

    /** Q-S3-2 (a), Q-S3-3 (ii): no number, no name, no contact and no origin are all allowed. */
    public function test_a_record_may_have_no_number_no_name_no_contact_and_no_origin(): void
    {
        $p = PersonRecord::record(TenantId::fromString(self::ORG), PersonEntry::fromString('person:0002'), RecordingKey::fromString('key-2'), null, null, null, null);

        self::assertNull($p->memberNumber());
        self::assertNull($p->name());
        self::assertNull($p->contactEmail());
        self::assertNull($p->contactSource());
        self::assertNull($p->importOrigin());
    }

    /** Q-S3-6: only adoption creates the registrar's record; recording never yields that entry. */
    public function test_recording_never_creates_the_founding_registrar_entry_q_s3_6(): void
    {
        $this->expectException(PersonRecordRefused::class);
        PersonRecord::record(TenantId::fromString(self::ORG), PersonEntry::foundingRegistrar(), RecordingKey::fromString('key-3'), null, null, null, null);
    }

    public function test_adopting_the_founding_registrar_creates_its_record_without_name_number_or_contact_q_s3_6(): void
    {
        $p = PersonRecord::adoptFoundingRegistrar(TenantId::fromString(self::ORG));

        self::assertTrue($p->entry()->isFoundingRegistrar());
        self::assertSame([null, null, null, null], [$p->name(), $p->memberNumber(), $p->contactEmail(), $p->importOrigin()]);
        self::assertSame(PersonRecord::REGISTRAR_RECORDING_KEY, $p->recordingKey()->value());
    }

    /** Q-S3-11 (a): the registrar's record carries no contact (its .test address is never stored, D-433 Q-5). */
    public function test_the_founding_registrars_record_refuses_a_contact_q_s3_11(): void
    {
        $this->expectException(PersonRecordRefused::class);
        PersonRecord::adoptFoundingRegistrar(TenantId::fromString(self::ORG))->setContactEmail(ContactEmail::fromString('registrar@example.test'));
    }

    /** Q-S3-10 (a): a number may be assigned once to a record without one; then it never changes or disappears. */
    public function test_a_number_is_assigned_once_and_then_never_changes_q_s3_10(): void
    {
        $p = self::record();
        self::assertTrue($p->assignMemberNumber(MemberNumber::fromString('42')), 'assigned');
        self::assertFalse($p->assignMemberNumber(MemberNumber::fromString('42')), 'the same number again changes nothing');

        $this->expectException(PersonRecordRefused::class);
        $p->assignMemberNumber(MemberNumber::fromString('43'));
    }

    public function test_a_record_created_with_a_number_cannot_take_another_q_s3_10(): void
    {
        $this->expectException(PersonRecordRefused::class);
        self::record('007')->assignMemberNumber(MemberNumber::fromString('008'));
    }

    /** Q-S3-7a (a): the contact is replaced in place; the source of the last change is kept, the old address is not. */
    public function test_a_contact_is_replaced_in_place_q_s3_7a(): void
    {
        $p = self::record(contact: 'old@example.test');

        self::assertFalse($p->setContactEmail(ContactEmail::fromString('old@example.test')), 'unchanged');
        self::assertTrue($p->setContactEmail(ContactEmail::fromString('new@example.test')));
        self::assertSame('new@example.test', $p->contactEmail()?->value());
        self::assertSame(ContactSource::SetContactEmail, $p->contactSource());
    }

    /** Q-S3-4: R is stored once Identity issues it, and never replaced. */
    public function test_the_issued_reference_is_set_once_q_s3_4(): void
    {
        $p = self::record();
        self::assertTrue($p->attachPersonRef(self::ref()));
        self::assertFalse($p->attachPersonRef(self::ref()), 'the same R again changes nothing');
        self::assertSame(str_repeat('a1', 16), $p->personRef()?->value());

        $this->expectException(PersonRecordRefused::class);
        $p->attachPersonRef(self::ref('b2'));
    }

    public function test_reconstitution_rebuilds_a_stored_record_exactly(): void
    {
        $p = PersonRecord::reconstitute(TenantId::fromString(self::ORG), PersonEntry::fromString('person:9'), RecordingKey::fromString('k'),
            null, MemberNumber::fromString('9'), ContactEmail::fromString('x@example.test'), ContactSource::SetContactEmail, null, self::ref());

        self::assertSame(['person:9', '9', 'x@example.test', str_repeat('a1', 16)],
            [$p->entry()->value(), $p->memberNumber()?->value(), $p->contactEmail()?->value(), $p->personRef()?->value()]);
        self::assertSame(ContactSource::SetContactEmail, $p->contactSource());
    }
}
