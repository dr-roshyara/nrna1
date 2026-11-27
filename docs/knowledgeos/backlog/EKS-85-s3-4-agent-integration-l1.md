# EKS-85 — S3.4: agent integration at L1 (instruction; optional non-blocking reminder)

**Raised:** 2026-11-27 · **Source:** S3 draft commission `docs/eks/architecture/brainstorming/20261127-2300-eks-s3-commission-draft.md` (approved with conditions); DEC-1 §7, §10–§12, §14; S2 acceptance (EKS-80, `0f3d8ff48`) · **Class:** S3 slice
**Authorised by:** the Principal's commission "Principal DDD Architect Commission — EKS S3" (2026-11-27), decisions D-S3-1 … D-S3-6. The Principal's words: "I accept the recommendations written in the document".
**Status:** PLANNED · **NOT AUTHORISED.** **The L1 change to `.claude/CLAUDE.md` requires a separate Principal authorisation** (D-S3-5). L2 and L3 are not authorised

## Purpose
The agent obtains and applies a briefing at planning, extending the EKS-77 planning step (DEC-1 §10, L1).

## Scope
- The L1 instruction text: what input the agent supplies, and how a refusal is handled.
- Optionally, a non-blocking reminder hook with an off switch (`EKS_BRIEFING_HOOK=off`).
- A skipped briefing becomes visible in the plan.

## Non-goals
- No L2 checks.
- No L3 blocking.
- No context-size work.

## Dependencies
- EKS-82 … EKS-84 reviewed.
- Separate Principal authorisation of the instruction text.

## Acceptance criteria
- The instruction names the input and the refusal handling.
- The hook (if any) never blocks and is switchable.
- A dry run shows the agent can obtain a briefing for a Membership task.

## Verification and evidence
- Hook script test; a recorded dry run.

## Stop conditions
- The instruction cannot be stated without implying enforcement.

## Documentation
- `developer_guide/eks_briefing/04_agent_integration.md`.
- **Administrator instructions:** hook and settings change, disable switch, rollback.

## Rollback or disable
- Revert the instruction commit; switch the hook off.

## Architectural constraints (all S3 slices; D-S3 §6)
- **Python** for new EKS code. **Reuse** the existing structure at `scripts/knowledgeos/governance/engineering_path/`: domain and application without I/O, adapters for I/O, guard tests. No competing structure.
- **Test-first:** RED tests are committed as strict `xfail` (the EKS-75 convention), then GREEN. An expected failure is never reported as validation.
- **Behaviour:**
  - deterministic: the same input at the same commit gives the same output;
  - inspectable: the output names its sources and commit;
  - safe failure: fail closed, never a partial briefing presented as complete.
- **No new registry.** Reuse `docs/knowledge/schema/bounded-contexts.yaml`, the package-manifest form, the classifier and the observation JSONL format.
- **The Membership pilot (rev 3.5) is a non-authoritative test fixture only** (D-S3-3). Its limitations, selected population, hypothetical assumptions and residuals stay visible wherever it is used.
- **K-1:** dual reading (D-S3-2). Never resolved by assumption.
- **LCOM4 implementations are unchanged during S3.0–S3.4** (D-S3-4).
- **`.claude/CLAUDE.md` is unchanged** until S3.4 is separately authorised (D-S3-5). L2 and L3 are not authorised.
- **Documentation:** developer guide `developer_guide/eks_briefing/NN_*.md` for each implementation slice; administrator instructions whenever hooks, settings, scripts or operational configuration change.

## Carried from EKS-83 (2026-11-28). Planning only; not authorised

- **Review §6 (b), "which items or sources the agent opened" (source reading versus extract consumption, S3.0 §2), was deliberately NOT built in EKS-83.** The CLI cannot observe it, and a self-report command would record a claim, not an observation.
- If EKS-85 instruments agent use, it must state how the fact is observed. Until then, every observation carries `agent_use: "not observed"`.
- **The command is `npm run eks:briefing`** (guide `developer_guide/eks_briefing/02`). It needs `--package` until a product package location (Q1) exists. The `briefing_id` in its output is what a plan should quote.
