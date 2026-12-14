# RV-20261214-11 (R3, narrow): re-review of the PBDIGIT-452 CI repair plan, Rev 1.6, on NF-1 … NF-4

**To:** the Principal and PDGE, at the same time (D-612 (1)). PDGE files this report byte-exact and must not alter, filter or reinterpret it.
**Reviewer:** PD-Reviewer (AST-023), a new subagent. **Date:** 2026-12-14.
**Subject:** `docs/plans/20261214-0801-pbdigit452-ci-php-version-alignment-plan.md`, Rev 1.6. **Author:** Session A, acting as PD-Implementation-Engineer.

**Verdict: ACCEPT WITH FINDINGS.** NF-1 … NF-4 are all **closed**, each against its own closure check in RV-09. D-616 (1) and D-620 (1)–(3) are carried into the plan word for word, neither narrowed nor widened.

I found one **new MAJOR** finding, which the Principal should see **before approving the plan**:
- **R11-1:** the slice branch starts from `election-flow-updated`, and the plan's own facts say `main` is an ancestor of that start point. So the merge into `main` that D-620 (2) rules would bring the whole working line (up to `eec93d919`) into `main`.
- D-620 (2) and the plan both say that bringing `election-flow-updated` to `main` is "not part of" this work. **The plan does not state that this merge brings the working line into `main` anyway.**

There are also four MINOR gaps. One of them is the 48-hour period: what happens when it expires is not defined.

**A verdict is an opinion. It accepts, approves and authorises nothing. It is not a Build Authorisation.**

---

## 1 · Activation, commission and independence checks

### 1a · Activation: ACTIVATED (Stage 1, independent review, 2026-12-13)
- **Registry** (`.claude/platform/registry.yaml`):
  - `AST-022`, lines 464–468: `adoption: verify`, `entry_approved: 2026-12-13`.
  - `AST-023`, lines 479–483: `adoption: verify`, `entry_approved: 2026-12-13`.
- **The act:** `docs/publicdigit/governance/2026-12-13-role-activation-act-PD-reviewer.md`.
  - Status ISSUED, issued by the Principal, for PD-Reviewer, scope Stage 1 (read-only), dated 2026-12-13.
  - Its RB-17 condition is annotated as satisfied.
- **File hash:** none recorded. The act records no hash for this file. A search of the registry for `sha256` and `hash` finds no hash for `.claude/agents/pd-reviewer.md` (the matches at lines 358, 456 and 492 are not file hashes). So there was nothing to compare.

### 1b · Commission: VALID, used unchanged
- **File:** `docs/publicdigit/reviews/2026-12-14-RV-20261214-11-pbdigit452-narrow-re-review-commission.md`.
- **Principal approval:** recorded in the approval block (lines 5–17). It is also corroborated by register D-622 (1) (§11.392 in the working tree), whose scope is "review only".
- **Present in the commission:**
  - full SHA-256 values for S1, I1, I2 and the ten baseline files (§4);
  - scope, with NF-5 … NF-11 out of scope (§1);
  - questions 1–5 (§5), rules (§6) and output structure (§7).
- **The author:** "Session A revised the plan" (§1). The plan header names Session A as PD-Implementation-Engineer.
- **Rule A:** PDGE drafted the commission. PDGE did not write the plan, but it recorded D-616 and D-620 and checked NF-5 … NF-11 itself. I therefore treat its framing as non-independent, as the commission itself says (line 19). The Principal's approval of the commission is recorded, so I continue.

### 1c · The Principal's stop conditions (D-622): none triggered
- **Scope:** it matches the Principal's instruction and D-622 (1) (NF-1 … NF-4 only).
- **Fingerprints:** they are as the invoking session declared (source-declared; see §2).
- **The I2 register baseline: I agree that it has not changed.**
  - I compared the working-tree register with the pinned copy at the lines the review relies on:
    - D-616 (§11.386, lines 3723–3733);
    - D-617 … D-619 (lines 3735–3770);
    - D-620 and PDGE's NF-5 … NF-11 check (§11.390, lines 3772–3790);
    - D-621 (lines 3792–3807).
  - They are textually identical and sit at the same line numbers.
  - The only difference is at the end of the file. Pinned line 3809, "Next free: D-622.", is replaced in the working tree by §11.392 D-622 (lines 3809–3826) and "Next free: D-623." (line 3827). That is consistent with the declared +19/−1 append-only change.
  - D-622 is the approval of this commission and of RV-12. It changes nothing in the baseline this review relies on.
  - I compared by reading; I did not compute a hash.

### 1d · Independence declaration (D-612 (2))
| Condition | Status |
|---|---|
| A new agent with no context from any earlier agent | Yes, as stated by the invoking session. **Self-reported; I cannot verify it.** |
| Read-only tools only | Yes. My tools are Read, Grep and Glob, which cannot write. **Stated as fact.** |
| Did not author the subject | Yes. I wrote no part of the plan, RV-08, RV-09 or the commission. Self-reported. |
| Discloses earlier participation | **I have none in any review of this plan or any other.** **The invoking skill session:** <br>• ran RV-20261214-08 and RV-20261214-09 on this plan through other new agents (RV-09 is I1); <br>• ran RV-01, -02, -03, -05, -06, -07 (two runs) and -10; <br>• is running RV-12 through a separate agent; <br>• relayed reports to the Principal, PDGE and PD-Architect. <br>It did not run RV-04 and had no part in writing the plan. All of this is as relayed by that session. |

- **Hashes:** I have no shell, so **every hash in this report is source-declared.**
- **Delivery:** the report returns through the invoking session, which relays it verbatim. Under D-612 (2) this route qualifies. The findings reach you unaltered only if the relay is byte-exact.
- **Independence is not proven by this document.**

## 2 · Sources (source register)

| # | Artefact | SHA-256 given | Status |
|---|---|---|---|
| C | Commission (`672263fd2`) | `c5a0e1cc6866c348f97b7cb83f4bc9d8ed132b403beeba6c01e87893f99d65cb` | source-declared: equal at `672263fd2` and in the working tree. Read in full. |
| S1 | Plan Rev 1.6 (`20ae810bd`) | `d8795d912d630179758d154fb431002bae52cf996a3a89a0b97574bf3d6ec55e` | source-declared full match in the working tree. Read in full. |
| I1 | RV-09 report (`cf37c4d70`) | `d1596ee6ba9382abcaf9c588e00ee5597c4726307bfd0791d9c4095508ce38c8` | source-declared full match. Read in full. |
| I2 | Decision register (`8395a80c9`) | `10b898ca1d6a881a677d879b025843dc62d2e50eb31d9387d2c5fc0ae3326434` | source-declared. It matches `f3a6f212f`, `8395a80c9` and `28ad67f82`, **not the working tree** (append-only change, §1c). <br>• Read: the pinned copy `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/cee6fd25-597e-46de-a73b-e3c70ce8468a/scratchpad/rv11/register-pinned-10b898ca.md`, lines 3608–3810. <br>• Read: the working tree `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`, lines 3720–3827. |
| B | `composer.json`, `composer.lock` and the eight workflows | full values in commission §4 | source-declared full match; the folder holds exactly eight files. <br>• Read in full: `architecture-ratchet.yml`, `greenfield-quality-tier.yml`, `knowledge-lint.yml`. <br>• `on:` blocks read for the other five. <br>• `composer.json` searched (`php`, scripts, `allow-plugins`). |

**What I checked against the repository myself (read-only, not via git):**
- `.git/refs/remotes/origin/HEAD` reads `ref: refs/remotes/origin/main`.
- `.git/packed-refs` line 32 reads `e698cfdbb269f1b5… refs/remotes/origin/main`. Both are as last fetched.
- `/usr/bin/composer` loads `/usr/share/composer/src/bootstrap.php`, which uses `/usr/share/composer/vendor/autoload.php`, and that file exists. So the step-5 mount of `/usr/share/composer` carries Composer's own dependencies.

**Not verifiable by me (no git, no shell):**
- that `origin/main` is an ancestor of `eec93d919`, and the "no conflict" result;
- the "5 files under `docs/knowledge/**`" in the PR diff;
- that the workflow files exist on `main`;
- every container run;
- every hash.

## 3 · Closure table (question 1)

The "Closure" column uses the commission's vocabulary. The "Disposition" column maps it to the house set of five.

| NF | Sev. | RV-09 closure check | Plan evidence (Rev 1.6) | Closure | Disposition |
|---|---|---|---|---|---|
| NF-1 | MAJOR | "§11 and AC-7 name the dispatch, and a recorded ruling covers it" (and record that a dispatch is possible) | <br>• **AC-7, lines 114–117:** a dispatch of `greenfield-quality-tier` once, plus at most one re-run per workflow, with the reason recorded. <br>• **Line 117:** the workflow file is on the default branch (`origin/HEAD → origin/main`, `e698cfdbb`). <br>• **Table, lines 118–130:** quality-tier = "one dispatch (D-616 (1))". <br>• **§10, line 252; §11 item 4, line 269.** <br>• **Ruling:** D-616 (1). <br>• **Repository:** `greenfield-quality-tier.yml:17-20` has only `schedule` and `workflow_dispatch` (verified). `origin/HEAD → origin/main` = `e698cfdbb` (verified). The file's presence on `main` is PDGE's git check (register §11.386, line 3733), which I could not verify. | **CLOSED** | CORRECTED |
| NF-2 | MOD. | "AC-7 names the PR target, the merge target, and each after-merge trigger" | <br>• **PR target:** `main` (line 116; D-620 (1)). <br>• **Merge ref:** tested, and its SHA, head and base recorded (lines 113, 131). <br>• **Merge target:** `main` (line 132; D-620 (2)). <br>• **After-merge triggers:** regression-detector on the push to `main` and nightly; knowledge-lint on the push if `docs/knowledge/**` changes (line 133). <br>• **Time bound:** 48 h (line 133). <br>• **Knowledge-lint claim corrected:** lines 128 and 361. | **CLOSED** against its own check. There are new consequences: R11-1 (MAJOR) and R11-2 | CORRECTED |
| NF-3 | MOD. | "step 0, §6.1, N-1 and step 5 each name where their `vendor/` comes from" | <br>• **Rule V-1 (line 160)** covers every scratch worktree. <br>• **Step 0:** "after V-1" (line 162). <br>• **§6.1 step 2:** "then V-1" (line 200). <br>• **N-1:** "after V-1", with the full command (line 175). <br>• **Step 5:** `check-platform-reqs --lock`, which reads the lock, not `vendor/`, with the host Composer mounted read-only (line 172). <br>• **Operations:** `composer install` with network is named (line 269). | **CLOSED** (wording: R11-5) | CORRECTED |
| NF-4 | MOD. | "step 0 and AC-7 agree with each other and with D-609 (2)" | <br>• **Step 0 (line 164):** the split takes change (c), T6 and PF-8. The merge gate stays red at Deptrac, so PHPStan and GreenfieldCore produce no CI evidence. PBDIGIT-452 is not accepted until PBDIGIT-453 lands. <br>• **AC-7, line 135:** the same. <br>• **Line 136:** "a red one blocks acceptance whatever its cause". | **CLOSED** (contingency gap: R11-4) | CORRECTED |

## 4 · New findings, by severity

None is a BLOCKER or CRITICAL.

### R11-1 · MAJOR · NEW FINDING · Merging into `main` brings the working line into `main`, and the plan does not say so
**What the plan states:**
- The base commit is `eec93d919` **on `election-flow-updated`** (§2, line 21). The Build Authorisation is to name that base (line 270).
- "`origin/main` (`e698cfdbb`) is an ancestor of the slice base" (line 131, "verified 2026-12-14"; source-declared here).
- The PR diff against `main` "touches 5 files under `docs/knowledge/**`" (line 128). The slice's allowlist (§4) contains no `docs/knowledge/**` path, so those five files are not slice changes. They are working-line history.
- `origin/main` is a Laravel 11 line last committed on 2026-08-05, and the working line is Laravel 12 (§12.1, P-4 and P-5).
- "Bringing `election-flow-updated` to `main` is not part of this slice" (line 132).

**What the register authorises:**
- D-620 (2): the merge target is `main`, and "Bringing `election-flow-updated` to main is not part of this decision".
- The question put to the Principal said that today's work happens on `election-flow-updated`. The chosen option's description says: "Bringing the working line up to main is a separate matter."

**What follows (git's merge behaviour applied to the plan's own premise; not run by me):**
- If `main` is an ancestor of `eec93d919`, merging the slice branch into `main` brings **every working-line commit up to `eec93d919` that `main` lacks**, about four months of history including the Laravel 12 line.
- Bringing the working line to `main` is therefore **not separable** from this merge, as the slice is based.
- The after-merge leg of D-609 (2), and so the closure of PBDIGIT-452 without a reopen, therefore depends on that wider merge.
- Should the records protocol be in force at merge time, D-618 (2) makes a merge that carries unaccepted work a G-18 stop, resolved only by the Principal under D-617 (2). The plan cites D-617 (2) (line 132) but not D-618 (2).

**Impact:**
- D-620 (2) appears to have been put to the Principal as if the slice could merge into `main` without the working line. The plan's own line 131 says it cannot.
- The plan copies the ruling faithfully, but it leaves out a consequence the Principal needs before approving the plan and accepting the R3 risk.

**Correction (author: PD-Implementation-Engineer; the Principal rules):**
- state, in AC-7's after-merge bullet and in §8, what the merge into `main` carries, given the base;
- put to the Principal whether D-620 (2) stands with that consequence.
- I propose no alternative route; choosing one is a decision.

**Closure check:** the plan states what the merge into `main` carries, and a recorded ruling confirms or replaces D-620 (2) in that knowledge.

### R11-2 · MINOR · NEW FINDING · The 48-hour period: what happens when it expires is undefined, and the start event is loose (question 2, D-620 (2))
This is assessed against D-620 (2) only. It creates no new obligation.

| Element | Plan (line 132–133) | Assessment |
|---|---|---|
| What starts the 48 hours | "within 48 hours of the merge" | **Partly defined.** It does not say whether this is the merge commit's creation or its arrival on `origin/main` (the push that starts the workflows). |
| Required action | "both results recorded" (knowledge-lint and regression-detector) | **Defined** for regression-detector, which runs on the push to `main` (`regression-detector.yml:4-5`, verified) and nightly. **Conditional for knowledge-lint:** it runs "if it brings `docs/knowledge/**` changes". The plan gives no route if the merge does not, and knowledge-lint has no dispatch or schedule trigger (`knowledge-lint.yml:7-16`, verified). Given R11-1, the merge will probably carry the five files (inferred), but the plan leaves it as a condition. |
| Evidence of completion | AC-7's general fields (run ID, event, ref, commit tested, PHP patch, result; line 113) | **Defined**, by the general rule. |
| What happens on expiry | not stated | **Undefined.** D-609 (2) covers a failed run ("or PBDIGIT-452 reopens"). Neither D-609 (2), D-620 (2) nor the plan says what follows if no recorded result exists after 48 hours. |

**For the Principal:** the expiry consequence, the start event, and how knowledge-lint is to be evidenced if the merge brings no `docs/knowledge/**` change.

### R11-3 · MINOR · NEW FINDING · Re-run handling under D-616 (1) is not fully specified
**What the plan states:**
- Line 117 restates D-616 (1) word for word ("at most one re-run per workflow for a failure unrelated to the slice, with the reason recorded").
- The red run is itself recorded (line 136), so nothing is concealed.

**Three gaps:**
1. **Line 136 classifies causes into three groups:** in-slice, outside, environment. It permits the re-run "for it", meaning an outside cause. **Whether an "environment" cause may be re-run is not stated.** This slice *is* an environment repair (PHP version, locale, `pcre.jit`), so an "environment" failure is the kind most likely to be caused by the repair itself. The plan should say that environment failures are not re-run unless shown to be unrelated to the slice.
2. **Which run counts for acceptance** after a permitted re-run is not stated. Line 136 says "a red one blocks acceptance whatever its cause".
3. **How a re-run is made is not stated.** It could be GitHub's re-run of the same run, which keeps the same commit, or a new dispatch. The table (lines 123–124) says merge-gate and role-permission-verification are "dispatchable if the PR run must be repeated". **Those dispatches are not in §11's operations (line 269).** D-616 (1) requires each dispatched workflow to be named. A dispatch tests the branch tip, not the PR's merge ref. Acting on that table note would go beyond what the plan asks to have authorised.

**Correction:** settle these three points in AC-7 and §11. This needs no new ruling.

### R11-4 · MINOR · NEW FINDING · The split path has no route to the final CI evidence
**What the plan states (line 164):** PBDIGIT-452 cannot be accepted until PBDIGIT-453 lands. This matches D-620 (3).

**The gap:**
- PBDIGIT-452's six green runs would then need CI runs **after** PBDIGIT-453 lands.
- The operations the Build Authorisation names are spent by then: one push, one PR, dispatch once each, and re-runs only for unrelated failures. A re-run of an earlier run would not pick up PBDIGIT-453.
- The plan does not say that this route needs a further authorisation (cf. D-618 (1), re-authorisation before acceptance).
- "Lands" (merged where? accepted?) is undefined, both in the plan and in D-620 (3).

**Correction:** one sentence in step 0 naming what the split path then needs. This is a contingency only.

### R11-5 · MINOR · NEW FINDING · V-1's wording understates its network and execution reach (question 4)
**What the plan states:** V-1 needs "network access to Packagist" (line 160).

**Three gaps (inferred from Composer's behaviour, not run):**
- **Network reach:** packages are downloaded from the dist URLs recorded in `composer.lock`, mostly GitHub, not from Packagist alone.
- **Plugins still run:** `--no-scripts` does not stop Composer plugins. Three are allowed in `composer.json` (`allow-plugins`: `pestphp/pest-plugin`, `php-http/discovery`, `infection/extension-installer`; verified), and they execute during install.
- **Host cache:** Composer writes to its cache on the host.

**Impact:** V-1 is still confined to scratch worktrees and `vendor/`. This is a disclosure gap, not a design defect.

**Correction:** state the endpoints and the plugin behaviour in V-1, so the Build Authorisation names what actually runs.

### Observations (not findings)
- **`architecture-ratchet.yml:8`** also has an unfiltered `pull_request:` trigger (verified). The PR will therefore run it too, not only the push (table, line 122). This is harmless, and both runs come from authorised operations.
- **The merge ref equals the slice's tree (line 131) only while `main` does not move.** Recording the merge-ref SHA and its head and base (line 113) makes any drift visible.
- **Out-of-date housekeeping:**
  - The header's "Still needed" (line 6) and §11 items 1 and 3 (lines 263, 265) still refer to Rev 1.2 and the RV-08 delta re-review.
  - §10 line 257 still reads "main or postgressql" for D-610 (1). D-620 (1) in line 253 supersedes it.

## 5 · Answers to questions 1–5

**1. Closure table.** See §3. All four are CLOSED: NF-1, NF-2, NF-3, NF-4.

**2. Are the rulings applied faithfully?**
- **D-616 (1): faithful, neither narrowed nor widened in the operations list.** The first check asked whether the extra run is permitted only for an unrelated failure, with its reason recorded:
  - **The restriction:** yes. Line 117 is verbatim, line 136 applies it to "outside" causes, and line 269 repeats it.
  - **Concealing a failure:** the plan does not conceal one. The red run stays recorded.
  - **Repeating a failure caused by the repair:** the plan does not expressly forbid it. The "environment" group (R11-3) leaves a gap.
  - The table's note on dispatching merge-gate and role-permission-verification (lines 123–124) goes beyond §11's list (R11-3).

  The second check asked whether each run's evidence names the workflow, the commit and the run id:
  - **Yes.** Line 113 requires run ID, event, ref, commit tested (merge-ref SHA, head and base for a PR), PHP patch and result, recorded per workflow run.
- **D-620 (1): faithful.** Lines 116, 131, 253 and 269.
- **D-620 (2): faithful as text** (line 132, §10 line 254):
  - merge target `main`;
  - the after-merge leg within 48 hours;
  - `election-flow-updated` kept outside the slice;
  - the merge counted by T-11p under D-617 (2). The "only" in line 132 is supported by D-617 (2)'s effect.

  Lines 133–134 keep the Rev 1.5 options, labelled as history. That does not widen the ruling. The four elements of the 48 hours are in R11-2. **The premise of the ruling conflicts with the plan's own topology (R11-1).**
- **D-620 (3): faithful.** Plan §6 step 0 compared directly with the register text (§11.390):
  - **What moves with PBDIGIT-453:** change (c), T6 and PF-8 (line 164). D-620 (3) refers to "the split path as in plan §6 step 0", so this matches.
  - **What goes unevidenced:** the merge gate stays red at Deptrac, and PHPStan and GreenfieldCore produce no CI evidence (line 164).
  - **The acceptance consequence:** "PBDIGIT-452 cannot be accepted until the split PBDIGIT-453 lands". This is identical in substance to "PBDIGIT-452 is not accepted until the split PBDIGIT-453 lands". AC-7, line 135, agrees.
  - The route to final evidence is not stated (R11-4).

**3. The plan's factual claims for NF-1 and NF-2.**

| Claim | Evidence kind | Assessment |
|---|---|---|
| architecture-ratchet runs on the push, from the pushed commit's workflow file | **repository** | **Sound.** `architecture-ratchet.yml:7-10` has `push:` with no branch filter (verified). That a push runs the workflow as defined at the pushed commit is GitHub's documented behaviour (inferred; consistent). That it cannot be dispatched because the file is not on `main` rests on PDGE's git check (register §11.386), not verified by me. The push route does not depend on it. |
| `origin/main` is an ancestor of the slice, with no merge conflict | **plan statement, source-declared** | **Not verifiable by me** (no git). `origin/main` = `e698cfdbb` is verified from `.git/packed-refs`. It is consistent with the D-620 (1) question text, but that text relays the builder's own claim, so it is not independent. **If true, it produces R11-1.** |
| knowledge-lint runs on the PR because the PR diff touches `docs/knowledge/**` | **repository plus a source-declared fact** | **The trigger: sound.** `knowledge-lint.yml:8-12` has `pull_request` with a paths filter and no branch filter (verified). **The five files:** source-declared. They are not slice files (§4 allowlist), so they come from the working line (R11-1). |

**4. NF-3, V-1, and the offline `check-platform-reqs` step.**
- **V-1 is a sound source for `vendor/`:**
  - it installs from each worktree's own lock, so there is no dependency resolution;
  - `--no-scripts` avoids `package:discover` and `vendor:publish`;
  - it runs on the host's PHP 8.5.11, above the lock's ≥ 8.4.1;
  - it regenerates `vendor/composer/platform_check.php` from that worktree's `composer.json`, which is what N-1 depends on;
  - the containers then run with `--network=none`;
  - the evidence records commit, `content-hash` and Composer version.
- **V-1 is sufficiently bounded, apart from disclosure:** its writes stay in scratch worktrees and `vendor/`, plus the host Composer cache, and it is named in §11. Its network endpoints and its plugin execution are understated (R11-5).
- **The offline `check-platform-reqs` step (line 172) is correctly specified for its purpose:**
  - **image:** pinned by digest (abbreviated at line 172, full at line 198);
  - **network:** `--network=none`;
  - **mounts:** the worktree as a discarded overlay; the host Composer (`/usr/share/composer`, `/usr/bin/composer`) read-only;
  - **invocation:** explicit (`php /usr/local/bin/composer`), so the host shebang `#!/usr/bin/php` is bypassed;
  - **arguments:** `--lock --no-dev` checks the production lock requirements without needing `vendor/`.
- I verified that the `/usr/share/composer` mount carries Composer's own `vendor/autoload.php`. The claim that the run succeeded on 8.5.13 is source-declared.
- Its result reflects the image's extensions, not CI's setup-php extensions. That is acceptable as a pre-CI check.

**5. Build-readiness: what plan approval, R3 risk acceptance or the Build Authorisation would still need.**
1. **The Principal's knowing ruling on R11-1**, before plan approval. The merge into `main` carries the working line, and the R3 risk acceptance (§11 item 4) does not mention it.
2. **R11-2:** what happens when the 48 hours expire, the start event, and the knowledge-lint condition. These are gaps for the Principal; the plan should not invent them.
3. **R11-3:** the "environment" group, which run counts after a re-run, how a re-run is made, and the table's unnamed dispatches.
4. **R11-4:** for the split path, a statement that a further authorisation is needed.
5. **R11-5:** V-1's endpoints and plugins stated, so the Build Authorisation names what actually runs.
6. **Carried from RV-09 §5 (6), still not recorded:** the Principal's confirmation of AC-1 … AC-7 (§5 heading).
7. **The Build Authorisation's content in §11 item 4 is otherwise complete:**
   - operations: `composer update --lock --no-scripts`; V-1; image pulls and the derived-image build; container runs; scratch worktrees; one push; one PR to `main`, never merged; the quality-tier dispatch plus re-runs;
   - citations: D-608 (3), `cfa0e7b0a` and the base `eec93d919`.
8. **Out-of-date next actions** (§11 items 1 and 3, header line 6) should be brought up to date. This is housekeeping, not a blocker.

## 6 · Referrals to the Principal (assessment only; I decide nothing)
1. **R11-1:** does D-620 (2) (merge into `main`) stand, now that, on the plan's own premise, the merge brings `election-flow-updated` up to `eec93d919` into `main`? Or is it to be ruled otherwise?
2. **R11-2:** under D-620 (2), what follows if no after-merge result is recorded within 48 hours? Which event starts the period? How is knowledge-lint evidenced if the merge carries no `docs/knowledge/**` change?
3. **R11-4 (contingency):** on the split path, is the CI evidence after PBDIGIT-453 lands to be authorised by a new or replacement Build Authorisation?

## 7 · Verdict
**ACCEPT WITH FINDINGS.**
- **Closed:** NF-1 … NF-4, each against its RV-09 closure check.
- **Rulings:** D-616 (1) and D-620 (1)–(3) are applied as recorded.
- **New findings:**
  - one MAJOR (R11-1). It concerns a consequence of D-620 (2) that the plan does not disclose. It should be resolved by the Principal **before plan approval and R3 risk acceptance**. It does not affect the test-first build or the pre-merge CI route.
  - four MINOR (R11-2 … R11-5). These are text corrections, or gaps for the Principal.
- **A further review** is not needed unless the merge route changes in response to R11-1. That is for the Principal to decide.
- **Not re-opened:** NF-5 … NF-11, anything RV-08 or RV-09 found sound, and the direction (`^8.5`, all eight workflows on 8.5).
- **A verdict is not a Build Authorisation.** It accepts, approves and authorises nothing.

## 8 · Completion declaration
- **Read (read-only):**
  - the commission; S1 in full; I1 in full;
  - I2 (the pinned copy, lines 3608–3810; the working tree, lines 3720–3827);
  - the registry (AST-022 and AST-023 entries; hash search);
  - the activation act;
  - `architecture-ratchet.yml`, `greenfield-quality-tier.yml`, `knowledge-lint.yml` in full; the `on:` blocks of the other five workflows;
  - `composer.json` (searched);
  - `.git/refs/remotes/origin/HEAD` and `.git/packed-refs` (searched);
  - `/usr/bin/composer`, `/usr/share/composer/src/bootstrap.php`, and a glob for `/usr/share/composer/vendor/autoload.php`.
- **Run:** nothing. No command, no git, no CI, no container, no hash computation.
- **Written:** nothing. No file was created, edited or deleted.
- **Not verified:**
  - every hash;
  - the ancestry and no-conflict claim;
  - the five `docs/knowledge/**` files in the PR diff;
  - which workflow files exist on `main`;
  - every container and local run;
  - Composer's plugin, download and platform-check behaviour (inferred);
  - GitHub's push, merge-ref and re-run behaviour (inferred, from documentation);
  - whether the records protocol will be in force at merge time.
- **Independence:** self-reported, with the limits in §1d.
- **Delivery:** to the Principal and PDGE at the same time, through the invoking session's verbatim relay. The review is complete, and I stop here.