<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\AttachUnit;
use App\Contexts\Governance\Application\Organisational\AttachUnitHandler;
use App\Contexts\Governance\Application\Organisational\BasisInput;
use App\Contexts\Governance\Application\Organisational\CreatePosition;
use App\Contexts\Governance\Application\Organisational\CreatePositionHandler;
use App\Contexts\Governance\Application\Organisational\DetachUnit;
use App\Contexts\Governance\Application\Organisational\DetachUnitHandler;
use App\Contexts\Governance\Application\Organisational\EndOrgan;
use App\Contexts\Governance\Application\Organisational\EndOrganHandler;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\PositionKindInput;
use App\Contexts\Governance\Application\Organisational\StartTenure;
use App\Contexts\Governance\Application\Organisational\StartTenureHandler;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\TenureEnded;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * D-304 through the commands (the review's probes B1 and B2): a backdated end or detachment is refused as a whole, so
 * neither the D-301 evidence route nor D-145 can be bypassed by choosing an earlier date, and nothing is committed.
 */
final class BackdatedActsTest extends CommandTestCase
{
    /** The committee serves ROOT from day 10 and DISTRICT from day 20; its chair is held from day 25. */
    protected function setUp(): void
    {
        parent::setUp();
        $s = $this->store;
        self::assertRecorded((new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan(self::ORG, 'cc', [self::ROOT], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        self::assertRecorded((new AttachUnitHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new AttachUnit(self::ORG, 'cc', self::DISTRICT, 20, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        self::assertRecorded((new CreatePositionHandler($s, $s, $s, $s, $this->authority))
            ->handle(new CreatePosition(self::ORG, 'chair', 'cc', PositionKindInput::ordinary('Chair'), true, 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        self::assertRecorded((new StartTenureHandler($s, $s, $s, $s, $this->authority))
            ->handle(new StartTenure(self::ORG, 'chair', 't-1', 'P-chair', 25, null, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
    }

    private function endOrgan(int $on, BasisInput $basis, ?string $key = null): GovernanceOutcome
    {
        return (new EndOrganHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new EndOrgan(self::ORG, 'cc', $on, $basis, 'P-registrar', 'registrar', 200, $key ?? $this->key()));
    }

    private function assertNothingChanged(int $commits): void
    {
        $this->assertSame($commits, $this->store->commits);
        $organ = $this->organ('cc');
        $this->assertNull($organ->endedOn());
        $this->assertCount(2, $organ->attachmentsAt(Day::of(30)));
        $chair = $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair'));
        $this->assertSame('P-chair', $chair?->holdersAt(Day::of(30))[0]->value());
        $this->assertFalse($chair?->isAbolishedAt(Day::of(30)));
    }

    public function test_b1_a_joint_committee_cannot_be_ended_on_evidence_by_backdating_before_it_became_joint(): void
    {
        $commits = $this->store->commits;

        self::assertRefusedBy(Violation::LaterFactRecorded, $this->endOrgan(15, self::evidence('evidence:note')));
        $this->assertNothingChanged($commits);
    }

    public function test_b2_a_backdated_end_cannot_leave_a_chair_in_office_after_the_committee_ended(): void
    {
        // even with a competent resolution, ending before the chair's recorded term (day 25) is refused as a whole
        $this->seedResolution($this->organ('cc'), 'r-1', 'p-1', PartType::EndTerm, 22);
        $commits = $this->store->commits;

        self::assertRefusedBy(Violation::LaterFactRecorded, $this->endOrgan(22, BasisInput::resolutionPart('r-1', 'p-1')));
        $this->assertNothingChanged($commits);
    }

    /** G1 (D-309): ending the committee on the very day its chair's recorded term starts is refused as a whole. */
    public function test_g1_an_end_on_the_day_a_recorded_term_starts_is_refused_and_commits_nothing(): void
    {
        $this->seedResolution($this->organ('cc'), 'r-1', 'p-1', PartType::EndTerm, 25);
        $commits = $this->store->commits;

        self::assertRefusedBy(Violation::LaterFactRecorded, $this->endOrgan(25, BasisInput::resolutionPart('r-1', 'p-1')));
        $this->assertNothingChanged($commits);
    }

    public function test_a_backdated_detachment_is_refused(): void
    {
        $this->seedResolution($this->organ('cc'), 'r-1', 'p-1', PartType::EndTerm, 22);
        $commits = $this->store->commits;

        $outcome = (new DetachUnitHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new DetachUnit(self::ORG, 'cc', self::ROOT, 15, BasisInput::resolutionPart('r-1', 'p-1'), 'P-registrar', 'registrar', 200, $this->key()));

        self::assertRefusedBy(Violation::LaterFactRecorded, $outcome);
        $this->assertNothingChanged($commits);
    }

    public function test_a_valid_end_after_all_recorded_facts_still_works_and_d145_ends_the_chair(): void
    {
        $this->seedResolution($this->organ('cc'), 'r-1', 'p-1', PartType::EndTerm, 40);

        $outcome = $this->endOrgan(40, BasisInput::resolutionPart('r-1', 'p-1'));

        self::assertRecorded($outcome);
        $this->assertInstanceOf(TenureEnded::class, $outcome->events[1]);
        $this->assertSame([], $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair'))?->holdersAt(Day::of(40)));
    }

    public function test_a_refused_backdated_command_is_not_remembered_and_a_corrected_retry_then_replays(): void
    {
        $this->seedResolution($this->organ('cc'), 'r-1', 'p-1', PartType::EndTerm, 40);
        $basis = BasisInput::resolutionPart('r-1', 'p-1');

        self::assertRefusedBy(Violation::LaterFactRecorded, $this->endOrgan(22, $basis, 'end-cc'));
        $this->assertSame(OutcomeKind::Recorded, $this->endOrgan(40, $basis, 'end-cc')->kind, 'a refusal is not remembered');
        $this->assertSame(OutcomeKind::Replayed, $this->endOrgan(40, $basis, 'end-cc')->kind);
    }
}
