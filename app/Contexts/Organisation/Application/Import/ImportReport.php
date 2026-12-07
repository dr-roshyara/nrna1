<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Application\Import\Ports\ImportRowStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportRunRecord;
use App\Contexts\Organisation\Application\Import\Ports\ImportRunStore;
use App\Contexts\Organisation\Application\Import\Ports\ImportStore;
use App\Contexts\Organisation\Application\Import\Ports\RowResultRecord;
use App\Contexts\Organisation\Application\Import\Ports\StoredRowIntent;
use App\Contexts\Organisation\Domain\Import\PreCheckRefusal;
use App\Contexts\Organisation\Domain\Import\RowResult;
use App\Contexts\Organisation\Domain\Import\RunState;
use App\Contexts\Shared\Domain\ValueObjects\TenantId;

/**
 * S-5 Step 5, slice 5.5 (PBDIGIT-433; plan Rev 1.4.1 §C.6; parent §6.8; S4R-12; D-486 O-4; D-507): the cumulative
 * import report of one package. A read-only Application query: no lock, no write, derived only from persisted records
 * (the stored package and its snapshot V, the row results, the intents and the runs), so it is reproducible from them.
 *
 * Report state of an Importable row, in this order, the first that applies wins (S5R-4, F11-2):
 * 1. `outcome-unknown`: a KEPT intent exists and the latest result does not reference it (no result, or a result of an
 *    earlier released intent, or of no intent: steps a/b, F12-1). Its citation is the kept intent's.
 * 2. `final`: the latest result is final.
 * 3. `waiting`: the latest result is a waiting result.
 * 4. `not-yet-attempted`: no result and no intent.
 * Otherwise the citation and importer come through the latest result's `intent_id`, released intents included.
 *
 * A package never submitted has no report: null (D-507 R-2). Read failures propagate (fail closed).
 */
final readonly class ImportReport
{
    /** D-486 O-4: the text for a run refused `conflicting-attestations` at the pre-check (D-507 R-1: refused runs only). */
    public const O4_CONFLICTING_ATTESTATIONS = "the cited part is absent from the package's attestation list, or the package's attestations disagree";

    public function __construct(
        private ImportStore $store,
        private ImportRowStore $rows,
        private ImportRunStore $runs,
    ) {
    }

    public function of(TenantId $organisation, string $package): ?PackageImportReport
    {
        $stored = $this->store->find($organisation, $package);
        if ($stored === null) {
            return null;
        }
        $latest = [];
        foreach ($this->rows->latestResults($organisation, $package) as $r) {
            $latest[$r->row] = $r;
        }
        $kept = [];
        foreach ($this->rows->keptIntents($organisation, $package) as $i) {
            $kept[$i->row] = $i;
        }

        $rows = [];
        $stateCounts = array_fill_keys(array_map(static fn (ReportRowState $s): string => $s->value, ReportRowState::cases()), 0);
        $finalCounts = [];
        $waitingCounts = [];
        foreach ($stored->snapshot->outcomes() as $outcome) {
            if (!$outcome->kind->isImportable()) {
                $rows[] = new ImportReportRow($outcome->row, $outcome->kind, $outcome->reason, null, null, null, null, null, null, null, null, null);
                continue;
            }
            $row = self::importableRow($outcome->row, $outcome->kind, $outcome->reason, $latest[$outcome->row] ?? null, $kept[$outcome->row] ?? null);
            $rows[] = $row;
            $stateCounts[$row->state->value]++;
            if ($row->state === ReportRowState::Final) {
                $finalCounts[(string) $row->result] = ($finalCounts[(string) $row->result] ?? 0) + 1;
            } elseif ($row->state === ReportRowState::Waiting) {
                $waitingCounts[(string) $row->result] = ($waitingCounts[(string) $row->result] ?? 0) + 1;
            }
        }

        return new PackageImportReport($package, $stored->snapshot->id, $rows, $stateCounts, $finalCounts, $waitingCounts,
            array_map(self::run(...), $this->runs->runs($organisation, $package)));
    }

    private static function importableRow(string $id, \App\Contexts\Organisation\Domain\Import\OutcomeKind $kind, ?string $validationReason,
        ?RowResultRecord $latest, ?StoredRowIntent $kept): ImportReportRow
    {
        // 1. outcome-unknown: a kept intent the latest result does not reference (S5R-4; F12-1)
        if ($kept !== null && $latest?->intent?->intentId !== $kept->intentId) {
            return self::row($id, $kind, $validationReason, ReportRowState::OutcomeUnknown, null, null, $latest, $kept);
        }
        if ($latest === null) {
            return self::row($id, $kind, $validationReason, ReportRowState::NotYetAttempted, null, null, null, null);
        }
        $state = $latest->result instanceof RowResult ? ReportRowState::Final : ReportRowState::Waiting;

        return self::row($id, $kind, $validationReason, $state, $latest->result->value, $latest->reason, $latest, $latest->intent);
    }

    private static function row(string $id, \App\Contexts\Organisation\Domain\Import\OutcomeKind $kind, ?string $validationReason,
        ReportRowState $state, ?string $result, ?string $reason, ?RowResultRecord $latest, ?StoredRowIntent $cited): ImportReportRow
    {
        return new ImportReportRow($id, $kind, $validationReason, $state, $result, $reason, $latest?->runId, $latest?->entry,
            $cited?->intentId, $cited?->intent->resolutionRef, $cited?->intent->partRef, $cited?->intent->importer);
    }

    private static function run(ImportRunRecord $r): ImportReportRun
    {
        $o4 = $r->state === RunState::Refused && $r->reason === PreCheckRefusal::ConflictingAttestations->value;

        return new ImportReportRun($r->runId, $r->state, $r->reason, $o4 ? self::O4_CONFLICTING_ATTESTATIONS : null);
    }
}
