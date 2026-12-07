# PBDIGIT-433 S-5, step 5, slice 5.5: independent verification of the follow-up (D-508 (4))

- **Commissioned by:** Session A, 2026-12-07.
- **Verifier:** an independent, read-only subagent that did not write the code.
- **Object:** commit `a8046746d`; baseline `8e511e3a1`; evidence 37.
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: VERIFIED WITH OBSERVATIONS
`a8046746d` meets D-508's conditions R55-1 … R55-6 and stays inside the authorised scope. The reviewer's mutants M1, M2, M5 and M6 are all killed now. The claimed counts reproduce. The observations are minor; none is a defect.

## Scope
- **6 files changed** (+87/−10):
  - the two guide files;
  - evidence 37 and its `SHA256SUMS` line;
  - `ImportReportPostgresTest.php` (+6 lines);
  - `ImportReportTest.php`.
- **No `app/` change:** `git diff --quiet 8e511e3a1 a8046746d -- app`.
- **Every `-` line in the test diff:**
  - the counts assertion's expected values moved from `0/1/2/1` to `1/1/2/0`, because r-004 is now outcome-unknown. A modification, not a weakening.
  - the runs assertion is extended with `run-4`;
  - the personal-data `serialize` was split into an equivalent form plus one assertion.
- **Nothing was removed or weakened.**

## Each condition
- **R55-1:** met. `ImportReportTest.php:244` adds `run-4` refused `package-integrity`; `:255` asserts its note is null.
- **R55-2:** met. `:228` freezes r-004 without a result; `:232` asserts outcome-unknown `1`.
- **R55-3:** met. `:171` and `:183` assert `[result, reason] === [null, null]`.
- **R55-4:** met. `:260-269` seed all four states and assert `1/1/1/1` before serialising.
- **R55-5:** met (by reading).
  - `ImportReportPostgresTest.php:148-153` reads `org_import_row_intents … released_at IS NULL` on tenant A's connection and compares `[intent_id, resolution_ref, part_ref, importer]` with the report row; it also asserts `result` and `reason` null.
  - If no row were found, the test would error, not pass. There is no `organisation_id` predicate: it relies on the tenant connection.
  - **Not re-run by the verifier:** PostgreSQL 3/32. It is consistent: 30 + 2.
- **R55-6:** met, and accurate.
  - Guide 12 line 349 states the limit and the example from R55-6; "call it any time, inside or outside a run" is removed.
  - **Nit:** strictly, "no run in progress for the whole duration of the report". Not misleading.
  - PBDIGIT-443 exists, OPEN (`e455c7e62`).
- **Evidence 37:**
  - its `SHA256SUMS` line verifies;
  - the §A hashes match (`a2138b4e…`, `d53db195…`, `8b608acf…`).

## Mutation results (scratch copies, hashes identical to the review)
| Mutant | SHA-256 | Result |
|---|---|---|
| M1 | `46a60a738aca2873146135c7cb8c51621660dda5e22cee61b699b6ec08896182` | KILLED (`:232`, `:269`) |
| M2 | `77cf19559349cc67274e5bdfcee93c006d5a17968dc47f2fa74541f47cd52285` | KILLED (`:255`) |
| M5 | `f9d2d9129f5f7f6fc6dd99ae9f1d8c147fd6006b0e7ce50e33fb1a5760fd091b` | KILLED (`:273`, "Cy Example" leaked) |
| M6 | `7475934f597ef0573aaf8939092a1147b4ccd43074eac48e02f1e048fab76b46` | KILLED (`:171`, `:183`) |
| M7 (the verifier's own: not-yet-attempted counted as waiting, `:71`) | `41bb4afa43c58a537f04f4234fd562232eba5fb7b6b66e3d0794bebfd077081a` | KILLED (`:269` only) |
| R1 / R2 / R4 (evidence 36's hashes) | `d029ddf6…` / `453125f2…` / `a5b7afba…` | KILLED |

R3 and R5: not replayed by the verifier.

## Test counts (the verifier's runs)
- `ImportReportTest` `OK (15 tests, 40 assertions)`;
- `tests/Unit/Contexts/Organisation` `OK (709 tests, 4270 assertions)`;
- PostgreSQL: not run;
- `bootstrap/cache/services.php`: unchanged; the worktree is clean.

## Overclaims
None of substance. Wording points:
- §A says "assertions added to 5 tests", but one existing assertion's expected values were changed.
- §B R55-5 omits `resolution_ref`, which the assertion also covers (an understatement).
- §C says "R1–R5 still killed"; the verifier confirmed R1, R2 and R4 only.
- §D's PostgreSQL 3/32 was not re-run by the verifier.

## Matters for the Principal
1. **Not-yet-attempted counting is now caught by one test only** (the personal-data precondition, `:269`), because R55-2 turned the counts test's r-004 into outcome-unknown. M7 is still killed. An observation, not a condition breach.
2. The R55-5 query relies on the tenant connection for scoping. Acceptable for a test.
3. The PostgreSQL result rests on the implementer's run alone.
4. **No scope violation:** R55-7 and R55-8 were not acted on, there is no production change, and slice 5.6, merge and push were not touched.
