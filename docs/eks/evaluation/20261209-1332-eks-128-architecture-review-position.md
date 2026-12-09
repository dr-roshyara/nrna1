# EKS-128 — Architecture review position: KnowledgeOS, PKS, EKS and the harness (2026-12-09)

| | |
|---|---|
| **Authority** | the Principal, 2026-12-09, in the EKS session: "record the review position and commission the classifier investigation"; placement and identifier chosen by selecting options: "Treat as G-3 record (Recommended)", "EKS-128 (Recommended)". Decision: G-3 decision record §13. |
| **Recorded by** | the EKS session (Claude, acting as DDD architect reviewer). |
| **What this is** | a **review position**. It records how the architecture is to be described and read. |
| **What this is not** | it changes no decision record and approves nothing in the harness plan. It does **not** approve or decide D1, D19, D20, HD-5, HD-17, HD-22, EP-01 for the harness plan, or any phase. It authorises no implementation, push or deployment. Session A is unaffected. |
| **Placement** | `docs/eks/evaluation/` under the narrow G-3 Q-7 interim ruling (G-3 record §7), at the Principal's choice. `php scripts/doc-placement.php --scope=cross-product --maturity=research` returns PENDING (ADR:OQ-2, exit 2). This record does not resolve ADR:OQ-2. |
| **Inputs** | four rounds of Principal Reviewer (ChatGPT) texts relayed in session on 2026-12-09 and the EKS session's reviews of each; not stored verbatim (their diagrams arrived as rendering CSS only). The harness plan `docs/plans/20261208-0959-project-and-common-harness-architecture-plan.md` revision 7.13. |

## 1. Three categories, never mixed

Every statement about the architecture is one of:

1. **Current state:** verified implementation and operational facts.
2. **Proposed target:** what harness plan revision 7.13 proposes. Its status is PROPOSED: "Nothing is authorised; no decision in this file is approved" (plan line 3); "HD-1…HD-22 are proposed; none is recorded" (status table).
3. **Approved:** a decision recorded in the governing decision register.

## 2. Current state (verified 2026-12-09)

| Element | Fact | Evidence |
|---|---|---|
| Engineering-path classifier | **Active.** The generic engine (`scripts/knowledgeos/governance/engineering_path/eks_path.py`) runs PKS-supplied rules (`pks/engineering-path/risk_rules.yaml`). Every S-5 plan records its tier. | e.g. `docs/plans/20261208-0707-s5-steps6-8-guards-recovery-faults-plan.md` §E; `npm run engineering-path:rules-check` → "17 rules, default R1. calibration: 74/74 as expected" (2026-12-09) |
| EKS briefing | **Suspended for Session A.** | G-3 record §12; `.claude/CLAUDE.md` EKS-85 item 5 |
| Briefing package content | **Product decisions** (e.g. D-25, D-210, D-289), not reusable engineering knowledge. | `docs/eks/architecture/brainstorming/20261127-2130-eks-s2-membership-pilot-package-draft.md` |
| PKS feedback | **Operating.** Engineering findings become governed product decisions and backlog items (e.g. D-529 … D-532, S9-2 … S9-8, PBDIGIT-444). | `.claude/CONTEXT-publicdigit.md` |
| KnowledgeOS | **Not in PublicDigit's trust path.** PublicDigit decisions are trusted through Principal authority, decision records, git provenance and independent review. | — |
| Code location | EKS code lives under the KnowledgeOS namespace. This is a location fact, not an ownership finding. | `scripts/knowledgeos/governance/engineering_path/` |

## 3. Proposed target (harness plan rev 7.13; not approved, not implemented as a whole)

Six components:

| Component | Proposed role | Qualification |
|---|---|---|
| **PKS** | **Product truth** | Not "authoritative product truth": authority belongs to each item (HD-20), not to PKS as a whole |
| **EKS** | Reusable engineering knowledge | **Only after demonstrated product independence** (HD-2). Today's briefing packages carry product decisions |
| **KnowledgeOS** | Legitimacy, provenance, lifecycle and authority of knowledge; "never domain content and never architectural correctness" (plan line 758) | **Integration with PKS and EKS is open**, to be settled through the HD-17 contracts and D20. PKS → EKS → KnowledgeOS is "a discovery path, not a technical dependency" (plan line 261). No governance arrow from KnowledgeOS to PKS is drawn |
| **Central Engineering Harness** | Local policy and integration control point (HD-18) | Knowledge reaches agents **through** the harness via HD-17 contracts, not directly from PKS or EKS. A project harness is a **deployment**, not a bounded context (R-3). HD-22 ("runs usefully with no knowledge product connected") is a **candidate** invariant |
| **AI agents** | Design, implementation, testing, review | Invent no authority |
| **Product development** | Builds and evolves products | Product findings and domain decisions go to PKS (operating today) |

**Feedback to EKS:** reusable lessons may return to EKS only through HD-9 (evidence → proposal → review → approval → publication; never direct writes). **Proposed, not demonstrated.** Drawn dashed.

## 4. Open matters (not settled by this position)

- **Classifier ownership:** open under D1 (Engineering Enablement owner) and D20 (knowledge-product authorities, "completed in the Phase 2 ownership matrix", plan line 1129). HD-5 (capability knowledge in EKS; executable registry in Engineering Enablement) is proposed. That EKS owns the classifier's method and PKS its product rules is a **working hypothesis**, not a decision. Evidence informs this decision; it does not make it.
- **KnowledgeOS integration:** open under HD-17 and D20. No single lane defines it.
- **HD-22:** candidate.

## 5. Findings carried by this position

1. **[Amended 2026-12-09, EKS-129: the categorical reading below is withdrawn.]** Under the accepted rulings R-101 and R-102 (`engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md:87-88`), EKS may support the development, maintenance and governed improvement of PKS. A briefing of product decisions built with EKS mechanisms is therefore not in itself a boundary violation. The open questions are: who owns and maintains that content; and whether the EKS implementation depends on PublicDigit knowledge, which R-101 §3 forbids. They are tested against R-101 §3, not against the slogan "EKS tells how, PKS tells what" (ACBFA-01 Phase 0, first register row). Original text, kept for the record: **The EKS role statement and the EKS implementation disagree.** The intended "EKS tells how, PKS tells what" does not describe the briefing, which selects and carries PKS decisions. Choosing which product decisions apply to a task is a product-owned concern (PKS), with EKS at most supplying the mechanism.
2. **The engineering-path classifier is the only capability currently under evaluation as an EKS contribution to Session A's working loop** (wording amended 2026-12-09 on the Principal Reviewer's assessment: calling it an established EKS capability would presuppose the ownership question left open under D1 and D20), and the EKS value evaluation (G-3 §11, EKS-127) assessed the briefing only. This motivates the classifier investigation (commission: `docs/eks/evaluation/20261209-1332-eks-128-classifier-investigation-commission.md`).
3. **Documentation drift (not fixed here):** `pks/engineering-path/README.md` states 67 calibration cases; the file holds 74. A later documentation fix; out of scope for EKS-128.

## 6. Traceability

G-3 decision record §13 · harness plan rev 7.13 · G-3 record §7 (Q-7), §11, §12 · EKS-127 records `docs/eks/evaluation/20261209-0754-eks-127-*`.
