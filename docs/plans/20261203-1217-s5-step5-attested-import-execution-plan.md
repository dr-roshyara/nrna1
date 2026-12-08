# S-5 Step 5: attested import execution, write-ahead intents and the cumulative report, tactical plan (APPROVED Rev 1.4.1, D-491)

**Story:** PBDIGIT-433 · **Authority:** D-488 (Rev 1, plan only); **D-489** (the gates S5G-1 … S5G-9 and Q-A … Q-E decided; Rev 1.1 authorised, text only); **the Principal, 2026-12-03** (Rev 1.2 authorised, text only, answering F11-1 … F11-10; the extra Step 4 test edits fall under S5G-7, not Q-A); **D-490** (Rev 1.3 authorised, text only, answering F12-1 … F12-8); **the Principal, 2026-12-03** (Rev 1.4 authorised, text only, answering F13-1 … F13-7; to be recorded as D-491); Rev 1.4.1 (text only, F14-1, F14-2) · **Status:** **APPROVED Rev 1.4.1 (D-491, 2026-12-03). Slice 5.1 ONLY is authorised for implementation** (test-first; it commits its own files). Slices 5.2–5.6, Steps 6–9, production migration, merge, push and deployment are **not** authorised; each later slice needs its own go · **Parent plan:** `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` (Rev 2.1, D-457) §5.1, §6.1 "Changed since attestation", §6.2, §6.4, §6.5, §6.6, §6.7, §6.8, §7, §8, §10, §11, §11a, §13 step 5 · **Previous step:** Step 4 plan `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` (Rev 2.3, D-473); Step 4 accepted and closed (D-487) · **Branch:** `organisation/s5-thin-import-coordinator` (`../nrna1-s5`, HEAD **`674c1e241`**, clean; Rev 1 cited `1e022413d`, and the difference is two developer-guide files only, no code; S5R-14).

Engineering briefing: 7c917ffb2b8b447c87d9c809441756e8 (refused, MISSING_PACKAGE; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Application/Import/ImportRowExecutor.php --path app/Contexts/Organisation/Application/Import/ExecuteAttestedImportHandler.php --task "S-5 Step 5 plan: attested import execution, write-ahead intents, cumulative report")

The refusal is expected: no knowledge package exists for the Organisation context. No architectural answer is taken from EKS. Every design answer below comes from the governing records: the parent plan (D-457), the Step 4 plan (D-473), and decisions D-387 … D-488.

**EKS contribution record (unedited):**

> - **Contribution:** refusal `7c917ffb2b8b447c87d9c809441756e8` at repository commit `39e6bfa892e3756933a6352cf41674bca8cb4d6d`
> - **Delivery status:** refusal, reason `MISSING_PACKAGE`: nothing was supplied
> - **Scope:** 1 candidate context(s) named
> - **Sources:** package files `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`
>
> This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

**EKS hook reminder received (EKS-117), verbatim, when this file was written:** "Briefing 7c917ffb2b8b447c87d9c809441756e8 was a refusal (MISSING_PACKAGE). The plan must report the refusal and must not invent architectural answers for that scope." This plan reports the refusal above and takes its answers from the governing records only.

## Revision history
- **Rev 1** (`4faea2cce`): the first candidate, drafted under D-488. It carries the Step 4 review's Q8 list (D-486) and D-486 O-1 and O-4, mapped in §A.
- **Independent review of Rev 1:** `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-plan-independent-review.md` (`f26c26271`): **ACCEPT WITH CONDITIONS**; no BLOCKER; MAJOR S5R-1, S5R-2; MINOR S5R-3 … S5R-10; observations S5R-11 … S5R-16.
- **D-489** (`212daa2bf`): the Principal accepted every recommendation. S5G-2 = (c); G3 superseded for Step 5 (Q-A); D-486 O-2 closed as historical (Q-B); Rev 1.1 authorised, text only (Q-D).
- **Rev 1.1** (`b4754f0cb`): answers S5R-1 … S5R-16 and records D-489. **Changes:** the header, the revision history, §A, §B, §C.1–§C.6, §D, §E, §F, §G, §H, §I, §J, §K, the Progress and Next actions, and the new §M traceability table. **Unchanged design:** the same-lock handover, the write-ahead protocol, the parent mapping tables, fail-closed exceptions, context ownership, the slice order and the risk tier. **No new business rule.** The closed reason sets (§C.7) and the named wrapper exception (§C.2) are design detail asked for by S5R-5 and S5R-8, and are disclosed for the check.
- **Focused check of Rev 1.1:** `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-plan-rev1-1-focused-check.md` (`41f8ff71e`): **ACCEPT WITH CORRECTIONS**; MAJOR F11-1; MINOR F11-2 … F11-7; observations F11-8 … F11-10.
- **The Principal's decision (2026-12-03):** Rev 1.2 is authorised, text only. The additional Step 4 test and helper edits **fall under S5G-7** (a complete affected-file list) and **do not extend Q-A**; Q-A remains the decision superseding G3. (Not yet a numbered register row.)
- **Rev 1.2:** answers F11-1 … F11-10 (§N). **Changes:** the header, the revision history, §B, §C.1, §C.2, §C.5, §C.6, §C.7, §D, §E, §F, §G, §H, §J, the risk table, the Progress, Next actions and §M S5R-1, and the new §N. **Unchanged:** every D-489 decision, the design, the slice order and the risk tier. **No new business rule and no new reason vocabulary:** the `reason` CHECK (F11-7) constrains the format of S-4's existing strings only.
- **Focused check of Rev 1.2:** `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-plan-rev1-2-focused-check.md`: **ACCEPT WITH CORRECTIONS**; MINOR F12-1 … F12-5; observations F12-6 … F12-8.
- **D-490:** the Principal accepted the broader `outcome-unknown` trigger and the one `end(failed, own-store-failure)` attempt after a failed final end, and authorised Rev 1.3 (text only).
- **Rev 1.3** (`fbe0c1c84`): answers F12-1 … F12-8 (§O). **Changes:** the header, the revision history, §B, §C.2, §C.6, §C.7, §D, §E, §F, §G, §H 5.4, §J, the risk table, the Progress and the new §O. **No new reason value, no new vocabulary, no change of business scope.**
- **Focused check of Rev 1.3:** `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-plan-rev1-3-focused-check.md` (`48b3e7deb`): **ACCEPT WITH CORRECTIONS**; MINOR F13-1, F13-2; observations F13-3 … F13-7.
- **The Principal (2026-12-03):** accepted the new `ImportLockLost` for a lock lost in **any** `end(failed)` attempt, with the original as `previous` and **the secondary lock-loss message carried in the new message**; Rev 1.4 authorised, text only.
- **Rev 1.4** (`8d3621564`): answers F13-1 … F13-7 (§P).
- **Short check of Rev 1.4:** `docs/publicdigit/architecture/reviews/2026-12-03-pbdigit433-s5-step5-plan-rev1-4-short-check.md`: **ACCEPT WITH CORRECTIONS**; F14-1 (MINOR, text), F14-2 (OBSERVATION); mechanism compatible with the existing types.
- **Rev 1.4.1** (this): F14-1 and F14-2 only (§P updated). No other substantive change. Text only; the lock-loss rule is now stated once in §C.2 item 6 and referenced everywhere else.

## A. Objective, business place and authority
**Objective:** a run of an attested package executes **only the snapshot's Importable rows**. For each row it creates the S-3 person record, Identity's reference and the S-4 attested membership. It does so idempotently and crash-safely, under the session lock taken in Step 4. It ends with a truthful run state and a cumulative per-row report.

**Business place:** this is the step where a party's attested register first becomes members (D-387, D-388). Without it, the minimum journey Membership → Newsletter → root Forum (D-423) has no audience. **Synthetic data only** (§11a E). There is no production entry point (D-455).

**Strategic DDD (unchanged from the parent §4):**
- **Owner:** Organisation owns the coordinator.
- **Other contexts:**
  - Membership is called through S-4's published command and owns the membership truth (D-103, D-440 (1));
  - Identity is reached only through S-3 (`IssuePersonReference`);
  - Governance's authority (C-2) is evaluated **inside S-4**, never by S-5.
- **Published language:** D-457 Q-S5-13 (i).
- **No ownership change and no context-map change.**

**Q8 items (D-486, D-488) and where this plan answers them:**

| Item | Answered in |
|---|---|
| O-2 of D-483: `handle()` drops `LockedRun::$release` | §C.5, gate **S5G-3** |
| G6 fixture redecision: C-2 depends on how the competence evaluation was produced | §G "Fixture", gate **S5G-4** |
| S4R-12: run inputs are not readable through the port | §C.6: the report takes each row's citation and importer from its **intent**, never from the run; no run-store change |
| Same-lock handover: extend the private pre-check path, do not wrap it; first write `open(Running, inputs)` through `protect`; `ImportLockLost` → nothing executes | §C.1, §E |
| `today` per intent (Q-S5-6 (d)) | §C.3, gate **S5G-2: decided (c) by D-489** |
| "Found is not authority" / C-2 | §C.4: S-4's authority answers are mapped per the parent §6.2 table; S-5 never decides authority |
| D-486 O-4: C-1 Found with GB-4 None is not a genuine conflict | §C.6: report wording only; the stored reason stays `conflicting-attestations` (Step 4's accepted contract) |
| D-486 O-1: full hashes from Step 5 on | gate **S5G-8** |
| Carried: PBDIGIT-439, S5S3-13, assertion-count variance, the repeated id pattern | §J "Carried, not implemented" |
| D-486 O-2 (stale header and date texts in Step 4 records) | **closed as historical by D-489 Q-B**; not rewritten |
| D-486 O-3 (the concurrent case is same-session) | §J "Carried" → parent step 7 |

**Not in Step 5 (parent §13 steps 6–9):**
- the remaining tripwires beyond those Step 5's own files need (§H, gate **S5G-6**);
- the full PostgreSQL end-to-end programme: the two-connection race, two packages with one number, crash recovery, a retry on a later day end to end, and two-organisation isolation end to end (parent §8 items 3–6);
- the full planted-fault and regression close-out of the story; the story's independent implementation review; merge.

## B. Current state (verified read-only, 2026-12-03, worktree `674c1e241`; code identical to `1e022413d`)
- **`ExecuteAttestedImportHandler::handle`** (worktree `app/Contexts/Organisation/Application/Import/ExecuteAttestedImportHandler.php`):
  - it calls `underLock(organisation, package, fn => preCheck(...))`;
  - it returns `PreCheckResult`;
  - it drops `$locked->release` (O-2);
  - on a pass it opens **no** run (G3).
- **`ImportRunLifecycle`:**
  - `underLock` marks stale runs, runs the body and always releases;
  - `open(lease, Running|Refused, reason, RunInputs)` goes through `protect`;
  - `end(lease, run, to, reason)` is a compare-and-set from `running` through `protect`.
- **`ImportRunRecord`** carries `runId, package, state, reason`, without inputs (S4R-12).
- **Built and not yet used:**
  - `ImportIdentifiers` (the S-3 recording key, `memberIdIfNew`, `factId` and the S-4 idempotency key; `S5_IMPORT_NS_V1` fixed);
  - `RegisterValidation::validate(package, holdings)` and `PersonRecordNumberHoldings` (Step 3.4);
  - `FailureClassifier` / `SqlStateFailureClassifier` (the transient allow-list, Step 3.3);
  - `ValidationSnapshot::importableRows()`.
- **S-3** (Organisation's own People):
  - `RecordPerson(organisation, recordingKey, name, memberNumber, contactEmail, importPackage, importRow)`;
  - `IssuePersonReference(organisation, entry)`;
  - `PersonCommandResult(outcome, entry, personRef)`.
- **S-4** (Membership):
  - `RecordAttestedMembership(tenantId, personRef, memberIdIfNew, factId, effectiveAt, recordingDate, initialTermUntil, initialTermUnlimited, citation: AttestedCitation, importer, note, idempotencyKey)`;
  - its `fingerprint()` covers every field except the key, **including `recordingDate` and `importer`**;
  - `CommandOutcome` carries `isAppended()`, `domainRefusal()`, `applicationRefusal()` and `authorityReason()`;
  - S-4 must not run inside a transaction (its own docblock; review S4-7).
- **The architecture guards today:**
  - `published-language.json` has no Membership S-4 entry yet, only `Membership\Domain\Member\MemberId`;
  - `MembershipAttestedRecordingCallerTest` admits only the S-4 handler and `MembershipServiceProvider`;
  - `OrganisationPersonRecordCallerTest` admits only the S-3 handlers.
- **The precedent for C-2 on PostgreSQL:** `tests/Feature/Contexts/Membership/Organisational/GovernanceAttestedMembershipAuthorityTest.php` establishes an organ through Governance's `EstablishOrganHandler` and seeds the attestation with `seedAttestation(…, CompetenceEvaluation::workedOut(…), …)`. It then asks the **real** `AttestedMembershipAuthorityCheck`. **But it builds the S-4 handler by hand over the default connection** (`new RecordAttestedMembershipHandler(new PostgresMemberRepository(DB::connection(), …), …)`, line 91, after inserting an `organisations` row on the default database, line 90). S-4's container wiring uses `RoutedMemberRepository` (`MembershipServiceProvider.php:121-122`) and a contextual authority binding (:138-145).
  - **Evidence of the routed path (F11-5, corrected):** `tests/Feature/Contexts/Platform/MembershipThroughRoutingTest.php:618-628` (PBDIGIT-429, `68ffd42f4`) already runs `RecordAttestedMembershipHandler` on PostgreSQL over the routed `MemberRepositoryPort` (`app(MemberRepositoryPort::class)`, asserted routed at :178), with a `FakeAuthority` and a hand-built handler, in the `MembershipPostgresTestCase` harness.
  - **Not yet run:** the **container-resolved** S-4 handler with the **real C-2 contextual binding**, in the Organisation import harness. That is what slice 5.2 adds (S5R-10). Rev 1.1's "S-4's routed path has not yet run on PostgreSQL" was too strong.
- **The Step 4 fixture already does most of (a′):** `AttestationReadsPostgresTestCase.php:79` establishes the organ through `EstablishOrganHandler`, and `:104` seeds with `CompetenceEvaluation::workedOut`. The organ-establishment doubles `StubRecordingAuthority` and `InMemoryUnitsAsAt` come from `GovernancePostgresTestCase.php:84-88`.
- **The Step 4 tests a pass reaches** (they assert G3 or a pass that no longer ends at the pre-check):
  - unit `ExecuteAttestedImportHandlerTest.php`: `test_a_pass_reads_today_exactly_once_and_opens_no_run` (:273-283), `test_r42_5_the_date_check_is_given_the_c1_part_and_the_pass_carries_that_very_instance` (:309-323) and **`test_stale_runs_are_marked_first_and_reported` (:391-398; F11-1)**, which uses the passing `setUp` defaults with `stale = 2`;
  - PostgreSQL `ExecuteAttestedImportPostgresTest.php`: `test_an_attested_package_in_effect_passes_and_leaves_no_run` (:103-115) and `test_a_stale_running_run_is_interrupted_first` (:239-…, it reaches a pass at :247).

  **The other 16 unit and 11 PostgreSQL tests** end at a refusal, `run-in-progress` or `package-unknown`, or throw. **Their test bodies stay unchanged, except the closure return types inside two PostgreSQL test bodies (`:159` in `test_a_busy_knowledge_boundary…`, `:233` in `test_a_concurrent_attempt…`; F12-2); the shared helpers they use are edited** (F11-1, corrected): `PreCheckResult` is `final readonly`, so once `handle()` returns `ImportExecutionResult` every `PreCheckResult` type hint becomes a `TypeError` under `strict_types`.
- **The helper and type-hint edits (F11-1; S5G-7, not Q-A), by file and line at `674c1e241`:**
  - unit `ExecuteAttestedImportHandlerTest.php`:
    - `:26` the `use …\PreCheckResult` import → `ImportExecutionResult`;
    - `:127-131` `handler()` → also constructs the handler's new dependencies (the executor, as a test double, and any binding §C.1 adds), because the handler's constructor (`ExecuteAttestedImportHandler.php:39-45`) gains them;
    - `:134` `assertRefusedAndRecorded(PreCheckResult $result, …)` → `ImportExecutionResult` (8 call sites; their bodies unchanged);
  - PostgreSQL `ExecuteAttestedImportPostgresTest.php`:
    - `:14` the import;
    - `:62` `execute(…): PreCheckResult` → `ImportExecutionResult`;
    - `:93` `assertOneRefusedRun(PreCheckResult $result, …)`;
    - `:159` `fn (): PreCheckResult => …` (inside the body of the test at :154, not a helper; F12-2);
    - `:233` `fn (ImportLease $lease): PreCheckResult => …` (inside the body of the test at :227, not a helper; F12-2).
  - Any edit beyond this list found at RED is a stop-and-report.
- **S-4 on an identical resend:** `DecideAndAppend.php:59-61, 139-149` checks the idempotency key first and returns `CommandOutcome::ofAppended` with the **original** `Appended`. There is no separate "already applied" outcome (S5R-12).
- **S-3/Identity step b** can also return `invalid-input` (`IssuePersonReferenceHandler.php:24-25`), which the parent's step-b table does not list (S5R-13).
- **The run reason CHECK:** `org_import_runs_reason` requires `^[a-z][a-z0-9-]{0,63}$` (migration 500400). Every run-failure reason in §C.7 fits it.
- **Organisation migrations:**
  - the latest is `2026_12_02_500500_add_run_inputs_to_organisation_import_runs.php`;
  - the import tables carry `organisation_id`;
  - `org_import_recorded_once()` makes packages and rows append-only.

## C. Domain and application design
### C.1 Same-lock handover (the handler)
`handle()` keeps one `underLock` call. Its private body continues **after** a pass, in the same closure; it is not wrapped from outside:

```
underLock(O, P, function (lease) {
    pre = preCheck(lease, command)          // Step 4, unchanged: refusals are recorded and returned as now
    if (!pre.isPassed()) return ImportExecutionResult::fromPreCheck(pre)
    run = lifecycle.open(lease, Running, null, command.inputs)   // first write; protect() re-proves the lock
    return executor.execute(lease, run, pre.stored, pre.attested, pre.today, command.inputs)
})
```

- `ImportLockLost` from `open(Running)` propagates, and **nothing executes**. The lock is released by `underLock`'s `finally`.
- **Carrying the stored package (S5R-9):** `PreCheckResult::passed()` gains the `StoredSubmission` that `preCheck()` read, as a third value of the pass (`pre.stored`). There is **no second `find`** and no array.
  - **`PreCheckResult` is an edited accepted file (S5G-7).** Its docblock **lines 19-20** are corrected (F11-9):
    - line 19's "`pre-checks-passed(attested, today)`" → `pre-checks-passed(attested, today, stored)`, and "**no run is opened** (G3)" → the pass is followed by `open(Running)` in the same lock (G3 superseded for Step 5, Q-A);
    - line 20's "`today` serves the date checks only (Step 5 captures its own, Q-S5-6 (d))" → D-489's reading: the pass's `today` is the run's single `today`, passed explicitly to execution.
    - The `passed()` factory's signature gains the `StoredSubmission`.
- **G3 superseded for Step 5 (D-489 Q-A):** a pass opens a `running` run through `protect` **before any row**. D-473 and the Step 4 evidence are not rewritten.
  - The Step 4 tests a pass reaches (§B) change in slice 5.4. **Attribution (F11-8):** Q-A covers the two G3 assertions it names (unit :273-279, PostgreSQL :104-111); the other changes are S5G-7's complete list:
    - **unit `test_a_pass_reads_today_exactly_once_and_opens_no_run`** → asserts that `today` is still read exactly once and that exactly one `running` run is opened before the executor is called;
    - **unit `test_r42_5_the_date_check_is_given_the_c1_part_and_the_pass_carries_that_very_instance`** → asserts that the executor receives that very `AttestedPart` instance;
    - **PostgreSQL `test_an_attested_package_in_effect_passes_and_leaves_no_run`** → renamed `…_passes_and_runs_to_completion`; asserts one run, `completed`, and the rows' results;
    - **PostgreSQL `test_a_stale_running_run_is_interrupted_first`** → keeps its `interrupted` assertion and accepts the new run's execution (S5G-7);
    - **unit `test_stale_runs_are_marked_first_and_reported`** (F11-1; S5G-7) → **body unchanged**: it still asserts `interrupted = 2` and that the first protected write is the stale marking. It needs only the executor double from the edited `handler()` helper.
  - Beyond these, only the helper and type-hint edits listed in §B change (S5G-7). Any further edit found at RED is a stop-and-report, not a silent change.

### C.2 The executor (`ImportRowExecutor`, Application)
This is the one class that names S-3 and the recorder port. Its order is:
1. **Re-validate once per run** (parent §6.1 "Changed since attestation"):
   - read the holdings with `NumberHoldings::of(O, P)`, then run `RegisterValidation::validate(P, holdings)`;
   - for each of V's Importable rows **whose latest result is not final** (F11-9) and that is **no longer Importable**, record the final result `changed-since-attestation` and do not execute it. A row already final is never re-judged;
   - **except a row that has a kept intent (S5R-3):** it is never reclassified. It proceeds straight to step c (resend the kept intent), because S-4 may already have appended its fact (crash window c). After an append the intent stays frozen for good (parent §6.2);
   - own-record recognition (rule 7) keeps a re-run from misclassifying its own earlier work;
   - **a row never becomes Importable here;**
   - the holdings are read **once per run** (S5R-16). A number taken mid-run by another package is caught at step a by S-3 (`member-number-held-by-another-record` → `changed-since-attestation`, `RecordPersonHandler.php:65`).
2. **Iterate only V's Importable row ids** whose latest result is not final, in V's order.
3. **Per row, steps a, b, c0, c and d** exactly as the parent §6.2 specifies:
   - **a** `RecordPerson` with `ImportIdentifiers::personRecordingKey()`, the row's member number, name and contact, and `importPackage = P`, `importRow = row` (contacts only at creation, §6.5);
   - **b** `IssuePersonReference(E)` when R is null;
   - **c0** freeze the intent (§C.3) if the row has no unreleased intent;
   - **c** send exactly the stored intent through `AttestedMembershipRecorder`, after asserting that the stored S-4 fingerprint equals the rebuilt command's (a mismatch → run `failed (integrity)`);
   - **d** write the row result.
4. **The mapping tables** are those of the parent §6.2, **unchanged and exhaustive**: S-3 step a, S-3/Identity step b, S-4 domain refusals and S-4 application refusals. They are pinned per row by tests. An unlisted value fails the run (S5V-6).
   - **Step b `invalid-input` (S5R-13):** `IssuePersonReferenceHandler.php:24-25` can return it, and the parent table does not list it. It falls under "an unlisted value fails the run" as run `failed (integrity)`, and **a test pins it** in slice 5.3. This is not a new rule: §5 validated the input, so `invalid-input` here is an integrity failure, like step a's.
5. **The exception policy** follows the parent §6.2 (S5V-1). Any exception fails the run and propagates, except the transient allow-list. That list is decided by the existing `FailureClassifier` and is never re-implemented. **It applies only to the external calls** (S-3 at a, S-3/Identity at b, S-4 at c): a transient error there makes the row wait, and the run continues.
   - **Own-store reads and writes fail the run (S5R-6; F11-3; parent §6.2 (d)):** a failure of any own-store operation is never a waiting row, even if the classifier labels it transient. That covers the writes (an intent at c0, a result at d, the release) **and the reads** (`keptIntent`, `latestResults`, the re-read after `freeze`, and the once-per-run holdings re-validation read). The run ends `failed (own-store-failure)` where `end` is still possible, and the exception propagates.
   - **The lock is proven again after every transient error (S5R-6):** before the next external call, the executor runs a no-op `ImportLock::protect($lease, fn () => null)`. A class-`08` error can mean the session, and with it the lock, is gone. If the proof fails, `ImportLockLost` propagates and no further S-3 or S-4 call is made. Idempotency would keep a lockless continuation correct, but the guard must not rest on it.
6. **The run's end:**
   - every Importable row final → `completed`;
   - any row waiting → `completed-with-waiting`. **An `outcome-unknown` row (§C.6) can remain after a run that ends normally (F12-1):** parent §6.2 runs step a for every non-final row, and step b when R is null, before c. So a row with a kept intent from an earlier, interrupted run can wait at a or b (e.g. S-3 `store-unavailable`) without its kept intent being resent; the waiting result carries no `intent_id`, and the row stays `outcome-unknown` until a later run resends the intent. **That holds for waiting results (F13-5).** A *final* result at a or b on a kept-intent row would leave the row `outcome-unknown` for good. Inspection of `RecordPersonHandler.php`:59-63 indicates this is not reachable: S-3 looks the recording key up first and answers `already-recorded` for a person this row already recorded, and a kept intent implies step a succeeded before. This rests on that code only; a removed or renumbered person record between runs was not examined;
   - a failure → `failed (<reason>)`, with the reason from the closed set of §C.7.

   The end is made through `lifecycle.end`, a compare-and-set `WHERE state = 'running'`. **A lost CAS means the run is no longer `running` (S5R-5)**, for example because another process marked it `interrupted` after this one lost its lock. While `protect` proves the lock before the update, this is not expected to be reachable. It is still reported as `executed(…, ended: false)` and never assumed. (Rev 1's "the run is later marked `interrupted`" was wrong: a run that lost the CAS is already not `running`.)
   - **Lock lost (`ImportLockLost`, `FailureClass::LockLost`): no `end` is attempted** (it would need the lock), and **no other state transition is ever attempted after a lost lock** (F11-6). The exception propagates, and a later run marks this one `interrupted`.
   - **The final `end(completed | completed-with-waiting)` itself fails (F11-6):**
     - if it throws `ImportLockLost`: the lost-lock rule above applies (no further transition, propagate);
     - if it throws any other exception (an own-store write failure of the run row): the executor attempts **one** `end(failed, own-store-failure)` (accepted by D-490). Then:
       - it succeeds → the original exception propagates;
       - **it loses its compare-and-set** (the run is already not `running`) → the original exception propagates, and no further transition is attempted (F12-6 (a));
       - **it throws `ImportLockLost`** → the lock-loss rule below applies (F12-6 (b));
       - it throws anything else → `ImportRunEndFailed` (below) carries both;
     - a lost CAS on the final end is reported (`ended: false`), as above, and is not an exception.
     - **THE LOCK-LOSS RULE, governing every `end(failed)` attempt in this plan, the generic one below included (F12-6 (b); F13-1; the Principal, 2026-12-03):** if any `end(failed)` attempt throws `ImportLockLost`, the executor throws a **new `ImportLockLost`** whose message records that the lock was lost while recording a failure **and carries the secondary `ImportLockLost`'s own message** (F13-3), and whose `getPrevious()` is the **original** exception. A lost lock is therefore never reported as an ordinary store failure or wrapped in `ImportRunEndFailed`; the original is kept; and no further transition is attempted.
       - **Compatibility, checked against the existing types:** `ImportLockLost` is `final class … extends \RuntimeException` with no constructor of its own (`Ports/ImportLockLost.php`), so `new ImportLockLost($message, 0, $original)` is valid. That form is already used at `PostgresSessionImportLock.php`:76 and :85. `SqlStateFailureClassifier.php`:27-31 looks for `ImportLockLost` anywhere in the chain first, so the new exception classifies as `LockLost`. **No new type and no new vocabulary.**
       - **What is not kept:** the secondary exception's own `previous` chain (e.g. a class-08 cause). Only its message is carried; this is the accepted diagnostic.
     - Executor tests pin each case: the final end's lock loss, its other failure with the second attempt succeeding, losing its CAS, losing the lock, or throwing otherwise.
   - **Any other failing exception:** the executor attempts `end(failed, <reason>)`. Then:
     - if the end succeeds or reports a lost CAS, the **original exception propagates unchanged**;
     - if the end throws **`ImportLockLost`** → the lock-loss rule above;
     - if the end throws **anything else**, the executor throws **`ImportRunEndFailed`** (a new Application exception, `RuntimeException`), whose `getPrevious()` is the **original** exception and whose readonly `endFailure` property is the secondary one. PHP cannot attach a `previous` to an existing exception, so this named wrapper is how both are kept. **`ImportRunEndFailed` never carries a lost lock** (F13-1).

### C.3 Write-ahead intents and the recording date (Q-S5-6 (d); gate S5G-2)
**The intent (Domain `RowIntent`)** holds the full S-4 command in Organisation's language:
- R;
- `memberIdIfNew` and `factId` (`ImportIdentifiers`);
- `effectiveAt` = the row's start date and `initialTermUntil` = the row's term end, both `CalendarDate`/null;
- `recordingDate` (`CalendarDate`) and `initialTermUnlimited = false`;
- the citation: `resolutionRef`, `partRef`, `package`, `packageFingerprint`, `snapshot`, `snapshotFingerprint` and `referenceDate` (ISO), all from the cited `AttestedPart` (R42-5: exactly the part C-1 returned);
- `importer`; `note = null`;
- the idempotency key;
- **`recorderFingerprint`**: S-4's `fingerprint()` of the translated command, computed by the adapter at freeze.

**Its lifecycle (parent §6.2):**
- it is frozen once (first writer wins);
- **only an S-4 refusal releases it**; no exception ever does;
- after an append it stays frozen for good;
- a kept intent's citation and importer govern that row even when a later run cites another, agreeing part or names another importer (S5V-3).

**Where an intent's `recordingDate` comes from: DECIDED by D-489 S5G-2 = (c).** The single `today` established by the pre-check is passed explicitly to execution and used for every new intent created in that run. Kept intents keep their original date on later retries.
- D-457's text is not rewritten.
- The Step 4 plan's §C lines 199 and 233 are read as forbidding only *implicit* reuse. That reading is recorded as a dated entry in the Step 4 plan's "Clarifications after approval" (line 529), not by rewriting those lines.
- `PreCheckResult`'s docblock is corrected in slice 5.4 (§C.1).
- **Disclosed (S5R-15):**
  - "≤ the organisation's today" (D-441 (3)) holds **by construction** (the value is the pre-check's `today`), not by a separate check;
  - a re-established calendar zone could in principle move `today` backwards. An optional assertion at freeze (the intent's date ≤ the pre-check `today`, trivially true under (c)) is not added, because it would test the construction against itself;
  - rows frozen after midnight in a long run carry the previous day, bounded by the run's duration.

The analysis put to the Principal follows, kept for the record:
- **What D-457 approved (parent §6.4, option (d)):** "a row's recording date is the organisation's `today()` at the moment its write-ahead intent is created … **Within one run, `today()` is read once at the pre-check and used for every intent created in that run, so no midnight split occurs within a run.**"
- **What the Step 4 plan says (§C handover item 4, S4R-7, approved by D-473):** "the `today` inside `pre-checks-passed` serves the date checks only … Step 5 captures its own `today()` per intent". S4R-7's concern was that Step 5 might *mistake* the pre-check `today` for the recording date without deciding it.
- **The two approved texts read differently.** The independent review found the conflict apparent, not real: D-457 governs, and D-473 decided nothing about the recording date. The Principal confirmed this reading. The options were:
  - **(a)** a fresh `today()` read at each intent's creation. A run may split at midnight. Each read can fail (a calendar that is unavailable or not established), which needs new row-level waiting mappings. The day used is not the day the date pre-checks proved.
  - **(b)** one fresh read at the start of execution, used for every intent created in that run. No split, but the day used is still not the day the pre-checks proved, and it adds one more failure point after `open(Running)`.
  - **(c) recommended:** the pre-check's `today`, passed explicitly to the executor and frozen into every intent created in that run. This is parent §6.4 to the letter.
    - **The value proven by the date checks is exactly the value recorded:** reference date ≤ today, part effective ≤ today and decision ≤ today (so S-4's `effective_date_after_decision_date` stays unreachable, parent §6.2).
    - There is no new failure mode.
    - It still meets Q-S5-6 (d): the day is frozen per intent, and a refusal releases the intent so that a later run freezes that run's day.
    - **S4R-7 is answered by making the choice explicit**, not by a hidden reuse.
  - **The consequence of (c):** a run spanning midnight records the earlier day for later rows. That day is still ≤ the organisation's today (D-441 (3)) and ≥ the start (D-205 (1)).

### C.4 The recorder port and "found is not authority" (C-2)
- **S-4 on an identical resend (S5R-12):** S-4 checks the idempotency key first and returns `CommandOutcome::ofAppended` with the **original** `Appended` (`DecideAndAppend.php:59-61, 139-149`). The row maps to `recorded`. Rev 1's "already applied" was wrong: there is no such outcome.
- **A concurrent identical send (S5R-11, an observation):** if two processes send the same kept intent concurrently, which can only happen after a lost lock, one may receive `membership_already_recorded` for S-5's own fact. A request-stage domain refusal returns without re-checking the key (`DecideAndAppend.php:67-69`). The row would end `already-recorded`, which is true but less precise. This is carried into guide 12 and the Step 7 plan (the two-connection race), and not changed here.
- **Port** (Application): `AttestedMembershipRecorder`:
  - `fingerprintOf(RowIntent): string`;
  - `record(TenantId, RowIntent): RecorderAnswer`.
- **`RecorderAnswer`** is Organisation-owned. It carries an outcome kind and, where S-4 gave them, the refusal and authority-reason **strings** (Q-S5-13 (i): `RefusalReason` is read only as `->value`).
- **Adapter** (Infrastructure): `MembershipAttestedMembershipRecorder`:
  - it builds `RecordAttestedMembership` and `AttestedCitation`;
  - it converts `CalendarDate` → Membership day with `GovernanceDays::dayOf(y,m,d) − GovernanceDays::dayOf(1970,1,1)` (parent §6.4, D-412), for start, term end, reference date and recording date;
  - it calls the S-4 handler and translates `CommandOutcome`;
  - it never wraps the call in a transaction.
- **C-2:** S-4 evaluates the authority for `record-attested-membership` on the recording date. S-5 only maps the answer by the parent §6.2 table:
  - `not_authorised` + `part-not-yet-in-effect` / `before-decision` → waiting (`authority-date`), and the intent is released;
  - `authority_undetermined` + `boundary-not-closed` → waiting;
  - `basis-not-established` / `competence-undetermined` → final `refused (authority-<reason>)`;
  - `conflicting-attestations` → the run stops `failed (conflicting-attestations)`;
  - `no-such-attestation` / `attestation-does-not-match` / `competence-not-established` → run `failed`.

  **A passed pre-check is never treated as authority.**

### C.5 The result and the release outcome (O-2; gate S5G-3)
- **`ImportExecutionResult`** (Application; not published) replaces `PreCheckResult` as `handle()`'s return. `PreCheckResult` remains, internal to the handler. It carries:
  - the Step 4 outcomes unchanged (`run-in-progress`, `package-unknown`, `refused(reason, run)`), **with `PreCheckResult`'s accessors** (`isRunInProgress`, `isPackageUnknown`, `isRefused`, `refusal`, `run`, `retryable`, `interrupted`), so the 16 unit and 11 PostgreSQL Step 4 tests that end before a pass keep their bodies unchanged, **except the closure return types inside two PostgreSQL test bodies (`:159`, `:233`; F12-2, F13-2)**; the shared helpers and type hints listed in §B change (F11-1);
  - or `executed(run, state, counts per final outcome and per waiting reason, ended: bool)`;
  - plus `interrupted` and **`release: ?LockRelease`**.
- **DECIDED (D-489 S5G-3):** the verified release outcome is surfaced **in the call's result only**:
  - not persisted;
  - not in `ImportReport`;
  - never affecting counts or the run state.

  Rev 1's "and in the report of that call" is withdrawn. A non-`Released` value is phrased as information, never as failure: `NotHeld` = "the lock was lost after the last recorded write"; `SessionEnded` = "release unverified; the session was closed, which frees the lock". Why it never changes the run state:
  - the rows are already committed;
  - an unverified release cannot undo them;
  - PostgreSQL frees a session lock at session end.

  On a throwing body, `underLock` does not return the release (S5S3-6); that stays as it is.

### C.6 The cumulative report (parent §6.8; S4R-12; D-486 O-4)
- **`ImportReport(O, P)`** (Application query; read-only, no lock). For each row of V it gives:
  - the validation outcome;
  - for Importable rows, the **report state** (below), the run that produced the latest result, the reason and E where one exists;
  - **the part its fact cites and the importer, taken through the latest result's `intent_id` (S5R-4), released intents included.** A row whose final result came from an S-4 refusal has only a released intent. A result with no intent (e.g. `changed-since-attestation`, or a step-a/b outcome) shows no citation.

  It also gives counts per report state and per waiting reason, and each run's state and reason.
- **Report states of an Importable row (S5R-4; F11-2), exhaustive, mutually exclusive, and derived only from persisted records.** They are evaluated **in this order**, and the first that applies wins:

  | Order | State | When |
  |---|---|---|
  | 1 | **`outcome-unknown`** | a **kept** intent exists and **the latest result does not reference it** (no result at all, or the latest result belongs to an earlier, released intent or to no intent). The intent was frozen, and S-4 may or may not have appended (crash windows c/d). Read as "outcome unknown, re-run required"; **never** as recorded and never as not recorded. Its citation comes from the kept intent |
  | 2 | `final(<result>)` | the latest result is final (§C.7) |
  | 3 | `waiting(<reason>)` | the latest result is a waiting result |
  | 4 | **`not-yet-attempted`** | no result and no intent |

  - **Why outcome-unknown comes first:** a kept intent newer than the latest result means a send may have happened after that result. The example from the check: the latest result is `waiting(authority-date)` from a released intent I1, and a kept intent I2 has no result after a crash. That row is `outcome-unknown`, not `waiting`.
  - **Every result written at step c or later carries its `intent_id` (F11-2):** `recorded`, `already-recorded`, `held`, the refusals, and **every waiting result at step c** (transient, `concurrent_modification`, `record_time_unavailable`, `authority-date`, `authority-boundary`). **Results at steps a and b, and `changed-since-attestation`, carry no `intent_id`, even when a kept intent exists (F12-1).** By precedence 1, such a row stays `outcome-unknown` while its kept intent has no referencing result.
  - **Tests in slice 5.5:** each state, plus the overlap case above (a waiting result for I1 and a kept I2 without a result → `outcome-unknown`), **and the F12-1 case** (a kept intent, then a later run's waiting result at step a or b with no `intent_id` → `outcome-unknown`).
- **S4R-12:** run-level importer and citation are not shown; `ImportRunRecord` and `runs()` are **unchanged**. Per-row citation comes from intents, which Step 5 owns. A later read need would be a further, disclosed contract change.
- **Truthfulness:** a waiting row is never counted as recorded, and a run with waiting rows is never shown as `completed`.
- **D-486 O-4:** the report's text for a run refused `conflicting-attestations` reads "the cited part is absent from the package's attestation list, or the package's attestations disagree". It does not call this a genuine conflict. **No new reason code:** the stored value is Step 4's accepted contract.
- **Personal data:** the report carries row ids, outcomes, E and references, and **no name or e-mail** (parent §8 item 7).
- **Not in the report:** the lock release (S5G-3, call result only).

### C.7 Closed reason sets (S5R-8)
Domain enums, each pinned by a `cases()` test with its count, so that adding a value fails a test. The string values never change once stored.
- **`RowResult` (final):**
  - `recorded`;
  - `already-recorded`;
  - `held`;
  - `refused-authority-basis-not-established`;
  - `refused-authority-competence-undetermined`;
  - `changed-since-attestation`.
- **`RowWaitingReason`:**

  | Value | Source |
  |---|---|
  | `person-store-unavailable` | S-3 `store-unavailable` at a or b, or an allow-listed database error in an S-3 call |
  | `reference-pending` | b: `identity-unavailable` |
  | `person-concurrent-change` | b: `concurrent-change` |
  | `authority-date` | `not_authorised` + `part-not-yet-in-effect` / `before-decision`; releases the intent |
  | `authority-boundary` | `authority_undetermined` + `boundary-not-closed` |
  | `membership-concurrent-modification` | S-4 `concurrent_modification` |
  | `membership-record-time-unavailable` | S-4 `record_time_unavailable` |
  | `membership-unavailable` | an allow-listed database error in the S-4 call |

- **`RunFailureReason`** (stored in `org_import_runs.reason`; every value matches `^[a-z][a-z0-9-]{0,63}$`):

  | Value | Source |
  |---|---|
  | `integrity` | the fingerprint mismatch; S-3 `invalid-input` (a, b) or `no-such-record` (b); the S-4 domain refusals the parent marks unreachable; `member_not_found`, `valid_time_not_storable`, `own_act_not_applicable`, `declaration_not_found` |
  | `idempotency-key-conflict` | S-4 `idempotency_key_conflict` (S5P-1) |
  | `conflicting-attestations` | S-4 `not_authorised` + `conflicting-attestations` (an attestation appeared mid-run) |
  | `attestation-contradicts-pre-check` | `not_authorised` + `no-such-attestation` / `attestation-does-not-match` / `competence-not-established` |
  | `unlisted-answer` | any S-3, Identity or S-4 outcome, refusal or authority string not in the tables (S5V-6) |
  | `own-store-failure` | any own-store read or write failed, including the holdings re-validation read and the final `end` write (F11-3, F11-6) |
  | `unexpected-exception` | any other non-transient exception (S5V-1), **including one raised inside the import executor's own code**, e.g. a Domain `RowIntent` constructor refusing a value or a programming error (F12-4) |

  **Every reachable failure has a value (F11-3):** a lost lock has none, because no transition follows it (§C.2 item 6). A transient error in an external call is a waiting row, not a run failure. Every other **exception** maps to `own-store-failure` (any own-store read or write) or `unexpected-exception` (anything else, including the executor's own code); outcomes and refusals map through the tables above (F13-6).

These names are design detail inside the parent's tables. They add no business rule. **The mapping is many-to-one, not one-to-one (F11-4):** every parent §6.2 row, and every S5V-1/S5V-6 case, maps to **exactly one** value, but one value can cover several rows. For example, `integrity` covers about 14 parent rows, and `person-store-unavailable` covers S-3's `store-unavailable` at a and b plus an allow-listed database error in an S-3 call.

**Relabelings relative to the parent, disclosed (F11-4):**
- `idempotency-key-conflict` is a separate value for a row the parent labels "run failed (integrity)" (S5P-1). It keeps the cause visible in the run history; it is still an integrity failure in meaning.
- The S-4 outcomes the parent labels "run failed (unreachable)" (`member_not_found`, `valid_time_not_storable`, `own_act_not_applicable`, `declaration_not_found`) are stored as `integrity`.
- Parent step b's `store-unavailable` and `concurrent-change` ("waiting") are named `person-store-unavailable` and `person-concurrent-change`.

None changes a row's treatment (fail, wait or final).

## D. Data and persistence (migration 500600; gate S5G-5)
A new organisation-database migration: `2026_12_04_500600_create_organisation_import_rows.php` (the date part is fixed at RED). Two tables, both keyed by `organisation_id`:

- **`org_import_row_intents`:**
  - one row per frozen intent, holding the fields of §C.3;
  - `run_id` (the run that froze it), `frozen_at`, and `released_at` (null while kept);
  - a **partial unique index** on (organisation_id, package, row_id) WHERE `released_at IS NULL`: at most one kept intent per row;
  - freezing is `INSERT … ON CONFLICT DO NOTHING` followed by a re-read, so the first writer wins (parent §6.2);
  - **a trigger** makes every column immutable except `released_at` going from null to a value once; DELETE and TRUNCATE are refused (precedent `org_import_recorded_once()`, the 500400 run rules).
- **`org_import_row_results`:**
  - **append-only**: (organisation_id, package, row_id, seq, run_id, kind, result, reason, entry, intent_id, recorded_at); `result` is the §C.7 value, and `reason` keeps the refusal or outcome string the step returned where one exists: S-4's refusal and authority strings, and S-3's and Identity's outcome strings (no personal data; constrained by the CHECK below; F12-7);
  - the latest result per row is the highest `seq`;
  - the trigger refuses UPDATE, DELETE and TRUNCATE.

**Constraints, specified (S5R-7, D-489 S5G-5 condition).** They follow the 500300/500400/500500 precedents. Each is pinned by a PostgreSQL test in slice 5.1, by SQLSTATE and constraint or trigger message.
- **Keys:**
  - intents: `PRIMARY KEY (organisation_id, intent_id)`, with `intent_id uuid DEFAULT gen_random_uuid()`, plus `UNIQUE (organisation_id, package, row_id, intent_id)` as the target of the results' composite FK;
  - results: `PRIMARY KEY (organisation_id, package, row_id, seq)`. This is the uniqueness S5R-7 asks for, with `seq integer NOT NULL CHECK (seq >= 1)`.
- **Foreign keys:**
  - intents and results: `(organisation_id, package, row_id)` → `org_import_package_rows (organisation_id, package, row_id)` (the existing `org_import_package_rows_row_unique`);
  - `(organisation_id, run_id)` → `org_import_runs (organisation_id, run_id)` (its PK);
  - results: `(organisation_id, package, row_id, intent_id)` → intents' unique key, so a result can only cite an intent **of the same organisation, package and row**. `intent_id` is NULL for results without an intent.
- **`seq` allocation:** `coalesce(max(seq), 0) + 1` for the (organisation, package, row), inside the same `protect` as the insert. `protect` holds the (O, P) exclusive lock, so no other writer allocates concurrently. The primary key fails closed if that premise is ever broken (an `own-store-failure`, never a silent duplicate).
- **CHECKs:**
  - `result` ∈ the `RowResult` ∪ `RowWaitingReason` values of §C.7, plus a `kind` column (`final` | `waiting`) consistent with it;
  - intents: the fingerprints and citation fingerprints match `^sha256:[0-9a-f]{64}$`;
  - the dates are `date`;
  - `released_at IS NULL OR released_at >= frozen_at`;
  - `initial_term_unlimited = false`;
  - **results' `reason` (F11-7):** `reason IS NULL OR reason ~ '^[a-z][a-z0-9_-]{0,63}$'`. This is a **format** check only: lower-case ASCII, with `_` for S-4's application and domain refusal strings (e.g. `concurrent_modification`) and `-` for authority reasons and S-3 outcomes (e.g. `boundary-not-closed`), bounded at 64 characters. **It adds no vocabulary:** the values are whatever S-4, S-3 and Identity return, already mapped by §C.7. Like the runs' `reason` CHECK (500400), it is written as a standard string in a nowdoc, never an E-string.
- **NOT NULL:** every intent column except `initial_term_until` (null = "no term recorded") and `released_at`; every result column except `reason`, `entry` and `intent_id`.
- **Atomic release and result (S5R-7):** on an S-4 refusal that releases the intent, the **release and the result row are written in one `protect`**: one proven transaction, both or neither.
- **`down()` is forward-only:** it throws, as 500400 and 500500 do ("… is forward-only: import history is never dropped (S-5)").
- **Wording:** the trigger and constraint texts follow the R21-6 rule enforced by `OrganisationMigrationSetTest` (no "FROM <word>" in RAISE texts or comments; the full keyword list); that test runs in slice 5.1.

**Writes:** every intent and result write goes through `ImportLock::protect` (one proven transaction). **S-3, Identity and S-4 calls are never inside `protect` or any transaction** (Governance refuses one, and parent §8 plants the fault "a step wrapped in a transaction").

**Port:** `ImportRowStore`:
- `keptIntent`;
- `freeze` (returns the kept intent, whoever wrote it);
- `releaseWithResult` (a compare-and-set on `released_at IS NULL` and the result, in one protected transaction);
- `appendResult`;
- `latestResults` (each row's latest result with its intent, released or kept, for the report);
- `keptIntents` (for `outcome-unknown`).

It has a Postgres implementation and a routed wrapper, following the precedents `PostgresImportRunStore` and `RoutedImportRunStore`.

**Not verified until RED:** the partial-index, foreign-key, CHECK and trigger behaviour on PostgreSQL 15.19. **Nothing in this plan claims it has been verified.** A contradiction is a stop condition.

## E. Flows
- **Pass, first run:**
  - lock → pre-checks pass → `open(Running)` → re-validate;
  - per Importable row: a → (b) → c0 → c → d;
  - `end(completed | completed-with-waiting)` → release → `executed(…)`.
- **Re-run:** final rows are skipped. A kept intent is resent unchanged, and is never reclassified (S5R-3). S-4 returns the original `Appended` (S5R-12), so the row ends `recorded` with no duplicate E, R, Member or fact.
- **Refusal by S-4:** the intent is released **together with** its result in one `protect` (S5R-7), and the row waits or ends final per the table. The next run freezes a fresh intent with that run's day (§C.3).
- **Exception:**
  - transient (allow-list), in an external call → the row waits; the lock is proven again before the next external call (S5R-6); the run continues;
  - an own-store **read or write** failure, **including the final `end`** → run `failed (own-store-failure)`, as §C.2 items 5 and 6 define (S5R-6; F12-5);
  - `ImportLockLost` → propagated, with no `end` attempt (S5R-5);
  - any other → `end(failed, reason)` attempted, then the original propagates; if the end throws `ImportLockLost` → a new `ImportLockLost` (the lock-loss rule, §C.2 item 6); if it throws anything else → `ImportRunEndFailed` (F13-1).
- **Lock lost mid-run:** `protect` throws `ImportLockLost`, which propagates; nothing further is written. A later run marks this one `interrupted`.

## F. Failure matrix
The parent §6.2 tables and §7 are **adopted unchanged**. Step 5 adds only:

| Case | Treatment |
|---|---|
| stored S-4 fingerprint ≠ the rebuilt command's | run `failed (integrity)`; nothing sent |
| a kept intent whose citation differs from this run's cited part | the kept intent governs (S5V-3); not a failure |
| `freeze` returns another writer's intent | that intent is used (first writer wins) |
| `end` CAS lost | reported in `executed(…, ended: false)`; never assumed (the run is already not `running`) |
| `ImportLockLost` at `open(Running)` | propagates; nothing executes |
| `ImportLockLost` anywhere later | propagates; **no `end` attempt** (S5R-5) |
| `end(failed)` itself throws `ImportLockLost` | a new `ImportLockLost`: previous = the original, message carries the secondary's message; no further transition (F12-6, F13-1) |
| `end(failed)` itself throws anything else | `ImportRunEndFailed`: previous = the original, `endFailure` = the secondary (S5R-5) |
| the second `end(failed, own-store-failure)` loses its CAS | the original propagates; no further transition (F12-6) |
| an exception inside the import executor's own code | run `failed (unexpected-exception)`; propagated (F12-4) |
| an intent, result or release write fails | run `failed (own-store-failure)`; never a waiting row (S5R-6) |
| a transient error in an external call | the row waits; the lock is proven again before the next external call; a lost lock → `ImportLockLost` (S5R-6) |
| a row with a kept intent is no longer Importable at re-validation | not reclassified; resent (S5R-3) |
| step b `invalid-input` | run `failed (integrity)`; pinned (S5R-13) |
| the re-validation read fails | run `failed (own-store-failure)`, even if transient, and the exception propagates (F11-3). No row has started |
| any other own-store read fails | run `failed (own-store-failure)`; propagated (F11-3) |
| the final `end(completed …)` throws `ImportLockLost` | no further transition; propagated (F11-6) |
| the final `end(completed …)` throws anything else | one `end(failed, own-store-failure)` attempted: success or lost CAS → the original propagates; `ImportLockLost` → a new `ImportLockLost`; anything else → `ImportRunEndFailed` (F11-6, F13-1) |
| a row already final at re-validation | not re-judged (F11-9) |

## G. Test-first plan (RED first; GREEN-at-once cases are declared, never faked)
**Unit (Organisation):**
- **`RowIntent`, `RowResult`, `RowWaitingReason`, `RunFailureReason`:** construction; final versus waiting; each closed set pinned by a `cases()` test with its count (S5R-8); every `RunFailureReason` value matches the runs CHECK pattern.
- **Executor:**
  - every row of each §6.2 mapping table, one test each, with the count pinned so that adding a case fails a test;
  - an unlisted refusal or authority string → run `failed`;
  - an exception never releases an intent;
  - a refusal releases the intent, and the next run re-freezes it with that run's day (per S5G-2);
  - the fingerprint is asserted before each resend;
  - kept-intent governance across runs (S5V-3);
  - changed since attestation (and a row never becomes Importable);
  - only Importable rows are executed;
  - final rows are skipped on a re-run;
  - the end states and a lost CAS;
  - the classification for `NotTheRoutedOrganisation`, the append-inside-transaction refusal, an unreadable member log and an unexplained `PersonRecordConflict` → `failed`; a lost-connection `QueryException` in an external call → waiting;
  - **S5R-3:** a row with a kept intent that re-validation would no longer find Importable is resent, never reclassified;
  - **S5R-6, F11-3:** an own-store write failure (c0, d, the release) **or read failure** (`keptIntent`, `latestResults`, the re-read after `freeze`, the holdings read) → `failed (own-store-failure)`, even when the classifier says transient;
  - **F11-6 (F14-1):** the final `end(completed)` throwing `ImportLockLost` → no further transition; throwing anything else → one `end(failed, own-store-failure)`, whose outcome is tested in each case: **success** → the original propagates; **lost CAS** → the original propagates; **`ImportLockLost`** → a new `ImportLockLost` (the lock-loss rule, §C.2 item 6); **any other exception** → `ImportRunEndFailed`. A lost CAS on the final end itself → `ended: false`;
  - **F11-9:** a row already final is not re-judged by re-validation;
  - **S5R-6 (relabelled, F12-8):** after a transient error, the lock proof runs before the next external call, and a failed proof stops all further S-3/S-4 calls;
  - **F12-4:** an exception raised inside the executor's own code → `failed (unexpected-exception)`;
  - **F12-6:** the second `end(failed)` losing its CAS → the original propagates; any `end(failed)` attempt losing the lock → `ImportLockLost` with the original as `previous`, never `ImportRunEndFailed`;
  - **S5R-5:** `ImportLockLost` → no `end` attempt; an `end(failed)` throwing `ImportLockLost` → a new `ImportLockLost` (the lock-loss rule); an `end(failed)` throwing anything else → `ImportRunEndFailed` with previous = the original and `endFailure` = the secondary; a lost CAS → `ended: false` (F13-1);
  - **S5R-13:** step b `invalid-input` → `failed (integrity)`;
  - **S5R-7:** an S-4 refusal writes the release and the result together (a fake store that fails the second write leaves neither).
- **Crash windows (a)–(d):** fault-injecting fakes that throw *after* the delegate commits, including window (c) combined with a later day → `recorded`.
- **Handler:**
  - a pass opens `Running` before any row (G3 superseded, D-489 Q-A);
  - `ImportLockLost` at `open` → no S-3 or S-4 call;
  - the result carries `release` (S5G-3, call result only) and `interrupted`;
  - the executor receives the pre-check's `today` and the C-1 `AttestedPart` instance (S5G-2, R42-5);
  - **the Step 4 tests (S5R-1; F11-1, corrected):** of the 19 unit tests, 3 reach a pass (2 rewritten, 1 body unchanged, §C.1) and 16 keep their bodies; of the 13 PostgreSQL tests, 2 reach a pass and 11 keep their bodies **except the closure return types at `:159` and `:233` inside two of them (F13-2)**. The helpers and type hints listed in §B change in both files. Rev 1's "19 stay green" and Rev 1.1's "17 + 11 unchanged" were both wrong.
- **Adapter:**
  - the translation, exhaustive;
  - the domain-refusal strings pinned against `RefusalReason`'s cases;
  - the day-conversion round trip for 1969-12-31, 1970-01-01, 2000-02-29 and 2026-11-30;
  - the fingerprint is stable for an identical intent and changes with the recording date or the importer;
  - an identical resend maps the original `Appended` to `recorded` (S5R-12).
- **Report:** the four report states **in their precedence order** (F11-2), including **`outcome-unknown`** and **`not-yet-attempted`** (S5R-4), the overlap case (a waiting result for a released intent plus a newer kept intent without a result → `outcome-unknown`), **and the F12-1 case** (a kept intent, then a later run's waiting result at step a or b with no `intent_id` → `outcome-unknown`; F13-4); the citation and importer through the result's `intent_id`, including a released intent; counts; truthfulness; the O-4 wording; no name or e-mail; no lock release.

**PostgreSQL (isolated harness, pinned image, positive isolation gate; the Organisation directory run explicitly):**
- **Row store (5.1):**
  - first writer wins;
  - release CAS, and release + result atomic;
  - the trigger refusals, each pinned to its SQLSTATE and message;
  - every §D constraint: the FKs (a result citing another row's intent is refused), the `seq` primary key, the CHECKs (including the `reason` format CHECK, F11-7: an upper-case or over-long reason is refused, a snake_case and a kebab-case S-4 string are accepted), the NOT NULLs;
  - results append-only;
  - organisation scoping (two organisations);
  - `down()` throws;
  - `OrganisationMigrationSetTest`.
- **Adapter against the real S-4 and Governance (5.2), with S-4 resolved through the container (routed):**
  - appended;
  - the original `Appended` on an identical resend;
  - an authority refusal.
- **One end-to-end pass (5.4):**
  - submit P with Importable, Held, Refused and lapsed rows → attest (fixture S5G-4) → execute;
  - E, contacts and memberships exist for exactly the Importable rows;
  - the run is `completed`;
  - a re-run changes nothing.
  - **The report assertion moves to 5.5 (S5R-9).**
- **One waiting path (5.4):** for example, Identity unavailable → `completed-with-waiting` → a re-run completes it.
- **The report (5.5):** the end-to-end package's report matches the persisted records, including an `outcome-unknown` row (a kept intent without a result, set up through the store) and a `not-yet-attempted` row.

**Fixture (DECIDED by D-489 S5G-4 = (a′); S5R-10):**
- **Accurately described:** (a′) is the **existing Step 4 fixture unchanged** (`AttestationReadsPostgresTestCase`: the organ through `EstablishOrganHandler`, :79; the attestation seeded with `CompetenceEvaluation::workedOut`, :104; each attestation confirmed through the real C-1). **What Step 5 adds** is that C-2 is answered by the **real** `AttestedMembershipAuthorityCheck`, on S-4's path.
- **Routed wiring:** the S-4 handler is resolved **through the container** (`MembershipServiceProvider.php:121-122`, `RoutedMemberRepository`, and the contextual authority binding :138-145), **not** built by hand over the default connection as the S-4 precedent does (`GovernanceAttestedMembershipAuthorityTest.php:90-91`). This is the first PostgreSQL run of the **container-resolved** S-4 handler with the **real C-2 contextual binding**, in the Organisation import harness. The routed repository itself has already run on PostgreSQL with a fake authority (`MembershipThroughRoutingTest.php:618-628`, PBDIGIT-429; F11-5).
- **Disclosed:**
  - the competence evaluation is **test-supplied** (written through a Domain `Resolution::record`, not produced by Governance's resolution command);
  - the organ-establishment doubles `StubRecordingAuthority` and `InMemoryUnitsAsAt` are test doubles (`GovernancePostgresTestCase.php:84-88`);
  - nothing invents authority in production, and Governance's ownership is not bypassed.
- **Stop condition:** the harness cannot hold the routed Membership ledger (its tables and any `organisations` FK on the routed organisation database). Then slice 5.2 stops and reports to the Principal.
- Option (b) (`RecordResolutionHandler`) is left to parent step 7, if the Principal wants it.
- The fixture stays in `tests/`.

**Planted faults (each RED, reverted, with full-hash evidence; from parent §8):**
- an exception releases the intent;
- a `\RuntimeException` mapped to waiting;
- a new `today()` per retry (fingerprint drift);
- `idempotency_key_conflict` mapped to a row refusal;
- step b keyed on the outcome name instead of R = null;
- `member-number-held-by-another-record` unmapped;
- random S-4 ids;
- a waiting row counted as recorded;
- all rows iterated (not only Importable);
- a step wrapped in a transaction;
- a contact written on an existing record;
- the run end without CAS;
- the fingerprint assertion removed;
- the executor naming an Identity type (with S5G-6);
- a kept intent reclassified as `changed-since-attestation` (S5R-3);
- an own-store write failure mapped to waiting (S5R-6);
- the lock proof after a transient error removed (S5R-6);
- an `end` attempt after `ImportLockLost` (S5R-5);
- release and result written in two transactions (S5R-7);
- the report citing the kept intent instead of the result's `intent_id` (S5R-4).

**Every planted fault records the full SHA-256 of each affected production file before and after the fault** (D-489 S5G-8).

## H. Slices (each test-first; each stops for an independent review and the Principal's decision; S5R-9)
**No-start rule:** no slice begins before
- every gate it depends on is decided (all are, by D-489);
- the previous slice is independently reviewed and accepted by the Principal;
- the Principal has given that slice its own go.

Approval of this plan authorises no slice. All production paths are under `app/Contexts/Organisation/`.

| Slice | Deliverable | Depends on (slices / gates) | New and edited production files | Tests (new and edited) | Acceptance |
|---|---|---|---|---|---|
| **5.1** | row store and migration 500600 | — / S5G-5, S5G-7, S5G-8, S5G-9 | **new:** `Domain/Import/{RowIntent, RowResult, RowWaitingReason, RunFailureReason}`, `Application/Import/Ports/ImportRowStore`, `Infrastructure/Import/{PostgresImportRowStore, RoutedImportRowStore}`, `Infrastructure/Database/OrganisationMigrations/2026_12_0x_500600_create_organisation_import_rows.php`; **edited:** `Infrastructure/OrganisationServiceProvider` | **new:** `tests/Unit/Contexts/Organisation/Import/{RowIntentTest, RowReasonSetsTest}`, `tests/Feature/Contexts/Organisation/Import/PostgresImportRowStoreTest`; **run:** `tests/Architecture/OrganisationMigrationSetTest` | the §D constraints and triggers proven on PostgreSQL; forward-only |
| **5.2** | recorder | 5.1 / S5G-1, S5G-4 | **new:** `Application/Import/Ports/{AttestedMembershipRecorder, RecorderAnswer}`, `Infrastructure/Import/MembershipAttestedMembershipRecorder`; **edited:** `OrganisationServiceProvider` (binding) | **new:** `tests/Unit/Contexts/Organisation/Import/MembershipAttestedMembershipRecorderTest`, `tests/Feature/Contexts/Organisation/Import/MembershipAttestedMembershipRecorderPostgresTest`; **edited:** `tests/Architecture/baselines/published-language.json` (+5), `tests/Architecture/MembershipAttestedRecordingCallerTest` (admits the adapter) | translation exhaustive; `RefusalReason` strings pinned; day round trip; fingerprint stability; routed S-4 and real C-2 on PostgreSQL; ratchet green; no transaction around S-4 |
| **5.3** | executor | 5.1, 5.2 / S5G-2, S5G-6 | **new:** `Application/Import/{ImportRowExecutor, ImportRunEndFailed}` | **new:** `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest`; **edited:** `tests/Architecture/OrganisationPersonRecordCallerTest` (admits the executor), `tests/Architecture/OrganisationImportCallerTest` (the S5G-6 one-consumer tripwire, excluding the adapter and the provider binding), `tests/Architecture/OrganisationImportBoundaryTest` (the executor names no Identity type) | every mapping row with a count pin; crash windows (a)–(d); a later day; S5R-3, S5R-5, S5R-6, S5R-13; faults |
| **5.4** | handover and result | 5.3 / S5G-3 | **new:** `Application/Import/ImportExecutionResult`; **edited:** `Application/Import/ExecuteAttestedImportHandler`, `Application/Import/PreCheckResult` (the `stored` value of a pass; docblock :19-20 and the `passed()` signature), `OrganisationServiceProvider` (binding) | **edited:** `tests/Unit/Contexts/Organisation/Import/ExecuteAttestedImportHandlerTest` (2 rewritten tests and 1 unchanged body, §C.1; the helpers :26, :127-131, :134, §B), `tests/Feature/Contexts/Organisation/Import/ExecuteAttestedImportPostgresTest` (2 named tests, §C.1; the helpers :14, :62, :93 and the closure return types inside two test bodies at :159 and :233 (F13-2), §B; plus the end-to-end pass and the waiting path, **without the report**) | G3 superseded explicitly (Q-A); release in the call result only; the other 16 + 11 Step 4 test bodies unchanged except the closure return types at PostgreSQL :159 and :233 (§B, F12-2) |
| **5.5** | report | 5.1, 5.4 / — | **new:** `Application/Import/ImportReport` (and its answer types) | **new:** `tests/Unit/Contexts/Organisation/Import/ImportReportTest`, `tests/Feature/Contexts/Organisation/Import/ImportReportPostgresTest` | the four report states (S5R-4); citation through `intent_id`; O-4 wording; no personal data; reproducible from records |
| **5.6** | Step 5 close-out | 5.1–5.5 | none expected | none new | regression by name; fault audit with full hashes; evidence; guide 12; records. **States explicitly that it implies nothing about Steps 6–9, S-5's acceptance, merge or production use.** Then the **review of Step 5 as a whole** (S5G-9) |

**Disclosed deviation from parent §10 (D-489 S5G-7, accepted on this complete list):** the parent's file list does not name `RecorderAnswer`, `ImportRowStore`, `PostgresImportRowStore`, `RoutedImportRowStore`, `ImportExecutionResult`, `ImportRowExecutor` (the parent says "the executor"), `ImportRunEndFailed`, `RowWaitingReason`, `RunFailureReason`, `ImportReport`'s answer types or migration 500600. The parent named `RowExecution`; this plan calls it `RowResult`.

**Edited accepted files** (complete, S5R-1/S5R-9):
- production: `ExecuteAttestedImportHandler`, `PreCheckResult` (Step 4), `OrganisationServiceProvider`;
- tests: `ExecuteAttestedImportHandlerTest` (three pass-reaching tests and the helpers at :26, :127-131, :134) and `ExecuteAttestedImportPostgresTest` (two pass-reaching tests; the helpers at :14, :62, :93; and the closure return types inside two test bodies at :159 and :233, F14-2), §B and §C.1; `OrganisationPersonRecordCallerTest`, `MembershipAttestedRecordingCallerTest`, `OrganisationImportCallerTest`, `OrganisationImportBoundaryTest`; `baselines/published-language.json`;
- records: the Step 4 plan's "Clarifications after approval" (a dated entry for S5G-2, appended with the D-489 records, nothing rewritten).

**No Membership, Governance or Identity production file. No R3 path.** A path outside this list is a stop condition.

## I. Verification and evidence
- Per slice:
  - the RED run, then GREEN;
  - the planted faults, with their exact code changes recorded;
  - **full SHA-256 hashes** of the production files, and before and after every planted fault (S5G-8);
  - unit and Organisation PostgreSQL (harness, pinned image);
  - the Architecture suite (72 × 08006 counted by name, never "passed").
- At 5.6: the full default suite once, compared by name with the 15 baseline failures (PBDIGIT-432).
- Evidence continues in `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/` (28 onward), with `SHA256SUMS`.
- `bootstrap/cache/services.php` is restored after every run, and the restore is reported.

## J. Principal gates: DECIDED by D-489 (2026-12-03)
Every recommendation below was accepted. The "Decision" column records D-489.

| Gate | Question | Decision (D-489) |
|---|---|---|
| **S5G-1** | Membership published-language +5: `RecordAttestedMembership`, `RecordAttestedMembershipHandler`, `CommandOutcome`, `ApplicationRefusal`, `AttestedCitation` (a Domain value, disclosed with the `MemberId` precedent); `RefusalReason` not listed. **Already decided by D-457 Q-S5-13 (i).** Ratchet ceilings unchanged, verified at RED | **Confirmed** |
| **S5G-2** | Source of an intent's recording date: (a) a fresh read per intent; (b) one fresh read per run; **(c) the pre-check `today`, passed explicitly** (parent §6.4) | **(c)**: the pre-check's single `today`, passed explicitly; kept intents keep their date; D-457 not rewritten; Step 4 §C read by a dated clarification (§C.3) |
| **S5G-3** | O-2: surface the verified `LockRelease` in the result; never change the run state | **Yes: the call result only**; not persisted, not in the report, never affecting state or counts (§C.5) |
| **S5G-4** | The G6 fixture redecision: (a′) the helper with an organ established through Governance's command and a worked-out competence evaluation, C-2 by the real check (S-4's precedent); (b) `RecordResolutionHandler` | **(a′)**: routed S-4 through the container; a stop condition if the harness cannot hold the routed ledger; the test-supplied evaluation disclosed (§G) |
| **S5G-5** | Migration 500600 as designed in §D (kept-intent partial unique index; release-once trigger; append-only results) | **Yes, conditional on S5R-7** (§D now specifies it); its PostgreSQL behaviour is unverified until 5.1's RED |
| **S5G-6** | Pull two parent-step-6 tripwires forward, because they guard Step 5's own files: `AttestedMembershipRecorder` has exactly one consumer (the executor); the executor names no Identity type. The rest of step 6 stays there | **Yes**: in `OrganisationImportCallerTest` and `OrganisationImportBoundaryTest`, excluding the adapter and the provider binding from "consumer" |
| **S5G-7** | Accept the §H deviation from parent §10 and the listed edits to accepted files | **Accepted, subject to the complete list**, which §H now gives |
| **S5G-8** | Full SHA-256 hashes in evidence from Step 5 on (D-486 O-1) | **Yes**, including before and after every planted fault |
| **S5G-9** | Review cadence: an independent review per slice (as Step 4), or per pair (5.1+5.2, 5.3+5.4, 5.5+5.6) | **A review after each of 5.1–5.5, and a review of Step 5 as a whole after 5.6** |

**Questions decided with D-489:**
- **Q-A:** G3 superseded for Step 5; its two named assertions (unit :273-279, PostgreSQL :104-111) are rewritten in 5.4. The other Step 4 test and helper edits fall under **S5G-7**, as the Principal decided on 2026-12-03 (F11-8).
- **Q-B:** D-486 O-2 closed as historical; not rewritten.
- **Q-C:** the review report is committed (`f26c26271`).
- **Q-D:** Rev 1.1, text only (F12-8).
- **Q-E:** D-489 (`212daa2bf`) and Rev 1.1 are committed.

**Stop conditions (parent §11, plus):**
- S-4's fingerprint is not stable across runs for a kept intent;
- the fixture cannot make the real C-2 check answer Authorised;
- **the harness cannot hold the routed Membership ledger** (S5G-4, S5R-10);
- a Step 4 test or helper edit beyond the tests and helper edits named in §B and §C.1 would be needed (F12-3);
- a Membership, Governance or Identity production change becomes necessary;
- a path outside §H is needed;
- migration 500600's PostgreSQL behaviour contradicts §D;
- the end-to-end test would only skip;
- a business rule is needed that the parent §5 and §9 do not trace.

**Risks:**

| Risk | Control |
|---|---|
| a duplicate E, Member or fact on retry | deterministic ids; kept intents; crash-window tests |
| a false refusal on a later day | S5G-2 plus intent freeze; the window (c) + later-day test |
| a row outside the attested set executed | Importable ids only; re-validation; fault "all rows iterated" |
| coupling to Membership internals | Q-S5-13 (i); strings pinned; one consumer |
| a transaction around S-3 or S-4 | the design and its planted fault |
| the mapping tables' size | per-row pinned tests; a count pin |
| personal data in outputs | synthetic `.test` only; the report and logs carry no name or e-mail |
| superseding accepted Step 4 evidence (G3) silently | D-489 Q-A; the tests and helper edits named in §B and §C.1 (F12-3); any further edit is a stop condition |
| the first PostgreSQL run of the container-resolved S-4 handler with the real C-2 binding (the routed repository has run before, PBDIGIT-429) | the S5G-4 stop condition; 5.2 PostgreSQL tests |
| a lockless continuation after a transient error | the lock proof before the next external call (S5R-6) |
| an uncertain row reported as recorded or not | the `outcome-unknown` state (S5R-4) |
| S-4's fingerprint depends on property order (`RecordAttestedMembership.php:38-45`): an S-4 class change makes kept intents fail integrity (fail-closed, but it blocks a package) | the stop condition "S-4's fingerprint not stable"; any S-4 change is outside Step 5 and would come back to the Principal |

**Carried, not implemented:**
- PBDIGIT-439 (NUL at the Domain boundary). An intent's values come from the stored package and the C-1 part, which were validated when stored. Step 5 adds no new NUL check; this is not verified by a test;
- S5S3-13;
- the assertion-count variance;
- the id pattern repeated in four places;
- D-486 O-3 (the concurrent case is same-session; the two-connection race is parent step 7);
- S5R-11 (a concurrent identical send after a lost lock may yield `membership_already_recorded` for S-5's own fact): guide 12 and the Step 7 plan;
- **D-486 O-2: closed as historical (D-489 Q-B).**

**Open questions:** none for the Principal. Rev 1's two questions are answered:
1. the secondary exception is kept by `ImportRunEndFailed`, except a lost lock, which follows the lock-loss rule (§C.2 item 6, S5R-5, F13-1);
2. holdings are read once per run (§C.2, S5R-16).

## K. Git and worktree
- Continue in `../nrna1-s5`, checking for concurrent activity per slice.
- Each authorised slice commits **its own** files (D-489 (4)), with `(PBDIGIT-433)`, explicit paths and the hashes reported.
- No merge, push, deployment, production migration or real sending.

## L. Documentation (on implementation)
- A new guide: `developer_guide/organisation/12_s5_step5_attested_import_execution.md`, updated per slice, with its index row.
- Evidence 28 onward.
- The records consolidated per slice: story, this plan's Progress, DEVELOPMENT-STATUS (S-5 lines only), roadmap, TODO, CONTEXT, session log.
- No ADR is expected: every decision lives in the register (D-457 … D-489). S5G-2 confirmed a reading of an approved contract and S5G-5 kept the approved design, so neither changed one.

## Risk tier
`npm run engineering-path:classify` over the intended paths printed **Risk tier: R2 (plan required (EP-01))**:
- **R2:**
  - `Application/Import/{ExecuteAttestedImportHandler, ImportExecutionResult, ImportReport, ImportRowExecutor}`;
  - `Ports/{AttestedMembershipRecorder, ImportRowStore, RecorderAnswer}`;
  - `Domain/Import/{RowIntent, RowResult}`;
  - `tests/Architecture/{MembershipAttestedRecordingCallerTest, OrganisationImportBoundaryTest, OrganisationImportCallerTest, OrganisationPersonRecordCallerTest}` and `baselines/published-language.json`.
- **R1:**
  - migration 500600;
  - `Infrastructure/Import/{MembershipAttestedMembershipRecorder, PostgresImportRowStore, RoutedImportRowStore}`;
  - `Infrastructure/OrganisationServiceProvider`.
- **R0:** the unit and feature tests.

No R3 path. Reclassify if the paths change materially.

**Rev 1.1 reclassification (2026-12-03):** the completed §H list was reclassified with the classifier, which printed **Risk tier: R2 (plan required (EP-01))**. That list adds `RowWaitingReason`, `RunFailureReason`, `ImportRunEndFailed` and `PreCheckResult`, the two edited Step 4 test files and the new test files. The new Domain and Application files are R2, like the rest; the edited test files are R0. **Unchanged: R2; no R3 path.** The independent review had reproduced R2 for Rev 1's list.

## Progress
- [x] Drafting authorised (D-488)
- [x] Rev 1 drafted (`4faea2cce`)
- [x] Independent review of Rev 1: ACCEPT WITH CONDITIONS (`f26c26271`)
- [x] The Principal: gates S5G-1 … S5G-9 and Q-A … Q-E decided (**D-489**, `212daa2bf`)
- [x] Rev 1.1: S5R-1 … S5R-16 answered (§M) (`b4754f0cb`)
- [x] Focused check of Rev 1.1: ACCEPT WITH CORRECTIONS (`41f8ff71e`)
- [x] The Principal: Rev 1.2 authorised; the extra Step 4 edits under S5G-7 (2026-12-03)
- [x] Rev 1.2: F11-1 … F11-10 answered (§N) (`a6e2a754b`)
- [x] Focused check of Rev 1.2: ACCEPT WITH CORRECTIONS
- [x] D-490: Rev 1.3 authorised; the broader outcome-unknown trigger and the one `end(failed)` attempt accepted
- [x] Rev 1.3: F12-1 … F12-8 answered (§O) (`fbe0c1c84`)
- [x] Focused check of Rev 1.3: ACCEPT WITH CORRECTIONS (`48b3e7deb`)
- [x] Rev 1.4: F13-1 … F13-7 answered (§P) (`8d3621564`)
- [x] Short check of Rev 1.4: ACCEPT WITH CORRECTIONS (F14-1, F14-2)
- [x] Rev 1.4.1 (this): F14-1, F14-2
- [x] Short check of Rev 1.4.1: ACCEPT (`5f00c036b`)
- [x] **The Principal approved Rev 1.4.1 and authorised slice 5.1 only (D-491)**
- [x] Slice 5.1 implemented test-first (D-491): worktree commit `249dc48c1`, evidence 28, guide 12
- [x] Slice 5.1 independent review: ACCEPT WITH CONDITIONS (`fcdc261c8`); **accepted with conditions R51-1/R51-2 (D-492, `b064d5671`)**
- [x] D-492 test-only follow-up: worktree `8f6307b8d`, evidence 29 (R51-1 faults F5/F6; R51-2; R51-3; R51-4; R51-10)
- [x] D-492 follow-up verification: VERIFIED WITH OBSERVATIONS (`b00b2efe3`)
- [x] **The recorder-fingerprint reading ratified; slice 5.1 CLOSED (D-493, `c93724bfb`)**
- [x] Slice 5.2 prepared (`5a71cb1fb`); **D-494** (`844c22cb0`): §C.4 read as `fingerprintOf(TenantId, RowIntent)`, R51-9 at 5.3 only, **slice 5.2 ONLY authorised**
- [x] **D-495** (`ed50f58ec`): stop condition (the R5 `MembershipLedgerIsolationTest`) → the adapter file admitted, a §H extension
- [x] Slice 5.2 implemented test-first: worktree `f7890b8ac`, evidence 30, guide 12 part 2
- [x] Slice 5.2 independent review: ACCEPT (`4b330f7ab`); **slice 5.2 ACCEPTED and CLOSED (D-497, `9a8793448`)**; R52-2 fixed (worktree `271bbcc2c`)
- [x] Slice 5.3 prepared (`7eee551fe`); **D-498** (`48afd848e`): P1 a run-failing S-4 refusal keeps the intent; P2 provisional intent for the fingerprint; P3 seeded property-based tests
- [x] **D-500** (`8bfa04b64`): the GO for slice 5.3 (confirmed against a stale pasted text: "GO stands")
- [x] Slice 5.3 implemented test-first: worktree `fb9854db1`, evidence 31, guide 12 part 3 (R51-5/6/9, R52-1/4/6 met; D-498 P1–P3 applied)
- [x] Slice 5.3 review: ACCEPT WITH CONDITIONS (`6a5f439ad`); **accepted with conditions C1–C3 (D-501, `a97cd31d5`)**
- [x] D-501 follow-up: worktree `4464c1678`, evidence 32 (C1 fix; C2 mutants M1/M2/M3/M6/M9/M10/M12/M13 killed, + M11, F7; C3 property test and real-adapter pin)
- [x] Slice 5.3: short independent verification of the follow-up (D-501 (3)): VERIFIED WITH OBSERVATIONS (`b1590aa05`); second, test-only follow-up worktree `6e2fcaa1a`, evidence 33 (M9b killed; M9c/M9d unreachable; evidence 32 corrected); **slice 5.3 CLOSED (D-503)**
- [x] Slice 5.4 authorised (D-504; G-1 no counts in `executed`, G-2 the handler test uses the real executor); implemented test-first, worktree `337cbb7f9`, evidence 34 (unit 690/4219; Architecture 0 failures, 72 × 08006 not run; Organisation PG 231/949; faults H1–H4 killed)
- [x] Slice 5.4: independent review ACCEPT WITH CONDITIONS (`4796cb8d8`); accepted with conditions (D-505); test-only follow-up worktree `e9e4a687b`, evidence 35; verified (`145204c5b`); **slice 5.4 CLOSED (D-506)**
- [x] Slice 5.5 authorised (D-507; R-1 O-4 for refused runs only, R-2 null for an unsubmitted package); implemented test-first, worktree `8e511e3a1`, evidence 36 (unit 709/4266; Architecture 0 failures, 72 × 08006 not run; Organisation PG 234/979; faults R1–R5 killed)
- [x] Slice 5.5: independent review ACCEPT WITH CONDITIONS (`859c4ef8f`); accepted with conditions (D-508; PBDIGIT-443 opened); test-only follow-up worktree `a8046746d`, evidence 37; verified (`585ceb648`); **slice 5.5 CLOSED (D-509)**
- [x] Slice 5.6 authorised (D-510); the close-out done, worktree `9a7367452`, evidence 38:
  - regression by name;
  - Architecture 0 failures (72 × 08006 not run);
  - Organisation PG 234/981;
  - the full isolated suite 815 with exactly the 15 PBDIGIT-432 failures;
  - the fault audit across Step 5, including 8 plan faults planted now, all killed.
- [x] Step 5 as a whole: independent review ACCEPT WITH CONDITIONS (S5G-9, `7a70a9e1e`); evidence 39 (worktree `b9fe033bf`) corrects evidence 38 and names the Step 6–8 carry-overs (§B); **Step 5 ACCEPTED AND CLOSED (D-511)**
- [ ] Slices 5.4–5.6: **NOT authorised** (each its own go)

**Slice 5.1 implementation notes (2026-12-03; the approved text above is not rewritten):**
- **S5G-7 list extension (the Principal, 2026-12-03, "Add 2 record types"):** `Application/Import/Ports/StoredRowIntent` and `Ports/RowResultRecord`, the port's answers (precedent `ImportRunRecord`).
- **§H file-list extension (the Principal, 2026-12-03, "Edit both to CASCADE"):** the §D foreign keys make PostgreSQL refuse a plain `TRUNCATE org_import_runs` / `TRUNCATE org_import_package_rows` with 0A000 before their triggers; the accepted `PostgresImportRunLockTest` and `PostgresImportStoreTest` (one statement each) now use `TRUNCATE … CASCADE`; the 0A000 is pinned in `PostgresImportRowStoreTest`. Found as a stop condition in regression; work stopped until the decision (evidence 28 §E).
- **Disclosed reading of §D:** the `^sha256:` CHECK applies to the two citation fingerprints; the recorder fingerprint (S-4's `<label>:<64 hex>`) has its own CHECK `^[a-z][a-z-]*:[0-9a-f]{64}$` (evidence 28 §B).
- Migration date part fixed at RED: `2026_12_04_500600`.
- **D-493 (2026-12-03):** the recorder-fingerprint reading above is **ratified** as the reading of §D; §D's text is not rewritten.
- **Carried forward (D-492 (3), D-493 (3) V51-4) — to be named in each slice's own plan or go:** R51-9 (the form of E) at 5.2/5.3; R51-5 (every write inside `protect`) and R51-6 (a run's package matches its row's package) at 5.3; R51-8 (report state not inferred from `released` alone) at 5.5; R51-7 (clock step → fail closed) a guide pitfall; V51-3 (tighten the recorder CHECK to `record-attested:`) optional, in a later authorised slice.

**Slice 5.2 preparation (2026-12-03; analysis only, no implementation; the Principal's preparation instruction):**

Engineering briefing: 50f4be43178d4d0797ef74b1ef976a4e (refused, MISSING_PACKAGE; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Infrastructure/Import/MembershipAttestedMembershipRecorder.php --path app/Contexts/Organisation/Application/Import/Ports/AttestedMembershipRecorder.php --task "S-5 Step 5 slice 5.2: the Organisation recorder adapter over Membership's S-4 RecordAttestedMembership")

> - **Contribution:** refusal `50f4be43178d4d0797ef74b1ef976a4e` at repository commit `0e1f1ca01956ebcaeed4a611c3488b9b35e073f1`
> - **Delivery status:** refusal, reason `MISSING_PACKAGE`: nothing was supplied
> - **Scope:** 1 candidate context(s) named
> - **Sources:** package files `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`
>
> This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

No architectural answer is taken from EKS; the governing sources are this plan, D-457 … D-493 and the code.
- **R51-9 (the form of E), finding:** E is Organisation's own S-3 `PersonEntry` (`Domain/People/PersonEntry.php`: 1–128 non-space characters; generated as `person:<uuid>` by `UuidPersonEntryGenerator`, or the fixed `founding:registrar`). It is the `entry` of a row result (§C.6, §D) and the input of step b (§C.2). **The recorder never receives E:** the intent carries the Identity reference R (`personRef`), and S-4's command has no entry field. So R51-9 has no 5.2 boundary. Its natural enforcement is at 5.3, where the executor writes E from a `PersonEntry` value (the type already guarantees the form); a database CHECK would need a new migration (500600 is forward-only and closed). **Recommendation:** route R51-9 to 5.3 only; no 5.2 work. *(Awaits the Principal.)*
- **Port-signature gap, finding:** §C.4 specifies `fingerprintOf(RowIntent): string`. S-4's `RecordAttestedMembership::fingerprint()` hashes every command field **including `tenantId`** (`RecordAttestedMembership.php:40-44`), so the adapter cannot compute S-4's fingerprint without the organisation. **Recommendation:** read §C.4 as `fingerprintOf(TenantId, RowIntent): string` (the same parameters as `record(TenantId, RowIntent)`), as a clarification; never an implicit read of the routed context inside the adapter. *(Awaits the Principal.)*
- **V51-3** (narrow the recorder CHECK to `record-attested:`): **not** recommended for 5.2 (it needs a new migration; the resend fingerprint check already fails closed).
- **Scope confirmed against §H:** new `Application/Import/Ports/{AttestedMembershipRecorder, RecorderAnswer}`, `Infrastructure/Import/MembershipAttestedMembershipRecorder`; edited `OrganisationServiceProvider`; tests new `MembershipAttestedMembershipRecorderTest` (unit) and `MembershipAttestedMembershipRecorderPostgresTest`; edited `tests/Architecture/baselines/published-language.json` (+5 per S5G-1: `RecordAttestedMembership`, `RecordAttestedMembershipHandler`, `CommandOutcome`, `ApplicationRefusal`, `AttestedCitation`; `RefusalReason` read only as `->value`, not listed) and `tests/Architecture/MembershipAttestedRecordingCallerTest` (admits the adapter). No Membership production file.

**Slice 5.3 preparation (2026-12-03; analysis only, no implementation; the Principal: "prepare slice 5.3 first"):**

Engineering briefing: 88b9c414b8cc49629f3a01f48af443ee (refused, MISSING_PACKAGE; scope: --package docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md --path app/Contexts/Organisation/Application/Import/ImportRowExecutor.php --path app/Contexts/Organisation/Application/Import/ImportRunEndFailed.php --task "S-5 Step 5 slice 5.3: the import row executor (re-validation, steps a-d, mapping tables, write-ahead intents, crash windows, run end)")

> - **Contribution:** refusal `88b9c414b8cc49629f3a01f48af443ee` at repository commit `5ed2d085790679d4ebc72bc869813504bb8bff40`
> - **Delivery status:** refusal, reason `MISSING_PACKAGE`: nothing was supplied
> - **Scope:** 1 candidate context(s) named
> - **Sources:** package files `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md`
>
> This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

No architectural answer is taken from EKS.
- **Scope confirmed against §H:**
  - new `Application/Import/{ImportRowExecutor, ImportRunEndFailed}`;
  - new test `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest`, unit only; PostgreSQL end to end is at 5.4;
  - edited `OrganisationPersonRecordCallerTest` (admits the executor), `OrganisationImportCallerTest` (the S5G-6 one-consumer tripwire, which also closes R52-1) and `OrganisationImportBoundaryTest` (the executor names no Identity type).
  - No provider change: the executor autowires.
- **P1 — gap found (awaits the Principal):** §C.2/§E release the intent "together with its result" on an S-4 refusal whose table row is a **row result** (waiting `authority-date`/`authority-boundary`/transient, or final `already-recorded`/`held`/`refused-authority-*`).
  - For the S-4 refusals that **fail the run** — the integrity list; `idempotency_key_conflict`; `conflicting-attestations`; `no-such-attestation` / `attestation-does-not-match` / `competence-not-established`; an unlisted string — the plan does not say whether the intent is released.
  - There is no `RowResult` for "run failed", and `releaseWithResult` requires one.
  - **Recommendation: keep the intent** (no release, no row result). The run ends `failed (<reason>)`. The row reads `outcome-unknown` (re-run required) until the cause is fixed and a re-run resends the same intent; S-4 stored nothing on a refusal.
  - This needs no closed-slice change.
- **P2 — R52-6 (awaits the Principal):** `fingerprintOf` takes a `RowIntent`, which needs a well-formed `recorderFingerprint`.
  - **Recommendation:** the executor builds a provisional intent, privately, with a fixed placeholder `record-attested:` + 64 zeros. It computes `fingerprintOf(O, provisional)`, which is identical because S-4's fingerprint excludes it, then builds the frozen intent with the real value.
  - A test pins `fingerprintOf(O, provisional) === fingerprintOf(O, frozen)`.
  - The alternatives change a closed slice (the 5.2 port or the 5.1 Domain type).
- **P3 — property-based state-machine tests (awaits the Principal):**
  - **Recommendation:** add, inside `ImportRowExecutorTest` and with no new dependency, a seeded generator (fixed seeds, reproducible) over the fakes. It generates sequences of S-3, Identity and S-4 answers, transient exceptions and crash points across several runs.
  - It asserts on every run:
    - at most one kept intent per row;
    - S-4 never appends twice for one row;
    - a final row is never re-judged;
    - an exception never releases an intent;
    - a lost lock never ends a run;
    - every run ends in exactly one allowed state.
  - The seeds and iteration counts are recorded in evidence.
- **Carried findings, how each is met:**
  - R51-5: every own-store write inside `protect`, with a fake lock that refuses writes outside it.
  - R51-6: the run, the intent and the result always name the same package; pinned.
  - R51-9: E is written as `PersonEntry::fromString($result->entry)->value()`. A malformed E → `unexpected-exception` (F12-4: a Domain value refusing inside the executor's own code); no new rule.
  - R52-1: the S5G-6 tripwire.
  - R52-4: the mapping tables name every S-3, S-4 and authority string literally, with count pins, and an unlisted one → `unlisted-answer`.
- **Inputs confirmed:**
  - `RecordPersonHandler::handle(RecordPerson): PersonCommandResult` (outcome, `entry`, `personRef`);
  - `IssuePersonReferenceHandler::handle(IssuePersonReference): PersonCommandResult`;
  - `PersonCommandOutcome` (19 cases; only those of steps a and b are mapped);
  - `NumberHoldings::of(O, package)`;
  - `RegisterValidation::validate(package, holdings)`;
  - `FailureClassifier::classify` → `FailureClass` {Transient, LockLost, Fatal};
  - `ImportRunLifecycle::end(lease, run, state, reason)`;
  - `ImportRowStore` (5.1);
  - `AttestedMembershipRecorder` (5.2).
- **Size:** 5.3 is the largest slice: every mapping row, crash windows (a)–(d), the end and lock-loss rules, and the property tests. It stays one slice as §H approves, all at unit level with fakes.

## Next actions
1. **Step 5 is CLOSED (D-511).** This plan is complete. Next: the Principal's authority for a new plan for S-5 Steps 6–8. That plan must carry the evidence 39 §B carry-overs. S-5 Steps 6–9 are not authorised.

## M. Traceability of the independent review findings (S5R-1 … S5R-16)

| Id | Class | Finding (short) | Disposition | Where in Rev 1.1 | Verification required | Status |
|---|---|---|---|---|---|---|
| S5R-1 | MAJOR | Step 4's G3 tests must invert; the PostgreSQL test file was missing | D-489 Q-A (the two G3 assertions); S5G-7 (the complete edit list; the Principal, 2026-12-03) | §B, §C.1, §G Handler, §H 5.4, edited-file list | 3 unit + 2 PostgreSQL pass-reaching tests as listed; the other 16 + 11 bodies unchanged except the PostgreSQL closure return types at :159 and :233, and the §B helpers edited (diff) | **condition**, met at 5.4 (corrected in Rev 1.2, F11-1; Rev 1.4, F13-2) |
| S5R-2 | MAJOR | the `today` reading | D-489 S5G-2 = (c) | §C.3, §J; the Step 4 plan's dated clarification | the executor receives the pre-check `today`; `today` read once; later-day kept intent keeps its date | **closed** in the plan (decided); tested in 5.3/5.4 |
| S5R-3 | MINOR | a kept intent must never be reclassified | adopted | §C.2 step 1, §E, §F, §G executor test and fault | executor test + planted fault | **condition**, met at 5.3 |
| S5R-4 | MINOR | the report: citation through `intent_id`; outcome-unknown and not-yet-attempted states | adopted | §C.6 (report states), §D port, §G Report, §H 5.5 | report unit + PostgreSQL tests; fault | **condition**, met at 5.5 |
| S5R-5 | MINOR | no `end` after LockLost; a named mechanism for the secondary exception; the CAS sentence | adopted: `ImportRunEndFailed` | §C.2 item 6, §E, §F, §G, §H 5.3 | executor tests; fault | **condition**, met at 5.3 |
| S5R-6 | MINOR | own-store failures fail the run; prove the lock after a transient error | adopted | §C.2 item 5, §E, §F, §G, risks | executor tests; two faults | **condition**, met at 5.3 |
| S5R-7 | MINOR | migration constraints; atomic release + result | adopted | §D (constraints, `releaseWithResult`), §G Row store, §H 5.1 | PostgreSQL tests per constraint; fault | **condition**, met at 5.1 (S5G-5) |
| S5R-8 | MINOR | closed reason sets | adopted | §C.7, §G, §H 5.1 | `cases()` tests with counts; the CHECK pattern | **condition**, met at 5.1 |
| S5R-9 | MINOR | complete file lists; dependencies; the no-start rule; the report assertion in 5.5 | adopted | §C.1, §H (table, rule, lists), §G | review of each slice against §H | **closed** in the plan |
| S5R-10 | MINOR | the fixture described accurately; routed S-4; stop condition; test-supplied evaluation disclosed | D-489 S5G-4 | §B, §G Fixture, §J stop conditions | 5.2 PostgreSQL through the container | **condition**, met at 5.2 |
| S5R-11 | OBS | a concurrent identical send after a lost lock may yield `membership_already_recorded` | carried | §C.4, §J Carried | guide 12; the Step 7 plan | **open observation** (Step 7) |
| S5R-12 | OBS | "already applied" wording | corrected | §B, §C.4, §E, §G | adapter test (original `Appended` → `recorded`) | **closed** in the plan |
| S5R-13 | OBS | step b `invalid-input` unlisted | pinned as `failed (integrity)` | §B, §C.2 item 4, §F, §G | executor test | **condition**, met at 5.3 |
| S5R-14 | OBS | stale worktree baseline; D-486 O-2 | baseline updated; O-2 closed as historical (Q-B) | header, §A, §B, §J Carried | — | **closed** |
| S5R-15 | OBS | "≤ today" by construction; calendar-zone caveat | disclosed; the optional assertion not added (reason given) | §C.3 | — | **closed** (disclosed) |
| S5R-16 | OBS | holdings read once per run | kept | §C.2 step 1, §J | — | **closed** |

"Closed" means closed in the plan text. Every "condition" stays open until the named slice's evidence and its independent review show it met. **Nothing here claims PostgreSQL behaviour or implementation correctness has been demonstrated.**

**Traceability:** D-103, D-205, D-387, D-388, D-390, D-397, D-398, D-403, D-405, D-412, D-414, D-423, D-439, D-440, D-441, D-455, D-457, D-473, D-483 (O-2), D-486, D-487, D-488, **D-489** · PBDIGIT-433 · parent plan Rev 2.1 · Step 4 plan Rev 2.3 · Step 4 review Q8 · Step 5 plan review (`f26c26271`).

## N. Traceability of the focused check of Rev 1.1 (F11-1 … F11-10)

| Id | Class | Finding (short) | Disposition | Where in Rev 1.2 | Verification required | Status |
|---|---|---|---|---|---|---|
| F11-1 | MAJOR | a third unit test reaches a pass; helper and type-hint edits in both files; the handler helper | the Principal: under S5G-7, not Q-A | §B (the test list and the helper edits by line), §C.1, §C.5, §G Handler, §H 5.4, edited-file list, §M S5R-1 | slice 5.4: the diff shows only the listed edits; any other is a stop | **condition**, met at 5.4 |
| F11-2 | MINOR | report states overlap; no precedence; step-c results and `intent_id` | precedence 1 outcome-unknown, 2 final, 3 waiting, 4 not-yet-attempted; every step-c result carries `intent_id` | §C.6, §G Report | slice 5.5 tests incl. the overlap case | **condition**, met at 5.5 |
| F11-3 | MINOR | own-store reads and the re-validation read had no failure value | `own-store-failure` covers reads and writes | §C.2 item 5, §C.7, §F, §G | executor tests | **condition**, met at 5.3 |
| F11-4 | MINOR | "one-to-one" was wrong | many-to-one stated; three relabelings disclosed | §C.7 | — | **closed** in the plan |
| F11-5 | MINOR | "routed path never ran" too strong | narrowed to the container-resolved handler with the real C-2 binding; PBDIGIT-429 evidence cited | §B, §G Fixture, risk table | slice 5.2 PostgreSQL | **closed** in the plan (the test itself at 5.2) |
| F11-6 | MINOR | a failure of the final `end(completed …)` unspecified | three cases defined; no transition after a lost lock | §C.2 item 6, §F, §G | executor tests | **condition**, met at 5.3 |
| F11-7 | MINOR | no CHECK on results' `reason` | a format CHECK, no new vocabulary | §D, §G Row store | slice 5.1 PostgreSQL | **condition**, met at 5.1 |
| F11-8 | OBS | Q-A versus S5G-7 attribution | Q-A: its two assertions; the rest: S5G-7 | §C.1, §J, §M S5R-1 | — | **closed** |
| F11-9 | OBS | already-final rows; `PreCheckResult` line 19 and the signature | final rows not re-judged; line 19 and the `passed()` signature named | §C.1, §C.2 step 1, §F, §G | executor test; 5.4 diff | **closed** in the plan (tests at 5.3/5.4) |
| F11-10 | OBS | off-by-one citation | `:90` for the insert | §B, §G Fixture | — | **closed** |

"Closed" means closed in the plan text. Every "condition" stays open until the named slice's evidence and its independent review show it met. **Nothing here claims PostgreSQL behaviour or implementation correctness has been demonstrated.**

## O. Traceability of the focused check of Rev 1.2 (F12-1 … F12-8)

| Id | Class | Finding (short) | Disposition (D-490) | Where in Rev 1.3 | Verification required | Status |
|---|---|---|---|---|---|---|
| F12-1 | MINOR | a kept-intent row can wait at a/b and stay outcome-unknown after a normal run | the broader trigger accepted; the two statements corrected; a 5.5 test added | §C.2 item 6, §C.6 | slice 5.5 report test | **condition**, met at 5.5 |
| F12-2 | MINOR | `:159` and `:233` are inside test bodies | stated as body edits | §B, §C.5, §G, §H 5.4 (both columns), §H edited-file list, §M S5R-1 (completed in Rev 1.4, F13-2; Rev 1.4.1, F14-2) | slice 5.4 diff | **closed** in the plan (Rev 1.4) |
| F12-3 | MINOR | "four" tests | replaced by "the tests and helper edits named in §B and §C.1" | §J stop conditions, risk table | — | **closed** |
| F12-4 | MINOR | no value for executor-internal failures | `unexpected-exception` restored to any other non-transient exception, including the executor's own code | §C.7, §G | executor test | **condition**, met at 5.3 |
| F12-5 | MINOR | §E mentioned only writes | own-store reads and writes, including the final `end` | §E | — | **closed** |
| F12-6 | OBS | the second `end(failed)`: lost CAS; lock loss | lost CAS → the original propagates; lock loss → `ImportLockLost` with the original as `previous`, never `ImportRunEndFailed`; no further transition | §C.2 item 6, §G | executor tests | **condition**, met at 5.3 |
| F12-7 | OBS | `reason` sources named differently | aligned: S-4, S-3 and Identity strings | §D | — | **closed** |
| F12-8 | OBS | "this Rev 1.1"; a mislabelled clause; D-490 | corrected; the clause relabelled S5R-6; D-490 recorded | §J, §G, header | — | **closed** |

"Closed" means closed in the plan text. **Nothing here claims PostgreSQL behaviour or implementation correctness has been demonstrated.**

## P. Traceability of the focused check of Rev 1.3 (F13-1 … F13-7)

| Id | Class | Finding (short) | Disposition | Where in Rev 1.4 | Status |
|---|---|---|---|---|---|
| F13-1 | MINOR | older text still sent a lost lock into `ImportRunEndFailed` | the lock-loss rule stated once and referenced; every location qualified; §F rows added for F12-4 and F12-6 | §C.2 item 6 (the rule; the generic path), §E, §F, §G S5R-5 and F11-6 (F14-1, Rev 1.4.1), §J open answer 1 | **closed** in the plan (Rev 1.4.1); tested at 5.3 |
| F13-2 | MINOR | `:159`/`:233` body edits not propagated | propagated | §C.5, §G, §H 5.4, §H edited-file list (F14-2, Rev 1.4.1), §M S5R-1, §O F12-2 | **closed** in the plan (Rev 1.4.1) |
| F13-3 | OBS | the secondary lock-loss cause discarded | the Principal: its message is carried; its own `previous` chain is not (stated) | §C.2 item 6 | **closed** |
| F13-4 | OBS | the F12-1 case missing from §G's report list | added | §G Report | **closed** |
| F13-5 | OBS | "until a later run resends" only for waiting results | qualified; the final case's apparent unreachability stated with its evidence limit | §C.2 item 6 | **closed** |
| F13-6 | OBS | "every other failure" | "every other exception"; outcomes through the tables | §C.7 | **closed** |
| F13-7 | OBS | stale "(this)" | removed | revision history | **closed** |

"Closed" means closed in the plan text. **Nothing here claims PostgreSQL behaviour or implementation correctness has been demonstrated.**

