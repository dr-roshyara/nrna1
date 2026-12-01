# 10: S-5 Step 3.4: member-number holdings from Organisation's own person records

> **Status:** Step 3.4 of S-5 (PBDIGIT-433), implemented test-first on branch `organisation/s5-thin-import-coordinator` under **D-465** (plan `docs/plans/20261201-2042-s5-step3-4-organisation-number-holdings-plan.md`). Development and test only.
> - **Accepted with condition C1 (D-466);** C1 fixed (integer-key documentation and an end-to-end test; evidence 15). **Awaiting the Principal's confirmation.**
> - Step 3.5 (Step 3's close-out) and plan Steps 4 to 9 are **not authorised**.
>
> **Current status (2026-12-01, Step 3.5 close-out audit, D-468):** Step 3.4 **accepted and closed** (D-467), C1 fixed `3a8d6aa11`. The status lines above are kept as written at the time. Step 3 as a whole awaits its close-out review; Steps 4 to 9 are not authorised.

## Purpose
Validation rules 6 and 7 (parent plan §5.1) need to know, for each member number in a package, who holds it **today**.
- **Rule 6:** held by a person record **not** created from this (package, row) → the row is **Held** (`number-already-held`; Q-S5-9 (b)).
- **Rule 7:** held by the record **created from this (package, row)** → **Importable**. This is a re-validation after an earlier run, so the run's own earlier work is not held against it.

Member numbers belong to Organisation (D-392), and each number belongs to one record for all time (D-413). The truth therefore lies in **Organisation's own person records** (S-3), never in Membership or Identity.

## Where it fits
| Piece | Layer |
|---|---|
| `PersonRecordNumberHoldings` (implements `Ports\NumberHoldings`) | Application `App\Contexts\Organisation\Application\Import`: composition only (D-465) |
| `PersonRecordRepository::findByMemberNumber` (S-3) | Organisation's own port; in production `RoutedPersonRecordRepository`, the routed organisation's own database |
| Binding `NumberHoldings → PersonRecordNumberHoldings` | `OrganisationServiceProvider` (a binding only; no production caller, D-455) |

## The contract
| Holder today | Result |
|---|---|
| nobody | the number is **absent** from the result |
| the record whose import origin is **this package AND a row of it that carries the number** | `NumberHolding::OwnRecord` |
| anyone else: another package, **another row of the same package**, no import origin | `NumberHolding::OtherRecord` |

- **Distinct, valid numbers only, each looked up once.** Invalid or empty numbers are held by validation's rule 2 and are never looked up.
- **The keys are the raw submitted strings,** exactly as `RegisterValidation` uses them. `MemberNumber` does not normalise, so `"0042"` and `"42"` are two numbers.
- **PHP turns decimal-integer strings into integer keys** (corrected by C1 / S5S4-1, D-466). In the **returned** array, `"42"` is stored as the integer key `42`, while `"0042"` stays a string. The port therefore says `array<array-key, NumberHolding>`.
  - **Always look a holding up by the raw string** (`$holdings[$raw]`, as `RegisterValidation` does); PHP converts both sides alike.
  - **Never compare keys strictly as strings,** and never assume a key is a string under `strict_types`.
  - The `"\0"`-prefixed key is used only **internally**, to group the rows carrying a number; it is never returned.
  - **Pinned end to end** by `test_c1_numeric_looking_numbers_reach_validation_with_integer_keys_and_still_decide_rules_6_and_7`: `"42"` held by another record → Held `number-already-held`; `"7"` held by its own record → not held; `"0042"` → held by nobody.
- **Fail closed:**
  - `PersonStoreUnavailable` (store unreachable, or a stored record S-3 cannot read) propagates;
  - `NotTheRoutedOrganisation` (another organisation, or no routing) propagates;
  - S-3 returning a record that does not carry the queried number raises **`PersonRecordIntegrityFailure`**.

  None of these is ever turned into "held by nobody".

```php
$held = $this->records->findByMemberNumber($organisation, $number);   // Organisation's own S-3 port
if ($held === null) continue;                                          // held by nobody
if (!$held->record->memberNumber()?->equals($number)) throw new PersonRecordIntegrityFailure(...);
$origin = $held->record->importOrigin();
$holding = $origin !== null && $origin->package === $package->id && in_array($origin->row, $rowsCarryingIt, true)
    ? NumberHolding::OwnRecord : NumberHolding::OtherRecord;
```

## Design decisions
| Decision | Source |
|---|---|
| Source = Organisation's own person records; no Membership or Identity access | D-392, D-413, D-465; the Principal's correction (holdings are Organisation's) |
| Placed in Application, composing the S-3 port (no new adapter) | D-465 |
| Own record = import origin (P, a row carrying the number); not "any record of P" | parent plan §5.1 rule 7, `NumberHolding` docblock |
| Fail closed on store, routing and integrity failures | `NumberHoldings` port contract (Step 3.1); plan §6.2 exception policy |

## Testing
- **Unit** (`PersonRecordNumberHoldingsTest`, a fake S-3 port), T1–T11 and T14:
  - no valid numbers → nothing asked;
  - nobody → absent;
  - own row → `OwnRecord`;
  - another row, another package, no origin → `OtherRecord`;
  - invalid numbers never asked;
  - duplicates asked once;
  - store failure propagates;
  - a non-carrying record, or a record with no number → integrity failure;
  - raw keys (`"0042"` ≠ `"42"`);
  - a dependency scan of the class's **code**, with comments stripped by the tokenizer: only Organisation types and `TenantId`; no Membership, Identity, Illuminate or SQL.
- **PostgreSQL** (`PostgresNumberHoldingsTest`, harness only):
  - T3/T5: the real routed S-3 store through the container binding;
  - T9: an unreachable store → `PersonStoreUnavailable`;
  - T12: B's record invisible to A, and B while routed to A → `NotTheRoutedOrganisation`;
  - T13: the real `SubmitRegisterPackageHandler`: another record's number → Held `number-already-held`, own record → Importable, a free number → Importable.

## Pitfalls
- **Never treat "a record from the same package" as own.** The row must match. Fault H1 is caught by T4.
- **Never treat a store or routing failure as absence.** Fault H2 is caught by T9, in unit and PostgreSQL tests.
- **Never normalise member numbers;** the keys must match validation's.
- **Rule 6 is decided per row by validation.** The holdings only report who holds the number.

**Traceability:** PBDIGIT-433 · D-392, D-413, D-455, D-457 (Q-S5-9 (b)), **D-465** · parent plan §5.1 rules 6–7, §6.2 · evidence `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/14-step3-4-number-holdings.md`, `…/15-step3-4-c1-integer-keys.md` · D-466.
