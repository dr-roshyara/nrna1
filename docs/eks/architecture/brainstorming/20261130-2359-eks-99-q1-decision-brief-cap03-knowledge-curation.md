# EKS-99 Q1 decision brief: how CAP-03 Knowledge curation supplies PKS (enacts nothing)

| | |
|---|---|
| **Status** | **DECISION BRIEF for the Principal. PROPOSED; nothing is ratified, built or moved.** |
| **Commission** | Principal, 2026-11-30: "Accept EKS-117; prepare EKS-99 Q1". Framing: build the **existing** CAP-03 Knowledge curation; reuse the existing lifecycle and authority rules; keep EKS deterministic; human semantic review; Organisation as the pilot. |
| **Builds on (not repeated)** | Proposal revision 3 `docs/eks/architecture/brainstorming/20261127-2345-eks-q1-pks-package-supply-proposal.md` (`549a74223`), PD-1 … PD-12. Its independent review `…20261128-1000-eks-99-q1-revision-3-independent-review.md`: ACCEPT WITH CHANGES; QS-1 … QS-3; draft decision in §6. |
| **Governing records** | R-101; **R-102** (EKS–PKS principle, 2026-11-30); DEC-1 FR-11 / SR-2 ("PKS grows with the product"); BASELINE-002 **CAP-03 Knowledge curation, "not built"**; Knowledge Constitution (l.84: "AI-generated knowledge enters as `authority: generated`"; l.87: Knowledge Package); `docs/knowledge/_meta/lifecycle.md`; S2 package contract v1 |
| **Evidence of need** | Operational audit RC-D: 14 of 15 contexts have no package; the one package is a hand-made, non-authoritative pilot. PBDIGIT-209 pilot: 13 of 16 items were noise. S-5: Organisation was refused. |

## 1. What is being decided
**Q1:** how product knowledge gets into PKS, and stays current, so that EKS has something to deliver. Two layers:
- **Layer A, supply logistics** (revision 3): authority, lifecycle, ownership, location, validator, freshness, approval, supply. Mostly ready to ratify (the review's §6 draft).
- **Layer B, curation** (new, from the Principal's framing): who forms the knowledge, with what method, under which review, triggered by what. This is **CAP-03**, an existing capability in the accepted capability map, not built. **No new capability is named.**

## 2. Layer A: ratify revision 3 as the review proposed, and correct PD-4
- **D-Q1-1. Ratify** the review's §6 draft: the five principles; PD-1, PD-2, PD-3, PD-5, PD-8, PD-11; PD-6 (full or smaller alternative); PD-7; PD-9; PD-12; and **PD-10 as an integrity and traceability control only** (QS-3).
  - PD-10 detects change after approval and links content to a committed act.
  - **It does not establish who made the act.** Authenticity rests on human review of git history.
  - The wording "a forged approval gains nothing" is withdrawn.
- **D-Q1-2. PD-4 (location), on the review's corrected question:** *"Is an EKS briefing package a 'Knowledge Package' under Constitution l.87?"*
  - **Recommendation: YES → L-PORTAL** (`docs/knowledge/portal/packages/`), amending the portal README accordingly.
  - **This reverses revision 3's L-PKS recommendation**, on the review's evidence:
    - the accepted S2 v1 itself names the artefact a "Knowledge Package" and an *extension* of the existing manifest form (QS-2);
    - R-101 expressly does not settle placement (QS-1);
    - R-37 rejects a new structure without demonstrated insufficiency, and none is demonstrated;
    - `docs/knowledge` is an existing PKS location (R-101 §5).
  - **Effect:** no new folder and no renaming of the artefact. DEC-1 §8 l.244 is read as conditional (it applies only if a new structure were needed, which S2 did not require).

## 3. Layer B: CAP-03 Knowledge curation, the operating split
| Who | Does | Never |
|---|---|---|
| **EKS** (product-independent; R-101/R-102) | supplies the **method** (a curation guide), **templates** (the S2 package shape) and **deterministic validators**: `package check` (PD-8), the verbatim-extract check (EKS-110), the context-map completeness check (PBDIGIT-434 pattern) | interprets prose; decides relevance or authority; writes product knowledge into PKS on its own (DEC-1 §7.2) |
| **Curator** (an AI agent or a human, commissioned per context) | **interprets** the evidence: selects decisions, chooses operative clauses, marks critical vs by reference, records `selection_basis` and gaps | approves its own work; marks anything authoritative |
| **Semantic reviewer** (human; or an independent agent whose verdict a human confirms) | checks **selection**, not only form: does each critical item's extract carry the **operative** clause, including its permissive and conditional parts? | waives this step because validators pass. Evidence: D-210 and D-331 were verbatim and still incomplete |
| **Product authority** (the OWNERS owner; the Knowledge Manager for the schema) | accepts through the **existing lifecycle** (draft → … → approved, roles per `lifecycle.md`) and PD-10 | is bypassed. A generated package stays `authority: generated` (Constitution l.84; PD-1) |

- **D-Q1-3. Adopt this split as the CAP-03 operating model for packages**, with one addition to PD-2:
  - the gate **reviewed → approved** requires a recorded **selection review**: per critical item, "operative clause present: yes / no / partial", and its reason.
  - This is the mechanical lesson of D-210 and D-331, the only two observed curation failures.

## 4. Triggers and granularity
- **D-Q1-4. Triggers (FR-11).** Knowledge is formed or revised when:
  - **(a)** a context is first needed and has no package (refusal `MISSING_PACKAGE`): a curation candidate is recorded;
  - **(b)** a decision-record row that names a context is accepted: the package owner reviews it;
  - **(c)** a story's EP-02 closure records a "knowledge impact" (EP-02 item 6, already proposed): the owner reviews;
  - **(d)** the quarterly knowledge audit (existing EKP cadence) applies PD-6 freshness.

  **Recommendation: (a), (b) and (d) now; (c) when EP-02 item 6 is adopted.** These are human and agent duties. No automation is proposed.
- **Granularity:** stays **per context** (S2 v1; unchanged).
  - **Known limit:** context-level delivery produces noise (PBDIGIT-209: 13/16).
  - Per-task relevance is **not** decided here. Choosing a mechanism without evidence would be invention.
  - **Recorded as an open question for after the pilot (OQ-1).**

## 5. The pilot: one CAP-03 cycle for Organisation
- **D-Q1-5. Authorise a story and plan (only)** for one Organisation cycle:
  1. **evidence:** Organisation's accepted decisions and architecture;
  2. **curation:** a package drafted with the S2 template (`authority: generated`, `status: draft`), by a curator, with `selection_basis` and gaps;
  3. **validation:** `package check` and the verbatim check pass;
  4. **selection review:** the D-Q1-3 gate, recorded;
  5. **acceptance** by the product authority through the lifecycle and PD-10;
  6. **supply:** listed by the npm script (PD-5), placed per D-Q1-2;
  7. **consumption:** an Organisation briefing **delivers** instead of refusing, shown by its **EKS contribution record** (EKS-117);
  8. **feedback:** one trigger (D-Q1-4 b or c) exercised on a later Organisation decision or story.
- **Measured against EKS-100.** Recorded as a change point, with no causal claim.
- **Why Organisation:**
  - it is mapped (PBDIGIT-434);
  - it has no package;
  - S-5 was refused there;
  - it is where current work is.
- **Prerequisites:** D-Q1-1, D-Q1-2, D-Q1-3. Implementation dependencies ID-* from revision 3 §7.2 (e.g. `package check`) are needed only as far as the pilot uses them, each separately authorised and test-first.

## 6. What this brief does not do
- It moves, renames and builds nothing.
- It adds no capability name.
- It does not decide channel 2 or per-task relevance.
- It does not touch EKS-114, EKS-116 or LCOM4.

## 7. Decisions for the Principal (summary)
| # | Decision | Recommendation |
|---|---|---|
| D-Q1-1 | Ratify revision 3 per the review's §6 draft (PD-10 as integrity only) | **Yes** |
| D-Q1-2 | PD-4: a briefing package **is** a Knowledge Package → **L-PORTAL** | **Yes** (reverses revision 3) |
| D-Q1-3 | CAP-03 operating split; the selection-review gate in PD-2 | **Yes** |
| D-Q1-4 | Triggers (a), (b), (d) now; (c) later | **Yes** |
| D-Q1-5 | The Organisation pilot: story and plan only | **Yes** |
| OQ-1 | Per-task relevance | after the pilot, on evidence |

## 8. Evidence limits
- The two curation failures (D-210, D-331) come from one curator (this EKS line of work) and one package.
- The noise figure comes from one task.
- L-PORTAL's tooling impact (portal README; knowledge-graph labelling `global`, QR-16) is taken from revision 3 and the review, not re-verified here.
