# EKS-114 — Classifier: a file reached through an in-repository directory symlink gets different tiers by path form

- **Raised:** 2026-11-30, from the EKS-113 independent review (`docs/eks/evaluation/20261130-eks-113-independent-review.md`, finding 4). It is existing EKS-75 behaviour, neither caused nor worsened by EKS-113.
- **Status:** **BACKLOG. Not authorised.** Needs a story decision and a plan before any work.
- **Class:** EKS classifier robustness (`adapters/repository_paths.py`).

## Finding (from the review's probe)
`to_repository_relative` treats the two path forms differently:
- **relative paths:** normalised **lexically** and never resolved;
- **absolute paths:** resolved (realpath).

So a file reached through a directory symlink inside the repository gets **different tiers by form**: `app/LinkDir/A.php` → **R1**, while its absolute form resolves to `app/Services/Voting/A.php` → **R3**.

This is a separate under-tiering path (fail open). How often such symlinks exist in the product tree is unknown.

## Also recorded here (EKS-113 review, low)
- **F-3:** `Path.is_dir` lets `PermissionError` (EACCES) escape as a traceback, not a clean refusal. It still fails closed (non-zero exit, no tier). Candidate fix: map `OSError` to `PathRefused`.
- **F-1/F-2 (test hygiene):**
  - `test_defect_reproduced_with_synthetic_rules` duplicates a regression test;
  - there are no tests for a trailing `\`, `dir/.`, `dir/x/..`, or a symlink to a directory. These cases work, but are not under test.
- **F-5 (docs):**
  - guide 05's "absolute and `./` forms behave as before" refers to files only;
  - the module docstring of `repository_paths.py` describes only the EKS-75 contract.

## Non-goals
No change to the EKS-113 behaviour, the domain matching or the `pks/` rules.
