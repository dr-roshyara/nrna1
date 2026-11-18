<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\ApplicationRefusal;
use App\Contexts\Governance\Application\Organisational\AttachUnit;
use App\Contexts\Governance\Application\Organisational\AttachUnitHandler;
use App\Contexts\Governance\Application\Organisational\BasisInput;
use App\Contexts\Governance\Application\Organisational\CreatePosition;
use App\Contexts\Governance\Application\Organisational\CreatePositionHandler;
use App\Contexts\Governance\Application\Organisational\DetachUnit;
use App\Contexts\Governance\Application\Organisational\DetachUnitHandler;
use App\Contexts\Governance\Application\Organisational\EndOrgan;
use App\Contexts\Governance\Application\Organisational\EndOrganHandler;
use App\Contexts\Governance\Application\Organisational\EndTenure;
use App\Contexts\Governance\Application\Organisational\EndTenureHandler;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\EvaluationInput;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\PartInput;
use App\Contexts\Governance\Application\Organisational\PositionKindInput;
use App\Contexts\Governance\Application\Organisational\RecordResolution;
use App\Contexts\Governance\Application\Organisational\RecordResolutionHandler;
use App\Contexts\Governance\Application\Organisational\StartTenure;
use App\Contexts\Governance\Application\Organisational\StartTenureHandler;
use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Governance\Domain\Organisational\CompetenceKind;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\Part;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Tests\Unit\Contexts\Governance\Application\Organisational\Doubles\InMemoryFiledDocuments;

/**
 * S3-1b correction (D-302):
 * - **D-300 (F-1 A):** only a resolution part whose competence is worked out or asserted can be the basis of an action;
 *   a declared gap or a contradiction never authorises, and a refused act changes nothing.
 * - **D-301 (F-2 B):** a joint committee is detached from a unit, or ended, only on a competent resolution part;
 *   evidence alone is refused. A committee with one unit may still be recorded from evidence (D-148).
 */
final class CompetentBasisTest extends CommandTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        self::assertRecorded((new EstablishOrganHandler($this->store, $this->store, $this->units, $this->store, $this->authority))
            ->handle(new EstablishOrgan(self::ORG, 'joint', [self::ROOT, self::DISTRICT], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        self::assertRecorded((new EstablishOrganHandler($this->store, $this->store, $this->units, $this->store, $this->authority))
            ->handle(new EstablishOrgan(self::ORG, 'single', [self::ROOT], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        self::assertRecorded((new CreatePositionHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new CreatePosition(self::ORG, 'chair', 'single', PositionKindInput::ordinary('Chair'), true, 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        foreach (CompetenceKind::cases() as $kind) {
            $this->seedResolution($this->organ('joint'), 'r-' . $kind->value, 'p-1', PartType::EndTerm, 40, $kind);
        }
    }

    private static function part(CompetenceKind $kind): BasisInput
    {
        return BasisInput::resolutionPart('r-' . $kind->value, 'p-1');
    }

    private function detachJoint(BasisInput $basis): GovernanceOutcome
    {
        return (new DetachUnitHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new DetachUnit(self::ORG, 'joint', self::DISTRICT, 41, $basis, 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function endOrgan(string $organ, BasisInput $basis, int $on = 41): GovernanceOutcome
    {
        return (new EndOrganHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new EndOrgan(self::ORG, $organ, $on, $basis, 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function assertJointUnchanged(int $commits): void
    {
        $this->assertSame($commits, $this->store->commits, 'a refused act commits nothing');
        $this->assertNull($this->organ('joint')->endedOn());
        $this->assertCount(2, $this->organ('joint')->attachmentsAt(Day::of(41)));
    }

    // ── D-300 (F-1 A) ────────────────────────────────────────────────────────────────────────────────────────────────

    public function test_d300_worked_out_and_asserted_competence_are_a_basis(): void
    {
        self::assertRecorded($this->endOrgan('joint', self::part(CompetenceKind::WorkedOut)));

        $this->setUp();
        self::assertRecorded($this->endOrgan('joint', self::part(CompetenceKind::Asserted)));
    }

    public function test_d300_a_declared_gap_or_a_contradiction_never_authorises_and_changes_nothing(): void
    {
        foreach ([CompetenceKind::GapDeclared, CompetenceKind::Contradiction] as $kind) {
            $commits = $this->store->commits;

            $this->assertSame(ApplicationRefusal::CompetenceNotEstablished, $this->endOrgan('joint', self::part($kind))->refusal, $kind->value);
            $this->assertSame(ApplicationRefusal::CompetenceNotEstablished, $this->detachJoint(self::part($kind))->refusal, $kind->value);
            $this->assertJointUnchanged($commits);
        }
    }

    public function test_d300_applies_to_every_command_that_takes_a_resolution_basis(): void
    {
        self::assertRecorded((new StartTenureHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new StartTenure(self::ORG, 'chair', 't-1', 'P-1', 12, null, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        $gap = self::part(CompetenceKind::GapDeclared);
        $s = $this->store;
        $commands = [
            'establish' => fn () => (new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))->handle(new EstablishOrgan(self::ORG, 'c-new', [self::ROOT], 41, $gap, 'P-registrar', 'registrar', 200, $this->key())),
            'attach' => fn () => (new AttachUnitHandler($s, $s, $this->units, $s, $this->authority))->handle(new AttachUnit(self::ORG, 'single', self::DISTRICT, 41, $gap, 'P-registrar', 'registrar', 200, $this->key())),
            'detach' => fn () => (new DetachUnitHandler($s, $s, $s, $s, $this->authority))->handle(new DetachUnit(self::ORG, 'single', self::ROOT, 41, $gap, 'P-registrar', 'registrar', 200, $this->key())),
            'end-organ' => fn () => $this->endOrgan('single', $gap),
            'create' => fn () => (new CreatePositionHandler($s, $s, $s, $s, $this->authority))->handle(new CreatePosition(self::ORG, 'treasurer', 'single', PositionKindInput::ordinary('Treasurer'), true, 41, $gap, 'P-registrar', 'registrar', 200, $this->key())),
            'start' => fn () => (new StartTenureHandler($s, $s, $s, $s, $this->authority))->handle(new StartTenure(self::ORG, 'chair', 't-2', 'P-2', 60, null, $gap, 'P-registrar', 'registrar', 200, $this->key())),
            'end-term' => fn () => (new EndTenureHandler($s, $s, $s, $this->authority))->handle(new EndTenure(self::ORG, 'chair', 't-1', 41, 'vacated-by-decision', $gap, 'P-registrar', 'registrar', 200, $this->key())),
        ];
        $commits = $this->store->commits;
        foreach ($commands as $name => $command) {
            $this->assertSame(ApplicationRefusal::CompetenceNotEstablished, $command()->refusal, $name);
        }
        $this->assertSame($commits, $this->store->commits);
        $this->assertSame('P-1', $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair'))?->holdersAt(Day::of(41))[0]->value());
    }

    /** "Missing" and "unrecognised" evaluations cannot exist: a part requires one, and the kinds are a closed set. */
    public function test_d300_a_part_cannot_lack_an_evaluation_and_only_two_kinds_authorise(): void
    {
        $parameter = (new \ReflectionMethod(Part::class, 'of'))->getParameters()[4];
        $this->assertSame(['evaluation', CompetenceEvaluation::class, false], [$parameter->getName(), (string) $parameter->getType(), $parameter->allowsNull()]);
        $this->assertSame(['worked-out', 'asserted', 'gap-declared', 'contradiction'], array_map(static fn (CompetenceKind $k) => $k->value, CompetenceKind::cases()));
        $this->expectException(\ValueError::class);
        CompetenceKind::from('not-established');
    }

    // ── D-301 (F-2 B) ────────────────────────────────────────────────────────────────────────────────────────────────

    public function test_d301_a_joint_committee_is_detached_or_ended_on_a_competent_resolution(): void
    {
        self::assertRecorded($this->detachJoint(self::part(CompetenceKind::Asserted)));
        $this->assertSame([self::ROOT], array_map(static fn (UnitRef $u) => $u->unitId(), $this->organ('joint')->attachmentsAt(Day::of(41))));

        $this->setUp();
        self::assertRecorded($this->endOrgan('joint', self::part(CompetenceKind::WorkedOut)));
        $this->assertNotNull($this->organ('joint')->endedOn());
    }

    public function test_d301_evidence_alone_neither_detaches_nor_ends_a_joint_committee(): void
    {
        $commits = $this->store->commits;

        $this->assertSame(ApplicationRefusal::JointCommitteeNeedsAResolution, $this->detachJoint(self::evidence('evidence:letter'))->refusal);
        $this->assertSame(ApplicationRefusal::JointCommitteeNeedsAResolution, $this->endOrgan('joint', self::evidence('evidence:letter'))->refusal);
        $this->assertJointUnchanged($commits);
    }

    public function test_d301_a_missing_resolution_or_part_is_refused_and_changes_nothing(): void
    {
        $commits = $this->store->commits;

        $this->assertSame(ApplicationRefusal::UnknownResolution, $this->detachJoint(BasisInput::resolutionPart('r-none', 'p-1'))->refusal);
        self::assertRefusedBy(Violation::PartNotFound, $this->endOrgan('joint', BasisInput::resolutionPart('r-worked-out', 'p-none')));
        $this->assertJointUnchanged($commits);
    }

    public function test_d301_a_committee_with_one_unit_may_still_be_ended_from_evidence(): void
    {
        self::assertRecorded($this->endOrgan('single', self::evidence('evidence:minutes-congress')));
    }

    public function test_d301_jointness_is_judged_on_the_day_of_the_act(): void
    {
        self::assertRecorded($this->detachJoint(self::part(CompetenceKind::WorkedOut)));

        self::assertRecorded($this->endOrgan('joint', self::evidence('evidence:minutes'), 50));
    }

    // ── an empty resolution part (D-302) ─────────────────────────────────────────────────────────────────────────────

    public function test_an_empty_resolution_part_cannot_be_recorded_so_it_can_never_be_a_basis(): void
    {
        $documents = new InMemoryFiledDocuments();
        $commits = $this->store->commits;

        try {
            (new RecordResolutionHandler($this->store, $this->store, $documents, $this->store, $this->authority))->handle(new RecordResolution(self::ORG, 'r-empty', 'joint',
                'sitting-9', 41, 'evidence:minutes-9', 41, ['evidence:minutes-9'], [new PartInput('p-1', 'end-term', [], 41, EvaluationInput::workedOut('art. 9', 'statutes-v3', []))],
                'P-registrar', 'registrar', 200, $this->key()));
            $this->fail('an empty part was recorded');
        } catch (\InvalidArgumentException $e) {
            $this->assertSame('A part states what was decided.', $e->getMessage());
        }
        $this->assertSame($commits, $this->store->commits);
        $this->assertSame(ApplicationRefusal::UnknownResolution, $this->endOrgan('joint', BasisInput::resolutionPart('r-empty', 'p-1'))->refusal);
        $this->assertJointUnchanged($commits);
    }
}
