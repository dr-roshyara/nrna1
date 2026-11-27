# EKS-90 independent review (the EKS-89 review follow-up)

| Field | Value |
|---|---|
| **Kind** | Review report. Advisory; **decides nothing** |
| **Requested by** | the Principal: "ask a subagent for independent review of EKS-90" |
| **Reviewer** | a fresh-context subagent (general-purpose), read-only. It had the EKS-89 review, the EKS-90 story, the three commits, the code and the guide; **not** the author's conclusions. **Same model family as the author; not a human; not independent verification** |
| **Reviewed at** | RED `4783ae728`, GREEN `f83f5abfa`, records `d56d3d0fd`. Suite **199 passed**; briefing tests 97; briefing plus architecture 106 (matches the story's control) |
| **Author's check** | GF-3 was reproduced by the author: NaN in package data → briefing output → strict JSON fails |

## 1. Verdict

**ACCEPT** (reviewer, advisory). **The first review round of the briefing core with no change required.**
- Every claimed disposition is verified.
- Every recorded mutant reproduced **exactly** as written in the story.
- RED was genuine.
- Two minor test-strength gaps and one out-of-scope residual are to be **recorded, not fixed** in this slice.

## 2. Per-finding verification

| EF | Claimed | Verified | Evidence (reviewer) |
|---|---|---|---|
| EF-1 multi-holder | protected; R6, P4a, P4b killed | **yes** | Four tests: context, path, refs-only, and different other packages. R6 killed (2), P4a (2), P4b (1). Resolution code unchanged |
| EF-3 set echo | exact sorted assertion; R4 killed | **yes** | literal comparison; R4 killed (1) |
| EF-2 non-finite floats | described; strict JSON; request stays invalid | **yes** | NaN, inf and -inf, also nested in a set, frozenset, dict value, tuple and list-of-dict, pass `allow_nan=False`. 1.5, -0.0, bool and big int are unchanged. A valid request echoes unchanged |
| EF-4 guide | narrowed | **yes** | the example `global` + D-99 → `MISSING_PACKAGE` holds |
| EF-6 docstring | corrected | **yes** | it matches the application refusals |
| EF-7 | assertion only | **yes** | the exact message is asserted; the wording is unchanged |
| EF-5, EF-8 | deferred | **yes** | untouched |

**RED genuineness:** with the xfail marker neutralised at `4783ae728`, briefing plus architecture gave 4 failed and 102 passed. Each failure was the strict-JSON `ValueError`, and all 7 unmarked tests passed (102 = 106 − 4).

## 3. New findings (to be recorded; none blocks)

| ID | Severity | Label | Location | Finding | Minimal fix | Recorded in |
|---|---|---|---|---|---|---|
| GF-1 | MINOR | [VERIFIED] | `test_non_finite_float_echo_is_strict_json` | The `value` label is not asserted: swapping `"inf"` and `"-inf"` (probe G4) survives. The guide documents the labels, but no test pins them. The labels are correct today: the author checked `_echo(inf)` and `_echo(-inf)` | assert `{"type": "float", "value": <label>}` | EKS-90 (accepted residual); proposed for EKS-83 RED |
| GF-2 | MINOR/NIT | [VERIFIED] | EF-1 tests; `held` in `resolve_scope` | The order of holders **in the message** is untested: dropping `sorted(...)` (probe G2) survives. The candidates stay sorted, so there is no wrong-context risk; only the message's determinism depends on loader order | assert `"D-3 held by alphabet, beta, not by 'alpha'"` | EKS-90 (accepted residual); proposed for EKS-83 RED |
| GF-3 | NIT (residual outside scope) | [VERIFIED, reproduced] | `Briefing.to_dict`, `_copy` | **NaN or inf inside package data** (YAML `.nan`, `.inf`) passes to the briefing output, so strict `json.dumps` fails. EKS-90 and the guide claim strict JSON for the **request echo** only, so no claim is false | handle it in the output adapter | **EKS-83** |

## 4. Mutation evidence

**Recorded mutants, re-run exactly** (control 106 passed):

| Mutant | Recorded | Re-run |
|---|---|---|
| R6 | 2 | 2 |
| P4a | 2 | 2 |
| P4b | 1 | 1 |
| R4 | 1 | 1 |
| EF-2 | 4 | 4 |
| EF-7 | 1 | 1 |

All match. P4a survives the different-other-packages test alone, as it must (each reference has one holder there); the two-holder tests kill it.

**Reviewer probes:**
- **Killed:**
  - G1: key excluded from the candidates;
  - G3: only +inf detected;
  - G5: refs-only threshold `> 2`;
  - G6: non-finite echoed as `None` (the task_text test alone does not catch it).
- **Survived:**
  - G2 (GF-2);
  - G4 (GF-1).

## 5. Checked and sound (reviewer)

- **Scope:** the diff touches only `domain/briefing.py`, `tests/test_briefing.py`, the guide and the records. No application, adapter, CLI, hook, `.claude/CLAUDE.md`, pilot or contract change.
- **Domain:** imports remain `dataclasses`, `enum` and `typing` (no `math`; NaN detected by `value != value`). The guards pass, and there is no new abstraction or dependency.
- **Other behaviour:**
  - the precedence logic is unchanged;
  - path resolution uses whole segments (alpha, not alphabet);
  - nested non-finite values in sets sort deterministically;
  - no other refusal path can carry a float.
- **Counts:** 97 and 199 match pytest. The EKS-89 "resolved" note is truthful, strictly for the echo (GF-3).

## 6. Not verified

- stability under different `PYTHONHASHSEED` values;
- the full suite at the RED commit (archive extract limits; briefing plus architecture replayed);
- exhaustive mutation coverage, which is claimed by nobody.

## 7. Recommendation (author, advisory)

**Accept EKS-90.**
- **GF-1 and GF-2** are two one-line test assertions. They do not justify another corrective story. I propose including them in **EKS-83's RED stage** as carried items, if the Principal agrees when authorising EKS-83.
- **GF-3** belongs to EKS-83's output adapter (strict JSON for the whole briefing, not only the echo), together with NF-9 (YAML dates), which is the same class of problem.

**The briefing core's review cycle has converged:**

| Round | Result |
|---|---|
| EKS-82 review | 1 MAJOR |
| EKS-88 review | minors |
| EKS-89 review | minors (one safety-relevant test gap) |
| EKS-90 review | **ACCEPT** |

**Next step:** EKS-83, on the Principal's authorisation.
