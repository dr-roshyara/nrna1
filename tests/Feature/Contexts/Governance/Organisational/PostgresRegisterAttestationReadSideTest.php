<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\AttestedMembershipAuthorityCheck;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityBasisKind;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityVerdict;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\RegisterAttestationAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\RegisterAttestationOutcome;
use App\Contexts\Governance\Application\Organisational\RegisterAttestationLookup;
use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Governance\Domain\Organisational\PersonRef;
use App\Contexts\Governance\Domain\Organisational\PositionId;
use App\Contexts\Governance\Domain\Organisational\RuleCitation;
use App\Contexts\Governance\Domain\Organisational\SittingRef;
use App\Contexts\Governance\Domain\Organisational\UnitRef;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;

/**
 * S-2a-2 on PostgreSQL (plan rev 6 §8 steps 19–23), through the PRODUCTION wiring (the routed organisation's own
 * database; both classes resolve through the existing port bindings, no new binding):
 * - 19: a worked-out and an asserted attestation round-trip (the rules-document fingerprint survives jsonb);
 * - 20: organisation isolation, both ways (another organisation's own database never answers; a non-routed
 *   organisation is an exception, not an answer);
 * - 21: a held decision-log head gives Unknown;
 * - 22: a read records no Governance fact (only the boundary close writes, to its head row);
 * - 23: never asked inside an open transaction.
 */
final class PostgresRegisterAttestationReadSideTest extends GovernancePostgresTestCase
{
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';
    private const FP_V = 'sha256:2222222222222222222222222222222222222222222222222222222222222222';
    private const FP_RULES = 'sha256:3333333333333333333333333333333333333333333333333333333333333333';

    protected function setUp(): void
    {
        parent::setUp();
        $this->route(self::A);
    }

    protected function tearDown(): void
    {
        $this->app->forgetInstance(OrganisationContext::class);
        parent::tearDown();
    }

    private function route(string $organisation): void
    {
        $this->app->forgetScopedInstances();
        $this->app->instance(OrganisationContext::class, $this->contexts[$organisation]);
    }

    /** @return array<string, string> */
    private static function attestation(): array
    {
        return ['package' => 'pkg-001', 'packageFingerprint' => self::FP_P, 'referenceDate' => '2026-11-01', 'snapshot' => 'snap-001',
            'snapshotFingerprint' => self::FP_V, 'validationVersion' => 'v1'];
    }

    /** Organ "cc" of A, attached to A's root unit from day 10, and attestation res-att/p-att (decided day 40, effective day 41). */
    private function attested(bool $asserted): void
    {
        $s = $this->store(self::A);
        self::assertRecorded((new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan(self::A, 'cc', [self::ROOT_A], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        $evaluation = $asserted
            ? static fn (SittingRef $sitting): CompetenceEvaluation => CompetenceEvaluation::asserted(RuleCitation::of('art. 12', 'statutes-v4', self::FP_RULES),
                $sitting, PersonRef::fromString('P-registrar'), PositionId::fromString('registrar'), UnitRef::of(self::A, self::ROOT_A))
            : static fn (SittingRef $sitting): CompetenceEvaluation => CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', ['quorum' => 'met']);
        $this->seedAttestation(self::A, $this->organ(self::A), 'res-att', 'p-att', 40, 41, $evaluation, self::attestation());
    }

    private function find(string $organisation = self::A): RegisterAttestationAnswer
    {
        $this->app->forgetScopedInstances();

        return $this->app->make(RegisterAttestationLookup::class)->find(TenantId::fromString($organisation), 'res-att', 'p-att');
    }

    private function check(string $organisation = self::A, int $day = 41): AuthorityAnswer
    {
        $this->app->forgetScopedInstances();

        return $this->app->make(AttestedMembershipAuthorityCheck::class)
            ->check(TenantId::fromString($organisation), 'res-att', 'p-att', 'pkg-001', self::FP_P, 'snap-001', self::FP_V, $day);
    }

    /** Step 19a: a worked-out attestation is Found and Authorised on the organisation's own database. */
    public function test_s2a2_a_worked_out_attestation_is_found_and_authorised_on_postgresql(): void
    {
        $this->attested(asserted: false);

        $found = $this->find();
        $this->assertSame(RegisterAttestationOutcome::Found, $found->outcome);
        $this->assertSame(['pkg-001', self::FP_P, 'snap-001', self::FP_V], [$found->package, $found->packageFingerprint, $found->snapshot, $found->snapshotFingerprint]);
        $this->assertNull($found->ruleDocumentFingerprint);

        $a = $this->check();
        $this->assertSame(AuthorityVerdict::Authorised, $a->verdict);
        $this->assertSame(AuthorityBasisKind::OrganPart, $a->basisKind);
        $this->assertSame(['cc', 'sitting-res-att', 41, 40, 41], [$a->organRef, $a->sittingRef, $a->day, $a->decisionDay, $a->effectiveDay]);
        $this->assertIsInt($a->closedThrough);
    }

    /** Step 19b (I-11): an asserted attestation round-trips through jsonb with its rules-document fingerprint. */
    public function test_s2a2_an_asserted_attestation_round_trips_with_its_rules_document_fingerprint(): void
    {
        $this->attested(asserted: true);

        $found = $this->find();
        $this->assertSame(['asserted', 'art. 12', 'statutes-v4', self::FP_RULES], [$found->competenceKind, $found->ruleRef, $found->policyVersion, $found->ruleDocumentFingerprint]);

        $a = $this->check();
        $this->assertSame(AuthorityVerdict::Authorised, $a->verdict);
        $this->assertSame(self::FP_RULES, $a->ruleDocumentFingerprint);
    }

    /** Step 20a (I-2): routed to B's own database, B asks for A's citation: not found; A's evidence is not discoverable. */
    public function test_s2a2_another_organisations_own_database_never_answers_for_this_citation(): void
    {
        $this->attested(asserted: false);
        $this->route(self::B);

        $this->assertSame([RegisterAttestationOutcome::NotFound, 'no-such-attestation'], [$this->find(self::B)->outcome, $this->find(self::B)->reason]);
        $a = $this->check(self::B);
        $this->assertSame([AuthorityVerdict::NotAuthorised, 'no-such-attestation'], [$a->verdict, $a->reason]);
    }

    /** Step 20b (I-2): naming an organisation that is not the routed one is an error, never an answer. */
    public function test_s2a2_a_non_routed_organisation_is_refused_by_the_routing(): void
    {
        $this->attested(asserted: false);

        $this->expectException(NotTheRoutedOrganisation::class);
        $this->check(self::B);   // A is routed
    }

    /** Step 21 (I-3): a held decision-log head gives Unknown `boundary-not-closed`, never NotFound or NotAuthorised. */
    public function test_s2a2_a_busy_boundary_gives_unknown(): void
    {
        $this->attested(asserted: false);
        $this->check();   // a first committed boundary

        $name = $this->contexts[self::A]->connection->getName();
        config(["database.connections.{$name}_holder" => config("database.connections.{$name}")]);
        $holder = DB::connection("{$name}_holder");
        $holder->beginTransaction();
        $holder->selectOne('SELECT 1 FROM gov_decision_log_heads FOR UPDATE');
        try {
            $this->assertSame([RegisterAttestationOutcome::Unknown, 'boundary-not-closed'], [$this->find()->outcome, $this->find()->reason]);
            $a = $this->check();
            $this->assertSame([AuthorityVerdict::Unknown, 'boundary-not-closed'], [$a->verdict, $a->reason]);
        } finally {
            $holder->rollBack();
            DB::disconnect("{$name}_holder");
            config(["database.connections.{$name}_holder" => null]);
        }
    }

    /** Step 22 (I-10): no Governance fact is recorded by either question; only the boundary close writes, to its head row. */
    public function test_s2a2_reading_records_no_governance_fact(): void
    {
        $this->attested(asserted: true);
        $before = $this->counts(self::A);

        $this->find();
        $this->check();
        $this->check(day: 1_000_000);

        $this->assertSame($before, $this->counts(self::A), 'every Governance table and the outbox are unchanged');
    }

    /** Step 23 (contract): both questions refuse to run inside an open transaction; the caller's transaction is untouched. */
    public function test_s2a2_neither_question_runs_inside_an_open_transaction(): void
    {
        $this->attested(asserted: false);
        $db = $this->db(self::A);
        $db->beginTransaction();
        try {
            foreach (['lookup' => fn () => $this->find(), 'authority' => fn () => $this->check()] as $question => $ask) {
                try {
                    $ask();
                    $this->fail("{$question}: must refuse inside an open transaction");
                } catch (\LogicException) {
                    $this->assertSame(1, $db->transactionLevel(), "{$question}: the caller's transaction is untouched");
                }
            }
        } finally {
            $db->rollBack();
        }
    }
}
