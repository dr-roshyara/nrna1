<?php

declare(strict_types=1);

namespace Tests\Unit\Contexts\Organisation\Import;

use App\Contexts\Organisation\Application\Import\ImportIdentifiers;
use App\Contexts\Organisation\Application\Import\ImportReport;
use App\Contexts\Organisation\Application\Import\Ports\ImportRowStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportRunRecord;
use App\Contexts\Organisation\Application\Import\Ports\ImportRunStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\RowResultRecord;
use App\Contexts\Organisation\Application\Import\Ports\RunInputs;
use App\Contexts\Organisation\Application\Import\Ports\StoredRowIntent;
use App\Contexts\Organisation\Application\Import\Ports\StoredSubmission;
use App\Contexts\Organisation\Application\Import\ReportRowState;
use App\Contexts\Organisation\Domain\Calendar\CalendarDate;
use App\Contexts\Organisation\Domain\Import\OutcomeKind;
use App\Contexts\Organisation\Domain\Import\PackageRow;
use App\Contexts\Organisation\Domain\Import\RegisterPackage;
use App\Contexts\Organisation\Domain\Import\RegisterValidation;
use App\Contexts\Organisation\Domain\Import\RowIntent;
use App\Contexts\Organisation\Domain\Import\RowResult;
use App\Contexts\Organisation\Domain\Import\RowWaitingReason;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Organisation\Domain\Import\ValidationSnapshot;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;
use PHPUnit\Framework\TestCase;

/**
 * S-5 Step 5, slice 5.5 (PBDIGIT-433; plan Rev 1.4.1 §C.6, §G "Report"; D-507): the cumulative report, a read-only
 * query over the stored package, the row results, the intents and the runs. The four report states in their
 * precedence (S5R-4, F11-2): outcome-unknown → final → waiting → not-yet-attempted; the citation and importer through
 * the latest result's intent (released ones included), or the kept intent for outcome-unknown; counts; truthfulness;
 * the O-4 wording for refused runs only (D-507 R-1); null for a package never submitted (R-2); no name or e-mail.
 */
final class ImportReportTest extends TestCase
{
    private const ORG = '0b9e7a52-6c1d-4f7e-9a3b-2d5c8e1f4a60';
    private const PKG = 'pkg-1';
    private const FP_P = 'sha256:1111111111111111111111111111111111111111111111111111111111111111';
    private const FP_V = 'sha256:2222222222222222222222222222222222222222222222222222222222222222';

    private RepStore $store;
    private RepRowStore $rows;
    private RepRunStore $runs;

    protected function setUp(): void
    {
        $this->store = new RepStore(self::stored());
        $this->rows = new RepRowStore();
        $this->runs = new RepRunStore();
    }

    private static function org(): TenantId
    {
        return TenantId::fromString(self::ORG);
    }

    /** r-001 … r-004 Importable (r-004 projected-lapsed), r-005 Held, r-006 Refused. */
    private static function stored(): StoredSubmission
    {
        $p = RegisterPackage::submit(self::PKG, '2026-11-01',
            new PackageRow('r-001', 'M-0001', 'Ada Example', '2020-01-15', '2027-01-14', 'ada@synthetic-pilot.test'),
            new PackageRow('r-002', 'M-0002', 'Bea Example', '2020-01-15', '2027-01-14', 'bea@synthetic-pilot.test'),
            new PackageRow('r-003', 'M-0003', 'Cy Example', '2020-01-15', '2027-01-14', null),
            new PackageRow('r-004', 'M-0004', null, '2021-06-01', null, null),
            new PackageRow('r-005', null, 'Di Example', '2021-06-01', null, null),
            new PackageRow('r-006', 'M-0006', null, '2026-12-01', null, null),
        );

        return new StoredSubmission($p, self::FP_P, ValidationSnapshot::of('snap-001', $p, self::FP_P, RegisterValidation::validate($p, [])), self::FP_V);
    }

    private static function intent(string $row, string $resolution = 'res-a', string $part = 'p-att', string $importer = 'importer-1'): RowIntent
    {
        $ids = ImportIdentifiers::for(self::org(), self::PKG, $row);

        return RowIntent::of('ref-' . $row, $ids->memberIdIfNew(), $ids->factId(), CalendarDate::of(2020, 1, 15), null, CalendarDate::of(2026, 11, 25),
            $resolution, $part, self::PKG, self::FP_P, 'snap-001', self::FP_V, '2026-11-01', $importer, $ids->membershipIdempotencyKey(),
            'record-attested:' . str_repeat('a', 64));
    }

    private function report(): ?\App\Contexts\Organisation\Application\Import\PackageImportReport
    {
        return (new ImportReport($this->store, $this->rows, $this->runs))->of(self::org(), self::PKG);
    }

    /** @return array<string, array{0: ?string, 1: ?string}> row → [state, result] */
    private static function states(\App\Contexts\Organisation\Application\Import\PackageImportReport $r): array
    {
        $out = [];
        foreach ($r->rows as $row) {
            $out[$row->row] = [$row->state?->value, $row->result];
        }

        return $out;
    }

    // ---- R-2 and the rows of V --------------------------------------------------------------------------------------

    public function test_a_package_never_submitted_has_no_report(): void
    {
        $this->store->stored = null;

        $this->assertNull($this->report());
    }

    public function test_every_row_of_v_is_reported_with_its_validation_outcome_and_only_importable_rows_get_a_state(): void
    {
        $r = $this->report();

        $this->assertSame([self::PKG, 'snap-001'], [$r->package, $r->snapshot]);
        $this->assertSame(['r-001', 'r-002', 'r-003', 'r-004', 'r-005', 'r-006'], array_map(static fn ($x): string => $x->row, $r->rows));
        $this->assertSame([OutcomeKind::Importable, OutcomeKind::ImportableProjectedLapsed, OutcomeKind::Held, OutcomeKind::Refused],
            [$r->rows[0]->validation, $r->rows[3]->validation, $r->rows[4]->validation, $r->rows[5]->validation]);
        $this->assertSame(['member-number-missing', 'start-after-reference-date'], [$r->rows[4]->validationReason, $r->rows[5]->validationReason]);
        $this->assertSame([null, null], [$r->rows[4]->state, $r->rows[5]->state], 'Held and Refused rows have no report state');
    }

    // ---- the four states in their precedence (S5R-4, F11-2) ---------------------------------------------------------

    public function test_with_no_result_and_no_intent_an_importable_row_is_not_yet_attempted(): void
    {
        $this->assertSame(['not-yet-attempted', null], self::states($this->report())['r-001']);
    }

    public function test_a_final_result_is_final_and_cites_its_intent_and_importer(): void
    {
        $i = $this->rows->freeze(self::org(), self::PKG, 'r-001', 'run-1', self::intent('r-001'));
        $this->rows->appendResult(self::org(), self::PKG, 'r-001', 'run-1', RowResult::Recorded, null, 'E-1', $i->intentId);

        $row = $this->report()->rows[0];

        $this->assertSame([ReportRowState::Final, 'recorded', null, 'run-1', 'E-1'], [$row->state, $row->result, $row->reason, $row->run, $row->entry]);
        $this->assertSame([$i->intentId, 'res-a', 'p-att', 'importer-1'], [$row->intent, $row->resolutionRef, $row->partRef, $row->importer]);
    }

    public function test_a_waiting_result_is_waiting_with_its_reason(): void
    {
        $this->rows->appendResult(self::org(), self::PKG, 'r-001', 'run-1', RowWaitingReason::ReferencePending, 'identity-unavailable', 'E-1', null);

        $row = $this->report()->rows[0];

        $this->assertSame([ReportRowState::Waiting, 'reference-pending', 'identity-unavailable', 'E-1'], [$row->state, $row->result, $row->reason, $row->entry]);
        $this->assertSame([null, null, null], [$row->intent, $row->resolutionRef, $row->importer], 'a result with no intent shows no citation');
    }

    public function test_a_kept_intent_without_any_result_is_outcome_unknown_and_cites_the_kept_intent(): void
    {
        $i = $this->rows->freeze(self::org(), self::PKG, 'r-001', 'run-1', self::intent('r-001', 'res-k', 'p-k', 'importer-k'));

        $row = $this->report()->rows[0];

        $this->assertSame([ReportRowState::OutcomeUnknown, null], [$row->state, $row->result]);
        $this->assertSame([$i->intentId, 'res-k', 'p-k', 'importer-k'], [$row->intent, $row->resolutionRef, $row->partRef, $row->importer]);
    }

    /** The overlap case: a waiting result for a released I1, then a kept I2 without a result → outcome-unknown, not waiting. */
    public function test_a_waiting_result_of_a_released_intent_and_a_newer_kept_intent_is_outcome_unknown(): void
    {
        $i1 = $this->rows->freeze(self::org(), self::PKG, 'r-001', 'run-1', self::intent('r-001', 'res-1', 'p-1'));
        $this->rows->releaseWithResult(self::org(), self::PKG, 'r-001', 'run-1', $i1->intentId, RowWaitingReason::AuthorityDate, 'part-not-yet-in-effect', 'E-1');
        $i2 = $this->rows->freeze(self::org(), self::PKG, 'r-001', 'run-2', self::intent('r-001', 'res-2', 'p-2'));

        $row = $this->report()->rows[0];

        $this->assertSame(ReportRowState::OutcomeUnknown, $row->state, 'outcome-unknown wins over waiting (precedence 1)');
        $this->assertSame([$i2->intentId, 'res-2'], [$row->intent, $row->resolutionRef], 'the citation is the kept intent\'s');
        $this->assertSame([null, null], [$row->result, $row->reason], 'D-508 R55-3: never shown as the older waiting result');
    }

    /** F12-1 (F13-4): a kept intent, then a later run's waiting result at step a or b (no intent) → outcome-unknown. */
    public function test_a_later_step_a_or_b_waiting_result_without_intent_leaves_a_kept_intent_outcome_unknown(): void
    {
        $i = $this->rows->freeze(self::org(), self::PKG, 'r-001', 'run-1', self::intent('r-001'));
        $this->rows->appendResult(self::org(), self::PKG, 'r-001', 'run-2', RowWaitingReason::PersonStoreUnavailable, null, null, null);

        $row = $this->report()->rows[0];

        $this->assertSame([ReportRowState::OutcomeUnknown, $i->intentId, 'run-2'], [$row->state, $row->intent, $row->run]);
        $this->assertSame([null, null], [$row->result, $row->reason], 'D-508 R55-3: the step-a/b wait does not speak for the kept intent');
    }

    /** A final result from an S-4 refusal has only a RELEASED intent: the citation still comes through the result's intent_id. */
    public function test_a_refusal_with_a_released_intent_is_final_and_cites_the_released_intent(): void
    {
        $i = $this->rows->freeze(self::org(), self::PKG, 'r-001', 'run-1', self::intent('r-001', 'res-r', 'p-r'));
        $this->rows->releaseWithResult(self::org(), self::PKG, 'r-001', 'run-1', $i->intentId, RowResult::RefusedAuthorityBasisNotEstablished, 'basis-not-established', 'E-1');

        $row = $this->report()->rows[0];

        $this->assertSame([ReportRowState::Final, 'refused-authority-basis-not-established'], [$row->state, $row->result]);
        $this->assertSame([$i->intentId, 'res-r', 'p-r'], [$row->intent, $row->resolutionRef, $row->partRef]);
    }

    /** S5R-4 planted fault: the citation comes from the RESULT's intent, never from the row's kept intent. */
    public function test_each_final_result_cites_its_own_results_intent_s5r4(): void
    {
        $i1 = $this->rows->freeze(self::org(), self::PKG, 'r-002', 'run-1', self::intent('r-002', 'res-1', 'p-1'));
        $this->rows->releaseWithResult(self::org(), self::PKG, 'r-002', 'run-1', $i1->intentId, RowResult::RefusedAuthorityCompetenceUndetermined, null, 'E-2');
        $i3 = $this->rows->freeze(self::org(), self::PKG, 'r-003', 'run-1', self::intent('r-003', 'res-3', 'p-3'));
        $this->rows->appendResult(self::org(), self::PKG, 'r-003', 'run-1', RowResult::Recorded, null, 'E-3', $i3->intentId);

        $rows = $this->report()->rows;

        $this->assertSame(['res-1', 'res-3'], [$rows[1]->resolutionRef, $rows[2]->resolutionRef]);
    }

    public function test_changed_since_attestation_is_final_and_shows_no_citation(): void
    {
        $this->rows->appendResult(self::org(), self::PKG, 'r-001', 'run-1', RowResult::ChangedSinceAttestation, 'number-already-held', null, null);

        $row = $this->report()->rows[0];

        $this->assertSame([ReportRowState::Final, 'changed-since-attestation', 'number-already-held', null], [$row->state, $row->result, $row->reason, $row->resolutionRef]);
    }

    // ---- counts and truthfulness -------------------------------------------------------------------------------------

    public function test_counts_per_state_and_per_waiting_reason_and_a_waiting_row_is_never_counted_as_recorded(): void
    {
        $i = $this->rows->freeze(self::org(), self::PKG, 'r-001', 'run-1', self::intent('r-001'));
        $this->rows->appendResult(self::org(), self::PKG, 'r-001', 'run-1', RowResult::Recorded, null, 'E-1', $i->intentId);
        $this->rows->appendResult(self::org(), self::PKG, 'r-002', 'run-1', RowWaitingReason::ReferencePending, 'identity-unavailable', 'E-2', null);
        $this->rows->appendResult(self::org(), self::PKG, 'r-003', 'run-1', RowWaitingReason::ReferencePending, 'identity-unavailable', 'E-3', null);
        $this->rows->freeze(self::org(), self::PKG, 'r-004', 'run-1', self::intent('r-004'));   // D-508 R55-2: an outcome-unknown row

        $r = $this->report();

        $this->assertSame(['outcome-unknown' => 1, 'final' => 1, 'waiting' => 2, 'not-yet-attempted' => 0], $r->stateCounts,
            'outcome-unknown is counted as itself, never as final');
        $this->assertSame(['recorded' => 1], $r->finalCounts);
        $this->assertSame(['reference-pending' => 2], $r->waitingCounts);
    }

    public function test_the_runs_are_reported_with_their_state_and_reason_and_the_o4_wording_only_for_a_refused_run(): void
    {
        $this->runs->records = [
            new ImportRunRecord('run-1', self::PKG, RunState::Refused, 'conflicting-attestations'),
            new ImportRunRecord('run-2', self::PKG, RunState::Failed, 'conflicting-attestations'),
            new ImportRunRecord('run-3', self::PKG, RunState::CompletedWithWaiting, null),
            new ImportRunRecord('run-4', self::PKG, RunState::Refused, 'package-integrity'),
        ];

        $runs = $this->report()->runs;

        $this->assertSame([['run-1', 'refused', 'conflicting-attestations'], ['run-2', 'failed', 'conflicting-attestations'],
            ['run-3', 'completed-with-waiting', null], ['run-4', 'refused', 'package-integrity']],
            array_map(static fn ($r): array => [$r->run, $r->state->value, $r->reason], $runs));
        $this->assertSame("the cited part is absent from the package's attestation list, or the package's attestations disagree", $runs[0]->note, 'D-486 O-4');
        $this->assertNull($runs[1]->note, 'D-507 R-1: a run that failed mid-run keeps its plain reason');
        $this->assertNull($runs[2]->note);
        $this->assertNull($runs[3]->note, 'D-508 R55-1: O-4 belongs to conflicting-attestations only, not to every refusal');
    }

    // ---- personal data, no lock --------------------------------------------------------------------------------------

    /** D-508 R55-4: all four states are present (final r-001, waiting r-002, outcome-unknown r-003, not-yet-attempted r-004). */
    public function test_the_report_carries_no_name_and_no_email(): void
    {
        $i = $this->rows->freeze(self::org(), self::PKG, 'r-001', 'run-1', self::intent('r-001'));
        $this->rows->appendResult(self::org(), self::PKG, 'r-001', 'run-1', RowResult::Recorded, null, 'E-1', $i->intentId);
        $this->rows->appendResult(self::org(), self::PKG, 'r-002', 'run-1', RowWaitingReason::ReferencePending, 'identity-unavailable', 'E-2', null);
        $this->rows->freeze(self::org(), self::PKG, 'r-003', 'run-1', self::intent('r-003'));

        $report = $this->report();
        $this->assertSame(['outcome-unknown' => 1, 'final' => 1, 'waiting' => 1, 'not-yet-attempted' => 1], $report->stateCounts, 'every state is in the dump');
        $dump = serialize($report);

        foreach (['Ada Example', 'Bea Example', 'Cy Example', 'Di Example', 'ada@synthetic-pilot.test', 'bea@synthetic-pilot.test', '@'] as $personal) {
            $this->assertStringNotContainsString($personal, $dump);
        }
    }

    public function test_the_report_is_a_read_only_query_without_the_lock(): void
    {
        $params = array_map(static fn (\ReflectionParameter $p): string => (string) $p->getType(), (new \ReflectionMethod(ImportReport::class, '__construct'))->getParameters());

        $this->assertSame([ImportStore::class, ImportRowStore::class, ImportRunStore::class], $params, 'no ImportLock, no other dependency');
        $this->rows->sealed = true;   // any write by the report now throws

        $this->assertCount(6, $this->report()->rows);
    }
}

final class RepStore implements ImportStore
{
    public function __construct(public ?StoredSubmission $stored)
    {
    }

    public function find(TenantId $organisation, string $package): ?StoredSubmission
    {
        return $this->stored;
    }

    public function save(TenantId $organisation, RegisterPackage $package, string $packageFingerprint, ValidationSnapshot $snapshot, string $snapshotFingerprint): void
    {
        throw new \LogicException('the report never saves');
    }
}

final class RepRunStore implements ImportRunStore
{
    /** @var list<ImportRunRecord> */
    public array $records = [];

    public function interruptStale(TenantId $organisation, string $package): int
    {
        throw new \LogicException('the report never writes a run');
    }

    public function open(TenantId $organisation, string $package, RunState $state, ?string $reason, RunInputs $inputs): string
    {
        throw new \LogicException('the report never writes a run');
    }

    public function end(TenantId $organisation, string $package, string $run, RunState $to, ?string $reason): bool
    {
        throw new \LogicException('the report never writes a run');
    }

    public function runs(TenantId $organisation, string $package): array
    {
        return $this->records;
    }
}

/** Seeded by the tests through its write methods; the report itself may only read (counted). */
final class RepRowStore implements ImportRowStore
{
    /** @var array<string, StoredRowIntent> */
    private array $intents = [];
    /** @var list<RowResultRecord> */
    private array $results = [];
    public bool $sealed = false;

    private function writable(): void
    {
        if ($this->sealed) {
            throw new \LogicException('the report wrote to the row store');
        }
    }

    public function keptIntent(TenantId $organisation, string $package, string $row): ?StoredRowIntent
    {
        foreach ($this->intents as $i) {
            if ($i->row === $row && !$i->released) {
                return $i;
            }
        }

        return null;
    }

    public function freeze(TenantId $organisation, string $package, string $row, string $run, RowIntent $intent): StoredRowIntent
    {
        $this->writable();
        $id = 'intent-' . (count($this->intents) + 1);

        return $this->keptIntent($organisation, $package, $row) ?? $this->intents[$id] = new StoredRowIntent($id, $row, $run, $intent, false);
    }

    public function releaseWithResult(TenantId $organisation, string $package, string $row, string $run, string $intentId,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry): bool
    {
        $k = $this->intents[$intentId];
        $this->intents[$intentId] = new StoredRowIntent($k->intentId, $k->row, $k->runId, $k->intent, true);
        $this->appendResult($organisation, $package, $row, $run, $result, $reason, $entry, $intentId);

        return true;
    }

    public function appendResult(TenantId $organisation, string $package, string $row, string $run,
        RowResult|RowWaitingReason $result, ?string $reason, ?string $entry, ?string $intentId): int
    {
        $this->writable();
        $seq = count(array_filter($this->results, static fn (RowResultRecord $r): bool => $r->row === $row)) + 1;
        $this->results[] = new RowResultRecord($row, $seq, $run, $result, $reason, $entry, $intentId === null ? null : $this->intents[$intentId]);

        return $seq;
    }

    public function latestResults(TenantId $organisation, string $package): array
    {
        $latest = [];
        foreach ($this->results as $r) {
            $latest[$r->row] = $r;
        }
        ksort($latest);

        return array_values($latest);
    }

    public function keptIntents(TenantId $organisation, string $package): array
    {
        $kept = array_values(array_filter($this->intents, static fn (StoredRowIntent $i): bool => !$i->released));
        usort($kept, static fn (StoredRowIntent $a, StoredRowIntent $b): int => strcmp($a->row, $b->row));

        return $kept;
    }
}
