# EKS-87 — S3.6: evaluation of the Engineering Briefing (experiment)

**Raised:** 2026-11-27 · **Source:** S3 draft commission `docs/eks/architecture/brainstorming/20261127-2300-eks-s3-commission-draft.md` (approved with conditions); DEC-1 §7, §10–§12, §14; S2 acceptance (EKS-80, `0f3d8ff48`) · **Class:** S3 slice
**Authorised by:** the Principal's commission "Principal DDD Architect Commission — EKS S3" (2026-11-27), decisions D-S3-1 … D-S3-6. The Principal's words: "I accept the recommendations written in the document".
**Status:** PLANNED · **NOT AUTHORISED**

## Purpose
Establish whether the briefing changes agent planning and outcomes. **No effectiveness is presumed** (DEC-1 §7.1: "judged by agent behaviour and outcome, never by a command succeeding").

## Scope
- **Progression** (DEC-1 §12):
  1. the PBDIGIT-415 replay with the briefing;
  2. a real Membership task;
  3. a second real task (not Membership);
  4. evaluation against S1.
- **Design:** arms with and without the briefing; repeated runs per arm; a blind evaluator.
- **Outcome measures:**
  - plan correctness;
  - constraint compliance;
  - omission;
  - misinterpretation;
  - late discovery;
  - rework;
  - Principal corrections by type;
  - verification as evidence;
  - reproducibility.
- **Controls** (EKS-80 acceptance):
  - F-1 (both critical sets);
  - G-7;
  - K-1 (both readings);
  - residuals R-1 … R-9;
  - D-160 sufficiency;
  - D-331 interpretation and application;
  - "by this act" in D-162 and D-177;
  - source reading versus extract consumption;
  - coverage versus similarity;
  - excluded decisions still applying;
  - the pilot's non-authoritative status.

## Non-goals
- Token or size counts are not treated as outcomes (F-2).
- No success is claimed in advance.

## Dependencies
- EKS-82 … EKS-85 (EKS-86 if included).

## Acceptance criteria
- A report with arms, repeats, blind evaluation, the controls and limitations.
- Results stated with evidence labels, including null or negative results.

## Stop conditions
- No difference between the arms, or harm (more misreadings): return to the Principal.

## Documentation
- The evaluation report. No developer guide (documents only).

## Rollback
n/a.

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
