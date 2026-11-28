<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\AttestedMembershipAuthorityCheck;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityVerdict;

/**
 * GB-4 (PBDIGIT-425; D-443 Q-G1 = A, §8a): C-2 also refuses when the cited part's package is in conflict — and it stays
 * ONE question with ONE close (D-366): the cited part and the package's attestations are both read within that one
 * closed boundary. Unreadable package evidence fails closed. Synthetic data only.
 */
final class AttestedMembershipConflictRefusalTest extends AttestationReadSideTestCase
{
    private const OTHER_FP = 'sha256:dddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd';

    private function check(int $day = 41): AuthorityAnswer
    {
        return (new AttestedMembershipAuthorityCheck($this->knowledge(), $this->resolutions()))
            ->check(self::t(), 'res-1', 'p-att', self::PACKAGE, self::PACKAGE_FP, self::SNAPSHOT, self::SNAPSHOT_FP, $day);
    }

    public function test_a_package_whose_fingerprints_conflict_is_not_authorised_with_conflicting_attestations(): void
    {
        $this->record();
        $this->recordAttestation('res-2', override: ['packageFingerprint' => self::OTHER_FP], decisionDay: 45);

        $answer = $this->check();

        $this->assertSame(AuthorityVerdict::NotAuthorised, $answer->verdict);
        $this->assertSame('conflicting-attestations', $answer->reason);
    }

    public function test_c2_closes_the_boundary_exactly_once_and_reads_both_within_it(): void
    {
        $this->record();
        $this->recordAttestation('res-2', decisionDay: 45);

        $answer = $this->check();

        $this->assertSame(AuthorityVerdict::Authorised, $answer->verdict, 'a consistent package still authorises');
        $this->assertSame(1, $this->knowledgeCalls, 'one question, one close (D-366)');
        $this->assertSame(2, $this->resolutionReads, 'the cited part, then the package — after that one close');
        $this->assertSame(1_005, $answer->closedThrough, 'the answer carries that one boundary');
    }

    public function test_an_unclosed_boundary_reads_nothing_at_all(): void
    {
        $this->record();
        $this->closed = false;

        $answer = $this->check();

        $this->assertSame(AuthorityVerdict::Unknown, $answer->verdict);
        $this->assertSame('boundary-not-closed', $answer->reason);
        $this->assertSame(0, $this->resolutionReads, 'no part read, no package read');
    }

    public function test_unreadable_evidence_of_the_same_package_fails_closed(): void
    {
        $this->record();
        // a second attestation of the same package that no longer reads (stored as found, never re-checked)
        $organ = $this->organ();
        $content = self::attestation();
        unset($content['snapshotFingerprint']);
        $this->commit(self::ORG, organs: [$organ], resolutions: [\App\Contexts\Governance\Domain\Organisational\Resolution::reconstitute(
            \App\Contexts\Governance\Domain\Organisational\ResolutionId::fromString('res-2'), self::t(), $organ->id(), self::sitting(45),
            \App\Contexts\Governance\Domain\Organisational\Day::of(45), ['evidence:procedure-1'],
            \App\Contexts\Governance\Domain\Organisational\PersonRef::fromString('P-registrar'),
            \App\Contexts\Governance\Domain\Organisational\PositionId::fromString('registrar'),
            [\App\Contexts\Governance\Domain\Organisational\Part::of(\App\Contexts\Governance\Domain\Organisational\PartId::fromString('p-att'),
                \App\Contexts\Governance\Domain\Organisational\PartType::AttestRegisterPackage, $content,
                \App\Contexts\Governance\Domain\Organisational\Day::of(46), self::workedOut())])]);

        $answer = $this->check();

        $this->assertSame(AuthorityVerdict::Unknown, $answer->verdict);
        $this->assertSame('basis-not-established', $answer->reason, 'never Authorised while package evidence cannot be read (D-357)');
    }

    public function test_other_differences_do_not_refuse_qg2(): void
    {
        $this->record();
        $this->recordAttestation('res-2', override: ['snapshot' => 'snap-002', 'referenceDate' => '2026-10-01'], decisionDay: 45);

        $this->assertSame(AuthorityVerdict::Authorised, $this->check()->verdict);
    }

    /** GB4-1: a conflicting attestation whose package is stored as a JSON number is still that package (as C-1 reads it). */
    public function test_a_conflict_stored_with_a_numeric_package_still_refuses_gb4_1(): void
    {
        $this->recordAttestation('res-1', override: ['package' => '123'], decisionDay: 40);
        $this->recordAttestation('res-2', override: ['package' => 123, 'packageFingerprint' => self::OTHER_FP], decisionDay: 41);

        $answer = (new AttestedMembershipAuthorityCheck($this->knowledge(), $this->resolutions()))
            ->check(self::t(), 'res-1', 'p-att', '123', self::PACKAGE_FP, self::SNAPSHOT, self::SNAPSHOT_FP, 41);

        $this->assertSame([AuthorityVerdict::NotAuthorised, 'conflicting-attestations'], [$answer->verdict, $answer->reason], 'never fail open');
    }

    /**
     * GB4-2 (plan §12 2a, last bullet): the public read and C-2 asked one after the other are two questions with two
     * closes; each answer carries its own closedThrough and stands alone — nothing merges or reuses the other's boundary.
     */
    public function test_the_public_read_and_c2_asked_in_turn_each_carry_their_own_boundary_gb4_2(): void
    {
        $this->record();
        $this->boundaryStep = 2;
        $knowledge = $this->knowledge();
        $resolutions = $this->resolutions();

        $listed = (new \App\Contexts\Governance\Application\Organisational\RegisterPackageAttestations($knowledge, $resolutions))->list(self::t(), self::PACKAGE);
        $checked = (new AttestedMembershipAuthorityCheck($knowledge, $resolutions))
            ->check(self::t(), 'res-1', 'p-att', self::PACKAGE, self::PACKAGE_FP, self::SNAPSHOT, self::SNAPSHOT_FP, 41);

        $this->assertSame([1_005, 1_007], [$listed->closedThrough, $checked->closedThrough], 'two questions, two boundaries');
        $this->assertSame(2, $this->knowledgeCalls, 'one close each; C-2 does not reuse the public read\'s boundary');
        $this->assertSame(AuthorityVerdict::Authorised, $checked->verdict);
    }

    public function test_c2_never_calls_the_public_package_read(): void
    {
        $source = (string) file_get_contents(dirname(__DIR__, 6) . '/app/Contexts/Governance/Application/Organisational/AttestedMembershipAuthorityCheck.php');
        $code = '';
        foreach (token_get_all($source) as $t) {
            $code .= is_array($t) ? (in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $t[1]) : $t;
        }

        $this->assertStringNotContainsString('RegisterPackageAttestations', $code, '§8a: the public read closes its own boundary; C-2 must not use it');
        $this->assertStringContainsString('PackageAttestationReader', $code, 'C-2 reads the package through the internal reader');
    }
}
