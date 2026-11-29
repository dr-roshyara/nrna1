# EKS-103 — EKS operational architecture and functionability diagnosis (read-only; nothing is built)

- **Raised:** 2026-11-29.
- **Source:** the Principal DDD Architect analysis "How to make EKS functionable" (2026-11-29). Its thesis: "EKS has knowledge, rules, roles and tools, but lacks a reliable operational path connecting them to the development activity where they are needed." It recommends commissioning "an evidence-based EKS Operational Architecture and Functionability Diagnosis".
- **Class:** investigation (read-only), with a vertical-slice **design** as an output. **Not** an implementation story.
- **Status:** **GATE 1 ACTED (2026-11-29).** The diagnosis is accepted subject to evidence corrections (PD-1), which are delivered as a §22 corrigendum (rev 2.1). Slice 0 is implemented as **EKS-104** (PD-2) and awaits the Principal's acceptance. The Slice 1 revision 3 design is delivered (PD-3, design only; `20261129-1800-eks-103-slice-1-revision-3-design.md`). **Waiting on:** the Principal's decisions PD-S1-1…4, then Gate 2. Current status only; the history is below.

## Purpose
Diagnose the **operational chain** of each EKS capability and role in PublicDigit development:

activation → applicability → context → execution → output → delivery → consumption → outcome → feedback.

From that, propose the **minimal operational architecture** and a **first vertical slice** ("Decision evidence delivered to the independent review") that proves the chain, not just a tool. PublicDigit is the proving environment only; **its architecture is not reviewed**.

## Builds on (not repeated)
- EKS-76: execution reality; root cause "none is connected to the moment an agent decides".
- EKS-102: the failure taxonomy; discovery subagents as the de facto channel.
- EKS-101: the LCOM4 chain as a diagnostic case.
- EKS-100: the observation.
- The analysis `20261129-1000-eks-usefulness-for-publicdigit-analysis.md`.
- The KnowledgeOS records R0098, R0186–R0191: the workflow engine, roles, and "implemented ≠ operating".
- Existing capability architecture: ADR-AIP-04 discovery (`docs/knowledgeos/architecture/KOS-AIP04-*`) and R-42 (registry scope).

## Non-goals
- No implementation, no registry, no new agent, MCP, API, service or database.
- No CLAUDE.md, hook, A′ or EKS-100 change.
- No review of PublicDigit's architecture.
- No L2 or L3 enforcement.

## Deliverables
1. Role operational audit.
2. Capability chain inventory.
3. Research lane vs product lane comparison.
4. Minimal operational architecture (proposal).
5. Vertical-slice 1 design with RED test list.
6. Independent review.
7. Stop at the Principal's decision.

## Principal decision on the EKS-103 plan (2026-11-29; recorded per OD-4)
The Principal's review "Principal Architect review — proposed EKS-103" (pasted in the EKS session, 2026-11-29). Decision register, verbatim in substance:

| Decision | Status |
|---|---|
| D-1 to D-5 plan | Approved in principle |
| Lane comparison | Approved |
| Minimal operational architecture analysis | Approved |
| Vertical slice 1 design | Approved |
| Eight-class observation design | Approved |
| Failing test specification | Approved |
| Independent review, verbatim | Approved |
| Read-only transcript inspection | Approved with conditions (read-only; relevant sessions only; EKS-102 boundaries and privacy minimisation; EKS-102 and EKS-100 untouched; no transcript-derived implementation; limitations and sampling bias reported; observed vs inferred) |
| EKS-103 as next priority | Approved |
| Parallel EKS-101 implementation | Not authorised by this decision |
| EKS-103 implementation | Not authorised |
| Production changes | Not authorised |

**The Principal's ten failure cases for Slice 1 tests:**
1. Referenced decision cannot be resolved.
2. Source is unavailable.
3. Decision status is ambiguous.
4. Decision has been superseded.
5. Multiple relevant decisions create a conflict.
6. Evidence is incomplete.
7. Evidence package is delivered to the wrong destination or not delivered.
8. Evidence is delivered but consumption cannot be established.
9. Evidence assembly changes or paraphrases authoritative content improperly.
10. Output cannot be traced back to the original authoritative source.

**Sequence:** Phase 1 EKS-103 → Gate 1 (Principal review) → Phase 2 EKS-101 disposition → Gate 2 implementation authorisation.

## Outcome so far
- **Revision 1:** `d9d247f2f`.
- **Revision 2:** `29b3f9c2a` (§15–§21; transcript evidence §20).
- **Independent review: ACCEPT WITH CHANGES.**
  - **OD-1:** the deny list partly guards the database; the hook layer is inert.
  - **OD-2:** test presence misses product commits in worktrees (37 of 40); RC-8 is verified at git level.
  - **OD-3:** the reminders' denominator.
  - **OD-4:** traceability (addressed by this section).
  - **OD-5 … OD-8:** Slice 1 design.
  - **OD-9:** documentation-based claims labelled [V].
  - **OD-10:** observation streams are not committed.
- **The author's disagreement (§21):** Slice 0 should be decided separately and now. The reviewer agrees, with corrected framing.

## Gate 1 (the Principal, 2026-11-29: "Principal Commission — EKS-103 Gate 1 Actions")

| Decision | Content | Delivered |
|---|---|---|
| PD-1 | Diagnosis accepted, subject to evidence corrections; RC-8 is a core finding | report §22 corrigendum C-1 … C-11 |
| PD-2 | Slice 0 authorised, bounded to the DB-safety hook | EKS-104: RED `973fda8e2`, GREEN `9530854c8`; awaiting acceptance |
| PD-3 | Slice 1 revision 3, design only | `20261129-1800-eks-103-slice-1-revision-3-design.md`: CONFLICT_SIGNAL removed; profile-driven extraction; commit-pinned evidence; consumption ladder; failure model F-1 … F-16; tests T-1 … T-31 (S-4 golden and temporal) |
