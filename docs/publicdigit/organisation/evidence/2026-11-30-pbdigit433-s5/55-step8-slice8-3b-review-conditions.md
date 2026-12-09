# 55: Step 8, slice 8.3b — the Step 8 review conditions; Step 8 closes (D-529)

## Scope and authority
- **D-529** (the Principal, 2026-12-09, "Fix-up 8.3b, then close"; main tree `0b2d62c44`), after the review (`docs/publicdigit/architecture/reviews/2026-12-09-pbdigit433-s5-step8-and-steps6-8-independent-review.md`, `93c6c4249`: Step 8 ACCEPT WITH CONDITIONS; Steps 6–8 READY WITH CONDITIONS).
- **Test and records only. No production file changed.** The executor stays `154a0d33…cbf0`.
- **Baseline:** worktree `1ba88c425`.

## A. Files
| File | Change | sha256 |
|---|---|---|
| `tests/Unit/Contexts/Organisation/People/Application/RecordPersonHandlerTest.php` | R8-2: the replay data sets gain a first record WITHOUT a contact (4 data sets) | `fa4bcf04b669c806ed163c98c02dd67cf606d145a72dc53d4aaf4f22c6f0ce84` |
| `tests/Feature/Contexts/Organisation/Import/ImportRecoveryPostgresTest.php` | R8-5: one assertion **message** only (the parenthetical marked as inferred) | `e4f0e5e7a26841ba06e996def2099a2714371d8f217de230dc6652157cf51f60` |
| `developer_guide/organisation/13_…md` part 8 | R8-7 (the matrix is evidence 54); the R8-1 note on the full suite; the R8-2 row; traceability | — |

## B. The conditions
| Finding | Done |
|---|---|
| **R8-1 (MAJOR)** | **Run:** the whole Organisation PostgreSQL directory at `1ba88c425` plus this slice's People test (a unit file, not in that directory). Command: `bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation` (the isolated harness, the pinned image). Result: **`Tests: 249, Assertions: 1120, Deprecations: 1`**, `suite.exit` 0 (248 before, plus R82-6).<br>**Corrected:** evidence 53 §E's "Full isolated PostgreSQL suite (no argument; every context's PostgreSQL tests)" was **false**. `phpunit.membership-pg.xml` lists only `Membership/Organisational`, `Platform`, `Identity`, `ReferenceGeography` and `Governance/Organisational`; Organisation is not in it, and its 815 tests equal the pre-S-5 count. The same correction applies to evidence 54 row R1.<br>**Note:** the R8-5 message edit came after this run; it changes an assertion message only. |
| **R8-2 (MEDIUM)** | Two data sets added (same key, and same import origin, each with no stored contact). The reviewer's surviving fault R8-F4 ("write the contact on a replay only when none is stored", mutant `1923bfa7deb2de8656fcc0fb8abd91c83d229d9a0f201dd5f6fb8d21b86640e1`) is now **killed**: `Tests: 15, Failures: 2` (the two no-contact data sets). F83-P1 (the reviewer's copy, `36069727…3f85`) fails all 4. Without a fault: `OK (15 tests, 44 assertions)`. |
| **R8-3 (MINOR)** | The Membership unit directory was re-run at the S-5 branch point `331270ee6`: `Tests: 921, Assertions: 663228, Errors: 69`, the **identical failing set** to now (same counts). It replaces evidence 53 §E's `main` merge-base comparison. |
| **R8-4 (MINOR)** | 20202 against 20206 assertions in the full suite, with identical files: **not established.** A plausible cause, unproven: PBDIGIT-432's failures are order-dependent, so a failing test can stop at a different assertion. |
| **R8-5 (MINOR)** | The R82-6 assertion message now says the earlier own-store failure is "inferred from the CHECK, not planted here". |
| **R8-6 (MINOR)** | **Corrections to evidence 54 (not rewritten):**<br>• the header HEAD is `1ba88c425` for the committed matrix;<br>• "uncommitted" in U21/F15 and deviation items 3 and 12 is stale: those tests are committed in `1ba88c425`, and U21/F15's remaining deviation was R8-2, now closed (§B);<br>• D3's note is wrong: `PostgresSubmitRegisterPackageTest.php:30` and `PostgresNumberHoldingsTest.php:89` resolve `app(PackageFingerprint::class)`, so the binding is exercised (though not pinned by class);<br>• R1's deviation now also records R8-1 (corrected above);<br>• the deviation list's first item is numbered "14.". |
| **R8-7 (MINOR)** | Guide part 8: evidence 54, not 53. |

## C. Regression
- **Organisation unit:** `OK (729 tests, 4363 assertions)`. That is 727 before, plus the 2 new data sets.
- **Organisation PostgreSQL:** 249 / 1120 (§B, R8-1).
- **The other contexts:** unchanged from evidence 53 §E, with Membership re-baselined (§B, R8-3). No production file changed.
- **`services.php`:** restored; not committed.

## D. Step 8 closes (D-529 (2))
- **Slices:**
  - 8.1 (`0620853af`) and 8.1b (`e106a63e8`, `c32c5a4e4`, `210269442`): evidence 48–50;
  - 8.2 (`c7f2b109b`) and 8.2b (`626033fb7`): evidence 51–52;
  - 8.3 (`1ba88c425`): evidence 53–54;
  - 8.3b: this evidence.
- **Carried to S-5 Step 9 as named acceptance limits (D-529 (3)):**
  - PBDIGIT-444 (the P7c GAP);
  - PBDIGIT-443;
  - the evidence 54 deviations (U9/P3c, V2, P1, P2a, P2c, P4b, P5b, P7d, F7, T7, U1, R1);
  - R5X-6 (J-5 (a));
  - the two reason spellings (D-526 (4));
  - R8-9 (People value-object rules under an unchanged `organisation-import/v1`).

  With R8-2 closed, U21 and F15 are now covered.
