# Independent read-only review: S-5 Step 4 plan Rev 2 (PBDIGIT-433)

> **Provenance:** a fresh, strictly read-only reviewer subagent, commissioned by the Principal's "Independent Plan Review Commission — PublicDigit S-5 Step 4 Rev 2" (2026-12-02).
> - **Reviewed:** `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` at `dd23a7223`.
> - **Method:** file reads and non-mutating `git` only. No PHPUnit, no harness, no file written.
> - **Recording:** the report was returned as text and saved here verbatim by Session A, on the Principal's instruction ("save it"), 2026-12-02.

## A. Executive summary
Rev 2 fixes the substance of the earlier review:
- reads are sequential and stop at the first refusal;
- unlisted Governance reasons fail closed;
- GB-4 `Conflicting` maps directly to a refusal;
- the citation is validated before the lock;
- the Step 4/5 handover is written down;
- `AttestedPart` sits in Domain;
- the R2 path list is complete;
- the test matrix has the earlier review's tests 1–10;
- the Governance facts the plan cites match the code.

**The central S4P-1 fix (migration 500500) has a real defect in three-valued logic.** The proposed "VALID all-or-nothing CHECK" is not all-or-nothing:
- every partial-NULL combination (3 single-NULL and 3 two-NULL cases) makes the CHECK evaluate to NULL, and PostgreSQL accepts the row;
- integrity holds today only because of the complementary trigger (the INSERT requirement for all three inputs, and UPDATE immutability);
- so the defence in depth the plan claims for the CHECK does not exist. The one-line fix is in §D.

Two smaller problems:
- PHP `trim` and SQL `[:space:]` still disagree (`\f`, locale-dependent Unicode spaces, interior NUL), so S4P-16 is only partly resolved;
- the planned legacy-row test is a fair simulation of the UPDATE path, but does not test the CHECK on its own.

**Verdict: ACCEPT WITH CONDITIONS.** G2a should stay open until a small corrective revision fixes the predicate and the whitespace rule. G1, G3, G4 and G5 are ready; G2b and G6 are ready with conditions.

## B. Repository and candidate verification
- **Main repository** `nrna1`, branch `election-flow-updated`, HEAD `0df40f085`.
  - The two commits after the plan (`ef095539f`, `0df40f085`) are KnowledgeOS documentation from another stream, not S-5.
  - The working tree has many unrelated changes; the plan file is clean.
- **Plan file:** `docs/plans/20261202-0011-s5-step4-attestation-reads-prechecks-plan.md` (297 lines).
  - Last changed in `dd23a7223`; `git diff dd23a7223` on the file is empty, so the reviewed content is that commit.
  - Rev 1 = `3ee68853a`.
- **Worktree:** `nrna1-s5`, branch `organisation/s5-thin-import-coordinator`, HEAD `404eb2dcd`, status clean.
  - The foreign commit `e97f3612d` (EKS-119 hook propagation) is in the ancestry and correctly recorded in plan §B/§K.
- **Decisions:**
  - D-470 (plan only) exists (line 2914 of the decision record).
  - D-460 (c) ("importer and cited part … in Step 4, with C-1's types") and D-457 Q-S5-10 (a), Q-S5-12 (a), Q-S5-13 (i) exist.
  - The authorisation of Rev 2 has no separate decision entry (D-471 is unrelated; the next free number is D-472); plausibly under D-470 (S4R-10).
- **Prior review:** `dc9495722` exists, and its findings S4P-1 … S4P-18 match the plan's table.

## C. Independent findings

**S4R-1 — MAJOR. Blocks G2a as written.**
- **Evidence:** plan §D line 151 (the predicate), line 152 ("holds for … complete inputs"), line 274 (G2a "VALID all-or-nothing CHECK").
- **Concern:** `x ~ re` is NULL when x is NULL. With one or two inputs NULL and the rest valid, the first disjunct is FALSE and the second is NULL; FALSE OR NULL is NULL, and a CHECK accepts NULL. Partial inputs therefore pass the CHECK (truth table in §D).
- **Impact:**
  - no application path can create such a row (the INSERT branch requires all three non-NULL; the coalesce identity rule blocks UPDATE changes);
  - any trigger bypass would admit partial rows: `session_replication_role = replica` (the test tamper), `DISABLE TRIGGER` by the owner, or a later `CREATE OR REPLACE` that drops the INSERT branch;
  - the constraint-level guarantee G2a asks the Principal to approve is false;
  - the planned fault "INSERT input requirement omitted" will expose it at RED, likely tripping the stop condition in the middle of slice 4.3.
- **Recommendation:** use the corrected never-NULL predicate in §D; add CHECK-only tests (trigger bypassed) for all six partial-NULL combinations.
- **Blocks approval:** G2a only; a one-line fix.

**S4R-2 — MINOR / IMPLEMENTATION RISK. A condition on G2a and G2b.**
- **Evidence:**
  - plan §D line 154 claims PHP and SQL refuse the same values;
  - `ResolutionId`/`PartId` reject only `trim($v) === ''`; `ActorId` rejects `empty(trim($v))`;
  - PHP `trim` strips space, `\t`, `\n`, `\r`, `\0` and `\x0B`, but not `\f` (0x0C) or Unicode spaces;
  - PostgreSQL `[:space:]` includes `\f`, and is locale-dependent for non-ASCII; PostgreSQL text cannot hold an interior `\0`.
- **Concern:** a citation or importer of `"\f"`, or containing an interior NUL, passes the command and Governance, then fails the refused-run INSERT. `write()` (`PostgresImportRunStore.php:79-91`) turns the 23514/22021 error into `ImportStoreUnavailable`.
- **Impact:** fail-closed, but the decided refusal is lost and mislabelled as an unavailable store. The `' '`/`"\t"` tests do not reveal it.
- **Recommendation:**
  - pick one locale-independent ASCII rule and pin it on both sides, e.g. SQL `~ '[^ \t\n\v\f\r]'` and the same class in PHP (`preg_match('/[^ \t\n\v\f\r]/', $v)`);
  - reject `\0` in `RunInputs` and the command (cf. PBDIGIT-439);
  - test `"\f"` and `"\u{2003}"`.

**S4R-3 — MINOR.**
- **Evidence:** plan §G line 213; `ImportPostgresTestCase::tamper` (lines 60–68) uses `SET LOCAL session_replication_role = replica`.
- **Concern:** the tamper switches off the whole trigger, including 500400's INSERT rules. The row is not "inserted under the 500400 rules", and the 500500 ALTER (the VALID scan and the function replacement) never runs against a populated table.
- **Impact:** what matters after migration is the UPDATE path (the CHECK, the new trigger's UPDATE branch, `interruptStale`), and that path is exercised faithfully. The fidelity is adequate; the plan's wording overstates it.
- **Recommendation:** assert the tampered row has the legacy shape (`running`, reason NULL, `ended_at` NULL, inputs NULL); reword to "a row that bypasses the 500500 INSERT rule"; reuse the tamper for the CHECK-only partial-NULL tests (S4R-1), which fail under the Rev 2 predicate.

**S4R-4 — OBSERVATION.**
- **Evidence:** plan §D line 157 (the coalesce comparison; the S-3 precedent is 500200 lines 88–91).
- **Concern:** `coalesce(x, '')` treats NULL and `''` as equal, so changing a legacy NULL to `''` (or `' '`) passes the identity rule. Only the CHECK rejects it.
- **Recommendation:** explicit tests for UPDATE NULL → `''`, NULL → `' '`, NULL → a value, and a value → NULL. Optionally use the exact form `(NEW.x IS NULL) <> (OLD.x IS NULL) OR NEW.x <> OLD.x`, which avoids the word FROM (`OrganisationMigrationSetTest`).

**S4R-5 — MINOR.**
- **Evidence:** plan §F lines 177–189; `PostgresImportRunStore::write`.
- **Concern:**
  - the failure matrix has no row for "the refused-run write is rejected by the database": 23514/P0001 → `ImportStoreUnavailable`, 23505 → `ImportStoreIntegrityFailure`; the decided refusal is lost in both cases;
  - the plan does not say whether `RunInputs` validates itself (`ImportRunLifecycle::open` is an entry point separate from the command).
- **Recommendation:** add the matrix row; state that `RunInputs` enforces the same rule as the database (S4R-2).

**S4R-6 — MINOR.**
- **Evidence:** plan §G line 202 ("`\InvalidArgumentException` for an empty citation" among the handler's exceptions) against §C line 112 (the command validates before the lock).
- **Concern:** the test is inconsistent with the design, and no test shows that a malformed command never acquires the lock, so the S4P-8 fix is untested.
- **Recommendation:** make the handler case a fake adapter throwing Governance's own `\InvalidArgumentException`; add command-level tests (no `acquire`, no stale marking) for a blank or whitespace citation, package or importer.

**S4R-7 — OBSERVATION.**
- **Evidence:** plan §C lines 126–130.
- **Concern:** the plan does not say where the reference date (an ISO string in P) becomes a `CalendarDate`. The `today` in `pre-checks-passed` could be mistaken in Step 5 for the recording date; Q-S5-6 (d) requires `today()` captured at each intent's creation.
- **Recommendation:** state that the reference date is parsed from the stored P in Application (no Governance conversion), and that the pre-check `today` serves the date checks only.

**S4R-8 — IMPLEMENTATION RISK.**
- **Evidence:** plan §C line 111.
- **Concern:** the adapter fails closed on unlisted reasons, but a new Governance outcome case is not covered: a `match` without a default throws `\UnhandledMatchError`, a `\Error` rather than `AttestationAnswerUnexpected`.
- **Recommendation:** map outcomes exhaustively and throw `AttestationAnswerUnexpected` for anything unrecognised; pin it with a test.

**S4R-9 — OBSERVATION.**
- **Evidence:** plan §D line 164; evidence 17 line 29 ("inside a transaction Laravel uses the write connection").
- **Concern:** `open` runs only inside `protect`, so `useReadPdo: false` cannot be distinguished by any test on the harness.
- **Recommendation:** declare it GREEN at once with no behavioural RED, verified by the diff. The scope is acceptable: one argument in a statement being rewritten anyway.

**S4R-10 — PRINCIPAL DECISION.**
- **Evidence:** plan §H lines 248–253; parent §10 ("A path outside this list is a stop condition").
- **Concern:** the deviation is "recorded here as disclosed" but no gate asks for its acceptance. There is no decision entry for the Rev 2 authorisation.
- **Recommendation:** the Principal accepts the §10 deviation explicitly in the approval act, and records the Rev 2 authorisation with the gate decisions.

**S4R-11 — OBSERVATION (G6).**
- **Evidence:** `GovernancePostgresTestCase.php:150-160` (seeding confirmed accurate: Domain `Resolution::record` committed through `PostgresGovernanceStore`); the base set-up at lines 65–89 uses Governance unit doubles (`StubRecordingAuthority`, `InMemoryUnitsAsAt`).
- **Concern:**
  - a copied helper duplicates Governance's test internals and can drift;
  - establishing the organ through `EstablishOrganHandler` needs those doubles, which the plan does not mention;
  - a command-based fixture is not needed for Step 4: C-1 and GB-4 read stored state; how the competence evaluation was produced only matters to C-2 (S-4, Step 5).
- **Recommendation:** accept (a) for Step 4, confined to `tests/`; name the doubles; confirm each seeded attestation through the real C-1 (the adapter tests already do); decide the fixture again at Step 5.

**S4R-12 — OBSERVATION (G2b).**
- **Evidence:** plan §D line 163; `ImportRunRecord`.
- **Concern:** with `runs()` unchanged, a run's importer and citation cannot be read through the port.
- **Recommendation:** document that Step 5 and the report (§6.8) must not assume them. Any later audit or report need is a further, disclosed contract change.

**S4R-13 — OBSERVATION.**
- **Evidence:** `RegisterPackageAttestations.php:82` ("the only write is the boundary close").
- **Concern:** the published Governance "reads" write Governance's boundary on the routed, lock-holding connection, outside any transaction. This is consistent with the design; Organisation itself writes nothing to Governance.
- **Recommendation:** say so in guide 11.

## D. S4P-1 / G2a: migration 500500 analysis

Definitions:
- **A** = `(i IS NULL AND r IS NULL AND p IS NULL)`; `IS NULL` never yields NULL, so A ∈ {T, F};
- **R(x)** = `x ~ '[^[:space:]]'`: T for valid (has a non-whitespace character), F for `''` or whitespace-only, NULL for NULL;
- **Bp** = R(i) ∧ R(r) ∧ R(p);
- **CHECK** = A ∨ Bp; the row is rejected only if the result is F.

Key: V = valid, N = NULL, E = `''`, W = whitespace-only.

| # | (i, r, p) | A | Bp | A ∨ Bp | CHECK result |
|---|---|---|---|---|---|
| 1 | N,N,N | T | N | **T** | pass (intended) |
| 2 | V,V,V | F | T | **T** | pass (intended) |
| 3 | N,V,V | F | N∧T∧T = N | **N** | **pass (DEFECT)** |
| 4 | V,N,V | F | N | **N** | **pass (DEFECT)** |
| 5 | V,V,N | F | N | **N** | **pass (DEFECT)** |
| 6 | N,N,V | F | N | **N** | **pass (DEFECT)** |
| 7 | N,V,N | F | N | **N** | **pass (DEFECT)** |
| 8 | V,N,N | F | N | **N** | **pass (DEFECT)** |
| 9 | E,E,E | F | F | F | reject |
| 10 | W in any position, others V (`' '`, `"\t"`) | F | F | F | reject |
| 11 | N,E,V / N,N,E / N,W,N (NULL mixed with blank) | F | F (FALSE dominates ∧) | F | reject |
| 12 | V,V,E | F | F | F | reject |
| 13 | `"\f"` anywhere | F | F (PostgreSQL) | F | reject, but PHP `trim` accepts it (S4R-2) |

**Result:**
- all six partial-NULL combinations pass the CHECK;
- partial inputs are refused only by the trigger: on INSERT, the all-three-non-NULL requirement; on UPDATE, the coalesce identity rule;
- severity **MAJOR** (S4R-1): the guarantee the gate names is false, though not exploitable through the application path.

**Corrective predicate (never NULL):**
```sql
CONSTRAINT org_import_runs_inputs CHECK (
  (importer IS NULL AND resolution_ref IS NULL AND part_ref IS NULL)
  OR (importer IS NOT NULL AND resolution_ref IS NOT NULL AND part_ref IS NOT NULL
      AND importer ~ '[^ \t\n\v\f\r]' AND resolution_ref ~ '[^ \t\n\v\f\r]' AND part_ref ~ '[^ \t\n\v\f\r]'))
```
- **Proof that it is never NULL:** a regex term is NULL only if its column is NULL. In that case the same column's `IS NOT NULL` term is F, so the second disjunct is F; the first disjunct is never NULL. Hence the whole is T or F, and rows 3–8 become F.
- **Equivalent:** `num_nulls(importer, resolution_ref, part_ref) = 3 OR (num_nulls(…) = 0 AND <three regexes>)`.
- **The ASCII class** replaces `[:space:]` for locale independence; mirror it exactly in PHP (S4R-2).
- **Wording:** no "FROM <word>", so `OrganisationMigrationSetTest` is unaffected.

**Trigger (point 2):**
- **INSERT branch:** the all-three-non-NULL requirement remains necessary even with the corrected CHECK, since the CHECK allows all-NULL. With the trigger, all-NULL is legal only for legacy rows; the two are proper complements.
- **UPDATE branch:** extending the identity rule with coalesce is safe only together with the CHECK, because NULL and `''` are treated as equal (S4R-4).
- **Existing rules:** the identity rule (`organisation_id`, `run_id`, `package`, `started_at` with `<>` on NOT NULL columns), the transition rule and the delete/truncate refusal are kept under "every other rule unchanged". Keep the message wording (500400 line 62).

**Legacy recovery (point 3):**
- a pre-500500 `running` row has all-NULL inputs, so A = T under both the Rev 2 and the corrected predicate;
- the UPDATE identity rule compares `''` with `''`, so it passes; `running` → `interrupted` is allowed; `ended_at` is set (`org_import_runs_ended` holds);
- so `interruptStale` (`PostgresImportRunStore.php:31-38`) still recovers the row, and the S4P-1 recovery blocking is resolved;
- the tamper simulation is faithful for this UPDATE path, but not for "insert under the 500400 rules" or for the migration's scan of existing rows (S4R-3). Those properties are deterministic for all-NULL rows, so the residual risk is low.

**G2a recommendation:** keep G2a open; approve after a corrective revision that:
1. adopts the never-NULL predicate;
2. pins one ASCII whitespace class in SQL and PHP, plus `\0` rejection;
3. adds tests enumerating the partial-NULL cases at CHECK level (trigger bypassed) and through the application path, plus the S4R-4 UPDATE cases.

## E. Gate assessments (recommendations only)
- **G1: ACCEPT.**
  - The seven entries equal parent §6.6 and D-457 Q-S5-13 (i).
  - `GovernanceDays` and `NotTheRoutedOrganisation` are already listed.
  - Listed imports are not counted as violations, so ceilings 219/286 stay unchanged (`ArchitectureRatchetTest.php:49,59`).
- **G2a: keep open → ACCEPT WITH CONDITIONS after the corrective revision** (S4R-1, S4R-2, S4R-3, S4R-4).
- **G2b: ACCEPT WITH CONDITIONS.**
  - `RunInputs` (ActorId plus two strings) validates itself with the database's rule (S4R-2, S4R-5);
  - no change to `protect`, `underLock`, `end`, `interruptStale` or the lock (confirmed against `ImportRunLifecycle.php`);
  - `ImportRunRecord` unchanged, with the S4R-12 limitation documented;
  - the S5S3F-6 argument accepted as GREEN at once (S4R-9).
- **G3: ACCEPT.**
  - The handover (i)–(iii) is consistent with §6.2: a run opens only as `running` or `refused`; `failed` is reachable only from `running`; `protect` re-proves ownership.
  - No history for a pass is acceptable while there is no entry point. Add S4R-7.
- **G4: ACCEPT.**
  - Sequential reads with early stop mean a later read cannot hide an earlier refusal: once a refusal is decided, the only further operation is the `protect` write.
  - Lock loss → `ImportLockLost`, nothing recorded. Add the S4R-5 matrix row and S4R-8.
- **G5: ACCEPT.** `find` returns null (`PostgresImportStore.php:48-61`); nothing is recordable because of the FK to `org_import_packages`.
- **G6: ACCEPT WITH CONDITIONS** (S4R-11): the claim is accurate; confine the helper to `tests/`, name the doubles, decide the fixture again at Step 5.

## F. Finding-to-fix verification (S4P-1 … S4P-18)

| Finding | Rev 2 fix | Resolved? | Evidence | Residual | Disposition |
|---|---|---|---|---|---|
| S4P-1 MAJOR | VALID CHECK, INSERT rule in the trigger, legacy test | Recovery yes; CHECK defective | §D 151–159; truth table | partial-NULL passes the CHECK | **Partially resolved → S4R-1** |
| S4P-2 | identity rule covers the three inputs | Yes | §D 157 | coalesce treats NULL and `''` alike | Resolved (S4R-4 observation) |
| S4P-3 | fixture claim corrected; G6 | Yes | §B 86–88 = `GovernancePostgresTestCase:150-160` | doubles not named | Resolved (S4R-11) |
| S4P-4 | G1 = confirmation of Q-S5-13 (i) | Yes | §J 273; parent §6.6 | — | Resolved |
| S4P-5 | handover written | Yes | §C 143–146 | S4R-7 | Resolved |
| S4P-6 | sequential reads, early stop | Yes | §C 131–141; §G 199–201 | — | Resolved |
| S4P-7 | unlisted reasons fail closed; `Conflicting` mapped | Yes | §C 111, 122; `KnowledgeState` has `history-not-kept` | unknown outcome case (S4R-8) | Resolved |
| S4P-8 | command validates first | Design yes, test missing | §C 112–114; ids use the same `trim` rule | S4R-6 | Resolved with a test condition |
| S4P-9 | full path list | Yes (as recorded) | lines 43–50 | classifier not re-run (read-only) | Resolved |
| S4P-10 | §H disclosure | Disclosed, not gated | lines 248–253 | S4R-10 | Resolved with a Principal act |
| S4P-11 | `AttestedPart` in Domain | Yes | line 45, §C 91 | — | Resolved |
| S4P-12 | tests 1–10 + faults | Yes (all 10 present) | §G 191–235 | S4R-6; partial cases not enumerated | Resolved with conditions |
| S4P-13 | `runs()` unchanged; tests read the table | Yes | §D 163 | S4R-12 | Resolved |
| S4P-14 | S5S3F-6 fix offered | Yes | §D 164 | S4R-9 | Resolved |
| S4P-15 | §F reworded | Yes | line 177 | — | Resolved |
| S4P-16 | exact predicate; whitespace tests | Partially | §D 153–154 | `\f`, Unicode, NUL (S4R-2) | **Partially resolved** |
| S4P-17 | ordinals via `GovernanceDays::dayOf` | Yes | §G 210; `GovernanceDays` (day 0 = 0001-01-01) | — | Resolved |
| S4P-18 | G2a/G2b split | Yes | §J 274–275 | — | Resolved |

## G. Test-plan review
**Covered well:**
- every pre-check row and each of the six fields; GB-4 `Conflicting` regardless of the comparison; duplicates; date equality;
- order across groups; early stop; `today()` once;
- exceptions by name; unlisted reasons; the integrity catch scope; lock loss;
- a refused run with inputs; a pass with no row; reads outside `protect`;
- the day round trip with derived ordinals;
- PostgreSQL end to end against real C-1 and GB-4.

Unit tests with fakes cover ordering and early stop; the real guarantees (Governance refusing inside a transaction, routing, the database rules) are on PostgreSQL. That balance is right.

**Gaps (conditions):**
1. Enumerate all six partial-NULL combinations, at CHECK level (trigger bypassed) and through the trigger path. The CHECK-level cases are RED under Rev 2 (S4R-1).
2. UPDATE cases: NULL → `''`, NULL → `' '`, NULL → a value, a value → NULL, a value changed (S4R-4).
3. Whitespace `"\f"` and `"\u{2003}"`, and interior `\0`, at the command, in `RunInputs` and at the database (S4R-2).
4. A malformed command never acquires the lock; move the "empty citation" handler case to a fake adapter throw (S4R-6).
5. An unknown Governance outcome or reason → `AttestationAnswerUnexpected` (S4R-8).
6. A refused-run write rejected by the database → propagates, nothing recorded (S4R-5).
7. Planted fault: "the CHECK yields NULL for partial inputs".
8. Assert the legacy row's shape (S4R-3).

The ratchet expectation (+7 entries, ceilings unchanged) and the remaining planted faults are adequate.

## H. Residual risks
- **Blocking (G2a only):** S4R-1.
- **Conditional:** S4R-2, S4R-3, S4R-5, S4R-6, S4R-10, S4R-11.
- **Non-blocking:** S4R-4, S4R-7, S4R-8, S4R-9, S4R-13; the R2 tier was not reproduced (npm not run under the read-only rules).
- **Deferred:**
  - S4R-12 (run-level inputs not readable through the port);
  - the realism of the Step 5 fixture for C-2;
  - PBDIGIT-439 (NUL handling);
  - Q-S5-10 (a): a package with disagreeing attestations stays blocked for good (caveat C).

## I. EKS contribution record
- **Briefing:** `572e6a304e05483ea45cf75c0d709bcc` is present in `engineering/verification/observations/briefing.jsonl`: event `prepared`, outcome `refusal`, reason `MISSING_PACKAGE`, head `6b241cec88af…`, path `app/Contexts/Organisation/Application/Import/ExecuteAttestedImportHandler.php`, candidate context organisation. This matches plan lines 31–39.
- **Attribution:** no EKS recommendation is attributed in the plan.
- **No EKS input received.**

## J. Overall verdict
**ACCEPT WITH CONDITIONS.**
- The design is sound and traceable to D-457, D-460 (c) and D-470.
- The Governance boundary is respected: only published contracts; a routed organisation; no read inside a transaction; Found not treated as authority; no cross-context persistence in production code.
- Every S4P finding is resolved or materially addressed. S4P-1 is resolved for recovery but brings a new defect in the CHECK; S4P-16 is only partly resolved.
- The one MAJOR finding (S4R-1) is narrow, revision-fixable and has no application path, but it invalidates the constraint G2a asks the Principal to approve.

## K. Principal decision recommendations
- **Ready:** G1 (confirm); G3 (yes, with S4R-7 noted); G4 (yes, with S4R-5 and S4R-8 added); G5 (yes); G6 (a) with the S4R-11 conditions; G2b with the S4R-2, S4R-5 and S4R-9 conditions.
- **Keep open:** G2a, until a corrective plan revision:
  1. adopts the never-NULL predicate (§D);
  2. pins one ASCII whitespace class in SQL and PHP, plus `\0` rejection;
  3. adds the enumerated partial-NULL tests (CHECK-level and trigger-level), the UPDATE tests and the legacy-row shape assertions.
- **In the approval act:** explicitly accept the deviation from parent §10's file list, and record the Rev 2 authorisation (S4R-10).
- **Corrective revision:** required but small (Rev 2.1: §D, §F, §G); a re-review can be limited to those sections.
