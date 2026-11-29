# S5a/S5b readiness: prerequisite inventory and an R7 compatibility defect (S5A-COMPAT-1), 2026-10-17

> # ⛔ FINDING AND REPAIR PROPOSAL — NOT APPLIED; NO CODE OR FROZEN ARTIFACT CHANGED

| | |
|---|---|
| **Author** | Session A (researcher), at the Principal's instruction to advance S5a/S5b within existing authorization |
| **Method** | read-only inspection of the protocol, governance log, contracts and code; one synthetic compatibility check (§3), run from the scratch area against a temporary fake root. No corpus, S5 data, discovery data, ledger, seal or hold-out material was read; nothing was written in the repository |
| **Governing sources** | P3b v1.7 §9D/§9E (l.738–948), §17 table (l.1771–1775, l.1820–1822), §23 (l.2020); G-LOG-0041, 0042, 0043, 0045, 0046, 0102, 0105, 0106 (a)/(g), 0108; R7 contract `prompts/20260926_2400_p3b-agent-contract-r7-addendum.md` (l.139–140, l.347, l.387) |

## 1. What S5a and S5b are (SOURCE)

- **S5a, the cross-object pass** (script + AI): generate comparison candidates with control sets (§9E step 1), then do the cross-object analysis. Runs "only after H-15" (P3b l.1820).
- **S5b, the corpus pass** (AI): recurrence analysis across the cross-object findings and the register (§9E step 3), topic consolidation, theory-candidate records (l.1821).
- **Completion:** the P3b terminal predicate requires "the S5a cross-object pass and the S5b corpus pass are complete per §9E 'Completion' against the H-15 plan" (§23 item 1a, l.2020).
- **O1 (G-LOG-0125):** "Theory recovery follows S5a/S5b … no early corpus reads." S5a/S5b are therefore the gateway to evidence-based theory work.

## 2. Prerequisite inventory (VERIFIED against the records today)

| # | Prerequisite | Source | Status | Owner | Evidence |
|---|---|---|---|---|---|
| P1 | Design decisions H-15 (5 generators, 14 classes, K = 64), H-16 (N_support = 2), H-17 (label-cluster permutation test, k ∈ {2,3}, r = 2), H-18 (degree cap 10), OMQ-17 (records of H-06-accepted batches only), OMQ-18 (five generators; SELF-DERIVED test-only) | P3b l.1771–1774, l.2581 | **DONE** | Principal (decided) | G-LOG-0041 §P row: "No parameter may change during infrastructure construction" |
| P2 | Pass contract | P3b l.1872 | **EXISTS, intact** | — | `prompts/20260925_0937_p3b-pass-contract.md` sha256 `816d81f3…`, equal to the hash recorded in G-LOG-0048 |
| P3 | Pass plan | G-LOG-0041 | **EXISTS, intact** | — | `audit-p3b/S5A-PASS-PLAN.json`. Its body hash (canonical compact JSON = the stored body substring) recomputes to `97279830…`, equal to the recorded `output_sha256` (G-LOG-0048). The file sha256 `01aa864b…` differs only because it includes the header |
| P4 | S5a infrastructure built and validated | G-LOG-0041 (scope "build and validate the S5 infrastructure only") | **VALIDATED for the R2 era** (G-LOG-0043, 0045; §18 gate PASSED, all 17 S5 test files pass, G-LOG-0046), **but not re-validated after R5–R7** | engineering, under its own act | **defect S5A-COMPAT-1 (§3)**; object-field compatibility OK (§4) |
| P5 | S5 accepted data: the input of S5a/S5b | OMQ-17 | **0 of 396 batches accepted** | Principal gates + execution | requires run-3 → evaluation → G3 → contract/code rebind → counted canary → full S5 authorization (which also needs adopted verdict criteria) → per batch VERIFIED → §21 AUDITED → H-06 ACCEPTED |
| P6 | Pre-release blinding gate: for every generator with a tested cell, reviewer-visible feature AUC ≤ 0.55 on the **actual** S5a pass inputs | G-LOG-0045 | **NOT DOABLE before S5 data** | execution | registered rule |
| P7 | §K comparison: 97-label blind rerun and 20% same-model re-analysis (comparison only) | G-LOG-0041 §P | after S5 | execution | — |
| P8 | Authorization to execute S5a/S5b research | G-LOG-0041 ("S5a/S5b research … remain unauthorized") | **NOT GIVEN** | **Principal** | — |
| P9 | H-19 sealed; S5/S5a/S5b exclude hold-out labels | §9F, l.948, l.3138 | **in force** | — | G-LOG-0102 and later: H-19 SEALED |

**Already authorized (no further act needed):** validation of the S5 infrastructure (G-LOG-0041), which covers the inspection and the synthetic check in this document. Applying a code repair to infrastructure validated at the §18 gate has, since G-LOG-0046, always been done under its own act, tests first (e.g. G-LOG-0091, 0099, 0104, 0106). The repair in §5 is therefore **proposed, not applied**.

## 3. Defect S5A-COMPAT-1: the pass snapshot refuses every R7 run (VERIFIED)

**The chain:**
1. Under revision 7, a batch record's run identity is `<B>-R7`: "record `run_id = <B>-R7`" (G-LOG-0106 (a)). The production state carries 396 batches with "run_id B-R2 → B-R7" (G-LOG-0102, AG-2).
2. The H-06 acceptance recorder was updated for revision 7 (EG-9, G-LOG-0106 (g); `p3b_s5_accept.py` docstring "Revision 7 (EG-9 …)"). It writes `"run_id": b["run_id"]` from `P3B-STATE.json` (l.183), i.e. `OB####-R7`.
3. The S5a/S5b pass snapshot (`p3b_s5a_snapshot.py`, infrastructure under G-LOG-0041) reads those acceptance records, but **only admits R2-era run IDs**: l.43 `if not re.fullmatch(r"OB\d{4}-R2(\.\d+)?", run) …: raise c.S5Error("malformed or duplicate acceptance record")`.
4. The shared input allowlist **was** extended for R7 (`p3b_s5_common.py` l.66: `ledger-p3b-r2/OB\d{4}-R7…`); the snapshot's own run-ID check was not.

**Consequence.** The first H-06-accepted R7 batch makes the snapshot refuse, so S5a and S5b cannot start. Fixing the code *after* S5 data exist would mean changing the S5a pipeline after results became available. Correcting it now, before any data, avoids that.

**Synthetic reproduction** (scratch script `compat_check.py`, sha256 `6e72891c…`; a temporary fake root with one synthetic acceptance record and synthetic ledger files; run from the S-Series worktree with `PYTHONDONTWRITEBYTECODE=1 python3 -I`):

```
OB9999-R2    -> ACCEPTED by snapshot: ['OB9999-R2']
OB9999-R2.2  -> ACCEPTED by snapshot: ['OB9999-R2.2']
OB9999-R7    -> REFUSED: S5Error: malformed or duplicate acceptance record
```

**File and path layout is otherwise compatible (VERIFIED):**
- the R7 assembly writes `objects.jsonl`, `register.jsonl` and `p1-gap-capture.jsonl` (contract l.139–140), which are the snapshot's `FILES`;
- the current attempt's directory is `ledger-p3b-r2/<B>-R7/` (verifier l.218 `f"{batch}-R7"`);
- retired attempts move to `<B>-R7.A<n>` (G-LOG-0108), and only the current run is accepted (`p3b_s5_accept.py` l.140–176).

## 4. Object-field compatibility of the S5a generators (VERIFIED by static reading)

The two generators that read accepted objects (`G-DEPENDENCY`, `G-COCHANGE`; `p3b_s5a_generators.py` l.408–482) use only:
- `working_label`;
- `dependency_edges[*].target_label` (R7 contract l.347, l.387);
- `timeline[*].source_id` and `timeline[*].change_vs_previous` (R7 timeline schema).

All exist under R7. The three pre-S5 generators (`G-SHARED-GROUP`, `G-NOTATION`, `G-TYPE-SIM`) read discovery data, not S5 objects, and are unaffected by R7.

**Not checked here:** whether the pass contract's AI instructions for S5a/S5b reference any R2-only object field. That is a reading task for the repair review (§5, step 3).

## 5. Proposed repair (NOT APPLIED; requires an act)

**Patch** (one line, `scripts/p3b_s5a_snapshot.py` l.43):

```diff
-        if not re.fullmatch(r"OB\d{4}-R2(\.\d+)?", run) or r["batch_id"] in seen:
+        if not re.fullmatch(r"OB\d{4}-R(2(\.\d+)?|7)", run) or r["batch_id"] in seen:
```

- Admits `OB####-R7` (the current revision-7 run), and still refuses retired attempts (`-R7.A<n>`), comparison runs (`-R2S`, refused separately at l.41) and malformed IDs.
- No other line changes. The docstring sentence "COMPARISON runs (`-R2S`) are never included" stays true.

**Tests first (RED → GREEN)**, synthetic, in the style of `tests/test_p3b_s5a_snapshot.py` (temporary root):
1. **RED** on the current code: an ACCEPTED record with `run_id` `OB9999-R7` plus synthetic `objects`/`register`/`p1-gap-capture` files → expected *accepted*; currently raises.
2. **GREEN** after the patch:
   - (1) passes;
   - `OB9999-R2` and `OB9999-R2.2` are still accepted;
   - `OB9999-R7.A1`, `OB9999-R5`, `OB9999-R2S` and `OB9999-R7X` are still refused;
   - duplicates are still refused.
3. **Review:**
   - the full existing S5 test suite stays green;
   - an independent reviewer checks the patch, the tests, and whether the pass contract (§4, "Not checked") needs any R7 alignment.

**Smallest actionable request to the Principal:** "Authorize repair S5A-COMPAT-1 exactly as in §5 of this document: tests first, the one-line patch, the full S5 suite, one independent review. No other change; S5a/S5b execution stays unauthorized."

**Why now:**
- it is cheap;
- it is pre-data;
- it removes a certain failure at the S5 → S5a transition.

**Why it can wait:** S5a cannot start before S5 data in any case. Waiting until after data, however, would make the change a post-data modification of the S5a pipeline.

## 6. What advances S5a/S5b, by owner (as of 2026-10-17)

| Next executable action | Owner | Needs |
|---|---|---|
| Repair S5A-COMPAT-1 (§5) | engineering | **Principal act** (the request above) |
| Run-3 rehearsal | Principal (operational) | already approved (G-LOG-0117); quiet period: every session on PROD and its worktrees stopped, this one included; `PREFLIGHT-OK` |
| G3, the contract/code rebind, the counted canary, then S5 authorization | Principal acts + execution | each its own act, after run-3 |
| Verdict-criteria adoption (needed before S5 authorization) | Principal | the decision packet of 2026-10-17 |
| S5 execution → H-06 acceptances | execution + Principal (H-06) | the above |
| Blinding gate P6, §K comparison P7 | execution | S5 data |
| S5a/S5b execution authorization P8 | **Principal** | P5 complete enough, P6 passed |

**Run-3 is a prerequisite of S5, not of S5a/S5b directly.** Run-3 approval does not authorize S5, S5a or S5b.

## 7. Limitations

- The full S5 test suite was **not** run. Its fixtures and "real" test touch discovery and seal files, which this session's boundaries exclude. The defect was shown by a targeted synthetic check instead.
- The pass contract was not re-read against R7 (§4).
- Same-model work; the repair needs independent review.

---

## 8. Round 2 (2026-10-17): compatibility review completed; regression test run

### 8.1 Results of the R7 compatibility review (all read-only; VERIFIED unless marked)

| Component | Check | Result |
|---|---|---|
| Pass contract `prompts/20260925_0937_p3b-pass-contract.md` (sha `816d81f3…`, operative §A–§D, l.1–307) | object-field identifiers vs the R7 contract | none conflicts. The only identifiers absent from R7 are S5a's own outputs (`cell_id`, `control_comparison`, `results_sha256`, `unit_key`) |
| Pass contract §A.1 | analyst inputs | **decoupled from the R7 object schema**: the S5a analyst receives only the blind file `P3B-CROSS-BLIND.jsonl` ("no object records, timelines, dependency edges …") |
| Pass contract §A.2 → reader `p3b_read_source.py` (sha `f4be32e5…`) | candidate-check reads `--run OA####-R2 --batch OA#### --label <set key> --step 10` | **compatible.** `OA\d{4}-R2` is admitted (l.119, l.197). The R7 default-deny applies only to `OB####` batches with an activated R7 plan (`r7_activation`, l.154–166), so pass runs are unaffected |
| Pass contract §A.2, the "set key" label | reader label rule `[A-Za-z0-9][A-Za-z0-9._-]*` (l.121) | **compatible** if the label is the blind `unit_key` (`U000001`…, `p3b_s5a_controls.py` l.25), which is the only key the analyst sees. The internal `set_key` uses `\|` (`p3b_s5a_cells.py` l.105–107) and would be refused, but it never reaches the analyst. **Risk R-2:** the contract's wording "set key" is ambiguous |
| All `p3b_s5a_*.py` scripts | run-ID assumptions | **only** `p3b_s5a_snapshot.py` l.43 has a hard R2-only check. `p3b_s5a_pass_contract.py` l.47 and `p3b_s5a_pass_plan.py` l.112 name the pass run `OA####-R2`, consistent with the reader |
| `p3b_s5_accept.py` | the run_id written | `b["run_id"]` from the state, i.e. `<B>-R7` under revision 7 (EG-9). Consistent with R7; it is the input S5A-COMPAT-1 refuses |
| Generators `G-DEPENDENCY`, `G-COCHANGE` | object fields read | all exist in R7 (§4) |

**Conclusion: S5A-COMPAT-1 is the only verified compatibility defect.**

**Risks and unverified assumptions (not defects):**
- **R-1 (design question, Principal):**
  - S5 batches run under the R7 execution trust root: harness witness, input manifest I(run), byte-mode default-deny reader, adopted as Model D (G-LOG-0085, 0088).
  - The S5a/S5b passes, designed before R5–R7, read through the legacy whole-file reader mode under pass runs `OA####-R2`, **outside that trust root**. They have their own gate (G-13) and the cross-scale audit (P3b l.1981).
  - Whether the R7 trust root must also cover the passes is a **design decision, not a code defect**. The record contains no ruling on it.
- **R-2 (minor wording):** "set key" in contract §A.2 should read `unit_key`.
- **R-3:** the full existing S5 test suite was not run by Session A (its fixtures and "real" test touch discovery and seal files, which are outside this session's boundaries). Running it is part of the repair review.
- **R-4:** not checked: whether the pass-level gate G-13 and the cross-scale audit tooling have other R2-era assumptions in their *inputs*. The run-ID sweep found none.

### 8.2 Regression test for S5A-COMPAT-1 (prepared and run in scratch; not added to the repository)

- **Method:**
  - the test loads the snapshot module from a given path;
  - it builds a temporary fake root per case (synthetic acceptance records and synthetic ledger files);
  - it calls `build()`.
- **Runs:**
  - (a) against the **frozen file** (sha `c162c129…`);
  - (b) against a **patched copy** in scratch (the §5 one-line diff, verified by `diff`).
- No repository file was changed, and the worktree status was identical before and after.

| Case | Expected | Frozen code | Patched copy |
|---|---|---|---|
| R2 primary run `OB9001-R2` | accept | accept | accept |
| R2 rerun `OB9002-R2.2` | accept | accept | accept |
| **R7 current run `OB9003-R7`** | accept | **REFUSE** | accept |
| R7 retired attempt `OB9004-R7.A1` | refuse | refuse | refuse |
| comparison run `OB9005-R2S` | refuse | refuse | refuse |
| revision-5 run `OB9006-R5` | refuse | refuse | refuse |
| malformed `OB9007-R7X` | refuse | refuse | refuse |
| malformed batch digits `OB907-R7` | refuse | refuse | refuse |
| duplicate batch (`OB9008-R7` + `OB9008-R2`) | refuse | refuse | refuse |
| missing objects file | refuse | refuse | refuse |
| NOT-ACCEPTED record ignored | accept (empty) | accept | accept |
| **R2 and R7 together** | accept | **REFUSE** | accept |
| **Total** | | **10/12 (RED)** | **12/12 (GREEN)** |

Test code (scratch file `test_s5a_compat_1.py`, sha256 `a2abcd69…`), recorded here because the scratch area is temporary:

```python
"""Regression test S5A-COMPAT-1 (synthetic only; temporary root; no project data).
usage: python3 test_s5a_compat_1.py <path to p3b_s5a_snapshot.py>"""
import importlib.util, json, os, sys, tempfile
spec = importlib.util.spec_from_file_location("snap", sys.argv[1]); snap = importlib.util.module_from_spec(spec); spec.loader.exec_module(snap)
BASE = os.path.dirname(os.path.abspath(__file__))
def make_root(records, files_for=None):
    root = tempfile.mkdtemp(dir=BASE)
    os.makedirs(os.path.join(root, "audit-p3b"))
    with open(os.path.join(root, "audit-p3b", "S5-ACCEPTANCE.jsonl"), "w") as f:
        for r in records: f.write(json.dumps(r) + "\n")
    for run in (files_for if files_for is not None else [r["run_id"] for r in records]):
        d = os.path.join(root, "ledger-p3b-r2", run); os.makedirs(d, exist_ok=True)
        for n in snap.FILES: open(os.path.join(d, n + ".jsonl"), "w").write('{"working_label":"synthetic"}\n')
    return root
def rec(run, batch=None, outcome="ACCEPTED"):
    return {"batch_id": batch or run.split("-")[0], "run_id": run, "outcome": outcome, "utc": "2026-01-01T00:00:00Z",
            "decided_by": "synthetic", "reference": "G-LOG-9999"}
def run_case(records, files_for=None):
    try: return ("ACCEPT", [a["run_id"] for a in snap.build(make_root(records, files_for), snap.ACCEPTANCE)])
    except Exception as e: return ("REFUSE", str(e))
CASES = [  # (name, records, files_for, expected)
 ("R2 primary run", [rec("OB9001-R2")], None, "ACCEPT"),
 ("R2 rerun .2", [rec("OB9002-R2.2")], None, "ACCEPT"),
 ("R7 current run", [rec("OB9003-R7")], None, "ACCEPT"),
 ("R7 retired attempt .A1", [rec("OB9004-R7.A1")], None, "REFUSE"),
 ("comparison run R2S", [rec("OB9005-R2S")], None, "REFUSE"),
 ("revision-5 run", [rec("OB9006-R5")], None, "REFUSE"),
 ("malformed R7X", [rec("OB9007-R7X")], None, "REFUSE"),
 ("malformed batch digits", [rec("OB907-R7", batch="OB907")], None, "REFUSE"),
 ("duplicate batch", [rec("OB9008-R7"), rec("OB9008-R2", batch="OB9008")], None, "REFUSE"),
 ("missing objects file", [rec("OB9009-R7")], [], "REFUSE"),
 ("NOT-ACCEPTED ignored", [rec("OB9010-R7", outcome="NOT-ACCEPTED")], None, "ACCEPT"),
 ("R2 and R7 together", [rec("OB9011-R2"), rec("OB9012-R7")], None, "ACCEPT"),
]
fails = 0
for name, recs, files_for, exp in CASES:
    got, detail = run_case(recs, files_for)
    ok = got == exp; fails += not ok
    print(f"{'PASS' if ok else 'FAIL'}  {name:26} expected {exp:6} got {got:6} {detail if not ok else ''}")
print(f"\n{len(CASES)-fails}/{len(CASES)} passed"); sys.exit(1 if fails else 0)
```

**Proposed placement under the repair act:** as a new test in `scripts/tests/test_p3b_s5a_snapshot.py` (the existing snapshot test module), adapted to its fixture style.

### 8.3 S5a/S5b checklist (status 2026-10-17)

**Completed and verified:**
- design decisions P1;
- the pass contract P2 (hash);
- the pass plan P3 (body hash);
- the S5a infrastructure validated for the R2 era (P4, G-LOG-0046);
- **the R7 compatibility review (§8.1);**
- **the defect reproduced and the repair validated in scratch (§8.2).**

**Can be completed now (no new authorization):** nothing substantive remains in this area. Running the full S5 suite is outside this session's data boundaries (R-3) and belongs to the repair review.

**Requires a Principal decision or authorization:**
- **D-R1:** the repair act S5A-COMPAT-1 (§8.4);
- **D-R2:** whether the R7 trust root must extend to the S5a/S5b passes (R-1);
- the separate S5 path: run-3 scheduling (approved, operational), G3, the contract/code rebind, the counted canary, S5 authorization;
- the verdict-criteria decisions needed before S5 authorization.

**Cannot be completed until accepted S5 data exist:**
- the input snapshot (OMQ-17);
- the pre-release blinding gate (AUC ≤ 0.55 on the actual inputs; G-LOG-0045);
- the §K comparison.

**Requires S5a/S5b execution authorization:** the S5a pass, the S5b pass, and completion per §9E (P3b §23 item 1a).

### 8.4 The exact decision for the repair (D-R1)

> **"Authorize repair S5A-COMPAT-1:**
> (1) add the synthetic regression test of §8.2 to `scripts/tests/test_p3b_s5a_snapshot.py` and show it fails on the current code;
> (2) apply the one-line patch of §5 to `scripts/p3b_s5a_snapshot.py` l.43;
> (3) show the new test and the full existing S5 test suite pass;
> (4) one independent review of the patch, the tests, and the pass contract's §A.2 'set key' wording;
> (5) commit with the evidence.
> **Excluded:** any other code or contract change; any change to K, cells, generators, the pass plan or the pass contract; S5, S5a or S5b execution; run-3; G3–G5; any corpus, discovery, seal or hold-out read beyond what the existing test suite already does."

- **Rationale:** without it, the first H-06-accepted R7 batch makes S5a/S5b refuse to start. Fixed after data, it becomes a post-data change to the S5a pipeline.
- **Risk:** minimal. The change widens one regular expression from `-R2(\.\d+)?` to `-R(2(\.\d+)?|7)`. Every refusal case still refuses (§8.2).
- **This authorization is separate from:**
  - (i) run-3 and the S5 gates;
  - (ii) S5 execution;
  - (iii) S5a/S5b execution;
  - (iv) D-R2.

  It implies none of them.

## 9. R-4 closed as a check (2026-10-17, after D-R1 commit `7ba2b33a2`; read-only code analysis, one worker plus one independent reviewer)

**Question.** Do the G-13 gate and the cross-scale audit carry R2-era assumptions about their inputs that break with `<B>-R7` batch runs?

**Answer: no defect.** G-13 (`scripts/p3b_s5a_g13.py`) reads only artifacts the pass itself produces:
- the pass register, through `p3b_s5a_controls.py` l.528–537 and the allowlist at `p3b_s5_common.py` l.53;
- the S5A cell results.

It parses no run ID, and uses `rs_id` only as a dictionary key (l.106, l.164). Its one link to batch data is the snapshot acceptance state, which `7ba2b33a2` repaired. Snapshot hashing (`p3b_s5a_generators.py` l.645–664) has no run-ID pattern. The R7 assembly writes `record_status: "PROPOSED"` to the three files the snapshot expects. The reviewer confirmed C1, C2, C4, C6, C7 and C8, and partly confirmed C3 and C5 (corrected below).

**Findings not caused by R7.** Each needs separate authorization or a Principal decision.

| ID | Finding | Kind |
|---|---|---|
| R-4a | **There is no cross-scale audit tooling** (protocol §21 item 6, l.1981–1986). `p3b_s5_audit_record.py` l.335–336 refuses `OA####` pass runs. `p3b_s5_audit_sample.py` has no run-ID check: through `p3b_s5_common.py` l.63 it would accept an `OA####-R2` directory, but it remains a per-batch sampler, not the §21 item 6 audit. Can this audit stay manual? | Governance question |
| R-4b | **G-13 code covers only checks 1–7.** These protocol G-13 clauses (l.1946, §9E l.785–815) are not enforced by script: candidate/snapshot hashes matched against the pass record; every candidate dispositioned; §9E.3 independent-occurrence counts (only presence is checked, l.43/117); historical wording in ACROSS-TIME records; Tier-X → exposure; `blinding_level`; no DESCRIPTIVE/CONTROL set counted as an occurrence (A.8). They must either be checked by hand at G-13 or added to the code. | Coverage gap |
| R-4c | **Two fail-closed strict rules.** First, g13 l.121–124 requires participant `source_evidence` to carry an S-id **and** an anchor, as protocol §9E l.788 requires, while batch evidence may be anchor **or** quote: a pass agent copying quote-only evidence would fail G-13. Second, the hub-absence scan (l.55–69) flags any embedded dict carrying `absences` with a hub label, including R7 `escalations[*].hub_record` copies. These are false refusals, not leaks. | Risk (fails safe) |
| R-4d | **Pass runs are hard-coded as `OA####-R2`** (`p3b_s5_common.py` l.63, `p3b_s5a_pass_plan.py` l.112, `p3b_s5a_pass_contract.py` l.47). This is consistent today. It would break only if pass runs adopted revision-7 naming, which ties it to R-1. | Coupled to R-1 |

**What was verified and what was inferred.** The code paths are verified at the cited lines. Whether R-4c ever triggers depends on how a pass agent assembles `participating_objects`, for which no assembler code exists; that part is inferred.
