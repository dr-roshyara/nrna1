# 06 — Pinned sources: one resolution commit per briefing (EKS-118 G-3 slice 1)

**Purpose.** A briefing used to read its package and schema from the **working tree** and attach `git rev-parse HEAD` afterwards, falling back to `"unknown"`. So the commit it named was not necessarily the content it delivered. Since slice 1, the command resolves **one resolution commit first** and reads every source **from Git objects at that commit**. An uncommitted change is reported, never used.

**Where it fits.** Infrastructure only (adapters). The domain (`domain/briefing.py`) and the use case (`application/briefing.py`) are unchanged: they still receive loaders.

**Governing.** EKS-ADR-G3-01 §4.3 items 1–3, §4.7.1, §4.11 (`docs/eks/evaluation/20261209-0023-eks-118-g3-adr-eks-adr-g3-01-accepted.md`); G-3 decision record §10 (the Principal's bounded GO). Plan: `docs/plans/20261209-0040-eks-118-g3-slice-1-pinned-sources-plan.md`.

## Key files

| File | Role |
|---|---|
| `adapters/git_snapshot.py` | `resolve_snapshot(repo_root)` → `Snapshot(commit, head_state, head_branch)`; `Snapshot.read(path)` (bytes at the commit, or `None`); `Snapshot.change(path)` (`None`, `modified`, `deleted`, `untracked`); `git_env()`; `SnapshotUnavailable` |
| `adapters/package_files.py` | `parse_package_bytes`, `snapshot_package_loader`, `snapshot_context_map_loader` (the working-tree `read_package_file` stays for direct callers) |
| `adapters/briefing_cli.py` | seam `_snapshot(repo_root)` (replaces `_head_commit`); `_pinned_source`; `_dirty_inputs`; new envelope keys |
| `adapters/git_source_lines.py` | the verbatim check now uses the same `git_env()` |
| `tests/test_pinned_sources.py` | real throwaway repositories: AC-09, AC-02 (source part), FC-01…FC-04, Git hygiene |
| `tests/snapshot_double.py` | `WorkingTreeSnapshot`: serves a temporary directory's files as if committed, for the older command tests |

## How it works

```python
snapshot = _snapshot(args.repo_root)          # FIRST: no source is read before the commit is fixed
schema   = _pinned_source(str(args.schema), args.repo_root)   # (repo-relative path | None, shown name)
packages = [_pinned_source(s, args.repo_root) for s in sources]
dirty    = _dirty_inputs(snapshot, [schema, *packages])
result   = prepare_briefing(request,
                            snapshot_context_map_loader(snapshot.read, snapshot.commit, *schema),
                            snapshot_package_loader(snapshot.read, snapshot.commit, packages),
                            source_lines=_source_lines(args.repo_root))
```

- **Resolution commit:** `git rev-parse --verify --quiet HEAD^{commit}`, once. `symbolic-ref` gives the branch, or `detached`.
- **Reading:** `git cat-file blob <commit>:./<path>`; the `./` form keeps the path relative to `--repo-root`.
- **Git hygiene:** no inherited `GIT_*` (e.g. `GIT_DIR` set inside a hook), `GIT_OPTIONAL_LOCKS=0`, `GIT_NO_REPLACE_OBJECTS=1` (a `git replace` cannot change what a commit id delivers).

## Output (envelope; `result` unchanged)

| Key | Meaning |
|---|---|
| `head_commit` | = `resolution_commit`; can no longer be `"unknown"` |
| `resolution_commit` | full commit id the sources were read from |
| `head_state`, `head_branch` | `branch` + name, or `detached` + `null` |
| `dirty_inputs` | `[{path, kind}]` for the schema and packages with uncommitted change (`modified`, `deleted`, `untracked`) |

Markdown adds `Resolution commit: … ; sources are read from this commit` and, when present, `Uncommitted inputs (reported, not used; the briefing reflects the committed snapshot)`.

## Failure behaviour

| Condition | Result |
|---|---|
| root not in a work tree; unborn or unreadable HEAD; git not runnable | exit 2, stderr "no resolution commit", **no observation** |
| package or schema outside the repository, or absent at the commit (e.g. untracked) | refusal `SOURCE_UNAVAILABLE` "… is not at the resolution commit …", exit 1, observation recorded; an outside path is named only by pseudonym |
| package or schema modified/deleted in the working tree | briefing from the commit; reported in `dirty_inputs` |

## Using it

Commit the package (and schema) before briefing from it. `npm run eks:briefing -- --package <file> …` otherwise refuses with `SOURCE_UNAVAILABLE`, or briefs the **committed** version and lists the edit under `dirty_inputs`.

## Testing

```bash
cd scripts && python3 -m pytest -q knowledgeos/governance/engineering_path/tests/test_pinned_sources.py
```

Older command tests replace `_snapshot` with `WorkingTreeSnapshot(root, FIXED_HEAD)`; pinning itself is tested only against real git.

## Pitfalls

- An edited, uncommitted package is **not** what you get: check `dirty_inputs`.
- Not yet here (slice 2): blob ids, history fingerprint, shallow/grafts flags, package drift, execution identity. No reproducibility claim is made.
- The briefing is still the pre-G-3 contract (whole package; no ranking, no C-4/N-3 handling).

**Traceability:** EKS-118 · G-3 slice 1 · EKS-ADR-G3-01 §4.3/§4.7.1/§4.11 · AC-09, AC-02 (source part), FC-01…FC-04 · decision record §10.
