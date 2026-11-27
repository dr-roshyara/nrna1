# EKS-93 — EKS-92 review follow-up: exit codes at the delivery boundary, closed stdout, Markdown fidelity

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-92, `docs/eks/architecture/brainstorming/20261128-0500-eks-92-independent-review.md` (ACCEPT WITH CHANGES; KF-1 MAJOR; KF-4 MAJOR, pre-existing) · **Class:** S3 slice follow-up
**Status:** **DONE · independent review: ACCEPT WITH CHANGES** (`20261128-0600-eks-93-independent-review.md`; **LF-1 MAJOR**: Markdown display-view spoofing introduced by this slice → EKS-94, NOT authorised; LF-2…LF-4 recorded as R-93e…g; LF-5, LF-6 nits). Principal acceptance pending. *Superseded:* DONE (pending independent review and Principal acceptance) · RED `67fbadcb1` → GREEN `66a389beb` (+ a guide-wording correction, see Deviations). *Superseded:* IN PROGRESS: AUTHORISED 2026-11-28 by the Principal ("Authorise EKS-93"; "Principal DDD Architect Commission — AUTHORISE EKS-93"). EKS-84 … EKS-87 remain NOT AUTHORISED.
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

## Outcome (Stage C–D evidence)

**Suite:** 277 passed (74 command tests, 101 briefing tests, the rest of the package); architecture guards 9 passed.

**Real CLI (`npm run eks:briefing`, observations to `/tmp`):**
- a small refusal to `/dev/full`: exit **2**, no "Exception ignored", log `[prepared, output_failed]`;
- a large briefing to `/dev/full`: exit 2;
- closed stdout (`>&-`): exit 2, "error: standard output is closed or unavailable", nothing recorded.

**Recorded mutation run.** Control: unmutated, 184 tests (`test_cli_briefing.py`, `test_briefing.py`, `test_architecture.py`) passed. Each mutant was applied to a scratch copy. **10/10 killed:**

| # | Change | Killed by |
|---|---|---|
| Y1 | `_discard_buffered_stdout()` call removed | 2 |
| Y2 | `_discard_buffered_stdout` body → `return` | 2 |
| Y3 | `sys.stdout is None` check removed | 1 |
| Y4 | `errors` forced to `"strict"` (KF-8) | 1 |
| Y5 | `_view` returns its input (KF-4) | 2 |
| Y6 | non-text-key note removed | 1 |
| Y7 | stderr claims `output_failed` unconditionally (KF-6) | 1 |
| Y8 | `flush()` removed (N1) | 2 |
| Y9 | `output_failed` outcome always `briefing` (N2) | 1 |
| Y10 | `ValueError` no longer caught at write (N4) | 1 |

N3 (set surrogate) and N6 (conflict text) are guarded by regression tests that already passed at RED. They were not re-mutated in this run (EKS-92's run covered the set branch: see the EKS-92 story).

**Resolution per finding:**
- **KF-1:** resolved (Y1, Y2; subprocess tests).
- **KF-2:** resolved (Y3; subprocess test).
- **KF-3:** resolved in guide 02: "consistent with, not proof of"; encodability, not writability, is checked.
- **KF-4:** resolved for the rendered content (Y5, Y6); JSON unchanged. *Narrowed after review (LF-4):* only decision and conflict paths are mutation-tested. **LF-1:** the display view itself can be spoofed (→ EKS-94).
- **KF-5:** resolved: `package_sources` row, `masked-relative:`, index line 12, counts, commits.
- **KF-6:** resolved (Y7).
- **KF-7:** resolved (Y8–Y10; N3, N6 regression tests).
- **KF-8:** resolved (Y4).

**Deviations (disclosed):**
- One assertion was **added at GREEN** to the KF-4 decision test: the note "non-text keys (see the JSON output): 1 (int)". The behaviour it checks was designed at GREEN, so it was not RED-first.
- **The GREEN commit contained a guide wording that broke an existing doc guard** (`test_guide_index_does_not_claim_every_call_is_recorded`: 276/277). My pipeline masked the failure, because `| tail -1` always succeeds. The wording was corrected (the guard was not changed) in the records commit; 277 passed afterwards.

**Residual risks (added after the review):**
- **R-93e (LF-2):** a caller-chosen non-strict error mode can alter extracts or make the JSON invalid at exit 0.
- **R-93f (LF-3):** when stderr shares the failed sink, the exit code is still 120; the log stays truthful.
- **R-93g (LF-4):** no mutation coverage of the display view for provenance, gap and by-reference items.

**Residual risks:**
- **R-93a:** `/dev/full` behaviour is verified on Linux only; the tests skip elsewhere.
- **R-93b:** a partial write may reach the reader before `output_failed` is recorded. It is documented, not prevented.
- **R-93c:** recording and output are not transactional: a kill between them leaves `prepared` with no output. Documented.
- **R-93d:** after `os.dup2` to devnull, anything later written to stdout in the same process is discarded. The command returns immediately, so nothing is written.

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
