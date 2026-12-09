# 29: Step 5, slice 5.1 — the review conditions (R51-1, R51-2) and observations R51-3, R51-4, R51-10

## Scope and authority
- **D-492** (the Principal, 2026-12-03): slice 5.1 **accepted with conditions R51-1 and R51-2**; a **test-only follow-up inside slice 5.1's own files** authorised (R51-1, R51-2, R51-3, R51-4, R51-10). Review: `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-slice5-1-independent-review.md` (main tree, `fcdc261c8`), ACCEPT WITH CONDITIONS.
- **No production change.** Baseline: worktree `249dc48c1` (slice 5.1). Slices 5.2–5.6 NOT authorised.
- **Harness:** `scripts/testing/membership-pg.sh`, image `postgres:15@sha256:7da5d534…a822`, server 15.19. Synthetic data only. **EKS:** no EKS input was received.

## A. Files
| File | Change | sha256 |
|---|---|---|
| `tests/Feature/Contexts/Organisation/Import/PostgresImportRowStoreTest.php` | + 2 tests (R51-1, R51-3); the failure test asserts `ImportStoreUnavailable` + 23503 (R51-4); 25 tests | `a1a9fa658ac84c13711a77788a03d7e2075a5ef769dba27d7427eb048a87a276` |
| `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_12_04_500600_create_organisation_import_rows.php` | **unchanged** (identical to evidence 28 §A) | `269576b2e76e991a68567ee0ac7a074aa25c3be98a4ec3563ebed66ea527f58b` |
| `developer_guide/organisation/12_…md`, `00_index.md` | status; R51-10 line; a pitfall | — |
| this file, `SHA256SUMS` | evidence 29 | — |

All other slice 5.1 files are unchanged since `249dc48c1`.

## B. R51-1 — the trigger's "only `released_at`, once" rule, now decided by tests
- **New test `test_a_release_together_with_any_other_change_is_refused`.** Each statement sets `released_at` on a kept intent AND changes one other column, so only `kept <> OLD` can refuse it (P0001 + "an intent is never changed, only released once"):
  1. `person_ref` changed;
  2. `initial_term_until` NULL → a value;
  3. `initial_term_until` a value → NULL;
  4. `run_id` changed;
  5. `frozen_at` changed.

  It also shows that a release alone is accepted, both with a NULL term and with a recorded one.
- **GREEN at once on the unchanged code** (declared; the code was already correct, the tests were missing): `Tests: 25, Assertions: 140`.
- **Planted faults (each reverted; the migration's hash is back to `269576b2…f58b` afterwards):**

| # | Fault (exact change to the trigger) | File hash with the fault | Caught by |
|---|---|---|---|
| F5 | `IF OLD.released_at IS NOT NULL OR NEW.released_at IS NULL OR kept <> OLD` → `… OR NEW.released_at IS NULL` (the composite comparison removed) | `b163a6c809a46e16ab93d8483c5d1444c6f432e84498654946d730f507320943` | the new test: "the database accepted: … released_at = clock_timestamp(), person_ref = ?" (`Tests: 25, Failures: 1`) |
| F6 | `kept <> OLD` → `ROW(kept.person_ref, kept.initial_term_until, kept.run_id, kept.frozen_at) <> ROW(OLD.person_ref, OLD.initial_term_until, OLD.run_id, OLD.frozen_at)` (a row-constructor comparison: SQL-standard NULL semantics) | `7f6d3da09fc447470ae9fe5d59037740dcbd0a1d4244cc5b53f36f9216ab1576` | the new test, **at the NULL → value case**: "the database accepted: … released_at = clock_timestamp(), initial_term_until = ?::date" (the person_ref case passed first) |

## C. R51-2 — correction of evidence 28 §B, reading 3 (evidence 28 is not rewritten)
- **Evidence 28 §B.3 said:** the composite comparison's NULL semantics were "proven by the release of an intent with a NULL `initial_term_until` (accepted) and the changes refused (P0001)". **That was an overstatement.** Under SQL-standard NULL semantics the release would also be accepted, and the refused changes were refused by `NEW.released_at IS NULL`, not by the comparison.
- **Correct statement:** the NULL handling is proven by §B above. A release that changes `initial_term_until` from NULL to a value is refused by `kept <> OLD` (composite-value semantics: NULL against a value is a change). F6, the row-constructor form with SQL-standard semantics, lets it through, and the test catches that.

## D. Observations acted on
- **R51-3:** new test `test_a_cascade_truncate_of_the_runs_is_refused_by_the_runs_own_trigger` pins `TRUNCATE org_import_runs CASCADE` → P0001 with the runs' own message `org_import_runs: an import run is never removed`. Observed on 15.19: the named table's trigger fires first. The accepted `PostgresImportRunLockTest` is **not** edited again.
- **R51-4:** `test_the_store_reports_a_database_failure_as_store_unavailable_never_as_an_answer` now requires exactly `ImportStoreUnavailable`, with a `QueryException` of SQLSTATE 23503 as its previous exception. The optional integrity-branch case (a `seq` collision) is **not** added; it cannot be reached through the store's own allocation without a fault.
- **R51-10:** guide 12 now says why `RowIntent` holds plain strings for `memberIdIfNew` and `factId` (Domain cannot depend on the Application's `ImportIdentifiers`).
- **R51-5 … R51-9:** recorded observations for slices 5.3 and 5.5 (D-492 (3)); nothing changed.

## E. Regression
- **Organisation PostgreSQL directory:** `Tests: 223, Assertions: 897, Deprecations: 1` (the known `config/database.php:66` deprecation).
- **`OrganisationMigrationSetTest`:** `OK (4 tests, 30 assertions)`.
- **Not re-run, because only a Feature test file and docs changed:** the Organisation unit suite (605/1274 in evidence 28) and the Architecture suite (0 failures in evidence 28).
- **`bootstrap/cache/services.php`:** regenerated by the runs and restored with `git checkout`; not committed.

## F. Not done
Slices 5.2–5.6. No production file, merge, push or production use. Closing slice 5.1 is the Principal's decision.
