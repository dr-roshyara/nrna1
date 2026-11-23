<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\BasisInput;
use App\Contexts\Governance\Application\Organisational\CreatePosition;
use App\Contexts\Governance\Application\Organisational\CreatePositionHandler;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\PositionKindInput;
use App\Contexts\Governance\Application\Organisational\StartTenure;
use App\Contexts\Governance\Application\Organisational\StartTenureHandler;
use App\Contexts\Governance\Domain\Organisational\Basis;
use App\Contexts\Governance\Domain\Organisational\PartId;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Database\QueryException;

/**
 * S3-1d-2 step A (D-358): every term stores its basis in `gov_tenures`, structured (kind, reference, resolution id,
 * part id: opaque ids are never parsed from a joined string). A term recorded before the basis was stored rebuilds
 * with NO basis (its validity cannot be established, D-357). The database refuses an inconsistent basis.
 */
final class PostgresTenureBasisTest extends GovernancePostgresTestCase
{
    private function office(string $kind = 'editor'): void
    {
        $s = $this->store(self::A);
        self::assertRecorded((new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan(self::A, 'cc', [self::ROOT_A], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        $s = $this->store(self::A);
        $input = $kind === 'editor' ? PositionKindInput::newsletterEditor('bulletin', self::ROOT_A) : PositionKindInput::ordinary('Chair');
        self::assertRecorded((new CreatePositionHandler($s, $s, $s, $s, $this->authority))
            ->handle(new CreatePosition(self::A, 'office', 'cc', $input, true, 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
    }

    private function startTerm(string $tenure, string $person, int $from, BasisInput $basis): void
    {
        $s = $this->store(self::A);
        self::assertRecorded((new StartTenureHandler($s, $s, $s, $s, $this->authority))
            ->handle(new StartTenure(self::A, 'office', $tenure, $person, $from, null, $basis, 'P-registrar', 'registrar', 200, $this->key())));
    }

    private function storedBasis(string $tenure): ?Basis
    {
        $position = $this->store(self::A)->findPosition(TenantId::fromString(self::A), PositionId::fromString('office'));
        foreach ($position?->storedTenures() ?? [] as $t) {
            if ($t->id->value() === $tenure) {
                return $t->basis;
            }
        }
        $this->fail("tenure {$tenure} not found");
    }

    public function test_a_resolution_part_basis_round_trips_structured(): void
    {
        $this->office();
        $this->seedResolution(self::A, $this->organ(self::A), 'res/12', 'part/3', PartType::DesignateEditor, 15, ['person' => 'P-asha', 'series' => 'bulletin', 'unit' => self::ROOT_A]);
        $this->startTerm('t-1', 'P-asha', 20, BasisInput::resolutionPart('res/12', 'part/3'));

        $basis = $this->storedBasis('t-1');
        $this->assertEquals(Basis::resolutionPart(ResolutionId::fromString('res/12'), PartId::fromString('part/3')), $basis, 'ids containing "/" survive');
        $this->assertSame('res/12', $basis?->resolutionId()?->value());
    }

    public function test_a_registrar_record_basis_round_trips(): void
    {
        $this->office('chair');
        $this->startTerm('t-1', 'P-1', 20, BasisInput::registrarRecord('evidence:congress-minutes'));

        $this->assertEquals(Basis::registrarRecord('evidence:congress-minutes'), $this->storedBasis('t-1'));
    }

    public function test_a_term_recorded_before_the_basis_was_stored_rebuilds_without_a_basis(): void
    {
        $this->office('chair');
        $this->startTerm('t-1', 'P-1', 20, BasisInput::registrarRecord('evidence:x'));
        $this->db(self::A)->update('UPDATE gov_tenures SET basis_kind = NULL, basis_reference = NULL, basis_resolution_id = NULL, basis_part_id = NULL');

        $this->assertNull($this->storedBasis('t-1'), 'no basis: validity cannot be established (D-357, D-358)');
    }

    public function test_the_database_refuses_an_inconsistent_basis(): void
    {
        $this->office('chair');
        $this->startTerm('t-1', 'P-1', 20, BasisInput::registrarRecord('evidence:x'));

        foreach ([
            "UPDATE gov_tenures SET basis_kind = 'registrar-record', basis_reference = NULL",
            "UPDATE gov_tenures SET basis_kind = 'resolution-part', basis_resolution_id = NULL, basis_part_id = NULL",
            "UPDATE gov_tenures SET basis_kind = 'no-such-kind'",
        ] as $sql) {
            try {
                $this->db(self::A)->update($sql);
                $this->fail("accepted: {$sql}");
            } catch (QueryException) {
                $this->assertTrue(true);
            }
        }
    }
}
