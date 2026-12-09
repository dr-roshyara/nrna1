<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/**
 * S-5 Step 5, slice 5.1 (PBDIGIT-433; plan Rev 1.4.1 §C.7; D-491): the closed set of a row's FINAL outcomes. A row
 * with a final result is never executed again. Each value maps rows of the parent plan's §6.2 tables many-to-one; the
 * string values are stored in `org_import_row_results.result` and never change.
 */
enum RowResult: string
{
    case Recorded = 'recorded';
    case AlreadyRecorded = 'already-recorded';
    case Held = 'held';
    case RefusedAuthorityBasisNotEstablished = 'refused-authority-basis-not-established';
    case RefusedAuthorityCompetenceUndetermined = 'refused-authority-competence-undetermined';
    case ChangedSinceAttestation = 'changed-since-attestation';
}
