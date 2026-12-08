# PBDIGIT-433 S-5 slice 6.3 (guard hardening): short independent verification (D-516 (4))

- **Commissioned by:** Session A, 2026-12-08.
- **Verifier:** an independent, read-only subagent that did not write the slice.
- **Object:** commit `41ac5420c`; baseline `8af53d6f3`; evidence 42.
- **Report:** saved below in substance. Session A added only this header.
- **The Principal decides.**

## Verdict: VERIFIED WITH OBSERVATIONS
Slice 6.3 is test-only. It kills all six review survivors (M3, M4, M6, M7, M8, M9), and the claimed counts reproduce. However:
- **two written claims are false as worded:** R6-3 is only partly met, and R6-5's stated reason is not met;
- **several blind spots are neither closed nor disclosed.**

None is present in today's code.

## Scope
- **5 files:** the boundary test (+99/−15, hash `1733d7e4…` = evidence 42 §A), guide 13 and the index, evidence 42, `SHA256SUMS`.
- **No `app/` change;** the caller test is unchanged.
- **No assertion was removed or weakened;** all earlier samples are present.

## Per condition
- **R6-1 (G-CTX): MET.**
  - A `T_STRING` + `\` + `{` is treated as a group prefix, and the comparisons are lower-cased.
  - Probes caught `use function App\{…}`, `App\{X as Y}`, multi-line groups, `new \app\…\Z()`, a lower-case non-allowed Shared id, and `App\Contexts\{…}`.
  - Names in strings and `namespace\X` are not seen; both are disclosed.
- **R6-2 (G-SQL): MET for the forms the review named.**
  - `USING`, comma lists after FROM/USING, any-case keywords (a non-upper keyword needs `_` or `.`), quoted names, and the keyword-free alias all work. Lower-case `join`, `cross join`, `from only`, `UPDATE … FROM`, `MERGE … USING` and `INTO … SELECT … FROM` are caught.
  - **No prose false positive** in the real files.
  - **Undisclosed residual false negatives** (none in today's code; none a regression from the baseline):
    - **(a)** lower-case SQL on a table **without** `_` (`select * from users`; the project has `users`, `votes`, `members`, `elections`, `organisations`…);
    - **(b)** `TRUNCATE a, b` lists; lower-case `truncate table x` (`table` is read as the relation);
    - **(c)** a comma item after `JOIN … ON …`;
    - **(d)** a comma item after `LATERAL (…)`;
    - **(e)** escaped quotes in a double-quoted PHP string (`\"org_memberships\"`);
    - **(f)** lower-case quoted schema-qualified names (`"public"."org_memberships"`);
    - **(g)** a schema named `org_import_…` (contrived);
    - **(h)** an escape just before a keyword in a double-quoted string (`"…\nFROM …"`).
- **R6-3 (CTE): PARTLY MET.**
  - A name with `_` is never a CTE, so `org_*` and `gov_*` cannot be shadowed (M7 killed).
  - A CTE named like a table **without `_`** still shadows it file-wide (N1b survived: `WITH users AS …` + `FROM users`).
  - The test docblock and guide 13's "a CTE cannot shadow a table" are false as written.
- **R6-5 (per-file non-vacuity): MET in form, not in its stated purpose.**
  - **V1:** stop reading `T_ENCAPSED_AND_WHITESPACE` → `OK (47, 62)`, **survived**. No real file and no sample has heredoc or interpolated SQL.
  - **V2:** the G-SQL guard's own walk skips `PostgresImportRowStore.php` → **survived** (the per-file test reads files itself).
  - Removing the `T_CONSTANT_ENCAPSED_STRING` branch is killed (15 failures).
- **Disclosures:**
  - All the items D-516 required are listed, plus Eloquent and other directories.
  - Residuals (a)–(h) and the CTE shadowing of tables without `_` are **not** listed.
  - The `sqlRelations` docblock is stale: it still says "UPPER-CASE" and omits USING.

## Mutation table (a temporary worktree at `41ac5420c`; each fault after the `namespace` line; files restored and checked; the worktree removed)
| # | Fault | File | Mutated sha256 | Hardened | Baseline |
|---|---|---|---|---|---|
| M3 | `use App\{Contexts\Membership\…\MemberId};` | RowIntent.php | `513fc651edd97a2c2e513ce8dc8da9172831077cf5dd935be54c307444047130` | KILLED | survived |
| M4 | `use app\Contexts\Membership\…\MemberId;` | RowIntent.php | `ecfd962c3db5c2c8abea5b9dee9866e94ae04e4b1f9e4f18cc8ae6789763b6a9` | KILLED | survived |
| M6 | `'select count(*) from org_memberships'` | PostgresImportRowStore.php | `8fa278b9e07936de7cb66364ff7aeb697c012ada6d7cab60a6555504923dce35` | KILLED | survived |
| M7 | `'WITH org_memberships AS (SELECT 1) SELECT count(*) FROM org_memberships'` | RowStore | `134ab06ab7abcbd0fe09e5476871ded6135812691f8e2c75a9bf63cd9cec73e0` | KILLED | survived |
| M8 | comma join `org_memberships` | RowStore | `5f4bbb0640b149f899b6be7ee4e7351091649f2e74010bd6af2aedc88e634f62` | KILLED | survived |
| M9 | `DELETE … USING org_memberships` | RowStore | `d87cb9f0b63420edc4c93c1c87cad4b5583f5d930da6f4ddb324eb9af74a5635` | KILLED | survived |
| N1b | `'WITH users AS (SELECT 1) SELECT 1'` + `'SELECT * FROM users'` | RoutedImportRowStore.php | `8e18177ac067d0cdcc16a118b0b7e197fa356be05de43e7dc2d3b53ebd41b92f` | **SURVIVED** | survived |
| N1c | the M7 text in a scanned file outside the per-file list | RoutedImportRowStore.php | `f2036f0d18b37d6593f95f9426bd2575a5657084c0fed3f28131e1ca2cadb44f` | KILLED | survived |
| N2b | `… JOIN org_import_runs s ON true, org_memberships m` | PostgresImportRunStore.php | `749632dc27e640614ee67c020f900d5608dc375b11f63ea7b5b146e18c1958c0` | **SURVIVED** | survived |
| N3 | `'select * from users'` | RowStore | `d1b2856070595417540cddc2ff0a5ddc1fa726428c5f9cc7beca031c5cf1ec61` | **SURVIVED** | survived |
| N4b | `'TRUNCATE org_import_runs, org_memberships'` | RunStore | `331dd688b9056fbbd5fe92da319a0d0ffb6c702dfe1a47a103c392cc49f38de1` | **SURVIVED** | survived |
| N5 | `"SELECT * FROM \"org_memberships\""` | RowStore | `4bfc00e09bbcbedf86071904e5568481a8eb9ee007c9ac215cf16c79773ae959` | **SURVIVED** | survived |
| N6 | `'select * from "public"."org_memberships"'` | RowStore | `cbbc9875ddaa8f425018fedb585d813614317d5054974cf29efbba163e428192` | **SURVIVED** | survived |
| N7b | `… r, LATERAL (SELECT 1) x, org_memberships m` | RunStore | `e9ff08e7d7dab9afd3a3eab71f02100629dbaaf15e12a9f5c13c6272737793ed` | **SURVIVED** | survived |
| N8 | a heredoc `SELECT count(*) FROM org_memberships` | RowStore | `1f847fefdcd175dfd4eb81c26162737dce30cd5f1840a601001908df193a7230` | KILLED | killed |
| V1 | test: stop reading `T_ENCAPSED_AND_WHITESPACE` | the test file | `4d5109c2…aa28` | **SURVIVED** | n/a |
| V2 | test: the G-SQL walk skips RowStore | the test file | `9851a21d…a610` | **SURVIVED** | n/a |

**Placement note:** N1, N2, N4 and N7 placed in `PostgresImportRowStore` were killed only by accident, because the per-file snapshot saw an unexpected relation.

## Counts (the verifier's runs)
- the boundary test OK (47, 62); the caller test OK (23, 23);
- the full Architecture suite 539 / 2962 / 72 errors (all 08006, not run) / 0 failures;
- `SHA256SUMS`: 42 entries OK;
- `bootstrap/cache/services.php` in `nrna1-s5`: unmodified; the worktree is clean.

## Overclaims
1. **Test docblock and guide 13:** "a CTE cannot shadow a table" is false for tables without `_` (N1b).
2. **The per-file test docblock:** "a token kind that stopped being read, fails" is false for `T_ENCAPSED_AND_WHITESPACE` (V1). "A file that stopped being scanned fails" holds only for the test's own reading (V2).
3. **Evidence 42 §E** presents an incomplete list as "the remaining limits". The commit subject's "CTEs that cannot shadow tables" overclaims the same way.
4. **The stale `sqlRelations` docblock** (wording).

Everything else in evidence 42 reproduced exactly.

## Matters for the Principal
- **R6-3:** closed for tables with `_` (all `org_*`, `gov_*`), open for tables without (`users`, `votes`, `members`…). Accept it with corrected wording, or require a known-table list check.
- **R6-5:** a single heredoc sample would pin V1.
- **Residuals (a)–(h):** disclose them, or close the cheap ones (TRUNCATE lists, items after `JOIN … ON`). None is in today's code.
- **Out of scope:** the older slice 4.1 Governance regex checks still do not resolve `use App\{…}` (their own O1 disclosure); G-CTX covers Domain and Application only.
