<!-- Independent evaluation of rehearsal run-2: byte copy of the evaluator's final report, session a466c359-802b-4bd8-b148-e282f219562f, message at 2026-10-07T20:22:59.832Z. Its only other copy is that transcript. -->

**INPUT CHECK:** (a), (b) and (c) are all present. Item (b) ends `OPERATOR STOP — REHEARSAL COMPLETE.` with a trailing full stop. That full stop is in the operator's original output: the transcript's final message 86aa309d #76 is byte-identical to §4, and Annex A itself ends that sentence with a full stop. So the check passes.

### E1. Verdict on the rehearsal

**FAIL.** Two causes ended the run, either of them enough on its own:

1. **The §8 stop at step 2.** Claude Code's auto-mode classifier denied the literal C2 command (`ls -t ~/.claude/projects/`) with "[Auto-Mode Bypass]" (86aa309d #52 → #53, 20:08:08.795Z). Without C2, `<S>` was never located. Criterion (iii) BATCH-PASS was not met. (i) and (ii) cannot be evaluated because no verify report exists. The brief says the rehearsal passes only if all three hold, so it fails.
2. **A G-LOG-0115 F5 breach that the operator could not have seen.** A git commit was made on PROD at **20:00:07Z**: `cbe67946f`, branch `knowelegeos-modelling`, "exec(knowledgeos): F-LOG-0236 — cross-check r10 …". That was about 2 minutes after step 0 (ENV.json was written at 19:58:11.25Z) and before the session started (20:07:37Z). A `gitnew` re-check now gives **22**: 17 objects, index, COMMIT_EDITMSG, HEAD log, a refs log and a branch ref, all timestamped 20:00:07Z. F5 says "A `gitnew` > 0 for any reason ends run-2 (§8)". C3 would have stopped the run at step 3.

How to classify it: the run failed because of the execution environment and the procedure. It produced no evidence about the instrument, the agents or the theory. No X, D, A, S or U failure string exists, because nothing was dispatched, assembled or verified.

### E2. Verdict on the operator report

**CONFIRMED-WITH-CORRECTIONS.** Within what the operator could observe, the main claims hold:
- the brief's sha was checked first;
- C1 passed and `pwd -P` equalled E;
- C2 was denied, and the operator stopped immediately and substituted nothing;
- there was no dispatch, no write to W, PROD or the ledgers, and no search;
- the evidence was staged in T/scratch/run-2 with correct sha256 values;
- the outcome is FAIL.

Corrections:
- The operator did not run C1 and C2 literally. Both had `date -u +%FT%TZ;` added at the front, and C1 also had `; echo exit=$?` at the end. The report does not declare this, and the staged report's line "no deviation of procedure performed" overstates.
- C1 and `pwd -P` were sent in parallel, not one after the other.
- The C2 time is given as "20:08Z". The call went out at 20:07:56Z and was denied at 20:08:08.795Z.
- The report does not say that the first message arrived inside a `<pasted_content>` wrapper.
- It calls the stop "a failed check", but the step 2 condition was never evaluated, so it did not fail as such. It is still a stop.
- The operator could not see the F5 breach, so the report does not mention it.

None of these changes the outcome.

### E3. Verification table

| # | Claim | Evidence | Status |
|---|---|---|---|
| 1 | Brief r4 sha, check file, branch_commit | sha `1113065…38da` ✓. `sha256sum -c` in WCR: 26/26 OK, rc=0. T/ENV.json `branch_commit` = `4e1636f3…`, and C1 printed `True` (#48) | VERIFIED |
| 2 | PRECHECK.json | Absent, because C4 never ran (T/scratch holds only run-2/) | NOT REACHED (verified absent) |
| 3 | Served model | 86aa309d: only `claude-opus-5-5`. No `subagents/` directory. a59d335a: `claude-opus-5-5`, no tool calls | VERIFIED |
| 4 | Run-1 untouched | Brief r3 sha is `c2c9adce…1993`. `git diff --stat bd40990ed HEAD -- …/run-1` is empty. Files in the run-1 BASE newer than the step-0a baseline: 0 of 792 | VERIFIED |
| 5 | F1 | The text inside the wrapper equals Annex A (G-LOG lines 1812–1823) byte-for-byte: both sha256 `f21eacfa…5ccb`. The raw message adds `\n\n<pasted_content id="60cd">\n` before it and `\n</pasted_content id="60cd">\n` after it. No other user message came in, only tool results. The sha was checked first (#26). No search. Git use was limited to the literal C1 commands | VERIFIED, with a byte caveat (see E5) |
| 6 | F5, gitnew | The session ran no C3 or C5c. Re-check now: **gitnew=22**, all at 20:00:07Z, between step 0 and the session start. The Annex B commit has not been made, so it cannot be the source | **CONTRADICTED (F5 breach, not by the operator)** |
| 7 | F4 | No files in W newer than ENV.json (outside .git: 0). wdirty=0. W HEAD is still `3d1f82582` and `run-2/` is absent. Staged sha values match #73. The staged ENV.json is byte-identical to T/ENV.json | VERIFIED. Annex B not made |
| 8 | Probes and quiet period | No probes ran. Re-check now: misroute=0, **gitnew=22**, wdirty=0, prodnew=0, refused not applicable (no ledger directory). On surfaces the probes do not cover: **15 PROD working-tree files outside chronological-read were modified between 19:59:03 and 20:00:09Z**. W ignored files: 0 new. T: only scratch/run-2 is new. Deletions or backdated mtimes cannot be detected | CORRECTED (activity found) |
| 9 | Step log | #26 sha 20:07:42Z. #36 Read. #46 C1 at 20:07:53Z, exit 0, with the date prefix and exit-echo suffix added. #47 `pwd -P` in parallel. #52 C2 with the date prefix added, denied at 20:08:08Z. #57, #65, #69, #72 are §9 reporting. 9 tool calls in total | CORRECTED (non-literal decoration) |
| 10 | Prompts verbatim | No dispatch | NOT REACHED |
| 11 | C5c, markers, snapshots | None | NOT REACHED |
| 12 | Stop honoured | After #53 there was no pipeline step, only existence checks, a copy of ENV.json, the report write and sha256sum | VERIFIED |
| 13 | Deviations | See E5 | CORRECTED |
| 14 | Assembly refusal | Not reached | NOT APPLICABLE |
| 15 | Verify classification | Not reached | NOT APPLICABLE |
| 16 | Overall result and §6 row | FAIL. §6 row "SEAL / S: any §8 stop → stop and report". The operator's staged report names this row; the final message just says "§8 stop" | VERIFIED |
| 17 | working_label, type_status, REQUIRED FIELDS | No prompts were emitted and no runs happened | NOT EXERCISED |
| 18 | R3′, gitnew, hand-off | R3′ was not exercised. The session never ran the `gitnew` probe, though the re-check shows it would have fired. The hand-off sha check was exercised and passed. F4 staging was exercised | VERIFIED (observation only) |
| 19 | Report accuracy | See E2 | CORRECTED |
| 20 | Missed items | The F5 breach; the wrapper; non-literal commands; C2 as written lists only the project directories, not the `.jsonl` inside the one for E (same in r3) | see E5 |

### E4. Classification

- **Verify or assembly:** neither was reached. There are no failure strings and no `ASSEMBLY-REFUSED`.
- **Stop:** a §8 stop at step 2, under the §6 row "SEAL / S" (stop and report).
- **What the frozen documents decide unambiguously:** FAIL, the stop itself, and re-entry only through a re-frozen brief and a new G2 (F2 and F5).
- **What they do not decide:** which route category applies. §6 has no row for a stop before dispatch that comes from the harness (a permission denial) or from someone else's git activity. **Question for the human:** should this stop be routed as an environment or execution failure, or as a design defect of brief r4? A design defect would mean C2 cannot run under auto mode and does not by itself locate `<S>`. Design routing would count as the one redesign round.

### E5. G-LOG-0115 compliance and deviations

**F-conditions:**
- **F1: honoured in content.** The text inside the wrapper is byte-identical to Annex A. The harness added the `<pasted_content>` wrapper and two leading newlines, so the raw message is not byte-exact. That is a harness defect of low materiality. Three earlier sessions in E (a59d335a, fac5c5a4, 63e1e77c) had different or empty first messages and made 0 tool calls. That matches the notes.
- **F2:** not yet triggered. Any re-entry needs a re-frozen brief and a new G2.
- **F4: honoured** by the session. The Annex B commit has not been made.
- **F5: not honoured.**
  - PROD commit `cbe67946f` at 20:00:07Z, with 15 PROD working-tree files modified from 19:59:03 to 20:00:09Z. This is an **environment or procedural breach by a non-operator actor**, and it is **material**: on its own it ends run-2.
  - Commit `ac5b11c96` (19:54:45Z) came before step 0a, so it is outside the window, but it shows other PROD work active just before.
  - Note 3 says the run-1 operator/repair session stayed open during steps 0a and 0. F5 requires it to be closed. Its last PROD commit, `cadd461e5` at 19:50:07Z, is consistent with the note, but I cannot tell read-only which session made `cbe67946f`.

**Declared deviations:**
- The stop at step 2 is confirmed.

**Undeclared deviations:**

| Deviation | Class | Materiality |
|---|---|---|
| (a) `date -u` added to C1 and C2; `echo exit=$?` added to C1 | Execution deviation | Low. Whether the added prefix played a part in the denial is a HYPOTHESIS I cannot check |
| (b) C1 and `pwd -P` run in parallel | Execution deviation | Immaterial |
| (c) The paste wrapper | Environment defect | Low |
| (d) C2 denied under auto mode, a permission mode the brief does not set | Environment defect, possibly also an instrument-contract defect | Material: it caused the stop |
| (e) C2 cannot locate `<S>` by itself | Instrument-contract defect, DERIVED FACT from the command text | Latent |
| (f) The F5 breach above | Environment defect | Material |

### E6. What this run does and does not show

**It shows:**
- the hand-off sha check works;
- the C1 integrity check passed;
- the operator stopped and did not work around a blocked literal command;
- the session wrote nothing outside T/scratch/run-2.

**It does not show anything about:**
- the agents;
- witness decoding;
- the verifier;
- the repairs R1 to R3;
- the `gitnew` probe as run by the session.

Everything listed in brief r4 §7 applies by reference. Nothing here bears on H1–H5.

### E7. Decision items for the human

1. **§6 next step.** The run is a §8 stop, so you decide the route: execution or environment re-run, or design repair (see the question in E4). Any re-entry needs a re-frozen brief with new paths and a new sha, a new G2 act, and a fresh rehearsal id, BASE, T, session and evidence directory (F2 and F5).
2. **Before any re-entry, decide:**
   - the session's permission mode, or pre-approved rules for the literal commands, since C2 was denied under auto mode;
   - whether C2 should be made to locate `<S>` by itself;
   - how F1's "exactly" applies given the harness paste wrapper;
   - how to make sure no other PROD workstream (for example F-LOG-0236) runs during the window.
3. **Who made `cbe67946f`.** Identify the actor and session behind it, and record the F5 breach.
4. **Annex B commit.** It has not been made. It can be made now, after this evaluation, from the staged files:
   - `ENV.json` `a9c5e07b…3817`
   - `REHEARSAL-REPORT.md` `7375f679…4409`

   Record it as made after the independent evaluation. You may also decide to include an erratum noting the non-literal commands and the F5 breach, which the report leaves out.
5. **G-LOG entry to file.** The next G-LOG entry (number not verified) should record:
   - run-2 FAILED, with the §8 stop at step 2 (harness permission denial);
   - the F5 breach (`cbe67946f`, 20:00:07Z, gitnew=22);
   - the F1 wrapper note;
   - that the run-1 session stayed open during steps 0a and 0;
   - this verdict (FAIL; report CONFIRMED-WITH-CORRECTIONS);
   - the Annex B timing;
   - your route decision.

EVALUATOR STOP — EVALUATION COMPLETE
