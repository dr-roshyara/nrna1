<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

use App\Contexts\Organisation\Domain\Import\RunState;

/**
 * S-5 Step 5, slice 5.5 (PBDIGIT-433; plan Rev 1.4.1 §C.6; D-507): one run of the package, as stored. Run-level
 * importer and citation are NOT shown (S4R-12): `ImportRunRecord` and `runs()` are unchanged.
 *
 * `note` is the D-486 O-4 wording for a run REFUSED `conflicting-attestations` at the pre-check, and null otherwise
 * (D-507 R-1: a run that failed mid-run with that reason keeps its plain reason). No new reason code.
 */
final readonly class ImportReportRun
{
    public function __construct(
        public string $run,
        public RunState $state,
        public ?string $reason,
        public ?string $note,
    ) {
    }
}
