<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Governance\Application\Organisational\Ports;

use App\Contexts\Governance\Application\Organisational\Ports\UnitsAsAt;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * S3-1b (D-297; D-276, D-280): the contract every `UnitsAsAt` adapter must pass. Run it against the S3-1c interim
 * adapter (root unit only) and later against Organisation S4's adapter. The port is Organisation's answer; Governance
 * only reads it and never generates a unit identity.
 */
abstract class UnitsAsAtContractTestCase extends TestCase
{
    abstract protected function subject(): UnitsAsAt;

    /** @return array{TenantId, TenantId} two different organisations the adapter knows */
    abstract protected function twoOrganisations(): array;

    /** a day on which both organisations have at least one active unit */
    abstract protected function anActiveDay(): Day;

    public function test_the_answer_is_for_the_asked_organisation_and_day(): void
    {
        [$a] = $this->twoOrganisations();
        $answer = $this->subject()->asAt($a, $this->anActiveDay());

        $this->assertTrue($answer->organisation->equals($a));
        $this->assertTrue($answer->day->equals($this->anActiveDay()));
    }

    public function test_a_known_organisation_has_an_active_unit_on_an_active_day(): void
    {
        [$a] = $this->twoOrganisations();

        $this->assertNotSame([], $this->subject()->asAt($a, $this->anActiveDay())->units());
    }

    public function test_every_unit_belongs_to_the_asked_organisation(): void
    {
        foreach ($this->twoOrganisations() as $organisation) {
            foreach ($this->subject()->asAt($organisation, $this->anActiveDay())->units() as $unit) {
                $this->assertSame(strtolower($organisation->value()), $unit->organisationId());
            }
        }
    }

    public function test_two_organisations_never_share_a_unit(): void
    {
        [$a, $b] = $this->twoOrganisations();
        $unitsOf = fn (TenantId $o): array => array_map(static fn ($u) => $u->unitId(), $this->subject()->asAt($o, $this->anActiveDay())->units());

        $this->assertSame([], array_intersect($unitsOf($a), $unitsOf($b)));
    }

    public function test_asking_twice_gives_the_same_answer(): void
    {
        [$a] = $this->twoOrganisations();

        $this->assertEquals($this->subject()->asAt($a, $this->anActiveDay()), $this->subject()->asAt($a, $this->anActiveDay()));
    }
}
