# PBDIGIT-456: the post-commit hook must not leave tracked changes behind — EP-01 implementation slice plan (test first)

- **Status:** PROPOSED, **Rev 1.5**, 2026-12-14: answers **RV-20261214-12** (ACCEPT WITH FINDINGS; `…-RV-20261214-12-records-rereview-report.md`, sha256 `45d23e0f…565c`, verified): R12-10, R12-11, R12-14; dispositions in §13. Rev 1.4: Rev 1.3 plus **D-621** (the slice's developer guide is a deliverable, before acceptance; named by `Guide:` in the acceptance effect, protocol Rev 8 `4870e78db`); §1 Q4, §4, §12. Rev 1.3: answers RV-20261214-10 (ACCEPT WITH FINDINGS; `…-RV-20261214-10-combined-R3-records-rereview-report.md`, sha256 `db95f463…d37b`, verified): N-04 (D-617 (3)), N-13, N-14 (D-618 (4)), N-11; dispositions in §11. Rev 1.2: Rev 1.1 plus the **D-613** rulings (§7); nothing else changes. **Planning only** (D-601 (1)).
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
| F-4 | The file is **tracked** and was **last committed on 2026-08-04**. **2,747 lines** have since accumulated uncommitted in the main tree (`git diff --numstat`). It holds 2,806 lines in all | git |
| F-5 | **Of the 20 worktrees, only the main tree holds local lines** (2,747). The other 19 hold none (`git -C <worktree> diff --numstat`, 2026-12-14) | git |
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

**How (b2) protects the data, in a fixed order (N-13).** Every commit fires the post-commit hook, which runs the **working-tree** observer, so the order decides where each commit's own observation line lands:

| Step | Action | Where this step's commit's observation line lands |
|---|---|---|
| 0 | **The sample** (D-618 (4)): PD-Implementation-Engineer samples the old-path lines and records the result in the slice's evidence (`docs/publicdigit/platform/evidence/<date>-pbdigit456/sample.md`: the machine check of F-9 plus 50 lines picked at fixed positions and read), and commits that file. **The Principal confirms it before step 3. Where the confirmation is recorded (R12-14):** a **register row** (a new D-number, written by PDGE from the Principal's answer) that cites `sample.md` by **path, commit and SHA-256**. Step 3 checks that the row exists and that the SHA-256 matches the file; if not, it stops. Stop here until confirmed | — (no commit of the stream) |
| 1 | **Copy** the old-path file to the new path `engineering/verification/observations/local/test-presence.jsonl` (`cp`, never `mv` yet). The new path now holds every old line | — |
| 2 | Change, **in the working tree only**: the observer writes to the new path, and the reader reads it; `.gitignore` ignores `/engineering/verification/observations/local/` | — |
| 3 | **Commit-once (C1)**, staging **only the old path** by explicit path: its 2,747 accumulated lines enter history (Q-456-2) | the **new** path (the working-tree observer already points there); the old path gets **no** stray line |
| 4 | Verify: the old path's content at C1 equals the first lines of the new path, byte for byte | — |
| 5 | **C2:** `git rm` the old path (index and working copy; its content is in C1 and in the new path), plus the observer, reader, wrapper, `.gitignore`, test and guides | the new path |
| 6 | Verify: no old-path file and no old-path line exist; the new path's line count = the old count + one per commit made in steps 3–5 | — |

**Afterwards:**
- checking out an old commit recreates the old path from history, and switching back removes it again; **both copies are already in history**;
- the new path is never touched (F-10 (C));
- the other worktrees have no local lines (F-5), so the merge deletes only unmodified copies whose content is in history.

**Residual, now tested (N-13):** a worktree that gains local lines at the old path **before** it merges the untracking commit has its merge **refused** (F-10 (B)). That is not a loss. The procedure is: append the old-path lines to the new path, discard the old-path change, then merge. It is fixture T12.

**Still hidden, stated (N-13):** `scripts/observations/git-hooks/post-commit:26` runs `observe.php … 2>/dev/null || true`. That call only **displays** advisories and writes no stream; its failures stay hidden. **It is out of scope** (§4), and it is recorded here as a known residual.

## 4 · Scope of the slice (assuming (b2); revised before review if another option is chosen)

| File | Change | Tier |
|---|---|---|
| `engineering/verification/observations/test-presence.jsonl` | **commit-once** of the 2,747 accumulated lines (Q-456-2), in its own commit carrying PBDIGIT-456, **after the sample recorded by PD-Implementation-Engineer and confirmed by the Principal** (D-618 (4)); order in §3 | R1 |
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
| **T9 (new, F-08)** | **a second worktree:** a worktree created before the untracking, with no local lines, merges the untracking commit. The merge succeeds, its new-path stream is unaffected, and the old path's content is in history (`git show <commit-once>:<old path>`) | — **Shown RED by PF-5** (with (b), the commit-once is skipped) | passes |
| **T11 (new, N-13)** | **the step order:** run steps 1–6 in a fixture, committing through the real hook. Afterwards: no old-path file; the old path untracked; no line lost or duplicated; the new path = the old lines, then one line per commit made in steps 3–5 | — **Shown RED by PF-7** | passes |
| **T12 (new, N-13)** | **a refused merge, then the procedure:** a second worktree with local old-path lines merges the untracking commit → refused; after the documented procedure, the merge succeeds and every local line is in its new path | — (a control for the procedure) | passes |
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
| **PF-7 (N-13)** | do the commit-once **before** changing the observer's path (steps 2 and 3 swapped) | T11 (a stray observation line is left at the old path) |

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
| **Personal data in the committed lines** (N-4) | machine check clean (F-9); **PD-Implementation-Engineer records a sample in the evidence and the Principal confirms it before the commit-once** (D-618 (4)) |
| `git rm` of the old path looks like a deletion in the diff | the commit message and the guide say "untracked and moved, not deleted" (the content is in C1 and in the new path); T10. *The index-only form is not used (R12-11): it would leave the old path as an untracked, unignored file, failing T1 and T11* |
| Changing another lane's scripts (the observer, the reader, the wrapper) | Q-456-1 ruled (D-613 (2)); the observer and wrapper changes need the Principal's explicit approval (D-617 (3)); the changes are limited to the path and failure visibility; the hook-body change is routed under D-603 (1) |

## 7 · Questions still with the Principal

**All three are ruled by D-613:**
1. **Q-456-1 = (b2)** (D-613 (2)).
2. **Q-456-2: commit the lines once, as its own commit, after the sample** (D-613 (2)). **The sample is run and recorded by PD-Implementation-Engineer, and confirmed by the Principal, before the commit-once (D-618 (4), replacing "the steward's sample"). It is a precondition** of the commit-once; the build stops before that commit until the sample is recorded.
3. **Q-456-3: a stderr warning with a non-zero exit is visible enough** (D-613 (3)). §4's observer (exit 1) and wrapper (stderr line) meet it.

*Hook-body scripts are shared configuration* (D-613 (1)): the wrapper change needs the Principal's explicit approval under D-603 (1).

## 8 · Next actions

1. PDGE records Rev 1.5. Any further review is the Principal's call.
2. ~~The Principal answers Q-456-1 … Q-456-3~~ **ruled, D-613**; the sample (step 0) is recorded by Session A and **confirmed by the Principal** before the commit-once (D-618 (4)), in a register row citing `sample.md`'s SHA-256 (R12-14).
3. **The Principal** approves, routing the hook body **and the observer** under D-603 (1) and D-617 (3), and issues a **Build Authorisation** naming:
   - the plan revision, base commit and allowlist (§4);
   - the operations **in §3's step order**: the copy, the commit-once of the old path, and **`git rm` of the old path (index and working tree; R12-11)**;
   - the test plan (§5).
4. Session A builds test-first and hands it to review.

**Traceability:**
- **Decisions:** D-303 (1), D-585, D-586, D-593, D-599 (3), D-601 (1), D-603 (1), D-604, D-611 (1), **D-613 (1)–(3)**, **D-617 (3)**, **D-618 (4)**.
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
