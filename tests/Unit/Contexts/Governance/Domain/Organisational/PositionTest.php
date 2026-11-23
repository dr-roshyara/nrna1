<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Domain\Organisational;

use App\Contexts\Governance\Domain\Organisational\ActiveUnits;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\GovernanceRuleViolation;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\PositionKind;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Domain\Organisational\TenureEnded;
use App\Contexts\Governance\Domain\Organisational\TenureEndReason;
use App\Contexts\Governance\Domain\Organisational\TenureId;
use App\Contexts\Governance\Domain\Organisational\TenureStarted;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * Governance S3-1a-2 (D-294; plan D-278 §5; accepted design D-157 GTS §6.1):
 * - **Position** with tenures: ordinary offices and **functional offices** (newsletter editor: series + unit scope;
 *   forum moderator: forum scope).
 * - **G-I1:** one holder at a time per exclusive office. A tenure exists only with a **Basis**.
 * - **D-24:** a seat is vacated only by a formal decision. The end of a membership is not a reason, and an ended tenure
 *   is never revived.
 * - **D-37:** death ends a tenure (the rules decide when; the Basis carries it).
 * - **D-66:** abolition ends an occupied tenure on its date when the rules are silent.
 * - **D-145:** a functional office and its tenures end with the organ.
 * - **G-I4 input:** who actually holds the office on a date.
 */
final class PositionTest extends TestCase
{
    private const ORG = '11111111-1111-4111-8111-111111111111';
    private const ROOT = '0b1c3d5e-0000-5000-8000-000000000001';

    private static function organ(int $from = 10): Organ
    {
        $root = UnitRef::of(self::ORG, self::ROOT);

        return Organ::establish(OrganId::fromString('central-committee'), TenantId::fromString(self::ORG), [$root], Day::of($from),
            Basis::registrarRecord('evidence:founding'), ActiveUnits::asAt(TenantId::fromString(self::ORG), Day::of($from), $root));
    }

    private static function decision(string $part = 'p-1'): Basis
    {
        return Basis::resolutionPart(ResolutionId::fromString('res-1'), PartId::fromString($part));
    }

    private static function chair(?Organ $organ = null, bool $exclusive = true, int $from = 10): Position
    {
        return Position::create(PositionId::fromString('chair'), PositionKind::ordinary('Chair'), $exclusive, Day::of($from), self::decision(), $organ ?? self::organ());
    }

    private static function person(string $p): PersonRef
    {
        return PersonRef::fromString($p);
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

    public function test_an_office_belongs_to_an_organ_active_on_its_creation_date(): void
    {
        self::assertViolation(Violation::OrganNotActive, static fn () => self::chair(self::organ(10), true, 9));
        $chair = self::chair();
        $this->assertTrue($chair->organ()->equals(OrganId::fromString('central-committee')));
        $this->assertSame(['chair', self::ORG, 'ordinary', 'Chair'], [$chair->id()->value(), $chair->organisation()->value(), $chair->kind()->kind, $chair->kind()->title]);
    }

    public function test_g_i4_the_actual_holder_on_a_date(): void
    {
        $chair = self::chair();
        $chair->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision(), null);

        $this->assertSame([], $chair->holdersAt(Day::of(19)));
        $this->assertEquals([self::person('P1')], $chair->holdersAt(Day::of(20)));
        $this->assertInstanceOf(TenureStarted::class, $chair->releaseEvents()[1]);
    }

    public function test_g_i1_an_exclusive_office_has_one_holder_at_a_time(): void
    {
        $chair = self::chair();
        $chair->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision(), Day::of(30));

        self::assertViolation(Violation::ExclusiveOfficeOccupied, static fn () => $chair->startTenure(TenureId::fromString('t-2'), self::person('P2'), Day::of(25), self::decision(), null));
        self::assertViolation(Violation::ExclusiveOfficeOccupied, static fn () => $chair->startTenure(TenureId::fromString('t-2'), self::person('P2'), Day::of(15), self::decision(), Day::of(21)));
        $chair->startTenure(TenureId::fromString('t-2'), self::person('P2'), Day::of(30), self::decision(), null);
        $this->assertEquals([self::person('P2')], $chair->holdersAt(Day::of(30)), 'adjacent terms do not overlap');
    }

    public function test_a_non_exclusive_office_has_several_holders(): void
    {
        $member = Position::create(PositionId::fromString('member'), PositionKind::ordinary('Committee member'), false, Day::of(10), self::decision(), self::organ());
        $member->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision(), null);
        $member->startTenure(TenureId::fromString('t-2'), self::person('P2'), Day::of(20), self::decision(), null);

        $this->assertEquals([self::person('P1'), self::person('P2')], $member->holdersAt(Day::of(20)));
    }

    public function test_a_tenure_is_never_empty_and_never_before_the_office(): void
    {
        self::assertViolation(Violation::EmptyTenure, static fn () => self::chair()->startTenure(TenureId::fromString('t'), self::person('P1'), Day::of(20), self::decision(), Day::of(20)));
        self::assertViolation(Violation::BeforeCreation, static fn () => self::chair()->startTenure(TenureId::fromString('t'), self::person('P1'), Day::of(9), self::decision(), null));
    }

    public function test_a_tenure_id_is_used_once(): void
    {
        $member = Position::create(PositionId::fromString('member'), PositionKind::ordinary('Member'), false, Day::of(10), self::decision(), self::organ());
        $member->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision(), null);

        self::assertViolation(Violation::DuplicateTenure, static fn () => $member->startTenure(TenureId::fromString('t-1'), self::person('P2'), Day::of(21), self::decision(), null));
    }

    public function test_d24_a_seat_is_vacated_by_a_formal_decision_and_never_revived(): void
    {
        $chair = self::chair();
        $chair->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision(), null);

        self::assertViolation(Violation::VacancyNeedsADecision, static fn () => $chair->endTenure(TenureId::fromString('t-1'), Day::of(40), TenureEndReason::VacatedByDecision, Basis::registrarRecord('evidence:x')));
        $chair->endTenure(TenureId::fromString('t-1'), Day::of(40), TenureEndReason::VacatedByDecision, self::decision('p-9'));

        $this->assertSame([], $chair->holdersAt(Day::of(40)));
        $this->assertEquals([self::person('P1')], $chair->holdersAt(Day::of(39)), 'history kept');
        self::assertViolation(Violation::TenureAlreadyEnded, static fn () => $chair->endTenure(TenureId::fromString('t-1'), Day::of(50), TenureEndReason::Resignation, self::decision()));
        $this->assertFalse(method_exists($chair, 'reopenTenure'), 'D-24: no path gives a seat back');
    }

    public function test_d37_resignation_death_and_expiry_end_a_tenure_with_their_basis(): void
    {
        foreach ([TenureEndReason::Resignation, TenureEndReason::Death, TenureEndReason::Expiry] as $reason) {
            $chair = self::chair();
            $chair->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision(), null);
            $chair->releaseEvents();

            $chair->endTenure(TenureId::fromString('t-1'), Day::of(40), $reason, Basis::registrarRecord('evidence:' . $reason->value));

            $ended = $chair->releaseEvents()[0];
            $this->assertInstanceOf(TenureEnded::class, $ended);
            $this->assertSame([$reason, 40], [$ended->reason, $ended->on->ordinal()]);
        }
    }

    public function test_a_tenure_cannot_end_before_it_starts_or_twice_be_missing(): void
    {
        $chair = self::chair();
        $chair->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision(), null);

        self::assertViolation(Violation::EmptyTenure, static fn () => $chair->endTenure(TenureId::fromString('t-1'), Day::of(20), TenureEndReason::Resignation, self::decision()));
        self::assertViolation(Violation::TenureNotFound, static fn () => $chair->endTenure(TenureId::fromString('t-9'), Day::of(30), TenureEndReason::Resignation, self::decision()));
    }

    public function test_d66_abolition_ends_an_occupied_tenure_on_its_date_when_the_rules_are_silent(): void
    {
        $chair = self::chair();
        $chair->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision(), null);
        $chair->releaseEvents();

        $chair->abolish(Day::of(50), self::decision('p-abolish'));

        $this->assertSame([], $chair->holdersAt(Day::of(50)));
        $events = $chair->releaseEvents();
        $this->assertSame([TenureEndReason::Abolition, 'rule-effect:D-66'], [$events[0]->reason, $events[0]->basis->toString()]);
        self::assertViolation(Violation::PositionAbolished, static fn () => $chair->startTenure(TenureId::fromString('t-2'), self::person('P2'), Day::of(51), self::decision(), null));
    }

    public function test_d145_a_functional_office_and_its_tenures_end_with_the_organ(): void
    {
        $organ = self::organ();
        $editor = Position::create(PositionId::fromString('editor'), PositionKind::newsletterEditor('series-1', UnitRef::of(self::ORG, self::ROOT)), true, Day::of(10), self::decision(), $organ);
        $editor->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision(), null);
        $editor->releaseEvents();

        self::assertViolation(Violation::OrganNotEnded, static fn () => $editor->organEnded($organ));
        $organ->end(Day::of(70), self::decision('p-end'));
        $editor->organEnded($organ);

        $this->assertEquals([self::person('P1')], $editor->holdersAt(Day::of(69)));
        $this->assertSame([], $editor->holdersAt(Day::of(70)));
        $this->assertTrue($editor->isAbolishedAt(Day::of(70)));
        $this->assertFalse($editor->isAbolishedAt(Day::of(69)), 'not before the organ ended');
        $events = $editor->releaseEvents();
        $this->assertInstanceOf(TenureEnded::class, $events[0], 'the tenure itself is ended, not only hidden');
        $this->assertSame([TenureEndReason::OrganEnded, 70, 'rule-effect:D-145'], [$events[0]->reason, $events[0]->on->ordinal(), $events[0]->basis->toString()]);
        self::assertViolation(Violation::PositionAbolished, static fn () => $editor->organEnded($organ));
        $root = UnitRef::of(self::ORG, self::ROOT);
        $other = Organ::establish(OrganId::fromString('another-committee'), TenantId::fromString(self::ORG), [$root], Day::of(10),
            Basis::registrarRecord('evidence:x'), ActiveUnits::asAt(TenantId::fromString(self::ORG), Day::of(10), $root));
        self::assertViolation(Violation::WrongOrgan, static fn () => $editor->organEnded($other));
    }

    public function test_functional_offices_carry_their_scope(): void
    {
        $editor = PositionKind::newsletterEditor('series-1', UnitRef::of(self::ORG, self::ROOT));
        $moderator = PositionKind::forumModerator('forum-7');

        $this->assertSame(['newsletter-editor', 'series-1', self::ROOT], [$editor->kind, $editor->seriesRef, $editor->unitScope?->unitId()]);
        $this->assertSame(['forum-moderator', 'forum-7'], [$moderator->kind, $moderator->forumRef]);
        $this->expectException(\InvalidArgumentException::class);
        PositionKind::forumModerator(' ');
    }

    public function test_a_tenure_past_its_own_end_cannot_be_ended_again_and_an_early_end_shortens_it(): void
    {
        $chair = self::chair();
        $chair->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision(), Day::of(30));

        self::assertViolation(Violation::TenureAlreadyEnded, static fn () => $chair->endTenure(TenureId::fromString('t-1'), Day::of(31), TenureEndReason::Resignation, self::decision()));
        $chair->endTenure(TenureId::fromString('t-1'), Day::of(25), TenureEndReason::Resignation, self::decision());
        $this->assertSame([], $chair->holdersAt(Day::of(26)), 'ended before its fixed term');
        $chair->startTenure(TenureId::fromString('t-2'), self::person('P2'), Day::of(25), self::decision(), null);
        $this->assertEquals([self::person('P2')], $chair->holdersAt(Day::of(26)), 'the seat is free from the early end');
    }

    public function test_abolition_leaves_ended_tenures_alone_and_happens_once_and_never_before_creation(): void
    {
        $member = Position::create(PositionId::fromString('member'), PositionKind::ordinary('Member'), false, Day::of(10), self::decision(), self::organ());
        $member->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision(), Day::of(30));
        $member->startTenure(TenureId::fromString('t-2'), self::person('P2'), Day::of(20), self::decision(), null);
        $member->releaseEvents();

        self::assertViolation(Violation::BeforeCreation, static fn () => $member->abolish(Day::of(9), self::decision()));
        $member->abolish(Day::of(50), self::decision('p-abolish'));

        $events = $member->releaseEvents();
        $this->assertCount(2, $events, 'only the open tenure ends, then the office');
        $this->assertSame('t-2', $events[0]->tenure->value());
        self::assertViolation(Violation::PositionAbolished, static fn () => $member->abolish(Day::of(60), self::decision()));
    }

    /** Isolation (review finding 2, 2026-11-18): an editor's unit scope belongs to the organ's own organisation. */
    public function test_an_editor_office_refuses_a_unit_scope_of_another_organisation(): void
    {
        $foreignUnit = UnitRef::of('22222222-2222-4222-8222-222222222222', self::ROOT);

        self::assertViolation(Violation::OtherOrganisation, static fn () => Position::create(PositionId::fromString('editor'),
            PositionKind::newsletterEditor('series-1', $foreignUnit), true, Day::of(10), self::decision(), self::organ()));
    }

    public function test_an_editor_scope_of_the_same_organisation_matches_whatever_the_letter_case(): void
    {
        $lettered = 'abcdef01-1111-4111-8111-111111111111';
        $unit = UnitRef::of($lettered, self::ROOT);
        $organ = Organ::establish(OrganId::fromString('c'), TenantId::fromString(strtoupper($lettered)), [$unit], Day::of(10),
            Basis::registrarRecord('evidence:x'), ActiveUnits::asAt(TenantId::fromString(strtoupper($lettered)), Day::of(10), $unit));

        $editor = Position::create(PositionId::fromString('editor'), PositionKind::newsletterEditor('series-1', $unit), true, Day::of(10), self::decision(), $organ);

        $this->assertSame('editor', $editor->id()->value());
    }

    /** F-R1 (F-01 re-review; Principal: Option A): the existing other-organisation refusal keeps its precedence over D-337. */
    public function test_f_r1_a_foreign_unit_scope_is_still_other_organisation_when_the_committee_has_ended(): void
    {
        $organ = self::organ(10);
        $organ->end(Day::of(30), self::decision());
        $foreign = PositionKind::newsletterEditor('series-1', UnitRef::of('22222222-2222-4222-8222-222222222222', '0b1c3d5e-0000-5000-8000-000000000009'));

        self::assertViolation(Violation::OtherOrganisation, static fn () => Position::create(PositionId::fromString('editor'), $foreign, true, Day::of(20), self::decision(), $organ));
        self::assertViolation(Violation::OrganEnded, static fn () => Position::create(PositionId::fromString('chair'), PositionKind::ordinary('Chair'), true, Day::of(20), self::decision(), $organ));
    }

    /** S3-1d-2, D-358: every term keeps its basis, so AuthorityCheck can explain and verify it. */
    public function test_d358_a_started_term_keeps_its_basis_and_a_rebuilt_one_too(): void
    {
        $chair = self::chair();
        $chair->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision('p-7'), null);

        $stored = $chair->storedTenures()[0];
        $this->assertEquals(self::decision('p-7'), $stored->basis);
        $this->assertSame('res-1', $stored->basis?->resolutionId()?->value());
        $this->assertSame('p-7', $stored->basis?->partId()?->value());

        $rebuilt = Position::reconstitute($chair->id(), $chair->organ(), $chair->organisation(), $chair->kind(), true, $chair->createdOn(), [$stored], null);
        $this->assertEquals(self::decision('p-7'), $rebuilt->storedTenures()[0]->basis);
    }

    public function test_d358_a_registrar_record_basis_has_no_resolution(): void
    {
        $basis = Basis::registrarRecord('evidence:congress-minutes');

        $this->assertNull($basis->resolutionId());
        $this->assertNull($basis->partId());
        $this->assertSame('evidence:congress-minutes', $basis->reference());
    }

    /** S3-1d-2: the term the actor holds on a day, if any (the office's own rule; the organ is checked by the caller). */
    public function test_term_held_by_finds_only_the_actors_own_term_in_force_on_the_day(): void
    {
        $chair = self::chair(null, false);
        $chair->startTenure(TenureId::fromString('t-1'), self::person('P1'), Day::of(20), self::decision(), Day::of(30));
        $chair->startTenure(TenureId::fromString('t-2'), self::person('P2'), Day::of(20), self::decision('p-2'), null);

        $this->assertSame('t-1', $chair->termHeldBy(self::person('P1'), Day::of(25))?->id->value());
        $this->assertNull($chair->termHeldBy(self::person('P1'), Day::of(19)), 'before the term');
        $this->assertNull($chair->termHeldBy(self::person('P1'), Day::of(30)), 'on the planned end');
        $this->assertNull($chair->termHeldBy(self::person('P3'), Day::of(25)), 'someone else');
        $chair->endTenure(TenureId::fromString('t-2'), Day::of(26), TenureEndReason::VacatedByDecision, self::decision('p-3'));
        $this->assertNull($chair->termHeldBy(self::person('P2'), Day::of(26)), 'ended by decision');
        $this->assertSame('t-2', $chair->termHeldBy(self::person('P2'), Day::of(25))?->id->value());
    }
}
