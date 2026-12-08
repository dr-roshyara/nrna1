# 42: Step 6, slice 6.3 — the guard hardening (D-516)

## Scope and authority
- **D-516** (the Principal, 2026-12-08): Step 6 is accepted with conditions. Slice 6.3 is authorised, test-first and test-only, in the Architecture files of plan §D, to address R6-1, R6-2, R6-3 and R6-5.
- R6-4 goes to slice 8.1.
- **Review:** `docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-step6-independent-review.md` (main tree, `2eddc6049`).
- **Baseline:** worktree `8af53d6f3`.
- **No production file changed.** Only `tests/Architecture/OrganisationImportBoundaryTest.php` changed; `OrganisationImportCallerTest.php` did not need a change.

## A. Files
| File | Change | sha256 |
|---|---|---|
| `tests/Architecture/OrganisationImportBoundaryTest.php` | the scanners hardened; +5 G-CTX samples; +12 G-SQL samples; + the per-file non-vacuity test; the docblocks disclose the remaining limits | `1733d7e4635143fb41833f7355dd970d788386fc7c60ced125d4c41bffb456c7` |
| `developer_guide/organisation/13_…md` (part 3), `00_index.md` | guide | — |

## B. RED, then GREEN
**RED:** the new samples and the per-file test, with the scanners unchanged: `Tests: 45, Assertions: 60, Failures: 10`. Each failure is a blind spot the review named:
- **G-CTX:** `use App\{Contexts\Membership\…}` (single-segment group prefix); `use app\Contexts\Membership\…` (lower case);
- **G-SQL:**
  - a comma join;
  - a three-item `FROM` list;
  - `DELETE … USING`;
  - lower-case `select … from`;
  - mixed-case `Select … From … Join`;
  - a quoted `"org_memberships"`;
  - a CTE named `org_memberships`;
  - a `, org_memberships AS (` phrase.

The per-file non-vacuity test passed at RED (it pins today's relations); the prose and `IN (?, ?)` samples passed too, which is what they must keep doing.

**The scanner changes:**
- **G-CTX (R6-1):**
  - a `T_STRING` followed by `\{` is a group prefix (`use App\{…}`);
  - every comparison is case-insensitive (`app\…`, `APP\CONTEXTS\ORGANISATION\…` and `…\TENANTID` are resolved like their canonical spelling).
- **G-SQL (R6-2, R6-3):**
  - **keywords:** `USING` is added, and keywords are matched in any case. An upper-case keyword takes any name, while a lower- or mixed-case keyword takes only a name containing `_` or `.`, so prose like "moved from running into failed" is not SQL;
  - **lists:** after `FROM` and `USING`, a comma-separated list is read;
  - **names:** quoted names are read;
  - **aliases:** an alias is never an SQL keyword;
  - **CTEs:** a CTE name never contains `_` or `.`, so `WITH org_memberships AS` cannot shadow the table, and `, org_memberships AS (` is not a CTE.

**A defect I introduced, found by my own sample, and fixed before GREEN:** the first alias pattern let `JOIN` be read as the alias of the preceding table, which hid the joined table (`Select 1 From org_import_runs Join org_person_records`). The alias now excludes SQL keywords. Two upper-case samples (`FROM t JOIN x`, `FROM t, x`) pin it.

**GREEN:**
- `OrganisationImportBoundaryTest` `OK (47 tests, 62 assertions)`;
- `OrganisationImportCallerTest` `OK (23 tests, 23 assertions)`, unchanged.

**The real files still pass:** G-SQL finds no foreign relation. The per-file test confirms:
- `PostgresImportStore` → `org_import_package_rows`, `org_import_packages`;
- `PostgresImportRowStore` → `org_import_row_intents`, `org_import_row_results`;
- `PostgresImportRunStore` → `org_import_runs`;
- `PostgresSessionImportLock` → `k`, `pg_database`, `pg_locks`, with CTE `k`.

## C. Faults replayed (a temporary worktree at `8af53d6f3` plus the hardened test file; each file restored and its hash checked; the worktree removed; no repository file edited)
| # | Fault | File (before hash) | Mutated hash | Result |
|---|---|---|---|---|
| M3 (the review's survivor) | `use App\{Contexts\Membership\Domain\Organisational\MemberId};` | `RowIntent.php` (`16f9c05a…`) | `b3b36983c9d7786ea66d9b69a709db32014e046e4ce48201bc97147b9a2b93bd` | **killed** (G-CTX) |
| M4 (survivor) | `use app\Contexts\Membership\Domain\Organisational\MemberId;` | `RowIntent.php` | `2a2e873738c966091b416f0cb4e22169a2e38966a9a991c13d7f083d6e770495` | **killed** (G-CTX) |
| M6 (survivor) | `'select count(*) from org_memberships'` | `PostgresImportRowStore.php` (`385cf063…`) | `ea397b7797c6c8713af13b71207a39bca8dab190b4a8df61fe9500a37428639f` | **killed** (G-SQL; per-file) |
| M7 (survivor) | CTE `org_memberships`, plus `FROM org_memberships` | `PostgresImportRowStore.php` | `4d90d659eda37eaf1247f5e2cd301cee585dca28aab27a978f1330eb12fe4a7d` | **killed** (G-SQL; per-file) |
| M8 (survivor) | `'SELECT 1 FROM org_import_runs r, org_memberships m'` | `PostgresImportRowStore.php` | `682e26f0f33e0f35c33393bfd2859b9f6e2726a3fbf799903dfe303b0d750f0d` | **killed** (G-SQL; per-file) |
| M9 (survivor) | `'DELETE FROM org_import_runs r USING org_memberships m WHERE true'` | `PostgresImportRowStore.php` | `6b6b39794c18b2b60e2b2fdec3264555b4ea92af107fc3275da95c07ad71f361` | **killed** (G-SQL; per-file) |
| F-CTX1, F-CTX2, F-SQL (slice 6.1) | as evidence 40 §D | as evidence 40 | `03d223e3…`, `d6732776…`, `84dd6381…` (as evidence 40) | still killed |
| F-PR, F-ID (slice 6.1, on the 6.2 executor `015fc340…`) | as evidence 40 §D | `ImportRowExecutor.php` (`015fc340…`) | `073fd793492f54cfd4b4a53ce4ce0ed766d13e5d9ddb81c1d388630578f0c818`, `c87a6a528d2511ece1bab5361c9f3facfd8fccf39b685ce38a2649a1f268550a` | still killed |

The mutated hashes of M3–M9 differ from the review's, because the insertion line differs. The faults are the same text.

## D. Regression
- **Architecture suite:** `Tests: 539, Assertions: 2962, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`, **0 failures**. That is 521, plus 18 new. The 72 errors are SQLSTATE 08006: **not run, never "passed"**.
- **Not run:** unit and PostgreSQL (no unit, PostgreSQL or production file changed).
- **`bootstrap/cache/services.php`:** restored with `git checkout` after the run; not committed.

## E. Limits still disclosed (test docblock)
G-SQL does not see:
- SQL built at run time, or split across a concatenation or a constant;
- query-builder `->from()` / `->join()`;
- `COPY`;
- the inner relations of `FROM (`;
- Eloquent models of other contexts;
- SQL in other directories (R6-6).

G-CTX does not see names built in strings.

## F. Next
A short independent verification of slice 6.3 (D-516 (4)), then the Principal closes Step 6.
