# EKS-118 G-3 slice 1 — pinned source snapshot and source resolution (plan)

**Status:** DONE — awaiting the Principal's review before slice 2 · **Authority:** G-3 decision record §10 (Principal GO, 2026-12-09) · **ADR:** EKS-ADR-G3-01 (`docs/eks/evaluation/20261209-0023-eks-118-g3-adr-eks-adr-g3-01-accepted.md`) §4.3 items 1–3, §4.7.1 (`head_commit`, `resolution_commit`, `dirty_inputs`), §4.11 rows 1–5; AC-09, AC-02 (source part); FC-01–FC-04.

Engineering briefing: skipped — not a product change (EKS tooling under scripts/; no bounded context).

Risk tier: **R1 (EP-01-Light)** — `npm run engineering-path:classify` over `adapters/briefing_cli.py`, `adapters/package_files.py`, `adapters/git_snapshot.py`, `adapters/git_source_lines.py`, `tests/test_cli_briefing.py` (all R1, `scripts/**`). The Principal's GO covers it.

## Objective
The briefing reads the package and schema from ONE resolution commit (HEAD, resolved once, before any source is read), never from the working tree; `head_commit` equals that commit and can no longer be `"unknown"`.

## Scope (slice 1 only)
1. New adapter `adapters/git_snapshot.py`: resolve HEAD once (full id; branch or detached); read a repository-relative path at that commit; report uncommitted change of a cited input (modified / deleted / untracked). Git hygiene: no inherited `GIT_*`, `GIT_OPTIONAL_LOCKS=0`, `GIT_NO_REPLACE_OBJECTS=1`.
2. `package_files.py`: parse package/schema TEXT; loaders that read through the snapshot.
3. `briefing_cli.py`: snapshot first; package/schema paths made repository-relative; outside the repository or absent at the commit → `SOURCE_UNAVAILABLE` "not at the resolution commit" (exit 1, observation recorded); unborn HEAD / no work tree / git not runnable → exit 2, no observation. Envelope: `head_commit` = `resolution_commit`, new `resolution_commit`, `head_state`, `head_branch`, `dirty_inputs`.
4. `git_source_lines.py`: the same Git hygiene for the verbatim check.
5. Tests: new `tests/test_pinned_sources.py` (RED first); the existing CLI test fixture moves from the `_head_commit` seam to a working-tree snapshot double (authorised test revision, ADR §8).

## Not in slice 1
Blob ids, history fingerprint, shallow/grafts, `package_drift`, execution identity → slice 2. N-3 / C-4 / attestation / plan inputs → not authorised here. No `contract` label (ADR §4.12: not authorised).

## Progress
- [x] RED: 14 tests in `tests/test_pinned_sources.py`; 12 failed before implementation, 2 (root outside a work tree; replacement objects) already held and stay as regression guards
- [x] GREEN: 14/14
- [x] regression: whole engineering_path suite 793 passed (779 before + 14); older command tests moved to the `WorkingTreeSnapshot` double; `test_f2` golden now compared with the four new envelope keys removed (result unchanged)
- [x] real run: `npm run eks:briefing -- --package docs/knowledge/portal/packages/organisation.yaml --context organisation` → briefing, `head_state: branch`, `dirty_inputs: []` (appended one line to the local, git-ignored briefing.jsonl)
- [x] dev guide `developer_guide/eks_briefing/06_pinned_sources.md` · [x] commit · [x] completion report; STOP for review
