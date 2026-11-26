<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Domain\Organisational;

use App\Contexts\Governance\Domain\Organisational\ActiveUnits;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Governance\Domain\Organisational\CompetenceKind;
use App\Contexts\Governance\Domain\Organisational\Correction;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\EditorDesignation;
use App\Contexts\Governance\Domain\Organisational\PositionKind;
use App\Contexts\Governance\Domain\Organisational\GovernanceRuleViolation;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\Part;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Domain\Organisational\RuleCitation;
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * Governance S3-1a-3 (D-294; plan D-278 §5; accepted design D-157 GTS §3, §6.1; Governance completion §3):
 * - **Resolution**: an organ's decision with parts and a competence evaluation per part. **GD-1 / GC-5:** recorded
 *   once, never changed; no update or delete path.
 * - **D-12:** competence is evaluated on the **decision date**; the organ must be active then.
 * - **Asserted requires all four elements** (GTS §3): the provision cited in a rules document on file (version,
 *   fingerprint); the sitting; the recorder and their recording authority; the organ's attachment to a covering unit.
 * - **GC-8:** each part's `ruleRef` / `policyVersion` are retrievable for EVERY kind (worked out, asserted, gap
 *   declared, contradiction).
 * - **GC-7:** a correction fixes only the record, never what was decided (type, content, decider, outcome). A corrected
 *   citation creates a new evaluation alongside the original, which stays readable.
 */
final class ResolutionTest extends TestCase
{
    private const ORG = '11111111-1111-4111-8111-111111111111';
    private const ROOT = '0b1c3d5e-0000-5000-8000-000000000001';
    private const WARD = '0b1c3d5e-0000-5000-8000-000000000002';

    private static function root(): UnitRef
    {
        return UnitRef::of(self::ORG, self::ROOT);
    }

    private static function organ(int $from = 10): Organ
    {
        return Organ::establish(OrganId::fromString('central-committee'), TenantId::fromString(self::ORG), [self::root()], Day::of($from),
            Basis::registrarRecord('evidence:founding'), ActiveUnits::asAt(TenantId::fromString(self::ORG), Day::of($from), self::root()));
    }

    private static function sitting(int $day = 40): SittingRef
    {
        return SittingRef::of('sitting-7', Day::of($day), 'evidence:minutes-7');
    }

    private static function citation(string $article = 'art. 12'): RuleCitation
    {
        return RuleCitation::of($article, 'statutes-v3', 'sha256:abc');
    }

    private static function recorder(): PersonRef
    {
        return PersonRef::fromString('P-registrar');
    }

    private static function asserted(?UnitRef $attachment = null, ?SittingRef $sitting = null): CompetenceEvaluation
    {
        return CompetenceEvaluation::asserted(self::citation(), $sitting ?? self::sitting(), self::recorder(), PositionId::fromString('registrar'), $attachment ?? self::root());
    }

    private static function appoint(string $id = 'p-1', ?CompetenceEvaluation $evaluation = null): Part
    {
        return Part::of(PartId::fromString($id), PartType::Appoint, ['position' => 'chair', 'person' => 'P1'], Day::of(41), $evaluation ?? self::asserted());
    }

    /** @param list<Part> $parts */
    private static function record(array $parts, ?Organ $organ = null, int $decisionDay = 40, ?SittingRef $sitting = null): Resolution
    {
        return Resolution::record(ResolutionId::fromString('res-1'), TenantId::fromString(self::ORG), OrganId::fromString('central-committee'),
            $sitting ?? self::sitting(), Day::of($decisionDay), ['evidence:minutes-7'], self::recorder(), PositionId::fromString('registrar'), $parts,
            $organ ?? self::organ());
    }

    private static function assertViolation(Violation $expected, callable $act): void
    {
        try {
            $act();
        } catch (GovernanceRuleViolation $e) {
            self::assertSame($expected, $e->violation);

            return;
        }
        self::fail("expected {$expected->value}");
    }

    public function test_a_resolution_records_its_decider_sitting_date_recorder_and_parts(): void
    {
        $r = self::record([self::appoint()]);

        $this->assertSame(['res-1', 'central-committee', 'sitting-7', 40, 'P-registrar', 'registrar'],
            [$r->id()->value(), $r->decider()->value(), $r->sitting()->ref, $r->decisionDate()->ordinal(), $r->recorder()->value(), $r->recordingAuthority()->value()]);
        $this->assertSame(['evidence:minutes-7'], $r->procedureEvidence());
        $this->assertSame(PartType::Appoint, $r->part(PartId::fromString('p-1'))->type);
    }

    /** D-302 (A2.5): a part states what was decided. An empty part is refused; a part with content is kept as given. */
    public function test_a_part_states_what_was_decided(): void
    {
        $evaluation = CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', []);

        $part = Part::of(PartId::fromString('p-1'), PartType::Appoint, ['position' => 'chair'], Day::of(41), $evaluation);
        $this->assertSame(['position' => 'chair'], $part->content);

        $this->expectExceptionObject(new \InvalidArgumentException('A part states what was decided.'));
        Part::of(PartId::fromString('p-2'), PartType::Appoint, [], Day::of(41), $evaluation);
    }

    public function test_a_resolution_has_at_least_one_part_and_unique_part_ids(): void
    {
        self::assertViolation(Violation::ResolutionNeedsAPart, static fn () => self::record([]));
        self::assertViolation(Violation::DuplicatePart, static fn () => self::record([self::appoint('p-1'), self::appoint('p-1')]));
    }

    public function test_d12_the_deciding_organ_must_be_active_on_the_decision_date_and_be_the_decider(): void
    {
        self::assertViolation(Violation::OrganNotActive, static fn () => self::record([self::appoint()], self::organ(50), 40, self::sitting(40)));
        $other = Organ::establish(OrganId::fromString('another'), TenantId::fromString(self::ORG), [self::root()], Day::of(10),
            Basis::registrarRecord('e'), ActiveUnits::asAt(TenantId::fromString(self::ORG), Day::of(10), self::root()));
        self::assertViolation(Violation::WrongOrgan, static fn () => self::record([self::appoint()], $other));
    }

    public function test_asserted_needs_the_organs_attachment_to_a_covering_unit_on_the_decision_date(): void
    {
        self::assertViolation(Violation::AttachmentNotCovering, static fn () => self::record([self::appoint('p-1', self::asserted(UnitRef::of(self::ORG, self::WARD)))]));
    }

    public function test_asserted_names_the_resolutions_own_sitting_and_recorder(): void
    {
        self::assertViolation(Violation::SittingMismatch, static fn () => self::record([self::appoint('p-1', self::asserted(null, SittingRef::of('sitting-8', Day::of(40), 'evidence:m8')))]));
        $otherRecorder = CompetenceEvaluation::asserted(self::citation(), self::sitting(), PersonRef::fromString('P-someone'), PositionId::fromString('registrar'), self::root());
        self::assertViolation(Violation::RecorderMismatch, static fn () => self::record([self::appoint('p-1', $otherRecorder)]));
    }

    public function test_an_asserted_evaluation_cannot_exist_without_its_four_elements(): void
    {
        foreach ([
            static fn () => RuleCitation::of(' ', 'statutes-v3', 'sha256:abc'),
            static fn () => RuleCitation::of('art. 12', ' ', 'sha256:abc'),
            static fn () => RuleCitation::of('art. 12', 'statutes-v3', ' '),
            static fn () => SittingRef::of(' ', Day::of(40), 'evidence:m'),
            static fn () => SittingRef::of('s', Day::of(40), ' '),
        ] as $make) {
            try {
                $make();
                $this->fail('an element without content was accepted');
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    /** GC-8: the ruleRef and policyVersion of every competence-evaluation kind are retrievable, as recorded. */
    public function test_gc8_every_evaluation_kind_keeps_its_rule_reference_and_policy_version(): void
    {
        $kinds = [
            [CompetenceEvaluation::workedOut('art. 9 (2)', 'statutes-v3', ['quorum' => 'met']), CompetenceKind::WorkedOut, 'art. 9 (2)', 'statutes-v3', true],
            [self::asserted(), CompetenceKind::Asserted, 'art. 12', 'statutes-v3', true],
            [CompetenceEvaluation::gapDeclared('art. 30', 'statutes-v3', 'no provision on who appoints the treasurer'), CompetenceKind::GapDeclared, 'art. 30', 'statutes-v3', false],
            [CompetenceEvaluation::contradiction('art. 4 / art. 17', 'statutes-v3', 'two bodies named'), CompetenceKind::Contradiction, 'art. 4 / art. 17', 'statutes-v3', false],
        ];
        foreach ($kinds as [$evaluation, $kind, $ruleRef, $version, $authorising]) {
            $this->assertSame([$kind, $ruleRef, $version, $authorising], [$evaluation->kind, $evaluation->ruleRef(), $evaluation->policyVersion(), $evaluation->isAuthorising()]);
        }
        $this->assertSame(['quorum' => 'met'], $kinds[0][0]->conditions);
        $this->assertSame('no provision on who appoints the treasurer', $kinds[2][0]->diagnostic);
        $this->assertSame('sha256:abc', $kinds[1][0]->citation?->fingerprint);
    }

    public function test_gc8_the_evaluation_is_retrievable_per_part_as_recorded(): void
    {
        $r = self::record([self::appoint('p-1'), Part::of(PartId::fromString('p-2'), PartType::CreateOffice, ['position' => 'treasurer'], Day::of(41),
            CompetenceEvaluation::gapDeclared('art. 30', 'statutes-v3', 'silent'))]);

        $this->assertSame(['art. 12', 'statutes-v3'], [$r->part(PartId::fromString('p-1'))->evaluation->ruleRef(), $r->part(PartId::fromString('p-1'))->evaluation->policyVersion()]);
        $this->assertSame(['art. 30', 'statutes-v3'], [$r->part(PartId::fromString('p-2'))->evaluation->ruleRef(), $r->part(PartId::fromString('p-2'))->evaluation->policyVersion()]);
        self::assertViolation(Violation::PartNotFound, static fn () => $r->part(PartId::fromString('p-9')));
    }

    /** GD-1 / GC-5: no update or delete path exists for a Resolution, its parts or their evaluations. */
    public function test_gc5_a_resolution_its_parts_and_evaluations_are_immutable(): void
    {
        foreach ([Resolution::class, Part::class, CompetenceEvaluation::class, RuleCitation::class, SittingRef::class, Correction::class] as $class) {
            $reflection = new \ReflectionClass($class);
            $this->assertTrue($reflection->isReadOnly(), "$class is readonly");
            $this->assertTrue($reflection->isFinal(), "$class is final");
            foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                $this->assertDoesNotMatchRegularExpression('/^(set|update|delete|remove|change|edit|replace)/i', $method->getName(), "$class::{$method->getName()}");
            }
        }
    }

    /** GC-7: a correction fixes the record only; the original stays readable; a corrected citation adds an evaluation. */
    public function test_gc7_a_correction_fixes_the_record_and_keeps_the_original(): void
    {
        $r = self::record([self::appoint('p-1')]);
        $corrected = SittingRef::of('sitting-7', Day::of(39), 'evidence:minutes-7-corrected');

        $correction = $r->correct(\App\Contexts\Governance\Domain\Organisational\CorrectionId::fromString('c-1'), $corrected,
            [ 'p-1' => RuleCitation::of('art. 13', 'statutes-v3', 'sha256:abc') ], ['evidence:letter-of-the-secretary'], self::recorder(), PositionId::fromString('registrar'));

        $this->assertSame([39, 'evidence:minutes-7-corrected'], [$correction->correctedSitting?->date->ordinal(), $correction->correctedSitting?->evidenceRef]);
        $this->assertSame('art. 12', $r->part(PartId::fromString('p-1'))->evaluation->ruleRef(), 'the original is unchanged');
        $this->assertSame('art. 13', $correction->evaluationAlongside(PartId::fromString('p-1'))?->ruleRef(), 'a new evaluation alongside, never re-run in place');
        $this->assertSame(CompetenceKind::Asserted, $correction->evaluationAlongside(PartId::fromString('p-1'))?->kind);
        $this->assertTrue($correction->target->equals(ResolutionId::fromString('res-1')));
        $this->assertNull($correction->evaluationAlongside(PartId::fromString('p-2')));
    }

    public function test_gc7_a_correction_cannot_change_what_was_decided(): void
    {
        $r = self::record([self::appoint('p-1')]);
        $api = array_map(static fn (\ReflectionParameter $p) => $p->getName(), (new \ReflectionMethod(Resolution::class, 'correct'))->getParameters());

        $this->assertSame(['id', 'sitting', 'citations', 'evidence', 'recorder', 'recordingAuthority'], $api,
            'the type, content, effective date, decider and outcome of a part cannot be expressed in a correction');
        self::assertViolation(Violation::PartNotFound, static fn () => $r->correct(\App\Contexts\Governance\Domain\Organisational\CorrectionId::fromString('c-1'), null,
            ['p-9' => self::citation()], ['evidence:x'], self::recorder(), PositionId::fromString('registrar')));
        self::assertViolation(Violation::NothingToCorrect, static fn () => $r->correct(\App\Contexts\Governance\Domain\Organisational\CorrectionId::fromString('c-1'), null,
            [], ['evidence:x'], self::recorder(), PositionId::fromString('registrar')));
        self::assertViolation(Violation::CorrectionNeedsEvidence, static fn () => $r->correct(\App\Contexts\Governance\Domain\Organisational\CorrectionId::fromString('c-1'), self::sitting(),
            [], [], self::recorder(), PositionId::fromString('registrar')));
    }

    /** GC-7: a re-cited part keeps its evaluation KIND; only the citation (the record) changes, alongside the original. */
    public function test_gc7_a_re_cited_part_keeps_its_evaluation_kind(): void
    {
        $r = self::record([Part::of(PartId::fromString('p-1'), PartType::CreateOffice, ['position' => 'treasurer'], Day::of(41),
            CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', ['quorum' => 'met']))]);

        $correction = $r->correct(\App\Contexts\Governance\Domain\Organisational\CorrectionId::fromString('c-1'), null,
            ['p-1' => RuleCitation::of('art. 9 (1)', 'statutes-v4', 'sha256:def')], ['evidence:x'], self::recorder(), PositionId::fromString('registrar'));

        $alongside = $correction->evaluationAlongside(PartId::fromString('p-1'));
        $this->assertSame([CompetenceKind::WorkedOut, 'art. 9 (1)', 'statutes-v4', ['quorum' => 'met']], [$alongside?->kind, $alongside?->ruleRef(), $alongside?->policyVersion(), $alongside?->conditions]);
        $this->assertSame('art. 9', $r->part(PartId::fromString('p-1'))->evaluation->ruleRef(), 'the original is unchanged');
    }

    public function test_an_evaluation_names_a_real_rule_version_and_diagnostic(): void
    {
        foreach ([
            static fn () => CompetenceEvaluation::workedOut(' ', 'statutes-v3', []),
            static fn () => CompetenceEvaluation::workedOut('art. 9', ' ', []),
            static fn () => CompetenceEvaluation::gapDeclared('art. 30', 'statutes-v3', ' '),
            static fn () => \App\Contexts\Governance\Domain\Organisational\CorrectionId::fromString(' '),
        ] as $make) {
            try {
                $make();
                $this->fail('a blank element was accepted');
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_an_asserted_part_names_the_same_sitting_date_and_evidence(): void
    {
        self::assertViolation(Violation::SittingMismatch, static fn () => self::record([self::appoint('p-1', self::asserted(null, SittingRef::of('sitting-7', Day::of(39), 'evidence:minutes-7')))]));
        self::assertViolation(Violation::SittingMismatch, static fn () => self::record([self::appoint('p-1', self::asserted(null, SittingRef::of('sitting-7', Day::of(40), 'evidence:other')))]));
    }

    public function test_a_numeric_part_id_can_be_corrected(): void
    {
        $r = self::record([self::appoint('7')]);

        $correction = $r->correct(\App\Contexts\Governance\Domain\Organisational\CorrectionId::fromString('c-1'), null,
            ['7' => RuleCitation::of('art. 14', 'statutes-v3', 'sha256:abc')], ['evidence:x'], self::recorder(), PositionId::fromString('registrar'));

        $this->assertSame('art. 14', $correction->evaluationAlongside(PartId::fromString('7'))?->ruleRef());
    }

    /** Isolation (review finding 1, 2026-11-18): a Resolution is recorded only with an organ of its own organisation. */
    public function test_a_resolution_refuses_an_organ_of_another_organisation(): void
    {
        $other = '22222222-2222-4222-8222-222222222222';
        $unit = UnitRef::of($other, self::ROOT);
        $foreignOrgan = Organ::establish(OrganId::fromString('central-committee'), TenantId::fromString($other), [$unit], Day::of(10),
            Basis::registrarRecord('evidence:x'), ActiveUnits::asAt(TenantId::fromString($other), Day::of(10), $unit));
        $part = Part::of(PartId::fromString('p-1'), PartType::CreateOffice, ['position' => 'treasurer'], Day::of(41), CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', []));

        self::assertViolation(Violation::OtherOrganisation, static fn () => self::record([$part], $foreignOrgan));
    }

    private static function designateEditor(array $content): Part
    {
        return Part::of(PartId::fromString('p-ed'), PartType::DesignateEditor, $content, Day::of(41), self::asserted());
    }

    /** D-361: a designate-editor part states the person, the series and the unit, or it is not recorded. */
    public function test_d361_a_designate_editor_part_without_person_series_and_unit_is_refused(): void
    {
        foreach ([
            ['decided' => 'yes'],
            ['person' => 'P-asha', 'series' => 'bulletin'],
            ['person' => 'P-asha', 'series' => 'bulletin', 'unit' => ' '],
        ] as $content) {
            self::assertViolation(Violation::EditorDesignationIncomplete, static fn () => self::record([self::designateEditor($content)]));
        }
    }

    public function test_d361_a_complete_designation_is_recorded_and_says_whom_it_designates_to_which_office(): void
    {
        $resolution = self::record([self::designateEditor(['person' => 'P-asha', 'series' => 'bulletin', 'unit' => self::ROOT])]);
        $designation = EditorDesignation::fromPart($resolution->part(PartId::fromString('p-ed')));

        $rootEditor = PositionKind::newsletterEditor('bulletin', self::root());
        $this->assertNotNull($designation);
        $this->assertTrue($designation->designates(PersonRef::fromString('P-asha'), $rootEditor));
        $this->assertFalse($designation->designates(PersonRef::fromString('P-ravi'), $rootEditor), 'another person');
        $this->assertFalse($designation->designates(PersonRef::fromString('P-asha'), PositionKind::newsletterEditor('youth-letter', self::root())), 'another series');
        $this->assertFalse($designation->designates(PersonRef::fromString('P-asha'), PositionKind::newsletterEditor('bulletin', UnitRef::of(self::ORG, self::WARD))), 'another unit');
        $this->assertFalse($designation->designates(PersonRef::fromString('P-asha'), PositionKind::forumModerator('bulletin')), 'not an editor office');
    }

    public function test_d361_a_part_of_another_type_has_no_editor_designation(): void
    {
        $this->assertNull(EditorDesignation::fromPart(self::appoint()));
    }

    /** @return array<string, string> S-2a-1 (D-398): the six fields of a complete attestation */
    private static function attestationContent(): array
    {
        return [
            'package' => 'pkg-001',
            'packageFingerprint' => 'sha256:' . str_repeat('ab', 32),
            'referenceDate' => '2026-11-01',
            'snapshot' => 'snap-001',
            'snapshotFingerprint' => 'sha256:' . str_repeat('cd', 32),
            'validationVersion' => 'v1',
        ];
    }

    /** @param array<string, string> $content */
    private static function attest(array $content, string $id = 'p-att'): Part
    {
        return Part::of(PartId::fromString($id), PartType::AttestRegisterPackage, $content, Day::of(41), self::asserted());
    }

    /** S-2a-1 (D-400): an attest-register-package part with an incomplete or malformed attestation refuses the whole resolution. */
    public function test_s2a1_an_incomplete_attestation_refuses_the_whole_resolution(): void
    {
        $missing = self::attestationContent();
        unset($missing['snapshotFingerprint']);
        $malformed = self::attestationContent();
        $malformed['packageFingerprint'] = 'sha256:ABC';

        foreach ([['decided' => 'yes'], $missing, $malformed] as $content) {
            self::assertViolation(Violation::RegisterAttestationIncomplete, static fn () => self::record([self::appoint(), self::attest($content)]));
        }
    }

    public function test_s2a1_a_complete_attestation_is_recorded_and_reads_back(): void
    {
        $resolution = self::record([self::attest(self::attestationContent())]);
        $attestation = \App\Contexts\Governance\Domain\Organisational\RegisterAttestation::fromPart($resolution->part(PartId::fromString('p-att')));

        $this->assertNotNull($attestation);
        $this->assertSame('pkg-001', $attestation->package);
        $this->assertSame('snap-001', $attestation->snapshot);
    }

    public function test_s2a1_reconstitution_restores_a_stored_attest_part_without_re_checking_it(): void
    {
        // a part stored without the six fields (as a record from before this rule would be): history is restored, not judged
        $restored = Resolution::reconstitute(ResolutionId::fromString('res-old'), TenantId::fromString(self::ORG), OrganId::fromString('central-committee'),
            self::sitting(), Day::of(40), ['evidence:minutes-7'], self::recorder(), PositionId::fromString('registrar'), [self::attest(['decided' => 'yes'])]);

        $this->assertSame(PartType::AttestRegisterPackage, $restored->part(PartId::fromString('p-att'))->type);
        $this->assertNull(\App\Contexts\Governance\Domain\Organisational\RegisterAttestation::fromPart($restored->part(PartId::fromString('p-att'))));
    }

    public function test_s2a1_other_part_types_are_not_subject_to_the_attestation_check(): void
    {
        $this->assertCount(1, self::record([self::appoint()])->parts());
    }
}
