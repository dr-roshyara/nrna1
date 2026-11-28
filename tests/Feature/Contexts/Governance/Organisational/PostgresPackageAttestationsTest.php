<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Governance\Organisational;

use App\Contexts\Governance\Application\Organisational\AttestedMembershipAuthorityCheck;
use App\Contexts\Governance\Application\Organisational\EstablishOrgan;
use App\Contexts\Governance\Application\Organisational\EstablishOrganHandler;
use App\Contexts\Governance\Application\Organisational\KnowledgeBoundaryQuery;
use App\Contexts\Governance\Application\Organisational\Ports\ResolutionRepository;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\AuthorityVerdict;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestationsAnswer;
use App\Contexts\Governance\Application\Organisational\PublishedLanguage\PackageAttestationsOutcome;
use App\Contexts\Governance\Application\Organisational\RegisterPackageAttestations;
use App\Contexts\Governance\Domain\Organisational\CompetenceEvaluation;
use App\Contexts\Governance\Domain\Organisational\Resolution;
use App\Contexts\Governance\Domain\Organisational\ResolutionId;
use App\Contexts\Platform\Infrastructure\OrganisationContext;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;

/**
 * GB-4 on PostgreSQL (PBDIGIT-425; D-443), through the PRODUCTION wiring (the routed organisation's own database):
 * jsonb package matching; several attestations and fingerprints; organisation isolation both ways; unreadable evidence
 * fails closed; a busy boundary gives unknown; no Governance fact is recorded; never inside an open transaction; and
 * C-2 under Option A — one close, both reads within it, including a conflict committed after the close but before the
 * package read (the monotone, safe direction, §8a). Synthetic data only.
 */
final class PostgresPackageAttestationsTest extends GovernancePostgresTestCase
{
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';
    private const FP_OTHER = 'sha256:9999999999999999999999999999999999999999999999999999999999999999';
    private const FP_V = 'sha256:2222222222222222222222222222222222222222222222222222222222222222';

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
    private static function content(string $fingerprint = self::FP_P, string $snapshot = 'snap-001'): array
    {
        return ['package' => 'pkg-001', 'packageFingerprint' => $fingerprint, 'referenceDate' => '2026-11-01', 'snapshot' => $snapshot,
            'snapshotFingerprint' => self::FP_V, 'validationVersion' => 'v1'];
    }

    private function organEstablished(string $organisation = self::A, string $root = self::ROOT_A): void
    {
        $s = $this->store($organisation);
        self::assertRecorded((new EstablishOrganHandler($s, $s, $this->units, $s, $this->authority))
            ->handle(new EstablishOrgan($organisation, 'cc', [$root], 10, self::evidence(), 'P-registrar', 'registrar', 200, $this->key())));
    }

    private function attest(string $resolution, array $content, int $decisionDay = 40, string $organisation = self::A): void
    {
        $this->seedAttestation($organisation, $this->organ($organisation), $resolution, 'p-att', $decisionDay, $decisionDay + 1,
            static fn (): CompetenceEvaluation => CompetenceEvaluation::workedOut('art. 9', 'statutes-v3', ['quorum' => 'met']), $content);
    }

    private function list(string $organisation = self::A): PackageAttestationsAnswer
    {
        $this->app->forgetScopedInstances();

        return $this->app->make(RegisterPackageAttestations::class)->list(TenantId::fromString($organisation), 'pkg-001');
    }

    public function test_gb4_jsonb_matching_lists_every_attestation_of_the_package_in_order(): void
    {
        $this->organEstablished();
        $this->attest('res-b', self::content(snapshot: 'snap-002'), 41);
        $this->attest('res-a', self::content(), 40);
        $this->attest('res-x', ['package' => 'pkg-other'] + self::content(), 39);

        $answer = $this->list();

        $this->assertSame(PackageAttestationsOutcome::Consistent, $answer->outcome, 'a different snapshot is reported, not a conflict (Q-G2)');
        $this->assertSame(['res-a', 'res-b'], array_map(static fn ($a) => $a->resolutionRef, $answer->attestations), 'only pkg-001, in order');
        $this->assertIsInt($answer->closedThrough);
    }

    public function test_gb4_different_package_fingerprints_conflict(): void
    {
        $this->organEstablished();
        $this->attest('res-a', self::content(), 40);
        $this->attest('res-b', self::content(self::FP_OTHER), 41);
        $this->attest('res-c', self::content(), 42);

        $answer = $this->list();

        $this->assertSame(PackageAttestationsOutcome::Conflicting, $answer->outcome);
        $this->assertCount(3, $answer->attestations);
    }

    public function test_gb4_another_organisations_database_never_answers_and_a_non_routed_organisation_raises(): void
    {
        $this->organEstablished();
        $this->attest('res-a', self::content(), 40);

        $this->route(self::B);
        $this->assertSame(PackageAttestationsOutcome::None, $this->list(self::B)->outcome, "B's own database holds no attestation of pkg-001");

        $this->route(self::A);
        $this->expectException(NotTheRoutedOrganisation::class);
        $this->list(self::B);
    }

    public function test_gb4_an_unreadable_attestation_of_the_package_fails_closed(): void
    {
        $this->organEstablished();
        $this->attest('res-a', self::content(), 40);
        // a stored row whose attest part no longer reads (rows are insert-only; this simulates damaged content)
        $this->db(self::A)->statement("INSERT INTO gov_resolutions (organisation_id, id, decider, sitting, decision_day, procedure_evidence, recorder, recording_authority, parts)
            SELECT organisation_id, 'res-bad', decider, sitting, decision_day, procedure_evidence, recorder, recording_authority,
                   jsonb_set(parts, '{0,content}', (parts->0->'content') - 'snapshotFingerprint')
            FROM gov_resolutions WHERE organisation_id = ? AND id = 'res-a'", [self::A]);

        $answer = $this->list();

        $this->assertSame([PackageAttestationsOutcome::Unknown, 'basis-not-established'], [$answer->outcome, $answer->reason]);
    }

    public function test_gb4_a_busy_boundary_gives_unknown_never_none(): void
    {
        $this->organEstablished();
        $this->list();   // a first committed boundary
        $name = $this->contexts[self::A]->connection->getName();
        config(["database.connections.{$name}_holder" => config("database.connections.{$name}")]);
        $holder = DB::connection("{$name}_holder");
        $holder->beginTransaction();
        $holder->selectOne('SELECT 1 FROM gov_decision_log_heads FOR UPDATE');
        try {
            $answer = $this->list();
            $this->assertSame([PackageAttestationsOutcome::Unknown, 'boundary-not-closed'], [$answer->outcome, $answer->reason]);
        } finally {
            $holder->rollBack();
            DB::disconnect("{$name}_holder");
            config(["database.connections.{$name}_holder" => null]);
        }
    }

    public function test_gb4_reading_records_no_governance_fact_and_refuses_an_open_transaction(): void
    {
        $this->organEstablished();
        $this->attest('res-a', self::content(), 40);
        $before = $this->counts(self::A);
        $this->list();
        $this->assertSame($before, $this->counts(self::A), 'only the boundary close writes, to its head row');

        $db = $this->db(self::A);
        $db->beginTransaction();
        try {
            $this->list();
            $this->fail('the read must refuse inside an open transaction');
        } catch (\LogicException) {
            $this->assertSame(1, $db->transactionLevel());
        } finally {
            $db->rollBack();
        }
    }

    public function test_c2_refuses_a_conflicting_package_on_postgresql(): void
    {
        $this->organEstablished();
        $this->attest('res-a', self::content(), 40);
        $this->attest('res-b', self::content(self::FP_OTHER), 41);
        $this->app->forgetScopedInstances();

        $a = $this->app->make(AttestedMembershipAuthorityCheck::class)
            ->check(TenantId::fromString(self::A), 'res-a', 'p-att', 'pkg-001', self::FP_P, 'snap-001', self::FP_V, 100);

        $this->assertSame([AuthorityVerdict::NotAuthorised, 'conflicting-attestations'], [$a->verdict, $a->reason]);
    }

    /**
     * GB4-1: a package stored as a JSON number (or boolean) is read by C-1/C-2 as its string form ((string) cast). The
     * jsonb scan must find it, or a conflicting attestation stored that way is invisible and C-2 authorises (fail open).
     */
    public function test_gb4_1_a_package_stored_as_a_json_number_or_boolean_is_found_and_its_conflict_refuses(): void
    {
        $this->organEstablished();
        $this->attest('res-a', ['package' => '123'] + self::content(), 40);
        $this->attest('res-b', ['package' => 123] + self::content(self::FP_OTHER), 41);
        $this->attest('res-c', ['package' => '1'] + self::content(), 42);
        $this->attest('res-d', ['package' => true] + self::content(self::FP_OTHER), 43);
        $this->assertSame('number', $this->db(self::A)->selectOne("SELECT jsonb_typeof(parts->0->'content'->'package') AS t FROM gov_resolutions WHERE id = 'res-b'")->t);
        $this->app->forgetScopedInstances();

        $numeric = $this->app->make(RegisterPackageAttestations::class)->list(TenantId::fromString(self::A), '123');
        $boolean = $this->app->make(RegisterPackageAttestations::class)->list(TenantId::fromString(self::A), '1');
        $c2 = $this->app->make(AttestedMembershipAuthorityCheck::class)
            ->check(TenantId::fromString(self::A), 'res-a', 'p-att', '123', self::FP_P, 'snap-001', self::FP_V, 100);

        $this->assertSame([PackageAttestationsOutcome::Conflicting, ['res-a', 'res-b']],
            [$numeric->outcome, array_map(static fn ($a) => $a->resolutionRef, $numeric->attestations)]);
        $this->assertSame([PackageAttestationsOutcome::Conflicting, ['res-c', 'res-d']],
            [$boolean->outcome, array_map(static fn ($a) => $a->resolutionRef, $boolean->attestations)]);
        $this->assertSame([AuthorityVerdict::NotAuthorised, 'conflicting-attestations'], [$c2->verdict, $c2->reason], 'never fail open');
    }

    /**
     * GB4-5 (documented behaviour, not an answer): damage below the attested content — here an unknown competence kind
     * — cannot be decoded into a resolution at all. The read then RAISES (never an answer, never Authorised), as C-1 and
     * C-2 already do for a damaged cited row. Since GB-4 this reaches every question about the package, including C-2
     * for a healthy citation: one damaged attestation of a package blocks the package until it is repaired.
     */
    public function test_gb4_5_a_resolution_that_cannot_be_decoded_raises_never_answers(): void
    {
        $this->organEstablished();
        $this->attest('res-a', self::content(), 40);
        $this->db(self::A)->statement("INSERT INTO gov_resolutions (organisation_id, id, decider, sitting, decision_day, procedure_evidence, recorder, recording_authority, parts)
            SELECT organisation_id, 'res-damaged', decider, sitting, decision_day, procedure_evidence, recorder, recording_authority,
                   jsonb_set(parts, '{0,evaluation,kind}', '\"no-such-kind\"')
            FROM gov_resolutions WHERE organisation_id = ? AND id = 'res-a'", [self::A]);

        foreach ([
            'list' => fn () => $this->list(),
            'C-2 for the healthy res-a' => fn () => $this->app->make(AttestedMembershipAuthorityCheck::class)
                ->check(TenantId::fromString(self::A), 'res-a', 'p-att', 'pkg-001', self::FP_P, 'snap-001', self::FP_V, 100),
        ] as $question => $ask) {
            $this->app->forgetScopedInstances();
            try {
                $ask();
                $this->fail("{$question}: an undecodable resolution must raise, never answer");
            } catch (\ValueError) {
                $this->addToAssertionCount(1);
            }
        }
    }

    /**
     * GB4-4 (the isolation the second SQL guard defends): an organisation's database cannot hold another organisation's
     * Governance rows at all — gov_organs references organisation_identity, which holds exactly ONE row (this
     * organisation), and gov_resolutions references gov_organs. So the `organisation_id` filter in the scan cannot be
     * observed by a test without disabling these constraints; it is defence in depth behind the schema.
     */
    public function test_gb4_4_the_schema_refuses_another_organisations_rows_in_this_database(): void
    {
        $db = $this->db(self::A);
        foreach ([
            'a second identity row' => static fn () => $db->insert('INSERT INTO organisation_identity (id) VALUES (?)', [self::B]),
            "B's organ in A's database" => static fn () => $db->insert('INSERT INTO gov_organs (organisation_id, id, established_on) VALUES (?, ?, 10)', [self::B, 'cc']),
        ] as $what => $insert) {
            try {
                $db->transaction($insert);
                $this->fail("{$what} must be refused by the schema");
            } catch (\Illuminate\Database\QueryException $e) {
                $this->assertContains($e->errorInfo[0] ?? null, ['23505', '23503'], "{$what}: a unique or foreign-key violation");
            }
        }
    }

    public function test_c2_sees_a_conflict_committed_after_its_close_but_before_its_package_read(): void
    {
        // §8a: one close, then the part read, then the package read. A conflicting attestation committed BETWEEN the two
        // reads is seen (immutable attestations: a later read can only reveal more) — the safe direction
        $this->organEstablished();
        $this->attest('res-a', self::content(), 40);
        $this->app->forgetScopedInstances();
        $real = $this->app->make(ResolutionRepository::class);
        $seam = function (): void {
            $this->attest('res-late', self::content(self::FP_OTHER), 41);
        };
        $resolutions = new class ($real, $seam) implements ResolutionRepository {
            private bool $fired = false;

            public function __construct(private readonly ResolutionRepository $inner, private readonly \Closure $afterPartRead)
            {
            }

            public function findResolution(TenantId $organisation, ResolutionId $id): ?Resolution
            {
                $found = $this->inner->findResolution($organisation, $id);
                if (!$this->fired) {
                    $this->fired = true;
                    ($this->afterPartRead)();
                }

                return $found;
            }

            public function findResolutionsAttestingPackage(TenantId $organisation, string $package): array
            {
                return $this->inner->findResolutionsAttestingPackage($organisation, $package);
            }
        };

        $a = (new AttestedMembershipAuthorityCheck($this->app->make(KnowledgeBoundaryQuery::class), $resolutions))
            ->check(TenantId::fromString(self::A), 'res-a', 'p-att', 'pkg-001', self::FP_P, 'snap-001', self::FP_V, 100);

        $this->assertSame([AuthorityVerdict::NotAuthorised, 'conflicting-attestations'], [$a->verdict, $a->reason]);
    }
}
