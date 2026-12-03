<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Domain\Import;

/**
 * S-5 Step 5, slice 5.1 (PBDIGIT-433; plan Rev 1.4.1 §C.7; D-491): the closed set of reasons a run ends `failed`.
 * Stored in `org_import_runs.reason`; every value fits that column's CHECK `^[a-z][a-z0-9-]{0,63}$` (migration 500400).
 * A lost lock has no value: no transition follows it (plan §C.2 item 6).
 */
enum RunFailureReason: string
{
    case Integrity = 'integrity';
    case IdempotencyKeyConflict = 'idempotency-key-conflict';
    case ConflictingAttestations = 'conflicting-attestations';
    case AttestationContradictsPreCheck = 'attestation-contradicts-pre-check';
    case UnlistedAnswer = 'unlisted-answer';
    case OwnStoreFailure = 'own-store-failure';
    case UnexpectedException = 'unexpected-exception';
}
