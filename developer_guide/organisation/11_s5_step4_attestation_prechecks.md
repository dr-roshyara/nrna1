# 11 — S-5 Step 4: attestation reads and pre-checks

**Status (2026-12-02):** plan Rev 2.3 approved (D-473). **Slice 4.1 implemented** (this guide's first part); independent review ACCEPT WITH CONDITIONS; **accepted with conditions C1–C3 (D-474)**, corrections in evidence 19; formal closure awaits the Principal. Slices 4.2–4.5 are **not authorised**; their sections are added when they land. Development and test only (D-288); no production caller (D-455).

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

**Traceability:** PBDIGIT-433 · plan `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` Rev 2.3 §C, §G, §H 4.1 · D-473 (G1, G4, G6, G7), D-474 (slice 4.1 review conditions), D-457 Q-S5-13 (i), D-460 (c), D-376, D-356, D-412 · evidence 18, 19.
