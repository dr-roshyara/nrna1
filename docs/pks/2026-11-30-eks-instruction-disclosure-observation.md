# PKS Observation: disclosing EKS instructions to the human

**Date:** 2026-11-30.
**Source:** S-5 (PBDIGIT-433), Step 3.2, Session A.
**Classification:** PKS Observation. **Not a standard and not a KnowledgeOS candidate**: one occurrence (ES-006.1).
**⚠️ PLACEMENT: `PENDING`.**
- `scope: cross-product · maturity: research`.
- The resolver returns `PENDING — placement unruled (rule: cross-product-research, ref: ADR:OQ-2)`, exit 2.
- Interim home: `docs/pks/`, on the same time-bounded exception as the 2026-08-05 observations.

## What the human asked
The Principal's words (2026-11-30): "when you get any instructions from eks, then inform me. keep this case as observation."

Earlier in the same session, the human asked: "how did you get this instructions so that you worked strictly test-first," and "did eks suggested you ?"

## The observation
**Whether EKS shaped the work could not be seen from the agent's reports.** The human had to ask to find out. What EKS gives an agent arrives through three channels:
1. **Briefings that the agent requests** (`npm run eks:briefing`). These are recorded in the plan as `Engineering briefing: …` lines.
2. **Standing text in `.claude/CLAUDE.md`** that came from EKS work, such as EKS-77 (risk tier) and EKS-85 (the briefing step).
3. **Hook output**, such as the SessionStart injection and the `briefing-reminder` hook.

A recorded briefing line shows that a briefing was prepared, not that it was read or applied (the EKS-85 caveat). The human also could not tell what the briefing said or how it shaped the work.

## The case (S-5, facts)
- **Briefing `d3463541ebfa4735bd50358898faf99d`.** Organisation path. **Refused** (`UNRESOLVED_PATH`). No architectural answer was invented; the rules cite decisions or code.
- **Briefing `6aec3cbf413342af95eb4628e4e55a9c`.** Membership path. **Delivered**: 16 critical items, from a package that is **not authoritative**, with conflict K-1 unresolved.
  - It agrees with D-388 and D-392, which the plan cites directly.
  - Nothing in the plan rests on this briefing alone.
- **Test-first** came from the human's standing instruction and the `.claude/CLAUDE.md` discipline. It did not come from an EKS briefing.
- **Steps 1 to 3.2 requested no EKS briefing.** They run under the approved plan, Rev 2.1 (D-457).

## Interim practice (human instruction, this repository)
**Whenever an EKS output reaches the agent, the agent tells the human in its reply.** EKS outputs here include a briefing, a refusal, a hook reminder, or a rule the agent applies because of EKS. The report states:
- the id;
- the outcome;
- the authority of the source;
- what the agent did with it, if anything.

## Promotion check
- **Single occurrence.** Promotion needs repeated evidence (ES-006.1).
- **Possible later question for governance:** should the briefing step also make the agent disclose the briefing to the human, in addition to recording it?
