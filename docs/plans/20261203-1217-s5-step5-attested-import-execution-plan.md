# S-5 Step 5: attested import execution, write-ahead intents and the cumulative report, tactical plan (CANDIDATE Rev 1)

**Story:** PBDIGIT-433 · **Authority:** D-488 (drafting this plan only; no implementation) · **Status:** CANDIDATE, for an independent review and then the Principal's approval. **Nothing in this plan is authorised for implementation.** · **Parent plan:** `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` (Rev 2.1, D-457) §5.1, §6.1 "Changed since attestation", §6.2, §6.4, §6.5, §6.6, §6.7, §6.8, §7, §8, §10, §11, §11a, §13 step 5 · **Previous step:** Step 4 plan `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` (Rev 2.3, D-473); Step 4 accepted and closed (D-487) · **Branch:** `organisation/s5-thin-import-coordinator` (`../nrna1-s5`, HEAD `1e022413d`, clean).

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
- **Rev 1** (this): the first candidate, drafted under D-488. It carries the Step 4 review's Q8 list (D-486) and D-486 O-1 and O-4, mapped in §A.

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
| `today` per intent (Q-S5-6 (d)) | §C.3, gate **S5G-2**. **I disagree with the Q8 wording and say why there.** |
| "Found is not authority" / C-2 | §C.4: S-4's authority answers are mapped per the parent §6.2 table; S-5 never decides authority |
| D-486 O-4: C-1 Found with GB-4 None is not a genuine conflict | §C.6: report wording only; the stored reason stays `conflicting-attestations` (Step 4's accepted contract) |
| D-486 O-1: full hashes from Step 5 on | gate **S5G-8** |
| Carried: PBDIGIT-439, S5S3-13, assertion-count variance, the repeated id pattern | §J "Carried, not implemented" |

**Not in Step 5 (parent §13 steps 6–9):**
- the remaining tripwires beyond those Step 5's own files need (§H, gate **S5G-6**);
- the full PostgreSQL end-to-end programme: the two-connection race, two packages with one number, crash recovery, a retry on a later day end to end, and two-organisation isolation end to end (parent §8 items 3–6);
- the full planted-fault and regression close-out of the story; the story's independent implementation review; merge.

## B. Current state (verified read-only, 2026-12-03, worktree `1e022413d`)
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
- **The precedent for C-2 on PostgreSQL:** `tests/Feature/Contexts/Membership/Organisational/GovernanceAttestedMembershipAuthorityTest.php` establishes an organ through Governance's `EstablishOrganHandler` and seeds the attestation with `seedAttestation(…, CompetenceEvaluation::workedOut(…), …)`. It then asks the **real** `AttestedMembershipAuthorityCheck`.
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
    return executor.execute(lease, run, stored, pre.attested, pre.today, command.inputs)
})
```

- `ImportLockLost` from `open(Running)` propagates, and **nothing executes**. The lock is released by `underLock`'s `finally`.
- `preCheck()` must therefore also return the `StoredSubmission` it read. That is a private-method change; there is **no second `find`**.

### C.2 The executor (`ImportRowExecutor`, Application)
This is the one class that names S-3 and the recorder port. Its order is:
1. **Re-validate once per run** (parent §6.1 "Changed since attestation"):
   - read the holdings with `NumberHoldings::of(O, P)`, then run `RegisterValidation::validate(P, holdings)`;
   - for each of V's Importable rows that is **no longer Importable**, record the final result `changed-since-attestation` and do not execute it;
   - own-record recognition (rule 7) keeps a re-run from misclassifying its own earlier work;
   - **a row never becomes Importable here.**
2. **Iterate only V's Importable row ids** whose latest result is not final, in V's order.
3. **Per row, steps a, b, c0, c and d** exactly as the parent §6.2 specifies:
   - **a** `RecordPerson` with `ImportIdentifiers::personRecordingKey()`, the row's member number, name and contact, and `importPackage = P`, `importRow = row` (contacts only at creation, §6.5);
   - **b** `IssuePersonReference(E)` when R is null;
   - **c0** freeze the intent (§C.3) if the row has no unreleased intent;
   - **c** send exactly the stored intent through `AttestedMembershipRecorder`, after asserting that the stored S-4 fingerprint equals the rebuilt command's (a mismatch → run `failed (integrity)`);
   - **d** write the row result.
4. **The mapping tables** are those of the parent §6.2, **unchanged and exhaustive**: S-3 step a, S-3/Identity step b, S-4 domain refusals and S-4 application refusals. They are pinned per row by tests. An unlisted value fails the run (S5V-6).
5. **The exception policy** follows the parent §6.2 (S5V-1). Any exception fails the run and propagates, except the transient allow-list. That list is decided by the existing `FailureClassifier` and is never re-implemented. A transient error makes the row wait, and the run continues.
6. **The run's end:**
   - every Importable row final → `completed`;
   - any row waiting → `completed-with-waiting`;
   - a failure → `failed (<reason>)`.

   The end is made through `lifecycle.end` (compare-and-set). If the CAS is lost, that is reported in the result and never assumed (the run is later marked `interrupted`).
   - **On a failing exception:** the executor tries `end(failed, reason)`, then rethrows the original exception. If that end itself throws (e.g. `ImportLockLost`), the original exception still propagates, and the secondary one is attached as `previous`, never swallowed. Exact form: decided at RED; any lost information is a stop condition.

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

**Where an intent's `recordingDate` comes from (S5G-2). I disagree with the Q8 wording "Step 5 captures `today()` at each intent", on the record:**
- **What D-457 approved (parent §6.4, option (d)):** "a row's recording date is the organisation's `today()` at the moment its write-ahead intent is created … **Within one run, `today()` is read once at the pre-check and used for every intent created in that run, so no midnight split occurs within a run.**"
- **What the Step 4 plan says (§C handover item 4, S4R-7, approved by D-473):** "the `today` inside `pre-checks-passed` serves the date checks only … Step 5 captures its own `today()` per intent". S4R-7's concern was that Step 5 might *mistake* the pre-check `today` for the recording date without deciding it.
- **The two approved texts conflict.** Only the Principal can reconcile them. The options:
  - **(a)** a fresh `today()` read at each intent's creation. A run may split at midnight. Each read can fail (a calendar that is unavailable or not established), which needs new row-level waiting mappings. The day used is not the day the date pre-checks proved.
  - **(b)** one fresh read at the start of execution, used for every intent created in that run. No split, but the day used is still not the day the pre-checks proved, and it adds one more failure point after `open(Running)`.
  - **(c) recommended:** the pre-check's `today`, passed explicitly to the executor and frozen into every intent created in that run. This is parent §6.4 to the letter.
    - **The value proven by the date checks is exactly the value recorded:** reference date ≤ today, part effective ≤ today and decision ≤ today (so S-4's `effective_date_after_decision_date` stays unreachable, parent §6.2).
    - There is no new failure mode.
    - It still meets Q-S5-6 (d): the day is frozen per intent, and a refusal releases the intent so that a later run freezes that run's day.
    - **S4R-7 is answered by making the choice explicit**, not by a hidden reuse.
  - **The consequence of (c):** a run spanning midnight records the earlier day for later rows. That day is still ≤ the organisation's today (D-441 (3)) and ≥ the start (D-205 (1)).

### C.4 The recorder port and "found is not authority" (C-2)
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
  - the Step 4 outcomes unchanged (`run-in-progress`, `package-unknown`, `refused(reason, run)`);
  - or `executed(run, state, counts per final outcome and per waiting reason, ended: bool)`;
  - plus `interrupted` and **`release: ?LockRelease`**.
- **Recommended (S5G-3):** surface the verified release outcome in the result and in the report of that call. **It never changes the run state:**
  - the rows are already committed;
  - an unverified release cannot undo them;
  - PostgreSQL frees a session lock at session end.

  On a throwing body, `underLock` does not return the release (S5S3-6); that stays as it is.

### C.6 The cumulative report (parent §6.8; S4R-12; D-486 O-4)
- **`ImportReport(O, P)`** (Application query; read-only, no lock). For each row of V it gives:
  - the validation outcome;
  - for Importable rows, the **latest** row result across runs, the run that produced it, the reason and E where one exists;
  - **the part its fact cites and the importer, taken from the row's kept intent** (S5V-3).

  It also gives counts per final outcome and per waiting reason, and each run's state and reason.
- **S4R-12:** run-level importer and citation are not shown; `ImportRunRecord` and `runs()` are **unchanged**. Per-row citation comes from intents, which Step 5 owns. A later read need would be a further, disclosed contract change.
- **Truthfulness:** a waiting row is never counted as recorded, and a run with waiting rows is never shown as `completed`.
- **D-486 O-4:** the report's text for a run refused `conflicting-attestations` reads "the cited part is absent from the package's attestation list, or the package's attestations disagree". It does not call this a genuine conflict. **No new reason code:** the stored value is Step 4's accepted contract.
- **Personal data:** the report carries row ids, outcomes, E and references, and **no name or e-mail** (parent §8 item 7).

## D. Data and persistence (migration 500600; gate S5G-5)
A new organisation-database migration: `2026_12_04_500600_create_organisation_import_rows.php` (the date part is fixed at RED). Two tables, both keyed by `organisation_id`:

- **`org_import_row_intents`:**
  - one row per frozen intent, holding the fields of §C.3;
  - `run_id` (the run that froze it) and `released_at` (null while kept);
  - a **partial unique index** on (organisation_id, package, row_id) WHERE `released_at IS NULL`: at most one kept intent per row;
  - freezing is `INSERT … ON CONFLICT DO NOTHING` followed by a re-read, so the first writer wins (parent §6.2);
  - **a trigger** makes every column immutable except `released_at` going from null to a value once; DELETE and TRUNCATE are refused (precedent `org_import_recorded_once()`, the 500400 run rules).
- **`org_import_row_results`:**
  - **append-only**: (organisation_id, package, row_id, run_id, seq, result, reason, entry, intent_id);
  - the latest result per row is the highest `seq`;
  - the trigger refuses UPDATE, DELETE and TRUNCATE.

**Writes:** every intent and result write goes through `ImportLock::protect` (one proven transaction). **S-3, Identity and S-4 calls are never inside `protect` or any transaction** (Governance refuses one, and parent §8 plants the fault "a step wrapped in a transaction").

**Port:** `ImportRowStore`:
- `keptIntent`;
- `freeze` (returns the kept intent, whoever wrote it);
- `release` (a compare-and-set on `released_at IS NULL`);
- `appendResult`;
- `latestResults`.

It has a Postgres implementation and a routed wrapper, following the precedents `PostgresImportRunStore` and `RoutedImportRunStore`.

**Not verified until RED:** the partial-index and trigger behaviour on PostgreSQL 15.19. A contradiction is a stop condition.

## E. Flows
- **Pass, first run:**
  - lock → pre-checks pass → `open(Running)` → re-validate;
  - per Importable row: a → (b) → c0 → c → d;
  - `end(completed | completed-with-waiting)` → release → `executed(…)`.
- **Re-run:** final rows are skipped. A kept intent is resent unchanged; S-4 answers "already applied", so the row ends `recorded` with no duplicate E, R, Member or fact.
- **Refusal by S-4:** the intent is released and the row waits or ends final per the table. The next run freezes a fresh intent with that run's day (§C.3).
- **Exception:**
  - transient (allow-list) → the row waits and the run continues;
  - any other → `end(failed, reason)` attempted, then propagated.
- **Lock lost mid-run:** `protect` throws `ImportLockLost`, which propagates; nothing further is written. A later run marks this one `interrupted`.

## F. Failure matrix
The parent §6.2 tables and §7 are **adopted unchanged**. Step 5 adds only:

| Case | Treatment |
|---|---|
| stored S-4 fingerprint ≠ the rebuilt command's | run `failed (integrity)`; nothing sent |
| a kept intent whose citation differs from this run's cited part | the kept intent governs (S5V-3); not a failure |
| `freeze` returns another writer's intent | that intent is used (first writer wins) |
| `end` CAS lost | reported in `executed(…, ended: false)`; never assumed |
| `ImportLockLost` at `open(Running)` | propagates; nothing executes |
| the re-validation read fails | per the exception policy (transient → the run fails closed before any row, recommended, since no row has started; otherwise it propagates) |

## G. Test-first plan (RED first; GREEN-at-once cases are declared, never faked)
**Unit (Organisation):**
- **`RowIntent` and `RowResult`:** construction, final versus waiting, and the closed set pinned by a `cases()` test.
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
  - the classification for `NotTheRoutedOrganisation`, the append-inside-transaction refusal, an unreadable member log and an unexplained `PersonRecordConflict` → `failed`; a lost-connection `QueryException` → waiting.
- **Crash windows (a)–(d):** fault-injecting fakes that throw *after* the delegate commits, including window (c) combined with a later day → `recorded`.
- **Handler:**
  - a pass opens `Running` before any row;
  - `ImportLockLost` at `open` → no S-3 or S-4 call;
  - the result carries `release` (S5G-3) and `interrupted`;
  - the Step 4 outcomes are unchanged (the existing 19 handler tests stay green; the edits for the new return type are listed at RED).
- **Adapter:**
  - the translation, exhaustive;
  - the domain-refusal strings pinned against `RefusalReason`'s cases;
  - the day-conversion round trip for 1969-12-31, 1970-01-01, 2000-02-29 and 2026-11-30;
  - the fingerprint is stable for an identical intent and changes with the recording date or the importer.
- **Report:** latest per row; counts; truthfulness; the O-4 wording; no name or e-mail.

**PostgreSQL (isolated harness, pinned image, positive isolation gate; the Organisation directory run explicitly):**
- **Row store:**
  - first writer wins;
  - release CAS;
  - the trigger refusals, each pinned to its SQLSTATE and message;
  - results append-only;
  - organisation scoping.
- **Adapter against the real S-4 and Governance:**
  - appended;
  - already applied on resend;
  - an authority refusal.
- **One end-to-end pass:**
  - submit P with Importable, Held, Refused and lapsed rows → attest (fixture S5G-4) → execute;
  - E, contacts and memberships exist for exactly the Importable rows;
  - the run is `completed`;
  - a re-run changes nothing;
  - the report matches.
- **One waiting path:** for example, Identity unavailable → `completed-with-waiting` → a re-run completes it.

**Fixture (S5G-4, the G6 redecision):**
- **Recommended (a′):** keep the test-only helper, but seed exactly as S-4's own C-2 test does:
  - the organ established through Governance's `EstablishOrganHandler`;
  - the attestation seeded with `CompetenceEvaluation::workedOut(…)`;
  - C-2 answered by the **real** `AttestedMembershipAuthorityCheck` through S-4's real wiring;
  - each attestation confirmed through the real C-1.
- **Alternative (b):** Governance's `RecordResolutionHandler` (parent §8's "through Governance's commands"; heavier set-up).
- Either way, the fixture stays in `tests/` and is disclosed.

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
- the executor naming an Identity type (with S5G-6).

## H. Slices (each test-first; each stops for an independent review, as in Step 4)

| Slice | Content | New and edited paths (production) | Acceptance |
|---|---|---|---|
| **5.1** | row store | `Domain/Import/{RowIntent, RowResult}`; `Ports/ImportRowStore`; `Infrastructure/Import/{PostgresImportRowStore, RoutedImportRowStore}`; migration 500600; `OrganisationServiceProvider` | unit and PostgreSQL row-store tests |
| **5.2** | recorder | `Ports/{AttestedMembershipRecorder, RecorderAnswer}`; `Infrastructure/Import/MembershipAttestedMembershipRecorder`; binding; `published-language.json` (+5, S5G-1); `MembershipAttestedRecordingCallerTest` (admits the adapter) | adapter unit and PostgreSQL tests against real S-4 and Governance; ratchet green |
| **5.3** | executor | `Application/Import/ImportRowExecutor`; `OrganisationPersonRecordCallerTest` (admits the executor); the S5G-6 tripwires | executor unit tests, crash windows, faults |
| **5.4** | handover and result | `ExecuteAttestedImportHandler` (edit), `ImportExecutionResult`; binding | handler unit tests; end-to-end pass and waiting path on PostgreSQL |
| **5.5** | report | `Application/Import/ImportReport` | unit and PostgreSQL report tests |
| **5.6** | Step 5 close-out | none expected | regression by name; faults audit with full hashes; evidence; guide 12; records |

All paths above are under `app/Contexts/Organisation/` except the architecture test files.

**Disclosed deviation from parent §10 (gate S5G-7):** the parent's file list does not name `RecorderAnswer`, `ImportRowStore`, `PostgresImportRowStore`, `RoutedImportRowStore`, `ImportExecutionResult`, `ImportRowExecutor` (the parent says "the executor") or migration 500600. The parent named `RowExecution`; this plan calls it `RowResult`.

**Edited accepted files:**
- `ExecuteAttestedImportHandler` (Step 4);
- its unit test, for the new return type;
- `OrganisationServiceProvider`;
- the two caller tripwires;
- `published-language.json`.

**No Membership, Governance or Identity production file. No R3 path.** A path outside this list is a stop condition.

## I. Verification and evidence
- Per slice:
  - the RED run, then GREEN;
  - the planted faults, with their exact code changes recorded;
  - **full SHA-256 hashes** of the production files (S5G-8);
  - unit and Organisation PostgreSQL (harness, pinned image);
  - the Architecture suite (72 × 08006 counted by name, never "passed").
- At 5.6: the full default suite once, compared by name with the 15 baseline failures (PBDIGIT-432).
- Evidence continues in `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/` (28 onward), with `SHA256SUMS`.
- `bootstrap/cache/services.php` is restored after every run, and the restore is reported.

## J. Principal gates (recommendations; none decided here)

| Gate | Question | Recommendation |
|---|---|---|
| **S5G-1** | Membership published-language +5: `RecordAttestedMembership`, `RecordAttestedMembershipHandler`, `CommandOutcome`, `ApplicationRefusal`, `AttestedCitation` (a Domain value, disclosed with the `MemberId` precedent); `RefusalReason` not listed. **Already decided by D-457 Q-S5-13 (i).** Ratchet ceilings unchanged, verified at RED | **Confirm** |
| **S5G-2** | Source of an intent's recording date: (a) a fresh read per intent; (b) one fresh read per run; **(c) the pre-check `today`, passed explicitly** (parent §6.4) | **(c)**: it reconciles D-457 §6.4 with D-473's S4R-7 note by deciding it explicitly (§C.3) |
| **S5G-3** | O-2: surface the verified `LockRelease` in the result; never change the run state | **Yes** |
| **S5G-4** | The G6 fixture redecision: (a′) the helper with an organ established through Governance's command and a worked-out competence evaluation, C-2 by the real check (S-4's precedent); (b) `RecordResolutionHandler` | **(a′)** |
| **S5G-5** | Migration 500600 as designed in §D (kept-intent partial unique index; release-once trigger; append-only results) | **Yes, as a design**; its PostgreSQL behaviour is unverified until 5.1's RED |
| **S5G-6** | Pull two parent-step-6 tripwires forward, because they guard Step 5's own files: `AttestedMembershipRecorder` has exactly one consumer (the executor); the executor names no Identity type. The rest of step 6 stays there | **Yes** |
| **S5G-7** | Accept the §H deviation from parent §10 and the listed edits to accepted files | **Accept** |
| **S5G-8** | Full SHA-256 hashes in evidence from Step 5 on (D-486 O-1) | **Yes** |
| **S5G-9** | Review cadence: an independent review per slice (as Step 4), or per pair (5.1+5.2, 5.3+5.4, 5.5+5.6) | **Per slice for 5.1–5.4**; 5.5 and 5.6 may share one |

**Stop conditions (parent §11, plus):**
- S-4's fingerprint is not stable across runs for a kept intent;
- the fixture cannot make the real C-2 check answer Authorised;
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

**Carried, not implemented:**
- PBDIGIT-439 (NUL at the Domain boundary; the intent values pass through `RunInputs`-style checks only where already defined);
- S5S3-13;
- the assertion-count variance;
- the id pattern repeated in four places;
- D-486 O-3 (the concurrent case is same-session; the two-connection race is parent step 7).

**Open questions for the independent review:**
1. Whether a failed `end(failed)` after an exception should be attached as `previous` or reported differently (§C.2).
2. Whether re-validation should read the holdings once per run (proposed) or per row (S-3's `member-number-held-by-another-record` already covers a mid-run change).

## K. Git and worktree
- Continue in `../nrna1-s5`, checking for concurrent activity per slice.
- Each slice is committed with `(PBDIGIT-433)`, staging explicit paths.
- No merge or push.

## L. Documentation (on implementation)
- A new guide: `developer_guide/organisation/12_s5_step5_attested_import_execution.md`, updated per slice, with its index row.
- Evidence 28 onward.
- The records consolidated per slice: story, this plan's Progress, DEVELOPMENT-STATUS (S-5 lines only), roadmap, TODO, CONTEXT, session log.
- No ADR is expected: every decision lives in the register (D-457 … D-488 and the gates' decision). A new ADR would be needed only if S5G-2 or S5G-5 changed an approved contract.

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

## Progress
- [x] Drafting authorised (D-488)
- [x] Rev 1 drafted (this file)
- [ ] Independent review of Rev 1
- [ ] Principal: gates S5G-1 … S5G-9 and approval
- [ ] Slices 5.1–5.6: **NOT authorised**

## Next actions
1. **The Principal:** commission an independent, read-only review of this Rev 1, with access to the parent plan, the Step 4 plan, the D-486 review report and the worktree at `1e022413d`.
2. **Session A:** revise per that review if the Principal asks.
3. **The Principal:** decide S5G-1 … S5G-9 and approve, or not.

**Traceability:** D-103, D-205, D-387, D-388, D-390, D-397, D-398, D-403, D-405, D-412, D-414, D-423, D-439, D-440, D-441, D-455, D-457, D-473, D-483 (O-2), D-486, D-487, D-488 · PBDIGIT-433 · parent plan Rev 2.1 · Step 4 plan Rev 2.3 · Step 4 review Q8.
