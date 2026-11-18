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
use App\Contexts\Governance\Domain\Organisational\TenureId;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/** S3-1b-2 (D-297): the boundaries every command shares. */
final class CommandBoundaryTest extends CommandTestCase
{
    private function prepared(): void
    {
        self::assertRecorded((new EstablishOrganHandler($this->store, $this->store, $this->units, $this->store, $this->authority))
            ->handle(new EstablishOrgan(self::ORG, 'central-committee', [self::ROOT], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        self::assertRecorded((new CreatePositionHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new CreatePosition(self::ORG, 'chair', 'central-committee', PositionKindInput::ordinary('Chair'), true, 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        self::assertRecorded((new StartTenureHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new StartTenure(self::ORG, 'chair', 't-1', 'P-1', 12, null, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
    }

    public function test_every_command_refuses_a_resolution_unknown_in_this_organisation_and_records_nothing(): void
    {
        $this->prepared();
        $unknown = BasisInput::resolutionPart('r-unknown', 'p-1');
        $s = $this->store;
        $commands = [
            'establish' => fn () => (new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))->handle(new EstablishOrgan(self::ORG, 'c-2', [self::ROOT], 10, $unknown, 'P-registrar', 'registrar', 200, $this->key())),
            'attach' => fn () => (new AttachUnitHandler($s, $s, $this->units, $s, $this->authority))->handle(new AttachUnit(self::ORG, 'central-committee', self::DISTRICT, 20, $unknown, 'P-registrar', 'registrar', 200, $this->key())),
            'detach' => fn () => (new DetachUnitHandler($s, $s, $s, $s, $this->authority))->handle(new DetachUnit(self::ORG, 'central-committee', self::ROOT, 20, $unknown, 'P-registrar', 'registrar', 200, $this->key())),
            'end-organ' => fn () => (new EndOrganHandler($s, $s, $s, $s, $this->authority))->handle(new EndOrgan(self::ORG, 'central-committee', 20, $unknown, 'P-registrar', 'registrar', 200, $this->key())),
            'create' => fn () => (new CreatePositionHandler($s, $s, $s, $s, $this->authority))->handle(new CreatePosition(self::ORG, 'treasurer', 'central-committee', PositionKindInput::ordinary('Treasurer'), true, 20, $unknown, 'P-registrar', 'registrar', 200, $this->key())),
            'start' => fn () => (new StartTenureHandler($s, $s, $s, $s, $this->authority))->handle(new StartTenure(self::ORG, 'chair', 't-2', 'P-2', 50, null, $unknown, 'P-registrar', 'registrar', 200, $this->key())),
            'end-term' => fn () => (new EndTenureHandler($s, $s, $s, $this->authority))->handle(new EndTenure(self::ORG, 'chair', 't-1', 20, 'resignation', $unknown, 'P-registrar', 'registrar', 200, $this->key())),
        ];
        $commits = $this->store->commits;
        foreach ($commands as $name => $command) {
            $this->assertSame(ApplicationRefusal::UnknownResolution, $command()->refusal, $name);
        }
        $this->assertSame($commits, $this->store->commits);
    }

    public function test_a_basis_names_its_evidence_or_its_resolution_and_part(): void
    {
        foreach ([
            static fn () => BasisInput::registrarRecord(' '),
            static fn () => BasisInput::resolutionPart(' ', 'p-1'),
            static fn () => BasisInput::resolutionPart('r-1', ' '),
        ] as $make) {
            try {
                $make();
                $this->fail('a blank basis was accepted');
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_an_unknown_end_reason_is_a_programming_error(): void
    {
        $this->expectExceptionObject(new \InvalidArgumentException('Unknown end reason: retired'));

        (new EndTenureHandler($this->store, $this->store, $this->store, $this->authority))
            ->handle(new EndTenure(self::ORG, 'chair', 't-1', 20, 'retired', self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));
    }

    public function test_d145_skips_an_office_already_abolished_and_still_ends_the_others(): void
    {
        $this->prepared();
        $old = Position::create(PositionId::fromString('aa-old-office'), PositionKind::ordinary('Old'), true, Day::of(10), Basis::registrarRecord('evidence:x'), $this->organ());
        $old->abolish(Day::of(15), Basis::registrarRecord('evidence:y'));
        $old->releaseEvents();
        $this->store->commit(TenantId::fromString(self::ORG), IdempotencyKey::fromString('seed-old'), 'seed', new Changes(positions: [$old]), null);
        self::assertRecorded((new CreatePositionHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new CreatePosition(self::ORG, 'treasurer', 'central-committee', PositionKindInput::ordinary('Treasurer'), true, 16, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));

        $outcome = (new EndOrganHandler($this->store, $this->store, $this->store, $this->store, $this->authority))
            ->handle(new EndOrgan(self::ORG, 'central-committee', 30, self::evidence(), 'P-registrar', 'registrar', 200, $this->key()));

        self::assertRecorded($outcome);
        $this->assertTrue($this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair'))?->isAbolishedAt(Day::of(30)));
        $this->assertTrue($this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('treasurer'))?->isAbolishedAt(Day::of(30)),
            'the office after the already-abolished one also ends (D-145)');
        $this->assertSame([], $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair'))?->holdersAt(Day::of(30)));
    }

    public function test_the_tenure_double_ignores_ids_of_another_organisation(): void
    {
        $this->prepared();

        $this->assertNull($this->store->findPosition(TenantId::fromString(self::OTHER), PositionId::fromString('chair')));
        $this->assertSame([], $this->store->positionsOfOrgan(TenantId::fromString(self::OTHER), $this->organ()->id()));
        $this->assertNotNull(TenureId::fromString('t-1'));
        $this->assertSame('P-1', $this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair'))?->holdersAt(Day::of(20))[0]->value());
        $this->assertTrue(PersonRef::fromString('P-1')->equals($this->store->findPosition(TenantId::fromString(self::ORG), PositionId::fromString('chair'))->holdersAt(Day::of(20))[0]));
    }
}
