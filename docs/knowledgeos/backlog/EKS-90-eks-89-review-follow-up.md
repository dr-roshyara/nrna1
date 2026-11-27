# EKS-90 — EKS-89 review follow-up: multi-holder reference test, echo determinism and JSON strictness

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-89, `docs/eks/architecture/brainstorming/20261128-0100-eks-89-independent-review.md` (ACCEPT WITH CHANGES; no blocker or major) · **Class:** S3 slice follow-up
**Status:** **IN PROGRESS: AUTHORISED** 2026-11-28 by the Principal ("Authorise EKS-90"; "Principal DDD Architect Commission — Authorise EKS-90"). EKS-83 remains NOT AUTHORISED.
- **Stage A (RED):** committed.
- *Superseded:* PLANNED, not authorised.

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
