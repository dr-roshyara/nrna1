<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Domain\Organisational;

use App\Contexts\Governance\Domain\Organisational\ActiveUnits;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\GovernanceRuleViolation;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\PositionKind;
use App\Contexts\Governance\Domain\Organisational\TenureEndReason;
use App\Contexts\Governance\Domain\Organisational\TenureId;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * D-304 (BLOCKER-1, option A; D-305): an end, a detachment or an abolition dated EARLIER than a fact already recorded
 * for that committee or office is refused, and nothing changes. Later facts are never voided or rewritten. Facts on the
 * same day do not conflict, except a term that starts on the abolition day (it would be left open forever).
 */
final class TemporalIntegrityTest extends TestCase
{
    private const ORG = 'aaaaaaaa-1111-4111-8111-111111111111';
    private const ROOT = 'aaaaaaaa-0000-5000-8000-000000000001';
    private const DISTRICT = 'aaaaaaaa-0000-5000-8000-000000000002';

    private static function unit(string $id): UnitRef
    {
        return UnitRef::of(self::ORG, $id);
    }

    private static function basis(): Basis
    {
        return Basis::registrarRecord('evidence:x');
    }

    /** An organ serving ROOT from day 10, and DISTRICT too from day 20. */
    private static function jointFromDay20(): Organ
    {
        $org = TenantId::fromString(self::ORG);
        $organ = Organ::establish(OrganId::fromString('cc'), $org, [self::unit(self::ROOT)], Day::of(10), self::basis(), ActiveUnits::asAt($org, Day::of(10), self::unit(self::ROOT)));
        $organ->attach(self::unit(self::DISTRICT), Day::of(20), self::basis(), ActiveUnits::asAt($org, Day::of(20), self::unit(self::ROOT), self::unit(self::DISTRICT)));
        $organ->releaseEvents();

        return $organ;
    }

    private static function assertViolation(Violation $expected, callable $act): void
    {
        try {
            $act();
        } catch (GovernanceRuleViolation $e) {
            self::assertSame($expected, $e->violation);

            return;
        }
        self::fail('expected ' . $expected->value);
    }

    private static function assertOrganUnchanged(Organ $organ): void
    {
        self::assertNull($organ->endedOn());
        self::assertCount(2, $organ->attachmentsAt(Day::of(30)));
        self::assertSame([], $organ->releaseEvents(), 'a refused act records no event');
    }

    // ── Organ ───────────────────────────────────────────────────────────────────────────────────────────────────────

    public function test_an_organ_cannot_end_before_a_later_attachment(): void
    {
        $organ = self::jointFromDay20();

        self::assertViolation(Violation::LaterFactRecorded, static fn () => $organ->end(Day::of(15), self::basis()));
        self::assertOrganUnchanged($organ);
    }

    public function test_an_organ_cannot_be_detached_before_a_later_attachment(): void
    {
        $organ = self::jointFromDay20();

        self::assertViolation(Violation::LaterFactRecorded, static fn () => $organ->detach(self::unit(self::ROOT), Day::of(15), self::basis()));
        self::assertOrganUnchanged($organ);
    }

    public function test_an_organ_cannot_end_before_a_later_detachment(): void
    {
        $organ = self::jointFromDay20();
        $organ->detach(self::unit(self::DISTRICT), Day::of(30), self::basis());
        $organ->releaseEvents();

        self::assertViolation(Violation::LaterFactRecorded, static fn () => $organ->end(Day::of(25), self::basis()));
        $this->assertNull($organ->endedOn());
        $this->assertCount(2, $organ->attachmentsAt(Day::of(25)));
    }

    public function test_an_organ_may_end_on_or_after_its_latest_recorded_fact(): void
    {
        $sameDay = self::jointFromDay20();
        $sameDay->end(Day::of(20), self::basis());
        $this->assertTrue($sameDay->endedOn()?->equals(Day::of(20)));

        $later = self::jointFromDay20();
        $later->end(Day::of(40), self::basis());
        $this->assertTrue($later->endedOn()?->equals(Day::of(40)));
    }

    // ── Position ────────────────────────────────────────────────────────────────────────────────────────────────────

    /** @return array{Organ, Position} a chair of an organ active from day 10, created on day 10 */
    private static function chair(int $createdOn = 10): array
    {
        $org = TenantId::fromString(self::ORG);
        $organ = Organ::establish(OrganId::fromString('cc'), $org, [self::unit(self::ROOT)], Day::of(10), self::basis(), ActiveUnits::asAt($org, Day::of(10), self::unit(self::ROOT)));
        $chair = Position::create(PositionId::fromString('chair'), PositionKind::ordinary('Chair'), true, Day::of($createdOn), self::basis(), $organ);
        $chair->releaseEvents();

        return [$organ, $chair];
    }

    public function test_an_office_cannot_be_abolished_before_a_later_term(): void
    {
        [, $chair] = self::chair();
        $chair->startTenure(TenureId::fromString('t'), PersonRef::fromString('P'), Day::of(25), self::basis(), null);
        $chair->releaseEvents();

        self::assertViolation(Violation::LaterFactRecorded, static fn () => $chair->abolish(Day::of(15), self::basis()));
        $this->assertSame('P', $chair->holdersAt(Day::of(30))[0]->value());
        $this->assertFalse($chair->isAbolishedAt(Day::of(30)));
        $this->assertSame([], $chair->releaseEvents());
    }

    public function test_an_office_cannot_be_abolished_on_the_day_a_term_starts(): void
    {
        [, $chair] = self::chair();
        $chair->startTenure(TenureId::fromString('t'), PersonRef::fromString('P'), Day::of(25), self::basis(), null);
        $chair->releaseEvents();

        self::assertViolation(Violation::LaterFactRecorded, static fn () => $chair->abolish(Day::of(25), self::basis()));
        // G2 (D-308): the refused same-day abolition changes nothing; the term is neither closed nor rewritten
        $this->assertSame('P', $chair->holdersAt(Day::of(25))[0]->value());
        $this->assertSame('P', $chair->holdersAt(Day::of(90))[0]->value());
        $this->assertFalse($chair->isAbolishedAt(Day::of(25)));
        $this->assertSame([], $chair->releaseEvents(), 'a refused act records no event');
    }

    public function test_an_office_cannot_be_abolished_before_a_recorded_term_end(): void
    {
        [, $chair] = self::chair();
        $chair->startTenure(TenureId::fromString('t'), PersonRef::fromString('P'), Day::of(12), self::basis(), null);
        $chair->endTenure(TenureId::fromString('t'), Day::of(30), TenureEndReason::Resignation, self::basis());
        $chair->releaseEvents();

        self::assertViolation(Violation::LaterFactRecorded, static fn () => $chair->abolish(Day::of(20), self::basis()));
        $this->assertSame('P', $chair->holdersAt(Day::of(25))[0]->value(), 'the recorded end on day 30 is not rewritten');
        $this->assertSame([], $chair->holdersAt(Day::of(30)));
    }

    public function test_d66_abolition_still_ends_an_earlier_open_term_and_a_planned_end_is_not_a_recorded_fact(): void
    {
        [, $chair] = self::chair();
        $chair->startTenure(TenureId::fromString('t'), PersonRef::fromString('P'), Day::of(12), self::basis(), Day::of(100));
        $chair->releaseEvents();

        $chair->abolish(Day::of(40), self::basis());

        $this->assertSame([], $chair->holdersAt(Day::of(40)));
        $this->assertSame('P', $chair->holdersAt(Day::of(39))[0]->value());
    }

    public function test_d145_an_organ_end_cannot_precede_a_later_term_of_its_office(): void
    {
        [$organ, $chair] = self::chair();
        $chair->startTenure(TenureId::fromString('t'), PersonRef::fromString('P'), Day::of(25), self::basis(), null);
        $chair->releaseEvents();
        $organ->end(Day::of(15), self::basis());

        self::assertViolation(Violation::LaterFactRecorded, static fn () => $chair->organEnded($organ));
        $this->assertSame('P', $chair->holdersAt(Day::of(30))[0]->value());
        $this->assertFalse($chair->isAbolishedAt(Day::of(30)));
    }

    /** G1 (D-309): a committee end on the same day a recorded term of its office starts is refused, like D-308. */
    public function test_d145_an_organ_end_on_the_day_a_term_starts_is_refused_and_changes_nothing(): void
    {
        [$organ, $chair] = self::chair();
        $chair->startTenure(TenureId::fromString('t'), PersonRef::fromString('P'), Day::of(25), self::basis(), null);
        $chair->releaseEvents();
        $organ->end(Day::of(25), self::basis());

        self::assertViolation(Violation::LaterFactRecorded, static fn () => $chair->organEnded($organ));
        $this->assertSame('P', $chair->holdersAt(Day::of(25))[0]->value());
        $this->assertFalse($chair->isAbolishedAt(Day::of(25)));
        $this->assertSame([], $chair->releaseEvents());
    }

    public function test_d145_an_organ_end_cannot_precede_the_creation_of_its_office(): void
    {
        [$organ, $chair] = self::chair(18);
        $organ->end(Day::of(15), self::basis());

        self::assertViolation(Violation::LaterFactRecorded, static fn () => $chair->organEnded($organ));
    }

    public function test_d145_a_legitimate_organ_end_still_ends_the_office_and_its_open_term(): void
    {
        [$organ, $chair] = self::chair();
        $chair->startTenure(TenureId::fromString('t'), PersonRef::fromString('P'), Day::of(12), self::basis(), null);
        $organ->end(Day::of(40), self::basis());

        $chair->organEnded($organ);

        $this->assertSame([], $chair->holdersAt(Day::of(40)));
        $this->assertTrue($chair->isAbolishedAt(Day::of(40)));
    }
}
