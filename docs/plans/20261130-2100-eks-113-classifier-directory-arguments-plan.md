# EKS-113: the risk classifier refuses directory arguments (plan)

| Field | Value |
|---|---|
| **Status** | **APPROVED (Principal, 2026-11-30): option A; tests first; retrospective (§6) authorised as a separate read-only workstream.** **COMPLETE: ACCEPTED BY THE PRINCIPAL (2026-11-30); retrospective accepted; EKS-114 stays unauthorised backlog.**<br>**Refinement to §6 (Principal):**<br>• compare against the rules **in force at the time** of each original classification, where reconstructable; otherwise label the comparison "current-rule retrospective";<br>• keep possible vs confirmed under-tiering, and possible vs confirmed missing approvals, as distinct findings;<br>• a tier difference alone is not evidence that an approval was bypassed. |
| **Story** | `docs/knowledgeos/backlog/EKS-113-classifier-refuses-directory-arguments.md` |
| **Risk tier** | **R1** (EP-01-Light). Classifier, 2026-11-30, on `scripts/knowledgeos/governance/engineering_path/adapters/repository_paths.py`, `adapters/cli.py`, `tests/test_cli_classify.py` (R1) and `developer_guide/engineering_path/` (R0). These are file arguments, which is exactly what this story enforces. |
| **Baseline** | EKS suite: 382 passed |

Engineering briefing: skipped — not a product change (EKS tooling; no bounded-context production code)

## 1. Objective
`classify` never derives a tier from a path that names a directory. It refuses with a reason and asks for the files. Behaviour for file paths is unchanged.

## 2. Design (options; recommendation A)
| Option | What | For | Against |
|---|---|---|---|
| **A: refuse (recommended)** | In the **adapter** (`to_repository_relative` or the CLI loop), refuse a path that (a) ends in `/`, or (b) **exists as a directory** under the repository root. The message: "names a directory; classify the files you intend to change". Exit 1, the whole request refused, like EKS-75. | Same principle as EKS-75 ("refuse, never guess"); matches the CLAUDE.md instruction "name the files you intend to change"; small; the domain stays pure and unchanged | A directory that does **not exist yet** and has no trailing `/` cannot be recognised (see R-1) |
| B: expand | Classify every tracked file under the directory (`git ls-files`); report the maximum | Gives a tier for a directory | Misses rules for files not yet created; output grows; less transparent about what was assessed |
| C: worst case | Report the highest tier of any rule whose pattern could match something under the directory | Never under-tiers, even for planned files | Needs a pattern-overlap analysis the stdlib regex cannot express simply; complex; over-tiers broad directories (`app` → R3) |

**Recommendation: A.** It is the smallest change that removes the silent under-tiering, and it keeps the classifier's contract honest: it classifies *files*. B or C would invent a meaning for a directory.

**Contract change, stated:** `repository_paths.py` says "existence is never required" (so that deleted files in a diff are still classified). That stays true for files. The new rule only adds "a path that exists **as a directory** is refused". Deleted files still classify.

## 3. Tests (RED first)
| # | Test | Expectation |
|---|---|---|
| T-1 | Existing directory, e.g. a fixture `app/Services/Voting/` | refused, exit 1, no tier printed, reason names the directory |
| T-2 | A path with a trailing `/` (existing or not) | refused |
| T-3 | JSON mode | `{"refused": [{"path", "reason"}]}`, as EKS-75 |
| T-4 | A directory among valid files | **the whole request is refused** (no partial, understated decision; EKS-75 rule) |
| T-5 | Regression: an existing file, a deleted file, an absolute path inside the repository, `./` and `\` forms | unchanged tiers (the EKS-75 tests stay green) |
| T-6 | Regression: the PKS calibration (`rules check`, 74/74) | unchanged |
| T-7 | **Motivating case** against the real rules: `app/Services/Voting` refused; `app/Services/Voting/X.php` still R3 | as stated |
| T-8 | Mutation: remove the directory check | T-1, T-2 and T-7 fail |

Synthetic fixtures under `tmp_path` (the EKS-71 convention). T-7 alone reads the real `pks/` rules, read-only.

## 4. Task checklist (after approval)
- [x] RED `b0575f719`: 8 defect tests strict xfail, 4 regression tests green (386 passed, 8 xfailed).
- [x] GREEN `8aef98b0a`: `refuse_directory()` in the adapter, called only by `classify`.
  - 394 passed; calibration 74/74.
  - Mutant (check disabled): all 8 defect tests fail.
- [x] Developer guide: `05_repository_path_boundary.md` gains a "Directories are refused" section; index row updated.
- **Deviations (recorded):**
  - **T-7** reads the real `pks/` rules, so it became a **recorded verification command**, not an EKS test. EKS tests never read a product's rules (EKS-71; `test_cli_classify.py` header). Result: `app/Services/Voting` and `app/Contexts/Membership/Domain` are refused; files keep R3 and R2.
  - **Design detail:** the check is a **separate function, not part of the shared `to_repository_relative`**, because `eks:briefing --path` legitimately names directories. Verified: the briefing still runs on a directory (exit 0), and its pilot tests use a directory path.
- [ ] CLAUDE.md L1 text: **no change needed.** It already says "name the files you intend to change". Recorded, not edited.
- [x] Independent read-only review: **ACCEPT**, no conditions (`docs/eks/evaluation/20261130-eks-113-independent-review.md`). Low findings and the separate symlink under-tiering path (F-4) → **EKS-114** (backlog, not authorised).
- [x] Retrospective (§6): **no under-tiering of changed files, no missing approval**. One directory-based tier existed (EKS-108 Track B), and it did not govern any work (`docs/eks/evaluation/20261130-eks-113-retrospective-directory-classifications.md`).
- **Stopped at the Principal for acceptance.**

## 5. Risks
| # | Risk | Mitigation |
|---|---|---|
| R-1 | A **not-yet-existing** directory without a trailing `/` (e.g. a planned new folder `app/Contexts/NewCtx`) cannot be told from a file and is still classified literally | Documented residual. The guide states "pass files; a planned folder → pass the planned file paths". Rules ending in `/**` already match new files beneath protected prefixes. |
| R-2 | Callers that today pass directories (scripts, agents) now get exit 1 | Intended (fail closed). The message says what to do. The retrospective (§6) finds known callers. |
| R-3 | Existence check depends on the working tree (worktree vs main checkout) | It checks under `--repo-root` (default: cwd), the same root EKS-75 uses |

## 6. Retrospective read-only assessment (defined here; **separate**; run only on the Principal's approval)
- **Question:** did any earlier plan or record take a risk tier from a **directory** argument, so that its tier, and possibly a required R2 plan or R3 Principal approval, was understated?
- **Method (read-only; nothing edited):**
  1. Find recorded classifier inputs and outputs: plans in `docs/plans/` and `.claude/plans/` with a "Risk tier" field; EKS evaluation records (e.g. EKS-108 Track B); assignment contexts.
  2. For each assessed path that names a directory (it exists as one in the repository at HEAD, or is written as one), re-classify the **files** that the plan actually changed (from its commits), with the current rules.
  3. Compare. Report every case where the recorded tier is lower than the file-level tier, with what that tier would have required (R2 plan; R3 Principal approval), and whether the plan in fact had it.
- **Output:** a findings note under `docs/eks/evaluation/`. **No plan, tier or approval is changed.** Any case of a skipped approval goes to the Principal.
- **Limit:** the classifier keeps no run log (audit RC-I), so only *recorded* tiers can be checked.

## 7. Open questions (Principal)
- **Q-1:** approve this plan, and option A?
- **Q-2:** approve the retrospective assessment (§6) to run, read-only, alongside or after RED?
- (Recorded, not for this story: channel 2 for EKS-100; the evidence limits; the architecture qualification. See the story.)

## Traceability
- Audit RC-A.
- EKS-75 (the same defect class; `adapters/repository_paths.py`, `developer_guide/engineering_path/05_repository_path_boundary.md`).
- EKS-108 Track B (the occurrence).
- The GB-5 plan l.266.
- `domain/paths.py` (literal glob matching).
