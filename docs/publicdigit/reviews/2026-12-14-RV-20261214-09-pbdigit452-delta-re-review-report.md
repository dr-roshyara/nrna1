# RV-20261214-09 (R3, delta): re-review of the PBDIGIT-452 CI repair plan, Rev 1.4

**To:** the Principal and PDGE, at the same time (D-612 (1)). PDGE files this report byte-exact and must not alter, filter or reinterpret it.
**Reviewer:** PD-Reviewer (AST-023). **Date:** 2026-12-14.
**Subject:** `docs/plans/20261214-0801-pbdigit452-ci-php-version-alignment-plan.md`, Rev 1.4. **Author:** Session A, acting as PD-Implementation-Engineer.

**Verdict: REVISE AND RESUBMIT, narrow.** Thirteen of the fifteen RV-08 findings are closed and two are partly closed. The plan applies the Principal's rulings and PD-Architect's conditions faithfully, apart from two small slips. But Rev 1.4 cannot yet be built, or accepted, using only the operations it asks the Principal to authorise:
- one of the six workflows that must be green before merge can be started only by a manual run ("dispatch"), which is not among the permitted operations (NF-1);
- the pull request's target branch, and where the slice merges, are not named, and the result of AC-7 depends on both (NF-2);
- the scratch-worktree and container procedures never say where `vendor/` comes from (NF-3);
- the stop-and-split path contradicts the slice's own tests and the acceptance rule (NF-4).

These are short additions to the plan text, and one point needs a Principal ruling. A follow-up review can be limited to NF-1 … NF-4.

**A verdict is an opinion. It accepts, approves and authorises nothing. It is not a Build Authorisation.**

---

## 1 · Activation, commission and independence checks

### 1a · Activation: ACTIVATED
- **Registry** (`.claude/platform/registry.yaml`):
  - `AST-022` (lines 464–468): `adoption: verify`, `entry_approved: 2026-12-13`.
  - `AST-023` (lines 479–483): `adoption: verify`, `entry_approved: 2026-12-13`.
- **The act:** `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md`.
  - Issued by the Principal on 2026-12-13, for PD-Reviewer, scope Stage 1 (independent review, read-only).
  - Its RB-17 condition is annotated as satisfied by `docs/publicdigit/governance/2026-12-13-review-independence-procedure.md`.
- **File hash:** the act records no hash for this file. The registry has three "hash" matches (lines 358, 456, 492) on lines too long to display; I did not see a hash for this file in the parts I could read. So there was nothing to compare.

### 1b · Commission: VALID
- **File:** `docs/publicdigit/reviews/2026-12-14-RV-20261214-09-pbdigit452-delta-re-review-commission.md`. I used it unchanged.
- **Principal approval:** recorded in the approval block (lines 5–16).
- **Present in the commission:**
  - artefacts with full SHA-256 values (§4). This closes RV-08's deficiency 1b;
  - scope and limits (§1, §6), and questions 1–6 (§5);
  - authority (§3) and output structure (§7).
- **The author** is named indirectly: "Session A revised the plan to Rev 1.4" (§1). The plan header names Session A as PD-Implementation-Engineer.
- **Rule A:** the commission was drafted by PDGE. PDGE did not write the plan, but it recorded D-606 and D-608 … D-610, which the plan applies. Its framing is therefore treated as non-independent, as the commission itself says (line 18).
- **D-615**, which postdates the commission and is in the working-tree register at §11.385, says that "reviews already approved and running independently (RV-20261214-09) continue". It changes nothing in this commission.

### 1c · Independence declaration (D-612 (2))
| Condition | Status |
|---|---|
| A fresh agent | Yes, as stated by the invoking session. **Self-reported; I cannot verify it.** |
| Read-only tools only | Yes. My tools are Read, Grep and Glob, which cannot write. **Stated as fact.** |
| Did not author the subject | Yes. I wrote no part of the plan, RV-08, PD-Architect's confirmation or the commission. Self-reported. |
| Discloses earlier participation | **I have none.** **The invoking session** (the /role-pd-reviewer skill session) ran RV-20261214-08, whose report is input I1, through a different fresh agent. It also ran RV-20261214-01, -02, -03, -05, -06 and both runs of -07, and passed reports to PDGE and PD-Architect. It did not run -04 and had no part in writing the plan (all as relayed by that session). |

- **Hashes:** I have no shell, so every hash in this report is **source-declared**.
- **Delivery route:** this report returns through the invoking session for verbatim relay. Under D-612 (2) this route qualifies; the findings are unaltered only if the relay is byte-exact.
- **Independence is not proven by this document.**

## 2 · Sources (source register)

| # | Artefact | SHA-256 given | Status |
|---|---|---|---|
| C | The commission (commit 863efb096) | `f6ea4173ae2aa96520dcb7900fd5f528e3f830e9783dce729d4bb5daf0aa6069` | source-declared (the invoking session reports it equal at 863efb096 and in the working tree) |
| S1 | Plan Rev 1.4 (`c0d13ed21`) | `326fef63…09485` (full value in commission §4) | source-declared full match in the working tree |
| I1 | RV-08 report (`98d3cd9ce`) | `03b426a6…f491` | source-declared full match |
| I2 | PD-Architect D-608 (3) confirmation (`cfa0e7b0a`) | `09d3aa1a…208c` | source-declared full match |
| I3 | Decision register | `bda157ca43ba921cc3f2b378d254c3847812e41bcbe227b9b245bd97b985e0d5` | **The working tree has moved since issue.** I read the D-606 … D-612 entries from the pinned copy the invoking session supplied (`/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/cee6fd25-597e-46de-a73b-e3c70ce8468a/scratchpad/rv09/register-pinned-bda157ca.md`, lines 3611–3684). The pinned copy's hash is source-declared. **Observation:** the working tree now also contains D-615 (§11.385) and reads "Next free: D-616". The invoking session described "Next free: D-615", so the register moved again after it took its fingerprint. The D-606 … D-612 headings sit at the same line numbers (3611, 3625, 3640, 3651, 3662, 3674) in both copies. D-615 does not concern PBDIGIT-452's content. |
| I4 | PBDIGIT-457 | `57eb49c6…5c26` | source-declared full match |
| I5 | PBDIGIT-458 | `0922a798…6e1b` | source-declared full match |
| I6 | PBDIGIT-459 | `1a806056…88e1` | source-declared full match |
| B | `composer.json`, `composer.lock`, and the eight `.github/workflows/*.yml` files | full values in commission §4 | source-declared full match. I read `composer.json` in full, the `on:` blocks and PHP steps of all eight workflows, and `knowledge-lint.yml`, `regression-detector.yml` and `greenfield-merge-gate.yml` in full. |

**Read only to test a claim:**
- the registry and the activation act;
- `phpunit.xml` (searched for `pcre`, `<ini` and the suite names);
- the working-tree register (searched for headings, and D-615 read).

## 3 · Closure table (question 1)

The "Closure" column uses the commission's vocabulary. The "Disposition" column maps it to the house set of five.

| F | Sev. | RV-08 closure check | Plan evidence (Rev 1.4) | Closure | Disposition |
|---|---|---|---|---|---|
| F-1 | MAJOR | A criterion for the first CI run with run IDs and results, its evidence specification, and §6 "Limits" reconciled with it | AC-7 (§5, lines 113–120): run ID, commit, trigger, PHP patch, result; expected outcome with and without PBDIGIT-453; a rule for reds caused outside the slice; push and PR authority (D-609 (1), D-610 (1)); six workflows before merge, two after (D-609 (2)) | **PARTIALLY CLOSED.** The criterion and its evidence specification are present. But §6 "Limits" (line 170) still names only "the one CI push", not the PR or a dispatch. And the plan's own route to quality-tier (dispatch) is outside the permitted operations, so the criterion cannot be reached as authorised (NF-1, NF-2) | PARTIALLY CORRECTED |
| F-2 | MAJOR | The ruling is recorded and the plan cites it | D-608 (1) cited in §4, AC-3, T3 and §10; no `ini-values` | CLOSED (one small widening: NF-6) | CORRECTED |
| F-3 | MAJOR | A recorded release precondition exists, referenced from the plan or D-606's follow-up | PBDIGIT-457 (I4), referenced in §4, §8 and §10 | CLOSED | CORRECTED |
| F-4 | MOD. | The policy is stated; the evidence records the image digest and the exact patch | §6.2; digests in §6 and §6.1; "Evidence records the exact patch of every run"; the guide row covers the patch policy | CLOSED | CORRECTED |
| F-5 | MOD. | The risk is in §8, and the risk acceptance names it | §8 parity row; §11 item 4 lists "`pcre.jit` scope" for the risk acceptance; scope narrowed to the Architecture step | CLOSED on the plan side (the risk acceptance itself is still to be given) | CORRECTED |
| F-6 | MOD. | AC-6 names a single reproducible procedure | §6.1 gives the image digest, a derived locale image, the composition, the command, the pass condition and the control; the "after merge" route is dropped | **PARTIALLY CLOSED.** It is one procedure, but it says nothing about how `vendor/` exists in the scratch worktree (gitignored) while the run uses `--network=none`, so it is not yet reproducible (NF-3) | PARTIALLY CORRECTED |
| F-7 | MOD. | §8 is revised | §8 adds rollback, Deptrac 4.7, other lanes, the cache key and parity; §3 reason 2 and §12.2 are narrowed | CLOSED (one inaccuracy in the new cache row: NF-7) | CORRECTED |
| F-8 | MOD. | The decision is recorded and cited in the Build Authorisation | D-608 (3) in §10; PD-Architect's confirmation folded in | CLOSED on the plan side. The Build Authorisation, which does not exist yet, must cite it | CORRECTED |
| F-9 | MINOR | The revised fault table | PF-2 is now `^8.4.1`; N-1 on `php:8.4-cli` by digest; N-2 through PF-2 | CLOSED (expected result incomplete: NF-8) | CORRECTED |
| F-10 | MINOR | The step is present in §6 and §7 | §6 step 4; §7 "the AC-5 comparison" | CLOSED | CORRECTED |
| F-11 | MINOR | It is mentioned in the plan | §4 "Not in scope" → PBDIGIT-458 | CLOSED | CORRECTED |
| F-12 | MINOR | The revised §4 | Evidence directory and session log added to the allowlist; indirect `composer/semver` and `symfony/yaml` stated, with a guard that fails rather than skips | CLOSED | CORRECTED |
| F-13 | MINOR | The revision | D-606, D-603 (1), H-2/H-5 and the lane table recorded | CLOSED (one row inaccurate: NF-9) | CORRECTED |
| F-14 | MINOR | AC-4 is revised | AC-4 reworded, "No claim about test order" | CLOSED | CORRECTED |
| F-15 | MINOR | It is mentioned | §6, `frontendQualityWorkflow.spec.js` | CLOSED | CORRECTED |

## 4 · New findings, by severity

None is a BLOCKER or CRITICAL.

### NF-1 · MAJOR · Quality-tier, one of the six workflows that must be green before merge, cannot be started with the operations the plan asks to have authorised
- **Evidence (verified by reading):**
  - `greenfield-quality-tier.yml:17-20` has only two triggers: a weekly `schedule` and `workflow_dispatch`. It has no `push` and no `pull_request` trigger.
  - AC-7 (§5, line 114) says quality-tier is reachable before merge "by `workflow_dispatch`".
  - The permitted operations the Build Authorisation should name (§11 item 4) are `composer update --lock`, image pulls, the derived-image build, container runs, scratch worktrees, one push and one pull request. **No `workflow_dispatch` run is listed.**
  - D-609 (1) authorises one push and D-610 (1) one pull request. Neither authorises a dispatch.
  - D-610 (1)'s premise ("Without this, 'six before merge' cannot be met") covers frontend-quality and membership-architecture only. A pull request does not start quality-tier.
- **Inferred, not verified in this repository** (GitHub's documented behaviour):
  - A `workflow_dispatch` run can be started only when the workflow file exists on the **default branch**.
  - A `schedule` run happens only on the default branch.
  - Whether `greenfield-quality-tier.yml` exists on `main` was not checked (I have no git access).
  - If it does not, quality-tier cannot run on the slice before merge at all.
- **Impact:** as authorised, the condition "six green before merge" (D-609 (2)) cannot be met. The builder would hit an unauthorised operation at AC-7.
- **Correction (author: PD-Implementation-Engineer; the Principal rules):**
  - add the dispatch runs needed, by workflow and number, to §11 item 4 and to AC-7;
  - check, and record, that a dispatch is possible (the file on the default branch), or say how else quality-tier is evidenced;
  - put the dispatch question to the Principal, since D-609 and D-610 do not cover it.
- **Closure check:** §11 and AC-7 name the dispatch, and a recorded ruling covers it.

### NF-2 · MODERATE · The pull request's target branch, its merge-ref effect, and how the two after-merge workflows get started are not specified
- **Evidence (verified):**
  - AC-7 and §11 say "main or postgressql" without choosing one.
  - The slice is based on `election-flow-updated` (§2), and §12.1 P-4 records that `origin/main` is a Laravel 11 line last committed on 2026-08-05.
  - `knowledge-lint.yml:8-16`: `pull_request` filters on paths only, with no branch filter. `push` is limited to `[main, master]` **and** `docs/knowledge/**`.
  - `regression-detector.yml:3-8`: push to main or postgressql, plus a nightly schedule.
- **Inferred:**
  - On a `pull_request` event, GitHub runs the workflows against the PR's merge ref, which is the slice merged into the target branch. The result therefore reflects that combined tree, not the slice alone. If the PR has conflicts, `pull_request` workflows do not run at all.
  - GitHub evaluates a PR's path filter against the whole PR diff. A PR to `main` that carries `election-flow-updated`'s unmerged history would probably touch `docs/knowledge/**`, so knowledge-lint would **probably run before merge**. That contradicts §13.1 and AC-7 ("cannot run on the slice before merge").
  - After merge, knowledge-lint runs only on a push to main or master that changes `docs/knowledge/**`, and this slice changes nothing there. Regression-detector's nightly schedule runs only on the default branch.
  - The plan does not name where the slice merges. So "green after merge, or PBDIGIT-452 reopens" (D-609 (2)) may never get a run that decides it either way.
- **Correction:**
  - name the PR's target branch;
  - state that PR runs test the merge ref, and record the merge-ref SHA in AC-7;
  - name the merge target and the event that will start each of the two after-merge workflows, with a time bound;
  - correct the claim in §13.1 and AC-7 that knowledge-lint cannot run.
- **Closure check:** AC-7 names the PR target, the merge target, and each after-merge trigger.

### NF-3 · MODERATE · Where `vendor/` comes from in scratch worktrees and containers is not specified (step 0, §6.1, N-1, step 5)
- **Evidence:**
  - `vendor` is gitignored (RV-08, `.gitignore:4`). A fresh `git worktree` therefore has no `vendor/`.
  - §6 step 0 runs `php vendor/bin/deptrac` "in a scratch worktree at the base".
  - §6.1 runs `vendor/phpunit/...` and `--bootstrap vendor/autoload.php` with `--network=none` in a scratch worktree at `d75dbe391`.
  - N-1 runs "the GREEN tree" in `php:8.4-cli` but gives no command.
  - Step 5 runs `composer install --dry-run` "in the recorded `php:8.5-cli` image". The official `php:*-cli` images ship without Composer (inferred, from the image's published contents).
- **Impact:**
  - The procedures cannot run as written.
  - N-1's expected exit code 255 depends on `vendor/composer/platform_check.php` having been regenerated under the `^8.5` floor, and the plan does not say how that happens.
  - A `composer install` with network is not among the permitted operations.
- **Correction:** state, for each scratch or container run, how `vendor/` is produced, under which lock and Composer version, and whether the platform check was regenerated. Give N-1's full command. Add any `composer install` or Composer binary to the permitted operations.
- **Closure check:** step 0, §6.1, N-1 and step 5 each name where their `vendor/` comes from.

### NF-4 · MODERATE · The stop-and-split path contradicts T6 and the acceptance rule
- **Evidence:**
  - Step 0 says: if Deptrac fails for another reason, "PBDIGIT-453 is split out, and the slice proceeds without change (c)".
  - T6's GREEN state *is* change (c) (`vendor/bin/deptrac`), and PF-8 tests it. Without (c), T6 stays red, so GREEN cannot be reached.
  - AC-7 says that in this case the merge gate is "expected red at the Deptrac step, and AC-7 records that named, expected failure".
  - The next bullet says that "a red one blocks acceptance whatever its cause" (D-609 (2)).
  - `composer merge-gate` stops at the first failing command, so PHPStan and GreenfieldCore would produce no CI evidence.
- **Impact:** on the split path the slice can be neither green nor accepted. The plan does not say that PBDIGIT-452's acceptance then waits for the split-out item, or that T6 and PF-8 move with it.
- **Correction:** describe the split path in full:
  - T6 and PF-8 go with PBDIGIT-453;
  - PBDIGIT-452 cannot be accepted until the split item lands (or the Principal rules otherwise);
  - which merge-gate steps then go unevidenced.
- **Closure check:** step 0 and AC-7 agree with each other and with D-609 (2).

### NF-5 · MINOR · PD-Architect's C-1 is carried into the docblock but not into the guide
- I2 (C-1): "the test's docblock **and the guide**" classify T4 as the Architecture suite's runtime precondition.
- §6 puts it in the docblock. The §4 guide row lists the PHP version, the patch policy, the `pcre.jit` scope, how to raise the version, and the B-1 line, but not C-1.
- **Correction:** add the classification to the guide row.

### NF-6 · MINOR · Renaming the workflow step goes slightly beyond D-608 (1)
- D-608 (1)'s effect allows `greenfield-merge-gate.yml` to change "its `php-version`" and "add the locale step".
- §4 also renames the step to "Setup PHP 8.5" (the current name is `Setup PHP 8.3` at line 46). It is trivial, but it is outside the literal ruling on a file whose header says "neither … this workflow" changes.
- **Correction:** drop the rename, or say that the Principal's ruling covers it.

### NF-7 · MINOR · The cache-key risk row overstates the cache miss
- `restore-keys: ${{ runner.os }}-composer-` (`greenfield-merge-gate.yml:59-60`, and the same in `regression-detector.yml`) restores the most recent cache whose key has that prefix.
- So "the first run misses the old cache" is not quite right: a prefix match restores an older `vendor/`, which `composer install` then reconciles. The practical effect is small.

### NF-8 · MINOR · PF-2's expected result is incomplete
- With the floor at `^8.4.1` and the workflows at `'8.5'`, **T2 fails too**: the floor's minor is 8.4, the workflows' 8.5.
- N-2 ("T4 shown RED by PF-2") still holds. The fault table should expect T2 to fail as well, so the evidence does not record an unexpected failure.

### NF-9 · MINOR · The knowledge-lint row in the lane table is imprecise
- §4 says "PR/push only when `docs/knowledge/**` or its scripts change".
- In fact the push trigger is limited to main or master and to `docs/knowledge/**` only. The two scripts trigger only pull requests (`knowledge-lint.yml:8-16`).
- **Relevant to NF-2.** Also, both of knowledge-lint's steps are `continue-on-error`, so "green" there mostly shows that `composer install` works on 8.5.

### NF-10 · MINOR · The named `composer update --lock` operation runs project scripts that write outside the allowlist (inferred)
- This is part of the new list of permitted operations in §11.
- Without `--no-scripts`, the command runs `post-update-cmd` (`artisan vendor:publish --tag=laravel-assets --force`) and `post-autoload-dump` (`artisan package:discover`), both in `composer.json:62-68`.
- These can rewrite `bootstrap/cache/*` (and `services.php` is tracked: the git snapshot already shows it modified) or published assets.
- D-586's explicit-path commits contain the risk, but the plan should say how these files are handled, or use `--no-scripts`.

### NF-11 · MINOR · The evidence wording on where `pcre.jit=0` is needed is inconsistent
- §2 says N17 needs `pcre.jit=0` "at start-up".
- §13.3 says that setting it "by the phpunit configuration alone" lets N17 pass, so "the setting need not be process-wide".
- This changes nothing D-608 (1) ruled, but the two statements should agree.

## 5 · Answers to questions 1–6

**1. Closure table.** See §3: thirteen CLOSED, two PARTIALLY CLOSED (F-1, F-6), none OPEN.

**2. Are the rulings applied faithfully?**
- **D-608 (1): yes.**
  - `-d pcre.jit=0` goes only on the Architecture entry of the `merge-gate` script (§4 (b), AC-3, T3 (a)).
  - The workflow gets `php-version` and the locale step, with no `ini-values`. T3 (c) and PF-7 check this.
  - The single excess is the step rename (NF-6).
- **D-608 (2): applied.**
  - The Deptrac pre-check (step 0) and the stop-and-split rule are present.
  - The split path is internally inconsistent (NF-4).
- **D-608 (3): yes** (§10, Q-452-4).
- **D-608 (4): yes, pointer only.**
  - §4 places it out of scope; §8 and §10 point to PBDIGIT-457.
  - The slice adds no release control. "No release of this code until it is done" (§8) restates the description of the chosen option and does not widen it.
- **D-609 (1), the push, and D-610 (1), the PR: faithful.**
  - §11 item 4 and AC-7 name exactly one push and one PR, for CI only, with no merge.
  - But the operations list is **incomplete for the plan's own route** (no dispatch, NF-1).
- **D-609 (2): faithful as text.** Whether it can be met is the issue (NF-1, NF-2).
- **D-609 (3):** this review.
- **D-610 (2): faithful** (AC-4, §10 A-2).
- **D-610 (3): faithful** (§8 parity row → PBDIGIT-459).

**3. Are PD-Architect's conditions carried as testable obligations?**
- **A-1: yes.** N-1 "must be run, and its output kept, before GREEN is accepted" (§6 step 6). Its procedure is underspecified (NF-3).
- **B-1: yes.**
  - AC-6 requires 795/795 with L8 included, a control in which N17 alone fails, and a stop without widening.
  - The guide line is in §4.
- **C-1: partly.** It is in the docblock (§6) but not in the guide row (NF-5).
- **C-2: yes.** T4 fails closed on a floor it cannot parse as one range, and PF-9 is the planted fault. T4's RED on the base is genuine but depends on the runtime: it is red only on an 8.5 machine, as RV-08 noted.

**4. Session A's partial disagreement on F-1 (§13.1).**
- **Against the `on:` blocks, for a push of the slice branch: sound.** Neither knowledge-lint nor regression-detector has `workflow_dispatch`. knowledge-lint's push trigger needs main or master plus `docs/knowledge/**`. regression-detector's needs main or postgressql, or the schedule. All verified.
- **After D-610 (1), it is no longer accurate for knowledge-lint.** Its `pull_request` trigger has no branch filter, so the PR may well start it, depending on the PR diff (inferred, NF-2).
- **Regression-detector really cannot run before merge.**
- **D-609 (2) closes the disagreement as a governance matter:** six before merge, two after, or reopen. It leaves unspecified how and when the after-merge runs happen (NF-2).

**5. New content.**
- **T6 and step 0:** both are sound in design. T6's RED is genuine: `vendor/qossmic/` is absent (RV-08 verified it; source-declared here). Gaps: where step 0's `vendor/` comes from (NF-3), and the split path (NF-4).
- **N-1:** pinned to an image digest, with the expected exit 255 and the reasoning stated. It is honestly labelled "not yet run", and A-1 requires it to be run. Its command and `vendor/` provenance are missing (NF-3).
- **The derived locale image:** the network build is stated in §6.1 and named in §11 item 4. The known gap (the locale not yet shown in a container) is disclosed. Its `vendor/` provisioning is missing (NF-3).
- **The patch policy:** the latest 8.5 patch, explicitly labelled as two-point evidence (8.5.11 and 8.5.13) in §6.2, with the risk named in §8 for the risk acceptance. Adequate.
- **The claim about Composer's platform check:**
  - **The plan does treat it as source-read:** N-1 ("not yet run"), AC-4 ("source-read, not run"), §13.3 ("from Composer 2.10.3 source, not from a run"). It also notes that CI's Composer version is not pinned.
  - Two wordings are stronger than that: "verified by reading" (N-1) and the bold "**will include**" (§13.3 heading line). Neither changes a decision. Because A-1 requires N-1 to be run, the claim cannot become relied-on evidence without that run.

**6. Build-readiness: what the approval, the R3 risk acceptance or the Build Authorisation would still need**
1. The **`workflow_dispatch` runs** (at least quality-tier), and a ruling that permits them, together with confirmation that a dispatch is possible (NF-1).
2. The **PR's target branch** (main **or** postgressql, chosen), the merge-ref semantics, and the **merge target**, with the triggers and a time bound for knowledge-lint and regression-detector after merge (NF-2).
3. **`vendor/` provisioning** for step 0, §6.1, N-1 and step 5, plus any `composer install` with network or Composer binary as a permitted operation (NF-3).
4. **The split path** described consistently with T6 and D-609 (2) (NF-4).
5. The Build Authorisation must also:
   - cite D-608 (3) and PD-Architect's `cfa0e7b0a` (the F-8 closure check);
   - name the base commit `eec93d919` and the plan revision;
   - state how `composer update --lock` script side effects are handled (NF-10).
6. The **R3 risk acceptance** list in §11 (patch drift, `pcre.jit` scope, rollback to 4 + 2 only, other lanes, Deptrac 4.7) is adequate for what the plan states. If the PR route (NF-2) stays, the Principal may also wish to accept a PR result based on the merge ref.
7. **The Principal's confirmation of AC-1 … AC-7** (§5 heading), which has not yet been recorded.

## 6 · Referrals to the Principal (assessment only; I decide nothing)
1. **The dispatch (NF-1):** should the Build Authorisation name one `workflow_dispatch` run of greenfield-quality-tier (and any others), for CI only? D-609 (1) and D-610 (1) do not cover it.
2. **The PR target and merge target (NF-2):** main or postgressql for the CI pull request, and into which branch PBDIGIT-452 will merge. Both decide whether the after-merge leg of D-609 (2) can ever be decided.
3. **The split path (NF-4):** if Deptrac 4.7 fails at step 0, confirm that PBDIGIT-452's acceptance waits for the split-out PBDIGIT-453, or rule otherwise.
4. **The step rename (NF-6):** whether D-608 (1) covers renaming the step label in the frozen workflow.

## 7 · Verdict
**REVISE AND RESUBMIT, narrow.**
- **What would bring it to ACCEPT WITH FINDINGS:** a Rev 1.5 that resolves NF-1 … NF-4, after the Principal rules on referrals 1–3. The MINOR findings may be folded in or carried forward.
- **Suggested scope of a re-review:** NF-1 … NF-4 and the text that changes; the Principal decides.
- **Not re-opened:** anything RV-08 found sound. The direction (`^8.5`, all eight workflows on 8.5) is untouched.
- **A verdict is not a Build Authorisation.** It accepts, approves and authorises nothing.

## 8 · Completion declaration
- **Read:** the commission; S1; I1; I2; I3 (pinned copy, lines 3608–3685; working tree searched for headings, and D-615 read); I4–I6; `composer.json`; all eight workflows (`on:` blocks and PHP steps; three in full); `phpunit.xml` (searched); the registry and the activation act. All read-only.
- **Run:** nothing. No command, no CI, no container, no hash computation.
- **Written:** nothing. No file was created, edited or deleted.
- **Not verified:**
  - every hash;
  - every container run and local run the plan cites;
  - Composer 2.10.3's platform-check behaviour;
  - whether Deptrac 4.7 passes;
  - whether `greenfield-quality-tier.yml` exists on the default branch;
  - the PR merge-ref and path-filter behaviour (GitHub documentation, inferred);
  - whether the official php images lack Composer (inferred);
  - the side effects of the Composer scripts (inferred);
  - the diff of `election-flow-updated` against main or postgressql;
  - whether `postgressql` exists on the remote.
- **Independence:** self-reported, with the limits in §1c.
- **Delivery:** to the Principal and PDGE at the same time, through the invoking session's verbatim relay. The review is complete and I stop here.
