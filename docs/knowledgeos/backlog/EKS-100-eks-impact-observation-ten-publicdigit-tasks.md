# EKS-100 — EKS impact observation: ten real PublicDigit tasks (descriptive, no new infrastructure)

- **Raised:** 2026-11-28.
- **Source:** the Principal's assessment "EKS: Where we stand today, and whether it is actually helping PublicDigit" (2026-11-28; recommendations accepted by the Principal):
  - "Keep EKS alive, freeze unnecessary expansion, and make PublicDigit the proving ground for its value";
  - the "10-task experiment" with "a simple structured observation table".
- **Class:** evaluation (observational). **Not** an EKS capability.
- **Status:** **IN PROGRESS · AUTHORISED** (Principal Review — EKS-100, 2026-11-28: approved with refinements; plan §11). *Superseded:* PLANNED · PLAN AWAITING PRINCIPAL REVIEW. Plan: `docs/plans/20261128-1102-eks-impact-observation-plan.md`. Nothing is recorded until the plan is approved.

## Purpose
Gather evidence on whether EKS helps PublicDigit delivery, measured by the delivery work rather than by EKS stories. The evidence then informs which EKS investments, if any, are justified (R-37/R-38: expansion only on demonstrated need).

## Relation to existing stories (canonical discovery)
- **EKS-87** (S3.6, NOT AUTHORISED) is the **controlled** experiment: arms with and without the briefing, repeated runs, a blind evaluator. Only EKS-87 can support a causal claim.
- **EKS-100 is observational and descriptive.** It does not replace EKS-87, presumes no effectiveness, and makes no causal claim. Its output can inform whether EKS-87 is worth authorising.
- **Existing streams reused, read-only:**
  - `engineering/verification/observations/briefing.jsonl` (briefings prepared or refused);
  - plans (the `Engineering briefing:` line);
  - review records;
  - decision-record rows;
  - git history.
- **No new JSONL stream, script, hook, dashboard or binding.**

## Scope (only once the plan is approved)
- One observation table: one row per task, for the next 10 accepted PublicDigit implementation commissions.
- **Evidence columns**, filled by the EKS session from the record, with a source for every value.
- **Principal columns**, filled **only by the Principal**: preparation effort, interventions, verification effort, and whether the briefing told the agent something the Principal would otherwise have had to explain.
- A retrospective baseline of the same evidence columns for the last 10 accepted PublicDigit tasks before L1 activation (`a589db3f8`, 2026-11-27 21:43Z), derived from git and the records only.
- A descriptive report after task 10: counts, medians and examples, with limitations stated.

## Non-goals
- No EKS code, CLI, hook, CLAUDE.md, npm-script or settings change.
- No causal claim; no ranking of agents.
- No change to how PublicDigit commissions run.
- No AI estimate in a Principal column.

## Acceptance criteria
- 10 rows, each value sourced or marked "not available".
- Principal columns are either filled by the Principal or left empty, never inferred.
- A baseline table with its derivation method.
- A report stating null or negative results as plainly as positive ones.

## Stop conditions
- The Principal stops the observation.
- Recording turns out to cost the Principal more than a few minutes per task. That is itself a result: report it.

## Documentation
- The observation table and the report. No developer guide: no implementation step happens. No administrator instructions: nothing is installed or configured.
