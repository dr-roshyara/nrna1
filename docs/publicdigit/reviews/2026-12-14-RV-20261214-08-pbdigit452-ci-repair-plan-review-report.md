# RV-20261214-08 (R3): independent review of the PBDIGIT-452 CI repair plan (PHP 8.5)

**Verdict: REVISE AND RESUBMIT.** The technical direction is sound: raise the composer floor to `^8.5` and move all eight CI workflows to 8.5. The decision register supports it (D-606), and the repository confirms what the plan says about the lock. But the plan's acceptance criteria do not prove what it sets out to achieve, which is CI that can go green. Its reading of the merge gate's frozen interface leaves out an operative clause. And nothing in it stops a release from reaching a server below PHP 8.5. The findings are three MAJOR, five MODERATE and seven MINOR. None is a BLOCKER or CRITICAL.

**This verdict is an opinion.** It accepts nothing, approves nothing and authorises nothing. It is not a Build Authorisation.

---

## 1 · Review identity
- **Review ID:** RV-20261214-08 (tier R3).
- **Reviewer:** PD-Reviewer (AST-023).
- **Date:** 2026-12-14.
- **Subject:** `docs/plans/20261214-0801-pbdigit452-ci-php-version-alignment-plan.md`, Rev 1.1.
- **Author:** PD-Implementation-Engineer (Session A).
- **Commission drafted by:** PDGE. PDGE is not an author of the plan. It recorded D-594 and D-606, so its framing is treated as non-independent (commission line 14).

### 1a · Activation check: ACTIVATED
- **Registry** (`.claude/platform/registry.yaml`):
  - `AST-022` (lines 464–468) is at `adoption: verify`, `entry_approved: 2026-12-13`.
  - `AST-023` (lines 479–483) is at `adoption: verify`, `entry_approved: 2026-12-13`.
- **The act:** `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md`.
  - Issued by the Principal on 2026-12-13.
  - Role: PD-Reviewer. Scope: Stage 1, independent review, read-only.
  - Its RB-17 condition is annotated as satisfied by `docs/publicdigit/governance/2026-12-13-review-independence-procedure.md`.
- **File hash:** neither the act nor the registry records a hash for this file, so there is nothing to compare.

### 1b · Commission check: VALID, with one deficiency
- **Approval:** the Principal's approval is recorded in the approval block (lines 5–12) and in Amendment 1 (lines 115–119).
- **Present in the commission:**
  - scope and exclusions (§5);
  - questions 1–13 plus question 14 (§6 and Amendment 1);
  - the author and role (§2);
  - the Rule A drafter (PDGE).
- **I used the commission unchanged.** I did not widen or narrow it.
- **Deficiency:** the subject S1 and the register I3 have full SHA-256 values. I1, I2, `composer.json`, `composer.lock` and the eight workflow files have only 16-character prefixes. My mandate (§2) asks for full hashes. It is not fatal, because the subject itself is fully pinned, but a prefix match is not a byte-exact match for those inputs.

### 1c · Independence declaration
- **No author context.** I am a fresh pd-reviewer agent, a subagent of the /role-pd-reviewer skill session. *This is self-reported and I cannot verify it.*
- **I have not authored or reviewed this plan.** That is also self-reported.
- **Read-only.** My tools are Read, Grep and Glob, which cannot write. *This I can state as fact.*
- **I cannot compute hashes.** I have no shell, so every hash in this report is `source-declared`.
- **The starting session's other work today, as relayed by that session:**
  - it ran RV-20261214-01, -02, -03, -05 and -06 through other pd-reviewer agents;
  - it is running RV-20261214-07 right now through another fresh agent;
  - it relayed some reports to PDGE and PD-Architect;
  - it did not run RV-20261214-04, which it declined;
  - it has had no part in the PBDIGIT-452 plan.
- **P-1 of RV-20261214-02 (the subagent question) is stated, not resolved.** Under the independence procedure, steps 3 and 5 require a new top-level session and the report going into the Principal's terminal. My report returns to the skill session, which relays it. That session is not the author, but it is an intermediate step. "The findings are unaltered" holds only if the relay is verbatim (procedure §3).
- **Independence is not proven by this document.**

---

## 2 · Commission
- **Scope:** the whole plan, including §4 (allowlist), §5 (AC-1 … AC-6), §6 (test-first plan), §7 (evidence), §8 (risks) and §10 (questions).
- **Out of scope:** running CI or any state-changing command; the live server's upgrade; the merges of C-1a, G-1b and O-1.
- **Questions:** 1–13, plus Amendment 1's question 14.
- **Amendment 1 (2):** Q-452-3 and Q-452-4 are assessed here, not decided. The builder's recommendations are proposals, not approved exemptions.
- **Authority:** D-588 (2), D-594, D-606, D-579, D-581, D-585, D-586.
- **The tier:** R3 is appropriate and I do not challenge it.

## 3 · Sources (register)

| # | Artefact | SHA-256 given | Status |
|---|---|---|---|
| Commission | `docs/publicdigit/reviews/2026-12-14-RV-20261214-08-…-commission.md` | `8a4f9e0e542dcb2b9d7a77471fc8f31ac065900a7ead5513df42b5da62d3ed0c` | source-declared (the skill session computed it; it matches the Principal's "8a4f9e0e…d0c") |
| S1 | plan Rev 1.1 (commit `d98bf6045`) | `fa072e32e361a4186b301b744cef09459a10d0c7c820be38fed2460b4931fb78` | source-declared (the skill session reports a full match at HEAD `a5afcc49d`) |
| I1 | `docs/publicdigit/backlog/PBDIGIT-452-…md` | `d753042d93e69cf5…` (prefix) | source-declared, prefix only |
| I2 | `docs/publicdigit/backlog/PBDIGIT-453-…md` | `ca953c65a933fdc2…` (prefix) | source-declared, prefix only |
| I3 | the decision register (inside `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`) | `b0739168f4fbe7d36188c1844b2ad3031f2f6201697ef5960a79d93eccb165fb` | source-declared (the skill session reports a full match) |
| B | `composer.json`, `composer.lock`, and the eight `.github/workflows/*.yml` files | 16-character prefixes (commission §4) | source-declared, prefix only. **I verified by Glob that `.github/` contains exactly these 8 files.** |

**Read further only to test a claim (commission §7):**
- the registry and the activation act;
- the independence procedure;
- `docs/publicdigit/roles/pd-reviewer.md` §8 (the report structure);
- `developer_guide/DEPLOY_TO_PRODUCTION.md:1-80`;
- `developer_guide/DEPLOYMENT_CHECKLIST.md` (searched only);
- `phpunit.xml` (test suites);
- `deptrac.yaml:1-20`;
- `vendor/composer/platform_check.php:1-15`;
- `.gitignore`;
- `tests/js/Tooling/frontendQualityWorkflow.spec.js` (searched only);
- `vendor/` (searched for the Deptrac binary paths);
- from the register, only D-579, D-581, D-585, D-588, D-594, D-603 and D-606. D-553, D-554, D-561 and D-586 were not opened; the commission cites them as context only.

## 4 · Work inspected
- the plan (all of it);
- the commission and Amendment 1;
- the backlog items I1 and I2;
- `composer.json` (all of it);
- `composer.lock` (searched for platform, PHP constraints and package positions);
- all eight workflows: the full text of `greenfield-merge-gate.yml`, `greenfield-quality-tier.yml`, `membership-architecture.yml` and `regression-detector.yml`, and searches of the other four;
- the register entries named in §3.

## 5 · Verification performed
Everything below was done read-only, by Read, Grep and Glob. No command was run, no CI, no container, and no hash was computed.

**The lock and `composer.json`:**
- **Lock platform:** `composer.lock:13282-13284` shows `"platform": {"php": "^8.3"}`. **Verified.**
- **Seven packages require PHP ≥ 8.4.1:** `composer.lock:4988, 5163, 5385, 7222, 7312, 12881, 12964` each have `"php": ">=8.4.1"`. The last two come after `packages-dev` (line 9014), which matches the plan's "dev var-exporter, yaml". **The count is verified; the package names were not checked line by line.**
- **AC-1, whether every locked constraint accepts 8.5.0:**
  - I searched all 174 `"php":` constraints for upper bounds or minor-limited forms (`<`, `~`, `8.x.*`, `^7` alternatives).
  - The only bounded constraint is `lcobucci/jwt` 5.6.1 at `composer.lock:2067`: `~8.2.0 || ~8.3.0 || ~8.4.0 || ~8.5.0`. It accepts 8.5.0 but **caps at 8.5.x**.
  - Every other match is an open `^8.0`-style constraint. **I found no constraint that excludes 8.5.0.** This is verified by pattern search, not semantic evaluation.
- **The floor and the merge gate:** `composer.json:11` is `"php": "^8.3"`. The merge-gate composition is at `composer.json:73-79`. **Verified.**

**The workflows:**
- **PHP versions:** `'8.3'` in architecture-ratchet:23, frontend-quality:34, greenfield-merge-gate:49, greenfield-quality-tier:49, knowledge-lint:27 and role-permission-verification:60. `"8.2"` in membership-architecture:22 and regression-detector:21. **Verified; it matches the plan's §2.**
- **The merge gate's stable-interface header:** `greenfield-merge-gate.yml:3-6`. Quoted in F-2.

**PBDIGIT-453 and the deploy path:**
- **The Deptrac path:** `vendor/qossmic/` does not exist; `vendor/bin/deptrac` and `vendor/deptrac/deptrac/deptrac` do. **Verified, which supports I2.**
- **Composer's runtime platform check:** `vendor/composer/platform_check.php:7` checks `PHP_VERSION_ID >= 80401` ("Your Composer dependencies require …"). **Verified.**
- **Whether Composer will add the root package's `^8.5` to that runtime check is not verified.** Composer's source is not in `vendor/`.
- **Vendor is not committed:** `.gitignore:4` is `/vendor`. **Verified.**
- **The documented deploy procedure:** `git pull origin public-digit`, then cache commands, then `systemctl restart php8.1-fpm` (`DEPLOY_TO_PRODUCTION.md:27-51`). It contains **no `composer install` step and no PHP version check.** **Verified.**

**The test plan's dependencies and neighbours:**
- **Libraries the new tests rely on:** `composer/semver` is in the lock at line 220 (production section). `symfony/yaml` is at line 12950 (dev section). Neither is a direct requirement in `composer.json`. **Verified.**
- **Other places that set a PHP version:** none in phpstan/phpunit/deptrac/infection configs, compose files, Dockerfiles or `.tool-versions`. The one remaining script pin is at `composer.json:83`. **Verified by search.**
- **An existing test that already parses a workflow file:** `tests/js/Tooling/frontendQualityWorkflow.spec.js`. It asserts only that `setup-php` is present (line 44), not its version, so the plan does not conflict with it. **Verified.**

---

## 6 · Findings

### F-1 · MAJOR · The acceptance criteria do not prove that CI is repaired
- **Evidence:**
  - Plan §1 says the objective is "a green CI gate possible".
  - AC-1 … AC-5 check file configuration. AC-6 checks one test file (`CommunicationDependencyScanTest`, 795 tests).
  - §6 "Limits" says a real CI run "happens only after a push, which is not authorised here".
  - The merge gate also runs the rest of `--testsuite=Architecture` (the whole `tests/Architecture` directory, `phpunit.xml:22-23`), Deptrac (broken, I2), PHPStan and GreenfieldCore (`composer.json:75-78`).
  - The other seven workflows run other suites, for example 72 Constitutional tests and a seeded role check. None of these is shown green on 8.5 in CI.
- **Impact:**
  - "Accepted" could be declared with CI still red, for example at Deptrac if PBDIGIT-453 is not folded in, or in any lane for a reason other than the PHP version.
  - Question 1 ("does the plan repair CI completely?") cannot be answered "yes" from the plan's own evidence.
- **Correction (author: PD-Implementation-Engineer):**
  - Add an acceptance criterion: the first CI run on the slice branch, all eight workflows, with run IDs and results recorded in the evidence.
  - Name who authorises the push, and the expected outcome with and without PBDIGIT-453.
  - Say what acceptance means if CI is still red for a reason outside this slice.
- **Closure check:** the revised plan contains that criterion and its evidence specification, and §6 "Limits" is reconciled with it.

### F-2 · MAJOR · The plan's reading of the merge gate's "stable interface" leaves out the operative clause (Q-452-2)
- **Evidence:**
  - `greenfield-merge-gate.yml:3-6`: *"this workflow runs `composer merge-gate` and NOTHING else — the gate's composition … lives in composer.json, never here. Internal tooling may change; **neither the command contract nor this workflow does.**"*
  - Plan §8 paraphrases this as freezing "the **command contract** … and the gate composition", and concludes that version and environment changes are "neither".
  - The plan's T3 and AC-3 **add a new step** (locale generation) and `ini-values` to this workflow. Those settings exist to make one gate test pass, so they are arguably part of what the gate needs to work.
  - The ARB R3 record itself was not located or read. I relied on the workflow header and `composer.json:94`.
- **Impact:** the R3 interface rule is being interpreted by the builder in their own favour. Whether the edit is allowed is an ARB/Principal ruling, not a reviewer confirmation.
- **My assessment:**
  - Changing `php-version` is environment, and is consistent with the header's evident purpose, since the workflow already holds setup, cache and install steps.
  - The added locale step and the process-wide `pcre.jit=0` are genuinely in tension with the literal words "nor this workflow does".
  - One alternative is consistent with "internals may change": put `-d pcre.jit=0` into the `merge-gate` script in `composer.json`. The locale cannot be provided that way.
- **Correction:**
  - PD-Implementation-Engineer quotes the header exactly and presents the options.
  - The Principal/ARB rules **before** the Build Authorisation.
- **Closure check:** the ruling is recorded and the plan cites it.

### F-3 · MAJOR · Nothing in the plan makes sure no release happens before the live server runs PHP 8.5 (question 14)
- **Evidence:**
  - D-606 (`…conventions.md:3616`): "The Principal upgrades the live server to 8.5 before the first release of this code."
  - The plan predates D-606. It contains no release precondition, no deployment note, and no release check. The §4 guide covers only "the supported PHP version and how to raise it".
- **Impact:** D-606's precondition is a commitment with no control behind it. See question 14 for the paths.
- **Correction:**
  - The Principal decides whether this belongs in the slice or in a new backlog item. The record must name the PHP version required on the live server (CLI and FPM) and the evidence that it was met (`php -v`; the FPM service/version) before any release.
  - In either case, `DEPLOY_TO_PRODUCTION.md` is out of date (php8.1-fpm, `public-digit` branch, no composer step) and should be flagged.
  - Author: PD-Implementation-Engineer (plan text or backlog item); the Principal decides.
- **Closure check:** a recorded release precondition exists, referenced from the plan or from D-606's follow-up.

### F-4 · MODERATE · Patch-level drift is unguarded
- **Evidence:**
  - I1 line 11 says the C-1a pins are "pinned to PHP 8.5.11 by design".
  - `setup-php` with `'8.5'`, and the `php:8.5-cli` container tag, both resolve to whatever the latest patch is.
  - T4 compares only the minor version (`PHP_MAJOR_VERSION.PHP_MINOR_VERSION`).
  - The evidence that the pins hold across patches is two points only: 8.5.11 and 8.5.13 (plan §2).
- **Impact:**
  - A future 8.5.x could change the reflection hit sets. The guard would then fail with exactly the "confusing diffs" AC-4 is meant to prevent, and T4 would not explain it.
  - Container evidence (AC-6) cannot be reproduced without the image digest.
- **Correction (PD-Implementation-Engineer):**
  - State the patch policy: either pin the patch in CI and record the container digest, or record that the pins are stable across the 8.5 minor, with the two-point evidence labelled as such.
  - Put it in the guide.
- **Closure check:** the policy is stated, and the evidence records the image digest and the exact patch version.

### F-5 · MODERATE · `pcre.jit=0` is applied to the whole merge gate, and production parity is not discussed
- **Evidence:** plan §4 sets `ini-values: pcre.jit=0` for the whole job, which covers every suite, PHPStan and GreenfieldCore. The justification is one C-1a test, N17 (plan §2).
- **Impact:**
  - The test runtime diverges from production's likely default (JIT on; inferred).
  - It can hide JIT-specific behaviour and slows regex-heavy runs.
  - It is not in §8.
- **Correction (PD-Implementation-Engineer):**
  - State the scope and the parity risk, and consider the narrowest scope possible (see F-2).
  - The Principal's risk acceptance names it.
- **Closure check:** the risk is listed in §8, and the risk acceptance names it.

### F-6 · MODERATE · AC-6 is ambiguous and partly circular
- **Evidence:**
  - AC-6 offers two routes: "after the C-1a merge" or "on the branch with the new workflow settings reproduced".
  - The C-1a merge needs a green CI, which this slice is meant to make possible.
  - The C-1a test is on `communication/pbdigit446-c1a` (`d75dbe391`), not on the planning base `eec93d919` (plan §2).
- **Impact:** AC-6 cannot be met on the slice's own base. "The branch" is not named, so the proof is not reproducible (question 5).
- **Correction (PD-Implementation-Engineer):**
  - Specify the exact worktree composition (base plus the C-1a commit), the image digest, the locale command and the full phpunit command.
  - Drop the "after merge" route, or record it as follow-up evidence.
- **Closure check:** AC-6 names a single reproducible procedure.

### F-7 · MODERATE · §8 risks are incomplete, and two claims go beyond the evidence (question 12)
- **Missing:**
  - **Rollback.** Going back to 8.3 is impossible, because it is already broken. The real fallback is the 8.4 variant ("4 + 2").
  - **Deptrac.** If PBDIGIT-453 is folded in, Deptrac 4.7 will run for the first time since `982d5742c`, and may fail on its configuration or on violations.
  - **Other lanes.** CI workflows used by other lanes (knowledge-lint, frontend-quality) change PHP version.
  - **The cache key.** The vendor cache key ignores the PHP version. This is minor.
  - **Parity.** See F-5.
- **Claims that go beyond the evidence:**
  - §3 reason 2, "8.5 is the only minor on which everything holds". The evidence covers the C-1a scan only.
  - §12.2, "development has run on 8.5.11 with the full test suites". This is unevidenced, and §6.4 itself expects 72 environmental errors locally.
- **Correction:** PD-Implementation-Engineer adds the missing risks and narrows both claims.
- **Closure check:** §8 is revised.

### F-8 · MODERATE · "D-581 (3) not applicable" (Q-452-4) contradicts D-581 (5) as written
- **Evidence:**
  - D-581 (5) (`…conventions.md:3515`): "**Applies to every implementation slice**".
  - D-581 (1) makes PD-Architect the author of acceptance criteria and architectural constraints.
  - Plan §10 proposes treating (3) as "not applicable", with the acceptance criteria confirmed by the Principal instead.
- **Impact:** what the plan presents is an exemption, not a reading of the rule (Amendment 1 (2)).
- **My assessment:**
  - It is genuinely true that there is no domain design to check coverage against.
  - But the slice carries residual architectural content:
    - a supported-runtime policy (one minor, set by the floor);
    - the environment coupling of the C-1a guard (N17, L8);
    - T4, which is effectively a new architecture fitness rule in `tests/Architecture`.
- **Correction:** the Principal either records an explicit exception to D-581 (5) with a reason, or asks PD-Architect for a light confirmation limited to those three points. Recorded by PDGE.
- **Closure check:** the decision is recorded and cited in the Build Authorisation.

### F-9 · MINOR · Planted fault PF-2 is mis-stated, and there is no wrong-runtime negative test (question 7)
- **Evidence:** §6 PF-2 says "floor back to `^8.4`: T1 passes; T4 must fail". T1 tests the floor's lowest version, which here is 8.4.0. 8.4.0 does **not** satisfy `>=8.4.1` (seven packages), so T1 fails as well.
- **Impact:** PF-2 does not isolate T4. No planted fault exercises T4 against an actual wrong-minor runtime, for example running the suite in `php:8.4-cli`. AC-4 talks about a runtime, not a floor.
- **Correction (PD-Implementation-Engineer):** use `^8.4.1` for PF-2, or state that both fail. Add a negative run on a runtime whose minor is wrong.
- **Closure check:** the revised fault table.

### F-10 · MINOR · AC-5 (no package version changes) has no check
- **Evidence:** T1–T5 do not cover AC-5. §6 has no step comparing the packages before and after.
- **Correction (PD-Implementation-Engineer):** add a before/after comparison of each package's name and version, with the result in the evidence.
- **Closure check:** that step is present in §6 and §7.

### F-11 · MINOR · A script still pins 8.3 (question 1)
- **Evidence:**
  - `composer.json:83`: the `quality-gate` script loads `php_xdebug-3.5.3-8.3-ts-vs16-x86_64.dll`.
  - `greenfield-quality-tier.yml:66` runs it in CI.
  - The header at lines 10-13 says it "degrades to a harmless startup notice" on Linux. That claim is source-declared.
  - It is not in §4.
- **Correction (PD-Implementation-Engineer):** list it, and either fix it or record it as out of scope or a backlog item.
- **Closure check:** it is mentioned in the plan.

### F-12 · MINOR · Allowlist gaps and a fragile test dependency
- **Evidence:**
  - The evidence directory in §7 and the session records are not in the §4 allowlist.
  - T1 and T2 rely on `composer/semver` and `symfony/yaml`. Both are in the lock only as indirect dependencies (`composer.lock:220`, `:12950`), not requirements of `composer.json`.
- **Correction (PD-Implementation-Engineer):** complete the allowlist, and state the dependency, or justify relying on indirect packages.
- **Closure check:** the revised §4.

### F-13 · MINOR · Rev 1.1 is out of date against D-606, and shared-configuration governance is not cited (question 11)
- **Evidence:**
  - The plan's status line, §12 ("No version is selected; Q-452-1 stays open") and the first risk row all predate D-606.
  - D-606 and D-603 (1) are absent from the traceability.
  - The lanes affected by the shared workflows are not named.
- **Correction:** Rev 1.2 records D-606, H-2/H-5 as still open, D-603 (1), and the affected lanes. Author: PD-Implementation-Engineer.
- **Closure check:** the revision.

### F-14 · MINOR · AC-4's "before" is not achieved
- **Evidence:**
  - The `merge-gate` script has no `--stop-on-failure` (`composer.json:75`).
  - The test order is not controlled. By file name, `SupportedPhpVersionTest` probably runs after `CommunicationDependencyScanTest` (inferred).
- **Correction (PD-Implementation-Engineer):** reword AC-4 as "fails with a clear message", or control the order.
- **Closure check:** AC-4 is revised.

### F-15 · MINOR · An existing workflow test is not acknowledged
- **Evidence:** `tests/js/Tooling/frontendQualityWorkflow.spec.js` already parses a workflow file. I found no conflict.
- **Correction (PD-Implementation-Engineer):** mention it, to show the search for existing tests was done.
- **Closure check:** it is mentioned in the plan.

---

## 7 · Architecture assessment
- **DDD and ownership:** there is no domain or bounded-context content. The plan is correct to call it platform and test infrastructure.
- **The ratchet design:** rejecting direction 3 (skipping the pinned assertions) keeps the C-1a guard fail-closed, consistent with the plan's reading of D-555 … D-561. I did not read those decisions.
- **One architectural effect:** T4 turns "one supported PHP minor" into an enforced fitness rule. That is stricter than `^8.5` itself, which semver lets reach 8.6+. Today lcobucci/jwt's `~8.5.0` cap also blocks 8.6 at install. The policy should be stated explicitly (see F-8).
- **The stable interface:** see F-2.

## 8 · Requirements assessment, and answers to questions 1–14

**1. Does the plan repair CI completely?** **Partly.**
- **AC-2:** yes. The allowlist moves all eight workflows to 8.5. These are the eight files in `.github/`, verified.
- **Remaining 8.2 or 8.3 pins:** no workflow keeps one after the change, but a script does: `composer.json:83` (F-11).
- **AC-1:** yes, by pattern search. The only bounded constraint is lcobucci/jwt `~8.5.0`, which accepts 8.5.0.
- **AC-5:** intended through `composer update --lock`, but unchecked (F-10).
- **"Completely":** not shown (F-1). Deptrac, PBDIGIT-453, still breaks the gate unless it is folded in.

**2. The `^8.5` floor.**
- **Consistent with D-606**, which names "the project's declared minimum version" as 8.5.
- **What it breaks:**
  - Development: only machines below 8.5 that are on 8.4.1 or above. Anything below 8.4.1 is already broken by the lock.
  - Deployment: `composer install` refuses on a CLI below 8.5. That is the intended gate, but it is the only one, and it does not cover the FPM version (see question 14).
- **H-2 being unknown** does not block the CI repair (D-606). It does block any release.

**3. The merge gate's environment (AC-3).**
- **The evidence** is plan §2: the container failures, and the passes with `-d pcre.jit=0` and with the locale. It is source-declared until the evidence is filed, but specific and plausible.
- **The stable interface (Q-452-2):** not confirmed. It needs a ruling (F-2). The process-wide parity effect is unaddressed (F-5).

**4. AC-4, the version guard.**
- **Mostly helps.** It turns a new PHP minor into a reviewed event.
- **It does not block 8.5.x patch releases**, because it compares the minor version only.
- **The real gap is the reverse:** it misses patch drift against pins that were designed for a patch level (F-4).
- **The "before" ordering is not achieved** (F-14).
- **Below 8.5, it duplicates Composer's own refusal.** Its unique value is at 8.6 and above.

**5. AC-6.** **Not sufficient as written.** It is ambiguous, partly circular, does not name the image digest, and covers one test file, not the gate (F-6, F-1).

**6. RED-first backing for each criterion.**

| Criterion | Backed by | RED on the current base? |
|---|---|---|
| AC-1 | T1 | genuine RED |
| AC-2 | T2 | genuine RED |
| AC-3 | T3 | genuine RED |
| AC-4 | T4 | RED, but it depends on the runtime: it is red on an 8.5 machine only |
| AC-5 | nothing | — |
| AC-6 | a container run, not a repository test | RED shown in §2 |

T5 is a control and is honestly labelled as one. A CI run before acceptance is **not specified** (F-1).

**7. A negative test.** There are planted faults PF-1 … PF-5, but no run on a wrong runtime, and PF-2 is mis-stated (F-9).

**8. The allowlist.** Minimal for the change itself; incomplete for the evidence and the records (F-12). I found nothing the plan touches outside it. The xdebug pin is consciously or unconsciously outside it (F-11).

**9. Q-452-3, folding PBDIGIT-453** (assessment only; the Principal decides).
- **For folding:** the file is already in the allowlist, the purpose is the same, and the gate cannot go green without it. The fix is supported: the qossmic path is absent, and `vendor/bin/deptrac` is present.
- **Against "one line, low risk":** it brings Deptrac 4.7 into the gate for the first time since `982d5742c`. Whether `deptrac.yaml` and the codebase pass under 4.7 is unverified by the plan and by me.
- **My assessment:** folding it keeps the scope controlled **only if** the plan adds a pre-build check, a Deptrac 4.7 run on the base, and a stop rule: if Deptrac fails on its configuration or on violations, stop and split. Otherwise it widens the risk in ways no one can predict.

**10. Q-452-4.** It is true that there is no design to check coverage against. But under D-581 (5) "not applicable" is an exemption that needs the Principal's explicit act. There is residual architectural content (F-8).

**11. Shared-configuration governance.**
- **Implicitly routed to the Principal**, through R3 (approval with risk acceptance, then a Build Authorisation). That satisfies D-603 (1) in practice.
- **Not explicitly recognised:** D-603 (1) is not cited, and the other lanes affected are not named (F-13).

**12. Risks.** Incomplete: no rollback, no parity risk, no Deptrac risk, no other-lane risk. Two claims go beyond the evidence (F-7).

**13. Open questions.**

| Question | Owner | What it blocks |
|---|---|---|
| Q-452-1 | **answered** by D-606 | nothing (the plan text is out of date, F-13) |
| Q-452-2, the stable interface | the Principal/ARB | the Build Authorisation, for the merge-gate workflow edit |
| Q-452-3, fold PBDIGIT-453 | the Principal | the Build Authorisation's scope; a green merge gate either way |
| Q-452-4, D-581 (3)/(5) | the Principal (PDGE records) | the Build Authorisation |
| Confirming AC-1 … AC-6 (plan §5 "to be confirmed") | the Principal | the Build Authorisation |
| Authorising the push / first CI run | the Principal | final acceptance evidence (F-1) |
| H-1, deploy-guide accuracy | the Principal | releases, not CI |
| H-2, server PHP (CLI and FPM) and OS | the Principal | the server upgrade and release; not the CI repair (D-606) |
| H-5, staging | the Principal | rehearsing the upgrade; not CI |
| H-3, H-4, H-6 | answered by D-606 | — |
| New: patch policy (F-4); release precondition (F-3); xdebug pin (F-11) | the Principal / PD-Implementation-Engineer | the plan revision |

**14. Can a first release of this code happen before the live server runs PHP 8.5?** **The plan does not ensure it cannot.** D-606's precondition is a commitment by the Principal; there is no control behind it in the plan. These are the paths by which a release could reach a server below 8.5:

- **(a) The documented procedure has no composer step and no version check.** `DEPLOY_TO_PRODUCTION.md:27-51` is `git pull`, then cache commands, then a restart of `php8.1-fpm`. The `^8.5` floor is enforced only by `composer install`, which that procedure never runs. Vendor is not committed (`.gitignore:4`), so the step happens somewhere undocumented.
- **(b) The CLI and FPM versions can differ.**
  - `composer install` checks the CLI PHP. A server can run CLI 8.5 alongside an older FPM; the plan's own §12.2 notes that versions can coexist.
  - Composer's runtime `platform_check.php` currently enforces only ≥ 8.4.1 (line 7). Whether the root `^8.5` would be added to it is **unverified**.
  - If it is not added, an FPM on 8.4.x would serve the code with no error. An FPM below 8.4.1 would fail at runtime: an outage, not a blocked release.
- **(c) Ways round the check:** `composer install --ignore-platform-reqs`, a `config.platform` override, or the guide's "Option 2: manual file upload" of a vendor directory built elsewhere.
- **(d) A direct push to the deploy branch skips CI.**
  - The documented deploy branch is `public-digit` (H-1 is unconfirmed).
  - The merge gate triggers on `pull_request` and on pushes to `main` and `postgressql` only (`greenfield-merge-gate.yml:16-20`).
  - Even with CI checks, no workflow checks the target server.
- **(e) Staging is unknown (H-5).** A staging deployment below 8.5 is possible and is not covered.
- **T4 does not help here.** It is a test, not a runtime or release check.

See F-3, and the referrals below.

## 9 · TDD assessment
- **The RED → GREEN sequence is well formed.** T1–T3 fail on the base for real reasons, T5 is an honest control, and the order GREEN-1 then GREEN-2 is coherent.
- **Gaps:**
  - AC-5 has no check (F-10).
  - T4's RED depends on the machine's runtime.
  - PF-2 is wrong (F-9).
  - There is no wrong-runtime negative test (F-9).
  - No real CI evidence is specified (F-1).
- **Evidence of RED and GREEN runs:** none exists yet, which is correct for a plan.

## 10 · Commission compliance
- **Authorised work:** read-only review only. Nothing was written, run, repaired or decided.
- **Deviations:** none. Files outside the baseline were read only to test claims; they are listed in §3.
- **Stop conditions:** none was triggered. Activation and the commission were established, and independence was declared with its limits.

## 11 · Unverified items
- **Every hash.** I have no shell.
- **Prefix-only inputs.** I1, I2 and the baseline files have prefixes only, even as declared.
- **The plan's container runs** (8.2, 8.3, 8.4.28, 8.5.13) and the local 795/795 run.
- **Whether Composer adds the root PHP constraint** to `platform_check.php`.
- **Whether Deptrac 4.7 passes** on the current `deptrac.yaml`.
- **The ARB R3 source record**, which I did not locate.
- **Whether `setup-php` supports 8.5 and the locale step on `ubuntu-latest`.**
- **Production facts:** H-1, H-2, H-5.
- **The order in which PHPUnit runs the test files.**

## 12 · Referrals to the Principal
1. **Q-452-2:** rule on whether the merge-gate workflow may change (`php-version`, `ini-values`, the locale step) given the header's "nor this workflow does", or direct the alternative (F-2). Owner: the Principal/ARB.
2. **Q-452-3:** fold PBDIGIT-453 in or not. If folded, require a Deptrac 4.7 run on the base before the build, and a stop-and-split rule (question 9).
3. **Q-452-4:** record an explicit exception to D-581 (5) with a reason, or commission PD-Architect's narrow confirmation (F-8).
4. **Question 14 / D-606:** decide where the release precondition lives (this slice, or a new backlog item) and what evidence closes it (CLI and FPM version on the live server). Note that the deploy guide is out of date (F-3).
5. **The first CI run:** decide who authorises the push and whether a green run of all eight workflows is an acceptance condition (F-1).
6. **Risk acceptance (R3):** explicitly cover patch-level drift (F-4), process-wide `pcre.jit=0` (F-5), rollback to the 8.4 variant only (F-7), and the effect on other lanes' workflows (F-13).
7. **Confirm AC-1 … AC-6**, as revised.

## 13 · Verdict
**REVISE AND RESUBMIT.**
- **What would bring it to "ACCEPT WITH FINDINGS":** a Rev 1.2 that resolves F-1, F-4, F-6, F-9 and F-13, states F-2 and F-8 accurately as questions for the Principal, and routes F-3.
- **Scope of any re-review:** whether it can be limited to the changes is the Principal's call.
- **A verdict is not a Build Authorisation.** It accepts, approves and authorises nothing.

## 14 · Completion declaration
- **Read:** the files listed in §3 and §4, all read-only.
- **Run:** nothing. No command, no CI, no container, no hash.
- **Written:** nothing. No file was created, edited or deleted.
- **Side effects:** none.
- **Independence:** self-reported, with the limits in §1c. P-1 is unresolved.
- **Delivery:** this report goes to the skill session for verbatim relay to the Principal. The review is complete and I stop here.
