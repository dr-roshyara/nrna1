# EKS-88 — S3.1 review follow-up: briefing fidelity and fail-closed edges

**Raised:** 2026-11-27 · **Source:** the independent review of EKS-82, `docs/eks/architecture/brainstorming/20261127-2359-eks-s3-1-independent-review.md` (verdict ACCEPT WITH CHANGES; RV-1 MAJOR) · **Class:** S3 slice follow-up (correction of EKS-82)
**Status:** **DONE** 2026-11-27. Awaiting Principal review. **EKS-83 was NOT implemented and remains NOT AUTHORISED.**
- *Superseded:* PLANNED, not authorised; IN PROGRESS (authorised 2026-11-27 by "Principal DDD Architect Commission — Authorise EKS-88 (Corrective Work for EKS-82)").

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

**RV-3:** `UnicodeDecodeError` (and other read errors) become `SourceError`. *(Wording corrected by EKS-89, NF-10. Read, decode and parse failures become `SourceError` and so a refusal. Any other loader exception is a programming error and propagates: no briefing, a loud failure. The earlier phrase "loader exceptions never escape" contradicted that interpretation.)*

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

## Result (2026-11-27)

**Commits:**
- RED `70396784c`: 24 strict-xfail defect tests, plus 8 unmarked regression tests; 148 passed, 24 xfailed.
- GREEN `eff3707af`: code, tests and guide; **172 passed**.
- Records: this commit.

**Disposition:**

| Finding | Disposition |
|---|---|
| RV-1 MAJOR, fidelity | **fixed.** Every package field (except `decisions`) and every item field is carried unchanged; extracts are normalised to `{label, text}`. Tests: `test_every_package_key_is_carried`, `test_every_item_key_is_carried`, `test_pilot_every_key_is_carried`. **No omissions remain, so no omission list is needed** |
| RV-2 aliasing | **fixed.** A structural copy is made on parse and on output (`_copy`, stdlib only; the domain stays pure) |
| RV-3 escaping errors | **fixed.** `UnicodeDecodeError` becomes `SourceError` in both adapters. Interpretation as stated at RED: other loader exceptions are programming errors and propagate (no briefing; loud) |
| RV-4 malformed requests | **fixed.** New refusal reason `INVALID_REQUEST`; `ScopeRequest.problems()`; the refusal stays serialisable |
| RV-5 holder candidates | **fixed**, per DEC-1 §7.3 (inputs that disagree are unresolved scope): `CONFLICTING_SCOPE` naming both contexts; `UNRESOLVED_REFERENCE` only when no package holds the reference |
| RV-6 catalogue | **fixed.** Every context with its one-line scope (the schema's `description`), sorted |
| RV-7 test gaps | **fixed.** 8 regression tests (union, nested prefix, duplicate IDs, unknown-context package, backslash, trailing slash, duplicate inputs, package-loader `SourceError`). The reviewer's survivors M1–M4 and M6 are now killed |
| RV-8 story deviations | **recorded, not implemented** (no feature expansion): see EKS-82 "Deviations (RV-8)". The process placeholder moved to EKS-84; story references deferred |
| RV-9 provenance | **fixed.** Commits must be text; a boolean `line` is refused |
| RV-10 guide snippet | **fixed.** `repo` is defined; the snippet was run as written and works |
| RV-11 path forms | **fixed by refusal.** `./`, empty segments, `..`, backslash and leading `/` give `INVALID_PATH` (requests) or `SourceError` (schema `code_path`). No normalisation |

**Recorded mutation run** (scratch copy; `tests/test_briefing.py` and `tests/test_architecture.py`):

| Mutant | File | Result | Run |
|---|---|---|---|
| CONTROL (unmutated) | `domain/briefing.py` | PASS | 79 passed in 0.67s |
| M1 multi-ref union | `domain/briefing.py` | KILLED | 1 failed, 78 passed in 0.73s |
| M2 longest prefix | `domain/briefing.py` | KILLED | 1 failed, 78 passed in 0.78s |
| M3 duplicate ids | `domain/briefing.py` | KILLED | 1 failed, 78 passed in 0.74s |
| M4 unknown-context package | `application/briefing.py` | KILLED | 1 failed, 78 passed in 0.73s |
| M6 backslash | `domain/briefing.py` | KILLED | 2 failed, 77 passed in 0.70s |
| A1 prefix widening | `domain/briefing.py` | KILLED | 1 failed, 78 passed in 0.69s |
| A2 two contexts | `domain/briefing.py` | KILLED | 3 failed, 76 passed in 0.70s |
| A3 path segments | `domain/briefing.py` | KILLED | 5 failed, 74 passed in 0.79s |
| A4 ambiguous refs | `domain/briefing.py` | KILLED | 2 failed, 77 passed in 0.71s |
| A5 unresolved ref | `domain/briefing.py` | KILLED | 2 failed, 77 passed in 0.68s |
| A6 clause cap | `domain/briefing.py` | KILLED | 1 failed, 78 passed in 0.69s |
| N1 RV-1 drop item fields | `domain/briefing.py` | KILLED | 3 failed, 76 passed in 0.78s |
| N2 RV-2 no copy | `domain/briefing.py` | KILLED | 1 failed, 78 passed in 0.74s |
| N3 RV-3 decode error | `adapters/package_files.py` | KILLED | 2 failed, 77 passed in 0.76s |
| N4 RV-4 no validation | `domain/briefing.py` | KILLED | 6 failed, 73 passed in 0.75s |
| N5 RV-5 elsewhere | `domain/briefing.py` | KILLED | 1 failed, 78 passed in 0.67s |
| N6 RV-9 bool line | `domain/briefing.py` | KILLED | 1 failed, 78 passed in 0.73s |
| N7 RV-6 catalogue | `domain/briefing.py` | KILLED | 3 failed, 76 passed in 0.77s |

**Architecture impact:**
- No new module, port or dependency.
- The domain stays stdlib-only (`pathlib` is no longer needed). The guards pass.
- The public names are unchanged. Added:
  - `RefusalReason.INVALID_REQUEST`;
  - `ScopeRequest.problems()`;
  - `ContextEntry`;
  - `Refusal.scopes`;
  - `Item.fields` and `Package.fields`.
- **Changed output shapes:**
  - `Refusal.to_dict()["candidates"]` is a list of `{context, scope}`;
  - the briefing's `package` section is the whole package record (except `decisions`).

**Documentation:**
- `developer_guide/eks_briefing/01_briefing_core.md` updated (design decisions, how it works, snippet, testing, pitfalls).
- **No administrator instructions:** no hook, setting, script or configuration changed.

**Remaining risks:**
- The pilot keeps residuals R-1 … R-9 in narrative only (a contract question).
- Non-`SourceError` loader exceptions propagate by design.
- PostgreSQL gates are untouched and not relevant here.
- The mutation run is a sample of 18 targeted mutants, not exhaustive.

## Independent review (2026-11-28)

`docs/eks/architecture/brainstorming/20261128-0010-eks-88-independent-review.md`: **ACCEPT WITH CHANGES** (fresh-context subagent, not human).
- **RV-1 … RV-11 are verified as fixed or recorded.** RV-1 is confirmed.
- **New findings are minor or nits:** NF-1, NF-2, NF-4 and NF-8 are minor.
- **Follow-up:** EKS-89 (not authorised).
- **NF-10:** the Scope wording "loader exceptions never escape" above is superseded by the stated interpretation: non-`SourceError` loader exceptions propagate. The Principal is to confirm.
