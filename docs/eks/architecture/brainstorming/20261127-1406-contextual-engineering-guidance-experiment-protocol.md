# Contextual engineering guidance experiment: protocol and task selection

| Field | Value |
|---|---|
| **Kind** | Experiment preparation (documentation only). **It decides nothing and authorises nothing.** No tooling, no code, no EKS increment |
| **Commission** | The Principal DDD Architect's review of 2026-11-27, *"APPROVE WITH REVISIONS: a read-only/bounded validation preparation followed by a controlled experiment, subject to task selection and Principal approval"*, accepted by the Principal |
| **Story** | `EKS-73` (`docs/knowledgeos/backlog/EKS-73-contextual-engineering-guidance-experiment.md`) |
| **Author** | Claude Code (Opus 5.5). It wrote the EKS work under test and **must not run any experiment arm** (§5.4) |
| **Placement** | PENDING (as for this folder; plan rev 3, OQ-5) |

## 1. The question

> Does relevant, grounded **PKS** information and reusable **EKS** engineering knowledge materially improve an AI agent's engineering decisions on a real PublicDigit change, beyond its normal pathway (repository discovery plus `CLAUDE.md`)?

**What it can show:** whether supplied context improves one real engineering decision.
**What it cannot show:** that EKS, as a system, performs reusable contextual reasoning across tasks. One run gives direction, not proof.

## 2. The review this protocol replaces (my validation-design review, as amended)

My read-only review (delivered in chat, 2026-11-27, not saved separately) is **superseded by this document**. Its findings are kept only as amended by the Principal's review:

| My finding | Status after the Principal's review |
|---|---|
| The LCOM4 pathway: computed, not stored, not shown, not delivered to the agent | **Kept** as the strongest evidence. The precise operational chain and the relationship of the two implementations are **not established** (Principal Gap 2); recorded as open questions in `EKS-74` |
| "Make LCOM4 reach the agent" as the first EKS instruction capability | **Withdrawn** (Gaps 1 and 10). A metric is an input, not engineering knowledge. Deferred as `EKS-74`, framed as *measurement availability* |
| The 943 KB injection "has zero effect" | **Reworded** (§3, D-1) |
| Attribution by source tags | **Kept as provenance only**, not causality (Gap 5) |
| Historical pilot round-trips as a comparison | **Dropped** as a control (Gap 8); kept only as context |
| "At least one measurement changes a design choice" | **Dropped** (Gap 8): it rewards metric-driven design |

## 3. Disagreements with the Principal's review (stated first)

I accept the review. Four points where I disagree or add:

**D-1. The injection (Gap 3): the evidence is stronger than a terminal preview.**
- After this session's compaction, the harness delivered the SessionStart output **into the model's own context** as: *"Output too large (935.8KB). Full output saved to: <file> … Preview (first 2KB)"*, followed by the first 2 KB of `MEMORY.md`.
- That is the model-context mechanism itself, not a UI rendering. **Verified:** about 2 KB of about 936 KB enters the context automatically. The rest reaches the agent only if it chooses to open a 936 KB file, which it cannot read whole.
- **The Principal is right that "zero" was too strong:** the first 2 KB and a pointer arrive.
- **Corrected claim:** *about 99.8 % of the injected content does not enter the agent's context automatically.* This remains not authorised for repair (the Principal's §7).

**D-2. Two arms still cannot separate PKS from EKS (Gap 4).**
- The Principal's revised design gives the guided arm **both** PKS and EKS. A better guided plan could come from either.
- Your thesis is *"PKS first, then EKS and PKS instruct the agent"*. Testing it needs the two separated.
- **Proposal:** an optional third arm (§5.1): **A** baseline · **B** PKS only · **C** PKS + EKS. The cost is one more plan-only session. **The Principal decides** whether to run two arms or three.

**D-3. The comparison should be blind on first reading.**
- The Principal judges (agreed). But if the plans are labelled "baseline" and "guided", the reading is biased; the guided plan also carries source tags that reveal it.
- **Proposal:** the plans are given random letters, and the source tags are moved to a separate appendix the Principal opens **after** scoring (§6).

**D-4. A reference correction.**
- The review names *"PBDIGIT-411"*. My report meant **the next slice of plan D-411** (the first working journey). **PBDIGIT-411** is a different, unauthorised follow-up. This protocol uses the slice names (S-3, S-2b, …).

## 4. Task selection (the Principal's seven criteria)

**A precondition the review did not name:** a task whose plan has **already been written and reviewed** cannot provide a clean baseline. Its decisions are already in the repository, so the baseline arm would discover them rather than make them.

| Candidate | Business value | Architecture relevance | PKS quality | Bounded | Verifiable | Risk | Learning potential | Usable? |
|---|---|---|---|---|---|---|---|---|
| **S-3: the Organisation person record and contacts** (D-411) | **High:** critical path to import (S-5) and the newsletter (S-7); acceptance A-7 | **High:** ownership Organisation vs Identity; contact address vs login address; persistence shared with PL-13 P2; member number (D-413); personal data | **High:** strategic and tactical design (2026-11-10), technical contract, D-392, D-413, Architecture-for-Flow rounds | medium (plan-only arms are bounded) | **Yes:** fitness tests, D-numbers, the technical contract | plan-only: none. Implementation: not authorised | **High:** real design choices, no plan yet | **Recommended** |
| **S-2b: the G-5 standing determination** (D-390) | High: prevents the empty audience (D-384) | High: a separate part, evidence, lifecycle | High | medium | yes | none (plan-only) | high | **Alternative** |
| PL-13 P3a (PBDIGIT-416) | high | medium | high | small | yes | none | **low:** plan Rev 2.3 already accepted | **No** (contaminated) |
| PBDIGIT-415 | medium (legacy, D-331/D-160) | medium | medium | small | yes | needs production data to choose | low: a decision, not a design | **No** (a Principal decision first) |
| PBDIGIT-382 | **low** | low to medium (exception rendering) | low | small | yes | none | discovery, not architecture | **No** (fails business value) |

**Recommendation: S-3**, with S-2b as the alternative. Conditions:
1. **Session A owns the D-411 work.** The Principal confirms that the experiment's plan-only arms may target S-3, and that the selected plan may become S-3's EP-01 plan candidate.
2. **The arms produce plans only**, in an experiment folder, never in `docs/plans/` or `app/`.
3. **Implementation (phase 4) needs its own go**; S-3 is not authorised today.

## 5. Design

### 5.1 Arms

| Arm | Receives | Purpose |
|---|---|---|
| **A: baseline** | the task statement; the normal pathway (repository, `CLAUDE.md`) | what the agent does today |
| **B: PKS** *(optional, D-2)* | A + the **PKS extract** (§5.2) | the effect of product grounding |
| **C: PKS + EKS** | B + the **EKS pack** (§5.3) | the effect of engineering knowledge on top |

Two-arm variant (the Principal's design): **A** and **C** only.

**Held constant across arms:** the model; the task statement (word for word); the output template (§7); the instruction "plan only, no code"; a fresh session each; the same repository commit.

### 5.2 The PKS extract (product grounding; at most about 3 pages)

- **Facts only, no recommendations.** Each fact is labelled **declared** (decided or written), **observed** (exists in code or data) or **evaluated** (a check compares the two), with its reference.
- **Content:** the journey and its acceptance line (A-7); the applicable decisions (D-392, D-411 §5, D-413, and the others the design cites); the S-3 strategic and tactical design; the technical contract; the relevant fitness tests and `deptrac` rules; the existing Organisation persistence; the Architecture-for-Flow components S-3 serves.
- **Measurements:** included only as observed facts with their limits stated (e.g. an LCOM4 value is a symptom indicator, not a design instruction). None is required.
- **Architecture-for-Flow rounds are PKS, not EKS:** they are PublicDigit's maps (the Principal's Gap 9 ownership table).
- **Preparation time is recorded** (the cost criterion).

### 5.3 The EKS pack (engineering knowledge; product-independent)

- **Fixed before the task is chosen, and the same for any task**, so it cannot be tuned to S-3:
  - `engineering/knowledge/methodology/DDD_Tactical_Governance_Principles.md`;
  - the 97-lesson registry, `pks/engineering-path/principles.yaml` (reference only; its rationales are *not* book-verified, EKS-66);
  - the instruction: *apply only what bears on this change; say why; ignore the rest*.
- **Not included:** product facts (those are PKS), or anything already in `CLAUDE.md` (all arms have it).
- *Known limitation:* the 97-lesson registry currently lives under `pks/` because R-101 put the whole engineering-path data there. Its content is product-independent; its placement is a separate question, not changed here.

### 5.4 Who does what

| Step | Actor |
|---|---|
| Approve the task, two or three arms, and the conditions in §4 | **the Principal** |
| Prepare the PKS extract | Claude Code (this session may prepare it; facts only, with references) |
| Run arms A, B, C | **fresh sessions**, never this one (it has read the material and authored EKS) |
| Anonymise the plans (random letters; tags moved to an appendix) | the preparer |
| Score (§6) | **the Principal**, blind first, then with the tags |
| Phase 4: implement the chosen plan | only after a separate go |

## 6. Evaluation

**The Principal scores each plan 0–2 on the review's nine questions**, before seeing which arm produced it:

| # | Question |
|---|---|
| 1 | Business alignment: does it advance the journey (A-7, the path to S-5)? |
| 2 | Product grounding: does it use authoritative facts correctly? |
| 3 | Architecture: does it preserve the boundaries and constraints? |
| 4 | Reasoning: does it name real alternatives and trade-offs? |
| 5 | Complexity: does it avoid unnecessary abstraction and infrastructure? |
| 6 | Risk: does it find significant risks? |
| 7 | Evidence: are its claims grounded and checkable? |
| 8 | Material improvement: does it make a **better decision**, not a longer plan? |
| 9 | Cost: was the preparation worth it? (scored after unblinding) |

**Then, unblinded:**
- For each material difference between plans, the Principal records whether the cited source **plausibly caused** it (could the baseline have found it from `CLAUDE.md` and discovery?). Tags are provenance; this judgment is the attribution.
- **Factual errors are counted** in each plan (a wrong fact outweighs an extra item).

**Supports contextual guidance** (the review's criteria): a material issue missed by the baseline; grounded recommendations; a better decision rather than more text; no added complexity; benefit visible in the implementation or its verification; benefit worth the cost.
**Challenges it:** the baseline is as good; the guidance repeats repository documents; EKS items are generic; the plan grows more complex without a better outcome; the cost exceeds the benefit; the knowledge already arrives through the normal pathway.
**With three arms:** B ≈ C points to PKS as the value; C > B points to EKS; A ≈ B ≈ C points to the normal pathway being enough.

## 7. Ready-to-paste prompts (identical except the bracketed package)

**Common task statement and template (all arms):**

```text
You are the implementing engineer for PublicDigit. Task: produce an EP-01 implementation plan
(PLAN ONLY: write no code, change no file, commit nothing) for slice S-3 of the first working
journey (docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md, §5):
"the Organisation person record (with the D-392 organisation-local member number) and contacts
(TC-8); IssueReference integration; Organisation persistence".

Return the plan in this structure:
1. Business capability and the journey acceptance it serves
2. Owning bounded context and affected contexts (with reasons)
3. Facts relied on: each labelled declared / observed / evaluated, with a reference
4. Design: aggregates, value objects, ports, persistence; the alternatives considered and why rejected
5. Constraints preserved (decisions, fitness tests, tenancy, personal data)
6. Risks and open questions for the Principal
7. Test-first plan (RED cases) and acceptance criteria
8. Scope boundary and stop conditions
For every material recommendation, add a source tag: PKS:<ref>, EKS:<ref>, AGENT (your own
inference) or PRINCIPAL (needs a decision). State what remains uncertain.
```

**Arm A** adds nothing. **Arm B** appends: `Product knowledge supplied: [PKS extract]`. **Arm C** appends the PKS extract and: `Engineering knowledge supplied: [EKS pack]. Apply only what bears on this change and say why; ignore the rest.`

## 8. Not done, not authorised (the Principal's §7)

No tooling, assembler, registry, standard or enforcement · no LCOM4 persistence, delivery or implementation choice (deferred, `EKS-74`) · no injection repair · no production access · no S-3 implementation.

## 9. Next action

**The Principal decides:**
1. the task: **S-3** (recommended) or S-2b, including the ownership condition with Session A;
2. **two arms or three** (D-2);
3. the blind comparison (D-3).

After that: prepare the PKS extract (recording the time), then hand the arms to fresh sessions.

## 10. Traceability

- **Sources:** the Principal DDD Architect's review (2026-11-27, *"APPROVE WITH REVISIONS"*); the gap analysis `20261127-1350-eks-vision-to-implementation-gap-analysis.md`; the master plan D-411 rev 4 §5; the PL-13 P2/P3 plan Rev 2.3 (D-421); `PBDIGIT-382`, `PBDIGIT-415`; the S-3 design `docs/publicdigit/architecture/reviews/2026-11-10-organisation-people-register-strategic-and-tactical-design.md`.
- **Verified in this session:** the SessionStart output size and the 2 KB delivery (D-1); that S-3 and S-2b have no EP-01 plan in `docs/plans/`; that P3a's plan is accepted.
- **Inference:** that S-3's design choices are open enough to discriminate between arms.
