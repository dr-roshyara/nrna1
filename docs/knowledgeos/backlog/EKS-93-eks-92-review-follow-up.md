# EKS-93 — EKS-92 review follow-up: exit codes at the delivery boundary, closed stdout, Markdown fidelity

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-92, `docs/eks/architecture/brainstorming/20261128-0500-eks-92-independent-review.md` (ACCEPT WITH CHANGES; KF-1 MAJOR; KF-4 MAJOR, pre-existing) · **Class:** S3 slice follow-up
**Status:** **IN PROGRESS: AUTHORISED** 2026-11-28 by the Principal ("Authorise EKS-93"; "Principal DDD Architect Commission — AUTHORISE EKS-93"). EKS-84 … EKS-87 remain NOT AUTHORISED.
- **Stage B (RED):** committed.
- **Stop rule (the Principal):** after EKS-93, minor findings and nits become recorded risks. Only a new MAJOR or BLOCKER on this boundary stops the line.
- *Superseded:* PLANNED, not authorised.

**Baseline:** `1294c7cf9`. EKS files clean; one unrelated file is modified by another session.

**Risk tier (`npm run engineering-path:classify`): R1 (EP-01-Light).**
- **Paths assessed:** `adapters/{briefing_cli,briefing_output}.py`, `tests/test_cli_briefing.py` (R1); guides `00_index.md`, `02_cli_and_observation.md` (R0).

**Decisions stated at RED:**
1. **KF-1:** after a failed write or flush, and after `output_failed` is recorded, fd 1 is pointed at `os.devnull` (Python's documented recipe), guarded for streams without a file descriptor. The interpreter's shutdown flush then cannot fail again and turn exit 2 into 120. **Verified with real subprocesses against `/dev/full`** (small refusal, small briefing, large briefing); skipped where `/dev/full` does not exist (non-Linux is not verified).
2. **KF-2:** `sys.stdout is None` (closed stdout) is detected **before** anything is recorded: exit 2, a message, no observation. The log is not a channel for reporting this failure, and nothing is over-claimed.
3. **KF-4:** the Markdown view reads described mappings through a display view: string keys as they are, other keys as `1 (int)`. The id, provenance and extract render correctly. Markdown stays a selected-field view; **JSON stays canonical** (unchanged).
4. **KF-8:** the encodability check uses the stdout's own `errors` mode: a caller who chose `ascii:replace` chose lossy output.

**RED composition:**
- **7 strict-xfail defect tests:**
  - KF-1 ×2 (real subprocess, small refusal and small briefing to `/dev/full`);
  - KF-2 (real subprocess, closed fd 1);
  - KF-4 ×2 (a decision and a conflict with a non-string key);
  - KF-6 (stderr claim);
  - KF-8.
- **6 regression tests:**
  - a large briefing to `/dev/full` (already exit 2);
  - a successful subprocess run;
  - JSON unchanged;
  - ordinary conflict text in Markdown (N6);
  - a surrogate inside a YAML set (N3);
  - a closed-stream `ValueError` (N4).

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
