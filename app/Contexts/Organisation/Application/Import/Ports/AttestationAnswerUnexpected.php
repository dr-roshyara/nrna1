<?php

declare(strict_types=1);

namespace App\Contexts\Organisation\Application\Import\Ports;

/**
 * S-5 Step 4 (plan Rev 2.3 §C, §F; S4P-7, S4R-8; D-473 G4): an answer the import pre-checks do not interpret, from
 * either source they read:
 * - **Governance** (C-1, GB-4; thrown by `GovernanceAttestationReads`): a reason outside the two listed, an incomplete
 *   Found, or (unreachable today, by construction) an outcome case added later;
 * - **the organisation calendar** (thrown by `ImportPreChecks::dates`): a `CalendarRefusal` case it does not map
 *   (unreachable today: the enum is closed and every case is mapped) — and, defensively, an unlisted Unknown reason.
 * **Fail closed:** thrown, never turned into an answer or a refusal; it propagates and nothing is recorded for it
 * (plan §F: Fatal). Documentation corrected by review R42-3 (D-477); behaviour unchanged.
 */
final class AttestationAnswerUnexpected extends \RuntimeException
{
}
