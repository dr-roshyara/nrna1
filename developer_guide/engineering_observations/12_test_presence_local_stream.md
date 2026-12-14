# 12 — The local test-presence stream (PBDIGIT-456)

## Purpose
After any commit, the working tree is exactly as clean as it was before it (D-586). The post-commit
hook still records one test-presence observation per commit, but into a **local file that git never
tracks**, and a failed write is now **visible** instead of silently swallowed (D-303 (1)).

Before this slice the hook appended to the **tracked** file
`engineering/verification/observations/test-presence.jsonl`, so every commit left a modified file behind:
`git commit -a` or `git add -A` would sweep observation lines into unrelated commits, and two branches
could conflict on the file.

## Where it fits
Engineering observation tooling (guides 02 and 04), run by the shared git hooks:

```
.husky/post-commit                                   (unchanged: `bash … || true`)
  └─ scripts/observations/git-hooks/post-commit      (the hook body: reports failures, never blocks)
       └─ scripts/observations/test-presence-observer.php HEAD~1..HEAD
            └─ engineering/verification/observations/local/test-presence.jsonl   (ignored, never tracked)
scripts/observations/dashboard-renderer.php          (the reader: counts the local stream)
```

## Key files
| File | Role |
|---|---|
| `scripts/observations/test-presence-observer.php` | writes the local stream; `commit` from the range's right end; exit 1 on a failed write |
| `scripts/observations/git-hooks/post-commit` | runs the observer; on a non-zero exit prints one line to stderr; always `exit 0` |
| `.husky/post-commit` | **unchanged** (`|| true` changes only the exit code, it does not silence stderr) |
| `scripts/observations/dashboard-renderer.php` | reads `local/test-presence.jsonl`; tolerates a missing file (fresh clone) |
| `.gitignore` | `/engineering/verification/observations/local/`, beside the `briefing.jsonl` precedent |
| `tests/Unit/Tooling/PostCommitHookTest.php` | the hermetic tests (T-ids of the plan) |

## Design decisions
- **Option (b2): a new, never-tracked path** — not untracking the old path in place (option (b)). An
  ignored file at a path that history tracks is **silently overwritten** when an old commit is checked
  out, and deleted when switching back; a path that no commit ever tracked is never touched by checkout
  or merge (plan F-10; the planted fault PF-5 shows the loss). Plan `docs/plans/20261214-0954-pbdigit456-post-commit-tracked-write-plan.md` Rev 2.1, accepted **D-644 (2)**.
- **The hook body and the observer are shared configuration:** both changed only as plan §4 allows,
  with the Principal's explicit approval (**D-603 (1)**, **D-613 (1)**, **D-617 (3)**, **D-644 (3)**).
- **The commit-once:** the lines accumulated at the old path were committed once in `7823b93ac`
  (2,870 lines; **D-627 (2)**). That is the stream's history; from the move on it is local.
- **The move is guarded mechanically** (D-632 (4), D-636, D-640 (1), D-643 (1)): plan §3 steps 1–7, 3b and R.

## How it works
**The observer** (`test-presence-observer.php`):
```php
// The range's right end names the observed commit ("A..B" and "A...B" → B; no range → HEAD).
$end = str_contains($range, '..') ? ltrim(substr($range, strrpos($range, '..') + 2), '.') : '';
$end = $end === '' ? 'HEAD' : $end;
…
$dir = $obsDir ?: __DIR__ . '/../../engineering/verification/observations/local';
…
if ((is_dir($dir) || @mkdir($dir, 0777, true) || is_dir($dir))
    && @file_put_contents($dir . '/test-presence.jsonl', json_encode($snapshot, JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND) !== false) {
    echo "observation appended → {$display}\n";
    exit(0);
}
fwrite(STDERR, "test-presence observation FAILED: cannot write {$display}\n");
exit(1);
```
`OBS_DIR` still overrides the output directory (the file is `$OBS_DIR/test-presence.jsonl`).

**The hook body** passes the observer's stdout through, captures its stderr, and on failure prints one line:
```bash
err=$( { php scripts/observations/test-presence-observer.php HEAD~1..HEAD 2>&1 1>&3 3>&-; } 3>&1 ); rc=$?
if [ "$rc" -ne 0 ]; then
  echo "post-commit observation FAILED (exit $rc): $(printf '%s\n' "$err" | grep -v '^[[:space:]]*$' | tail -n 1)" >&2
fi
```
The commit itself is never blocked (a post-commit hook cannot block one; the script still ends `exit 0`).

## How to use
- Nothing changes in daily work: commit as usual; the line lands in `…/observations/local/test-presence.jsonl`.
- **A fresh clone has no local stream.** The dashboard reports "no snapshots yet" until the first commit.
- **Another worktree or clone that still has lines at the old path** (its copy of
  `engineering/verification/observations/test-presence.jsonl` is modified): merging the untracking commit is
  **refused** ("would be overwritten"). That is not a loss. The procedure (tested as T12):
  1. append the old-path lines beyond history to the new path:
     the lines after `git show HEAD:engineering/verification/observations/test-presence.jsonl`, appended to
     `engineering/verification/observations/local/test-presence.jsonl`;
  2. discard the old-path change: `git checkout -- engineering/verification/observations/test-presence.jsonl`;
  3. merge.
- Checking out a commit from before the untracking re-creates the old path from history; switching back
  removes it again. The local stream is untouched (T8).

## Testing
`vendor/bin/phpunit tests/Unit/Tooling/PostCommitHookTest.php` — **in a worktree, never the main tree.**
Each test builds a temporary repository with copies of `.husky/post-commit`, `scripts/observations/` and
`.gitignore`, a tracked seed stream at the old path, fixed dates, and `core.hooksPath` pointing at a shim that
runs `.husky/post-commit` as husky does (`sh -e`).

| Test | Shows |
|---|---|
| T1 | a clean tree stays clean after a commit |
| T2 | one more line at the new path per commit |
| T3 | the new path is ignored and was never tracked |
| T4 | a write failure is visible (the stream path made a directory); the observer exits 1 |
| T5 | a failure never aborts the commit |
| T6 | the reader tolerates a missing stream; the dashboard counts the new path |
| T7 | the hook stages nothing and creates no commit |
| T8 | checkout of a pre-untracking commit and back leaves the stream byte-for-byte unchanged |
| T9 | a worktree without local lines merges the untracking |
| T12 | a worktree with local lines: refused merge, then the procedure above keeps every line |
| T15 | `commit` is the range's right end; the default range names HEAD |

**Planted faults** (`PB456_FAULT=PF-n`, applied to the fixture's copy only; each mutation asserts its target exists):
PF-1 tracking restored → T1, T3 · PF-2 `2>/dev/null` restored → T4 · PF-3 hook stages the stream → T7 ·
PF-4 hook exits non-zero → T5 stays green · PF-5 option (b) → T8 · PF-6 write result ignored → T4 ·
PF-13 `commit` from HEAD → T15.

## Pitfalls
- **Still hidden (out of scope, recorded):** the hook's second step runs
  `php scripts/observations/observe.php --source=commit … 2>/dev/null || true`. It only displays advisories and
  writes no stream; its failures stay hidden.
- Never re-add the old path to `.gitignore`: an ignored file at a path history tracks is silently overwritten
  on checkout (plan F-10 (A)).
- The local stream is **per working tree**: each worktree writes its own `local/test-presence.jsonl`
  (only commits made in that worktree; merges run `post-merge`, not `post-commit`). It is not backed up by git.

## Traceability
PBDIGIT-456 · plan Rev 2.1 (`f9fead4c6`) · D-586, D-603 (1), D-613 (1)–(3), D-617 (3), D-627 (2), D-632 (4),
D-636, D-640, D-643, **D-644** (Build Authorisation) · RED `74dbed4f6`, GREEN `acab41401` (build branch
`platform/pbdigit456-hook`).
