# EKS-88 — S3.1 review follow-up: briefing fidelity and fail-closed edges

**Raised:** 2026-11-27 · **Source:** the independent review of EKS-82, `docs/eks/architecture/brainstorming/20261127-2359-eks-s3-1-independent-review.md` (verdict ACCEPT WITH CHANGES; RV-1 MAJOR) · **Class:** S3 slice follow-up (correction of EKS-82)
**Status:** **IN PROGRESS: AUTHORISED** 2026-11-27 by "Principal DDD Architect Commission — Authorise EKS-88 (Corrective Work for EKS-82)". EKS-83 remains NOT AUTHORISED.
- **Stage A (RED):** committed.
- *Superseded:* PLANNED, not authorised.

**Risk tier (`npm run engineering-path:classify`): R1 (EP-01-Light).**
- **Paths assessed:**
  - `engineering_path/{domain,application}/briefing.py`
  - `adapters/package_files.py`
  - `tests/test_briefing.py` (R1)
  - `developer_guide/eks_briefing/01_briefing_core.md` (R0)
- **The plan is the Principal's commission.**

**Interpretations stated before implementation:**
- **RV-3:** every read, decode or parse failure in the adapters becomes a `SourceError` (a refusal). Any other loader exception is a programming error: it propagates loudly, and no briefing is produced (still fail-closed).
- **RV-4:** a new refusal **reason** `INVALID_REQUEST` (no existing reason fits); not a new resolution policy.
- **RV-5:** derived from DEC-1 §7.3, where disagreeing inputs are "unresolved scope", with the named contexts and the stray inputs' contexts as candidates. So a reference held by another context's package gives `CONFLICTING_SCOPE` naming both.
- **RV-11:** `./`, absolute, `..` and backslash forms are **refused**, in requests and in schema code_paths. No permissive normalisation.

## Purpose
Make EKS-82's claim "the package is carried unchanged" true, and close the fail-closed edges, before the briefing is exposed through a CLI (EKS-83).

## Scope (test-first; one RED commit, one GREEN commit)

**RV-1 (MAJOR):**
- carry every package field and every item field not yet carried (`product`, `revision`, `owner`, `maintenance`, `critical_rule`, `comparison_basis`, `authoritative_sources`, `conflicts_note`, `gaps_note`, the full `scope`, per-item `extract_note`), unchanged;
- add a test that every package key is carried or explicitly listed as omitted.

**RV-2:** no aliasing between the briefing output and the package or loader data.

**RV-3:** `UnicodeDecodeError` (and other read errors) become `SourceError`. Loader exceptions never escape as uncaught errors.

**RV-4:** type validation of `ScopeRequest`. A bare string or a non-string element gives a refusal, not an exception.

**RV-5:** a reference held by a different package names the holding packages as candidates. The reason is to be confirmed.

**RV-6:** refusal candidates list every context with its scope line (DEC-1 §7.3).

**RV-7:** tests for:
- the multi-reference union;
- the longest-prefix choice (nested code_path);
- duplicate decision IDs;
- a package naming an unknown context;
- backslash, `./` and trailing-slash paths;
- duplicate inputs;
- `SOURCE_UNAVAILABLE` from the package loader.

**RV-8:** record "story references" and the "process placeholder" as deviations moved to EKS-84, or implement story references if the Principal wants them in S3.1.

**RV-9:** commits must be text, in both places; a bool `line` is refused.

**RV-10, RV-11:** fix the guide snippet; normalise or refuse `./` paths and schema code_paths.

## Non-goals
- No CLI, observation, risk tier, hook, LCOM4 or `.claude/CLAUDE.md` change.
- The pilot is not modified.

## Acceptance criteria
- Every RV item above is resolved or recorded as a deviation with a reason.
- The reviewer's surviving mutants M1–M4 and M6 are killed.
- The full suite passes.
- The guide `developer_guide/eks_briefing/01_briefing_core.md` is updated.

## Dependencies
- Principal authorisation.
- It must precede EKS-83. EKS-83 should also take over review §6 (a) to (c): a briefing ID and HEAD commit in the output, capture of the items the agent opened, and request validation at the CLI.

## Rollback
- Revert the two commits. The core is not wired.
