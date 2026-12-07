<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Import\ExecuteAttestedImport;
use App\Contexts\Organisation\Application\Import\ExecuteAttestedImportHandler;
use App\Contexts\Organisation\Application\Import\ImportRunLifecycle;
use App\Contexts\Organisation\Application\Import\Ports\ImportLease;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\ImportExecutionResult;
use App\Contexts\Organisation\Application\People\Ports\PersonReferences;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\PreCheckRefusal;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterValidation;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\FakePersonReferences;
use App\Contexts\Organisation\Infrastructure\Import\JcsPackageFingerprint;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use Illuminate\Support\Facades\DB;

/**
 * S-5 Step 4, slice 4.4 (PBDIGIT-433; plan Rev 2.3 §G "PostgreSQL, end to end"; D-482) on the throwaway cluster:
 * submit → attest (G6 fixture, each seed confirmed through the real C-1) → execute, through the PRODUCTION wiring —
 * the routed import store, Governance's published C-1 and GB-4 behind `AttestationReads`, the organisation calendar on
 * the database clock, the session lock and the run history with migration 500500.
 * A pass and each refusal reasonable to stage; tamper → package-integrity; concurrent → run-in-progress; stale →
 * interrupted; the refused row's inputs read from the table; a pass leaves no run row. Synthetic data only.
 */
final class ExecuteAttestedImportPostgresTest extends AttestationReadsPostgresTestCase
{
    private const PACKAGE = 'synthetic-pilot-2026-11';

    /** @var array<string, string> the six attested fields of the stored package, as Organisation computed them */
    private array $six;

    protected function setUp(): void
    {
        parent::setUp();
        $this->route(self::A);
        $p = self::goldenPackage(self::PACKAGE);
        $fp = new JcsPackageFingerprint();
        $v = self::goldenSnapshot($p, $fp->package($p));
        app(ImportStore::class)->save(self::org(self::A), $p, $fp->package($p), $v, $fp->snapshot($v));
        $this->six = ['package' => self::PACKAGE, 'packageFingerprint' => $fp->package($p), 'referenceDate' => '2026-11-01',
            'snapshot' => $v->id, 'snapshotFingerprint' => $fp->snapshot($v), 'validationVersion' => $v->validationVersion];
        $this->establishOrgan(self::A);
    }

    private function zone(): void
    {
        $this->route(self::A);
        app(OrganisationTimeZoneRepository::class)->save(self::timeZone(self::A, 'Europe/Berlin', '2026-01-10T12:00:00Z'), null);
    }

    /** @param array<string, string> $override */
    private function attest(string $resolution = 'res-a', array $override = [], array $decided = [2026, 11, 20], array $effective = [2026, 11, 21]): void
    {
        $this->seedAttestation(self::A, $resolution, 'p-att', GovernanceDays::dayOf(...$decided), GovernanceDays::dayOf(...$effective), $override + $this->six);
    }

    private function execute(string $part = 'p-att', string $package = self::PACKAGE, string $resolution = 'res-a'): ImportExecutionResult
    {
        $this->route(self::A);

        return app(ExecuteAttestedImportHandler::class)->handle(
            new ExecuteAttestedImport(self::org(self::A), $package, $resolution, $part, ActorId::fromString('importer-1')));
    }

    /** Holds Governance's decision-log head row on a second connection, so the knowledge boundary cannot close (Governance's own test technique; D-474 clarification 3). */
    private function whileTheBoundaryIsBusy(\Closure $act): mixed
    {
        $name = $this->contexts[self::A]->connection->getName();
        config(["database.connections.{$name}_holder" => config("database.connections.{$name}")]);
        $holder = DB::connection("{$name}_holder");
        $holder->beginTransaction();
        $holder->selectOne('SELECT 1 FROM gov_decision_log_heads FOR UPDATE');
        try {
            return $act();
        } finally {
            $holder->rollBack();
            DB::disconnect("{$name}_holder");
            config(["database.connections.{$name}_holder" => null]);
        }
    }

    /** @return list<object> */
    private function runRows(): array
    {
        return $this->db(self::A)->select('SELECT state, reason, ended_at, importer, resolution_ref, part_ref FROM org_import_runs ORDER BY started_at');
    }

    private function assertOneRefusedRun(ImportExecutionResult $result, PreCheckRefusal $reason, string $part = 'p-att', string $resolution = 'res-a'): void
    {
        $this->assertSame($reason, $result->refusal);
        $rows = $this->runRows();
        $this->assertCount(1, $rows);
        $this->assertSame(['refused', $reason->value, 'importer-1', $resolution, $part],
            [$rows[0]->state, $rows[0]->reason, $rows[0]->importer, $rows[0]->resolution_ref, $rows[0]->part_ref], 'the refused run, with its inputs');
        $this->assertNotNull($rows[0]->ended_at);
    }

    /** @return list<object> each row's latest result */
    private function latestResults(string $package): array
    {
        return $this->db(self::A)->select('SELECT DISTINCT ON (row_id) row_id, result, reason, intent_id FROM org_import_row_results'
            . ' WHERE package = ? ORDER BY row_id, seq DESC', [$package]);
    }

    /** Slice 5.4 (D-489 Q-A, G3 superseded): the pass opens ONE run in the same lock and runs it to completion. */
    public function test_an_attested_package_in_effect_passes_and_runs_to_completion(): void
    {
        $this->zone();
        $this->attest();

        $result = $this->execute();

        $this->assertTrue($result->isExecuted(), 'refused: ' . ($result->refusal?->value ?? '-'));
        $this->assertSame([RunState::Completed, true], [$result->state, $result->ended]);
        $runs = $this->runRows();
        $this->assertCount(1, $runs, 'exactly one run');
        $this->assertSame(['completed', null, 'importer-1', 'res-a', 'p-att'],
            [$runs[0]->state, $runs[0]->reason, $runs[0]->importer, $runs[0]->resolution_ref, $runs[0]->part_ref]);
        $this->assertSame([['r-001', 'recorded']], array_map(static fn (object $r): array => [$r->row_id, $r->result], $this->latestResults(self::PACKAGE)),
            'the one Importable row is recorded; the Held row is not executed');
    }

    public function test_an_attestation_of_another_snapshot_is_a_recorded_mismatch(): void
    {
        $this->zone();
        $this->attest('res-a', ['snapshot' => 'snap-999']);

        $this->assertOneRefusedRun($this->execute(), PreCheckRefusal::AttestationMismatch);
    }

    public function test_a_citation_that_does_not_exist_is_a_recorded_mismatch(): void
    {
        $this->zone();
        $this->attest();

        $this->assertOneRefusedRun($this->execute('p-none'), PreCheckRefusal::AttestationMismatch, 'p-none');
    }

    public function test_a_second_attestation_with_another_fingerprint_is_a_recorded_conflict(): void
    {
        $this->zone();
        $this->attest('res-a');
        $this->attest('res-b', ['packageFingerprint' => 'sha256:' . str_repeat('9', 64)], [2026, 11, 22], [2026, 11, 23]);

        $this->assertOneRefusedRun($this->execute(), PreCheckRefusal::ConflictingAttestations);
    }

    public function test_an_attestation_not_yet_in_effect_is_a_recorded_retryable_refusal(): void
    {
        $this->zone();
        $this->attest('res-a', [], [2026, 11, 20], [2099, 1, 1]);

        $result = $this->execute();

        $this->assertOneRefusedRun($result, PreCheckRefusal::AttestationNotYetInEffect);
        $this->assertTrue($result->retryable());
    }

    /** Review F-1 (D-483): C-1 cannot close Governance's knowledge boundary now → a recorded, retryable attestation-unavailable. */
    public function test_a_busy_knowledge_boundary_is_a_recorded_retryable_attestation_unavailable(): void
    {
        $this->zone();
        $this->attest();

        $result = $this->whileTheBoundaryIsBusy(fn (): ImportExecutionResult => $this->execute());

        $this->assertOneRefusedRun($result, PreCheckRefusal::AttestationUnavailable);
        $this->assertTrue($result->retryable());
    }

    /** Review F-1 (D-483): the cited stored attestation does not read (a damaged copy, Governance's own technique) → a recorded attestation-unreadable. */
    public function test_an_unreadable_cited_attestation_is_a_recorded_attestation_unreadable(): void
    {
        $this->zone();
        $this->attest();
        $this->db(self::A)->statement("INSERT INTO gov_resolutions (organisation_id, id, decider, sitting, decision_day, procedure_evidence, recorder, recording_authority, parts)
            SELECT organisation_id, 'res-bad', decider, sitting, decision_day, procedure_evidence, recorder, recording_authority,
                   jsonb_set(parts, '{0,content}', (parts->0->'content') - 'snapshotFingerprint')
            FROM gov_resolutions WHERE organisation_id = ? AND id = 'res-a'", [self::A]);

        $result = $this->execute('p-att', self::PACKAGE, 'res-bad');

        $this->assertOneRefusedRun($result, PreCheckRefusal::AttestationUnreadable, 'p-att', 'res-bad');
        $this->assertFalse($result->retryable());
    }

    /** Review F-1 (D-483): a stored package whose reference date lies after today, attested consistently → a recorded, retryable reference-date-in-future. */
    public function test_a_package_whose_reference_date_lies_in_the_future_is_a_recorded_retryable_refusal(): void
    {
        $this->zone();
        $p = RegisterPackage::submit('pkg-future', '2099-01-01',
            new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'),
            new PackageRow('r-002', null, null, '2021-06-01', null, null));
        $fp = new JcsPackageFingerprint();
        $v = self::goldenSnapshot($p, $fp->package($p));
        app(ImportStore::class)->save(self::org(self::A), $p, $fp->package($p), $v, $fp->snapshot($v));
        $this->seedAttestation(self::A, 'res-f', 'p-att', GovernanceDays::dayOf(2026, 11, 20), GovernanceDays::dayOf(2026, 11, 21),
            ['package' => 'pkg-future', 'packageFingerprint' => $fp->package($p), 'referenceDate' => '2099-01-01', 'snapshot' => $v->id,
                'snapshotFingerprint' => $fp->snapshot($v), 'validationVersion' => $v->validationVersion]);

        $result = $this->execute('p-att', 'pkg-future', 'res-f');

        $this->assertOneRefusedRun($result, PreCheckRefusal::ReferenceDateInFuture, 'p-att', 'res-f');
        $this->assertTrue($result->retryable());
    }

    public function test_an_organisation_without_a_time_zone_has_no_today(): void
    {
        $this->attest();

        $this->assertOneRefusedRun($this->execute(), PreCheckRefusal::NoOrganisationToday);
    }

    public function test_a_tampered_stored_package_is_a_recorded_package_integrity_refusal(): void
    {
        $this->zone();
        $this->attest();
        $this->tamper($this->db(self::A), "UPDATE org_import_packages SET package_fingerprint = 'sha256:" . str_repeat('0', 64) . "'");

        $this->assertOneRefusedRun($this->execute(), PreCheckRefusal::PackageIntegrity);
    }

    public function test_a_well_formed_package_never_submitted_is_package_unknown_and_unrecorded(): void
    {
        $this->zone();

        $result = $this->execute('p-att', 'pkg-never');

        $this->assertTrue($result->isPackageUnknown());
        $this->assertSame([], $this->runRows());
    }

    public function test_a_concurrent_attempt_is_run_in_progress_and_unrecorded(): void
    {
        $this->zone();
        $this->attest();
        $lifecycle = app(ImportRunLifecycle::class);

        $inner = $lifecycle->underLock(self::org(self::A), self::PACKAGE, fn (ImportLease $lease): ImportExecutionResult => $this->execute())->value;

        $this->assertTrue($inner->isRunInProgress(), 'the same package is already locked');
        $this->assertSame([], $this->runRows());
    }

    public function test_a_stale_running_run_is_interrupted_first(): void
    {
        $this->zone();
        $this->attest();
        $this->tamper($this->db(self::A), "INSERT INTO org_import_runs (organisation_id, package, state) VALUES ('" . self::A . "', '" . self::PACKAGE . "', 'running')");

        $result = $this->execute();

        $this->assertTrue($result->isExecuted());
        $this->assertSame(1, $result->interrupted);
        $this->assertSame(['interrupted', 'completed'], array_map(static fn (object $r): string => $r->state, $this->runRows()),
            'the stale run is interrupted first; the new run executes (S5G-7)');
    }

    // ---- slice 5.4: one end-to-end pass and one waiting path (plan §G; the report follows in 5.5) --------------------

    private const E2E = 'synthetic-e2e-2026-11';

    /** Importable (with a term end), Importable with a term already ended (S5V-12), projected-lapsed, Held, Refused. */
    private function submitAndAttestTheE2ePackage(): void
    {
        $this->route(self::A);
        $p = RegisterPackage::submit(self::E2E, '2026-11-01',
            new PackageRow('r-001', 'M-1001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'),
            new PackageRow('r-002', 'M-1002', 'Bea Example', '2019-01-01', '2025-12-31', null),
            new PackageRow('r-003', 'M-1003', null, '2021-06-01', null, null),
            new PackageRow('r-004', null, 'Cy Example', '2021-06-01', null, null),
            new PackageRow('r-005', 'M-1005', null, '2026-12-01', null, null),
        );
        $fp = new JcsPackageFingerprint();
        $v = ValidationSnapshot::of('snap-e2e', $p, $fp->package($p), RegisterValidation::validate($p, []));
        app(ImportStore::class)->save(self::org(self::A), $p, $fp->package($p), $v, $fp->snapshot($v));
        $this->zone();
        $this->attest('res-e2e', ['package' => self::E2E, 'packageFingerprint' => $fp->package($p), 'referenceDate' => '2026-11-01',
            'snapshot' => $v->id, 'snapshotFingerprint' => $fp->snapshot($v), 'validationVersion' => $v->validationVersion]);
    }

    /** @return array{persons: list<string>, refs: int, memberships: int, facts: int, results: int} */
    private function e2eRecords(): array
    {
        $db = $this->db(self::A);

        return [
            'persons' => array_map(static fn (object $r): string => $r->import_row,
                $db->select('SELECT import_row FROM org_person_records WHERE import_package = ? ORDER BY import_row', [self::E2E])),
            'refs' => (int) $db->selectOne('SELECT count(*) AS n FROM org_person_records WHERE import_package = ? AND person_ref IS NOT NULL', [self::E2E])->n,
            'memberships' => (int) $db->selectOne('SELECT count(*) AS n FROM org_memberships')->n,
            'facts' => (int) $db->selectOne('SELECT count(*) AS n FROM org_membership_facts')->n,
            'results' => (int) $db->selectOne('SELECT count(*) AS n FROM org_import_row_results WHERE package = ?', [self::E2E])->n,
        ];
    }

    public function test_end_to_end_an_attested_package_records_exactly_its_importable_rows_and_a_rerun_changes_nothing(): void
    {
        $this->submitAndAttestTheE2ePackage();

        $result = $this->execute('p-att', self::E2E, 'res-e2e');

        $this->assertTrue($result->isExecuted(), 'refused: ' . ($result->refusal?->value ?? '-'));
        $this->assertSame([RunState::Completed, true], [$result->state, $result->ended]);
        $this->assertSame([['r-001', 'recorded'], ['r-002', 'recorded'], ['r-003', 'recorded']],
            array_map(static fn (object $r): array => [$r->row_id, $r->result], $this->latestResults(self::E2E)),
            'exactly the Importable rows are executed; Held r-004 and Refused r-005 are not');
        $records = $this->e2eRecords();
        $this->assertSame(['r-001', 'r-002', 'r-003'], $records['persons'], 'E exists for exactly the Importable rows');
        $this->assertSame([3, 3], [$records['refs'], $records['memberships']], 'R and one membership for each');
        $contacts = $this->db(self::A)->select('SELECT import_row FROM org_person_records WHERE import_package = ? AND contact_email IS NOT NULL', [self::E2E]);
        $this->assertSame(['r-001'], array_map(static fn (object $r): string => $r->import_row, $contacts), 'the one contact given');

        $again = $this->execute('p-att', self::E2E, 'res-e2e');

        $this->assertSame([RunState::Completed, true], [$again->state, $again->ended]);
        $this->assertSame($records, $this->e2eRecords(), 'a re-run changes nothing: no person, membership, fact or result is added');
        $this->assertSame(['completed', 'completed'], array_map(static fn (object $r): string => $r->state, $this->runRows()));
    }

    public function test_identity_unavailable_ends_completed_with_waiting_and_a_rerun_completes_it(): void
    {
        $this->submitAndAttestTheE2ePackage();
        $down = new FakePersonReferences();
        $down->unavailable = true;
        $this->app->instance(PersonReferences::class, $down);

        $first = $this->execute('p-att', self::E2E, 'res-e2e');

        $this->assertSame([RunState::CompletedWithWaiting, true], [$first->state, $first->ended]);
        $this->assertSame([['r-001', 'reference-pending'], ['r-002', 'reference-pending'], ['r-003', 'reference-pending']],
            array_map(static fn (object $r): array => [$r->row_id, $r->result], $this->latestResults(self::E2E)));
        $this->assertSame([0, 0], [$this->e2eRecords()['refs'], $this->e2eRecords()['memberships']], 'no R, so nothing sent to S-4');

        $this->app->forgetInstance(PersonReferences::class);   // Identity is back: the production binding again
        $second = $this->execute('p-att', self::E2E, 'res-e2e');

        $this->assertSame([RunState::Completed, true], [$second->state, $second->ended]);
        $this->assertSame([['r-001', 'recorded'], ['r-002', 'recorded'], ['r-003', 'recorded']],
            array_map(static fn (object $r): array => [$r->row_id, $r->result], $this->latestResults(self::E2E)));
        $this->assertSame([3, 3], [$this->e2eRecords()['refs'], $this->e2eRecords()['memberships']]);
        $this->assertSame(['completed-with-waiting', 'completed'], array_map(static fn (object $r): string => $r->state, $this->runRows()));
    }
}
