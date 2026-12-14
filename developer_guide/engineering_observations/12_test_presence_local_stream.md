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
| `scripts/observations/recommendation-observer.php` | the second reader (line 49; D-645 (4)): the test-presence fact for rule R2 |
| `scripts/observations/move-test-presence-stream.sh` | the one-time move, plan §3 steps 1–7, 3b and R (D-645 (1)); see "The move" |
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

## The move (once, in the main tree)
`scripts/observations/move-test-presence-stream.sh` is the executable form of plan §3 steps 1–7, 3b and R
(D-645 (1)); the tests run the same file. It is run **once**, from the main tree, under the commit hold:
```
bash <build worktree>/scripts/observations/move-test-presence-stream.sh --branch election-flow-updated --build <B>
```
| Step | What the script does | Stops (exit 3) when |
|---|---|---|
| 1 | checks the branch, no other worktree on it, no merge/rebase/cherry-pick/revert; adds the local folder and the old path to `.git/info/exclude`; records H1 | a C2 path changed between `merge-base(B, H1)` and H1 |
| 2 | builds C2 in a **private index**: H1's tree, the allowlist from B, the old path removed; `commit-tree -p H1` | — |
| 3 | records the old file's SHA-256 and size, **copies** it to the new path | the copy differs (then: back to step 1) |
| 3b | checks no staged, uncommitted or untracked work on a C2 path, and no staged old path | any is found (their work untouched) |
| 4 | (a) moves the old file aside; (b) publishes C2 by compare-and-swap; (c) `git read-tree -m -u H1 C2` | git refuses (c): ref rolled back, aside file put back |
| R | if the old path was re-created while the log was aside: rename out, journalled byte-checked append, put back with `ln` (never overwrites), late-write check | the old path is re-created three times; any byte check fails |
| 5 | appends the aside lines beyond the copy to the new path, checks every line is there, removes the aside file | a check fails (both files kept) |
| 6 | C2 is exactly the allowlist plus the old path's deletion; no later commit changed C2's paths; index and tree equal C2; the old path untracked and absent; no log lines swept into history | any check fails |
| 7 | writes C2's own observation line (`H1..C2`) and removes the old-path exclude entry | not exactly one line names C2 |

Test-only injection points (`PB456_INJECT_<point>`) run only when `PB456_TEST_INJECTION=1`; the real move sets neither.
If the script stops, it prints the state (branch, H1, C2, every stream file with its line count). **Nothing is
deleted and history is never rewritten**; correction is forward only, under authorisation.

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
| T15 | `commit` is the range's right end; the default range names HEAD; step 7 names C2 after HEAD moved on |
| T16 | `recommendation-observer.php` assembles the test-presence fact from the new path |
| T3, T10, T11 | the move from today's state: the old path untracked and absent; the new path begins with the commit-once and the pre-move lines; every line exactly once |
| T13 (i)–(viii-c) | the move under concurrent commits: refusals and retries; late hook writes; foreign staged files and `commit -a`; work on C2 paths (3b stops, 4 (c) refuses); a re-created old path; recovery R with a second commit, a late write and interruptions |
| T14 | the ignore precedes the copy: `git add -A` never stages the new path |

**The move fixture** puts the four scripts and `.gitignore` at the authorised base (`8fb968dc8`), commits the seed
log (the commit-once), lets two commits append interim lines through the real hook, and builds B off-branch with
this checkout's versions, the move script and an added guide. Concurrent work is injected at named points.

**Planted faults** (`PB456_FAULT=PF-n`, applied to the fixture's copy only; each mutation asserts its target exists):
PF-1 tracking restored → T1, T3 · PF-2 `2>/dev/null` restored → T4 · PF-3 hook stages the stream → T7 ·
PF-4 hook exits non-zero → T5 stays green · PF-5 option (b) → T8 (not T9: without local lines (b) loses nothing on a merge) ·
PF-6 write result ignored → T4 · PF-7 aside file removed before step 5 → T11 (step 5's own check stops the move) ·
PF-8 no reconciliation → T13 (ii), (iv) · PF-9 new path overwritten by a fresh copy → T13 (iv) ·
PF-10 C2 from the shared index → T13 (iii) · PF-11 no exclude at step 1 → T14 · PF-12 reset + checkout instead of
`read-tree -m -u` → T13 (vi) · PF-13 `commit` from HEAD → T15 · PF-14 unconditional put-back → T13 (viii) ·
PF-15 R puts back with `mv` → T13 (viii-b) · PF-16 resume without the journal check → T13 (viii-c) (R3's byte
check stops the move) · PF-17 no R6 → T13 (viii-b).

## Pitfalls
- **Still hidden (out of scope, recorded):** the hook's second step runs
  `php scripts/observations/observe.php --source=commit … 2>/dev/null || true`. It only displays advisories and
  writes no stream; its failures stay hidden.
- Never re-add the old path to `.gitignore`: an ignored file at a path history tracks is silently overwritten
  on checkout (plan F-10 (A)).
- **Recovery leftovers are kept on purpose:** `local/R-<n>.jsonl.merged` and its `.meta` stay after a recovery R;
  their lines are already in the stream.
- **Accepted residuals of recovery R (D-648 (1); RV-20261214-17 F-01, F-02, F-09).** None ran in the real move
  (attempt 1, no R), nothing is ever deleted, and the script refuses to run once the move is done. After a crash
  at one of these instants, a restart does **not** finish the job by itself:
  - **a crash after R1, before R2** (Rn exists, no journal): a restart sees no journal and the old path absent,
    goes straight to R5 and puts A back **without merging Rn**. The move can then finish with "done" while Rn's
    lines sit outside the stream in `local/R-<n>.jsonl`. They must be appended by hand.
  - **a crash after R5, before or during R6** (A back in place, only `.merged` files left): the restart check
    needs a journal, an unmerged `R-*.jsonl` or the aside file, so it does **not** re-run R6. Late bytes stay in
    the `.merged` file, beyond the size its `.meta` records.
  - **R6's duplicate:** R6 appends the late bytes and then records the new size. A crash between those two steps
    duplicates the late bytes only if **a later run of R** reaches R6 again; a plain restart does not (above),
    so the likelier result is that the bytes stay unmerged.
  - **R2's two reads:** the journal reads Rn's hash and its size separately. A late write between the two reads
    makes them disagree; R3's byte check then stops, and every restart truncates and redoes R3 against the same
    journal, so the script **stops permanently** and needs manual correction (fail-closed, no loss).
  - **a crash inside R5, between `ln A O` and `rm A`, with `.merged` files present** (D-649 (2); N-2): A and the
    old path are the same file and the old path is still tracked, so a restart resumes R, R1 takes the old path
    for a new write, and R3 appends A's whole content to A: **every set-aside line is duplicated** (never lost).
- The journal records Rn's size as well as its hash, so R3 appends exactly the journalled bytes even if a late
  write grows Rn after R2 (R6 then carries the rest).
- The local stream is **per working tree**: each worktree writes its own `local/test-presence.jsonl`
  (only commits made in that worktree; merges run `post-merge`, not `post-commit`). It is not backed up by git.

## Traceability
PBDIGIT-456 · plan Rev 2.2 (`3385c45ec`; Rev 2.1 `f9fead4c6` accepted) · D-586, D-603 (1), D-613 (1)–(3),
D-617 (3), D-627 (2), D-632 (4), D-636, D-640, D-643, **D-644** (Build Authorisation), **D-645** (the move script,
the second reader) · build branch `platform/pbdigit456-hook`: RED `74dbed4f6` → GREEN `acab41401`;
RED `c57b4a768` → GREEN `a56dfbd14`.
