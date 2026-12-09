# 07 — Execution identity, reproducibility and package drift (EKS-118 G-3 slice 2)

**Purpose.** Slice 1 fixed *which committed content* a briefing reads. Slice 2 records *what produced it*: five identities, kept apart, and two honest claims. **An accurately identified execution is not a reproducible one:** today every briefing is `NOT_REPRODUCIBLE`, because no dependency lock and no PKS contract-version or scope-rule field exists. The slice reports this honestly and invents neither.

**Where it fits.** Infrastructure (adapters). The domain and `result` are unchanged; everything sits in the envelope.

**Governing.** EKS-ADR-G3-01 §4.3 items 4–6, §4.10 (`docs/eks/evaluation/20261209-0023-eks-118-g3-adr-eks-adr-g3-01-accepted.md`); acceptance conditions in the G-3 decision record §10.2(b) (the entry point is identified) and (d) (`NOT_REPRODUCIBLE` whenever an identity is incomplete). Plan: `docs/plans/20261209-0130-eks-118-g3-slice-2-execution-identity-plan.md`.

## Key files

| File | Role |
|---|---|
| `adapters/execution_identity.py` | `source_identity`, `tool_identity`, `dependency_identity`, `runtime_identity`, `configuration_identity`, `finish` (both claims), `package_drift` |
| `adapters/git_snapshot.py` | identity facts: `blob(path, commit)`, `working_blobs` (`git hash-object`, never `-w`), `resolve_commit`, `history_fingerprint`, `shallow`, `grafts_present`, `git_version` |
| `adapters/briefing_cli.py` | seam `_tool_files()` → (entry point = the `__main__` file, imported `knowledgeos.*` modules without tests); `_identity(...)`; envelope keys |
| `adapters/briefing_output.py` | Markdown: `Execution`, `Source snapshot reproducible`, `Package drift` |
| `tests/test_execution_identity.py` | 23 tests, real throwaway repositories; a synthetic `tool/` stands in for the tool files |

## The five identities (`execution_identity`)

| # | Key | Content | Complete when |
|---|---|---|---|
| 1 | `source_snapshot` | resolution commit, head state, `history_fingerprint` (sorted root commits; **metadata, not a repository identity**), `shallow`, `grafts_present`, `replacement_disabled: true`, `sources: [{role, path, blob}]` | not shallow, no grafts, every source at the commit |
| 2 | `tool` | `entry_point` (the `__main__` file) and `modules`: every module of the tool's own top-level package (`knowledgeos`, test modules excluded) **loaded in this run** (read from `sys.modules`, not from import statements); repository code outside that package is not covered. Each `{path, blob, state}` with state `clean` / `modified` / `untracked` / `outside the repository` (outside paths pseudonymous); `selection_rules: "pre-G-3 contract (no G-3 rule implemented)"` | entry point identified, every file clean |
| 3 | `dependency` | third-party **top-level** modules named in absolute import statements of the tool files above **and loaded in this run**: `{module, distribution, version, content_sha256}` (`content_sha256` hashes the module's package directory, `__pycache__` excluded; an unreadable file gives `null` and a listed gap, never an abort); `declared: "MISSING"`. **Not resolved:** transitive imports of those dependencies, dynamic imports, an ambiguous module-to-distribution mapping (the first distribution is taken); a missing distribution or version shows as `null` but is not yet listed as incomplete. These must be reported individually before dependency identity could ever be claimed complete | a declared identity exists and matches — **never today** |
| 4 | `runtime` | implementation, version, build, compiler, platform, Git version; `stdlib_location_class: "not recorded"` (the ADR requires it but defines no vocabulary; none is invented) | all recorded — **never today** (location class not recorded) |
| 5 | `configuration` | arguments (paths relative or pseudonymous; task text only as SHA-256 and length), environment (`PYTHONPATH_set`, `PYTHONNOUSERSITE`, `PYTHONIOENCODING`, `isolated_mode`), stdout encoding, `package_contract_version` and `scope_rule_identity`: `"MISSING"` | no `MISSING` — **never today** |

## The two claims (`reproducibility`)

```json
{"source_snapshot_reproducible": true,
 "execution": "NOT_REPRODUCIBLE",
 "incomplete": ["3 dependency: no declared dependency identity (lock or manifest)",
                "4 runtime: standard-library location class not recorded",
                "5 configuration: package contract version MISSING (no PKS-declared field)",
                "5 configuration: scope-rule identity MISSING (no PKS-declared field)"],
 "use": "diagnostic only; never validation evidence"}
```

`execution` is `REPRODUCIBLE` only when `incomplete` is empty (tested as an equivalence).

## Package drift (`package_drift`)

Per supplied package: its blob at the resolution commit against its blob at `reviewed_at_commit`: `none`, `drifted`, or `not comparable: <reason>` (not at the resolution commit; no `reviewed_at_commit`; it does not resolve to a commit; the package was absent there). Reported, never reconciled.

**Limitation — not a content-drift signal (independent review F-A; Principal/PKS decision pending).** The comparison is file-level, and `reviewed_at_commit` is read from the package itself. A package that records its own review commit changes its file by doing so, so `none` is effectively unreachable and **a metadata-only change and a substantive content change both give `drifted`**. For Organisation the observed `drifted` therefore cannot tell whether reviewed content changed. PKS's consumer contract also uses `reviewed_at_commit` as the commit where references resolve, not as the commit holding the reviewed package. **Do not read `drifted` as evidence that reviewed content changed.** The algorithm and output are frozen until the Principal and PKS decide what drift means.

## Testing

```bash
cd scripts && python3 -m pytest -q knowledgeos/governance/engineering_path/tests/test_execution_identity.py
```

The older command tests use `WorkingTreeSnapshot` (fixed identity facts). Identity against real Git is tested only in `test_execution_identity.py`.

## Pitfalls

- Uncommitted tool code is named file by file (`2 tool implementation: <path> modified`); the briefing is still issued (FC-13), as a diagnostic run.
- A shallow clone or a grafts file makes the source snapshot incomplete.
- Run outside the repository that holds the tool, the tool files show as `outside the repository`.
- Measured cost: a real briefing took 1.5–2.1 s on the author's machine; `importlib.metadata.packages_distributions` alone takes about 0.4 s (cached per process).

**Correction after the independent review (F-B, F-C, F-F; documentation F-D, F-E, F-I):** runtime location class reported "not recorded" (runtime incomplete); an unreadable dependency file is a listed gap, not exit 3; tests for the real entry point (subprocess), `finish` both ways, and repository non-mutation.

**Traceability:** EKS-118 · G-3 slice 2 · EKS-ADR-G3-01 §4.3/§4.10 · AC-15, FC-13 · decision record §10.2(b)(d).
