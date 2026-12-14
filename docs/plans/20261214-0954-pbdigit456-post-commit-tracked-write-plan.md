# PBDIGIT-456: the post-commit hook must not leave tracked changes behind — EP-01 implementation slice plan (test first)

- **Status:** ACCEPTED as Rev 2.1 (D-644 (2)); **Rev 2.2**, 2026-12-14, under **D-645** (the build's two scope stops, ruled): §4 gains the move script (D-645 (1)), `recommendation-observer.php` line 49 (D-645 (4)) and `eks_briefing/02` line 194 (D-645 (5)); F-6 corrected; §5: T9 does not catch PF-5, T8 does (D-645 (5)), and T16 (D-645 (4)). **§3's procedure is unchanged.** Verified by PDGE (D-645 (3)). Dispositions: §21. Rev 2.1: answers RV-20261214-16 (`1a53907e…d42b`) for S1, under **D-643 (1)**: **R16-01** the recovery R is fail-closed whether or not the commit hold is kept (a step of its own: rename out, journalled append with a defined byte check, non-overwriting `ln` put-back, late-write check, resume; T13 (viii-b); PF-15 … PF-17; `r-recovery.*`); **R16-02** the refused-rollback state names the re-created old-path file and the diagnostic includes the old path; case E's reason completed; **R16-03** stale lines (protocol Rev 13 current); O-1, O-2. Verified by PDGE (D-643 (2)). Dispositions: §20. Rev 2.0: answers RV-20261214-15 (`f79e768d…4abd`) for S1, under **D-640 (1), (3), (4) (a)**: **R15-01** step 4 (b)'s refusal uses 4 (c)'s rule (move back only if the old path is absent, else stop and keep both; T13 (viii), PF-14; the `commit -a` deletion variant among the risks); **R15-02** the allowlist defined once (§4), 3b's handling of the old path, the continuations after a 4 (c) refusal; **R15-03 (a)** stale lines; **R15-04** step 4's evidence claim limited to the cases shown (now A–G); §8's risk list completed with RV-15 Q5's items; the interim rule listed as unreliable until the Principal's delivery test is recorded (D-640 (3)). Dispositions: §19. Rev 1.9: answers RV-20261214-14 (`f8c06243…ab8f`) for S3, under **D-636 (1), (2)**: **R14-01** a verify-or-stop check before publication (step 3b) and git's own refusing update instead of `reset`/`checkout` (step 4; T13 (v)–(vii); PF-12); **R14-02** step 7 writes C2's observation line; T11 aligned (T15; PF-13); **R14-03** step 1 preconditions, step 3's continuation; **R14-04** the ignore claim limited to this clone, with the reason; **R14-05 (a)** stale lines, PF-7 redefined; **R14-06** F-4's split shown by reflog, the `--only` refusal filed, re-runs dated. Dispositions: §18. Rev 1.8: answers RV-20261214-13 (`e0607787…1372`) for S3, under D-632 (4) and D-633: **R13-03** an append-only reconciliation replaces the lossy restart (§3 step 5; T13 (iv); PF-9); **R13-04** a mechanical guard: the ignore in `.git/info/exclude` before the copy, C2 built from a private index and published by compare-and-swap, a defined recovery (§3; PF-10, PF-11); **R13-05** the runner fails closed (§15); **R13-07** stale lines corrected; **R13-09** the evidence is filed and F-4/F-5 explained (`docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/`); **Q6** the base commit. Dispositions: §17. Rev 1.7: closes PDGE's two gaps in Rev 1.6: **(a)** the plan-check set and the obsolete R12-14 assertion (§15); **(b)** concurrent sessions: the observer's write model, measured, and the protection of the move (§16; §3 steps 1–5, T13, PF-8). Otherwise as Rev 1.6. Rev 1.6: re-based on **D-627 (2)**: `7823b93ac` (EKS-GE, on the Principal's "commit it") **counts as this slice's commit-once**; the Principal's instruction is the confirmation for that one commit. The remaining steps (the move, the ignore, the hook) stay and come back for review; **no hook or `.gitignore` change until this revision is reviewed and authorised**. §2, §3, §4, §5, §6, §7, §8, §14. Rev 1.5: answers **RV-20261214-12** (ACCEPT WITH FINDINGS; `…-RV-20261214-12-records-rereview-report.md`, sha256 `45d23e0f…565c`, verified): R12-10, R12-11, R12-14; dispositions in §13. Rev 1.4: Rev 1.3 plus **D-621** (the slice's developer guide is a deliverable, before acceptance; named by `Guide:` in the acceptance effect, protocol Rev 8 `4870e78db`); §1 Q4, §4, §12. Rev 1.3: answers RV-20261214-10 (ACCEPT WITH FINDINGS; `…-RV-20261214-10-combined-R3-records-rereview-report.md`, sha256 `db95f463…d37b`, verified): N-04 (D-617 (3)), N-13, N-14 (D-618 (4)), N-11; dispositions in §11. Rev 1.2: Rev 1.1 plus the **D-613** rulings (§7); nothing else changes. **Planning only** (D-601 (1)).
  - Rev 1.1 answers RV-20261214-07, which D-611 (1) says counts by its run 2 (`docs/publicdigit/reviews/2026-12-14-RV-20261214-07-combined-R3-review-report-run2.md`, sha256 `5ce68684…37aa6`, verified). Run 2's verdict on this plan: **ACCEPT WITH FINDINGS**, with F-08 (MAJOR) and F-09. Run 1's S3-D1 … S3-D3 (`…-report-run1.md`, `9070285f…683a`) are corrections. **Dispositions are in §10.**
  - **No hook, script, CI or `.gitignore` change. No index change** (no `git rm`).
- **Author:** Session A as **PD-Implementation-Engineer** (AST-025 `verify`, activation act ISSUED 2026-12-13).
- **Story:** PBDIGIT-456 (`docs/publicdigit/backlog/PBDIGIT-456-post-commit-hook-writes-tracked-file.md`). **Separate from PBDIGIT-455** (D-599 (3)).
- **Base commit:** `abb5abd64` (`election-flow-updated`, D-633; contains `7823b93ac`), or the commit that carries this revision. The Build Authorisation names the base; §3 step 1 records the actual HEAD (H1) at the move. Earlier bases: `85fca1de5` (Rev 1.1 … 1.7), `b631d30c6` (Rev 1.0).
- **Risk tier, reclassified (S3-D3):** **R1.** From `npm run engineering-path:classify` on 2026-12-14:
  - R1: `.gitignore`, `scripts/observations/git-hooks/post-commit`, `scripts/observations/test-presence-observer.php` and `scripts/observations/dashboard-renderer.php`;
  - R0: `tests/Unit/Tooling/PostCommitHookTest.php`.
  - **`.husky/post-commit` is no longer changed** (F-09: its `|| true` does not silence stderr), so the R3 path is gone.
  - **Shared configuration, routed to the Principal (D-603 (1); D-613 (1); D-617 (3); PD-Architect N-3):** **both** `scripts/observations/git-hooks/post-commit` (the hook body) **and `scripts/observations/test-presence-observer.php`** (run by it on every commit, `post-commit:16`) need **the Principal's explicit approval**, whatever the tier. D-617 (3) extends the rule to code that shared hooks run **indirectly** (N-04).
  - **Review depth:** full review RV-20261214-07, re-reviewed in RV-20261214-10, RV-20261214-12, **RV-20261214-13** and re-checked in **RV-20261214-14**, **RV-20261214-15** and **RV-20261214-16**; Rev 2.1 is verified by PDGE (D-643 (2)). The build still gets its independent review.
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
| F-4 | The file is **tracked**. It was last committed on 2026-08-04 (58 lines), then **committed again in `7823b93ac`** (2026-12-14, EKS-GE, on the Principal's "commit it"): **2,870 lines** at that commit. **Since then every commit made in a worktree appends to that worktree's copy.** *Why fewer lines than commits (R13-09):* the hook is a **post-commit** hook, so it fires only for commits **made in that worktree**, and not for merge commits (`git merge` runs **post-merge**). Re-counted on 2026-12-14T14:37Z at `e1c385d91`: 53 commits after `7823b93ac` on HEAD = **30 made in the main tree (one line each)** + **3 merge commits** (C-1a, G-1b, O-1; no line) + **20 made in other worktrees**, **shown, not inferred (R14-06): each of the 20 has a `commit` entry in the HEAD reflog of the worktree that made it** (13 `pbdigit446-c1a`, 3 `pbdigit447-g1b`, 4 `pbdigit448-o1`); the main tree holds **31 lines** (the 30 plus `7823b93ac`'s own). The counts grow with every commit; the split is what matters. Script and output: `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/f4-f5-accounting.*` | git |
| F-5 | **Only the main tree holds local lines.** *Why (R13-09):* each worktree has its **own copy** of the tracked file, and the other 15 existing worktrees are at commits that **do not contain `7823b93ac`** and have had **no commit since** their copy was last clean, so their copies are unmodified (0 lines each, re-counted at `abb5abd64`). A commit made there later **would** grow that worktree's copy: T12 and §3's "Afterwards" cover that case. Four registered worktrees under another session's scratch folder no longer exist on disk. Script and output: `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/f4-f5-accounting.*` | git |
| F-6 | **Readers, corrected again in Rev 2.2 (D-645 (4)):** **two** scripts read the stream: `scripts/observations/dashboard-renderer.php:53-54` (tolerates a missing file, `is_file`) and **`scripts/observations/recommendation-observer.php:49`** (`$readJsonl($obsDir . '/test-presence.jsonl')`, which returns `[]` for a missing file, so after the move it would stop the test-presence recommendations **silently**; run on demand, not by a hook). *Rev 1.1 … 2.1 said `recommendation-observer.php` does not read the stream; that was wrong (found in the build at `8fb968dc8`).* Developer guides that name the path: `developer_guide/engineering_observations/02_…`, `04_…`, `developer_guide/frontend/01_…`, and `developer_guide/eks_briefing/02_cli_and_observation.md:194`; `developer_guide/knowledgeos/01_…` names only the observer script, not the path | `git grep`, at `8fb968dc8` |
| F-7 | **Precedent:** the sister stream `briefing.jsonl` in the same directory is git-ignored as local operational evidence (`.gitignore:44-45`, `a589db3f8`) | `.gitignore` |
| F-8 | Five other `.jsonl` files and `DASHBOARD.md` in that directory are tracked. Their writers are on-demand scripts, not hooks. **They are outside this story** | `git ls-files` |
| F-9 | **What the lines contain (PD-Architect N-4, a machine check):** all **2,870 lines committed in `7823b93ac`** parse as JSON. The only keys are `ts`, `range`, `commit`, `production_changed`, `tests_changed`, `production_without_tests`, `production_files`, `test_files`. Those are commit metadata, counts and **repository-relative** file paths. **No line contains an e-mail-like string, a `/home/` path or a `C:\` path.** *A machine check over the committed content; under D-627 (2) the Principal's "commit it" is the confirmation, and there is no separate sample step* | a script over `git show 7823b93ac:<path>`, 2026-12-14 |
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
| 1 | **Preconditions, verify or stop (R14-03):** `git symbolic-ref HEAD` in the main tree is `refs/heads/election-flow-updated`; **no other worktree has that branch checked out** (`git worktree list --porcelain`); **no merge, rebase, cherry-pick or revert is in progress** in the main tree (none of `MERGE_HEAD`, `CHERRY_PICK_HEAD`, `REVERT_HEAD`, `rebase-merge/`, `rebase-apply/` under `git rev-parse --git-path`). **Ignore first, mechanically (R13-04 (c)).** Add `/engineering/verification/observations/local/` and the old path to **`.git/info/exclude`** (local to **this clone**, never committable, shared by its worktrees); verify with `git check-ignore -v` on the new path. Record **H1** = HEAD and **B** = the accepted build commit (the slice is written and tested in its own build worktree, never in the main tree). **Verify or stop:** no C2 path changed between `merge-base(B, H1)` and H1 | — |
| 2 | **Build C2 off the shared index and working tree (R13-04 (a), (b)).** In a **private index** (`GIT_INDEX_FILE` = a file outside the repository): `read-tree H1`; take exactly the allowlist paths (§4) from B (`git ls-tree B -- <allowlist> \| git update-index --index-info`); `rm --cached` the old path; `write-tree`; **`git commit-tree -p H1`** → C2, on no branch yet. Nothing is staged in the shared index and no working-tree file changes, so **no other session's commit can sweep C2's files, and C2 cannot carry another session's staged file**. *Disclosed:* `commit-tree` runs no hooks; the only pre-commit hook is **advisory** (`.husky/pre-commit` always exits 0), and B passed its checks and tests in the build worktree. If the Build Authorisation names C2 as the slice's merge, B is a second parent (`-p H1 -p B`), same tree | — |
| 3 | **Record, then copy.** Record the **SHA-256 (s1)** and line count of the old path's working file; **copy** it (`cp`, never `mv`) to the new path `engineering/verification/observations/local/test-presence.jsonl` (already ignored, step 1). **Verify or stop:** the copy is byte-identical to the old file, and its first 2,870 lines are byte-identical to `git show 7823b93ac:<old path>`. **If not (R14-03):** `rm -f` the new-path copy and return to step 1. That is safe, because **before step 4 nothing writes the new path**; the old file is untouched | the **old** path (the observer still writes there) |
| 3b | **Other sessions' work, verify or stop (D-636 (1), R14-01):** immediately before step 4, every C2 path (the allowlist, §4) has **no staged change** (`git diff --cached --quiet H1 -- <allowlist>`), **no uncommitted change** (`git diff --quiet -- <allowlist>`), and **no untracked file** at an added path (`git ls-files --others -- <added paths>` empty). **The old path (R15-02 (a)):** its **index entry** must equal H1's (`git diff --cached --quiet H1 -- <old path>`: staged log lines would make step 4 (c) refuse anyway); its **working file** is not checked, because it is always modified in the interim (F-4). **If any check fails: stop, overwrite nothing,** `rm -f` the new-path copy, and report which path and which session's change, if known. The move restarts at step 1 once the owner has committed or moved the change | — |
| 4 | **Publish C2, letting git refuse (R14-01).** **(a)** Move the old working file **aside** into the ignored local folder (`mv` to `…/local/old-path-aside.jsonl`; same filesystem). **(b) Compare-and-swap:** `git update-ref -m <subject> refs/heads/election-flow-updated C2 H1`. **Refused** if anything moved the branch since step 1, which in the main tree means a commit, whose post-commit hook (still the old observer) may have **re-created the old path** with its line (R15-01). **Then (D-640 (1)):** put the aside file back **only if the old path is absent**, and only by the non-overwriting link of R5; **if the old path exists, run recovery R** (the next row), which never overwrites it and keeps both files until every line of the re-created file is proven in the aside file. After R, `rm -f` the new-path copy (nothing writes it yet) and return to step 1. **(c) `git read-tree -m -u H1 C2`**: git's two-tree update (as a branch switch does) brings the shared index and working tree from H1 to C2 for the paths that differ, and **refuses, changing nothing, if any C2 path has a staged, uncommitted or untracked change**. It replaces Rev 1.8's path-limited reset and checkout of C2's paths. **On refusal:** the ref goes **back to H1** by compare-and-swap (`git update-ref <branch> H1 C2`). **If the rollback succeeds (R15-02 (b)):** the same rule as (b) for the aside file (back only if the old path is absent; otherwise recovery R); then `rm -f` the new-path copy and return to step 1 once 3b's blocking change is resolved. **If the rollback is refused** (a commit X was made on top of C2 between (b) and (c)): **stop, run nothing further, keep every file**. The state for whoever corrects it forward (R16-02): the branch is at X (child of C2); the shared index and working tree are still at H1 for C2's paths; **X's post-commit hook ran the old observer and re-created the old path, so the re-created old-path file holds X's line(s)**, which are in neither the aside file nor the new-path copy; and X, made from the full shared index, may have **reverted C2's paths and brought back the tracked old path** (`git diff C2 X -- <allowlist> <old path>` shows both). Nothing is lost while every file is kept (C2 is in history; the log lines are in the aside file, the new-path copy and the re-created old-path file). Correction only forward, under authorisation: **first run R's R1–R4** to move the re-created file out and merge its lines into the aside file; then a new commit re-applying C2's paths and removing the old path; then 4 (c)'s update for them; then steps 5–7 (step 5 reconciles the aside file, now holding X's lines). **Evidence (R15-04), single-process:** `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/c2-publish-guard.*` shows: a foreign **staged** change (case A) and a foreign **unstaged** change outside C2's paths (case F) survive; changes on C2 paths are refused and preserved (B, C, D); a commit in the 4 (a)–(b) window, with the rule, keeps its line (G) and, with an unconditional `mv`, loses it (G′, PF-14); case E (a refused (c) with a successful rollback and a re-created old path) is **constructed**: in the real main tree only a commit re-creates the old path; a commit before (b) refuses (b) (case G), and a commit between (b) and (c) makes the **rollback itself** refused, the state just described (R16-02). So E's configuration does not arise from a real hook. Everything beyond these cases is T13's. From (c) on, the working-tree observer writes the **new** path | no line for C2 (`commit-tree` runs no post-commit hook); step 7 writes it |
| R | **Recovery when the old path was re-created while the log was aside (D-643 (1), R16-01): fail-closed, whether or not the commit hold is kept.** Names: A = the aside file; O = the old path. Nothing ever writes over O, and every file stays until its lines are proven elsewhere. **R1** rename O out to the next numbered file `…/local/R-<n>.jsonl` (atomic; a later hook re-creates O, it never writes into Rn's name). **R2** write a journal `…/local/R.journal` (via a temporary file and rename) holding Rn, **S0 = A's size**, sha256(A[0:S0]) and sha256(Rn). **R3** append Rn's bytes to A in one append; **verify: A[0:S0] is unchanged and A[S0:] is exactly Rn's bytes**, which is "aside after = aside before ⊎ re-created" as bytes (it implies the multisets). **R4** rename Rn to `Rn.merged`, record its merged size and hash, delete the journal. **R5** put A back with **`ln` A O** (link(2) refuses if O exists, so it **never overwrites**); then remove A's name. If `ln` is refused (another commit re-created O during R1–R4), repeat from R1 (at most three times, then **stop with every file kept**). **R6 late writes:** a hook that opened O before R1's rename writes into the renamed file; so after R5, every `R-<n>.jsonl.merged` is checked: its merged bytes unchanged (else **stop**), and any bytes beyond its merged size are appended to O. **Resume after an interruption:** if the journal exists: when A's size is S0 + size(Rn) and A[S0:] equals Rn, continue at R4; otherwise **truncate A to S0** (beyond S0 lies only R's own partial append; A is written by nothing else) and redo R3. Without a journal, continue at the first of R4–R6 not yet done (`.merged` names and A's presence show which). **Checked, single-process:** `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/r-recovery.*` (R-a … R-e; faults R-b′, R-c′) | lines of commits during R land in a re-created O and are folded in by the next R1 or by R6 |
| 5 | **Reconcile, append-only (R13-03).** The new path is **never truncated or overwritten** after step 4. Verify the aside file **begins with** step 3's copy (it is append-only; otherwise **stop**, keep both files). Append each aside line **after** that prefix (commits whose hooks wrote the old path after step 3) to the new path, one append per line as the observer does. **Verify:** every line of the aside file occurs in the new path (as a multiset); the new path begins with step 3's copy; every other line is a well-formed observation line. Then `rm -f` the aside file, only after the check passes. *No restart discards anything:* the only retries (steps 3, 3b, 4) happen before any observer writes the new path. Line order in the local stream is not chronological; `ts` is, and the only reader counts lines (`dashboard-renderer.php:55-58`). *This replaces Rev 1.6's `git rm -f` in the shared index (R12-11): its intent, that the old path ends **untracked in the index and absent from the working tree**, is kept by steps 2 and 4 and checked in step 6 (iv).* | lines of commits after step 4 land in the new path |
| 6 | **Verify after the fact:** (i) `git diff-tree C2` = exactly the allowlist plus the old path's deletion; (ii) `git diff --quiet C2 HEAD -- <allowlist> <old path>` (no later commit, e.g. one made from a stale shared index between step 4 (b) and (c), reverted C2's paths); (iii) the shared index and working tree equal C2 for C2's paths (by construction of step 4 (c)); (iv) the old path is untracked and absent; (v) `git log 7823b93ac..H1 -- <old path>` is empty (no other session's broad commit swept log lines into history before C2). **Recovery, on any failure:** **stop**; delete nothing; keep both stream files; history is **never rewritten** (no `reset --hard`, no amend, no force); report the failing check to PDGE. Correction only forward, by a new commit under authorisation: for (ii), re-apply C2's paths; for (v), the swept lines cannot leave history without a rewrite, so they are reported to the Principal with F-9's machine check rerun on them | — |
| 7 | **C2's observation line (D-636 (2), R14-02).** Run the observer once over C2's own range: `php scripts/observations/test-presence-observer.php H1..C2`. It appends one line to the new path whose `commit` field is **C2** (§4: the observer takes `commit` from the range's right end, so a commit made by another session since does not change it). **Verify** the line exists once and names C2. Then remove the old-path entry from `.git/info/exclude` (the file is gone; R14-04) | C2's own line, written explicitly |

**Afterwards:**
- checking out an old commit recreates the old path from history, and switching back removes it again; **its committed content is in history (`7823b93ac`)**. *The `.git/info/exclude` entry for the old path covers the move window **in this clone only** (R14-04) and is removed at step 7. It is deliberately **not** extended to the committed `.gitignore`: an ignored file is silently overwritten when a checkout tracks it again, while an unignored one makes git refuse (F-10 (A)), so ignoring the old path in other clones would put a stray old-path file with local lines at risk. Other clones are protected by T12's move-then-merge procedure instead.*;
- the new path is never touched (F-10 (C));
- the other worktrees have no local lines (F-5), so the merge deletes only unmodified copies whose content is in history.

**Residual, now tested (N-13):** a worktree that gains local lines at the old path **before** it merges the untracking commit has its merge **refused** (F-10 (B)). That is not a loss. The procedure is: append the old-path lines to the new path, discard the old-path change, then merge. It is fixture T12.

**Still hidden, stated (N-13):** `scripts/observations/git-hooks/post-commit:26` runs `observe.php … 2>/dev/null || true`. That call only **displays** advisories and writes no stream; its failures stay hidden. **It is out of scope** (§4), and it is recorded here as a known residual.

## 4 · Scope of the slice (assuming (b2); revised before review if another option is chosen)

**The allowlist, defined once (R15-02 (a)):** C2's **allowlist** is every file row of this table **except the first** (the old path, which C2 removes; it is not "a C2 path" for steps 3b and 4). Step 6 (i)'s "the allowlist plus the old path's deletion" therefore names C2's whole change. *Added paths* are the allowlist paths absent at H1 (the new test, the new guide). **Row 2 ("the working file", the ignored new local path) is not a C2 path** either (O-1): C2 never commits it, and steps 3b and 4 never check it.

| File | Change | Tier |
|---|---|---|
| `engineering/verification/observations/test-presence.jsonl` | **no stream content committed by this slice:** the commit-once is `7823b93ac` (D-627 (2)). C2 removes the old path from the index (built in a private index, §3 step 2); its working file is moved aside, reconciled into the new path and removed (§3 steps 4–5) | R1 |
| the working file | **moved** (never deleted) to `engineering/verification/observations/local/test-presence.jsonl` | — |
| `.gitignore` | add `/engineering/verification/observations/local/`, beside the `briefing.jsonl` line, with a one-line reason | R1 |
| `scripts/observations/test-presence-observer.php` (**run by the hook: the Principal's explicit approval, D-617 (3)**) | **(F-09, now in scope)** write to the new path. **The `commit` field is taken from the range's right end** (`git rev-parse --short <end>`), so the default range `HEAD~1..HEAD` is unchanged and §3 step 7's `H1..C2` names C2 (D-636 (2); T15). **Check the results of `mkdir` and `file_put_contents`.** On failure, print `test-presence observation FAILED: cannot write <repo-relative path>` to stderr and **exit 1**. Print "observation appended" only on success | R1 |
| `scripts/observations/git-hooks/post-commit` | replace `2>/dev/null \|\| true` with visible, non-blocking reporting. On a non-zero exit, print `post-commit observation FAILED (exit n): <the observer's stderr line>` to stderr, then still `exit 0` (a post-commit hook cannot block a commit anyway) | R1 + **the Principal's explicit approval (D-603 (1), D-613 (1))** |
| `scripts/observations/dashboard-renderer.php` | line 53: read the new path | R1 |
| `scripts/observations/recommendation-observer.php` (**D-645 (4)**) | **line 49 only:** read the new path. The `evidence_refs` label `'test-presence.jsonl'` stays unchanged (recommendation ids and dedup unaffected). Not run by a hook | R1 |
| `scripts/observations/move-test-presence-stream.sh` (**D-645 (1)**) | **new:** the executable form of §3 steps 1–7, 3b and R, **exactly as written there (§3 unchanged)**, with **test-only injection points** between the steps (inert unless a test sets them). The tests (T3, T10, T11, T13, T14, T15) run it on fixtures; **the real move runs the same script**. It is in C2 | R1 |
| new `tests/Unit/Tooling/PostCommitHookTest.php` | §5 | R0 |
| **the slice's developer guide (D-621), a deliverable written by PD-Implementation-Engineer and committed with the slice, before acceptance:** **new** `developer_guide/engineering_observations/12_test_presence_local_stream.md`, plus a row in that area's `00_index.md` | purpose · where it fits · key files (the hook body, the observer, the reader, the wrapper) · decisions (D-613 (1)–(3), D-617 (3), D-627 (2), D-632 (4)) · how it works: the stream is local and never tracked, the step order of §3, the history up to the commit-once · how to use: the move-then-merge procedure for other worktrees · testing (T1 … T13) · pitfalls (the hidden `observe.php` residual) · traceability. **Its path is the `Guide:` field of the acceptance effect**; the machine checks that it **is a blob** at the accepted commit (`git cat-file -t` = `blob`), PD-Reviewer and the Principal judge it | R0 |
| updates to existing guides: `developer_guide/engineering_observations/02_test_presence_collector.md` (and the path mentions in `04_…`, `frontend/01_…`; `knowledgeos/01_…` names no path, F-6) | the new path; a pointer to guide 12 | R0 |
| `developer_guide/eks_briefing/02_cli_and_observation.md` (**D-645 (5)**) | **line 194 only:** the test-presence log now sits in the `local/` folder, not beside `briefing.jsonl` | R0 |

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
| **T9 (new, F-08)** | **a second worktree:** a worktree created before the untracking, with no local lines, merges the untracking commit. The merge succeeds, its new-path stream is unaffected, and the old path's content is in history (`git show 7823b93ac:<old path>`) | — a control. **Corrected in Rev 2.2 (D-645 (5)):** with no local lines, option (b) loses nothing on a merge, so T9 does **not** catch PF-5; T8 does | passes |
| **T11 (new, N-13; D-627 (2))** | **the step order, from today's state:** a fixture repository whose log is committed (as at `7823b93ac`) **with lines appended since, uncommitted**; run §3 steps 1–7 (C2 through `commit-tree`, **no hook**; its line written by **step 7**), other commits through the real hook. Afterwards: no old-path file; the old path untracked; no line lost or duplicated; **the new path begins with the committed 2,870 lines followed by the lines appended before step 3 (the prefix), and as a multiset equals those, plus the lines reconciled in step 5, plus one line per later commit, plus exactly one line naming C2 (step 7)**. No order beyond the prefix is asserted (step 5) | — **Shown RED by PF-7** | passes |
| **T13 (§16; Rev 1.8)** | **the move under concurrent commits** (fixture repository, real hook, a second committer): (i) a commit **between steps 1 and 4** moves the branch → step 4's compare-and-swap is **refused**, nothing changed, the move restarts at step 1 and ends with every line; (ii) a commit whose hook writes the old path **after step 3** → step 5 appends that line to the new path; (iii) another committer has a file **staged** and runs `git commit -a` during steps 1–4 → C2 contains exactly its allowlist, the other commit contains none of C2's files, and the staged file stays the other session's; **(iv) (i) and (ii) combined, plus a commit after step 4** (lines in both the old path after the copy and the new path) → after step 5 every line is in the new path exactly once and none is lost; **(v) R14-01, D-636 (1):** another session has an **uncommitted edit** (and, separately, a staged edit and an untracked file at an added path) on a C2 path before step 3b → **step 3b stops**, nothing is overwritten, the branch is unmoved; **(vi)** the same uncommitted edit made **after** step 3b → step 4 (c) is **refused by git**, the ref is back at H1, the edit and the other session's staged files are intact; **(vii)** a hook re-creates the old path between step 4 (a) and (c) → refused, stop, both files kept; **(viii) R15-01, D-640 (1):** another committer commits **between step 4 (a) and 4 (b)**; its hook re-creates the old path with its line → 4 (b) is refused, the aside file is **not** moved over the re-created file, the move stops with both files, and after recovery (R) every line, including the window commit's, is present exactly once; **(viii-b) R16-01:** as (viii), and **a second commit during R** (its hook re-creates O between R4 and R5, and separately writes into the renamed file after R3 read it) → R5's `ln` is refused and R repeats, R6 picks up the late write; every line is present exactly once, **with and without the commit hold**; **(viii-c)** R interrupted after R3 (and, separately, in the middle of R3's append) and resumed → no line duplicated or lost | — **Shown RED by PF-8, PF-9, PF-10, PF-12, PF-14, PF-15, PF-16, PF-17** | passes |
| **T15 (Rev 1.9, D-636 (2))** | **C2's observation:** after step 7 the new path holds exactly one line whose `commit` is C2, also when another commit moved HEAD after C2; the hook's default range still names HEAD | — **Shown RED by PF-13** | passes |
| **T16 (Rev 2.2, D-645 (4))** | **the second reader follows:** with the stream at the new path, `recommendation-observer.php` assembles the `test_presence` fact (its last line's `production_without_tests`) | **RED** on base (it reads the old path, finds none) | passes |
| **T14 (Rev 1.8)** | **ignore before the copy:** a `git add -A` between steps 3 and 4 does not stage the new path; after step 6, `git add -A` does not stage the old path | — **Shown RED by PF-11** | passes |
| **T12 (new, N-13)** | **a refused merge, then the procedure:** a second worktree with local old-path lines merges the untracking commit → refused; after the documented procedure, the merge succeeds and every local line is in its new path | — (a control for the procedure) | passes |
| **T10 (D-627 (2))** | **the commit-once's history is intact:** `git show 7823b93ac:<old path>` has 2,870 lines, and the new path's first 2,870 lines are byte-identical to it | **RED** (no new path on base) | passes |

**Planted faults:**

| Fault | What it does | Must be caught by |
|---|---|---|
| PF-1 | restore the tracking | T1, T3 |
| PF-2 | restore `2>/dev/null` in the wrapper | T4 |
| PF-3 | make the hook `git add` the stream (option (c) by accident) | T7 |
| PF-4 | make the hook exit non-zero | T5 still green (git ignores the post-commit exit) |
| **PF-5 (F-08)** | implement **(b)**: untrack and ignore at the **old** path, with no move and no commit-once | **T8 RED** (local lines lost on checkout and back); T10 RED; not T9 (D-645 (5): shown in the build) |
| **PF-6 (F-09)** | the observer ignores the result of `file_put_contents` again | T4 |
| **PF-8 (§16)** | step 5 skips the reconciliation and removes the old file at once | T13 (ii), (iv): the line written to the old path after the copy is lost |
| **PF-9 (R13-03)** | the Rev 1.7 restart: on a mismatch, discard the new-path copy and copy again | T13 (iv): lines written to the new path after step 4 are lost |
| **PF-10 (R13-04)** | C2 committed from the shared index (`git add` + `git commit`) | T13 (iii): the other session's staged file enters C2, or C2's files enter the other commit |
| **PF-12 (R14-01)** | step 4 uses Rev 1.8's `git reset -q --` + `git checkout C2 --` instead of `read-tree -m -u` | T13 (vi): the other session's uncommitted edit is overwritten |
| **PF-14 (R15-01)** | step 4 (b)'s refusal moves the aside file back **unconditionally** (Rev 1.9) | T13 (viii): the window commit's line is overwritten and lost (shown in `c2-publish-guard.out`, case G′) |
| **PF-15 (R16-01)** | R's put-back uses `mv` A O (overwrite) instead of `ln` | T13 (viii-b): the second commit's line, written to the re-created O, is overwritten and lost (`r-recovery.out`, R-b′) |
| **PF-16 (R16-01)** | resume re-runs R3 without the journal check | T13 (viii-c): Rn's lines appear twice (`r-recovery.out`, R-c′) |
| **PF-17 (R16-01)** | R omits R6 | T13 (viii-b): the late write into the renamed file never reaches O |
| **PF-13 (R14-02)** | the observer takes `commit` from HEAD, not from the range's end | T15: with HEAD moved past C2, step 7's line names the wrong commit |
| **PF-11 (R13-04 (c))** | the ignore added in the working-tree `.gitignore` at step 4 instead of `.git/info/exclude` at step 1 | T14: `git add -A` stages the new path |
| **PF-7 (N-13; D-627 (2))** | remove the old path's working (aside) file **before** step 5's reconciliation (Rev 1.9; Rev 1.6's form, "`git rm -f` before the copy", no longer describes any step) | T11 (the appended lines are lost) |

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
| **The observations** (2,870 committed lines plus the lines appended since) | the committed lines are in history (`7823b93ac`); the appended lines are copied and byte-checked (§3 step 3), and later ones reconciled append-only (step 5) before the aside file is removed; T10, T11 |
| **Personal data in the committed lines** (N-4) | the commit happened without the D-618 (4) sample; the Principal's "commit it" confirms it (D-627 (2)). **Machine check of the committed content re-run, 2026-12-14: clean** (§3) |
| The old path's removal looks like a deletion in the diff | the commit message and the guide say "untracked and moved, not deleted" (the committed content is in `7823b93ac`, every line is in the new path); T10. *Rev 1.9: the index entry is removed in a private index and the working file is moved aside and reconciled (§3 steps 2, 4, 5); the old path ends untracked and absent (step 6 (iv)), which was R12-11's intent* |
| **Other sessions' uncommitted work on C2 paths (R14-01, D-636 (1))** (`.gitignore`, other lanes' guide files, `00_index.md`) | step 3b stops before publication if any C2 path has a staged, uncommitted or untracked change; step 4 (c) uses git's refusing two-tree update, so a change made after 3b is refused, not overwritten, and the ref goes back to H1; T13 (v)–(vii); PF-12. **Residual:** a refusal stops the move; it restarts only after the other session has committed or moved its change |
| **C2's own observation (R14-02, D-636 (2))** | C2 is made by `commit-tree`, which runs no hook; step 7 writes its line explicitly from the range `H1..C2`, and the observer names the range's end; T15; PF-13 |
| **A refused publication with a re-created old path (R15-01, D-640 (1))** | a commit between 4 (a) and 4 (b) refuses the compare-and-swap and its hook re-creates the old path; the aside file is moved back only if the old path is absent, else stop and keep both (recovery R); T13 (viii), PF-14 |
| **Another session's `git commit -a` while the old path is moved aside (R15-01)** | between 4 (a) and 4 (c) the tracked old path is absent from the working tree, so a foreign `git commit -a` (forbidden by the interim rule) would record a **deletion** of the tracked log in that foreign commit. No data is lost (the content is in history and in the aside file). It also moves the branch, so 4 (b) is refused; on restart, step 1's "no C2 path changed between merge-base and H1" check stops; correction forward |
| **Recovery R (R16-01, D-643 (1))** | R never overwrites the old path (non-overwriting `ln`), proves each merge byte-for-byte, catches late writes (R6) and resumes from a journal; it does **not** depend on the commit hold (the hold only makes R rarer); T13 (viii-b), (viii-c); PF-15 … PF-17 |
| **The interim rule's reach (D-640 (3), R15-05)** | the rule (stage explicit paths; never commit the log) is at the top of `.claude/CLAUDE.md` (D-632 (5)), but sessions started before that change most likely did not receive it (O-2: the cause is not proven; the Principal's delivery test will settle it). **Until the Principal's delivery test is recorded, the interim rule counts as unreliable**: no step of §3 relies on it (3b, 4 (b), 4 (c) and 6 are mechanical) |
| **The old-path ignore is clone-local (R14-04)** | `.git/info/exclude` covers the move window in this clone only and is removed at step 7; not extended to `.gitignore` because of F-10 (A); other clones use T12's procedure |
| Changing another lane's scripts (the observer, the reader, the wrapper) | Q-456-1 ruled (D-613 (2)); the observer and wrapper changes need the Principal's explicit approval (D-617 (3)); the changes are limited to the path and failure visibility; the hook-body change is routed under D-603 (1) |

## 7 · Questions still with the Principal

**All three are ruled by D-613:**
1. **Q-456-1 = (b2)** (D-613 (2)).
2. **Q-456-2: commit the lines once** (D-613 (2)). **Done: `7823b93ac` counts as the commit-once, and the Principal's "commit it" is its confirmation (D-627 (2)).** The sample precondition of D-618 (4) therefore no longer applies to this slice; the machine check of the committed content was re-run instead (§3).
3. **Q-456-3: a stderr warning with a non-zero exit is visible enough** (D-613 (3)). §4's observer (exit 1) and wrapper (stderr line) meet it.

*Hook-body scripts are shared configuration* (D-613 (1)): the wrapper change needs the Principal's explicit approval under D-603 (1).

## 8 · Next actions

1. PDGE routes Rev 2.0 to the tiny re-check RV-20261214-16 (D-640 (2)). **Critical path (D-633):** the main merge follows the acceptance of this story and of slice 455-1.
2. ~~The Principal answers Q-456-1 … Q-456-3~~ **ruled, D-613**; ~~the sample before the commit-once~~ **superseded: the commit-once is `7823b93ac` (D-627 (2))**.
3. **The Principal** approves, routing the hook body **and the observer** under D-603 (1) and D-617 (3), and issues a **Build Authorisation** naming:
   - the plan revision, base commit and allowlist (§4);
   - the operations **in §3's step order** (steps 1–7, with 3b): the ignore in `.git/info/exclude`, C2 from a private index, the copy and byte check, **publication by compare-and-swap `update-ref`**, the append-only reconciliation, `rm -f` of the untracked old working file after it, and the recovery rule;
   - the test plan (§5).
   - **a commit hold on the main tree for §3 steps 1–6**, requested from the other sessions as for D-625: coordination only; the mechanical guard (§3, D-632 (4)) does not depend on it (§16). *Corrected for Rev 2.1 (R16-01): Rev 2.0's recovery R did depend on the hold; since Rev 2.1, R is fail-closed without it, so the statement now holds for every step including R; the hold reduces how often a move stops;*
   - **risk acceptance, stated with who accepts it (R1; RV-13 Q6):** the interim state (every commit modifies the tracked log until C2), the measurement's limits (NFS, Windows, macOS not measured), the hold as coordination only, **C2's observation written by step 7 instead of the hook (D-636 (2))**, **a move that stops if other sessions have uncommitted work on C2 paths (D-636 (1))**, and, from RV-20261214-15 Q5 (D-640 (4) (a)): **`commit-tree` skipping the advisory pre-commit hook** (step 2); **the old-path ignore local to this clone until step 7** (R14-04); **the window between 4 (b) and 4 (c)**, where a commit from the shared index reverts C2's paths (step 6 (ii); forward correction); **the bounded ref rollback, and the stop when the rollback is refused** (step 4 (c)); **`c2-publish-guard` as single-process evidence** (T13 is planned, not run); **the interim rule's reach** (unreliable until the Principal's delivery test is recorded, D-640 (3)); and **a foreign `commit -a` recording the log's deletion while it is aside** (§6); and **recovery R as single-process evidence** (`r-recovery.*`; T13 (viii-b), (viii-c) planned).
   **No hook or `.gitignore` change before then** (D-627 (2)).
4. Session A builds test-first and hands it to review.

**Traceability:**
- **Decisions:** D-303 (1), D-585, D-586, D-593, D-599 (3), D-601 (1), D-603 (1), D-604, D-611 (1), **D-613 (1)–(3)**, **D-617 (3)**, **D-618 (4)**, **D-627 (2)**, **D-632 (4), (5), (8)**, **D-633**, **D-636 (1), (2)**, **D-640 (1), (3), (4) (a)**, **D-643 (1), (2)**, **D-644 (1)–(5)**, **D-645 (1)–(5)**.
- **Commit-once:** `7823b93ac` (D-627 (2)).
- **PD-Architect:** `2026-12-14-D603-pd-architect-confirmation-rev3-and-plans.md`, notes N-3 and N-4.
- **Stories:** PBDIGIT-456; PBDIGIT-455 (which depends on it, AC-12).
- **Protocol:** **Rev 13 `3c1d537d3`** (DRAFT, sha256 `cb840eb6…`; current; marks Rev 5's G-18 sentence as narrowed). Rev 12 `e1c385d91` (sha256 `989abd5d…`; narrows G-18's way out, R14-07). Rev 11 `7eb506faf` (sha256 `57a8e55e…`; aligns G-18/T-11p and D-632 (1)–(3)). Rev 9 `490e3c0e4` (reviewed in RV-20261214-12; its T-10 carries `Guide:`). Earlier: Rev 8 `4870e78db`, Rev 5 `8e379cd7e`. *Rev 1.0 cited Rev 1 `3959f2f29`.*
- **Reviews:** RV-20261214-07, RV-20261214-10 (`db95f463…d37b`), RV-20261214-12 (`45d23e0f…565c`), **RV-20261214-13 (`e0607787…1372`)**, **RV-20261214-14 (`f8c06243…ab8f`)**, **RV-20261214-15 (`f79e768d…4abd`)**, **RV-20261214-16 (`1a53907e…d42b`)**; RV-20261214-07 run 2 (counts) and run 1 (corrections).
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

**Rev 1.8 (R13-05): the runner fails closed.** Rev 1.7's runner read only stdout, so a crashing check with no expected failures printed `OK`. Now:
- **`SHA256SUMS` is verified first;** a missing or changed file fails the run before any check runs;
- a check's result is **valid only if** it exits 0 or 1, writes **nothing to stderr**, and ends with an **`'N failing'`** line whose N equals the failure lines it printed (exit 0 exactly when N is 0). A crash, a missing or wrong count, or any stderr fails the run;
- only then are the failures compared by name with the pinned list, in both directions, as before.
- **Test-first:** `runner_selftest.py` plants ten cases (two valid, eight faults: a crash with no output, a crash after partial output, a missing count line, a wrong count, exit 2, stderr, exit 0 with failures, an edited file after sealing). **RED on the Rev 1.7 runner: 8 failing** (it reported `OK` for every fault); **GREEN after the change: 0 failing.**
- **Three more by-design failures (Rev 1.8, D-632 (4)):** Rev 1.8 removes the old path in a **private index** (`rm --cached` there) and its working file with `rm -f` after reconciliation, instead of Rev 1.6's `git rm -f` in the shared index. So rv12's "R12-11 git rm --cached remains in 456" and d627's "git rm -f after byte check (with reason) missing" and "BA wording stale" fail by design. **Cause:** the guard D-632 (4) asks for. **Replacement:** rev18's assertions on the private index, the compare-and-swap, step 6 (iv) and the R12-11 intent sentence. Pinned, not edited.
- **Rev 1.9:** `rev18_check.py` → `["status not Rev 1.8"]` (revision-specific); **`rev19_check.py` → `[]`** (RED 23 before this revision). **The d627 PF-7 tension (R14-05), resolved without a new pin:** d627 asserts that the PF-7 row names `git rm -f` and "before". Rev 1.9 redefines PF-7 for the current steps (removing the aside file before step 5's reconciliation) and keeps Rev 1.6's form in the row as a quoted, superseded note. So d627's assertion still passes, and **its pinned list stays at three**. That is a word match on history, not evidence that PF-7 is current; rev19's PF-7 assertion ("step 5", and not "steps 1 and 4 swapped") is the one that checks the current definition. *Had the note been dropped, d627 would fail by design and be pinned with this cause, never edited.*
- **Rev 2.0:** `rev19_check.py` → `["status not Rev 1.9"]` (revision-specific); **`rev20_check.py` → `[]`** (RED 23 before this revision).
- **Rev 2.1:** `rev20_check.py` → `["status not Rev 2.0"]` (revision-specific); **`rev21_check.py` → `[]`** (RED 21 before this revision; its stale-line assertions are scoped to the whole file, R16-03's suggestion).
- **Rev 2.2:** `rev21_check.py` → `["status not Rev 2.1"]` (revision-specific); **`rev22_check.py` → `[]`** (RED 10 before this revision; it also asserts §3 is byte-identical to Rev 2.1's).
- **The set now:** *(R15-03 (a))* `rv12_check.py` → `["R12-14 confirmation record not stated", "R12-11 git rm --cached remains in 456"]`; `d627_check.py` → `["status not Rev 1.6 / D-627 (2)", "git rm -f after byte check (with reason) missing", "BA wording stale"]`; `rev17_check.py` → `["status not Rev 1.7"]`; `rev18_check.py` → `["status not Rev 1.8"]`; `rev19_check.py` → `["status not Rev 1.9"]`; `rev20_check.py` → `["status not Rev 2.0"]`; `rev21_check.py` → `["status not Rev 2.1"]`; **`rev22_check.py` → `[]`**. `expected-failures.json` is the authority; this line mirrors it.

## 16 · Concurrent sessions (Rev 1.7, gap (b))

**The hook's write model.** Every commit runs the post-commit hook **in the committing worktree**, which runs the working-tree observer once. The observer appends one JSON line with `file_put_contents($path, $line, FILE_APPEND)` (`test-presence-observer.php:51`), **without `LOCK_EX`**. Each worktree has its own working copy of the path, so **parallel worktrees never write the same file**; only sessions committing in the **same** worktree (today, the main tree) can write it concurrently.

**Can lines interleave or tear? Measured, 2026-12-14** (PHP 8.5.11, Linux 7.2.8): six processes each appended 400 lines with the observer's exact call, at 200, 10,000 and 70,000 bytes per line (committed lines reach 10,004 bytes), on **tmpfs and on btrfs** (the repository's filesystem). **Filed and reproducible (R13-09):** `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/append-measure.sh` (+ `append-writer.php`, output `append-measure.out`, re-run on **2026-12-14T14:37Z** with the same result; the output now carries its run time). **7,200 lines per filesystem, 0 torn or interleaved, every writer's 400 lines intact.** `strace` shows why: one append is **one `write()`** of the whole line (70,025 bytes in one call) to a file opened for appending; Linux serialises such writes to a regular file. **Limits, stated:** this holds for a local Linux filesystem. It is not guaranteed on a **network** filesystem (e.g. NFS) or on **Windows**, and **macOS and other local filesystems were not measured**, and a write cut short (full disk, a killed process) can leave one partial line. **No fixture for interleaving:** the risk was not observed where the project runs. **A partial line is tolerated by the only reader** (`dashboard-renderer.php:55-58`): `json_decode` returns `null` and `?? false` skips it without an error; it is still counted in the line total. Recorded, not changed (out of scope).

**What happens during the move (§3 steps 1–5) if other sessions commit.** This risk is **real**, because the main tree is shared:
- **between steps 1 and 2** (the observer still writes the old path): the commit appends a line to the old path after the copy. Step 3 (i) sees the SHA-256 change and **stops**; without that check, `git rm -f` would lose the line (PF-8);
- **between steps 2 and 4** (the working-tree observer already writes the new path): the line lands **after** the copied prefix. Step 3 (ii)/(iv) accepts it; nothing is lost;
- **the shared index:** another session's commit while C2's files are **staged** would carry them into its own commit, or C2 would carry that session's staged files. Step 4 checks that the staged set is **exactly** C2's allowlist before committing, and that C2 changed exactly that after; otherwise **stop**.

**How the move is protected (Rev 1.8, D-632 (4)):** **mechanically**, by §3: the ignore in `.git/info/exclude` before the copy; C2 built in a private index and published by a compare-and-swap ref update (refused if the branch moved); the append-only reconciliation; the after-the-fact checks with a forward-only recovery. The **commit hold** stays as coordination only. *Rev 1.7's bullets above describe the Rev 1.7 steps and are kept as history; in Rev 1.8 the cases are: a commit before step 4 → the compare-and-swap is refused; a hook writing the old path after the copy → reconciled in step 5; another session's `commit -a` → cannot see C2's files (they are in no shared index or working file until step 4), but can still sweep the interim log lines, which step 6 (v) detects.* Scratch experiment of the guard: `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/c2-guard.sh` / `.out`; the `git rm` refusal: `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/git-rm-refusal.sh` / `.out`. **T13 (i)–(iv), T14; PF-8 … PF-11.**

**Unchanged from Rev 1.6:** the interim rule (stage explicit paths; never commit the log); **No hook or `.gitignore` change** before this revision is reviewed and authorised (D-627 (2)).
- **Rev 1.8:** RV-20261214-13 (S3), D-632 (4), D-633.

## 17 · Rev 1.8 dispositions (RV-20261214-13; D-632 (4); D-633)

| Finding | Disposition | Where |
|---|---|---|
| R13-03 | the restart no longer discards: step 4's only retry happens before any observer writes the new path; after step 4 the new path is append-only and the old file's later lines are appended (step 5). T13 (iv) combines (i) and (ii) plus a post-step-4 commit; PF-9 is the Rev 1.7 restart | §3 steps 4–5; §5 |
| R13-04 (D-632 (4)) | (a) C2 from a private index, so no other session's staged file can enter it; (b) C2's files are in no shared index or working file until the compare-and-swap, so no broad commit can sweep them; (c) the ignore in `.git/info/exclude` before the copy; a forward-only recovery for every after-the-fact mismatch. Checked in a scratch repository (`c2-guard.*`). *`--only` was tried first and rejected: it refuses new paths unless they are first added to the shared index, which reopens (b) (filed: `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/commit-only-refusal.*`)* | §3; §5 T13, T14, PF-10, PF-11; §16 |
| R13-05 | the runner verifies `SHA256SUMS`, requires a valid result (exit 0/1, no stderr, a matching `N failing` line); self-test RED 8 → GREEN | §15 |
| R13-07 | F-9 (2,870 lines at `7823b93ac`; no sample step); the guide row (D-627 (2); "is a blob"; T1 … T13); §8 item 1; traceability (protocol Rev 11, RV-13, D-632, D-633) | §2, §4, §8, traceability |
| R13-09 | the measurement, the `git rm` refusal, the guard experiment and the F-4/F-5 accounting are filed as scripts with output in `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-plan-evidence/`; F-4 (post-commit only, not merges; per-worktree copies) and F-5 explained; macOS stated as not measured | §2, §16 |
| Q6 (base) | base `abb5abd64` (contains `7823b93ac`); the BA names it, step 1 records H1 | header |
| D-633 | the critical path is cited; nothing in this plan's scope changes | §8 |

*Planning only. No hook, script, CI or `.gitignore` change, no index change. The interim rule stands (D-632 (5): stage explicit paths, never commit the log).*
- **Rev 1.9:** RV-20261214-14 (S3), D-636 (1), (2).

## 18 · Rev 1.9 dispositions (RV-20261214-14; D-636 (1), (2))

| Finding | Disposition | Where |
|---|---|---|
| R14-01 / D-636 (1) | step 3b: verify or stop, before publication, on staged, uncommitted and untracked changes at C2 paths (overwrite nothing). Step 4 (c): `git read-tree -m -u H1 C2` replaces `reset` + `checkout`: git refuses instead of overwriting, and the ref goes back to H1 by compare-and-swap; the old file is moved aside first so git has no modified tracked file there. Checked in a scratch repository, cases A–E (`c2-publish-guard.*`). Fixture T13 (v)–(vii), PF-12; §6 row | §3, §5, §6 |
| R14-02 / D-636 (2) | step 7 writes C2's observation line from `H1..C2`; the observer names the range's end (§4); T11 aligned (prefix + multiset, no hook for C2); T15, PF-13; §6 row; §8 risk acceptance | §3, §4, §5, §6, §8 |
| R14-03 | step 1: HEAD symbolic to the branch, the branch checked out nowhere else, no merge/rebase/cherry-pick/revert in progress; step 3: on a failed check `rm -f` the copy and return to step 1 (nothing writes the new path before step 4) | §3 |
| R14-04 | limited to this clone, with the reason (F-10 (A)); the entry is removed at step 7 | §3 "Afterwards", §6 |
| R14-05 (a) | §4 row 1, the two §6 rows, PF-7 and the review-depth line corrected; the d627 PF-7 tension resolved **without a new pin** (PF-7's row keeps Rev 1.6's form as a quoted, superseded note; rev19 checks the current definition; §15) | header, §4, §5, §6, §15 |
| R14-06 | F-4's split shown by the worktrees' HEAD reflogs (`f4-f5-accounting.*` now prints it); the `--only` refusal filed (`commit-only-refusal.*`); the measurement re-run and dated. `c2-guard.out` and `c2-publish-guard.out` are single-process experiments; T13 is the concurrency test, planned, not run | §2, §16, §17 |

*Planning only. No hook, script, CI or `.gitignore` change, no index change. The interim rule stands (D-632 (5)).*
- **Rev 2.0:** RV-20261214-15 (S1), D-640 (1), (3), (4) (a).

## 19 · Rev 2.0 dispositions (RV-20261214-15; D-640 (1), (3), (4) (a))

| Finding | Disposition | Where |
|---|---|---|
| R15-01 / D-640 (1) | 4 (b)'s refusal: the aside file goes back only if the old path is absent, else stop and keep both, with recovery (R); T13 (viii); PF-14; the `commit -a` deletion variant named among the risks. Shown single-process in `c2-publish-guard.out` (G, G′) | §3 step 4, §5, §6 |
| R15-02 (a) | the allowlist defined once (§4, every row but the old path); 3b checks the old path's index entry, not its working file | §4, §3 step 3b |
| R15-02 (b) | continuations after a 4 (c) refusal: rollback succeeded → aside rule, `rm -f` the copy, return to step 1 when 3b's blocker is resolved; rollback refused → stop, nothing further, the state described for forward correction | §3 step 4 |
| R15-03 (a) | §15's "The set now" mirrors `expected-failures.json`; §18's PF-7 row says "without a new pin"; §8 item 1; traceability (D-636, D-640, RV-14, RV-15, protocol Rev 12) | §8, §15, §18, traceability |
| R15-04 | step 4's evidence claim limited to cases A–G; case F (foreign unstaged change outside C2) and G/G′ (refused 4 (b)) added; case E described as constructed; T13 carries the rest | §3 step 4; `c2-publish-guard.*` |
| D-640 (4) (a) | RV-15 Q5's six items added to §8 item 3's risk list, plus the `commit -a` variant | §8 |
| D-640 (3) | the interim rule listed as unreliable until the Principal's delivery test is recorded | §6 |

*Planning only. No hook, script, CI or `.gitignore` change, no index change.*
- **Rev 2.1:** RV-20261214-16 (S1), D-643 (1), (2).

## 20 · Rev 2.1 dispositions (RV-20261214-16; D-643 (1), (2))

| Finding | Disposition | Where |
|---|---|---|
| R16-01 / D-643 (1) | recovery R is its own step and fail-closed **whether or not the commit hold is kept**: rename out, journalled append with the byte-exact check "A[0:S0] unchanged, A[S0:] = Rn" (aside after = aside before ⊎ re-created), non-overwriting `ln` put-back with bounded repeat, late-write check R6, and resume from the journal (truncate to S0 only beyond R's own append). T13 (viii-b), (viii-c); PF-15 … PF-17; §6 row; §8's "does not depend on the hold" corrected and now true. Checked single-process: `r-recovery.*` | §3 R, §5, §6, §8 |
| R16-02 | the refused-rollback state names the re-created old-path file (X's lines), keeps it, and folds it in by R1–R4 before the forward commit; the diagnostic includes the old path; case E's reason completed (also in `c2-publish-guard.sh`) | §3 step 4 |
| R16-03 (S1) | the review-depth line (RV-15, RV-16, PDGE verification); protocol Rev 13 current; one "Reviews:" line | header, traceability |
| O-1 | row 2 (the ignored local path) is not a C2 path | §4 |
| O-2 | the cause of the interim rule's missed delivery stated as likely, not proven | §6 |

*Planning only. No hook, script, CI or `.gitignore` change, no index change.*

## 21 · Rev 2.2 dispositions (D-645; the build's scope stops)

**Scope of this revision (D-645 (3)):** only §4's file list, F-6, §5's PF-5 / T9 statement and the one test D-645 (4) requires (T16), and this section, plus the status and traceability lines. **§3's procedure is byte-for-byte Rev 2.1's** (checked by `rev22_check.py` against `f9fead4c6`).

| Ruling | Disposition | Where |
|---|---|---|
| D-645 (1) | the move script `scripts/observations/move-test-presence-stream.sh` joins §4: §3 exactly as written, test-only injection points, run by the tests and by the real move; in C2 | §4 |
| D-645 (2) | the build evidence (`docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-build-evidence/`) and this plan's progress lines go in a separate docs commit, not in C2 | — |
| D-645 (4) | F-6 corrected (two readers); `recommendation-observer.php` line 49 joins §4 (evidence_refs unchanged); T16 | §2 F-6, §4, §5 |
| D-645 (5) | `eks_briefing/02` line 194 joins §4; T9 does not catch PF-5, T8 does (shown in the build) | §4, §5 |

*Planning only. No hook, script, CI or `.gitignore` change, no index change.*

## 22 · Build progress (D-644 (5), D-645, D-646; progress lines only, D-645 (2))

- **Built** on `platform/pbdigit456-hook` (base `8fb968dc8`): RED `74dbed4f6` → GREEN `acab41401`; guides `1c8c79348`; RED `c57b4a768` (move tests and T16 against a no-op stub) → GREEN `a56dfbd14`; **B = `b2ed7b66b`** (exactly the 13 §4 files). 31/31; PF-1 … PF-17 caught (PF-4 green by design; PF-5 by T8; PF-7 and PF-16 by the script's own guards).
- **Moved** under the commit hold (D-646): **C2 = `a7e806b40`**, parent H1 `2628228d7`, attempt 1, exit 0; step 6 (i)–(v) and step 7 re-checked after the fact; the local stream holds 2,924 lines, its first 2,870 byte-identical to `7823b93ac`; verified independently by PDGE.
- **Corrections to §5, as built (D-648 (4) (a); RV-20261214-17 F-05, F-06).** §5's text stands as accepted; these lines record where the tests differ from it:
  - **F-05:** PF-5 is caught by **T8 only**. §5's PF-5 row says "T8 RED; T10 RED; not T9", but **T10 passes under PF-5**: the fault changes the hook-part fixture, and the move fixture never reaches it (`pf-runs/PF-5.txt`).
  - **F-06:** T13 (iii) injects the foreign `git commit -a` at **`STEP4C_AFTER`, after step 4**, not "during steps 1–4" as §5 says. PF-10 is still caught. The 1–4 window, including the accepted risk that "`commit -a` records the log's deletion" (D-644 (4)), is **not exercised** by any test.
- **RV-20261214-17 (ACCEPT WITH FINDINGS) and D-648:**
  - F-01, F-02 and F-09 are accepted residuals; guide 12 states them (`4c442fe07`);
  - F-03 is an accepted, recorded deviation;
  - F-04, F-07 and F-08 are filed in the build evidence (`10b`, the extended `12`, `13`);
  - F-05 and F-06 are the lines above.
- **Evidence:** `docs/publicdigit/platform/evidence/2026-12-14-pbdigit456-build-evidence/`.
- **Next:** the independent build review (commissioned by the Principal), then the Principal's acceptance (`Guide:` `developer_guide/engineering_observations/12_test_presence_local_stream.md`). 455-1 waits for that acceptance (D-640 (4) (b)).
- **The interim rule** in `.claude/CLAUDE.md` (D-632 (5)) can now be retired by its owner: the post-commit hook no longer writes a tracked file. Not changed here.
