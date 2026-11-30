# EKS-117 — EKS's contribution is visible to the human (audit RC-H)

- **Raised:** 2026-11-30.
- **Source:** EKS operational effectiveness review (`docs/eks/evaluation/20261130-eks-operational-effectiveness-review.md`, RC-H, STRONGLY SUPPORTED, n = 1) and the S-5 observation `docs/pks/2026-11-30-eks-instruction-disclosure-observation.md`: the human "had to ask".
- **Principal:** story and plan only (2026-11-30).
- **Class:** EKS implementation, Python, TDD, plus one L1 instruction sentence. Risk tier **R2** (`.claude/CLAUDE.md`). Plan: `docs/plans/20261130-2300-eks-117-eks-contribution-record-plan.md`.
- **Status:** **FINAL STATUS: ACCEPTED BY THE PRINCIPAL AND CLOSED (2026-11-30).** History: implemented; correction round 1; re-review ACCEPT. Approved: Q-1 yes; Q-2 methodology-freeze exception for one sentence; Q-3 MEMORY rule retired for briefings, refusals and hook reminders (the channel-2 clause is kept).

## Problem (evidence)
- **What exists:**
  1. **The plan line** `Engineering briefing: <id> (<outcome>; scope)` (CLAUDE.md, EKS-85). It appears in plans only, not in reports or handovers.
  2. **The briefing-reminder hook's message**, only when that line is missing.
  3. **The observation log** (`briefing.jsonl`: id, outcome, contained items). Local; the human never sees it.
  4. **The Principal's interim rule** in `.claude/MEMORY.md` ("Whenever an EKS output reaches the agent, tell the human"). It defines no content, so agents write free text.
- **Gap:**
  - there is no faithful, ready-made statement of *what EKS supplied*: its identity, content, sources and authority, delivery status, scope and limits;
  - nothing requires it in the work's report to the human.

  DEC-1 §8 names the consumer as "agent **and human**"; the human side is served only by the plan line.

## Business need
The Principal can see, for each piece of work, exactly what EKS contributed, without it being mixed up with project instructions, the developer's reasoning or the Principal's own decisions.

## Scope
1. The briefing's Markdown, for a briefing **and** a refusal, ends with a fixed **"EKS contribution record"** built only from data the result already holds.
2. One L1 sentence in the existing EKS-85 section of `.claude/CLAUDE.md`: copy that record into the plan and the handover report, and report any EKS hook reminder received. This promotes the Principal's interim rule; it needs the methodology-freeze exception (plan Q-2).
3. Tests first. Guide 04 (agent integration).

## Measurement boundary (unchanged)
- The record states what EKS **prepared and printed**: execution, preparation and delivery to stdout. It claims nothing about consumption, influence, verification or outcome.
- `agent_use` stays "not observed".
- The observation log and the JSON are unchanged.
- Channel 2 (whether EKS-sourced CLAUDE.md text counts as delivery) stays a separate open decision.

## Non-goals
- No JSON change.
- No new authority classification (authority stays "as the source states it").
- No hook, log or measurement change.
- No EKS-114, EKS-116, LCOM4 or PKS supply work.
