<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Domain\Import\NumberHolding;
use App\Contexts\Organisation\Domain\Import\OutcomeKind;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterPackageRefused;
use App\Contexts\Organisation\Domain\Import\RegisterValidation;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 2 (PBDIGIT-433; D-457, D-458; plan Rev 2.1 §5.0, §5.1): the package-level rules and the row outcomes, in the
 * plan's order, each traced: Refused (D-388 invalid shape, D-345 no start, D-439 T-3), Held (D-414 (i), D-446 member
 * number; D-388 duplicates; Q-S5-11 (a) contradictory term; Q-S5-9 (b) number already held), Importable (own record on
 * re-validation; projected lapsed with no term, D-390). Validation version `organisation-import/v1`. Synthetic data only.
 */
final class RegisterValidationTest extends TestCase
{
    private static function row(string $row = 'r-001', ?string $number = 'M-0001', ?string $name = 'Ada Example', ?string $start = '2020-01-15',
        ?string $end = '2027-01-14', ?string $email = 'ada@synthetic-pilot.test'): PackageRow
    {
        return new PackageRow($row, $number, $name, $start, $end, $email);
    }

    private static function package(PackageRow ...$rows): RegisterPackage
    {
        return RegisterPackage::submit('synthetic-pilot-2026-11', '2026-11-01', ...($rows === [] ? [self::row()] : $rows));
    }

    /** @param array<string, NumberHolding> $holdings */
    private static function outcome(PackageRow $row, array $holdings = []): array
    {
        $o = RegisterValidation::validate(self::package($row), $holdings)[0];

        return [$o->kind, $o->reason];
    }

    // ---- §5.0 package-level rules: a violation refuses the whole package

    /** @return iterable<string, array{\Closure(): RegisterPackage}> */
    public static function refusedPackages(): iterable
    {
        yield 'empty package id' => [static fn () => RegisterPackage::submit('', '2026-11-01', self::row())];
        yield 'package id over 64' => [static fn () => RegisterPackage::submit(str_repeat('p', 65), '2026-11-01', self::row())];
        yield 'package id with a slash' => [static fn () => RegisterPackage::submit('a/b', '2026-11-01', self::row())];
        yield 'reference date not ISO' => [static fn () => RegisterPackage::submit('p', '01.11.2026', self::row())];
        yield 'reference date not a calendar date' => [static fn () => RegisterPackage::submit('p', '2026-02-30', self::row())];
        yield 'no rows' => [static fn () => RegisterPackage::submit('p', '2026-11-01')];
        yield 'row id with a space' => [static fn () => RegisterPackage::submit('p', '2026-11-01', self::row(row: 'r 1'))];
        yield 'row id over 64' => [static fn () => RegisterPackage::submit('p', '2026-11-01', self::row(row: str_repeat('r', 65)))];
        yield 'duplicate row ids' => [static fn () => RegisterPackage::submit('p', '2026-11-01', self::row(row: 'r-1'), self::row(row: 'r-1', number: 'M-2'))];
    }

    #[DataProvider('refusedPackages')]
    public function test_a_package_breaking_a_package_level_rule_is_refused(\Closure $submit): void
    {
        $this->expectException(RegisterPackageRefused::class);
        $submit();
    }

    public function test_a_valid_package_keeps_its_rows_in_order(): void
    {
        $p = RegisterPackage::submit('synthetic-pilot-2026-11', '2026-11-01', self::row(row: 'r-002'), self::row(row: 'r-001', number: 'M-2'));

        $this->assertSame(['r-002', 'r-001'], array_map(static fn (PackageRow $r): string => $r->row, $p->rows()));
        $this->assertSame('organisation-import/v1', RegisterValidation::VERSION);
    }

    // ---- §5.1 row outcomes, in order

    /** @return iterable<string, array{PackageRow, OutcomeKind, ?string}> */
    public static function rowRules(): iterable
    {
        yield '1 start missing' => [self::row(start: null), OutcomeKind::Refused, 'start-date-unavailable'];
        yield '1 start not ISO' => [self::row(start: '15.01.2020'), OutcomeKind::Refused, 'invalid-shape:startDate'];
        yield '1 start not a calendar date' => [self::row(start: '2021-02-29'), OutcomeKind::Refused, 'invalid-shape:startDate'];
        yield '1 start a period' => [self::row(start: '2020'), OutcomeKind::Refused, 'invalid-shape:startDate'];
        yield '1 term end not a calendar date' => [self::row(end: '2027-13-01'), OutcomeKind::Refused, 'invalid-shape:termEnd'];
        yield '1 name over 200' => [self::row(name: str_repeat('n', 201)), OutcomeKind::Refused, 'invalid-shape:name'];
        yield '1 contact invalid (Q-S5-8 a)' => [self::row(email: 'not-an-address'), OutcomeKind::Refused, 'invalid-shape:contactEmail'];
        yield '1 shape wins over a missing number' => [self::row(number: null, start: null), OutcomeKind::Refused, 'start-date-unavailable'];
        yield '2 number missing' => [self::row(number: null), OutcomeKind::Held, 'member-number-missing'];
        yield '2 number empty' => [self::row(number: ''), OutcomeKind::Held, 'member-number-missing'];
        yield '2 number invalid' => [self::row(number: "M 0001"), OutcomeKind::Held, 'member-number-invalid'];
        yield '4 start after reference date' => [self::row(start: '2026-11-02', end: '2027-11-02'), OutcomeKind::Refused, 'start-after-reference-date'];
        yield '4 start on the reference date is fine' => [self::row(start: '2026-11-01', end: '2027-11-01'), OutcomeKind::Importable, null];
        yield '5 term end equal to start (Q-S5-11 a)' => [self::row(start: '2020-01-15', end: '2020-01-15'), OutcomeKind::Held, 'contradictory-term'];
        yield '5 term end before start' => [self::row(start: '2020-01-15', end: '2019-01-15'), OutcomeKind::Held, 'contradictory-term'];
        yield '8 no term → projected lapsed (D-390)' => [self::row(end: null), OutcomeKind::ImportableProjectedLapsed, null];
        yield '9 importable' => [self::row(), OutcomeKind::Importable, null];
        yield 'a term already ended is importable as given (S5V-12)' => [self::row(start: '2020-01-15', end: '2021-01-15'), OutcomeKind::Importable, null];
        yield 'blank name is absent, not invalid' => [self::row(name: '   '), OutcomeKind::Importable, null];
        yield 'absent name and contact are fine' => [self::row(name: null, email: null), OutcomeKind::Importable, null];
    }

    #[DataProvider('rowRules')]
    public function test_each_row_rule(PackageRow $row, OutcomeKind $kind, ?string $reason): void
    {
        $this->assertSame([$kind, $reason], self::outcome($row));
    }

    public function test_3_every_row_sharing_a_valid_number_is_held(): void
    {
        $out = RegisterValidation::validate(self::package(self::row(row: 'r-1'), self::row(row: 'r-2', number: 'M-0002'), self::row(row: 'r-3')), []);

        $this->assertSame([OutcomeKind::Held, 'member-number-duplicated'], [$out[0]->kind, $out[0]->reason]);
        $this->assertSame(OutcomeKind::Importable, $out[1]->kind);
        $this->assertSame([OutcomeKind::Held, 'member-number-duplicated'], [$out[2]->kind, $out[2]->reason]);
    }

    public function test_6_a_number_held_by_another_record_is_held_q_s5_9_b(): void
    {
        $this->assertSame([OutcomeKind::Held, 'number-already-held'], self::outcome(self::row(), ['M-0001' => NumberHolding::OtherRecord]));
    }

    public function test_7_a_number_held_by_the_record_created_from_this_row_stays_importable(): void
    {
        $this->assertSame([OutcomeKind::Importable, null], self::outcome(self::row(), ['M-0001' => NumberHolding::OwnRecord]));
        $this->assertSame([OutcomeKind::ImportableProjectedLapsed, null], self::outcome(self::row(end: null), ['M-0001' => NumberHolding::OwnRecord]));
    }

    public function test_outcomes_are_one_per_row_in_row_order(): void
    {
        $out = RegisterValidation::validate(self::package(self::row(row: 'r-b'), self::row(row: 'r-a', number: 'M-2', start: null)), []);

        $this->assertSame(['r-b', 'r-a'], array_map(static fn ($o): string => $o->row, $out));
    }
}
