# EKS-73 — Contextual engineering guidance experiment (does PKS + EKS context improve an agent's engineering decision?)

**Raised:** 2026-11-27 · **Source:** the Principal DDD Architect's review of the EKS/PKS validation design, *"APPROVE WITH REVISIONS"* (accepted by the Principal) · **Class:** validation experiment (no tooling, no code)
**Status:** **CLOSED** 2026-11-27 by the Principal DDD Architect: *supportive on delivery, mixed on application; no adoption.* Reports and evidence preserved as historical records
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

## Run 1: grounding retrospective replay (authorised 2026-11-27)

- **Authorised by:** the Principal DDD Architect's *"EKS Grounding Retrospective Replay"*, accepted by the Principal. It replaces this story's first run (synthesis `20261127-1450-…` §14). Context cards are temporary experiment material (P-2: no permanent practice).
- **Report:** `docs/eks/architecture/brainstorming/20261127-1500-eks-73-grounding-retrospective-replay-report.md` · **evidence:** `…-1500-eks-73-grounding-replay-evidence.md`.
- **Result:** neither ungrounded arm repeated its historical error; a blind evaluator preferred the grounded plan in both cases (20 vs 16; 20 vs 18), clearly in case 1 (D-160 cutover framing). One run per arm: variance not controlled.
- [x] Historical isolation (worktrees at `322ba6780`, `b151b4c24`; 0 live-repository tool calls; worktrees unmodified).
- [x] Two cards, manual, pointers only, under one hour.
- [x] Four plan-only arms; blind evaluation; cost recorded.
- [x] The Principal's decision on the variance check (approved with conditions, 2026-11-27).

**Discovered work (records only):** `PBDIGIT-417` (missing renewal-reminder mailable); `EKS-75` (classifier fails open on absolute paths); PBDIGIT-415 further finding (status vocabulary).

## Variance check (case 1, authorised 2026-11-27)

- **Report:** `docs/eks/architecture/brainstorming/20261127-1520-eks-73-variance-check-report.md` · **evidence:** `…-1515-eks-73-variance-check-evidence.md`.
- [x] Exactly four new plan-only sessions (2 per arm), same snapshot, task and card; 0 live-repository tool calls; worktree unmodified, then removed.
- [x] Coding rules fixed before results; blind evaluation; key disclosed.
- [x] Descriptive comparison with run 1; costs and limitations recorded (incl. the commit-subject leak and the D-331 misreading by both card runs).
- [x] The Principal's decision: **CLOSED** (no prospective trial).

## Closure (2026-11-27, the Principal DDD Architect)

**EKS-73 closed: supportive on delivery, mixed on application; no adoption.**

The experiment provides descriptive evidence that contextual grounding surfaced the governing decision D-160 in all three card sessions and in none of the three ungrounded sessions. Decision application was less consistent. The experiment does not establish causality, generalisation or validate the EKS operating model. No context-card capability, standard or tooling is adopted.

- No further retrospective replay; no prospective card trial.
- The prospective S-3 design in the protocol was never run and is not authorised.
