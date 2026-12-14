# Review commission RV-20261214-09: delta re-review of the PBDIGIT-452 CI repair plan, Rev 1.4 (R3)

**Status: ISSUED, 2026-12-14, at HEAD `674ee8699`.** Approved by the Principal. Drafted by PDGE under D-609 (3) ("Changes only").

```
Principal approval:   APPROVED
Approved by:          Principal
Date:                 2026-12-14
Decision reference:   the Principal's words in the PDGE session: "Do you approve the amended re-review instructions
                      for the test-machine repair plan (review RV-20261214-09), so that I file them and you can
                      start the reviewer? yes"
Approval scope:       RV-20261214-09 review commission only. No plan acceptance, no risk acceptance,
                      no Build Authorisation; no change to CI, composer.json, package versions or the live server.
Issue-time baseline:  every hash in §4 re-verified against the repository at HEAD 674ee8699; all matched
                      (the register re-taken after D-612).
```

**Drafted by PDGE (Rule A).** PDGE is not an author of the plan. It recorded D-606, D-608, D-609 and D-610, which the plan applies, so its framing is treated as non-independent.

## 1 · Purpose
RV-20261214-08 returned **REVISE AND RESUBMIT** on Rev 1.1, with 15 findings: three MAJOR (F-1, F-2, F-3), five MODERATE and seven MINOR.

What has happened since:
- The Principal ruled on the referrals: D-608 (1)–(4), D-609 (1)–(3) and D-610 (1)–(3).
- PD-Architect confirmed three points with conditions A-1, B-1, C-1 and C-2 (`cfa0e7b0a`).
- Session A revised the plan to Rev 1.4.

This review checks **only**:
1. whether each finding F-1 … F-15 is **closed**, using its own closure check in the RV-08 report;
2. whether the Principal's rulings and PD-Architect's conditions are applied faithfully, without widening;
3. **anything new** in Rev 1.2 – 1.4 that RV-08 did not see.

The reviewer does **not** re-review what RV-08 found sound (D-609 (3)). It may still raise a new defect it meets while doing the above.

## 2 · Classification and reviewer
- **Tier:** R3, unchanged.
- **Reviewer qualification (D-612 (2), which resolves P-1):** an independently assigned PD-Reviewer (AST-023), started by the Principal. A pd-reviewer subagent of the /role-pd-reviewer session qualifies only if it:
  - is a fresh agent;
  - has read-only tools;
  - did not author the subject plan.

  The reviewer must **disclose** whether it participated in RV-20261214-08 or any earlier review of this plan.
- **Reporting and filing (D-612 (1), amending D-608 (5)):** PD-Reviewer reports its findings and verdict **to the Principal and to PDGE at the same time**. PDGE files the report byte-exact after checking its fingerprint. **PDGE must not alter, filter or reinterpret the review findings.**

## 3 · Authority
- D-588 (2), D-579, D-581, D-585, D-586, D-603 (1), D-606, D-608, D-609, D-610, D-612.
- **This commission authorises a review only.**

## 4 · Subject and inputs (full SHA-256; the issue-time baseline is re-taken and recorded when the commission is issued)

| # | Artefact | Commit | SHA-256 |
|---|---|---|---|
| S1 | **Subject:** `docs/plans/20261214-0801-pbdigit452-ci-php-version-alignment-plan.md`, **Rev 1.4** | `c0d13ed21` | `326fef630ffb4da2c0c0f20a4782445cd841795184c532e12c7584d61fa09485` |
| I1 | RV-20261214-08 report (the findings and closure checks) | `98d3cd9ce` | `03b426a6265b1bb87cdfe9177f3c77a984c170e11ad1213904f152228581f491` |
| I2 | PD-Architect's D-608 (3) confirmation | `cfa0e7b0a` | `09d3aa1a01945b1c755bf5a13a5bd2301ae298db1fcee6ca14a40cc50b58208c` |
| I3 | the decision register (D-606, D-608 … D-610, D-612 at §11.376, §11.378 – §11.380, §11.382) | — | `bda157ca43ba921cc3f2b378d254c3847812e41bcbe227b9b245bd97b985e0d5` |
| I4 | `PBDIGIT-457` (release precondition) | — | `57eb49c600ee94bfae33c9e1fc40c7e7d17e6e8bca5c81523cbbab61ff065c26` |
| I5 | `PBDIGIT-458` (xdebug pin) | — | `0922a7986ff013c9a54755292041b6a137eb8f09fa1d0f15e857b3e8b88c6e1b` |
| I6 | `PBDIGIT-459` (N17/L8 hermetic) | — | `1a806056dcf79f45c52ef54ecef5a6ffb826c8a6e5aa9e535f17750f841f88e1` |

**Baseline files** (unchanged since RV-08; full hashes, closing RV-08's deficiency 1b):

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
1. **Closure table.** For each of F-1 … F-15: CLOSED, PARTIALLY CLOSED or OPEN, with the plan's line as evidence, measured against RV-08's own closure check.
2. **Rulings applied faithfully.** Is each of D-608 (1)–(4), D-609 (1)–(3) and D-610 (1)–(3) applied as recorded, neither narrowed nor widened? In particular:
   - (1) `pcre.jit=0` is on the merge-gate Architecture step in `composer.json` only, and not in the workflow;
   - (2) the permitted operations name exactly one push and one pull request, for CI only, with no merge;
   - (3) the Deptrac pre-check and its stop-and-split rule;
   - (4) PBDIGIT-457 is a pointer only.
3. **PD-Architect's conditions.** Are A-1, B-1, C-1 and C-2 carried as testable plan obligations, with RED and planted faults where stated?
4. **Session A's partial disagreement on F-1** (§13.1: knowledge-lint and regression-detector cannot run before merge). Is it sound against the `on:` blocks? Does D-609 (2) close it?
5. **New content.** Review what is new since Rev 1.1:
   - T6 and step 0 (Deptrac);
   - the negative run N-1;
   - the derived locale image, whose build needs network, which the Build Authorisation must name;
   - the patch policy (latest 8.5 patch, labelled as two-point evidence);
   - the composer-source claim about the platform check. It is source-read only; say whether the plan treats it so.
6. **Build-readiness.** Is anything still missing that the Principal's plan approval, R3 risk acceptance or Build Authorisation would need? Name it precisely.

## 6 · Rules for the reviewer
- **Decide, approve and authorise nothing; write nothing.**
- A delta review may not re-open what RV-08 found sound, unless a change in Rev 1.2 – 1.4 affects it.

## 7 · Output
1. Activation, commission and independence checks.
2. Sources, verified or source-declared.
3. The closure table.
4. New findings by severity.
5. Answers to questions 1–6.
6. Referrals.
7. A verdict: ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT. **A verdict is not a Build Authorisation.**
8. A completion declaration.

**Delivery:** to the Principal and to PDGE at the same time (D-612 (1)). PDGE files the report byte-exact and does not alter it.

**Traceability:** PBDIGIT-452 (with PBDIGIT-453 folded in); PBDIGIT-457, 458, 459; RV-20261214-08; D-606, D-608, D-609, D-610, D-612.

## Revision note (2026-12-14, before approval)
On the principal reviewer's advice, pasted by the Principal, and the Principal's rulings D-612 (1) and (2):
- the reporting line now goes to both the Principal and PDGE;
- the reviewer qualification states the P-1 resolution and the disclosure duty;
- the issue-time baseline is re-taken at issue.

The scope, the six questions, the closure checks and the review-only authority are unchanged.
