<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\ImportPreChecks;
use App\Contexts\Organisation\Application\Import\Ports\CitedPartAnswer;
use App\Contexts\Organisation\Application\Import\Ports\PackageAttestationsList;
use App\Contexts\Organisation\Application\Import\Ports\StoredSubmission;
use App\Contexts\Organisation\Application\Published\CalendarRefusal;
use App\Contexts\Organisation\Application\Published\LocalDateAnswer;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\AttestedPart;
use App\Contexts\Organisation\Domain\Import\OutcomeKind;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\PreCheckRefusal;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RowOutcome;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 4, slice 4.2 (PBDIGIT-433; plan Rev 2.3 §C "ImportPreChecks", §G; D-476): the three pre-check stages, pure.
 * Each returns null (pass) or the FIRST refusal of its own stage. The order ACROSS stages (and that later stages are
 * not read) is the handler's (slice 4.4); this test pins the table, every field, every edge and the order inside the
 * date stage.
 *
 * The six attested fields compared with the stored submission: package (P's id), packageFingerprint, snapshot (V's id),
 * snapshotFingerprint, referenceDate (P's, as stored) and validationVersion (V's) — exact string equality.
 */
final class ImportPreChecksTest extends TestCase
{
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';
    private const FP_V = 'sha256:2222222222222222222222222222222222222222222222222222222222222222';
    private const FP_OTHER = 'sha256:9999999999999999999999999999999999999999999999999999999999999999';
    private const VERSION = 'organisation-import/v1';

    private static function stored(): StoredSubmission
    {
        $package = RegisterPackage::submit('pkg-001', '2026-11-01',
            new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'));
        $snapshot = ValidationSnapshot::of('snap-001', $package, self::FP_P, [RowOutcome::of('r-001', OutcomeKind::Importable, null)]);

        return new StoredSubmission($package, self::FP_P, $snapshot, self::FP_V);
    }

    /** @param array<string, string> $override any of the six fields, or resolutionRef / partRef */
    private static function part(array $override = [], ?CalendarDate $decision = null, ?CalendarDate $effective = null): AttestedPart
    {
        $f = $override + ['resolutionRef' => 'res-a', 'partRef' => 'p-att', 'package' => 'pkg-001', 'packageFingerprint' => self::FP_P,
            'snapshot' => 'snap-001', 'snapshotFingerprint' => self::FP_V, 'referenceDate' => '2026-11-01', 'validationVersion' => self::VERSION];

        return AttestedPart::of($f['resolutionRef'], $f['partRef'], $f['package'], $f['packageFingerprint'], $f['snapshot'], $f['snapshotFingerprint'],
            $f['referenceDate'], $f['validationVersion'], $decision ?? CalendarDate::of(2026, 11, 20), $effective ?? CalendarDate::of(2026, 11, 21));
    }

    private static function checks(): ImportPreChecks
    {
        return new ImportPreChecks();
    }

    /** @return array<string, array{string, string}> field → a different value */
    public static function sixFields(): array
    {
        return [
            'package' => ['package', 'pkg-002'],
            'packageFingerprint' => ['packageFingerprint', self::FP_OTHER],
            'snapshot' => ['snapshot', 'snap-002'],
            'snapshotFingerprint' => ['snapshotFingerprint', self::FP_OTHER],
            'referenceDate' => ['referenceDate', '2026-11-02'],
            'validationVersion' => ['validationVersion', 'organisation-import/v2'],
        ];
    }

    // ---- stage 1: C-1 -----------------------------------------------------------------------------------------------

    public function test_c1_a_found_part_equal_on_all_six_fields_passes(): void
    {
        $this->assertNull(self::checks()->citedPart(CitedPartAnswer::found(self::part()), self::stored()));
    }

    #[DataProvider('sixFields')]
    public function test_c1_any_one_of_the_six_fields_unequal_is_an_attestation_mismatch(string $field, string $other): void
    {
        $this->assertSame(PreCheckRefusal::AttestationMismatch,
            self::checks()->citedPart(CitedPartAnswer::found(self::part([$field => $other])), self::stored()), $field);
    }

    public function test_c1_equality_is_exact_never_trimmed_or_case_folded(): void
    {
        foreach (['pkg-001 ', 'PKG-001'] as $near) {
            $this->assertSame(PreCheckRefusal::AttestationMismatch,
                self::checks()->citedPart(CitedPartAnswer::found(self::part(['package' => $near])), self::stored()), "'{$near}'");
        }
    }

    public function test_c1_not_found_is_an_attestation_mismatch(): void
    {
        $this->assertSame(PreCheckRefusal::AttestationMismatch, self::checks()->citedPart(CitedPartAnswer::notFound(), self::stored()));
    }

    public function test_c1_unknown_maps_by_reason(): void
    {
        $this->assertSame(PreCheckRefusal::AttestationUnavailable,
            self::checks()->citedPart(CitedPartAnswer::unknown('boundary-not-closed'), self::stored()));
        $this->assertSame(PreCheckRefusal::AttestationUnreadable,
            self::checks()->citedPart(CitedPartAnswer::unknown('basis-not-established'), self::stored()));
    }

    // ---- stage 2: GB-4 ----------------------------------------------------------------------------------------------

    public function test_gb4_the_cited_part_alone_passes(): void
    {
        $this->assertNull(self::checks()->packageAttestations(PackageAttestationsList::consistent([self::part()]), self::part()));
    }

    public function test_gb4_identical_duplicates_and_another_agreeing_part_pass(): void
    {
        $list = PackageAttestationsList::consistent([self::part(), self::part(), self::part(['resolutionRef' => 'res-b', 'partRef' => 'p-2'],
            CalendarDate::of(2026, 11, 22), CalendarDate::of(2026, 11, 23))]);

        $this->assertNull(self::checks()->packageAttestations($list, self::part()), 'Q-G2: duplicates pass; only the six fields must agree');
    }

    public function test_gb4_conflicting_refuses_even_when_every_item_would_compare_equal(): void
    {
        $this->assertSame(PreCheckRefusal::ConflictingAttestations,
            self::checks()->packageAttestations(PackageAttestationsList::conflicting([self::part(), self::part()]), self::part()),
            "Governance's own verdict is never overridden (S4P-7, S4P-12 test 4)");
    }

    public function test_gb4_none_or_a_list_without_the_cited_part_refuses(): void
    {
        $this->assertSame(PreCheckRefusal::ConflictingAttestations,
            self::checks()->packageAttestations(PackageAttestationsList::none(), self::part()));
        foreach ([['resolutionRef' => 'res-other'], ['partRef' => 'p-other']] as $elsewhere) {
            $this->assertSame(PreCheckRefusal::ConflictingAttestations,
                self::checks()->packageAttestations(PackageAttestationsList::consistent([self::part($elsewhere)]), self::part()),
                'the cited (resolution, part) must be listed: ' . json_encode($elsewhere));
        }
    }

    #[DataProvider('sixFields')]
    public function test_gb4_another_listed_part_differing_in_any_one_field_refuses(string $field, string $other): void
    {
        $list = PackageAttestationsList::consistent([self::part(), self::part(['resolutionRef' => 'res-b', $field => $other])]);

        $this->assertSame(PreCheckRefusal::ConflictingAttestations, self::checks()->packageAttestations($list, self::part()), "Q-S5-10 (a): {$field}");
    }

    /**
     * Review R42-2 (D-477): GB-4's comparison is exact too — a listed item that differs from the cited part only by a
     * trailing space or by case, in any of the six fields, refuses. Without this, a trim or case fold inserted only in
     * the GB-4 loop would go unnoticed (C-1's exact-equality test covers only C-1).
     */
    #[DataProvider('sixFields')]
    public function test_gb4_equality_is_exact_never_trimmed_or_case_folded(string $field): void
    {
        $value = self::part()->{$field};
        // a case variant only where it changes the value (a date such as 2026-11-01 has no letters)
        $variants = array_values(array_unique(array_filter(["{$value} ", strtoupper($value)], static fn (string $v): bool => $v !== $value)));
        $this->assertNotEmpty($variants);
        foreach ($variants as $near) {
            $list = PackageAttestationsList::consistent([self::part(), self::part(['resolutionRef' => 'res-b', $field => $near])]);

            $this->assertSame(PreCheckRefusal::ConflictingAttestations, self::checks()->packageAttestations($list, self::part()), "{$field}: '{$near}'");
        }
    }

    public function test_gb4_unknown_maps_by_reason(): void
    {
        $this->assertSame(PreCheckRefusal::AttestationUnavailable,
            self::checks()->packageAttestations(PackageAttestationsList::unknown('boundary-not-closed'), self::part()));
        $this->assertSame(PreCheckRefusal::AttestationUnreadable,
            self::checks()->packageAttestations(PackageAttestationsList::unknown('basis-not-established'), self::part()));
    }

    // ---- stage 3: dates ---------------------------------------------------------------------------------------------

    private static function today(int $y, int $m, int $d): LocalDateAnswer
    {
        return LocalDateAnswer::date($y, $m, $d);
    }

    /** reference 2026-11-01, decided 2026-11-20, in effect 2026-11-21 unless stated */
    private static function dates(LocalDateAnswer $today, ?CalendarDate $reference = null, ?CalendarDate $decision = null, ?CalendarDate $effective = null): ?PreCheckRefusal
    {
        return self::checks()->dates($today, $reference ?? CalendarDate::of(2026, 11, 1), self::part([], $decision, $effective));
    }

    public function test_dates_every_calendar_refusal_case_is_mapped_and_the_case_count_is_pinned(): void
    {
        $expected = [
            'unavailable' => PreCheckRefusal::CalendarUnavailable,
            'not-established' => PreCheckRefusal::NoOrganisationToday,
            'before-calendar' => PreCheckRefusal::NoOrganisationToday,
        ];

        $this->assertCount(3, CalendarRefusal::cases(), 'the calendar gained or lost a refusal: review the mapping (D-473 G4, M2)');
        foreach (CalendarRefusal::cases() as $case) {
            $this->assertArrayHasKey($case->value, $expected, "no mapping reviewed for CalendarRefusal {$case->value}");
            $this->assertSame($expected[$case->value], self::dates(LocalDateAnswer::refused($case)), $case->value);
        }
    }

    public function test_dates_pass_on_the_effective_day_and_after(): void
    {
        $this->assertNull(self::dates(self::today(2026, 11, 21)), 'today = effective day passes');
        $this->assertNull(self::dates(self::today(2027, 1, 1)));
    }

    public function test_dates_equality_passes_at_every_boundary(): void
    {
        $day = CalendarDate::of(2026, 11, 21);
        $this->assertNull(self::dates(self::today(2026, 11, 21), $day, $day, $day), 'reference = decision = effective = today');
    }

    public function test_dates_a_reference_date_after_today_refuses(): void
    {
        $this->assertSame(PreCheckRefusal::ReferenceDateInFuture, self::dates(self::today(2026, 11, 21), CalendarDate::of(2026, 11, 22)));
    }

    public function test_dates_today_before_the_effective_day_refuses(): void
    {
        $this->assertSame(PreCheckRefusal::AttestationNotYetInEffect, self::dates(self::today(2026, 11, 20)), 'the day before the effective day');
    }

    public function test_dates_today_before_the_decision_day_refuses_even_if_the_effective_day_is_earlier(): void
    {
        $this->assertSame(PreCheckRefusal::AttestationNotYetInEffect,
            self::dates(self::today(2026, 11, 21), null, CalendarDate::of(2026, 11, 22), CalendarDate::of(2026, 11, 21)));
    }

    public function test_dates_order_calendar_first_then_reference_date_then_effect(): void
    {
        $this->assertSame(PreCheckRefusal::CalendarUnavailable,
            self::dates(LocalDateAnswer::refused(CalendarRefusal::Unavailable), CalendarDate::of(2030, 1, 1)), 'the calendar reason wins');
        $this->assertSame(PreCheckRefusal::ReferenceDateInFuture,
            self::dates(self::today(2026, 11, 1), CalendarDate::of(2026, 11, 2), null, CalendarDate::of(2026, 12, 1)),
            'reference date in the future wins over not yet in effect');
    }

    public function test_dates_compare_across_month_and_year_ends(): void
    {
        $this->assertSame(PreCheckRefusal::AttestationNotYetInEffect,
            self::dates(self::today(2026, 12, 31), CalendarDate::of(2026, 1, 1), CalendarDate::of(2026, 12, 1), CalendarDate::of(2027, 1, 1)));
        $this->assertNull(self::dates(self::today(2027, 1, 1), CalendarDate::of(2026, 1, 1), CalendarDate::of(2026, 12, 1), CalendarDate::of(2027, 1, 1)));
    }
}
