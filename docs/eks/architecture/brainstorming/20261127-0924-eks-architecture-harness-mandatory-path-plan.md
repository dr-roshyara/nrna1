# Plan — EKS Development Path Enforcement and Architectural Governance Evolution

| Field | Value |
|---|---|
| **Type** | Engineering plan (EP-01) · **rev 3** (2026-11-27, evening): synchronised with what was actually delivered and learned |
| **Status** | Increments 0–2 delivered and corrected; increment 3 replaced by **two real pilots**. **Further EKS increments are DEFERRED** (portfolio review, §9). Increment 4 (blocking) **NOT AUTHORISED** |
| **Author** | AI (senior DDD architect / requirements engineer). `authority: generated`; never authoritative without human review. |
| **Sources** | [`20261127_0921_architecture_rules.md`](20261127_0921_architecture_rules.md) (97 lessons, AI summary) · [`20261127_0920_how_to_implement_architeture_rules_as_standard.md`](20261127_0920_how_to_implement_architeture_rules_as_standard.md) (AEH proposal) · the book itself (Principal's copy, consulted for 10 chapters) |
| **Reviews** | EKS-57 [`…0934…independent-review.md`](20261127-0934-eks-mandatory-path-plan-independent-review.md) (X-1…X-6) · EKS-66 [`…1030…independent-audit.md`](20261127-1030-eks-58-59-independent-audit.md) · EKS-70 [`…1120…fresh-review-pilot-readiness.md`](20261127-1120-eks-58-59-fresh-review-pilot-readiness.md) |
| **Backlog** | `docs/knowledgeos/backlog/EKS-57` … `EKS-72` |
| **Placement** | **PENDING** (`doc-placement.php` exit 2, cross-product research). Kept here on the Principal's instruction |

---

## 1. Objective (rev 3 wording)

Make the engineering path **mandatory and proportionate** for every PublicDigit change, so that the **real problem is found before a change is called done**, without building a second governance system and without the path competing with product work.

**What "mandatory" means today, honestly:**

| Level | What enforces it | Status |
|---|---|---|
| **1. Practice** | The Principal approves every change under the **one-approval model** (guide `engineering_path/04`): `classify` → EP-01 plan per tier → test-first → evidence → commit | **in use** (pilots 1 and 2) |
| 2. Advisory automation | CI warn-only `check` (EKS-60/61) | **deferred** (§9) |
| 3. Blocking enforcement | CI/pre-push gate with verified approval (EKS-64) | **blocked**: trusted approval (EKS-62), workflow-state boundary (EKS-63), D-2, ARB text (EKS-65) |

**Lesson behind this wording (pilots and portfolio review):** the path is valuable for doing a change *right*; it does **not** choose the *right change*. That choice belongs to the Principal, informed by the Architecture-for-Flow maps and the strategic portfolio review.

## 2. Two problems, kept apart (unchanged from rev 2)

| | Problem A: architectural **reasoning** | Problem B: development **governance** |
|---|---|---|
| Delivered as | principle registry (reference only); review questions | classifier, calibration check, EP-01 plans, one-approval model |
| **Claim boundary** | **Never claims enforcement.** The 97 lessons inform judgment; they are **not a compliance checklist** (Principal, 2026-11-27) | **Proves file-location and record-format facts only.** Never proves good design, honest authorship or genuine approval |

## 3. What changed since rev 2 (each change is evidenced)

1. **EKS/PKS boundary (EKS-71; ruling R-101).** EKS is **product-independent**. PublicDigit's risk rules, calibration evidence and principle mapping moved to **`pks/engineering-path/`**. EKS ships no product data and refuses to classify without it (exit 2). The boundary is guarded by tests; the suite passes outside this repository.
2. **Audits changed the registry's standing.** The 97-lesson registry **overstated control**: "covered" really meant "a related file exists", and its rationales came from an AI summary rather than the book. Output now says *STRUCTURALLY VALID* and *home exists*. **Decision: keep it as a reference index; do not extend it** (EKS-67 remodel deferred).
3. **The calibration check replaced real-path tests.** `rules check` verifies PKS's calibration (**74/74**) and that every pinned path exists. Its first run found **5 pinned paths that never existed**.
4. **Pilots replaced the CI pilot (increment 3).** Two real changes used the path end to end:
   - **PBDIGIT-396 F-2** (`23fe25383`, frontend, voting);
   - **PBDIGIT-384** (`61e4de59b`, backend, Membership).
5. **Calibration from the pilots (EKS-72):**
   - the one-approval model is the standard working practice;
   - quieter R2/R3 guidance;
   - the **live frontend ballot is R2**.
6. **npm entry points** (product-owned): `engineering-path:classify` / `:rules-check` / `:principles`.

## 4. Scope (rev 3)

**Delivered:** EKS-57, 58, 59, 66, 70, 71, 72 (and the npm entry points).

**Deferred:**
- EKS-60 change contract; EKS-61 CI pilot;
- EKS-67 registry remodel; EKS-68 observer scope;
- the remainder of EKS-69 (tier-rule review beyond what EKS-71/72 delivered).

**Blocked:** EKS-62 trust · EKS-63 workflow-state · EKS-64 blocking · EKS-65 standards text.

**Not to start:** new hooks, new standards, new frameworks, reviewer agents.

## 5. Design decisions (rev 2 kept; rev 3 status)

| # | Decision | Rev 3 status |
|---|---|---|
| DD-1 | Hexagonal Python package `scripts/knowledgeos/governance/engineering_path/` | **delivered**; product-independent (EKS-71) |
| DD-2 | PHP EKS tools consumed through adapters, never rewritten | holds (none consumed) |
| DD-3…DD-6 | Change contract (front-matter, four scope dimensions, rationale structure, "declared, unverified") | **deferred** with EKS-60. **In practice the EP-01 plan serves as the contract** (pilots 1 and 2) |
| DD-7 | Config-driven risk tiers, highest wins | **delivered**; the rules live in **`pks/engineering-path/risk_rules.yaml`** (R-101), not in EKS |
| DD-8, DD-9 | CI → pre-push → skill; switch `EKS_PATH_ENFORCE` | **deferred** (no `check` command yet) |
| DD-10 | Deterministic metrics only | **superseded** by the flow indicators in §8 |
| DD-11 | The 97 lessons live once | **delivered**, in `pks/engineering-path/principles.yaml` (product mapping) |
| **DD-12** (new) | **EKS never names a product**; products supply `--rules` / `--registry`; npm scripts are the product's entry point | **delivered** (EKS-71) |
| **DD-13** (new) | **Calibration is product evidence, not EKS tests** (`rules check`) | **delivered** (EKS-71) |

## 6. Risk tiers (summary; the rules are PKS data)

| Tier | Meaning | What the developer does |
|---|---|---|
| R0 | docs, ordinary tests | nothing extra |
| R1 | local production change | EP-01-Light |
| R2 | domain/application layers, ports, migrations, routes, config, architecture tests, **tests guarding voting/codes/eligibility/security/tenancy**, **the live frontend ballot** | EP-01 plan, test-first |
| R3 | legacy vote casting/codes/results, voter eligibility, voting and tenancy middleware, anonymity tests, auth/policies, CI, the rule file itself | EP-01 plan + **human approval** |

## 7. Requirements and traceability (rev 3 status)

| REQ | Requirement | Status |
|---|---|---|
| REQ-01/02 | Registry: 97 rows; validator rejects malformed data | **done**; standing reduced to *reference* (§3.2) |
| REQ-03 | Path classification, highest wins, reasons per path | **done**; calibrated (EKS-71/72) |
| REQ-04 | Task class (8 values) | defined; **no consumer** yet |
| REQ-05…08 | Contract validator, file-scope reconciliation, `check` | **deferred** (EKS-60/61) |
| REQ-09 | `report` per commit | **deferred**; §8 indicators come from git and plans |
| REQ-10 | CI warn-only | **deferred** |
| REQ-11 | Procedure guidance | **delivered as guide `engineering_path/04`** (no skill needed so far) |
| **REQ-12** (new) | EKS ships no product data; product supplies it | **done** (EKS-71) |
| **REQ-13** (new) | Calibration evidence checked against real, existing paths | **done** (74/74) |
| **REQ-14** (new) | Output never overstates (*STRUCTURALLY VALID*, *home exists*, no contract claims) | **done** (EKS-71/72) |

## 8. Evidence: what the path delivered (two pilots)

| Indicator | Pilot 1: PBDIGIT-396 F-2 | Pilot 2: PBDIGIT-384 |
|---|---|---|
| Risk tier | R2 | R2 |
| **Problems found before "done"** | 3 (Skip can be disabled; the real Skip label; the test rendered bare keys) | 2 (a second, deeper root cause; two weak assertions of our own) |
| Late fixes after commit | 0 so far | 0 so far |
| Principal round-trips | several | 1 approval + 1 justified stop |
| Change size | 5 files + records | 2 files + records |
| Agent implementation time | ≈ 2½ min | ≈ 12 min including the stop |
| Follow-on work recorded, not absorbed | Nepali review | **PBDIGIT-415**, investigated (`afdfebfcc`) |

**Proposed indicators for future changes** (no new tooling; from plans and git): problems found before done · fixes after commit · approval round-trips · files and contexts touched · lead time from story to commit.

## 9. Increments and progress

| Inc | Story | Status |
|---|---|---|
| 0 | EKS-57 review, rev 2, backlog | ✅ 2026-11-27 |
| 1 | EKS-58 principle registry | ✅, then audited (EKS-66, EKS-70); remodel **deferred** (EKS-67) |
| 2 | EKS-59 classifier | ✅; corrected and calibrated (EKS-71, EKS-72) |
| 2b | EKS-71 boundary + R-101 + npm entry points | ✅ (`9d284b213`, `4b728d25b`) |
| 3 | ~~EKS-61 warn-only CI pilot~~ → **two real pilots** | ✅ (`23fe25383`, `61e4de59b`) |
| 3b | EKS-72 adjustments from the pilots | ✅ (`322ba6780`) |
| — | EKS-60 contract · EKS-61 CI | **DEFERRED** (portfolio review) |
| 4 | EKS-64 blocking | ⛔ blocked (EKS-62, EKS-63, D-2, EKS-65) |

**Why EKS-60/61 are deferred, not cancelled.** The strategic portfolio review (2026-11-27) found that PublicDigit's constraint is **decision and acceptance throughput**, not engineering tooling. Today's EKS work consumed about 15 Principal review rounds in the same queue as product decisions. The pilots showed that the EP-01 plan already does the contract's job. **Re-open them only when evidence shows a change slipped through without the path** (a late fix, or a scope violation found after commit).

## 10. Risks (rev 3)

| Risk | Status / mitigation |
|---|---|
| **EKS work competes with product decisions for the Principal's attention** | **Observed.** Mitigation: no new EKS increment; the path is used on product work only |
| Path rules mis-tier changes | calibration 74/74; human raise or downgrade; new rules only from pilot evidence |
| Output read as authorisation or control | fixed wording; tests (REQ-14) |
| Registry read as a compliance checklist | reference only; no extension (§3.2) |
| Coordination between concurrent AI sessions (ID collision, shared files) | **Observed.** Handled by practice: claim IDs by committing the backlog stub; never commit another session's uncommitted lines |
| Python or `python3` missing on Windows | PKS README: run the long form with `python` or `py` |

## 11. Open questions

- **OQ-3 / EKS-62** trust channel · **OQ-4 / EKS-63** workflow-state boundary: blocked, not pursued now.
- **OQ-5** placement root for `docs/eks/` (still PENDING) · **OQ-7** move this plan to `docs/plans/`?
- **OQ-8** (new): adopt the proposed one-line *"serves journey / map component"* in EP-01 plans, linking delivery to the Architecture-for-Flow maps? (A proposal from the portfolio review; **not decided**.)

## 12. Next step

**No EKS increment is next.** The path is ready for advisory use and is now applied **to product work chosen by the Principal**. Per the portfolio review:
1. **The Principal decides DB-4** (name the pilot organisation; the brief exists) and **answers whether legacy elections are live**.
2. The next product change runs through the path (classify → EP-01 → test-first → evidence → commit) and records the §8 indicators.
3. **Revisit this plan** after 2–3 further changes, or earlier if a late fix or a scope violation shows the path missed something.

## 13. Traceability

- Rev 1 (09:24, never committed): claims and verdicts in EKS-57 §3.
- Rev 2 (09:34): commit `a1c8e3039`.
- **Rev 3 (this):** synchronised after EKS-66 (`7fadb58ed`), EKS-70 (`a6015877b`), EKS-71 (`9d284b213`, `4b728d25b`), pilots (`23fe25383`, `61e4de59b`), EKS-72 (`322ba6780`), PBDIGIT-415 (`afdfebfcc`) and the portfolio review (2026-11-27, not saved as a file; read-only).
