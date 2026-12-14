# Plan: PD-Architect revises three designs after their independent reviews (person record, calendar, MEM-07 part 1)

**Author:** PD-Architect (AST-024). **Date:** 2026-12-14 10:59. **Status:** DONE (three revisions committed; re-reviews and rulings with PDGE and the Principal). Written before the work.
**Instruction:** PDGE's relay: *"You may start your revisions. Design work only."* Questions that need a Principal decision are listed with options and a recommendation, **never settled in the design**. Standing instruction (the Principal): *"alwayse save the report and commit"*.
**Risk tier:** design documents only (R0 for these paths). The designs themselves name the product paths and tiers their slices would touch.
**Engineering briefing:** skipped. Design-only work; EKS-85 is suspended for Session A, and these contexts have no package.

## Order (PDGE's suggestion, kept)
1. **PBDIGIT-454 person record**, against RV-20261214-06 (d518e934…5d99): 1 CRITICAL, 4 MAJOR, 2 MODERATE, 3 MINOR; RF-1 … RF-5.
2. **PL-13 calendar**, against RV-20261214-05 (5273f708…1571): 4 MAJOR and others.
3. **MEM-07 part 1**, against RV-20261214-03 (2bd8ca88…f3c9): N-01 MAJOR (depends on 1), N-02 and N-03 MODERATE, N-04 … N-07 MINOR.

**Why this order:** MEM-07's N-01 cites the person-record outcome. The calendar is independent, and its date rule feeds MEM-07's N-05.

## Method, for each design
1. **Verify** the reviewer's code and register claims myself before accepting them. A disagreement is written first, with evidence.
2. **Write acceptance checks first and run them RED:** every finding has a disposition row; every Principal question is listed with options and a recommendation; nothing is settled; the hash of the earlier revision is cited.
3. Write the revision as a **new file**, so the reviewed revision stays byte-exact for the review trail. Then run the checks GREEN.
4. Commit only that file (plus this plan when it changes) by explicit path. Send PDGE the commit and hash.

## Verified so far (person record)
- F-01: `PostgresClaims::redeemOnce` refuses a second binding (`PersonAlreadyBound`, INV-BND-2). `identity_bindings` has `UNIQUE (organisation_id, person_id)` and an immutability trigger. **Confirmed.**
- F-02: `identity_bindings.claim_id` is NOT NULL; the migration header says "WRITTEN only by redemption"; redemption writes a `ClaimRedeemed` event and an audit row; I-TDD-02 has INV-BND-3 and INV-ID-4. **Confirmed.**
- F-03: `identity_issued_references` holds (ref, organisation, entry, issued_at) and **no provenance**. **Confirmed.**
- F-04: `PlatformContext` is a closed enum with one case, and its docblock says "adding a context is a decision". **Confirmed.**
- F-05: E1's rationale ("a second way to become known", "a person Identity already knows") and the decisions record ("the invitation path does not exist … may not appear in R1 by accident") are as quoted. **Confirmed.**
- F-09: D-392 (10) reads "no alternative identity-matching mechanism is created". **Confirmed.**

## Task checklist
- [x] 1a person-record checks RED · 1b Rev 1.1 written (recommendation changed to B′) · 1c GREEN · 1d commit and send to PDGE
- [x] 2a calendar: verified · checks RED · Rev 1.1 (Q-CAL-3 by use; Q-CAL-5, 6, 7 new) · GREEN · commit and send to PDGE
- [x] 3a MEM-07: verified · checks RED · Rev 2.4 (N-01 … N-07, D-614, R-M1, B-5) · GREEN · commit and send to PDGE
- [x] Session log; final report to the Principal

## Risks
- **The person-record recommendation may change under the review's evidence** (F-01 and F-03 weaken Option A). It must be stated plainly as a changed recommendation, with its reason, not slipped in.
- MEM-07 Rev 2.4 must not settle R-M1, P-1 or P-2. They stay referrals.
