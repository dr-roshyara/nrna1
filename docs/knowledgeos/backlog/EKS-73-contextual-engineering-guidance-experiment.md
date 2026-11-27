# EKS-73 — Contextual engineering guidance experiment (does PKS + EKS context improve an agent's engineering decision?)

**Raised:** 2026-11-27 · **Source:** the Principal DDD Architect's review of the EKS/PKS validation design, *"APPROVE WITH REVISIONS"* (accepted by the Principal) · **Class:** validation experiment (no tooling, no code)
**Status:** **PREPARED** 2026-11-27 (protocol written) · **awaiting the Principal:** task, two or three arms, blind comparison
**Protocol:** `docs/eks/architecture/brainstorming/20261127-1406-contextual-engineering-guidance-experiment-protocol.md`

## The problem, in business terms

EKS and PKS contain knowledge, but it has not been shown that this knowledge, when it reaches an AI agent, leads to **better engineering decisions** on a real change. Building more EKS before knowing that would repeat the "control instead of intelligence" drift.

## Scope

1. **Preparation (DONE):** the protocol, the task selection against the Principal's seven criteria, the arm design, the evaluation rubric, ready-to-paste prompts.
2. **After the Principal's choice:** prepare the PKS extract (facts only; time recorded); fresh sessions run the arms (plan only); the Principal scores blind; the result is recorded.
3. **Not in scope:** implementation of the chosen plan (a separate go); any tooling, assembler, registry, standard or enforcement; LCOM4 work (`EKS-74`); the injection repair.

## Acceptance criteria

- [x] Protocol written: question, limits, arms, fixed EKS pack, PKS extract rules, rubric, prompts.
- [x] Task selection against business value, architecture relevance, PKS quality, boundedness, verifiability, risk, learning potential; contaminated candidates excluded.
- [ ] The Principal chooses the task and the number of arms.
- [ ] Arms run in fresh sessions; plans anonymised.
- [ ] The Principal's blind scores and unblinded attribution recorded.
- [ ] A one-page result: supports / challenges contextual guidance, with cost; no follow-on story starts before the Principal reviews it.

## Traceability

Gap analysis `20261127-1350-eks-vision-to-implementation-gap-analysis.md` §4 · related `EKS-74` (deferred) · plan rev 3 (`06b05f471`).
