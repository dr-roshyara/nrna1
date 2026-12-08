# 43: Step 6 close-out — the guards' wording corrected, heredoc reading pinned (D-517)

## Scope and authority
- **D-517** (the Principal, 2026-12-08): "Correct wording, then close". This is a tiny test-only follow-up to the slice 6.3 verification (`docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step6-slice6-3-verification.md`, main tree `e60d8bc94`, VERIFIED WITH OBSERVATIONS):
  - true docblocks, guide and evidence;
  - one heredoc sample (V1);
  - every remaining blind spot **disclosed, not closed**.
- Step 6 then closes on Session A's check, with no further independent review.
- **Baseline:** worktree `41ac5420c`. **No production file changed.**

## A. Files
| File | Change | sha256 |
|---|---|---|
| `tests/Architecture/OrganisationImportBoundaryTest.php` | `sqlRelations` docblock corrected (it said "UPPER-CASE" only; omitted USING); the G-SQL docblock corrected (it said "a CTE cannot shadow a table") and now lists every blind spot; the per-file test docblock corrected (it claimed it pins every token kind and the guard's walk); +2 `sqlSamples` (heredoc; interpolated string) | `8a1e09f5e176a80e132a756716dfb26b963093cbb877946385ed903f5adea17c` |
| `developer_guide/organisation/13_…md` | part 3: the CTE sentence corrected; "a text heuristic" paragraph | — |

## B. Corrections to evidence 42 (evidence 42 is not rewritten)
1. **"A CTE cannot shadow a table"** (evidence 42 §B, the test docblock, guide 13, the commit subject of `41ac5420c`) is true only for tables whose name has `_` or `.`: every `org_*` and `gov_*`. A CTE named like a table **without** `_` (`WITH users AS …`) still shadows `FROM users` in the same file (the verification's N1b).
2. **"A token kind that stopped being read fails"** (the per-file test docblock) was false for heredoc and interpolated strings (V1 survived). It is now pinned by the two new samples. The per-file test does not prove the G-SQL guard's own directory walk (V2); this is now stated.
3. **Evidence 42 §E** listed an incomplete set of limits. The full list is now in the G-SQL test docblock:
   - a CTE shadowing a table without `_`;
   - lower-case SQL on a table without `_`;
   - `TRUNCATE a, b`, and lower-case `truncate table x`;
   - a comma item after `JOIN … ON` or `LATERAL (…)`;
   - escaped quotes, an escape before a keyword, and quoted schema-qualified names;
   - run-time, concatenated or constant SQL;
   - the query builder, `COPY`, `FROM (…)`;
   - Eloquent;
   - other directories.

   **None of these forms is in the import's Infrastructure today.**

## C. Tests
- **`OrganisationImportBoundaryTest`:** `OK (49 tests, 64 assertions)`, that is 47 plus the 2 samples.
- **V1 replayed** on a scratch copy of the test file, with `} elseif ($t[0] === T_ENCAPSED_AND_WHITESPACE) {` → `} elseif (false) {` (sha256 `81285c59a26d71fa725653bcef54671a72acfdc6fbed8a206f6031be4771b5c8`), `--filter sql_relation_scanner`: `Tests: 24, Assertions: 24, Failures: 2`. **Killed** by the two new samples (data sets #22 heredoc, #23 interpolated).
- **Not run:** the full Architecture suite. Only this test file changed, and its run passes. Unit and PostgreSQL were not run either (no production or unit file changed).

## D. Step 6 closes (D-517)
- Slices 6.1 (`88fafd2ff`, evidence 40), 6.2 (`8af53d6f3`, evidence 41), 6.3 (`41ac5420c`, evidence 42) and this follow-up (evidence 43).
- R6-4 goes to slice 8.1 (D-516 (3)). R6-6 and R6-7, and the older slice 4.1 Governance regex checks' group-`use` limit (their own O1), stay on record.
