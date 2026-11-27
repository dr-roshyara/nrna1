# EKS-86 — S3.5: LCOM4 measurement delivered in the briefing (conditional)

**Raised:** 2026-11-27 · **Source:** S3 draft commission `docs/eks/architecture/brainstorming/20261127-2300-eks-s3-commission-draft.md` (approved with conditions); DEC-1 §7, §10–§12, §14; S2 acceptance (EKS-80, `0f3d8ff48`) · **Class:** S3 slice
**Authorised by:** the Principal's commission "Principal DDD Architect Commission — EKS S3" (2026-11-27), decisions D-S3-1 … D-S3-6. The Principal's words: "I accept the recommendations written in the document".
**Status:** PLANNED · **DEFERRED:** implementation waits for the separate architectural determination of the canonical LCOM4 implementation and the consolidation strategy (D-S3-4)

## Purpose
Close the gap the Principal named: LCOM4 exists (three implementations) but is not produced at planning time or delivered to the agent.

## Scope (once unblocked)
- Run the **canonical** implementation on the resolved paths.
- Include per-class values with the commit and the contract version (`scripts/observations/examples/lcom4/expected.json`).
- "No ratified threshold" is shown as a gap.
- Record an observation in `engineering/verification/observations/lcom4.jsonl` format.

## Non-goals
- Until the decision, no change, migration, retirement or consolidation of any LCOM4 implementation.
- No new LCOM4 implementation.
- No interpretation that the values improve design.

## Dependencies
- The canonical-implementation and consolidation decision (SC-2; DEC-1 §11).
- EKS-82 … EKS-84.

## Acceptance criteria (draft)
- Values equal the canonical implementation on fixture classes.
- Parity tests against `expected.json`.
- The "no threshold" gap is shown.

## Evidence at story creation [VERIFIED, S3 draft §1]
- Three implementations.
- `lcom4.jsonl` holds 2 observations, last committed 2026-08-04.
- No hook, CI job or script runs a collector.

## Stop conditions
- A canonical implementation cannot be chosen without migration work.

## Documentation
- `developer_guide/eks_briefing/05_lcom4.md`.
- Administrator note if a script changes.

## Rollback or disable
- A feature flag.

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
