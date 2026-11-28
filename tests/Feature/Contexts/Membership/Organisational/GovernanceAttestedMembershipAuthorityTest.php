<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Membership\Organisational;

use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Membership\Application\Organisational\Ports\AuthorityCheckPort;
use App\Contexts\Membership\Application\Organisational\Ports\AuthorityRequest;
use App\Contexts\Membership\Application\Organisational\Ports\MembershipAct;
use App\Contexts\Membership\Application\Organisational\RecordAttestedMembership;
use App\Contexts\Membership\Application\Organisational\RecordAttestedMembershipHandler;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresLedgerClockReader;
use App\Contexts\Membership\Infrastructure\Organisational\PostgresMemberRepository;
use Illuminate\Support\Facades\DB;
use App\Contexts\Membership\Domain\Organisational\AttestedCitation;
use App\Contexts\Membership\Domain\Organisational\AuthorityOutcome;
use App\Contexts\Membership\Domain\Organisational\CompetenceKind;
use App\Contexts\Membership\Domain\Organisational\PersonRef;
use App\Contexts\Membership\Domain\Organisational\TimePoint;
use App\Contexts\Membership\Infrastructure\Adapters\Governance\GovernanceAttestedMembershipAuthority;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Tests\Feature\Contexts\Governance\Organisational\GovernancePostgresTestCase;

/**
 * PBDIGIT-401 / FWJ S-4 (D-396, D-405, D-406, D-412, D-439) on PostgreSQL: Membership's adapter over Governance's REAL
 * published `AttestedMembershipAuthorityCheck`, against an attestation recorded in the organisation's own database.
 * - the recording date (a Membership day) is asked as a Governance day (+719 162, through GovernanceDays);
 * - Governance's verdict and reason are carried unchanged (D-405); an Authorised answer becomes evidence on the fact;
 * - the adapter answers `record-attested-membership` ONLY (not MEM-05), and only S-4's handler is given it.
 */
final class GovernanceAttestedMembershipAuthorityTest extends GovernancePostgresTestCase
{
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';
    private const FP_V = 'sha256:2222222222222222222222222222222222222222222222222222222222222222';

    protected function setUp(): void
    {
        parent::setUp();
        $this->app->forgetScopedInstances();
        $this->app->instance(OrganisationContext::class, $this->contexts[self::A]);
        // organ "cc" of A, and the attested part res-att/p-att: decided 2026-11-20, in effect from 2026-11-21
        $s = $this->store(self::A);
        self::assertRecorded((new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan(self::A, 'cc', [self::ROOT_A], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
        $this->seedAttestation(self::A, $this->organ(self::A), 'res-att', 'p-att', GovernanceDays::dayOf(2026, 11, 20), GovernanceDays::dayOf(2026, 11, 21),
            static fn (): CompetenceEvaluation => CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', ['quorum' => 'met']),
            ['package' => 'pkg-001', 'packageFingerprint' => self::FP_P, 'referenceDate' => '2026-11-01', 'snapshot' => 'snap-001',
                'snapshotFingerprint' => self::FP_V, 'validationVersion' => 'v1']);
    }

    protected function tearDown(): void
    {
        $this->app->forgetInstance(OrganisationContext::class);
        parent::tearDown();
    }

    /**
     * A Membership day ordinal (days since 1970-01-01) for a civil date. The offset 719 162 is hard-coded HERE on
     * purpose (review S4-12): it is the test's independent oracle for the adapter, which takes it from GovernanceDays.
     */
    private static function membershipDay(int $y, int $m, int $d): int
    {
        return GovernanceDays::dayOf($y, $m, $d) - 719162;
    }

    private static function citation(string $packageFingerprint = self::FP_P, string $part = 'p-att', string $resolution = 'res-att'): AttestedCitation
    {
        return AttestedCitation::of($resolution, $part, 'pkg-001', $packageFingerprint, 'snap-001', self::FP_V, self::membershipDay(2026, 11, 1));
    }

    private function ask(int $recordingDay, ?AttestedCitation $citation = null)
    {
        $this->app->forgetScopedInstances();

        return $this->app->make(GovernanceAttestedMembershipAuthority::class)->check(TenantId::fromString(self::A),
            new AuthorityRequest(MembershipAct::RecordAttested, 'importer-1', PersonRef::fromString('P1'), null, TimePoint::of($recordingDay), null, 'k1',
                citation: $citation ?? self::citation()));
    }

    /** handler + Governance adapter + the real PostgreSQL ledger (review S4-5 (a)) */
    private function recordThroughTheHandler(string $person, string $key, ?AttestedCitation $citation = null)
    {
        $this->app->forgetScopedInstances();
        // the ledger's organisation row (its foreign key), as the other PostgreSQL ledger tests insert it
        DB::table('organisations')->insertOrIgnore(['id' => self::A, 'name' => 'synthetic', 'slug' => 'synthetic-' . self::A, 'type' => 'tenant', 'created_at' => now(), 'updated_at' => now()]);
        $handler = new RecordAttestedMembershipHandler(new PostgresMemberRepository(DB::connection(), new PostgresLedgerClockReader()),
            $this->app->make(GovernanceAttestedMembershipAuthority::class));

        return $handler->handle(new RecordAttestedMembership(self::A, $person, 'M-' . $person, 'A-' . $person, self::membershipDay(2026, 10, 1),
            self::membershipDay(2026, 11, 25), self::membershipDay(2027, 10, 1), false, $citation ?? self::citation(), 'importer-1', null, $key));
    }

    public function test_the_assembled_path_records_the_fact_with_its_citation_in_the_ledger(): void
    {
        $outcome = $this->recordThroughTheHandler('P1', 'k1');

        $this->assertTrue($outcome->isAppended());
        $member = (new PostgresMemberRepository(DB::connection(), new PostgresLedgerClockReader()))->findByHolder(TenantId::fromString(self::A), PersonRef::fromString('P1'));
        $provenance = $member?->log()[0]->fact()->provenance();
        $this->assertTrue(self::citation()->equals($provenance?->citation()), 'read back from PostgreSQL with its reference date');
        $this->assertSame(AuthorityOutcome::Authorised, $provenance?->authorityEvidence()?->basis()?->outcome());
    }

    public function test_the_assembled_path_refuses_a_wrong_fingerprint_appends_nothing_and_carries_governances_reason(): void
    {
        $outcome = $this->recordThroughTheHandler('P2', 'k2', self::citation('sha256:' . str_repeat('9', 64)));

        $this->assertSame('attestation-does-not-match', $outcome->authorityReason(), 'review S4-1: the reason reaches the caller');
        $this->assertNull((new PostgresMemberRepository(DB::connection(), new PostgresLedgerClockReader()))->findByHolder(TenantId::fromString(self::A), PersonRef::fromString('P2'))?->log()[0] ?? null);
    }

    public function test_a_recording_date_exactly_on_the_effective_day_authorises_s4_5c(): void
    {
        $decision = $this->ask(self::membershipDay(2026, 11, 21));

        $this->assertTrue($decision->evidence()->result(), 'the day before is refused (above); the day itself is authorised: both sides of the conversion');
        $this->assertContains('evaluated-gday:' . GovernanceDays::dayOf(2026, 11, 21), $decision->evidence()->basis()->evidence(), 'Governance echoes the day it evaluated (D-406 (2))');
    }

    public function test_a_declared_competence_gap_is_undetermined_never_authorised_s4_5b(): void
    {
        $this->seedAttestation(self::A, $this->organ(self::A), 'res-gap', 'p-gap', GovernanceDays::dayOf(2026, 11, 20), GovernanceDays::dayOf(2026, 11, 21),
            static fn (): CompetenceEvaluation => CompetenceEvaluation::gapDeclared('art. 9', 'statutes-v3', 'synthetic gap'),
            ['package' => 'pkg-001', 'packageFingerprint' => self::FP_P, 'referenceDate' => '2026-11-01', 'snapshot' => 'snap-001',
                'snapshotFingerprint' => self::FP_V, 'validationVersion' => 'v1']);

        $decision = $this->ask(self::membershipDay(2026, 11, 25), self::citation(part: 'p-gap', resolution: 'res-gap'));

        $this->assertSame(AuthorityOutcome::Undetermined, $decision->evidence()->basis()->outcome());
        $this->assertSame('competence-undetermined', $decision->evidence()->basis()->reason(), 'D-405: carried unchanged, fail closed');
    }

    public function test_an_attested_part_in_effect_on_the_recording_date_authorises_with_its_evidence(): void
    {
        $recorded = self::membershipDay(2026, 11, 25);

        $decision = $this->ask($recorded);

        $basis = $decision->evidence()->basis();
        $this->assertTrue($decision->evidence()->result());
        $this->assertSame(AuthorityOutcome::Authorised, $basis->outcome());
        $this->assertSame(CompetenceKind::WorkedOut, $basis->competenceKind());
        $this->assertSame($recorded, $basis->evaluatedFor()->ordinal(), 'evaluated for the recording date, in Membership days (T-2)');
        $this->assertSame('res-att/p-att', $basis->decisionRef());
        $this->assertContains('sitting:sitting-res-att', $basis->evidence());
        $this->assertContains('organ:cc', $basis->evidence(), 'review S4-8: which organ attested');
        $this->assertContains('decision-gday:' . GovernanceDays::dayOf(2026, 11, 20), $basis->evidence(), 'review S4-8: the unit is in the label');
    }

    public function test_a_recording_date_before_the_part_takes_effect_is_refused_with_governances_reason(): void
    {
        $decision = $this->ask(self::membershipDay(2026, 11, 20));

        $this->assertFalse($decision->evidence()->result());
        $this->assertSame(AuthorityOutcome::NotAuthorised, $decision->evidence()->basis()->outcome());
        $this->assertSame('part-not-yet-in-effect', $decision->evidence()->basis()->reason(), 'the reason carried unchanged (D-405)');
    }

    public function test_a_fingerprint_that_does_not_match_the_attestation_is_refused(): void
    {
        $decision = $this->ask(self::membershipDay(2026, 11, 25), self::citation('sha256:' . str_repeat('9', 64)));

        $this->assertSame(AuthorityOutcome::NotAuthorised, $decision->evidence()->basis()->outcome());
        $this->assertSame('attestation-does-not-match', $decision->evidence()->basis()->reason());
    }

    /** review S4-13: the adapter returns before its Governance call (a code path); no spy proves the absence of the call */
    public function test_any_other_act_is_refused(): void
    {
        $decision = $this->app->make(GovernanceAttestedMembershipAuthority::class)->check(TenantId::fromString(self::A),
            new AuthorityRequest(MembershipAct::Admit, 'registrar-1', PersonRef::fromString('P1'), null, TimePoint::of(self::membershipDay(2026, 11, 25)), null, 'k2'));

        $this->assertFalse($decision->evidence()->result());
        $this->assertSame(AuthorityOutcome::NotAuthorised, $decision->evidence()->basis()->outcome());
        $this->assertSame('not-record-attested-membership', $decision->evidence()->basis()->reason(), 'not MEM-05: this adapter answers one act');
    }

    public function test_only_s4s_handler_is_given_the_governance_adapter(): void
    {
        $this->assertSame(GovernanceAttestedMembershipAuthority::class,
            $this->app->contextual[RecordAttestedMembershipHandler::class][AuthorityCheckPort::class] ?? null);
        $this->assertFalse($this->app->bound(AuthorityCheckPort::class), 'no global binding: every other act is unchanged (MEM-05)');
    }
}
