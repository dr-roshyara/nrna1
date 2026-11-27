# EKS-93 — EKS-92 review follow-up: exit codes at the delivery boundary, closed stdout, Markdown fidelity

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-92, `docs/eks/architecture/brainstorming/20261128-0500-eks-92-independent-review.md` (ACCEPT WITH CHANGES; KF-1 MAJOR; KF-4 MAJOR, pre-existing) · **Class:** S3 slice follow-up
**Status:** PLANNED · **NOT AUTHORISED.**
- Recorded per the End-of-Commission rule.
- Per the EKS-92 commission §9, MAJOR findings are reported and not fixed without a separate Principal decision.

## Purpose
- The exit code a caller sees matches the documented delivery contract in every case.
- A closed stdout is a boundary error, not a crash with the refusal code.
- The Markdown view never silently drops content that the JSON view carries.

## Scope (test-first)

**KF-1 (MAJOR):**
- after a write or flush failure (and after recording `output_failed`), discard the still-buffered output (e.g. redirect fd 1 to `os.devnull`, guarded), so the interpreter's shutdown flush cannot turn exit 2 into 120;
- **subprocess** tests against `/dev/full` with a small output (refusal) and a large one (briefing), asserting exit 2 and `[prepared, output_failed]`;
- correct EKS-92's real-CLI evidence line.

**KF-2:**
- `sys.stdout is None` (closed stdout) is a boundary error (exit 2) **before** the observation is recorded;
- a subprocess test with `>&-`.

**KF-4 (MAJOR, pre-existing):** the Markdown view renders described mappings (`{"type": "mapping", "entries": …}`) faithfully, for decision items and conflict and gap entries, or refuses Markdown for them. It never drops a critical extract silently.

**KF-3, KF-5:** documentation:
- the absence of `output_failed` is "consistent with, not proof of" a successful write;
- encodability, not writability, is checked;
- the stale index and guide lines.

**KF-7:** tests for the explicit flush, the refusal outcome in `output_failed`, the set branch of the surrogate check, the `ValueError` write catch, and conflict text in Markdown.

**Optional:**
- KF-6: consistent stderr when `output_failed` is unwritable;
- KF-8: respect `sys.stdout.errors`, or reword.

## Non-goals
- No EKS-84 … EKS-87.
- No hooks, `.claude/CLAUDE.md`, pilot, contract or LCOM4 changes.
- No domain or application change.

## Acceptance criteria
- KF-1, KF-2 and KF-4 resolved, with subprocess-level evidence for KF-1 and KF-2.
- KF-3, KF-5 and KF-7 resolved or recorded as deviations.
- A recorded mutation run (control, exact changes) killing N1, N2, N3, N4 and N6.
- Suite green; guide updated; an independent review.

## Dependencies
- Principal authorisation. Recommended before EKS-85.
