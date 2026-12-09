# EKS-118 G-3 slice 2 — execution identity, reproducibility and package drift (plan)

**Status:** DONE — awaiting the Principal's review; slice 3 not started · **Authority:** the Principal's GO for slice 2 (2026-12-09; Principal Reviewer commission relayed with "If you agree follow it"), under decision record §10 · **ADR:** EKS-ADR-G3-01 §4.3 items 4–6, §4.7.1, §4.10, §4.11 (identity rows); AC-15; FC-13; acceptance condition §10.2(b) (entry point), (d) (NOT_REPRODUCIBLE).

Engineering briefing: skipped — not a product change (EKS tooling under scripts/; no bounded context).

Risk tier: **R1 (EP-01-Light)** — all paths under `scripts/knowledgeos/governance/engineering_path/` (`scripts/**`).

## Preflight (Slice 1 source-line consistency) — PASSED
Evidence at `109b39491`: `application/briefing.py` `verify_extracts` calls `source_lines(prov.file, prov.commit, prov.line)`; `adapters/git_source_lines.py` resolves that **cited** commit (`resolve(commit)`, l.92) and reads `cat-file blob <full>:<file>` (l.75). No `HEAD` is read. The cited commit id sits in the package blob read at the resolution commit, so the quoted content is identified transitively by the package's blob; commit content is immutable, and replacement objects are disabled since slice 1. A HEAD movement during a briefing cannot mix content. No Slice 1 correction needed.

## Scope
- `adapters/git_snapshot.py`: blob id at a commit; working-tree blob ids (`git hash-object`, no `-w`); history fingerprint; shallow; grafts; Git version; resolve a cited commit id.
- New `adapters/execution_identity.py`: the five identities, `reproducibility`, `package_drift`.
- `adapters/briefing_cli.py`: seam `_tool_files()` (entry point + imported repository modules); envelope keys `execution_identity`, `reproducibility`, `package_drift`.
- `adapters/briefing_output.py`: Markdown lines for execution and drift.
- Tests: new `tests/test_execution_identity.py` (RED first); `tests/snapshot_double.py` extended; the `test_f2` golden pops the new keys.

## Decisions within the ADR's bounds (stated, not invented)
- **No rule identities** (`EKS-G3-SEL-2`, `EKS-G3-ORD-2`, AC-16): the G-3 selection is not implemented; claiming them would be false. Recorded as `selection_rules: "pre-G-3 contract (no G-3 rule implemented)"`.
- **Dependency declaration:** no lock or manifest exists and the ADR names no format (UQ-4) → `declared: MISSING`; never invented.
- **PKS contract version / scope-rule identity:** no PKS field name is defined → `MISSING`, with the reason; no field name invented.
- **Dependencies found by reading the tool modules' import statements** (absolute imports, not standard library, not the tool's own package), so the test runner's own imports are not counted.

## Not in slice 2
Slice 3; C-4/N-3; attestation; plan inputs; R1/R3; any PKS or package change.

## Progress
- [x] RED: 23 tests in `tests/test_execution_identity.py`, all failing first (22 errors at the missing `_tool_files` seam, 1 failure)
- [x] GREEN: 23/23
- [x] regression: 816 passed (793 + 23); older tests' `WorkingTreeSnapshot` gained fixed identity facts; `test_f2` golden pops the three new keys
- [x] real run (Organisation, HEAD, uncommitted tool files): NOT_REPRODUCIBLE naming 4 tool files, the dependency declaration and both PKS fields; source snapshot reproducible; entry point `eks_path.py` clean; PyYAML 6.0.3; drift `drifted`; 2.1 s
- [x] dev guide 07 + pointer rows in `developer_guide/knowledgeos/00_index.md` (resolves the area warning) · [x] CONTEXT · [x] commit · [x] report, STOP

## Finding for the Principal
Package drift as specified (blob at resolution commit vs blob at `reviewed_at_commit`) is **always `drifted` for a package that records its own review commit**, because writing that field changes the file. Implemented as written; not reinterpreted.

## Correction after the independent review (2026-12-09)
Authority: the Principal's approval of the Principal Reviewer's bounded correction commission (relayed with "If you agree follow it"). Independent review: ACCEPT WITH CONDITIONS (report in the session scratchpad, sha256 `1afce623…266d`; same model family as the author, disclosed).
- [x] RED: 5 new tests; the 2 defect tests failed (F-B runtime location class; F-C unreadable dependency file), the 3 coverage tests (real entry point by subprocess; `finish` both outcomes; repository non-mutation) passed at once, as test gaps, not defects. The earlier `test_runtime_identity` no longer asserts `complete: true` (it encoded F-B).
- [x] GREEN: F-B `stdlib_location_class: "not recorded"`, runtime incomplete; F-C read/hash `OSError` → `content_sha256: null` and "3 dependency: <module> content not hashable (<error>)", briefing continues.
- [x] regression 821 passed (816 + 5); real Organisation run: NOT_REPRODUCIBLE, runtime gap listed, repository unchanged (status, HEAD, object counts identical before/after).
- [x] documentation: guide 07 (tool and dependency discovery boundaries and limits, runtime row, drift limitation, measured timing), `execution_identity.py` and `_tool_files` docstrings.
- **Unchanged (held):** `package_drift` algorithm and output; no drift warning (needs the Principal's separate output-contract approval). Slice 3 not started. Not pushed.
