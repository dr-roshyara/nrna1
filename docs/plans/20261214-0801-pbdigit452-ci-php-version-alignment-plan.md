# PBDIGIT-452 — CI PHP version vs the PHP-pinned Architecture guard tests: EP-01 implementation slice plan

- **Status:** PROPOSED, **Rev 1.1**, 2026-12-14: Rev 1.0 plus §12, the PHP 8.4-versus-8.5 assessment (D-594). **Q-452-1 open; plan not approved.** **Planning only** (D-588 (2)).
  - **No code, no CI change, no merge.**
  - Needs an independent review by tier (D-585). The tier is **R3**, so it also needs the Principal's approval of the reviewed plan and explicit risk acceptance.
  - Then a **Build Authorisation** (D-579) before any change.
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
- Two C-1a tests (N17, L8) are **environment-coupled**, independent of the version: they need `pcre.jit=0` at start-up and the `de_DE.UTF-8` locale.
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
2. **8.5 is the only minor on which everything holds.** It is the development runtime, and the C-1a pins (L9, S_k) were generated and verified there: 8.5.11 locally, 8.5.13 in a container.
3. **One supported minor means one pinned set.** No per-version switch inside a guard, so the guard stays simple and fail-closed.
4. **A new PHP minor becomes an explicit, reviewed event.** That is the ratchet's stated intent ("re-pin only in a reviewed change").

**Condition, an essential question for the Principal (Q-452-1):** this choice is right **only if production runs, or will run, PHP 8.5.**
- If production must stay on **8.4**, the plan switches to variant **4 + 2**: floor `^8.4`, CI on 8.4 and 8.5, and L9 pinned per minor.
- Session A does not know the production runtime and does not choose it.

## 4 · File scope (allowlist for the build)

| File | Change | Tier |
|---|---|---|
| `composer.json` | `require.php` `^8.3` → `^8.5` | R2 |
| `composer.lock` | `content-hash` and `platform.php` only, via `composer update --lock` (**no package changes**) | R1 |
| `.github/workflows/greenfield-merge-gate.yml` | `php-version` `'8.5'`; `ini-values: pcre.jit=0`; one step to generate the `de_DE.UTF-8` locale; step name "Setup PHP 8.5" | R3 |
| `.github/workflows/{architecture-ratchet, greenfield-quality-tier, frontend-quality, knowledge-lint, role-permission-verification, membership-architecture, regression-detector}.yml` | `php-version` `'8.5'` only | R3 |
| `tests/Architecture/SupportedPhpVersionTest.php` | **new**: fitness tests T1 … T5 (§6) | R1 |
| `developer_guide/platform/…` (path resolved with `php scripts/doc-placement.php` at build time) | short guide: the supported PHP version and how to raise it | R0 |

**Not in scope:**
- the C-1a guard and its tests (no change to L9, K-P, N17 or L8);
- PBDIGIT-453 (the Deptrac path, §9);
- any application code;
- any merge.

**Risk tier:** **R3**, from `npm run engineering-path:classify -- composer.json composer.lock .github/workflows/…`: CI workflows are "enforcement points". Under D-585: a full independent review, **plus the Principal's approval of the reviewed plan and explicit risk acceptance**, plus a Build Authorisation.

## 5 · Acceptance criteria (proposed by the implementer; to be confirmed, see §10)

- **AC-1:** `composer.json` declares `php: ^8.5`, and every locked package's PHP constraint is satisfied by 8.5.0.
- **AC-2:** every workflow that sets up PHP uses 8.5.
- **AC-3:** the merge-gate workflow starts PHP with `pcre.jit=0` and provides `de_DE.UTF-8`.
- **AC-4:** a runtime on a different minor than the composer floor fails one named test with a clear message, before the pinned guard tests produce confusing diffs.
- **AC-5:** no package version in the lock changes.
- **AC-6:** on 8.5 with the CI environment, the C-1a scan test passes 795/795. This is verified in a container after the C-1a merge, or on the branch with the new workflow settings reproduced.

## 6 · Test-first plan (RED → GREEN)

**New file `tests/Architecture/SupportedPhpVersionTest.php`.** It is pure file and runtime inspection: no database, no Laravel boot.

| ID | Test | RED on base `eec93d919` (expected) | GREEN after |
|---|---|---|---|
| T1 | every locked package's `require.php` is satisfied by the composer floor's lowest version (`composer/semver`) | **RED:** floor 8.3.0 fails `>=8.4.1` (7 packages named) | floor `^8.5` |
| T2 | every `.github/workflows/*.yml` `setup-php` `php-version` equals the floor's minor (parsed with `symfony/yaml`) | **RED:** the 2 workflows on 8.2 vs floor minor 8.3. After GREEN-1 (floor 8.5) all 8 are red until GREEN-2 | all `'8.5'` |
| T3 | the merge-gate workflow sets `pcre.jit=0` in `ini-values` and has a step that generates `de_DE.UTF-8` | **RED:** neither is present | present |
| T4 | the running PHP minor equals the floor's minor (`PHP_MAJOR_VERSION.PHP_MINOR_VERSION`), with the message "re-pin L9/S_k in a reviewed change" | **RED:** runtime 8.5 vs floor 8.3 | floor 8.5 |
| T5 | `composer.lock` `platform.php` equals `composer.json` `require.php` | passes on base (both `^8.3`) — **a control**; it must still pass after | passes |

**Sequence:**
1. Write T1 … T5. Record the RED run: assertion failures, 0 errors, command and exit code.
2. **GREEN-1:** change `composer.json` and run `composer update --lock`. T1, T4 and T5 green; T2 and T3 still red.
3. **GREEN-2:** change the workflows. All green.
4. **Regression:**
   - the Architecture suite by test name against the baseline (in a worktree; 72 environmental `fe_sendauth` errors expected locally);
   - `composer validate`;
   - `composer install --dry-run` in an official `php:8.5-cli` container;
   - the C-1a scan test in that container with `-d pcre.jit=0` and the locale generated (AC-6).
5. **Planted faults** (scratch copies):

| Fault | What it does | Must be caught by |
|---|---|---|
| PF-1 | one workflow back to 8.3 | T2 |
| PF-2 | floor back to `^8.4` | T1 passes; **T4 must fail** on 8.5 |
| PF-3 | `pcre.jit` line removed | T3 |
| PF-4 | locale step removed | T3 |
| PF-5 | lock `platform.php` not updated | T5 |

**Limits, stated:**
- T2 and T3 check the workflow **files**. They cannot prove GitHub's runner behaviour; only a real CI run can, and that happens only after a push, which is not authorised here.
- These are configuration-fitness tests, not product behaviour.

## 7 · Evidence and records

- **Evidence** goes to `docs/publicdigit/platform/evidence/2026-12-14-pbdigit452/` (path confirmed with `doc-placement.php` at build time):
  - RED and GREEN outputs, container runs, fault results, SHA256SUMS;
  - no personal paths.
- **Commits** (D-586): explicit paths only, and only Session A's own changes.
  - (a) test, config and guide;
  - (b) evidence.
- PDGE updates the status records (Stage 3); Session A does not.

## 8 · Risks

| Risk | Mitigation |
|---|---|
| Production runs below 8.5, and raising the floor breaks deployment | **Q-452-1** must be answered before the Build Authorisation. Variant 4 + 2 is ready if the answer is 8.4 |
| setup-php or the runner image lacks 8.5 or the locale | AC-6 verified in an official container; the first real CI run is the final proof (after a push, separately authorised) |
| The merge-gate workflow is a "stable interface" (ARB R3) | Its header freezes the **command contract** (`composer merge-gate`) and the gate composition. A PHP version and environment setup are neither. **The reviewer is asked to confirm this reading (Q-452-2)** |
| A later PHP minor (8.6) | T4 fails by design and forces a reviewed re-pin and floor change together |

## 9 · Discovered outside scope

**PBDIGIT-453** (proposed backlog): `composer merge-gate` calls `vendor/qossmic/deptrac-shim/deptrac`, removed in `982d5742c`.
- So the merge gate fails at Deptrac on any PHP version (inferred).
- The CI gate cannot go green without it.
- **Recommended:** the Principal decides whether to fold it into this slice (`composer.json`, one line, R2) or run it as its own slice.

## 10 · Decisions and confirmations needed

| # | Question | Who | Recommendation |
|---|---|---|---|
| Q-452-1 | What PHP version does (or will) production run: 8.5, or 8.4? | **the Principal** (operations) | 8.5. If 8.4, use variant 4 + 2 |
| Q-452-2 | Is a PHP version or environment change in `greenfield-merge-gate.yml` compatible with ARB R3's stable interface? | reviewer to assess; **the Principal** / ARB to rule if disputed | compatible (it changes environment, not the command or the composition) |
| Q-452-3 | Fold PBDIGIT-453 into this slice? | **the Principal** | yes: one line, same goal (a green gate) |
| Q-452-4 | **D-581 (3):** PD-Architect confirmation of design coverage. This slice has no domain design | **the Principal** / PDGE | treat as **not applicable**, and say so in the Build Authorisation. The acceptance criteria in §5 are the implementer's proposal and need confirmation by the Principal instead |

## 11 · Next actions

1. PDGE records this plan and the open questions.
2. **The Principal** answers Q-452-1 … Q-452-4 and commissions an R3 independent review (PD-Reviewer).
3. **The Principal** approves the reviewed plan, states the risk acceptance, and issues a Build Authorisation naming:
   - slice PBDIGIT-452, this plan's revision, the base commit and the allowlist of §4;
   - tier R3, the test plan of §6, the acceptance criteria of §5;
   - the permitted operations, including `composer update --lock` and container runs.
4. Session A builds test-first and hands over for review.

**Traceability:**
- **Decisions:** D-561 (C-1a accepted, not merged), D-579 (Build Authorisation), D-581 (2) (the slice plan is the implementer's), D-585 (review by tier), D-586 (commit ownership), D-588 (2) (this plan).
- **Rules:** C1arR-6 (the L9 pins on 8.5.x).
- **Story:** PBDIGIT-452. Discovered: PBDIGIT-453.

---

## 12 · Rev 1.1 — PHP 8.4 versus 8.5 compatibility assessment (D-594)

- **Status:** assessment only, under D-594. **No version is selected; Q-452-1 stays open.**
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
| Risk of a younger runtime | lower: one more year in the field | higher in principle; development has run on 8.5.11 with the full test suites | inferred |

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
