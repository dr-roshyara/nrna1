# 11 — S-5 Step 4: attestation reads and pre-checks

**Status (2026-12-02):** plan Rev 2.3 approved (D-473). **Slice 4.1** (attestation reads) **closed (D-475)**. **Slice 4.2** (the pure pre-checks, second part of this guide) implemented test-first (D-476; evidence 20), accepted with conditions (D-477), conditions corrected (evidence 21), **closed (D-478)**. Slice 4.3 has a readiness review (READY WITH CONDITIONS) but is **not authorised**; 4.4–4.5 are not authorised. Their sections are added when they land. Development and test only (D-288); no production caller (D-455).

## Purpose
Before an attested register package is executed, the import must know what Governance recorded about it: the **one cited part** (C-1) and **every attestation of the package** (GB-4). Slice 4.1 gives Organisation its own port for those two questions and one adapter that answers it from Governance's **published** reads. It decides nothing: comparing the answers with the stored package is slice 4.2, and **found is not authority** (C-2 is Step 5's).

## Where it fits
| Layer | Type | Role |
|---|---|---|
| Domain | `Domain/Import/AttestedPart` | one attested part, in Organisation language |
| Application (Ports) | `Application/Import/Ports/AttestationReads` | the port |
| | `CitedPartAnswer`, `PackageAttestationsList` | its answers |
| | `AttestationAnswerUnexpected` | fail-closed exception |
| Infrastructure | `Infrastructure/Import/GovernanceAttestationReads` | the anti-corruption adapter over C-1 and GB-4 |
| | `OrganisationServiceProvider` | `AttestationReads` → `GovernanceAttestationReads` |

## Design decisions
- **Published language only (D-457 Q-S5-13 (i), D-473 G1):** the adapter uses `RegisterAttestationLookup`, `RegisterPackageAttestations`, their answers, outcomes and `PackageAttestation` — seven entries in `tests/Architecture/baselines/published-language.json` — plus the already published `GovernanceDays`. Organisation Domain and Application import nothing of Governance (D-376).
- **The citation is two plain strings** — the types of the published C-1 contract (D-460 (c) as read by the Principal, D-473). Organisation never imports Governance's `ResolutionId` / `PartId`.
- **Values are carried byte for byte.** No trim, no normalisation; Governance's order is kept; Governance's own `Conflicting` verdict is carried, not recomputed.
- **Days:** Governance day ordinals become `CalendarDate`s through `GovernanceDays::dateOf` only (D-356, D-412).
- **Fail closed (S4P-7, D-473 G4):** only `boundary-not-closed` and `basis-not-established` become `unknown`; anything else → `AttestationAnswerUnexpected`. Every current outcome case is matched; the `default` arm is unreachable by construction and stays as a safeguard.
- **Nothing is caught:** `NotTheRoutedOrganisation`, Governance's open-transaction `\LogicException`, a malformed citation's `\InvalidArgumentException` and an out-of-range day propagate unchanged.

## How it works
```php
// Infrastructure/Import/GovernanceAttestationReads.php
public function part(TenantId $organisation, string $resolutionRef, string $partRef): CitedPartAnswer
{
    return self::citedPartAnswer($this->lookup->find($organisation, $resolutionRef, $partRef));
}

public static function citedPartAnswer(RegisterAttestationAnswer $answer): CitedPartAnswer
{
    return match ($answer->outcome) {
        RegisterAttestationOutcome::Found => CitedPartAnswer::found(self::foundPart($answer)),
        RegisterAttestationOutcome::NotFound => CitedPartAnswer::notFound(),
        RegisterAttestationOutcome::Unknown => CitedPartAnswer::unknown(self::listedReason($answer->reason, 'C-1')),
        default => throw new AttestationAnswerUnexpected(/* … */),
    };
}
```
`ofPackage` does the same for GB-4: `None` → `PackageAttestationsList::none()`, `Consistent` / `Conflicting` → the list of `AttestedPart`s in Governance's order, `Unknown` → `unknown(reason)`.

## How to use it
```php
$reads = app(AttestationReads::class);            // the routed organisation's context must be bound
$answer = $reads->part($organisation, 'res-a', 'p-att');
if ($answer->isFound()) {
    $answer->part->packageFingerprint;            // compare in the pre-checks (slice 4.2), never here
}
```
**Ask outside any transaction and for the routed organisation.** Both reads close Governance's knowledge boundary (their only write). In Step 4 they run in `underLock`'s body, outside `protect` (plan §C).

## Testing
- **Unit:** `AttestedPartTest`, `AttestationReadsAnswersTest`, `GovernanceAttestationReadsMappingTest` — the `cases()` exhaustiveness tests pin `RegisterAttestationOutcome` at 3 and `PackageAttestationsOutcome` at 4 cases, using Governance's own published factories. A new Governance case turns them RED until its mapping is reviewed.
- **PostgreSQL (harness):** `GovernanceAttestationReadsPostgresTest` reaches every outcome on real Governance (busy boundary → `boundary-not-closed`; a damaged row → `basis-not-established`), routing isolation and the open-transaction refusal.
- **G6 fixture:** `AttestationReadsPostgresTestCase` seeds attestations exactly as `GovernancePostgresTestCase::seedAttestation` does, with only `InMemoryUnitsAsAt` and `StubRecordingAuthority`, and confirms every seed through the real C-1. Test-only; revisited at Step 5.
- **GB-4 field pinning (review F41-1, D-474):** `test_gb4_every_one_of_the_ten_item_values_is_carried_to_its_own_field` gives all ten values distinct inputs and asserts each one; a swap of any two (proved with `referenceDate` ↔ `validationVersion`) turns it RED. Give new mapping tests distinct values too: identical inputs hide swaps.
- **Architecture:** the ratchet (+7, ceilings 219/286 unchanged); `OrganisationImportBoundaryTest` (Governance only through the adapter; Domain/Application Governance-free; the binding); `OrganisationImportCallerTest` (no file in `app/`, `routes/` or `config/` outside Organisation names an S-5 import type, group `use` included). Both file names are the ones parent plan §10 lists.
- **Range ends** (ordinal 0 and 3 652 058, and −1 / 3 652 059 refused) are covered by unit tests only, an accepted deviation from plan §G (D-474).

## Pitfalls
- Do not add a reason to the listed set to make an answer pass; an unlisted reason is a stop, not a mapping gap.
- Do not catch Governance's exceptions in the adapter (planted fault F7 shows the tests that would fail).
- Do not compute days by hand: `GovernanceDayConversionGuardTest` forbids the offset in `app/`.
- Do not call the reads inside `protect` or any transaction.

## Slice 4.2: the pure pre-checks (`PreCheckRefusal`, `ImportPreChecks`)

### Purpose
Decide whether the evidence agrees with the stored package and whether the dates allow the import **now**, without reading anything. The handler (slice 4.4) reads one input at a time and calls the stages in order; each stage returns `null` (pass) or the first refusal of its own stage.

| Layer | Type | Role |
|---|---|---|
| Domain | `Domain/Import/PreCheckRefusal` | the nine reasons; `retryable()` derived, never stored |
| Application | `Application/Import/ImportPreChecks` | three pure stages: `citedPart`, `packageAttestations`, `dates` |

### Design decisions
- **The six attested fields** (D-397, Q-S5-10 (a)) are compared by exact string equality with the stored submission: package ↔ P's id, packageFingerprint ↔ fp(P), snapshot ↔ V's id, snapshotFingerprint ↔ fp(V), referenceDate ↔ P's stored reference date, validationVersion ↔ V's version.
- **Governance's own `conflicting` verdict always refuses**, even when every item compares equal (S4P-7); identical duplicates pass (Q-G2); the cited (resolution, part) must be listed.
- **Dates, in this order:** calendar refusal → reference date after today → today before the effective day or before the decision day. Equality passes. `CalendarRefusal` is matched exhaustively; its `default` arm is unreachable by construction and fails closed.
- **Not here:** reading `today` (the handler reads it once, for the date checks only), parsing the reference date (the handler; unparseable → `package-integrity`), the order across stages, recording the run.

### How it works
```php
// Application/Import/ImportPreChecks.php
public function packageAttestations(PackageAttestationsList $list, AttestedPart $cited): ?PreCheckRefusal
{
    if ($list->isUnknown()) {
        return self::unknown($list->reason);
    }
    if ($list->isConflicting()) {
        return PreCheckRefusal::ConflictingAttestations;
    }
    $listed = false;
    foreach ($list->attestations as $attestation) {
        if (self::sixFields($attestation) !== self::sixFields($cited)) {
            return PreCheckRefusal::ConflictingAttestations;
        }
        $listed = $listed || ($attestation->resolutionRef === $cited->resolutionRef && $attestation->partRef === $cited->partRef);
    }

    return $listed ? null : PreCheckRefusal::ConflictingAttestations;
}
```

### How to use it (slice 4.4 will)
An illustration of the call sequence only — slice 4.4 designs and tests the real handler (corrected by review R42-1, D-477):
```php
// $organisation: TenantId; $importStore: ImportStore; $reads: AttestationReads; $calendar: OrganisationCalendarQuery
$stored = $importStore->find($organisation, $package);              // null → package-unknown (handler, 4.4)
$referenceDate = IsoDate::parse($stored->package->referenceDate);  // null → package-integrity, BEFORE any read (4.4)

$checks = new ImportPreChecks();
$answer = $reads->part($organisation, $resolutionRef, $partRef);    // C-1
$refusal = $checks->citedPart($answer, $stored);
if ($refusal === null) {
    $cited = $answer->part;                                         // R42-5: GB-4 checks THIS part — the one C-1 verified
    $refusal = $checks->packageAttestations($reads->ofPackage($organisation, $stored->package->id), $cited);   // GB-4, only now
}
if ($refusal === null) {
    $refusal = $checks->dates($calendar->today($organisation), $referenceDate, $cited);                        // today, read once
}
```
- **Early stop:** a later input is read only when the earlier stage passed.
- **R42-5 invariant:** the part given to `packageAttestations` and `dates` must be `$answer->part` from the C-1 read; the handler never reconstructs or substitutes it (slice 4.4 pins this with a test).
- The real handler also runs this inside `underLock` and records a refused run inside `protect` (slices 4.3/4.4).

### Testing
- `PreCheckRefusalTest`: the nine strings and their retryability pinned (count 9).
- `ImportPreChecksTest`: every table row; **each of the six fields** in C-1 and in GB-4 items (data providers); exact equality; boundaries; the order inside the date stage; the **`CalendarRefusal` `cases()` test** (count 3), which completes D-473 G4's condition.
- Planted faults G1–G8 (evidence 20).

### Pitfalls
- Never compare a subset of the six fields, or trim or normalise them — in C-1 or in GB-4 (both have exact-equality tests; GB-4's added by R42-2).
- Never let a `consistent` list override Governance's `conflicting` verdict, or the reverse.
- Keep the order inside `dates` (calendar → reference date → effect): the test pins it.

**Traceability:** PBDIGIT-433 · plan `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` Rev 2.3 §C, §G, §H 4.1–4.2 · D-473 (G1, G4, G6, G7), D-474, D-475 (slice 4.1), D-476 (slice 4.2), D-457 Q-S5-13 (i), D-460 (c), D-376, D-356, D-397, D-412 · evidence 18, 19, 20.
