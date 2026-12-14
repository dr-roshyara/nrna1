# PBDIGIT-456 build evidence (D-644 (5), D-645, D-646)

Separate from C2 (D-645 (2)). Personal and temporary paths are redacted (`<repo>`, `<build-worktree>`, `<scratch>`, `<fixture>`, `~`).

| Commit | What |
|---|---|
| `74dbed4f6` | RED: hook, observer, reader (T1–T9, T12, T15): 8 failing for the intended reason, 6 controls |
| `acab41401` | GREEN: observer, wrapper, reader, `.gitignore`: 14/14 |
| `1c8c79348` | guides 12, 00_index, 02, 04, frontend/01 |
| `c57b4a768` | RED: the move (T3, T10, T11, T13 (i)–(viii-c), T14, T15 step 7) and T16, against a **no-op stub** of the move script: 17 failing (15 behavioural assertions, 2 git-helper errors because no C2 existed) and 3 warnings (see `13-…`, `05b-…`) |
| `a56dfbd14` | GREEN: the move script (D-645 (1)), `recommendation-observer.php` line 49 (D-645 (4)): 31/31 |
| `b2ed7b66b` | **B**: guide 12 completed, `eks_briefing/02` line 194 (D-645 (5)); the 13 §4 files exactly |
| `a7e806b40` | **C2**, on `election-flow-updated`, parent H1 `2628228d7`, published by the move script (exit 0, attempt 1) |

| File | Content |
|---|---|
| `01-red-hook-first-run-false-red.txt` | the first RED run that executed, **not valid**: T15's two tests read the stream path without `OBS_DIR`, so they failed on "file does not exist", not on the `commit` field (9 failures). Corrected in `02` (8 failures; T15 default is a control). An earlier run stopped on a PHP fatal error (test helpers named like PHPUnit's final methods); its output was not kept. Kept for disclosure; see `13-…` H-0a, H-0b |
| `02-red-hook-74dbed4f6.txt` | the valid RED of the hook part |
| `03-green-hook-acab41401.txt` | GREEN of the hook part |
| `04-planted-faults-hook.txt` | PF-1 … PF-6, PF-13 at `acab41401` |
| `05-red-move-c57b4a768.txt` | RED of the move part (stub) |
| `05b-red-move-c57b4a768-warnings.txt` | the same RED re-run with `--display-warnings` (D-648 (3)): the 3 warnings' source |
| `06-green-final-b2ed7b66b.txt` | GREEN at B: 31/31, 857 assertions |
| `07-planted-faults-final.txt`, `pf-runs/` | PF-1 … PF-17 at B: the failing tests per fault; full runs |
| `08-…`, `09-…` | regression: `tests/Unit/Tooling/` 56/56; observation units 34/34 |
| `10-probe-commit-real-hooks.txt` | the first probe commit's output: it shows **only the pre-commit gate's output**, not `git status`, the observer's line or the commit id (RV-20261214-17 F-04) |
| `10b-probe-commit-real-hooks-with-status.txt` | the probe re-run (D-648 (3)): build worktree, detached at the main tree's HEAD (containing C2), real hooks; `git status` empty before and after, the observer's line naming the probe commit `144171e9d`, the stream grows by one line and stays ignored |
| `11-move-run.txt` | the move in the main tree: command, output, C2's message |
| `12-post-move-verify.sh`, `.out` | step 6 (i)–(v) and step 7 re-checked after the fact (read-only, re-runnable). Extended for D-648 (3) (F-07): the old path absent, (iii), later authorised changes to C2 paths, and the interim lines (one per first-parent non-merge commit from the commit-once to H1), with the stated limit. The first version and its output are at `ac156579b` |
| `13-test-corrections-before-after.md`, `13a-…diff`, `13b-…diff` | every test correction, before and after (D-648 (3), F-08): reconstructed exactly from the RED→GREEN diffs; corrections made before a RED commit are marked declared only |

**Disclosed for the build review (D-646):** the move script was drafted before its tests (the RED commit carries a stub);
R6 can duplicate (never lose) late bytes if a crash falls between its append and its size record. Also: PF-5 is caught by
T8, not T9 (nor T10: RV-20261214-17 F-05); PF-7 and PF-16 are caught by the script's own guards stopping the move, not by a loss.
T13 (iii) injects the foreign `commit -a` at `STEP4C_AFTER`, after step 4, not "during steps 1–4" as §5 says (F-06).

**Rulings on RV-20261214-17 (D-648):** F-01, F-02 and F-09 accepted residuals; guide 12 corrected in `4c442fe07`.
F-03 accepted as a recorded deviation. F-04, F-07 and F-08 answered by `10b`, `12` and `13` above. F-05 and F-06 are corrected in
the plan's §22.
