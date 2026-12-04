<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

/**
 * S-5 Step 5, slice 5.3 (PBDIGIT-433; plan Rev 1.4.1 §C.2 item 6, S5R-5; D-500): a run failed AND recording its failure
 * failed for a reason other than a lost lock. PHP cannot attach a `previous` to an existing exception, so both are kept
 * here: `getPrevious()` is the ORIGINAL failure, `endFailure` the secondary one. **It never carries a lost lock** (F13-1):
 * a lost lock while recording a failure is a new `ImportLockLost` instead.
 */
final class ImportRunEndFailed extends \RuntimeException
{
    public function __construct(\Throwable $original, public readonly \Throwable $endFailure)
    {
        parent::__construct('The import run failed, and its failure could not be recorded: ' . $endFailure->getMessage(), 0, $original);
    }
}
