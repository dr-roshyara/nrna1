# EKS-118 G-3 slice 2 — independent review report (verbatim)

Read-only fresh subagent, launched by the curator (the slice 2 author); same model family, not institutionally independent. Commission: `docs/eks/evaluation/20261209-0601-eks-118-g3-slice-2-principal-reviewer-review-and-commission.md`. Recorded under the Principal's approval of recording (decision record §11). sha256 of the text below: `1afce623ef70f44da7447555e1f83e47039d3d697652caa1bc4030f9e9cc266d`.

---

# Independent review — EKS-118 G-3 Slice 2 (execution identity, reproducibility, package drift)

**Reviewer disclosure.** This review was carried out by a read-only subagent launched by the curator, who also implemented slice 2. The reviewer **shares the author's model family (Claude) and is not institutionally independent.** It judged from the repository (code, tests, Git history, probes in a scratch directory), not from the completion report. No repository file was modified. Git was used only for reading.

Commission: `docs/eks/evaluation/20261209-0601-eks-118-g3-slice-2-principal-reviewer-review-and-commission.md` §§1–8.

---

## 1. Executive verdict

**ACCEPT WITH CONDITIONS.**

The slice implements the five separate identities, the two separate claims, and package drift as ADR §4.3 item 4 specifies. It stays inside slice 2 authority. Today no input can produce `execution: REPRODUCIBLE`, because identities 3 and 5 are always incomplete. The 816-test result reproduces. The curator's response on F-5 is correct: the committed plan has one status and a fully checked list.

The conditions are:

- one ADR deviation: the runtime identity omits the "standard-library location class" and still reports itself complete (F-B);
- one robustness defect: an unreadable dependency file aborts the run with exit 3 instead of being reported as incomplete (F-C);
- the package-drift signal is **structurally constant**. For a package that records its own review commit, `none` cannot occur, so `drifted` says nothing about content (F-A). This needs a Principal or PKS decision and must not be used as a content-drift signal;
- some test gaps (F-F).

None of these produces a false reproducibility claim today.

## 2. Scope and evidence inspected

**Commits.**
- Slice 2 is `6ade0980a` (full diff read). Its 13 files are: `adapters/briefing_cli.py`, `adapters/briefing_output.py`, the new `adapters/execution_identity.py`, `adapters/git_snapshot.py`, `tests/snapshot_double.py`, `tests/test_cli_briefing.py`, the new `tests/test_execution_identity.py`, the plan, guide 07, two guide indexes, `.claude/CONTEXT.md` and `.claude/sessions/2026-12-09.md`.
- Slice 1 is `109b39491` (history only; `git_source_lines.py` was checked for the shared `git_env`).
- HEAD at review time was `299f9e66b`. Two unrelated KOS commits landed after `a6fbada59` during the review. `git diff 6ade0980a HEAD -- scripts/knowledgeos/governance/engineering_path` is empty, and the working tree for that directory is clean.

**Governing texts read.**
- The accepted ADR `docs/eks/evaluation/20261209-0023-eks-118-g3-adr-eks-adr-g3-01-accepted.md`: errata header, §2.5, §4.3, §4.7.1, §4.7.5, §4.10, §4.11, AC-15, FC-13.
- The G-3 decision record `docs/eks/evaluation/20261205-0753-eks-118-g3-principal-decisions.md` §10 (conditions (a)–(e), GO, exclusions, forbidden claims).
- The Principal Reviewer's ADR 2.1 assessment.

**Commands and probes.** Scratch area: `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/790b3451-7d53-44a8-9523-d84b8a3d8255/scratchpad/slice2review/`.
- `cd scripts && python3 -m pytest -q -p no:cacheprovider knowledgeos/governance/engineering_path/tests` gave **816 passed** (Python 3.13.2). `tests/test_execution_identity.py` gave **23 passed**, and the file has 23 `def test_`.
- Real CLI run: `eks_path.py briefing` with the Organisation package, observations written to scratch.
- In-process probes:
  - `probe_modules.py`: recorded tool modules against every repository file actually loaded, and the third-party modules loaded;
  - `probe_unreadable.py`: an unreadable dependency file;
  - `probe_repo.py`: Git-directory mutation, drift cases and Markdown;
  - `probe_replace.py`: a `git replace` on the package blob, and the grafts path in a linked worktree.

**Not available or not done.**
- `npm run eks:briefing` was not run, as the commission requires.
- `engineering-path:classify` was not run (the R1 tier in the plan was not re-verified).
- The full suite was run from the working tree, not from a `git archive` of `6ade0980a`. The tool directory is byte-identical to the commit, as shown by the empty diff and clean status.
- That RED came first cannot be verified: slice 2 is one commit. Its own-commit form satisfies GO condition 3, but RED-first is asserted, not evidenced in history.
- `chmod`-based probes were refused by the sandbox, so unreadability was simulated in-process.

## 3. ADR traceability

| Requirement | Implementation | Test / evidence | Assessment |
|---|---|---|---|
| §4.7.1 envelope keys `execution_identity`, `reproducibility`, `package_drift` | `briefing_cli.run` l.348–359 | `test_every_briefing_carries_five_identities…`, `test_f2` golden pops the keys | met. `contract: "G-3"` is correctly not added, because no G-3 rule is implemented |
| §4.10 identity 1 (source snapshot) | `source_identity`; `Snapshot.blob/shallow/grafts_present/history_fingerprint` | 6 tests on real Git; replacement probe | met (sources = schema and package, the only sources read in this slice) |
| §4.10 identity 2 plus erratum (2) / §10.2(b): entry point | `_tool_files()` (`__main__.__file__` plus `sys.modules` entries of `knowledgeos.*`); `tool_identity` | 6 tests with a monkeypatched seam; 1 default-seam test; real run: entry `scripts/knowledgeos/governance/engineering_path/eks_path.py`, `clean` | met in behaviour; the real entry point is evidenced by the run, **not by a test** (F-F) |
| §4.10 identity 3 | `dependency_identity`, `_content_sha256` | 2 tests; real run: PyYAML 6.0.3 with content hash | met for today's case; discovery narrower than the ADR wording (F-D); unreadable file crashes (F-C) |
| §4.10 identity 4 | `runtime_identity` | 1 test | **partly met**: "standard-library location class" is missing, yet `complete: true` (F-B) |
| §4.10 identity 5 | `configuration_identity` | 1 test | met for the ADR's list (argument vector reconstructed; `--repo-root` not recorded; low) |
| §4.10 two claims / erratum (4) / §10.2(d) | `finish` | `test_no_incomplete_identity_ever_claims_reproducible` (one sample) | met by construction (§6) |
| §4.3 item 4: drift | `package_drift`, `_reviewed_at` | 3 tests (`not comparable` ×2, `drifted`) | implemented as written; semantics problem (F-A) |
| §4.3 item 3: replacement disabled, no inherited `GIT_*` | `git_env()` on every `_call`, also used by `git_source_lines` | replacement probe: recorded blob = original | met |
| §4.11: shallow/grafts and dirty tool reported, "does not block" | identity paths | AC-15/FC-13 tests | met, **except** an unreadable dependency file blocks (exit 3) (F-C) |
| AC-15 | as above | tests | met |
| FC-13 (`scripts/knowledgeos/__init__.py` modified) | `tool_identity` | proxy test on the synthetic `tool/mod.py`; default-seam test shows the initialisers are in the module list | met by composition, not by a direct test |
| Decision record §10.4/§10.5 exclusions and forbidden claims | diff touches only adapters, tests and docs | diff review | met |

## 4. Findings

Severity scale: High (a false claim or authority breach), Medium, Low, Info.

### F-A: Package drift cannot report `none`; it is a constant, not a content signal (Medium; design question, not a code defect)

**Evidence.**
- `briefing_cli._reviewed_at` reads `reviewed_at_commit` from the package file itself at the resolution commit. `execution_identity.package_drift` then compares `blob(rel, <that commit>)` with `blob(rel)` at the resolution commit.
- For the state to be `none`, the file at commit C would have to contain the text "C". The file is part of C's tree, so a commit would have to contain its own id: cryptographically infeasible, short of a deliberately searched short-prefix collision.
- So **whenever the state is comparable it is `drifted`**. `none` cannot be reached for any input this code can read.
- No test produces `none`. The test `test_package_changed_since_reviewed_commit_is_drifted` changes **only** the `reviewed_at_commit` value and asserts `drifted`, which demonstrates the metadata-induced case under a name that suggests a content change.
- Probe `probe_repo.py`: a change to the review mark alone gives `drifted`; the review mark plus a content edit gives `drifted`. The two cannot be told apart.
- **Organisation correction to the premise.** Between `ad643b0d2` and HEAD the Organisation file changed substantively: revision 8 to 10, `status`, K-1 text, authority texts and line numbers (`git diff ad643b0d2 HEAD -- docs/knowledge/portal/packages/organisation.yaml`, 292+/353−). Its `drifted` is therefore *also* true in substance. The tool simply cannot tell this from metadata-only drift.
- There is also a semantic mismatch. The package's own `consumer_contract` uses `reviewed_at_commit` as the commit at which **references resolve** (a verification anchor), not as the commit holding the reviewed package text. ADR §4.3 item 4 reads it as the latter.

**Consequence.** The JSON and Markdown outputs (`- **Package drift:** … drifted`) carry no qualifier. A downstream reader can take metadata-induced file drift for a change to reviewed content. Only guide 07 states the limitation. **The current output cannot safely be used as a substantive content-drift signal.** It is a file-level difference report that, for self-recording packages, always fires.

**Required resolution.** No change to the algorithm in this slice. A separate Principal/PKS decision (or an ADR clarification) is needed on:
1. what `reviewed_at_commit` means (verification anchor, or reviewed-content commit);
2. whether the review metadata is kept apart from the reviewed content's identity, or a defined content projection is compared.

Until then, the Principal may wish to decide whether the output should carry a qualifier. That changes output wording, so it needs authorisation.

### F-B: Runtime identity omits "standard-library location class" and still claims complete (Medium; ADR deviation)

**Evidence.** ADR §4.10 identity 4 content is "interpreter implementation, version and build; **standard-library location class (not a local path)**; platform; Git version", complete when "all recorded". `runtime_identity` records implementation, version, build, compiler, platform and git. It has no standard-library location class, but it sets `complete: not missing` over its own keys only, giving `complete: true` (real run and `test_runtime_identity`). The plan and the guide do not mention the omission.

**Consequence.** No false `REPRODUCIBLE` today, because identities 3 and 5 force `NOT_REPRODUCIBLE`. But identity 4's `complete: true` overstates the ADR, and once 3 and 5 can be satisfied it would let an under-identified runtime pass.

**Smallest resolution.** Either record the field, or list it in `incomplete` as not recorded. The ADR defines no vocabulary for "location class", so recording a value may need a one-line clarification from the Principal. Reporting it as incomplete needs none.

### F-C: An unreadable dependency file aborts the briefing with exit 3 (Low–Medium; defect)

**Evidence.** `_content_sha256` calls `p.read_bytes()` and `rglob` with no `OSError` handling. `_identity` runs inside `run`'s general `try`, so the exception becomes `_internal_error()`. Probe `probe_unreadable.py` simulated `PermissionError` on `yaml/scanner.py` and got `rc 3`, empty stdout and no observation.

**Consequence.** An identity gap blocks the briefing. This contradicts the §4.11 pattern (identity gaps are reported, NOT_REPRODUCIBLE, "does not block") and presents an environmental condition as an internal bug.

**Smallest resolution.** Treat a hashing failure as an unknown content hash, name it in `incomplete`, and add one RED test.

### F-D: Dependency discovery is narrower than the ADR's wording, and per-dependency gaps are not listed (Low; limitation and documentation)

**Evidence.**
- `_imported_top_names` parses (AST) the current files of the entry point and tool modules. It keeps top-level names from absolute imports, minus `sys.stdlib_module_names` and `knowledgeos`, and keeps a name only if it is in `sys.modules`.
- Not covered:
  - third-party modules imported only transitively (by a dependency) or dynamically (`importlib`);
  - distribution files outside the module's directory;
  - `.dist-info` metadata.
- Mapping takes the first entry of `packages_distributions()[name]` silently, so an ambiguous mapping is not reported.
- `content_sha256` is the SHA-256 over (relative path and SHA-256 of each file) of the module's package directory, recursively and excluding `__pycache__`, or of the single module file. For PyYAML it covers `yaml/_yaml.cpython-313-…so`, so the compiled extension is included, as the ADR asks.
- A missing distribution or version, an ambiguous mapping or a `None` hash is **not** named in `incomplete`. Today this is masked by the hard-coded "no declared dependency identity". ADR §4.10 asks to list "every incomplete identity and missing component".
- Probe `probe_modules.py`: in the real run the only non-stdlib modules loaded from outside the repository are `yaml` and its submodules (incl. `yaml._yaml`), so today's capture is complete in practice.

**Resolution.** Documentation: describe the discovery as "third-party top-level modules named in import statements of the tool's own files and loaded in this run". The per-dependency gap reporting can wait until a declared identity exists, but it must exist before any `REPRODUCIBLE` can be emitted. Do not invent a lock format.

### F-E: Tool-module discovery is dynamic but bounded to the `knowledgeos` package (Low; limitation)

**Evidence.** `_tool_files` reads `sys.modules` at identity time. This is runtime discovery, stronger than the static discovery the Principal Reviewer feared in F-2. It keeps names equal to or under `knowledgeos` and excludes any name containing the substring `.tests`. Probe `probe_modules.py` found the set of repository files actually loaded **equal** to the recorded set (24 modules), plus the entry point.
- Latent gaps:
  - a repository module from another top-level package would be silently omitted;
  - a production module whose name merely contains `.tests` would be excluded;
  - modules first imported after `_identity` are not seen (none today; the probe ran after the full run).
- The docstring "every imported repository module" (`execution_identity.py` l.12) slightly overstates this. The `_tool_files` docstring ("every imported module of the tool's own package") is accurate.
- When the tool is embedded or run from another checkout, every file is reported `outside the repository`. That is conservative and correct.

**Resolution.** Documentation precision only. No code change is required for acceptance.

### F-F: Test adequacy gaps (Low)

1. **Real entry point untested.** Every identity test monkeypatches `_tool_files`. `test_default_tool_files_name_the_real_entry_point_and_package_initialisers` asserts the module list but **never the entry** (under pytest `__main__` is pytest's). §10.2(b) under `eks_path.py` is evidenced only by the real run (confirmed by this review: entry `scripts/knowledgeos/governance/engineering_path/eks_path.py`, `clean`).
2. **The "equivalence" test is one sample** with a non-empty `incomplete`. The `REPRODUCIBLE` branch of `finish` is never exercised, and a regression that emitted `NOT_REPRODUCIBLE` with an empty `incomplete` list would not be caught. The invariant holds by construction (§6), not by test.
3. **Drift `none` is never exercised.** It cannot be reached (F-A), and `snapshot_double.resolve_commit` returns `None`.
4. **No test asserts that identity collection leaves the repository unchanged.** Probe `probe_repo.py` hashed every file's path, size and mtime under `.git` before and after a full run: unchanged. The code uses `hash-object` without `-w` and `GIT_OPTIONAL_LOCKS=0`.
5. There is no test for F-B or F-C.

`WorkingTreeSnapshot`'s fixed identity facts do not mask identity behaviour. Identity is tested only against real Git, and the double is used only by the older tests, which do not inspect identity.

### F-G: The persisted observation record carries no execution identity (Info; design observation)

The identities and claims appear only in the stdout envelope. The observation line (schema v2) is unchanged (keys checked in the real run). AC-15 ("every briefing carries") is met. ADR §4.10's last sentence presupposes that identity material is kept in the observation record for unattested briefings, which is later-slice territory. Recorded for the Principal; no action required in slice 2.

### F-H: The new envelope fields are additional locator surfaces (Info; forward-looking)

`execution_identity.source_snapshot.sources[].path` and `package_drift[].path` name the package file. Once the §4.7.4 strict locator rule applies (unattested or restricted, a later slice), these must be covered too. Not a slice 2 defect.

### F-I: Minor documentation inaccuracies (Info)

- Guide 07 says "about 1 s" per run; the code comment says "~0.4 s". The real run took 1.4 s in total.
- Guide 07's drift paragraph attributes Organisation's `drifted` to the self-recording effect. It is also substantively true for that package (F-A).

### On the Principal Reviewer's F-5 (plan contradiction): not substantiated

The committed plan (`git show 6ade0980a:docs/plans/20261209-0130-eks-118-g3-slice-2-execution-identity-plan.md`, unchanged since, as shown by `git log` on the path) has exactly one `**Status:**` line ("DONE — awaiting the Principal's review; slice 3 not started") and no unchecked `[ ]` item. The curator's explanation (transcript views at creation and after update) is consistent with this. No correction is needed.

## 5. Five-identity assessment

**1 Source snapshot: sound.**
- Commit fixed once (`resolve_snapshot` before any read).
- Schema and package blobs read through `rev-parse <commit>:./<path>` at that same commit. Role and path recorded; outside paths become `absent` and incomplete.
- Shallow is detected conservatively (failure counts as shallow).
- Grafts are found via `--git-path info/grafts`, which resolves to the common directory, also in linked worktrees (probe).
- Replacement is disabled on every call, including the verbatim check (`git_source_lines` uses `git_env`). A `git replace` probe confirmed the original blob is recorded.
- History fingerprint is labelled "metadata, not a repository identity".
- No working-tree substitution (test plus code).
- `source_snapshot_reproducible` means exactly identity 1 is complete. Guide and Markdown keep it apart from `execution`.
- Note: extract-clause sources (read at their cited commits) are not listed. They are identified transitively through the package blob, which is the plan's preflight argument and is acceptable.

**2 Tool: sound, with documentation precision (F-E) and a test gap (F-F.1).**
- States `clean`/`modified`/`untracked`/`outside the repository` are correct.
- Outside paths are pseudonymised (unsalted SHA-256 prefix, consistent with EKS-92's "pseudonymous, not anonymous"); the test asserts no raw path appears.
- If `hash-object` fails, files appear `modified`. That is conservative, though the label is imprecise.
- Rule identifiers are honestly not claimed.

**3 Dependency: acceptable today.** Static, top-level, direct (F-D); crash on an unreadable file (F-C); `declared: MISSING` always forces incompleteness. No format invented.

**4 Runtime: incomplete relative to the ADR (F-B).**

**5 Configuration.**
- The ADR's list is present: arguments with relative or pseudonymous paths, task text only as hash and length, `format`, `PYTHONPATH` set, `PYTHONNOUSERSITE`, `PYTHONIOENCODING`, `-I`, stdout encoding, contract version and scope rule as `MISSING`.
- The "argument vector" is a reconstruction, not raw argv.
- `--repo-root` is not recorded. The resolution commit makes this low impact.
- `observations` is recorded although it does not affect the result.

**Optional hardening, not ADR-required.** Each of these inputs is either fixed by the code or captured by another identity:
- other interpreter flags (`-E`, `-S`, `-s`, `PYTHONSAFEPATH`, `PYTHONHOME`): their effect on what loads is captured by identities 2 and 3;
- the working directory: only relative-path resolution depends on it, and the resolved paths are recorded;
- Git configuration (`core.autocrlf`, clean filters, `safe.directory`): affects only the clean/modified comparison or makes the run a boundary error;
- locale: `LC_ALL=C` is set for Git, and the stdout encoding is recorded;
- timezone: `_now` is in UTC.

No omission was found that the ADR requires.

## 6. Reproducibility assessment

The invariant holds **by construction**: `execution == REPRODUCIBLE ⇔ incomplete == []`. `finish` builds `incomplete` from every identity's `_incomplete` list and sets `REPRODUCIBLE` only when it is empty, and `use` is "diagnostic only; never validation evidence" otherwise.

| Case | Result |
|---|---|
| missing source blob | incomplete (tested) |
| shallow | incomplete (tested) |
| grafts | incomplete (tested) |
| modified, untracked or outside tool file | incomplete (tested) |
| missing entry point | incomplete (tested) |
| missing or ambiguous dependency | incomplete only through the hard-coded declared-identity gap (F-D) |
| missing runtime field | incomplete only for the fields it records; the ADR's location class is not checked (F-B) |
| configuration | always incomplete (`MISSING`) |
| package/schema outside the repository | `absent`, incomplete |
| dependency hash failure | **crash**, not incomplete (F-C) |

`NOT_REPRODUCIBLE` is labelled diagnostic-only in both JSON and Markdown, and nothing presents it as validation evidence.

**Conclusion.** Correct today and never over-claims. Tests show only the one direction and one sample (F-F.2). Before identities 3 and 5 can ever become complete, F-B and F-D's per-dependency gaps must be closed, or the biconditional would start to depend on under-specified identities.

## 7. Package-drift assessment

- **Technically correct to the ADR text.** The two blobs compared are `<reviewed_at_commit>:<path>` and `<resolution_commit>:<path>`, with the path taken from the pinned package and `reviewed_at_commit` read from the package at the resolution commit. Hexadecimal ids of 4–64 characters are accepted, and an unresolvable id is `not comparable`.
- **Semantically unsafe.** For any package that records its own `reviewed_at_commit`, `none` is unreachable, so `drifted` is constant and cannot distinguish metadata-only from substantive change (proved in F-A, demonstrated by probe and by the slice's own test).
- The documentation (guide 07, the plan's "Finding for the Principal") states the limitation. The output does not.
- **It must not be used as a content-drift signal.** A separate PKS/ADR decision is needed on what `reviewed_at_commit` denotes and on how reviewed-content identity is separated from review metadata.

## 8. Test and regression assessment

**Reproduced.**
- 816 passed overall and 23 passed in the new file, on a tool directory identical to `6ade0980a`.
- The real CLI run reproduced the reported shape:
  - `NOT_REPRODUCIBLE` naming 3 dependency and both 5 configuration items;
  - source snapshot reproducible;
  - entry point `eks_path.py` clean;
  - PyYAML 6.0.3;
  - Organisation `drifted`.
- No tool files were dirty at review time, so no tool file was named. The report's "4 tool files" reflected the uncommitted state during implementation.
- A full run leaves `.git` unchanged (probe).

**Gaps.** F-F items 1–5: the real entry point, the `REPRODUCIBLE` branch, drift `none`, a no-mutation test, and tests for F-B and F-C. Test existence for AC-15 and FC-13 is adequate; FC-13 is covered by a proxy.

## 9. Documentation and governance assessment

**Accuracy.** Guide 07, the plan, the indexes, CONTEXT and the session log match the code, with these exceptions:
- the runtime omission is undisclosed (F-B);
- "every imported repository module" is slightly broad (F-E);
- the timing figures disagree (F-I).

The plan correctly describes dependency discovery as reading import statements. No document claims "every module loaded". The source-snapshot and execution claims are kept clearly apart. The drift limitation is explicit in the guide and plan but not in the output.

**Scope and authority.**
- Within slice 2.
- No slice 3, attestation, C-4/N-3, plan input, R1/R3, or PKS or package change. The diff touches only `scripts/knowledgeos/governance/engineering_path/{adapters,tests}`, guide 07, the indexes, the plan, CONTEXT and the session log.
- Rule ids are not claimed, and no lock format or PKS field name is invented.

**Plan status.** One status line and a consistent checklist (F-5 not substantiated).

**Commit state.** `6ade0980a` is on local branch `election-flow-updated`. `git branch -r --contains 6ade0980a` is empty, and the branch is ahead of `origin/election-flow-updated` by 1837 commits. **Unpushed**, verified from repository evidence. The working tree has many unrelated modifications from other sessions, none in the slice 2 paths.

## 10. Principal decisions required

1. **Slice 2 acceptance:** accept, accept with the conditions in §11, or require the narrow correction first.
2. **Package-drift semantics (PKS/ADR):**
   - what `reviewed_at_commit` denotes (verification anchor or reviewed-content commit);
   - whether review metadata should be kept apart from the reviewed-content identity, or a defined content projection compared;
   - whether, meanwhile, the drift output should carry an explicit qualifier (an output-wording change).
3. **Runtime "standard-library location class":** whether the narrow correction should record it (which needs a defined vocabulary) or report it as not recorded and incomplete.
4. **Timing of the corrections:** whether F-B, F-C and the F-F test gaps must be closed before acceptance or may follow as a bounded follow-up.

(Slice 3's scope choice under decision record §10.6 remains pending and is not affected by this review.)

## 11. Recommended next action

Slice 2 **can be accepted with conditions**. The smallest bounded correction, if the Principal requires one, is test-first and confined to `adapters/execution_identity.py` and `tests/test_execution_identity.py`:

- (a) runtime: add the standard-library location class, or report its absence as incomplete (F-B);
- (b) treat a dependency hashing failure as incomplete instead of exit 3 (F-C);
- (c) add tests for:
  - the real entry point under `eks_path.py` (subprocess);
  - a direct unit test of `finish` with all identities complete and with one incomplete;
  - repository state unchanged after a run;
- (d) a documentation-only precision pass: discovery wording (F-D, F-E), timing (F-I), and the Organisation drift note.

The package-drift algorithm should **not** be changed until the Principal or PKS decides its semantics. Slice 3 is **not** authorised by this review.

**End of independent review report**
