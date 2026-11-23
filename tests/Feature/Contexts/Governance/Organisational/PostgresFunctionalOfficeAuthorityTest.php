<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\BasisInput;
use App\Contexts\Governance\Application\Organisational\CreatePosition;
use App\Contexts\Governance\Application\Organisational\CreatePositionHandler;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\FunctionalAct;
use App\Contexts\Governance\Application\Organisational\FunctionalOfficeAuthorityCheck;
use App\Contexts\Governance\Application\Organisational\PositionKindInput;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityVerdict;
use App\Contexts\Governance\Application\Organisational\StartTenure;
use App\Contexts\Governance\Application\Organisational\StartTenureHandler;
use App\Contexts\Governance\Domain\Organisational\Day;
use App\Contexts\Governance\Domain\Organisational\PartType;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;

/**
 * S3-1d-2 on PostgreSQL, through the PRODUCTION wiring (the routed organisation's own database): the stored basis of
 * a term (D-358) is what AuthorityCheck verifies and cites; a term without a stored basis is Unknown (D-357); a busy
 * boundary gives Unknown (GQ-1); another organisation is refused.
 */
final class PostgresFunctionalOfficeAuthorityTest extends GovernancePostgresTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->app->forgetScopedInstances();
        $this->app->instance(OrganisationContext::class, $this->contexts[self::A]);
    }

    protected function tearDown(): void
    {
        $this->app->forgetInstance(OrganisationContext::class);
        parent::tearDown();
    }

    private function editorOffice(string $office = 'editor', string $unit = self::ROOT_A, bool $establish = true): void
    {
        if ($establish) {
            $s = $this->store(self::A);
            self::assertRecorded((new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
                ->handle(new EstablishOrgan(self::A, 'cc', [self::ROOT_A], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        }
        $s = $this->store(self::A);
        self::assertRecorded((new CreatePositionHandler($s, $s, $s, $s, $this->authority))
            ->handle(new CreatePosition(self::A, $office, 'cc', PositionKindInput::newsletterEditor('bulletin', $unit), true, 12, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
    }

    private function appoint(string $person, BasisInput $basis, string $office = 'editor'): void
    {
        $s = $this->store(self::A);
        self::assertRecorded((new StartTenureHandler($s, $s, $s, $s, $this->authority))
            ->handle(new StartTenure(self::A, $office, 't-' . $person, $person, 20, null, $basis, 'P-registrar', 'registrar', 200, $this->key())));
    }

    /** Release 1 asks about the organisation's ROOT unit (D-114, D-351); the act names it (F1, D-360). */
    private function check(string $person, string $series = 'bulletin', string $organisation = self::A): AuthorityAnswer
    {
        $this->app->forgetScopedInstances();
        $root = UnitRef::of($organisation, $organisation === self::A ? self::ROOT_A : self::ROOT_B);

        return $this->app->make(FunctionalOfficeAuthorityCheck::class)
            ->check(TenantId::fromString($organisation), PersonRef::fromString($person), FunctionalAct::sendNewsletter($series, $root), Day::of(25));
    }

    /** D-361 on PostgreSQL: the cited part designates Ravi, not Asha: it does not support Asha's term. */
    public function test_d361_a_part_designating_another_person_does_not_authorise(): void
    {
        $this->editorOffice();
        $this->seedResolution(self::A, $this->organ(self::A), 'res-12', 'p-3', PartType::DesignateEditor, 15, ['person' => 'P-ravi', 'series' => 'bulletin', 'unit' => self::ROOT_A]);
        $this->appoint('P-asha', BasisInput::resolutionPart('res-12', 'p-3'));

        $a = $this->check('P-asha');

        $this->assertSame(AuthorityVerdict::NotAuthorised, $a->verdict);
        $this->assertSame('part-designates-another-appointment', $a->reason);
    }

    public function test_f1_a_district_editor_of_the_same_series_cannot_send_for_the_root_unit(): void
    {
        $this->editorOffice();
        $this->editorOffice('editor-district', self::DISTRICT_A, false);
        $this->appoint('P-ravi', BasisInput::registrarRecord('evidence:district-minutes'), 'editor-district');

        $a = $this->check('P-ravi');

        $this->assertSame(AuthorityVerdict::NotAuthorised, $a->verdict, 'the series name does not identify the unit (F1)');
        $this->assertSame('no-valid-term', $a->reason);
    }

    public function test_the_editor_appointed_by_a_resolution_is_authorised_with_its_citation(): void
    {
        $this->editorOffice();
        $this->seedResolution(self::A, $this->organ(self::A), 'res-12', 'p-3', PartType::DesignateEditor, 15, ['person' => 'P-asha', 'series' => 'bulletin', 'unit' => self::ROOT_A]);
        $this->appoint('P-asha', BasisInput::resolutionPart('res-12', 'p-3'));

        $a = $this->check('P-asha');

        $this->assertSame(AuthorityVerdict::Authorised, $a->verdict);
        $this->assertSame('t-P-asha', $a->tenureRef);
        $this->assertSame('worked-out', $a->competenceKind);
        $this->assertSame('art. 9 (statutes-v3)', $a->citation);
        $this->assertSame(['res-12', 'p-3'], [$a->resolutionRef, $a->partRef]);
        $this->assertNotNull($a->closedThrough);
    }

    public function test_an_editor_recorded_from_evidence_is_authorised_as_such_and_anyone_else_is_not(): void
    {
        $this->editorOffice();
        $this->appoint('P-asha', BasisInput::registrarRecord('evidence:congress-minutes'));

        $this->assertSame('recorded-from-evidence', $this->check('P-asha')->competenceKind);
        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check('P-admin')->verdict, 'no software role authorises (D-58, D-352)');
        $this->assertSame(AuthorityVerdict::NotAuthorised, $this->check('P-asha', 'youth-letter')->verdict, 'another series');
    }

    public function test_a_term_recorded_before_the_basis_was_stored_is_unknown(): void
    {
        $this->editorOffice();
        $this->appoint('P-asha', BasisInput::registrarRecord('evidence:x'));
        $this->db(self::A)->update('UPDATE gov_tenures SET basis_kind = NULL, basis_reference = NULL, basis_resolution_id = NULL, basis_part_id = NULL');

        $a = $this->check('P-asha');

        $this->assertSame(AuthorityVerdict::Unknown, $a->verdict);
        $this->assertSame('basis-not-established', $a->reason);
    }

    public function test_gq_1_a_busy_boundary_gives_unknown_never_not_authorised(): void
    {
        $this->editorOffice();
        $this->appoint('P-asha', BasisInput::registrarRecord('evidence:x'));
        $this->check('P-asha');   // a first committed boundary

        $name = $this->contexts[self::A]->connection->getName();
        config(["database.connections.{$name}_holder" => config("database.connections.{$name}")]);
        $holder = DB::connection("{$name}_holder");
        $holder->beginTransaction();
        $holder->selectOne('SELECT 1 FROM gov_decision_log_heads FOR UPDATE');
        try {
            $a = $this->check('P-admin');
            $this->assertSame(AuthorityVerdict::Unknown, $a->verdict);
            $this->assertSame('boundary-not-closed', $a->reason);
        } finally {
            $holder->rollBack();
            DB::disconnect("{$name}_holder");
            config(["database.connections.{$name}_holder" => null]);
        }
    }

    public function test_another_organisation_is_refused(): void
    {
        $this->expectException(NotTheRoutedOrganisation::class);
        $this->check('P-asha', 'bulletin', self::B);
    }
}
