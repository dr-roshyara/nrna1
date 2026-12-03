# EKS-122 K-2 S1–S3 correction slice — focused independent verification (verbatim)

| Field | Value |
|---|---|
| **Status** | Verification delivered: **ACCEPTABLE WITH CONDITIONS**. Not a Principal acceptance. Saved at the Principal's instruction "save it" (2026-12-03). |
| **Reviewer** | a second fresh-context agent with no access to the design conversation or to the first review's conclusions as evidence, dispatched by the implementing session. **Independence:** independent of the implementer's context, but the same model; not a human, a different model or a separate-session review. |
| **Commission** | "EKS-122 — Focused independent verification of correction slice" (Principal Reviewer, relayed by the Principal, 2026-12-03), passed verbatim; the dispatching session added only marked logistics (repository path, commit list, file paths, scratch directory). |
| **Scope** | correction slice `6de65a79e` (RED), `c1c6732b6` (GREEN), `7696d9daa` (records); findings F1, F2, F4, F5, F6, F8 and the retained F9 rule; the read-only adapter against throwaway repositories and the 8 real checkouts; guide `developer_guide/engineering_path/06_fix_effect_model.md`. |
| **Side effects** | none in the repository (the reviewer worked in scratch extracts and throwaway repositories). |
| **What it does not establish** | that any fix is in effect or compliant in any checkout (all 8 are unidentified; no identities provisioned); S4–S6; F7. |

Below: the verification as delivered, unedited.

---

**EKS-122 K-2 S1–S3 correction slice: focused independent verification**

**Verdict: ACCEPTABLE WITH CONDITIONS.** All conditions are documentation or S4/S5 contract items. None is a code defect in the S1–S3 contract. I recommend final Principal acceptance once conditions C1–C2 are dealt with (C3 can be recorded only).

**Limitation, as required by the commission:** I am a fresh-context agent running on the same model family as the implementer. I am not a human independent reviewer. I modified no repository state. All extracts, probes and throwaway repositories are under `/tmp/claude-1891886374/-home-d0f38614-c3a6-41d3-9952-7f59ad699b2d-roshyara-personal-nrna1/790b3451-7d53-44a8-9523-d84b8a3d8255/scratchpad/verify-eks122/`.

### How I reproduced it
Commands and actual results:
- **Commit hygiene:**
  - `git diff --stat 6de65a79e^ 6de65a79e -- <prod paths>`: empty, so the RED commit changed tests only.
  - `git diff --stat 6de65a79e c1c6732b6 -- tests`: empty, so GREEN did not weaken any test.
  - The only lines RED removed are the three it replaced: the 144-combination test, the exit 2 → `UNDECLARED_DEPENDENCY` row, and the rename of the identity-text test.
  - There are no later commits or uncommitted changes in `scripts/knowledgeos/governance/engineering_path`.
- **RED snapshot** (`git archive 6de65a79e`), running the three fix_effect test files: **23 failed, 291 passed**. The failures map exactly to F1, F2 (9 cases), F4, F5 (GIT_DIR, GIT_INDEX_FILE, GIT_COMMON_DIR), F6 (5 cases), F8 and the 192-combination table.
- **GREEN snapshot:** 362 passed.
- **Repository HEAD:**
  - The four named test files (including `test_architecture.py`): **376 passed**.
  - The full `engineering_path/tests`: **774 passed**.
- **My own probe scripts** (`probe/repro.py`, `probe/domain_probe.py`, `probe/real_run.py`, `probe/snap.py`). I ran each against both the pre-correction code and the GREEN code.

### Results per task
1. **F1 (broken `.git` pointer).** Reproduced.
   - Pre-correction: four variants each raised `CalledProcessError` and aborted the whole scan. The variants were a pointer to a missing target, garbage content, a pointer to a non-git directory, and an empty `.git` file.
   - GREEN: the broken worktree shows `UNIDENTIFIED/uninspectable`, and main and the other worktree both resolve `OK`.
   - Extra case: a worktree nested inside main with its `.git` deleted. Git lists it as prunable, so it shows `UNIDENTIFIED/stale`. It does not resolve upward to main's identity. **PASS.**
2. **F2 (unknown keys).** Every level now rejects unknown keys with their path: the top level, fix, component, witness, qualification, step and supersedes in declarations, plus the top level, checkout entry and fix entry in the policy. I confirmed `requried`, `Required`, `notes`, `uuid` and an integer key are all rejected. **PASS.**
   - Remaining gap (observation): a policy entry `{"EKS-2": {}}` is still accepted.
   - Remaining gap (observation): `version: true` is accepted, because `True == 1` at `fix_declarations.py:128` and in the policy check. This predates the slice.
3. **F4 (unresolved identity).** `requirement_of` (`domain/fix_effect.py:245-250`) returns `UNKNOWN` for UNIDENTIFIED, CONFLICT and DRIFT whether `checkout_id` is set or `None`. It also returns `UNKNOWN` for an OK identity whose id is `None`.
   - `verdict` cannot return anything but `UNKNOWN` when the requirement is `UNKNOWN` (0 counterexamples in 192 combinations).
   - `assess` uses `requirement_of` (`application/fix_effect.py:86`). **PASS.**
   - Test gap (Low): CONFLICT → `UNKNOWN` is covered only by my probe. The repository test covers UNIDENTIFIED and DRIFT through `assess`, and there is no direct unit test of `requirement_of`.
4. **F5 (inherited `GIT_*`).** Reproduced.
   - Pre-correction: `GIT_DIR` made all three checkouts `CONFLICT "duplicate checkout_id"`, and `GIT_COMMON_DIR` and `GIT_OBJECT_DIRECTORY` aborted the scan.
   - GREEN: with any one of `GIT_DIR`, `GIT_WORK_TREE`, `GIT_INDEX_FILE`, `GIT_COMMON_DIR`, `GIT_OBJECT_DIRECTORY`, `GIT_CEILING_DIRECTORIES` or `GIT_CONFIG_PARAMETERS` set, every checkout resolves `OK` as itself and `content_facts` is correct.
   - Fingerprints taken before and after are identical, and `os.environ` is unchanged (`_git_env` builds a copy). **PASS.**
5. **F6 (trailing newline).** `_HEX40`, `_HEX64`, `_FIX_ID`, `_WITNESS_ID` and `UUID_PATTERN` all reject both a trailing and a leading `\n`. `parse_identity_record` rejects a uuid ending in `\n`. **PASS for every pattern.**
   - Observation (Low; part of F3): checkout ids have no pattern. `"main\n"` is accepted both in the policy and in an identity record.
6. **F8 (pytest exit 2).** Exit 2 → `INVALID_RUN`; 3, 4, 5 and -9 → `INVALID_RUN`; `None` → `NOT_RUN`; 0 → `PASS`; 1 → `FAIL`. **PASS.**
7. **F9 (kept by design).** **PASS against the stated rule.**
   - I enumerated 9,000 `WitnessObservation` combinations. Not one yields FAIL, ABSENT_REQUIRED or BROKEN_REQUIRED unless `witness_valid`, `isolation_ok is True` and `environment_ok is True` all hold.
   - `effect_of([inconclusive, negative])` gives `NOT_IN_EFFECT` for every inconclusive outcome (ENVIRONMENT_FAILURE, LOADED_OUTSIDE_COPY, UNDECLARED_DEPENDENCY, INVALID_RUN, INVALID_WITNESS, NOT_RUN).
   - Exception, by design: a sibling `ISOLATION_FAILURE` voids the run and gives `UNDETERMINED`.
   - Notes: see C2 and C3 below.
8. **Read-only adapter against the real repository** (8 worktrees, including the nested `.claude/worktrees/kos-v11-ddd`). I took a snapshot with my own script before and after. It covers HEAD bytes, index sha256 and mtime_ns, the staged entries, refs, packed-refs, and whether an identity file exists, for every worktree. I ran `observe_checkouts` plus `content_facts` twice: once plain and once with `GIT_DIR` and `GIT_INDEX_FILE` set to main's.
   - Each checkout reported its own git directory. All showed `UNIDENTIFIED/missing`, which is correct because no identities are provisioned.
   - `os.environ` was unchanged.
   - `diff before after`: **identical**.
   - The throwaway repositories show the same result with full file fingerprints.
   - Not verified on the real repository: the bytes of every worktree file. I did not fingerprint them all because other sessions are writing to the tree.
9. **Guide** (`developer_guide/engineering_path/06_fix_effect_model.md`). It largely matches the code: exit 2, the F9 condition, `uninspectable`, `requirement_of` → `UNKNOWN`, the 192 combinations, `GIT_*`, unknown keys, and 774 tests. Imprecisions are listed under C1.

### Conditions and findings
- **C1 — Low, guide.**
  - Line 17 lists `requirement_for` among the domain functions but not `requirement_of`.
  - Line 104, "a typo can never drop an obligation", overstates the protection. Key typos are caught, but a typo in a fix id or checkout id is not. That goes through `check_policy_against`, which `assess` does not call, and through F3.
  - Line 104, "Identifiers are anchored", does not cover checkout ids, which have no pattern.
- **C2 — Low, record S4 contract.** "Qualified" is not established anywhere in S1–S3. `witness_valid` is a boolean supplied by the caller, and `verify_witness_sources` is not wired into it. The F9 guarantee depends on S4 setting that flag only for qualified, source-verified witnesses.
- **C3 — Observation, record F3 contract.**
  - An identity record carrying a policy uuid under a different id (including `"main\n"`) resolves `OK` with `NO_REQUIREMENT`. This is the F3 case already assigned to S5; I reproduced it in principle with the unpatterned checkout id.
  - F7 (clean filters during `hash-object --path`) has no recorded decision in the plan's correction section, the backlog or the guide.
- **Observation for S4 design (stage order, not changed by this slice).** ABSENT_REQUIRED and BROKEN_REQUIRED take precedence over `loaded_outside_copy=True` and `timed_out=True`. A run that loaded code from outside the copy can therefore still produce a BROKEN_REQUIRED counterexample.

### Not independently verified
- The 148 hook tests.
- The implementer's own real-repository smoke run. I ran my own instead.
- Fingerprints of the worktree files in the real repository.
- Behaviour of `fingerprint()` on an uninspectable checkout. It would raise, but it is not part of the scan.

### Overall
S1–S3, with the corrections, meet their stated contract for F1, F2, F4, F5, F6 and F8. F9 behaves exactly as the retained rule states. **I recommend final Principal acceptance, with C1 fixed or accepted as a documentation follow-up and C2–C3 recorded in the S4 and S5 contracts.** The Principal retains acceptance authority, and I have not altered any project status.