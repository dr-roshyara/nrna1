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
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\OutcomeKind;
use App\Contexts\Governance\Application\Organisational\PositionKindInput;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAct;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAnswer;
use App\Contexts\Governance\Application\Organisational\StartTenure;
use App\Contexts\Governance\Application\Organisational\StartTenureHandler;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\OrganEnded;
use App\Contexts\Governance\Domain\Organisational\OrganEstablished;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PositionAbolished;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\TenureEnded;
use App\Contexts\Governance\Domain\Organisational\TenureEndReason;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1b-2 (D-297): EstablishOrgan, AttachUnit, DetachUnit, EndOrgan. Units come only from `UnitsAsAt` (D-276, D-280);
 * D-145 ends a committee's offices and terms with it, in the same commit; **D-296**: a joint committee whose unit ends
 * is changed only by a formal resolution (or the constitution), never automatically.
 */
final class OrganCommandsTest extends CommandTestCase
{
    /** @param list<string> $units */
    private function establish(array $units = [self::ROOT], int $from = 10, ?BasisInput $basis = null, string $organ = 'central-committee', string $org = self::ORG): GovernanceOutcome
    {
        return (new EstablishOrganHandler($this->store, $this->store, $this->units, $this->store, $this->authority))
            ->handle(new EstablishOrgan($org, $organ, $units, $from, $basis ?? self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function endOrgan(int $on, ?BasisInput $basis = null): GovernanceOutcome
    {
        return (new EndOrganHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new EndOrgan(self::ORG, 'central-committee', $on, $basis ?? self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function detach(string $unit, int $on, ?BasisInput $basis = null): GovernanceOutcome
    {
        return (new DetachUnitHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new DetachUnit(self::ORG, 'central-committee', $unit, $on, $basis ?? self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function chairWithHolder(): void
    {
        self::assertRecorded((new CreatePositionHandler($this->store, $this->store, $this->store, $this->store, $this->authority))->handle(new CreatePosition(self::ORG,
            'chair', 'central-committee', PositionKindInput::ordinary('Chair'), true, 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        self::assertRecorded((new StartTenureHandler($this->store, $this->store, $this->store, $this->store, $this->authority))->handle(new StartTenure(self::ORG,
            'chair', 't-1', 'P-1', 12, null, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
    }

    public function test_an_organ_is_established_on_active_units_recorded_from_evidence(): void
    {
        $outcome = $this->establish([self::ROOT, self::DISTRICT]);

        self::assertRecorded($outcome);
        $this->assertInstanceOf(OrganEstablished::class, $outcome->events[0]);
        $this->assertSame('registrar-record:evidence:minutes-congress', $outcome->events[0]->basis->toString());
        $this->assertCount(2, $this->organ()->attachmentsAt(Day::of(10)));
        $this->assertSame([RecordingAct::EstablishOrgan, 200, 'P-registrar'],
            [$this->authority->asked[0]->act, $this->authority->asked[0]->recordedOn->ordinal(), $this->authority->asked[0]->recorder->value()]);
    }

    public function test_a_unit_that_organisation_does_not_report_active_is_refused(): void
    {
        self::assertRefusedBy(Violation::UnitNotActive, $this->establish(['aaaaaaaa-0000-5000-8000-000000000099']));
        $this->assertSame(0, $this->store->commits);
    }

    public function test_the_active_units_are_asked_for_the_establishment_day(): void
    {
        $this->units->activate(UnitRef::of(self::ORG, 'aaaaaaaa-0000-5000-8000-000000000003'), 50);

        self::assertRefusedBy(Violation::UnitNotActive, $this->establish(['aaaaaaaa-0000-5000-8000-000000000003'], 49));
        self::assertRecorded($this->establish(['aaaaaaaa-0000-5000-8000-000000000003'], 50, organ: 'c-50'));
    }

    public function test_an_organ_id_is_used_once_per_organisation(): void
    {
        $this->establish();

        $this->assertSame(ApplicationRefusal::IdAlreadyUsed, $this->establish()->refusal);
        self::assertRecorded($this->establish(['bbbbbbbb-0000-5000-8000-000000000001'], org: self::OTHER));
    }

    public function test_a_refused_recording_authority_records_no_organ(): void
    {
        $this->authority->answer = RecordingAnswer::refused('not the registrar');

        $this->assertSame(ApplicationRefusal::RecordingNotAuthorised, $this->establish()->refusal);
        $this->assertNull($this->store->findOrgan(TenantId::fromString(self::ORG), \App\Contexts\Governance\Domain\Organisational\OrganId::fromString('central-committee')));
    }

    public function test_a_unit_is_attached_when_active_on_that_day(): void
    {
        $this->establish();
        $attach = fn (int $on): GovernanceOutcome => (new AttachUnitHandler($this->store, $this->store, $this->units, $this->store, $this->authority))
            ->handle(new AttachUnit(self::ORG, 'central-committee', self::DISTRICT, $on, self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));

        self::assertRecorded($attach(20));
        $this->assertCount(2, $this->organ()->attachmentsAt(Day::of(20)));
        self::assertRefusedBy(Violation::AlreadyAttached, $attach(21));
    }

    public function test_an_unknown_organ_or_another_organisations_organ_is_unknown(): void
    {
        $this->establish(['bbbbbbbb-0000-5000-8000-000000000001'], org: self::OTHER);

        $this->assertSame(ApplicationRefusal::UnknownOrgan, $this->endOrgan(30)->refusal);
        $this->assertSame(ApplicationRefusal::UnknownOrgan, $this->detach(self::ROOT, 30)->refusal);
    }

    public function test_d145_ending_an_organ_ends_its_offices_and_terms_in_the_same_commit(): void
    {
        $this->establish();
        $this->chairWithHolder();
        $commits = $this->store->commits;

        $outcome = $this->endOrgan(30);

        self::assertRecorded($outcome);
        $this->assertSame($commits + 1, $this->store->commits);
        $kinds = array_map(static fn (object $e): string => $e::class, $outcome->events);
        $this->assertSame([OrganEnded::class, TenureEnded::class, PositionAbolished::class], $kinds);
        $this->assertSame(TenureEndReason::OrganEnded, $outcome->events[1]->reason);
        $chair = $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair'));
        $this->assertSame([], $chair?->holdersAt(Day::of(30)));
        $this->assertTrue($chair?->isAbolishedAt(Day::of(30)));
    }

    public function test_d145_detaching_the_only_unit_ends_the_organ_and_its_offices(): void
    {
        $this->establish();
        $this->chairWithHolder();

        $outcome = $this->detach(self::ROOT, 30);

        self::assertRecorded($outcome);
        $this->assertNotNull($this->organ()->endedOn());
        $this->assertTrue($this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair'))?->isAbolishedAt(Day::of(30)));
    }

    public function test_d296_a_resolution_can_keep_a_joint_committee_for_its_remaining_unit(): void
    {
        $this->establish([self::ROOT, self::DISTRICT]);
        $this->chairWithHolder();
        $this->seedResolution($this->organ(), 'r-1', 'p-1', PartType::CreateOffice);

        self::assertRecorded($this->detach(self::DISTRICT, 40, BasisInput::resolutionPart('r-1', 'p-1')));

        $this->assertNull($this->organ()->endedOn());
        $this->assertSame([self::ROOT], array_map(static fn (UnitRef $u) => $u->unitId(), $this->organ()->attachmentsAt(Day::of(40))));
        $this->assertSame('P-1', $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair'))?->holdersAt(Day::of(40))[0]->value());
    }

    public function test_d296_a_resolution_can_end_a_joint_committee(): void
    {
        $this->establish([self::ROOT, self::DISTRICT]);
        $this->seedResolution($this->organ(), 'r-1', 'p-1', PartType::CreateOffice);

        self::assertRecorded($this->endOrgan(40, BasisInput::resolutionPart('r-1', 'p-1')));
        $this->assertNotNull($this->organ()->endedOn());
    }

    public function test_a_cited_resolution_part_must_exist_in_this_organisation(): void
    {
        $this->establish();
        $this->seedResolution($this->organ(), 'r-1', 'p-1', PartType::CreateOffice);

        $this->assertSame(ApplicationRefusal::UnknownResolution, $this->endOrgan(40, BasisInput::resolutionPart('r-9', 'p-1'))->refusal);
        self::assertRefusedBy(Violation::PartNotFound, $this->endOrgan(40, BasisInput::resolutionPart('r-1', 'p-9')));
        $this->assertNull($this->organ()->endedOn());
    }

    public function test_an_ended_organ_cannot_be_ended_again(): void
    {
        $this->establish();
        $this->endOrgan(30);

        self::assertRefusedBy(Violation::OrganEnded, $this->endOrgan(31));
    }

    public function test_a_retry_with_the_same_key_establishes_once(): void
    {
        $handler = new EstablishOrganHandler($this->store, $this->store, $this->units, $this->store, $this->authority);
        $command = new EstablishOrgan(self::ORG, 'central-committee', [self::ROOT], 10, self::evidence(), 'P-registrar', 'registrar', 200, 'same-key');

        $this->assertSame([OutcomeKind::Recorded, OutcomeKind::Replayed], [$handler->handle($command)->kind, $handler->handle($command)->kind]);
        $this->assertSame(1, $this->store->commits);
    }

    public function test_an_undetermined_recording_authority_waits(): void
    {
        $this->establish();
        $this->authority->answer = RecordingAnswer::undetermined('rules silent');

        $this->assertSame(OutcomeKind::Waiting, $this->endOrgan(30)->kind);
        $this->assertNull($this->organ()->endedOn());
    }
}
