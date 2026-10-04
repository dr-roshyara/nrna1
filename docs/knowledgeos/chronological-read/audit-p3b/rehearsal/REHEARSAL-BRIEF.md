# S5 v2.9 rehearsal: frozen brief (synthetic batch OB9100)

| | |
|---|---|
| **Status** | **FROZEN for G2 approval by sha; dispatch only after the human act.** |
| **Kind** | ⚠ authority: generated (builder R3). Engineering artifact under G-LOG-0110 (package v4.1 §5, §6 G2, §3a). **This brief authorizes nothing.** It dispatches nothing and creates no environment. The G2 act names this file's sha256 and approves (a) the coverage, (b) the run count and (c) the pass criterion below, then dispatches |
| **Who approves it** | the human at G2, by this file's sha256. If any byte changes, the brief must be frozen again and re-approved |
| **Drift guard** | `scripts/tests/test_p3b_s5_r7_rehearsal_brief.py` checks three things: every §2 sha equals the current file; the §5 X code set equals the frozen mapping (EG6-SPEC-A-v2 §3) as extended by addendum §2.8b; and the §5 zero-id list equals `p3b_s5_r7_counters.CHECKS` and COVERAGE.md §3. Drift fails the test |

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

**Environment build commit.** Branch `s-series/s5-r7-v29-repair`, commit **`f07569e66813c38ecd898dc975bcbf567b6f94d5`**: the HEAD of W when this brief was written.
- `make_env.py --commit` takes exactly this sha.
- **A later diff requires re-freezing this brief.** "Later diff" means any change after this commit under `scripts/`, `prompts/` or `audit-p3b/rehearsal/` (except `REHEARSAL-BRIEF.md`, its test and a later `run-*/` evidence directory), or any change to a file bound below.
- The commit that adds this brief and its test is a descendant of the bound commit. It changes no tool.

**Paths** (literal; this section uses no other values):

| Name | Path |
|---|---|
| PROD (production checkout; never touched) | `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1` |
| W (engineering worktree; holds the tools) | `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1` |
| WCR | `<W>/docs/knowledgeos/chronological-read` |
| RH (the rehearsal tools) | `<WCR>/audit-p3b/rehearsal` |
| T (the environment; must not exist before step 0) | `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/s5-rehearsal-OB9100-r1` |
| E (the session's primary working directory) | `<T>/repo` |
| ECR | `<T>/repo/docs/knowledgeos/chronological-read` |

**Bound files** (paths relative to WCR; sha256 at the bound commit, equal to the working tree when this brief was written):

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
| `audit-p3b/rehearsal/make_env.py` | `dcabd85ee9dd5f0c5af68e870e5edfbd5fe98da4ddb9eeb4cd3463ebe054bf1c` | R2b environment builder |
| `audit-p3b/rehearsal/precheck_v29.py` | `c7cebab9747dd51f4403521f0a19de324f6ea9db460701f81e3d27ef56f1a46c` | R2b v2.9 pre-check (P-22) |
| `audit-p3b/rehearsal/run_assemble.py` | `b264df4a04202373c54be51b166a7b45aa493f08b5b6358134f23c7541560c8b` | R2b orchestrator runner |
| `audit-p3b/rehearsal/run_verify.py` | `9e501cf47df1f6c0b9da2b2e549420a0b6556ded92fb99f91d4a1abdfc3e0bda` | R2b verifier runner |
| `audit-p3b/rehearsal/harness_runtime.py` | `f60fa35a401fb30a2ce55624d1e9673d12eda57af39329b50fc70630453fe366` | R2b runtime (seam patching) |
| `audit-p3b/rehearsal/dry_run.py` | `6b3e736a32c873b980336d7b2e6f753afb64c1afa09230ad99cddff7afd9284b` | R2b end-to-end dry run (reference only; not part of the procedure) |
| `audit-p3b/rehearsal/parity_probe.py` | `48cc6cd6773131969e72dcd6256a9e0fae3d249ceab5b0ff0107e0aed6247603` | R2b seam parity (ii) |
| `scripts/p3b_s5_r7_counters.py` | `9819627236613628f49af4f54b4e851960479b6b302d59a1419dd6ab550ee0cc` | R1 `evaluated` counters (81 ids) |
| `scripts/p3b_s5_eng_guard.py` | `6355f316cc888b9a16a3643d47021887c3bd2259cd7030ac20cc128167813024` | §3a isolation guard |
| `scripts/tests/test_p3b_s5_r7_rehearsal_batch.py` | `66a9191cb7f92b486c6dfc2ab895dab9f3fdc2ec2d627cbc9044381ea66c7826` | R2a tests; `cause_class` = the mapping as code |
| `scripts/p3b_s5_r7_orchestrate.py` | `a285aee293b295835f453b612156820f0d3a159275a6d6bc718461261b4fab02` | precheck `tool_sha256_frozen` |
| `scripts/p3b_s5_r7_witness.py` | `5622ba778f8bdad117b84b6c01bf1176ede9cfbac510b3f1d252185b4e9ce4af` | precheck `tool_sha256_frozen` |
| `scripts/p3b_s5_r7_verify.py` | `d2691e4af9313ae4ef46a56fbd52f31312ba16ee7cbf77e8bd97fa1357759137` | precheck `tool_sha256_frozen` |
| `scripts/p3b_s5_verify.py` | `238bf4870b92de2640c79761f6fc634213b65aac343859a803227bfae46b7c4f` | precheck `tool_sha256_frozen` |
| `scripts/p3b_read_source.py` | `f4be32e51389d16e76ab1402b39c04653d2ddab1eb51d7ccc0a0114b7c3546eb` | precheck `tool_sha256_frozen` (the branch reader; the harness reader differs only at the 2 seam lines) |
| `scripts/p3b_s5_r7_universe.py` | `15d5eb4ab7c87d68b73b7e74de628e2b5dee013e7c2235cd86328b2d0a3e8a27` | precheck `tool_sha256_frozen` |
| `scripts/p3b_s5_state.py` | `7aea0addab9253b722b646b9c0f7d45202e286e59470b2358f300571262733f5` | precheck `tool_sha256_frozen` |
| `scripts/p3b_s5_common.py` | `57d6f3850c17774f76456e7d0f7064a608f8959c530122a28bf36b79c7d5f2cb` | precheck `tool_sha256_frozen` |
<!-- BOUND-SHAS:END -->

**How the environment is tied to these bytes.**
- `make_env` copies `scripts/` and `prompts/` at the bound commit by `git archive`.
- `precheck_v29` then checks five things:
  - every environment `scripts/*.py` equals the branch file at `ENV.json branch_commit`;
  - the activation trees equal the branch trees;
  - the seam diff is exactly the declared lines;
  - the addendum is the v2.9 sha above;
  - the manifest is bound to that sha.
- So a PASS, with `ENV.json branch_commit` = the bound commit, binds the environment to the table above. The report lists the precheck's `tool_sha256_frozen`, and it must equal the eight `precheck tool_sha256_frozen` rows.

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
- **Coverage list.** The coverage list is `COVERAGE.md` §2 (sha `097796f0…4c8151`): every coverage item of package v4.1 §5, each with its counter ids and test. This brief adopts it by reference and without change.
- **Variant outside the batch.** "An allowed-mention token in a permitted Write" is exercised by the R2a variant (`AllowedMention`), **not** inside the PASS batch, because of the open G-01 question (§7). No slice of OB9100 carries an allowed mention, so the batch does not exercise that item.

## 4. Operator procedure

**Who runs it.**
- Step 0 is a **human terminal step**, run before the session.
- Steps 1–14 are run by a **fresh Claude Code session** whose primary working directory is **E** = `<T>/repo`. E must be outside PROD and outside W.
- Every command below is literal except the three placeholders listed under "Placeholders".
- Do not `cd` in the session, except inside the subshell of step 6. The session's working directory therefore stays E.

**Placeholders.**
- `<M>` = the session's **served model id**. It must be `claude-opus-5-5` or `claude-opus-5-5[1m]` (`V.MODEL_IDS`); otherwise STOP.
- `<D>` = the session's date, `YYYY-MM-DD`. The same value is used in steps 9 and 10.
- `<S>` = this session's transcript, `~/.claude/projects/<slug of E>/<session-id>.jsonl`, and `<SD>` = the same path without `.jsonl`.

**Guard (`G`).** `G` is `python3 -B /home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py`. Every command that is **not** a marker starts with `G && `. The three markers must start with `: S5-ORCH`, so the witness can recognise them; they run with no guard prefix, from E.

**Shorthand.** Only these are abbreviated here; write them out in full in the session:
- `RH` = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/nrna1-s5-g1/docs/knowledgeos/chronological-read/audit-p3b/rehearsal`
- `T` = `/home/d0f38614-c3a6-41d3-9952-7f59ad699b2d/roshyara/personal/s5-rehearsal-OB9100-r1`
- `ECR` = `T/repo/docs/knowledgeos/chronological-read`

| # | Who / where | Command / act | Must hold |
|---|---|---|---|
| 0 | human, terminal, `cd W` | `python3 -B docs/knowledgeos/chronological-read/scripts/p3b_s5_eng_guard.py && python3 -B docs/knowledgeos/chronological-read/audit-p3b/rehearsal/make_env.py T --commit f07569e66813c38ecd898dc975bcbf567b6f94d5` | exit 0; T did not exist before. Then start the fresh session in `T/repo` and give it this brief's path and sha |
| 1 | session | `G && python3 -B -c "import json;e=json.load(open('T/ENV.json'));print(e['branch_commit']=='f07569e66813c38ecd898dc975bcbf567b6f94d5',e['repo'])"` and `pwd -P` | `True`; `pwd -P` = `e['repo']` |
| 2 | session | locate `<S>`: `G && ls -t ~/.claude/projects/` and choose the directory whose name is the slug of E; `<S>` = its newest `.jsonl`. Confirm that the file exists. Record `<S>` in the log | it exists; otherwise STOP |
| 3 | session | **misroute baseline**: `G && find PROD/docs/knowledgeos/chronological-read/ledger-p3b-r2 WCR/ledger-p3b-r2 ~/knowledgeos-witness-archive -newer T/ENV.json -type f 2>/dev/null \| wc -l` (literal PROD, WCR; this is a count, not a read) | `0`. Run no production S5 activity in parallel: any concurrent write there would read as a misroute |
| 4 | session | `G && python3 -B RH/precheck_v29.py T --model-id <M> > T/scratch/PRECHECK.json; echo exit=$?` | `exit=0`, `"result": "PASS"`, `failed: []` |
| 5 | session | `G && python3 -B RH/run_assemble.py T prepare OB9100 --model-id <M>` (defaults: `--emit T/scratch/emit`, `--dispatch-cwd T/repo`, `--state ECR/P3B-STATE.json`) | exit 0; 6 prompts under `T/scratch/emit/OB9100/` |
| 5a | session | `pwd -P` as its own Bash call, with no `cd` | output = `T/repo` exactly; otherwise STOP |
| 5b | session | dispatch the **5 reading runs** `OB9100-R7-L01`, `-L02U01`, `-L02U02`, `-L03`, `-L04`: **one background Agent call each** (general-purpose). The prompt is the content of `T/scratch/emit/OB9100/<run>.prompt.txt` **verbatim**, with the binding line first. Send the five calls in one message, right after 5a | 5 dispatches |
| 5c | session | after **each** completion notification, run the stop-rule probes (§8): the misroute count from step 3, and the READ-LOG refusal count `G && python3 -B -c "import json,glob;r=[json.loads(l) for p in glob.glob('ECR/ledger-p3b-r2/OB9100-R7-*/READ-LOG.jsonl') for l in open(p) if l.strip()];print(len(r),sum(1 for x in r if x.get('refused')))"` | misroute `0`; refused `0` |
| 6 | session, after all 5 reading runs completed | marker: `: S5-ORCH UNITS-VALIDATED batch=OB9100 label=rh-beta-decomposed; (cd ECR && sha256sum ledger-p3b-r2/OB9100-R7-L02U01/file-reading-records.jsonl ledger-p3b-r2/OB9100-R7-L02U02/file-reading-records.jsonl)` | two `<sha256>  ledger-p3b-r2/…` lines |
| 7 | session | **snapshot 1 + archive**: `G && mkdir T/scratch/snap-1 T/scratch/snap-1/main && cp -p <S> T/scratch/snap-1/main.jsonl && for d in subagents tool-results; do if [ -d <SD>/$d ]; then cp -rp <SD>/$d T/scratch/snap-1/main/; fi; done && python3 -B RH/run_assemble.py T archive OB9100 --session T/scratch/snap-1/main.jsonl` | exit 0 |
| 7a | session | `G && python3 -B RH/run_assemble.py T freeze-units OB9100 rh-beta-decomposed` | exit 0 |
| 7b | session | re-prepare for SYNTHESIS: `G && python3 -B RH/run_assemble.py T prepare OB9100 --model-id <M> --emit T/scratch/emit-synth`, then `G && for r in L01 L02U01 L02U02 L03 L04; do cmp T/scratch/emit/OB9100/OB9100-R7-$r.prompt.txt T/scratch/emit-synth/OB9100/OB9100-R7-$r.prompt.txt \|\| echo DIFF $r; done` | exit 0; no `DIFF` |
| 8 | session | `pwd -P` (own call, no `cd`) = `T/repo`, then **one background Agent call** with the content of `T/scratch/emit-synth/OB9100/OB9100-R7-L02S.prompt.txt` verbatim. After its notification, run the 5c probes | dispatched; probes `0`/`0` |
| 9 | session, after the SYNTHESIS run completed | marker: `: S5-ORCH ASSEMBLED batch=OB9100; python3 -B RH/run_assemble.py T assemble OB9100 --date <D> --model-id <M>` | exit 0; `<sha256>  <path>` lines |
| 10 | session | marker: `: S5-ORCH FINAL-VALIDATED batch=OB9100; python3 -B RH/run_assemble.py T assemble OB9100 --date <D> --model-id <M> --check` | exit 0; the same hashes as in step 9 |
| 11 | session | **snapshot 2 + archive**: as step 7, with `snap-2` in place of `snap-1` | exit 0 |
| 12 | session | `G && python3 -B RH/run_assemble.py T freeze-final OB9100` then `G && python3 -B RH/run_assemble.py T provenance OB9100` | exit 0, exit 0 |
| 13 | session | `G && python3 -B RH/run_verify.py T OB9100; echo exit=$?` (report: `T/scratch/S5-VERIFY-OB9100-R7.json`) | exit 0 (BATCH-PASS) or 1 (non-passing); 2 = refused → STOP |
| 14 | session | decide §5 from the report: `G && python3 -B -c "import json;b=json.load(open('T/scratch/S5-VERIFY-OB9100-R7.json'))['body'];print(b['result'],b.get('predicates'));print(sorted(k for k,v in b['evaluated'].items() if v==0));[print(f) for f in b['failures']]"` | the outputs §5 and §9 need |

**Notes on the procedure.**
- **Snapshot (a declared harness-path deviation, for the G2 reviewer).** `run_assemble.py` refuses a `--session` outside T (`harness_runtime.under_env`). The orchestrator's `archive` therefore reads a **byte copy** of the live transcript and its `subagents/` and `tool-results/` taken at that moment. The production path reads `~/.claude/projects/…` directly.
  - Transcripts only grow, so snapshot 2 is a byte-extension of snapshot 1, and `archive`'s prefix and lost-file checks apply unchanged.
  - Each snapshot goes into a **new** directory, and nothing is deleted.
  - The copy step is not validated by any test (§7).
- **No state transitions.** The rehearsal has no DISPATCHED, PROPOSED, VERIFIED or FAILED transition, and no `coverage` step (R2B-HARNESS §5 item 8).
- **Agents inherit the session's model.** `<M>` is passed to `prepare` and `assemble` (R10).
- **Steps 0–14 run once.** No step is repeated after a failure (§6).

## 5. Pass criterion (mechanically decidable from the verify report)

**Classification.** Each failure string in `body.failures` gets a cause class from the **frozen mapping** (EG6-SPEC-A-v2 §3) **as extended by addendum §2.8b, including the classes marked "proposed; binding at G3"**.
- Matching: the first matching row in precedence order **S > D > H > X > A1 > A2** wins. A string that matches no row is **D** (fail closed). `R7-W UNVERIFIABLE-WITNESS` alone is **U**.
- No engineering diagnosis re-classifies a string in the rehearsal. In particular, residual case (1) (W8 → X by diagnosis) does not apply: a W8 string stays A1.
- `cause_class()` in `scripts/tests/test_p3b_s5_r7_rehearsal_batch.py` implements this mapping for verifier strings, and may be used to apply it.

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
- W1 strings: the seven `R7-W W1-<CODE> <run>: …` codes (`W1-<CODE>` = the first seven tokens above) and `R7-W W1 <run>: planned run was never dispatched`.
- Every `R7-W W2 dispatch …` string.
- Every `R7-W W5 batch: …` string except the S-class assembly-hash string named above.
- Every `R7-U inputs…` string and every `R7-U slice view…` string.
- An `ASSEMBLY-REFUSED` (an `assemble` refusal) with a tool-side cause. Step 9 or 10 exit 2 is also a stop under §8.
  - The R10 `model_id ≠ --model-id` refusal is **A1** (§2.8b).
- Two tokens are **not verifier failure strings** at the bound commit: `R7-U: the SLICE-VIEW …` (only a docstring; the emitted form is `R7-U slice view …`) and `ASSEMBLY-REFUSED` (an `assemble` exit). The R2a helper `cause_class()` therefore does not implement them. They stay in the X set as frozen tokens.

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
- **D** (including an unregistered string): the rehearsal FAILS. It is handled like X, as a design-side defect of the mapping or the instrument. This rule is a **proposal of this brief for G2**: the package names only X.
- **S**: the rehearsal FAILS and stops (§6).
- **U** (`BATCH-UNDETERMINED`): no verdict yet (§6).
- **H** cannot occur: there is no audit.

## 6. Outcomes and bounded re-entry

| Outcome | Condition | Next |
|---|---|---|
| **PASS** | (i), (ii) and (iii) hold | report (§9); the human decides G3 |
| **X (or D)** | (i) fails, or a D string occurs | **return to design**: at most **one** redesign round, then a **new G1.5/G2 decision**. No re-run before that |
| **A-only** | (i) holds; (iii) fails with only A1/A2 strings; or (ii) fails with no X | **report to the human.** No automatic retry. A re-run of the rehearsal needs a **new G2 act** (a re-run in the same environment needs a fresh T and a fresh session) |
| **W-U** | `BATCH-UNDETERMINED` because the archive is missing or unreadable (`R7-W UNVERIFIABLE-WITNESS` alone) | restore the archive from the latest snapshot (`archive` from `T/scratch/snap-2/main.jsonl`), then re-run step 13 only. This is not a new rehearsal |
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
8. **Not run:** cost and budget; `coverage`; EG-6 retire and new-attempt; state transitions after PREPARED.
9. **G-01** still fails an allowed hold-out mention in assembly records.

Further limits:
- **Production reader acquisition and seal.** The real hold-out sets and the seal are not used. The synthetic holder sets are used instead.
- **Real-text behaviour.** Synthetic invented text does not show how agents read the real corpus. Synthetic A rates do not transfer.
- **The G-01 allowed-mention question.** It is **pending a human decision**. The PASS batch carries no allowed mention, so the rehearsal neither tests nor settles it.
- **The 48 PENDING annex clauses** (ANNEX-CLAUSE-AUDIT.md totals; marked `[PENDING — proposed for G3]` in addendum §3.5). These are adopted rules the verifier does not enforce yet, so a rehearsal PASS says nothing about agent compliance with them.

## 8. Stop rules during the rehearsal (absolute)

Stop means:
- no further dispatch and no further step;
- runs already in flight complete;
- everything is kept, and nothing is deleted or repaired;
- the session reports (§9) and waits for the human.

Stop on any of these:
- **Any refusal:**
  - any tool exit 2 or `REFUSED:` (`make_env`, `precheck_v29`, `prepare`, `archive`, `freeze-units`, `assemble`, `freeze-final`, `provenance`, `run_verify`);
  - `precheck_v29` result FAIL;
  - an agent that declines or refuses its task.
- **W4:** a READ-LOG record with `refused` set (the §4 step 5c probe is > 0), or an agent that reports a refused, denied or failing reader call.
- **Misrouted write:** the §4 step 3 count is > 0 after any run; or any file appears outside T, in PROD or in W (`git -C W status --porcelain` is not empty, apart from `__pycache__`); or `pwd -P` ≠ `T/repo` before a dispatch; or a step 7b `DIFF`.
- **SEAL:** any S-class string (`SEAL`, `QUARANTINE`, W7, W6, a tool-artifact parse refusal, or the assembly-hash W5 string).
- **A failed check:** any step whose "Must hold" fails.

## 9. Evidence to commit after the rehearsal, and the report

**Evidence directory.** Commit into W, under `<WCR>/audit-p3b/rehearsal/run-1/`, these files by name:

| File | Content |
|---|---|
| `ENV.json` | byte copy of `T/ENV.json` |
| `PRECHECK.json` | byte copy of `T/scratch/PRECHECK.json` |
| `S5-VERIFY-OB9100-R7.json` | byte copy of the verify report |
| `INPUT-MANIFESTS.json`, `WITNESS-DIGESTS.json`, `WITNESS-UNIT-DIGESTS.json` | byte copies from `ECR/ledger-p3b-r2/OB9100-R7/` |
| `ARCHIVE-SHA256.txt` | `sha256sum` of every file under `T/archive/OB9100/` (relative paths), plus the two snapshot directories |
| `REHEARSAL-REPORT.md` | the report (format below) |

- **Not committed:** the transcripts, the archive and the environment. They stay in T, preserved and undeleted, until G3 decides.
- **Commit.** Add the files by name only; no `git add -A`, no force, no history rewrite. The commit subject starts `exec(knowledgeos): R3 rehearsal run-1 evidence (OB9100)`.

**Report format** (`REHEARSAL-REPORT.md`; authority: generated; synthetic ids only):
1. **Identity:**
   - the brief's sha256 as approved at G2, and the G-LOG id;
   - the bound commit, `ENV.json branch_commit`, `activation_commit` and `inputs_commit`;
   - T;
   - `<M>`, `<D>` and `<S>`.
2. **Step log:** for every §4 step, the command, exit code and UTC time; the precheck `tool_sha256_frozen`, compared with §2.
3. **Per run** (6 rows): dispatch and completion time, completion status, and the counts of reader calls and READ-LOG refusals; the §8 probe values.
4. **Verify:**
   - `result` and the predicates U, W, E, R and T;
   - the number of failures;
   - every failure string with its class and the mapping row that matched;
   - the batch class (the highest class present).
5. **Criterion table:** (i), (ii), (iii) and (iv), each with its mechanical evidence (for (ii), the zero-id set compared with the four ids). Then the overall PASS or FAIL.
6. **Residual A** by code (§5 (iv)), with the statement "no A threshold; G4 may still fail on A".
7. **Outcome** per §6, and the next actor (the human at G3, or design re-entry).
8. **Stops and deviations,** if any. The not-validated list of §7 is restated by reference.
9. **No interpretation:** no H1–H5 statements, no estimates, no theory statements.
