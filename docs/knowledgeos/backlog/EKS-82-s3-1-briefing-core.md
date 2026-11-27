# EKS-82 — S3.1: Engineering Briefing core (Python domain and application, fixture-based)

**Raised:** 2026-11-27 · **Source:** S3 draft commission `docs/eks/architecture/brainstorming/20261127-2300-eks-s3-commission-draft.md` (approved with conditions); DEC-1 §7, §10–§12, §14; S2 acceptance (EKS-80, `0f3d8ff48`) · **Class:** S3 slice
**Authorised by:** the Principal's commission "Principal DDD Architect Commission — EKS S3" (2026-11-27), decisions D-S3-1 … D-S3-6. The Principal's words: "I accept the recommendations written in the document".
**Status:** **DONE** 2026-11-27. Awaiting Principal review; EKS-83 needs separate authorisation.
- *Superseded:* PLANNED, not authorised; IN PROGRESS (authorised 2026-11-27 by "Authorize EKS-82 S3.1 and Confirm S3.6 Evaluation Input").

**Risk tier (EKS-77; `npm run engineering-path:classify`): R1 (EP-01-Light).**
- **Paths assessed:**
  - `scripts/knowledgeos/governance/engineering_path/{domain,application}/briefing.py`
  - `…/adapters/package_files.py`
  - `…/tests/test_briefing.py` (all R1)
  - `developer_guide/eks_briefing/01_briefing_core.md` (R0)
- **The plan is the Principal's commission** (scope, acceptance, constraints, stop conditions).

## Purpose
A deterministic briefing use case: scope request → scope resolution → package read → briefing (DEC-1 §7, contract v1 §2).

## Scope
- Domain model:
  - scope request (context keys, paths, decision or story references; the task text is carried, not interpreted);
  - resolution;
  - briefing (critical extracts with references; by-reference items; residuals; conflicts; gaps; process placeholder);
  - refusal.
- Application service; package reader port. The adapter reads the pilot fixture.
- Fail-closed refusals for: nothing resolves; contexts and paths contradict; unresolved reference; missing package.
- **K-1 dual reading:** the briefing carries the pilot's authority statements and the K-1 conflict unchanged. It does not choose a reading.

## Non-goals
- No CLI, hook, classifier call, LCOM4 or L1 change.
- No authoritative package.

## Dependencies
- EKS-81 (S3.0) reviewed.
- Principal authorisation.

## Acceptance criteria
- Every contract §2.2 refusal case is tested.
- Extracts are verbatim, with file, line and commit.
- "Absent from the extract ≠ inapplicable" is stated in the output.
- Residuals, conflicts and gaps are present.
- Same input gives the same output.
- Architecture guards show no I/O in the domain or application.

## Verification and evidence
- pytest unit tests (RED → GREEN);
- architecture guard tests;
- mutation spot-check on the refusal logic.

## Stop conditions
- Membership scope cannot be resolved from paths without guessing.
- Extracts cannot be delivered verbatim with references.

## Documentation
- `developer_guide/eks_briefing/01_briefing_core.md`.

## Rollback or disable
- Not wired. Nothing reads it.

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

**Code** (`scripts/knowledgeos/governance/engineering_path/`):
- `domain/briefing.py`;
- `application/briefing.py`;
- `adapters/package_files.py`;
- `tests/test_briefing.py` (40 tests).

**Test-first:**
- RED `ee9bd7d02`: 39 strict-xfail tests; the suite stayed green (100 passed, 39 xfailed).
- GREEN: all pass; the full suite has **142 passed**. The architecture guards cover the new domain and application files.
- Mutation spot-check, six seeded faults in a scratch copy: five were caught at once. The prefix-widening mutant survived, so test 40 was added; all six are now caught.

**End-to-end with the pilot fixture:**
- context `membership`, resolved from a path;
- 16 critical items and 34 clauses, carried unchanged;
- K-1 `UNRESOLVED`;
- status `NOT authoritative`;
- refusals for the legacy path (G-5), conflicting scope and nothing supplied.

**Acceptance criteria:**
- [x] every contract §2.2 refusal case is tested;
- [x] extracts are verbatim with file, line and commit;
- [x] "absent from the extract ≠ inapplicable" is stated;
- [x] residuals (note), conflicts and gaps are present;
- [x] same input gives the same output;
- [x] architecture guards hold.

**Deviations:**
- the residuals are carried as the pilot's `residuals_note` only, because the pilot holds R-1 … R-9 in narrative, not data. Recorded in the guide as a contract question; the pilot is unchanged.

**Guide:** `developer_guide/eks_briefing/00_index.md` and `01_briefing_core.md`. No administrator instructions are needed: no hook, setting, script or configuration changed.

**Not done (not authorised):** CLI, observation, risk tier, hooks, L1, LCOM4.

## Independent review (2026-11-27)

`docs/eks/architecture/brainstorming/20261127-2359-eks-s3-1-independent-review.md`: **ACCEPT WITH CHANGES** (fresh-context subagent, not human).

**RV-1 (MAJOR):** the claim above, "carried unchanged", holds only for the carried subset.
- These pilot fields are dropped: `product`, `revision`, `owner`, `maintenance`, `critical_rule`, `comparison_basis`, `authoritative_sources`, `conflicts_note`, `gaps_note`, `scope.paths`, `scope.legacy_note`, and per item `extract_note`.
- The author reproduced it.

**Other findings:** minor (RV-2 … RV-9) and nits.

**Follow-up:** EKS-88 (not authorised). The story stays DONE as delivered, with this correction of its claim.

## Deviations (RV-8, recorded by EKS-88, 2026-11-27)

- **Story references** (scope: "decision or story references") are **not delivered**: only decision IDs resolve, and a story ID gives `UNRESOLVED_REFERENCE`.
  - Reason: the package contract carries no story list, so resolving story → context needs a contract decision first.
  - **Deferred** to a future Principal decision; not assigned to a slice.
- **The process placeholder** is **not delivered**. It belongs with the risk tier and required process: **moved to EKS-84** (S3.3).
- **RV-1 and the other review findings** are corrected by **EKS-88** (`70396784c`, `eff3707af`). "Carried unchanged" now holds for every package and item field.
