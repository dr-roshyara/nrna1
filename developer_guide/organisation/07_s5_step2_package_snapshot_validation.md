# 07 — S-5 Step 2: the register package, its validation snapshot and the row-outcome rules

> **Status:** Step 2 of S-5 (PBDIGIT-433), implemented test-first on branch `organisation/s5-thin-import-coordinator` under D-457 / D-458 (plan Rev 2.1). Development and test only. **Not yet reviewed or accepted. Step 3 is not authorised by this step.**
>
> **Current status (2026-12-01, Step 3.5 close-out audit, D-468):** Step 2 **accepted** subject to its review fixes, fixes made (D-459; `705212ea0`). The status lines above are kept as written at the time. Step 3 as a whole awaits its close-out review; Steps 4 to 9 are not authorised.

## Purpose
This step builds the Domain heart of the import:
- the submitted package P (`RegisterPackage`, immutable, package-level rules of §5.0);
- the row-outcome rules of validation version `organisation-import/v1` (`RegisterValidation`, §5.1);
- the snapshot V (`ValidationSnapshot`), bound to exactly one package's rows and fingerprint;
- the Application port `PackageFingerprint`, which speaks Domain types only (S5S1-7). Its Infrastructure adapter `JcsPackageFingerprint` uses Step 1's contract and reproduces the golden fingerprints.

## Where it fits
| Piece | Layer |
|---|---|
| `RegisterPackage`, `PackageRow`, `IsoDate`, `RegisterValidation`, `RowOutcome`, `OutcomeKind`, `NumberHolding`, `ValidationSnapshot` | `App\Contexts\Organisation\Domain\Import` (pure PHP; reuses Organisation's own `CalendarDate`, `MemberNumber`, `PersonName`, `ContactEmail`) |
| `PackageFingerprint` | `App\Contexts\Organisation\Application\Import\Ports` |
| `JcsPackageFingerprint` | `App\Contexts\Organisation\Infrastructure\Import` |

## The rules (in order; the first that applies decides)
1. **Shape**, which Refuses the row:
   - no start → `start-date-unavailable` (D-345);
   - a start or term end that is not a calendar date, or an invalid name or contact → `invalid-shape:<field>` (D-388; contact Q-S5-8 (a));
   - a **blank name is absent**, not invalid.
2. **Member number** missing, empty or invalid → **Held** (`member-number-missing` / `member-number-invalid`; D-414 (i), D-446).
3. **The same valid number on two or more rows** → every such row **Held** (`member-number-duplicated`, D-388).
4. **Start after the reference date** → **Refused** (`start-after-reference-date`, D-439 T-3).
5. **Term end on or before the start** → **Held** (`contradictory-term`, Q-S5-11 (a)).
6. **Number held by another person record** → **Held** (`number-already-held`, Q-S5-9 (b)).
7. **Number held by the record created from this row:** continue (own record on re-validation).
8. **No term end** → **Importable, projected lapsed** (D-390).
9. **Otherwise** → **Importable**. A term already ended before the reference date is imported as given.

`NumberHolding` (own or other record) is supplied by the Application layer from S-3 (Step 3); the rules stay pure. `ValidationSnapshot::importableRows()` is the only set execution may run (D-387).

## Testing
- `tests/Unit/Contexts/Organisation/Import/RegisterValidationTest.php`: every package-level and row rule, with its boundaries.
- `ValidationSnapshotAndFingerprintPortTest.php`: snapshot binding; the importable set; golden fp(P) / fp(V) through the Domain and the port; the port imports only Domain types.
- Evidence 06 (RED, GREEN, planted faults D1–D4, regression).

## Pitfalls
- **Rule order matters:** for example a missing start Refuses before a missing number Holds. Change it only with a new validation version.
- **`OutcomeKind` string values are fingerprinted.** Never rename them.
- **Message strings in Organisation files must avoid the text `date (`.** The S-6e conversion guard also scans string literals (see evidence 06).

**Traceability:** PBDIGIT-433 · D-345, D-387, D-388, D-390, D-392, D-413, D-414, D-439, D-446, D-457 (Q-S5-5, Q-S5-8, Q-S5-9, Q-S5-11), D-458 · plan Rev 2.1 §5.0, §5.1, §6.1, §6.6.
