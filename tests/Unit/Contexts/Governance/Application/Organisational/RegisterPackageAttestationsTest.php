<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestationsAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestationsOutcome;
use App\Contexts\Governance\Application\Organisational\RegisterPackageAttestations;

/**
 * GB-4 (PBDIGIT-425; D-397, D-403, D-357, D-366, D-399, D-401, D-405, D-407; D-443): Governance's published read BY
 * PACKAGE. It closes the knowledge boundary once, then lists every recorded attestation of the package in this
 * organisation, with a verdict on the one decided conflict: the same package id with different package fingerprints.
 * Other differences are reported, not classified (Q-G2); every recorded attestation counts (Q-G3); unreadable
 * evidence fails closed. Synthetic data only.
 */
final class RegisterPackageAttestationsTest extends AttestationReadSideTestCase
{
    private const OTHER_FP = 'sha256:dddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd';

    private function list(string $package = self::PACKAGE, string $org = self::ORG): PackageAttestationsAnswer
    {
        return (new RegisterPackageAttestations($this->knowledge(), $this->resolutions()))->list(self::t($org), $package);
    }

    public function test_one_attestation_is_consistent_with_its_permitted_fields_only(): void
    {
        $this->record();

        $answer = $this->list();

        $this->assertSame(PackageAttestationsOutcome::Consistent, $answer->outcome);
        $this->assertNull($answer->reason);
        $this->assertSame(1_005, $answer->closedThrough);
        $this->assertCount(1, $answer->attestations);
        $a = $answer->attestations[0];
        $this->assertSame(['res-1', 'p-att', self::PACKAGE, self::PACKAGE_FP, self::SNAPSHOT, self::SNAPSHOT_FP, '2026-11-01', 'v1', 40, 41],
            [$a->resolutionRef, $a->partRef, $a->package, $a->packageFingerprint, $a->snapshot, $a->snapshotFingerprint, $a->referenceDate,
                $a->validationVersion, $a->decisionDay, $a->effectiveDay]);
        $this->assertNothingWithheldIsExposed($answer);
        $this->assertNothingWithheldIsExposed($a);
    }

    public function test_no_attestation_of_the_package_is_none(): void
    {
        $this->record();

        $answer = $this->list('pkg-other');

        $this->assertSame(PackageAttestationsOutcome::None, $answer->outcome);
        $this->assertSame([], $answer->attestations);
    }

    public function test_two_package_fingerprints_for_the_same_package_id_conflict_d397(): void
    {
        $this->record();
        $this->recordAttestation('res-2', override: ['packageFingerprint' => self::OTHER_FP], decisionDay: 45);

        $answer = $this->list();

        $this->assertSame(PackageAttestationsOutcome::Conflicting, $answer->outcome);
        $this->assertSame([self::PACKAGE_FP, self::OTHER_FP], array_map(static fn ($a) => $a->packageFingerprint, $answer->attestations), 'both listed');
    }

    public function test_three_attestations_with_two_fingerprints_conflict(): void
    {
        $this->record();
        $this->recordAttestation('res-2', decisionDay: 41);
        $this->recordAttestation('res-3', override: ['packageFingerprint' => self::OTHER_FP], decisionDay: 42);

        $this->assertSame(PackageAttestationsOutcome::Conflicting, $this->list()->outcome);
    }

    public function test_other_differences_and_duplicates_are_reported_but_not_a_conflict_qg2(): void
    {
        $this->record();
        $this->recordAttestation('res-2', override: ['snapshot' => 'snap-002', 'snapshotFingerprint' => self::OTHER_FP], decisionDay: 41);
        $this->recordAttestation('res-3', override: ['referenceDate' => '2026-10-01', 'validationVersion' => 'v2'], decisionDay: 42);
        $this->recordAttestation('res-4', decisionDay: 43);   // an identical duplicate in another resolution

        $answer = $this->list();

        $this->assertSame(PackageAttestationsOutcome::Consistent, $answer->outcome);
        $this->assertCount(4, $answer->attestations, 'every difference stays visible');
        $this->assertSame(['snap-001', 'snap-002', 'snap-001', 'snap-001'], array_map(static fn ($a) => $a->snapshot, $answer->attestations));
    }

    public function test_every_recorded_attestation_counts_whatever_its_effect_day_or_competence_qg3(): void
    {
        $this->record();
        $this->recordAttestation('res-2', override: ['packageFingerprint' => self::OTHER_FP], decisionDay: 41, effectiveOn: 9_999,
            evaluation: \App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation::gapDeclared('art. 9', 'statutes-v3', 'synthetic gap'));

        $this->assertSame(PackageAttestationsOutcome::Conflicting, $this->list()->outcome, 'not yet in effect and a competence gap still count');
    }

    public function test_an_unreadable_attestation_of_the_package_fails_closed_qg3(): void
    {
        $this->storeMalformedAttestation();

        $answer = $this->list();

        $this->assertSame(PackageAttestationsOutcome::Unknown, $answer->outcome);
        $this->assertSame('basis-not-established', $answer->reason, 'never none or consistent while one is unreadable');
        $this->assertSame([], $answer->attestations);
    }

    public function test_an_unclosed_boundary_is_unknown_and_nothing_is_read(): void
    {
        $this->record();
        $this->closed = false;

        $answer = $this->list();

        $this->assertSame(PackageAttestationsOutcome::Unknown, $answer->outcome);
        $this->assertSame('boundary-not-closed', $answer->reason, 'never a negative answer from an unclosed boundary (G-Q1 (d))');
        $this->assertSame(0, $this->resolutionReads);
    }

    public function test_the_boundary_is_closed_exactly_once(): void
    {
        $this->record();

        $this->list();

        $this->assertSame(1, $this->knowledgeCalls);
    }

    public function test_another_organisations_attestations_never_appear(): void
    {
        $this->record(org: self::OTHER);

        $this->assertSame(PackageAttestationsOutcome::None, $this->list()->outcome);
    }

    public function test_the_order_is_deterministic_by_decision_day_resolution_and_part_qg4(): void
    {
        $this->recordAttestation('res-b', decisionDay: 41);
        $this->recordAttestation('res-a', decisionDay: 41);
        $this->recordAttestation('res-c', decisionDay: 40);

        $this->assertSame(['res-c', 'res-a', 'res-b'], array_map(static fn ($a) => $a->resolutionRef, $this->list()->attestations));
    }

    /**
     * GB4-1 (independent review): C-1 and C-2 read a part's package as `(string) content['package']` (RegisterAttestation::
     * fromPart), so a package stored as the JSON number 123 IS package "123". The by-package read must see it exactly as
     * they do — otherwise a conflicting attestation stored that way is invisible and C-2 authorises (fail open).
     */
    public function test_a_package_stored_as_a_json_number_is_that_package_and_its_conflict_is_seen_gb4_1(): void
    {
        $this->recordAttestation('res-1', override: ['package' => '123'], decisionDay: 40);
        $this->recordAttestation('res-2', override: ['package' => 123, 'packageFingerprint' => self::OTHER_FP], decisionDay: 41);

        $answer = $this->list('123');

        $this->assertSame(PackageAttestationsOutcome::Conflicting, $answer->outcome);
        $this->assertSame(['res-1', 'res-2'], array_map(static fn ($a) => $a->resolutionRef, $answer->attestations));
        $this->assertSame(['123', '123'], array_map(static fn ($a) => $a->package, $answer->attestations), 'reported as C-1 reads it');
    }

    public function test_a_package_stored_as_a_boolean_is_read_as_c1_and_c2_read_it_gb4_1(): void
    {
        $this->recordAttestation('res-1', override: ['package' => '1'], decisionDay: 40);
        $this->recordAttestation('res-2', override: ['package' => true, 'packageFingerprint' => self::OTHER_FP], decisionDay: 41);

        $this->assertSame(PackageAttestationsOutcome::Conflicting, $this->list('1')->outcome, '(string) true is "1"');
    }

    /** GB4-8: ids are ordered byte-wise (strcmp), never numerically — "10" before "9", "1000" and "1e3" distinct and stable. */
    public function test_ids_are_ordered_byte_wise_never_numerically_gb4_8(): void
    {
        $this->recordAttestation('9', decisionDay: 40);
        $this->recordAttestation('10', decisionDay: 40);
        $this->recordAttestation('1e3', decisionDay: 41);
        $this->recordAttestation('1000', decisionDay: 41);

        $this->assertSame(['10', '9', '1000', '1e3'], array_map(static fn ($a) => $a->resolutionRef, $this->list()->attestations));
    }

    public function test_a_malformed_package_id_is_refused_before_any_read_d401(): void
    {
        foreach (['', str_repeat('p', 129), "pkg 001", "pkg\u{e9}"] as $package) {
            try {
                $this->list($package);
                $this->fail("'{$package}' accepted");
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
        $this->assertSame([0, 0], [$this->knowledgeCalls, $this->resolutionReads]);
    }
}
