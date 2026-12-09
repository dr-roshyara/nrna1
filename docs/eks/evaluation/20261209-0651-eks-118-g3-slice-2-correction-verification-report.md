# EKS-118 G-3 slice 2 correction (`efaf07ae5`) — verification report (verbatim)

Read-only fresh subagent, launched by the curator at the Principal's request ("yes, verify the correction"); same model family, not institutionally independent. sha256 of the text below: `ce9e80356d5b130880074e86f0351890979b9a809fd5eec9528c2f7f372f3dc7`.

---

# Correction verification — EKS-118 G-3 slice 2, commit `efaf07ae5`

**Verifier disclosure.** This verifier is a read-only subagent launched by the curator, who also implemented slice 2 and the correction. It shares the implementer's model family (Claude). **It is not institutionally independent.** Every judgement below comes from the repository (Git objects, code, tests, probes in the scratch area), not from the commit message or the completion report. No repository file was changed. Git was used only for reading (`show`, `diff`, `log`, `archive`, `branch -r`, `rev-list`, `reflog`).

## 1. Verdict

**VERIFIED WITH FINDINGS.**

- F-B and F-C are fixed as the commission requires.
- The F-F tests exist and test the observable contract.
- The documentation changes are limited to F-D, F-E, F-I and the drift-limitation wording.
- The package-drift code and its output are byte-identical to `6ade0980a`.
- The change stays within its scope, and the commit is not pushed.
- 821 tests pass.

There is one new **Low** finding (N-1): an unreadable *directory* inside a dependency is still skipped silently. This is a residual of F-C. It is not covered by the commission's wording, and today it cannot produce a false claim. There are also three Info observations.

## 2. Evidence inspected

**Commits and diffs**
- `git show efaf07ae5`: full diff, 6 files.
- `git diff 6ade0980a efaf07ae5 -- scripts`: only 3 files. `git log 6ade0980a..efaf07ae5 -- scripts/knowledgeos/governance/engineering_path` shows only `efaf07ae5`.

**Governing texts**
- Independent review `independent-review-report.md`: F-B, F-C, F-D, F-E, F-F, F-I and §11. Its sha256 is `1afce623ef70…cc266d`, which matches the hash quoted in the plan.
- ADR §4.10: line 525 (identity 4 includes the "standard-library location class (not a local path)"), line 530 (list every incomplete identity) and lines 548–549 (identity gaps do not block).
- The commission itself is not in the repository. I checked against the summary the caller supplied.

**Probes** (all under `scratchpad/slice2review/`)
- `fc/probe_fc2.py`: a real in-process briefing on the Organisation package. `pathlib.Path.read_bytes` was patched to raise `PermissionError` on `yaml/scanner.py`. This deliberately avoids the new `_read_bytes` seam, so the real code path is exercised.
- `fc/probe_dir.py` and `fc/probe_dir2.py`: the error behaviour of `_content_sha256` on a scratch fake package.
- `red2/`: a `git archive` of `6ade0980a`'s `scripts/knowledgeos` with the corrected test file put in, to check the RED claim.
- `chmod` was refused by the sandbox, so unreadability was simulated in-process.

## 3. Per-finding resolution

| Finding | Commission requirement | What the code does at `efaf07ae5` | Test | Probe | Resolution |
|---|---|---|---|---|---|
| **F-B** | Report the location class as "not recorded", runtime incomplete, no vocabulary invented | `runtime_identity` adds `"stdlib_location_class": "not recorded"` (constant `NOT_RECORDED`). It sets `complete: False` unconditionally and appends `"standard-library location class not recorded"` to `_incomplete`. No path is classified and no vocabulary is introduced. | `test_runtime_identity_is_incomplete_without_the_standard_library_location_class` asserts the field, `complete is False`, and the exact entry `4 runtime: standard-library location class not recorded` in `reproducibility.incomplete`. It fails on `6ade0980a` (KeyError) and passes now. | Real run: `{'stdlib_location_class': 'not recorded', 'complete': False}`, with the entry listed | **Resolved** |
| **F-C** | An unreadable dependency file is an identity gap; the run continues NOT_REPRODUCIBLE; no exit 3 | `_content_sha256` now returns `(hash, None)` or `(None, reason)`. `rglob`, the hashing and the read sit inside `try … except OSError`. `dependency_identity` appends `"<module> content not hashable (<ExcName>)"` to `_incomplete` and records `content_sha256: null`. | `test_unreadable_dependency_file_is_reported_not_fatal` asserts rc 0, a null hash, the exact gap text and `NOT_REPRODUCIBLE` | `probe_fc2.py`, with the seam **not** used: rc 0, 115 525 bytes of stdout, `yaml content_sha256: None`, the gap `3 dependency: yaml content not hashable (PermissionError)` listed, observation written, `git status` unchanged. The original review's probe gave rc 3 on `6ade0980a`. A `stat` failure on a file is also reported (`(None, 'PermissionError')`). | **Resolved for files.** Residual for unreadable directories (N-1). |
| **F-F (1)** real entry point (subprocess) | Test through the real entry point | `test_subprocess_records_the_real_entry_point` runs `eks_path.py` with `subprocess.run`, with no seam replaced. The launcher lies outside the throwaway repository, so the test asserts the entry equals the pseudonym `sha256(<real eks_path.py path>)[:16]`, which identifies `eks_path.py` and not pytest. It also asserts that no local path leaks and that there are at least 20 modules. | Passes | n/a | **Resolved.** The in-repository `clean` state is still evidenced only by real runs (N-3). |
| **F-F (2)** `finish` both outcomes | Unit test with all identities complete and with one incomplete | `test_finish_claims_reproducible_only_when_every_identity_is_complete` checks: all five complete gives `REPRODUCIBLE`, `[]` and `"reproducible execution"`; each one of the five incomplete in turn gives `NOT_REPRODUCIBLE`, one entry, the diagnostic `use`, and the correct `source_snapshot_reproducible`. | Passes | n/a | **Resolved** |
| **F-F (3)** repository non-mutation | Test that the repository is unchanged | `test_a_briefing_does_not_mutate_the_repository` hashes the path and content of every file under `.git`, plus `status --porcelain --untracked-files=all`, before and after a run | Passes | `probe_fc2` also left the real repository's status unchanged | **Resolved** (in-process, synthetic repository) |
| **F-F (runtime, dep-read)** | A runtime test and a dependency-read-failure test | These are the F-B and F-C tests above | Pass | | **Resolved** |
| **Docs F-D** | Precision only | The guide 07 row 3 and the module docstring now state: top-level modules named in absolute imports **and** loaded; transitive and dynamic imports, ambiguous mapping (first distribution taken) and null distribution or version not listed; must be reported before completeness can be claimed. | | | **Resolved**, wording matches the code |
| **Docs F-E** | Precision only | The guide row 2, the module docstring and the `_tool_files` docstring now say: loaded modules of the `knowledgeos` top-level package from `sys.modules`; names containing `.tests` excluded; repository code outside that package not covered. | | | **Resolved** |
| **Docs F-I** | Precision only | The "about 1 s" timing is replaced by measured figures (1.5–2.1 s per briefing, about 0.4 s for `packages_distributions`). The drift paragraph now says Organisation's `drifted` cannot tell content from metadata, and gives PKS's verification-anchor meaning. | | | **Resolved.** The drift paragraph is guide text only; output is unchanged (§4). |

**Changed existing test.** In `test_runtime_identity` exactly one line was removed: `assert rt["complete"] is True`. That assertion encoded defect F-B. It is replaced by a stricter assertion (`complete is False` plus the named gap) in the new test. The test's other assertions (implementation, version, build, platform, git) are unchanged. No other existing test hunk exists. The diff of `tests/` has a single `-` line. **No weakening.**

**RED check.**
- I ran the corrected test file against `6ade0980a`'s code in `red2/`: 2 failed and 26 passed. This matches the commit's claim of "2 RED, 3 coverage tests passing at once".
- However, the F-C test fails there with `AttributeError: … no attribute '_read_bytes'` (the seam is missing), not because of exit 3. Its RED shows that the seam is absent, not the defect itself. The defect is evidenced behaviourally by the review's original probe (rc 3) and by `probe_fc2.py` here (rc 0 after the fix) (Info N-2).
- RED-first ordering cannot be evidenced from history, because the correction is a single commit.

## 4. Hold checks

**Package drift is byte-unchanged.**
- The text of `package_drift` from its `def` to the end of the file hashes to `417160fc…5c24` at both `6ade0980a` and `efaf07ae5` (19 lines).
- The block of `briefing_cli._reviewed_at` hashes identically at both commits.
- `git diff 6ade0980a efaf07ae5 -- adapters/briefing_output.py` is empty. The Markdown line `- **Package drift:** \`{path}\`: {state}` is at l.179 and is unchanged.
- None of the diff hunks in `execution_identity.py` (l.12, 46, 113–119, 138–153, 163) or in `briefing_cli.py` (l.107, docstring only) touches drift.
- No drift test changed. The real run still gives `{'path': 'docs/knowledge/portal/packages/organisation.yaml', 'reviewed_at_commit': 'ad643b0d2', 'state': 'drifted'}`.
- No drift warning or qualifier was added to the output.
- **Hold kept.**

**Scope.** Every file and hunk in `efaf07ae5`:

| File | Hunks | In scope? |
|---|---|---|
| `adapters/execution_identity.py` | docstring identities 2–4 (F-E, F-D, F-B); `NOT_RECORDED` constant; `_read_bytes` seam and `_content_sha256` error handling (F-C); `dependency_identity` gaps (F-C); `runtime_identity` (F-B) | yes |
| `adapters/briefing_cli.py` | `_tool_files` docstring only (F-E) | yes (docs precision) |
| `tests/test_execution_identity.py` | one assertion removed (F-B), 5 tests added (F-B, F-C, F-F ×3) | yes |
| `developer_guide/eks_briefing/07_execution_identity.md` | table rows 2–4; incomplete example (+1 line); drift-limitation paragraph; timing; correction note | yes (docs F-D/E/I; the drift text is documentation, not output) |
| `docs/plans/20261209-0130-…-plan.md` | appended a "Correction after the independent review" section | yes (plan progress) |
| `.claude/sessions/2026-12-09.md` | +1 line | yes (session log) |

- No ADR, PKS, package, schema, `briefing_output.py`, `git_snapshot.py` or other slice-3 file was changed.
- `git log 6ade0980a..efaf07ae5` on the ADR and on `docs/knowledge/portal/packages` is empty.
- The working tree for the tool directory is clean, and HEAD is `efaf07ae5`.
- **Scope kept.**

**Push.**
- `git branch -r --contains efaf07ae5` is empty.
- `git merge-base --is-ancestor efaf07ae5 origin/election-flow-updated` is false.
- The upstream ref `origin/election-flow-updated` is `e56812062`, last updated by a push on 2026-11-29 (reflog). The branch is 1852 commits ahead of it.
- **Not pushed**, as far as the local remote-tracking refs show. A push from another clone cannot be ruled out without contacting the remote, which was not done.

## 5. Test result

`cd scripts && python3 -m pytest -q -p no:cacheprovider knowledgeos/governance/engineering_path/tests`: **821 passed in 35.22 s** (Python 3.13.2). That is 816 + 5. `tests/test_execution_identity.py` alone gives 28 passed.

## 6. Invariant `execution == REPRODUCIBLE ⇔ incomplete == []`

- `finish` sets `execution` only from the concatenated `_incomplete` lists, so the biconditional holds by construction.
- Every identity constructor keeps `complete` consistent with its list:
  - source snapshot and tool use `complete: not incomplete`;
  - dependency, runtime and configuration use `complete: False` with a list that is never empty.
- So no identity can report `complete: False` while contributing nothing to `incomplete`.
- The invariant is now also tested in both directions (F-F 2), and the probe printed `invariant: True`.
- Today the result is always `NOT_REPRODUCIBLE`, because identities 3, 4 and 5 can never be complete.

## 7. New findings

**N-1: an unreadable directory inside a dependency package is silently skipped (Low; residual of F-C).**
- `Path.rglob` in Python 3.13 swallows `OSError` from `scandir`.
- In `probe_dir2.py`, the subdirectory `fakepkg/sub` was made unreadable by patching `glob._StringGlobber.scandir`. The result was `('1cd54392…', None)`: a **different hash**, computed over a subset of files, with **no gap reported**.
- File-level read and `stat` failures *are* reported, as shown above.
- **Consequence today:** none for the claims. Identity 3 is always incomplete ("no declared dependency identity"), so no `REPRODUCIBLE` can follow. But the recorded `content_sha256` would then misidentify the dependency's content without saying so.
- The commission's wording ("an unreadable dependency file") is met.
- **Possible fix**, needing separate authorisation: walk the directory with `os.walk(onerror=…)` and report a gap.

**N-2: the F-C RED test fails for the absence of the seam, not for the defect (Info).** See §3, RED check. The fix itself is behaviourally verified by `probe_fc2.py` without the seam.

**N-3: the subprocess test checks the real entry point only in the "outside the repository" state (Info).** The test proves the entry is `eks_path.py`, through the pseudonym of its real path. It does not show the `clean`/blob form inside the tool's own repository, which still rests on real runs (the original review and `probe_fc2`-style runs). This is acceptable for the commission.

**N-4: F-D per-dependency gaps remain unlisted, as commissioned (Info).** A null distribution or version, and an ambiguous mapping, are documented but not added to `incomplete`. Today this is masked by the hard-coded declared-identity gap. It must be closed before identity 3 could ever be complete, as the guide now says.

## 8. Decisions that remain with the Principal

1. **Slice 2 acceptance** after this correction.
2. **Package-drift semantics** (independent review F-A): what `reviewed_at_commit` denotes; whether reviewed content is separated from review metadata; whether to authorise an output qualifier or warning. The output is unchanged, as held.
3. **Standard-library location class vocabulary:** only if the Principal wants identity 4 ever to become complete (an ADR clarification).
4. **N-1:** whether to authorise a narrow follow-up (report unreadable dependency directories as a gap), or to record it as a known limitation.
5. **Slice 3 scope** (decision record §10.6): still pending and not affected.

**End of correction verification report**
