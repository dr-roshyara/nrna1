# EKS-84 — S3.3: risk tier and required process in the briefing

**Raised:** 2026-11-27 · **Source:** S3 draft commission `docs/eks/architecture/brainstorming/20261127-2300-eks-s3-commission-draft.md` (approved with conditions); DEC-1 §7, §10–§12, §14; S2 acceptance (EKS-80, `0f3d8ff48`) · **Class:** S3 slice
**Authorised by:** the Principal's commission "Principal DDD Architect Commission — EKS S3" (2026-11-27), decisions D-S3-1 … D-S3-6. The Principal's words: "I accept the recommendations written in the document".
**Status:** PLANNED · **NOT AUTHORISED for implementation**

## Purpose
The briefing states the risk tier and the required process for the resolved paths.

## Scope
- Call the **existing** engineering-path classifier on the resolved paths.
- Include the tier (R0–R3) and its process (EP-01-Light, full plan, R3 Principal approval) from `pks/engineering-path/`.
- The tier selects the process section only; it does not change the knowledge delivered.

## Non-goals
- No classifier change.
- No new rules.

## Dependencies
- EKS-82, EKS-83.

## Acceptance criteria
- For the same paths, the tier equals the classifier's output.
- Classifier errors fail closed.

## Verification and evidence
- Integration tests (RED → GREEN).

## Stop conditions
- Integration would require a classifier change.

## Documentation
- `developer_guide/eks_briefing/03_risk_tier.md`.

## Rollback or disable
- A feature flag, off by default until reviewed.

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

## Added 2026-11-27 (EKS-88, review RV-8)

The **process placeholder** originally in EKS-82's scope moves here: the briefing's process section belongs with the risk tier.
