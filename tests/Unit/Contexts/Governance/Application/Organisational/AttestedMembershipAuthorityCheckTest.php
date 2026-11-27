<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\AttestedMembershipAuthorityCheck;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityVerdict;

/**
 * S-2a-2 C-2 (plan rev 6 §8 steps 9–16; D-355, D-403 … D-407): "does the cited attest part authorise recording attested
 * memberships for exactly (P, fP, V, fV) on day d?". The authority is the organ's part itself (D-355): no person,
 * no term, no search, no conflict detection (D-403).
 */
final class AttestedMembershipAuthorityCheckTest extends AttestationReadSideTestCase
{
    private function check(int $day = 41, string $org = self::ORG, string $resolution = 'res-1', string $part = 'p-att', string $package = self::PACKAGE,
        string $packageFp = self::PACKAGE_FP, string $snapshot = self::SNAPSHOT, string $snapshotFp = self::SNAPSHOT_FP): AuthorityAnswer
    {
        return (new AttestedMembershipAuthorityCheck($this->knowledge(), $this->resolutions()))
            ->check(self::t($org), $resolution, $part, $package, $packageFp, $snapshot, $snapshotFp, $day);
    }

    /** Step 9 (I-3): an unclosed boundary gives Unknown, never Authorised or NotAuthorised; nothing is read. */
    public function test_s2a2_an_unclosed_boundary_gives_unknown(): void
    {
        $this->record();
        $this->closed = false;

        $a = $this->check();

        $this->assertSame(AuthorityVerdict::Unknown, $a->verdict);
        $this->assertSame('boundary-not-closed', $a->reason);
        $this->assertSame(999, $a->closedThrough);
        $this->assertSame(0, $this->resolutionReads);
    }

    /** Step 10 (I-1, I-2): every not-found cause, another organisation's citation included, gives NotAuthorised `no-such-attestation`. */
    public function test_s2a2_every_not_found_cause_gives_not_authorised_no_such_attestation(): void
    {
        $this->record();
        $cases = [
            'an unknown resolution' => $this->check(resolution: 'res-404'),
            'a part not in the resolution' => $this->check(part: 'p-404'),
            "another organisation's citation" => $this->check(org: self::OTHER),
        ];
        $this->store = new \Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore();
        $this->record(type: \App\Contexts\Governance\Domain\Organisational\PartType::Appoint, content: ['position' => 'chair', 'person' => 'P-1']);
        $cases['a part of another type'] = $this->check();

        foreach ($cases as $case => $a) {
            $this->assertSame(AuthorityVerdict::NotAuthorised, $a->verdict, $case);
            $this->assertSame('no-such-attestation', $a->reason, $case);
            $this->assertSame(1_005, $a->closedThrough, $case);
            $this->assertNull($a->basisKind, $case . ': no basis is established (D-404)');
        }
    }

    /** @return iterable<string, array{array<string, string>}> */
    public static function oneSuppliedValueDiffers(): iterable
    {
        yield 'package' => [['package' => 'pkg-002']];
        yield 'package fingerprint' => [['packageFp' => self::SNAPSHOT_FP]];
        yield 'snapshot' => [['snapshot' => 'snap-002']];
        yield 'snapshot fingerprint' => [['snapshotFp' => self::PACKAGE_FP]];
    }

    /** Step 11 (I-5, D-397): any supplied value that differs from the cited part gives NotAuthorised `attestation-does-not-match`. */
    #[\PHPUnit\Framework\Attributes\DataProvider('oneSuppliedValueDiffers')]
    public function test_s2a2_a_mismatch_in_any_supplied_value_is_not_authorised(array $changed): void
    {
        $this->record();

        $a = $this->check(...$changed);

        $this->assertSame(AuthorityVerdict::NotAuthorised, $a->verdict);
        $this->assertSame('attestation-does-not-match', $a->reason);
        $this->assertNull($a->basisKind);
    }

    /** Step 12 (I-8; D-406 rules 3, 4): d must be on or after the effective day AND the decision day (inclusive). */
    public function test_s2a2_the_day_must_be_on_or_after_the_effective_day_and_the_decision_day(): void
    {
        $this->record(decisionDay: 40, effectiveOn: 41);
        $this->assertSame([AuthorityVerdict::NotAuthorised, 'part-not-yet-in-effect'], [$this->check(40)->verdict, $this->check(40)->reason]);
        $this->assertSame(AuthorityVerdict::Authorised, $this->check(41)->verdict, 'inclusive');

        $this->store = new \Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore();
        $this->record(decisionDay: 45, effectiveOn: 41);   // a retroactive part
        $this->assertSame([AuthorityVerdict::NotAuthorised, 'before-decision'], [$this->check(43)->verdict, $this->check(43)->reason]);
        $this->assertSame(AuthorityVerdict::Authorised, $this->check(45)->verdict, 'inclusive');
    }

    /** Step 12 (I-15; D-406 rules 5, 8): no Governance upper bound; a repeated question is Authorised again (only closedThrough may differ). */
    public function test_s2a2_no_upper_bound_and_repeated_questions_are_authorised_again(): void
    {
        $this->record();

        $this->assertSame(AuthorityVerdict::Authorised, $this->check(1_000_000)->verdict, 'rule 5: the consumer bounds d, not Governance');

        $first = get_object_vars($this->check(41));
        $second = get_object_vars($this->check(41));
        $this->assertSame(AuthorityVerdict::Authorised, $second['verdict']);
        unset($first['closedThrough'], $second['closedThrough']);
        $this->assertEquals($first, $second, 'rule 8: no lifecycle state; closedThrough is read afresh and may differ');
        $this->assertSame(3, $this->knowledgeCalls, 'the boundary is closed and read afresh on every one of the three questions');
    }

    /** Step 13 (I-6; D-398 TD-1, TD-2; D-406 rule 7): no reference-date comparison; no fingerprint computation. */
    public function test_s2a2_neither_the_reference_date_nor_any_hash_computation_affects_the_answer(): void
    {
        foreach (['2027-06-30' => 'a reference date after d', '1999-01-01' => 'a reference date before d'] as $referenceDate => $case) {
            $this->store = new \Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore();
            $this->record(content: self::attestation($referenceDate));
            $this->assertSame(AuthorityVerdict::Authorised, $this->check(41)->verdict, $case);
        }

        // a well-formed fingerprint that is the sha256 of nothing in particular: equal strings match; nothing is hashed
        $this->assertNotSame(self::PACKAGE_FP, 'sha256:' . hash('sha256', self::PACKAGE));
        $this->assertSame(AuthorityVerdict::Authorised, $this->check(41)->verdict);
    }

    /** Step 14 (I-7; D-300, D-405): worked out or asserted authorises; a declared gap is Unknown; a contradiction is NotAuthorised. */
    public function test_s2a2_competence_decides_the_verdict(): void
    {
        $this->record(self::workedOut());
        $workedOut = $this->check();
        $this->assertSame(AuthorityVerdict::Authorised, $workedOut->verdict);
        $this->assertNull($workedOut->ruleDocumentFingerprint, 'a worked-out evaluation has no rules-document fingerprint');

        $this->store = new \Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore();
        $this->record(self::asserted());
        $asserted = $this->check();
        $this->assertSame(AuthorityVerdict::Authorised, $asserted->verdict);
        $this->assertSame(self::RULE_FP, $asserted->ruleDocumentFingerprint);

        $this->store = new \Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore();
        $this->record(\App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation::gapDeclared('art. 9', 'statutes-v3', 'the statutes are silent on imports'));
        $gap = $this->check();
        $this->assertSame([AuthorityVerdict::Unknown, 'competence-undetermined'], [$gap->verdict, $gap->reason], 'D-405: never flattened to NotAuthorised');
        $this->assertNull($gap->basisKind);

        $this->store = new \Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryGovernanceStore();
        $this->record(\App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation::contradiction('art. 9', 'statutes-v3', 'art. 9 and art. 14 conflict'));
        $contradiction = $this->check();
        $this->assertSame([AuthorityVerdict::NotAuthorised, 'competence-not-established'], [$contradiction->verdict, $contradiction->reason]);
        $this->assertNull($contradiction->basisKind);
    }

    /** Step 15 (I-11, I-9; D-404; D-406 rules 1, 2): an organ-part answer explains itself, echoes d, and names no person. */
    public function test_s2a2_an_authorised_answer_carries_the_organ_part_fields_and_echoes_the_day(): void
    {
        $this->record(self::asserted());

        $a = $this->check(52);

        $this->assertSame(AuthorityVerdict::Authorised, $a->verdict);
        $this->assertNull($a->reason);
        $this->assertSame(\App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityBasisKind::OrganPart, $a->basisKind);
        $this->assertSame(1_005, $a->closedThrough);
        $this->assertSame(['res-1', 'p-att'], [$a->resolutionRef, $a->partRef]);
        $this->assertSame('board', $a->organRef);
        $this->assertSame(['asserted', 'art. 12', 'statutes-v4', self::RULE_FP], [$a->competenceKind, $a->ruleRef, $a->policyVersion, $a->ruleDocumentFingerprint]);
        $this->assertSame('art. 12 (statutes-v4)', $a->citation, 'derived: ruleRef (policyVersion)');
        $this->assertSame('sitting-1', $a->sittingRef);
        $this->assertSame(52, $a->day, 'rule 2: d is echoed (Membership evaluatedFor)');
        $this->assertSame([40, 41], [$a->decisionDay, $a->effectiveDay]);
        $this->assertNull($a->tenureRef, 'no term: the organ part itself is the authority (D-355)');
        $this->assertNull($a->positionRef, 'positionRef is never reused for the organ');
        $this->assertNothingWithheldIsExposed($a);
    }

    /**
     * IR-2 (I-9, D-407): the sitting's date is withheld. With a sitting held on day 38 and a decision taken on day 40,
     * `decisionDay` is the decision day, and the sitting's date appears in no field of the authority answer.
     */
    public function test_s2a2_the_authority_answer_reports_the_decision_day_never_the_sitting_date(): void
    {
        $this->record(decisionDay: 40, effectiveOn: 41, sittingDay: 38);

        $a = $this->check(41);

        $this->assertSame(AuthorityVerdict::Authorised, $a->verdict);
        $this->assertSame(40, $a->decisionDay);
        $this->assertNotContains(38, array_values(get_object_vars($a)), 'D-407: the sitting date (day 38) is never exposed');
    }

    /** Step 16 (I-4, D-357 fail-closed): unreadable stored attest content is never Authorised: Unknown `basis-not-established`. */
    public function test_s2a2_unreadable_stored_attestation_content_gives_unknown(): void
    {
        $this->storeMalformedAttestation();

        $a = $this->check();

        $this->assertSame([AuthorityVerdict::Unknown, 'basis-not-established'], [$a->verdict, $a->reason]);
        $this->assertNull($a->basisKind);
    }
}
