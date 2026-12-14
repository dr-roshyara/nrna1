# PBDIGIT-456: the post-commit hook must not leave tracked changes behind — EP-01 implementation slice plan (test first)

- **Status:** PROPOSED, Rev 1.0, 2026-12-14. **Planning only** (D-601 (1)).
  - **No hook, script, CI or `.gitignore` change. No index change** (no `git rm --cached`).
- **Author:** Session A as **PD-Implementation-Engineer** (AST-025 `verify`, activation act ISSUED 2026-12-13).
- **Story:** PBDIGIT-456 (`docs/publicdigit/backlog/PBDIGIT-456-post-commit-hook-writes-tracked-file.md`). **Separate from PBDIGIT-455** (D-599 (3)).
- **Base commit:** `b631d30c6` (`election-flow-updated`).
- **Risk tier:** **R3** (classifier, 2026-12-14: `.husky/post-commit` R3 · `scripts/observations/git-hooks/post-commit` R1 · `scripts/observations/test-presence-observer.php` R1 · `.gitignore` R1 · `engineering/verification/observations/test-presence.jsonl` R1 · the new test R0).
  - **Review depth (D-585):** a full independent review, the Principal's approval with explicit risk acceptance, then a Build Authorisation (D-579).
- **Engineering briefing:** skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12).

## 1 · Objective

**After any commit, the working tree must be exactly as clean as it was before it** (D-586). The commit observation is still recorded, or deliberately ended, as the Principal chooses. Its failures become visible (D-303 (1)).

**D-593:**

| Question | Answer |
|---|---|
| Q1 · Minimum-capability step | none: supporting work |
| Q2 · Authorising decision | D-601 (1) (planning) |
| Q3 · Dependency it satisfies | safe commits in a shared tree; a precondition of PBDIGIT-455's "no post-commit write" (protocol X-1; PBDIGIT-455 plan §16) |
| Q4 · Evidence of completion | the tests of §5, an independent review, the Principal's acceptance |

## 2 · Evidence (verified 2026-12-14 at `b631d30c6`)

| # | Fact | Source |
|---|---|---|
| F-1 | `.husky/post-commit` runs `bash scripts/observations/git-hooks/post-commit \|\| true` | file |
| F-2 | That script runs `php scripts/observations/test-presence-observer.php HEAD~1..HEAD 2>/dev/null \|\| true`, then `observe.php --source=commit` (display only), `exit 0`. **Both failures are hidden** | file |
| F-3 | The observer appends one JSON line to `engineering/verification/observations/test-presence.jsonl` (`test-presence-observer.php:51`) and prints "observation appended …". **It printed this on each of Session A's commits today** | script; commit output |
| F-4 | The file is **tracked**. It was **last committed on 2026-08-04**. Since then **2,699 lines** have accumulated **uncommitted** in this working tree (`git diff --stat`) | git |
| F-5 | The sweeping commits PDGE cites (`b66953842`, `08dd819f9`) are **from 2026-08-04**. **None since then.** Explicit-path staging has kept it out, but the file is **permanently modified**, and any broad `git add` would sweep 2,699 lines into an unrelated commit | `git log -- <file>` |
| F-6 | Readers of the stream: `scripts/observations/recommendation-observer.php` and `dashboard-renderer.php`. **Both tolerate a missing file** (`is_file` checks) | files |
| F-7 | **Precedent in this repository:** another observation stream of the same directory, `/engineering/verification/observations/briefing.jsonl`, is **git-ignored as local operational evidence** (Principal decision C, EKS-85, `a589db3f8`) | `.gitignore:44-45` |
| F-8 | Five other `.jsonl` files and `DASHBOARD.md` in that directory are tracked. Their writers are on-demand scripts, not hooks. **They are outside this story** | `git ls-files` |
| F-9 | The script and stream belong to the engineering-observations lane (KnowledgeOS / EKS; `developer_guide/engineering_observations/`), created 2026-08-04 on the user's directive *"observations should happen automatically"* | file headers |

## 3 · The options (from the story), assessed

| Option | Effect | Assessment |
|---|---|---|
| **(a)** write to an untracked location elsewhere (e.g. under `$(git-dir)`) | keeps the data; the tree stays clean | works, but **changes the path for the two readers and the guides** (F-6, F-9): more change in another lane's code, for no gain over (b) |
| **(b)** stop tracking the file and ignore it | keeps the data, **at the same path**; the readers are unchanged; the tree stays clean | **recommended.** It follows the repository's own precedent for the sister stream (F-7). The smallest change. The history stays in git |
| **(c)** record it **before** the commit and stage it into the commit | the tree stays clean | **not recommended:** a hook would stage a file into every author's commit. That is the very D-586 hazard in a new form, and every commit diff gains an unrelated line |
| **(d)** remove the observation | the tree stays clean; the data stops | contradicts the user's 2026-08-04 directive (F-9). Only if the steward and the Principal decide the stream is no longer wanted |

**Recommendation: (b)**, plus visible failures. **The Principal decides** (the story says so), after hearing the steward.

## 4 · Scope of the slice (assuming option (b); revised before review if another option is chosen)

| File | Change | Tier |
|---|---|---|
| `.gitignore` | add `/engineering/verification/observations/test-presence.jsonl`, beside the `briefing.jsonl` line, with a one-line reason | R1 |
| the index | `git rm --cached engineering/verification/observations/test-presence.jsonl`. **The working file and its 2,699 lines stay on disk**; nothing is deleted locally. The commit records the untracking | R1 |
| `scripts/observations/git-hooks/post-commit` | replace `2>/dev/null \|\| true` with visible, non-blocking reporting: on failure print `post-commit observation FAILED (exit n): <reason>` to stderr, still exit 0. A post-commit hook cannot block a commit anyway | R1 |
| `.husky/post-commit` | keep the call; **drop `\|\| true`'s silence** only if needed for the message to reach the user (verified in RED) | **R3** |
| new `tests/Unit/Tooling/PostCommitHookTest.php` | §5 | R0 |
| `developer_guide/engineering_observations/02_test_presence_collector.md` | one short section: the stream is local, not tracked, and why | R0 |

**Not in scope:**
- the other observation files (F-8);
- `observe.php`;
- PBDIGIT-455;
- any other hook;
- PostToolUse observation hooks (they display only, per their headers);
- **deleting or rewriting any data**.

## 5 · Test-first plan (RED → GREEN)

The tests are hermetic:
- a temporary git repository with `core.hooksPath` set to a copy of the repository's `.husky/` hooks;
- copies of `scripts/observations/` and a tracked seed `test-presence.jsonl`;
- the style of `tests/Unit/Tooling/PublicDigitTodoSyncTest.php`.

**Tests run in a worktree, never in the main tree.**

| ID | Test | RED on base (expected reason) | GREEN |
|---|---|---|---|
| T1 | **a clean tree stays clean:** `git status --porcelain` is empty before a commit and empty after it | **RED:** `M engineering/verification/observations/test-presence.jsonl` after the commit | empty |
| T2 | the observation is still recorded: one more line in the file after the commit | passes on base: **a control that must stay green** | passes |
| T3 | the stream path is ignored (`git check-ignore`) and not tracked (`git ls-files`) | **RED** | passes |
| T4 | **a failure is visible:** with the observer made to fail (the observation directory unwritable in the fixture, or a fault-injecting observer copy), stderr contains `post-commit observation FAILED` | **RED:** nothing printed (`2>/dev/null`) | message shown |
| T5 | **a failure never aborts or undoes the commit:** after T4's failure the commit exists and `HEAD` moved | passes: a control | passes |
| T6 | the readers tolerate a missing stream (a fresh clone after untracking): `recommendation-observer.php` and `dashboard-renderer.php` exit 0 with no stream file | expected to pass (F-6): a control | passes |
| T7 | **negative:** the hook stages nothing (`git diff --cached` empty after the commit) and creates no commit | passes: a control | passes |

**Planted faults:**

| Fault | What it does | Must be caught by |
|---|---|---|
| PF-1 | restore the tracking | T1, T3 |
| PF-2 | restore `2>/dev/null` | T4 |
| PF-3 | make the hook `git add` the stream (option (c) by accident) | T7 |
| PF-4 | make the hook exit non-zero | T5 still green (git ignores post-commit exit) |

**Regression:**
- `tests/Unit/Tooling/` in full;
- one real commit in a **throw-away worktree** (never the main tree), showing that `git status` is unchanged.

## 6 · Risks

| Risk | Mitigation |
|---|---|
| The 2,699 uncommitted lines (Aug – Dec) are the only copy of four months of observations in this tree | (b) keeps them on disk. **Whether to commit them once before untracking, so that the history keeps them, is the steward's and the Principal's question (Q-456-2)** |
| Other clones and worktrees still track the file until they pull the untracking commit | the untracking is one commit; the file then becomes ignored everywhere; local copies stay |
| `git rm --cached` looks like a deletion in the diff | the commit message and the guide say "untracked, not deleted"; the reviewer checks the working file still exists (T2) |
| Changing another lane's script (F-9) | the steward is asked (Q-456-1); the change is limited to failure visibility |

## 7 · Questions

| # | Question | Who | Recommendation |
|---|---|---|---|
| Q-456-1 | Which option: (a), (b), (c) or (d)? | **the Principal**, after the stream's steward (the engineering-observations lane) | **(b)** |
| Q-456-2 | Before untracking, commit the 2,699 accumulated lines once, so that git history keeps them? Or leave them local only? | **the steward and the Principal** | commit once, in the same slice, as its own commit carrying PBDIGIT-456 |
| Q-456-3 | Is a message on stderr from a post-commit hook "visible enough" for D-303 (1)? (The commit already succeeded; the hook cannot block) | **the Principal** | yes |

## 8 · Next actions

1. PDGE records this plan.
2. **The Principal** answers Q-456-1 … Q-456-3, after hearing the steward, and commissions a **full R3 independent review**.
3. **The Principal** approves with risk acceptance, and issues a **Build Authorisation** naming:
   - the plan revision, base commit and allowlist (§4);
   - the operations, including `git rm --cached` of that one file;
   - the test plan (§5).
4. Session A builds test-first and hands it to review.

**Traceability:**
- **Decisions:** D-303 (1), D-585, D-586, D-593, D-599 (3), D-601 (1).
- **Stories:** PBDIGIT-456; PBDIGIT-455 (which depends on it).
- **Protocol:** DRAFT `3959f2f29`, E-5 and E-6.
- **Precedent:** `a589db3f8` (`briefing.jsonl` ignored).
