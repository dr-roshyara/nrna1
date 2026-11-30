# EKS S2.3: Membership pilot Knowledge Package (DRAFT VALIDATION INSTANCE, revision 3.6)

> **DRAFT VALIDATION INSTANCE. NOT AUTHORITATIVE. NOT PKS.**
> - Prepared by the EKS investigation (EKS-80) to test Knowledge Package contract v1 (`20261127-2130-eks-s2-pks-assessment-and-knowledge-package-contract-v1.md` §2).
> - It creates no decision and no authority; every item points to its source, which wins on any difference.
> - Nothing reads this file.
> - **Intended disposition after validation (defined, not executed):** see story EKS-80, "Recorded contract decisions". It is never moved into `pks/` or `docs/knowledge/portal/packages/` as is.

## Current state (revision 3.6, 2026-11-30)

- **Revision 3.2 (from 3.1):**
  - applied the Principal's rulings of 2026-11-27: **C-1 (b) accepted with qualification**, so **D-25 is critical**; **K-1 stays unresolved** and is surfaced;
  - applied the author's coverage check, which made **D-111 and D-210 critical**.
- **Revision 3.3 (from 3.2):** corrects the fresh review of 3.2 (section "Review of revision 3.2"):
  - K-1's evidence is completed;
  - authority now uses the record's own provenance labels per item, with D-25 'as reported' and D-75 'ARB';
  - **D-289 is critical** (its migration lock may still stand);
  - residuals R-1 … R-4 are listed;
  - wording corrections on D-75, D-143, D-160 and D-331.
- **Revision 3.4 (from 3.3):** corrects the final evidence review of 3.3 (section "Review of revision 3.3"):
  - K-1 evidence completed with D-94, D-173, D-214 and line 960;
  - the label definitions differ by section, and are now quoted per section (D-25 'as reported', line 473);
  - D-143 is marked WD;
  - D-383 is recorded against D-160;
  - D-289's D-288 evidence is added, with its applicability marked [INFERRED];
  - G-6 context added;
  - residuals R-5 … R-8 added, and the list declared non-exhaustive;
  - D-331's wording on where the line was read is corrected;
  - R-a kinds are named;
  - gaps are mapped to the DEC-1 §7.5 types.
- **Revision 3.5 (from 3.4):** the Principal's narrow closure correction after the final read-only review of 3.4 (section "Review of revision 3.4"):
  - **M-2:** G-6 and D-162 now distinguish "not recorded in the decision record" from the plan's declaration;
  - **M-3:** D-164's ARB label is recorded;
  - **M-6:** review tally corrected;
  - **M-9:** D-75's non-disclosure coverage stated as partial;
  - **N-1:** D-289 clause (2) is residual R-9;
  - **N-2:** D-383's Guard is added to R-5.
  - **No change to the critical set, the clauses, the fields or the rule.**
- **Revision 3.6 (from 3.5; EKS-110, 2026-11-30; Principal's choice of clauses, 2026-11-30):**
  - **D-210** gains a third clause: the direction rule *"Communication and Deliberation never read Membership: they receive standing through Organisation (CR-02 :37)."*, quoted from the text D-210 accepts (M-TDD-01 rev 4, line 77 at `99dad696b`), with its own `source`. Clauses (3) and (6) are kept. Its `selection_basis` states each source's status as the source states it.
  - Motivation: in EKS-108, the briefing delivered D-210 but not the rule that decided the task.
  - This clause was added **by hand**, not by the generator script (whose assertions cover the decision record only). It is verified by EKS-110's verbatim check against git, which now runs on every briefing and checks **all** clauses.
  - No change to the critical set, the other clauses, the other fields or the rule.
  - Corrected in EKS-110 correction round 1 (review F-2): the heading "Direction rules [ACC]" is at line **75**, not 76.
- **Result:** **16 of 16 critical; 35 clauses; 573 words of extract** (whitespace-separated; 560 in 3.5). By reference only: none.
- **This count is a result of the rule applied to this source, not a measurement of the rule alone** (F-1, G-7; see the sensitivity comparison). Every decision on a pre-selected list being critical is a signal about the list and the source's missing status, not evidence that R-c selects nothing out.
- **Reviews:**
  - revision 3.2 was reviewed fresh (inconsistent, narrowly: 2 high, 3 medium, 5 low, 1 note), corrected in 3.3;
  - revision 3.3 was reviewed fresh as the final evidence review (**consistent with notes**: 3 medium, 9 low, 1 note), corrected in 3.4;
  - revision 3.4 was reviewed fresh and read-only as the Principal's decision-quality review (advisory: **accept with conditions**), corrected narrowly in **3.5**.
  - **3.5's corrections received a focused correction verification by the author** (each changed passage checked against its source; script re-run). They were **not** re-reviewed by a fresh-context reviewer, and no review was human.
- Earlier revisions and their reviews are kept below as **history**.

**How it was built:**
- **Decision list:** unchanged, 16 decisions (G-7).
  - The EKS-73 Membership card's selection: D-25, D-101, D-103, D-160, D-164, D-219, D-284, D-289, D-331, D-75, D-111, D-143.
  - Its design acceptances: D-162, D-177, D-210.
  - D-413.
- **Labels:** a clause carries `label` only when its text begins with that label; otherwise the label is named in `selection_basis` (contract §2.3).
- **Generated by script** from the record at `4d165e7d9`. The script asserts every clause and label is a verbatim substring of its row; markdown bold is removed, and `<br>`, "- " and "•" are treated as separators. The script is evidence of form only, not of correctness of selection.
- **Who marked what:** "kind", "critical" and the clause selection are the package author's marking (Claude Code). They are **not authoritative**; the product confirms.

## Coverage and dependency examination (author, revision 3.2; corrected in 3.3)

**Method:** for every exclusion, and for every "by reference" or "conveyed by" statement inside a selection, check that the named carrier is **critical** and that its **delivered clauses** state the constraint, not merely something similar.

| Claim (revision 3.1) | Carrier delivered? | Finding | Change in 3.2 |
|---|---|---|---|
| D-25 excluded, conveyed by L1 lines 3 and 588 | L1: related, not coverage | fails the qualified C-1 (b) | **D-25 critical** |
| D-111 excluded, conveyed by D-164, D-101, D-103 | D-164 delivers physical separation; **no delivered clause states non-disclosure** ("No other organisation sees them") | similarity, not coverage | **D-111 critical** (2 clauses) |
| D-210 excluded, its gates "carried by D-162 and D-177" | D-162 and D-177 gate **other designs**; MI-1 … MI-14 delivered nowhere | similarity, not coverage | **D-210 critical** (2 clauses) |
| D-75: "no cross-organisation disclosure" conveyed by D-101 / D-164 | neither delivered it | was a gap | now conveyed by D-111 clause 2 |
| D-75: "names and contact details organisation-local" conveyed by D-101 (3.2) | D-101's delivered clauses do not name them | **3.3: wrong carrier** | partly conveyed by D-111 clause 1 and D-164 clause 2; residual R-1 |
| D-101 clause 1 (ownership) | now redundant with D-111 clause 1 | — | moved to reference; D-101 delivers its 2 Membership-specific clauses |
| D-143: "Member" conveyed by D-103 | D-103 critical, clause 1 delivered | holds | — |
| D-160: refusal sentence by reference | a choice, not coverage | **residual** | R-2 |
| D-219: cutover qualification and enforcement conditions by reference | a choice, not coverage | **residual** | R-3 |
| D-160: '(no data migration)' read without D-383 (outside the 16) | D-383 delivered nowhere | **residual (3.4)** | R-5; G-7 instance |
| D-210 (2): accepts D-208, D-209 (outside the 16) | D-209's gates delivered nowhere | **residual** | R-4; evidence for G-7 |
| D-289 excluded (3.2) | basis [INFERRED] and shown not to follow | **3.3: weak** | **D-289 critical** with its migration-lock clause |

**Result:**
- **No exclusions remain**, so no exclusion chain can exist.
- Every remaining "conveyed by" claim names a critical carrier whose delivered clause states the constraint, except where recorded as a residual.

**Residuals (binding content not delivered as extract; by reference only). The list is NON-EXHAUSTIVE: it names what the author and the reviews found.**
- **R-1:** D-75's "names and contact details organisation-local" and "no cross-organisation disclosure" (both only partly conveyed: by D-111 clause 1/2, D-164 clause 2 and D-75 clause 1).
- **R-2:** D-160's refusal sentence ("CR-01 C1/C2 are answered only from the ledger; for an organisation on the legacy store they are refused.").
- **R-3:** D-219's cutover qualification and its two enforcement conditions (provisioning; no legacy registry entry in release 1).
- **R-4:** D-209's gates (accepted by D-210 (2); D-209 is outside the package).
- **R-5:** D-383's clarification that bringing an existing register when joining is not the migration D-160 excludes, and its **Guard**: the route "must never be used to move a legacy PublicDigit organisation's data" (outside the package; G-7).
- **R-6:** D-331's "Allowed" line (security fixes, critical defect fixes, necessary maintenance).
- **R-7:** D-210 clause (4), the pre-launch conditions.
- **R-8:** D-288's signing authority ("the Human Arb Chief alone decides the later signing"), to which D-289 points.
- **R-9:** D-289 clause (2): "the migration file stays unchanged until a further decision" (the legacy fee-waiver migration, PBDIGIT-386).

The R-b cap and the pre-selected list produce these. S3 should observe whether they matter.

## Sensitivity to the source-status gap (F-1): hypothetical, NOT fact

| | As is (status unknown) | Hypothetical: the gates of D-162, D-177, D-210 recorded as satisfied, and D-289's lock recorded as no longer standing |
|---|---|---|
| Critical decisions | 16 of 16 | 12 of 16 |
| Clauses | 34 | 26 |
| Words | 560 | 465 |

- The hypothetical assumes evidence that does not exist; nothing in this package treats the gates as satisfied.
- **Two further source effects keep the ratio high:**
  - **the denominator is a pre-selected set:** the 16 were chosen as Membership-governing by the EKS-73 card (G-7), so a high critical ratio is expected and is not a compactness measure;
  - **K-1:** every marking assumes the rows can govern.
- **So 16 of 16 is not, by itself, a failure of R-c.** It is, however, a warning that on this source R-c cannot yet show its selectivity.

## Pilot as evidence (for the S2 judgement and S3 design)

| | Status |
|---|---|
| **Contract feasibility** | **demonstrated:** every element filled from real sources, generated reproducibly, auditable item by item |
| **Contract adequacy** | **NOT demonstrated:** whether this set is right, and whether the briefing improves agent work, is S3's question |
| **Source limitations** | F-1 / G-6 (no structured status), K-1 (authority not uniform), G-7 (pre-selected list), G-5 (legacy code outside `code_path`) |
| **Clause delivery** | at most three clauses; residuals R-1 … R-9 (non-exhaustive) |
| **Interpretation and application** | **presence is not interpretation.** In EKS-73, the card runs had D-331's "Not implied" text and still misread it (variance report :36; where they read it is not established). D-160 was cited 3 of 3 with the card but applied as framing 2 of 3 (:51-52; one run author-coded). The card held pointers, not these extracts |
| **Authority dependencies** | K-1 unresolved (Principal); D-25 'as reported' and provisional per D-106; D-111 a working direction; D-75 ARB |
| **S3 must control for** | F-1 (run or analyse both the as-is and the status-known sets); G-7 and residuals R-1 … R-9; the 'by this act' reading of D-162 and D-177; source reading versus extract consumption; coverage versus similarity; comparison arms (with and without the package); K-1; D-160 sufficiency; D-331 interpretation; F-2 (count tokens as a proxy, measure the effect on the plan); exclusion ≠ inapplicability |

```yaml
package: membership-governing-knowledge
knowledge_id: PKG-MEMBERSHIP-GOVERNING-PILOT
product: publicdigit
revision: '3.5'
status: draft-validation-instance (NOT authoritative)
scope:
  context: membership
  paths:
  - app/Contexts/Membership/**
  legacy_note: legacy Membership screens (D-331) and legacy routes (D-284) and App\Models\Member lie outside code_path; see gap G-5
owner: 'product (PublicDigit / the Principal); Option A: no named maintainer'
maintenance: EP-02 item (6) knowledge impact (proposed; v1.0 process remains authoritative)
reviewed_at_commit: 4d165e7d9
critical_rule: 'contract v1 §2.5: R-c applicability, R-a kinds (scope rule added), R-b up to three verbatim clauses; C-1 (b) accepted with qualification'
comparison_basis: the other decisions in this package, and the standing L1 instructions only where they explicitly and adequately convey the constraint (Principal ruling C-1 (b), 2026-11-27)
external_dependencies:
- text: .claude/CLAUDE.md
  assessed_at_commit: 4872c441d
  lines:
  - 3
  - 588
  used_by: 'D-25 (assessed: NOT adequate coverage; D-25 critical); D-210 clause (6) (assessed: adequate for the EP-01 requirement; the clause is kept for its no-authorisation statement)'
  reassessment_trigger: any change to .claude/CLAUDE.md lines carrying EP-01 or the evidence/authority separation (EP-02 item (6) knowledge impact)
criticality_depends_on:
  K-1: every critical marking assumes the row's recorded Principal act can govern; K-1 (header PROPOSED versus rows) is unresolved and is the Principal's. If K-1 is resolved against the rows, the critical set must be re-derived
  G-6: D-162, D-177 and D-210 are critical because their build gates' execution status is unknown, and D-289 because whether its migration lock still stands is unknown (F-1)
consumer_contract: 'contract v1 §2.4: rely on references resolving at reviewed_at_commit and verbatim extracts; do not assume completeness, currency after reviewed_at_commit, that an extract replaces its source, that an extract is interpreted correctly by being present, or that excluded decisions do not apply'
authoritative_sources:
  decision_record: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
  ratification_act: docs/publicdigit/reviews/2026-10-08-membership-architecture-ratification-act.md
  tactical_design_renew_suspend_restore: docs/publicdigit/reviews/2026-11-11-membership-kernel-renew-suspend-restore-design.md
  cr01_c1_c2_specification: docs/publicdigit/reviews/2026-11-10-membership-cr01-c1-c2-implementation-specification.md
  strategic_baseline: docs/publicdigit/architecture/publicdigit-strategic-ddd-baseline.md
  hexagonal_baseline: docs/publicdigit/architecture/publicdigit-hexagonal-ddd-baseline.md
decisions:
- id: D-25
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L491
  kind: authority rule
  applicability: governs changes to the ratified Membership architecture
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §9 status line (record line 473): ''PROPOSED discovery evidence, like the rest of this record. Working decisions only; none is ratified, none changes a ratified or frozen record, and none authorises implementation.''; Capacity / date provenance label: ''as reported'' (a decision that reached the recorder only through a pasted analysis, then endorsed by ''I accept the recommendation''; defined at record line 473; line 25 adds ''The Principal may correct any (as reported) item''). The legend''s [D] is not used in this row. Unresolved (conflict K-1); D-106 (record line 851) states ''Working decisions D-1 … D-30 … remain provisional''; this item''s authority is provisional by the record''s own words, and its criticality depends on K-1'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 491
    commit: 4d165e7d9
    capacity_date: as reported
  critical: true
  criticality_justification: 'Critical (Principal ruling on C-1 (b), 2026-11-27): the standing L1 instructions (.claude/CLAUDE.md, assessed at its last change 4872c441d) do not adequately convey this constraint. EP-01 (line 3) requires human approval of plans; it does not say that changes to the ratified Membership architecture need a Change Request approved by the Principal, and no L1 line says the Principal Reviewer is advisory (line 588 separates evidence, recommendation and authority, which is related, not coverage). Omission risks treating plan approval or a reviewer''s endorsement as authority to change the ratified architecture.'
  extract:
  - label: 'B-4:'
    text: 'B-4: the Principal approves Change Requests to the ratified Membership architecture; the Principal Reviewer is advisory.'
  selection_basis: the whole row (one sentence)
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-75
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L670
  kind: ownership rule
  applicability: Membership records refer to persons; membership end and suspension are Membership acts
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''direct'' (the Principal typed the answer; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1); the row begins ''ARB.'', the exception named in the §11 status line (''except where marked ARB'': rulings by the Principal as human ARB Chief); its act is cited in the row (`2026-11-09-identity-xd3-arb-act.md`, present at 4d165e7d9); D-94 (record line 794) states that the earlier ARB acts ''including D-67, D-72 to D-75, D-77'' ''stand as recorded'''
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 670
    commit: 4d165e7d9
    capacity_date: 'direct: "Yes I accept XD-3"'
  critical: true
  criticality_justification: 'Critical: omission risks a Membership change that resolves or links persons itself (by a global id, email or name) or merges membership end with access removal or deletion. No other selected decision states these.'
  extract:
  - text: a different opaque `PersonRef` per organisation, resolvable only by Identity
  - text: Person ≠ Account, no linking or takeover by matching email or name
  - text: membership end, access removal, suspension and deletion are separate acts
  selection_basis: 'three of the semicolon clauses of the sentence labelled ''XD-3 Identity act:'' (the label does not directly precede them), those binding Membership; the others: no cross-organisation disclosure is only partly conveyed by D-111 clause 2, which concerns organisation business data, not Identity''s Person; D-75 clause 1 (an opaque PersonRef per organisation) supplements it (residual R-1); names and contact details organisation-local: only partly conveyed, by D-111 clause 1 and D-164 clause 2 (''people records and profiles''), which do not name names or contact details (residual R-1); the canonical Person and C-1 to C-5 bind Identity'
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-101
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L831
  kind: ownership rule
  applicability: decides that Membership does not own the person profile or address
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''direct'' (the Principal typed the answer; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1)'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 831
    commit: 4d165e7d9
    capacity_date: 'direct, 2026-11-10: "B", the answer to the question "A, B or C?" (A adopt INV-AFF-1 as worded; B decide ownership now, mechanism later; C leave it open)'
  critical: true
  criticality_justification: 'Critical: omission risks storing names, contact details or addresses in Membership. The clause ''Membership does not own it'' is stated only here.'
  extract:
  - label: Settles address ownership
    text: 'Settles address ownership (previously a recommendation in the Geography baseline §2a and §C.2): the organisation-local person profile, within Organisation.'
  - text: Membership does not own it (staff and guests have addresses, V-54).
  selection_basis: 'the two sentences that settle the profile''s owner and exclude Membership. The first sentence (each organisation owns its affiliation records and its own record of each person) is delivered by reference: its ownership content is conveyed by D-111 clause 1 (critical). The sign-in discovery and INV-AFF-1 sentences bind Identity'
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-103
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L843
  kind: invariant
  applicability: defines Membership as the single source of membership truth
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''via paste, accepted'' (the Principal accepted a pasted review that recommended the option; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1)'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 843
    commit: 4d165e7d9
    capacity_date: 'via paste, accepted: coherence review 2026-11-10 decision B-2, option (a) "reflection", recommended in the Principal DDD Architect''s note of 2026-11-10 ("accept B-1, B-2 option A, B-3 and B-4"), accepted by the Principal ("I accept the recommendations written in the document")'
  critical: true
  criticality_justification: 'Critical: omission risks treating an Organisation affiliation capacity as establishing membership. This is the context''s central invariant.'
  extract:
  - text: The affiliation capacity "Member" reflects Membership's facts; it never establishes membership.
  - text: Whether, and since when, a person is a member is stated only by Membership (RAT), which Organisation consumes through the ratified CR-01 contract (C1 `MembershipCoverageResolved`, C2 `CoverageKnownAt`; D-73, D-77).
  selection_basis: the invariant plus the clause naming the published contract through which it is consumed
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-111
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L866
  kind: ownership rule
  applicability: organisational data ownership and non-disclosure, including membership records
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''via paste, accepted'' (the Principal accepted a pasted review that recommended the option; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1); its Capacity / date column calls it an ''accepted working architecture direction (WD)'''
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 866
    commit: 4d165e7d9
    capacity_date: 'via paste, accepted: Principal DDD Architect''s note of 2026-11-10 ("Agreed. This is now an accepted working architecture direction (WD)"; invariant "Single Platform Identity, Independent Organisational Data Ownership"), presented by the Principal; precisions (1)–(3) added by the recorder against XD-3 (RAT), the Membership act (RAT) and the open tenancy decision'
  critical: true
  criticality_justification: 'Critical (changed in revision 3.2 by the author''s coverage check): its non-disclosure constraint (''No other organisation sees them'') is not delivered by any other selected clause. D-164 delivers physical separation, which is related but not coverage (cross-organisation reporting or platform views could still disclose); D-75''s and D-101''s non-disclosure clauses were not selected. Revision 3.1 excluded it on a similarity basis. Its precision (2) leaves physical separation open; D-164 states it ''Closes the physical-tenancy part of HD-8'' [SOURCE-DECLARED].'
  extract:
  - text: 'Each Organisation''s business data belongs to that organisation: its people records and profiles, affiliations and voter-related relationships, workspace-access decisions, its membership records, its election records and its finance records and transactions.'
  - text: No other organisation sees them, and PublicDigit does not become their owner by providing the login.
  selection_basis: the ownership sentence and the non-disclosure sentence; Identity's ownership and the recorder's precisions are by reference
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-143
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L966
  kind: invariant (ubiquitous language)
  applicability: fixes what 'ElectionMembership' means
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''direct'' (the Principal typed the answer; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1); its subsection status (record line 960) labels D-141 … D-143 ''Working directions (WD), not ratified.'''
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 966
    commit: 4d165e7d9
    capacity_date: 'direct, 2026-11-10: "Close with glossary note (Recommended)"'
  critical: true
  criticality_justification: 'Critical, for a different clause than revision 2: ''Member'' is conveyed by D-103, but the ElectionMembership clause is not. 27 files under app/ use the name ElectionMembership [VERIFIED by grep at HEAD], so a Membership agent can mistake electorate entries for Membership.'
  extract:
  - text: '"ElectionMembership" (ratified, act §11) means an entry in one election''s electorate, not Membership; new texts say "electorate entry", with ElectionMembership as its synonym.'
  selection_basis: the clause relevant to Membership; 'Member' is conveyed by D-103 and the Role and Observer clauses concern other capacities (by reference)
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-160
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L1068
  kind: scope rule (with a prohibition clause)
  applicability: what release 1 of Membership serves and how existing organisations enter it
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''direct'' (the Principal typed the answer; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1)'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 1068
    commit: 4d165e7d9
    capacity_date: 'direct, 2026-11-10: "Ledger organisations only (Recommended)"'
  critical: true
  criticality_justification: 'Critical: omission risks serving legacy-store organisations in release 1 before their cutover, or building an adapter over the legacy store. In EKS-73, D-160 was cited in 3 of 3 runs with the card and in 0 of 3 without it, but its framing was applied in only 2 of 3 runs with the card (variance report 20261127-1520:51-52, :77; run B1 was coded by the author, not the blind evaluator, :48). The card held a pointer to D-160, not this extract, so that evidence concerns pointer delivery. This extract is an input S3 must test; its necessity and its sufficiency for correct interpretation and planning are NOT demonstrated, and the pilot does not claim to solve the EKS-73 problem. Scope rule under R-a.'
  extract:
  - text: Release 1 (D-146, D-147) serves only organisations whose authoritative membership store is the ratified membership ledger (D-6 / R10, gate C-1).
  - text: New organisations start on the ledger from joining (no data migration); existing organisations join release 1 after their cutover (gate C-1 … C-10).
  - text: No interim adapter over the legacy store.
  selection_basis: scope, cutover and the prohibition. The fourth sentence ('CR-01 C1/C2 are answered only from the ledger; for an organisation on the legacy store they are refused.') is delivered by reference only (residual R-2). D-383 (record line 2382, outside this package) states that an organisation bringing its own existing register when joining is 'joining, not the migration excluded by D-160'; without it, the extracted '(no data migration)' invites the 'forbids migration' misreading (residual R-5, a G-7 instance; D-383's Guard, that the route 'must never be used to move a legacy PublicDigit organisation's data', is part of R-5); D-219's fail-closed clause covers a different case (the rule cannot be established), so it does not replace it
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-162
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L1082
  kind: design acceptance with a build-order condition (prohibition on starting otherwise)
  applicability: any implementation of the CR-01 C1/C2 design
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''direct'' (the Principal typed the answer; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1)'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 1082
    commit: 4d165e7d9
    capacity_date: 'direct, 2026-11-11: "Accept, proofs gate build (Recommended)"'
  critical: true
  criticality_justification: 'Critical (changed after the revision 3 review): its condition binds the start of any C1/C2 implementation. D-210 records the proof tests as ''(not executed)'' on 2026-11-12. Their later execution is not recorded in the decision record. The S2 plan declares ''MI-13 and A1–A3 (done in slice 1)'' [SOURCE-DECLARED, docs/plans/20261115-0510-release-1-build-slice-s2-membership-lifecycle-plan.md:93], and a ledger-clock test cites the A1/A2 proofs [VERIFIED that it cites them, not that they pass] (G-6). A plan declaration is not decision-record status, verified execution or operation, so the marking stays critical (F-1 unchanged); D-162 is the first item that would leave the set if the plan''s declaration were accepted as status. This is evidence for structured status (G-2).'
  extract:
  - text: 'Condition: when implementation is separately approved, it starts with the ledger-clock concurrency proof tests (A1–A3); if they fail, the design returns to the Principal.'
  - text: No implementation authorised by this act.
  selection_basis: the build condition and the no-authorisation clause; the design itself is read by reference
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-164
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L1102
  kind: invariant (architectural principle)
  applicability: where Membership data lives and what the central database may not decide
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''direct'' (the Principal typed the answer; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1); its principle is labelled ''(ARB act, D-94)'' in the row, the exception named in the §11 status line (''except where marked ARB''); D-94 (record line 794) is the ARB-authority decision'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 1102
    commit: 4d165e7d9
    capacity_date: 'direct, 2026-11-11: "Adopt per-organisation DB (Recommended)"'
  critical: true
  criticality_justification: 'Critical: omission risks placing membership data centrally or treating the central account-organisation association as membership. It delivers physical separation; non-disclosure is delivered by D-111.'
  extract:
  - text: 'Binding architectural principle (ARB act, D-94): one central platform database plus one separate database per organisation.'
  - text: 'Each organisation''s own database holds all of its business data: people records and profiles, affiliations and capacities, workspace-access decisions, units and belonging, membership, governance, forums, newsletters, elections, finance, its outbox/inbox and audit.'
  - text: The central association never establishes membership, voter status, office, access or authority.
  selection_basis: the principle, the placement of membership, and the limit on the central association
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-177
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L1172
  kind: 'design acceptance with a build-order condition (R-a: prohibition on starting otherwise)'
  applicability: any implementation of the Renew / Suspend / Restore design
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''direct'' (the Principal typed the answer; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1)'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 1172
    commit: 4d165e7d9
    capacity_date: 'direct, 2026-11-11: "Accept (Recommended)"'
  critical: true
  criticality_justification: Critical (changed after the revision 3 review), on the same basis as D-162, for a different design. It adds the group-transaction proof tests, which D-162 does not state.
  extract:
  - text: 'Build gated: implementation starts with the ledger-clock and group-transaction proof tests (as D-162).'
  - text: No implementation authorised by this act.
  selection_basis: the build gate and the no-authorisation clause
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-210
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L1433
  kind: 'design acceptance with build gates (R-a: prohibition on starting otherwise)'
  applicability: any implementation of the Membership lifecycle and release-1 integration design
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''direct'' (the Principal typed the answer; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1)'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 1433
    commit: 4d165e7d9
    capacity_date: 'direct, 2026-11-12: "Accept with conditions (Recommended)"'
  critical: true
  criticality_justification: 'Critical (changed in revision 3.2 by the author''s coverage check): its own build gates MI-1 … MI-14 are not conveyed by D-162 or D-177, whose gates belong to other designs; revision 3.1''s exclusion described similarity, not coverage. The record lists the gates as ''(not executed)'' on 2026-11-12, and their later execution is [UNKNOWN] (G-6, F-1). Clause (6)''s EP-01 requirement is adequately conveyed by L1 (.claude/CLAUDE.md:3, assessed at 4872c441d) but is kept for its no-authorisation statement.'
  extract:
  - label: '(3) Build gates:'
    text: '(3) Build gates: MI-1 … MI-14 and A1 … A3 (not executed).'
  - label: (6)
    text: (6) No implementation is authorised; implementation needs an EP-01-approved plan.
  - label: 'M-TDD-01 rev 4, Direction rules [ACC]:'
    text: 'Communication and Deliberation never read Membership: they receive standing through Organisation (CR-02 :37).'
    source:
      file: docs/publicdigit/architecture/reviews/2026-11-12-m-tdd-01-rev2-membership-lifecycle-and-release-1-integration.md
      line: 77
      commit: 99dad696b
  selection_basis: 'the build gates and the no-authorisation clause; and (EKS-110, revision 3.6) the operative direction rule from the text D-210 (1) accepts, quoted from that text, not from the row. Its status as its sources state it: the text''s header reads ''PROPOSED integrated tactical design''; its status note (line 332, D-210) reads ''M-TDD-01 revision 4 is ACCEPTED WITH CONDITIONS''; the rule stands under ''Direction rules [ACC]'' (line 75). The quoted line cites CR-02 :37 (ACCEPTED, D-161), whose own wording is not quoted (three-clause limit; Principal, 2026-11-30). The commit 99dad696b holds the file at the hash D-210 records as current (56c78409…). The pre-launch conditions (4) (residual R-7) and open items (5) are by reference. Its clause (2) accepts D-208 and D-209, which are outside this package; D-209''s gates are not delivered (residual R-4, evidence for G-7)'
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-219
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L1510
  kind: invariant (enforcement of D-160)
  applicability: how release 1 derives and enforces the ledger rule
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''direct'' (the Principal typed the answer; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1)'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 1510
    commit: 4d165e7d9
    capacity_date: 'direct, 2026-11-12: Principal accepted the review''s recommendations'
  critical: true
  criticality_justification: 'Critical: omission risks storing a ''ledger'' flag, or answering without failing closed when the rule cannot be established. Distinct from D-160, which states the scope; D-219 states the derivation and failure behaviour. Its clauses (2)-(4) bind Platform/Identity routing and operations, not Membership.'
  extract:
  - text: In release 1, every organisation served through the Platform registry uses the Membership ledger.
  - text: '"Its authoritative store is the ledger" (D-160, gate C-1) is derived from registry service; no separate flag is stored.'
  - text: if the rule cannot be established, Membership fails closed (`SOURCE_NOT_LEDGER`).
  selection_basis: 'clause (1) (labelled ''(1) Q-S2-1, derived ledger rule (option A).''): its rule, its derivation and its failure behaviour. Its qualification ''The cutover of existing organisations (C-1 … C-10) stays outside release 1 and may need stored state then.'' is delivered by reference, as are the two enforcement conditions (provisioning cannot mark an organisation operational early; no legacy organisation can receive a registry entry in release 1) (residual R-3)'
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-284
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L1856
  kind: authority rule
  applicability: legacy owner/admin roles versus Governance authority
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''direct'' (the Principal typed the answer; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1)'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 1856
    commit: 4d165e7d9
    capacity_date: 'direct, 2026-11-17: "B: harden, retire later"'
  critical: true
  criticality_justification: 'Critical: Membership code uses owner/admin roles today (app/Contexts/Membership/Infrastructure/Organisational/InterimRoleAuthority.php:37 ADMITTING_ROLES = [''owner'', ''admin'']) [VERIFIED at HEAD]; omission risks extending that interim role to Governance authority.'
  extract:
  - text: The owner/admin role remains only legacy screen access (D-104), never Governance authority (D-167).
  selection_basis: the one authority clause; the route-hardening sentences bind the legacy routes
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-289
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L1897
  kind: 'context fact with a boundary (R-a: prohibition, the production-migration lock)'
  applicability: Membership's production state on 2026-11-18, and the lock on production migrations
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''direct'' (the Principal typed the answer; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1)'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 1897
    commit: 4d165e7d9
    capacity_date: 'direct, 2026-11-18: "I accept the recommendations written in the document" (F-1 A, F-2 A, Q-C B) and "Membership is still in developement phase."'
  critical: true
  criticality_justification: 'Critical (changed in revision 3.3 after the review of 3.2): whether ''production migrations stay locked'' is a standing rule or local to that decision is [UNKNOWN] from the row; while unknown, omission risks a Membership change that writes or alters a production migration against the lock. That a Membership migration would reach production is [INFERRED]. The row cites D-288 (record line 1887): the production migration baseline is not approved and not signed, production migrations remain locked, and the Human Arb Chief alone decides the later signing; no later row up to D-425 lifting the lock was found by inspection (not a finding that none exists). The status stays [UNKNOWN], and an EKS-73 plan with the card used it as governance friction (''D-289 / D-288 lock production migrations'', evidence 20261127-1500:391). Revision 3.2 excluded it with an [INFERRED] judgement that the review showed does not follow. Same F-1 logic as D-162, D-177, D-210. Its currency after 2026-11-18 is not recorded (G-2).'
  extract:
  - text: 'Membership is in the development phase: no Membership functionality is in production.'
  - label: 'Boundaries:'
    text: 'Boundaries: D-288 stands. The baseline stays unsigned and production migrations stay locked.'
  selection_basis: the Membership production fact and the boundary sentences that carry the lock; F-1, F-2 and Q-C are by reference, as is D-288's signing authority (residual R-8); clause (2)'s 'the migration file stays unchanged until a further decision' (the legacy fee-waiver migration, PBDIGIT-386) is residual R-9
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-331
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L2129
  kind: freeze
  applicability: legacy Membership, Fee and Newsletter screens
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''direct'' (the Principal typed the answer; defined at record line 578). The legend''s [D] is not used in this row. Unresolved (conflict K-1)'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 2129
    commit: 4d165e7d9
    capacity_date: 'direct, 2026-11-19: "X-8 legacy freeze — Option A" (decision brief R1, G1-3)'
  critical: true
  criticality_justification: 'Critical: omission risks new features in legacy screens. Its ''Not implied'' line was misread in EKS-73: the card runs had the line''s text (the card held only a pointer; where they read it is not established) and took it as forbidding a migration (variance report 20261127-1520:36, :73). Extracting the line does not by itself prevent that misreading.'
  extract:
  - text: 'X-8 (option A): NEW FEATURE development is frozen in the legacy Membership, Fee and Newsletter screens.'
  - label: 'Not allowed without a new Principal decision:'
    text: 'Not allowed without a new Principal decision: new business features in legacy screens; expanding legacy workflows; re-implementing new-model domain capabilities in legacy code.'
  - label: 'Not implied:'
    text: 'Not implied: no deletion of legacy code, no data migration, no disabling of screens, no change of production behaviour, no retirement date.'
  selection_basis: the freeze, its prohibitions and its limiting clause; 'Allowed' (fixes and maintenance; residual R-6) and the D-310/D-312 relation are by reference
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
- id: D-413
  source: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L2531
  kind: invariant
  applicability: member numbers, held on Organisation person records (the rule's owner is Organisation; added to the pilot list as a recent Membership-relevant invariant, not from the EKS-73 card)
  authority: 'as the source states it: the record header (line 3) reads ''PROPOSED discovery evidence. Not accepted, not ratified.''; the row''s §11 status line (record line 578): ''PROPOSED discovery evidence. Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).''; Capacity / date provenance label: ''Principal, 2026-11-27: DB-2 option A'' (no provenance label). The legend''s [D] is not used in this row. Unresolved (conflict K-1)'
  status_basis: decision-record row; the record has no status column (stated, not inferred)
  superseded_by: not recorded (supersession is prose only; none found by inspection)
  provenance:
    file: docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md
    line: 2531
    commit: 4d165e7d9
    capacity_date: 'Principal, 2026-11-27: DB-2 option A'
  critical: true
  criticality_justification: 'Critical: omission risks using a member number as a membership id or matching key, or reusing it. The ''Unchanged'' clause is restated here from D-392, which is not in this package.'
  extract:
  - text: '(DB-2, option A; D-392 (2)) Within one organisation, a member number belongs to at most one Organisation person record, for all time: it is never reused as identity.'
  - label: 'Unchanged:'
    text: 'Unchanged: the member number is still never an identity, a `PersonRef`, a membership id, a matching key or merge authority (D-392).'
  selection_basis: the invariant and the restated limit; the Held procedure and options B/C are by reference
  extract_note: verbatim selected clauses (markdown bold removed); NOT authoritative and NOT the complete decision; read the source
test_refs:
- tests/Architecture/MembershipDecisionCreationTest.php
- tests/Architecture/MembershipElectionBoundaryTest.php
- tests/Architecture/MembershipLedgerClockArchitectureTest.php
- tests/Architecture/MembershipLedgerIsolationTest.php
- tests/Architecture/MembershipPlatformBoundaryTest.php
- tests/Architecture/MembershipScheduledResignationWiringTest.php
- tests/Architecture/MembershipSemanticKernelPurityTest.php
- tests/Architecture/MembershipSlice1aBoundaryTest.php
- tests/Architecture/MembershipSlice1bPersistenceBoundaryTest.php
- tests/Architecture/MembershipStorableValidTimeCoverageTest.php
conflicts:
- id: K-1
  dec1_type: 5 conflict between records (escalated to the Principal)
  status: UNRESOLVED; a separate Principal decision
  evidence_header:
  - 'docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L3: ''PROPOSED discovery evidence. Not accepted, not ratified.'''
  - 'docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L473 (§9, holds D-25): ''Working decisions only; none is ratified, none changes a ratified or frozen record, and none authorises implementation.'''
  - 'docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L578 (§11, holds D-75 … D-413): ''Working decisions only. None is ratified or authorises implementation, except where marked ARB (rulings by the Principal as human ARB Chief, which still need recording in their own governed artifacts; see model document §26).'''
  - 'docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L960 (§11.52): D-141 … D-143 are ''Working directions (WD), not ratified.'''
  evidence_rows:
  - 'provenance labels on every row; their definitions differ by section: line 25 (''as reported'' = a reviewer''s summary pasted by the Principal; ''The Principal may correct any (as reported) item''), line 473 (§9: ''as reported'' = through a pasted analysis, ''then endorsed by I accept the recommendation''), line 578 (§11: ''as reported'' = a pasted review reported the choice ''and the Principal accepted that review'')'
  - 'docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L794 (D-94): the earlier ARB acts ''including D-67, D-72 to D-75, D-77'' ''stand as recorded'''
  - 'docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L1149 (D-173): ''Accepted: the PublicDigit strategic baseline through D-172'''
  - 'docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L1464 (D-214): the Strategic DDD Baseline v1.1 ''is RATIFIED as the consolidated strategic model of D-173 … D-213. It adds no rule; the decision record governs where they differ.'' (covers D-177, D-210 by range)'
  - every row's Capacity / date carries such a label (or, for D-413, 'Principal, 2026-11-27'); D-75 is marked ARB, and D-164's principle is labelled '(ARB act, D-94)', the exception named at line 578
  - docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L16 legend defines '[D] Formal decision by the Principal'; the label is not used in any of these 16 rows
  evidence_qualifications: 'docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md#L851 (D-106): ''Working decisions D-1 … D-30 … remain provisional''; D-111 recorded as a working direction (WD); D-25 is ''as reported'''
  text: 'The source does not state its authority uniformly: its header and section status lines call every row a working decision, not ratified (except ARB), while the rows record the Principal''s answers with provenance labels. The package surfaces this; it neither treats the record as uniformly authoritative nor as uniformly non-authoritative, and selection for critical delivery changes no item''s authority.'
conflicts_note: found by inspection only (G-4). D-111 precision (2) versus D-164 is a source-declared closure, not a conflict
gaps:
- id: G-1
  type: missing architectural knowledge
  dec1_type: 3 missing architectural knowledge
  text: Membership has one knowledge card (README, draft, provisional, unchanged since 2026-06-27); decisions are not cards.
- id: G-2
  type: missing architectural knowledge
  dec1_type: 3 missing architectural knowledge
  text: The decision record has no structured status or supersession; status and superseded_by cannot be stated as data, and the currency of dated facts (e.g. D-289) is not recorded.
- id: G-4
  type: missing knowledge
  dec1_type: 3 missing architectural knowledge
  text: Conflict detection between decisions is not modelled; the conflicts list holds only what was found by inspection.
- id: G-5
  type: missing architectural knowledge
  dec1_type: 3 missing architectural knowledge
  text: Legacy Membership code (App\Models\Member, legacy screens and routes) lies outside code_path app/Contexts/Membership; the path-to-context mapping does not cover it.
- id: G-6
  type: missing knowledge
  dec1_type: 4 unresolved architectural question
  text: 'Execution status of the build gates set by D-162, D-177 and D-210 (proof tests A1–A3, MI-1 … MI-14) is not recorded as data; D-210 records them as ''(not executed)'' on 2026-11-12. Context: D-219 (0) (Membership slice 1 accepted) and D-287 (record line 1877, Membership S2 accepted with conditions) show implementation went ahead after the gates were set; whether the gates were executed is NOT RECORDED IN THE DECISION RECORD. Elsewhere: the S2 plan declares ''MI-13 and A1–A3 (done in slice 1)'' and maps MI-1 … MI-4 and MI-10 to S2 steps, with MI-5 … MI-14 partly pending (S4–S6) [SOURCE-DECLARED, docs/plans/20261115-0510-release-1-build-slice-s2-membership-lifecycle-plan.md:93]; tests/Feature/Contexts/Membership/Organisational/PostgresLedgerClockCloserTest.php:26 cites the LC-6 and A1/A2 proofs [VERIFIED as a citation only]. Documentary completion is not verified execution, and neither is operational or effective. The remaining gates (incl. LC-1 … LC-6) are unverified.'
- id: G-7
  type: missing knowledge
  dec1_type: 3 missing architectural knowledge
  text: 'The decision list is the EKS-73 card''s selection plus D-413, not an exhaustive scan of the record for Membership; the package''s completeness for Membership is not tested. Known instance: D-383 (record line 2382) qualifies how D-160 reads (residual R-5).'
gaps_note: 'G-3 (revision 2: D-160''s scope rule unmapped) is closed by R-a. dec1_type maps each gap to DEC-1 §7.5'
residuals_note: residuals R-1 … R-9 are listed in the narrative; the list is non-exhaustive
```

## Review of revision 3.4: the Principal's decision-quality review (fresh-context, read-only, 2026-11-27)

**Who reviewed, and how independent it was:**
- A new fresh-context Claude subagent (`kos-theory-reviewer`). It modified nothing.
- Baseline: HEAD `f5a4975c2`; the S2 files at `5f6987957`.
- **It is not a human, and it is the same model family as the author.**

**Advisory verdict: ACCEPT WITH CONDITIONS.** Re-derived [VERIFIED]:
- all 16 anchors, 34 clauses and counts (16 / 34 / 560; hypothetical 12 / 26 / 465);
- the twelve elements;
- the rulings applied (D-25 critical);
- K-1 evidence faithful on both sides;
- residuals R-1 … R-8 accurate;
- S1 preserved.

**Repository integrity (M-1, HIGH).**
- **Found:** the working-tree contract had been overwritten at 18:31 (after the 3.4 commit at 18:19) with a text headed "Revision 3.2" that matches no commit.
- **Author's verification:** its 8 lines that appear in no committed version are the author's own uncommitted revision 3.2 draft text from earlier in the session. The copy contains no other material.
- **Resolution:** a copy was preserved in the session scratchpad (`m1/contract-worktree-overwrite-1831.md`, outside the repository). The file was restored with `git restore` to the committed revision 3.4 (blob `dddbd85a5`, verified by `git hash-object`). The older text was not committed.

**Findings and their classification (the Principal's closure commission):**

| ID | Severity | Finding | Classification | Action |
|---|---|---|---|---|
| M-1 | HIGH | working-tree overwrite | integrity | **restored** (above) |
| M-2 | medium | G-6 "stays UNKNOWN" ignores plan :93 and the test citation | REVISION 3.5 CORRECTION | **fixed:** "not recorded in the decision record"; plan declaration [SOURCE-DECLARED]; test citation [VERIFIED as citation]; documentary ≠ verified ≠ operational ≠ effective; critical set unchanged |
| M-3 | low | D-164's "(ARB act, D-94)" not recorded | REVISION 3.5 CORRECTION | **fixed:** D-164 authority and K-1 rows |
| M-4 | low | stale "3.3" references in the contract (lines 203, 250, 306, 314) | REVISION 3.5 CORRECTION | **fixed**, each checked for meaning; historical 3.3 references kept |
| M-5 | low | three S3 controls missing from the lists | S3 CONTROL | added to the S3 control lists, not to the contract body |
| M-6 | note | review tally "9 low or notes" (actually 9 low, 1 note) | REVISION 3.5 CORRECTION (count consistency) | **fixed** |
| M-7 | note | knowledge-lint does not reject extra fields, so Q1's cost may be smaller | NON-MATERIAL NOTE | recorded for the Q1 decision; Q1 not resolved |
| M-8 | note | Principal DDD Architecture rev 1.3 `[RAT]` legend (itself not ratified) uncited in K-1 | NON-MATERIAL NOTE | recorded here as context for K-1; not added as evidence |
| M-9 | note | D-75 non-disclosure coverage only partial | REVISION 3.5 CORRECTION (a coverage claim overstated) | **fixed:** "partly"; R-1 extended |
| N-1 | low | D-289 (2) "the migration file stays unchanged until a further decision" undelivered | REVISION 3.5 CORRECTION | **R-9** added (source and PBDIGIT-386 context verified) |
| N-2 | low | D-383's Guard not in R-5 | REVISION 3.5 CORRECTION | **R-5 extended** (no duplicate residual) |

**Correction verification (author, focused; not a fresh review):**
- each changed passage was checked against its source line;
- the generating script was re-run: all clauses verbatim, 16 / 34 / 560 unchanged;
- the YAML parses;
- no other passage was changed by the assembler beyond the listed ones.

**What this proves:** form, provenance and counts are consistent. **What it does not prove:** semantic adequacy, or any effect on agents.

## History: review of revision 3.3 and its resolution in revision 3.4

*Superseded as current state by revision 3.5; kept as history.*

**Who reviewed, and how independent it was:**
- A new fresh-context Claude subagent (`kos-theory-reviewer`), working from the Principal's final-review commission.
- Baseline: HEAD `6cd8aad79`; the S2 files were unchanged since `e240f0a72`, with a clean working tree for both.
- It re-derived the results without the script.
- **It is not a human, and it is the same model family as the author.** This is not independent verification.

**Verdict on 3.3: CONSISTENT WITH NOTES.**

**Re-derived [VERIFIED]:**
- all 16 anchors and `capacity_date` values;
- all 34 clauses verbatim;
- 16 / 34 / 560, and the hypothetical 12 / 26 / 465;
- [D] used in none of the 16 rows;
- D-106 quoted correctly;
- D-25 critical under qualified C-1 (b); `.claude/CLAUDE.md` at `4872c441d` adequately covers D-210 clause (6);
- earlier D-25 wording survives only in history;
- **§6a does not overstate S1** (S1 :5, :43, :79, :140);
- F-1 kept hypothetical and G-7 preserved; neither selectivity nor failure claimed.

**Findings and their resolution in revision 3.4.** Each was checked by the author against the source. One correction to the review: D-94 is at line 794, not 792.

| # | Severity | Finding | Resolution |
|---|---|---|---|
| 1 | medium | K-1 lacked D-214 (1464: baseline ratified as the model of D-173 … D-213; "the decision record governs where they differ"), D-173 (1149), D-94 (794: ARB acts "stand as recorded") [CONFLICT] | **fixed:** added to K-1 evidence; K-1 not resolved |
| 2 | medium | D-25 used line 25's definition of "as reported"; §9's own line 473 says "then endorsed by 'I accept the recommendation'"; the definitions differ by section | **fixed:** labels defined per section; K-1 states that the definitions differ |
| 3 | low | D-143's WD status (line 960) not stated | **fixed** |
| 4 | low | Line 578 quote truncated | **fixed:** full clause restored |
| 5 | medium | D-383 (2382) qualifies D-160's "(no data migration)"; not recorded [INFERRED] | **fixed:** residual R-5, G-7 instance; no sufficiency claim |
| 6 | low | D-289: D-288's evidence missing; "any Membership migration would meet it" uninferred | **fixed:** D-288 cited; [INFERRED] marked; status stays UNKNOWN |
| 7 | low | Gate context: D-219 (0) and D-287 show implementation went ahead after the gates | **fixed:** added to G-6; execution status UNKNOWN |
| 8 | low | Residual list presented as complete; missing D-331 "Allowed", D-210 (4), D-288 signing | **fixed:** R-5 … R-8 added; declared non-exhaustive |
| 9 | low | "read in the source row" for D-331 not established | **fixed:** "had the line's text; where they read it is not established" |
| 10 | low | §1: manifests do have readers (knowledge-lint, knowledge-graph); lint CI is WARN-ONLY; EP-02 item (6) only proposed; column name differs by section | **fixed** in the contract §1 |
| 11 | low | Contract lacked definitions for `criticality_depends_on` and residuals; §2.4 dropped DEC-1 §8's "consult sources for critical items"; gap types not mapped to DEC-1 §7.5 | **fixed** in the contract §2.3 and §2.4; gaps carry `dec1_type` |
| 12 | low | Review counts inconsistent in the pilot's current-state text | **fixed** |
| 13 | note | "425 rows" approximate; R-a kind unnamed for D-177, D-210, D-289; D-413 applicability contestable | **fixed** (row count; kinds named); D-413 left as stated (its applicability already names Organisation as owner) |

**Not re-reviewed:** revision 3.4 has not been reviewed again.

**Still [UNKNOWN]:**
- build-gate execution;
- whether D-289's lock stands;
- whether D-25 was corrected outside the record;
- B1 coding and the evaluator's blindness;
- completeness for Membership (G-7).

## History: review of revision 3.2 and its resolution in revision 3.3

*Superseded as current state by revision 3.4; kept as history.*

**Who reviewed, and how independent it was:**
- A fresh-context Claude subagent (`kos-theory-reviewer`), a different instance from the revision 3 reviewer.
- It was given the artefacts, the Principal's rulings and the sources. It re-derived the results itself, without relying on the script.
- **It is not a human, and it is the same model family as the author.** This is not independent verification.

**Verdict on revision 3.2: INCONSISTENT (narrowly).**

**Passed [VERIFIED by the reviewer]:**
- all 16 anchors and `capacity_date` values;
- all 32 clauses and labels verbatim;
- the counts: 15 / 32 / 536, and the hypothetical 12 / 26 / 465;
- `test_refs` and source paths;
- `.claude/CLAUDE.md` unchanged since `4872c441d`. No line there mentions Change Requests or an advisory reviewer, so **D-25 is correctly critical**;
- G-7 is accurate (the EKS-73 card lists exactly the 12 decisions plus the 3 designs);
- history labelled as history.

**Findings and their resolution in revision 3.3.** Each was checked by the author against the cited source lines before correcting.

| # | Severity | Finding | Resolution |
|---|---|---|---|
| 1 | high | K-1 left out the section status lines 473 (§9: "none is ratified") and 578 (§11: "None is ratified … except where marked ARB") [CONFLICT] | **fixed:** added to K-1 and to contract element 3 |
| 2 | high | Rows-side evidence was stretched: the legend's [D] appears in none of the 16 rows, whose column holds provenance labels. D-25 is "as reported" (line 25), yet was said to record the Principal's act | **fixed:** authority per item states the section status line and the row's provenance label as defined at line 25. D-25 is 'as reported'. [D] is stated as unused |
| 3 | medium | D-75's ARB marking was not distinguished | **fixed:** ARB and the line 578 exception added |
| 4 | medium | The contract's §3, §4, §6 were stale (C-1 (b) "the author's proposal"; "revision 3.1"); §5 had no 3.2 row; the pilot said "reviewed" while the review was pending | **fixed** in the contract and pilot |
| 5 | medium | D-289's exclusion was [INFERRED] and did not follow: any Membership migration would meet the lock; an EKS-73 plan with the card used it (evidence 1500:391) | **fixed:** D-289 critical with its migration-lock clause (the same F-1 logic as the build gates) |
| 6 | low | D-75 named D-101 as the carrier of "names and contact details organisation-local"; D-101's delivered clauses do not name them | **fixed:** partial coverage stated; residual R-1 |
| 7 | low | D-143 "the one clause not conveyed by D-103" was wrong (Role, Observer) | **fixed** |
| 8 | low | Binding content left undelivered (D-160 refusal; D-219 enforcement conditions; D-209 gates via D-210 (2)), described as "holds" | **fixed:** listed as residuals R-1 … R-4 |
| 9 | low | D-160 evidence: B1 author-coded; the card held a pointer, not the extract; "necessary input" asserted without evidence | **fixed:** caveats stated; "an input S3 must test" |
| 10 | low | D-331 "which had the line" could suggest the card delivered it | **fixed:** "read the line in the source row (the card held only a pointer)" |
| 11 | note | Label convention: contract §2.3 versus pilot | **fixed:** one convention, stated in both |

**Not re-reviewed:** revision 3.3 has not been reviewed again.
- Its clauses are re-asserted verbatim by the script.
- Its counts are recomputed.

**Still [UNKNOWN]:**
- whether A1–A3, MI-1 … MI-14 or LC-1 … LC-6 have been executed;
- whether D-289's lock is a standing rule;
- whether D-25's "as reported" answer was corrected outside this record.


## History: review of revision 3 and its resolution in revision 3.1

*Superseded as current state by revision 3.2; kept as history.*

**Who reviewed, and how independent it was:**
- A fresh-context Claude subagent (`kos-theory-reviewer`), read-only, with no access to the author's reasoning. It was given the pilot, the contract and the git command for the source at `4d165e7d9`, and examined the source rows itself.
- **It is not a human, and it is the same model family as the author.** It is "fresh-context", not independent in the sense of a different reviewer or method.

**Verdict on revision 3: INCONSISTENT (narrowly).** Provenance, verbatim fidelity and counts were correct. Two defects were found, plus seven notes.

**Passed [VERIFIED by the reviewer]:**
- all 16 line anchors and `capacity_date` values;
- every clause and label verbatim;
- 10 / 24 / 444;
- the factual claims inside the justifications (27 files with ElectionMembership; `InterimRoleAuthority.php:37`; `.claude/CLAUDE.md:3` and `:588`; D-164's HD-8 sentence);
- gaps G-1, G-2, G-4, G-5, G-6 and the 10 `test_refs`;
- the closure of G-3; D-160 as a scope rule; D-331's "Not implied" as an allowed qualification;
- the exclusions of D-111 and D-289 are defensible.

**Resolution in revision 3.1** (both defects re-checked by the author against the source before correcting: record line 3, legend line 16, D-106 at line 851, variance report line 36):

| # | Finding | Resolution |
|---|---|---|
| 1 | **Defect:** `authority` said "authoritative by the record's own definition". The record's header says "PROPOSED discovery evidence. Not accepted, not ratified."; D-106 keeps D-1 … D-30 provisional; D-111 is a "WD" [CONFLICT] | **fixed:** authority as the source states it, on every item; D-25 and D-111 notes added; the header-versus-rows tension surfaced as conflict **K-1** (not resolved). The same error stood in the contract's S2.1 inventory (element 3) and is corrected there |
| 2 | **Defect:** D-331 said omitting "Not implied" *caused* the EKS-73 misreading. The report says the card runs *had* the line and misread it | **fixed:** the justification cites report :36 and does not claim that the extract prevents the error |
| 3 | D-160's refusal sentence was said to be "delivered by D-219"; D-219's fail-closed covers another case [INFERRED] | **fixed:** the refusal sentence is stated to be delivered by reference only |
| 4 | D-162 and D-177 exclusions understated a binding build gate whose status is unknown | **accepted:** both critical, each with its condition clause; the finding is recorded (missing status inflates criticality) |
| 5 | D-25 and D-210 rest on C-1 (b); line 588 does not convey "the reviewer is advisory" | **fixed:** D-25's basis is stated as weak and C-1-dependent; D-210 states its dependency |
| 6 | D-219 omits its "may need stored state then" qualification | **fixed:** named in `selection_basis`, delivered by reference; D-160's justification no longer relies on D-219's wording |
| 7 | Labels used inconsistently; D-75's label does not precede its clauses | **fixed:** one convention (a label only when the clause begins with it) |
| 8 | Normalisation did not name "•"; D-413 applicability claimed "read by Membership imports" [INFERRED] | **fixed:** "•" named; the applicability is reworded to what the row states |
| — | The reviewer could not find a review of revision 3 behind the contract's "[VERIFIED] … by the §5 review" | **fixed:** the contract's wording now refers to this section |

**Not re-reviewed:** revision 3.1 has **not** been reviewed again.
- Its corrections were re-generated by the same script, so every clause is still asserted verbatim.
- A further review is the Principal's choice.

**Still [UNKNOWN]:**
- whether proof tests A1–A3 have been executed;
- how the EKS-73 runs map to "baseline arms" (the wording is now "runs without the card").

## History: consistency review of revision 1 and its resolution in revision 2

*Kept as history. It does not apply to revision 3.*


**Verdict on revision 1:** *CONSISTENT WITH NOTES.*
- **Passed:** all 10 line references matched the decision rows at `4d165e7d9`; all 4 extracts were verbatim; all test and source paths exist; gaps G-1, G-2, G-4, G-5 are supported; nothing claimed authority, invented a decision or copied a full decision.

**Notes and their resolution in revision 2:**

| # | Reviewer finding | Resolution |
|---|---|---|
| 1 | **Inconsistent "operative clause" method:** D-103/D-413 used a one-sentence clause; D-101/D-164/D-284 were judged by whole-row length | **fixed:** one method for all; D-101, D-164, D-284 are now critical with their operative clause |
| 2 | **Inaccurate list provenance:** D-75, D-111, D-143 (and the designs under D-162/D-177/D-210) from the EKS-73 card were missing | **fixed:** all added (D-75, D-111, D-143 critical; D-162, D-177, D-210 reference only); the hexagonal baseline and the CR-01 C1/C2 specification added to the sources |
| 3 | **D-331 used the R-b selection** while the contract says the current rule applies | **fixed:** current rule (first clause) in `extract`; the selection shown only as `extract_if_R_b` |
| 4 | `capacity_date` truncated; no per-item `authority` or `superseded_by` | **fixed:** the full column as written; both fields added per item |
| note | D-160 contains a prohibition ("No interim adapter over the legacy store."), so "fits none of the kinds" was the author's judgement | **accepted:** D-160 is now critical for its prohibition clause; its scope/cutover rule stays unmapped (G-3; R-a is still relevant) |
| note | D-219 holds a binding rule, so "status fact" understated it | **fixed:** D-219 is critical with clause (1), "In release 1, every organisation served through the Platform registry uses the Membership ledger." |
| note | the legacy note cited D-284 for `App\Models\Member` | **fixed:** D-331 is cited for screens, D-284 for routes; the model is stated separately (G-5) |

Revision 2 was **not** re-reviewed. A second review is recommended before the pilot is used as S3 evidence.
