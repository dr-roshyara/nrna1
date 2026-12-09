# EKS-118 G-3 slice 2 — Principal Reviewer review and independent-review commission (verbatim)

| | |
|---|---|
| **Relayed** | by the Principal on 2026-12-09 with "If you agree follow it". Recorded verbatim below (sha256 `99c2953d72c90d3055361911f9cbc620ee88730965ac836c4ac1340dcff06eec`). |
| **Curator response** | agreed, except F-5: the committed plan (`6ade0980a`) has one status ("DONE — awaiting the Principal's review") and a fully checked list; the contradictory lines came from the transcript showing the plan at creation and after update. Left for the reviewer to verify. |
| **Reviewer** | a fresh read-only subagent with repository access, launched by the curator (the slice 2 author). **Disclosed limitation:** same model family as the author; not institutionally independent. Its report is relayed to the Principal unedited. |

---


# **Principal review — EKS-118 G-3, Slice 2**

**Verdict: the reported implementation is promising and appears to follow the accepted ADR, but I would not yet record final acceptance. I recommend an independent, read-only code review of commit&#x20;**`6ade0980a`**&#x20;before authorising Slice 3.**

This is an important distinction: I can review the completion report, plan and developer guide supplied here, but the actual source-code diff is not included in the material. The 816 passing tests are good evidence of regression safety; they do not, by themselves, establish that the implementation correctly captures every identity or that the tests cover the relevant failure modes.

## **1. What I consider sound**

- **Slice 1 preflight:** the report gives a credible explanation that extract verification reads the cited commit, rather than independently reading `HEAD`. That addresses the concurrent-HEAD-movement concern, assuming the cited code behaves as described.&#x20;

  Eingefügter Text(20261209-045230).txt

- **Separation of identities:** keeping source snapshot, tool, dependency, runtime and configuration identities distinct is architecturally sound. It avoids presenting a single hash as if it represented the whole execution.

- **Honest reproducibility status:** distinguishing `source_snapshot_reproducible` from overall `execution` reproducibility is correct. A pinned source snapshot does not establish that the complete execution can be reproduced.

- **No invented identities:** reporting missing dependency declaration and missing PKS contract/scope-rule fields is preferable to inventing a lock format or PKS field names. The decision not to claim G-3 selection-rule IDs before those rules are implemented is also correct.&#x20;

  Eingefügter Text(20261209-045230).txt

- **No scope creep:** the report says Slice 3, attestation, plan inputs, R1/R3 and package changes were excluded. That is consistent with the bounded-slice approach.

- **Verification:** 23 new tests and 816 passing tests are useful evidence. The real run also demonstrates that uncommitted tool files are detected and that the implementation reports missing reproducibility inputs.&#x20;

  Eingefügter Text(20261209-045230).txt



The implementation also appears to have resolved the earlier guide-area warning by adding the relevant pointer rows. That is a reasonable documentation-routing solution, provided the pointers are accurate and maintained.&#x20;

Eingefügter Text(20261209-045230).txt



## **2. Findings requiring attention**

### **F-1 — Package drift is not currently a reliable measure of package-content drift**

This is the most important architectural finding.

The implemented comparison is between the package file at the briefing's resolution commit and the package file at `reviewed_at_commit`. If the package's review metadata is written into that same file after the reviewed commit, the file's Git blob changes. The comparison then detects the metadata update, even if the substantive reviewed content has not changed.

The report identifies this behaviour in the Organisation package.&#x20;

Eingefügter Text(20261209-045230).txt



My assessment:

- The implementation may faithfully implement the ADR's specified comparison.
- The resulting `drifted` value should **not** be interpreted as proof that the reviewed package content has changed.
- It is currently a file-level difference signal that can be triggered by the review metadata itself.
- If all normally reviewed packages exhibit this behaviour, the signal has limited diagnostic value in its current form.

**Recommendation:** do not change the implementation inside this review. Record a separate PKS/ADR design question: should review metadata be stored separately from the reviewed content identity, or should the comparison use a defined content projection that excludes review metadata? That requires a Principal decision and a clear identity contract. Until then, label and document the result so users cannot mistake metadata-induced file drift for substantive content drift.

### **F-2 — Tool and dependency discovery needs a code-level audit**

The plan describes tool modules and third-party dependencies as being discovered by reading import statements. That is a reasonable bounded starting point, but it does not automatically prove complete execution dependency capture.

The independent reviewer should establish:

- Whether `_tool_files()` identifies the **actual invoked entry point**, including the invocation mode used in the real CLI run.
- Whether repository modules are discovered transitively, and whether dynamic imports, conditional imports and package initialisation are handled or explicitly excluded.
- Whether dependencies imported by the tool are mapped reliably to their installed distributions.
- What `content_sha256` actually hashes: package files, distribution contents, metadata, or something narrower.
- Whether missing, ambiguous or non-inspectable dependencies force `NOT_REPRODUCIBLE`.

The documentation's phrase “every module it loads” should only be retained if the implementation genuinely establishes that. If the implementation uses static import discovery, document it as **statically discovered repository modules** instead.

### **F-3 — The reproducibility claim needs a strict boundary**

The design correctly refuses to claim full reproducibility while dependency and PKS identity inputs are missing. However, the reviewer should test whether the completeness predicate also handles:

- An unavailable or unresolvable source blob.
- A tool file outside the repository.
- A changed or untracked tool file.
- A missing or ambiguous runtime field.
- Missing configuration fields.
- A shallow repository or grafts.
- A dependency whose version exists but whose content identity cannot be established.

The critical invariant is:

> `execution == REPRODUCIBLE` if and only if every required identity is complete and verified.

The report says an equivalence test exists. The independent reviewer must verify the actual predicate and test coverage, not just the stated intention.

Also, `source_snapshot_reproducible: true` must remain explicitly scoped to the source snapshot. It must not be presented as a claim that the overall briefing execution can be reproduced.

### **F-4 — Configuration identity may be incomplete**

The guide lists selected environment variables, arguments, stdout encoding and task-text hash/length.&#x20;

Eingefügter Text(20261209-045230).txt



That is a useful start, but the reviewer should compare it against the actual inputs that can affect the tool's behaviour. In particular, check current working directory, relevant Git configuration, locale/timezone, Python invocation flags and any environment-dependent configuration not represented in the identity.

I am not directing the session to add every conceivable environmental variable. The requirement is to identify **behaviour-affecting inputs**, decide which are in scope under the ADR, and report any omissions honestly.

### **F-5 — The plan contains contradictory status and checklist entries**

The supplied transcript shows both `IN PROGRESS` and `DONE` status lines, followed by an unchecked progress checklist and then checked completion items.&#x20;

Eingefügter Text(20261209-045230).txt



This is a documentation defect, not evidence that the implementation failed. The plan should have one authoritative status and one final checklist. Correct it only after the code review, with a narrow documentation-only change and a separate recorded commit if repository practice requires one.

### **F-6 — The commit and test claims still need direct verification**

The report states that commit `6ade0980a` is committed but not pushed.&#x20;

Eingefügter Text(20261209-045230).txt



The independent reviewer should verify the actual commit diff, test files, guide, plan, session log and working-tree state. The test count should be reproducible from the committed tree. Do not treat the completion report as a substitute for inspecting the commit.

## **3. Decision on the next step**

I recommend this sequence:

1. **Now — independent reviewer:** inspect the actual committed code and evidence against the accepted ADR. The reviewer must be read-only and must not be the Slice 2 author or curator.
2. **Then — Principal:** decide whether the review findings permit Slice 2 acceptance, require a narrow correction, or require an ADR clarification.
3. **Separately — Principal:** decide how to handle the package-drift semantics. Do not silently reinterpret the ADR.
4. **Only after Slice 2 review:** decide whether to authorise Slice 3 and select its scope.

I do **not** recommend starting Slice 3 now. Nor do I recommend another implementation session or a broad redesign. The next useful action is an independent code-level review of the work already committed.

## **4. Prompt for the next step — independent Slice 2 review**

Use this prompt in a fresh reviewer session or assign it to a genuinely separate read-only reviewer. The reviewer should have repository access so they can inspect the actual commit, not just this report.

# Independent Principal Review Commission — EKS-118 G-3 Slice 2

**Role:** Act as an independent Principal DDD Architect, senior software architect, senior Python engineer and AI engineering governance reviewer.

**Assignment:** Conduct a read-only, evidence-based review of EKS-118 G-3 Slice 2: execution identity, reproducibility and package drift.

## 1. Review authority and boundaries

Review the implementation committed as:

- Slice 2 commit: `6ade0980a`
- Slice 1 baseline: `109b39491`
- Accepted ADR: `docs/eks/evaluation/20261209-0023-eks-118-g3-adr-eks-adr-g3-01-accepted.md`
- Slice 2 plan: `docs/plans/20261209-0130-eks-118-g3-slice-2-execution-identity-plan.md`
- Developer guide: `developer_guide/eks_briefing/07_execution_identity.md`
- Guide indexes and relevant session log entries.

Read the accepted ADR and the complete Slice 2 commit diff. Inspect the actual implementation and tests. Do not rely solely on the implementer's completion report.

You are an independent reviewer, not an implementer.

**Strict boundaries:**

- Do not modify files.
- Do not amend the ADR.
- Do not change code, tests, package contents or developer instructions.
- Do not start Slice 3.
- Do not push, merge, deploy or change branches.
- Do not infer Principal approval from this commission.
- Do not convert a recommendation into an implementation instruction.

Return findings and evidence to the Principal.

## 2. Review the five identity dimensions

Inspect the implementation in `execution_identity.py`, `git_snapshot.py`, `briefing_cli.py` and related modules.

### A. Source snapshot identity

Verify that:

- The resolution commit is fixed once per briefing.
- Every package and schema source is read from the same pinned commit.
- Each source blob identity is correctly calculated and associated with its path and role.
- Shallow repositories, grafts, unavailable blobs and unresolved commits are handled honestly.
- Replacement objects are disabled consistently.
- The history fingerprint is correctly described as metadata, not as a repository identity.
- No working-tree content is silently substituted for pinned content.

Check whether the `source_snapshot_reproducible` claim means only what its name and documentation say. It must not imply that the complete execution is reproducible.

### B. Tool identity

Verify that:

- The recorded entry point is the actual executable entry point used by the CLI invocation.
- All relevant repository modules are identified, including transitive imports where the implementation claims to cover them.
- Modified, untracked, outside-repository and clean states are correctly distinguished.
- Outside-repository paths do not disclose sensitive absolute paths.
- Dynamic imports, conditional imports, namespace packages and other discovery limitations are either handled or explicitly documented.

If discovery is static, require terminology such as "statically discovered repository modules". Do not accept a stronger claim such as "every module loaded" unless the implementation proves it.

### C. Dependency identity

Verify:

- How imports are mapped to installed distributions.
- Whether module-to-distribution mapping is ambiguous or incomplete in relevant cases.
- Exactly what `content_sha256` hashes.
- Whether the content hash covers the dependency content that the tool actually executes.
- How missing distributions, unreadable files, missing versions and ambiguous mappings affect reproducibility.
- Whether the missing declared dependency identity correctly prevents an overall `REPRODUCIBLE` result.

Do not recommend inventing a dependency-lock format. That is outside this slice and requires a separate decision.

### D. Runtime identity

Verify the recorded interpreter implementation, version, build, compiler, platform and Git version.

Determine whether the recorded values are sufficient for the claims made under the accepted ADR. Report any relevant runtime input that is omitted, without expanding the scope into an unapproved redesign.

### E. Configuration identity

Inspect the actual configuration identity and compare it with behaviour-affecting inputs.

Consider:

- CLI arguments and path normalisation.
- Task-text hashing and disclosure.
- Relevant environment variables.
- Working directory.
- Python invocation mode and flags.
- Relevant Git configuration.
- Locale, timezone and output encoding.
- Any other configuration that can materially alter briefing behaviour.

Separate required ADR inputs from optional hardening suggestions. Do not demand capture of every environmental variable without demonstrating its relevance.

## 3. Verify the reproducibility invariant

Independently inspect the implementation and tests for this invariant:

`execution == REPRODUCIBLE` if and only if every required identity is complete and verified.

Test whether missing, unresolved, ambiguous, changed or unverifiable identity values always prevent a reproducible claim.

Specifically inspect:

- Missing source blobs.
- Shallow repositories and grafts.
- Modified and untracked tool files.
- Tool files outside the repository.
- Missing or ambiguous dependencies.
- Missing runtime fields.
- Missing configuration fields.
- Incomplete package or schema source identity.

Check that `NOT_REPRODUCIBLE` is diagnostic only and is never represented as validation evidence.

## 4. Review package drift as a separate architectural finding

Inspect the exact implementation of `package_drift`.

The reported behaviour is that a package which stores `reviewed_at_commit` in its own file can show `drifted`, because recording that metadata changes the package file's blob.

Establish from the code and Git history:

1. Precisely which two blobs are compared.
2. Whether the review metadata itself can cause the difference.
3. Whether the result means file-level drift or substantive package-content drift.
4. Whether the documentation makes that distinction clear.
5. Whether the current output could mislead a downstream user into treating metadata-induced drift as a change to reviewed content.

Do not alter the algorithm or redefine the ADR.

Recommend whether a separate PKS/ADR decision is needed to separate review metadata from the identity of reviewed package content. State clearly whether the current output can safely be used as a substantive content-drift signal.

## 5. Test and regression review

Inspect all 23 new tests in `tests/test_execution_identity.py`, the extended snapshot test double, and relevant existing CLI tests.

Verify:

- Tests genuinely exercise the claimed behaviour.
- Real Git repository tests cover relevant edge cases.
- Test doubles do not mask missing or incomplete identity behaviour.
- The tests establish the reproducibility equivalence.
- The tests cover the actual entry point and module discovery behaviour.
- The tests verify that identity collection does not mutate Git objects or repository state.
- The reported full-suite result of 816 passing tests can be reproduced from the committed tree.

Distinguish test existence from test adequacy.

## 6. Documentation and governance review

Compare the plan, guide, indexes, session log and implementation.

Check:

- The guide accurately describes the actual implementation.
- No documentation claims more complete module or dependency discovery than the code supports.
- The distinction between source-snapshot reproducibility and execution reproducibility is clear.
- The package-drift limitation is explicit.
- The plan has one authoritative status and a consistent completion checklist.
- The implementation stayed within Slice 2 authority.
- No Slice 3, attestation, C-4/N-3, plan-input, R1/R3 or PKS changes were introduced.

Verify the commit and working-tree state. Report whether the commit is pushed or unpushed only from actual repository evidence.

## 7. Required review output

Produce a review report with these sections:

1. **Executive verdict**
   - ACCEPT
   - ACCEPT WITH CONDITIONS
   - RETURN FOR REVISION
   - REJECT
2. **Scope and evidence inspected**
   - Commit IDs, paths, tests and commands actually inspected.
   - Explicitly disclose anything unavailable.
3. **ADR traceability**
   - Map relevant ADR requirements and acceptance conditions to implementation, tests and evidence.
4. **Findings**
   - ID, severity, evidence, architectural consequence and required resolution.
   - Separate defects from limitations, design questions and optional improvements.
5. **Five-identity assessment**
   - Source snapshot, tool, dependency, runtime and configuration.
6. **Reproducibility assessment**
   - Whether the invariant is correctly implemented and tested.
7. **Package-drift assessment**
   - Whether the current signal is technically correct and semantically safe to interpret.
8. **Test and regression assessment**
   - Reproduced results and remaining gaps.
9. **Documentation and governance assessment**
   - Accuracy, consistency, scope and authority.
10. **Principal decisions required**
    - List only decisions that genuinely require Principal authority.
    - Do not make those decisions on the Principal's behalf.
11. **Recommended next action**
    - State whether Slice 2 can be accepted.
    - If corrections are required, specify the smallest bounded correction.
    - Do not authorise Slice 3.

## 8. Review discipline

Be critical and evidence-led. A passing test suite is not proof of architectural correctness. A well-written report is not proof that the code implements the report. A technically correct file comparison is not necessarily a meaningful domain-level drift measure.

Do not manufacture findings. Do not conceal limitations. Do not broaden scope to demonstrate thoroughness.

**Stop after submitting the independent review. The Principal retains all acceptance, ADR and implementation authority.**

**My recommendation:** send this commission to the independent reviewer now. After that report, I can reconcile its findings with the ADR and make a final Principal-level recommendation on Slice 2 acceptance and the separate package-drift decision. Slice 3 should remain stopped until you make that decision.
