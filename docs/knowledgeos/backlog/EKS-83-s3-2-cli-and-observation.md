# EKS-83 — S3.2: briefing CLI and observation record

**Raised:** 2026-11-27 · **Source:** S3 draft commission `docs/eks/architecture/brainstorming/20261127-2300-eks-s3-commission-draft.md` (approved with conditions); DEC-1 §7, §10–§12, §14; S2 acceptance (EKS-80, `0f3d8ff48`) · **Class:** S3 slice
**Authorised by:** the Principal's commission "Principal DDD Architect Commission — EKS S3" (2026-11-27), decisions D-S3-1 … D-S3-6. The Principal's words: "I accept the recommendations written in the document".
**Status:** **IN PROGRESS: AUTHORISED** 2026-11-28 by the Principal ("Authorise EKS-83, including GF-1 and GF-2"; "Principal DDD Architect Commission — Authorise EKS-83 (S3.2: CLI and Observation)").
- **Stage A (RED):** committed.
- EKS-84 … EKS-87 remain NOT AUTHORISED.
- *Superseded:* PLANNED, not authorised.

**Design decisions stated at RED:**
1. **Review §6 (b), "which sources the agent opened", is NOT built here; it is deferred to EKS-85.** Nothing in EKS-83 can *observe* an agent opening a source, and a self-report command would record a claim, not an observation (the Principal's caution). Every record carries `"agent_use": "not observed"`.
2. **The npm script does not hard-wire the Membership pilot as a package.** That would present a non-authoritative fixture (D-S3-3) as the product's package while Q1 is open. The script supplies `--schema` and `--observations`; packages are passed with `--package`.
3. **Task text in the observation is stored as SHA-256 and length only** (the story's stop condition: no personal data). The briefing output still echoes the request.
4. **Failures:**
   - usage or boundary errors (exit 2) write no observation;
   - an unwritable observation file fails the invocation (exit 2, no briefing printed), so there is never an unrecorded success;
   - each record is one complete line.
5. **Exit codes follow the existing CLI convention:** 0 briefing · 1 refusal · 2 usage or boundary error.
6. **Strict JSON for the whole output** (GF-3, NF-9): non-finite floats become `{type: float, value}`; dates and datetimes become `{type: date|datetime, value: ISO}`. This is done in the output adapter; the domain is unchanged.

## Purpose
Make the briefing callable, and record every request as evaluation evidence.

## Scope
- CLI adapter (an npm script, e.g. `eks:briefing`) with JSON and Markdown output and defined exit codes; a refusal gives a non-zero exit with candidates.
- One JSONL observation per request: request, resolution, refusal or briefing ID, commit.

## Non-goals
- No hook.
- No L1 change.
- An observation is not evidence of effectiveness.

## Dependencies
- EKS-82.

## Acceptance criteria
- Exit codes and outputs are tested.
- Each call writes exactly one observation line.
- Refusal output names the ambiguity and the candidates.

## Verification and evidence
- Adapter tests (RED → GREEN).

## Stop conditions
- Observation would capture personal data. It must hold no personal data; anonymity invariants apply.

## Documentation
- `developer_guide/eks_briefing/02_cli_and_observation.md`.
- Administrator note for the npm script and the observation file location.

## Rollback or disable
- Remove the npm script. The observation file is append-only and can be ignored.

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

## Requirements carried from the S3.1 review §6 (2026-11-27). Planning only; EKS-83 is not authorised

- **(a)** The observation needs a **briefing ID** and the **HEAD commit** (the briefing currently carries only the package's `reviewed_at_commit`), plus the package file path(s): "the output names its sources and commit".
- **(b)** Capture **which items or sources the agent opened** (source reading versus extract consumption; S3.0 §2), so that S3.6 can tell them apart.
- **(c)** The CLI builds `ScopeRequest`s. Malformed input is already refused as `INVALID_REQUEST` (EKS-88); the CLI must pass lists, never bare strings.
- **Output-shape note:** since EKS-88, refusal candidates are `{context, scope}` objects.

## Notes from the EKS-88 review (2026-11-28). Planning only; not authorised

- **NF-9:** the briefing carries every raw value. Unquoted YAML dates or timestamps arrive as date objects, so the CLI's JSON serialisation must handle them, or the package must quote them.
- **NF-12:** the output's `package` section is the raw package record. The context is at `package.scope.context` (and at the top-level `context`); there is no `package.context`.

## Notes from the EKS-89 review (2026-11-28). Planning only; not authorised

- **EF-5:** the request echo describes mappings with `str(k)` keys, which can collide. Acceptable for a description; the CLI should not rely on the echo round-tripping.
- **EF-8:** self-referential or very deeply nested input raises `RecursionError` in `_echo` and `_copy`. The CLI builds requests from arguments, which cannot nest, so it is low risk; handle it at the CLI boundary if needed.

## Notes from the EKS-90 review (2026-11-28). Planning only; not authorised

- **GF-3:** non-finite floats inside **package data** (YAML `.nan` / `.inf`) reach `Briefing.to_dict()`, and strict JSON fails. Together with NF-9 (YAML dates), the output adapter must guarantee strict JSON for the **whole** briefing and refusal output, not only the request echo.
- **Proposed RED carry-overs** (subject to the Principal's authorisation of EKS-83):
  - GF-1: assert the float-echo `value` labels;
  - GF-2: assert the holder order in the multi-holder message.
