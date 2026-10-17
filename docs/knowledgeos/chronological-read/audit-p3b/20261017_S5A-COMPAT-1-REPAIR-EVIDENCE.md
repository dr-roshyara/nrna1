# S5A-COMPAT-1 repair — evidence record (D-R1, 2026-10-17)

> Engineering evidence. Decides nothing; Engineering does not accept its own work (EP-02). R-1 (R7 safety layer for the S5a/S5b passes) stays separate and unresolved.

## 1. Authorization and scope

- **Authority:** the Principal authorized D-R1 on 2026-10-17 (answer "Authorize D-R1").
- **In scope:** one regression test set, plus the one-line patch to `scripts/p3b_s5a_snapshot.py` l.43.
- **Excluded:** every other code or contract change; any S5, S5a or S5b execution; run-3; G3–G5.

## 2. Defect

- The pass snapshot admitted only run IDs that match `OB\d{4}-R2(\.\d+)?`.
- Revision 7 records `run_id = <B>-R7` (G-LOG-0106 (a)), and the H-06 acceptance writer `p3b_s5_accept.py` writes that value.
- As a result, any R7-accepted batch made `build()` raise "malformed or duplicate acceptance record".

## 3. Change

| File | Before (sha256) | After (sha256) |
|---|---|---|
| `scripts/p3b_s5a_snapshot.py` | `c162c129…3813` | `91b21f47…e4f7` |
| `scripts/tests/test_p3b_s5a_snapshot.py` | (`d51d4b89b`) | `b40c42f9…e274` |

```diff
-        if not re.fullmatch(r"OB\d{4}-R2(\.\d+)?", run) or r["batch_id"] in seen:
+        if not re.fullmatch(r"OB\d{4}-R(2(\.\d+)?|7)", run) or r["batch_id"] in seen:
```

**Five new tests.** They call `build()` only, use temp directories, and never access the seal:

- R7 accepted;
- R2 and R7 accepted together;
- these run IDs refused: `R7.A1`, `R5`, `R6`, `R7X`, `R7S`, `OB007-R7`;
- an R7 duplicate batch refused;
- an R7 run with no objects file refused.

## 4. RED → GREEN

**Command** (in `scripts/tests`):

`PYTHONDONTWRITEBYTECODE=1 python3 -m unittest -v test_p3b_s5a_snapshot.Snapshot.<8 tests>`

The eight tests are the five new ones plus `test_comparison_run_refused`, `test_duplicate_batch_refused` and `test_bad_pass_id`.

- **RED (old l.43):** Ran 8, errors = 2. `test_r7_current_run_accepted` and `test_r2_and_r7_together_accepted` failed with "malformed or duplicate acceptance record".
- **GREEN (patched):** Ran 8, OK.

## 5. Full S5 suite under the session access guard

**How the suite was run.**
- A `sitecustomize` audit hook was inherited by child Python processes through `PYTHONPATH`. The script lived in the session scratchpad and was not committed; its sha256 is `52f41df7…044d`.
- **The guard refused:**
  - opens of the hold-out/seal files, the ledgers, `_batch_input*`, `20-FAMILIES`, the brainstorming and reviews corpus, and any `*.json`/`*.jsonl` outside temp;
  - any write outside temp;
  - `git show`, `cat-file`, `diff`, `log` and similar calls.
- A refused open raises `PermissionError("BLOCKED …")`, so the restriction was enforced and not bypassed.

**Coverage.** All 51 `test_p3b_s5*.py` modules were run: unittest modules with `python3 -m unittest`, and the 5 pytest-style `test_p3b_s5a_*` modules with `pytest -p no:cacheprovider`.

**Result: the suite is NOT claimed to pass.** No module produced a failure that was not a guard refusal: 0 assertion failures outside guard-caused paths. Every error traces to a `BLOCKED` refusal. That includes the `test_tooling_never_names_sealed_artifacts` subprocess, whose child process hit the seal.

| Outcome | Modules |
|---|---|
| **Passed, no blocked access (17)** | `eng_guard`, `offset_rebase`, `pilot`, `prepare_r7base`, `r7_addendum_status`, `r7_annex`, `r7_evidence`, `r7_hub_required`, `r7_properties`, `r7_reconstruction`, `r7_stats`, `r7_universe`, `r7_witness`, `slice_view`, `state_r7_evidence`, `s5a_mechanics` (21), `s5a_stats` (7) |
| **Passed, with refused probes tolerated (2)** | `r7_rehearsal_batch` (20 refused opens), `r7_view_quarantine` (6). These tests passed, but did not run the restricted paths. |
| **Run; every error is a guard refusal (23)** | `accept_tranche`, `s5a_snapshot` (8 of 9 pass; `test_only_accepted_primary_runs` calls `main()` → `assert_sealed`), `audit_record`, `audit_record_r7`, `ops_audit_sample`, `ops_freeze`, `ops_guard`, `ops_quarantine`, `ops_read_source`, `ops_stability`, `ops_state`, `ops_testpass`, `quotes`, `r5`, `r7_annex_clauses`, `r7_annex_reachability`, `r7_contract_rebind`, `r7_rehearsal_brief`, `r7_rehearsal_harness`, `state_attempts`, `s5a_cli` (3 of 3 blocked), `s5a_real` (2 of 2 blocked: real data), `s5a_refusal` (1 of 8 pass) |
| **Could not run: blocked at import (9)** | `r5_verify`, `r6_verify`, `r7_assemble`, `r7_evaluated`, `r7_full`, `r7_inv_lex`, `r7_orchestrate`, `r7_retire`, `verify`. Each reads a restricted record when the module is imported. |

**Blocked path classes:**
- the hold-out seal file (84 opens);
- `_batch_input_r2/` (76);
- a non-existent `scripts/tests/_batch_input_r2` probe (32);
- the batch manifest `.jsonl` (8);
- `ledger-p3b-r2/` (5);
- the sample plan (4);
- `pilot-s5-decomp/` (2);
- one rehearsal path under `audit-p3b/`;
- 2 git object reads.

**Exact limitation.**
- The snapshot's end-to-end path through `main()` was not exercised in this session, because `assert_sealed` reads the seal; neither was the `s5a_cli` chain.
- The tests that use the seal, the ledgers and the real data need a run by someone authorized to read those inputs.

## 6. Independent review (one fresh reviewer, read-only)

**Verdict: no BLOCKING or MAJOR finding.**
- **Q1.** The regex is correct and minimal, and `fullmatch` anchors both branches.
- **Q2.** The R7 ledger paths are admitted by the allowlist at `p3b_s5_common.py:66`. They match where the R7 orchestrator writes `objects`, `register` and `p1-gap-capture` (`p3b_s5_r7_orchestrate.py` l.682 and l.777).
- **Q4.** No other S5a consumer is limited to R2 run IDs. The `OA####-R2` strings are pass-run IDs. `p3b_read_source.py:119` and `p3b_stage2a_scan.py:41` are not on the snapshot path; this is information only.

**MINOR findings, recorded and not fixed (they need separate authorization):**
- **m-1.** `test_r7_duplicate_batch_refused` and `test_r7_missing_objects_file_refused` would also pass on the old regex, which raises the same `S5Error` as "malformed". They do not isolate their rule. Proposed fix: `assertRaisesRegex(…, "duplicate")` and `assertRaisesRegex(…, "no objects file")`. The two RED-discriminating tests are `test_r7_current_run_accepted` and `test_r2_and_r7_together_accepted`.
- **m-2 (equals readiness risk R-2).** In pass contract §A.2 (`prompts/20260925_0937_p3b-pass-contract.md`), "set key" is ambiguous: it should name the blind `unit_key`. If an analyst logs a member label instead, the audit of the "2 whole-file reads per analysed set" limit is weakened. The wording comes from the template at `p3b_s5a_pass_contract.py:48`. A fix would change the frozen contract and its hash, and is a Principal decision.

**Observation, not a defect.** If one batch has both an R2 and an R7 `ACCEPTED` record, the duplicate rule refuses the whole snapshot. That fails closed.

## 7. Remaining decisions (not resolved here)

- **R-1:** the S5a/S5b passes sit outside the R7 trust root. This is a Principal design decision, needed before S5a.
- **m-1 and m-2:** separate authorizations.
- **R-3:** the seal-, ledger- and real-data-dependent tests need an authorized run.
- **R-4:** the G-13 and cross-scale audit inputs were not checked.
- D1–D6 from the decision packet.
- Run-3, through its human preflight.

**Traceability:** S5A-COMPAT-1 · D-R1 · G-LOG-0041 · G-LOG-0106 (a) · readiness report `20261017_S5A-S5B-READINESS-AND-R7-COMPATIBILITY.md` (uncommitted).
