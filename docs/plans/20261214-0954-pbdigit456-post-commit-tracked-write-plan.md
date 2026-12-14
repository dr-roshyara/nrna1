# PBDIGIT-456: the post-commit hook must not leave tracked changes behind — EP-01 implementation slice plan (test first)

- **Status:** PROPOSED, **Rev 1.1**, 2026-12-14. **Planning only** (D-601 (1)).
  - Rev 1.1 answers RV-20261214-07, which D-611 (1) says counts by its run 2 (`docs/publicdigit/reviews/2026-12-14-RV-20261214-07-combined-R3-review-report-run2.md`, sha256 `5ce68684…37aa6`, verified). Run 2's verdict on this plan: **ACCEPT WITH FINDINGS**, with F-08 (MAJOR) and F-09. Run 1's S3-D1 … S3-D3 (`…-report-run1.md`, `9070285f…683a`) are corrections. **Dispositions are in §10.**
  - **No hook, script, CI or `.gitignore` change. No index change** (no `git rm --cached`).
- **Author:** Session A as **PD-Implementation-Engineer** (AST-025 `verify`, activation act ISSUED 2026-12-13).
- **Story:** PBDIGIT-456 (`docs/publicdigit/backlog/PBDIGIT-456-post-commit-hook-writes-tracked-file.md`). **Separate from PBDIGIT-455** (D-599 (3)).
- **Base commit:** `85fca1de5` (`election-flow-updated`). Rev 1.0's base was `b631d30c6`.
- **Risk tier, reclassified (S3-D3):** **R1.** From `npm run engineering-path:classify` on 2026-12-14:
  - R1: `.gitignore`, `scripts/observations/git-hooks/post-commit`, `scripts/observations/test-presence-observer.php` and `scripts/observations/dashboard-renderer.php`;
  - R0: `tests/Unit/Tooling/PostCommitHookTest.php`.
  - **`.husky/post-commit` is no longer changed** (F-09: its `|| true` does not silence stderr), so the R3 path is gone.
  - **Shared configuration, still routed to the Principal (D-603 (1); PD-Architect N-3):** `scripts/observations/git-hooks/post-commit` is the **body of a hook that runs on every commit in every session**. Its change therefore needs the Principal's approval under D-603 (1), whatever the tier. This is pending the Principal's view on whether hook-body scripts count as shared configuration (Q-455-15 in the PBDIGIT-455 plan).
  - **Review depth:** this plan has already had a full review (RV-20261214-07). The re-review comes in PDGE's single re-commission.
- **Engineering briefing:** skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12).

## 1 · Objective

**After any commit, the working tree must be exactly as clean as it was before it** (D-586). The commit observation is still recorded, or deliberately ended, as the Principal chooses. **No local observation data may be lost** (F-08). Its failures become visible (D-303 (1)).

**D-593:**

| Question | Answer |
|---|---|
| Q1 · Minimum-capability step | none: supporting work |
| Q2 · Authorising decision | D-601 (1) (planning); D-604 (`AUTHORISED (plan)`) |
| Q3 · Dependency it satisfies | safe commits in a shared tree; a precondition of PBDIGIT-455's "no post-commit write" (AC-12) |
| Q4 · Evidence of completion | the tests of §5, an independent review, the Principal's acceptance |

## 2 · Evidence (verified 2026-12-14 at `85fca1de5` unless stated)

| # | Fact | Source |
|---|---|---|
| F-1 | `.husky/post-commit` runs `bash scripts/observations/git-hooks/post-commit \|\| true`. **`\|\| true` changes only the exit code; it does not silence stderr** (run 2 F-09) | file |
| F-2 | That script runs `php scripts/observations/test-presence-observer.php HEAD~1..HEAD 2>/dev/null \|\| true`, then `observe.php --source=commit` (display only), then `exit 0`. **Both failures are hidden by the `2>/dev/null`** | file |
| F-3 | **The observer ignores the result of its write.** `test-presence-observer.php:51` calls `file_put_contents(…, FILE_APPEND)` and does not check it. Lines 53–54 then print "observation appended …" and `exit(0)` **unconditionally** (run 2 F-09 and run 1 S3-D2, verified). So a write failure gives a PHP warning and exit 0, never a non-zero exit | file |
| F-4 | The file is **tracked** and was **last committed on 2026-08-04**. **2,747 lines** have since accumulated uncommitted in the main tree (`git diff --numstat`). It holds 2,806 lines in all | git |
| F-5 | **Of the 20 worktrees, only the main tree holds local lines** (2,747). The other 19 hold none (`git -C <worktree> diff --numstat`, 2026-12-14) | git |
| F-6 | **Readers, corrected:** only `scripts/observations/dashboard-renderer.php:53-54` reads the stream (`$obsDir . '/test-presence.jsonl'`), and it tolerates a missing file (`is_file`). *Rev 1.0 also named `recommendation-observer.php`; it does not read this stream.* Four developer guides name the path (`developer_guide/engineering_observations/02_…`, `04_…`, `developer_guide/frontend/01_…`, `developer_guide/knowledgeos/01_…`) | `git grep` |
| F-7 | **Precedent:** the sister stream `briefing.jsonl` in the same directory is git-ignored as local operational evidence (`.gitignore:44-45`, `a589db3f8`) | `.gitignore` |
| F-8 | Five other `.jsonl` files and `DASHBOARD.md` in that directory are tracked. Their writers are on-demand scripts, not hooks. **They are outside this story** | `git ls-files` |
| F-9 | **What the lines contain (PD-Architect N-4, a machine check):** all 2,806 lines parse as JSON. The only keys are `ts`, `range`, `commit`, `production_changed`, `tests_changed`, `production_without_tests`, `production_files`, `test_files`. Those are commit metadata, counts and **repository-relative** file paths. **No line contains an e-mail-like string, a `/home/` path or a `C:\` path.** *This is a machine check; a human sample by the steward is still recommended before the commit-once (Q-456-2)* | a script over the file, 2026-12-14 |
| F-10 | **Git behaviour, run in a scratch repository (git 2.56.0), 2026-12-14** (run 2 F-08, run 1 S3-D1):<br>**(A)** File tracked in history, untracked by a later commit and ignored, with local lines: checking out an **older** commit **silently overwrites** the ignored local file (4 lines → 1). Switching back **deletes** it. **Local lines lost.**<br>**(B)** Another worktree merging the untracking commit: with a **modified** copy, the merge is **refused** ("would be overwritten"); with an **unmodified** copy, the file is **deleted**.<br>**(C)** An ignored file at a path that **no commit has ever tracked** is **untouched** by checking out the oldest commit and switching back | scratch experiment (evidence pack at build time) |
| F-11 | The stream's steward: the story names the **engineering-verification** lane; Rev 1.0 said "engineering-observations" (run 1 S3-m2). The story's name is used here | story line 28 |

## 3 · The options, reassessed after F-10

| Option | Effect | Assessment |
|---|---|---|
| **(a)** write to an untracked location outside the tree (e.g. under `$(git-dir)`) | the tree stays clean; checkout never touches it | **data-safe.** But it is per worktree, invisible beside the other streams, and the reader and the guides change |
| **(b)** untrack the file **at its current path** and ignore it (Rev 1.0's recommendation) | the tree stays clean | **NOT data-safe (F-10 (A), (B)).** Checking out any commit from before the untracking silently overwrites the local file, and switching back deletes it. **Rev 1.0's "local copies stay" was wrong** (run 2 F-08, run 1 S3-D1). **Withdrawn as the recommendation** |
| **(b2)** **new:** move the stream to a **never-tracked, ignored path** in the same directory (`engineering/verification/observations/local/test-presence.jsonl`), after committing the accumulated lines once at the old path; then remove the old path from the index | the tree stays clean; **no checkout or merge ever touches the new path (F-10 (C))**; the history keeps everything up to the commit-once | **recommended.** It follows the `briefing.jsonl` precedent (local, ignored). It changes one write path, one reader path and four guide mentions |
| **(c)** record **before** the commit and stage it into the commit | the tree stays clean | **not recommended:** a hook would stage a file into every author's commit. That is the D-586 hazard in a new form |
| **(d)** remove the observation | the tree stays clean; the data stops | contradicts the 2026-08-04 directive "observations should happen automatically". Only if the steward and the Principal decide the stream is no longer wanted |

**Recommendation: (b2)**, with visible failures. **The Principal decides** (Q-456-1), after hearing the steward.

**How (b2) protects the data:**
1. **Commit once** (Q-456-2): the 2,747 accumulated lines are committed at the old path, so git history holds every line up to that commit.
2. **Move on disk, never delete:** the working file is **moved** to the new path, so the full content continues there.
3. **Untrack the old path:** `git rm --cached` of the old path, plus an ignore line for the new directory.
4. **Afterwards:**
   - checking out an old commit recreates the old path from history, and switching back removes it again; **both copies are already in history**;
   - the new path is never touched (F-10 (C));
   - the other worktrees have no local lines (F-5), so the merge deletes only unmodified copies whose content is in history.
5. **Residual:** a worktree that gains local lines at the old path **before** it merges the untracking commit has its merge refused (F-10 (B)). That is not a loss. The guide states the one-step procedure: move the file to the new path, then merge.

## 4 · Scope of the slice (assuming (b2); revised before review if another option is chosen)

| File | Change | Tier |
|---|---|---|
| `engineering/verification/observations/test-presence.jsonl` | **commit-once** of the 2,747 accumulated lines (Q-456-2), in its own commit carrying PBDIGIT-456, **after** the steward's sample (F-9); then `git rm --cached` | R1 |
| the working file | **moved** (never deleted) to `engineering/verification/observations/local/test-presence.jsonl` | — |
| `.gitignore` | add `/engineering/verification/observations/local/`, beside the `briefing.jsonl` line, with a one-line reason | R1 |
| `scripts/observations/test-presence-observer.php` | **(F-09, now in scope)** write to the new path. **Check the results of `mkdir` and `file_put_contents`.** On failure, print `test-presence observation FAILED: cannot write <repo-relative path>` to stderr and **exit 1**. Print "observation appended" only on success | R1 |
| `scripts/observations/git-hooks/post-commit` | replace `2>/dev/null \|\| true` with visible, non-blocking reporting. On a non-zero exit, print `post-commit observation FAILED (exit n): <the observer's stderr line>` to stderr, then still `exit 0` (a post-commit hook cannot block a commit anyway) | R1 + **D-603 (1) routing** |
| `scripts/observations/dashboard-renderer.php` | line 53: read the new path | R1 |
| new `tests/Unit/Tooling/PostCommitHookTest.php` | §5 | R0 |
| `developer_guide/engineering_observations/02_test_presence_collector.md` (and the path mentions in `04_…`, `frontend/01_…`, `knowledgeos/01_…`) | the stream is local and not tracked, and why; the history up to the commit-once; the move-then-merge procedure for other worktrees | R0 |

**Not in scope:**
- **`.husky/post-commit`: unchanged** (F-1);
- the other observation files (F-8);
- `observe.php`;
- PBDIGIT-455;
- any other hook, including `session-changes-logger.sh` (run 2 observation: PDGE's backlog item, not this story);
- **deleting or rewriting any data**.

## 5 · Test-first plan (RED → GREEN)

**The tests are hermetic:**
- a temporary git repository with `core.hooksPath` set to a copy of the repository's `.husky/` hooks;
- copies of `scripts/observations/` and a tracked seed `test-presence.jsonl`;
- fixed `GIT_AUTHOR_DATE` and `GIT_COMMITTER_DATE`;
- the style of `tests/Unit/Tooling/PublicDigitTodoSyncTest.php`.

**Tests run in a worktree, never in the main tree.**

| ID | Test | RED on base (expected reason) | GREEN |
|---|---|---|---|
| T1 | **a clean tree stays clean:** `git status --porcelain` is empty before and after a commit | **RED:** `M …/test-presence.jsonl` after the commit | empty |
| T2 | the observation is still recorded: one more line at the stream path after the commit | passes on base at the old path: **a control**. After GREEN, checked at the new path | passes |
| T3 | the new path is ignored (`git check-ignore`) and was **never tracked** (`git log --all -- <new path>` is empty); the old path is not tracked at HEAD | **RED** | passes |
| T4 (rebuilt, F-09 / S3-D2) | **the real failure is visible:** in the fixture, the stream path is made **a directory**, so `file_put_contents` fails whatever the file permissions. Expected: the observer exits non-zero, and the commit prints `post-commit observation FAILED (exit 1): test-presence observation FAILED: cannot write …` on stderr | **RED for the intended reason:** the base observer prints "observation appended", exits 0, and the wrapper shows nothing | message shown |
| T5 | **a failure never aborts or undoes the commit:** after T4's failure the commit exists and `HEAD` moved | passes: a control | passes |
| T6 | the reader tolerates a missing stream (a fresh clone): `dashboard-renderer.php` exits 0 with no stream file | expected to pass (F-6): a control | passes |
| T7 | **negative:** the hook stages nothing (`git diff --cached` empty after the commit) and creates no commit | passes: a control | passes |
| **T8 (new, F-08)** | **checkout of an old commit and back:** with local lines in the stream, check out a commit from **before** the untracking, then switch back. The stream content is **byte-for-byte unchanged** | — (the scenario needs the untracking). **Shown RED by PF-5** | unchanged |
| **T9 (new, F-08)** | **a second worktree:** a worktree created before the untracking, with no local lines, merges the untracking commit. The merge succeeds, its new-path stream is unaffected, and the old path's content is in history (`git show <commit-once>:<old path>`) | — **Shown RED by PF-5** (with (b), the commit-once is skipped) | passes |
| **T10 (new)** | **commit-once preserved history:** the line count at the old path in the commit-once commit equals the pre-move line count, and the new path's first lines equal it | **RED** (no commit-once on base) | passes |

**Planted faults:**

| Fault | What it does | Must be caught by |
|---|---|---|
| PF-1 | restore the tracking | T1, T3 |
| PF-2 | restore `2>/dev/null` in the wrapper | T4 |
| PF-3 | make the hook `git add` the stream (option (c) by accident) | T7 |
| PF-4 | make the hook exit non-zero | T5 still green (git ignores the post-commit exit) |
| **PF-5 (F-08)** | implement **(b)**: untrack and ignore at the **old** path, with no move and no commit-once | **T8 RED** (local lines lost on checkout and back); T9 / T10 RED |
| **PF-6 (F-09)** | the observer ignores the result of `file_put_contents` again | T4 |

**Regression:**
- `tests/Unit/Tooling/` in full;
- one real commit in a **throw-away worktree** (never the main tree), showing that `git status` is unchanged;
- the dashboard renders from the new path.

## 6 · Risks (restated, F-08)

| Risk | Mitigation |
|---|---|
| **Data loss on checkout of older commits** (F-10 (A)). It would affect option (b) | **(b2)**: the stream lives at a never-tracked path (F-10 (C)); T8 and PF-5 prove it |
| **Other worktrees and clones** (F-10 (B)): the merge deletes an unmodified old-path copy, and refuses a modified one | today no other worktree holds local lines (F-5); the deleted content is in history (commit-once); a refused merge is resolved by the documented move-then-merge step. **Not a loss**; T9 |
| **The only copy of four months of observations** (2,747 lines) | **Q-456-2's commit-once is what makes the data recoverable**; the working file is moved, never deleted; T10 |
| **Personal data in the committed lines** (N-4) | machine check clean (F-9); the steward samples before the commit-once |
| `git rm --cached` looks like a deletion in the diff | the commit message and the guide say "untracked and moved, not deleted"; T10 |
| Changing another lane's scripts (the observer, the reader, the wrapper) | the steward is asked (Q-456-1); the changes are limited to the path and failure visibility; the hook-body change is routed under D-603 (1) |

## 7 · Questions still with the Principal

1. **Q-456-1: which option, (a), (b), (b2), (c) or (d)?** For the Principal, after hearing the stream's steward (the engineering-verification lane). *Recommendation: (b2).* (b) is withdrawn because it loses data.
2. **Q-456-2: commit the 2,747 accumulated lines once, before the move, so that git history keeps them?** For the steward and the Principal. *Recommendation: yes,* in the same slice, as its own commit carrying PBDIGIT-456, after the steward's sample. **Under (b2) this is what makes the data recoverable.**
3. **Q-456-3: is a message on stderr from a post-commit hook "visible enough" for D-303 (1)?** The commit has already succeeded, and the hook cannot block it. For the Principal. *Recommendation: yes.*

*Also pending:* whether hook-body scripts count as shared configuration (D-603 (1); Q-455-15). That affects the wrapper's approval route, not its content.

## 8 · Next actions

1. PDGE records Rev 1.1 and includes it in the single re-commission of RV-20261214-07.
2. **The Principal** answers Q-456-1 … Q-456-3, after hearing the steward.
3. **The Principal** approves, routing the hook-body change under D-603 (1), and issues a **Build Authorisation** naming:
   - the plan revision, base commit and allowlist (§4);
   - the operations, including the commit-once, the move and `git rm --cached` of the old path;
   - the test plan (§5).
4. Session A builds test-first and hands it to review.

**Traceability:**
- **Decisions:** D-303 (1), D-585, D-586, D-593, D-599 (3), D-601 (1), D-603 (1), D-604, D-611 (1).
- **Reviews:** RV-20261214-07 run 2 (counts) and run 1 (corrections).
- **PD-Architect:** `2026-12-14-D603-pd-architect-confirmation-rev3-and-plans.md`, notes N-3 and N-4.
- **Stories:** PBDIGIT-456; PBDIGIT-455 (which depends on it, AC-12).
- **Protocol:** Rev 4 `87c68f537` (DRAFT); Rev 5 in progress (PDGE). *Rev 1.0 cited Rev 1 `3959f2f29`.*
- **Precedent:** `a589db3f8` (`briefing.jsonl` ignored).

## 9 · Revision history

- Rev 1.0 `aa1a7d7e8`.
- **Rev 1.1:** this revision.

## 10 · Rev 1.1 dispositions

**Disagreement first: none.** One addition goes beyond the findings: option **(b2)**. The reviewers asked for the risk to be restated or a protection stated. The experiment (F-10) shows that no restatement makes (b) safe, so the plan states a protection instead.

| Finding | Disposition | Where |
|---|---|---|
| **F-08 (MAJOR) / S3-D1** | risk restated from a run experiment (F-10). (b) withdrawn; (b2) protects the data; fixtures T8 and T9, planted fault PF-5; Q-456-2's commit-once is what makes the data recoverable | §2, §3, §5, §6, §7 |
| **F-09 / S3-D2** | the observer is in scope and fails visibly (exit 1); T4 rebuilt on the real failure (the stream path made a directory); PF-6; `.husky/post-commit` unchanged, because `\|\| true` does not hide stderr | §2 F-1, F-3; §4; §5 |
| **S3-D3** | N-3: the hook-body change is routed under D-603 (1). N-4: machine check done (F-9), with a human sample recommended. Base updated to `85fca1de5`; tier reclassified as R1; traceability updated to protocol Rev 4/5 and D-603 … D-611 | header, §2, §4, §8 |
| S3-m2 (run 1) | the steward is named as the engineering-verification lane, as in the story | §2 F-11, §7 |
| Correction found while revising | only one reader of the stream (`recommendation-observer.php` does not read it) | §2 F-6 |
