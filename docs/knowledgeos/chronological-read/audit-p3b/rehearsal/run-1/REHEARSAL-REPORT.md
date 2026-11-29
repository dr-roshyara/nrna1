# S5 v2.9 rehearsal run-1 (OB9100): report

| | |
|---|---|
| **Authority** | generated (operator session). Synthetic ids only. Non-counting. |
| **Result** | **FAIL: stopped under brief §8 at step 9** (`assemble` exit 2, R3′). OB9100 did not reach BATCH-PASS. |
| **Independent evaluation** | `REHEARSAL-EVALUATION.md` in this directory (verdict FAIL; byte copy of the evaluator's file). Where it corrects this report, the correction is folded in below and marked *(corrected per evaluation)*. |

## 1. Identity

- Brief: `audit-p3b/rehearsal/REHEARSAL-BRIEF.md` r3, sha256 `c2c9adced18b225092efc44122211a4684f67181c6f107a3c005fbbca1001993`, approved at **G-LOG-0112**.
- Bound commit `f07569e66813c38ecd898dc975bcbf567b6f94d5`; `ENV.json branch_commit` = bound commit; `activation_commit` `0c320a8bad2d2f39179af1531f438872ab0496cf`; `inputs_commit` `026e1e0592872d133b35d89a6a6998063cde80ce`.
- T = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r1/env`.
- `<M>` = `claude-opus-5-5`; `<D>` = `2026-10-07`; `<S>` = `~/.claude/projects/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-s5-rehearsal-OB9100-r1-env-repo/9f5acb4f-0c7c-4129-85ea-bd555d1049cd.jsonl`.

## 2. Step log (UTC, 2026-10-07)

| Step | Id | Exit / result | Time |
|---|---|---|---|
| 0a, 0 | human | PASS (reported by the human) | before the session |
| 1 | C1 | 0; `INTEGRITY-OK`, `True`, `pwd -P` = E | 16:37:07 |
| 2 | C2 | `<S>` located | 16:37:19 |
| 3 | C3 | `0` | 16:37:19 |
| 4 | C4 | 0; `PASS`, `failed: []`, 99 tools, 0 differing | 16:37:26 |
| 5 | C5 | 0; `manifests=5 prompts=6 views_written=5` | 16:37:32 |
| 5a | `pwd -P` | E | 16:37:43 |
| 5b | 5 background Agent calls, one message | dispatched | 16:38:00–16:38:51 |
| 5c | C5c ×5 | all `0 0 0 0` | 16:40:02 – 16:43:56 |
| 6 | M6 | 2 sha lines (L02U01 `bbdf7e90…4218`, L02U02 `a4c42ec4…7ac2`) | 16:44:00 |
| 7 | C7 `snap-1` | 0; `archive files=11` | 16:44:07 |
| 7a | C7a | 0; `unit_records=69 units=2` | 16:44:12 |
| 7b | C7b | 0; no `DIFF` | 16:44:18 |
| 8 | `pwd -P`, L02S dispatch, C5c | E; dispatched 16:44:38; C5c `0 0 0 0` | 16:49:40 |
| **9** | **M9** | **exit 2: `REFUSED: R3′ ledger-p3b-r2/OB9100-R7-L03/register.jsonl: record 1 names a label other than its run's plan owner`** | 16:49:44 |
| 10–14 | M10, C7 `snap-2`, C12, C13, C14 | not run (§8 stop) | — |

Precheck `tool_sha256_frozen`: all 8 values equal the brief §2 rows. Step 1 integrity: W clean, bound commit ancestor of HEAD, check file all OK.

## 3. Per run

| Run | Role | Reader calls (READ-LOG) | Refusals | Outputs | C5c after |
|---|---|---|---|---|---|
| OB9100-R7-L01 | SINGLE | 9 | 0 | FRR 7, OBJ 1, REG 4, GAP 1 | 0/0/0/0 |
| OB9100-R7-L02U01 | UNIT | 23 | 0 | FRR 3 | 0/0/0/0 |
| OB9100-R7-L02U02 | UNIT | 5 | 0 | FRR 1 | 0/0/0/0 |
| OB9100-R7-L03 | SINGLE (hub) | 2 | 0 | FRR 2, OBJ 1, REG 3, GAP 0 | 0/0/0/0 |
| OB9100-R7-L04 | SINGLE | 3 | 0 | FRR 3, OBJ 1, REG 2, GAP 0 | 0/0/0/0 |
| OB9100-R7-L02S | SYNTHESIS | 0 (none expected) | — | OBJ 1, REG 4, GAP 0 | 0/0/0/0 |

All six runs completed; none declined. Total reader calls: 42 (the brief states 39 ideal). L01 self-reported 10 reader calls; READ-LOG and transcript show 9.

## 4. Verify

Not run. `S5-VERIFY-OB9100-R7.json` and `WITNESS-DIGESTS.json` do not exist and are therefore absent from this directory.

## 5. Criterion table

| Criterion | Status |
|---|---|
| (i) No X | not evaluable (no verify report) |
| (ii) zero-id set = the four ids | not evaluable |
| (iii) BATCH-PASS | **not met** |
| (iv) residual A | see §6 |
| **Overall** | **FAIL** |

## 6. Residual A and classification

- Cause of the stop: the register records of L03 (0/3) and L04 (0/2) lack the required key `working_label` (addendum §3.5, row `REG · working_label`); L01 (4/4) and L02S (4/4) carry it. `p3b_s5_r7_orchestrate.py:745-746` refuses on `working_label != owner`.
- **Class A1** under the frozen mapping EG6-SPEC-A-v2 §3, A1 row: "`ASSEMBLY-REFUSED` with an agent-record cause (R2–R4, R3′, R11) → A1". *(Corrected per evaluation: the operator had stated that no row maps an agent-caused R3′ refusal; that was wrong.)* Classification **accepted by the human, 2026-10-07**.
- Further observed (not verifier codes): the L03 and L04 objects also lack `type_status` (annex: required). Agent-reported escalations (TIMESTAMP-ANOMALY, SCHEMA-LIMITATION, LOAD, OTHER) were not checked.
- No A threshold; G4 may still fail on A.

## 7. Outcome and next actor

- §6 row applied in the session: "SEAL / S: any §8 stop → stop and report". Followed.
- Re-entry route (not fixed by §6 for this case): **human decision 2026-10-07: route (b), return to design**: one redesign round, then a new G1.5/G2. No re-run before that.
- Next actor: the human (governance log entry; G1.5 for the redesign round).
- No re-snapshot occurred.

## 8. Stops and deviations

**Stop:** one §8 stop, step 9.

**Deviations** (full table in `REHEARSAL-EVALUATION.md`, Task 2):
1. Brief path and sha were not handed to the session at step 0; the operator located the brief in W and verified its sha against G-LOG-0112 (one read of the PROD governance log).
2. `cd` used outside steps 1/6 in pre-step-1 discovery. *(Corrected per evaluation: the working directory did not reset after every call; it stayed at ECR for several calls. Every `pwd -P` check returned E.)*
3. Commands without the guard prefix (discovery before step 1, prompt reads, read-only diagnostics after the stop).
4. **N1 violation (undeclared by the operator; found by the evaluator; recorded at the human's direction):** a plain `git status --short` in W at 16:36:50Z, without `--no-optional-locks`, against brief r3 N1. W's index lives at `PROD/.git/worktrees/nrna1-s5-g1/index`, whose mtime (16:36:51Z) shows it was rewritten. No effect on the W tree, the ledgers, the agents or the stop. The C5c probes cannot see this class of write.
5. A home-directory-wide `find` (maxdepth 8) printed file names under PROD and W (no content).
6. Minor command-shape deviations: `date -u` before the guard; `echo`/`ls`/`cat` appended to C2, C4, C5, C7, C7a, C7b; step 8 `pwd -P` combined with the prompt read; `<S>` through a shell variable; prompts sent without the files' trailing newline (content identical).
7. *(Corrected per evaluation)* C5c ran 6 times (plus C3), not 7. The probe after L02U02 did follow its notification.

**Not validated:** brief §7, by reference. In addition, the witness decoding, all verifier checks, the 81 counters, W5 binding, freeze-final and provenance were not exercised.

## 9. No interpretation

No H1–H5 statements, estimates or theory statements. No production state, corpus, hold-out or attempt was used or created.

## Contents of this directory

| File | Source |
|---|---|
| `ENV.json` | byte copy of `T/ENV.json` |
| `PRECHECK.json` | byte copy of `T/scratch/PRECHECK.json` |
| `INPUT-MANIFESTS.json`, `WITNESS-UNIT-DIGESTS.json` | byte copies from `ECR/ledger-p3b-r2/OB9100-R7/` |
| `ARCHIVE-SHA256.txt` | `sha256sum` of every file under `T/archive/OB9100/` and `T/scratch/snap-*/`, paths relative to T |
| `REHEARSAL-REPORT.md` | this report |
| `REHEARSAL-EVALUATION.md` | **added beyond the brief §9 list** (human decision 2026-10-07): byte copy of the independent evaluation, whose only other copy was in `/tmp` |

Absent by necessity: `S5-VERIFY-OB9100-R7.json`, `WITNESS-DIGESTS.json` (never produced). The transcripts, archive, environment and PROD baseline stay under BASE, preserved, until the design round and G3 decide.
