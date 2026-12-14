# PBDIGIT-455 plan checks (filed 2026-12-14 at PDGE's request, for the RV-20261214-13 re-check)

Run: `python3 -I run-plan-checks.py <repository root>` (exit 0 = every check matches its pinned result). Self-test of the runner: `python3 -I runner_selftest.py`.

| File | What | Original (scratch) SHA-256 | Notes |
|---|---|---|---|
| `rv12_check.py` | RV-20261214-12 check (Rev 4.4 of 455, Rev 1.5 of 456); reads **both** plans | — | byte-identical to the copy in `../2026-12-14-pbdigit456-plan-checks/`; two by-design failures pinned, causes in the 456 plan §15 |
| `d623_check.py` | D-623 (1)–(4) check, 455 Rev 4.4 (RED 14 → GREEN at the time) | `73c34e8e35d155ecef1cb502a883f1cf3017b7eb4cab8a12db90127752d8f1d6` | passes on Rev 4.5 |
| `rev45_check.py` | RV-20261214-13 S2, D-632 (2), (3), D-633 check, 455 Rev 4.5 (RED 23 → GREEN) | `09c9ec8f86659f3aac89636251a14b9ab4640073d327cb2d52d8ee28b4dcc66d` | passes on 4.5; from Rev 4.6 three revision-specific failures pinned (its status line, the 456 plan reference twice) |
| `rev46_check.py` | RV-20261214-14 S2, D-636 (3) check, 455 Rev 4.6 (RED 16 → GREEN) | — (written in this folder) | passes on 4.6; from Rev 4.7 two revision-specific failures pinned (its status line, the 456 plan reference) |
| `rev47_check.py` | RV-20261214-15 S3, D-640 (4) (b) check, 455 Rev 4.7 (RED 8 → GREEN) | — (written in this folder) | passes on 4.7; from Rev 4.8 two revision-specific failures pinned (its status line, the 456 plan reference) |
| `rev48_check.py` | RV-20261214-16 R16-03 (S2) check, 455 Rev 4.8 (RED 12 → GREEN); stale-line assertions scoped to the whole file | — (written in this folder) | passes |
| `rev48-runner-red.out`, `rev48-runner-green.out` | the runner's output before and after the Rev 4.8 edits (D-643 (2): PDGE verifies) | — | evidence |
| `run-plan-checks.py`, `runner_selftest.py` | the fail-closed runner and its self-test | — | byte-identical to the 456 folder's (456 plan §15, R13-05) |

**Differences from the originals:** only the repository path, replaced by `__REPO__` (one line in each); the assertions are byte-identical.

**Not available:** the checks written for 455 Rev 4.2 (RV-20261214-10) and Rev 4.3 (D-621) were kept only in a session scratch folder that no longer holds them. They cannot be filed; their results are recorded in the plan's revision sections (§22, §23) and in the commits that carried those revisions.
