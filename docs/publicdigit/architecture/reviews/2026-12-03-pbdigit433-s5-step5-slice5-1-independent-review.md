# Independent review: S-5 Step 5 slice 5.1 (PBDIGIT-433), worktree commit `249dc48c1`

*Commissioned by Session A on the Principal's instruction (2026-12-03, "yes, commission the slice 5.1 review"). Fresh-context, read-only review agent. Saved verbatim below; not yet committed; no finding acted on.*

---

**Verdict: ACCEPT WITH CONDITIONS.**

The production code matches §C.3, §C.7, §D and §H. I found no correctness bug and no race under the stated (O, P)-lock premise. The conditions concern proof, not code. The trigger's composite comparison (`kept <> OLD`) is the only guard against a change made together with a release, and no test reaches it in that role. Evidence 28 §B.3 also claims a proof that the tests do not give.

I ran only the two unit test files (`OK (36 tests, 49 assertions)`) and `sha256sum`. I did not run the PostgreSQL harness or the Architecture suite. `git status` was clean before and after, so no `bootstrap/cache/services.php` restore was needed.

### Findings

| ID | Severity | Finding | Evidence | Recommended action |
|---|---|---|---|---|
| R51-1 | **condition** | **What is untested:** the term `kept <> OLD` in the intent trigger. Every refused-change test changes a column *without* setting `released_at`. Those updates are already refused by `NEW.released_at IS NULL`, so the composite comparison never decides a test. No test runs `UPDATE … SET released_at = clock_timestamp(), person_ref = …`, and none changes `initial_term_until` from NULL to a value (or back) together with a release. **The consequence:** the fault "remove `OR kept <> OLD`" would pass all 23 PostgreSQL tests, and the main immutability rule ("only `released_at`, once") is not pinned. | migration `:105-107`; test `:266-280`, `:369-380` | Add cases that are refused with P0001 and the message: a release with a text column changed; a release with `initial_term_until` NULL → value and value → NULL; a release with `frozen_at` or `run_id` changed. Plant the fault "remove `OR kept <> OLD`" with full hashes. |
| R51-2 | **condition** | **Evidence overstates.** §B.3 says the NULL semantics are "proven by the release of an intent with a NULL `initial_term_until` (accepted) and the changes refused (P0001)". Neither proves it. Under SQL-standard NULL semantics `kept <> OLD` would be NULL, `IF` would treat it as false, and the release would still be accepted. The refused changes are refused by `NEW.released_at IS NULL`. | evidence 28 `:56`; test `:166-185`, `:271-279` | Reword §B.3, or replace the claim with the R51-1 tests. Update `SHA256SUMS`. |
| R51-3 | observation | **Weaker accepted assertion after the CASCADE edit.** `TRUNCATE org_import_runs CASCADE` now also reaches `org_import_row_intents`, whose trigger message ("an intent is never removed") contains the asserted substring `'never removed'` too. In PostgreSQL the named table's BEFORE TRUNCATE trigger should fire first, so the test most likely still sees the runs' trigger. The assertion can no longer tell which trigger fired. (`PostgresImportStoreTest`'s `'recorded once'` stays specific.) | `PostgresImportRunLockTest.php:663`; 500400 `:67`; 500600 `:112` | Principal's call. Tightening the message to `'an import run is never removed'` would be a second edit to an accepted file, beyond decision 2. |
| R51-4 | observation | The `23505 → ImportStoreIntegrityFailure` branch is not exercised on PostgreSQL. The failure test only expects `\RuntimeException`, so it would also pass if the store threw `ImportStoreIntegrityFailure` for the FK error (23503). It does prove that no raw `QueryException` leaks. | store `:201-213`; test `:402-411` | Assert `ImportStoreUnavailable` for the 23503 case; optionally provoke a `seq` PK collision for the integrity branch. |
| R51-5 | observation | `releaseWithResult` checks only that *some* transaction is open (`transactionLevel() > 0`), not that it is `protect`'s proven one. This matches §D's wording ("refused outside a transaction"). `protect` itself refuses nesting and checks the backend and transaction ids, so the combination is sound. `freeze` and `appendResult` have no such guard; the plan leaves that to the caller. | store `:77-79`; `PostgresSessionImportLock.php:70-105` | Slice 5.3 must call every write inside `protect` (the plan's fault list already has "a step wrapped in a transaction" and the S5R-7 two-transaction fault). |
| R51-6 | observation | `run_id` FKs reference `(organisation_id, run_id)` only, as §D specifies. Nothing ties the run's `package` to the intent's or result's `package`, so a run of P2 could be cited for a row of P1 if code did that. | migration `:57`, `:82` | Conformant to the plan; note it for 5.3. A package-bound FK would need a new unique key on runs (a future decision). |
| R51-7 | observation | The CHECK `released_at >= frozen_at` uses two `clock_timestamp()` reads. A backwards step of the server clock between freeze and release would give 23514 → `ImportStoreUnavailable` → `own-store-failure`. This fails closed and is unlikely. | migration `:52`, `:62`; store `:81` | None now; mention it in the guide's pitfalls if wanted. |
| R51-8 | observation | `latestResults` reads results and intents in two statements, so two snapshots. This is benign: intents are never deleted, so the FK guarantees the citation is found. The `released` flag may be newer than the result set. | store `:109-126` | Slice 5.5 should not infer report state from `released` alone. |
| R51-9 | observation | `entry` is a free-text, nullable column with no format CHECK; §D specifies none. Personal data is kept out by the caller, not by the database. | migration `:77` | Optional for 5.2/5.3: constrain E's form. |
| R51-10 | observation (undisclosed, minor) | §C.3 says `memberIdIfNew` and `factId` come from `ImportIdentifiers`. `RowIntent` holds plain strings, which is correct layering because `ImportIdentifiers` is an Application type and Domain cannot depend on it. This is not disclosed. | `RowIntent.php:28-30`; `Application/Import/ImportIdentifiers.php:21` | Add one line to evidence 28 or the guide. |

### Confirmed correct (briefly)

- **Migration fields:** every §C.3 field is present, plus `run_id`, `frozen_at` and `released_at`. `note` is not stored; it is always null, from `RowIntent::note()`.
- **Nullability** is exactly as in §D, pinned through `information_schema` and two 23502 cases.
- **Keys and index:**
  - intents PK `(organisation_id, intent_id)` with a `gen_random_uuid()` default;
  - `UNIQUE (organisation_id, package, row_id, intent_id)`;
  - partial unique index `… WHERE released_at IS NULL`;
  - results PK `(organisation_id, package, row_id, seq)` and `seq >= 1`.
- **Composite FKs:** row, run and intent, as specified (migration `:54-62`, `:80-85`, `:65`).
- **CHECKs:**
  - the kind/result CHECK holds exactly the 6 + 8 §C.7 values, consistent with the enums;
  - the `reason` format CHECK is in a nowdoc, not an E-string;
  - `initial_term_unlimited = false`;
  - the fingerprint CHECKs.
- **Triggers:** UPDATE, DELETE and TRUNCATE are refused, following the 500400 pattern.
- **`down()`** throws "forward-only" (`:128-131`).
- **Trigger soundness (question 3):** I answer from PostgreSQL semantics, not from a test. Comparing two composite values (not row constructors) treats two NULLs as equal and NULL vs non-NULL as unequal (docs §9.24.6), so the result is never NULL. The columns are uuid, text (deterministic default collation), date, boolean and timestamptz, all compared by btree equality, which reflects any value change. A legitimate release (OLD.released_at NULL, NEW non-NULL, everything else equal) passes. I found no slip-through path for the current columns and no case where a legitimate release is refused. This is reasoning only; R51-1 asks for the test.
- **`freeze`:** `ON CONFLICT (cols) WHERE released_at IS NULL DO NOTHING` correctly names the partial index, then re-reads. First writer wins, also without the lock under READ COMMITTED. If the re-read finds nothing it fails closed (`:57-71`).
- **Release:** the compare-and-set on `released_at IS NULL`; zero rows → `false` with nothing written; the result is written in the same transaction, so a failure rolls both back. This is proven by the CHECK-refused-result test (`:200-214`). The LogicException is raised outside a transaction.
- **`seq`:** `INSERT … SELECT coalesce(max)+1 … RETURNING` in one statement. A collision fails closed through the PK → 23505 → integrity failure.
- **Ordering:** `DISTINCT ON (row_id COLLATE "C")` matches the leading `ORDER BY`; `keptIntents` is in C-collation row order.
- **Failure mapping** is identical to the `PostgresImportRunStore` precedent (`:91-97`). Reads fail closed on an unknown result, an unreadable intent or a non-ISO date.
- **Routed wrapper:** uses the same `connectionFor` as `protect`. The binding is in `OrganisationServiceProvider`.
- **Recorder-fingerprint reading (disclosed):** I judge it correct. S-4 produces `'record-attested:' . hash('sha256', …)` (`Membership/Application/Organisational/RecordAttestedMembership.php:44`), so a `^sha256:` CHECK would refuse every real intent. §C.3 defines the field as S-4's `fingerprint()`. Applied in the Domain type and in the database alike.
- **Principal decisions applied faithfully:**
  - the two record types are only port answer types;
  - the two Step 3 tests each changed exactly one statement plus a comment;
  - the 0A000 is pinned in the new test (`:291-295`);
  - the CASCADE precedent already existed (`PostgresImportStoreTest.php:243`).
- **Boundaries:**
  - every production path is under `app/Contexts/Organisation/`;
  - no Membership, Governance or Identity production change;
  - no Architecture test edited;
  - Domain types use only Organisation Domain (`CalendarDate`, `IsoDate`);
  - the test data is synthetic, and reasons are machine strings.
- **Evidence hashes:** all 16 file hashes in evidence 28 §A match the files at `249dc48c1`. The `SHA256SUMS` entry for evidence 28 (`6d69ea7f…`) matches.
- **Test counts:** the PostgreSQL test has 23 methods, as claimed. Unit: 31 + 5 = 36, as claimed.
- **RED claims** are plausible: the unit tests fail on missing classes; PostgreSQL RED shows 42P01 or a non-instantiable port.
- **Planted faults F1–F4** are meaningful and caught as described:
  - F1, re-release: a release on an already-released row is accepted by `IF kept <> OLD`;
  - F3: r-002 gets seq 4;
  - F4: the trigger refuses → exception instead of `false`.
- **Not yet planted:** the "remove `kept <> OLD`" fault (R51-1), and the S5R-7 "two transactions" fault, which belongs to 5.3/5.6.

### Deviations from the plan

- **Disclosed:**
  1. `StoredRowIntent` and `RowResultRecord` (Principal decision 1);
  2. the two Step 3 tests use CASCADE (Principal decision 2);
  3. the recorder-fingerprint CHECK reading;
  4. `cited_package` is stored with no rule tying it to `package`;
  5. the trigger wording (`kept <> OLD` instead of `IS DISTINCT FROM`).
- **Undisclosed (minor):**
  1. strings instead of `ImportIdentifiers` in `RowIntent` (R51-10);
  2. `appendResult` returns the `seq` (`int`), which §D does not specify — harmless.

  I found no other deviation in fields, keys, constraints, triggers, port methods or binding.

### What I did NOT verify

- I ran no PostgreSQL behaviour. The trigger, FK, partial-index and CASCADE trigger-order statements above are reasoning from PostgreSQL semantics, not observed on 15.19.
- The regression counts in evidence 28 (221/882, 605/1274, 487 with 72 × 08006, `OrganisationMigrationSetTest` 4/30) and the hashes of the planted-fault files.
- The internals of `RoutedOrganisationConnection::connectionFor`. I relied on its use by `protect` and by the precedent store returning the same `Connection` instance.
- Guide 12 against every detail: I read it fully and found its snippets consistent with the code, apart from the trigger-proof wording inherited from evidence §B.3 (it does not repeat that claim).
