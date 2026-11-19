<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Domain\Organisational;

use App\Contexts\Governance\Domain\Organisational\ActiveUnits;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\FoundingRegistrar;
use App\Contexts\Governance\Domain\Organisational\GovernanceRuleViolation;
use App\Contexts\Governance\Domain\Organisational\InconsistentStoredRecord;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\Part;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\PositionKind;
use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Domain\Organisational\RuleCitation;
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Governance\Domain\Organisational\StoredAttachment;
use App\Contexts\Governance\Domain\Organisational\StoredTenure;
use App\Contexts\Governance\Domain\Organisational\TenureEndReason;
use App\Contexts\Governance\Domain\Organisational\TenureId;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * S3-1c step 1 (D-332, D-335): each aggregate is rebuilt from its stored facts, exactly, without re-running business
 * rules or asking another context. A rebuild checks only that the stored history is STRUCTURALLY consistent and
 * refuses an inconsistent one (InconsistentStoredRecord). A rebuilt aggregate raises no events and obeys its
 * invariants for every later act.
 */
final class ReconstitutionTest extends TestCase
{
    private const ORG = '11111111-1111-4111-8111-111111111111';
    private const OTHER_ORG = '22222222-2222-4222-8222-222222222222';
    private const ROOT = '0b1c3d5e-0000-5000-8000-000000000001';
    private const WARD = '0b1c3d5e-0000-5000-8000-000000000002';

    private static function org(): TenantId
    {
        return TenantId::fromString(self::ORG);
    }

    private static function unit(string $id, string $org = self::ORG): UnitRef
    {
        return UnitRef::of($org, $id);
    }

    private static function active(int $day, UnitRef ...$units): ActiveUnits
    {
        return ActiveUnits::asAt(self::org(), Day::of($day), ...$units);
    }

    private static function basis(): Basis
    {
        return Basis::registrarRecord('evidence:minutes');
    }

    private static function organ(): Organ
    {
        $organ = Organ::establish(OrganId::fromString('cc'), self::org(), [self::unit(self::ROOT)], Day::of(10), self::basis(), self::active(10, self::unit(self::ROOT)));
        $organ->attach(self::unit(self::WARD), Day::of(20), self::basis(), self::active(20, self::unit(self::ROOT), self::unit(self::WARD)));
        $organ->detach(self::unit(self::WARD), Day::of(30), self::basis());

        return $organ;
    }

    private static function rebuiltOrgan(Organ $o): Organ
    {
        return Organ::reconstitute($o->id(), $o->organisation(), $o->establishedOn(), $o->storedAttachments(), $o->endedOn());
    }

    private static function assertInconsistent(callable $rebuild, ?string $aggregate = null, ?string $reason = null): void
    {
        try {
            $rebuild();
        } catch (InconsistentStoredRecord $e) {
            if ($aggregate !== null) {
                self::assertSame($aggregate, $e->aggregate);
            }
            if ($reason !== null) {
                self::assertSame($reason, $e->reason);
                self::assertSame("inconsistent stored {$e->aggregate}: {$reason}", $e->getMessage());
            }

            return;
        }
        self::fail('expected InconsistentStoredRecord');
    }

    // ---------------------------------------------------------------- Organ

    public function test_an_organ_is_rebuilt_exactly_from_its_stored_attachments(): void
    {
        $original = self::organ();
        $rebuilt = self::rebuiltOrgan($original);

        foreach ([9, 10, 19, 20, 29, 30, 40] as $d) {
            $this->assertEquals($original->attachmentsAt(Day::of($d)), $rebuilt->attachmentsAt(Day::of($d)), "day {$d}");
            $this->assertSame($original->isActiveAt(Day::of($d)), $rebuilt->isActiveAt(Day::of($d)), "day {$d}");
        }
        $this->assertEquals($original->storedAttachments(), $rebuilt->storedAttachments());
        $this->assertSame([], $rebuilt->releaseEvents(), 'a rebuild raises no event');
    }

    public function test_a_rebuilt_organ_still_obeys_its_invariants(): void
    {
        $rebuilt = self::rebuiltOrgan(self::organ());

        try {
            $rebuilt->attach(self::unit(self::WARD), Day::of(15), self::basis(), self::active(15, self::unit(self::ROOT), self::unit(self::WARD)));
            $this->fail('expected the B-1 overlap refusal');
        } catch (GovernanceRuleViolation $e) {
            $this->assertSame(Violation::AttachmentPeriodOverlaps, $e->violation);
        }
        $rebuilt->detach(self::unit(self::ROOT), Day::of(40), self::basis());
        $this->assertSame(40, $rebuilt->endedOn()?->ordinal(), 'round 7 after a rebuild');
    }

    public function test_an_ended_organ_is_rebuilt_ended(): void
    {
        $original = self::organ();
        $original->detach(self::unit(self::ROOT), Day::of(50), self::basis());
        $rebuilt = self::rebuiltOrgan($original);

        $this->assertSame(50, $rebuilt->endedOn()?->ordinal());
        $this->assertFalse($rebuilt->isActiveAt(Day::of(50)));
    }

    /** @return array<string, array{list<StoredAttachment>, ?int, string}> */
    public static function inconsistentOrganHistories(): array
    {
        $root = self::unit(self::ROOT);
        $ward = self::unit(self::WARD);

        return [
            'no attachment'                 => [[], null, 'no attachment (G-I7)'],
            'a unit of another organisation' => [[new StoredAttachment(self::unit(self::ROOT, self::OTHER_ORG), Day::of(10), null)], null, 'a unit of another organisation'],
            'before establishment'          => [[new StoredAttachment($root, Day::of(5), null)], null, 'an attachment before establishment'],
            'an empty period'               => [[new StoredAttachment($root, Day::of(10), null), new StoredAttachment($ward, Day::of(20), Day::of(20))], null, 'an empty attachment period'],
            'overlapping periods (B-1)'     => [[new StoredAttachment($root, Day::of(10), null), new StoredAttachment($root, Day::of(15), null)], null, 'overlapping periods of one unit (B-1)'],
            'a period inside a closed one'  => [[new StoredAttachment($root, Day::of(10), Day::of(30)), new StoredAttachment($root, Day::of(20), Day::of(25))], null, 'overlapping periods of one unit (B-1)'],
            'an earlier open period listed later' => [[new StoredAttachment($root, Day::of(20), Day::of(30)), new StoredAttachment($root, Day::of(10), null)], null, 'overlapping periods of one unit (B-1)'],
            'an attachment after the end'   => [[new StoredAttachment($root, Day::of(10), Day::of(30)), new StoredAttachment($ward, Day::of(40), null)], 30, 'an attachment after the end'],
            'ended before establishment'    => [[new StoredAttachment($root, Day::of(10), null)], 5, 'ended before establishment'],
        ];
    }

    /** @param list<StoredAttachment> $attachments */
    #[DataProvider('inconsistentOrganHistories')]
    public function test_an_inconsistent_organ_history_is_refused(array $attachments, ?int $endedOn, string $reason): void
    {
        self::assertInconsistent(static fn () => Organ::reconstitute(OrganId::fromString('cc'), self::org(), Day::of(10), $attachments,
            $endedOn === null ? null : Day::of($endedOn)), 'organ cc', $reason);
    }

    public function test_consistent_boundaries_are_rebuilt(): void
    {
        $root = self::unit(self::ROOT);
        // touching periods of one unit; a closed earlier period listed after the later one; an upper-case organisation id
        $touching = Organ::reconstitute(OrganId::fromString('cc'), self::org(), Day::of(10),
            [new StoredAttachment($root, Day::of(10), Day::of(20)), new StoredAttachment($root, Day::of(20), null)], null);
        $reordered = Organ::reconstitute(OrganId::fromString('cc'), self::org(), Day::of(10),
            [new StoredAttachment($root, Day::of(20), null), new StoredAttachment($root, Day::of(10), Day::of(20))], null);
        $upper = Organ::reconstitute(OrganId::fromString('cc'), TenantId::fromString(strtoupper('abcdef01-1111-4111-8111-111111111111')), Day::of(10),
            [new StoredAttachment(self::unit(self::ROOT, 'abcdef01-1111-4111-8111-111111111111'), Day::of(10), null)], null);

        $this->assertCount(1, $touching->attachmentsAt(Day::of(20)));
        $this->assertCount(1, $reordered->attachmentsAt(Day::of(15)));
        $this->assertTrue($upper->isActiveAt(Day::of(10)));
    }

    // ------------------------------------------------------------- Position

    private static function position(): Position
    {
        $position = Position::create(PositionId::fromString('chair'), PositionKind::ordinary('Chair'), true, Day::of(10), self::basis(), self::organ());
        $position->startTenure(TenureId::fromString('t1'), PersonRef::fromString('P-1'), Day::of(11), self::basis(), Day::of(40));
        $position->endTenure(TenureId::fromString('t1'), Day::of(20), TenureEndReason::Resignation, self::basis());
        $position->startTenure(TenureId::fromString('t2'), PersonRef::fromString('P-2'), Day::of(20), self::basis(), null);

        return $position;
    }

    private static function rebuiltPosition(Position $p): Position
    {
        return Position::reconstitute($p->id(), $p->organ(), $p->organisation(), $p->kind(), $p->isExclusive(), $p->createdOn(),
            $p->storedTenures(), $p->abolishedOn());
    }

    public function test_a_position_is_rebuilt_exactly_with_its_tenure_history(): void
    {
        $original = self::position();
        $rebuilt = self::rebuiltPosition($original);

        foreach ([10, 11, 19, 20, 39, 40, 60] as $d) {
            $this->assertEquals($original->holdersAt(Day::of($d)), $rebuilt->holdersAt(Day::of($d)), "day {$d}");
        }
        $this->assertEquals($original->storedTenures(), $rebuilt->storedTenures());
        $this->assertEquals($original->kind(), $rebuilt->kind());
        $this->assertSame([], $rebuilt->releaseEvents());
    }

    public function test_a_rebuilt_exclusive_office_still_has_one_holder(): void
    {
        $rebuilt = self::rebuiltPosition(self::position());

        try {
            $rebuilt->startTenure(TenureId::fromString('t3'), PersonRef::fromString('P-3'), Day::of(30), self::basis(), null);
            $this->fail('expected G-I1');
        } catch (GovernanceRuleViolation $e) {
            $this->assertSame(Violation::ExclusiveOfficeOccupied, $e->violation);
        }
    }

    public function test_an_abolished_position_is_rebuilt_abolished(): void
    {
        $original = self::position();
        $original->abolish(Day::of(50), self::basis());
        $rebuilt = self::rebuiltPosition($original);

        $this->assertTrue($rebuilt->isAbolishedAt(Day::of(50)));
        $this->assertSame([], $rebuilt->holdersAt(Day::of(50)));
    }

    /** @return array<string, array{list<StoredTenure>, bool, ?int, string}> */
    public static function inconsistentPositionHistories(): array
    {
        $p1 = PersonRef::fromString('P-1');
        $p2 = PersonRef::fromString('P-2');

        return [
            'a tenure before creation'          => [[new StoredTenure(TenureId::fromString('t1'), $p1, Day::of(5), null, null)], true, null, 'a tenure before creation'],
            'an empty tenure'                   => [[new StoredTenure(TenureId::fromString('t1'), $p1, Day::of(20), Day::of(20), null)], true, null, 'an empty tenure'],
            'ended on its first day'            => [[new StoredTenure(TenureId::fromString('t1'), $p1, Day::of(20), null, Day::of(20))], true, null, 'an empty tenure'],
            'a duplicate tenure id'             => [[new StoredTenure(TenureId::fromString('t1'), $p1, Day::of(11), Day::of(15), null), new StoredTenure(TenureId::fromString('t1'), $p2, Day::of(20), null, null)], false, null, 'a duplicate tenure id'],
            'two holders of an exclusive office' => [[new StoredTenure(TenureId::fromString('t1'), $p1, Day::of(11), null, null), new StoredTenure(TenureId::fromString('t2'), $p2, Day::of(15), null, null)], true, null, 'two holders of an exclusive office (G-I1)'],
            'abolished before creation'         => [[], true, 5, 'abolished before creation'],
            'a tenure open after abolition'     => [[new StoredTenure(TenureId::fromString('t1'), $p1, Day::of(11), null, null)], true, 30, 'a tenure open after abolition'],
        ];
    }

    /** @param list<StoredTenure> $tenures */
    #[DataProvider('inconsistentPositionHistories')]
    public function test_an_inconsistent_position_history_is_refused(array $tenures, bool $exclusive, ?int $abolishedOn, string $reason): void
    {
        self::assertInconsistent(static fn () => Position::reconstitute(PositionId::fromString('chair'), OrganId::fromString('cc'), self::org(),
            PositionKind::ordinary('Chair'), $exclusive, Day::of(10), $tenures, $abolishedOn === null ? null : Day::of($abolishedOn)), 'position chair', $reason);
    }

    public function test_a_unit_scope_of_another_organisation_is_refused_and_case_is_ignored(): void
    {
        $lettered = 'abcdef01-1111-4111-8111-111111111111';
        self::assertInconsistent(static fn () => Position::reconstitute(PositionId::fromString('editor'), OrganId::fromString('cc'), self::org(),
            PositionKind::newsletterEditor('series-1', self::unit(self::ROOT, self::OTHER_ORG)), true, Day::of(10), [], null), 'position editor', 'a unit scope of another organisation');

        $p = Position::reconstitute(PositionId::fromString('editor'), OrganId::fromString('cc'), TenantId::fromString(strtoupper($lettered)),
            PositionKind::newsletterEditor('series-1', self::unit(self::ROOT, $lettered)), true, Day::of(10), [], null);
        $this->assertSame('series-1', $p->kind()->seriesRef);
    }

    /** PHP turns the array key '1' into the integer 1: a numeric tenure id must still round-trip as a string. */
    public function test_a_numeric_tenure_id_round_trips(): void
    {
        $p = Position::reconstitute(PositionId::fromString('chair'), OrganId::fromString('cc'), self::org(), PositionKind::ordinary('Chair'), true, Day::of(10),
            [new StoredTenure(TenureId::fromString('1'), PersonRef::fromString('P-1'), Day::of(11), null, null)], null);

        $this->assertSame('1', $p->storedTenures()[0]->id->value());
    }

    public function test_two_holders_of_a_non_exclusive_office_are_consistent(): void
    {
        $p = Position::reconstitute(PositionId::fromString('member'), OrganId::fromString('cc'), self::org(), PositionKind::ordinary('Member'), false, Day::of(10), [
            new StoredTenure(TenureId::fromString('t1'), PersonRef::fromString('P-1'), Day::of(11), null, null),
            new StoredTenure(TenureId::fromString('t2'), PersonRef::fromString('P-2'), Day::of(15), null, null),
        ], null);

        $this->assertCount(2, $p->holdersAt(Day::of(20)));
    }

    // ----------------------------------------------------------- Resolution

    private static function part(string $id = 'p1'): Part
    {
        return Part::of(PartId::fromString($id), PartType::Appoint, ['office' => 'chair'], Day::of(12), CompetenceEvaluation::workedOut('statute-7', 'v1', ['quorum' => 'met']));
    }

    public function test_a_resolution_is_rebuilt_exactly(): void
    {
        $original = Resolution::record(ResolutionId::fromString('r1'), self::org(), OrganId::fromString('cc'), SittingRef::of('s-1', Day::of(12), 'evidence:minutes'),
            Day::of(12), ['evidence:quorum'], PersonRef::fromString('P-rec'), PositionId::fromString('registrar'), [self::part()], self::organ());

        $rebuilt = Resolution::reconstitute($original->id(), $original->organisation(), $original->decider(), $original->sitting(), $original->decisionDate(),
            $original->procedureEvidence(), $original->recorder(), $original->recordingAuthority(), $original->parts());

        $this->assertEquals($original, $rebuilt);
        $this->assertEquals($original->recordedEvent(), $rebuilt->recordedEvent());
    }

    public function test_an_inconsistent_resolution_is_refused(): void
    {
        $args = static fn (array $parts, string $sitting = 's-1'): array => [ResolutionId::fromString('r1'), self::org(), OrganId::fromString('cc'),
            SittingRef::of($sitting, Day::of(12), 'evidence:minutes'), Day::of(12), [], PersonRef::fromString('P-rec'), PositionId::fromString('registrar'), $parts];
        $asserted = Part::of(PartId::fromString('p2'), PartType::Appoint, ['office' => 'chair'], Day::of(12), CompetenceEvaluation::asserted(
            RuleCitation::of('art-3', 'v1', 'sha'), SittingRef::of('s-OTHER', Day::of(12), 'evidence:minutes'), PersonRef::fromString('P-rec'),
            PositionId::fromString('registrar'), self::unit(self::ROOT)));

        $otherRecorder = Part::of(PartId::fromString('p3'), PartType::Appoint, ['office' => 'chair'], Day::of(12), CompetenceEvaluation::asserted(
            RuleCitation::of('art-3', 'v1', 'sha'), SittingRef::of('s-1', Day::of(12), 'evidence:minutes'), PersonRef::fromString('P-OTHER'),
            PositionId::fromString('registrar'), self::unit(self::ROOT)));
        $consistent = Part::of(PartId::fromString('p4'), PartType::Appoint, ['office' => 'chair'], Day::of(12), CompetenceEvaluation::asserted(
            RuleCitation::of('art-3', 'v1', 'sha'), SittingRef::of('s-1', Day::of(12), 'evidence:minutes'), PersonRef::fromString('P-rec'),
            PositionId::fromString('registrar'), self::unit(self::ROOT)));

        self::assertInconsistent(static fn () => Resolution::reconstitute(...$args([])), 'resolution r1', 'no part');
        self::assertInconsistent(static fn () => Resolution::reconstitute(...$args([self::part('p1'), self::part('p1')])), 'resolution r1', 'a duplicate part id');
        self::assertInconsistent(static fn () => Resolution::reconstitute(...$args([$asserted])), 'resolution r1', 'an asserted part naming another sitting or recorder');
        self::assertInconsistent(static fn () => Resolution::reconstitute(...$args([$otherRecorder])), 'resolution r1', 'an asserted part naming another sitting or recorder');
        $this->assertSame('p4', Resolution::reconstitute(...$args([$consistent]))->parts()[0]->id->value(), 'a consistent asserted part');
    }

    // ---------------------------------------------------- FoundingRegistrar

    public function test_a_founding_registrar_is_rebuilt_exactly_and_an_incomplete_one_is_refused(): void
    {
        $original = FoundingRegistrar::recordFromEvidence(self::org(), PositionId::fromString('registrar'), PersonRef::fromString('P-1'), Day::of(1), 'doc:statutes', 'doc:naming');

        $this->assertEquals($original, FoundingRegistrar::reconstitute(self::org(), PositionId::fromString('registrar'), PersonRef::fromString('P-1'), Day::of(1), 'doc:statutes', 'doc:naming'));
        self::assertInconsistent(static fn () => FoundingRegistrar::reconstitute(self::org(), PositionId::fromString('registrar'), PersonRef::fromString('P-1'), Day::of(1), ' ', 'doc:naming'), 'founding registrar');
    }
}
