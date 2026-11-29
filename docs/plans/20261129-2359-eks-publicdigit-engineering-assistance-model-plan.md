# EKS–PublicDigit engineering assistance model and first pilot: plan (EKS-108)

| Field | Value |
|---|---|
| **Status** | **CANDIDATE: awaiting the Principal's approval.** Approval applies to this plan, not just to the idea. |
| **Story** | `docs/knowledgeos/backlog/EKS-108-eks-publicdigit-engineering-assistance-model.md` |
| **Risk tier** | **R0**: documents only. Classifier run on `docs/knowledgeos/backlog/EKS-108-…`, `docs/plans/…-plan.md` |

Engineering briefing: skipped — not a product change (an EKS architecture design; no production code)

## 1. Senior DDD Architect review of the Principal's analysis

**Agreed:**
- **The boundary.** PublicDigit owns its architecture; EKS guides, constrains and verifies. This matches R-101 (PKS supplies and EKS stays product-independent) and the "records, never decides" rule.
- **Retrieve knowledge when it is relevant, not load it indiscriminately.** EKS-103 measured the alternative: the session injection is about 983 KB, of which only a 2 KB preview reaches the model.
- **Proportional governance.** EKS-104 shows what the full gate sequence costs: twelve-plus commits and five verifications for a 60-line hook. That rigour should be reserved for high-risk changes.
- **Pilot before building.** A capability should earn its place through evidence.

**Disagreements and corrections (stated first):**

| # | Point | Position |
|---|---|---|
| X-1 | **It reads as greenfield.** "Build a knowledge layer", "implementation architecture brief" | **Most of it exists; extend, never duplicate (ES-005.4).**<br>• `eks:briefing` with knowledge packages.<br>• The Membership pilot package draft (`20261127-2130-eks-s2-membership-pilot-package-draft.md`, non-authoritative).<br>• EKS-99 Q1, PKS package supply: **held**.<br>• The EKS-103 Slice 1 revision 3 design: decision evidence for review, awaiting Gate 2.<br>• The risk classifier and the A′ plan lines.<br>The "brief" is roughly briefing + decision evidence + the plan. The design must start from this inventory. |
| X-2 | **The gap is delivery, not knowledge** | EKS-103's verified root causes are operational: output channels that never reach the model (RC-1); reviewers received 0 of 47 EKS inputs; worktree blindness (RC-8). A brief nobody receives repeats the LCOM4 pattern.<br>**The pilot must define and observe the delivery channel first.** EKS-104 itself shows a channel that worked: content written into the commission text of a subagent. |
| X-3 | **EKS-100 contamination** | EKS-100 observes the next ten PublicDigit tasks under the current EKS. Its cohort is open, with 0 of 10 entered. An EKS-assisted pilot changes what the agent receives, which would contaminate that cohort (the CL-5 lesson).<br>**The Principal decides the sequencing:** run the pilot after EKS-100, or exclude pilot tasks from the cohort and mark them. It is not decided by this plan. |
| X-4 | **The authority status of "constraints"** | The Principal's examples ("Membership authority must not be duplicated in Newsletter" …) must trace to accepted decisions. The main decision record's header reads **"PROPOSED discovery evidence. Not accepted, not ratified."**, while individual rows carry their own capacity (for example "[D][PO]").<br>EKS must show each constraint's **source status verbatim** and must never upgrade a proposal into a rule (EKS-102 C-3). |
| X-5 | **Pilot size** | "Membership → Newsletter → Forum" is a journey, not a pilot. **One bounded Membership task** with its own story is enough to learn from. |
| X-6 | **Methodology freeze** | CLAUDE.md freezes protocol refinement except where PublicDigit implementation exposes a genuine deficiency. This direction is justified by PublicDigit delivery, so it fits, but the design must add **no new protocol**. It reuses EP-01, the plan lines and the commission. |
| X-7 | **The P1 item** | "EKS-104 decision and bounded closure" is already done (`a1e106af3`). |

## 2. Questions the design answers
1. **The model.** Who does what in each of the nine phases. Which existing EKS capability serves each phase, and which phases have none.
2. **Knowledge sources.** Which PublicDigit sources are authoritative for strategic DDD, identity, membership and governance, and what their status is. How a constraint is cited with that status.
3. **Delivery.** How the brief reaches the engineering agent and the reviewer (commission text vs. briefing CLI vs. a hook), and how delivery is observed (the EKS-103 consumption ladder).
4. **The pilot.** One Membership task:
   - which task (the Principal chooses, from the roadmap);
   - what the brief contains;
   - what the EKS review checks;
   - what is measured, against which baseline;
   - success and stop criteria.
5. **Interaction with EKS-100, EKS-103 Slice 1 and EKS-99 Q1:** does the pilot use Slice 1's minimal decision evidence, and does it un-hold Q1?
6. **Proportionality.** Which change classes get a light brief, and which get the full gate sequence.

## 3. Method
- **Read only:**
  - the EKS capabilities and their documents (briefing, packages, the classifier, Slice 1 revision 3, EKS-99 Q1);
  - the PublicDigit roadmap and the authoritative architecture sources (located, not reviewed);
  - EKS-100, 102, 103 and 104 evidence.
- **No code, no hook change, no package authoring.**
- **Documentation placement:** resolved by `php scripts/doc-placement.php`. The default is `docs/eks/architecture/brainstorming/`, as for EKS-103.

## 4. Deliverables
1. The design document, labelled [V]/[I]/[H]/[R]/[P]: the model, the discovery map, the pilot design and the decisions.
2. An independent read-only review, recorded verbatim.
3. Story, CONTEXT and session-log updates; a commit per step; **stop** at the Principal.

## 5. Task checklist (after approval)
- [ ] T-1 Canonical-discovery map (X-1).
- [ ] T-2 Assistance model and delivery design (X-2).
- [ ] T-3 Knowledge-source authority map (X-4).
- [ ] T-4 Pilot design (X-3, X-5).
- [ ] T-5 Decisions register; commit.
- [ ] T-6 Independent review; record it; commit; stop.

## 6. Risks
| Risk | Mitigation |
|---|---|
| Another design round with no delivery | The pilot is the output. The design stays bounded to what the pilot needs. |
| EKS presenting proposals as constraints | Source status is shown verbatim (X-4) |
| Contaminating EKS-100 | Principal decision Q-1 |
| Building a platform by enthusiasm | Canonical discovery first; nothing is built in EKS-108 |

## 7. Open questions (Principal)
- **Q-1:** the pilot relative to EKS-100: after the cohort, or excluded and marked?
- **Q-2:** which Membership task becomes the pilot? Or should the design propose candidates?
- **Q-3:** may the pilot use the EKS-103 Slice 1 minimal decision evidence, which needs its own Gate 2? Or should it start with the briefing alone plus commission-text delivery?
- **Q-4:** approve this plan with disagreements X-1 … X-7?

## Traceability
- The Principal's analysis of 2026-11-29.
- EKS-100, EKS-102, EKS-103 (RC-1, RC-8; Slice 1), EKS-104, EKS-99 Q1.
- R-101; ES-005.4; the methodology freeze (CLAUDE.md).
