<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Organisation\Application\Import\Ports\AttestationReads;
use App\Contexts\Organisation\Application\Import\Ports\CitedPartAnswer;
use App\Contexts\Organisation\Application\Import\Ports\PackageAttestationsList;
use App\Contexts\Organisation\Domain\Import\AttestedPart;
use App\Contexts\Organisation\Infrastructure\Import\GovernanceAttestationReads;
use App\Contexts\Platform\Infrastructure\Published\NotTheRoutedOrganisation;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use Illuminate\Support\Facades\DB;

/**
 * S-5 Step 4, slice 4.1 (PBDIGIT-433; plan Rev 2.3 §C, §G "PostgreSQL, adapter"; D-473 G1, G6) on the throwaway cluster:
 * Organisation's `AttestationReads` port, through the PRODUCTION binding, over Governance's REAL published C-1
 * (`RegisterAttestationLookup`) and GB-4 (`RegisterPackageAttestations`) on the routed organisation's own database.
 * - every current C-1 and GB-4 outcome is reached on real Governance (Found / NotFound / Unknown ×2; None / Consistent /
 *   Conflicting / Unknown ×2);
 * - the six fields and the citation are carried unchanged; days become Organisation dates via `GovernanceDays` only;
 * - another organisation's database never answers; a non-routed organisation and an open transaction are refused by
 *   Governance, and the refusal propagates unchanged (nothing is caught).
 * Seeds go through the G6 helper, each confirmed through the real C-1. Synthetic data only.
 */
final class GovernanceAttestationReadsPostgresTest extends AttestationReadsPostgresTestCase
{
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';
    private const FP_OTHER = 'sha256:9999999999999999999999999999999999999999999999999999999999999999';

    private function reads(): AttestationReads
    {
        $this->app->forgetScopedInstances();

        return $this->app->make(AttestationReads::class);
    }

    private function part(string $resolution = 'res-a', string $part = 'p-att', string $organisation = self::A): CitedPartAnswer
    {
        return $this->reads()->part(TenantId::fromString($organisation), $resolution, $part);
    }

    private function ofPackage(string $package = 'pkg-001', string $organisation = self::A): PackageAttestationsList
    {
        return $this->reads()->ofPackage(TenantId::fromString($organisation), $package);
    }

    private function attest(string $resolution, string $fingerprint = self::FP_P, string $package = 'pkg-001', ?array $date = null, string $snapshot = 'snap-001'): int
    {
        [$y, $m, $d] = $date ?? [2026, 11, 20];
        $day = GovernanceDays::dayOf($y, $m, $d);
        $this->seedAttestation(self::A, $resolution, 'p-att', $day, $day + 1, self::content($package, $fingerprint, $snapshot));

        return $day;
    }

    /** @return array{list<int>, list<int>} */
    private static function ymd(AttestedPart $p): array
    {
        return [[$p->decisionDate->year(), $p->decisionDate->month(), $p->decisionDate->day()],
            [$p->effectiveDate->year(), $p->effectiveDate->month(), $p->effectiveDate->day()]];
    }

    /** Holds Governance's decision-log head row on a second connection, so the knowledge boundary cannot close. */
    private function whileTheBoundaryIsBusy(\Closure $read): mixed
    {
        $name = $this->contexts[self::A]->connection->getName();
        config(["database.connections.{$name}_holder" => config("database.connections.{$name}")]);
        $holder = DB::connection("{$name}_holder");
        $holder->beginTransaction();
        $holder->selectOne('SELECT 1 FROM gov_decision_log_heads FOR UPDATE');
        try {
            return $read();
        } finally {
            $holder->rollBack();
            DB::disconnect("{$name}_holder");
            config(["database.connections.{$name}_holder" => null]);
        }
    }

    /** A stored attestation whose part no longer reads (rows are insert-only; simulates damaged content). */
    private function damagedCopyOf(string $resolution, string $copy): void
    {
        $this->db(self::A)->statement("INSERT INTO gov_resolutions (organisation_id, id, decider, sitting, decision_day, procedure_evidence, recorder, recording_authority, parts)
            SELECT organisation_id, ?, decider, sitting, decision_day, procedure_evidence, recorder, recording_authority,
                   jsonb_set(parts, '{0,content}', (parts->0->'content') - 'snapshotFingerprint')
            FROM gov_resolutions WHERE organisation_id = ? AND id = ?", [$copy, self::A, $resolution]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->establishOrgan(self::A);
        $this->route(self::A);
    }

    public function test_the_port_is_bound_to_the_governance_adapter(): void
    {
        $this->assertInstanceOf(GovernanceAttestationReads::class, $this->reads());
    }

    // ---- C-1 ---------------------------------------------------------------------------------------------------------

    public function test_c1_found_carries_the_citation_the_six_fields_and_the_converted_dates(): void
    {
        $this->seedAttestation(self::A, 'res-a', 'p-att', GovernanceDays::dayOf(2026, 11, 20), GovernanceDays::dayOf(2026, 11, 30),
            self::content('pkg-001', self::FP_P, 'snap-007', '2026-10-31', 'v2'));

        $answer = $this->part();

        $this->assertTrue($answer->isFound());
        $p = $answer->part;
        $this->assertSame(['res-a', 'p-att', 'pkg-001', self::FP_P, 'snap-007', self::FP_V, '2026-10-31', 'v2'],
            [$p->resolutionRef, $p->partRef, $p->package, $p->packageFingerprint, $p->snapshot, $p->snapshotFingerprint, $p->referenceDate, $p->validationVersion]);
        $this->assertSame([[2026, 11, 20], [2026, 11, 30]], self::ymd($p), 'a future-effective part: ordinals derived with GovernanceDays::dayOf (S4P-17)');
    }

    public function test_c1_not_found_for_a_citation_that_does_not_exist(): void
    {
        $this->attest('res-a');

        $this->assertTrue($this->part('res-a', 'p-other')->isNotFound());
        $this->assertTrue($this->part('res-none', 'p-att')->isNotFound());
    }

    public function test_c1_unknown_boundary_not_closed_while_the_boundary_is_busy(): void
    {
        $this->attest('res-a');

        $answer = $this->whileTheBoundaryIsBusy(fn () => $this->part());

        $this->assertSame([true, 'boundary-not-closed'], [$answer->isUnknown(), $answer->reason]);
    }

    public function test_c1_unknown_basis_not_established_for_an_unreadable_attestation(): void
    {
        $this->attest('res-a');
        $this->damagedCopyOf('res-a', 'res-bad');

        $answer = $this->part('res-bad');

        $this->assertSame([true, 'basis-not-established'], [$answer->isUnknown(), $answer->reason]);
    }

    public function test_c1_a_malformed_citation_is_refused_by_governance_and_propagates(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->part('', 'p-att');
    }

    // ---- GB-4 --------------------------------------------------------------------------------------------------------

    public function test_gb4_none_for_a_package_without_attestations(): void
    {
        $this->attest('res-x', package: 'pkg-other');

        $this->assertTrue($this->ofPackage('pkg-001')->isNone());
    }

    public function test_gb4_two_consistent_attestations_are_listed_in_governances_order(): void
    {
        $this->attest('res-b', date: [2026, 11, 21], snapshot: 'snap-002');
        $this->attest('res-a', date: [2026, 11, 20]);

        $list = $this->ofPackage();

        $this->assertTrue($list->isConsistent());
        $this->assertSame(['res-a', 'res-b'], array_map(static fn (AttestedPart $p): string => $p->resolutionRef, $list->attestations));
        $this->assertSame(['snap-001', 'snap-002'], array_map(static fn (AttestedPart $p): string => $p->snapshot, $list->attestations),
            'a snapshot difference is carried, not classified (Q-G2)');
    }

    public function test_gb4_two_inconsistent_attestations_conflict(): void
    {
        $this->attest('res-a', date: [2026, 11, 20]);
        $this->attest('res-b', self::FP_OTHER, date: [2026, 11, 21]);

        $list = $this->ofPackage();

        $this->assertTrue($list->isConflicting());
        $this->assertSame([self::FP_P, self::FP_OTHER], array_map(static fn (AttestedPart $p): string => $p->packageFingerprint, $list->attestations));
    }

    public function test_gb4_unknown_boundary_not_closed_while_the_boundary_is_busy(): void
    {
        $this->attest('res-a');

        $list = $this->whileTheBoundaryIsBusy(fn () => $this->ofPackage());

        $this->assertSame([true, 'boundary-not-closed'], [$list->isUnknown(), $list->reason]);
    }

    public function test_gb4_unknown_basis_not_established_when_an_attestation_of_the_package_is_unreadable(): void
    {
        $this->attest('res-a');
        $this->damagedCopyOf('res-a', 'res-bad');

        $list = $this->ofPackage();

        $this->assertSame([true, 'basis-not-established'], [$list->isUnknown(), $list->reason]);
    }

    // ---- days (plan §G test 10) --------------------------------------------------------------------------------------

    public function test_days_round_trip_through_real_governance(): void
    {
        foreach ([[1969, 12, 31], [1970, 1, 1], [2000, 2, 29], [2026, 11, 30]] as $i => $date) {
            $this->attest("res-d{$i}", date: $date);
            $this->route(self::A);
            $p = $this->part("res-d{$i}")->part;
            $next = (new \DateTimeImmutable(sprintf('%04d-%02d-%02d', ...$date)))->modify('+1 day');
            $this->assertSame([$date, [(int) $next->format('Y'), (int) $next->format('n'), (int) $next->format('j')]], self::ymd($p), implode('-', $date));
        }
    }

    // ---- routing and transactions ------------------------------------------------------------------------------------

    public function test_another_organisations_database_never_answers_and_a_non_routed_organisation_is_refused(): void
    {
        $this->attest('res-a');
        $this->establishOrgan(self::B);

        $this->route(self::B);
        $this->assertTrue($this->part('res-a', 'p-att', self::B)->isNotFound(), "B's own database holds no such attestation");
        $this->assertTrue($this->ofPackage('pkg-001', self::B)->isNone());

        $this->route(self::A);
        foreach (['C-1' => fn () => $this->part('res-a', 'p-att', self::B), 'GB-4' => fn () => $this->ofPackage('pkg-001', self::B)] as $read => $ask) {
            try {
                $ask();
                $this->fail("{$read} answered for a non-routed organisation");
            } catch (NotTheRoutedOrganisation) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_neither_read_runs_inside_an_open_transaction(): void
    {
        $this->attest('res-a');
        $db = $this->db(self::A);
        foreach (['C-1' => fn () => $this->part(), 'GB-4' => fn () => $this->ofPackage()] as $read => $ask) {
            $db->beginTransaction();
            try {
                $ask();
                $this->fail("{$read} ran inside an open transaction");
            } catch (\LogicException) {
                $this->assertSame(1, $db->transactionLevel(), "{$read}: Governance's refusal propagates; the caller's transaction is untouched");
            } finally {
                $db->rollBack();
            }
        }
    }
}
