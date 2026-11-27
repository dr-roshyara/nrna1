# EKS-90 — EKS-89 review follow-up: multi-holder reference test, echo determinism and JSON strictness

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-89, `docs/eks/architecture/brainstorming/20261128-0100-eks-89-independent-review.md` (ACCEPT WITH CHANGES; no blocker or major) · **Class:** S3 slice follow-up
**Status:** **DONE** 2026-11-28. Awaiting Principal review. **EKS-83 was NOT implemented and remains NOT AUTHORISED.**
- *Superseded:* PLANNED, not authorised; IN PROGRESS (authorised 2026-11-28).

**Risk tier (`npm run engineering-path:classify`): R1 (EP-01-Light).**
- **Paths assessed:** `engineering_path/domain/briefing.py`, `tests/test_briefing.py` (R1); `developer_guide/eks_briefing/01_briefing_core.md` (R0).

**RED composition:**
- **EF-2** is the only defect: 4 strict-xfail tests (NaN, +inf, -inf in a list; NaN as `task_text`).
- **EF-1, EF-3 and EF-7** protect behaviour that is already correct: 6 regression tests, unmarked. One more regression test, unmarked, checks that a finite float echoes unchanged.
- **EF-7:** a wording assertion only; no message rewording (the commission's small-assertion bound).

## Purpose
Close the remaining test gaps that would let a briefing be issued for the wrong context (EF-1). Make the claims "deterministic" and "JSON-serialisable" for the request echo true and tested (EF-3, EF-2).

## Scope (test-first)

**EF-1 (MINOR):** test references held by two other packages, and by different other packages, with a context and refs-only.
- Assert `CONFLICTING_SCOPE` and the full candidate set.
- Kills fault R6 (`len(held[r]) == 1`) and the P4 analogues.
- The code is believed correct; these are regression tests and are not marked RED unless they fail.

**EF-3 (MINOR):** assert the exact sorted echo of a set (kills fault R4).

**EF-2 (MINOR):** non-finite floats (NaN, ±inf) in the echo are described, not passed through, so that strict JSON (`allow_nan=False`) succeeds. Test it.

**Optional nits:**
- EF-4: guide wording, "among reference refusals";
- EF-6: module docstring catalogue claim;
- EF-7: one assertion on the "not by" wording; optionally "held by alphabet and beta".

## Non-goals
- EF-5 (echo key collision) and EF-8 (recursion depth) are recorded for EKS-83.
- No CLI, observation, hooks, LCOM4, `.claude/CLAUDE.md`, pilot or contract changes.

## Acceptance criteria
- EF-1, EF-2 and EF-3 are resolved.
- Faults R6, R4 and both P4 analogues are killed, in a recorded run with exact changes and a control.
- The full suite passes.
- The guide and docstring are aligned.

## Dependencies
- Principal authorisation. Recommended before EKS-83.

## Result (2026-11-28)

**Baseline:** `08fc06ccd`; EKS files clean.

**Commits:**
- RED `4783ae728`: 4 strict-xfail EF-2 tests, plus 7 unmarked regression tests; 195 passed, 4 xfailed.
- GREEN `f83f5abfa`: `domain/briefing.py` (the EF-2 echo branch; the EF-6 docstring), `tests/test_briefing.py`, the guide; **199 passed**; architecture guards 9 passed.
- Records: this commit.

**Disposition:**

| Finding | Disposition |
|---|---|
| **EF-1** multi-holder references | **protected.** Four tests: with a context, with a path, refs-only, and references held by different other packages. Each asserts `CONFLICTING_SCOPE` and the full sorted candidate set. The code was already correct, so the tests were never marked RED. **R6 and both P4 analogues are now killed** |
| **EF-3** set echo | **protected.** The exact sorted echo `{type: set, items: [alpha, alphabet, beta]}` is asserted directly. R4 is killed |
| **EF-2** non-finite floats | **fixed.** NaN and ±inf are echoed as `{type: float, value: nan / inf / -inf}`. Strict `json.dumps(..., allow_nan=False)` succeeds; finite floats echo unchanged; the request stays `INVALID_REQUEST` |
| EF-4 guide precedence wording | **fixed.** "Among reference refusals only"; earlier checks first (example: `global` + D-99 → `MISSING_PACKAGE`) |
| EF-6 docstring catalogue claim | **fixed.** It now matches the guide |
| EF-7 wording | **assertion added** (`"D-3 held by beta, not by 'alpha'"`); no rewording (the commission's bound) |
| EF-5, EF-8 | **deferred to EKS-83** (recorded there) |

**Recorded mutation run** (scratch copy; `tests/test_briefing.py` and `tests/test_architecture.py`; all in `domain/briefing.py`; targeted, not exhaustive):

| Mutant | Exact change (before → after) | Result |
|---|---|---|
| CONTROL | none | **106 passed** |
| R6 | `if held[r] and not package.holds(r)}` → `if len(held[r]) == 1 and not package.holds(r)}` | killed (2 failed) |
| P4a | `elsewhere_holders = {k for hs in elsewhere.values() for k in hs}` → `elsewhere_holders = {hs[0] for hs in elsewhere.values()}` | killed (2) |
| P4b | the same line → `elsewhere_holders = set.intersection(*(set(hs) for hs in elsewhere.values())) if elsewhere else set()` | killed (1) |
| R4 | `sorted((_echo(v) for v in value), key=repr)` → `[_echo(v) for v in value]` | killed (1) |
| EF-2 | `if isinstance(value, float) and (value != value or value in (float("inf"), float("-inf"))):` → `if False:` | killed (4) |
| EF-7 | `parts.append(f"{ref} {where}, not by {key!r}" if key else f"{ref} {where}")` → `parts.append(f"{ref} {where}")` | killed (1) |

**Architecture impact:**
- One branch added to `_echo` and the docstring reworded. No new module, dependency or abstraction.
- The domain stays stdlib-only (`math` is not needed; `value != value` detects NaN).

**Documentation:** `developer_guide/eks_briefing/01_briefing_core.md` updated (counts 97 and 199, precedence wording, float echo, mutation record). **No administrator instructions:** no hook, setting, script or configuration changed.

**Deviations:** none. EF-7 was limited to an assertion.

**Remaining risks:**
- EF-5 and EF-8 (for EKS-83);
- the nits NF-3, NF-5, NF-6 from the EKS-88 review;
- this slice is not independently reviewed;
- the mutation run is a targeted sample.

## Independent review (2026-11-28)

`docs/eks/architecture/brainstorming/20261128-0200-eks-90-independent-review.md`: **ACCEPT** (fresh-context subagent, not human). Every disposition verified; every recorded mutant reproduced exactly; RED genuine.

**Accepted residuals (recorded, not fixed here):**
- **GF-1:** the float echo's `value` label is not asserted. The labels are correct today.
- **GF-2:** the holder order in the message is not asserted. The candidates are sorted, so there is no wrong-context risk.
- **Both** are proposed for EKS-83's RED stage.
- **GF-3:** see EKS-83.
