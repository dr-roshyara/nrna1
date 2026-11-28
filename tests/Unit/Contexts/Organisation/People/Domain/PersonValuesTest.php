<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\People\Domain;

use App\Contexts\Organisation\Domain\People\ContactEmail;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\InvalidPersonValue;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonName;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use PHPUnit\Framework\TestCase;

/**
 * S-3 (PBDIGIT-427; D-446): the person record's value objects. Synthetic data only.
 */
final class PersonValuesTest extends TestCase
{
    private static function refused(callable $make, string $why): void
    {
        try {
            $make();
            self::fail("accepted: {$why}");
        } catch (InvalidPersonValue) {
            self::assertTrue(true);
        }
    }

    /** Q-S3-1 (a): 1–64 printable ASCII (0x21–0x7E), stored exactly as supplied, exact equality. */
    public function test_a_member_number_is_1_to_64_printable_ascii_characters_q_s3_1(): void
    {
        self::assertSame('007', MemberNumber::fromString('007')->value());
        self::assertSame(str_repeat('9', 64), MemberNumber::fromString(str_repeat('9', 64))->value());
        self::assertSame('A-1/x~', MemberNumber::fromString('A-1/x~')->value());
        foreach (['' => 'empty', ' 7' => 'a space', "7\n" => 'a trailing newline', str_repeat('9', 65) => '65 characters', "M\u{e9}1" => 'non-ASCII', "7\t" => 'a tab'] as $bad => $why) {
            self::refused(static fn () => MemberNumber::fromString($bad), $why);
        }
    }

    public function test_member_numbers_compare_exactly_case_and_leading_zeros_count_q_s3_1(): void
    {
        self::assertTrue(MemberNumber::fromString('A1')->equals(MemberNumber::fromString('A1')));
        self::assertFalse(MemberNumber::fromString('007')->equals(MemberNumber::fromString('7')));
        self::assertFalse(MemberNumber::fromString('A1')->equals(MemberNumber::fromString('a1')));
    }

    /** E is opaque, 1–128 non-space characters (Identity's LocalEntryRef shape); the registrar's fixed entry is known. */
    public function test_a_person_entry_is_1_to_128_non_space_characters_and_knows_the_registrar_entry(): void
    {
        self::assertSame('person:abc', PersonEntry::fromString('person:abc')->value());
        self::assertSame('founding:registrar', PersonEntry::foundingRegistrar()->value());
        self::assertTrue(PersonEntry::foundingRegistrar()->isFoundingRegistrar());
        self::assertFalse(PersonEntry::fromString('person:abc')->isFoundingRegistrar());
        foreach (['' => 'empty', 'a b' => 'a space', str_repeat('e', 129) => '129 characters'] as $bad => $why) {
            self::refused(static fn () => PersonEntry::fromString($bad), $why);
        }
    }

    /** Q-S3-3 (ii): the name is optional — when given, trimmed, non-empty, at most 200 characters. */
    public function test_a_name_is_trimmed_non_empty_and_at_most_200_characters(): void
    {
        self::assertSame('Ada Example', PersonName::fromString('  Ada Example ')->value());
        self::assertSame(str_repeat('n', 200), PersonName::fromString(str_repeat('n', 200))->value());
        self::refused(static fn () => PersonName::fromString('   '), 'blank');
        self::refused(static fn () => PersonName::fromString(str_repeat('n', 201)), '201 characters');
    }

    public function test_a_contact_email_must_be_a_valid_address(): void
    {
        self::assertSame('ada@example.test', ContactEmail::fromString('ada@example.test')->value());
        self::assertTrue(ContactEmail::fromString('ada@example.test')->equals(ContactEmail::fromString('ada@example.test')));
        foreach (['' => 'empty', 'ada' => 'no domain', 'ada@' => 'no host', 'a da@example.test' => 'a space'] as $bad => $why) {
            self::refused(static fn () => ContactEmail::fromString($bad), $why);
        }
    }

    public function test_an_import_origin_is_a_package_and_a_row_both_opaque_and_printable(): void
    {
        $origin = ImportOrigin::of('pkg-001', 'row-17');
        self::assertSame(['pkg-001', 'row-17'], [$origin->package, $origin->row]);
        self::assertTrue($origin->equals(ImportOrigin::of('pkg-001', 'row-17')));
        self::refused(static fn () => ImportOrigin::of('', 'row-1'), 'empty package');
        self::refused(static fn () => ImportOrigin::of('pkg', 'row 1'), 'a space in the row');
    }

    /** D-446 Q-S3-4: Organisation stores the R Identity issued — 32 lower-case hex, never invented. */
    public function test_an_issued_person_ref_is_32_lower_case_hex(): void
    {
        self::assertSame(str_repeat('a1', 16), IssuedPersonRef::fromString(str_repeat('a1', 16))->value());
        self::refused(static fn () => IssuedPersonRef::fromString(str_repeat('A1', 16)), 'upper case');
        self::refused(static fn () => IssuedPersonRef::fromString(str_repeat('a', 31)), '31 characters');
    }

    /** S3P-5: every create carries the caller's idempotency key. */
    public function test_a_recording_key_is_1_to_128_printable_ascii_characters(): void
    {
        self::assertSame('s5:run-1:row-17', RecordingKey::fromString('s5:run-1:row-17')->value());
        self::refused(static fn () => RecordingKey::fromString(''), 'empty');
        self::refused(static fn () => RecordingKey::fromString('a b'), 'a space');
    }
}
