<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\CreatePosition;
use App\Contexts\Governance\Application\Organisational\CreatePositionHandler;
use App\Contexts\Governance\Application\Organisational\EndOrgan;
use App\Contexts\Governance\Application\Organisational\EndOrganHandler;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\IdempotencyKey;
use App\Contexts\Governance\Application\Organisational\PositionKindInput;
use App\Contexts\Governance\Application\Organisational\Ports\Changes;
use App\Contexts\Governance\Application\Organisational\StartTenure;
use App\Contexts\Governance\Application\Organisational\StartTenureHandler;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\PositionKind;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * D-337 (Principal, 2026-11-20, "Option A"): once a committee's END IS RECORDED, no new office or term may be recorded
 * in it afterwards, whatever its proposed effective date. The order of recording decides; no automatic correction.
 * BR-A1 … BR-A6, through the real handlers. Existing outcomes keep their reasons (BR-A6).
 */
final class LateRecordingAfterOrganEndTest extends CommandTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        self::assertRecorded((new EstablishOrganHandler($this->store, $this->store, $this->units, $this->store, $this->authority))
            ->handle(new EstablishOrgan(self::ORG, 'c', [self::ROOT], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
    }

    private function createPosition(string $id, int $from): GovernanceOutcome
    {
        return (new CreatePositionHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new CreatePosition(self::ORG, $id, 'c', PositionKindInput::ordinary('Chair'), true, $from, self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function endOrgan(int $on): GovernanceOutcome
    {
        return (new EndOrganHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new EndOrgan(self::ORG, 'c', $on, self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function startTenure(string $position, string $tenure, int $from): GovernanceOutcome
    {
        return (new StartTenureHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new StartTenure(self::ORG, $position, $tenure, 'P-1', $from, null, self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function position(string $id): ?Position
    {
        return $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString($id));
    }

    public function test_br_a1_an_office_recorded_before_the_end_ends_with_its_committee(): void
    {
        self::assertRecorded($this->createPosition('chair', 20));
        self::assertRecorded($this->startTenure('chair', 't1', 21));

        self::assertRecorded($this->endOrgan(30));

        $this->assertTrue($this->position('chair')?->isAbolishedAt(Day::of(30)), 'D-145');
        $this->assertSame([], $this->position('chair')?->holdersAt(Day::of(30)));
    }

    public function test_br_a2_an_office_submitted_after_the_recorded_end_is_refused_even_with_an_earlier_date(): void
    {
        self::assertRecorded($this->endOrgan(30));

        self::assertRefusedBy(Violation::OrganEnded, $this->createPosition('late', 20));
        self::assertRefusedBy(Violation::OrganEnded, $this->createPosition('late', 29), 'the day before the end');
    }

    public function test_br_a3_a_term_submitted_after_the_recorded_end_is_refused_even_with_an_earlier_date(): void
    {
        // an office in an ended committee that is NOT abolished: only possible from data recorded before this rule
        $t = TenantId::fromString(self::ORG);
        $organ = $this->organ('c');
        $office = Position::create(PositionId::fromString('legacy'), PositionKind::ordinary('Legacy'), true, Day::of(20), Basis::registrarRecord('e'), $organ);
        $organ->end(Day::of(30), Basis::registrarRecord('e'));
        $this->store->commit($t, IdempotencyKey::fromString('seed-gap'), 'seed', new Changes(organs: [$organ], positions: [$office]), null);

        self::assertRefusedBy(Violation::OrganEnded, $this->startTenure('legacy', 't1', 25));
    }

    public function test_br_a4_a_refusal_records_nothing(): void
    {
        self::assertRecorded($this->endOrgan(30));
        $commits = $this->store->commits;
        $events = count($this->store->events);

        self::assertRefusedBy(Violation::OrganEnded, $this->createPosition('late', 20));

        $this->assertSame($commits, $this->store->commits, 'no recording');
        $this->assertSame($events, count($this->store->events), 'no event');
        $this->assertNull($this->position('late'), 'no office aggregate');
    }

    public function test_br_a5_a_refusal_rewrites_no_recorded_fact(): void
    {
        self::assertRecorded($this->createPosition('chair', 20));
        self::assertRecorded($this->endOrgan(30));
        $organBefore = $this->organ('c');
        $chairBefore = $this->position('chair');

        self::assertRefusedBy(Violation::OrganEnded, $this->createPosition('late', 25));

        $this->assertEquals($organBefore->storedAttachments(), $this->organ('c')->storedAttachments());
        $this->assertSame(30, $this->organ('c')->endedOn()?->ordinal());
        $this->assertEquals($chairBefore?->storedTenures(), $this->position('chair')?->storedTenures());
        $this->assertSame(30, $this->position('chair')?->abolishedOn()?->ordinal());
    }

    public function test_br_a6_the_existing_refusals_keep_their_reasons(): void
    {
        self::assertRecorded($this->createPosition('chair', 20));
        self::assertRecorded($this->endOrgan(30));

        self::assertRefusedBy(Violation::OrganNotActive, $this->startTenure('chair', 't1', 31), 'a term after the end');
        self::assertRefusedBy(Violation::PositionAbolished, $this->startTenure('chair', 't2', 25), 'a term in the abolished office');
        self::assertRefusedBy(Violation::OrganNotActive, $this->createPosition('after', 31), 'an office after the end');
    }
}
