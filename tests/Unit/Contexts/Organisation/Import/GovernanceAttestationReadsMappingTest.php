<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestation;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestationsAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestationsOutcome;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\RegisterAttestationAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\RegisterAttestationOutcome;
use App\Contexts\Organisation\Application\Import\Ports\AttestationAnswerUnexpected;
use App\Contexts\Organisation\Application\Import\Ports\CitedPartAnswer;
use App\Contexts\Organisation\Application\Import\Ports\PackageAttestationsList;
use App\Contexts\Organisation\Domain\Import\AttestedPart;
use App\Contexts\Organisation\Infrastructure\Import\GovernanceAttestationReads;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 4, slice 4.1 (plan Rev 2.3 §C, §G "Enum exhaustiveness" M2; D-473 G4): the adapter's mapping of Governance's
 * PUBLISHED C-1 and GB-4 answers into Organisation's port answers, on answers built with Governance's own published
 * factories (no Governance double, no fabricated enum case: PHP enums are closed).
 * - Every current outcome case is mapped explicitly; the test iterates `cases()` and PINS the count, so a case added
 *   later turns it RED until its mapping is reviewed. The `default` arm is unreachable by construction and is not
 *   claimed as tested.
 * - Only `boundary-not-closed` and `basis-not-established` pass; any other reason → AttestationAnswerUnexpected.
 * - Governance day ordinals become Organisation dates through `GovernanceDays` only; an ordinal out of range propagates.
 */
final class GovernanceAttestationReadsMappingTest extends TestCase
{
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';
    private const FP_OTHER = 'sha256:9999999999999999999999999999999999999999999999999999999999999999';
    private const FP_V = 'sha256:2222222222222222222222222222222222222222222222222222222222222222';

    private static function found(int $decisionDay, int $effectiveDay): RegisterAttestationAnswer
    {
        return RegisterAttestationAnswer::found(1000, 'res-1', 'p-1', 'pkg-001', self::FP_P, '2026-11-01', 'snap-001', self::FP_V, 'v1',
            'cc', 'sitting-res-1', $decisionDay, $effectiveDay, 'worked-out', 'art. 9', 'statutes-v3', null);
    }

    private static function item(string $resolution, string $fingerprint = self::FP_P, ?int $decisionDay = null): PackageAttestation
    {
        $day = $decisionDay ?? GovernanceDays::dayOf(2026, 11, 20);

        return new PackageAttestation($resolution, 'p-att', 'pkg-001', $fingerprint, 'snap-001', self::FP_V, '2026-11-01', 'v1', $day, $day + 1);
    }

    /** @return array{list<int>, list<int>} [decision y, m, d], [effective y, m, d] */
    private static function ymd(AttestedPart $p): array
    {
        return [[$p->decisionDate->year(), $p->decisionDate->month(), $p->decisionDate->day()],
            [$p->effectiveDate->year(), $p->effectiveDate->month(), $p->effectiveDate->day()]];
    }

    // ---- C-1: every RegisterAttestationOutcome case (M2) -------------------------------------------------------------

    public function test_every_c1_outcome_case_is_mapped_and_the_case_count_is_pinned(): void
    {
        $answers = [
            'found' => self::found(GovernanceDays::dayOf(2026, 11, 20), GovernanceDays::dayOf(2026, 11, 21)),
            'not-found' => RegisterAttestationAnswer::notFound(1000),
            'unknown' => RegisterAttestationAnswer::unknown(1000, 'boundary-not-closed'),
        ];
        $expected = [
            'found' => static fn (CitedPartAnswer $a): bool => $a->isFound() && $a->part?->resolutionRef === 'res-1',
            'not-found' => static fn (CitedPartAnswer $a): bool => $a->isNotFound(),
            'unknown' => static fn (CitedPartAnswer $a): bool => $a->isUnknown() && $a->reason === 'boundary-not-closed',
        ];

        $this->assertCount(3, RegisterAttestationOutcome::cases(), 'C-1 gained or lost an outcome: review the mapping (G4, M2)');
        foreach (RegisterAttestationOutcome::cases() as $case) {
            $this->assertArrayHasKey($case->value, $answers, "no mapping reviewed for C-1 outcome {$case->value}");
            $this->assertSame($case, $answers[$case->value]->outcome);
            $this->assertTrue($expected[$case->value](GovernanceAttestationReads::citedPartAnswer($answers[$case->value])), "C-1 {$case->value}");
        }
    }

    public function test_c1_found_carries_the_six_fields_and_the_citation_and_converts_both_days(): void
    {
        $answer = GovernanceAttestationReads::citedPartAnswer(self::found(GovernanceDays::dayOf(2026, 11, 20), GovernanceDays::dayOf(2026, 11, 30)));

        $p = $answer->part;
        $this->assertNotNull($p);
        $this->assertSame(['res-1', 'p-1', 'pkg-001', self::FP_P, 'snap-001', self::FP_V, '2026-11-01', 'v1'],
            [$p->resolutionRef, $p->partRef, $p->package, $p->packageFingerprint, $p->snapshot, $p->snapshotFingerprint, $p->referenceDate, $p->validationVersion]);
        $this->assertSame([[2026, 11, 20], [2026, 11, 30]], self::ymd($p), 'decision and effective are not swapped');
    }

    public function test_c1_only_the_two_listed_reasons_pass_any_other_fails_closed(): void
    {
        $this->assertSame('basis-not-established', GovernanceAttestationReads::citedPartAnswer(RegisterAttestationAnswer::unknown(1, 'basis-not-established'))->reason);
        $this->assertSame('boundary-not-closed', GovernanceAttestationReads::citedPartAnswer(RegisterAttestationAnswer::unknown(null, 'boundary-not-closed'))->reason);

        foreach (['history-not-kept', 'no-such-attestation', '', 'BOUNDARY-NOT-CLOSED'] as $reason) {
            try {
                GovernanceAttestationReads::citedPartAnswer(RegisterAttestationAnswer::unknown(1, $reason));
                $this->fail("an unlisted C-1 reason passed: '{$reason}'");
            } catch (AttestationAnswerUnexpected) {
                $this->addToAssertionCount(1);
            }
        }
    }

    // ---- GB-4: every PackageAttestationsOutcome case (M2) ------------------------------------------------------------

    public function test_every_gb4_outcome_case_is_mapped_and_the_case_count_is_pinned(): void
    {
        $answers = [
            'none' => PackageAttestationsAnswer::read(1000, 'pkg-001', []),
            'consistent' => PackageAttestationsAnswer::read(1000, 'pkg-001', [self::item('res-a'), self::item('res-b')]),
            'conflicting' => PackageAttestationsAnswer::read(1000, 'pkg-001', [self::item('res-a'), self::item('res-b', self::FP_OTHER)]),
            'unknown' => PackageAttestationsAnswer::unknown(1000, 'pkg-001', 'basis-not-established'),
        ];
        $expected = [
            'none' => static fn (PackageAttestationsList $l): bool => $l->isNone() && $l->attestations === [],
            'consistent' => static fn (PackageAttestationsList $l): bool => $l->isConsistent() && count($l->attestations) === 2,
            'conflicting' => static fn (PackageAttestationsList $l): bool => $l->isConflicting() && count($l->attestations) === 2,
            'unknown' => static fn (PackageAttestationsList $l): bool => $l->isUnknown() && $l->reason === 'basis-not-established',
        ];

        $this->assertCount(4, PackageAttestationsOutcome::cases(), 'GB-4 gained or lost an outcome: review the mapping (G4, M2)');
        foreach (PackageAttestationsOutcome::cases() as $case) {
            $this->assertArrayHasKey($case->value, $answers, "no mapping reviewed for GB-4 outcome {$case->value}");
            $this->assertSame($case, $answers[$case->value]->outcome);
            $this->assertTrue($expected[$case->value](GovernanceAttestationReads::packageAttestationsList($answers[$case->value])), "GB-4 {$case->value}");
        }
    }

    public function test_gb4_items_keep_their_order_fields_and_converted_days(): void
    {
        $list = GovernanceAttestationReads::packageAttestationsList(PackageAttestationsAnswer::read(1000, 'pkg-001', [
            self::item('res-a', self::FP_P, GovernanceDays::dayOf(2000, 2, 29)),
            self::item('res-b', self::FP_OTHER, GovernanceDays::dayOf(2026, 11, 30)),
        ]));

        $this->assertSame(['res-a', 'res-b'], array_map(static fn (AttestedPart $p): string => $p->resolutionRef, $list->attestations));
        $this->assertSame([self::FP_P, self::FP_OTHER], array_map(static fn (AttestedPart $p): string => $p->packageFingerprint, $list->attestations));
        $this->assertSame([[2000, 2, 29], [2000, 3, 1]], self::ymd($list->attestations[0]));
        $this->assertSame([[2026, 11, 30], [2026, 12, 1]], self::ymd($list->attestations[1]));
    }

    /**
     * Review F41-1 / condition C1 (D-474): every one of the ten values of a GB-4 item, each DISTINCT from every other, is
     * asserted on its own, so any swap between two of them (e.g. referenceDate ↔ validationVersion) turns this RED.
     * Slice 4.2 compares these fields with the stored package (Q-S5-10 (a)).
     */
    public function test_gb4_every_one_of_the_ten_item_values_is_carried_to_its_own_field(): void
    {
        $item = new PackageAttestation('res-F41', 'part-F41', 'pkg-F41', 'sha256:' . str_repeat('a', 64), 'snap-F41', 'sha256:' . str_repeat('b', 64),
            '2025-01-02', 'validation-v7', GovernanceDays::dayOf(2026, 3, 4), GovernanceDays::dayOf(2027, 5, 6));
        $strings = [$item->resolutionRef, $item->partRef, $item->package, $item->packageFingerprint, $item->snapshot, $item->snapshotFingerprint,
            $item->referenceDate, $item->validationVersion];
        $this->assertCount(8, array_unique($strings), 'the eight string inputs are mutually distinct');
        $this->assertNotSame($item->decisionDay, $item->effectiveDay);

        $p = GovernanceAttestationReads::packageAttestationsList(PackageAttestationsAnswer::read(1000, 'pkg-F41', [$item]))->attestations[0];

        $this->assertSame('res-F41', $p->resolutionRef);
        $this->assertSame('part-F41', $p->partRef);
        $this->assertSame('pkg-F41', $p->package);
        $this->assertSame('sha256:' . str_repeat('a', 64), $p->packageFingerprint);
        $this->assertSame('snap-F41', $p->snapshot);
        $this->assertSame('sha256:' . str_repeat('b', 64), $p->snapshotFingerprint);
        $this->assertSame('2025-01-02', $p->referenceDate);
        $this->assertSame('validation-v7', $p->validationVersion);
        $this->assertSame([2026, 3, 4], [$p->decisionDate->year(), $p->decisionDate->month(), $p->decisionDate->day()]);
        $this->assertSame([2027, 5, 6], [$p->effectiveDate->year(), $p->effectiveDate->month(), $p->effectiveDate->day()]);
    }

    public function test_gb4_only_the_two_listed_reasons_pass_any_other_fails_closed(): void
    {
        $this->assertSame('boundary-not-closed', GovernanceAttestationReads::packageAttestationsList(PackageAttestationsAnswer::unknown(null, 'pkg-001', 'boundary-not-closed'))->reason);

        foreach (['history-not-kept', 'not-found', ''] as $reason) {
            try {
                GovernanceAttestationReads::packageAttestationsList(PackageAttestationsAnswer::unknown(1, 'pkg-001', $reason));
                $this->fail("an unlisted GB-4 reason passed: '{$reason}'");
            } catch (AttestationAnswerUnexpected) {
                $this->addToAssertionCount(1);
            }
        }
    }

    // ---- days (plan §G test 10) --------------------------------------------------------------------------------------

    public function test_governance_days_become_the_same_calendar_dates_including_the_range_ends(): void
    {
        foreach ([[1, 1, 1], [1969, 12, 31], [1970, 1, 1], [2000, 2, 29], [2026, 11, 30], [9999, 12, 31]] as [$y, $m, $d]) {
            $day = GovernanceDays::dayOf($y, $m, $d);
            $p = GovernanceAttestationReads::citedPartAnswer(self::found($day, $day))->part;
            $this->assertSame([[$y, $m, $d], [$y, $m, $d]], self::ymd($p), "day {$day}");
        }
        $this->assertSame(0, GovernanceDays::dayOf(1, 1, 1), 'the lower range end is ordinal 0');
        $this->assertSame(3652058, GovernanceDays::dayOf(9999, 12, 31), 'the upper range end');
    }

    public function test_a_day_outside_the_range_propagates_and_becomes_no_answer(): void
    {
        foreach ([-1, 3652059] as $day) {
            try {
                GovernanceAttestationReads::citedPartAnswer(self::found($day, GovernanceDays::dayOf(2026, 11, 21)));
                $this->fail("day {$day} was converted");
            } catch (\InvalidArgumentException $e) {
                $this->assertNotInstanceOf(AttestationAnswerUnexpected::class, $e, 'GovernanceDays\'s own refusal propagates unchanged');
            }
        }
    }
}
