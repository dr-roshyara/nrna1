<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\ImportIdentifiers;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 1 (PBDIGIT-433; D-457; plan Rev 2.1 §6.7, S5P-11, S5V-11): the deterministic identifier contract.
 *   namespace S5_IMPORT_NS_V1 = 64351aa1-309b-4c26-a2f0-bb6765f38cba (fixed once, 2026-11-30; never changed)
 *   name = "s5/v1/" + label + "/" + lower(O) + "/" + len(P) + ":" + P + "/" + row
 *   labels: person-key, member, fact, s4-key
 * S-3 recording key = "s5:" + UUIDv5(person-key); S-4 idempotency key = "s5:" + UUIDv5(s4-key);
 * memberIdIfNew = UUIDv5(member); factId = UUIDv5(fact).
 *
 * GOLDEN values were computed OUTSIDE the implementation with Python's `uuid.uuid5` (evidence 03).
 */
final class ImportIdentifiersTest extends TestCase
{
    private const O = 'aaaaaaaa-1111-4111-8111-111111111111';
    private const P = 'synthetic-pilot-2026-11';
    private const ROW = 'r-001';

    private static function ids(string $o = self::O, string $p = self::P, string $row = self::ROW): ImportIdentifiers
    {
        return ImportIdentifiers::for(TenantId::fromString($o), $p, $row);
    }

    public function test_the_namespace_is_the_fixed_versioned_constant(): void
    {
        $this->assertSame('64351aa1-309b-4c26-a2f0-bb6765f38cba', ImportIdentifiers::S5_IMPORT_NS_V1);
    }

    public function test_the_derived_identifiers_equal_the_golden_values(): void
    {
        $ids = self::ids();

        $this->assertSame('s5:6b270bfa-bfa4-5754-8905-2b73ec6b2abf', $ids->personRecordingKey());
        $this->assertSame('bb3905cf-e00f-50c7-8005-41dfa3ac8681', $ids->memberIdIfNew());
        $this->assertSame('739ec73e-57fa-55dc-a041-ce414fd8653c', $ids->factId());
        $this->assertSame('s5:ddc5f8d4-91bc-5a9d-a627-e7622143344a', $ids->membershipIdempotencyKey());
    }

    public function test_the_derivation_is_deterministic_across_calls_and_runs(): void
    {
        $this->assertEquals(self::ids(), self::ids());
        $this->assertSame(self::ids()->factId(), self::ids()->factId());
    }

    public function test_the_four_identifiers_of_one_row_are_distinct(): void
    {
        $ids = self::ids();
        $all = [$ids->personRecordingKey(), $ids->memberIdIfNew(), $ids->factId(), $ids->membershipIdempotencyKey()];

        $this->assertSame($all, array_values(array_unique($all)));
    }

    public function test_the_organisation_is_normalised_to_lower_case(): void
    {
        $this->assertSame(self::ids()->memberIdIfNew(), self::ids(strtoupper(self::O))->memberIdIfNew());
    }

    public function test_the_length_prefix_keeps_package_and_row_boundaries_unambiguous(): void
    {
        $this->assertSame('15350d7f-e2f4-5b3e-9d7e-48073d5d5337', self::ids(p: 'ab', row: 'c')->memberIdIfNew());
        $this->assertSame('bb008ca7-8ab1-57cc-9d8f-3b5c252d7cad', self::ids(p: 'a', row: 'bc')->memberIdIfNew());
    }

    public function test_another_organisation_package_or_row_gives_other_identifiers(): void
    {
        $base = self::ids()->memberIdIfNew();

        $this->assertNotSame($base, self::ids(o: 'bbbbbbbb-2222-4222-8222-222222222222')->memberIdIfNew());
        $this->assertNotSame($base, self::ids(p: 'synthetic-pilot-2026-12')->memberIdIfNew());
        $this->assertNotSame($base, self::ids(row: 'r-002')->memberIdIfNew());
    }

    public function test_the_keys_fit_the_s3_and_s4_key_limits(): void
    {
        $ids = self::ids(p: str_repeat('p', 64), row: str_repeat('r', 64));

        $this->assertSame(39, strlen($ids->personRecordingKey()), 'fixed length, well within S-3\'s 128');
        $this->assertSame(39, strlen($ids->membershipIdempotencyKey()));
    }

    /** @return iterable<string, array{string, string}> */
    public static function outsideTheContract(): iterable
    {
        yield 'empty package' => ['', 'r-001'];
        yield 'package over 64' => [str_repeat('p', 65), 'r-001'];
        yield 'package with a slash' => ['a/b', 'r-001'];
        yield 'package with a space' => ['a b', 'r-001'];
        yield 'empty row' => [self::P, ''];
        yield 'row over 64' => [self::P, str_repeat('r', 65)];
        yield 'row with a colon' => [self::P, 'r:1'];
        yield 'non-ASCII row' => [self::P, "r-\u{00F6}"];
    }

    #[DataProvider('outsideTheContract')]
    public function test_a_package_or_row_id_outside_the_contract_is_refused(string $package, string $row): void
    {
        $this->expectException(\InvalidArgumentException::class);
        self::ids(p: $package, row: $row);
    }
}
