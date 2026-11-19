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
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\GovernanceOutcome;
use App\Contexts\Governance\Application\Organisational\PositionKindInput;
use App\Contexts\Governance\Application\Organisational\StartTenure;
use App\Contexts\Governance\Application\Organisational\StartTenureHandler;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\Violation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * B-1 (independent S3-1b review, 2026-11-19; correction authorised by the Principal, Option A). The reviewer's
 * probes P1a, P1b and P4, kept as permanent regression tests through the real handlers:
 * - a unit listed twice made a one-unit committee look joint, so detaching its only unit neither ended the committee
 *   nor (D-145) its offices;
 * - an earlier-dated attachment overlapping a recorded period overrode the recorded detachment.
 */
final class OverlappingAttachmentsTest extends CommandTestCase
{
    private function establish(array $units): GovernanceOutcome
    {
        return (new EstablishOrganHandler($this->store, $this->store, $this->units, $this->store, $this->authority))
            ->handle(new EstablishOrgan(self::ORG, 'c', $units, 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function withChair(): void
    {
        self::assertRecorded((new CreatePositionHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new CreatePosition(self::ORG, 'chair', 'c', PositionKindInput::ordinary('Chair'), true, 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        self::assertRecorded((new StartTenureHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new StartTenure(self::ORG, 'chair', 't1', 'P-1', 11, null, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
    }

    private function detach(string $unit, int $on, BasisInput $basis): GovernanceOutcome
    {
        return (new DetachUnitHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new DetachUnit(self::ORG, 'c', $unit, $on, $basis, 'P-registrar', 'registrar', 200, $this->key()));
    }

    private function attach(string $unit, int $on): GovernanceOutcome
    {
        return (new AttachUnitHandler($this->store, $this->store, $this->units, $this->store, $this->authority))
            ->handle(new AttachUnit(self::ORG, 'c', $unit, $on, self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));
    }

    /** P1a / P1b, first half: the duplicate is refused at establishment and nothing is recorded. */
    public function test_a_committee_listing_one_unit_twice_is_refused_and_nothing_is_recorded(): void
    {
        $commits = $this->store->commits;

        self::assertRefusedBy(Violation::DuplicateUnit, $this->establish([self::ROOT, self::ROOT]));

        $this->assertSame($commits, $this->store->commits);
        $this->assertNull($this->store->findOrgan(TenantId::fromString(self::ORG), OrganId::fromString('c')));
    }

    /** P1b, second half: detaching the only unit on a competent resolution ends the committee and (D-145) its office. */
    public function test_detaching_the_only_unit_ends_the_committee_and_its_offices(): void
    {
        self::assertRecorded($this->establish([self::ROOT]));
        $this->withChair();
        $this->seedResolution($this->organ('c'), 'r1', 'p1', PartType::EndTerm, 40);

        self::assertRecorded($this->detach(self::ROOT, 50, BasisInput::resolutionPart('r1', 'p1')));

        $organ = $this->organ('c');
        $this->assertSame(50, $organ->endedOn()?->ordinal());
        $this->assertSame([], $organ->attachmentsAt(Day::of(60)));
        $chair = $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair'));
        $this->assertSame([], $chair?->holdersAt(Day::of(60)), 'D-145: the chair leaves office with the committee');
    }

    /** P4: attached 20, detached 30 (by resolution); attaching again from 15 would override the recorded detachment. */
    public function test_an_earlier_dated_attachment_overlapping_a_recorded_period_is_refused_and_the_history_is_kept(): void
    {
        self::assertRecorded($this->establish([self::ROOT]));
        self::assertRecorded($this->attach(self::DISTRICT, 20));
        $this->seedResolution($this->organ('c'), 'r1', 'p1', PartType::EndTerm, 25);
        self::assertRecorded($this->detach(self::DISTRICT, 30, BasisInput::resolutionPart('r1', 'p1')));
        $commits = $this->store->commits;

        self::assertRefusedBy(Violation::AttachmentPeriodOverlaps, $this->attach(self::DISTRICT, 15));

        $this->assertSame($commits, $this->store->commits);
        $organ = $this->organ('c');
        $this->assertCount(2, $organ->attachmentsAt(Day::of(25)), 'root and the one recorded district period');
        $this->assertCount(1, $organ->attachmentsAt(Day::of(40)), 'the recorded detachment still holds');
    }

    public function test_a_new_period_after_the_recorded_detachment_is_still_recorded(): void
    {
        self::assertRecorded($this->establish([self::ROOT]));
        self::assertRecorded($this->attach(self::DISTRICT, 20));
        $this->seedResolution($this->organ('c'), 'r1', 'p1', PartType::EndTerm, 25);
        self::assertRecorded($this->detach(self::DISTRICT, 30, BasisInput::resolutionPart('r1', 'p1')));

        self::assertRecorded($this->attach(self::DISTRICT, 35));

        $this->assertCount(2, $this->organ('c')->attachmentsAt(Day::of(35)));
    }
}
