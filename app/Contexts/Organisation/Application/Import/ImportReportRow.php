<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Domain\Import\OutcomeKind;

/**
 * S-5 Step 5, slice 5.5 (PBDIGIT-433; plan Rev 1.4.1 §C.6; D-507): one row of V in the report. **No name and no e-mail**
 * (parent §8 item 7): the row id, its validation outcome, and for an Importable row the report state, the latest
 * result, its reason, the run that produced it, E where one exists, and the cited part and importer.
 *
 * - `state` is null for a row that is not Importable in V (Held, Refused); such a row is never executed.
 * - `result` is the latest result's value: a `RowResult` for `final`, a `RowWaitingReason` for `waiting`; null for
 *   `not-yet-attempted`, and for `outcome-unknown` (whatever the latest result says, the kept intent's outcome is open).
 * - `intent`, `resolutionRef`, `partRef`, `importer` come through the latest result's `intent_id` (released intents
 *   included); for `outcome-unknown` from the KEPT intent (S5R-4). A result with no intent shows no citation.
 */
final readonly class ImportReportRow
{
    public function __construct(
        public string $row,
        public OutcomeKind $validation,
        public ?string $validationReason,
        public ?ReportRowState $state,
        public ?string $result,
        public ?string $reason,
        public ?string $run,
        public ?string $entry,
        public ?string $intent,
        public ?string $resolutionRef,
        public ?string $partRef,
        public ?string $importer,
    ) {
    }
}
