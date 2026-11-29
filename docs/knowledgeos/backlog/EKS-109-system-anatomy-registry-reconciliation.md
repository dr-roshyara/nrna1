# EKS-109 — System anatomy, Round 1: reconcile the accepted platform model with what actually exists (read-only)

- **Raised:** 2026-11-29.
- **Source:** the Principal's "isolate, understand, connect" analysis (2026-11-29): *"Start with Round 1: System Anatomy … a verified inventory of the actual PKS, EKS and Claude Code integration components, using repository evidence."*
- **Class:** investigation (read-only). R0. Plan: `docs/plans/20261130-0200-system-anatomy-round-1-plan.md`.
- **Status:** **ROUND 1 ACCEPTED (baseline only)** — Principal decision **P-109-1**, 2026-11-29. **Round 2 NOT AUTHORISED.**
- **Status history:** plan approved by the Principal's Round 1 commission (2026-11-29). T-1 Revision 1 (`9ab9a822d`) → T-2 independent review, RETURN FOR CORRECTION (`8f323694f`) → Revision 2 (`51ee59561`) → focused independent re-check, ACCEPT WITH REMAINING CORRECTIONS (`932eaf7aa`) → Revision 3 (`21648490a`), bounded corrections with no further review by commission.

## Principal decision P-109-1 (2026-11-29, "Principal Commission — EKS-109 Round 1 Revision 3 Acceptance and Record Synchronization")
**Accepted:** `docs/eks/architecture/brainstorming/20261130-0230-eks-109-system-anatomy-round-1.md`, **Revision 3, commit `21648490a`**. It is the accepted read-only baseline for EKS-109 Round 1 (System Anatomy and Registry Reconciliation).

**This acceptance is limited to the report and its findings as a baseline. It does NOT constitute:**
- acceptance of every architectural interpretation in the report;
- resolution of Q-R2-1 … Q-R2-6;
- authorisation to remediate RD-1 … RD-10;
- authorisation to modify or re-register assets;
- authorisation to change hooks, settings, scripts or architecture;
- authorisation for Round 2;
- authorisation to change PKS or PublicDigit architecture.

**The Principal's position on the Round 2 questions (recorded, not decided):**

| Question | Position |
|---|---|
| Q-R2-1: where EKS belongs | investigate in Round 2 |
| Q-R2-3: ADR-C3, registry-first scope for hook wiring | investigate in Round 2 |
| Q-R2-6: AST-017 … 019 in BC-7 / CAP-14 | keep explicit; investigate separately, after BC-7's responsibility and boundaries |
| Q-R2-2, Q-R2-4, Q-R2-5 | defer |

**Next:** return to the PublicDigit delivery priority (the minimum target journey). Revisit Round 2 when there is a genuine architectural need and sufficient priority.

## Business need
Before redesigning anything, every PKS, EKS and Claude Code integration element must be classified correctly as one of: responsibility, capability, component, asset, mechanism or knowledge artefact. Each needs a purpose, a boundary and a contract.

## Canonical discovery (decides the method) [V]
- **ADR-AIP-01** (Accepted, Chief ARB, 2026-07-08) already defines the classification:
  - Strategic DDD → engineering domain → capabilities (CAP-nn) → components (CMP-nnn) → assets (AST-nnn) → provider binding;
  - stable ids;
  - a **binding registry-first rule** ("register the component/asset … first").
- **ADR-AIP-02** (Product Primacy) is Accepted.
- **Platform Registry** `.claude/platform/registry.yaml`: 8 CMP and 19 AST entries, last changed **2026-08-24**.
  - The EKS Python CLI (`eks_path.py`: classify, briefing, rules, principles, briefing-reminder) and most of the 16 hook commands in `settings.json` are **not registered** (`eks_path` / `briefing` do not appear in the registry).
  - So the binding registry-first rule has **drifted** for later EKS work.
- **Prior inventories:**
  - the EKS current-architecture baseline (`docs/knowledgeos/brainstorming/20260801-1231-…`, a reconstruction);
  - KOS-AIP04 capability discovery (PROPOSAL);
  - the EKS-103 capability inventory (§4);
  - EKS-102 §2.4 (knowledge structure);
  - the harness analysis (`20261130-0130-…`).
- **R-42:** the Registry covers AI-platform assets only, **not** project-side artefacts. PKS artefacts are governed by the Knowledge Constitution and knowledge cards (`docs/knowledge/`).

## Scope
A reconciliation of three things:
1. the accepted model (AIP-01 vocabulary);
2. the registry;
3. what actually exists (hooks, CLIs, skills, agents, scripts, knowledge artefacts, schema, packages).

Each element is classified **in the AIP-01 vocabulary**. The registry gap is listed.

## Non-goals
- No registry edit (that is a binding change).
- No redesign.
- No new taxonomy.
- No PKS strategic or tactical review (that is the PublicDigit lane).
- No code.

## Deliverables
1. The anatomy table: element · kind (capability / component / asset / mechanism / knowledge artefact) · registered id or "unregistered" · owner · purpose (from evidence) · inputs and outputs · reaches the model? · status.
2. The registry drift list.
3. Questions for Round 2 (responsibility isolation).
4. An independent read-only check of the table, recorded verbatim. Then stop.
