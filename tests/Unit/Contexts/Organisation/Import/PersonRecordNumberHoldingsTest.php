<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\PersonRecordNumberHoldings;
use App\Contexts\Organisation\Application\People\PersonRecordIntegrityFailure;
use App\Contexts\Organisation\Application\People\PersonStoreUnavailable;
use App\Contexts\Organisation\Application\People\Ports\PersonRecordRepository;
use App\Contexts\Organisation\Application\People\Ports\VersionedPersonRecord;
use App\Contexts\Organisation\Domain\Import\NumberHolding;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\People\ImportOrigin;
use App\Contexts\Organisation\Domain\People\IssuedPersonRef;
use App\Contexts\Organisation\Domain\People\MemberNumber;
use App\Contexts\Organisation\Domain\People\PersonEntry;
use App\Contexts\Organisation\Domain\People\PersonRecord;
use App\Contexts\Organisation\Domain\People\RecordingKey;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 3.4 (PBDIGIT-433; D-465; plan `20261201-2042-s5-step3-4-…` T1–T11, T14; parent plan §5.1 rules 6–7,
 * Q-S5-9 (b); D-392, D-413): who holds each of a package's member numbers, from Organisation's OWN person records.
 * OwnRecord = the record created from THIS package and the row carrying that number; anything else → OtherRecord;
 * nobody → absent. Failures propagate — never "held by nobody".
 */
final class PersonRecordNumberHoldingsTest extends TestCase
{
    private const O = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';

    private FakePersonRecords $records;

    protected function setUp(): void
    {
        $this->records = new FakePersonRecords();
    }

    private function holdings(RegisterPackage $package): array
    {
        return (new PersonRecordNumberHoldings($this->records))->of(TenantId::fromString(self::O), $package);
    }

    private static function package(string $id, PackageRow ...$rows): RegisterPackage
    {
        return RegisterPackage::submit($id, '2026-11-01', ...$rows);
    }

    private static function row(string $row, ?string $number): PackageRow
    {
        return new PackageRow($row, $number, null, '2020-01-01', null, null);
    }

    private function holder(string $number, ?string $package, ?string $row, int $n = 1): void
    {
        $this->records->byNumber[$number] = PersonRecord::record(TenantId::fromString(self::O), PersonEntry::fromString("person:{$n}"),
            RecordingKey::fromString("key-{$n}"), null, MemberNumber::fromString($number), null,
            $package === null ? null : ImportOrigin::of($package, (string) $row));
    }

    public function test_t1_a_package_without_valid_numbers_has_no_holdings_and_asks_nothing(): void
    {
        self::assertSame([], $this->holdings(self::package('p', self::row('r-1', null), self::row('r-2', ''))));
        self::assertSame([], $this->records->asked);
    }

    public function test_t2_a_number_held_by_nobody_is_absent(): void
    {
        self::assertSame([], $this->holdings(self::package('p', self::row('r-1', 'M-1'))));
        self::assertSame(['M-1'], $this->records->asked);
    }

    public function test_t3_the_record_created_from_this_package_and_row_is_own_record(): void
    {
        $this->holder('M-1', 'p', 'r-1');
        self::assertSame(['M-1' => NumberHolding::OwnRecord], $this->holdings(self::package('p', self::row('r-1', 'M-1'))));
    }

    public function test_t4_a_record_created_from_another_row_of_the_same_package_is_other_record(): void
    {
        $this->holder('M-1', 'p', 'r-2');
        self::assertSame(['M-1' => NumberHolding::OtherRecord], $this->holdings(self::package('p', self::row('r-1', 'M-1'), self::row('r-2', 'M-2'))));
    }

    public function test_t5_a_record_created_from_another_package_is_other_record(): void
    {
        $this->holder('M-1', 'other-package', 'r-1');
        self::assertSame(['M-1' => NumberHolding::OtherRecord], $this->holdings(self::package('p', self::row('r-1', 'M-1'))));
    }

    public function test_t6_a_record_without_an_import_origin_is_other_record(): void
    {
        $this->holder('M-1', null, null);
        self::assertSame(['M-1' => NumberHolding::OtherRecord], $this->holdings(self::package('p', self::row('r-1', 'M-1'))));
    }

    public function test_t7_invalid_and_empty_numbers_are_never_looked_up(): void
    {
        $this->holdings(self::package('p', self::row('r-1', ''), self::row('r-2', 'has space'), self::row('r-3', str_repeat('x', 65)),
            self::row('r-4', "tab\tnumber"), self::row('r-5', 'M-5')));
        self::assertSame(['M-5'], $this->records->asked);
    }

    public function test_t8_a_duplicated_number_is_looked_up_once(): void
    {
        $this->holdings(self::package('p', self::row('r-1', 'M-1'), self::row('r-2', 'M-1'), self::row('r-3', 'M-1')));
        self::assertSame(['M-1'], $this->records->asked);
    }

    public function test_t9_a_store_failure_propagates_and_is_never_held_by_nobody(): void
    {
        $this->records->failure = new PersonStoreUnavailable('planted: the person store cannot be read');
        $this->expectException(PersonStoreUnavailable::class);
        $this->holdings(self::package('p', self::row('r-1', 'M-1')));
    }

    public function test_t10_a_record_that_does_not_carry_the_queried_number_is_an_integrity_failure(): void
    {
        $this->records->byNumber['M-1'] = PersonRecord::record(TenantId::fromString(self::O), PersonEntry::fromString('person:9'),
            RecordingKey::fromString('key-9'), null, MemberNumber::fromString('M-OTHER'), null, ImportOrigin::of('p', 'r-1'));
        $this->expectException(PersonRecordIntegrityFailure::class);
        $this->holdings(self::package('p', self::row('r-1', 'M-1')));
    }

    public function test_t10b_a_record_without_any_member_number_is_an_integrity_failure(): void
    {
        $this->records->byNumber['M-1'] = PersonRecord::record(TenantId::fromString(self::O), PersonEntry::fromString('person:9'),
            RecordingKey::fromString('key-9'), null, null, null, ImportOrigin::of('p', 'r-1'));
        $this->expectException(PersonRecordIntegrityFailure::class);
        $this->holdings(self::package('p', self::row('r-1', 'M-1')));
    }

    public function test_t11_keys_are_the_raw_submitted_strings_never_normalised(): void
    {
        $this->holder('0042', 'other', 'r-9', 1);
        $this->holder('42', 'p', 'r-2', 2);
        $holdings = $this->holdings(self::package('p', self::row('r-1', '0042'), self::row('r-2', '42')));
        self::assertSame(['0042', '42'], $this->records->asked);
        self::assertSame(NumberHolding::OtherRecord, $holdings['0042']);
        self::assertSame(NumberHolding::OwnRecord, $holdings['42']);
        self::assertCount(2, $holdings, '"0042" and "42" are two different member numbers');
    }

    /**
     * C1 (S5S4-1, S5S4-2; D-466): PHP stores decimal-integer strings such as "42" as INTEGER array keys. The holdings
     * and RegisterValidation both look keys up by the raw string, so PHP converts both sides alike — pinned end to end.
     */
    public function test_c1_numeric_looking_numbers_reach_validation_with_integer_keys_and_still_decide_rules_6_and_7(): void
    {
        $this->holder('42', 'other-package', 'r-9', 1);
        $this->holder('7', 'p', 'r-2', 2);
        $package = self::package('p', self::row('r-1', '42'), self::row('r-2', '7'), self::row('r-3', '0042'));

        $holdings = $this->holdings($package);
        self::assertSame([42 => NumberHolding::OtherRecord, 7 => NumberHolding::OwnRecord], $holdings, 'integer keys for "42" and "7"; "0042" held by nobody');
        self::assertIsInt(array_key_first($holdings));

        $outcomes = [];
        foreach (\App\Contexts\Organisation\Domain\Import\RegisterValidation::validate($package, $holdings) as $o) {
            $outcomes[$o->row] = [$o->kind->value, $o->reason];
        }
        self::assertSame(['held', 'number-already-held'], $outcomes['r-1'], '"42" held by another record → rule 6');
        self::assertNotSame('held', $outcomes['r-2'][0], '"7" held by its own record → rule 7, not held');
        self::assertNotSame('held', $outcomes['r-3'][0], '"0042" is another number, held by nobody');
    }

    public function test_t14_the_class_depends_only_on_organisation_types_and_the_shared_tenant_id(): void
    {
        $source = (string) file_get_contents(dirname(__DIR__, 5) . '/app/Contexts/Organisation/Application/Import/PersonRecordNumberHoldings.php');
        preg_match_all('/^use\s+([^;]+);/m', $source, $m);
        self::assertNotEmpty($m[1]);
        foreach ($m[1] as $import) {
            self::assertTrue(str_starts_with($import, 'App\\Contexts\\Organisation\\Domain\\')
                || str_starts_with($import, 'App\\Contexts\\Organisation\\Application\\')
                || $import === 'App\\Contexts\\Shared\\Domain\\ValueObjects\\TenantId', "forbidden import: {$import}");
        }
        // the CODE (comments stripped by the tokenizer — a docblock may name what the class must not use)
        $code = '';
        foreach (token_get_all($source) as $token) {
            if (!is_array($token) || !in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true)) {
                $code .= is_array($token) ? $token[1] : $token;
            }
        }
        foreach (['Membership', 'Identity', 'Illuminate', 'DB::', 'select ', 'SELECT ', 'Connection'] as $forbidden) {
            self::assertStringNotContainsString($forbidden, $code, "forbidden in the holdings class's code: {$forbidden}");
        }
    }
}

final class FakePersonRecords implements PersonRecordRepository
{
    /** @var array<string, PersonRecord> */
    public array $byNumber = [];
    /** @var list<string> */
    public array $asked = [];
    public ?\Throwable $failure = null;

    public function findByMemberNumber(TenantId $organisation, MemberNumber $number): ?VersionedPersonRecord
    {
        $this->asked[] = $number->value();
        if ($this->failure !== null) {
            throw $this->failure;
        }
        $record = $this->byNumber[$number->value()] ?? null;

        return $record === null ? null : new VersionedPersonRecord($record, 1);
    }

    public function find(TenantId $organisation, PersonEntry $entry): ?VersionedPersonRecord
    {
        throw new \LogicException('not used by the holdings');
    }

    public function findByRecordingKey(TenantId $organisation, RecordingKey $key): ?VersionedPersonRecord
    {
        throw new \LogicException('not used by the holdings');
    }

    public function findByImportOrigin(TenantId $organisation, ImportOrigin $origin): ?VersionedPersonRecord
    {
        throw new \LogicException('not used by the holdings');
    }

    public function findByReference(TenantId $organisation, IssuedPersonRef $ref): ?PersonRecord
    {
        throw new \LogicException('not used by the holdings');
    }

    public function referencesCarried(TenantId $organisation): array
    {
        throw new \LogicException('not used by the holdings');
    }

    public function save(PersonRecord $record, ?int $expectedVersion): void
    {
        throw new \LogicException('not used by the holdings');
    }
}
