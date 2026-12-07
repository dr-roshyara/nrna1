<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import;

/**
 * S-5 Step 5, slice 5.5 (PBDIGIT-433; plan Rev 1.4.1 §C.6; S5R-4, F11-2; D-507): the report state of an Importable
 * row, derived only from persisted records. Exhaustive and mutually exclusive; `ImportReport` evaluates them in the
 * order of the cases below, and the first that applies wins.
 */
enum ReportRowState: string
{
    /** A kept intent exists and the latest result does not reference it: S-4 may or may not have appended. Re-run required; never read as recorded or as not recorded. */
    case OutcomeUnknown = 'outcome-unknown';
    /** The latest result is final (`RowResult`). */
    case Final = 'final';
    /** The latest result is a waiting result (`RowWaitingReason`). */
    case Waiting = 'waiting';
    /** No result and no intent. */
    case NotYetAttempted = 'not-yet-attempted';
}
