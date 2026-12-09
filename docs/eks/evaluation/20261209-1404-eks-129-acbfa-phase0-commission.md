# EKS-129 — Commission: ACBFA-01 Phase 0, the architecture baseline register (records-only) (2026-12-09)

| | |
|---|---|
| **Authority** | the Principal, 2026-12-09, in the EKS session: "commission Phase 0 only, as you recommend"; by selecting options: "Phase 0 only (Recommended)" (freeze exception), "EKS-129, G-3 record (Recommended)", "Record as input (Recommended)". Decision: G-3 decision record §14. The Principal Reviewer's assessment of the narrowed approach (relayed the same day) concurs. |
| **Status** | **ON HOLD** (the Principal, 2026-12-09, EKS-130 Q-3; G-3 §15) while EKS-130 runs. Commissioned, not started. |
| **Methodology freeze** | **Exception for this Phase 0 only.** The Principal treats EKS-127 and EKS-128 as a genuine deficiency (an operational and evidence concern, not a proven architecture defect) sufficient to justify this records-only baseline. The freeze otherwise stands; any later phase needs a new ruling. |
| **Source proposal** | `docs/eks/evaluation/20261209-1345-eks-129-acbfa-principal-reviewer-proposal.md` (proposal, not a record; the EKS session's review corrections apply). |
| **Placement** | `docs/eks/evaluation/` under the narrow G-3 Q-7 interim ruling; does not resolve ADR:OQ-2. |

## 1. Question

For the six components (PKS · EKS · KnowledgeOS · Central Engineering Harness · AI agents · product development): which requirements are **approved**, which are **proposed** and which are **open**, with each item's exact authority and status verified against its governing record?

Phase 0 establishes the baseline only. It does not test implementation against it.

## 2. Deliverable: the baseline register

One row per requirement, invariant or open decision:

| Field | Content |
|---|---|
| Item | identifier and short wording, quoted from the source |
| Component(s) | which of the six |
| Category | **approved** · **proposed** · **open** · superseded |
| Authority | the act that gives it status: who, when, where (`file:line`, decision id), quoted as the source states it |
| Scope | where it applies (e.g. "Session A only"; "PublicDigit only") and what it explicitly does not do |
| Conflicts | any other source that states a different status, scope or wording |
| Test sketch | for approved items only: what evidence (E1–E5) a later phase would need. **Not executed in Phase 0** |

**First row: R-101 §3** ("PKS supplies product inputs to EKS; EKS must not depend on PublicDigit paths, rules or knowledge"; `engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md:87`). Its test sketch names the E1 (source) and E2 (dependency) inspection of the EKS engine and records which existing tests claim to prove the separation. Phase 0 does not run that inspection.

## 3. Seed list (to be verified, not assumed; the investigator adds what it finds)

- **Candidates for approved:**
  - R-101 and R-102 (ADR-AIP-LOG-Platform-Rulings);
  - the G-3 decision record §§1–14 and ADR EKS-ADR-G3-01;
  - the EKS-85 suspension for Session A (G-3 §12);
  - EKS-77 and EKS-85 as stated in `.claude/CLAUDE.md`;
  - ES-001 … ES-006 (`engineering/governance/STANDARDS_INDEX.md`);
  - D-411 and Session A's charter (`.claude/CONTEXT-publicdigit.md`).
- **Proposed:** harness plan rev 7.13 and HD-1 … HD-22 (`docs/plans/20261208-0959-project-and-common-harness-architecture-plan.md`).
- **Open:** D1, D19, D20 (harness plan §9); ADR:OQ-2.

Items need not share the same authority or scope. The investigator verifies each against its governing record. Where the plan's own tables call an HD "accepted" while its status table says none is recorded, both readings are reported as a conflict.

## 4. Sources and boundaries

- **Records only.** Read decision registers, rulings, ADRs, standards, plans, project instructions and the EKS evaluation records. Read-only git inspection is allowed.
- **Not in Phase 0:** mapping or inspecting implementation (code, configuration, dependency graphs); running tests or the classifier; any experiment. These belong to later phases, which are not authorised.
- **Components:**
  - The **Central Engineering Harness** is register-only, from its plan. No discovery of nrna1 for the harness, since that is Phase 1A and needs D19.
  - **KnowledgeOS** is assessed from its own records only. Its integration with PKS and EKS stays open.
- **No changes** to code, configuration, plans, decisions or Session A. No new methodology, framework or architecture design.
- **Reuse, don't duplicate:** the register cites existing verification records (`engineering/verification/`, `docs/eks/evaluation/20261130-eks-operational-effectiveness-review.md`, the EKS-127/128 records) and does not restate them. EKS fitness testing, when authorised later, reuses T4 (G-3 §12).

## 5. Investigator

To be designated by the Principal. **The existing `kos-verification-auditor` role does not fit this task as defined:**
- its mandate is `MANDATE-VERIFICATION-AUDITOR-PROPOSED.md`;
- its read scope is limited to `engineering/architecture/reference/` and `scripts/lib/EngineeringKnowledge/`;
- it may write only under the KnowledgeOS `review-implementation/` folder.

Widening that mandate would be methodology work outside this exception. Options: an independent subagent, as for EKS-128, with the same disclosed limits; or an external reviewer.

## 6. Report and roles

- Every row cites its source. Strength of statements never exceeds the evidence.
- The investigator reports evidence and findings only. **The Principal decides** whether any finding needs correction, redesign, an architecture decision or no action.
- The Phase 0 report returns to the Principal before any later phase is considered.
- Session A and MEM-12 are unaffected.

## 7. Amendment (2026-12-09, before start): the "EKS builds PKS" lineage added to the seed list

Prompted by a Principal Reviewer proposal (relayed the same day) that EKS's role is to enable AI agents to discover, construct, assess and evolve PKS. The EKS session found that this role is **already recorded and piloted**, so Phase 0 must register that lineage rather than treat the role as new. Added to the §3 seed list, each to be verified:

- **R-102** (accepted 2026-11-30): "EKS … supports the development, maintenance, assessment and governed improvement of Product Knowledge Systems (PKS)"; product-development evidence "may propose improvements … subject to the applicable governance and approval process".
- **DEC-1 FR-11 / SR-2**: "Create and grow a product's knowledge as the product is developed (empty at start…)". Source: `docs/eks/architecture/brainstorming/20261127-1800-eks-pks-knowledgeos-requirements-and-ddd-validation.md:102`; its status as a working requirement is to be verified.
- **EKS-99 Q1**, who supplies and maintains PKS knowledge and how EKS supports it. Its decision documents are under `docs/eks/architecture/brainstorming/20261201-0645-eks-99-q1-…`. An index and file status conflict is already noted in `.claude/CONTEXT.md` (index "RETURN FOR REVISION", file "GROUP A DECIDED"); report it as a conflict.
- **The CAP-03 Organisation curation pilot** (EKS-118; `docs/plans/20261201-0654-cap03-organisation-curation-pilot-plan.md`; R-103), with its recorded outcomes cited, not re-assessed:
  - the Membership package needed curation revisions 3.1–3.6;
  - the EKS-127 reverse coverage test found 0 of 12;
  - the package lags the decisions the code cites (D-499).

The proposal's new formulation of EKS and its "construction" and "improvement" capability split are **not** adopted as requirements. They are recorded here only as the proposal's content, which Phase 0 may list as **proposed** if it finds no governing record.
