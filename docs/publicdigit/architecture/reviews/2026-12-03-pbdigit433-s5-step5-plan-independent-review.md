# Independent review: S-5 Step 5 plan, CANDIDATE Rev 1 (PBDIGIT-433)

## 1 Verdict

**ACCEPT WITH CONDITIONS.** There is no BLOCKER. Rev 1 follows the approved parent design (D-457) closely:
- the write-ahead intent protocol;
- the exhaustive mapping tables;
- the fail-closed exception policy;
- context ownership.

I checked these against the S-3, S-4 and Governance code, and they hold. In particular, S-4 checks the idempotency key before anything else and returns the original `Appended` on an identical resend (`DecideAndAppend.php:59-61, 139-149`). The crash-window design rests on that, and it is sound.

Two MAJOR items remain before approval:
- **S5R-1 (a plan defect).** The accepted Step 4 tests assert gate G3 ("a pass opens no run"). Step 5 must invert those assertions. Rev 1 instead says the existing tests "stay green", and its file list leaves out the PostgreSQL test file.
- **S5R-2 (a Principal decision, S5G-2).** The recording-date question. I find the conflict **apparent, not real**: D-457 governs, and its §6.4 is option (c) word for word. The two approved texts still read differently on their face, so the Principal's explicit confirmation is needed.

Several MINOR corrections (S5R-3 … S5R-10) can be made in a Rev 1.1 text revision without redesign.

## 2 Scope, exact baseline and EKS statement

**Main tree** (`nrna1`, branch `election-flow-updated`):
- HEAD at review time is **`ad4e79266`, not `ef21150b8`**. Other sessions committed seven unrelated `docs(knowledgeos)` commits after commissioning (`0217833c2` … `ad4e79266`).
- I confirmed that no commit after `4faea2cce` touched the Step 5 plan, the parent plan, the Step 4 plan or the decision register; the plan file has no uncommitted change.
- `4cd5ad851` is the only later commit touching one of those files: records only, on the Step 4 plan's Progress line.
- The reported commits are all verified:

| Commit | Content |
|---|---|
| `4faea2cce` | the plan (+446 lines) and register D-487/D-488 |
| `4cd5ad851` | the records |
| `e24a2b1d5` | the session-log correction |

**Worktree** (`nrna1-s5`, branch `organisation/s5-thin-import-coordinator`):
- HEAD is `674c1e241`, clean.
- Rev 1 §B and Next actions cite `1e022413d`. `git diff --stat 1e022413d 674c1e241` shows only `developer_guide/organisation/00_index.md` and `11_s5_step4_attestation_prechecks.md` (3+/3−): docs only, no code difference. The plan's baseline text is stale but immaterial (S5R-14).

**EKS:**
- Rev 1's only EKS input is the refused briefing `7c917ffb2b8b447c87d9c809441756e8` (`MISSING_PACKAGE`) and the EKS-117 hook reminder, both quoted in the plan (lines 5–18).
- No EKS architectural content exists for this scope. I used none and invented none.
- The reminder is not approval of anything.

**Risk tier:**
- I **re-ran the classifier read-only** (`npm run --silent engineering-path:classify`) on Rev 1's paths. I added `PreCheckResult.php`, `ExecuteAttestedImportPostgresTest.php` and `ExecuteAttestedImportHandlerTest.php`, all of which Step 5 will edit.
- Result: **R2**. The Application, Domain and `tests/Architecture/**` paths are R2; the migration, adapters and provider are R1; ordinary tests are R0. No R3 path.
- This matches Rev 1 lines 419–432.

## 3 Documents and source files inspected

**Records (main tree):**
- the Step 5 plan, in full;
- the parent plan Rev 2.1, lines 1–553, in particular §5.1, §6.1, §6.2, §6.4, §6.6–§6.8, §7–§11a, §13;
- the Step 4 plan Rev 2.3, lines 1–100, 144–278 and 355–546;
- the register rows D-439, D-440, D-441, D-457, D-473, D-483, D-486, D-487 and D-488 (lines 2728–3022);
- the Step 4 as-a-whole review (Q8, O-1 … O-4);
- the Step 4 Rev 2 review (S4R-7, S4R-11, S4R-12, G2b and G3);
- the story PBDIGIT-433;
- the S-4 plan's T-1 and T-2 (`docs/plans/20261127-2254-…`).

**Worktree:**
- evidence 26 and 27 (structure, §B and §C of 27);
- the Organisation import code:
  - `ExecuteAttestedImportHandler`, `ImportRunLifecycle`, `LockedRun`, `LockRelease`, `PreCheckResult`;
  - `ImportRunStore`, `ImportRunRecord`, `RunInputs`, `FailureClass`, `FailureClassifier`, `SqlStateFailureClassifier`;
  - `PersonRecordNumberHoldings`, `ImportIdentifiers`, `PostgresSessionImportLock`, `RunState`;
  - the 500400 migration constraints, and the signatures of `RegisterValidation`, `ValidationSnapshot`, `AttestedPart` and `StoredSubmission`;
- S-3: `RecordPersonHandler`, `IssuePersonReferenceHandler` (outcome lines), `PersonCommandOutcome`, `PersonCommandResult`;
- S-4: `RecordAttestedMembership`, its handler, `DecideAndAppend`, `CommandOutcome`, `ApplicationRefusal`, `Appended`, `AttestedCitation`, `GovernanceAttestedMembershipAuthority`, and the `MembershipServiceProvider` bindings;
- Governance: `AttestedMembershipAuthorityCheck` (lines 1–80);
- tests:
  - `GovernanceAttestedMembershipAuthorityTest` (1–140), `GovernancePostgresTestCase` (seed helper and doubles), `AttestationReadsPostgresTestCase`;
  - `MembershipAttestedRecordingCallerTest`, `OrganisationPersonRecordCallerTest`;
  - `published-language.json`, the `ArchitectureRatchetTest` ceilings;
  - the Step 4 handler unit and PostgreSQL test names and pass assertions.

## 4 Findings by question

### A. Completeness and implementability
- **Slicing:** each slice is narrow and reviewable alone (§H, plan lines 329–336).
- **No explicit dependencies or gate prerequisites:** unlike Step 4 §H (its "Depends" column and the rule "No slice begins before every gate … is decided"), Rev 1's table has neither (S5R-9).
- **The pseudo-code has `pre.attested` / `pre.today` but nowhere to carry `stored`:** §C.1 line 105 says `preCheck()` "must also return the `StoredSubmission`", but `PreCheckResult` has no such field (`PreCheckResult.php` constructor). Either a private tuple or a `PreCheckResult` edit is needed. The edit is not listed among the edited accepted files (§H lines 342–347).
- **Hidden decisions:**
  - the closed set of run-failure reasons and row result or waiting reasons (S5R-8);
  - the "attach as previous" mechanism (S5R-5);
  - the Step 4 test edits "listed at RED" (S5R-1).
- **Ordering inconsistency:** the 5.4 acceptance covers the "end-to-end pass", and §G's end-to-end pass includes "the report matches" (line 299), but the report is slice 5.5.
- **No scope enlargement beyond S-5:** no Membership, Governance or Identity production file (line 349), and Steps 6–9 are excluded (lines 51–54).

### B. Executing the Importable rows
- **Ownership is respected:**
  - S-3 is Organisation's own context;
  - Identity is reached only through `IssuePersonReference` (§C.2 step b);
  - Membership is reached only through the S-4 handler via an Organisation port and adapter (§C.4).
- **No cross-context persistence:** the new tables are Organisation-owned (§D).
- **No authority is inferred:** "A passed pre-check is never treated as authority" (line 178). C-2 runs inside S-4 (`RecordAttestedMembershipHandler.php` docblock step 2; `DecideAndAppend.php:71`).
- **Per row:**
  - Importable = V's Importable ids (§C.2 step 2).
  - Source identity: (O, P, row) → deterministic keys (`ImportIdentifiers`, namespace `64351aa1-…`).
  - Destination: S-3 E/R; S-4 member id and fact id.
  - Repeat recognition:
    - S-3 recognises a replay by its recording key, then by import origin (`RecordPersonHandler.php:60`);
    - S-4 recognises one by its key and fingerprint (`DecideAndAppend.php:59`).
  - Duplicates are avoided by the deterministic ids plus kept intents.
  - Final outcome: the latest result per row (§D, highest `seq`).
- **Outcome classes stay distinct:**
  - refusal: pre-check `refused` versus row `refused (authority-<reason>)`;
  - held;
  - execution failure: run `failed`;
  - already-recorded;
  - success: `recorded`.
- **No held-row import and no new business rule:** §F adopts the parent tables unchanged.
- **Gap 1:** a row with a kept intent could be reclassified `changed-since-attestation` by the re-validation of §C.2 step 1 (S5R-3).
- **Gap 2:** parent step b's table lacks `invalid-input`, which `IssuePersonReferenceHandler.php:24-25` can return. Rev 1's "an unlisted value fails the run" (line 121) covers it, but it should be pinned by a test (S5R-13).

### C. Write-ahead intents and retry safety
**The intent is persisted before sending.** c0 freezes it in `protect` (one proven transaction, `PostgresSessionImportLock.php:67-113`), and only then does c send.

**Identity of an intent:**
- the partial unique index on (organisation_id, package, row_id) WHERE `released_at IS NULL` allows at most one kept intent per row;
- row ↔ intent ↔ S-4 command is 1 : ≤1 kept : 1 command, and the command is fully stored with `recorderFingerprint` (§C.3);
- the S-4 key is constant per row (`ImportIdentifiers::membershipIdempotencyKey`), so a re-frozen intent after a refusal reuses the key. That is safe because S-4 stores a key only on append (parent §2; `DecideAndAppend.php:90`, the key is passed to `append`).

**Interruption points:**

| Interruption | Recovery |
|---|---|
| before freeze | step a replays `already-recorded`; b is idempotent |
| after freeze, before send | the kept intent is sent in the next run (c0 is skipped) |
| after the S-4 commit, before the response | the kept intent is resent; the key check returns `ofAppended` with the original `Appended` (`DecideAndAppend.php:59-61, 146-147`) → `recorded` |
| after the response, before the result write | identical to the previous case |
| during release | the rows are already committed; release is informational (S5G-3) |

**Three idempotency layers, kept separate:**
- **the intent's:** first writer wins (`ON CONFLICT DO NOTHING` + re-read), immutability by trigger;
- **S-4's command:** key plus fingerprint. An identical resend gives the original `Appended`; a different fingerprint gives `idempotency_key_conflict` → run `failed (integrity)` (parent :276);
- **recovery of an uncertain outcome:** "no exception ever releases an intent" (line 144), so an uncertain outcome is always resolved by resending the same command.

Exactly-once delivery is not assumed.

**Concurrency:**
- The lock serialises runs. After a lost lock, a lockless process can still send S-3/S-4 calls for rows whose intents are already kept, because no protected write precedes a resend.
- Correctness then rests on idempotency, not on the guard.
- Observed S-4 behaviour in a concurrent identical send: a sender reaching the request stage after the other's append gets `membership_already_recorded`. The key is not re-checked there (`DecideAndAppend.php:67-69`; re-checked only after a decide refusal, :84-88). The row would then end `already-recorded` even though the fact is S-5's own (S5R-11).
- Rev 1 should adopt the parent's optional per-row lock check, at least after a Transient classification (S5R-6).

**Boundaries:**
- `protect` holds only the Organisation writes.
- S-3/S-4 run outside any transaction. S-4 requires this (`RecordAttestedMembership.php:18`), and `protect` refuses nesting (`PostgresSessionImportLock.php:70-72`).
- **The protocol is complete across the interruption points,** subject to:
  - S5R-3 (re-validation);
  - S5R-4 (report states);
  - S5R-6 (own-store transients);
  - S5R-7 (release and result written atomically).

### D. The `today()` conflict (gate S5G-2)
Full analysis in §6 below. **Conclusion:** the conflict is apparent. D-457 governs the recording date, and its plan §6.4 is option (c). Step 4 §C item 4 paraphrases Q-S5-6 (d) within a Step 4 handover note; it does not decide anything. I recommend (c), with the Principal's confirmation recorded as a dated clarification (precedents: the Step 4 plan's "Clarifications after approval", and the D-460 (c) reading in D-473).

### E. Gates
See §5.

### F. The cumulative report
**It can represent:**
- the package and snapshot (V);
- runs and their states and reasons (`runs()`);
- every row's validation outcome;
- the latest result per row with its run and reason, and E (results carry `entry`);
- citation and importer per intent;
- counts per final outcome and per waiting reason.

**It cannot represent:**
- the run-level importer and citation (S4R-12; an accepted, disclosed limitation, line 199);
- the lock release (not persisted; S5G-3).

**Gaps** (S5R-4):
- "taken from the row's **kept** intent" (line 196) is wrong for rows whose final result came from an S-4 refusal: their intent was released. The citation must come from the result's `intent_id`;
- no state is defined for a row with a kept intent but no final result (crash windows c/d: a fact may exist). It must read as "outcome unknown, re-run required", never as not recorded;
- no state is defined for a row never attempted.

**Reproducible from persisted records:** yes, once §D has the FKs and constraints of S5R-7.

**No success is claimed from an earlier stage:** rows are counted only from results (line 200).

### G. The Step 4 carry-forward
See §9.

### H. Architecture, persistence and risk
**Ownership and dependency direction are correct:**
- the Domain types `RowIntent` and `RowResult` hold opaque strings and `CalendarDate`;
- the ports are Application;
- the adapters are Infrastructure;
- `RefusalReason` is read only as `->value` (Q-S5-13 (i)).

**Tenancy:**
- the tables carry `organisation_id` on the organisation's routed database;
- the lock order is unchanged: session lock → reads/external calls (no transaction) → `protect` writes.

**Constraints:** the partial unique index and the release-once trigger fit the 500400/500500 precedents. Several constraints are not specified (S5R-7):
- FKs;
- uniqueness of (org, package, row, seq);
- value CHECKs;
- NOT NULL;
- forward-only `down()`;
- the `OrganisationMigrationSetTest` wording rule.

**Compatibility:**
- 500600 is purely additive; existing runs are untouched;
- reasons fit the runs CHECK `^[a-z][a-z0-9-]{0,63}$` (`500400:39-40`) only if the failure reasons are chosen accordingly (S5R-8).

**R2 is supported** (reproduced). Development and test only. I propose no production action.

### I. Sequencing and gates
- **5.1 → 5.6 is safe** in that order: row store, then recorder, then executor, then handover, then report, then close-out.
- **The table needs** a "Depends" column (slices and gates) and the Step 4 rule that no slice begins before its gates are decided and the previous slice is accepted (S5R-9). At present only the heading says "each stops for an independent review" (line 327).
- **Gate dependencies by slice:**
  - S5G-5 → 5.1;
  - S5G-1 and S5G-4 → 5.2;
  - S5G-2 and S5G-6 → 5.3;
  - S5G-3 → 5.4;
  - S5G-7, S5G-8 and S5G-9 → all slices.
- **Step 5 close-out (5.6)** must say expressly that it does not imply Steps 6–9 or S-5 acceptance. Rev 1 lines 51–54 exclude them from scope, but §H's 5.6 row does not say it.

## 5 The nine gate assessments

### S5G-1: Membership published-language +5
- **The question (line 366):** confirm the +5 entries `RecordAttestedMembership`, `RecordAttestedMembershipHandler`, `CommandOutcome`, `ApplicationRefusal` and `AttestedCitation`, with `RefusalReason` not listed.
- **Source:** D-457 Q-S5-13 (i), register line 2836; parent §6.6 (lines 322–326: "about 12" in total; Step 4 added 7 under D-473 G1, so +5 completes it).
- **Verified:** the baseline holds only `Membership\Domain\Member\MemberId` for Membership; the ceilings are 219/286 (`ArchitectureRatchetTest.php:49, 59`). `AttestedCitation` is a Domain value (`AttestedCitation.php`), disclosed with the precedent.
- **Consequences:** none on persistence or recovery. The adapter must not `use` `RefusalReason`, and its string values must be pinned by a test.
- **Needed:** before 5.2.
- **My recommendation:** **confirm** (already decided); the ratchet's RED/GREEN at 5.2 proves it.

### S5G-2: the source of the recording date
- **The question (line 367):** (a) a fresh read per intent; (b) one fresh read per run; (c) the pre-check `today`, passed explicitly.
- **Sources:** D-457 Q-S5-6 (d); parent §6.4; Step 4 §C (D-473); S4R-7.
- **Analysis:** see §6.
- **Effects:**
  - **(c)** adds no new failure path. It keeps `today()` read once per run, and the accepted test `test_a_pass_reads_today_exactly_once_and_opens_no_run` (`ExecuteAttestedImportHandlerTest.php:273`) stays true in substance.
  - **(a) and (b)** each add a calendar read after `open(Running)`. Its refusals (`Unavailable`, `NotEstablished`, `BeforeCalendar`) have no row or run mapping in the parent tables, so a new business mapping would be needed: parent stop condition §11 "a business rule … that §5 and §9 do not trace".
- **Needed:** before 5.3 (the intent content).
- **My recommendation:** **(c)**, with the clarification recorded (§12 Q1).

### S5G-3: surface the verified `LockRelease`
- **The question (line 368):** surface it in the result; never change the run state.
- **Code (`LockRelease.php:11-15`, `PostgresSessionImportLock.php:115-127`):**

| Value | Meaning |
|---|---|
| `Released` | PostgreSQL confirmed this session held the lock and freed it |
| `NotHeld` | this session did not hold it: lost earlier with its session, after which Laravel reconnected silently |
| `SessionEnded` | the unlock could not be verified, so the connection was dropped and PostgreSQL frees the locks of an ended session |

- **How it behaves today:**
  - `underLock` (`ImportRunLifecycle.php:41-56`) defaults to `NotHeld`, releases in `finally`, and returns the release only on a normal body (`LockedRun::ran`, `LockedRun.php:29`);
  - on a throwing body the release is lost (S5S3-6), so `handle()` (`ExecuteAttestedImportHandler.php:48-57`) drops it (D-483 O-2).
- **What a value means on a normal return:**
  - every Organisation write is proven inside `protect`;
  - so `NotHeld` or `SessionEnded` after a normal return means the lock was lost *after* the last proven write (`end`), or the unlock could not be confirmed;
  - committed rows and the run state are unaffected, and later runs simply acquire.
- **It can be surfaced without touching the state machine:** a field on `ImportExecutionResult`.
- **Correction needed:** Rev 1 line 185 says "in the result **and in the report of that call**". `ImportReport` is cumulative and read from persisted records, and the release is not persisted. It must be stated as **call-result only, not persisted, not in `ImportReport`, never affecting counts or state**.
- **Retry safety:** none. A non-`Released` value should be phrased as information ("lock lost after the last recorded write" / "release unverified; session closed"), never as failure.
- **My recommendation:** **Yes**, with that clarification.

### S5G-4: the G6 fixture redecision
- **The question (line 369):** (a′) the helper, with the organ established through Governance's command, a worked-out competence evaluation and C-2 answered by the real check; or (b) `RecordResolutionHandler`.
- **Sources:** D-473 G6 ("reconsidered at Step 5"); S4R-11 ("how the competence evaluation was produced only matters to C-2").
- **What is real and what is a stub:**
  - **Already real in Step 4:**
    - the Step 4 helper already establishes the organ through `EstablishOrganHandler` (`AttestationReadsPostgresTestCase.php:79`);
    - it already seeds with `CompetenceEvaluation::workedOut` (`:104`).
    - (a′) is therefore G6 (a) unchanged, plus C-2 evaluated for real. Rev 1 presents it as a change; it should say so plainly (S5R-10).
  - **Real production code:** Governance's `AttestedMembershipAuthorityCheck` and its reads of the stored resolution (`AttestedMembershipAuthorityCheck.php`).
  - **Test-supplied:**
    - the organ-establishment doubles `StubRecordingAuthority` and `InMemoryUnitsAsAt` (`GovernancePostgresTestCase.php:84-88`);
    - the competence evaluation itself, written by the test through a Domain `Resolution::record`, not produced by Governance's resolution command.
- **Real wiring versus the precedent:**
  - The S-4 precedent constructs the handler manually over the **default** connection: `new RecordAttestedMembershipHandler(new PostgresMemberRepository(DB::connection(), …), …)` (`GovernanceAttestedMembershipAuthorityTest.php:91`), after inserting an `organisations` row on the default DB (:89).
  - S-4's container wiring uses `RoutedMemberRepository` (`MembershipServiceProvider.php:121-122`) and the contextual authority binding (:138-145).
  - Rev 1's "through S-4's real wiring" (line 306) therefore goes further than the precedent: as far as I found, this would be the first PostgreSQL run of S-4's routed path.
- **Authority:** nothing invents authority in production, and Governance's ownership is not bypassed. In the test, however, the Authorised basis rests on a test-asserted evaluation. Disclose this.
- **Needed:** before 5.2.
- **My recommendation:** **(a′)**, with three conditions:
  1. describe it accurately;
  2. resolve the S-4 handler through the container (routed);
  3. add a stop condition: "the harness cannot hold the routed Membership ledger" (its tables and any `organisations` FK on the routed database are unverified).

  Option (b) belongs with the parent §8 end-to-end programme (step 7), if the Principal wants it.

### S5G-5: migration 500600
- **The question (line 370):** accept the design in §D (the kept-intent partial unique index, the release-once trigger, append-only results).
- **Sources:** parent §6.2 (first writer wins); precedents 500400 and 500500.
- **Assessment:** the design is sound in principle but incomplete (S5R-7).
- **Recovery:** `release` and `appendResult` for an S-4 refusal should commit in **one** `protect`. Otherwise a crash between them leaves a released intent with no result (benign: the row re-freezes) or a final result with a kept intent (benign: the row is skipped). Make it atomic and say so.
- **My recommendation:** **Yes, as a design**, after the S5R-7 additions; the PostgreSQL behaviour is unverified until 5.1's RED, and a contradiction is a stop condition (line 381).

### S5G-6: pull two tripwires forward
- **The question (line 371):** `AttestedMembershipRecorder` has exactly one consumer (the executor), and the executor names no Identity type.
- **Source:** parent §6.6 tripwires (lines 328–335).
- **Assessment:** these guard Step 5's own new files, so pulling them forward is proportionate. The file is not named in §H: by D-474 clarification 4, boundary checks live only in `OrganisationImportBoundaryTest` / `OrganisationImportCallerTest`. Name it (S5R-9). "Consumer" must exclude the adapter and the provider binding.
- **My recommendation:** **Yes**.

### S5G-7: the deviation from parent §10
- **The question (line 372):** accept the §H deviation and the listed edits to accepted files.
- **Assessment:** the new types are within §10's directories and tiers (the same precedent as D-473 G7). The list is incomplete; add:
  - `PreCheckResult` (the field and/or the docblock at `PreCheckResult.php:19-20`, "Step 5 captures its own, Q-S5-6 (d)", which (c) makes stale);
  - `ExecuteAttestedImportPostgresTest.php`;
  - the boundary/caller test file(s) for S5G-6.
- **My recommendation:** **Accept once the list is completed** (S5R-1, S5R-9).

### S5G-8: full SHA-256 hashes from Step 5 on
- **The question (line 373).**
- **Source:** D-486 O-1; evidence 27 §B already records the full hashes at `c333484d0` as a comparison baseline.
- **My recommendation:** **Yes**, plus "full hash before and after every planted fault" (the D-477 R42-4 practice).

### S5G-9: review cadence
- **The question (line 374):** per slice, or per pair.
- **Assessment:** per slice for 5.1–5.4 is right: 5.1 carries the unverified migration behaviour and 5.3 the protocol core.
- **Correction:** Rev 1 lets 5.5 and 5.6 share one review. The Step 4 precedent had a separate review of the step **as a whole** (D-486).
- **My recommendation:** per slice for 5.1–5.5, then a Step 5 as-a-whole review after 5.6. That review may absorb 5.5's if the Principal prefers.

## 6 The `today()` analysis in detail

**The exact texts:**
- **D-457 Q-S5-6 (d)** (register line 2836): "a row's recording date is the organisation's `today()` at the moment its write-ahead S-4 intent is created, frozen and resent verbatim until S-4 answers; only an S-4 refusal releases it; no exception ever does."
- **Parent §6.4** (lines 302–304, approved as Rev 2.1 by D-457): "a row's recording date is the organisation's `today()` **at the moment its write-ahead intent is created** (step c0) … Within one run, `today()` is read **once** at the pre-check and used for every intent created in that run, so no midnight split occurs within a run."
- **Parent §6.2** c0 (line 213): "recordingDate = today(O) captured now". This is a third phrasing inside the same approved plan.
- **Parent Q-S5-6 options** (line 438): (a) "once per run (**does not survive S5P-1**)"; (d) "today at the row's first S-4 attempt, frozen in the intent until S-4 answers".
- **Step 4 plan §C** dates bullet (line 199): "`today` is read once, for the date checks only. It is **not** Step 5's recording date: Q-S5-6 (d) requires `today()` captured at each intent's creation."
- **Step 4 plan §C** handover item 4 (line 233): "The `today` inside `pre-checks-passed` serves the date checks only (S4R-7). Step 5 captures its own `today()` per intent (Q-S5-6 (d))."
- **S4R-7** (Rev 2 review, lines 95–98): "The `today` in `pre-checks-passed` could be mistaken in Step 5 for the recording date; Q-S5-6 (d) requires `today()` captured at each intent's creation. Recommendation: … state … that the pre-check `today` serves the date checks only." Classified as an **OBSERVATION**.
- **D-441 (3)** (line 2740): "the recording date and the register's reference date are caller-supplied … S-5 … adds 'recording date ≤ the organisation's today' once S-6e exists".
- **S-4 semantics:**
  - the recording date is caller-supplied, and it is the day the authority is evaluated for (D-439 T-1, T-2; `RecordAttestedMembership.php:12-13`);
  - it is the decision date of the attested Admit (handler docblock step 3);
  - `effectiveAt > recordingDate` → `effective_date_after_decision_date` (`RecordAttestedMembershipHandler.php:55`);
  - C-2 checks d ≥ the effective day and d ≥ the decision day, with no upper bound (`AttestedMembershipAuthorityCheck.php` docblock 4).

**Chronology and authority:**
- D-457 (2026-11-30) decided Q-S5-6 (d) and approved §6.4.
- S4R-7 (2026-12-02) paraphrased Q-S5-6 (d) from the decision row's first clause only; it did not cite §6.4's second bullet.
- Step 4 Rev 2.1 wrote that paraphrase into §C.
- D-473 approved Step 4 Rev 2.3. Its decision text (line 2932) does not mention the recording date or `today`. Its gates concern Step 4 only (G3 is "a passing pre-check creates no running run").
- **Nothing in D-473 states that it supersedes or amends Q-S5-6.** The Step 4 sentence cites Q-S5-6 (d) as its own authority, so it cannot carry more than that decision.
- **Conclusion:** D-473 neither superseded nor deliberately clarified D-457 on this point. Its plan text paraphrases it inside a handover note.

**Is the conflict real?**
- The literal wording "Step 5 captures its own `today()`" conflicts with §6.4's "read once at the pre-check and used for every intent". So there is a textual conflict between two approved documents.
- A narrower reading reconciles them:
  - "at the moment its intent is created" fixes **which run's day** an intent freezes (the run that creates it, not the first run ever, and re-frozen after a release);
  - §6.4 operationalises "that run's day" as its single read;
  - S4R-7's actual concern was *implicit* reuse, which (c) removes by passing the value explicitly.
- **It is therefore apparent and resolvable,** but only the Principal can confirm the reading, because two approved texts are read differently on their face.

**The options as Rev 1 defines them (lines 152–159):**

| | (a) a fresh read per intent | (b) one fresh read per run | (c) the pre-check `today`, passed explicitly |
|---|---|---|---|
| Fits D-457 | the decision row's first clause, literally | partly | §6.4, literally |
| Contradicts | §6.4's "no midnight split" | — | Step 4's paraphrase (line 233) and the `PreCheckResult` docblock |
| Midnight | a run may split | no split | no split; later rows carry the earlier day |
| New failure points after `open(Running)` | yes, per intent | yes, one | none |
| Unmapped calendar refusals (a stop condition) | yes | yes | no |
| Effect on Step 4's once-only test | breaks it | breaks it | none (`clock->calls === 1`) |

**Coherence for every option:**
- The pre-check proved reference date ≤ T, part effective ≤ T and decision ≤ T, where T is the pre-check today.
- Any of the options gives a recording date R ≥ T.
- So S-4's `effectiveAt ≤ R` (start ≤ reference ≤ T ≤ R) and C-2's d = R ≥ effective and decision both hold.
- `part-not-yet-in-effect`, `before-decision` and `effective_date_after_decision_date` stay unreachable for fresh intents, except through a change of Governance data.

**Residual trade-offs:**
- **Under (c):**
  - rows frozen after midnight carry the previous day, bounded by the run's duration;
  - "≤ the organisation's today" (D-441 (3)) holds by construction, not by an explicit check (S5R-15: a zone re-establishment could in theory move `today` backwards);
  - kept intents resent on later days keep their day, which is the purpose of D-457 (d) under S5P-1.
- **Under (a):** each intent's day is closer to wall-clock time, at the cost of new failure modes and of §6.4.

**No amendment of either approved text is needed under (c).** What is needed:
- a dated clarification entry, appended to the Step 4 plan's "Clarifications after approval" without rewriting line 233, with a matching register line;
- a docblock correction in `PreCheckResult.php:19-20`, inside S5G-7.

**The precise question for the Principal:** "Q-S5-6 (d) as approved by D-457 (parent §6.4): is the recording date frozen into each intent the creating run's single pre-check `today`, passed explicitly to the executor (option (c)), with Step 4 §C item 4 read as forbidding only implicit reuse? Alternatives: (a) a fresh read per intent (§6.4 changed; new calendar-failure mappings needed); (b) one fresh read per run."

## 7 Slice-by-slice table

| Slice | Deliverable | Depends on (slices / gates) | Allowed production files | Tests and evidence | Review criteria | Principal decision before the next slice |
|---|---|---|---|---|---|---|
| 5.1 | the row store and migration 500600 | — / S5G-5, S5G-7, S5G-8, S5G-9 | `Domain/Import/{RowIntent,RowResult}`, `Ports/ImportRowStore`, `Infrastructure/Import/{PostgresImportRowStore,RoutedImportRowStore}`, migration, provider | unit; PostgreSQL: first writer wins, release CAS, trigger SQLSTATE and message, append-only, organisation scoping; FKs and uniqueness (S5R-7); `OrganisationMigrationSetTest` | the partial index and trigger as designed; forward-only | accept 5.1; authorise 5.2 |
| 5.2 | the recorder | 5.1 / S5G-1, S5G-4 | `Ports/{AttestedMembershipRecorder,RecorderAnswer}`, adapter, binding, `published-language.json` (+5), `MembershipAttestedRecordingCallerTest` | adapter unit (translation, `RefusalReason` strings pinned, day round trip, fingerprint stability); PostgreSQL against **routed** S-4 and the real C-2 (S5R-10); ratchet | no transaction around S-4; strings only | accept; authorise 5.3 |
| 5.3 | the executor | 5.1, 5.2 / **S5G-2**, S5G-6 | `ImportRowExecutor`, `OrganisationPersonRecordCallerTest`, the boundary/caller test (named) | every mapping row with a count pin; crash windows (a)–(d); later day; faults; failure reasons as a closed set (S5R-8) | S5R-3, S5R-5 and S5R-6 implemented | accept; authorise 5.4 |
| 5.4 | handover and result | 5.3 / S5G-3 | handler, `ImportExecutionResult`, `PreCheckResult` (S5R-9), binding | handler unit; **the Step 4 tests inverted, as listed (S5R-1)**; PostgreSQL end-to-end pass and waiting path (without the report) | G3 superseded explicitly; release surfaced as call-only | accept; authorise 5.5 |
| 5.5 | report | 5.1, 5.4 / — | `ImportReport` | unit and PostgreSQL, including uncertain and not-attempted states (S5R-4), O-4 wording, no personal data | reproducible from records | accept; authorise 5.6 |
| 5.6 | close-out | 5.1–5.5 | none | regression by name, fault audit with full hashes, evidence, guide 12 | states that it implies nothing about Steps 6–9 or S-5 acceptance | Step 5 as-a-whole review → the Principal |

## 8 Risk assessment

- **Captured adequately in Rev 1 (lines 387–395):** duplicates on retry; a false refusal on a later day; rows outside the set; coupling; transactions; personal data.
- **Not captured, or under-captured:**
  1. **Superseding accepted Step 4 evidence (G3)** without an explicit act (S5R-1).
  2. **First exercise of S-4's routed wiring on PostgreSQL:** harness availability of the Membership ledger on the routed database is unverified (S5R-10).
  3. **Lockless continuation after a Transient error:** idempotency, not the guard, keeps it correct (S5R-6).
  4. **Report truthfulness for uncertain rows** (S5R-4).
  5. **The S-4 fingerprint is algorithmically fragile:** `json_encode(get_object_vars(...))` depends on property order (`RecordAttestedMembership.php:38-45`). Any S-4 class change makes kept intents fail integrity (correctly fail-closed, but it blocks a package). The stop condition at line 377 covers it; worth stating as a risk.
- **Tier R2 is supported.**

## 9 Step 4 observation traceability

| Item | Source | Rev 1 location | Adequate? |
|---|---|---|---|
| D-486 O-1 (full hashes) | review :152; evidence 27 §B | S5G-8, §I | **Yes** (add hash before/after faults) |
| D-486 O-2 (stale header and date texts) | review :153; evidence 27 §C | not mentioned | **Not addressed.** Evidence 27 left it as written; Rev 1 should say "left as historical; no action" or carry it. Not closed. |
| D-486 O-3 (same-session concurrency) | review :154 | §J "Carried" (line 402) → parent step 7 | **Yes**, carried |
| D-486 O-4 (C-1 Found + GB-4 None wording) | review :155 | §C.6 line 201 | **Adequate.** The disjunctive wording is truthful; it cannot separate the two cases without a new reason code, which is rightly refused |
| D-483 O-2 (release dropped) | register :2992; review :127 | §C.5, S5G-3 | **Partly:** fix the "report of that call" wording (S5G-3) |
| G6 fixture redecision | Step 4 :380; S4R-11 | §G, S5G-4 | **Partly:** mis-described as a change; routed wiring unverified (S5R-10) |
| S4R-12 | Step 4 :262; Rev 2 review :123-126 | §C.6 line 199 | **Mostly:** intent data is sufficient and immutable, but must be read via the result's `intent_id` for released intents (S5R-4) |
| Same-lock handover | Step 4 :229-233; review :130 | §C.1, §E | **Yes**: extended, not wrapped; `open(Running)` through `protect`; `ImportLockLost` → nothing executes |
| `today` per intent | review :131 | §C.3, S5G-2 | **Yes, as a gate** (§6) |
| "Found is not authority" / C-2 | review :132 | §C.4 line 178 | **Yes** |
| Assertion-count variance | Step 3 close-out review :47, :55 | §J line 400 | carried; still unexplained |
| PBDIGIT-439 | backlog file | §J line 398 | carried. The phrase "RunInputs-style checks only where already defined" is vague; NUL is unreachable at execution because P is stored first (not verified by test) |
| S5S3-13 | Step 3 close-out review :35 | §J line 399 | carried |
| The id pattern repeated | Step 4 :467 | §J line 401 | carried |

## 10 Limitations

- I **ran no test, migration or PHP code**. The PostgreSQL behaviour of the proposed 500600 (partial index, trigger) is reasoned, not verified.
- I did not read `PostgresImportRunStore` in full, the S-3 repository internals, `ReferenceCompletion` in full, `RegisterValidation`'s body, the remainder of `AttestedMembershipAuthorityCheck` beyond line 80, or the full evidence 26.
- I did not verify that the harness's routed organisation database contains Membership's ledger tables (S5R-10).
- I did not verify whether `StoredSubmission` can be threaded through without a `PreCheckResult` change.
- I re-ran only the risk classifier, which prints only.
- My line numbers are from the files as read at main `ad4e79266` and worktree `674c1e241`.

## 11 Findings register

The category numbers are those of the commission:

| No. | Category |
|---|---|
| 1 | plan defect |
| 2 | conflict between approved decisions |
| 3 | question reserved for the Principal |
| 4 | implementation concern safe within an approved slice |
| 5 | future observation not blocking approval |

**S5R-1: MAJOR (category 1)**
- **Location:** plan §G line 275; §H lines 342–347.
- **Governing requirement:** D-473 G3 ("a passing pre-check creates no running run"); parent §6.2 (`running` on a pass); parent §11 and Rev 1 line 380 (a path outside the list is a stop condition).
- **Evidence:** `ExecuteAttestedImportHandlerTest.php:273-279` ("a passed pre-check opens no run (G3)"); `ExecuteAttestedImportPostgresTest.php:103-111` (the same); the 13 PostgreSQL tests are not mentioned in Rev 1.
- **Impact:** Rev 1's "the existing 19 handler tests stay green" is wrong; the pass-path assertions must be inverted, and the PostgreSQL file is outside §H's list.
- **Correction:**
  - list every Step 4 test edit now (unit and PostgreSQL, by test name), with the G2b/M1 precision;
  - state that G3 was Step 4-scoped and that its assertions are replaced by "a pass opens `running` before any row";
  - include all of this in S5G-7.

**S5R-2: MAJOR (categories 2 and 3)**
- **Location:** §C.3 lines 148–159; S5G-2.
- **Governing requirement:** D-457 Q-S5-6 (d) and parent §6.4, versus Step 4 §C lines 199 and 233 (D-473).
- **Evidence:** §6 above.
- **Impact:** the intent's content; the fingerprint.
- **Decision required:** the Principal confirms (c) as the reading of Q-S5-6 (d), recorded as a dated clarification, with no rewrite of approved text; plus the `PreCheckResult.php:19-20` docblock fix.

**S5R-3: MINOR (category 1)**
- **Location:** §C.2 step 1 (lines 109–113).
- **Governing requirement:** parent §6.8 truthfulness; §6.2 "after an append it stays frozen".
- **Evidence:** re-validation records `changed-since-attestation` for any V-Importable row no longer Importable. A row with a kept intent may already have an S-4 fact (window c). Own-record recognition (`PersonRecordNumberHoldings`) makes this unreachable today, but nothing in the plan forbids it.
- **Impact:** a possible false final outcome.
- **Correction:** a row with a kept intent is never reclassified; it proceeds to c (resend).

**S5R-4: MINOR (category 1)**
- **Location:** §C.6 lines 193–202.
- **Governing requirement:** parent §6.8; S5V-3; S4R-12.
- **Evidence:** "from the row's **kept** intent". Final rows reached by an S-4 refusal have only released intents. No state is defined for a kept intent without a result, or for a row never attempted.
- **Correction:**
  - take the citation and importer from the result's `intent_id`;
  - define the report states "outcome unknown (intent frozen; re-run)" and "not yet attempted";
  - test both.

**S5R-5: MINOR (category 1)**
- **Location:** §C.2 lines 128–129; open question 1.
- **Governing requirement:** S5V-1; `FailureClass::LockLost` ("stops writing", `FailureClass.php`).
- **Evidence:**
  - PHP cannot attach a `previous` to an already-constructed exception;
  - Rev 1 tries `end(failed)` even on `ImportLockLost`;
  - "the run is later marked interrupted" after a lost CAS is wrong: a lost CAS means the run is no longer `running` (`PostgresImportRunStore` `end` is `WHERE state = 'running'`).
- **Correction:**
  - no `end` attempt on LockLost;
  - on Fatal, attempt `end` and, if it throws, propagate the original and record the secondary by a named mechanism (e.g. a wrapper type carrying both), decided in the plan, not at RED;
  - correct the CAS sentence.

**S5R-6: MINOR (categories 1 and 4)**
- **Location:** §C.2 item 5; §F.
- **Governing requirement:** parent §6.2 (d) ("if this write fails: the run fails (own-store failure)"); §6.2 "optional: before each row, confirm the lock".
- **Evidence:** the classifier also marks wrapped own-store errors Transient (`SqlStateFailureClassifier` docblock item 3). Class 08 implies a lost session lock, yet "the run continues" into the next row's S-3/S-4 calls without a proven lock.
- **Correction:**
  - state that own-store write failures at c0/d fail the run per parent (d), or justify waiting;
  - after any Transient, prove the lock (a no-op `protect` or a `pg_locks` check) before the next external call.

**S5R-7: MINOR (category 1, within S5G-5)**
- **Location:** §D lines 204–229.
- **Governing requirement:** the 500400/500500 precedents; D-478 F1–F3 and the R21-6 wording rule.
- **Evidence:** §D does not specify:
  - FKs (row → package/row, `run_id` → runs, result `intent_id` → intent with the same (org, package, row));
  - `UNIQUE (organisation_id, package, row_id, seq)` and how `seq` is assigned;
  - CHECKs on result and reason values;
  - NOT NULLs;
  - forward-only `down()`;
  - atomic release + result.
- **Correction:** add them; the PostgreSQL tests pin each.

**S5R-8: MINOR (category 1)**
- **Location:** §C.2 item 6; §C.4.
- **Governing requirement:** S5V-6 (closed sets); runs CHECK `^[a-z][a-z0-9-]{0,63}$` (`500400:39-40`).
- **Evidence:** run-failure reasons ("integrity", "conflicting-attestations", own-store, programming) and the row result/waiting reasons are not enumerated.
- **Correction:** enumerate them as Domain enums pinned by `cases()` tests.

**S5R-9: MINOR (category 1)**
- **Location:** §H; risk-tier section.
- **Governing requirement:** parent §10 stop condition; D-474 clarification 4; the Step 4 §H "Depends" practice (R21-4, M4).
- **Evidence:** the edited-file list omits:
  - `PreCheckResult`;
  - `ExecuteAttestedImportPostgresTest`;
  - the S5G-6 test file (the risk tier lists `OrganisationImportBoundaryTest`/`CallerTest`, §H does not).

  The slice table has no dependencies or gates. The 5.4 end-to-end test includes "the report matches", but the report comes in 5.5.
- **Correction:** complete the lists, add the "Depends" column and the no-start rule, and move the report assertion to 5.5.

**S5R-10: MINOR (categories 1 and 4)**
- **Location:** §G "Fixture" lines 302–309; S5G-4.
- **Governing requirement:** D-473 G6; S4R-11.
- **Evidence:**
  - `AttestationReadsPostgresTestCase.php:79, 104` already does (a′);
  - the S-4 precedent uses `DB::connection()` (`GovernanceAttestedMembershipAuthorityTest.php:89-91`), not the routed `MembershipServiceProvider.php:121-122`;
  - the evaluation is test-asserted.
- **Correction:**
  - describe (a′) accurately;
  - resolve S-4 through the container;
  - add the stop condition "routed Membership ledger unavailable in the harness";
  - disclose the test-asserted evaluation.

**S5R-11: OBSERVATION (category 5)**
- **Location:** §C.4; §E.
- **Governing requirement:** D-440 (1).
- **Evidence:** in `DecideAndAppend.php:67-69` a request-stage domain refusal returns without re-checking the key. A concurrent identical send (only after a lost lock) can yield `membership_already_recorded` for S-5's own fact.
- **Impact:** report wording only; parent step 7 race.
- **Action:** note it in the guide and in the step 7 plan.

**S5R-12: OBSERVATION (category 1, wording)**
- **Location:** §E line 236.
- **Evidence:** S-4 returns `ofAppended` with the original `Appended`; there is no "already applied" outcome (`DecideAndAppend.php:146-147`).
- **Correction:** reword; the mapping to `recorded` is correct.

**S5R-13: OBSERVATION (category 4)**
- **Location:** parent step b table; Rev 1 line 121.
- **Evidence:** `IssuePersonReferenceHandler.php:24-25` can return `invalid-input`, which is not listed.
- **Action:** pin it as run `failed (integrity)` by a test.

**S5R-14: OBSERVATION (category 1)**
- **Location:** header line 3; §B; Next actions.
- **Evidence:** the plan cites worktree `1e022413d`; the actual HEAD is `674c1e241` (docs only). D-486 O-2 is not addressed.
- **Correction:** update the baseline; state O-2's disposition.

**S5R-15: OBSERVATION (category 5)**
- **Location:** §C.3 line 159.
- **Governing requirement:** D-441 (3).
- **Evidence:** "≤ the organisation's today" holds by construction, not by an explicit check; a calendar zone change could move `today` backwards.
- **Action:** disclose it; optionally assert it at freeze.

**S5R-16: OBSERVATION (category 5)**
- **Location:** open question 2.
- **Evidence:** reading the holdings once per run is sufficient: S-3 re-checks the number at step a (`RecordPersonHandler.php:65`) and maps to `changed-since-attestation`.
- **Action:** agree with the proposal.

## 12 Recommendations and questions for the Principal

1. **S5G-2:** confirm option (c) as the reading of D-457 Q-S5-6 (d) (exact question in §6), recorded as a dated clarification. No approved text is rewritten.
2. **Plan revision:** ask for a Rev 1.1, text only, answering S5R-1 and S5R-3 … S5R-10 and S5R-12 … S5R-14. A diff check against this list should suffice rather than a further full review, unless the Principal prefers one.
3. **S5G-1, S5G-5 (design), S5G-6, S5G-8:** approve as recommended. **S5G-3:** approve with the "call-result only, not persisted" clarification. **S5G-4:** approve (a′) with the S5R-10 conditions. **S5G-7:** approve the completed list. **S5G-9:** per slice for 5.1–5.5, plus a Step 5 as-a-whole review after 5.6.
4. **G3 supersession:** decide explicitly that G3's "no run on pass" is superseded for Step 5 by parent §6.2, and that the listed Step 4 tests are rewritten accordingly (S5R-1).
5. **D-486 O-2:** decide whether it stays an observation or is formally closed as "left as historical".
6. **Authorisation:** authorise slices only one at a time. Step 5 close-out does not imply Steps 6–9, S-5 acceptance, merge or production use.

## 13 Confirmation

I changed no file in either tree. I ran no test, migration, composer command or writing npm script; the only script run was the risk classifier, read-only, which only prints. I made no git write. I did not read `.env` or any secret. I made no decision reserved to the Principal: every gate position above is a recommendation.
