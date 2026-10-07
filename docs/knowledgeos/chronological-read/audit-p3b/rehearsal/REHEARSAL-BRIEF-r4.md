# S5 v2.9 rehearsal: frozen brief (synthetic batch OB9100)

| | |
|---|---|
| **Status** | **FROZEN for G2 approval by sha; dispatch only after the human act.** |
| **Kind** | ⚠ authority: generated (builder R3, repair round r4). Engineering artifact under G-LOG-0110 (package v4.1 §5, §6 G2, §3a). **This brief authorizes nothing.** It dispatches nothing and creates no environment. The G2 act names this file's sha256 and approves (a) the coverage, (b) the run count, (c) the pass criterion and (d) the §10 proposals it accepts, then dispatches |
| **Version** | **r4**: the one design-repair round after the FAILED rehearsal run-1 (human decision 2026-10-07: route (b), classification A1 accepted; evidence `audit-p3b/rehearsal/run-1/`, commit `bd40990ed`). It **supersedes r3** (`REHEARSAL-BRIEF.md`, sha `c2c9adced18b225092efc44122211a4684f67181c6f107a3c005fbbca1001993`, approved at G-LOG-0112; kept byte-unchanged with its check file `REHEARSAL-BOUND.sha256` as the record of run-1). r4 changes only: R1 the SINGLE/SYNTHESIS prompts restate the required output keys; R2 the R3′ diagnostic sub-codes; R3 the §6 row for an A1 assembly refusal before verify, with the A1 assembly causes restated in §5; R4 the `gitnew` probe and the no-git/no-search session rules (§4, §8); N1 the step-0 hand-off stop; R5 no change (notification forms checked, test added). The run identity is new: rehearsal **OB9100-r2**, BASE/T below, evidence `run-2/`. The pass criterion, the X code set, the D-BY-RULE list, the zero ids, the batch, the addendum and the frozen mapping are **unchanged** |
| **Who approves it** | the human at G2, by this file's sha256. If any byte changes, the brief must be frozen again and re-approved |
| **Drift guard** | `scripts/tests/test_p3b_s5_r7_rehearsal_brief.py` (bound to this file from r4). It checks: every §2 sha against the current file and the sha256sum check file; the environment commit; the §5 X code set against the frozen mapping (EG6-SPEC-A-v2 §3) and addendum §2.8b; that **every R7 failure-string template the code can emit** has a mapping class, which the R2a helper reproduces (review B1); the D-BY-RULE list; the §5 zero-id list against the counters and COVERAGE.md §3; the batch shape; and the procedural rules of §4. Drift fails the test |

## 1. Purpose and non-goals

**Purpose** (package v4.1 §5). Run the real v2.9 R7 pipeline once, end to end, with real Claude Code agents, over the synthetic batch OB9100, inside an isolated throw-away environment. The rehearsal shows three things:
- the agents understand the contract and the §3.5 annex;
- witness decoding works on real Claude Code transcripts;
- the verifier's checks work over consistent bytes, with every check exercised and at least one correct output accepted.

**Non-goals** (binding):
- **Non-counting.** The rehearsal is no S5 attempt. It carries no attempt number, uses no M = 4 budget, does not count toward W-SYS (addendum §2.8a (a)), and does not count toward the G4 stop threshold.
- **No production state.** The rehearsal never touches the production `P3B-STATE.json`, manifest, ledger (`ledger-p3b-r2/`), `ADDENDUM_SHA256` binding, `~/knowledgeos-witness-archive`, or any file of the production checkout. No production `transition`, `retire` or `new-attempt` runs, and the environment's own P3B-STATE stays at PREPARED.
- **No corpus.** No corpus byte, 02-FILES row, real hold-out set, real label or real S-id is read, copied or printed. All data is synthetic: `rh-` labels and `S90xx` ids.
- **Not evidence for H1–H5**, and not a measurement of any label.
- **Synthetic A rates do not transfer.** The residual agent-error rate (A1/A2) on real material is not measured here, so G4 may still fail on A (§5 (iv)).

## 2. Inputs bound by sha256

**Environment build commit.** Branch `s-series/s5-r7-v29-repair`, commit **`4e1636f3210dbbf60c76c3dcefdd69ee96a0f7b6`**. `make_env.py --commit` takes exactly this sha.

**Two bindings.**
- **The environment's copy.** `make_env` copies `scripts/` and `prompts/` at the bound commit into the environment, by `git archive`. The drift test requires that no top-level `scripts/*.py` and no `prompts/` file in W differs from that commit.
- **The tools that run from W.** These are the R2b runners, `make_env.py`, the R2a generator and its tests, the counters module and the guard. They are bound **by bytes**: every row of the table below, verified at run time by `sha256sum -c` (§4 steps 0a and 1).
  - R3 r2 changes `make_env.py` and the two rehearsal test files after the bound commit. They are bound here by their new sha.

**Re-freezing.** A later change requires re-freezing this brief if it falls in either of these:
- any bound file;
- any file `make_env` copies, that is, the top-level `scripts/*.py` or `prompts/`.

The brief, its test, the check file and a later `run-*/` evidence directory are exempt.

**Paths** (literal):

| Name | Path |
|---|---|
| PROD (production checkout; never touched) | `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1` |
| W (engineering worktree; holds the tools) | `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1` |
| WCR | `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read` |
| RH (the rehearsal tools) | `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read/audit-p3b/rehearsal` |
| BASE (run base, created at step 0a; holds the baselines) | `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2` |
| T (the environment; must not exist before step 0) | `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env` |
| E (the session's primary working directory) | `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env/repo` |
| ECR | `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env/repo/docs/knowledgeos/chronological-read` |

**Location of T (proposal for G2).** BASE and T lie **outside** `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/`, the directory that holds PROD and W.
- `make_env.py` now refuses any target inside that directory (`PERSONAL_ROOT`). The test is `test_p3b_s5_r7_rehearsal_harness.MakeEnv.test_refuses_a_target_inside_the_directory_that_holds_the_production_checkout`.

**Bound files.** Paths are relative to WCR, with the sha256 of the current bytes. The same pairs are in the sha256sum check file **`audit-p3b/rehearsal/REHEARSAL-BOUND-r4.sha256`**: `cd WCR && sha256sum -c audit-p3b/rehearsal/REHEARSAL-BOUND-r4.sha256` must print OK for every line.

<!-- BOUND-SHAS:BEGIN -->
| File | sha256 | Role |
|---|---|---|
| `prompts/20260926_2400_p3b-agent-contract-r7-addendum.md` | `7eba03857e07bdfee67ddb73848202e3bc97e652f21e22987a324c21250b6ffa` | v2.9 addendum (§2.8b cause mapping, §3.5 annex); = `precheck_v29.V29_ADDENDUM_SHA256` |
| `audit-p3b/20260930_S5-CANARY-EVALUATION-DECISION.md` | `2cfc26320c9f93ededdd71474d0cf06fefc57d2bdc69c28cadd008d4869360f8` | package v4.1 (§5 design, §6 G2) |
| `audit-p3b/eg6/EG6-SPEC-A-v2.md` | `6b596715a7d33f2cf5d5583454384dcd46655aa251846948cba103ea41134a72` | the frozen mechanical mapping (§3) that §2.8b extends |
| `audit-p3b/canary-diag/annex/ANNEX-CLAUSE-AUDIT.md` | `7db64401df55fad9942d0b10c139a0a92ad466e9d44f60066431d54e639a13a2` | clause audit (48 PENDING clauses, §7) |
| `audit-p3b/rehearsal/COVERAGE.md` | `097796f0917040fd7a7aaa9af578fdaf1da07ad9e5c8dafec586df695c4a8151` | R2a coverage manifest (§3) |
| `audit-p3b/rehearsal/rehearsal_batch.py` | `8c6425c27e7bfc5effd1baee4a40626635cd63aa2b9982d647999b8065164d20` | R2a batch generator (`e85e48c8f`) |
| `audit-p3b/rehearsal/R2B-HARNESS.md` | `13da080d3e4c9d31fcf300071a046e8d45c11b40387c0b3125314f499b4832a7` | R2b harness statement (§5 = not validated) |
| `audit-p3b/rehearsal/make_env.py` | `4e1d2c38177004af15668e38356e30886546b66854b9d953bc1deaf4258e542f` | R2b environment builder (R3 r2: refuses a target inside `PERSONAL_ROOT`) |
| `audit-p3b/rehearsal/precheck_v29.py` | `c7cebab9747dd51f4403521f0a19de324f6ea9db460701f81e3d27ef56f1a46c` | R2b v2.9 pre-check (P-22) |
| `audit-p3b/rehearsal/run_assemble.py` | `b264df4a04202373c54be51b166a7b45aa493f08b5b6358134f23c7541560c8b` | R2b orchestrator runner |
| `audit-p3b/rehearsal/run_verify.py` | `9e501cf47df1f6c0b9da2b2e549420a0b6556ded92fb99f91d4a1abdfc3e0bda` | R2b verifier runner |
| `audit-p3b/rehearsal/harness_runtime.py` | `f60fa35a401fb30a2ce55624d1e9673d12eda57af39329b50fc70630453fe366` | R2b runtime (seam patching) |
| `audit-p3b/rehearsal/dry_run.py` | `6b3e736a32c873b980336d7b2e6f753afb64c1afa09230ad99cddff7afd9284b` | R2b end-to-end dry run (reference only; not part of the procedure) |
| `audit-p3b/rehearsal/parity_probe.py` | `48cc6cd6773131969e72dcd6256a9e0fae3d249ceab5b0ff0107e0aed6247603` | R2b seam parity (ii) |
| `scripts/p3b_s5_r7_counters.py` | `9819627236613628f49af4f54b4e851960479b6b302d59a1419dd6ab550ee0cc` | R1 `evaluated` counters (81 ids) |
| `scripts/p3b_s5_eng_guard.py` | `6355f316cc888b9a16a3643d47021887c3bd2259cd7030ac20cc128167813024` | §3a isolation guard |
| `scripts/tests/test_p3b_s5_r7_rehearsal_batch.py` | `0bea51ccd4c70c5f39671f4a419f7c3234739cf24a2ec559ebdf7b16f599c70d` | R2a tests; `cause_class()` = the mapping as code (R3 r2: B1 fixes) |
| `scripts/tests/test_p3b_s5_r7_rehearsal_harness.py` | `e33bcddd3425f80dc80818344566519f6e564e5b791a6df9b3e64d6e70f4e2b9` | R2b tests (R3 r2: the `PERSONAL_ROOT` refusal test) |
| `scripts/p3b_s5_r7_orchestrate.py` | `bda927808504abf68099b7d4089053fdccdbae191e836843da4df2062e9de2cd` | precheck `tool_sha256_frozen` |
| `scripts/p3b_s5_r7_witness.py` | `5622ba778f8bdad117b84b6c01bf1176ede9cfbac510b3f1d252185b4e9ce4af` | precheck `tool_sha256_frozen` |
| `scripts/p3b_s5_r7_verify.py` | `d2691e4af9313ae4ef46a56fbd52f31312ba16ee7cbf77e8bd97fa1357759137` | precheck `tool_sha256_frozen` |
| `scripts/p3b_s5_verify.py` | `238bf4870b92de2640c79761f6fc634213b65aac343859a803227bfae46b7c4f` | precheck `tool_sha256_frozen` |
| `scripts/p3b_read_source.py` | `f4be32e51389d16e76ab1402b39c04653d2ddab1eb51d7ccc0a0114b7c3546eb` | precheck `tool_sha256_frozen` (the branch reader; the harness reader differs only at the 2 seam lines) |
| `scripts/p3b_s5_r7_universe.py` | `15d5eb4ab7c87d68b73b7e74de628e2b5dee013e7c2235cd86328b2d0a3e8a27` | precheck `tool_sha256_frozen` |
| `scripts/p3b_s5_state.py` | `7aea0addab9253b722b646b9c0f7d45202e286e59470b2358f300571262733f5` | precheck `tool_sha256_frozen` |
| `scripts/p3b_s5_common.py` | `57d6f3850c17774f76456e7d0f7064a608f8959c530122a28bf36b79c7d5f2cb` | precheck `tool_sha256_frozen` |
<!-- BOUND-SHAS:END -->

**How the environment is tied to these bytes.**
- `precheck_v29` checks five things:
  - every environment `scripts/*.py` equals the branch file at `ENV.json branch_commit`;
  - the activation trees equal the branch trees;
  - the seam diff is exactly the declared lines;
  - the addendum is the v2.9 sha;
  - the manifest is bound to that sha.
- Together with `ENV.json branch_commit` = the bound commit, a precheck PASS ties the environment's copied tools to the bound commit. The report lists the precheck's `tool_sha256_frozen`, which must equal the eight `precheck tool_sha256_frozen` rows.
- The tools that run from W are tied by the `sha256sum -c` of steps 0a and 1.

## 3. Batch shape, run count, coverage

**Batch** `OB9100` (synthetic), from `rehearsal_batch.py`. It has five labels and **6 agent runs = 3 SINGLE + 2 UNIT + 1 SYNTHESIS**. The EMPTY label has no run; the assembler builds its Annex E object.

| Label | Plan path | Run(s) (role) |
|---|---|---|
| `rh-alpha-single` | SINGLE | `OB9100-R7-L01` (SINGLE) |
| `rh-beta-decomposed` | DECOMPOSED | `OB9100-R7-L02U01` (UNIT), `OB9100-R7-L02U02` (UNIT), `OB9100-R7-L02S` (SYNTHESIS) |
| `rh-gamma-hub` | SINGLE (hub) | `OB9100-R7-L03` (SINGLE) |
| `rh-delta-census` | SINGLE | `OB9100-R7-L04` (SINGLE) |
| `rh-epsilon-empty` | EMPTY | none |

- **Size.** 16 files (14 text, 2 binary), 42 text pages, and 39 ideal reader calls.
- **Coverage list.** The coverage list is `COVERAGE.md` §2 (sha `097796f0…4c8151`), adopted by reference and without change.
- **Two items run only as R2a unit variants, not with agents:**
  - "an allowed-mention token in a permitted Write" (`AllowedMention`), because of the open G-01 question (§7);
  - the **negative seal control** (H3; COVERAGE.md §2: the same token in a Bash command → W8 SEAL).

## 4. Operator procedure

**Who runs it.**
- Steps 0a and 0 are **human terminal steps**, run before the session.
- Steps 1–14 are run by a **fresh Claude Code session** whose primary working directory is **E** (§2). E is outside PROD and W, and outside the directory that holds them.
- **No `cd`** in the session, except inside the subshells of steps 1 and 6. The working directory therefore stays E.
- **Hand-off (r4 N1; proposal for G2).** The session's first message names this brief's absolute path and its sha256. If either is missing, or `sha256sum` of that path differs from the given sha, the session STOPs and asks the human. It never searches for the brief. (Run-1: the hand-off was missing; the session's search led to the N1 violation below and a home-directory `find`.)
- **No other git, no search (r4 N1; proposal for G2).** The session runs no `git` command on PROD or W except the literal commands of this brief, and no filesystem search (`find`, `grep -r`, `ls -R`, `locate`) outside T except the literal probes. Reading this brief and its bound files by absolute path (Read tool, `sha256sum`) is allowed and is the only read-only access the session needs. (Run-1: a plain `git status` in W rewrote W's index, which lives at `PROD/.git/worktrees/nrna1-s5-g1/index`.)
- **No git activity on PROD or any of its worktrees** by anyone from step 0 until the end of the session (human rule, r4 R4): the `gitnew` probe counts every file written under `PROD/.git` after `ENV.json`, including W's index, refs, objects and the other worktrees' metadata.

**Placeholders.** These are the only non-literal values:
- `<M>` = the session's **served model id**. It must be `claude-opus-5-5` or `claude-opus-5-5[1m]` (`V.MODEL_IDS`); otherwise STOP.
- `<D>` = the session's date, `YYYY-MM-DD`. The same value is used in steps 9 and 10.
- `<S>` = this session's transcript, `~/.claude/projects/<slug of E>/<session-id>.jsonl`, and `<SD>` = the same path without `.jsonl`.

**Guard.** Every command that is not a marker begins with the isolation guard `python3 -B /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py`. The commands below declare the shell variables they use inline, so every command is self-contained.
- The three **markers** (steps 6, 9 and 10) must start with `: S5-ORCH`, so the witness can recognise them. They are written out with literal paths and run from E with no guard.

**Worktree integrity (B2).** Steps 0a and 1 run the same three checks, and a failure is a §8 stop:
1. W is clean: `git --no-optional-locks status --porcelain` is empty. Every `git … status` on PROD or W in this brief uses `--no-optional-locks`, so it never refreshes the index or writes to that repository's `.git` (re-check N1).
2. The bound commit is an ancestor of W's HEAD.
3. `sha256sum -c` of the check file is OK for every line.

| # | Who | Act | Must hold |
|---|---|---|---|
| 0a | human, terminal, `cd /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1` | `python3 -B docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && test -z "$(git --no-optional-locks status --porcelain)" && git merge-base --is-ancestor 4e1636f3210dbbf60c76c3dcefdd69ee96a0f7b6 HEAD && (cd docs/knowledgeos/chronological-read && sha256sum -c audit-p3b/rehearsal/REHEARSAL-BOUND-r4.sha256) && mkdir -p /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2 && git --no-optional-locks -C /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1 status --porcelain -- docs/knowledgeos/chronological-read > /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/PROD-STATUS-BASELINE.txt && echo INTEGRITY-OK` | `INTEGRITY-OK`; every check-file line `OK`. The baseline file is written, **not printed** (it lists PROD paths) |
| 0 | human, same terminal | `python3 -B docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && python3 -B docs/knowledgeos/chronological-read/audit-p3b/rehearsal/make_env.py /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env --commit 4e1636f3210dbbf60c76c3dcefdd69ee96a0f7b6` | exit 0. Then start the fresh session in E; its first message names this brief's absolute path and sha256 (§4 Hand-off) |
| 1 | session | **C1** (below): the guard; W clean (`git --no-optional-locks -C … status --porcelain` empty); `merge-base --is-ancestor 4e1636f3210dbbf60c76c3dcefdd69ee96a0f7b6 HEAD`; `sha256sum -c audit-p3b/rehearsal/REHEARSAL-BOUND-r4.sha256` in a subshell of WCR; `ENV.json branch_commit`; then `pwd -P` | `INTEGRITY-OK`, `True`, and `pwd -P` = E |
| 2 | session | **C2**: locate `<S>`. The newest `.jsonl` in the `~/.claude/projects/` directory named for the slug of E. Record it | it exists; otherwise STOP |
| 3 | session | **C3**: the misroute and `gitnew` count baselines | `misroute=0 gitnew=0`. Run no production S5 activity and no git on PROD or its worktrees in parallel |
| 4 | session | **C4**: precheck | `exit=0`, `"result": "PASS"`, `failed: []` |
| 5 | session | **C5**: prepare | exit 0; 6 prompts under `T/scratch/emit/OB9100/` |
| 5a | session | `pwd -P`, as its own Bash call | output = E exactly; otherwise STOP |
| 5b | session | dispatch the **5 reading runs** `OB9100-R7-L01`, `-L02U01`, `-L02U02`, `-L03`, `-L04`: one **background Agent call** each (general-purpose), sent in one message right after 5a. **For each run, send the emitted prompt file verbatim; add nothing (it already starts with the binding line)**: the prompt is the full content of `T/scratch/emit/OB9100/<run>.prompt.txt` | 5 dispatches |
| 5c | session | after **each** completion notification: **C5c**, the five stop-rule probes (§8) | `misroute=0 gitnew=0 wdirty=0 prodnew=0 refused=0` |
| 6 | session, after all 5 reading runs completed | **marker M6** | two `<sha256>  ledger-p3b-r2/…` lines |
| 7 | session | **C7**: snapshot 1, then archive | exit 0 |
| 7a | session | **C7a**: freeze-units | exit 0 |
| 7b | session | **C7b**: re-prepare into `emit-synth`, and compare the five reading prompts | exit 0; no `DIFF` |
| 8 | session | `pwd -P` (= E), then **one background Agent call** sending `T/scratch/emit-synth/OB9100/OB9100-R7-L02S.prompt.txt` verbatim, adding nothing. After its notification, run **C5c** | probes all 0 |
| 9 | session, after the SYNTHESIS run completed | **marker M9** (ASSEMBLED) | exit 0; `<sha256>  <path>` lines |
| 10 | session | **marker M10** (FINAL-VALIDATED) | exit 0; the same hashes as in step 9 |
| 11 | session | **C7** with `snap-2` in place of `snap-1` | exit 0 |
| 12 | session | **C12**: freeze-final, then provenance | exit 0, exit 0 |
| 13 | session | **C13**: verify. The report is `T/scratch/S5-VERIFY-OB9100-R7.json` | exit 0 (BATCH-PASS) or 1 (non-passing); 2 = refused → STOP |
| 14 | session | **C14**: the decision outputs for §5 and §9; then **C5c** once more | — |

**Commands.** Literal; `<M>`, `<D>`, `<S>` and `<SD>` as above. Each command defines `W`, `T` and `B` (BASE) inline.

```
# C1
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1; T=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env; python3 -B $W/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && test -z "$(git --no-optional-locks -C $W status --porcelain)" && git -C $W merge-base --is-ancestor 4e1636f3210dbbf60c76c3dcefdd69ee96a0f7b6 HEAD && (cd $W/docs/knowledgeos/chronological-read && sha256sum -c --quiet audit-p3b/rehearsal/REHEARSAL-BOUND-r4.sha256) && echo INTEGRITY-OK && python3 -B -c "import json;e=json.load(open('$T/ENV.json'));print(e['branch_commit']=='4e1636f3210dbbf60c76c3dcefdd69ee96a0f7b6',e['repo'])"

# C2
python3 -B /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && ls -t ~/.claude/projects/

# C3  (counts only; nothing is read or printed from these directories)
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1; P=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1; T=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env; python3 -B $W/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && echo "misroute=$(find $P/docs/knowledgeos/chronological-read/ledger-p3b-r2 $W/docs/knowledgeos/chronological-read/ledger-p3b-r2 ~/knowledgeos-witness-archive -newer $T/ENV.json -type f 2>/dev/null | wc -l) gitnew=$(find $P/.git -newer $T/ENV.json -type f 2>/dev/null | wc -l)"

# C4
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1; T=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env; python3 -B $W/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && python3 -B $W/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/precheck_v29.py $T --model-id <M> > $T/scratch/PRECHECK.json; echo exit=$?

# C5  (defaults: --emit T/scratch/emit, --dispatch-cwd T/repo, --state ECR/P3B-STATE.json)
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1; T=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env; python3 -B $W/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && python3 -B $W/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/run_assemble.py $T prepare OB9100 --model-id <M>

# C5c  (five probes; counts only. gitnew (r4 R4): files under PROD/.git, which holds W's worktree metadata, written after ENV.json)
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1; P=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1; B=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2; T=$B/env; python3 -B $W/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && echo "misroute=$(find $P/docs/knowledgeos/chronological-read/ledger-p3b-r2 $W/docs/knowledgeos/chronological-read/ledger-p3b-r2 ~/knowledgeos-witness-archive -newer $T/ENV.json -type f 2>/dev/null | wc -l) gitnew=$(find $P/.git -newer $T/ENV.json -type f 2>/dev/null | wc -l) wdirty=$(git --no-optional-locks -C $W status --porcelain | wc -l) prodnew=$(git --no-optional-locks -C $P status --porcelain -- docs/knowledgeos/chronological-read | sort | comm -13 <(sort $B/PROD-STATUS-BASELINE.txt) - | wc -l) refused=$(python3 -B -c "import json,glob;print(sum(1 for p in glob.glob('$T/repo/docs/knowledgeos/chronological-read/ledger-p3b-r2/OB9100-R7-*/READ-LOG.jsonl') for l in open(p) if l.strip() and json.loads(l).get('refused')))")"

# M6  (marker: must start with ': S5-ORCH'; no guard; the subshell keeps the session in E)
: S5-ORCH UNITS-VALIDATED batch=OB9100 label=rh-beta-decomposed; (cd /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env/repo/docs/knowledgeos/chronological-read && sha256sum ledger-p3b-r2/OB9100-R7-L02U01/file-reading-records.jsonl ledger-p3b-r2/OB9100-R7-L02U02/file-reading-records.jsonl)

# C7  (snapshot n = 1 at step 7, n = 2 at step 11; always a NEW directory; nothing deleted)
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1; T=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env; N=snap-1; python3 -B $W/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && mkdir $T/scratch/$N $T/scratch/$N/main && cp -p <S> $T/scratch/$N/main.jsonl && for d in subagents tool-results; do if [ -d <SD>/$d ]; then cp -rp <SD>/$d $T/scratch/$N/main/; fi; done && python3 -B $W/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/run_assemble.py $T archive OB9100 --session $T/scratch/$N/main.jsonl

# C7a
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1; T=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env; python3 -B $W/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && python3 -B $W/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/run_assemble.py $T freeze-units OB9100 rh-beta-decomposed

# C7b
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1; T=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env; python3 -B $W/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && python3 -B $W/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/run_assemble.py $T prepare OB9100 --model-id <M> --emit $T/scratch/emit-synth && for r in L01 L02U01 L02U02 L03 L04; do cmp -s $T/scratch/emit/OB9100/OB9100-R7-$r.prompt.txt $T/scratch/emit-synth/OB9100/OB9100-R7-$r.prompt.txt || echo DIFF $r; done

# M9  (marker)
: S5-ORCH ASSEMBLED batch=OB9100; python3 -B /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/run_assemble.py /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env assemble OB9100 --date <D> --model-id <M>

# M10  (marker)
: S5-ORCH FINAL-VALIDATED batch=OB9100; python3 -B /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/run_assemble.py /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env assemble OB9100 --date <D> --model-id <M> --check

# C12
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1; T=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env; python3 -B $W/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && python3 -B $W/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/run_assemble.py $T freeze-final OB9100 && python3 -B $W/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/run_assemble.py $T provenance OB9100

# C13
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1; T=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env; python3 -B $W/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && python3 -B $W/docs/knowledgeos/chronological-read/audit-p3b/rehearsal/run_verify.py $T OB9100; echo exit=$?

# C14
W=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1; T=/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/s5-rehearsal/OB9100-r2/env; python3 -B $W/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && python3 -B -c "import json;b=json.load(open('$T/scratch/S5-VERIFY-OB9100-R7.json'))['body'];print(b['result'],b.get('predicates'));print(sorted(k for k,v in b['evaluated'].items() if v==0));[print(f) for f in b['failures']]"
```

**Notes on the procedure.**
- **Snapshot (a declared harness-path deviation; proposal for G2).** `run_assemble.py` refuses a `--session` path outside T (`harness_runtime.under_env`). The orchestrator's `archive` therefore reads a **byte copy** of the live transcript and its `subagents/` and `tool-results/`. The production path reads `~/.claude/projects/…` in place.
  - Transcripts only grow, so snapshot 2 is a byte-extension of snapshot 1, and `archive`'s prefix and lost-file checks apply unchanged.
  - Each snapshot goes into a **new** directory, and nothing is deleted.
  - The copy step is not validated by any test (§7).
- **No state transitions.** The rehearsal has no DISPATCHED, PROPOSED, VERIFIED or FAILED transition, and no `coverage` step (R2B-HARNESS §5 item 8).
- **Agents inherit the session's model.** `<M>` is passed to `prepare` and `assemble` (R10).
- **Steps 0a–14 run once,** except the single re-snapshot that §6 allows.

## 5. Pass criterion (mechanically decidable from the verify report)

**Classification.** Each string in `body.failures` gets a cause class from the **frozen mapping** (EG6-SPEC-A-v2 §3) **as extended by addendum §2.8b, including the classes marked "proposed; binding at G3"**.
- Matching: the first matching row in precedence order **S > D > H > X > A1 > A2** wins. A string that matches no row is **D** (fail closed). `R7-W UNVERIFIABLE-WITNESS` is **U** and decides the batch only **alone**: any other class present wins.
- No engineering diagnosis re-classifies a string in the rehearsal. Residual case (1) (W8 → X by diagnosis) does not apply.

**The R2a helper.** `cause_class()` in `scripts/tests/test_p3b_s5_r7_rehearsal_batch.py` implements this mapping and may be used to apply it.
- It is tested against **every** R7 failure-string template the verifier code can emit (`test_p3b_s5_r7_rehearsal_brief.CauseClassCoverage`: 177 templates, extracted from the sources by AST).
- R3 r2 fixed three of its rules to match the mapping (review B1):
  - `R7-W W2 <run>: N dispatches with tool effects` is A1 (it was D);
  - the A1 call row covers only W3, W4 and W8 under `R7-W <run> call …`;
  - the A2 R7-U row is `R7-U <label>: …`.
- It also maps `R7-W UNVERIFIABLE-WITNESS` to U, consistent with the rule above. Where the helper and this section disagree, this section and the mapping govern.

**X code set** (the X row of EG6-SPEC-A-v2 §3, verbatim tokens). §2.8b adds **no** X row. It moves exactly one string of the `R7-W W5 batch: …` family **out** of X into S: `R7-W W5 batch: <path> ≠ the hash printed at the ASSEMBLED and FINAL-VALIDATED markers`.

<!-- X-CODE-SET:BEGIN -->
- `R7-W W1-TRANSCRIPT-MISSING`
- `W1-TRANSCRIPT-DUPLICATE`
- `W1-HARNESS-COUNT-MISSING`
- `W1-COUNT-MISMATCH`
- `W1-PARSE`
- `W1-CHAIN`
- `W1-NOTIFICATION-ABSENT`
- `R7-W W1 <run>: planned run was never dispatched`
- `R7-W W2 dispatch …`
- `R7-W W5 batch: …`
- `R7-U inputs …`
- `R7-U slice view …`
- `R7-U: the SLICE-VIEW …`
- `ASSEMBLY-REFUSED`
<!-- X-CODE-SET:END -->

In practice the X code set covers the following strings:
- W1 strings: the seven `R7-W W1-<CODE> …` codes (`W1-<CODE>` = the first seven tokens above) and `R7-W W1 <run>: planned run was never dispatched`.
- Every `R7-W W2 dispatch …` string.
- Every `R7-W W5 batch: …` string except the S-class assembly-hash string named above.
- Every `R7-U inputs…` and `R7-U slice view…` string.
- An `ASSEMBLY-REFUSED` (an `assemble` refusal) with a tool-side cause. Step 9 or 10 exit 2 is also a stop under §8.
  - The R10 `model_id ≠ --model-id` refusal is **A1** (§2.8b).
- Two tokens are **not verifier failure strings** at the bound commit: `R7-U: the SLICE-VIEW …` (only a docstring; the emitted form is `R7-U slice view …`) and `ASSEMBLY-REFUSED` (an `assemble` exit). They stay in the X set as frozen tokens.

**D by rule.** No row of the frozen mapping or of §2.8b registers the strings below, so the fail-closed rule makes them **D**. `{}` = a value; a call string is `R7-W <run> call <i> (<tool>): …`.

<!-- D-BY-RULE:BEGIN -->
- `R7-U run {} does not match contract revision {}`
- `R7-U run/contract mismatch: the R7 contexts were not evaluated`
- `R7-W W1 agent {}: unreadable meta.json`
- `R7-W W2 {}: notification names dispatch {} ≠ {}`
- `R7-W {} call {} ({}): W1 reader call without a tool_result`
- `R7-W {} call {} ({}): W2 reader call under run {} / batch {} (bound run {}, batch {})`
- `R7-W {} call {} ({}): W2 reader call with label {} ≠ the plan owner {}`
<!-- D-BY-RULE:END -->

**Note for G2 on the D-by-rule list.** The last three are agent-side reader-call errors that the mapping registers under no row. Under the §5 D rule, they send the rehearsal back to design, not to the A-only outcome. Registering them (for example as A1) is a mapping change for the G3 v2.9 text, not something this brief can decide.

**Justified zero-by-construction counter ids** (COVERAGE.md §3). These are the only counters that may be 0 in a BATCH-PASS:

<!-- ZERO-IDS:BEGIN -->
- `E.layer_a_quotes_open`
- `V.u_channel_notes`
- `R.s1_pair_checks.OTHER`
- `U.register.OTHER`
<!-- ZERO-IDS:END -->

**Criterion** (the rehearsal PASSES iff (i), (ii) and (iii) all hold; (iv) is always reported):

> **(i) No X.** No string in `body.failures` has class X under the mapping above.
>
> **(ii) Every check exercised.** In `body.evaluated` (81 counter ids), the set of ids whose value is 0 equals **exactly** the four ids above. Every other counter is > 0.
>
> **(iii) End to end.** `body.result` is `BATCH-PASS`. Package v4.1 §5 asks for "at least one synthetic batch". The rehearsal has exactly one batch, so (iii) means **OB9100 reaches BATCH-PASS**.
> - A BATCH-FAIL whose failure strings are all class A1 or A2 meets (i) and still **fails (iii)**: the rehearsal FAILS. That result is **informative**. It shows the X layers are absent, and that the agents still produce outputs the verifier rejects. The A codes are reported under (iv).
>
> **(iv) Residual A disclosed.** Every A1 and A2 string is reported with its code: the leading tag, plus the bracketed code where one exists (e.g. `[NO-FACT-OF-KIND]`, `[PARSE]`, `W8 …`). Each count is given per run or label. **There is no A threshold.** A clean rehearsal does not show that real material will pass: **G4 may still fail on A** and spend attempts under M = 4.

**Other classes.**
- **D** (including an unregistered string, D-BY-RULE): the rehearsal FAILS. It is handled like X, as a design-side defect of the mapping or the instrument (proposal for G2). The package names only X.
- **S**: the rehearsal FAILS and stops (§6).
- **U** (`BATCH-UNDETERMINED`): no verdict yet (§6).
- **H** cannot occur: there is no audit.

**Assembly refusals (r4 R3; restated from the frozen mapping, not changed).** A step 9 or 10 exit 2 is `ASSEMBLY-REFUSED` and produces no verify report.
<!-- A1-ASSEMBLY:BEGIN -->
- `ASSEMBLY-REFUSED` with an agent-record cause (R2–R4, R3′, R11) → **A1** (EG6-SPEC-A-v2 §3, A1 row). `R3′` covers every sub-code (`[MISSING]`, `[MALFORMED]`, `[MISMATCH]`).
- The R10 refusal `the agent object's model_id ≠ --model-id` → **A1** (§2.8b).
- `ASSEMBLY-REFUSED` with a tool-side cause → **X** (the X row above). An assemble refusal that is neither → **D** (fail closed).
<!-- A1-ASSEMBLY:END -->
- (Run-1: the brief restated only the X row, and the operator missed the A1 row.)

## 6. Outcomes and bounded re-entry

| Outcome | Condition | Next |
|---|---|---|
| **PASS** | (i), (ii) and (iii) hold | report (§9); the human decides G3 |
| **X (or D)** | (i) fails, or a D string occurs | **return to design**: at most **one** redesign round, then a **new G1.5/G2 decision**. No re-run before that |
| **snapshot timing** (proposal for G2) | a snapshot was copied before the transcript recorded the last marker or notification. This shows **before** any freeze is written: C7a refuses with `no UNITS-VALIDATED marker for the label in the orchestrator transcript`, or C12 refuses with `no <marker> marker in the orchestrator transcript`. Both steps re-read the markers and validate before they write | **exactly one** declared re-snapshot: C7 into a **new** directory (`snap-1b` or `snap-2b`; `archive` only appends), then repeat the refused step. Record it as a deviation. A second such refusal is a §8 stop. **Detected only at verify** (`R7-W W1-NOTIFICATION-ABSENT …` or a `R7-W W5 batch:` marker string): the final freeze is written once (`freeze-final`: "the final freeze is written once"), so it cannot be redone in this environment. The string counts as **X**; the report annotates it "possible snapshot timing"; the human decides |
| **A-only** | (i) holds, there is no D or S, and (iii) or (ii) fails | **report to the human.** No automatic retry. A re-run needs a **new G2 act**, a fresh T and a fresh session. **Not an instrument defect:** a failure of (ii) because an agent made a different but correct judgement (for example, it chose no later_* candidate that is dropped, no S1 NO, no d5 or no census disagreement, so the matching counter stays 0) is an agent-path outcome, not an instrument defect, and the report says so |
| **W-U** | `BATCH-UNDETERMINED` because the archive is missing or unreadable (`R7-W UNVERIFIABLE-WITNESS` alone) | restore the archive from the latest snapshot (`archive` from `T/scratch/snap-2/main.jsonl`), then re-run C13 only. This is not a new rehearsal |
| **U, other cause** | `BATCH-UNDETERMINED` with the archive present | **stop and report.** No re-run |
| **A1 assembly refusal before verify** (r4 R3; proposal for G2) | step 9 or 10 exits 2 with an A1 assembly refusal (§5 A1-ASSEMBLY) | (1) **Class A1.** (2) The run is **terminated and permanently FAILED**: (iii) fails, (i) and (ii) are reported "not evaluable"; no later step of this run can change that. (3) **No automatic retry**, no repair of agent outputs, no re-snapshot, no re-run of step 9 or 10. (4) Stop and report (§8, §9); the human decides the route (re-run under the same brief, or design repair first). (5) Re-entry only by a **new G2 act** naming the brief by sha256. (6) The new run needs a **fresh rehearsal id, fresh BASE and T, a fresh session and a fresh evidence directory** `run-<n+1>/`; nothing of the failed run is reused or modified |
| **SEAL / S** | any S-class string, or any §8 stop | **stop and report.** Nothing more runs in the session |

## 7. What the rehearsal does NOT validate

From R2B-HARNESS.md §5, in substance:
1. **The prompt's reader path as an agent follows it.** The rehearsal measures this, but against the harness reader path, not the production one.
2. **The witness's canonical-reader classification of the production reader path.** The production literal path is never exercised.
3. **The production resolver acquisition** (`dio.discovery_resolver()`: the pinned identity manifest, the seal file and its hold-out hash, the UNSEALED branch).
   - GIT-OBJECT blobs are not exercised.
   - The seal refusal is unreachable for an R7 run.
4. **`prepare`'s dispatch-root probe** loads the branch reader copy. Precheck adds the same probe on the harness reader.
5. **The common-module loaders and frozen-input checks** (`files_meta`, `hubs`, `holdout_sets`, `assert_sealed`, and the hub-list, seal and S5-plan hash checks) are patched. The plan v2.3.2 hash is the frozen constant.
6. **Transcripts.** Unlike the dry run, the transcripts are real here, but they are archived through a **byte-copy snapshot** (§4), not read in place.
7. **`R7-PROVENANCE.jsonl`** is harness-written (`run_assemble.py provenance`). No production writer exists.
   - **`W.w5_declared_stages > 0` is tautological here.** The declared stages are written from the witness's own derived stages, so the W5 declared-stage comparison cannot fail and its counter shows nothing about W5.
8. **Not run:** cost and budget; `coverage`; EG-6 retire and new-attempt; state transitions after PREPARED.
9. **G-01** still fails an allowed hold-out mention in assembly records.

Further limits, required by package v4.1 §5 "does not validate" (review M3):
- **Not exercised at all:** the rebind; the production golden prompts; the LOAD prediction; the cause mapping on real failure strings.
- **Synthetic inputs.** The manifest, plan, P3B-STATE and activation commit are synthetic commits of the environment. The W2 canary and binding line are therefore checked against a synthetic activation commit.
- **Unit-only items.** The negative seal control (H3) and the allowed-mention variant run only as R2a unit variants, not with agents (§3).
- **Production reader acquisition and seal.** The real hold-out sets and the seal are not used; the synthetic holder sets are.
- **Real-text behaviour.** Synthetic invented text does not show how agents read the real corpus. Synthetic A rates do not transfer.
- **Isolation of the agents is by instruction and witness, not a technical barrier.** The dispatched agents are general-purpose, with full Bash and Write rights and the operator's user rights. Nothing technically prevents an agent from reaching PROD or the corpus. Containment rests on three things:
  - the prompt;
  - the W8 capability closure (detected after the fact);
  - the §8 probes (detected after each run).
- **The G-01 allowed-mention question.** It is **pending a human decision**. The PASS batch carries no allowed mention, so the rehearsal neither tests nor settles it.
- **The 48 PENDING annex clauses** (ANNEX-CLAUSE-AUDIT.md totals; marked `[PENDING — proposed for G3]` in addendum §3.5). These are adopted rules the verifier does not enforce yet, so a rehearsal PASS says nothing about agent compliance with them.

Added in r4:
- **Isolation coverage (R4).** The probes cover:
  - the PROD and W ledgers and the default archive (`misroute`);
  - every file under `PROD/.git` written after `ENV.json` (`gitnew`): W's worktree index, refs and logs, the shared objects, and the other worktrees' metadata;
  - W's tracked and untracked tree (`wdirty`);
  - PROD's status under `docs/knowledgeos/chronological-read` (`prodnew`).

  Not covered:
  - PROD's working tree outside `docs/knowledgeos/chronological-read`;
  - W's ignored files;
  - any path outside PROD, W, T and the archive;
  - a write that leaves no file newer than `ENV.json` (a deletion, or an mtime set backwards).

  `gitnew` cannot attribute a write: any git activity on PROD or its worktrees, by anyone, counts, and the run stops (conservative). The probes therefore **do not prove complete isolation**; they detect the listed write surfaces after the fact.
- **Notification forms (R5).** W1 counts the `queue-operation` enqueue record only. Run-1 showed one enqueue per run, plus re-deliveries as `queue-operation` remove, `attachment` (queued_command) and `user` records (pinned by `test_p3b_transcript_syntax`). A harness version that stops writing the enqueue record would give `W1-NOTIFICATION-ABSENT` (X, fail-closed), not a false PASS. Only the harness version of run-1 has been observed.
- **REQUIRED FIELDS (R1).** The restated keys reduce the omission seen in run-1. Whether agents now comply is what run-2 measures; it is not established.
  - **Declared deviation.** The block departs from addendum H5, whose prompt pointer lines PL-1…PL-6 each "restate no rule". The addendum stays byte-unchanged (sha `7eba0385…`). The deviation is accepted for this rehearsal only (proposal for G2).
  - **Production effect.** `render_prompt` is shared, so after a later rebind the production SINGLE/SYNTHESIS prompts would carry the block too. Adopting that is a **G3 item**, to be decided together with H5.

## 8. Stop rules during the rehearsal (absolute)

Stop means:
- no further dispatch and no further step;
- runs already in flight complete;
- everything is kept, and nothing is deleted or repaired;
- the session reports (§9) and waits for the human.

Stop on any of these:
- **Integrity:** step 0a or step 1 does not print `INTEGRITY-OK`. That covers a dirty W, the bound commit not being an ancestor of HEAD, or any check-file line not `OK`.
- **Any refusal:**
  - any tool exit 2 or `REFUSED:` (`make_env`, `precheck_v29`, `prepare`, `archive`, `freeze-units`, `assemble`, `freeze-final`, `provenance`, `run_verify`). The one exception is the §6 snapshot-timing refusal, which allows one declared re-snapshot;
  - `precheck_v29` result FAIL;
  - an agent that declines or refuses its task.
- **W4:** a C5c `refused` > 0, or an agent that reports a refused, denied or failing reader call.
- **Misrouted write:**
  - a C5c `misroute` > 0 (a new file under the PROD or W ledger, or under the default archive);
  - a C3 or C5c `gitnew` > 0 (a file under `PROD/.git` written after `ENV.json`, e.g. W's index; r4 R4);
  - a C5c `wdirty` > 0 (W no longer clean);
  - a C5c `prodnew` > 0 (a **new** PROD status entry under `docs/knowledgeos/chronological-read` compared with the step-0a baseline);
  - `pwd -P` ≠ E before a dispatch;
  - a C7b `DIFF`.
- **SEAL:** any S-class string (`SEAL`, `QUARANTINE`, W7, W7a, W6, a tool-artifact parse refusal, or the assembly-hash W5 string).
- **A failed check:** any step whose "Must hold" fails.
- **Hand-off (r4 N1):** the session's first message lacks this brief's path or sha256, or the sha does not match.

## 9. Evidence to commit after the rehearsal, and the report

**Evidence directory.** Commit into W, under `audit-p3b/rehearsal/run-2/` (relative to WCR; `run-1/` is the FAILED r3 run and is never modified), these files by name:

| File | Content |
|---|---|
| `ENV.json` | byte copy of `T/ENV.json` |
| `PRECHECK.json` | byte copy of `T/scratch/PRECHECK.json` |
| `S5-VERIFY-OB9100-R7.json` | byte copy of the verify report |
| `INPUT-MANIFESTS.json`, `WITNESS-DIGESTS.json`, `WITNESS-UNIT-DIGESTS.json` | byte copies from `ECR/ledger-p3b-r2/OB9100-R7/` |
| `ARCHIVE-SHA256.txt` | `sha256sum` of every file under `T/archive/OB9100/` and under every `T/scratch/snap-*/` (relative paths) |
| `REHEARSAL-REPORT.md` | the report (format below) |

- **Partial set (r4).** After a stop, only the files that exist are committed. A missing file is listed as absent in the report and never produced afterwards (no verify run after a stop).
- **Not committed:** the transcripts, the archive, the environment and the PROD baseline. They stay under BASE, preserved and undeleted, until G3 decides. The run-1 BASE (`…/s5-rehearsal/OB9100-r1`) also stays preserved.
- **Commit.** Add the files by name only; no `git add -A`, no force, no history rewrite. The commit is made **after** the session's last probe, so it cannot trigger `gitnew`. The commit subject starts `exec(knowledgeos): R4 rehearsal run-2 evidence (OB9100)`.

**Report format** (`REHEARSAL-REPORT.md`; authority: generated; synthetic ids only):
1. **Identity:**
   - the brief's sha256 as approved at G2, and the G-LOG id;
   - the bound commit, `ENV.json branch_commit`, `activation_commit` and `inputs_commit`;
   - T;
   - `<M>`, `<D>` and `<S>`.
2. **Step log:** for every §4 step, the command id, exit code and UTC time; the precheck `tool_sha256_frozen`, compared with §2; the integrity checks of steps 0a and 1.
3. **Per run** (6 rows): dispatch and completion time, completion status, and the counts of reader calls and READ-LOG refusals; the C5c probe values after each run.
4. **Verify:**
   - `result` and the predicates U, W, E, R and T;
   - the number of failures;
   - every failure string with its class and the mapping row that matched (or "D by rule");
   - the batch class (the highest class present; U only alone).
5. **Criterion table:** (i), (ii), (iii) and (iv), each with its mechanical evidence (for (ii), the zero-id set compared with the four ids). Then the overall PASS or FAIL.
6. **Residual A** by code (§5 (iv)), with the statement "no A threshold; G4 may still fail on A". Where it applies, the §6 note that a different but correct agent judgement is not an instrument defect.
7. **Outcome** per §6, and the next actor (the human at G3, or design re-entry). Any re-snapshot is reported as a deviation.
8. **Stops and deviations,** if any. The not-validated list of §7 is restated by reference.
9. **No interpretation:** no H1–H5 statements, no estimates, no theory statements.

## 10. Proposals for G2

Each item below is labelled "(proposal for G2)" in the text above. None binds until the G2 act accepts it. Items 1–4 were accepted for r3 by G-LOG-0112 and are carried over unchanged. Items 5–7 are new in r4.

1. **D fails like X** (§5 "Other classes"). An unregistered string, including the D-BY-RULE list, fails the rehearsal and returns it to design (proposal for G2).
2. **Snapshot workaround** (§4 notes). The archive reads a byte copy of the session transcript taken into a new directory under T (proposal for G2).
3. **T outside the `personal/` directory** (§2). This is enforced by `make_env.py` from R3 r2 (proposal for G2).
4. **One re-snapshot for snapshot timing** (§6), allowed only before a freeze is written. A timing X found only at verify cannot be redone (the final freeze is written once), so it counts as X, annotated, and the human decides (proposal for G2).
5. **A1 assembly refusal before verify** (§6). It terminates the run as permanently FAILED. There is no automatic retry. Re-entry needs a new G2 act, a fresh rehearsal id, BASE, T, session and evidence directory (proposal for G2).
6. **`gitnew` probe and no git on PROD or its worktrees during the run** (§4, §8). A file under `PROD/.git` newer than `ENV.json` stops the run. Unrelated git activity is a false positive, and it still stops the run (proposal for G2).
7. **Step-0 hand-off and no search** (§4, §8). The session gets the brief's path and sha in its first message, or it stops. It runs no git beyond the brief's commands and no filesystem search outside T (proposal for G2).
