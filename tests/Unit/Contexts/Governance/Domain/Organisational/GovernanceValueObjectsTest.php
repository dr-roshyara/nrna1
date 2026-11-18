<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Domain\Organisational;

use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\BasisKind;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\OrganId;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\TenureId;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use PHPUnit\Framework\TestCase;

/**
 * Governance S3-1a value objects (D-294).
 * - `UnitRef` is Organisation's reference (D-280: the organisation's id plus the unit's UUID), stored and compared,
 *   **never derived here**.
 * - `Basis` is the reason a fact holds (a Resolution part, a rule effect, or a registrar record from evidence, D-148).
 *   **There is no basis without its reference.**
 */
final class GovernanceValueObjectsTest extends TestCase
{
    public function test_a_unit_ref_is_two_uuids_and_compares_by_value(): void
    {
        $a = UnitRef::of('11111111-1111-4111-8111-111111111111', '0b1c3d5e-0000-5000-8000-000000000001');

        $this->assertTrue($a->equals(UnitRef::of('11111111-1111-4111-8111-111111111111', '0B1C3D5E-0000-5000-8000-000000000001')), 'case-insensitive');
        $this->assertTrue($a->equals(UnitRef::of('11111111-1111-4111-8111-111111111111', '0b1c3d5e-0000-5000-8000-000000000001')));
        $this->assertSame('aaaaaaaa-1111-4111-8111-111111111111', UnitRef::of('AAAAAAAA-1111-4111-8111-111111111111', '0b1c3d5e-0000-5000-8000-000000000001')->organisationId(), 'stored lower-case');
        $this->assertFalse($a->equals(UnitRef::of('22222222-2222-4222-8222-222222222222', '0b1c3d5e-0000-5000-8000-000000000001')), 'another organisation is another unit');
        $this->expectException(\InvalidArgumentException::class);
        UnitRef::of('11111111-1111-4111-8111-111111111111', 'not-a-uuid');
    }

    public function test_a_day_orders_and_compares(): void
    {
        $this->assertTrue(Day::of(1)->isBefore(Day::of(2)));
        $this->assertFalse(Day::of(2)->isBefore(Day::of(2)));
        $this->assertTrue(Day::of(2)->equals(Day::of(2)));
        $this->assertSame(0, Day::of(0)->ordinal(), 'day zero is a day');
        $this->expectException(\InvalidArgumentException::class);
        Day::of(-1);
    }

    public function test_identifiers_are_never_empty(): void
    {
        foreach ([static fn () => OrganId::fromString(' '), static fn () => ResolutionId::fromString(' '), static fn () => PartId::fromString(' '),
            static fn () => PersonRef::fromString(' '), static fn () => PositionId::fromString(' '), static fn () => TenureId::fromString(' ')] as $make) {
            try {
                $make();
                $this->fail('an empty identifier was accepted');
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_every_basis_carries_its_reference(): void
    {
        $part = Basis::resolutionPart(ResolutionId::fromString('res-1'), PartId::fromString('p-1'));
        $rule = Basis::ruleEffect('D-145');
        $registrar = Basis::registrarRecord('evidence:minutes-1');

        $this->assertSame([BasisKind::ResolutionPart, 'resolution-part:res-1/p-1'], [$part->kind, $part->toString()]);
        $this->assertSame([BasisKind::RuleEffect, 'rule-effect:D-145'], [$rule->kind, $rule->toString()]);
        $this->assertSame([BasisKind::RegistrarRecord, 'registrar-record:evidence:minutes-1'], [$registrar->kind, $registrar->toString()]);
        $this->expectException(\InvalidArgumentException::class);
        Basis::ruleEffect(' ');
    }
}
