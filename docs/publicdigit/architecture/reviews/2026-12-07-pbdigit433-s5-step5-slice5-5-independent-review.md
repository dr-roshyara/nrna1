# PBDIGIT-433 S-5, step 5, slice 5.5 (the cumulative report): independent review

- **Commissioned by:** Session A, after the Principal's GO (D-507), 2026-12-07.
- **Reviewer:** an independent, read-only subagent that did not write the code.
- **Object:** commit `8e511e3a1` on `organisation/s5-thin-import-coordinator`; baseline `281967018`; evidence 36.
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: ACCEPT WITH CONDITIONS
The production code is correct against §C.6 on every point checked, and the scope is clean. The conditions are test-only plus one guide sentence. Three of the reviewer's mutants survive the unit suite, and a fourth (M1) survives it and is killed only by a PostgreSQL assertion the reviewer did not run. They show gaps in the tests, not defects in the code.

## Facts checked
**1. Scope.** `git diff --stat 281967018 8e511e3a1`: 11 files.
- 5 new production files in `Application/Import/`:
  - `ImportReport`;
  - `ImportReportRow`;
  - `ImportReportRun`;
  - `PackageImportReport`;
  - `ReportRowState`.
- 2 new test files.
- Evidence 36 and its `SHA256SUMS` line.
- 2 guide files (documentation).
- **Not touched:** no existing production or test file, no binding, and no Membership, Governance or Identity file.
- The four types are only the query's return values: they fall under §H 5.5 "its answer types".

**2. Correctness against §C.6** (`ImportReport.php`):
- **Precedence (:87):**
  - `$kept !== null && $latest?->intent?->intentId !== $kept->intentId` is exactly "a kept intent the latest result does not reference": no result, a result with no intent, or a released I1 ≠ kept I2.
  - Then: no result → not-yet-attempted (:90), reached only without a kept intent; `RowResult` → final, otherwise waiting (:93).
- **Two intents:** one released plus one kept is handled by comparing ids. Two kept intents are impossible on PostgreSQL (`ON CONFLICT … WHERE released_at IS NULL`, `PostgresImportRowStore.php:62`). A store returning two would be silently overwritten (R55-7).
- **Citation:**
  - final and waiting: from `$latest->intent` (:95); `latestResults` loads intents by id, released ones included (`PostgresImportRowStore.php:118-124`);
  - outcome-unknown: from `$kept` (:88);
  - no intent: null.
- **Counts:**
  - `stateCounts` is built from `ReportRowState::cases()`: exhaustive, 0 included;
  - a waiting row never reaches `finalCounts`;
  - runs are mapped one-to-one from storage.
- **O-4 (:107):** only for `Refused` plus `conflicting-attestations`; the wording matches §C.6 byte for byte. `Refused` is opened only by the pre-check, so R-1 holds.
- **R-2:** null (:48-50).
- **Personal data:** there is no name or contact field. The validation reason is a fixed literal code. The package is never copied into the report.
- **No lock, no write:** the constructor takes only the three stores, and only reads are called.
- **Failures:** no try/catch, so read failures propagate.

**3. Tests against §G "Report":**
- Each item has a test:
  - the four states (:124, :129, :140, :150);
  - the overlap case (:161) and the F12-1 case (:174);
  - the citation, including a released intent (:185, :197);
  - counts and truthfulness (:220);
  - O-4 (:234);
  - no name or e-mail (:253);
  - no lock (:265).
- **Weak points:** counts for outcome-unknown (M1), O-4 on the reason axis (M2), personal data for outcome-unknown (M5).
- **PostgreSQL test (read only, not run):**
  - the end-to-end report is compared with SQL for the three final rows;
  - not-yet-attempted is shown only through counts before a run;
  - outcome-unknown is shown in a separate scenario, compared with `freeze()`'s return value, not with SQL (R55-5).
  - The PostgreSQL RED limit is disclosed honestly.

**4. Mutation** (scratch copy of `ImportReport.php`, unmodified `a2138b4e…` = `OK (15, 36)`):

| # | Exact change | SHA-256 of the mutant | Result |
|---|---|---|---|
| R1 (replay) | :95 `$latest, $latest->intent);` → `$latest, $kept);` | `d029ddf6b452e7066c0b4d9d64ea1f7184a5510035a5e01dc39f978d4cd79719` | KILLED |
| R2 (replay) | :87 → `if ($kept !== null && $latest === null) {` | `453125f2ef50abad4f4d5aaa4452cb5f2f5eaaf46f4eaa634cbf0c86dc1ae4ba` | KILLED |
| R4 (replay) | :107 `$o4 = $r->state === RunState::Refused && $r->reason` → `$o4 = $r->reason` | `a5b7afba17aa0a349bbb317c23ec045d01cc6d5319b55f926ec6fb6813f21caf` | KILLED |
| M1 | :71 outcome-unknown counted as final | `46a60a738aca2873146135c7cb8c51621660dda5e22cee61b699b6ec08896182` | **SURVIVED** (unit); by inspection `ImportReportPostgresTest.php:148` would kill it (not run) |
| M2 | :107 → `$o4 = $r->state === RunState::Refused;` (O-4 for any refused reason) | `77cf19559349cc67274e5bdfcee93c006d5a17968dc47f2fa74541f47cd52285` | **SURVIVED** |
| M3 | :95 drop released intents from the citation | `bc3a4313ff5e8530caea85ef77ac6d8e74a37e0c5b574cc29a0fcfd2a5bec27c` | KILLED |
| M4 | :93 final and waiting swapped | `34c784207668379ca011f2307f7212c8db4608674c42a89a0bd71649d055fc52` | KILLED (5 tests) |
| M5 | :70 an outcome-unknown row's `entry` = the package row's name (a leak) | `f9d2d9129f5f7f6fc6dd99ae9f1d8c147fd6006b0e7ce50e33fb1a5760fd091b` | **SURVIVED** |
| M6 | :88 an outcome-unknown row shows the latest result and reason instead of null | `7475934f597ef0573aaf8939092a1147b4ccd43074eac48e02f1e048fab76b46` | **SURVIVED** |

The production file was `a2138b4e…` before and after every run.

**5. The reviewer's runs:**
- `ImportReportTest` `OK (15, 36)`;
- `tests/Unit/Contexts/Organisation` `OK (709, 4266)`;
- all seven §A hashes match;
- the `36-` line of `SHA256SUMS` verifies;
- `bootstrap/cache/services.php` was unchanged, and the worktree is clean.

## Findings
| Id | Severity | Finding | Proposed condition |
|---|---|---|---|
| R55-1 | MINOR | The O-4 test checks only the state, not the reason (`ImportReportTest.php:234-249`). M2 survives. | Add a run refused with another reason (e.g. `package-integrity`); assert `note` is null. |
| R55-2 | MINOR | There is no outcome-unknown row in the unit counts test (:220-232). M1 survives the unit suite. | Add an outcome-unknown row to the counts test. |
| R55-3 | MINOR | The result and reason of an outcome-unknown row are not asserted null (:161-182). M6 survives. | Assert `result` and `reason` are null in the overlap and F12-1 tests. |
| R55-4 | MINOR | The personal-data test does not include an outcome-unknown row (:253-263). M5 survives. | Serialise a report with all four states. |
| R55-5 | OBSERVATION | The §G PostgreSQL item is met by two tests; the outcome-unknown citation is compared with `freeze()`'s return value, not SQL. | Principal's judgement; if not met, one assertion against `org_import_row_intents`. |
| R55-6 | MINOR | The report's reads share no snapshot (separate autocommit reads, `ImportReport.php:47-80`). During a concurrent run a row can show a state it never had (e.g. not-yet-attempted when it was outcome-unknown, then final). Guide 12 part 5's "call it any time, inside or outside a run" is too strong. | Correct the guide sentence; a snapshot fix belongs in a backlog item (a port change, outside §H 5.5). |
| R55-7 | OBSERVATION | Records for non-Importable or unknown rows, or a second kept intent, would be silently ignored rather than failing closed. Not reachable as far as checked. | — |
| R55-8 | OBSERVATION | For outcome-unknown, `run` and `entry` come from the latest result while the citation comes from the kept intent, which may come from another run. Consistent with §C.6's wording. | — |

## Overclaims in evidence 36
- **No false claim found** among those checked.
- **Not re-run by the reviewer:**
  - PostgreSQL 3/30 and 234/979;
  - Architecture;
  - the risk tier;
  - the EKS briefing;
  - the unit RED;
  - R3 and R5.
- **Not checked:** the PostgreSQL count of 30 assertions. The test bodies hold 21; the rest presumably come from the base setUp.
- **Under-statement:** §E does not say that M1, M2, M5 and M6 go untested.
- **Guide:** "call it any time, inside or outside a run" is stronger than the code supports (R55-6).

## Matters for the Principal
1. Whether R55-1 … R55-4 (test-only) and the R55-6 guide correction are conditions, or carry-overs to 5.6.
2. Whether R55-5 meets §G "The report (5.5)".
3. Whether R55-6's snapshot consistency warrants a backlog item.
4. M1 is killed only by a PostgreSQL assertion the reviewer did not run.
