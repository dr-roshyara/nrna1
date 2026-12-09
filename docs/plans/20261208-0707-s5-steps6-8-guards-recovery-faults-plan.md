# S-5 Steps 6–8: guards, PostgreSQL recovery and concurrency, planted faults and regression — tactical plan (APPROVED Rev 2.1, D-513)

## Header
| Field | Value |
|---|---|
| **Story** | PBDIGIT-433 |
| **Authority** | D-512 (the Principal, 2026-12-08): **preparation only**. No slice, code or test is authorised; the plan gets an independent review and the Principal's approval first, and each slice then needs its own GO |
| **Status** | **APPROVED Rev 2.1 (D-513, 2026-12-08)**, with J-1 … J-8 decided as recommended. **No slice is authorised**; each slice needs its own GO |
| **Parent plan** | `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` (Rev 2.1, D-457): §6.2, §6.6, §7, §8, §11, §11a, §13 steps 6–8 |
| **Previous step** | Step 5 plan `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md` (Rev 1.4.1, D-491); **Step 5 accepted and closed (D-511)** |
| **Binding carry-overs** | evidence 39 §B (D-511 (1)(b)) |
| **Branch** | `organisation/s5-thin-import-coordinator` (`../nrna1-s5`, HEAD `b9fe033bf`, clean) |
| **Not authorised** | Step 9, S-5's acceptance, merge, push, deployment, production migration, production use |

Engineering briefing: ff4529f06f4544918696dab4e96e3b6b (briefing, exit 0; scope: --package docs/knowledge/portal/packages/organisation.yaml --path app/Contexts/Organisation/Application/Import/ImportRowExecutor.php --path app/Contexts/Organisation/Application/Import/ImportReport.php --path app/Contexts/Organisation/Infrastructure/Import/PostgresImportRowStore.php)

The briefing supplies 30 critical Organisation items; none is an S-5 Steps 6–8 decision, and the governing records above decide every design answer. **EKS contribution record (copied unedited, P678-15):**

- **Contribution:** briefing `ff4529f06f4544918696dab4e96e3b6b` at repository commit `b4e6c73de0d8a89c5d0b086482e2ed159442b2f8`
- **Delivery status:** briefing (prepared and printed)
- **Scope:** context `organisation`; app/Contexts/Organisation/Application/Import/ImportRowExecutor.php -> organisation (code_path app/Contexts/Organisation); app/Contexts/Organisation/Application/Import/ImportReport.php -> organisation (code_path app/Contexts/Organisation); app/Contexts/Organisation/Infrastructure/Import/PostgresImportRowStore.php -> organisation (code_path app/Contexts/Organisation)
- **Supplied:** 30 critical item(s): D-75, D-101, D-102, D-103, D-148, D-233, D-239, D-280, D-288, D-354, D-369, D-371, D-372, D-373, D-374, D-376, D-377, D-378, D-379, D-381, D-388, D-389, D-392, D-413, D-418, D-426, D-433, D-446, D-447, D-452; 10 by reference: D-179, D-278, D-335, D-339, D-356, D-375, D-391, D-408, D-416, D-453; 11 verification reference(s)
- **Sources and authority:** package `organisation-governing-knowledge` (PKG-ORGANISATION-GOVERNING-PILOT), status: reviewed; index, not authority; display-only ARB act R-104 in engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md; not approved; act not verified by EKS. Being marked critical does not make a decision authoritative; each item's authority is as its source states it.
- **Limitations:** 0 conflict(s) and 4 gap(s) (listed above). Absent from the extract does not mean inapplicable.

This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

## Revision history
- **Rev 1** (`4c57542c0`): the first candidate.
- **Independent review of Rev 1:** `docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-steps6-8-plan-rev1-independent-review.md` (`baed6b702`): **ACCEPT WITH CONDITIONS**; MAJOR P678-1 … P678-5; MINOR P678-6 … P678-14; observations P678-15 … P678-19.
- **Rev 2** (this file, text only, under D-512): answers every P678 finding (§N).
  - **Changes:** §B (the gaps), §C.1 (G-INT, G-CTX, G-SQL, G-PR), §C.2 (the clock staging; window d restated; windows a and b added; C2; the two-package interleaving; personal data in the chain and logs; the deviations named), §C.3 (the R5X-5 mapping of all four reasons; J-5 facts corrected; the full fault reconciliation table), §D, §E, §H, §J (J-5 restated; J-7 and J-8 added), and the new §N.
- **Short independent check of Rev 2:** READY WITH CORRECTIONS (`docs/publicdigit/architecture/reviews/2026-12-08-pbdigit433-s5-steps6-8-plan-rev2-check.md`): C678-1 (MAJOR) … C678-8.
- **Rev 2.1** (this file, text only, under D-512): answers C678-1 … C678-8 and the open part of P678-4 (§O).
  - **Changes:** §A (C2 wording); §C.1 item 3 (G-SQL CTE rule); §C.2 technique (one-shot, targeted decorators; no fresh intent on the later day; log capture), item 2 (window b → `issued`), item 8 (C2 per row, construction, keys, τ), item 11(a) (the package and the order); §C.3 item 3 (line references), item 4 (an evidence id or "planted in 8.3" for every row); §D (the stop rule's scope); §J (J-7's rationale); the new §O.

## A. Objective and business place
- **The capability:** an organisation's attested member register becomes recorded memberships (S-5). This is the second step of the minimum capability:

  founded organisation → **attested register import** → in-force members → Newsletter R1 → root Forum.
- **What Steps 1–5 delivered:** the import, on the branch (D-511).
- **What Steps 6–8 prove before Step 9 can review S-5 for acceptance:**
  - **guards:** no unauthorised caller, no cross-context coupling;
  - **recovery and concurrency on PostgreSQL** through the real adapters;
  - **Membership's published C2 states the imported memberships as the register gives them** (in force, lapsed, or covered with no in-force interval);
  - **every parent planted fault accounted for;**
  - **the regression** across the affected contexts.
- **No new business capability.** Two small Organisation production corrections are proposed (J-1, J-4).

## B. Current state (verified read-only, 2026-12-08, worktree `b9fe033bf`; reviewer-checked)
**Guards present:**
- `OrganisationImportCallerTest`: no file in `app/`, `routes/` or `config/` outside Organisation names an S-5 import type (:55-78); the recorder has one consumer (:85-112).
- `OrganisationImportBoundaryTest`: Organisation Domain and Application import nothing of **Governance** (:51-60); only the attestation adapter uses C-1/GB-4; the executor names no Identity, Membership or Governance type (:105-111).
- `MembershipAttestedRecordingCallerTest`, `OrganisationPersonRecordCallerTest` (it admits only the executor, :31-32), `MembershipLedgerIsolationTest`.

**Gaps against the parent §6.6:**
1. **No Organisation-internal caller check** for the import commands, handlers and report (D-455).
2. **"Organisation Domain and Application import no other context"** is checked for Governance only. Group `use` is not detected (`OrganisationImportBoundaryTest.php:19-20`).
3. **"No SQL on other contexts' tables"** has no test.
4. **"The executor never names `PersonReferences`"** is unpinned: it is an Organisation port, so the namespace check misses it (P678-9).

**PostgreSQL already proven:**
- the happy path and a re-run (`ExecuteAttestedImportPostgresTest.php:307`);
- Identity unavailable → waiting → completed by a re-run (:331);
- the tampering trigger and the second package with the same id (`PostgresImportStoreTest.php:128, :253, :341`; `ExecuteAttestedImportPostgresTest.php:224`);
- a conflicting second attestation (:149);
- the `interrupted` marking (`PostgresImportRunLockTest.php:398`, `ExecuteAttestedImportPostgresTest.php:255-266`);
- the report against the records (`ImportReportPostgresTest`);
- the row store's constraints and organisation scoping;
- the lock premise and another session refused (Step 3).

**Gaps against the parent §8 "PostgreSQL, end to end":**
- **Item 1:** set-up through S-6c-1 and S-6e. The harness uses `establishOrgan` and a direct zone save (P678-3).
- **Item 2:** the attestation through Governance's commands. The harness seeds a Domain `Resolution::record` (`AttestationReadsPostgresTestCase.php:97-101`); the Step 5 plan left option (b), `RecordResolutionHandler`, "to parent step 7, if the Principal wants it" (Step 5 plan line 509).
- **Item 2:** "C2 states them". No Import PostgreSQL test reads Membership's C2 (`CoverageKnownAt`); there is a precedent, `tests/Feature/Contexts/Membership/Organisational/AttestedMembershipStandingThroughC2Test.php`.
- **Item 4:** the handler race on two backends; two packages carrying one number, concurrently.
- **Item 5:** partial-write recovery (crash windows a–d on PostgreSQL); a retry on a later day.
- **Item 6:** organisation B untouched end to end.
- **Item 7:** personal data, including logs.

**Unit gaps and latent issues (evidence 39 §B):** R5X-1, R5X-2, R53-5, R5X-6 (unit); R53-7, R5X-5, R5X-6, R5X-7 (latent).

## C. Design
### C.1 Step 6: guards
1. **G-INT (test-only; extends `OrganisationImportCallerTest`):** no production file in `app/Contexts/Organisation/**` outside `Application/Import` names:
   - `SubmitRegisterPackage` or `SubmitRegisterPackageHandler`;
   - `ExecuteAttestedImport` or `ExecuteAttestedImportHandler`;
   - `ImportRunLifecycle`, `ImportReport` or `PackageImportReport`.

   **No exemption**, not even for the provider: the names appear only in `Application/Import` today, and the provider is the natural place to register an entry point. The `routes/` and `config/` part already exists (:55-78) and is not duplicated. The detection limits (strings, reflection) are disclosed, as in the existing test.
2. **G-CTX (test-only; extends `OrganisationImportBoundaryTest`):** **all** of Organisation `Domain/**` and `Application/**` imports no `App\…` type outside `App\Contexts\Organisation`. There are exactly two exceptions: `App\Contexts\Shared\Domain\ValueObjects\TenantId` and `…\ActorId`. Non-`App` vendor imports (e.g. `Ramsey\Uuid`) are allowed. Group `use` is detected. The existing Governance-only and executor checks stay. **G-CTX passes today** (reviewer grep), so it is declared GREEN-at-once with a planted fault (§C.3 item 4).
3. **G-SQL (test-only; extends `OrganisationImportBoundaryTest`):**
   - Table names are taken only from **string literals**, with comments stripped, after `FROM`, `JOIN`, `INTO`, `UPDATE`, `TABLE` and `TRUNCATE`. `->table(` and `DB::table(` arguments are also checked.
   - In `Infrastructure/Import/**`, each must be:
     - an `org_import_*` table;
     - a system catalog on an explicit allow-list (`pg_locks`, `pg_database`);
     - or a CTE name declared in **any literal of the same file** (`WITH x AS`). For example, `PostgresSessionImportLock.php` declares `WITH k AS` in its constant `KEY` (:42) and uses `FROM k` in other literals (:61, :81, :100) (C678-5).
   - It carries a self-test of the extraction.
   - **If G-SQL fails today on any file, that is a stop-and-report**, not a fix in this plan (P678-17).
4. **G-PR (test-only; extends `OrganisationImportBoundaryTest`):** `ImportRowExecutor.php` does not name `PersonReferences` (the parent §6.6 tripwire 3; P678-9).
5. **R53-7 (production, test-first; J-1):** `execute()`'s outer catch classifies by the exception chain (`FailureClassifier::classify`), as `own()`, `external()` and `finish()` already do (a few lines).
   - An exception that wraps an `ImportLockLost` then propagates with **no** `end` attempt.
   - **RED:** a recorder double throwing `new \RuntimeException('wrapped', 0, new ImportLockLost(…))`. Today `$fail(UnexpectedException)` attempts an `end` (`ImportRowExecutor.php:199-206`, :408-411); after the fix, none is attempted. The unit test uses the real `SqlStateFailureClassifier`, so the RED reproduces.

### C.2 Step 7: PostgreSQL end to end, recovery and concurrency (test-only; isolated harness, pinned image)
**Technique:** each fault is staged by **test-only container overrides** made with `$this->app->instance(Port::class, $decorator)` inside the test.
- The decorators delegate to the real production adapters, resolved before the override.
- They are removed with `forgetInstance` (it removes `instance()` bindings only; P678-16).
- The ports are `bind`, not singletons, and the handler is resolved through `app()` on each call, so the override takes effect (`OrganisationServiceProvider.php:87-94`; precedent `ExecuteAttestedImportPostgresTest.php:336, :346`).
- A staged transient error carries a SQLSTATE that `SqlStateFailureClassifier` classifies as transient (08xxx, 40001, 40P01).
- **Every decorator is one-shot and targeted (C678-7):** it fires once, for a named row and call, and then delegates unchanged. The window d decorator fires only on the `recorded` `appendResult` of the chosen row; `appendResult` is also used for changed-since-attestation and waiting results (`ImportRowExecutor.php:241`, :371).
- **For the later-day re-run (item 4),** the package has exactly one Importable row, which already has a kept intent. **No fresh intent is built on the later day.** Otherwise a valid later day would reach S-4's ledger clock, which this plan does not verify.
- **The harness log output** is captured by the test with a log-channel override (`Log::swap` or a test handler) for the run concerned (item 13).

1. **Window a** (S-3 committed the record, then an exception): a `PersonReferences` decorator makes the first `IssueReference` throw a transient error **after** S-3's record commit. The row waits. A re-run completes: one E, one R, one membership.
2. **Window b** (Identity issued R, then an exception, before S-3 saves R): the decorator lets the real `referenceFor` run, then throws a transient error (`ReferenceCompletion.php:47` vs `:59`), so the record holds no R.
   - The re-run: step a returns `already-recorded` with R null; step b finds no R (`IssuePersonReferenceHandler.php:35`) and asks Identity again.
   - Identity returns **the same** R, because it is idempotent on (O, E). The outcome is S-3's **`issued`** (`:41`), not `already-issued` (C678-3).
   - The result: one R, one membership.
3. **Window c** (S-4 appended, then an exception): an `AttestedMembershipRecorder` decorator lets the real S-4 append, then throws a transient error. The row waits (`membership-unavailable`), and the intent is kept. A re-run resends the kept intent, read back from PostgreSQL; S-4 returns the original `Appended` (`DecideAndAppend.php:59-61`) → `recorded`. Exactly one membership and one fact.
4. **Window c on a later day (P678-1):** as 3, but before the re-run the test binds `OrganisationClock` (`OrganisationServiceProvider.php:79`) to a **fixed-instant test double** via `instance()`. The instant is one day later and inside the zone history (the zone is established 2026-01-10). The database clock is not moved; no clock fixture exists in the harness. The result is `recorded`, with the **original** recording date in the intent and the fact (S5P-1).
5. **Window d (P678-2; the parent §6.2 definition):** the result write fails after the S-4 append. An `ImportRowStore` decorator throws on `appendResult` (inside `protect`, so nothing of that transaction commits). The run fails `own-store-failure`, and the intent is kept without a result. A re-run resends it → S-4's original `Appended` → `recorded`: one membership, one fact, one result. (The "result committed, then an exception" case would need an `ImportLock` decorator; it is a different case and is **not** in this plan.)
6. **An S-4 refusal through the handler (J-2):** `authority_undetermined + boundary-not-closed` → `waiting(authority-boundary)`.
   - **Staging:** a recorder decorator wraps only `record()` in Governance's boundary hold: a second connection with `SELECT 1 FROM gov_decision_log_heads FOR UPDATE`, the technique of `ExecuteAttestedImportPostgresTest.php:76-89`. C-2 inside S-4 returns `boundary-not-closed` (NOWAIT, so no deadlock; `AttestedMembershipAuthorityCheck.php:65-68`).
   - **Expected:** the run is `completed-with-waiting`, and the intent is released with its result. A re-run → `recorded`.
7. **A run-failing refusal end to end:** `idempotency_key_conflict`.
   - **Staging:** before the run, the test appends through S-4 a valid, in-effect command under the S-5 key of one row (`ImportIdentifiers::for(...)->membershipIdempotencyKey()`), differing for example in the importer (precedent `MembershipAttestedMembershipRecorderPostgresTest.php:74-83`).
   - **Expected:** the run fails `idempotency-key-conflict`; the intent is kept with no result; the report shows `outcome-unknown`.
8. **C2 states them (P678-3; J-7; corrected by C678-1, C678-2):** after the end-to-end pass, Membership's published `CoverageKnownAt` (C2) answers **per row, as the register says**. Not "every row in force". The rows of the end-to-end package (`ExecuteAttestedImportPostgresTest.php:277-283`):

   | Row | Term | Expected C2 answer |
   |---|---|---|
   | r-001 | ends 2027-01-14 | covered; **in force** on the recording day |
   | r-002 | ended 2025-12-31 | covered; in force only through its term, **not** on the recording day |
   | r-003 | no term end | covered with **no** in-force interval: "no term recorded is lapsed, never open-ended" (D-390; the precedent's T-2) |

   - **Construction (disclosed):** C2 is built **in the test as the precedent builds it** (`AttestedMembershipStandingThroughC2Test.php:64-77`): Membership's member repository and closer over the organisation's routed connection `$this->db(A)`, with that precedent's test-only `isLedger` / working-organisation stubs. Through the container, C2 would answer `source-not-ledger` in this harness, because the Import harness seeds no central registry (`ResolutionService.php:31-33`; `OrganisationCalendarPostgresTestCase.php:45-64`). The stubs are test code, and no production change follows.
   - **Keys:** `ImportIdentifiers::for(O, P, row)->memberIdIfNew()`, which S-4 uses for a new member (`RecordAttestedMembershipHandler.php:73`).
   - **τ:** C2 takes τ as an input (`CoverageKnownAt.php:42, :76`). A first call obtains `closedThrough`, and that boundary is used.
9. **R5X-7:** a person record **cannot** be removed on PostgreSQL (`org_person_records_no_delete` and `_no_truncate`, migration 500200 :80-83, :107-108; the FK from `org_member_numbers` :67). A kept-intent row also cannot get a final result at step a, because an existing record returns `already-recorded` first (`RecordPersonHandler.php:59-63`).
   - **Test:** a PostgreSQL assertion that `DELETE` on `org_person_records` is refused, with the trigger text recorded in evidence.
   - **Conclusion recorded:** R5X-7 is unreachable on PostgreSQL. A reachable divergence would be a stop-and-report.
10. **The two-connection race at the handler:** a second connection holds the package's lock → `run-in-progress`, nothing recorded; after its release, a run succeeds.
11. **Two packages carrying one member number (P678-11; J-8):**
    - **(a) concurrent, interleaved (corrected by C678-4):**
      - **Set-up:** package 1 has an earlier row r-001 and then the shared-number row r-002. Package 2's shared-number row is its only row.
      - **Staging:** a **one-shot** recorder decorator fires on package 1's **first** S-4 call (r-001). It runs package 2's handler there, completely. The locks are per package, so no seam is needed. The decorator disarms itself before delegating, so package 2's own S-4 calls pass straight through (no recursion).
      - **Expected:** package 2 records the number. Then **package 1's** r-002 reaches S-3, which answers `member-number-held-by-another-record` → `changed-since-attestation`. Re-validation ran once, at package 1's start (`ImportRowExecutor.php:223-226`), and could not see it. This is the parent's "concurrently".
    - **(b) also sequential:** package 2 fails at re-validation, `changed-since-attestation` with reason `number-already-held` (`RegisterValidation.php:111`).
    - Each case pins its **single** expected outcome: exactly one E for the number. `held` is not reachable and is not claimed.
12. **Two-organisation isolation end to end:** importing A's package leaves every S-5, S-3 and Membership table of organisation B unchanged (row counts and contents, before and after).
13. **Personal data (P678-12):** a run whose rows wait and fail leaves no synthetic name or e-mail in:
    - any exception message **across the whole chain** (`getPrevious`, including `QueryException` SQL bindings);
    - the report;
    - the harness log output captured for the test;
    - the evidence.
14. **Not staged, disclosed:**
    - **`authority-date` through the handler is unreachable by construction:** the pre-check requires today ≥ the effective and decision days (`ImportPreChecks.php:90-94`); the recording day is that same today (`ImportRowExecutor.php:348-359`); C-2 compares the same civil day (`AttestedMembershipAuthorityCheck.php:97-101`); and a kept intent passed its own pre-check.
    - **S5R-11** (a concurrent identical send after a lost lock): it needs two processes after a lost lock. It is documented in guide 13.
15. **PBDIGIT-443** (the report snapshot): J-3; recommended out.

### C.3 Step 8: faults, unit gaps, regression
1. **Unit gaps (test-only):**
   - **R5X-1:** a once-only lock loss on the final `end` → exactly one `end` call, and the very lock-loss instance propagates.
   - **R5X-2:** failure switches in the doubles for `keptIntents`, the holdings read and `freeze` → `own-store-failure` each.
   - **R53-5:** a re-run citing another agreeing part, and naming another importer, resends the kept intent unchanged.
2. **R5X-5 (production, test-first; J-4):**
   - **The problem:** `RegisterValidation.php:72-82` produces four reasons (`invalid-shape:startDate`, `invalid-shape:termEnd`, `invalid-shape:name`, `invalid-shape:contactEmail`). All four fail the results CHECK `^[a-z][a-z0-9_-]{0,63}$` (migration 500600 :92).
   - **Option (a), recommended:** the executor writes the `changed-since-attestation` reason through one pure function. The rule: `:` → `-`, and each capital → `-` + lower case:

     | Validation reason | Written reason |
     |---|---|
     | `invalid-shape:startDate` | `invalid-shape-start-date` |
     | `invalid-shape:termEnd` | `invalid-shape-term-end` |
     | `invalid-shape:name` | `invalid-shape-name` |
     | `invalid-shape:contactEmail` | `invalid-shape-contact-email` |

     Every CHECK-safe reason passes unchanged.
   - **Where:** the mapping is in the executor, not in `RegisterValidation`, because fp(V) includes the validation reason (`ImportFingerprints.php:21`).
   - **RED:** the unit row store double asserts the CHECK pattern on every `appendResult` reason. A stored snapshot declares Importable a row that re-validation refuses with `invalid-shape:<field>`. Today the reason is written raw, and the double fails the test.
   - **A guard test** pins every reason `RegisterValidation` can produce, mapped, against the CHECK pattern.
   - **No Step 5 assertion changes:** `ImportRowExecutorTest.php:325` pins `number-already-held`, and :390 pins `member-number-held-by-another-record`; both are unchanged.
3. **R5X-6 (J-5; facts corrected, P678-5):**
   - **The facts** (line references at HEAD `b9fe033bf`, corrected by C678-6):
     - a table-driven run failure is a **return value**: `executeRow` returns a `RunFailureReason`, then `finish(…, Failed, $stop->value)` is called (`ImportRowExecutor.php:250-254`);
     - if that `end` throws, `finish` calls `$fail(OwnStoreFailure, $e)` (:452-459);
     - if the second `end` succeeds, `$fail` rethrows `$e`, the first end's exception (:186-196).
     - **So the original reason (e.g. `integrity`) is lost from both the run row and the exception.** `ImportRunEndFailed` is thrown only when the second `end` also fails (:190-193).
   - **Options:**
     - **(a) keep and pin:** a test pins the behaviour, and a plan note states the loss. A re-run reproduces the table failure and records it then.
     - **(b′) carry it in the exception:** `finish` wraps the end failure in an exception whose message names the table reason (production, Organisation only).
   - **Recommendation: (a).** The cause recurs deterministically on the re-run, and (b′) adds an exception path for a double failure that has no other consumer.
   - **Plan note (J-5 (a), D-513; pinned in slice 8.1, D-522):** **known limitation:** when the `end` of a table-driven run failure throws and the one `end(failed, own-store-failure)` succeeds, the table reason is recorded neither on the run nor in the propagated exception. The re-run reproduces the table failure and records it then. Pinned by `ImportRowExecutorTest::test_a_table_failure_whose_end_throws_loses_the_table_reason_pinned_r5x_6` (evidence 48).
4. **Planted-fault reconciliation (P678-4): every parent §8 planted fault**, each on scratch copies or a temporary worktree, never a repository edit, with full hashes:

   | Parent §8 planted fault | Status / where |
   |---|---|
   | accept a V of another P | evidence 10 F4 ("a snapshot of another package", caught) |
   | ignore a GB-4 conflict | evidence 21 R42-2 |
   | iterate all rows | evidence 38 B.2 |
   | skip the fp recompute | **no planting record found** in evidence 01–39 (evidence 10 has the test, not a fault) → **planted in 8.3** |
   | a new `today()` per retry | evidence 34 H3, 35 M2; **plus** the C.2 item 4 test with a re-run reading a new today (planted in 8.3) |
   | `idempotency_key_conflict` → row refusal; step b on the outcome name; `member-number-held-by-another-record` unmapped; random S-4 ids; a waiting row counted as recorded | evidence 38 B.2, 39 §A.1, 36 R3, 37 M1 |
   | an exception releases the intent; `\RuntimeException` → waiting | evidence 38 B.2 |
   | the run state without compare-and-set | evidence 11 (O11, "`end` without compare-and-set") |
   | the unlock removed; a guard never released | **no planting record found** → **planted in 8.3** (against `PostgresImportRunLockTest`, `test_the_lock_is_released_after_a_run_that_throws`) |
   | `JSON_UNESCAPED_LINE_TERMINATORS` missing | evidence 01 (fault J1) |
   | Jcs over associative arrays | **no planting record found** → **planted in 8.3** (against the JCS vectors) |
   | a step wrapped in a transaction | **8.3:** a plain transaction opened on the **routed** organisation connection around S-4 inside the executor (P678-18); the PostgreSQL end-to-end test must fail (S-4 refuses inside a transaction) |
   | a contact written on an existing record | **8.3:** S-3, against the People tests |
   | an Organisation Domain import of a Membership type | **6.1:** G-CTX must fail (a temporary worktree adds the import) |
   | a second consumer of the recorder | **6.1:** `OrganisationImportCallerTest`'s one-consumer check must fail (temporary worktree) |
   | the executor naming Identity | **6.1:** temporary worktree, against `OrganisationImportBoundaryTest` |
   | **plus Step 7's own faults** | **8.3:** the window c decorator's append not re-sent (the re-run must still record exactly one fact); the isolation check pointed at A (must fail); C2 asked for another organisation (must fail) |

5. **Regression:**
   - Organisation, Governance, Identity, Platform and Membership, unit and PostgreSQL, with the Organisation directory run explicitly;
   - Architecture (72 × 08006 not run, counted by name; the published-language ratchet unchanged);
   - the full isolated suite compared **test by test** with the 15 PBDIGIT-432 failures.
6. **The Step 9 readiness matrix (P678-19):** the 8.3 evidence maps every parent §6.6 and §8 item to its test and evidence id.
7. **Guide 13** (`developer_guide/organisation/13_s5_steps6_8_guards_recovery_faults.md`), evidence 40 onward, and the records.

## D. Slices (each test-first; each stops for review; each needs its own GO)
| Slice | Content | Production files | Test files | Review (J-6) |
|---|---|---|---|---|
| **6.1** | G-INT, G-CTX, G-SQL, G-PR; the three Boundary faults planted | none | edit `tests/Architecture/OrganisationImportCallerTest.php`, `tests/Architecture/OrganisationImportBoundaryTest.php` | with 6.2 |
| **6.2** | R53-7 (if J-1 = a) | edit `app/Contexts/Organisation/Application/Import/ImportRowExecutor.php` (the outer catch only) | edit `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | independent review of Step 6 |
| **7.1** | C.2 items 1–9, 13: windows a–d, the later day, refusals, C2, R5X-7, personal data | none (a needed production change is a stop-and-report) | new `tests/Feature/Contexts/Organisation/Import/ImportRecoveryPostgresTest.php` | with 7.2 |
| **7.2** | C.2 items 10–12: the race, two packages, isolation; plus J-7 (b) if chosen | none | new `tests/Feature/Contexts/Organisation/Import/ImportConcurrencyIsolationPostgresTest.php`; if J-7 = (b), edit `tests/Feature/Contexts/Organisation/Import/AttestationReadsPostgresTestCase.php` (an alternative seeding through `RecordResolutionHandler`, existing seeding unchanged) | independent review of Step 7 |
| **8.1** | C.3 items 1 and 3 | none (J-5 = a) | edit `ImportRowExecutorTest.php` | with 8.2 |
| **8.2** | C.3 item 2: R5X-5 (if J-4 = a) | edit `ImportRowExecutor.php` (the `changed-since-attestation` reason) | edit `ImportRowExecutorTest.php` | with 8.1 |
| **8.3** | C.3 items 4–7: the faults, regression, the readiness matrix, guide 13, evidence, the close-out | none | none new | independent review of Step 8, then of Steps 6–8 as a whole; then Step 9 |

**Rules:**
- **No Membership, Governance or Identity production file.** No R3 path. **No migration.**
- **A production or test path outside this table is a stop condition** (C678-8). Guide 13, the evidence files 40 onward and the records are documentation and are expected. Explicitly a stop for `Infrastructure/Import/PostgresImportRowStore.php` and `PostgresSessionImportLock.php`, should G-SQL fail on them (P678-17).
- **Test-only overrides** stay inside test files.

## E. Risk tier
`npm run engineering-path:classify` over the intended paths printed **Risk tier: R2 (plan required (EP-01))**, reproduced by the reviewer:
- **R2:** `ImportRowExecutor.php`, `tests/Architecture/OrganisationImportCallerTest.php`, `tests/Architecture/OrganisationImportBoundaryTest.php`;
- **R0:** the unit and PostgreSQL test files, including `AttestationReadsPostgresTestCase.php`.

`ImportReport.php` and `PostgresImportRowStore.php` were assessed in Rev 1; **no slice edits them** (P678-17). No R3 path. Reclassify if the paths change.

## F. Verification and evidence
- **Per slice:**
  - RED, then GREEN;
  - planted faults with exact changes and full SHA-256 hashes before and after (as S5G-8);
  - the Organisation unit suite;
  - the PostgreSQL files concerned and the Organisation directory (isolated harness, pinned image `postgres:15@sha256:7da5d534…`);
  - Architecture (72 × 08006 not run, never "passed").
- **GREEN-at-once tests** prove existing behaviour (G-INT, G-CTX, G-SQL, G-PR and most of 7.x). They are **declared**, and each is proven by a planted fault that makes it fail. They are never faked RED.
- **Evidence** continues at 40, with `SHA256SUMS`. `bootstrap/cache/services.php` is restored after every run, and the restore is reported.

## G. Stop conditions
- A Membership, Governance or Identity production change becomes necessary.
- A Step 7 test shows a production defect: stop and report. The fix starts with that failing test, under its own authorisation.
- A planned staging cannot be done without a production seam: report it, and add no seam.
- G-SQL fails on an existing file.
- R5X-7 turns out reachable.
- A business rule is needed that the parent §5 and §9 do not trace.

## H. Carry-over map (evidence 39 §B → this plan), with deviations named
| Carry-over | Where | Deviation from evidence 39's wording (for the Principal's acknowledgment, J-8) |
|---|---|---|
| R53-7 | 6.2 (J-1) | — |
| R5X-7 | 7.1 (C.2 item 9) | resolved as unreachable on PostgreSQL, with the trigger evidence |
| R5X-9 | 7.1, 7.2 (C.2 items 1–8, 10–12) | **"authority-date, then a later day → recorded":** unreachable by construction (C.2 item 14); `authority-boundary` is staged instead, and the later day is staged with window c (item 4). **"The two-connection race (S5R-11)":** the handler race (item 10) is staged; S5R-11 itself is not staged (item 14) |
| PBDIGIT-443 | J-3 | recommended out |
| R5X-1, R5X-2, R53-5 | 8.1 | — |
| R5X-5 | 8.2 (J-4) | — |
| R5X-6 | 8.1 (J-5) | — |
| the unplanted plan faults | 6.1 and 8.3 (C.3 item 4) | — |
| S5R-11 | guide 13 | documented, not staged |

## I. Risks
| Risk | Control |
|---|---|
| a test override leaks into another test | `instance()` per test, removed with `forgetInstance` in `tearDown`; Laravel builds a fresh application per test; the Organisation directory run in full after each slice |
| the boundary hold blocks | NOWAIT on Governance's side; a statement timeout on the holder |
| the fixed-instant clock lies outside the zone history | an instant after 2026-01-10, asserted in the test |
| the full suite's 15 pre-existing failures hide a new one | the comparison by test name, not by count |
| scope creep | J-3; the slice table; the stop conditions |

## J. Decisions for the Principal (DECIDED by D-513, 2026-12-08: J-1 … J-8 all as recommended, option (a))
| # | Question | Options | Recommendation |
|---|---|---|---|
| J-1 | R53-7 | (a) fix the outer catch to classify by chain; (b) a guard test only | **(a)** |
| J-2 | The S-4 refusal staged through the handler | (a) `authority-boundary`; `authority-date` disclosed as unreachable by construction | **(a)** |
| J-3 | PBDIGIT-443 in this plan | (a) out; (b) in (a port or adapter change) | **(a)** |
| J-4 | R5X-5 | (a) the CHECK-safe mapping of all four reasons in the executor; (b) widen the CHECK by migration; (c) pin only | **(a)** |
| J-5 | R5X-6 (facts corrected) | (a) keep and pin, with a plan note; (b′) carry the table reason in the propagated exception | **(a)** |
| J-6 | Review cadence | (a) one independent review per step (6, 7, 8) plus the whole; (b) one per slice | **(a)** |
| **J-7** | The parent §8 item 2 attestation through Governance's command, and item 1's set-up | (a) **out**: the Domain seeding (S5G-4 (a′)) stays, disclosed as a fixture limit; C2 is asserted (C.2 item 8) either way; (b) **in**: 7.2 adds one end-to-end test whose attestation is recorded through `RecordResolutionHandler` (an alternative seeding in the test base) | **(a)**. S5G-4 decided (a′); Governance's command is Governance's own tested path. Recording through it would test Governance, not S-5. C2, built as its precedent builds it (C.2 item 8), shows the S-5 outcome per row as the register states it |
| **J-8** | Acknowledge the deviations of §H (R5X-9 wording, S5R-11) and the two-package case (both interleaved and sequential, single outcomes) | (a) acknowledge as stated; (b) require more | **(a)** |

## K. Progress
- [x] D-512: preparation authorised.
- [x] Rev 1 (`4c57542c0`); independent review ACCEPT WITH CONDITIONS (`baed6b702`).
- [x] Rev 2 (this file): every P678 finding answered (§N).
- [x] A short independent check of Rev 2: READY WITH CORRECTIONS (C678-1 … C678-8).
- [x] Rev 2.1: C678-1 … C678-8 answered (§O).
- [x] The Principal's decisions J-1 … J-8 (all (a)) and the plan's approval: **D-513**.
- [x] Slice 6.1 (the guards): D-514; worktree `88fafd2ff`, evidence 40. G-INT, G-CTX, G-SQL and G-PR are GREEN-at-once, proven by 7 planted faults, including the parent's 3 Boundary faults. Architecture 521, 0 failures (72 × 08006 not run).
- [x] Slice 6.2 (R53-7): D-515; worktree `8af53d6f3`, evidence 41. RED (an `end` after a wrapped lost lock), then GREEN 70/2750; unit 710/4272; Architecture 0 failures; Organisation PG 234/981.
- [x] Step 6: independent review ACCEPT WITH CONDITIONS (`2eddc6049`); D-516: accepted with conditions; slice 6.3, the guard hardening (`41ac5420c`, evidence 42), verified with observations (`e60d8bc94`); D-517: wording corrected and heredoc reading pinned (`e199ffd2e`, `313b2f6fb`, evidence 43); **Step 6 CLOSED (D-517)**. R6-4 goes to slice 8.1.
- [x] Slice 7.1 (PostgreSQL recovery, refusals, C2, R5X-7, personal data): D-518; worktree `ab3809d81`, evidence 44; 10/84; 8 planted faults killed (F71-7 after tightening the R5X-7 assertion: the trigger AND the FK protect the record); Organisation PG 244/1065.
- [x] Slice 7.2 (PostgreSQL concurrency and isolation): D-519; worktree `9800e255c`, evidence 45; 4/39; 4 planted faults killed; Organisation PG 248/1104.
- [x] Step 7: independent review ACCEPT WITH CONDITIONS (`e3a3cafcb`); D-520: accepted with conditions, PBDIGIT-444 opened; slice 7.3 (`1a7fb7a14`, evidence 46) verified with observations (`2ae8b7cd8`); D-521: wording corrected (`4950ff6f0`, evidence 47); **Step 7 CLOSED (D-521)**.
- [x] Slice 8.1 (D-522): the executor's unit gaps, test-only (`0620853af`, evidence 48); 8 faults killed, incl. the Step 6 review's X2/X4. Review ACCEPT WITH CONDITIONS (`518ac38a4`); D-523: fix-up 8.1b (`e106a63e8`, `c32c5a4e4`, evidence 49), checked (`b07885f9c`); D-524: touch-up (`210269442`, evidence 50). **Slice 8.1 CLOSED (D-524).**
- [x] Slice 8.2 (D-525): R5X-5, `ImportRowExecutor::storableReason`, production, test-first (`c7f2b109b`, evidence 51); review ACCEPT WITH CONDITIONS (`2c013365f`); D-526: fix-up 8.2b (`626033fb7`, evidence 52). **Slice 8.2 CLOSED (D-526).**
- [x] Slice 8.3 (D-527; D-528 after the F83-P1 stop-and-report): the Step 8 close-out (`1ba88c425`, evidence 53, the readiness matrix evidence 54). R82-6 met; 11 faults planted (F83-P1 survived → new S-3 test → killed); regression identical to the baselines. **Correction (evidence 53 §D):** item 4's "no planting record" was wrong for the fp recompute (evidence 10 F1/F2) and the unlock (evidence 11 O4/O5); GB-4 is evidence 20 G4.
- [x] The independent review of Step 8 and of Steps 6–8 (`93c6c4249`): ACCEPT WITH CONDITIONS / READY WITH CONDITIONS. D-529: fix-up 8.3b (`f756a7732`, evidence 55): the Organisation PG directory 249/1120; the full-suite overclaim corrected; R8-2 data sets; Membership re-baselined. **Step 8 CLOSED (D-529). Steps 6–8 complete.** Limits carried to Step 9: PBDIGIT-444, PBDIGIT-443, the evidence 54 deviations, R5X-6, the two reason spellings, R8-9.

## L. Next actions
1. Steps 6–8 COMPLETE (D-529). Step 9: the review GO (D-530); the independent review ACCEPT WITH CONDITIONS (`12fb5fc29`); conditions recorded (evidence 57); **S-5 ACCEPTED for development and test with named limits (D-531)**. **Merged locally (D-532, `b27fb50c8`) and verified on the merge commit (evidence 58)**: Organisation unit 731, Architecture 72 identical, Organisation PG 249/1120, full suite 815/15 identical. **S-5 COMPLETE** (dev/test; no push). This plan is closed.

## M. Traceability
- **Decisions:** D-455, D-457, D-474 (clarification 3), D-489 (S5G-4), D-491, D-498, D-501, D-503, D-506, D-509, D-511, D-512.
- **Records:** evidence 38, 39; the whole-step review `7a70a9e1e`; the plan review `baed6b702`.
- **Backlog:** PBDIGIT-432, PBDIGIT-443.
- **Story:** PBDIGIT-433.
- **Plans:** the parent plan Rev 2.1 §6.2, §6.6, §8, §11a, §13; the Step 5 plan Rev 1.4.1 (line 509: option (b) left to parent step 7, answered by J-7).

## N. Traceability of the Rev 1 review (P678-1 … P678-19)
| Finding | Severity | Answer in Rev 2 |
|---|---|---|
| P678-1 the clock | MAJOR | C.2 item 4: `OrganisationClock` fixed-instant override; "existing fixture" removed |
| P678-2 window d | MAJOR | C.2 item 5 restated per the parent §6.2; "committed, then thrown" named as a different case, out |
| P678-3 parent items 1–2 | MAJOR | C.2 item 8 (C2); J-7 (Governance command, set-up); §B gaps |
| P678-4 planted faults | MAJOR | C.3 item 4 reconciliation table; both Boundary faults planted in 6.1 |
| P678-5 J-5 facts | MAJOR | C.3 item 3 facts corrected; options (a)/(b′) restated |
| P678-6 G-SQL | MINOR | C.1 item 3: literals only, catalog allow-list, CTEs, `->table(` |
| P678-7 G-CTX | MINOR | C.1 item 2: all Domain and Application; two Shared value objects; group `use` |
| P678-8 G-INT | MINOR | C.1 item 1: commands, lifecycle and answer type added; no provider exemption; routes/config not duplicated |
| P678-9 `PersonReferences` | MINOR | §B gap 4; C.1 item 4 G-PR |
| P678-10 the R5X-5 mapping | MINOR | C.3 item 2: all four reasons, the rule, the RED |
| P678-11 two packages | MINOR | C.2 item 11 (interleaved and sequential; single outcomes); J-8 |
| P678-12 personal data | MINOR | C.2 item 13: whole chain, logs |
| P678-13 deviations | MINOR | C.2 item 14; §H column; J-8 |
| P678-14 windows a and b | MINOR | C.2 items 1–2 |
| P678-15 the EKS record | OBSERVATION | header: copied unedited |
| P678-16 `forgetInstance` | OBSERVATION | C.2 technique; §I |
| P678-17 §E vs §D | OBSERVATION | §D rules; §E; §G |
| P678-18 the routed connection | OBSERVATION | C.3 item 4 |
| P678-19 the Step 9 matrix | OBSERVATION | C.3 item 6 |

## O. Traceability of the Rev 2 check (C678-1 … C678-8)
| Finding | Severity | Answer in Rev 2.1 |
|---|---|---|
| C678-1 the C2 in-force claim | MAJOR | C.2 item 8: expected answer per row (r-001 in force; r-002 lapsed on its term; r-003 covered, never in force, D-390); §A and J-7 reworded |
| C678-2 the C2 construction | MINOR | C.2 item 8: built as the precedent builds it, stubs disclosed; keys `memberIdIfNew`; τ from a first call |
| C678-3 window b's outcome | MINOR | C.2 item 2: `issued`, same R by Identity's idempotence |
| C678-4 the interleaving | MINOR | C.2 item 11(a): package 1's r-002 gets S-3's refusal; the order fixed; a one-shot decorator, no recursion |
| C678-5 the G-SQL CTE rule | MINOR | C.1 item 3: CTEs declared in any literal of the same file |
| C678-6 the line references | OBSERVATION | C.3 item 3 corrected |
| C678-7 one-shot decorators; the later day | OBSERVATION | C.2 technique: one-shot and targeted; no fresh intent on the later day; log capture |
| C678-8 the stop rule's scope | OBSERVATION | §D: production and test paths only |
| P678-4 (open part) | — | C.3 item 4: an evidence id, or "no planting record → planted in 8.3", for every row |
