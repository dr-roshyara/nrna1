# Review commission RV-20261214-08 (issued): the PBDIGIT-452 plan, repairing CI for PHP 8.5 (R3)

**Status: APPROVED by the Principal, 2026-12-14.** The Principal's words: *"yes, approve and file the test-machine review"*. Issued by PDGE at HEAD `f1dbd5294`. Drafted on the Principal's instruction: *"draft the review instructions for the test-machine repair plan"*. **The Principal's approval is recorded above; the commission is valid.** The reviewer is started by the Principal directly.

```
Principal approval: APPROVED
Approved by: Principal
Date: 2026-12-14
Decision reference: the Principal's words in this PDGE session, "yes, approve and file the test-machine review"
Approval scope: RV-20261214-08 review commission only. No plan acceptance, risk acceptance or Build Authorisation; no change to CI, composer.json, package versions or the live server.
Status: ISSUED (filed a4a3e0c1f)
```

**Drafted by PDGE (Rule A).** PDGE is not an author of the plan. It recorded D-594 and D-606, which the plan relies on, so its framing is treated as non-independent.

## 1 · Why this review, in business terms
- CI ("the shared test machines") runs PHP 8.3 and 8.2, but the locked packages require at least 8.4.1. **So CI cannot pass, and nothing can be merged** (DEVELOPMENT-STATUS path 2.1).
- The accepted newsletter groundwork (C-1a, D-561; G-1b, D-553; O-1, D-554) waits behind it (path 2.2).
- The Principal chose **PHP 8.5** (D-606), which settles the plan's essential question Q-452-1.
- This plan is now **the single change that unblocks the most delivery** (FL-5 in the delivery-flow view).

## 2 · Classification and reviewer
- **Risk tier: R3** (the plan's classifier run; CI workflows are enforcement points). That means a full independent review (D-585), then the Principal's approval of the reviewed plan with explicit risk acceptance, then a Build Authorisation (D-579). The reviewer may challenge the tier, not lower it.
- **Reviewer:** PD-Reviewer (AST-023), **started by the Principal directly**. It reports to the Principal and is **read-only**.
- **Independence:**
  - The reviewer must not have authored or reviewed this plan.
  - It discloses the involvement of its starting session in other reviews running today (RV-20261214-04 … -07).
  - The subagent question (P-1 of RV-20261214-02) is stated, not resolved.
- **Author of the plan:** PD-Implementation-Engineer (Session A).

## 3 · Authority
- D-588 (2) (planning PBDIGIT-452); D-594 (the assessment); **D-606 (PHP 8.5; existing server; the Principal controls it; no other applications on it)**.
- D-579, D-581, D-585, D-586.
- **This commission authorises a review only.** It approves no plan, grants no Build Authorisation, and changes no workflow, `composer.json` or lock file.

## 4 · Subject and inputs (SHA-256, re-taken at issue `f1dbd5294`; unchanged since drafting)

| # | Artefact | Commit | SHA-256 |
|---|---|---|---|
| S1 | **Subject:** `docs/plans/20261214-0801-pbdigit452-ci-php-version-alignment-plan.md`, Rev 1.1 | `d98bf6045` | `fa072e32e361a4186b301b744cef09459a10d0c7c820be38fed2460b4931fb78` |
| I1 | `docs/publicdigit/backlog/PBDIGIT-452-architecture-suite-php-version-vs-ci.md` | — | `d753042d93e69cf5…` |
| I2 | `docs/publicdigit/backlog/PBDIGIT-453-merge-gate-deptrac-path.md` | — | `ca953c65a933fdc2…` |
| I3 | the decision register (D-561, D-553, D-554, D-588, D-594, D-606) | — | `b0739168f4fbe7d36188c1844b2ad3031f2f6201697ef5960a79d93eccb165fb` |

**Baseline files:**

| File | SHA-256 |
|---|---|
| `composer.json` | `5d5229d66d1dc043…` |
| `composer.lock` | `247a731384f39ede…` |
| `.github/workflows/greenfield-merge-gate.yml` | `d09e5a9647ef4bf2…` |
| `architecture-ratchet.yml` | `054f53b6128c26f3…` |
| `greenfield-quality-tier.yml` | `f6961f84313530ed…` |
| `frontend-quality.yml` | `8849a64b63f724a8…` |
| `knowledge-lint.yml` | `02cc53a16262fc0d…` |
| `role-permission-verification.yml` | `1bb0405da533bd1c…` |
| `membership-architecture.yml` | `f6e01e56fa8a92df…` |
| `regression-detector.yml` | `580c642c9e9ca0db…` |

**Note to the reviewer:** the plan was written while the version was open. **Its §12.4 says §4 – §6 apply unchanged if the Principal selects 8.5.** D-606 selected 8.5, so §4 – §6 are the operative plan. Variant "4 + 2" (8.4) is no longer relevant except as a rejected alternative.

## 5 · Scope
- **In scope:** the whole plan; its allowlist (§4), acceptance criteria AC-1 … AC-6 (§5), test-first plan (§6), evidence (§7), risks (§8) and questions (§10).
- **Out of scope:**
  - running CI or any state-changing command;
  - the live server's upgrade (an operations act by the Principal, D-606);
  - the merges of C-1a, G-1b and O-1 themselves (path 2.2, separate acts).

## 6 · Questions
**A. The fix itself**
1. **Does the plan repair CI completely?**
   - Does every workflow that sets up PHP move to 8.5 (AC-2)?
   - Does any workflow, job or script still pin 8.2 or 8.3?
   - Do the locked packages' constraints all accept 8.5.0 (AC-1)?
   - Does no package version change (AC-5)?
2. **Floor `^8.5`:** is raising `composer.json` from `^8.3` to `^8.5` consistent with D-606? What does it break for developers or deployment, given that the existing live server must be upgraded first (D-606) and its current PHP is not yet known (H-2)?
3. **The merge gate's environment** (`pcre.jit=0`, `de_DE.UTF-8`; AC-3):
   - Is each change justified by evidence?
   - Is it compatible with the merge gate's frozen "stable interface"? This is Q-452-2, which the plan sends to the reviewer.
4. **AC-4, the version guard:** does a test that fails clearly when the runtime's minor version differs from the floor help or harm? Could it block developers on 8.5.x patch releases?
5. **AC-6:** is "795/795 on 8.5 in a container, or on the branch" a sufficient and reproducible proof that the C-1a scan passes once merged?

**B. Test-first and evidence**

6. **Is every acceptance criterion backed by a test or check written to fail first (RED) on the current base?** Are the CI changes verified by an actual CI run before acceptance, and is that evidence specified?
7. **Is there a negative test:** a deliberately wrong version that must fail?

**C. Risk, scope and governance**

8. **The allowlist (§4):** is it complete and minimal? Does the plan touch anything outside it?
9. **Q-452-3, folding PBDIGIT-453** (the merge gate calls a removed Deptrac path): is a one-line fix in the same slice sound, or does it widen the risk? **The Principal decides; the reviewer assesses.**
10. **Q-452-4:** is "PD-Architect's confirmation of design coverage (D-581 (3)) is not applicable" right for a slice with no domain design?
11. **Shared-configuration governance:** CI workflows are shared across all lanes. Is that recognised, and is the change routed to the Principal's approval, consistent with D-603 (1)?
12. **Risks (§8):** are the risks complete, including rollback if 8.5 breaks a lane? Are any over-claimed?
13. **Open questions:** list each, with its owner and what it blocks. This includes Q-452-2, Q-452-3, Q-452-4, H-2 and H-5.

## 7 · Rules for the reviewer
- **The builder's recommendations are not decisions;** D-606 is.
- **Decide, approve and authorise nothing; write nothing.**
- Verify claims against the baseline files. Read further only to test a claim, and say so.

## 8 · Output
1. An activation check, a commission check and an independence declaration.
2. The sources with fingerprints, marked verified or source-declared.
3. Findings by severity, each with evidence (file:line), impact, the correction and its author, and the closure check.
4. Answers to questions 1–13.
5. Referrals to the Principal.
6. A verdict: ACCEPT · ACCEPT WITH FINDINGS · REVISE AND RESUBMIT · NO VERDICT. **A verdict is not a Build Authorisation.**
7. A completion declaration.

**Delivery:** to the Principal directly, filed from the reviewer's byte-exact original.

**Traceability:** PBDIGIT-452, PBDIGIT-453; D-553, D-554, D-561, D-579, D-581, D-585, D-586, D-588, D-594, D-603 (1), D-606.

## Amendment 1 (2026-12-14, before the reviewer started; on the principal reviewer's recommendation, pasted by the Principal)
1. **The approval block** above was added. Nothing else in the authority changes.
2. **Q-452-3 and Q-452-4 are assessed, not decided.** The builder's recommendations, to fold PBDIGIT-453 in and to treat PD-Architect's confirmation as not applicable, are proposals. **They are not approved exemptions.** The reviewer assesses whether combining the fix keeps the scope controlled, and whether design confirmation is genuinely inapplicable. The Principal decides afterwards.
3. **New question 14:** does the plan make sure that **no first release of this code can happen before the existing live server runs PHP 8.5** (D-606)? This covers deployment notes, release checks and the effect of the `^8.5` floor on deployment. Name any path by which a release could reach a server below 8.5.
