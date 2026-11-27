# EKS-77 — OG-1 corrective action 1: connect the risk classifier to the agent's planning instructions

**Raised:** 2026-11-27 · **Source:** EKS-76 gap OG-1 (the engineering path is not in the agent's operating instructions) · **Class:** instruction integration (documentation only)
**Status:** **DONE** 2026-11-27 (instruction level) · the observation of two product changes is a separate, unauthorised step
**Authorised by:** the Principal DDD Architect, 2026-11-27 (*"EKS-76 Corrective Action 1"*): an explicit, limited exception to the methodology freeze; **instruction level only** (no advisory or enforcement mechanism)

## The problem, in business terms

The risk classifier exists and works (EKS-59, EKS-75), but no agent is told to use it. Within the 39 sessions investigated, it was not used in product work outside the two pilots, and no product plan recorded a tier (EKS-76).

## Scope (only these two changes, both in `.claude/CLAUDE.md`)

1. A concise instruction in the EP-01 section: classify the intended paths before planning with the existing command; record the tier; R2+ needs an EP-01 plan; R3 needs human approval before implementation; reclassify when the scope changes; do not invent paths or tiers; the tier never lowers what EP-01/EP-03 already require.
2. A **Risk tier** item in the plan-contents list ("Each plan should include"). This list is the repository's de facto EP-01 plan template; no separate template file exists.

**Not in scope:** the classifier, rules, calibration, hooks, enforcement, injection, roles, LCOM4, the observer, `docs/implementation/Implementation_Process_v1.1_Draft.md`.

## Acceptance

- [x] Both changes present; the command and tier wording match the classifier's actual output (verified: `npm run engineering-path:classify` prints R0 routine / R1 EP-01-Light / R2 plan required (EP-01) / R3 … human approval required).
- [x] No other file of substance changed (records only: backlog, session log, CONTEXT). No developer guide: the instruction itself is the developer-facing text, and the authorisation limits the change to these two edits.
- [ ] Afterwards: observation of two real product changes (a separate step, not authorised here).
