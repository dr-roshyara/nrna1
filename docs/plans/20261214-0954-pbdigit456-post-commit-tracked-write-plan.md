# PBDIGIT-456: the post-commit hook must not leave tracked changes behind — EP-01 implementation slice plan (test first)

- **Status:** PROPOSED, **Rev 1.7**, 2026-12-14: closes PDGE's two gaps in Rev 1.6: **(a)** the plan-check set and the obsolete R12-14 assertion (§15); **(b)** concurrent sessions: the observer's write model, measured, and the protection of the move (§16; §3 steps 1–5, T13, PF-8). Otherwise as Rev 1.6. Rev 1.6: re-based on **D-627 (2)**: `7823b93ac` (EKS-GE, on the Principal's "commit it") **counts as this slice's commit-once**; the Principal's instruction is the confirmation for that one commit. The remaining steps (the move, the ignore, the hook) stay and come back for review; **no hook or `.gitignore` change until this revision is reviewed and authorised**. §2, §3, §4, §5, §6, §7, §8, §14. Rev 1.5: answers **RV-20261214-12** (ACCEPT WITH FINDINGS; `…-RV-20261214-12-records-rereview-report.md`, sha256 `45d23e0f…565c`, verified): R12-10, R12-11, R12-14; dispositions in §13. Rev 1.4: Rev 1.3 plus **D-621** (the slice's developer guide is a deliverable, before acceptance; named by `Guide:` in the acceptance effect, protocol Rev 8 `4870e78db`); §1 Q4, §4, §12. Rev 1.3: answers RV-20261214-10 (ACCEPT WITH FINDINGS; `…-RV-20261214-10-combined-R3-records-rereview-report.md`, sha256 `db95f463…d37b`, verified): N-04 (D-617 (3)), N-13, N-14 (D-618 (4)), N-11; dispositions in §11. Rev 1.2: Rev 1.1 plus the **D-613** rulings (§7); nothing else changes. **Planning only** (D-601 (1)).
  - Rev 1.1 answers RV-20261214-07, which D-611 (1) says counts by its run 2 (`docs/publicdigit/reviews/2026-12-14-RV-20261214-07-combined-R3-review-report-run2.md`, sha256 `5ce68684…37aa6`, verified). Run 2's verdict on this plan: **ACCEPT WITH FINDINGS**, with F-08 (MAJOR) and F-09. Run 1's S3-D1 … S3-D3 (`…-report-run1.md`, `9070285f…683a`) are corrections. **Dispositions are in §10.**
  - **No hook, script, CI or `.gitignore` change. No index change** (no `git rm`).
- **Author:** Session A as **PD-Implementation-Engineer** (AST-025 `verify`, activation act ISSUED 2026-12-13).
- **Story:** PBDIGIT-456 (`docs/publicdigit/backlog/PBDIGIT-456-post-commit-hook-writes-tracked-file.md`). **Separate from PBDIGIT-455** (D-599 (3)).
- **Base commit:** `85fca1de5` (`election-flow-updated`). Rev 1.0's base was `b631d30c6`.
- **Risk tier, reclassified (S3-D3):** **R1.** From `npm run engineering-path:classify` on 2026-12-14:
  - R1: `.gitignore`, `scripts/observations/git-hooks/post-commit`, `scripts/observations/test-presence-observer.php` and `scripts/observations/dashboard-renderer.php`;
  - R0: `tests/Unit/Tooling/PostCommitHookTest.php`.
  - **`.husky/post-commit` is no longer changed** (F-09: its `|| true` does not silence stderr), so the R3 path is gone.
  - **Shared configuration, routed to the Principal (D-603 (1); D-613 (1); D-617 (3); PD-Architect N-3):** **both** `scripts/observations/git-hooks/post-commit` (the hook body) **and `scripts/observations/test-presence-observer.php`** (run by it on every commit, `post-commit:16`) need **the Principal's explicit approval**, whatever the tier. D-617 (3) extends the rule to code that shared hooks run **indirectly** (N-04).
  - **Review depth:** full review RV-20261214-07, re-reviewed in RV-20261214-10 and RV-20261214-12. Any further review is the Principal's call.
- **Engineering briefing:** skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12).

## 1 · Objective

**After any commit, the working tree must be exactly as clean as it was before it** (D-586). The commit observation is still recorded, or deliberately ended, as the Principal chooses. **No local observation data may be lost** (F-08). Its failures become visible (D-303 (1)).

**D-593:**

| Question | Answer |
|---|---|
| Q1 · Minimum-capability step | none: supporting work |
| Q2 · Authorising decision | D-601 (1) (planning); D-604 (`AUTHORISED (plan)`) |
| Q3 · Dependency it satisfies | safe commits in a shared tree; a precondition of PBDIGIT-455's "no post-commit write" (AC-12) |
| Q4 · Evidence of completion | the tests of §5, **the slice's developer guide (D-621)**, an independent review, the Principal's acceptance |

## 2 · Evidence (verified 2026-12-14 at `85fca1de5` unless stated)

| # | Fact | Source |
|---|---|---|
| F-1 | `.husky/post-commit` runs `bash scripts/observations/git-hooks/post-commit \|\| true`. **`\|\| true` changes only the exit code; it does not silence stderr** (run 2 F-09) | file |
| F-2 | That script runs `php scripts/observations/test-presence-observer.php HEAD~1..HEAD 2>/dev/null \|\| true`, then `observe.php --source=commit` (display only), then `exit 0`. **Both failures are hidden by the `2>/dev/null`** | file |
| F-3 | **The observer ignores the result of its write.** `test-presence-observer.php:51` calls `file_put_contents(…, FILE_APPEND)` and does not check it. Lines 53–54 then print "observation appended …" and `exit(0)` **unconditionally** (run 2 F-09 and run 1 S3-D2, verified). So a write failure gives a PHP warning and exit 0, never a non-zero exit | file |
| F-4 | The file is **tracked**. It was last committed on 2026-08-04 (58 lines), then **committed again in `7823b93ac`** (2026-12-14, EKS-GE, on the Principal's "commit it"): **2,870 lines** at that commit. **Since then every commit by any session appends to the tracked file in its worktree:** in the main tree, **7 lines** after 29 commits on 2026-12-14 (`git diff --numstat`), e.g. after `c6b2fc899` | git |
| F-5 | **Only the main tree holds local lines** (the 7 appended since `7823b93ac`). The other 15 existing worktrees hold none, and **none of them contains `7823b93ac`** yet (`git -C <worktree> diff --numstat`; `merge-base --is-ancestor`, 2026-12-14). Four registered worktrees under another session's scratch folder no longer exist on disk | git |
| F-6 | **Readers, corrected:** only `scripts/observations/dashboard-renderer.php:53-54` reads the stream (`$obsDir . '/test-presence.jsonl'`), and it tolerates a missing file (`is_file`). *Rev 1.0 also named `recommendation-observer.php`; it does not read this stream.* Four developer guides name the path (`developer_guide/engineering_observations/02_…`, `04_…`, `developer_guide/frontend/01_…`, `developer_guide/knowledgeos/01_…`) | `git grep` |
| F-7 | **Precedent:** the sister stream `briefing.jsonl` in the same directory is git-ignored as local operational evidence (`.gitignore:44-45`, `a589db3f8`) | `.gitignore` |
| F-8 | Five other `.jsonl` files and `DASHBOARD.md` in that directory are tracked. Their writers are on-demand scripts, not hooks. **They are outside this story** | `git ls-files` |
| F-9 | **What the lines contain (PD-Architect N-4, a machine check):** all 2,806 lines parse as JSON. The only keys are `ts`, `range`, `commit`, `production_changed`, `tests_changed`, `production_without_tests`, `production_files`, `test_files`. Those are commit metadata, counts and **repository-relative** file paths. **No line contains an e-mail-like string, a `/home/` path or a `C:\` path.** *This is a machine check; the recorded sample of §3 step 0, confirmed by the Principal, precedes the commit-once (D-618 (4))* | a script over the file, 2026-12-14 |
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

**The commit-once is done (D-627 (2)).** `7823b93ac` put the accumulated lines into history: **2,870 lines** at the old path. **Machine check of that committed content, 2026-12-14** (the F-9 check, re-run because the sample of D-618 (4) did not precede the commit): all 2,870 lines parse as JSON; the only keys are `commit`, `production_changed`, `production_files`, `production_without_tests`, `range`, `test_files`, `tests_changed`, `ts`; **0** e-mail addresses, **0** `/home/`, `/Users/` or `C:\` paths. *The Principal's "commit it" is the confirmation for that commit; the sample step is therefore gone.*

**Interim state, until this slice lands (D-627 (2)):** the old path stays tracked, so **every commit by any session appends a line to it** and leaves the file modified (7 lines on 2026-12-14). Consequences: a `git commit -a` or `git add -A` would commit observation lines; two branches that both append can conflict on the file when merged. **Interim rule, by instruction only (no hook change):** stage explicit paths; never commit the log. Lines appended after `7823b93ac` **never enter history**: they move to the local new path in step 1, which is what (b2) intends for the stream.

**The remaining steps, in a fixed order (N-13).** Every commit fires the post-commit hook, which runs the **working-tree** observer, so the order decides where each commit's own observation line lands:

| Step | Action | Where this step's commit's observation line lands |
|---|---|---|
| 0 | **Done: the commit-once is `7823b93ac`** (D-627 (2)); the machine check above is recorded in the slice's evidence. This slice commits **no** stream content | — |
| 1 | **Record, then copy.** Record HEAD and the **SHA-256 of the old path's working file**. Then **copy** that file (the 2,870 committed lines **plus the lines appended since**) to the new path `engineering/verification/observations/local/test-presence.jsonl` (`cp`, never `mv`) | — |
| 2 | Change, **in the working tree only**: the observer writes to the new path, and the reader reads it; `.gitignore` ignores `/engineering/verification/observations/local/` | — |
| 3 | **Verify, or stop:** (i) the old path's SHA-256 is **unchanged since step 1** (no commit appended to it in between, §16); (ii) the new path **begins with** the old path's working file, byte for byte; (iii) its first 2,870 lines are byte-identical to `git show 7823b93ac:<old path>`; (iv) any lines after that prefix are well-formed observation lines (commits made after step 2 write there, §16). Any failure: **stop**, discard the new-path copy, restart at step 1 | — |
| 4 | **C2.** Immediately before committing, **verify or stop**: the old path's SHA-256 is still step 1's; **the staged set is exactly C2's allowlist** (the index is shared by every session in the worktree, §16). Then **`git rm -f`** the old path (index and working tree), plus the observer, reader, wrapper, `.gitignore`, test and guides, and commit. After the commit, verify that C2 changed exactly the allowlist. **Why `-f`:** the old path carries the lines appended since `7823b93ac` as **local modifications**, and plain `git rm` refuses such a file ("the following file has local modifications"; checked in a scratch repository, git 2.56.0, 2026-12-14). Step 3 has proven every one of those lines is in the new path, so `-f` discards nothing that is not kept | the **new** path (the observer already points there); no stray old-path line |
| 5 | Verify: no old-path file exists and the old path is untracked; the new path's line count = step 1's count + the lines written after step 2 (§16) + 1 (C2's own line) | — |

**Afterwards:**
- checking out an old commit recreates the old path from history, and switching back removes it again; **its committed content is in history (`7823b93ac`)**;
- the new path is never touched (F-10 (C));
- the other worktrees have no local lines (F-5), so the merge deletes only unmodified copies whose content is in history.

**Residual, now tested (N-13):** a worktree that gains local lines at the old path **before** it merges the untracking commit has its merge **refused** (F-10 (B)). That is not a loss. The procedure is: append the old-path lines to the new path, discard the old-path change, then merge. It is fixture T12.

**Still hidden, stated (N-13):** `scripts/observations/git-hooks/post-commit:26` runs `observe.php … 2>/dev/null || true`. That call only **displays** advisories and writes no stream; its failures stay hidden. **It is out of scope** (§4), and it is recorded here as a known residual.

## 4 · Scope of the slice (assuming (b2); revised before review if another option is chosen)

| File | Change | Tier |
|---|---|---|
| `engineering/verification/observations/test-presence.jsonl` | **no stream content committed by this slice:** the commit-once is `7823b93ac` (D-627 (2)). C2 removes the old path with **`git rm -f`**, only after §3 step 3's byte check; order in §3 | R1 |
| the working file | **moved** (never deleted) to `engineering/verification/observations/local/test-presence.jsonl` | — |
| `.gitignore` | add `/engineering/verification/observations/local/`, beside the `briefing.jsonl` line, with a one-line reason | R1 |
| `scripts/observations/test-presence-observer.php` (**run by the hook: the Principal's explicit approval, D-617 (3)**) | **(F-09, now in scope)** write to the new path. **Check the results of `mkdir` and `file_put_contents`.** On failure, print `test-presence observation FAILED: cannot write <repo-relative path>` to stderr and **exit 1**. Print "observation appended" only on success | R1 |
| `scripts/observations/git-hooks/post-commit` | replace `2>/dev/null \|\| true` with visible, non-blocking reporting. On a non-zero exit, print `post-commit observation FAILED (exit n): <the observer's stderr line>` to stderr, then still `exit 0` (a post-commit hook cannot block a commit anyway) | R1 + **the Principal's explicit approval (D-603 (1), D-613 (1))** |
| `scripts/observations/dashboard-renderer.php` | line 53: read the new path | R1 |
| new `tests/Unit/Tooling/PostCommitHookTest.php` | §5 | R0 |
| **the slice's developer guide (D-621), a deliverable written by PD-Implementation-Engineer and committed with the slice, before acceptance:** **new** `developer_guide/engineering_observations/12_test_presence_local_stream.md`, plus a row in that area's `00_index.md` | purpose · where it fits · key files (the hook body, the observer, the reader, the wrapper) · decisions (D-613 (1)–(3), D-617 (3), D-618 (4)) · how it works: the stream is local and never tracked, the step order of §3, the history up to the commit-once · how to use: the move-then-merge procedure for other worktrees · testing (T1 … T12) · pitfalls (the hidden `observe.php` residual) · traceability. **Its path is the `Guide:` field of the acceptance effect**; the machine checks it exists at the accepted commit, PD-Reviewer and the Principal judge it | R0 |
| updates to existing guides: `developer_guide/engineering_observations/02_test_presence_collector.md` (and the path mentions in `04_…`, `frontend/01_…`, `knowledgeos/01_…`) | the new path; a pointer to guide 12 | R0 |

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
| **T9 (new, F-08)** | **a second worktree:** a worktree created before the untracking, with no local lines, merges the untracking commit. The merge succeeds, its new-path stream is unaffected, and the old path's content is in history (`git show 7823b93ac:<old path>`) | — **Shown RED by PF-5** | passes |
| **T11 (new, N-13; D-627 (2))** | **the step order, from today's state:** a fixture repository whose log is committed (as at `7823b93ac`) **with lines appended since, uncommitted**; run §3 steps 1–5, committing through the real hook. Afterwards: no old-path file; the old path untracked; no line lost or duplicated; the new path = the committed lines, then the appended lines, then one line for C2 | — **Shown RED by PF-7** | passes |
| **T13 (new, §16)** | **the move under concurrent commits** (fixture repository, real hook, two committers): (i) a commit **between steps 1 and 2** appends to the old path → step 3 **stops** (SHA-256 changed), nothing removed; (ii) a commit **between steps 2 and 3** writes to the new path after the prefix → step 3 accepts, no line lost or duplicated; (iii) another committer **stages a file** before C2 → step 4's staged-set check **stops** | — **Shown RED by PF-8** | passes |
| **T12 (new, N-13)** | **a refused merge, then the procedure:** a second worktree with local old-path lines merges the untracking commit → refused; after the documented procedure, the merge succeeds and every local line is in its new path | — (a control for the procedure) | passes |
| **T10 (D-627 (2))** | **the commit-once's history is intact:** `git show 7823b93ac:<old path>` has 2,870 lines, and the new path's first 2,870 lines are byte-identical to it | **RED** (no new path on base) | passes |

**Planted faults:**

| Fault | What it does | Must be caught by |
|---|---|---|
| PF-1 | restore the tracking | T1, T3 |
| PF-2 | restore `2>/dev/null` in the wrapper | T4 |
| PF-3 | make the hook `git add` the stream (option (c) by accident) | T7 |
| PF-4 | make the hook exit non-zero | T5 still green (git ignores the post-commit exit) |
| **PF-5 (F-08)** | implement **(b)**: untrack and ignore at the **old** path, with no move and no commit-once | **T8 RED** (local lines lost on checkout and back); T9 / T10 RED |
| **PF-6 (F-09)** | the observer ignores the result of `file_put_contents` again | T4 |
| **PF-8 (§16)** | step 3 omits the old path's SHA-256 re-check (checks only that the new path starts with step 1's copy) | T13 (i): the line appended between steps 1 and 2 is lost by `git rm -f` |
| **PF-7 (N-13; D-627 (2))** | run `git rm -f` on the old path **before** the copy (§3 steps 1 and 4 swapped) | T11 (the appended lines are lost) |

**Regression:**
- `tests/Unit/Tooling/` in full;
- one real commit in a **throw-away worktree** (never the main tree), showing that `git status` is unchanged;
- the dashboard renders from the new path.

## 6 · Risks (restated, F-08)

| Risk | Mitigation |
|---|---|
| **Data loss on checkout of older commits** (F-10 (A)). It would affect option (b) | **(b2)**: the stream lives at a never-tracked path (F-10 (C)); T8 and PF-5 prove it |
| **Other worktrees and clones** (F-10 (B)): the merge deletes an unmodified old-path copy, and refuses a modified one | today no other worktree holds local lines or contains `7823b93ac` (F-5); the deleted content is in history; a refused merge is resolved by the documented move-then-merge step (T12). **Not a loss**; T9 |
| **Interim: every commit modifies the tracked log** (F-4; D-627 (2)) | until C2 lands, a broad `git add` commits observation lines, and parallel appends can conflict in merges; **interim rule: stage explicit paths, never commit the log**; no hook or `.gitignore` change before authorisation |
| **The observations** (2,870 committed lines plus the lines appended since) | the committed lines are in history (`7823b93ac`); the appended lines are copied and byte-checked before `git rm -f` (§3 step 3); T10, T11 |
| **Personal data in the committed lines** (N-4) | the commit happened without the D-618 (4) sample; the Principal's "commit it" confirms it (D-627 (2)). **Machine check of the committed content re-run, 2026-12-14: clean** (§3) |
| `git rm` of the old path looks like a deletion in the diff | the commit message and the guide say "untracked and moved, not deleted" (the committed content is in `7823b93ac`, every line is in the new path); T10. *The index-only form is not used (R12-11): it would leave the old path as an untracked, unignored file, failing T1 and T11* |
| Changing another lane's scripts (the observer, the reader, the wrapper) | Q-456-1 ruled (D-613 (2)); the observer and wrapper changes need the Principal's explicit approval (D-617 (3)); the changes are limited to the path and failure visibility; the hook-body change is routed under D-603 (1) |

## 7 · Questions still with the Principal

**All three are ruled by D-613:**
1. **Q-456-1 = (b2)** (D-613 (2)).
2. **Q-456-2: commit the lines once** (D-613 (2)). **Done: `7823b93ac` counts as the commit-once, and the Principal's "commit it" is its confirmation (D-627 (2)).** The sample precondition of D-618 (4) therefore no longer applies to this slice; the machine check of the committed content was re-run instead (§3).
3. **Q-456-3: a stderr warning with a non-zero exit is visible enough** (D-613 (3)). §4's observer (exit 1) and wrapper (stderr line) meet it.

*Hook-body scripts are shared configuration* (D-613 (1)): the wrapper change needs the Principal's explicit approval under D-603 (1).

## 8 · Next actions

1. PDGE records Rev 1.6 and routes its review (D-627 (2)).
2. ~~The Principal answers Q-456-1 … Q-456-3~~ **ruled, D-613**; ~~the sample before the commit-once~~ **superseded: the commit-once is `7823b93ac` (D-627 (2))**.
3. **The Principal** approves, routing the hook body **and the observer** under D-603 (1) and D-617 (3), and issues a **Build Authorisation** naming:
   - the plan revision, base commit and allowlist (§4);
   - the operations **in §3's step order**: the copy, the byte check, and **`git rm -f` of the old path (index and working tree; R12-11; `-f` only after the byte check, §3 step 4)**;
   - the test plan (§5).
   - **a commit hold on the main tree for §3 steps 1–5**, requested from the other sessions as for D-625, with §3's fail-closed checks as the guard if it is not kept (§16).
   **No hook or `.gitignore` change before then** (D-627 (2)).
4. Session A builds test-first and hands it to review.

**Traceability:**
- **Decisions:** D-303 (1), D-585, D-586, D-593, D-599 (3), D-601 (1), D-603 (1), D-604, D-611 (1), **D-613 (1)–(3)**, **D-617 (3)**, **D-618 (4)**, **D-627 (2)**.
- **Commit-once:** `7823b93ac` (D-627 (2)).
- **Reviews:** RV-20261214-07 run 2 (counts) and run 1 (corrections).
- **PD-Architect:** `2026-12-14-D603-pd-architect-confirmation-rev3-and-plans.md`, notes N-3 and N-4.
- **Stories:** PBDIGIT-456; PBDIGIT-455 (which depends on it, AC-12).
- **Protocol:** **Rev 9 `490e3c0e4`** (DRAFT, reviewed in RV-20261214-12; its T-10 carries `Guide:`). Earlier: Rev 8 `4870e78db`, Rev 5 `8e379cd7e`. *Rev 1.0 cited Rev 1 `3959f2f29`.*
- **Reviews:** RV-20261214-07, RV-20261214-10 (`db95f463…d37b`), RV-20261214-12 (`45d23e0f…565c`).
- **Precedent:** `a589db3f8` (`briefing.jsonl` ignored).

## 9 · Revision history

- Rev 1.0 `aa1a7d7e8`.
- Rev 1.1 `651a2cbdc`.
- **Rev 1.2:** D-613 (Q-456-1 … 3 ruled; hook-body approval route ruled).

## 10 · Rev 1.1 dispositions

**Disagreement first: none.** One addition goes beyond the findings: option **(b2)**. The reviewers asked for the risk to be restated or a protection stated. The experiment (F-10) shows that no restatement makes (b) safe, so the plan states a protection instead.

| Finding | Disposition | Where |
|---|---|---|
| **F-08 (MAJOR) / S3-D1** | risk restated from a run experiment (F-10). (b) withdrawn; (b2) protects the data; fixtures T8 and T9, planted fault PF-5; Q-456-2's commit-once is what makes the data recoverable | §2, §3, §5, §6, §7 |
| **F-09 / S3-D2** | the observer is in scope and fails visibly (exit 1); T4 rebuilt on the real failure (the stream path made a directory); PF-6; `.husky/post-commit` unchanged, because `\|\| true` does not hide stderr | §2 F-1, F-3; §4; §5 |
| **S3-D3** | N-3: the hook-body change is routed under D-603 (1). N-4: machine check done (F-9), with a human sample recommended. Base updated to `85fca1de5`; tier reclassified as R1; traceability updated to protocol Rev 4/5 and D-603 … D-611 | header, §2, §4, §8 |
| S3-m2 (run 1) | the steward is named as the engineering-verification lane, as in the story | §2 F-11, §7 |
| Correction found while revising | only one reader of the stream (`recommendation-observer.php` does not read it) | §2 F-6 |
- **Rev 1.3:** RV-20261214-10; D-617 (3), D-618 (4).

## 11 · Rev 1.3 dispositions (RV-20261214-10)

**Disagreement first: none.**

| Finding | Disposition | Where |
|---|---|---|
| N-04 / D-617 (3) | the observer is routed for the Principal's explicit approval, as well as the wrapper | header; §4 |
| N-14 / D-618 (4) | the sample is run and recorded by PD-Implementation-Engineer, in a named evidence file, and confirmed by the Principal before the commit-once. This replaces "the steward" | §3 step 0; §4; §6; §7; §8 |
| N-13 | step order fixed in a table (copy → change path → commit-once → verify → `git rm` → verify); T11 with PF-7; the refused-merge residual tested (T12); `observe.php`'s `2>/dev/null` stated as a known residual, out of scope | §3; §5 |
| N-11 | traceability: protocol Rev 5 reviewed, Rev 6 in progress | §8 |
- **Rev 1.4:** D-621.

## 12 · Rev 1.4 dispositions (D-621)

**Disagreement: none.** The guide is a slice deliverable, written before acceptance and named in the acceptance effect's `Guide:` field (§4). Area: `developer_guide/engineering_observations/`, which already holds the collector's guide 02; it is extended with a new step guide 12 and an index row, never duplicated. Placement confirmed with `php scripts/doc-placement.php` at build time.
- **Rev 1.5:** RV-20261214-12 (R12-10, R12-11, R12-14).

## 13 · Rev 1.5 dispositions (RV-20261214-12)

**Disagreement: none.** Checked test-first: a plan check (RED: 6 failures on Rev 1.4, each for the intended reason; then GREEN).

| Finding | Disposition | Where |
|---|---|---|
| R12-11 | `git rm` (index and working tree) throughout: the header, the §6 risk row and the §8 Build Authorisation wording all match §3 step 5; the index-only form is named only to say why it is not used | header, §6, §8 |
| R12-14 | the Principal's confirmation is a register row citing `sample.md` by path, commit and SHA-256; step 3 checks it | §3 step 0, §8 |
| R12-10 | the review-depth line, §8 item 1 and the traceability updated; protocol Rev 9 cited | header, §8, traceability |
- **Rev 1.6:** D-627 (2): re-based on `7823b93ac` as the commit-once.

## 14 · Rev 1.6 dispositions (D-627 (2))

**Disagreement: none.** Checked test-first: a plan check (RED: 13 failures on Rev 1.5, each for the intended reason; then GREEN). No hook or `.gitignore` change until this revision is reviewed and authorised.

| Item | Disposition | Where |
|---|---|---|
| `7823b93ac` is the commit-once | step 0 recorded as done; Q-456-2 marked done; the D-618 (4) sample no longer applies; the machine check re-run on the committed content (2,870 lines, clean) | §3, §6, §7 |
| every commit now modifies the tracked log | F-4 (7 lines after 29 commits), F-5 (only the main tree; no other worktree contains `7823b93ac`); the interim risks and the interim rule (explicit paths, never commit the log) | §2, §3, §6 |
| the remaining steps | copy → change the path → **byte check** → C2 with **`git rm -f`** (plain `git rm` refuses the locally modified file; checked) → verify. Lines appended since `7823b93ac` move to the local path and never enter history | §3, §4, §8 |
| tests | T10 against `7823b93ac`; T11 starts from "committed plus appended"; PF-7 redefined (`git rm -f` before the copy loses the appended lines) | §5 |
- **Rev 1.7:** PDGE's gaps (a) plan checks, (b) concurrency.

## 15 · Plan checks: the set, and the obsolete R12-14 assertion (Rev 1.7, gap (a))

**The disposition of R12-14.** The RV-12 plan check (`rv12_check.py`, written for Rev 1.5) asserts that §3 step 0 names where the Principal's confirmation of the **sample** is recorded (R12-14). **D-627 (2) removed the sample step** (`7823b93ac` is the commit-once; the Principal's "commit it" is its confirmation), so that assertion now fails **by design**. It is **not edited to pass and not weakened**. **What replaces it:** the D-627 check's assertion that step 0 records the commit-once as done by `7823b93ac` under D-627 (2) (`d627_check.py`, "step 0 not recorded as done by 7823b93ac").

**How the set is run, so a known failure cannot hide a new one.** The checks are committed with a runner in `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-checks/`:
- `run-plan-checks.py <repository root>` runs each check and compares its failing assertions **by name** with `expected-failures.json`: `rv12_check.py` → exactly `["R12-14 confirmation record not stated"]`; `d627_check.py` → exactly `["status not Rev 1.6 / D-627 (2)"]`; `rev17_check.py` → `[]`. *The D-627 check's status assertion is revision-specific: it asserts "Rev 1.6", so it fails by design from Rev 1.7 on. It is pinned, not edited; its other twelve assertions still run and pass.*
- **A new failure fails the run; so does an expected failure that no longer occurs** (an *unexpected* pass), so the pinned list can never go stale silently.
- The committed checks differ from the originals **only** in the repository path, replaced by `__REPO__` (one line each; the runner fills it in). Their assertions are byte-identical.

| Check | Original (scratch) SHA-256 | Committed SHA-256 |
|---|---|---|
| `rv12_check.py` (RV-12, Rev 1.5; history, still run) | `468be2bbf8a0506ff3b5a1a0adebbd4bece5a96fd08a34414045d952f05078de` | `cd2864f94263c8b6fc446716ea1b81570922e99cf249256c9f781ef28dd82d1f` |
| `d627_check.py` (Rev 1.6) | `bdebba103dd9c7033498be93998ef350ec6dd78d8e2ea6ed44de9ce48bf2e7f8` | `b22011ba46ad5921d44b6bc3f7ae3dd5c35ee1695efc21ee9e94b8da3e13bf45` |
| `rev17_check.py` (Rev 1.7) | `9687ed2e8ecbf58928f706dd34ad49ebd71197f7e4f83da232c8b789e3b55809` | `ca39fa9934f0e6bd3d6a0c23e4023f097af6575ba26a6924c62efa04a70bc9fb` |

`SHA256SUMS` in that folder covers the committed files.

## 16 · Concurrent sessions (Rev 1.7, gap (b))

**The hook's write model.** Every commit runs the post-commit hook **in the committing worktree**, which runs the working-tree observer once. The observer appends one JSON line with `file_put_contents($path, $line, FILE_APPEND)` (`test-presence-observer.php:51`), **without `LOCK_EX`**. Each worktree has its own working copy of the path, so **parallel worktrees never write the same file**; only sessions committing in the **same** worktree (today, the main tree) can write it concurrently.

**Can lines interleave or tear? Measured, 2026-12-14** (PHP 8.5.11, Linux 7.2.8): six processes each appended 400 lines with the observer's exact call, at 200, 10,000 and 70,000 bytes per line (committed lines reach 10,004 bytes), on **tmpfs and on btrfs** (the repository's filesystem). **7,200 lines per filesystem, 0 torn or interleaved, every writer's 400 lines intact.** `strace` shows why: one append is **one `write()`** of the whole line (70,025 bytes in one call) to a file opened for appending; Linux serialises such writes to a regular file. **Limits, stated:** this holds for a local Linux filesystem. It is not guaranteed on a **network** filesystem (e.g. NFS) or on **Windows**, and a write cut short (full disk, a killed process) can leave one partial line. **No fixture for interleaving:** the risk was not observed where the project runs. **A partial line is tolerated by the only reader** (`dashboard-renderer.php:55-58`): `json_decode` returns `null` and `?? false` skips it without an error; it is still counted in the line total. Recorded, not changed (out of scope).

**What happens during the move (§3 steps 1–5) if other sessions commit.** This risk is **real**, because the main tree is shared:
- **between steps 1 and 2** (the observer still writes the old path): the commit appends a line to the old path after the copy. Step 3 (i) sees the SHA-256 change and **stops**; without that check, `git rm -f` would lose the line (PF-8);
- **between steps 2 and 4** (the working-tree observer already writes the new path): the line lands **after** the copied prefix. Step 3 (ii)/(iv) accepts it; nothing is lost;
- **the shared index:** another session's commit while C2's files are **staged** would carry them into its own commit, or C2 would carry that session's staged files. Step 4 checks that the staged set is **exactly** C2's allowlist before committing, and that C2 changed exactly that after; otherwise **stop**.

**How the move is protected:** (1) **a commit hold** on the main tree for steps 1–5, requested from the other sessions as for D-625 (§8); (2) **fail-closed checks** that do not rely on the hold being kept (§3 steps 3 and 4). **T13** tests all three cases; **PF-8** shows the SHA-256 re-check is necessary.

**Unchanged from Rev 1.6:** the interim rule (stage explicit paths; never commit the log); **No hook or `.gitignore` change** before this revision is reviewed and authorised (D-627 (2)).
