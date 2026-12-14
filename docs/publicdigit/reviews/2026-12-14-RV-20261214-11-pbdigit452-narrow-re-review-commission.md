# Review commission RV-20261214-11: narrow re-review of the PBDIGIT-452 CI repair plan, Rev 1.6 (R3)

**Status: ISSUED, 2026-12-14, at HEAD `28ad67f82`.** Approved by the Principal (separately). The approved draft's SHA-256 was `9c7a9f2f54e1dffb6b35cae58076d61a5c7f7d78fe905b1ed31fa7b018e4301a`; only this status line and the approval block below were filled at filing. Drafted by PDGE under D-616 (2) ("only the 4 main gaps").

```
Principal approval:   APPROVED
Approved by:          Principal
Date:                 2026-12-14
Decision reference:   the Principal's answer in the PDGE session (AskUserQuestion, verbatim):
                      "Approval 1 of 2. Do you approve the test-machine review request RV-20261214-11 (PBDIGIT-452, only the four main gaps NF-1 to NF-4; fingerprint 9c7a9f2f…301a) as a review only, so that I file it and the reviewer can start?" — "Approve (Recommended)"
                      Conditions: the Principal's instructions of 2026-12-14 ("Principal instructions — RV-11 and
                      RV-12 review commissioning"), as pasted in the PDGE session.
Approval scope:       RV-20261214-11 review commission only. No plan acceptance, no risk acceptance,
                      no Build Authorisation; no change to CI, composer.json, package versions or the live server.
Issue-time baseline:  captured by PDGE at HEAD f3a6f212f: all 13 SHA-256 values re-verified against
                      the repository and matched (the register re-taken after D-621). Re-checked again at issue.
```

**Drafted by PDGE (Rule A).** PDGE is not an author of the plan. It recorded D-616 and D-620, which the plan applies, and it checked NF-5 … NF-11 itself (register §11.390), so its framing is treated as non-independent.

## 1 · Purpose
RV-20261214-09 returned its verdict on Rev 1.4 with four main findings (NF-1 MAJOR; NF-2, NF-3 and NF-4 MODERATE) and seven minor ones (NF-5 … NF-11).

What has happened since:
- The Principal ruled D-616 (1): named `workflow_dispatch` runs, once each, plus one re-run for an unrelated failure.
- The Principal ruled D-616 (2): the re-review is limited to NF-1 … NF-4, and PDGE checks NF-5 … NF-11.
- The Principal ruled D-620 (1)–(3): the PR targets `main`; the merge target is `main`, with the after-merge leg within 48 h; the split path.
- PDGE checked NF-5 … NF-11 and recorded all as closed (§11.390).
- Session A revised the plan to Rev 1.5 (`6015b84bf`) and Rev 1.6 (`20ae810bd`).

This review checks **only** these three things:
1. whether NF-1 … NF-4 are **closed**, each against its own closure check in the RV-09 report;
2. whether D-616 and D-620 are applied faithfully, without widening;
3. anything new in Rev 1.5 – 1.6 that bears on NF-1 … NF-4.

**NF-5 … NF-11 are out of scope** (D-616 (2)). The reviewer may still raise a new defect it meets while doing the above.

## 2 · Classification and reviewer
- **Tier:** R3, unchanged.
- **Reviewer (D-612 (2)):** an independently assigned PD-Reviewer. A fresh pd-reviewer subagent with read-only tools qualifies; it must not be the plan's author. It **discloses** any earlier participation in reviews of this plan.
- **Reporting (D-612 (1)):** to the Principal and PDGE at the same time. PDGE files the report byte-exact after a fingerprint check and does not alter, filter or reinterpret it.
- **Sampling clause (D-617 (4)):** not applicable; this is not a records-process review.

## 3 · Authority
- D-588 (2), D-606, D-608 … D-610, D-612, D-616, D-620.
- **This commission authorises a review only.**

## 4 · Subject and inputs

| # | Artefact | Commit | SHA-256 |
|---|---|---|---|
| S1 | **Subject:** `docs/plans/20261214-0801-pbdigit452-ci-php-version-alignment-plan.md`, **Rev 1.6** | `20ae810bd` | `d8795d912d630179758d154fb431002bae52cf996a3a89a0b97574bf3d6ec55e` |
| I1 | RV-20261214-09 report (NF-1 … NF-4 and their closure checks) | `cf37c4d70` | `d1596ee6ba9382abcaf9c588e00ee5597c4726307bfd0791d9c4095508ce38c8` |
| I2 | the decision register (D-616 at §11.386, D-620 at §11.390) | `8395a80c9` | `10b898ca1d6a881a677d879b025843dc62d2e50eb31d9387d2c5fc0ae3326434` |

**Baseline files** (unchanged since RV-09; full SHA-256, re-verified at issue):

| File | SHA-256 |
|---|---|
| `composer.json` | `5d5229d66d1dc043a7edd955e404deb8831f312dab0b49e9c9a1ca7ecec2d77e` |
| `composer.lock` | `247a731384f39edeaafefa98cf70f9d811a4c02a35ea48a5a83261427538bda0` |
| `architecture-ratchet.yml` | `054f53b6128c26f3135bc8c7640c6513029a2d4bf5cc95c707b0f870fc75c18e` |
| `frontend-quality.yml` | `8849a64b63f724a8a2802f71344027f868eacef6a6177a86ed86ff41a114ded9` |
| `greenfield-merge-gate.yml` | `d09e5a9647ef4bf2a617fa2285ddd889868d652278e9c2f5960ebad57fb990f2` |
| `greenfield-quality-tier.yml` | `f6961f84313530ed419e21681eecfa665565e00c47e4491a51aa5c8686893d0c` |
| `knowledge-lint.yml` | `02cc53a16262fc0d4457d835c1876dae3d2518ff4b588c857bdf8365d83a946c` |
| `membership-architecture.yml` | `f6e01e56fa8a92dfd78c859901102c533c2a3cca3ba76cc4c5175645a4dc0ff0` |
| `regression-detector.yml` | `580c642c9e9ca0db21745d8009c73d506dcaf0d878b4f9ab38f5e55d884ac643` |
| `role-permission-verification.yml` | `1bb0405da533bd1c6d65754230f149e563fef9a33cffdaa2a50565e73b9c72a3` |

## 5 · Questions
1. **Closure table.** For each of NF-1 … NF-4: CLOSED, PARTIALLY CLOSED or OPEN, with the plan's line as evidence, against RV-09's closure check.
2. **Rulings applied faithfully.** Is each ruling applied as recorded, neither narrowed nor widened?
   - **D-616 (1)** (register §11.386; its effect, verbatim): "The PBDIGIT-452 Build Authorisation may name **`workflow_dispatch` runs on the slice branch, each workflow by name, once each, plus at most one re-run per workflow** for a failure unrelated to the slice, recorded with its reason. No other dispatch, push, pull request or merge."
     - Check that the plan permits the extra run **only for a failure unrelated to the slice, recorded with its reason**, and never to conceal or repeat a failure attributable to the repair itself.
     - Check that the plan requires each run's evidence to name the workflow, the commit and the run id.
   - D-620 (1): the PR targets `main`;
   - **D-620 (2):** the merge target is `main`, with the after-merge leg within 48 h, and `election-flow-updated` kept outside the slice.
     - Report whether the plan defines four things:
       - what starts the 48 hours (for example, the merge commit reaching `main`);
       - the required action within them;
       - the evidence that proves completion;
       - what happens if the period expires.
     - **Assess the plan against D-620 (2) only, and do not create a new deadline or obligation.** Where the plan leaves one of these undefined, report it as a gap for the Principal.
   - **D-620 (3)** (register §11.390; its effect, verbatim): "Q-452-7, the split path as in plan §6 step 0. PBDIGIT-452 is not accepted until the split PBDIGIT-453 lands."
     - Compare plan §6 step 0 with this text directly: what moves with PBDIGIT-453, what goes unevidenced, and the acceptance consequence.
3. **The plan's factual claims for NF-1 and NF-2.** Are they sound against the workflow `on:` blocks and the repository?
   - architecture-ratchet runs by the push, from the pushed commit's workflow file;
   - origin/main is an ancestor of the slice, with no merge conflict;
   - knowledge-lint runs on the PR because the PR diff touches `docs/knowledge/**`.
4. **NF-3, V-1.** Is `composer install --no-scripts` on the host, with network, a sound and sufficiently bounded source for each scratch worktree's `vendor/`? Is the offline `check-platform-reqs` step correctly specified?
5. **Build-readiness.** Is anything still missing that the Principal's plan approval, R3 risk acceptance or Build Authorisation would need?

## 6 · Rules for the reviewer
- **Keep three kinds of evidence apart:** what the plan states, what the repository and workflow configuration prove, and what the decision register authorises. **A plan statement is not proof** of the repository fact it describes; verify the fact.
- **This review and the records-process review (RV-20261214-12) are separate workstreams.** Neither is a prerequisite of the other unless a recorded decision makes it one.
- **Decide, approve and authorise nothing; write nothing.**
- Do not re-open what RV-08 or RV-09 found sound, or NF-5 … NF-11, unless a change in Rev 1.5 – 1.6 affects it.

## 7 · Output
1. Activation, commission and independence checks.
2. Sources, verified or source-declared.
3. The closure table.
4. New findings by severity.
5. Answers to questions 1–5.
6. Referrals.
7. A verdict: ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT. **A verdict is not a Build Authorisation.**
8. A completion declaration.

**Traceability:** PBDIGIT-452 (with PBDIGIT-453); RV-20261214-08, RV-20261214-09; D-616, D-620.

## Revision note (2026-12-14, before approval)
On the principal reviewer's advice (pasted by the Principal), PDGE made four changes; the scope stays NF-1 … NF-4:
- **11-A:** D-616 (1) is quoted verbatim, the extra run is restricted to unrelated failures, and run evidence is required.
- **11-B:** D-620 (3) is quoted with its register entry.
- **11-C:** the 48-hour check is defined, without creating any new obligation.
- **11-D:** full SHA-256 values are given for every baseline file.

**Revision note 2 (principal reviewer's second review):** the three-way evidence distinction is added to §6. The scope is unchanged.
