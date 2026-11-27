# EKS-81 — S3.0: prerequisite and build-gate verification (read-only)

**Raised:** 2026-11-27 · **Source:** S3 draft commission `docs/eks/architecture/brainstorming/20261127-2300-eks-s3-commission-draft.md` (approved with conditions); DEC-1 §7, §10–§12, §14; S2 acceptance (EKS-80, `0f3d8ff48`) · **Class:** S3 slice
**Authorised by:** the Principal's commission "Principal DDD Architect Commission — EKS S3" (2026-11-27), decisions D-S3-1 … D-S3-6. The Principal's words: "I accept the recommendations written in the document".
**Status:** **DONE** 2026-11-27 (read-only).
- **Report:** `docs/eks/architecture/brainstorming/20261127-2330-eks-s3-0-prerequisite-verification.md`.
- **Awaiting Principal review.** S3.1 (EKS-82) needs separate authorisation.
- *Superseded:* AUTHORISED (D-S3-6).

## Purpose
Verify the S3 prerequisites with evidence before any implementation slice is proposed.

## Scope
- Build-gate status of A1–A3, MI-1 … MI-14 and LC-1 … LC-6, against **both** plan declarations **and** test and implementation evidence. A plan declaration is never completion.
- The S2 controls:
  - F-1 (both critical sets);
  - G-7;
  - K-1 dual reading;
  - residuals R-1 … R-9 (source content re-checked; bounded search for further residuals);
  - D-160 sufficiency;
  - D-331;
  - "by this act" in D-162 and D-177;
  - source reading versus extract consumption;
  - coverage versus similarity;
  - excluded decisions still applying;
  - the pilot's non-authoritative status.
- Report: an evidence-based status table using [VERIFIED] / [SOURCE-DECLARED] / [INFERRED] / [UNKNOWN] / [CONFLICT] and the diagnostic states.

## Non-goals
- No code or test changes.
- No change to governing records, source decisions, LCOM4 or `.claude/CLAUDE.md`.
- No conflict resolved.

## Dependencies
- S2 accepted (EKS-80).

## Acceptance criteria
- Every gate has a row with its definition, plan declaration, test or implementation evidence, and status label.
- Conflicts are listed and not resolved.
- The S2 controls are assessed with evidence.
- Residual source content is re-verified at HEAD.
- The report names what S3.1 can and cannot rely on.

## Verification and evidence
- `git show` / `grep` with file:line for every claim.
- A test run only where it is read-only for the repository and uses the testing environment. Otherwise test evidence is stated as "test exists, run not observed".

## Stop conditions
- Evidence contradicts the expected prerequisites in a way that needs a Principal decision.
- Verification would require a write to a governed record.

## Documentation
- The S3.0 report. No developer guide is required (no code).

## Rollback
n/a (read-only).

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

## Result (2026-11-27)

- **Gates:**
  - A1–A3, LC-1 … LC-6, MI-1 … MI-4 and MI-10 are implemented in tests.
  - Database-free tests pass [VERIFIED]. PostgreSQL runs were not observed [SOURCE-DECLARED].
  - MI-5, MI-6, MI-7, MI-9, MI-11, MI-12 and MI-14 are NOT IMPLEMENTED (deferred by plan). MI-8 is UNKNOWN. MI-13 is [INFERRED] / [CONFLICT].
  - The decision texts still say "(not executed)" [CONFLICT, not resolved].
- **F-1:** the evidence supports a second reading of **15 of 16** (only D-162 leaves), not the hypothetical 12. D-289's lock is still invoked by D-431 (G-4).
- **New:** candidate residual R-10 (D-427, the "C-1" disambiguation).
- **K-1:** the dual reading can be carried without altering authority.
- **Developer-guide stop:** caused by other commits (a `knowledgeos` alias gap; the Identity `database` work), not by S3.0.
- **No code; no guide needed.**
