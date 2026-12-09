<?php

declare(strict_types=1);

namespace Tests\Feature\Contexts\Organisation\Import;

use App\Contexts\Governance\Application\Organisational\PublishedLanguage\GovernanceDays;
use App\Contexts\Organisation\Application\Calendar\Ports\OrganisationTimeZoneRepository;
use App\Contexts\Organisation\Application\Import\ExecuteAttestedImport;
use App\Contexts\Organisation\Application\Import\ExecuteAttestedImportHandler;
use App\Contexts\Organisation\Application\Import\ImportExecutionResult;
use App\Contexts\Organisation\Application\Import\ImportIdentifiers;
use App\Contexts\Organisation\Application\Import\ImportReport;
use App\Contexts\Organisation\Application\Import\PackageImportReport;
use App\Contexts\Organisation\Application\Import\Ports\ImportRowStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\ReportRowState;
use App\Contexts\Organisation\Application\People\Ports\PersonReferences;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\OutcomeKind;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterValidation;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Organisation\Infrastructure\Import\JcsPackageFingerprint;
use App\Contexts\Shared\Domain\ValueObjects\ActorId;
use Tests\Unit\Contexts\Organisation\People\Application\Doubles\FakePersonReferences;

/**
 * S-5 Step 5, slice 5.5 (PBDIGIT-433; plan Rev 1.4.1 §C.6, §G "The report (5.5)"; D-507) on the throwaway cluster,
 * through the PRODUCTION wiring (the routed stores, the container-resolved report and handler): the end-to-end
 * package's report matches the persisted records, including `not-yet-attempted`, `waiting` and an `outcome-unknown` row
 * (a kept intent without a result, set up through the store). Synthetic data only.
 */
final class ImportReportPostgresTest extends AttestationReadsPostgresTestCase
{
    private const E2E = 'synthetic-e2e-2026-11';

    /** @var array<string, string> */
    private array $six;

    protected function setUp(): void
    {
        parent::setUp();
        $this->establishOrgan(self::A);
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
        $this->six = ['package' => self::E2E, 'packageFingerprint' => $fp->package($p), 'referenceDate' => '2026-11-01',
            'snapshot' => $v->id, 'snapshotFingerprint' => $fp->snapshot($v), 'validationVersion' => $v->validationVersion];
        app(OrganisationTimeZoneRepository::class)->save(self::timeZone(self::A, 'Europe/Berlin', '2026-01-10T12:00:00Z'), null);
        $this->seedAttestation(self::A, 'res-e2e', 'p-att', GovernanceDays::dayOf(2026, 11, 20), GovernanceDays::dayOf(2026, 11, 21), $this->six);
    }

    private function execute(): ImportExecutionResult
    {
        $this->route(self::A);

        return app(ExecuteAttestedImportHandler::class)->handle(
            new ExecuteAttestedImport(self::org(self::A), self::E2E, 'res-e2e', 'p-att', ActorId::fromString('importer-1')));
    }

    private function report(): PackageImportReport
    {
        $this->route(self::A);

        return app(ImportReport::class)->of(self::org(self::A), self::E2E) ?? throw new \LogicException('no report');
    }

    /** @return array<string, array{0: ?string, 1: ?string}> */
    private static function states(PackageImportReport $r): array
    {
        $out = [];
        foreach ($r->rows as $row) {
            $out[$row->row] = [$row->state?->value, $row->result];
        }

        return $out;
    }

    public function test_the_report_of_an_executed_package_matches_the_persisted_records(): void
    {
        $this->assertTrue($this->execute()->isExecuted());

        $r = $this->report();

        $this->assertSame(['r-001' => ['final', 'recorded'], 'r-002' => ['final', 'recorded'], 'r-003' => ['final', 'recorded'],
            'r-004' => [null, null], 'r-005' => [null, null]], self::states($r));
        $this->assertSame([OutcomeKind::Held, 'member-number-missing', OutcomeKind::Refused, 'start-after-reference-date'],
            [$r->rows[3]->validation, $r->rows[3]->validationReason, $r->rows[4]->validation, $r->rows[4]->validationReason]);
        $this->assertSame(['outcome-unknown' => 0, 'final' => 3, 'waiting' => 0, 'not-yet-attempted' => 0], $r->stateCounts);
        $this->assertSame([['completed', null, null]], array_map(static fn ($x): array => [$x->state->value, $x->reason, $x->note], $r->runs));

        // reproducible from the records: each row's latest result and the intent it cites, read straight from the tables
        $db = $this->db(self::A);
        foreach (array_slice($r->rows, 0, 3) as $row) {
            $stored = $db->selectOne('SELECT r.run_id, r.result, r.entry, r.intent_id, i.resolution_ref, i.part_ref, i.importer
                FROM org_import_row_results r JOIN org_import_row_intents i ON i.intent_id = r.intent_id
                WHERE r.package = ? AND r.row_id = ? ORDER BY r.seq DESC LIMIT 1', [self::E2E, $row->row]);
            $this->assertSame([(string) $stored->run_id, $stored->result, $stored->entry, (string) $stored->intent_id, $stored->resolution_ref, $stored->part_ref, $stored->importer],
                [$row->run, $row->result, $row->entry, $row->intent, $row->resolutionRef, $row->partRef, $row->importer], "row {$row->row}");
        }
        $this->assertSame(['res-e2e', 'p-att', 'importer-1'], [$r->rows[0]->resolutionRef, $r->rows[0]->partRef, $r->rows[0]->importer]);

        $dump = serialize($r);
        foreach (['Ada Example', 'Bea Example', 'Cy Example', '@'] as $personal) {
            $this->assertStringNotContainsString($personal, $dump, 'no name and no e-mail (parent §8 item 7)');
        }
    }

    public function test_not_yet_attempted_then_waiting_then_outcome_unknown_for_a_kept_intent_without_a_result(): void
    {
        $this->assertSame(['outcome-unknown' => 0, 'final' => 0, 'waiting' => 0, 'not-yet-attempted' => 3], $this->report()->stateCounts,
            'before any run, every Importable row is not-yet-attempted');

        $down = new FakePersonReferences();
        $down->unavailable = true;
        $this->app->instance(PersonReferences::class, $down);
        $first = $this->execute();
        $this->app->forgetInstance(PersonReferences::class);

        $waiting = $this->report();
        $this->assertSame(['outcome-unknown' => 0, 'final' => 0, 'waiting' => 3, 'not-yet-attempted' => 0], $waiting->stateCounts);
        $this->assertSame(['reference-pending' => 3], $waiting->waitingCounts);
        $this->assertSame([['completed-with-waiting', null]], array_map(static fn ($x): array => [$x->state->value, $x->reason], $waiting->runs),
            'a run with waiting rows is never shown as completed');

        // a kept intent without a result (crash window c/d), set up through the store, inside a transaction as `protect` would
        $ids = ImportIdentifiers::for(self::org(self::A), self::E2E, 'r-001');
        $intent = RowIntent::of('ref-synthetic', $ids->memberIdIfNew(), $ids->factId(), CalendarDate::of(2020, 1, 15), CalendarDate::of(2027, 1, 14),
            CalendarDate::of(2026, 11, 25), 'res-kept', 'p-kept', self::E2E, $this->six['packageFingerprint'], $this->six['snapshot'],
            $this->six['snapshotFingerprint'], '2026-11-01', 'importer-kept', $ids->membershipIdempotencyKey(), 'record-attested:' . str_repeat('b', 64));
        $kept = $this->db(self::A)->transaction(fn () => app(ImportRowStore::class)->freeze(self::org(self::A), self::E2E, 'r-001', (string) $first->run, $intent));

        $r = $this->report();

        $this->assertSame(ReportRowState::OutcomeUnknown, $r->rows[0]->state, 'a kept intent the latest result does not reference');
        $this->assertSame([$kept->intentId, 'res-kept', 'p-kept', 'importer-kept'], [$r->rows[0]->intent, $r->rows[0]->resolutionRef, $r->rows[0]->partRef, $r->rows[0]->importer]);
        // D-508 R55-5: the citation equals the KEPT intent as stored, read straight from the table
        $stored = $this->db(self::A)->selectOne('SELECT intent_id, resolution_ref, part_ref, importer FROM org_import_row_intents
            WHERE package = ? AND row_id = ? AND released_at IS NULL', [self::E2E, 'r-001']);
        $this->assertSame([(string) $stored->intent_id, $stored->resolution_ref, $stored->part_ref, $stored->importer],
            [$r->rows[0]->intent, $r->rows[0]->resolutionRef, $r->rows[0]->partRef, $r->rows[0]->importer]);
        $this->assertSame([null, null], [$r->rows[0]->result, $r->rows[0]->reason], 'not shown as the earlier reference-pending wait');
        $this->assertSame(['outcome-unknown' => 1, 'final' => 0, 'waiting' => 2, 'not-yet-attempted' => 0], $r->stateCounts);
    }

    public function test_a_package_never_submitted_has_no_report(): void
    {
        $this->route(self::A);

        $this->assertNull(app(ImportReport::class)->of(self::org(self::A), 'never-submitted'));
    }
}
