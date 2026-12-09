# 37: Step 5, slice 5.5 — the review conditions (D-508)

## Scope and authority
- **D-508** (the Principal, 2026-12-07): slice 5.5 accepted with conditions. One follow-up inside slice 5.5's own test files and guide is authorised; no production change:
  - R55-1 … R55-4 (kill M2, M1, M6, M5);
  - R55-5 (a PostgreSQL citation check against the table);
  - R55-6 (the guide correction).
- **PBDIGIT-443** is opened for the report's snapshot consistency.
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-07-pbdigit433-s5-step5-slice5-5-independent-review.md` (main tree, `859c4ef8f`).
- **Baseline:** worktree `8e511e3a1`. Slice 5.6 NOT authorised. **EKS:** no new EKS input (the slice's briefing is in evidence 36).

## A. Files (full SHA-256)
| File | Change | sha256 |
|---|---|---|
| `app/Contexts/Organisation/Application/Import/ImportReport.php` | **unchanged** | `a2138b4e39ab966890ed6fb84eb398ecd7aa48a86055f9f2039bcb281642dcf6` |
| `tests/Unit/Contexts/Organisation/Import/ImportReportTest.php` | assertions added to 5 tests (no new test) | `d53db195b23bcee0f1a656fc0c4b2c634d1da4ffcc0e5adbafb30e542ba2d813` |
| `tests/Feature/Contexts/Organisation/Import/ImportReportPostgresTest.php` | assertions added to 1 test | `8b608acf42d1c277adec6ce0c1ce7680fbd1a1e288120f2bfe59ab2425ad0c0f` |
| `developer_guide/organisation/12_…md`, `00_index.md` | part 5: the consistency sentence (R55-6), the test list, traceability | — |

The other four production files of slice 5.5 are unchanged too (no `app/` path in this commit).

## B. The changes
- **R55-1 (M2):** the runs/O-4 test adds `run-4` refused `package-integrity` and asserts its `note` is null.
- **R55-2 (M1):** the counts test adds a kept intent without a result for r-004 → `stateCounts` `1 / 1 / 2 / 0` (outcome-unknown counted as itself).
- **R55-3 (M6):** the overlap test and the F12-1 test assert that the outcome-unknown row's `result` and `reason` are null.
- **R55-4 (M5):** the personal-data test seeds all four states before serialising: r-001 final, r-002 waiting, r-003 outcome-unknown, r-004 not-yet-attempted. It asserts the counts `1/1/1/1` so the precondition is proven.
- **R55-5:** the second PostgreSQL test reads r-001's kept intent from `org_import_row_intents` (`released_at IS NULL`). It asserts that the report's intent id, part and importer equal it, and that `result` and `reason` are null.
- **R55-6:** guide 12 part 5 now says the report is consistent when no run of the package is in progress. Its reads share no snapshot, so a report taken during a `running` run may mix two moments. It points to PBDIGIT-443. The earlier sentence "call it any time, inside or outside a run" is removed.
- **RED:** the strengthened tests pass on the unchanged, correct code, by design. Their proof is §C.

## C. Faults replayed (scratch copies, scratch bootstrap; no repository file edited)
The reviewer's mutant files were copied byte for byte (the hashes match the review), and R1–R5 are evidence 36's scratch copies.

| # | Change (as in the review / evidence 36) | Hash of the mutated file | Result now |
|---|---|---|---|
| M1 | outcome-unknown counted as final (:71) | `46a60a738aca2873146135c7cb8c51621660dda5e22cee61b699b6ec08896182` | killed: the counts test, the personal-data test |
| M2 | O-4 for any refused reason (:107) | `77cf19559349cc67274e5bdfcee93c006d5a17968dc47f2fa74541f47cd52285` | killed: the runs/O-4 test |
| M5 | an outcome-unknown row's `entry` = the package row's name (:70) | `f9d2d9129f5f7f6fc6dd99ae9f1d8c147fd6006b0e7ce50e33fb1a5760fd091b` | killed: the personal-data test |
| M6 | an outcome-unknown row shows the latest result and reason (:88) | `7475934f597ef0573aaf8939092a1147b4ccd43074eac48e02f1e048fab76b46` | killed: the overlap test, the F12-1 test |
| R1–R5 | evidence 36 §E | as evidence 36 §E | still killed (2, 2, 3, 1 and 1 failing tests) |

## D. Results
- **`ImportReportTest`:** `OK (15 tests, 40 assertions)`.
- **`ImportReportPostgresTest`** (isolated harness, the pinned image): `Tests: 3, Assertions: 32, Deprecations: 1`, `suite.exit` 0.
- **Organisation unit suite:** `OK (709 tests, 4270 assertions)`.
- **Not run (test-only change; no production file changed):**
  - the Architecture suite;
  - the full Organisation PostgreSQL directory. Their last results are in evidence 36 §F.
- **`bootstrap/cache/services.php`:** restored after the PostgreSQL run; not committed.

## E. Not acted on
- R55-7 and R55-8 stay on record (D-508 (4)).
- The snapshot consistency is PBDIGIT-443, not scheduled.

## F. Closing
Slice 5.5 closes after a short independent verification of this follow-up, by the Principal (D-508 (4)).
