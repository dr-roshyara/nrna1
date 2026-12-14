# `election-flow-updated` integration register (PDGE, 2026-12-14)

**Status:** complete branch register (Phase 1) and integration plan (Phase 3), read-only. **It extends** the inventory `eaeab436d`, which covered local unmerged branches only. This register covers **every local and remote branch**.
- **Nothing merged.** Session A is holding D-625.
- **Integration target:** `election-flow-updated` at `274667b79aec59ba96ebaa3985daa6d7d3571259` (2,243 commits ahead of `origin/election-flow-updated`).
- **`main` is not the target in this phase.** There is **no push**, and **no source branch is deleted**.

**States:**
- **NOT ASSESSED:** not yet looked at.
- **READY:** may be integrated.
- **BLOCKED:** cannot be integrated yet.
- **MERGED:** already an ancestor of the target.
- **VERIFIED:** merged, and checked by PDGE.
- **EXCLUDED:** outside this consolidation.

**Method for every row:** `git merge-base --is-ancestor <branch> HEAD`, `git rev-list --count HEAD..<branch>`, `git worktree list`, and a trial `git merge-tree --write-tree` (unreferenced objects only).

## 1 · Branches with work not yet in the target

| Branch | Ahead | Worktree (checked out elsewhere) | Product / context | Content | State |
|---|---|---|---|---|---|
| `communication/pbdigit446-c1a` | 13 | `../nrna1-pbdigit446-c1a` | PublicDigit · Communication | C-1a, accepted D-561. 338 files, 1 under `app/`; forks at `e7eff1cae` | **READY** (trial merge clean) |
| `governance/pbdigit447-g1b` | 3 | `../nrna1-pbdigit447-g1b` | PublicDigit · Governance | G-1b, accepted D-553. 83 files, 4 under `app/` | **READY**. One conflict, **in a document only**: `docs/publicdigit/backlog/PBDIGIT-447-…md` (its story file) |
| `organisation/pbdigit448-o1` | 4 | `../nrna1-pbdigit448-o1` | PublicDigit · Organisation | O-1, accepted D-554. 78 files, 3 under `app/` | **READY**. One conflict, **in a document only**: `docs/publicdigit/backlog/PBDIGIT-448-…md` (its story file) |
| `feature/laravel-12-upgrade` (and `origin/feature/laravel-12-upgrade`) | 1 | — | PublicDigit · platform | `1c6a4cb5a`, the Blade `@@context` escape. **Its content is already on the target** (`meta-info.blade.php:96`); **Laravel 12 itself is on the target** (`composer.json` `^12.0`, R11-1 verification) | **EXCLUDED** (nothing to bring) |
| `governance/gb4-by-package-conflict-read`, `membership/pbdigit429-b0-c2-attested-evidence`, `organisation/s3-person-record`, `organisation/s6e-calendar-recording-authority`, `s-series/s5-r7-v29-repair` | 1 each | — | tooling copies | one commit each, copying the EKS-119 hook repair into the worktree branch (2026-12-01). `inject-context.sh` is identical to the target; the target's test file is **newer** (EKS-120, +63 lines). **Superseded** | **EXCLUDED** (superseded) |
| `kos-v11-ddd-refinement` | 1 | `.claude/worktrees/kos-v11-ddd` | KnowledgeOS | the same hook copy | **EXCLUDED** (other lane; superseded) |
| `kos/trial-8196-delta-verification` | 143 | `../nrna1-kos8196` | KnowledgeOS | trial lane | **EXCLUDED** (other lane, D-625 (3)) |
| `origin/result` (remote only) | 4 | — | PublicDigit (2025 election work) | commits from Aug–Sep 2025 ("publisher middleware", "phase 1 election", "election start generated", "result changed"). 142 files, **including 23 `.xlsx`/`.csv` files, e.g. `voter_list_20250810_0456.csv` and `user_info.xlsx`** | **BLOCKED** (Principal decision). **Probable personal data on GitHub; contents not opened by PDGE** |

## 2 · Branches already merged into the target (MERGED)
`communication/pbdigit446-c0` (worktree `../nrna1-pbdigit446-c0`), `eks130/s2a-domain` (EKS lane; worktree `../nrna1-eks130-s2a`), `election-review`, `enhance-election-only`, `identity/pbdigit-349-i3`, `knowelegeos-modelling`, `main`, `membership/pbdigit445-m1-tests` (worktree `../nrna1-pbdigit445-m1`), `organisation/pbdigit445-k4a1`, `organisation/pbdigit445-k4a2` (worktrees), `organisation/s5-thin-import-coordinator`, `pks`.

Remote: `origin/election`, `origin/election-audit`, `origin/election-flow-updated`, `origin/election-review`, `origin/enhance-election-only`, `origin/geotrack`, `origin/global-voting`, `origin/knowelegeos-modelling`, `origin/kos-v11-ddd-refinement`, `origin/main`, `origin/multitenancy`, `origin/pks`, `origin/postgressql`, `origin/public-digit`, `origin/using_slug`.

**None needs integration.** The remote picture rests on the last fetch (2026-11-16).

## 3 · Integration plan (the READY rows)

**Dependencies:**
- **The three slices are independent of one another.** Their changed files do not overlap pairwise, and all three fork at `e7eff1cae`.
- **None depends on another to build.** They are joint prerequisites of the newsletter work (C-2: participation answers, audience moment, guard).

**Integration order:** (1) C-1a (clean), (2) G-1b, (3) O-1. The clean merge comes first, and the two conflicts are on separate story files.

**Method:** Session A's proposal, which PDGE agrees with:
- each `--no-ff` merge, with the slice id in the subject, is made in a temporary detached worktree from HEAD;
- conflicts are resolved and the suites run there;
- the main tree's branch is then advanced with `git merge --ff-only <sha>`. This refuses rather than overwrite another session's uncommitted file.
- **PDGE does not commit to `election-flow-updated` during that fast-forward.**

**Conflict risks:**
- **only the two story files.** **The status line is kept as the target has it** (stories are not hand-updated, D-598 (4));
- the branch's other additions are kept, and each resolved hunk is explained;
- **no `app/` conflict.**

**Required tests, after each merge:**
- unit;
- Architecture (with the known pre-existing failures listed against the pre-merge baseline);
- PostgreSQL suites of the touched contexts (Communication, Governance, Organisation);
- the regression set.

**Acceptance criteria per merge:**
- (a) the merge's second parent is the accepted branch head named in its decision (C-1a `d75dbe391`, G-1b `49d6ca4d1`, O-1 `c0ed33a18`). **PDGE verifies this against D-561, D-553 and D-554;** **already checked before the merges: each branch head equals the commit named in its acceptance decision**, so no unaccepted commit sits on any of the three branches;
- (b) the merge brings no files outside the slice's own diff;
- (c) no new test failures against the baseline;
- (d) `git status` shows no change to other sessions' files;
- (e) **no push, and `main` untouched.**

**Then:** PDGE marks each row VERIFIED, and PD-Architect assesses the consolidated line.

## 3a · Verification (PDGE, 2026-12-14, after the merges)
`election-flow-updated` was fast-forwarded by Session A from `7823b93ac` to **`e17fb29bd`**. The first run, on `1371d1c4d`, was refused at the fast-forward because two other commits landed (`045f629ac`, `7823b93ac`). It was redone on `7823b93ac` with identical resolutions. PDGE checked (a), (b), (d) and (e) independently with read-only git; (c) rests on Session A's evidence.

| Row | Merge | First parent | Second parent = accepted head | Files merged / outside the slice's diff | Conflict | Status |
|---|---|---|---|---|---|---|
| C-1a | `b9d0d4b94` | `7823b93ac` | `d75dbe391` = D-561 ✔ | 338 / 0 | none | **VERIFIED** |
| G-1b | `84f3b3800` | `b9d0d4b94` | `49d6ca4d1` = D-553 ✔ | 83 / 0 | PBDIGIT-447 story file only: the target's status line kept, the branch's bullet kept | **VERIFIED** |
| O-1 | `e17fb29bd` | `84f3b3800` | `c0ed33a18` = D-554 ✔ | 78 / 0 | PBDIGIT-448 story file only: same shape and resolution | **VERIFIED** |

- **(a)** each second parent is exactly the accepted head, and the branch heads are unchanged; **no branch was deleted**.
- **(b)** every merged file lies in its slice's own diff (`e7eff1cae..head`). Each merge result differs from its branch tip only in that story file.
- **(c) Session A's evidence:** a JUnit comparison by test name against the `1371d1c4d` baseline, for Unit, Architecture, GovernancePostgres and Organisation PostgreSQL (`postgres:15@sha256:7da5d534…a822`). After every merge: 0 missing, 0 status changes, 0 new non-pass. Final counts are Unit 6786, Architecture 1486, GovPG 108, OrgPG 258. The growth matches each slice's own evidence. The pre-existing baseline failures are unchanged: Unit 1208 E / 14 F; Architecture 72 E (fe_sendauth). **Communication has no PostgreSQL tests.** The evidence is in Session A's scratch folder, not yet committed.
- **(d)** Session A compared the main tree's porcelain status before and after: identical, with no overlap with the merged files, and the index was empty.
- **(e)** `main` = `origin/main` = `e698cfdbb`, unchanged. **No push.**
- **Noted, not changed (D-624 (4)):** the kept status lines in PBDIGIT-447 and PBDIGIT-448 still say "not merged (waits for PBDIGIT-452)", which is now stale.
- **Scope:** these merges integrate building blocks that were already accepted. They **do not accept** any further newsletter work (C-2).

## 4 · Outside this phase
- **`main`:** updated later, as a separate phase that needs the Principal's authorisation.
- **Publishing the 2,243 unpushed commits:** a separate decision.
- **`origin/result`:** probable personal data. It needs the Principal's decision (related to PBDIGIT-460).
- **The working tree:** it holds other sessions' uncommitted entries, which are untouched.

**Traceability:** D-625; inventory `eaeab436d`; R11-1 verification `6c87aa1c2`; D-553, D-554, D-561; D-598 (4).
