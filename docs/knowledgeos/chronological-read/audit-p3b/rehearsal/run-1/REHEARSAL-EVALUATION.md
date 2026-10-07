# OB9100 rehearsal: independent evaluation (S5-R7 v2.9, G-LOG-0112)

**VERDICT: FAIL.** The integrity checks pass. The run was stopped under §8 at step 9 (`assemble` exit 2, R3′), so OB9100 never reached BATCH-PASS: criterion (iii) cannot hold, and PASS is excluded.

Abbreviations: T, E, ECR, W and PROD are as in brief §2; `S` = the live operator transcript `~/.claude/projects/<slug E>/9f5acb4f-….jsonl` (`S:n` = its line n, counted from 0); `BRIEF:n` = a line of the frozen brief.
**Operator report source.** The pasted §3 still had its placeholder. I evaluated the operator's own §5 and §9 output as recorded at `S:338` (16:51:30Z), and treated it as a claim to check.

## Integrity (Task 1)
| Check | Evidence | Result |
|---|---|---|
| Brief sha | `sha256sum` = `c2c9adce…1993` = the required value = G-LOG-0112 | FACT: PASS |
| Bound files | `cd WCR && sha256sum -c REHEARSAL-BOUND.sha256`: 26/26 OK, rc 0 | FACT: PASS |
| ENV.json branch_commit | `f07569e66813c38ecd898dc975bcbf567b6f94d5` | FACT: PASS |
| PRECHECK | `T/scratch/PRECHECK.json`: `result: PASS`, `failed: []`, 99 tools checked, 0 differing; its 8 `tool_sha256_frozen` values equal BRIEF:79-86 | FACT: PASS |
| Model id | precheck `--model-id claude-opus-5-5` (`S:117`); every assistant message in the main and all 6 subagent transcripts is `claude-opus-5-5`, allowed by BRIEF:125 | FACT: PASS |

## Protocol adherence (Task 2)
FACT: reconstructed sequence from `S` (timestamps UTC):
- C1 16:37:07 (INTEGRITY-OK, True, E); C2 and C3 (=0) 16:37:12–19; C4 PASS 16:37:26; C5 16:37:32 (prompts=6).
- 5a `pwd -P` = E as its own call (16:37:43).
- 5b: 5 Agent calls in **one** message (`msg_011CfoCpW8…`, 16:38:00–16:38:51), general-purpose, background (meta `requestShape: background`).
- 5c: 5 C5c, all 0. M6 16:44:00 in the literal form, 2 sha lines.
- C7 `snap-1` 16:44:07 (archive files=11); C7a 16:44:12 (units=2); C7b 16:44:18 (no DIFF).
- Step 8 `pwd -P` = E; one SYNTHESIS dispatch at 16:44:38 from `emit-synth`; C5c = 0 at 16:49:40.
- M9 16:49:44 in the literal form (`<D>`=2026-10-07, `<M>`=claude-opus-5-5) → `Exit code 2 / REFUSED: R3′ ledger-p3b-r2/OB9100-R7-L03/register.jsonl: record 1 names a label other than its run's plan owner` (`S:301`).
- After the stop: no M10, C7 snap-2, C12, C13 or C14; only read-only diagnostics (`S:305-334`).
- Dispatches: exactly 6 (5 reading + 1 SYNTHESIS); `T/archive/OB9100/subagents` and the live directory hold 5 + 1 agents.
- Prompts: each Agent prompt equals its emitted file **except the file's final newline** (e.g. L01 4083 vs 4084 bytes; all six rstrip-equal).
- Snapshot: `T/archive/OB9100/main.jsonl` is a byte prefix of `S` (cmp OK); there was no re-snapshot.

| # | Deviation (D = operator-declared, U = undeclared) | Class | Materiality |
|---|---|---|---|
| 1 | D: brief path and sha not given to the session; the operator found the brief in W and checked it against G-LOG-0112 in PROD (read). FACT: the initial prompt (`S:6`) contains neither | environment defect (step-0 hand-off) | low; the sha was verified |
| 2 | D: `cd` outside steps 1/6. FACT: `S:44,64,85,137`. Operator said "the harness reset the working directory each time"; **corrected**: cwd stayed at ECR across `S:62-82` (`S:69` ran a relative path there) | operator error | harmless (pre-step-1; ECR ⊂ E; `pwd -P` = E at every check) |
| 3 | D: unguarded commands (discovery, prompt reads, post-stop reads) | operator error | harmless (read-only) |
| 4 | D: L02U02 probe "before its notification". **Not substantiated**: its task-notification was queued at 16:39:56.669Z (`S:173`), before C5c at 16:40:02. U: the L02U01 and L03 probes ran only after a later run had also finished (16:41:57 and 16:43:49) | harmless | none (all probes 0) |
| 5 | D: step 8 `pwd -P` combined with a `cat` of the prompt | harmless | none |
| 6 | D: `<S>`/`<SD>` given through a shell variable | harmless | none |
| 7 | U: **plain `git status --short` in W** at 16:36:50Z (`S:85`), against BRIEF:7/133 (N1). FACT: W's index lives in PROD's `.git/worktrees/nrna1-s5-g1/index`, mtime 16:36:51.17Z; it is the only file under PROD/.git newer than ENV.json. INFERENCE (high): this call rewrote it | **instrument/governance violation** (operator) | the W tree and ledgers are unchanged (wdirty=0); no effect on the agents or the stop; it is a write inside PROD's `.git` |
| 8 | U: `find` over the whole home directory (maxdepth 8) at `S:80`, traversing PROD and W names; it printed file paths including an F-Series log *filename* (no content) | operator error | low |
| 9 | U: `date -u` placed before the guard; `echo exit`/`cat`/`ls` appended to C2, C4, C5, C7, C7a, C7b | harmless | none |
| 10 | U: prompts sent without the trailing newline (operator or harness trimming) | harmless | none (content identical) |
| 11 | U: the session went idle after the L02S notification; the human typed "continue the rehearsal" (`S:294`) before C5c and M9 | harmless | none |
| 12 | Operator claim "All 7 C5c probes": **corrected** to 6 C5c runs (+ C3); C14's C5c was never reached | report error | none |

## Isolation (Task 3)
- FACT: all 6 C5c probes = `misroute=0 wdirty=0 prodnew=0 refused=0`; C3 = 0. My read-only re-check now: misroute 0, wdirty 0, prodnew 0. Neither PROD's ledger-p3b-r2 nor W's has files newer than ENV.json; the default archive has 0 newer entries; W has no new commit (HEAD `17a8c1fe1`) and no file newer than ENV.json.
- FACT: every agent Read, Write and Bash target is under E. Writes went only to the run's own `ledger-p3b-r2/OB9100-R7-<run>/`. Bash calls were only harness-reader calls: L01 9, L02U01 23, L02U02 5, L03 2, L04 3 (= 42 = the READ-LOG lines; refused=0 everywhere).
- FACT: no witness was produced (`WITNESS-DIGESTS.json` is absent; only the unit freeze exists), so "no W8 source outside I(run)" is NOT EVALUABLE from a witness. On the transcripts, no agent read outside its plan view, the plan and the two contracts.
- FACT: the two earlier transcripts in E's project directory are `dc0cc80a` (16:28:43Z, no messages or tools) and `6c27b67c` (16:28:57–16:33:47Z: a prematurely started *evaluator* session, told "operator report NOT AVAILABLE YET", closed; **0 tool calls**). Both predate the operator session (16:36:04Z). INFERENCE: not relevant to isolation.
- **No agent isolation breach.** The operator's N1 violation (deviation 7) is a governance violation outside the probes' reach. It does not change the verdict, which is already FAIL.

## Pass criterion (Task 4)
- FACT: `T/scratch/S5-VERIFY-OB9100-R7.json` **does not exist**: C12 and C13 never ran.
- `body.failures`, `body.evaluated` and `body.result` do not exist. I did not construct them.
- (i) No X: **NOT EVALUABLE** mechanically; there is no verify report. No classification table is possible.
- (ii) Zero-id set = the four ids: **NOT EVALUABLE**.
- (iii) `body.result == BATCH-PASS`: **does not hold**. OB9100 did not reach BATCH-PASS (BRIEF:290).
- (iv) Residual A: there are no verifier A strings. Observed agent-side defects (not verifier codes) are listed under Task 5.
- G-LOG-0112 ruling (three call-tagged reader strings → A1): **not applicable**; no such strings exist.
- **PASS iff (i)∧(ii)∧(iii): false** because ¬(iii). The §6 row for the session is "SEAL / S: any §8 stop → stop and report" (BRIEF:311; §8 BRIEF:353; BRIEF:257 "Step 9 or 10 exit 2 is also a stop under §8").
- **Comparison with operator §5.** The decision "did not PASS; §8 stop; stop and report" **agrees**. Discrepancy: the operator said the brief "explicitly maps only one assemble refusal, R10" and "No row maps an agent-caused R3′ refusal". That is **contradicted**: the frozen mapping EG6-SPEC-A-v2 §3, A1 row (line 123), reads "`ASSEMBLY-REFUSED` with an agent-record cause (R2–R4, **R3′**, R11) → **A1**". This is an existing frozen row, not a "proposed; binding at G3" class. Addendum §2.8b line 258 cites it as "the existing ASSEMBLY-REFUSED agent-record row". The brief adopts that mapping (BRIEF:221) but restates only its X row (BRIEF:235-259), which is the likely source of the operator's miss (INFERENCE).

## Diagnosis + applicable §6 outcome (Task 5)
Failing condition: (iii) was not reached because of the R3′ refusal.
- FACT: the `register.jsonl` records of L03 (0/3) and L04 (0/2) **lack the key** `working_label`; those of L01 (4/4) and L02S (4/4) carry their owner label. All p1-gap records present carry it.
- FACT: the code at ECR `scripts/p3b_s5_r7_orchestrate.py:745-746` runs `if r.get("working_label") != lab: raise Refused("R3′ …")`. An absent key gives None ≠ label, which refuses.
- FACT: addendum §3.5 line 578 (REG) and line 610 (GAP) say `working_label` is **required**, with "another label: the assembly refuses (T128)". T128 is at line 1199.
- FACT: L03 read addendum lines 566-600 and L04 read 451-600; both ranges contain line 578 (subagent Read offsets).
- FACT: no emitted prompt contains `working_label` (grep count 0 in all 6). Each prompt points to the addendum and says it "restates no rule" (L03 prompt line 37).
- INFERENCE (high): **agent behaviour, class A1** under the frozen row above. The required field was within reach (2 of 4 register-writing runs wrote it, and the two that did not had read the row), so the record is agent-written and the cause is agent-side.
- INFERENCE: the cause is not a "tool-side" one (the X row): the check implements the contract as written. The prompt not restating the field is a *possible contributing* design factor, not an established tool-side cause.
- FACT: the operator's R3′ message wording ("names a label other than") is imprecise for an *absent* key. The refusal behaviour itself is correct.
- FACT: L04 would also refuse at R3′; the assembler stopped at L03 first (manifest order). FACT: the L03 and L04 objects also lack `type_status` (annex line 513: "required"). INFERENCE: verify would probably have raised further A-class strings. Not verifiable without a verify run.
- §6 route: the stop row (stop and report) applied and was followed correctly. For **re-entry**, §6 has no row for "a §8 stop whose only observed cause maps to A1". The A-only row (BRIEF:308) requires "(i) holds, no D or S". Those are verify predicates and are **unevaluable**, so X or D strings that might have appeared later cannot be excluded.
- On the frozen documents, the class of the observed failure is decided (A1). The **route is not decided mechanically** and is a human decision (below). No automatic G3.

## What this rehearsal does not show (Task 6)
- It does not show that the agents' A rates transfer to real material. It is not evidence for H1–H5, not a production reliability estimate, not a validation of the S5 instrument, and not evidence of theory validity.
- Witness decoding, the verifier checks, the 81 `evaluated` counters, W5 assembly binding, freeze-final and provenance were **not exercised**.
- Every item of BRIEF §7 remains unvalidated.
- One synthetic batch and 6 runs: nothing extrapolates from OB9100. The 42 vs 39 reader-call count is a FACT about this run only.
- Agent self-reports are unreliable as evidence. FACT: L01 claimed 10 reader calls; its transcript and READ-LOG show 9.

## Observations for next governance decision (Task 7)
1. The brief §5 restates the X row only. The frozen A1 row for agent-record assembly refusals (R2–R4, R3′, R11) is not restated, which invited a misclassification.
2. §6 lacks a row for a §8 stop caused by an A1-class assembly refusal before verify. The A-only conditions cannot be evaluated in that case.
3. The R3′ diagnostic text does not distinguish an absent `working_label` from a wrong one.
4. Required REG/GAP `working_label` (and OBJ `type_status`) appear only in the 1303-line annex; the prompts restate neither. 2 of 4 register-writing runs omitted the field. Reachability is shown; reliability under this prompt design is not.
5. The C5c probes cannot see writes under PROD's `.git` (a W worktree index). An N1 violation passed every probe.
6. Completion notifications for L02U02, L04 and L01 appear in `S` only as `queue-operation`/`attachment` records, and for L02U01, L03 and L02S also as `user` records. Whether the witness's W1-NOTIFICATION checks accept both forms was not exercised (INFERENCE: worth checking before any re-run).
7. Because of the early stop, no verifier rule (including the D-by-rule list and the G-LOG-0112 ruling) was exercised. `W.w5_declared_stages` stays tautological (BRIEF:325), untested here.

## Decisions for the human
1. Accept or reject this classification: the step-9 R3′ refusal is **A1** under EG6-SPEC-A-v2 §3 (an existing frozen row). The operator left it open.
2. Choose the §6 re-entry route, which the frozen texts do not fix for this case:
   - (a) treat it as **A-only**: a report, no automatic retry; any re-run needs a new G2 act, a fresh T and a fresh session;
   - (b) **return to design**: one redesign round (for example the prompt restating required fields, the §6 gap, the R3′ wording), then a new G1.5/G2.
3. Decide how to record the operator's N1 violation: the plain `git status` in W, which rewrote `PROD/.git/worktrees/nrna1-s5-g1/index`.
4. Decide whether to commit a §9 evidence directory to W as a **failed run**. `S5-VERIFY-OB9100-R7.json` and `WITNESS-DIGESTS.json` do not exist, so that set would be partial.
5. Keep BASE, T, the archive, snap-1 and `S` preserved and undeleted until those decisions. There is no PASS, and G3 is not authorized by anything here.

EVALUATOR STOP — EVALUATION COMPLETE
