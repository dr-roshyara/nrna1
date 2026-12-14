# PBDIGIT-456 build evidence (D-644 (5), D-645, D-646)

Separate from C2 (D-645 (2)). Personal and temporary paths are redacted (`<repo>`, `<build-worktree>`, `<scratch>`, `<fixture>`, `~`).

| Commit | What |
|---|---|
| `74dbed4f6` | RED: hook, observer, reader (T1–T9, T12, T15): 8 failing for the intended reason, 6 controls |
| `acab41401` | GREEN: observer, wrapper, reader, `.gitignore`: 14/14 |
| `1c8c79348` | guides 12, 00_index, 02, 04, frontend/01 |
| `c57b4a768` | RED: the move (T3, T10, T11, T13 (i)–(viii-c), T14, T15 step 7) and T16, against a **no-op stub** of the move script: 17 failing on behaviour |
| `a56dfbd14` | GREEN: the move script (D-645 (1)), `recommendation-observer.php` line 49 (D-645 (4)): 31/31 |
| `b2ed7b66b` | **B**: guide 12 completed, `eks_briefing/02` line 194 (D-645 (5)); the 13 §4 files exactly |
| `a7e806b40` | **C2**, on `election-flow-updated`, parent H1 `2628228d7`, published by the move script (exit 0, attempt 1) |

| File | Content |
|---|---|
| `01-red-hook-first-run-false-red.txt` | the first RED run, **not valid** (a test helper collided with a PHPUnit final method); kept for disclosure |
| `02-red-hook-74dbed4f6.txt` | the valid RED of the hook part |
| `03-green-hook-acab41401.txt` | GREEN of the hook part |
| `04-planted-faults-hook.txt` | PF-1 … PF-6, PF-13 at `acab41401` |
| `05-red-move-c57b4a768.txt` | RED of the move part (stub) |
| `06-green-final-b2ed7b66b.txt` | GREEN at B: 31/31, 857 assertions |
| `07-planted-faults-final.txt`, `pf-runs/` | PF-1 … PF-17 at B: the failing tests per fault; full runs |
| `08-…`, `09-…` | regression: `tests/Unit/Tooling/` 56/56; observation units 34/34 |
| `10-probe-commit-real-hooks.txt` | one commit through the real hooks on a detached HEAD of the build worktree: `git status` empty before and after |
| `11-move-run.txt` | the move in the main tree: command, output, C2's message |
| `12-post-move-verify.sh`, `.out` | step 6 (i)–(v) and step 7 re-checked after the fact (read-only, re-runnable) |

**Disclosed for the build review (D-646):** the move script was drafted before its tests (the RED commit carries a stub);
R6 can duplicate (never lose) late bytes if a crash falls between its append and its size record. Also: PF-5 is caught by
T8, not T9; PF-7 and PF-16 are caught by the script's own guards stopping the move, not by a loss.
