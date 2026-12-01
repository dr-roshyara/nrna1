# EKS-120 — EKS-119 follow-up: plan-path containment (N-1) and parse-error test discrimination (N-2)

- **Raised:** 2026-12-01.
- **Source:**
  - the Principal DDD Architect Act "EKS-119 Acceptance and Post-Repair Observation" (2026-12-01): *"Prepare a bounded follow-up item, but do not implement them without separate authorisation."*
  - the focused re-check `docs/eks/evaluation/20261201-eks-119-correction-focused-recheck.md` (N-1, N-2).
- **Owner:** platform (CAP-01, asset AST-002 `.claude/scripts/inject-context.sh`).
- **Class:** platform repair (R1, the same paths as EKS-119).
- **Status:** **PREPARED, NOT authorised.** EKS-119 is accepted and closed; this item does not reopen it.

## Problem (evidence [V], from the re-check)
- **N-1.**
  - `[ -L "$decl" ]` tests only the last part of a declared plan path, and the `docs/plans/*.md` pattern allows subdirectories.
  - A `Plan: docs/plans/sub/x.md` line, where `docs/plans/sub` is a symlink to a directory outside the repository, made the hook print the outside file. The same happens if `docs/plans` or `.claude/plans` is itself a symlink.
  - The script only reads, but the repository boundary of injected context is not enforced.
- **N-2.** `test_t6_parse_error_isolated` passes on both `3793e1bad` and `eccfbb8aa`. Its fake `awk` also fails the old pipeline's `cap` stage, so the test does not show that the new `out=$(index_of …) || …` branch is what catches the error.

## Candidate requirement (bounded)
1. **Containment:** a declared plan is printed only if its **fully resolved** path (all symlinks resolved, e.g. `realpath`) lies under the repository root, and under `docs/plans/` or `.claude/plans/`. Otherwise print `active plan: declared plan path not supported (outside the repository): <path>`. This covers symlinked subdirectories and symlinked plan directories.
2. **Test discrimination:** the parse-error test's fake `awk` fails **only** when it runs `index_of`'s program (e.g. when its program text contains `utf8cut`). The test must **fail against `eccfbb8aa^`** (that is, `3793e1bad`) and pass on the fixed version.

## Acceptance (for a future implementation commission)
- RED first:
  - new tests for a symlinked subdirectory, a symlinked `docs/plans`, and a symlinked `.claude/plans`;
  - the revised parse-error test fails on `3793e1bad`.
- GREEN: only `inject-context.sh` and `test_inject_context.py` change. `python3 -m pytest .claude/scripts/tests` passes. The live output stays within 6,900 B.

## Exclusions
- N-3 (cosmetic);
- deviations 7(a)/(b);
- the unused budget;
- D-1 and D-2;
- any other hook;
- CAP-01 redesign.
