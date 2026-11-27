# EKS vision-to-implementation gap analysis

| Field | Value |
|---|---|
| **Kind** | Read-only gap analysis. **It decides nothing.** No EKS increment |
| **Commission** | The Principal's acceptance (2026-11-27) of the recommendation *"the next step is a vision-to-implementation gap analysis of EKS — not EKS-73, not another registry, not another enforcement mechanism"* |
| **The vision under test** | *PKS knows the product. EKS knows how to engineer. AI agents use both to engineer the product. The Principal retains architectural authority.* |
| **Author** | Claude Code (Opus 5.5). It wrote much of the EKS work reviewed here, so it is **not independent** |
| **Placement** | PENDING (as for this folder; plan rev 3, OQ-5) |

## 1. Verdict

The vision is **sound**. The diagnosis *"we built control instead of intelligence"* is **mostly right but incomplete**:

1. **EKS was never just the engineering-path classifier.**
   - Its own baseline (`docs/knowledgeos/brainstorming/20260801-1231-eks-current-architecture-baseline.md`) defines it as a *"knowledge-and-assurance ecosystem"*.
   - It has an **observation → recommendation → decision → outcome → assessment** pipeline (`scripts/observations/`, `engineering/verification/observations/*.jsonl`).
   - Adaptive learning is deliberately **gated**.
   - **That pipeline is barely used and noisy** (§3).
2. **The repository's definition of EKS is assurance-centred, not reasoning-centred.** The vision drifted **before** 2026-11-27; the classifier work continued that drift.
3. **The reasoning layer exists, but in the wrong place.**
   - In both pilots, the architectural reasoning was done by the implementing agent (through discovery) and by the **Principal's review letters**.
   - That works, but it is not reusable, not accumulated, and not grounded in a shared form.

## 2. Vision versus reality

| Vision capability | What exists (verified) | Gap |
|---|---|---|
| **PKS: declared knowledge** | decision record (D-nn), ADRs, architecture reference, Architecture-for-Flow rounds 1–3, backlog, the 88-row roadmap register | large and rich, but **unstructured for agents** (one decision file has 2000+ rows) |
| **PKS: observed knowledge** | code, tests, `deptrac.yaml`, the status tracker | exists, but only by **rediscovery** on each task |
| **PKS: evaluated knowledge** (declared vs observed) | **architecture fitness tests + ratchet baselines** (executable constraints); the 8-state status vocabulary | **strongest part**: already machine-checked |
| **PKS → agent grounding** | the SessionStart injection of MEMORY + CONTEXT | **effectively broken:** this session the hook produced **912 KB**, which the harness truncated to a **2 KB preview**. There is no task-specific context |
| **EKS: engineering reasoning, architecture guidance** | standards, methodology, the 97-Things reference, review practice | lives in documents and Principal letters; **not applied per task** |
| **EKS: flow and evolution guidance** | Architecture-for-Flow rounds 1–3 (2026-11-26) | applied once; **not consulted per decision** |
| **EKS: constraint and risk reasoning** | fitness tests (hard); path-based risk tiers; the R5 observer | **partial:** path tiers cannot see behaviour; R5 is noisy |
| **EKS: agent guidance** | EP-01 plans, guides, the one-approval model | per task, but **assembled by hand** by the agent |
| **EKS: learning from evidence** | the outcome/assessment pipeline (gated); pilot evidence tables | **barely used**; pilot lessons are recorded but not fed back |

## 3. Evidence about the existing EKS pipeline

| Record | Lines (2026-11-27) |
|---|---|
| `recommendations.jsonl` | **10** (9 × rule R5, 1 × R1) |
| `decisions.jsonl` | 4 |
| `outcomes.jsonl` | 1 |
| `assessments.jsonl` | 1 |
| `lcom4.jsonl` | 2 |
| `test-presence.jsonl` | 258 |

- **R5** ("production behaviour changed without tests") **fired falsely** on the PBDIGIT-384 commit (`61e4de59b`), which did contain tests.
- The related noise is already a backlog item: **PBDIGIT-379**.

## 4. The smallest experiment that tests the real vision

**Gall's law applies: no new tooling and no new standard (R-38 stands).**

For the **next real change** (S-6 once DB-4 and the I-6 go exist, or the next D-411 slice), write an **Engineering Assignment Context** *before* the implementing session starts discovery. One page:

1. **The business journey served**, with its Wardley-map component if one exists.
2. **PKS facts**, each labelled **declared / observed / evaluated**, with references.
3. **Applicable decisions and executable constraints** (fitness tests, `deptrac`).
4. **EKS reasoning:** options, trade-offs, the simplest adequate design, and only those 97-Things and Architecture-for-Flow considerations that matter for this change.
5. **Scope, stop conditions, required evidence.**

**Then:** hand it to a **fresh** implementing session, and compare against pilots 1 and 2 (plan rev 3, §8) on:
- discovery time;
- problems found before done;
- Principal round-trips;
- plan revisions.

**Only if it clearly helps:** a small **Python context assembler** is justified. It would read PKS sources and produce that page, and it would be the first real "intelligence" feature. Until then the page stays manual.

## 5. Fixes worth making regardless (each needs a Principal go)

1. **The 912 KB session injection** silently defeats agent grounding. Inject a short index and pointers, not whole files.
2. **The R5 observer's false positives** (PBDIGIT-379).

## 6. Recommended next steps

1. **The Principal decides DB-4 (A or A′) together with the I-6 go** (see `docs/publicdigit/architecture/reviews/2026-11-27-db-4-decision-readiness-review.md`).
2. **Approve the Engineering Assignment Context experiment** on the next real change: manual, no new tooling.
3. **Optionally** approve fixing the oversized session injection.

## 7. Traceability

- **Sources:** the Principal DDD Architect's two documents of 2026-11-27 (the review verdict; *"EKS: the original vision"*); the EKS baseline (2026-08-01) §1, §7, §8.4; the plan rev 3 (`06b05f471`); the pilots (`23fe25383`, `61e4de59b`); the observation records listed in §3.
- **Inferences:** that a per-task context would reduce discovery and round-trips (this is what the experiment tests); the attribution of the reasoning layer to the Principal letters.
