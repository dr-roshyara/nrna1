# PBDIGIT-433 S-5 Step 6 (slices 6.1 and 6.2): independent review

- **Commissioned by:** Session A, under plan Rev 2.1 J-6 (D-513), 2026-12-08.
- **Reviewer:** an independent, read-only subagent that did not write the slices.
- **Object:** worktree `b9fe033bf..8af53d6f3`; slice 6.1 `88fafd2ff` (evidence 40); slice 6.2 `8af53d6f3` (evidence 41).
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: ACCEPT WITH CONDITIONS
- **Scope:** both slices stay within plan §D, D-514 and D-515. Every re-run count and every hash checked matches.
- **The 6.2 fix:** correct and minimal; its RED test kills the reverted fix.
- **The conditions concern the guards:** they are weaker than "group `use` is detected" and "no SQL on other contexts' tables" suggest. Three shapes of foreign reference pass G-CTX or G-SQL unseen.
- **None is in the code today.**

## Facts checked
- **Scope:**
  - 9 files: the 2 Architecture tests, `ImportRowExecutor.php` (+2/−1, one hunk: `execute()`'s generic catch, lines 203–206), `ImportRowExecutorTest.php` (+20), guide 13 and the index, evidence 40 and 41, `SHA256SUMS`;
  - slice 6.1 changes no production file;
  - no Membership, Governance or Identity file; no path outside §D.
- **Hashes:** the hashes in evidence 40 and 41 match; `sha256sum -c SHA256SUMS` passes on every line.
- **The 6.2 fix:**
  - `SqlStateFailureClassifier::classify` (:26-30) returns `LockLost` only for an `ImportLockLost` in the chain, so only those now propagate without an `end`. This matches `own()`, `external()` and `finish()`.
  - `$handled` still works (X3, which drops it, is killed by 25 tests).
  - The RED test proves the same instance and no `end`, with the real classifier.

## Findings
| Id | Severity | Finding | Proposed condition |
|---|---|---|---|
| R6-1 | MINOR | **G-CTX misses two forms** (`OrganisationImportBoundaryTest.php:132-141`):<br>• **`use App\{Contexts\Membership\…\MemberId};`:** the prefix `App` is a `T_STRING`, not a qualified name, so the inner name is read as `Contexts\Membership\…` and dropped (mutant M3 survived, `OK (29, 40)`);<br>• **`use app\Contexts\Membership\…;`:** lower-case `app` (M4 survived); PHP class names are case-insensitive.<br>`use \App\{…}` is caught. | Treat a `T_STRING` prefix as a group prefix; compare names case-insensitively; add both samples. Until then, "group `use` resolved" (evidence 40 §B, guide 13) overclaims. |
| R6-2 | MINOR | **G-SQL takes exactly one bare identifier after an upper-case keyword** (:234-243). It misses:<br>• comma joins (`FROM a r, org_memberships m`, M8 survived);<br>• `USING` (`DELETE … USING`, M9 survived);<br>• lower-case SQL (M6 survived);<br>• quoted identifiers;<br>• `FROM (`;<br>• `COPY`;<br>• concatenation and constants;<br>• `->from()` and `->join()`.<br>Today's `Infrastructure/Import` has none of these; the scanner finds relations matching every SQL call site. Heredoc, nowdoc and interpolation are handled (M5 killed). The stop-words cannot hide a real table. | Add `USING`; capture comma-separated `FROM` lists; match keywords case-insensitively (excluding prose, e.g. by requiring an identifier with `_`); add self-test samples; disclose the remaining limits (concatenation, constants, query-builder `from`/`join`) in the docblock. |
| R6-3 | MINOR | **A CTE named like a foreign table hides it** (:241-252): a CTE `org_memberships` declared in any literal of the file hides a real `FROM org_memberships` (M7 survived). The `, x AS (` rule also registers any such phrase as a CTE. Per-file union is the approved design (C678-5), so this is a known trade-off. | Reject a CTE name with a table prefix (`org_`, `gov_`, `mem_`, …); add a sample. |
| R6-4 | MINOR | **Two mutants of the outer catch survive the 70 tests:**<br>• X2: `LockLost \|\| Transient` → no `end`;<br>• X4: `!== Fatal`.<br>No test sends an unhandled transient exception to the outer catch. Only `recorder->fingerprintOf(...)` (~:316, ~:353) can reach it unwrapped. | Slice 8.1: pin "a transient exception reaching the outer catch fails the run `unexpected-exception`" (e.g. `fingerprintOf` throwing a 40001 `QueryException`). |
| R6-5 | OBSERVATION | G-SQL's non-vacuity test asserts only three `org_import_*` names anywhere. It would pass if `T_ENCAPSED_AND_WHITESPACE` were no longer read, or one file not scanned. | Assert per file, including `org_import_packages`, `org_import_package_rows`, and the `pg_locks`/`k` path. |
| R6-6 | OBSERVATION | G-SQL covers literal SQL in `Infrastructure/Import` only. An Eloquent model of another context there would not be seen (G-CTX covers only Domain and Application). | For Steps 8 and 9. |
| R6-7 | OBSERVATION | G-INT's 7 names match §C.1 item 1; there is no exemption; `\b` handles look-alikes correctly. G-PR is adequate. | — |

## Mutation table
**The guards** (a temporary worktree at `8af53d6f3`; each file restored, the after-hash equal to the before-hash; the worktree removed):

| Id | Change (inserted) | File | before / mutated | Result |
|---|---|---|---|---|
| R-FSQL (replay) | `private const LEAK = 'SELECT count(*) FROM org_memberships';` | `PostgresImportRowStore.php` | `385cf063…` / `bbd6e0823f0f5973e1d732dd191fbc8082e68ab5f085cc15c57b6943b6baa53d` | KILLED |
| R-FCTX2 (replay) | `use App\Contexts\{Identity\Application\IssueReference};` | `ImportReport.php` | `a2138b4e…` / `9b134ac66b864d97e522ca6a15c32c20fe0b8ba7df14acc6ea2780aa95d85883` | KILLED |
| R-FINT (replay) | `use …\Application\Import\ExecuteAttestedImportHandler;` | `OrganisationServiceProvider.php` | `5a06f935…` / `8b97330bb386b53e406e9cde2afe52a1db3a0b732564317c41b74ca85eec0e0b` | KILLED |
| M1 | `use App\Contexts\{Membership\Domain\Organisational\MemberId as Mid};` | `RowIntent.php` | `16f9c05a…` / `fee3072d6752ca2446d3102cabd84ea730f2ae5af13694475c5a137f972e1271` | KILLED |
| M2 | `use function App\Contexts\Membership\Domain\helper;` | `RowIntent.php` | / `d5a75d1128670fa6df87eaf47fac96fbe4487ed93549b5869c9c7458e45c4e17` | KILLED |
| M3 | `use App\{Contexts\Membership\Domain\Organisational\MemberId};` | `RowIntent.php` | / `482918b0fea20108a15ee03ab33a604a09de1cd22f810a5d637f270b2140720b` | **SURVIVED** (R6-1) |
| M4 | `use app\Contexts\Membership\Domain\Organisational\MemberId;` | `RowIntent.php` | / `dcc6a3b0051a8d605f10b76a3a2f06ee14ad90b029d3f8da6fb61b20bc590699` | **SURVIVED** (R6-1) |
| M5 | a heredoc `SELECT count(*) FROM org_memberships` | `PostgresImportRowStore.php` | / `bad2205729fca8a78c22109a83a2982080a83e10fdd291bd0389ae478bc73756` | KILLED |
| M6 | `'select count(*) from org_memberships'` | `PostgresImportRowStore.php` | / `1a4d832537f0ae64ce3a04b285c1b41fecc4baf2258eab4edb746d31ea1df04f` | **SURVIVED** (R6-2) |
| M7 | a CTE `org_memberships`, plus `FROM org_memberships` | `PostgresImportRowStore.php` | / `97210ae7f3de2dbbb0482f269e713ecc500ee262906ba9f9248cad9d66b825eb` | **SURVIVED** (R6-3) |
| M8 | `'SELECT 1 FROM org_import_runs r, org_memberships m'` | `PostgresImportRowStore.php` | / `e082b2c2ec5fcfb20a25d8718bd3e66b38c72dc93bcc9ace38bbb0d5a53c351d` | **SURVIVED** (R6-2) |
| M9 | `'DELETE FROM org_import_runs r USING org_memberships m WHERE true'` | `PostgresImportRowStore.php` | / `8253fcd946d63fe38e98a957978abf8fcdc3c679b6ede977283a9d5d87ed5658` | **SURVIVED** (R6-2) |

**The 6.2 fix** (scratch copies of the executor, a scratch bootstrap, `ImportRowExecutorTest`):

| Id | Change at line 205 | sha256 | Result |
|---|---|---|---|
| X0 (control) | none | `015fc340e5b14e080dc04805b649af0fbdfdfed91c5c93319a4efaedb3f21261` | OK 70/2750 |
| X1 (fix reverted) | `if ($e === $handled) {` | `4c48c22522d8e8f3929d777a37d6626eb2debc3e160f62e59b429cc431fdc4d6` | KILLED (the R53-7 test) |
| X2 | `… \|\| in_array(classify($e), [LockLost, Transient], true)` | `e874ff2f231dbd4ec4abb49caf1a7c94ca36e8db2cb6f9e7f710d637f1ddf831` | **SURVIVED** (R6-4) |
| X3 | `$e === $handled` removed | `2aa4b2adb7f31950c7d3e0411dd9631ca620ace3f4b13eda40025da0459c481e` | KILLED (25) |
| X4 | `… \|\| classify($e) !== FailureClass::Fatal` | `2cdd40926c8986d3b7d4c041098e34c72c7d137813659d01ea249dbbcd206baa` | **SURVIVED** (R6-4) |

**Probes** (the private scanners called through reflection):
- **G-CTX** flags `use function`, `use const`, a group with `as`, an attribute, `instanceof`, `::class` and a foreign namespace declaration. It ignores `namespace\X`, correctly.
- **G-SQL** flags heredoc, nowdoc, interpolation, schema-qualified names and `UPDATE ONLY`. It misses the forms listed in R6-2 and R6-3.

## Test counts (the reviewer's runs)
- `OrganisationImportCallerTest` OK (23, 23);
- `OrganisationImportBoundaryTest` OK (29, 40);
- `ImportRowExecutorTest` OK (70, 2750);
- `tests/Unit/Contexts/Organisation` OK (710, 4272);
- **full Architecture:** Tests 521, Assertions 2940, Errors 72 (all 08006, not run), Deprecations 4, PHPUnit Deprecations 5, Skipped 1, 0 failures. The evidence omits the deprecation counts.
- **PostgreSQL:** not re-run.

## Overclaims
1. "Group `use` resolved / detected" holds only for a prefix of two or more segments, or with a leading `\` (R6-1).
2. G-SQL's "the import touches only its own tables" is stronger than the scanner (R6-2, R6-3).
3. Evidence 41's fault proof is the only fault; X2 and X4 survive (R6-4).
4. No count overclaim was found.

## Matters for the Principal
- **`bootstrap/cache/services.php`:** the reviewer's Architecture run modified it in the worktree; it was not restored by the reviewer. (Session A restored it afterwards with `git checkout`.)
- **Proposed conditions:**
  - R6-1, R6-2 and R6-3: test-only, in the two Architecture files §D already lists; a small follow-up slice, or slice 8.3;
  - R6-4: one unit test, which fits slice 8.1.
- **No finding shows a current violation;** the 6.2 production change is sound as approved.
