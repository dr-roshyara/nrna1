<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Domain\Organisational;

use App\Contexts\Governance\Domain\Organisational\ActiveUnits;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\GovernanceRuleViolation;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganAttachmentChanged;
use App\Contexts\Governance\Domain\Organisational\OrganEnded;
use App\Contexts\Governance\Domain\Organisational\OrganEstablished;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * Governance S3-1a (D-294; plan D-278 §5; accepted design D-157 GTS §6.1, round 7):
 * - **Organ**: a committee attached to at least one unit **active on the date** (G-I7). Units are Organisation's,
 *   referenced as `UnitRef` (D-276, D-280); Governance never creates them. The answer of `UnitsAsAt` is passed in as
 *   `ActiveUnits` by the application layer (S3-1b).
 * - Detaching the last unit ends the committee (round 7).
 * - D-145: a committee ends with its unit when nothing else is said.
 * Day ordinals are organisation-local dates.
 */
final class OrganTest extends TestCase
{
    private const ORG = '11111111-1111-4111-8111-111111111111';
    private const OTHER_ORG = '22222222-2222-4222-8222-222222222222';
    private const ROOT = '0b1c3d5e-0000-5000-8000-000000000001';
    private const WARD = '0b1c3d5e-0000-5000-8000-000000000002';

    private static function unit(string $id, string $org = self::ORG): UnitRef
    {
        return UnitRef::of($org, $id);
    }

    private static function active(int $day, UnitRef ...$units): ActiveUnits
    {
        return ActiveUnits::asAt(TenantId::fromString(self::ORG), Day::of($day), ...$units);
    }

    private static function basis(): Basis
    {
        return Basis::registrarRecord('evidence:founding-minutes');
    }

    private static function organ(int $from = 10): Organ
    {
        return Organ::establish(OrganId::fromString('central-committee'), TenantId::fromString(self::ORG), [self::unit(self::ROOT)],
            Day::of($from), self::basis(), self::active($from, self::unit(self::ROOT)));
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

    public function test_an_organ_is_established_attached_to_an_active_unit(): void
    {
        $organ = self::organ(10);

        $this->assertFalse($organ->isActiveAt(Day::of(9)), 'not before its establishment');
        $this->assertTrue($organ->isActiveAt(Day::of(10)));
        $this->assertEquals([self::unit(self::ROOT)], $organ->attachmentsAt(Day::of(10)));
        $this->assertInstanceOf(OrganEstablished::class, $organ->releaseEvents()[0]);
    }

    public function test_g_i7_an_organ_needs_at_least_one_unit(): void
    {
        self::assertViolation(Violation::OrganNeedsAUnit, static fn () => Organ::establish(OrganId::fromString('c'), TenantId::fromString(self::ORG), [],
            Day::of(10), self::basis(), self::active(10, self::unit(self::ROOT))));
    }

    public function test_g_i7_a_unit_not_active_on_the_date_is_refused(): void
    {
        self::assertViolation(Violation::UnitNotActive, static fn () => Organ::establish(OrganId::fromString('c'), TenantId::fromString(self::ORG), [self::unit(self::WARD)],
            Day::of(10), self::basis(), self::active(10, self::unit(self::ROOT))));
    }

    public function test_a_unit_of_another_organisation_is_refused(): void
    {
        self::assertViolation(Violation::OtherOrganisation, static fn () => Organ::establish(OrganId::fromString('c'), TenantId::fromString(self::ORG), [self::unit(self::ROOT, self::OTHER_ORG)],
            Day::of(10), self::basis(), self::active(10, self::unit(self::ROOT))));
    }

    public function test_the_active_units_answer_must_be_for_the_same_date_and_organisation(): void
    {
        self::assertViolation(Violation::ActiveUnitsMismatch, static fn () => Organ::establish(OrganId::fromString('c'), TenantId::fromString(self::ORG), [self::unit(self::ROOT)],
            Day::of(10), self::basis(), self::active(11, self::unit(self::ROOT))));
        self::assertViolation(Violation::ActiveUnitsMismatch, static fn () => Organ::establish(OrganId::fromString('c'), TenantId::fromString(self::ORG), [self::unit(self::ROOT)],
            Day::of(10), self::basis(), ActiveUnits::asAt(TenantId::fromString(self::OTHER_ORG), Day::of(10), self::unit(self::ROOT, self::OTHER_ORG))));
    }

    public function test_a_unit_is_attached_only_while_active_and_only_once(): void
    {
        $organ = self::organ(10);

        $organ->attach(self::unit(self::WARD), Day::of(20), self::basis(), self::active(20, self::unit(self::ROOT), self::unit(self::WARD)));

        $this->assertTrue($organ->releaseEvents()[1]->attached, 'an attachment');
        $this->assertEquals([self::unit(self::ROOT)], $organ->attachmentsAt(Day::of(19)));
        $this->assertEquals([self::unit(self::ROOT), self::unit(self::WARD)], $organ->attachmentsAt(Day::of(20)));
        self::assertViolation(Violation::AlreadyAttached, static fn () => $organ->attach(self::unit(self::WARD), Day::of(21), self::basis(), self::active(21, self::unit(self::WARD))));
        self::assertViolation(Violation::UnitNotActive, static fn () => self::organ(10)->attach(self::unit(self::WARD), Day::of(20), self::basis(), self::active(20, self::unit(self::ROOT))));
    }

    public function test_round_7_detaching_the_last_unit_ends_the_committee(): void
    {
        $organ = self::organ(10);
        $organ->releaseEvents();

        $organ->detach(self::unit(self::ROOT), Day::of(30), self::basis());

        $this->assertTrue($organ->isActiveAt(Day::of(29)));
        $this->assertFalse($organ->isActiveAt(Day::of(30)), 'ended on the day its last unit was detached');
        $events = $organ->releaseEvents();
        $this->assertInstanceOf(OrganAttachmentChanged::class, $events[0]);
        $this->assertFalse($events[0]->attached, 'a detachment');
        $this->assertInstanceOf(OrganEnded::class, $events[1]);
    }

    public function test_detaching_one_of_two_units_keeps_the_committee(): void
    {
        $organ = self::organ(10);
        $organ->attach(self::unit(self::WARD), Day::of(20), self::basis(), self::active(20, self::unit(self::ROOT), self::unit(self::WARD)));

        $organ->detach(self::unit(self::WARD), Day::of(30), self::basis());

        $this->assertTrue($organ->isActiveAt(Day::of(30)));
        $this->assertEquals([self::unit(self::ROOT)], $organ->attachmentsAt(Day::of(30)));
        self::assertViolation(Violation::NotAttached, static fn () => $organ->detach(self::unit(self::WARD), Day::of(31), self::basis()));
    }

    public function test_an_ended_organ_takes_no_further_act(): void
    {
        $organ = self::organ(10);
        $organ->end(Day::of(40), self::basis());

        $this->assertFalse($organ->isActiveAt(Day::of(40)));
        $this->assertSame([], $organ->attachmentsAt(Day::of(40)));
        $this->assertSame(40, $organ->endedOn()?->ordinal());
        self::assertViolation(Violation::OrganEnded, static fn () => $organ->attach(self::unit(self::WARD), Day::of(41), self::basis(), self::active(41, self::unit(self::WARD))));
        self::assertViolation(Violation::OrganEnded, static fn () => $organ->end(Day::of(50), self::basis()));
    }

    public function test_an_organ_cannot_end_before_it_was_established(): void
    {
        self::assertViolation(Violation::BeforeEstablishment, static fn () => self::organ(10)->end(Day::of(9), self::basis()));
    }

    public function test_d145_a_committee_ends_with_its_only_unit_by_the_rule_effect(): void
    {
        $organ = self::organ(10);
        $organ->releaseEvents();

        $organ->unitEnded(self::unit(self::ROOT), Day::of(60));

        $this->assertFalse($organ->isActiveAt(Day::of(60)));
        $ended = $organ->releaseEvents()[1];
        $this->assertInstanceOf(OrganEnded::class, $ended);
        $this->assertSame('rule-effect:D-145', $ended->basis->toString());
    }

    /**
     * D-145 speaks of "its committee". What happens to a committee attached to SEVERAL units when one of them ends is
     * not decided (open question, plan §8). The domain fails closed: it refuses, and nothing changes.
     */
    public function test_d145_the_end_of_one_unit_of_a_joint_committee_is_not_decided_and_changes_nothing(): void
    {
        $organ = self::organ(10);
        $organ->attach(self::unit(self::WARD), Day::of(20), self::basis(), self::active(20, self::unit(self::ROOT), self::unit(self::WARD)));

        self::assertViolation(Violation::JointOrganUnitEndUndecided, static fn () => $organ->unitEnded(self::unit(self::WARD), Day::of(60)));
        $this->assertEquals([self::unit(self::ROOT), self::unit(self::WARD)], $organ->attachmentsAt(Day::of(60)));
    }

    public function test_events_are_released_once(): void
    {
        $organ = self::organ(10);

        $this->assertCount(1, $organ->releaseEvents());
        $this->assertSame([], $organ->releaseEvents());
    }

    public function test_no_detach_or_unit_end_after_the_end_or_before_establishment(): void
    {
        $ended = self::organ(10);
        $ended->end(Day::of(40), self::basis());

        self::assertViolation(Violation::OrganEnded, static fn () => $ended->detach(self::unit(self::ROOT), Day::of(41), self::basis()));
        self::assertViolation(Violation::OrganEnded, static fn () => $ended->unitEnded(self::unit(self::ROOT), Day::of(41)));
        self::assertViolation(Violation::BeforeEstablishment, static fn () => self::organ(10)->detach(self::unit(self::ROOT), Day::of(9), self::basis()));
        self::assertViolation(Violation::NotAttached, static fn () => self::organ(10)->unitEnded(self::unit(self::WARD), Day::of(20)));
    }

    public function test_the_end_of_a_unit_the_joint_organ_is_not_attached_to_is_not_attached(): void
    {
        $organ = self::organ(10);
        $organ->attach(self::unit(self::WARD), Day::of(20), self::basis(), self::active(20, self::unit(self::ROOT), self::unit(self::WARD)));

        self::assertViolation(Violation::NotAttached, static fn () => $organ->unitEnded(self::unit('0b1c3d5e-0000-5000-8000-000000000003'), Day::of(30)));
    }

    public function test_a_violation_names_its_rule_in_the_message(): void
    {
        $this->assertSame('unit_not_active', (new GovernanceRuleViolation(Violation::UnitNotActive))->getMessage());
    }

    public function test_the_organisation_is_compared_case_insensitively(): void
    {
        $lettered = 'abcdef01-1111-4111-8111-111111111111';
        $organ = Organ::establish(OrganId::fromString('c'), TenantId::fromString(strtoupper($lettered)), [self::unit(self::ROOT, $lettered)], Day::of(10), self::basis(),
            ActiveUnits::asAt(TenantId::fromString(strtoupper($lettered)), Day::of(10), self::unit(self::ROOT, $lettered)));

        $this->assertTrue($organ->isActiveAt(Day::of(10)));
    }

    // B-1 (independent S3-1b review 2026-11-19; correction authorised by the Principal, Option A): one unit, one
    // attachment period at a time. Counting the same unit twice made a one-unit committee look joint.

    public function test_b1a_a_unit_listed_twice_at_establishment_is_refused(): void
    {
        self::assertViolation(Violation::DuplicateUnit, static fn () => Organ::establish(OrganId::fromString('c'), TenantId::fromString(self::ORG),
            [self::unit(self::ROOT), self::unit(self::ROOT)], Day::of(10), self::basis(), self::active(10, self::unit(self::ROOT))));
    }

    public function test_b1a_the_duplicate_is_recognised_whatever_the_letter_case(): void
    {
        $lettered = 'abcdef01-0000-5000-8000-000000000001';
        self::assertViolation(Violation::DuplicateUnit, static fn () => Organ::establish(OrganId::fromString('c'), TenantId::fromString(self::ORG),
            [self::unit($lettered), self::unit(strtoupper($lettered))], Day::of(10), self::basis(), self::active(10, self::unit($lettered))));
    }

    public function test_b1b_an_attachment_overlapping_a_recorded_period_of_the_same_unit_is_refused_and_changes_nothing(): void
    {
        $organ = self::organ(10);
        $organ->attach(self::unit(self::WARD), Day::of(20), self::basis(), self::active(20, self::unit(self::ROOT), self::unit(self::WARD)));
        $organ->detach(self::unit(self::WARD), Day::of(30), self::basis());
        $organ->releaseEvents();

        self::assertViolation(Violation::AttachmentPeriodOverlaps, static fn () => $organ->attach(self::unit(self::WARD), Day::of(15), self::basis(),
            self::active(15, self::unit(self::ROOT), self::unit(self::WARD))));

        $this->assertSame([], $organ->releaseEvents(), 'no event for a refused act');
        $this->assertEquals([self::unit(self::ROOT)], $organ->attachmentsAt(Day::of(15)), 'the refused period was not recorded');
        $this->assertEquals([self::unit(self::ROOT), self::unit(self::WARD)], $organ->attachmentsAt(Day::of(25)), 'the recorded period is intact');
        $this->assertEquals([self::unit(self::ROOT)], $organ->attachmentsAt(Day::of(40)), 'the recorded detachment still holds');
    }

    public function test_b1b_a_new_period_after_the_recorded_detachment_is_still_allowed(): void
    {
        $organ = self::organ(10);
        $organ->attach(self::unit(self::WARD), Day::of(20), self::basis(), self::active(20, self::unit(self::ROOT), self::unit(self::WARD)));
        $organ->detach(self::unit(self::WARD), Day::of(30), self::basis());

        $organ->attach(self::unit(self::WARD), Day::of(30), self::basis(), self::active(30, self::unit(self::ROOT), self::unit(self::WARD)));

        $this->assertEquals([self::unit(self::ROOT), self::unit(self::WARD)], $organ->attachmentsAt(Day::of(29)), 'the first period, until 30');
        $this->assertEquals([self::unit(self::ROOT), self::unit(self::WARD)], $organ->attachmentsAt(Day::of(30)), 'the new period, counted once: periods touching at a day do not overlap');
    }

    /** N-1 (B-1 re-review): before an OPEN recorded period of the same unit, a new open period overlaps it. */
    public function test_n1_an_attachment_before_an_open_recorded_period_of_the_same_unit_is_refused(): void
    {
        $organ = self::organ(10);
        $organ->attach(self::unit(self::WARD), Day::of(20), self::basis(), self::active(20, self::unit(self::ROOT), self::unit(self::WARD)));

        self::assertViolation(Violation::AttachmentPeriodOverlaps, static fn () => $organ->attach(self::unit(self::WARD), Day::of(15), self::basis(),
            self::active(15, self::unit(self::ROOT), self::unit(self::WARD))));
        $this->assertEquals([self::unit(self::ROOT)], $organ->attachmentsAt(Day::of(15)));
    }

    /** N-1 / N-2: in the gap between two recorded periods, a new open period overlaps the later one, so it is refused. */
    public function test_n1_an_attachment_in_a_gap_before_a_later_recorded_period_is_refused(): void
    {
        $organ = self::organ(10);
        $organ->attach(self::unit(self::WARD), Day::of(20), self::basis(), self::active(20, self::unit(self::ROOT), self::unit(self::WARD)));
        $organ->detach(self::unit(self::WARD), Day::of(30), self::basis());
        $organ->attach(self::unit(self::WARD), Day::of(40), self::basis(), self::active(40, self::unit(self::ROOT), self::unit(self::WARD)));
        $organ->detach(self::unit(self::WARD), Day::of(50), self::basis());

        self::assertViolation(Violation::AttachmentPeriodOverlaps, static fn () => $organ->attach(self::unit(self::WARD), Day::of(35), self::basis(),
            self::active(35, self::unit(self::ROOT), self::unit(self::WARD))));
        $organ->attach(self::unit(self::WARD), Day::of(50), self::basis(), self::active(50, self::unit(self::ROOT), self::unit(self::WARD)));
        $this->assertCount(2, $organ->attachmentsAt(Day::of(50)), 'after the last recorded period it is allowed');
    }

    /** Not Q-1: a backdated attachment of a unit with no recorded period is unchanged by B-1. */
    public function test_b1b_an_earlier_dated_attachment_of_a_unit_with_no_recorded_period_is_unchanged(): void
    {
        $organ = self::organ(10);
        $organ->attach(self::unit(self::WARD), Day::of(20), self::basis(), self::active(20, self::unit(self::ROOT), self::unit(self::WARD)));

        $district = '0b1c3d5e-0000-5000-8000-000000000003';
        $organ->attach(self::unit($district), Day::of(15), self::basis(), self::active(15, self::unit(self::ROOT), self::unit($district)));

        $this->assertEquals([self::unit(self::ROOT), self::unit($district)], $organ->attachmentsAt(Day::of(15)));
    }
}
