# Self-review: PublicDigit Principal DDD Architecture, Revision 1 (2026-11-17)

**Status:** SELF-REVIEW by the author (Session B, Claude). **Not independent.** The independent review is GPT-6's.
**Document reviewed:** `docs/publicdigit/architecture/publicdigit-principal-ddd-architecture-revision-1.md`
**Code state:** branch `election-flow-updated` @ `17d788796`. No code, test, route, schema or screen was changed.

## 1. Sources reviewed

**Brainstorming (all 12 distinct files read in full, 2026-11-17):** S0 … S11 as listed in the architecture document §3.1:
- `20261103_0700_basic_architecture_platform_structure.md`
- `20261117_0241_membership_organisation_decision_log_part1.md`
- `20261117_0915_configurable_membership_workflow.md`
- `20261117_0954_membership_organisation_decision_log_part2.md`
- `20261117_0957_independent_review_decision_log_parts1_2.md`
- `20261117_1003_principal_ddd_target_architecture_review.md`
- `20261117_1007_decisions_me001_me002_forum_visibility_notifications.md`
- `20261117_1007_member_experience_design.md`
- `20261117_1010_membership_fees_financial_overview.md`
- `20261117_1026_finance_bounded_context_proposal.md`
- `20261117_1027_recommendation_complete_baseline_before_implementation.md`
- `20261117_1028_principal_ddd_architecture_business_rules_baseline_rev1.md`

The two `*_DUPLICATE.md` files were compared byte-wise with their originals and not used. **No brainstorming file was modified in this assignment.** (They had been renamed earlier the same day, on the Principal's direct instruction, in commit `c5bb1d72c`; content unchanged.)

**Authoritative records read:**
- the decision record `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`: the rows D-1a, D-2, D-3, D-5, D-50 … D-58, D-73, D-75, D-79, D-80, D-100 … D-103, D-106, D-113, D-114, D-132, D-142, D-144 … D-161, D-163, D-164, D-167, D-168, D-172, D-173, D-194, D-196, D-203 … D-205, D-207, D-209 … D-211, D-213, D-239, D-246, D-248, D-257, D-259 … D-275 (row text, read on 2026-11-17);
- `docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline-rev3.md` §1 – §9 (itself PROPOSED; used only as a consolidation of the record);
- `docs/publicdigit/reviews/2026-11-10-newsletter-and-forum-design-minimum-package.md` §3 – §5 (the D-158 design);
- BR-5 in `docs/architecture/design/Round35C_Event_Flow_Analysis.md:480` and `Round35D_Context_Choreography.md:563`;
- code presence only: `app/Contexts/Finance/Events/FeePaidProjection.php`, `app/Contexts/Membership/{Application,Domain}/` (legacy application use cases and a `Fee` folder exist).

## 2. What was consolidated
- The 64 MBR rules, ME-001, ME-002, the financial overview, the Finance scope and the target-architecture proposal into one document with labels [RAT] / [AGR] / [PRO] / [OPEN] / [CONFLICT] / [LQ].
- The brainstorming's own review corrections (S4 Findings 1 – 5, S5 §14) were **adopted**: placement is Organisation's; draft is pre-submission; acting responsibility is formal; register ≠ directory; authority substitution ≠ migration; the card stays in Membership.
- **Reused instead of reinvented:** the accepted forum and newsletter design (D-158), K-4 / K-7 contracts, the D-161 standing rule, the push contract (D-257), the Organisation calendar port (D-239).

## 3. Contradictions identified (C-1 … C-7, detail in the document §26.1)

| # | Brainstorming | Record | Severity |
|---|---|---|---|
| C-1 | MBR-013, MBR-047 … 049: higher committee assumes responsibility automatically | **D-167 removed precisely this default from D-145** | **high**: an agreed rule contradicts a later ratified amendment |
| C-2 | MBR-044: automatic placement, no separate placement approval | D-172, D-154 (2), D-114 | medium: valid only if the admitting designation includes placement |
| C-3 | ME-002: every message notifies by default | D-158 design row "members who opted in"; D-151 [LQ] | medium (legal) |
| C-4 | S11 contract rows Organisation → Membership, Membership → Forum | D-210 §4 direction rules | medium: would create forbidden reads |
| C-5 | Audit as a context; Forum / Newsletter names | BDR-09; D-173 names | low |
| C-6 | Finance scope "agreed", Phase 1 first | D-173 Finance [DEF]; D-163; D-266 order | medium: scope change not recorded |
| C-7 | "geography-based platform" | D-80, D-147, D-100 | low (wording) |

**Also found in the assignment prompt itself** (not in the brainstorming): its one-line summaries of D-114 ("placement is an individual organisational act"), D-149 and D-196 differ from the record. The record's own text was used (document §4). D-114 is the root-unit default; the individual-act rule is D-79 / D-147 / D-154.

## 4. Decisions preserved
Every row of the document §4. In particular: D-142, D-144, D-149, D-167, D-172, D-114, D-79, D-80, D-101 – D-103, D-196, D-205 / D-270, D-210 §4 direction rules, D-150 – D-153, D-161, D-168, D-158, D-163, D-132, D-164, D-173, D-211, D-246 – D-275, D-266 / D-269, D-267, BR-5, P-14.

## 5. Proposals that remain unapproved
A-1 (procedure split Membership / Governance), A-2 (`ActingResponsibility` by rule or designation), A-3 (process-manager owner and a `PlaceMember` port), A-4 (transfer request in Organisation), A-5 (notifications in Communication via `NotificationRequest`), A-6 (no Finance → Membership UI dependency), A-8 (held future placements), A-9 (record [AGR] rules as D-numbers); new act kinds (§12.2); Finance phase-1 concepts (§13.2); member navigation (§16).

## 6. Business questions still open
B-1 … B-7, N-1, N-2, F-1 … F-7, X-3 (document §24). The most consequential: **N-2** (e-mail default), **F-2 / F-3** (who adopts fees; person vs unit obligations), **B-2** (fixed stages vs the organisation's rules), **B-5** (directory fields and opt-in).

## 7. Architecture risks for Principal review
1. **C-1 first.** If D-167 stands, the "higher committee" experience must be built as an adoptable rule, not a platform behaviour. Building it otherwise creates invented authority. That is the defect D-167 was made to prevent.
2. **R-3 special-category data.** In a party, membership, applications, directory and dues payments reveal political opinion (GDPR Art. 9). The directory and e-mail notifications need counsel before design is finalised.
3. **R-8 BR-5 scope.** BR-5 comes from the voting-era Round 35C and is self-scoped. The PublicDigit C1 contract is already an event stream consumed by Organisation. A one-line Principal clarification would keep integration styles consistent.
4. **A-3 vs D-207.** D-207 says "no new Membership → Organisation contract" (for applicants). A `PlaceMember` port for the process manager is a new contract and needs an explicit decision.
5. **R-7 legacy code.** Legacy application and fee code exists. Without a freeze decision it may be extended as if it were the target model.

## 8. Self-assessment against the assignment's critical questions
- **Capability per choice:** stated per section.
- **One owner per fact:** checked in §6 and §8. **No duplication remains**, except the open legacy fee and application code (X-8).
- **Explicit relationships:** §19 lists 15 contracts, with 2 brainstorming rows rejected or rerouted.
- **Hidden coupling:** the process manager (A-3) and the notification audience (computed through K-4, not through Membership) were the two candidates; both are made explicit.
- **Authority:** never from hierarchy, configuration or role names.
- **Effective dates:** §22. Open: O-1 / A-8.
- **Transactions:** single-context transactions; outbox for cross-context messages; process manager for admission.

**Weaknesses of this self-review:**
- It is by the author.
- The diagrams were checked for Mermaid-breaking characters but **not rendered** (no Mermaid CLI is installed locally).
- The Google sign-in takeover blocker's current status was **not verified**.
- The legacy code was inspected by presence only, not by behaviour.
- Rows D-12, D-104 and D-202 were cited from the strategic baseline, not re-read in the record.

## 9. Confirmation
No implementation was performed. No backlog story was created or closed. No ratified record was modified. Nothing was committed in this assignment (staging list proposed to the Principal).
