<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

/**
 * S-5 Step 5, slice 5.5 (PBDIGIT-433; plan Rev 1.4.1 §C.6; D-507): the cumulative report of one package.
 *
 * - `rows`: every row of the stored snapshot V, in V's order.
 * - `stateCounts`: the Importable rows per report state, every state present (0 included), in precedence order.
 * - `finalCounts`, `waitingCounts`: the `final` rows per result and the `waiting` rows per reason (present values only).
 * - `runs`: every run of the package, in start order.
 *
 * Truthfulness: a waiting row is counted only as waiting, never as recorded; the runs show their stored state.
 * Not in the report: the lock release (S5G-3), names and e-mail addresses.
 */
final readonly class PackageImportReport
{
    /**
     * @param list<ImportReportRow> $rows
     * @param array<string, int> $stateCounts
     * @param array<string, int> $finalCounts
     * @param array<string, int> $waitingCounts
     * @param list<ImportReportRun> $runs
     */
    public function __construct(
        public string $package,
        public string $snapshot,
        public array $rows,
        public array $stateCounts,
        public array $finalCounts,
        public array $waitingCounts,
        public array $runs,
    ) {
    }
}
