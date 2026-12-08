# S-5 Steps 6–8: guards, PostgreSQL recovery and concurrency, planted faults and regression — tactical plan (CANDIDATE Rev 1)

## Header
| Field | Value |
|---|---|
| **Story** | PBDIGIT-433 |
| **Authority** | D-512 (the Principal, 2026-12-08): **preparation only**. No slice, code or test is authorised; the plan gets an independent review and the Principal's approval first, and each slice then needs its own GO |
| **Status** | **CANDIDATE Rev 1, not approved** |
| **Parent plan** | `docs/plans/20261130-1430-s5-thin-organisation-import-coordinator-tactical-design-plan.md` (Rev 2.1, D-457): §6.6 (tripwires), §7, §8 (the verification matrix, the PostgreSQL end-to-end programme, the planted faults, regression), §11, §11a, §13 steps 6–8 |
| **Previous step** | Step 5 plan `docs/plans/20261203-1217-s5-step5-attested-import-execution-plan.md` (Rev 1.4.1, D-491); **Step 5 accepted and closed (D-511)** |
| **Binding carry-overs** | evidence 39 §B (D-511 (1)(b)) |
| **Branch** | `organisation/s5-thin-import-coordinator` (`../nrna1-s5`, HEAD `b9fe033bf`, clean) |
| **Not authorised** | Step 9, S-5's acceptance, merge, push, deployment, production migration, production use |

Engineering briefing: ff4529f06f4544918696dab4e96e3b6b (briefing, exit 0; scope: --package docs/knowledge/portal/packages/organisation.yaml --path app/Contexts/Organisation/Application/Import/ImportRowExecutor.php --path app/Contexts/Organisation/Application/Import/ImportReport.php --path app/Contexts/Organisation/Infrastructure/Import/PostgresImportRowStore.php)

**EKS:**
- The briefing supplies 30 critical Organisation items. None is an S-5 Steps 6–8 decision; the governing records above decide every design answer here.
- **EKS contribution record** (unedited in substance):
  > - **Contribution:** briefing `ff4529f06f4544918696dab4e96e3b6b`
  > - **Delivery status:** briefing (prepared and printed)
  > - **Scope:** context `organisation`; the three paths above
  > - **Supplied:** 30 critical item(s): D-75, D-101, D-102, D-103, D-148, D-233, D-239, D-280, D-288, D-354, D-369, D-371, D-372, D-373, D-374, D-376, D-377, D-378, D-379, D-381, D-388, D-389, D-392, D-413, D-418, D-426, D-433, D-446, D-447, D-452; 10 by reference; 11 verification reference(s)
  > - **Limitations:** 0 conflict(s) and 4 gap(s). Absent from the extract does not mean inapplicable.
  >
  > This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.

## A. Objective and business place
- **The capability:** an organisation's attested member register becomes recorded memberships (S-5). This is the second step of the minimum capability:

  founded organisation → **attested register import** → in-force members → Newsletter R1 → root Forum.
- **What Steps 1–5 delivered:** the import, on the branch: submission, the pre-checks, the executor, the handover and the report (D-511).
- **What Steps 6–8 add before S-5 can be reviewed for acceptance (Step 9):** evidence that the import is **safe**. That means:
  - **guards:** no unauthorised caller, and no cross-context coupling;
  - **recovery and concurrency** proven on PostgreSQL, not only with doubles;
  - **the remaining faults planted**, and the regression run across the affected contexts.
- **No new business capability.** Two small production corrections are proposed; each needs the Principal's decision (§J).

## B. Current state (verified read-only, 2026-12-08, worktree `b9fe033bf`)
**The architecture guards present:**
- `OrganisationImportCallerTest`: no file outside Organisation names an S-5 import type, and the recorder port has one consumer.
- `OrganisationImportBoundaryTest`: Organisation Domain and Application import nothing of **Governance**; only the attestation adapter uses C-1/GB-4; the executor names no Identity, Membership or Governance type.
- `MembershipAttestedRecordingCallerTest`, `OrganisationPersonRecordCallerTest`, `MembershipLedgerIsolationTest`.

**Missing against the parent §6.6:**
1. There is **no Organisation-internal caller check**. Nothing proves that no Organisation production file (a controller, command, job or route) calls `SubmitRegisterPackageHandler`, `ExecuteAttestedImportHandler` or `ImportReport` (D-455: no production entry point).
2. "Organisation Domain and Application import no other context" is checked for **Governance only**, not for Membership, Identity, Platform or any other context. Only the executor itself is checked against all three.
3. **"No SQL on other contexts' tables"** has no test for `Infrastructure/Import`.

**PostgreSQL tests present:**
- the end-to-end pass, a re-run and the Identity-unavailable path (`ExecuteAttestedImportPostgresTest`);
- the report against the records (`ImportReportPostgresTest`);
- the row store's constraints and organisation scoping (`PostgresImportRowStoreTest`);
- the lock premise, another session refused, and a crashed run → `interrupted` (`PostgresImportRunLockTest`, Step 3);
- the recorder against the routed S-4 and the real C-2 (`MembershipAttestedMembershipRecorderPostgresTest`).

**Missing against the parent §8 "PostgreSQL, end to end"** (evidence 39 §B, R5X-9):
- crash windows c and d through the real adapter and S-4, with a re-run (also on a later day);
- an S-4 refusal through the whole handler;
- a run-failing refusal end to end;
- a two-connection race at the handler;
- two packages carrying one number;
- organisation B untouched by an import of A;
- personal data absent from logs and exceptions.

**The unit-test gaps of evidence 39 §B:** R5X-1, R5X-2, R5X-6, R53-5.

**The latent issues:**
- **R53-7:** `execute()` catches `ImportLockLost` by type, while the rest classifies by the exception chain.
- **R5X-5:** a shape reason against the results' `reason` CHECK.
- **R5X-6:** the original reason is lost when `end(failed)` itself throws.
- **R5X-7:** the run-end predicate against the report's.

## C. Design
### C.1 Step 6: guards
1. **G-INT (new, test-only):** no production file in `app/Contexts/Organisation/**` outside `Application/Import`, `Infrastructure/Import` and `OrganisationServiceProvider` names `SubmitRegisterPackageHandler`, `ExecuteAttestedImportHandler` or `ImportReport`. No file in `routes/` or `config/` names them (D-455). The same verification limits as `OrganisationImportCallerTest` apply (strings and reflection are not detected), and they are disclosed.
2. **G-CTX (extended, test-only):** Organisation `Domain/Import` and `Application/Import` import **no** `App\Contexts\<other>` type. The single exception is `App\Contexts\Shared` (`TenantId`, `ActorId`). It generalises the Governance-only check. The executor's narrower check stays.
3. **G-SQL (new, test-only):** SQL text in `Infrastructure/Import/**` names only tables `org_import_*`. Every other `org_…` table belongs to another owner (e.g. `org_memberships*` is Membership's, `org_person_records` is S-3's) and is reached through its port. The test extracts table names after `FROM`, `JOIN`, `INTO`, `UPDATE`, `TABLE` and `TRUNCATE`, and carries a self-test of its own pattern.
4. **R53-7 (production, test-first):** `execute()`'s outer catch classifies by the exception chain (`FailureClassifier::classify`), exactly as `own()`, `external()` and `finish()` already do. An exception that wraps an `ImportLockLost` anywhere in its chain then propagates with **no** `end` attempt (the lock-loss rule).
   - **Alternative:** a test-only guard that pins today's producers. **Decision J-1.**
   - **RED:** a recorder double throwing `new \RuntimeException('wrapped', 0, new ImportLockLost(…))` → today an `end(failed)` is attempted; after the fix, none is.

### C.2 Step 7: PostgreSQL end to end, recovery and concurrency (test-only; isolated harness, pinned image)
**Technique:** each fault is staged by **test-only container overrides** inside the test (a decorator bound to the port for that test), never by a production seam.
- `AttestedMembershipRecorder`, for S-4 faults (window c);
- `ImportRowStore`, for window d;
- `PersonReferences`, for Identity.

The decorators delegate to the real production adapters; the binding is removed afterwards (`forgetInstance`).

1. **Window c:** the decorator lets the real S-4 append, then throws a transient exception. The run waits (`membership-unavailable`), and the intent is kept. A re-run resends the kept intent, read back from PostgreSQL, and S-4 returns the original `Appended` → `recorded`. Exactly one membership and one fact exist.
2. **Window c on a later day:** as 1, but the re-run happens on a later organisation day (the database clock moved through the harness's existing clock fixture). The result is `recorded`, with the **original** recording date in the intent and the fact (S5P-1).
3. **Window d:** the decorator lets the real `appendResult` commit, then throws. The run fails `own-store-failure`. A re-run finds the result final and does not re-judge it: one fact, one result.
4. **An S-4 refusal through the handler (decision J-2):** `authority_undetermined + boundary-not-closed` → `waiting(authority-boundary)`. It is staged by a recorder decorator that holds Governance's decision-log head on a second connection during the first S-4 call (Governance's own technique, D-474 clarification 3). The run is `completed-with-waiting`, the intent is released with its result, and a re-run → `recorded`.
   - **`authority-date`** needs Governance's state to change between the pre-check and S-4 within one call. It is **not staged**, and is disclosed as such.
5. **A run-failing refusal end to end:** an `idempotency_key_conflict`. Before the run, the test records, through S-4 itself, a different command under the S-5 key of one row (`ImportIdentifiers::membershipIdempotencyKey`). The run fails `idempotency-key-conflict`, the intent is kept and has no result, and the report shows `outcome-unknown`.
6. **R5X-7:** a kept-intent row whose person record was removed between runs. First establish, on PostgreSQL, whether removal is possible at all (the person-record table's triggers).
   - If it is impossible, the evidence records "unreachable on PostgreSQL" with the trigger text.
   - If it is possible, the test pins what happens: the run must not end `completed` while the report says `outcome-unknown`. A divergence is a stop-and-report.
7. **The two-connection race at the handler:** a second connection holds the package's lock → `run-in-progress`, nothing recorded. After its release, a run succeeds. (The same-session case and the store-level race exist since Step 3; this is the handler on two backends.)
8. **Two packages carrying one member number,** executed one after the other: exactly one E for the number. The second package's row ends `changed-since-attestation` (S-3 `member-number-held-by-another-record`) or `held`, as the tables say.
9. **Two-organisation isolation end to end:** importing A's package leaves every S-5, S-3 and Membership table of organisation B unchanged (row counts and contents compared before and after).
10. **Personal data:** a run whose rows wait and fail leaves no name or e-mail in the exception messages, the report or the evidence (synthetic only).
11. **S5R-11** (a concurrent identical send after a lost lock): documented in guide 13. Its staging would need two processes after a lost lock; that is **not staged**, and is disclosed.
12. **PBDIGIT-443** (a snapshot for the report): **decision J-3**. Recommended: **not in this plan**; reports are taken after runs (guide 12 part 5).

### C.3 Step 8: faults, unit gaps, regression
1. **Unit gaps (test-only):**
   - **R5X-1:** a lost lock on the final `end` → exactly one `end` call, and the very lock-loss instance propagates. The double gets a once-only lock loss.
   - **R5X-2:** failure switches in the doubles for `keptIntents`, the holdings read and `freeze` → `own-store-failure` each.
   - **R53-5:** a re-run citing another agreeing part, and naming another importer, resends the kept intent unchanged.
2. **R5X-5 (production, test-first; decision J-4):** a reason written with `changed-since-attestation` is the validation reason, and `invalid-shape:<field>` fails the results CHECK. Options:
   - **(a)** the executor writes a CHECK-safe reason through one pure mapping: `invalid-shape:startDate` → `invalid-shape-start-date`, and the other values unchanged. A test pins every `RegisterValidation` reason to the CHECK pattern. **Recommended:** small, Organisation-only, no migration.
   - **(b)** a new migration widens the CHECK (a schema change).
   - **(c)** a test pins that re-validation can reach only CHECK-safe reasons. Today that is false for the shape rules, which are unreachable only because validation code is unchanged.
3. **R5X-6 (decision J-5):** when `end(failed, <table reason>)` itself throws, the second attempt records `own-store-failure`, and the original reason is lost. Options:
   - **(a)** keep the behaviour, and pin it by a test and a plan note. The exception chain still carries the cause.
   - **(b)** carry the original reason in the `ImportRunEndFailed` message (production).

   **Recommended: (a).** The run row is not the place to record a failure that could not be recorded.
4. **The plan faults not planted in Step 5,** each on scratch copies or a temporary worktree, never a repository edit:
   - a plain transaction around S-4 inside the executor (the PostgreSQL end-to-end test must refuse it: S-4 refuses inside a transaction);
   - a contact written on an existing record (S-3; the People tests);
   - the run end without compare-and-set (the run store; `PostgresImportRunLockTest`);
   - the executor naming an Identity type (a temporary worktree, so the architecture test reads the planted file);
   - **plus Step 7's faults:**
     - the recorder decorator's append not re-sent;
     - the re-run using a new `today()` (window c on a later day must fail);
     - the isolation check pointed at A instead of B (the test must fail).
5. **Regression:**
   - Organisation, Governance, Identity, Platform and Membership, unit and PostgreSQL, with the Organisation directory run explicitly;
   - Architecture (72 × 08006 not run, counted by name);
   - the full isolated suite compared test by test with the 15 PBDIGIT-432 failures.
6. **Guide 13** (`developer_guide/organisation/13_s5_steps6_8_guards_recovery_faults.md`), evidence 40 onward, and the records.

## D. Slices (each test-first; each stops for review; each needs its own GO)
| Slice | Content | Production files | Test files | Review (decision J-6) |
|---|---|---|---|---|
| **6.1** | G-INT, G-CTX, G-SQL | none | edit `tests/Architecture/OrganisationImportCallerTest.php` (G-INT), `tests/Architecture/OrganisationImportBoundaryTest.php` (G-CTX, G-SQL) | with 6.2 |
| **6.2** | R53-7 (if J-1 = fix) | edit `app/Contexts/Organisation/Application/Import/ImportRowExecutor.php` (the outer catch only) | edit `tests/Unit/Contexts/Organisation/Import/ImportRowExecutorTest.php` | independent review of Step 6 (6.1 + 6.2) |
| **7.1** | C.2 items 1–6, 10: recovery, refusals, R5X-7, personal data | none expected (a needed production change is a stop-and-report) | new `tests/Feature/Contexts/Organisation/Import/ImportRecoveryPostgresTest.php` | with 7.2 |
| **7.2** | C.2 items 7–9: race, two packages, isolation | none | new `tests/Feature/Contexts/Organisation/Import/ImportConcurrencyIsolationPostgresTest.php` | independent review of Step 7 |
| **8.1** | C.3 item 1: unit gaps; item 3 (if J-5 = a) | none | edit `ImportRowExecutorTest.php` | with 8.2 |
| **8.2** | C.3 item 2: R5X-5 (if J-4 = a) | edit `ImportRowExecutor.php` (the reason written with `changed-since-attestation`) | edit `ImportRowExecutorTest.php` | with 8.1 |
| **8.3** | C.3 items 4–6: the faults, regression, guide 13, evidence, the close-out | none | none new | independent review of Step 8, then of Steps 6–8 as a whole; then Step 9 |

**Rules:**
- **No Membership, Governance or Identity production file.** No R3 path.
- **No migration.** J-4 (b) would add one, and is not recommended.
- **A path outside this table is a stop condition.**
- **Test-only container overrides** stay inside test files.

## E. Risk tier
`npm run engineering-path:classify` over the intended paths printed **Risk tier: R2 (plan required (EP-01))**:
- **R2:** `ImportRowExecutor.php`, `ImportReport.php`, `tests/Architecture/OrganisationImportCallerTest.php`, `tests/Architecture/OrganisationImportBoundaryTest.php`;
- **R1:** `Infrastructure/Import/PostgresImportRowStore.php`, assessed as a possible G-SQL fix target; not expected to change;
- **R0:** the unit and the new PostgreSQL test files.

No R3 path. Reclassify if the paths change.

## F. Verification and evidence
- **Per slice:**
  - RED, then GREEN;
  - planted faults with exact changes and full SHA-256 hashes before and after (as S5G-8);
  - the Organisation unit suite;
  - the PostgreSQL files concerned and the Organisation directory (isolated harness, pinned image `postgres:15@sha256:7da5d534…`);
  - Architecture (72 × 08006 not run, never "passed").
- **Test-only slices whose new tests pass at once,** because they prove existing behaviour (most of 6.1 and 7.x), are **declared** GREEN-at-once. Their proof is a planted fault that makes each new test fail. They are never faked RED.
- **At 8.3:** the full regression of C.3 item 5.
- **Evidence** continues at 40 in `docs/publicdigit/organisation/evidence/2026-11-30-pbdigit433-s5/`, with `SHA256SUMS`.
- **`bootstrap/cache/services.php`** is restored after every run, and the restore is reported.

## G. Stop conditions
- A Membership, Governance or Identity production change becomes necessary.
- A Step 7 test shows a production defect: stop and report. The fix starts with that failing test, under its own authorisation.
- The harness cannot stage a planned fault without a production seam: report it, and do not add a seam.
- R5X-7 shows a reachable divergence.
- A business rule is needed that the parent §5 and §9 do not trace.

## H. Carry-over map (evidence 39 §B → this plan)
| Carry-over | Where |
|---|---|
| R53-7 | 6.2 (J-1) |
| R5X-7 | 7.1 (C.2 item 6) |
| R5X-9 | 7.1 and 7.2 (C.2 items 1–5, 7–9) |
| PBDIGIT-443 | J-3 (recommended out of this plan) |
| R5X-1, R5X-2, R53-5 | 8.1 |
| R5X-5 | 8.2 (J-4) |
| R5X-6 | 8.1 (J-5) |
| the unplanted plan faults | 8.3 |
| S5R-11 | guide 13 (C.2 item 11) |

## I. Risks
| Risk | Control |
|---|---|
| a test override leaks into another test | bound per test, removed in `tearDown` with `forgetInstance`; the Organisation directory run in full after each slice |
| staging the boundary hold deadlocks the harness | Governance's own technique (D-474 clarification 3), with a statement timeout on the holder |
| the later-day clock fixture is unavailable for the organisation clock | stop and report before inventing a seam (§G) |
| the full suite's 15 pre-existing failures hide a new one | the comparison by test name, not by count |
| scope creep into the snapshot report | J-3 |

## J. Decisions for the Principal (open; recommendations given, none decided)
| # | Question | Options | Recommendation |
|---|---|---|---|
| J-1 | R53-7 | (a) fix the outer catch to classify by chain; (b) a guard test only | **(a)**: one line, test-first, closes a latent wrong `end` |
| J-2 | Which S-4 refusal is staged through the handler | (a) `authority-boundary` (stageable); (b) also attempt `authority-date` (needs Governance change mid-call) | **(a)**, disclosing (b) as not staged |
| J-3 | PBDIGIT-443 in this plan | (a) out; (b) in, as a Step 7 slice (a port or adapter change) | **(a)** |
| J-4 | R5X-5 | (a) a CHECK-safe mapping in the executor; (b) widen the CHECK by migration; (c) pin only | **(a)** |
| J-5 | R5X-6 | (a) keep and pin; (b) carry the reason in the exception | **(a)** |
| J-6 | Review cadence | (a) one independent review per step (6, 7, 8) plus the whole; (b) one per slice | **(a)**: the test-only slices are paired with their step's production slice |

## K. Progress
- [x] D-512: preparation authorised.
- [x] Plan Rev 1 drafted (this file); risk tier R2; EKS briefing `ff4529f0…`.
- [ ] Independent review of Rev 1.
- [ ] The Principal's decisions J-1 … J-6 and the plan's approval.
- [ ] Slices 6.1 … 8.3, each with its own GO.

## L. Next actions
1. **Session A:** commission an independent review of this plan (read-only).
2. **The Principal:** decide J-1 … J-6 and approve, or not.

## M. Traceability
- **Decisions:** D-455, D-457, D-474 (clarification 3), D-489, D-491, D-498, D-501, D-503, D-506, D-509, D-511, D-512.
- **Records:** evidence 38, 39; the whole-step review `7a70a9e1e`.
- **Backlog:** PBDIGIT-432, PBDIGIT-443.
- **Story:** PBDIGIT-433.
- **Plans:** the parent plan Rev 2.1 §6.6, §8, §11a, §13; the Step 5 plan Rev 1.4.1.
