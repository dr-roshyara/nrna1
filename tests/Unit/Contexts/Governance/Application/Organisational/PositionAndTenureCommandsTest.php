<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational;

use App\Contexts\Governance\Application\Organisational\ApplicationRefusal;
use App\Contexts\Governance\Application\Organisational\BasisInput;
use App\Contexts\Governance\Application\Organisational\CreatePosition;
use App\Contexts\Governance\Application\Organisational\CreatePositionHandler;
use App\Contexts\Governance\Application\Organisational\EndOrgan;
use App\Contexts\Governance\Application\Organisational\EndOrganHandler;
use App\Contexts\Governance\Application\Organisational\EndTenure;
use App\Contexts\Governance\Application\Organisational\EndTenureHandler;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\PositionKindInput;
use App\Contexts\Governance\Application\Organisational\Ports\RecordingAct;
use App\Contexts\Governance\Application\Organisational\StartTenure;
use App\Contexts\Governance\Application\Organisational\StartTenureHandler;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\Position;
use App\Contexts\Governance\Domain\Organisational\PositionCreated;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\TenureEnded;
use App\Contexts\Governance\Domain\Organisational\TenureEndReason;
use App\Contexts\Governance\Domain\Organisational\TenureStarted;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S3-1b-2 (D-297): CreatePosition (ordinary, newsletter editor, forum moderator), StartTenure, EndTenure.
 * A term starts only while its organ is active (review gap 3); D-24 a vacancy needs a decision; reasons that are rule
 * effects (D-66 abolition, D-145 organ ended) are never claimed by a caller.
 */
final class PositionAndTenureCommandsTest extends CommandTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        self::assertRecorded((new EstablishOrganHandler($this->store, $this->store, $this->units, $this->store, $this->authority))
            ->handle(new EstablishOrgan(self::ORG, 'central-committee', [self::ROOT], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
    }

    private function create(PositionKindInput $kind, string $id = 'chair', int $from = 10, string $organ = 'central-committee', bool $exclusive = true): GovernanceOutcome
    {
        return (new CreatePositionHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new CreatePosition(self::ORG, $id, $organ, $kind, $exclusive, $from, self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function start(string $tenure, string $person, int $from, ?int $until = null, string $position = 'chair', ?BasisInput $basis = null): GovernanceOutcome
    {
        return (new StartTenureHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new StartTenure(self::ORG, $position, $tenure, $person, $from, $until, $basis ?? self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function end(string $tenure, int $on, string $reason, ?BasisInput $basis = null): GovernanceOutcome
    {
        return (new EndTenureHandler($this->store, $this->store, $this->store, $this->authority))
            ->handle(new EndTenure(self::ORG, 'chair', $tenure, $on, $reason, $basis ?? self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function chair(): Position
    {
        return $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair')) ?? throw new \LogicException('no chair');
    }

    public function test_the_three_kinds_of_office_are_created_in_a_live_organ(): void
    {
        $outcome = $this->create(PositionKindInput::ordinary('Chair'));
        self::assertRecorded($outcome);
        $this->assertInstanceOf(PositionCreated::class, $outcome->events[0]);
        self::assertRecorded($this->create(PositionKindInput::newsletterEditor('series-members', self::ROOT), 'editor'));
        self::assertRecorded($this->create(PositionKindInput::forumModerator('forum-members'), 'moderator'));

        $editor = $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('editor'));
        $this->assertSame(['newsletter-editor', 'series-members', self::ROOT, self::ORG], [$editor?->kind()->kind, $editor?->kind()->seriesRef,
            $editor?->kind()->unitScope?->unitId(), $editor?->kind()->unitScope?->organisationId()]);
        $this->assertSame(['forum-moderator', 'forum-members'], [$this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('moderator'))?->kind()->kind,
            $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('moderator'))?->kind()->forumRef]);
        $this->assertSame(RecordingAct::CreatePosition, $this->authority->asked[1]->act);
    }

    public function test_an_office_needs_a_known_live_organ_and_an_unused_id(): void
    {
        $this->assertSame(ApplicationRefusal::UnknownOrgan, $this->create(PositionKindInput::ordinary('Chair'), organ: 'nowhere')->refusal);
        self::assertRefusedBy(Violation::OrganNotActive, $this->create(PositionKindInput::ordinary('Chair'), from: 5));
        $this->create(PositionKindInput::ordinary('Chair'));
        $this->assertSame(ApplicationRefusal::IdAlreadyUsed, $this->create(PositionKindInput::ordinary('Chair'))->refusal);
    }

    public function test_a_term_starts_with_a_basis_and_the_holder_is_known_on_the_date(): void
    {
        $this->create(PositionKindInput::ordinary('Chair'));
        $outcome = $this->start('t-1', 'P-1', 12, 50);

        self::assertRecorded($outcome);
        $this->assertInstanceOf(TenureStarted::class, $outcome->events[0]);
        $this->assertSame('P-1', $this->chair()->holdersAt(Day::of(20))[0]->value());
        $this->assertSame([], $this->chair()->holdersAt(Day::of(50)));
        $this->assertSame(RecordingAct::StartTenure, $this->authority->asked[2]->act);
    }

    public function test_g_i1_an_exclusive_office_has_one_holder(): void
    {
        $this->create(PositionKindInput::ordinary('Chair'));
        $this->start('t-1', 'P-1', 12);

        self::assertRefusedBy(Violation::ExclusiveOfficeOccupied, $this->start('t-2', 'P-2', 20));
    }

    public function test_gap3_a_term_cannot_start_after_its_organ_ended(): void
    {
        $this->create(PositionKindInput::ordinary('Chair'));
        (new EndOrganHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new EndOrgan(self::ORG, 'central-committee', 30, self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));

        self::assertRefusedBy(Violation::OrganNotActive, $this->start('t-1', 'P-1', 31));
        self::assertRefusedBy(Violation::PositionAbolished, $this->start('t-2', 'P-1', 20));
    }

    public function test_an_unknown_office_is_refused(): void
    {
        $this->assertSame(ApplicationRefusal::UnknownPosition, $this->start('t-1', 'P-1', 12, position: 'nowhere')->refusal);
    }

    public function test_a_term_ends_with_its_reason_and_basis(): void
    {
        $this->create(PositionKindInput::ordinary('Chair'));
        $this->start('t-1', 'P-1', 12);
        $outcome = $this->end('t-1', 40, 'resignation', self::evidence('evidence:resignation-letter'));

        self::assertRecorded($outcome);
        $this->assertInstanceOf(TenureEnded::class, $outcome->events[0]);
        $this->assertSame([TenureEndReason::Resignation, 'registrar-record:evidence:resignation-letter'], [$outcome->events[0]->reason, $outcome->events[0]->basis->toString()]);
        $this->assertSame([], $this->chair()->holdersAt(Day::of(40)));
    }

    public function test_d24_a_vacancy_needs_a_recorded_decision(): void
    {
        $this->create(PositionKindInput::ordinary('Chair'));
        $this->start('t-1', 'P-1', 12);

        self::assertRefusedBy(Violation::VacancyNeedsADecision, $this->end('t-1', 40, 'vacated-by-decision'));
        $this->seedResolution($this->organ(), 'r-1', 'p-1', PartType::EndTerm);
        self::assertRecorded($this->end('t-1', 40, 'vacated-by-decision', BasisInput::resolutionPart('r-1', 'p-1')));
    }

    public function test_d66_and_d145_reasons_are_rule_effects_never_claimed_by_a_caller(): void
    {
        $this->create(PositionKindInput::ordinary('Chair'));
        $this->start('t-1', 'P-1', 12);

        foreach (['abolition', 'organ-ended'] as $reason) {
            $this->assertSame(ApplicationRefusal::ReasonIsARuleEffect, $this->end('t-1', 40, $reason)->refusal);
        }
        $this->assertSame('P-1', $this->chair()->holdersAt(Day::of(40))[0]->value());
    }

    public function test_d24_an_ended_term_is_never_revived(): void
    {
        $this->create(PositionKindInput::ordinary('Chair'));
        $this->start('t-1', 'P-1', 12);
        $this->end('t-1', 40, 'death', self::evidence('evidence:death-certificate'));

        self::assertRefusedBy(Violation::TenureAlreadyEnded, $this->end('t-1', 41, 'resignation'));
        self::assertRefusedBy(Violation::DuplicateTenure, $this->start('t-1', 'P-1', 45));
    }

    public function test_fingerprints_cover_the_basis_and_every_field_but_the_key(): void
    {
        $base = new StartTenure(self::ORG, 'chair', 't-1', 'P-1', 12, null, self::evidence(), 'P-registrar', 'registrar', 200, 'k-a');

        $this->assertSame($base->fingerprint(), (new StartTenure(self::ORG, 'chair', 't-1', 'P-1', 12, null, self::evidence(), 'P-registrar', 'registrar', 200, 'k-b'))->fingerprint());
        $this->assertNotSame($base->fingerprint(), (new StartTenure(self::ORG, 'chair', 't-1', 'P-1', 12, null, self::evidence('evidence:other'), 'P-registrar', 'registrar', 200, 'k-a'))->fingerprint());
        $this->assertNotSame($base->fingerprint(), (new StartTenure(self::ORG, 'chair', 't-1', 'P-1', 12, 40, self::evidence(), 'P-registrar', 'registrar', 200, 'k-a'))->fingerprint());
        $this->assertStringStartsWith('start-tenure:', $base->fingerprint());
    }
}
