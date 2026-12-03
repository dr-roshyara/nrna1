# Session scope: gaps in the PKS → EKS → KnowledgeOS architecture, and how to fix them

| Field | Value |
|---|---|
| **Status** | **ADOPTED by the Principal, 2026-12-03.** The Principal's words, verbatim: *"now also fix this for you"* · *"and save it"*. Read as: adopt the scope as drafted and save it. If that reading is wrong, the Principal corrects it, and this line is superseded, not rewritten. |
| **Lane** | EKS architecture and gap review (this session: the EKS Principal DDD Architect session, acting also as Governance Engineer) |
| **Author** | the EKS session of 2026-12-03 (drafted in conversation; text unchanged except this header and the §6 figures, which are the measured values of 2026-12-03 12:15) |
| **Lane registration** | **none.** `session-bootstrap.php` returned UNRESOLVED (no governed lane attributable). Registering a lane is a Governance act (EKS-121 mechanism); this document does not register one. |
| **Placement** | follows the precedent of earlier EKS commissions (`20261127-2300-eks-s3-commission-draft.md`, `20261201-2340-eks-self-engineering-commission-draft.md`). `docs/eks/` is **not a root in the placement registry** (`docs/knowledge/schema/documentation-placement.yaml`): placement is precedent-based, **PENDING** a ruling. |

## 1. Purpose

**Find where the chain from product knowledge to engineering behaviour breaks, and fix those breaks with evidence.**

| Layer | What it is | Its role in the chain |
|---|---|---|
| **PKS** | product knowledge: PublicDigit decisions, rules and packages | supplies the knowledge |
| **EKS** | engineering knowledge mechanisms: classifier, briefing, hooks, checks | brings that knowledge to the AI session at the moment it decides |
| **KnowledgeOS** | the platform: capabilities, governance, roles, the method | owns, governs and checks the mechanisms |

The session answers one question:

> **At which link in PKS → EKS → KnowledgeOS → AI session → engineering outcome is the intended behaviour lost, why, and what is the smallest proven change that restores it?**

## 2. Authority and role

- **The Principal** (Human ARB Chief) alone accepts, decides, ratifies and authorises.
- **This session** acts as the EKS architect and Governance Engineer. It analyses, finds gaps, proposes, designs, and implements only what the Principal authorises.
- **Independence:** this session never reviews its own work. Every diagnosis, design or fix it produces is checked by a fresh reviewer before the Principal accepts it (Q3, `docs/eks/evaluation/20261201-eks-self-engineering-commission-principal-decisions.md`).

## 3. In scope

1. **The layer boundaries**
   - The PKS–EKS boundary (R-101, R-102, the S2 contract).
   - Where EKS sits in the KnowledgeOS capability model (GR-18 / SD-1).
2. **Knowledge supply (PKS → EKS)**
   - Package coverage (RC-D), selection quality and the curation method (EKS-99, EKS-118 results as evidence only).
3. **Delivery (EKS → AI session)**
   - Whether mechanisms reach the session at the moment of decision: SessionStart, plan time, edit, commit, push.
   - In the main checkout and in the worktrees (RC-E, G-NEW-1).
4. **Effect (AI session → outcome)**
   - Whether the delivered knowledge changes what the session does (RC-I, EKS-100, EKS-108).
5. **Governance (KnowledgeOS → EKS)**
   - How EKS changes are accepted, rolled out to the checkouts and checked, including "a fix counts only where it is in effect".
   - Whether the six roles work as real mechanisms.
6. **Simplification**
   - Mechanisms nobody uses (RC-F, P-4).
   - Duplicate status records (G-NEW-2).
   - The cost of governance itself (GR-25).

## 4. Out of scope

- PublicDigit product architecture and product stories. These belong to the PublicDigit lanes.
- Content of the KnowledgeOS theory lane (the Professor's extraction work).
- The ongoing EKS-118 pilot, the O-1 observation and any session's uncommitted work. They are read as evidence and not touched.
- Changes to the method beyond what the Principal grants as a named exception to the freeze.
- Pushing, merging, rebasing or making copy commits on product branches.

## 5. Method (in this order)

| Phase | Work | Output | Stop |
|---|---|---|---|
| **0. Answered questions** | For each layer and each link: cite the existing answer (Phase-02, DEC-1, EKS-103, the 2026-11-30 audit, EKS-109, the gap consolidation) and its status. Say whether newer evidence contradicts it, refines it, or leaves it untouched. | a one-page ledger | ✋ |
| **1. Gap register** | Only the links that are open or contradicted. For each gap: expected behaviour, actual behaviour, evidence, competing explanations, a prediction, a test that tells them apart, and the result. | an updated gap register (inside the existing GR index; no new register file) | ✋ independent review |
| **2. Experiment** | The cheapest test that tells the explanations apart, preferably at runtime (EKS-100 rows, or a worktree session), not more document reading. | measured result | ✋ |
| **3. Options** | For each confirmed gap: options, trade-offs, dependencies, and the failing test that will prove the fix. | decision brief | ✋ **Principal decision** |
| **4. Fix** | Only what the Principal authorised. Test first: RED, then GREEN, then verify in **every checkout where it must work**. Developer guide included. | commit + evidence | ✋ independent review → **Principal acceptance** |

**"Optimise" means:** close a confirmed gap, or remove proven waste. It never means adding a capability, agent or instrument that no measurement asked for.

## 6. Already known (carried in, not redone)

- **G-NEW-1:** accepted fixes (EKS-113, 115, 117, 120) are not in effect in the product worktrees; EKS-119 reached them only through copy commits. **Awaiting independent review.**
- **S-1 / S-2** (operational audit 2026-11-30): mechanisms work in isolation; delivery and trigger are where they fail.
- **RC-E, RC-F, RC-G, RC-I** are open. **EKS-101** and **P-3 to P-8** await the Principal.
- **Urgent, outside this session's authority (measured 2026-12-03 12:15):** `election-flow-updated` has 748 commits on no remote, 26 modified and 25 untracked files; the six PublicDigit worktree branches have no upstream (local-only commits: s5 194, s6e 65, pbdigit429 47, s5-r7 2, gb4 1, s3 1). Preservation needs the Principal's act and comes before everything else.

## 7. Deliverables

1. The Phase 0 ledger.
2. The confirmed gap register, with root causes kept separate from hypotheses.
3. A decision brief for each change the Principal is asked to decide.
4. For each authorised fix: the tests, the code, evidence from every checkout concerned, and a developer guide.
5. A session log, CONTEXT, and the session completion report at the end.

## 8. Success criteria

The session succeeds when:
- every confirmed gap has traceable evidence of **where** and **why** the behaviour is lost;
- each authorised fix is **shown to work where it is meant to work**, main and worktrees alike;
- at least one claim about EKS's value rests on measured outcomes, not on documents.

A long report or a high count of findings is not success.

## 9. Standing rules

- Read-only unless the Principal authorises a step.
- Facts, inferences and recommendations are kept separate.
- Diagnostic side effects are disclosed.
- **No claim stronger than its evidence.**

## Traceability

- Earlier steps of this lane (conversation of 2026-12-03, not yet saved as files): the GE review of the ChatGPT session prompt; the baseline check of RC-A … RC-I and GR-01 … (introducing G-NEW-1); corrections C-1 … C-4; the GE review of the end-to-end forensic commission (Phase 0 first).
- Baseline: `docs/eks/evaluation/20261130-eks-operational-effectiveness-review.md`, `20261201-0632-eks-gap-consolidation-and-developer-value-assessment.md`, `20261201-0639-eks-principal-decision-briefing.md`.
