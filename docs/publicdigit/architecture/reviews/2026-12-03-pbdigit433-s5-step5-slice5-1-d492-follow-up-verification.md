# Verification report: S-5 Slice 5.1, the D-492 follow-up (worktree `8f6307b8d`)

*Commissioned by Session A on the Principal's instruction (2026-12-03; the ChatGPT-drafted "Principal Instruction: Independent Verification of S-5 Slice 5.1 Follow-up (D-492)", with one permitted exception: restoring the test-generated `bootstrap/cache/services.php`). Fresh-context, read-only verification agent. Saved verbatim below; not committed; no finding acted on.*

---

## 1. Verdict: **VERIFIED WITH OBSERVATIONS**

- The follow-up does what D-492 authorised: R51-1, R51-2, R51-3, R51-4 and R51-10.
- No production file changed. The migration hash still equals evidence 28.
- I reran four suites now and got the reported counts:
  - Organisation PostgreSQL directory: 223/897
  - `OrganisationMigrationSetTest`: 4/30
  - Organisation unit suite: 605/1274
  - Architecture suite: 0 failures; 72 errors, all SQLSTATE 08006 (not run)
- No finding blocks closure. Three points should reach the Principal before or at closure:
  - **Recorder fingerprint (V51-2).** The plan text still says something different from the build. It is a correct, necessary reading, but no Principal decision has ratified it yet.
  - **F6 fault-file hash (V51-1).** I could not reproduce it byte for byte. I accepted it from evidence only.
  - **R51-5 … R51-9 (V51-4).** They are carried forward only in D-492 (3) and evidence 29 §D. Neither the plan nor the guide mentions them.

## 2. Repository and commit verification (facts)

**Worktrees and branches:**
- `git worktree list`: `nrna1-s5` is at `8f6307b8d`, branch `organisation/s5-thin-import-coordinator`.
- Main tree is at `ee03b881c`, branch `election-flow-updated`. I did not touch it.

**Ancestry:**
- `249dc48c1` is an ancestor of `8f6307b8d`. `249dc48c1..8f6307b8d` contains exactly one commit, `8f6307b8d`.

**`git show --stat 8f6307b8d`:** 5 files, all test or documentation files:
- `developer_guide/organisation/00_index.md`
- `developer_guide/organisation/12_s5_step5_attested_import_execution.md`
- evidence `29-step5-slice5-1-review-conditions.md`
- `SHA256SUMS`
- `tests/Feature/Contexts/Organisation/Import/PostgresImportRowStoreTest.php`

**Production code unchanged:**
- `git diff 249dc48c1 8f6307b8d -- app/ database/` is empty (0 lines).
- Migration `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/2026_12_04_500600_create_organisation_import_rows.php` hashes to `269576b2e76e991a68567ee0ac7a074aa25c3be98a4ec3563ebed66ea527f58b`. This equals evidence 28 §A and evidence 29 §A, at both commits and on disk after my runs.

**Hashes against evidence:**
- All 15 other slice 5.1 files match evidence 28 §A byte for byte.
- The test file hashes to `a1a9fa65…a276`, which equals evidence 29 §A.
- `sha256sum -c SHA256SUMS` passes for all 29 entries, including 28 (`6d69ea7f…`) and 29 (`22da83bd…`).

**Main-tree records:**
- `fcdc261c8` adds the review report only, with verdict ACCEPT WITH CONDITIONS.
- `b064d5671` adds D-492 at §11.289 (line 3042 ff.).
- `faa2d0fd1` updates the records: plan Progress, CONTEXT, session log, DEVELOPMENT-STATUS, TODO, story and roadmap.
- All three commits are in main HEAD.
- They agree with the worktree: the plan Progress cites `8f6307b8d` and evidence 29, and the guide status cites D-492.

**Worktree status:**
- Before my runs: clean (empty `git status --short`).
- After my runs: ` M bootstrap/cache/services.php`. I restored it with `git -C <worktree> checkout -- bootstrap/cache/services.php`.
- After the restore: clean (empty).
- I changed nothing else.

## 3. R51-1 and R51-2

### R51-1: tests that only the composite comparison can decide

**What the test does** (`PostgresImportRowStoreTest.php:283-306`, `test_a_release_together_with_any_other_change_is_refused`):
- Each statement sets `released_at = clock_timestamp()` and changes one other field.
- Each is asserted refused with P0001 and the message "an intent is never changed, only released once".
- The five cases:
  - `person_ref` changed
  - `initial_term_until` NULL → value. The default `intentRow` has `null` at index 8 (`:98-103`).
  - `initial_term_until` value → NULL (the `$withTerm` row)
  - `run_id` changed
  - `frozen_at` changed
- A release alone is accepted both with a NULL term and with a set term.
- `assertRefused` and `assertAccepted` each run in their own transaction and roll back (`:112-132`).

**Why only `kept <> OLD` can decide these cases:**
- Each statement sets `released_at` on a kept intent. So `OLD.released_at IS NOT NULL` and `NEW.released_at IS NULL` are both false.
- That leaves only `kept <> OLD` (migration `:105-107`).
- The trigger is `BEFORE`, so it fires before the FK and CHECK on the `run_id` and `frozen_at` cases. That explains P0001 rather than 23503 or 23514.

**F5 (composite comparison removed):**
- Reproduced by reasoning: every case would then be accepted, and the first case (`person_ref`) fails. This matches the failure evidence 29 records.
- The faulted-file hash is also reproduced. I applied the recorded change to a scratch copy, never the repository file, and got `b163a6c8…0943`, which equals evidence 29.
- For comparison, F1 from evidence 28 also reproduces: `19908808…84b6`.

**F6 (row-constructor comparison):**
- Reproduced by reasoning:
  - A row-constructor `<>` is true when a non-null pair differs, so the `person_ref` case is still refused.
  - NULL against a value gives unknown. `IF` treats unknown as false, so the NULL → value release is accepted and the test fails there.
  - This matches evidence 29 ("the person_ref case passed first").
- **Hash NOT reproduced.** I applied the change exactly as recorded, plus about 70 formatting variants, to a scratch copy. None gave `7f6d3da0…1576`. One literal application gives `35ee144f…948a`.
- So evidence 29's "exact change" text for F6 is not byte-reproducible. I accept F6's caught result and hash from evidence only.

**Clean state after the faults:** the current migration hash equals evidence 28.

### R51-2: evidence correction
- Evidence 28 `:56` (§B, reading 3) claimed the NULL semantics were "proven by" an accepted release and refused changes.
- Evidence 29 §C (`:35-37`) says that claim was an overstatement and gives the correct reason: those changes were refused by `NEW.released_at IS NULL`.
- It places the proof in the new test and F6, and does not rewrite evidence 28.
- I found no new overclaim. The proof is limited to the NULL ↔ value case together with the F6 fault, which is what the test supports.
- The guide pitfall line (`12_…md:76`) is consistent with this.

## 4. R51-3, R51-4, R51-10

**R51-3 (verified):**
- `test_a_cascade_truncate_of_the_runs_is_refused_by_the_runs_own_trigger` (`:308-312`) asserts `TRUNCATE org_import_runs CASCADE` → P0001 with `'org_import_runs: an import run is never removed'`.
- That text is unique to the runs trigger (500400 `:67`). The intents trigger says "org_import_row_intents: an intent is never removed", so the assertion can tell the two triggers apart.
- The accepted `PostgresImportRunLockTest` is unchanged; its hash still equals evidence 28.

**R51-4 (verified):**
- The test (`:433-445`) catches only `ImportStoreUnavailable`.
- It asserts that the previous exception is a `QueryException` with SQLSTATE `'23503'`.
- `self::fail` inside the `try` throws a PHPUnit assertion error, which escapes the catch.
- `ImportStoreIntegrityFailure` is a separate final class, not a subclass, so it would escape too.
- The store's mapping (`PostgresImportRowStore.php:201-213`) agrees.
- The optional `seq`-collision case was not added. Evidence 29 discloses this, and D-492 did not require it.

**R51-10 (verified):**
- Guide `12_…md:26` explains that `RowIntent` holds plain strings for `memberIdIfNew` and `factId` because Domain cannot depend on the Application type `ImportIdentifiers`, a `final readonly class` at `Application/Import/ImportIdentifiers.php:21`.
- `RowIntent.php` imports only `Domain\Calendar\CalendarDate`, so the Domain → Application direction is preserved.

## 5. R51-5 … R51-9 carry-forward
- **Where they are recorded:**
  - D-492 (3): "stay recorded observations for slices 5.3 and 5.5"
  - evidence 29 §D (`:43`): "nothing changed"
- Neither treats them as closed or as new authority.
- **Where they are not recorded:** `git grep "R51-5"` on main HEAD and on the worktree finds no plan (§G/§H rows for 5.3/5.5) and no guide 12 entry.
- So the carry-forward is real, but it lives only in the decision record and the evidence. Its routing is also coarser than the review's: R51-9 names 5.2/5.3, while D-492 says "5.3 and 5.5". This is an observation, not a defect.

## 6. Recorder fingerprint: assessment

**(1) The S-4 format is confirmed by source.**
- `app/Contexts/Membership/Application/Organisational/RecordAttestedMembership.php:44` returns `'record-attested:' . hash('sha256', …)`, which is 64 lowercase hex characters.
- Every Membership command uses the same `<label>:<sha256 hex>` pattern (`admit:`, `end:`, `renew:` and others).

**(2) The Domain and database checks agree with each other and with S-4.**
- `RowIntent.php:25` uses `/^[a-z][a-z-]*:[0-9a-f]{64}$/D`. The migration CHECK `:60` uses `^[a-z][a-z-]*:[0-9a-f]{64}$`.
- `sha256:` is excluded because the label character class has no digits; this is tested at `:404`.
- The pattern is wider than S-4's single label: it would also accept `admit:<hex>` and other labels. The §C.2(c) fingerprint-equality check before every resend would catch a wrong label, so this is an observation only.

**(3) A necessary clarification of an internal plan inconsistency, not a change to the S-4 contract.**
- Plan §C.3 (line 212) defines the field as "S-4's `fingerprint()`".
- §D (line 375) literally says "the fingerprints and citation fingerprints match `^sha256:`".
- Read literally, §D contradicts §C.3 and the S-4 source, and every real intent would be refused.
- The build follows §C.3 and S-4. The independent review judged it correct (review `:52`).

**(4) A Principal decision is advisable but need not be a separate one.**
- The reading exists only as a "disclosed reading": evidence 28 §B.1, a plan implementation note (line 691), and guide line 27.
- D-491 and D-492 do not ratify it, and §D's approved text still says otherwise.
- The cleanest route is for the Principal to ratify the reading explicitly as part of the slice 5.1 closure decision, or by a short separate act, because slice 5.2 (the recorder) depends on it.
- I don't see a separate prior decision as a precondition, since the build matches the governing source. But closing without any explicit act would leave the approved plan text and the built contract permanently in disagreement.

## 7. Test evidence

**Rerun now, at `8f6307b8d`:**

1. **Organisation PostgreSQL directory.**
   - Command: `MEMBERSHIP_PG_EVIDENCE_DIR=<scratchpad>/verify51/pg-org MEMBERSHIP_PG_IMAGE=docker.io/library/postgres:15@sha256:7da5d534…a822 bash scripts/testing/membership-pg.sh tests/Feature/Contexts/Organisation`
   - Isolation guard confirmed: `current_database() = 'membership_pg_isolated'`.
   - Result: `OK, but there were issues! Tests: 223, Assertions: 897, Deprecations: 1`; `suite.exit` = 0; 8m11s.
   - The output does not list test names. That the 2 new tests ran is inferred from 223 = 221 + 2, not observed by name.
2. **`php vendor/bin/phpunit tests/Architecture/OrganisationMigrationSetTest.php`:** `OK (4 tests, 30 assertions)`.
3. **`php vendor/bin/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Unit/Contexts/Organisation`:** `OK (605 tests, 1274 assertions)`. Evidence 29 had not rerun this suite; it now is.
4. **`php -d memory_limit=-1 vendor/bin/phpunit --testsuite Architecture`:**
   - Result: `Tests: 487, Assertions: 2897, Errors: 72, Deprecations: 4, PHPUnit Deprecations: 5, Skipped: 1`; exit 2; 0 failures.
   - Every one of the 72 error blocks contains 08006. These tests were **not run**, not passed.
   - By class: ElectionStateMachineConsistency 12, ElectionCapabilityArchitecture 8, ConstitutionalBoundary 7, OverlaySemantics 7, ElectionControllerArchitecture 6, Convergence 6, Phase_C25_SovereigntyLeakagePrevention 5, VoterStrategyConvergence 5, VoterStrategyInvariant 5, TenantContextIsolation 3, TOCTOU 3, ElectionLifecycleStateConsistency 2, EventRegistryCompleteness 2, VoterSourceStrategyCallerEnforcement 1.
   - Output is in the session scratchpad `verify51/arch.txt`.

**Accepted from evidence only, not rerun:**
- the GREEN run of the planted faults F5 and F6
- the RED/GREEN history in evidence 28
- the F2–F4 hashes

**Not run:** the full default suite. It is scheduled for 5.6. Nothing omitted blocks closure.

## 8. DDD and persistence invariants (rechecked)
- **Ownership:**
  - Every slice 5.1 production path is under `app/Contexts/Organisation/`.
  - The only outside import is `Platform\Infrastructure\Published\RoutedOrganisationConnection` (`RoutedImportRowStore.php:12`), the same precedent `RoutedImportRunStore.php:10` uses.
  - There is no Membership, Governance or Identity import. Membership facts are not stored.
- **Write-ahead intent:** the intent carries the S-4 command fields of §C.3 (migration `:29-53`).
- **First writer wins:** a partial unique index (`:65`) plus `ON CONFLICT … DO NOTHING` and a re-read (store `:57-71`).
- **Append-only results:** the result trigger (`:118-125`) refuses UPDATE, DELETE and TRUNCATE.
- **Atomic release and result:**
  - `releaseWithResult` requires an open transaction (`:77-79`), does a compare-and-set on `released_at IS NULL`, then appends the result.
  - It checks only that some transaction is open, not that it is the one `protect` opened. That is R51-5, carried forward.
- **Organisation scoping:**
  - Both tables have keys and composite FKs on `organisation_id` (`:54-57`, `:80-84`).
  - A result's intent FK ties the citation to the same organisation, package and row.
  - Routing uses `connectionFor($organisation)` (`RoutedImportRowStore.php:58-61`).
- **No production caller:**
  - The only reference outside the port and its implementation is the container binding (`OrganisationServiceProvider.php:89`).
  - The migration is not referenced outside its own folder, tests and docs. Its docblock says it is not in the approval manifest (`:22`).
  - The store never calls another context inside a transaction.
- **I found no new concern.**

## 9. Findings

| ID | Severity | Finding | Evidence | Recommendation |
|---|---|---|---|---|
| V51-1 | observation | The F6 faulted-file hash `7f6d3da0…1576` cannot be reproduced from the "exact change" text in evidence 29. The literal change gives `35ee144f…948a`. F5 and F1 do reproduce. F6's caught result is supported by reasoning; its hash rests on evidence alone. | evidence 29 `:33`; migration `:107` | Note at closure; optionally record F6's exact diff text in a later evidence entry. Not blocking: F5, the fault D-492 required, reproduces exactly. |
| V51-2 | condition (for the closure decision) | The recorder-fingerprint reading is correct and necessary (§C.3 and S-4 source `RecordAttestedMembership.php:44`). The approved plan text §D (line 375) still says otherwise, and no Principal decision ratifies the reading. | plan `:212`, `:375`, `:691`; migration `:60`; `RowIntent.php:25` | The Principal ratifies the reading explicitly, ideally inside the slice 5.1 closure decision and before slice 5.2. |
| V51-3 | observation | The recorder CHECK accepts any Membership label (`admit:` …), not only `record-attested:`. | migration `:60`; Membership `*/Organisational/*.php` fingerprint methods | Optional tightening in a later authorised slice. The §C.2(c) fingerprint-equality check already fails closed on a wrong label. |
| V51-4 | observation | R51-5 … R51-9 are carried forward only in D-492 (3) and evidence 29 §D, not in the plan §H/§G rows for 5.3/5.5 or in guide 12. D-492 routes R51-9 to "5.3 and 5.5"; the review said 5.2/5.3. | D-492 line 3046; evidence 29 `:43`; grep on main and worktree | When 5.3/5.5 are planned, name them explicitly in that slice's plan. Records only; not blocking. |
| V51-5 | observation | That the 2 new PostgreSQL tests ran in the directory run is inferred from the count (221 + 2 = 223). The output has no per-test names. | `verify51/pg-org/suite.txt` | None needed. A per-file `--testdox` run would show them by name. |

## 10. Remaining risks and limitations
- I did not replant F5 or F6 on PostgreSQL. F5 is verified by reasoning plus an exact hash match; F6 by reasoning only.
- PostgreSQL trigger-order and composite-comparison semantics are observed only through the passing suite on 15.19 and the documented semantics.
- The Architecture suite has 72 tests that cannot run without a database (08006). They cover Election and GovernanceRuntime areas, not this slice.

## 11. Recommendation
- **The Principal can close slice 5.1.** Its condition V51-2 can be handled inside the closing decision itself: ratify the recorder-fingerprint reading explicitly in it (or in a short separate act), because §D's approved text still differs from the build.
- At closure, note V51-1 (the F6 hash rests on evidence only) and V51-4 (route R51-5 … R51-9 into the 5.3/5.5 plans).
- This recommendation covers closure only. It is not a recommendation to authorise Slice 5.2.

I modified and committed nothing. The worktree was clean before and after; the only temporary change was `bootstrap/cache/services.php`, regenerated by the test runs and restored with `git checkout --`.
