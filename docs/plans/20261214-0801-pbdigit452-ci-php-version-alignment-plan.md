# PBDIGIT-452 — CI PHP version vs the PHP-pinned Architecture guard tests: EP-01 implementation slice plan

- **Status:** PROPOSED, **Rev 1.6**, 2026-12-14: Rev 1.5 plus **D-620 (1)–(3)** (Q-452-5 … 7 ruled; §5 AC-7, §6 step 0, §10); NF-5 … NF-11 checked closed by PDGE (register §11.390). Rev 1.5: answers RV-20261214-09 (REVISE AND RESUBMIT, narrow; `docs/publicdigit/reviews/2026-12-14-RV-20261214-09-pbdigit452-delta-re-review-report.md`, sha256 `d1596ee6…38c8`, verified) and folds in **D-616 (1)–(2)**. NF-1 … NF-4 and the text changed for them are for the next re-review (D-616 (2)); NF-5 … NF-11 are corrected for PDGE's check. Finding → line table in **§14**. Rev 1.4: Rev 1.3 plus **D-610 (1)–(3)** and PD-Architect's D-608 (3) confirmation (`cfa0e7b0a`: conditions A-1, B-1, C-1, C-2). Rev 1.3: Rev 1.2 plus the **D-609** rulings on AC-7's two open points (§5, §10); nothing else changes. Rev 1.2: **Planning only** (D-588 (2)): **no code, workflow, composer or lock change, no CI run, no merge.**
  - Rev 1.2 answers RV-20261214-08 (REVISE AND RESUBMIT; report `docs/publicdigit/reviews/2026-12-14-RV-20261214-08-pbdigit452-ci-repair-plan-review-report.md`, sha256 `03b426a6…f491`, verified) and folds in the Principal's rulings **D-606** (PHP 8.5) and **D-608 (1)–(4)**. Dispositions in **§13**.
  - **PBDIGIT-453 is folded into this slice** (D-608 (2)).
  - Still needed: ~~PD-Architect's confirmation~~ **done** (`cfa0e7b0a`, all three points CONFIRMED with conditions, folded in Rev 1.4); the **delta re-review** of RV-20261214-08 (D-609 (3)); the Principal's approval of the reviewed plan with R3 risk acceptance (D-585); then a **Build Authorisation** (D-579).
- **Author:** Session A, acting as **PD-Implementation-Engineer** (activation checked 2026-12-14: AST-025 `adoption: verify`, entry approved 2026-12-13; act ISSUED 2026-12-13).
- **Story:** PBDIGIT-452 (`docs/publicdigit/backlog/PBDIGIT-452-architecture-suite-php-version-vs-ci.md`).
- **Engineering briefing:** skipped — EKS-85 suspended for Session A (EKS-127 / G-3 decision record §12).

---

## 1 · Objective

The CI merge gate must be able to run the Architecture suite, including the C-1a guard's PHP-pinned ratchet tests, on the PHP version the project actually supports. That makes a green CI gate possible for merging C-1a (D-561) and the other accepted branches.

**This is not a business capability.** It is platform and test infrastructure. **It has no domain design** (see §10 on D-581 (3)).

## 2 · Baseline (verified 2026-12-14)

**Base commit for planning:** `eec93d919` on `election-flow-updated`. **The C-1a guard tests** are at `d75dbe391` on `communication/pbdigit446-c1a` (accepted, not merged).

| Fact | Value | Evidence |
|---|---|---|
| Composer floor | `require.php: ^8.3`; lock `platform.php: ^8.3`; no `config.platform` | `composer.json`, `composer.lock` |
| **What the lock really requires** | **PHP ≥ 8.4.1.** Seven locked packages: `symfony/clock`, `css-selector`, `event-dispatcher`, `string`, `translation` 8.1.x, and dev `symfony/var-exporter`, `symfony/yaml` 8.1.x, all `php: >=8.4.1` | `composer.lock`, since `a25957eba composer update` |
| Development runtime | PHP 8.5.11 (Fedora; `pcre.jit=0`; `de_DE.UTF-8` installed) | `php -v`, `php -r` |
| CI PHP versions | **8.3**: `greenfield-merge-gate`, `greenfield-quality-tier`, `architecture-ratchet`, `frontend-quality`, `knowledge-lint`, `role-permission-verification`. **8.2**: `membership-architecture`, `regression-detector` | `.github/workflows/*.yml` |
| Merge gate | `composer merge-gate` runs `phpunit --testsuite=Architecture`, then Deptrac, then PHPStan, then `--testsuite=GreenfieldCore` | `composer.json` |

**The C-1a guard tests on each PHP version.** Each run used an official `php:<v>-cli` container, `--network=none`, with the worktree mounted as an overlay (writes discarded). The command was `phpunit --no-configuration … tests/Architecture/CommunicationDependencyScanTest.php` (795 tests).

| PHP | Result | What fails, and why |
|---|---|---|
| **8.2** | **does not start** (exit 255) | Composer platform check: "dependencies require PHP >= 8.4.1" |
| **8.3** (CI today) | **does not start** (exit 255) | same platform check. **Every CI workflow on 8.3 or 8.2 is already broken at the dependency level, C-1a or not.** In CI, `composer install` from the lock refuses first (standard Composer behaviour; inferred, not run in CI) |
| **8.4.28** | 3 failures | **L9 (version):** pinned hits gone in 8.4: `SplHeap`, `SplMaxHeap`, `SplMinHeap`, `SplPriorityQueue` `::__unserialize`. **N17 PCRE (environment):** `pcre.jit=1` at start-up. **L8 (environment):** locale `de_DE.UTF-8` missing. K-P/S_k passes |
| **8.5.13** | 2 failures | the same two **environment** failures; **L9 and K-P pass** |
| 8.5.13 with `-d pcre.jit=0` | N17, L9, K-P all pass | the PCRE failure is fixed by the start-up setting |
| 8.4.28 with `-d pcre.jit=0` | N17 and K-P pass | — |
| 8.5.11 (local) | 795/795 OK | the environment has `jit=0` and `de_DE` installed |

**Conclusion:**
- The C-1a pins (L9, S_k) hold on PHP **8.5.x** and break on 8.4: L9 loses 4 hits.
- Two C-1a tests (N17, L8) are **environment-coupled**, independent of the version: they need `pcre.jit=0` **set before the test runs** — at start-up with `-d`, or by the phpunit configuration's `<ini>` (both shown, 2026-12-14); D-608 (1) chose `-d` on the Architecture step — and the `de_DE.UTF-8` locale.
- The composer floor `^8.3` is **already false**: the lock cannot install below 8.4.1.

## 3 · The four directions and the choice

| Direction (from the backlog item) | Assessment |
|---|---|
| 1 · Align the CI PHP version with the supported runtime | **Necessary but not sufficient on its own:** which runtime is "supported" is undefined while the floor says 8.3 and the lock says 8.4.1 |
| 2 · Pin the sets per PHP minor | Two maintained sets (8.4 and 8.5) and a version switch inside a ratchet test; more surface, and the development runtime is 8.5 anyway. **Only needed if production must stay on 8.4** |
| 3 · Skip the pinned assertions outside the pinned version | **Rejected.** A ratchet that silently skips is not a ratchet: on a wrong runtime the guard's drift check would stop guarding without anyone noticing. This contradicts the fail-closed design of C-1a (D-555 … D-561) |
| **4 · Raise the composer floor** | **CHOSEN:** raise to **`^8.5`**, with direction 1 as its direct consequence (every CI workflow on 8.5) |

**Why direction 4, at 8.5:**
1. **The floor is already false.** The lock needs 8.4.1, so `^8.3` advertises a runtime nobody can install. Correcting it is a fix to the truth, not a new policy.
2. **8.5 is the only minor on which the C-1a scan's version-pinned tests hold** (L9, S_k). *Narrowed in Rev 1.2 (F-7):* the evidence is **the C-1a scan test only** (8.5.11 locally, 8.5.13 in a container; 8.4.28 fails L9). Nothing here shows the other suites green on 8.5.
3. **One supported minor means one pinned set.** No per-version switch inside a guard, so the guard stays simple and fail-closed.
4. **A new PHP minor becomes an explicit, reviewed event.** That is the ratchet's stated intent ("re-pin only in a reviewed change").

**Q-452-1 is answered by D-606:** PublicDigit targets PHP 8.5 (CI, the declared minimum, the live server). Variant 4 + 2 remains only as the **rollback** route (§8).

## 4 · File scope (allowlist for the build)

| File | Change | Tier | Authority |
|---|---|---|---|
| `composer.json` | (a) `require.php` `^8.3` → `^8.5`; (b) `merge-gate` script: the **Architecture step only** becomes `@php -d pcre.jit=0 vendor/phpunit/phpunit/phpunit --testsuite=Architecture`; (c) `merge-gate` script: Deptrac path `vendor/qossmic/deptrac-shim/deptrac` → `vendor/bin/deptrac` (PBDIGIT-453) | R2 | D-606; D-608 (1); D-608 (2) |
| `composer.lock` | `content-hash` and `platform.php` only, via **`composer update --lock --no-scripts`** (**no package changes**, AC-5; NF-10) | R1 | D-606 |
| `.github/workflows/greenfield-merge-gate.yml` | `php-version` `'8.5'`; **one step that generates the `de_DE.UTF-8` locale**. **No `ini-values`. The step label `Setup PHP 8.3` (line 46) is not renamed** (NF-6: outside the literal D-608 (1); the label is left stale and noted in the guide) | R3 | D-608 (1) |
| `.github/workflows/{architecture-ratchet, greenfield-quality-tier, frontend-quality, knowledge-lint, role-permission-verification, membership-architecture, regression-detector}.yml` | `php-version` `'8.5'` only | R3 | D-606 |
| `tests/Architecture/SupportedPhpVersionTest.php` | **new**: fitness tests T1 … T6 (§6) | R1 (R2 under `tests/Architecture/**`) | — |
| `developer_guide/platform/…` (path from `php scripts/doc-placement.php` at build time) | short guide: the supported PHP version, the patch policy (F-4), the `pcre.jit` scope, how to raise the version; **T4 classified as the Architecture suite's runtime precondition, and T1–T3, T5, T6 as platform and build checks (PD-Architect C-1; NF-5)**; the unchanged `Setup PHP 8.3` label (NF-6); **one line (PD-Architect B-1):** a direct `phpunit --testsuite=Architecture` run on a JIT-on PHP, without the composer script, fails N17 **for an environmental reason, not an architecture violation** | R0 | — |
| `docs/publicdigit/platform/evidence/2026-12-14-pbdigit452/` (path confirmed with `doc-placement.php`) | evidence pack (§7) | R0 | F-12 |
| `.claude/sessions/<date>.md` | Session A's own lines only; never other sessions' lines (D-586) | — | F-12 |

**`composer.json` change (b) follows a precedent in the same file:** the `quality-gate` script already passes `-d` settings through `@php` (`composer.json:83`, verified). The `@php -d …` form is therefore known to work in this repository's scripts.

**Not in scope:**
- the C-1a guard and its tests (no change to L9, K-P, N17 or L8);
- **the xdebug pin in `quality-gate` (`composer.json:83`, `php_xdebug-3.5.3-8.3-ts-vs16-x86_64.dll`)** (F-11): it names a **Windows** DLL for a developer machine. On Linux CI it does not load (the header at `greenfield-quality-tier.yml:10-13` says "a harmless startup notice"; source-declared). It does not pin CI's PHP version. **Recorded as out of scope: PBDIGIT-458** (prepared by PDGE);
- the release precondition, the server upgrade and the deploy guide: **PBDIGIT-457** (D-608 (4));
- any application code; any merge; any push **other than the one CI push of D-609 (1)** (AC-7).

**Risk tier:** **R3**, from `npm run engineering-path:classify -- composer.json composer.lock .github/workflows/…`: CI workflows are "enforcement points". Under D-585: a full independent review, **plus the Principal's approval of the reviewed plan and explicit risk acceptance**, plus a Build Authorisation.

**Shared configuration (F-13; D-603 (1)):** the workflows are shared by other lanes, so the change needs the Principal's approval (which R3 already requires). **The lanes affected:**

| Workflow | Runs | Trigger (verified, `on:` blocks) | Lane |
|---|---|---|---|
| greenfield-merge-gate | `composer merge-gate` | pull_request; push to main/postgressql; dispatch | every merge |
| architecture-ratchet | `ArchitectureRatchetTest.php` | pull_request; push (any branch); dispatch | every branch |
| role-permission-verification | migrate, `PermissionSeeder`, `check_roles.php --strict` (on CI's own database) | pull_request; push to main; dispatch | roles |
| greenfield-quality-tier | `composer quality-gate` (Infection) | weekly schedule; dispatch | quality measurement |
| frontend-quality | `npm run quality:ratchet`, design-check, build | push/PR to main/postgressql | front end |
| membership-architecture | Membership guardrails | push to main/postgressql/phase-*; PR to main/postgressql | Membership |
| knowledge-lint | `scripts/knowledge-lint.php` (both steps `continue-on-error`, so "green" mostly shows that `composer install` works on 8.5) | **pull_request** (any target) when `docs/knowledge/**`, `scripts/knowledge-lint.php` or `scripts/knowledge-graph.php` change; **push** only to main/master **and** only for `docs/knowledge/**` (NF-9, `knowledge-lint.yml:8-16`) | knowledge |
| regression-detector | regression detection | push to main/postgressql; nightly schedule | all |

## 5 · Acceptance criteria (proposed by the implementer; PD-Architect confirms three points (D-608 (3)); the Principal confirms all)

- **AC-1:** `composer.json` declares `php: ^8.5`, and every locked package's PHP constraint is satisfied by 8.5.0. *Note:* `lcobucci/jwt` (`~8.5.0` among its alternatives, `composer.lock:2067`) caps at 8.5.x; T1 covers it.
- **AC-2:** every workflow that sets up PHP uses 8.5.
- **AC-3 (D-608 (1)):** the `merge-gate` script passes `-d pcre.jit=0` **on its Architecture step only**; the merge-gate workflow generates `de_DE.UTF-8`; the workflow sets **no** `ini-values`.
- **AC-4 (reworded, F-14):** a runtime whose PHP minor differs from the floor's minor is refused **with a clear message**:
  - **below the floor**, by Composer's runtime platform check (exit 255 before any test runs; see §6 negative run N-1);
  - **above the floor's minor** (8.6+), by T4, whose message names the required action ("re-pin L9/S_k and raise the floor in one reviewed change").
  - **T4 is the only runtime guard above the floor** (D-610 (2): the floor stays `^8.5`, T4 guards above it). Composer's runtime platform check uses only the constraint's **lower bound** (PD-Architect, `getPlatformCheck` source-read, not run), so it never refuses 8.6.
  - *No claim about test order.* The pinned guard tests may still report their own diffs in the same run.
- **AC-5 (F-10):** no package name or version in the lock changes. **Checked** by a before/after comparison of every `packages` and `packages-dev` entry's `name` and `version` (§6 step 4); only `content-hash` and `platform.php` may differ.
- **AC-6 (F-6; PD-Architect B-1), one reproducible procedure** (§6.1): on PHP 8.5 in a container from a **recorded image digest**, with `de_DE.UTF-8` generated and `-d pcre.jit=0`, the C-1a scan test passes **795/795, L8 included**, and the control without `-d pcre.jit=0` fails **N17 alone**. **If either cannot be shown: STOP and report; do not widen the JIT or locale scope to compensate.** The C-1a scan test passes on a scratch composition of the C-1a commit plus this slice's `composer.json`/`composer.lock`. *The "after the C-1a merge" route is dropped;* a run after that merge is follow-up evidence, not acceptance.
- **AC-7 (F-1; NF-1, NF-2; D-616 (1)): the first CI run.** Each workflow run is recorded in the evidence with **run ID, event, ref, the commit tested (for a pull request: the merge-ref SHA and its head and base), the PHP patch printed by setup-php, and the result**.
  - **The operations (the Build Authorisation names them; nothing else is started, pushed or merged):**
    - **one push** of the slice branch (D-609 (1));
    - **one pull request to `main`**, for CI only, never merged (D-610 (1); **target ruled by D-620 (1)**);
    - **`workflow_dispatch` runs on the slice branch, by name, once each: `greenfield-quality-tier`** (its only pre-merge route), plus at most **one re-run per workflow** for a failure unrelated to the slice, with the reason recorded (D-616 (1)). *Dispatch is possible:* the workflow file is on the default branch `main` (`origin/HEAD → origin/main`; present at `origin/main` `e698cfdbb`, PDGE and Session A, 2026-12-14). `greenfield-merge-gate` and `role-permission-verification` are also dispatchable; they need no dispatch, because the pull request starts them;
  - **How each workflow is evidenced:**

    | Workflow | Before merge, started by | Note |
    |---|---|---|
    | architecture-ratchet | **the push** (`push:` with no branch filter) | **cannot be dispatched**: its file is not on `main` (nor `postgressql`), checked 2026-12-14. A push runs the workflow file from the pushed commit, so the push route is unaffected |
    | greenfield-merge-gate | the pull request | dispatchable if the PR run must be repeated |
    | role-permission-verification | the pull request | dispatchable likewise |
    | frontend-quality | the pull request to `main` | — |
    | membership-architecture | the pull request to `main` | — |
    | greenfield-quality-tier | **one dispatch** (D-616 (1)) | no push or PR trigger |
    | knowledge-lint | **the pull request, as extra evidence** (NF-2: its `pull_request` trigger has no branch filter, and the PR diff against `main` touches 5 files under `docs/knowledge/**`, verified) | D-609 (2) still requires its run **after merge** |
    | regression-detector | — (push to main/postgressql or nightly schedule on the default branch only) | after merge only |

  - **The pull request tests the merge ref** (NF-2): GitHub runs `pull_request` workflows on the PR's merge commit, not the slice tip. **Against `main`, that tree equals the slice's tree:** `origin/main` (`e698cfdbb`) is an ancestor of the slice base (`git merge-base` = `origin/main`), and `git merge-tree` reports no conflict (verified 2026-12-14). Against `postgressql`, the same holds (ancestor, no conflict), but most workflow files are missing there; hence `main`. If a conflict ever appears, `pull_request` workflows do not run, and the build stops and reports.
  - **After merge (D-609 (2); NF-2). The merge target is `main` (D-620 (2)).** The after-merge leg (knowledge-lint, regression-detector) is evidenced on `main` **within 48 hours** of the merge. Under the records protocol, that merge into `main` counts only through the Principal's T-11p `Merge:` decision (D-617 (2)). Bringing `election-flow-updated` to `main` is not part of this slice. *The options as assessed in Rev 1.5:*
    - merged into **`main`**: regression-detector runs on that push and nightly; knowledge-lint runs on that push if it brings `docs/knowledge/**` changes. **Time bound:** both results recorded within 48 hours of the merge (the next nightly run);
    - merged into **`election-flow-updated`** (where the work lives): **neither workflow has a trigger there**, so the after-merge leg of D-609 (2) **cannot be decided** until that branch reaches `main`. The Principal would need to rule how it is decided (e.g. at the merge of `election-flow-updated` into `main`).
  - **Expected outcome:** with PBDIGIT-453 folded in (D-608 (2)), the merge gate is expected green **if** the pre-build Deptrac 4.7 run (§6 step 0) passes. **On the split path (NF-4), see §6 step 0:** PBDIGIT-452 is **not accepted** until the split item lands.
  - **If CI is red for a reason outside this slice:** the run is recorded with the failing job and its cause classified (in-slice / outside / environment); each outside cause becomes a backlog item; one re-run per workflow is allowed for it (D-616 (1)). **Acceptance requires the six pre-merge workflows green** (D-609 (2)); a red one blocks acceptance whatever its cause.
  - **Ruled:** D-609 (1) the push; D-610 (1) the pull request; **D-616 (1) the dispatch and re-runs**; D-609 (2) six before merge, two after merge, or PBDIGIT-452 reopens.
  - **Ruled, D-620:** (1) the PR targets `main`; (2) the merge target is `main`, after-merge leg within 48 hours; (3) the split path as in §6 step 0.

## 6 · Test-first plan (RED → GREEN)

**New file `tests/Architecture/SupportedPhpVersionTest.php`.** Pure file and runtime inspection: no database, no Laravel boot.

**Classification (PD-Architect C-1), stated in the file's docblock:** T4 is the Architecture suite's runtime precondition (the pinned C-1a guard tests are only meaningful on the minor they were pinned on, and T4 runs in the same process, in the merge gate's first PHPUnit step). T1, T2, T3, T5 and T6 are **platform and build consistency checks, hosted in the Architecture suite because it is the merge gate's first step**. Neither kind is a product architecture rule.

**Indirect libraries (F-12):** T1 uses `composer/semver` (3.6.0, locked in the production section, `composer.lock:220`); T2 and T3 use `symfony/yaml` (v8.1.11, dev section, `composer.lock:12950`). **Neither is a direct requirement in `composer.json`.** They are relied on as locked indirect dependencies, not added as direct requirements (adding them would change `composer.json` `require` beyond the allowlist). **Guard:** each test first asserts the class exists and **fails** (never skips) with a message naming the package, so a future removal is visible, not silent.

**An existing workflow test (F-15):** `tests/js/Tooling/frontendQualityWorkflow.spec.js` already parses `frontend-quality.yml`; it asserts only that `setup-php` is used and `composer install --no-scripts` runs (lines 43-45). **No conflict:** it does not check the version. T2 is the PHP-side check of the version.

| ID | Test | RED on base (expected) | GREEN after |
|---|---|---|---|
| T1 | every locked package's `require.php` is satisfied by the floor's lowest version (`composer/semver`) | **RED:** floor 8.3.0 fails `>=8.4.1` (7 packages named) | floor `^8.5` |
| T2 | every `.github/workflows/*.yml` `setup-php` `php-version` equals the floor's minor (`symfony/yaml`) | **RED:** 2 workflows on 8.2 vs 8.3; after GREEN-1 all 8 red until GREEN-2 | all `'8.5'` |
| T3 (revised, D-608 (1)) | (a) the `merge-gate` script's Architecture entry contains `-d pcre.jit=0`, and **no other** entry does; (b) the merge-gate workflow has a step generating `de_DE.UTF-8`; (c) the workflow has **no** `ini-values` | **RED:** (a), (b) absent | present |
| T4 | **the Architecture suite's runtime precondition** (PD-Architect C-1; not a product architecture rule): the running PHP minor equals the floor's minor, message "re-pin L9/S_k and raise the floor in one reviewed change". **Fails closed (C-2):** if `require.php` is not one simple caret or tilde range (e.g. `^8.5 \|\| ^9.0`), T4 **fails** with a message and never guesses a minor | **RED:** runtime 8.5 vs floor 8.3 | floor 8.5 |
| T5 | `composer.lock` `platform.php` equals `composer.json` `require.php` | passes on base — **a control** | passes |
| **T6 (new, PBDIGIT-453)** | every `vendor/…` binary path named in the `merge-gate` script exists after `composer install` | **RED:** `vendor/qossmic/deptrac-shim/deptrac` absent (verified) | `vendor/bin/deptrac` (Deptrac 4.7.2, verified) |

**Sequence:**
**Where `vendor/` comes from (NF-3; F-6), rule V-1 for every scratch worktree:** `vendor/` is git-ignored, so each scratch worktree gets its own by **`composer install --no-scripts --no-interaction`**, run on the host (Composer 2.10.3, PHP 8.5.11) **from that worktree's own `composer.lock`**, with network access to Packagist — **a permitted operation the Build Authorisation must name**. This also **regenerates `vendor/composer/platform_check.php` from that worktree's `composer.json`** (so in the GREEN tree it carries the `^8.5` lower bound). Containers then mount the worktree with `--network=none` and use that `vendor/`; nothing is installed inside a container. The evidence records, per run, the worktree's commit, the lock's `content-hash` and the Composer version.

0. **Pre-build Deptrac check (D-608 (2)), before any change:** in a scratch worktree at the base, after V-1, run `php vendor/bin/deptrac analyse --no-progress`. Output recorded in the evidence.
   - **Passes, or fails only on the path:** proceed.
   - **Fails for any other reason** (configuration under 4.7, or violations): **STOP** and report. **The split path (NF-4; ruled, D-620 (3)):** PBDIGIT-453 is split out **with change (c), T6 and PF-8**; this slice proceeds without them. Consequences, stated: the merge gate stays **red at the Deptrac step**, and `composer merge-gate` stops there, so **PHPStan and GreenfieldCore produce no CI evidence**; since a red pre-merge workflow blocks acceptance (D-609 (2)), **PBDIGIT-452 cannot be accepted until the split PBDIGIT-453 lands** (D-620 (3)).
1. Write T1 … T6. Record the RED run: assertion failures, 0 errors, command and exit code.
2. **GREEN-1:** `composer.json` (a), (b), (c); **`composer update --lock --no-scripts`** (NF-10: no `post-update-cmd` or `post-autoload-dump`, so no `artisan vendor:publish` or `package:discover` writes). Then `git status` in the worktree must list **only allowlisted files**; any other modified tracked file is restored with `git checkout -- <file>` in that worktree and recorded. T1, T4, T5, T6 and T3 (a) green; T2 and T3 (b) still red.
3. **GREEN-2:** the workflows. All green.
4. **AC-5 check (F-10):** a script compares the `name`/`version` pairs of `packages` and `packages-dev` in the lock before and after; expected identical; the diff of the whole lock must show only `content-hash` and `platform`. Output in the evidence.
5. **Regression:**
   - the Architecture suite by test name against the baseline (in a worktree; 72 environmental `fe_sendauth` errors expected locally);
   - `composer validate`;
   - **`composer check-platform-reqs --lock --no-dev`** in the recorded `php:8.5-cli` image, offline: `podman run --rm --network=none --security-opt label=disable -v <worktree>:/app:O -v /usr/share/composer:/usr/share/composer:ro -v /usr/bin/composer:/usr/local/bin/composer:ro -w /app php@sha256:e33c9c49…5618 php /usr/local/bin/composer check-platform-reqs --lock --no-dev` (the official image ships no Composer, NF-3; the host's Composer 2.10.3 is mounted read-only). *Shown to work on the C-1a worktree, 2026-12-14: every requirement `success` on 8.5.13.* Replaces Rev 1.4's `composer install --dry-run`;
   - AC-6 (§6.1).
6. **Negative runs (F-9):**
   - **N-1, a wrong-minor runtime (PD-Architect A-1: must be run, and its output kept, before GREEN is accepted):** the GREEN tree in `php:8.4-cli` (digest `sha256:150f2510d8d74a01a9dffa2fcaf1ec59050b9b8d6cf5c29ffa32b668f4fa0f01`, pulled 2026-12-14). **Expected: exit 255 from Composer's platform check**, before T4 runs. *Why:* Composer 2.10.3's `AutoloadGenerator` puts the root package first in the package map (`buildPackageMap`, `[[$rootPackage, '']]`) and passes that map to `getPlatformCheck`, so the root `^8.5` enters `vendor/composer/platform_check.php` (read in Composer's source (`/usr/share/composer/src/Composer/Autoload/AutoloadGenerator.php`), **not run** (NF-3 wording); CI's Composer version is not pinned). So T4's message is unreachable below 8.5; **T4's own value is at 8.6+.** **Command (NF-3):** in the GREEN scratch worktree after V-1, `podman run --rm --network=none -v <worktree>:/app:O -w /app php@sha256:150f2510…0f01 php vendor/phpunit/phpunit/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Architecture/SupportedPhpVersionTest.php; echo exit=$?` — expected `exit=255` and Composer's "Your Composer dependencies require a PHP version \">= 8.5.0\"" message.
   - **N-2:** T4 itself is shown RED by PF-2 (below).
7. **Planted faults** (scratch copies):

| Fault | What it does | Must be caught by |
|---|---|---|
| PF-1 | one workflow back to 8.3 | T2 |
| PF-2 (corrected, F-9) | floor `^8.4.1` (lock updated to match) | **T1 passes** (8.4.1 satisfies `>=8.4.1`); **T4 fails** on 8.5; **T2 also fails** (floor minor 8.4 vs workflows `'8.5'`; NF-8). *With `^8.4` both T1 and T4 fail, which does not isolate T4* |
| PF-3 | `-d pcre.jit=0` removed from the Architecture entry | T3 (a) |
| PF-4 | locale step removed | T3 (b) |
| PF-5 | lock `platform.php` not updated | T5 |
| PF-6 | `-d pcre.jit=0` added to the GreenfieldCore entry too | T3 (a), "no other entry" |
| PF-7 | `ini-values: pcre.jit=0` added to the workflow | T3 (c) |
| PF-8 | Deptrac path back to `vendor/qossmic/…` | T6 |
| PF-9 (C-2) | `require.php` set to `^8.5 \|\| ^9.0` (in a scratch copy) | T4 fails **with the "cannot parse the floor as one range" message**, not a minor mismatch |

**Limits, stated (reconciled with AC-7, F-1):**
- T2, T3 and T6 check **files**. GitHub's runner behaviour is proved only by AC-7's CI runs, started by **the one push (D-609 (1)), the one pull request (D-610 (1)) and the named dispatch runs (D-616 (1))** that the Build Authorisation may name (F-1).
- regression-detector cannot run before merge; knowledge-lint runs on the pull request as extra evidence, but D-609 (2) still requires its after-merge run (AC-7).
- These are configuration-fitness tests, not product behaviour.

### 6.1 AC-6 procedure (F-6)

1. **Image:** derive a local image from `docker.io/library/php@sha256:e33c9c494e41d56e18c4e9609b98dbdeac68682916cd7d2917582492a6e15618` (php:8.5-cli, pulled 2026-12-14; the exact patch is printed and recorded), installing the `locales` package and running `sed -i 's/^# de_DE.UTF-8/de_DE.UTF-8/' /etc/locale.gen && locale-gen` **inside the image build**. This build needs network; it is a permitted operation to be named in the Build Authorisation. **Record the derived image's digest.**
   - *Known gap:* the locale in a container has **not yet** been shown. The earlier 8.5.13 container runs passed N17 with `-d pcre.jit=0` but still failed L8 for lack of the locale. Locally (Fedora 8.5.11, `de_DE.UTF-8` installed) the test passes 795/795.
2. **Composition:** a scratch worktree at the C-1a commit `d75dbe391` (`communication/pbdigit446-c1a`), then `git checkout <slice GREEN commit> -- composer.json composer.lock` inside that scratch worktree, **then V-1** (`composer install --no-scripts` from the overlaid lock, so `vendor/` and its platform check match the slice; NF-3). **No merge, no commit**; the scratch worktree is discarded afterwards (no `git worktree remove` by Session A without permission).
3. **Run** (`--network=none`, worktree mounted as an overlay so writes are discarded):
   `podman run --rm --network=none -v <scratch>:/app:O -w /app <derived-image@digest> php -d pcre.jit=0 vendor/phpunit/phpunit/phpunit --no-configuration --bootstrap vendor/autoload.php tests/Architecture/CommunicationDependencyScanTest.php`
4. **Pass condition:** `OK (795 tests …)`, exit 0; output and both digests in the evidence.
5. **Control:** the same run without `-d pcre.jit=0` must fail N17 only (it did on 8.5.13, and with `pcre.jit=0` set by the phpunit configuration alone N17 passed and only L8 failed, 2026-12-14).

### 6.2 Patch policy (F-4)

- **Policy (proposed):** CI follows the latest **8.5.x** patch (`php-version: '8.5'`); the patch is not pinned. The pins (L9, S_k) are claimed stable **across the 8.5 minor on two-point evidence only: 8.5.11 and 8.5.13.** That is labelled as such, here and in the guide.
- **Why not pin the patch:** a pinned patch must be raised by hand for every security release; the guard already fails closed and names the drifting hit, so a patch-caused change surfaces as a guard failure, to be re-pinned in a reviewed change.
- **Evidence records** the exact patch of every run (container and CI) and the image digests above.
- **Risk:** a later 8.5.x changes a reflection hit set; the merge gate goes red without a code change. Named in §8 for the Principal's risk acceptance.

## 7 · Evidence and records

- **Evidence** goes to `docs/publicdigit/platform/evidence/2026-12-14-pbdigit452/` (path confirmed with `doc-placement.php` at build time; in the allowlist, F-12):
  - the pre-build Deptrac run; RED and GREEN outputs; the AC-5 comparison; container runs with image digests and patch versions; negative runs N-1, N-2; fault results; AC-7's CI run table (when authorised); SHA256SUMS;
  - no personal paths.
- **Commits** (D-586): explicit paths only, and only Session A's own changes.
  - (a) test, config and guide;
  - (b) evidence.
- PDGE updates the status records; Session A does not.

## 8 · Risks (revised, F-5, F-7, F-13)

| Risk | Mitigation / for the Principal's risk acceptance |
|---|---|
| **A release reaches a server below 8.5** (D-606's precondition has no control in this slice) | **PBDIGIT-457** (D-608 (4)), PROPOSED: the release precondition, the server upgrade and the deploy guide. No release of this code until it is done |
| **Rollback:** going back to 8.3 is impossible (already broken by the lock) | the only fallback is **variant 4 + 2** (floor `^8.4.1`, CI on 8.4 and 8.5, L9 pinned per minor), which needs its own plan revision |
| **Deptrac 4.7 runs in the gate for the first time** since `982d5742c` | §6 step 0 runs it on the base first; any failure other than the path → stop and split (D-608 (2)) |
| **`pcre.jit=0` and production parity** (F-5) | **containment, not repair** (PD-Architect (b)): N17 and L8 are not hermetic, a property of the C-1a guard tests; making them hermetic is **PBDIGIT-459** (D-610 (3), PROPOSED, Communication lane). Narrowest scope (D-608 (1)): **the Architecture suite step only**; Deptrac, PHPStan and GreenfieldCore keep PHP's default (JIT on). Production's likely default is JIT on (inferred), so the Architecture suite runs without JIT, unlike production. That suite is file/reflection inspection, not product behaviour; JIT-specific product behaviour stays covered (or not) exactly as today |
| **Patch drift** (F-4) | §6.2: two-point evidence, labelled; guard fails closed; re-pin in a reviewed change |
| **Other lanes** (F-13): seven shared workflows change PHP version (table in §4) | those lanes are already broken at 8.2/8.3 by the lock (§2), so the change can only repair them; their first runs are recorded under AC-7; any lane-specific red becomes a backlog item |
| setup-php or the runner image lacks 8.5 or the locale | AC-6 in a container; AC-7's CI run is the final proof |
| **Vendor cache key** ignores the PHP version (`key: …composer-${{ hashFiles('**/composer.lock') }}`) — minor | the lock's `content-hash` changes with this slice, so the exact key misses, but **`restore-keys: ${{ runner.os }}-composer-` restores the most recent prefix match**, an older `vendor/` that `composer install` then reconciles (NF-7); later version changes without a lock change could reuse a vendor built on another minor. Recorded, not changed (outside D-608 (1)) |
| A later PHP minor (8.6) | T4 fails by design and forces a reviewed re-pin and floor change together |
| `composer/semver`, `symfony/yaml` disappear from the lock | T1–T3 fail loudly (§6) |

## 9 · PBDIGIT-453 (folded in, D-608 (2))

`composer merge-gate` calls `vendor/qossmic/deptrac-shim/deptrac`, removed in `982d5742c`; `vendor/bin/deptrac` is Deptrac 4.7.2 (verified 2026-12-14). **Folded into this slice** by D-608 (2), with the pre-build Deptrac run and the stop-and-split rule (§6 step 0).

## 10 · Decisions and confirmations

| # | Question | State |
|---|---|---|
| Q-452-1 | production PHP version | **answered, D-606:** 8.5 |
| Q-452-2 | may the merge-gate workflow change? | **ruled, D-608 (1):** `php-version` and the locale step in the workflow; `pcre.jit=0` in the `composer.json` script |
| Q-452-3 | fold PBDIGIT-453? | **ruled, D-608 (2):** folded, with the Deptrac pre-check and stop-and-split |
| Q-452-4 | D-581 (3) | **ruled, D-608 (3): D-581 (3) applies, no exception.** **PD-Architect CONFIRMED all three points** (`cfa0e7b0a`): (a) the one-minor policy, condition A-1; (b) the environment coupling, as containment, condition B-1 (root cause: PBDIGIT-459); (c) T4 as the suite's runtime precondition, conditions C-1, C-2. **All four conditions are folded in Rev 1.4** (§4, §5, §6) |
| A-2 | `^8.5` or `~8.5.0` | **ruled, D-610 (2):** the floor stays `^8.5`; T4 guards above it |
| F-3 | the release precondition | **ruled, D-608 (4):** PBDIGIT-457 (PROPOSED); not in this slice |
| Dispatch (NF-1) | may the Build Authorisation name `workflow_dispatch` runs? | **ruled, D-616 (1):** by name, once each, plus at most one re-run per workflow for an unrelated failure, reason recorded |
| Q-452-5 | the pull request's target (NF-2) | **ruled, D-620 (1): `main`** |
| Q-452-6 | the merge target (NF-2) | **ruled, D-620 (2): `main`**; after-merge leg on `main` within 48 hours; counted by the Principal's T-11p decision (D-617 (2)) |
| Q-452-7 | the split path (NF-4) | **ruled, D-620 (3):** as in §6 step 0 |
| AC-7 (i), (ii) | who authorises the first CI push; whether a green run of all eight (or the reachable six) workflows is an acceptance condition | **ruled, D-609 (1), (2):** one CI push by PD-Implementation-Engineer; six before merge, two after merge or reopen. *Pull request wording: see the note in AC-7* |
| PR | may the Build Authorisation name a pull request? | **ruled, D-610 (1):** opening one pull request to main or postgressql, for CI only; no merge |
| Re-review | scope of the re-review of RV-20261214-08 | **ruled, D-609 (3):** a delta review (closure of F-1 … F-15 and anything new), after PD-Architect's confirmation |
| H-2, H-5 | the server's current PHP/OS; staging | **open** (D-606); they block releases (PBDIGIT-457), not this CI repair |

## 11 · Next actions

1. PDGE records Rev 1.2.
2. ~~PD-Architect confirms the three points of D-608 (3)~~ **done**, `cfa0e7b0a`.
3. The **delta re-review** of RV-20261214-08 (D-609 (3)).
4. **The Principal** approves the reviewed plan with R3 risk acceptance covering §8 (patch drift, `pcre.jit` scope, rollback to 4 + 2 only, other lanes, Deptrac 4.7); issues a Build Authorisation naming:
   - slice PBDIGIT-452 (with PBDIGIT-453), this plan's revision, the base commit and the allowlist of §4;
   - tier R3, the test plan of §6, the acceptance criteria of §5;
   - the permitted operations: **`composer update --lock --no-scripts`** (NF-10), **`composer install --no-scripts` with network in scratch worktrees (V-1, NF-3)**, container image pulls and the derived-image build with network (§6.1), container runs, scratch worktrees, **one push of the slice branch for CI only (D-609 (1))** and **opening (never merging) one pull request to `main` (D-620 (1)), for CI only (D-610 (1))**, and **`workflow_dispatch` of `greenfield-quality-tier` on the slice branch once, plus at most one re-run per workflow for a failure unrelated to the slice, reason recorded (D-616 (1))**;
   - it also cites D-608 (3) and `cfa0e7b0a` (RV-08 F-8), and the base commit `eec93d919` (RV-09 §5 (6)).
5. Session A builds test-first, starting with §6 step 0, and hands over for review.

**Traceability:**
- **Decisions:** D-561 (C-1a accepted, not merged), D-579 (Build Authorisation), D-581 (2), (3), (5), D-585 (review by tier), D-586 (commit ownership), D-588 (2) (this plan), D-594 (assessment), **D-603 (1)** (shared configuration needs the Principal), **D-606** (PHP 8.5), **D-608 (1)–(4)**, **D-609 (1)–(3)**, **D-610 (1)–(3)**, **D-616 (1)–(2)**, **D-620 (1)–(3)**. **Design confirmation:** PD-Architect, D-608 (3), `cfa0e7b0a`.
- **Review:** RV-20261214-08 (REVISE AND RESUBMIT on Rev 1.1).
- **Rules:** C1arR-6 (the L9 pins on 8.5.x).
- **Stories:** PBDIGIT-452; PBDIGIT-453 (folded); PBDIGIT-457 (release precondition); PBDIGIT-458 (xdebug pin); PBDIGIT-459 (N17/L8 hermetic).

---

## 12 · Rev 1.1 — PHP 8.4 versus 8.5 compatibility assessment (D-594)

- **Status:** assessment only, under D-594. *Rev 1.2:* **superseded as a question by D-606** (the Principal chose PHP 8.5). The section stays as the record of the assessment; H-2 and H-5 remain open (D-606) and now belong to PBDIGIT-457.
- **No code, CI, dependency or server change.**
- **What it adds:** the repository and CI evidence of §2 stands. This section adds the **deployment and production-runtime** evidence.
- **Evidence labels:** verified · source-declared · inferred · open.

### 12.1 Deployment evidence found in the repository

| # | Fact | Label | Source |
|---|---|---|---|
| P-1 | **No deployment configuration is versioned:** no Dockerfile, compose file, deploy script, deploy workflow, Forge/Envoy/Vapor/Nixpacks file. The 8 CI workflows test; none deploys | verified | `git ls-files` |
| P-2 | The documented production procedure is a **manual `git pull` over SSH** into `/var/www/nrna-eu` on the `publicdigit.com` host (a 1-vCPU Frankfurt droplet, by its host name), deploying the **`public-digit`** branch, then `sudo systemctl restart php8.1-fpm  # Adjust version as needed` | source-declared (last edited 2026-08-01; describes an older bug-fix deployment) | `developer_guide/DEPLOY_TO_PRODUCTION.md:5-51` |
| P-3 | `origin/public-digit` (last commit 2025-11-30) requires **Laravel 8** and `php: ^7.3|^8.0` | verified | `git show origin/public-digit:composer.json` |
| P-4 | `origin/main` (last commit 2026-08-05) requires **Laravel 11**, `php: ^8.2` | verified | `git show origin/main:composer.json` |
| P-5 | The current work branch `election-flow-updated` requires **Laravel 12**. Its lock has needed **PHP ≥ 8.4.1** since `2bd6240a5` (2026-10-16): seven Symfony 8.1 packages | verified | `composer.lock` history |
| P-6 | A staging environment is referenced (`php artisan migrate --env=staging`, `systemctl restart php-fpm`) | source-declared | `developer_guide/DEPLOYMENT_CHECKLIST.md:85,183,189` |
| P-7 | The production PHP version, OS release, FPM version and hosting control are **not recorded anywhere** in the repository | verified (absence) | searches of `docs/`, `developer_guide/`, `.claude/MEMORY.md` |

**What the evidence implies (inferred):**
- Production, as last documented, runs code two Laravel generations old (P-3) on PHP 8.1 (P-2).
- **The current codebase cannot run there under either option.** Any production deployment of the current branch first needs a PHP upgrade to at least 8.4.1 (P-5).
- **So the choice is not "keep production as it is" against "upgrade it".** It is which upgrade target: **8.4 or 8.5**. The upgrade work on the server is about the same for both.

### 12.2 Compatibility comparison

| Criterion | PHP 8.4 | PHP 8.5 | Label |
|---|---|---|---|
| Locked dependencies (≥ 8.4.1) | ✅ | ✅ | verified (§2 container runs) |
| Laravel 12 support | ✅ | ✅ | source-declared (Laravel 12 supports PHP 8.2 – 8.5) |
| C-1a scan suite, version-pinned tests (L9, K-P) | ❌ L9 fails (4 SplHeap-family `__unserialize` hits are 8.5-only) | ✅ | verified (8.4.28, 8.5.13 containers) |
| Environment-coupled tests (N17 `pcre.jit`, L8 `de_DE.UTF-8`) | needs CI setup | needs CI setup | verified |
| Extra work for the plan | variant 4 + 2: floor `^8.4`, CI on 8.4 **and** 8.5, L9 pinned per minor (a version switch inside a ratchet test, two maintained lists) | none beyond §4 | inferred from §3 |
| Development parity | ❌ development runs 8.5.11 | ✅ | verified |
| Upstream support window (PHP's 2 + 2-year policy) | active support ends **31 Dec 2026** (in about 2 weeks); security fixes to end of 2028 | active support to end of 2027; security fixes to end of 2029 | source-declared (php.net supported-versions policy; **not re-checked online in this session**) |
| Availability on an Ubuntu server | packaged by the widely used ondrej/php PPA for supported LTS releases; not the default on 22.04 (8.1) or 24.04 (8.3) | same PPA; default only on newer releases | inferred (**open**: it depends on the server's OS release, H-2) |
| Risk of a younger runtime | lower: one more year in the field | higher in principle. Development runs 8.5.11, and the C-1a scan test passed there 795/795; *narrowed in Rev 1.2 (F-7):* the full suites have **not** been shown green on 8.5 (locally 72 environmental errors are expected) | inferred |

### 12.3 Questions only the Principal can answer (hosting)

| # | Question | Why it matters | How to answer (read-only, on the server) |
|---|---|---|---|
| H-1 | Is `developer_guide/DEPLOY_TO_PRODUCTION.md` still accurate: production at `publicdigit.com`, `/var/www/nrna-eu`, deployed from the `public-digit` branch? | if production has moved (new host or branch), P-2 and P-3 no longer apply | your knowledge |
| H-2 | **What PHP CLI and FPM versions and what OS release run in production today?** | decides whether 8.5 can be installed, and how | `php -v`, `ls /etc/php/`, `lsb_release -a` (paste the output) |
| H-3 | Who controls the server (you, self-managed; a hosting provider; a managed panel)? Can its PHP be upgraded to 8.4 or 8.5, and by whom? | if the host offers only 8.4, the choice is made for us (variant 4 + 2) | your knowledge or the provider's documentation |
| H-4 | Does the same server run other applications that need an older PHP? | an upgrade must not break them; several FPM versions can coexist | your knowledge |
| H-5 | Is the staging environment real, and on which PHP? | a PHP upgrade should be rehearsed on staging first | same commands as H-2 |
| H-6 | **Will the current codebase be deployed to that server, or to a new one?** When is the first production release of it planned? | a new server can start on 8.5 cleanly; an early date makes 8.4's support end in two weeks more relevant | your decision |

### 12.4 Recommendation (to the Principal; not a decision)

**Choose PHP 8.5**, under one condition: **H-3 must confirm the hosting can run 8.5.** If it can only run 8.4, choose 8.4 with variant 4 + 2.

**Reasons:**
1. **Production must be upgraded either way.** The current code needs at least 8.4.1, and production is documented on 8.1. The server work is the same for 8.4 and 8.5, so 8.4 buys no deployment saving.
2. **8.4's active support ends on 31 Dec 2026**, about two weeks from now. 8.5 has active support for another year.
3. **8.5 is the runtime on which everything has been built and verified.** Development runs on 8.5.11. All C-1a guard tests hold on 8.5 (after the two environment settings). On 8.4 one of them already fails.
4. **8.5 keeps the guard simple:** one pinned list, no version switch inside a fail-closed ratchet.

**What 8.4 would cost:** variant 4 + 2, meaning two CI runtimes, a per-minor L9 list, and a version switch inside a guard. It also means a runtime whose active support ends at once. It is the fallback, not the default.

**What stays unchanged:** §3's choice of direction 4 and the R3 tier. If the Principal selects 8.5, §4 – §6 apply unchanged. If 8.4, §4 – §6 are revised for variant 4 + 2 before review.

### 12.5 Start-rule check (D-593)

| Question | Answer |
|---|---|
| Which minimum-capability step does it advance? | the Newsletter step: it unblocks a green CI gate to merge C-1a (D-561) and the other accepted branches |
| Which decision authorises it? | D-594 (assessment); D-588 (2) (the plan) |
| Which dependency does it satisfy? | Q-452-1 (the PHP version), which blocks PBDIGIT-452's Build Authorisation |
| What evidence proves completion? | this section, with the verified sources above; the Principal's answers to H-1 … H-6 then settle Q-452-1 |

**Revision:** Rev 1.0 (`7de483131`) → **Rev 1.1** (this section), 2026-12-14, Session A as PD-Implementation-Engineer, under D-594.

---

## 13 · Rev 1.2 — response to RV-20261214-08 and D-608

### 13.1 Disagreement first

**One, partial (F-1):** the correction asks for "the first CI run on the slice branch, all eight workflows". **As the triggers stand, that is not reachable** (verified from the `on:` blocks, §4): knowledge-lint runs only when `docs/knowledge/**` or its scripts change *(corrected in Rev 1.5, NF-2: its `pull_request` trigger has no branch filter, so the pull request to `main` does start it; see AC-7)*, and regression-detector only on main/postgressql or on schedule; neither has `workflow_dispatch`. Changing their triggers is outside D-608 (1). So AC-7 records **six workflows before merge and two after merge**, and leaves to the Principal whether all eight must be green for acceptance (open point (ii)). **Everything else in the report is agreed and implemented below.**

### 13.2 Dispositions

| Finding | Disposition | Where |
|---|---|---|
| F-1 MAJOR | AC-7 added: run IDs per workflow, triggers, expected outcome with and without PBDIGIT-453, red-for-outside-reasons rule; (i) push authority and (ii) acceptance condition **OPEN** with the Principal; §6 Limits reconciled | §5, §6 |
| F-2 MAJOR | **ruled by D-608 (1)**; header text is at `greenfield-merge-gate.yml:3-6`; plan follows the ruling (no `ini-values`) | §4, §10 |
| F-3 MAJOR | **ruled by D-608 (4)**: PBDIGIT-457; pointer only | §4, §8, §10 |
| F-4 | patch policy: minor-level, two-point evidence labelled; image digests recorded | §6.2 |
| F-5 | narrowest scope: the Architecture step only (D-608 (1)); parity risk stated | §4, §8 |
| F-6 | one procedure: image digest, derived locale image, composition, command, pass condition, control | §6.1 |
| F-7 | risks added (rollback, Deptrac 4.7, other lanes, cache key, parity); §3 reason 2 and §12.2 narrowed | §3, §8, §12.2 |
| F-8 | **ruled by D-608 (3)**: no exception; PD-Architect confirms three points | §10 |
| F-9 | PF-2 → `^8.4.1`; negative run N-1 on `php:8.4-cli`, with the finding that Composer's platform check fires first | §6 |
| F-10 | before/after name/version comparison (§6 step 4) | §5, §6 |
| F-11 | listed; out of scope; backlog item proposed | §4 |
| F-12 | allowlist completed; indirect `composer/semver`, `symfony/yaml` stated, with a fail-not-skip guard | §4, §6 |
| F-13 | D-606, D-603 (1), D-608 cited; H-2/H-5 open; lanes listed; status line, §12, first risk row updated | header, §4, §8, §12 |
| F-14 | AC-4 reworded; no claim about test order | §5 |
| F-15 | `frontendQualityWorkflow.spec.js` named; no conflict | §6 |

### 13.3 New evidence obtained for Rev 1.2 (read-only, 2026-12-14)
- **Composer's runtime platform check is expected to include the root `^8.5`** (*source-read; N-1 must run it, A-1*) (answers RV-08's unverified item and question 14 (b) in part): from Composer 2.10.3 source, not from a run. Consequence for PBDIGIT-457: after this slice, an FPM below 8.5 would fail at runtime (an outage), unless `platform-check` is disabled.
- **`pcre.jit=0` set by the phpunit configuration alone** lets N17 pass on 8.5.13 (only L8 fails, for the locale): the setting need not be process-wide.
- **Image digests:** `php:8.5-cli` `sha256:e33c9c49…5618`; `php:8.4-cli` `sha256:150f2510…0f01` (full values in §6).
- **Deptrac** `vendor/bin/deptrac` is 4.7.2.

**Revision:** Rev 1.1 (`d98bf6045`) → **Rev 1.2**, 2026-12-14, Session A as PD-Implementation-Engineer.

**Revision 1.3 (2026-12-14, D-609):** AC-7 (i) and (ii) ruled (one CI push; six before merge, two after or reopen); the re-review is a delta review; F-11 points to PBDIGIT-458. **One implementer's note added:** two of the six pre-merge workflows need a pull request, which D-609 (1) does not name. **PD-Architect's D-608 (3) confirmation is not yet filed**, so nothing from it is folded in here.

**Revision 1.4 (2026-12-14, D-610 and PD-Architect's D-608 (3) confirmation `cfa0e7b0a`):**
- the pull request (D-610 (1)) replaces the Rev 1.3 implementer's note;
- floor `^8.5` with T4 as the only guard above it (D-610 (2); Composer's runtime check is lower-bound only);
- containment rationale points to PBDIGIT-459 (D-610 (3));
- A-1: N-1 must be run and kept before GREEN;
- B-1: AC-6 shows L8 passing in the container and N17 alone failing in the control, otherwise stop without widening; guide line on direct phpunit runs;
- C-1: T4 classified as the suite's runtime precondition; the other tests as platform and build checks;
- C-2: T4 fails closed on an unparseable floor; planted fault PF-9.

---

## 14 · Rev 1.5 — response to RV-20261214-09 and D-616

**Disagreement first: none.** Two observations beyond the findings:
- **architecture-ratchet cannot be dispatched** (its file is on neither `main` nor `postgressql`). That does not matter, because the push starts it from the pushed commit.
- **The pull request to `main` tests the slice's own tree.** `main` is an ancestor of the slice, and there are no conflicts, so NF-2's merge-ref concern does not change what is tested. The merge-ref SHA is still recorded.

**Finding → where it is closed** (line numbers in this Rev 1.5 file; PDGE checks NF-5 … NF-11, D-616 (2)):

| Finding | Closed at (line numbers in this file at Rev 1.5) |
|---|---|
| F-1 (partial) | AC-7 lines 113–143 (operations, evidence fields); §6 "Limits" lines 191–193 (push, PR, dispatch) |
| F-6 (partial) = NF-3 | V-1 line 160; §6.1 step 2 line 200 |
| **NF-1** | AC-7 lines 114–117 (dispatch, default-branch check), table lines 118–130; §10 line 252; §11 line 269 |
| **NF-2** | AC-7 line 116 (PR to `main`, Q-452-5), line 131 (merge ref, verified), lines 132–134 (after-merge triggers, time bound, Q-452-6); §13.1 correction line 361 |
| **NF-3** | V-1 line 160; step 0 line 162; step 5 line 172; N-1 command line 175; §6.1 step 2 line 200; §11 line 269 |
| **NF-4** | step 0 split path lines 162–165; AC-7 expected outcome line 135; Q-452-7 (§10) |
| NF-5 | §4 guide row, line 74 |
| NF-6 | §4 merge-gate row, line 71 |
| NF-7 | §8 cache-key row, line 234 |
| NF-8 | PF-2 row, line 182 |
| NF-9 | knowledge-lint row, line 98 |
| NF-10 | lock row line 70; GREEN-1 line 166; §11 line 269 |
| NF-11 | §2 line 45; N-1 wording line 175; §13.3 line 384 |

**Revision:** Rev 1.4 (`c0d13ed21`) → **Rev 1.5**, 2026-12-14, Session A as PD-Implementation-Engineer; D-616.

**Revision 1.6 (D-620):** Q-452-5 (PR to `main`), Q-452-6 (merge target `main`, after-merge leg within 48 hours, counted by T-11p) and Q-452-7 (split path) ruled; nothing else changes.
