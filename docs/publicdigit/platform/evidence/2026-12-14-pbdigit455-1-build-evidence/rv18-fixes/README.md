# PBDIGIT-455 slice 455-1: RV-20261214-18 fixes (D-656)

Paths are redacted (`<repo>`, `<build-worktree>`, `<scratch-worktree>`, `<scratch>`, `~`).

| Commit (`platform/pbdigit455-1`) | What |
|---|---|
| `c43855783` | the guide 04 index row (D-653 (2)) |
| `4d3411eb7` | **RED** for F-01: 14 failures on behaviour (`01-…`): 13 process cases and the shell case. The 7 path-name queries and the 7 earlier tests pass |
| `7dd25bcd6` | **GREEN**: 42/42 with the parser test (`02-…`) |
| `dcbf00e27` | guide corrections: F-01 limit, F-02, F-03, F-05 (a) and (b) |

| File | Content |
|---|---|
| `03-…`, `pf/` | planted faults on F-01, in the real `.claude/scripts/publicdigit-todo-sync.php` and `.sh`, run in a **scratch worktree** at `7dd25bcd6` (F-04 not repeated). The unplanted control passes. Each of 8 plants is caught, with its line: `shell_exec cat`, `exec head`, `system grep`, `passthru tail`, `proc_open cat`, backticks, `$git('show HEAD:app/…')`, and a shell `git show`. Each was reverted with the tree checked clean. A first attempt wrote no output (its output folder was missing); it was re-run in full |
| `04-…` | `tests/Unit/Tooling/` 70/70 |
| `05-…`, `05b` | the Architecture suite by test name, `56d9c0e11` (the head run behind `../07-…`) against `7dd25bcd6`: only the 21 new tests differ, all passing; 72 pre-existing errors unchanged |
| `scripts/pf-f01.sh` | the planting script, re-runnable |

**Disclosed:**
- **The git-wrapper rule** catches a call through any function or variable whose name contains `git` (the tooling's `$git(...)`). That is one step beyond the reviewer's list, so that `git show` through the tooling's real helper is covered. A reader with another name, or a path from a variable or constant, is not seen; guide 04 states this limit.
- **The scratch worktree** remains under the session scratch directory; removing it is the Principal's call. It is not the build worktree.
