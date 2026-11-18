<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Domain\Organisational;

use App\Contexts\Governance\Domain\Organisational\ActiveUnits;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\Organ;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\Part;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Domain\Organisational\ResolutionRecorded;
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/** S3-1b-3 (D-297; GTS §6.3): `ResolutionRecorded` names what was recorded, by whom, for which organ and parts. */
final class ResolutionRecordedTest extends TestCase
{
    public function test_the_event_names_the_resolution_its_organ_date_sitting_parts_and_recorder(): void
    {
        $org = TenantId::fromString('aaaaaaaa-1111-4111-8111-111111111111');
        $unit = UnitRef::of($org->value(), 'aaaaaaaa-0000-5000-8000-000000000001');
        $organ = Organ::establish(OrganId::fromString('cc'), $org, [$unit], Day::of(10), Basis::registrarRecord('e'), ActiveUnits::asAt($org, Day::of(10), $unit));
        $evaluation = CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', []);
        $resolution = Resolution::record(ResolutionId::fromString('r-1'), $org, $organ->id(), SittingRef::of('s-1', Day::of(40), 'evidence:m'), Day::of(40), ['evidence:m'],
            PersonRef::fromString('P-reg'), PositionId::fromString('registrar'),
            [Part::of(PartId::fromString('p-1'), PartType::Appoint, ['a' => 'b'], Day::of(41), $evaluation), Part::of(PartId::fromString('p-2'), PartType::CreateOffice, ['c' => 'd'], Day::of(41), $evaluation)], $organ);

        $event = $resolution->recordedEvent();

        $this->assertInstanceOf(ResolutionRecorded::class, $event);
        $this->assertSame(['r-1', 'cc', 40, 's-1', ['p-1', 'p-2'], 'P-reg', 'registrar'], [$event->resolution->value(), $event->decider->value(), $event->decisionDate->ordinal(),
            $event->sitting->ref, array_map(static fn (PartId $p) => $p->value(), $event->parts), $event->recorder->value(), $event->recordingAuthority->value()]);
        $this->assertTrue($event->organisation->equals($org));
        $this->assertSame(['p-1', 'p-2'], array_map(static fn (Part $p): string => $p->id->value(), $resolution->parts()));
    }
}
