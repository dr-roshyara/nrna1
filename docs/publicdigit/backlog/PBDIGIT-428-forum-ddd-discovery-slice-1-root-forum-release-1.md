# PBDIGIT-428: Forum DDD Discovery — Slice 1 (what root Forum Release 1 needs), Slice 2 recorded

**Status:** ✅ **DONE (2026-11-28): the gate is decided as D-445** (M-1 = b posting in the minimum target; M-2 = a the moderation minimum only; M-3 = b one slice); records corrections routed to PBDIGIT-424 items 13–17; **no implementation authorised** · created 2026-11-28 by Session A · **RE-SCOPED 2026-11-28 by the Principal ("R1 decision gate (Recommended)"): a root-Forum R1 decision gate, not a new discovery — gate plan `docs/plans/20261128-1103-forum-r1-decision-gate-plan.md` (CANDIDATE); the review's idea → agenda material goes to PBDIGIT-347 as input** · **no code, no implementation authorised** · **Context:** Deliberation / Forum (owner, as already decided; confirmed by the inventory) · **Origin:** the Principal DDD Architect's review "PublicDigit Forum — DDD Discovery, Democratic Deliberation & Idea-to-Agenda" and the operating-protocol response (2026-11-28), both adopted by the Principal; run **in parallel with S-3** (the Principal, 2026-11-28: "Both in parallel") · **Minimum journey:** the root Forum is the last step (D-423, D-442).

## Why
The Forum should be PublicDigit's **deliberative engine**: members learn, discuss, develop ideas and prepare matters for legitimate formal decision. Earlier work decided the Forum's structure and access (about 40 decisions mention the Forum or Deliberation). It did not fully discover the Forum as a democratic deliberation capability, or the boundary between deliberation and formal decision-making. Building the root Forum without that discovery risks:
- treating popularity as authority;
- moderators acquiring decision power;
- proposals changing silently after submission;
- Governance's agenda rules being decided inside the Forum.

## What
**Slice 1, discovered now:** what root Forum Release 1 needs. Built on a canonical-discovery inventory of the existing decisions (consume or extend, never re-create). The discovery areas:
- F-01 purpose and boundaries;
- F-02 member participation;
- F-03 topics and discussion;
- F-07 legitimacy safeguards;
- F-09 the Governance handoff boundary;
- F-10 moderation and accountability;
- F-12 the minimum R1 scope.

Its deliverables:
- the ubiquitous-language additions;
- the context-map position;
- member journeys for R1;
- the legitimacy invariants;
- the R1 scope and an explicit deferred list;
- numbered decision questions for the Principal.

**Slice 2, recorded and not planned now:** the idea → proposal → agenda lifecycle (F-04 to F-06, F-08) and knowledge preservation (F-11). It is part of R1 only if the Principal decides so.

**Boundary:** agenda pathways (who may put a matter on a congress or committee agenda, and on what threshold) are **Governance's constitutional rules**. Forum discovery frames them as questions; it does not decide them.

## Progress
- [x] **Canonical-discovery inventory** (`docs/publicdigit/architecture/reviews/2026-11-28-pbdigit428-forum-canonical-discovery-inventory.md`): F-01, F-02, F-07, F-10 (for R1) and F-12 COVERED; F-03 … F-06, F-08, F-09, F-11 PARTIAL; no Deliberation code exists. **An earlier discovery story exists: PBDIGIT-347** (hybrid forum; Q-D1 … Q-D5 open). Ten tensions found, two of which block a root-Forum R1 design (D-423 (3) "read-only first" undecided against "knowledge-sharing"; D-423's exclusion of moderation infrastructure against D-150 / D-158 / D-167). **Scope re-set awaits the Principal** (no plan written).
- [x] Gate plan written: three unresolved matters M-1 (knowledge-sharing vs read-only), M-2 (the moderation minimum), M-3 (D-423 (3) sequencing), each with references, consequence, options, trade-offs, a recommendation and the decision required; **not implementation authorisation; D-442's order unchanged; S-3 stays the priority**
- [x] The Principal's answers → **D-445** → records actions (PBDIGIT-347 input `315ec8f6e`; PBDIGIT-424 items 13–17; roadmap FWJ-F1) → **story done**
- ~~Slice 1 discovery record~~ (superseded by the re-scope; the existing decisions already cover it)

## Acceptance
- An inventory-grounded discovery record, with every claim cited and decided rules kept apart from proposals.
- Questions numbered for the Principal.
- An independent review.
- The Principal's decisions recorded.
- No implementation.

## Not in scope
Forum implementation; UI design; Governance's agenda rules; Slice 2 design; analytics; geography-scoped forums.

**Traceability:** D-423, D-442; the existing Forum / Deliberation decisions (inventory to list them).
