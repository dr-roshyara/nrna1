# PBDIGIT-446 C-0: Git hook safety verification for the local merge (read-only)

- **Object:** the Principal's reviewer's assessment of the C-0 merge preflight (2026-12-10, third) and its instruction "C-0: final Git hook safety verification". The Principal asked to read, analyse and document it.
- **Placement:** with the slice's reviews. It is not the EKS business strategy (another lane), which is not touched.
- **The verification was read-only.** `git status --porcelain` was byte-identical before and after (88 entries). This record was written afterwards.

## 1. Response to the assessment
- **Agree:** avoiding side effects is not the same as proving a control may be bypassed. The hooks must be read, not inferred from their names. Other sessions' uncommitted work is protected data. Use a two-parent merge, with no rebase. Keep the evidence files. The guide wording belongs to C-1. C-1 needs its own plan and GO.
- **Correction to my own preflight (`2026-12-10-pbdigit446-c0-merge-preflight.md` §2.2):**
  - I wrote "49 files, all new". In fact **48 are added and 1 is modified**: `docs/knowledge/schema/bounded-contexts.yaml`, an existing file that gains the `communication` entry.
  - It is **clean** in the main tree, so there is no conflict and no risk to other sessions.
- **Current state (differs from the assessment's numbers; expected):**

  | Item | Commit |
  |---|---|
  | Target `election-flow-updated` | `9734e85d3` (my preflight-record commit; this record adds one more) |
  | Source `communication/pbdigit446-c0` | `21876577d` |
  | Merge base | `79879b283` |
  | Trial merge tree | `2c1bac119…`, clean (earlier `a2462e9df` predates the record commit) |

  The source worktree is clean (0 entries). The main tree has 88 entries, **0 staged**.

## 2. Hook inventory (read from the files)
`core.hooksPath = .husky/_` (in `.git/config`), so `.git/hooks` holds no active hooks. Every `.husky/_/<hook>` is a husky stub: `.husky/_/h` runs `.husky/<hook>` **only if that file exists**, and exits 0 otherwise. The scripts that exist:

| Hook | Runs on | Does | Blocking? |
|---|---|---|---|
| `.husky/pre-commit` | `git commit` | `npx lint-staged --allow-empty --no-stash … \|\| true`, then `exit 0`. lint-staged: warns on raw `<button>` in staged `*.vue`; `eslint --fix` on staged `*.js`/`*.ts` | **No** (always exit 0). The merge contains no `.vue`, `.js` or `.ts` file |
| `.husky/post-commit` | `git commit` | `bash scripts/observations/git-hooks/post-commit \|\| true`: appends one test-presence line (`HEAD~1..HEAD`); runs `observe.php` on added or modified `app/**/*.php` | **No**: "advisory: never blocks". Observational. The merge adds no `app/*.php` (only a README) |
| `.husky/pre-push` | `git push` | the design governance gate (`scripts/verify.sh`) | Blocking, but **not relevant**: no push |
| `pre-merge-commit`, `prepare-commit-msg`, `commit-msg`, `post-merge`, `post-checkout`, … | — | **no script exists**, so the stub exits 0 | — |

**The Claude Code Stop hook is not a Git hook** (`.claude/settings.json` → `.claude/scripts/development-status-sync.sh`). It runs at the end of every assistant turn, whatever Git operation happens. It rewrites **only** the block between `<!-- AUTO-STATUS:BEGIN -->` and `<!-- AUTO-STATUS:END -->` (lines 47–60; `development-status-sync.php` header and lines 22–23). The current uncommitted change to `DEVELOPMENT-STATUS.md` is **one hunk, `@@ -55,5 +55,5 @@`, inside that block**, so it is the hook's own output, not another session's manual work. No merge method can trigger or avoid it.

## 3. Mandatory or observational?
- **No hook enforces anything for a local commit or merge.** pre-commit always exits 0. post-commit is "advisory, never blocks" and ends `|| true`.
- **No governance document requires a test-presence line per commit.** No match for "test-presence" in `engineering/governance/` or `docs/adr/`.
- **Precedent:** of the three earlier merges into `election-flow-updated`, only `b27fb50c8` has a test-presence line; `95dafe5bc` and `9229c4afd` have none.

## 4. What a merge would bypass
**A plain `git merge --no-ff` runs `pre-merge-commit`, `prepare-commit-msg`, `commit-msg` and `post-merge`, never `pre-commit` or `post-commit`.** None of those four scripts exists, so a normal merge runs **no hook code at all**.

The guarded `commit-tree` method therefore bypasses **nothing that a normal merge would run**. The bypass concern is answered: there is **no mandatory control on this path**.

## 5. The test-presence observation
- **Not required**, but useful for traceability.
- **Approved means:** the canonical writer itself, `php scripts/observations/test-presence-observer.php HEAD^1..HEAD`, run once after the merge. Its range is the diff from the target to the merge, i.e. the source's 49 files, including the test.
- **It writes with `FILE_APPEND`** (line 51). The file is tracked and already carries 2,553 uncommitted appended lines and 0 removed ones. **Appending one line overwrites nothing.**

## 6. The procedure, assessed
Two ways are acceptable; I recommend **(A)**, because it is the conventional path and removes the bypass question entirely.

**(A) Plain merge.**
1. `git merge --no-ff -m "<message>" communication/pbdigit446-c0` in the main tree, on `election-flow-updated`.
2. Then append the test-presence observation (§5).

Why it is safe:
- **Parents:** the first parent is the target and the second is the source.
- **The tree equals the trial tree** (verify `git rev-parse HEAD^{tree}` = the `merge-tree` result immediately before).
- **The index is clean** (0 staged), as `git merge` requires.
- **Git refuses** if a merged path has local changes. None does: the yaml and the 48 new paths are clean or absent.
- **Other sessions' files are untouched.**

**(B) Guarded plumbing.** `commit-tree -p <target> -p <source>` on the trial tree; `update-ref refs/heads/election-flow-updated <new> <old>` (compare-and-swap); `git checkout HEAD -- <49 paths>`. Equivalent and coherent: HEAD is symbolic on the branch, and the index matches the new HEAD because only those 49 paths differ.

**Checks after either method:**
- `git status --porcelain` equals the 88 lines recorded before, plus the jsonl line (the file is already dirty, so the entry stays one line);
- `HEAD^1` = the old target and `HEAD^2` = `21876577d`;
- `git diff HEAD^1 HEAD --name-status` = 48 A + 1 M;
- the guard and the context-map test re-run green in a worktree at the merge, never in the main tree;
- no push.

## 7. Recommendation
**GO for a separate Principal decision on the local merge, by method (A), plus the test-presence append.** No mandatory control is bypassed (§3–§4), no other session's work is at risk (§2, §6), and the Stop hook is independent of the merge (§2).

Stop conditions at execution:
- the trial tree differs;
- the index is not clean;
- Git reports a conflict or local changes;
- the status comparison differs.

In any of these cases: **stop and report.**

**Read-only hook verification completed. No merge, commit, push or cleanup was performed** (apart from committing this record).
