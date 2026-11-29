# System anatomy, Round 1: plan (EKS-109)

| Field | Value |
|---|---|
| **Status** | **ROUND 1 COMPLETED AND ACCEPTED** (P-109-1, 2026-11-29): Revision 3, `21648490a`, is the read-only baseline. **Round 2 awaits a separate Principal decision; not authorised.** Scope and exclusions below are unchanged. (Plan approved by the Principal's Round 1 commission, 2026-11-29.) |
| **Story** | `docs/knowledgeos/backlog/EKS-109-system-anatomy-registry-reconciliation.md` |
| **Risk tier** | R0 (documents only) |

Engineering briefing: skipped — not a product change (a read-only inventory of AI-platform and knowledge artefacts)

## 1. Senior DDD Architect review of the Principal's analysis

**Agreed:**
- Observe the whole before designing parts.
- Classify by responsibility, not technology.
- Never confuse mechanism, artefact, responsibility and component.
- Every component needs a contract: purpose, inputs, outputs, authority, failure behaviour, forbidden responsibilities.
- Isolate → understand → connect, and Round 1 is inventory only.

**Disagreements and refinements:**

| # | Point | Position |
|---|---|---|
| L-1 | **Inventing PKS-1 … 5 / EKS-1 … 6 categories** | **The classification model already exists and is Accepted:** ADR-AIP-01's chain capability → component → asset → binding, with stable ids. ADR-AIP-02 (Product Primacy) is also Accepted. The Principal's PKS-1 … 5 and EKS-1 … 6 become **candidate capabilities, mapped onto CAP-nn**, not a parallel taxonomy (ES-005.4). |
| L-2 | **"A verified inventory" from scratch** | The **Platform Registry is the canonical inventory**, and the registry-first rule is binding. Round 1 is a **reconciliation**: registry (8 CMP / 19 AST, last changed 2026-08-24) vs reality (16 hook commands; the EKS Python CLI, unregistered). The drift is itself the first finding: the binding rule was not followed for later EKS work. |
| L-3 | **One inventory for PKS and EKS** | R-42 keeps the registry to AI-platform assets. PKS artefacts belong to knowledge governance (Knowledge Constitution, knowledge cards). Round 1 lists both, each **against its own canonical home**, and never registers product artefacts as platform assets. |
| L-4 | **Rounds 3–4 (PKS strategic and tactical integrity)** | PublicDigit-lane work. Not EKS-109 (as answered earlier: a reconciliation of the existing strategic artefacts, under its own PBDIGIT story). |
| L-5 | **Nine rounds under the methodology freeze** | Only Round 1 is planned here. Round 2 and later are decided on Round 1's evidence. EKS-108 continues in parallel. |
| L-6 | **The illustrative JSON contract** | The briefing already returns a structured JSON contract: outcome, refusals, candidate contexts, items with sources (EKS-85). Round 2 assesses the **existing** contract against the Principal's properties before anything new is proposed. |

## 2. Method (read-only)
1. Read the registry, ADR-AIP-01 / 02 / 03 and the EKS baseline.
2. Enumerate what exists:
   - `.claude/settings.json` hooks and permissions;
   - `.claude/scripts/*`, `.claude/skills/*`, `.claude/agents/*`;
   - `scripts/knowledgeos/governance/engineering_path/`;
   - `package.json` scripts and `.husky/`;
   - `pks/`, `docs/knowledge/schema/`, the packages, CLAUDE.md and AGENTS.md.
3. For each element, record:
   - its kind in the AIP-01 vocabulary;
   - its registry id or "unregistered";
   - the owner, per the evidence;
   - its purpose, quoted from its own header or docs;
   - its inputs and outputs;
   - whether it reaches the model (from the harness analysis);
   - its status.
4. List the drift: registered but gone, present but unregistered, and status mismatches.
5. Have an independent reviewer check the table against the repository; the review is recorded verbatim.

## 3. Deliverables and checklist (after approval)
- [x] T-1 Anatomy table and drift list (`docs/eks/architecture/brainstorming/20261130-0230-eks-109-system-anatomy-round-1.md`).
  - Revision 1 `9ab9a822d`, Revision 2 `51ee59561`, Revision 3 `21648490a`.
- [x] T-2 Independent check: T-2 review `8f323694f` (RETURN FOR CORRECTION) and the focused re-check `932eaf7aa` (ACCEPT WITH REMAINING CORRECTIONS).
- [x] T-3 Round 2 questions Q-R2-1 … Q-R2-6, stopped at the Principal. **P-109-1: Round 1 accepted; Round 2 not authorised.**

## 4. Risks
| Risk | Mitigation |
|---|---|
| Another research round | Inventory only; one document; capped at Round 1 |
| Registering by enthusiasm | No registry edit. Drift is reported, and registration is a separate binding decision. |
| PKS and EKS ownership blurred | L-3: each element is assessed against its own canonical home |

## 5. Open questions (Principal)
- **Q-1:** approve this plan with L-1 … L-6?
- **Q-2:** should the registry drift be resolved later by registering the missing assets, or by narrowing the registry's scope through a new ARB ruling? This is not decided in Round 1.

## Traceability
- The Principal's analysis of 2026-11-29.
- ADR-AIP-01, ADR-AIP-02.
- `.claude/platform/registry.yaml`; R-42.
- The EKS baseline of 2026-08-01; KOS-AIP04 discovery.
- EKS-102, EKS-103; the harness analysis.
