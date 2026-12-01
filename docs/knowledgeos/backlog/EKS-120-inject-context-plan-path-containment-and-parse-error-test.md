# EKS-120 — EKS-119 follow-up: plan-path containment (N-1) and parse-error test discrimination (N-2)

- **Raised:** 2026-12-01.
- **Source:**
  - the Principal DDD Architect Act "EKS-119 Acceptance and Post-Repair Observation" (2026-12-01): *"Prepare a bounded follow-up item, but do not implement them without separate authorisation."*
  - the focused re-check `docs/eks/evaluation/20261201-eks-119-correction-focused-recheck.md` (N-1, N-2).
- **Owner:** platform (CAP-01, asset AST-002 `.claude/scripts/inject-context.sh`).
- **Class:** platform repair (R1, the same paths as EKS-119).
- **Status (2026-12-01):** **ACCEPTED BY THE PRINCIPAL** ("EKS-120 accepted"; implementation `20c18113c`). No independent review and no worktree propagation were requested; the seven worktrees keep the accepted EKS-119 version.
  *Superseded:* **IMPLEMENTED, awaiting Principal review** (authorised by the Principal: "work for eks-120"; risk tier R1, EP-01-Light, this item serving as the plan). EKS-119 is accepted and closed; this item does not reopen it.
  *Superseded:* PREPARED, NOT authorised.

## Implementation record (2026-12-01)
- **Change:** `plan_part()` in `inject-context.sh` (+10 lines). After the existing last-component symlink check, it resolves the plan's directory with the shell builtins `cd -P` and `pwd -P` (no new tool dependency, so it still works where `realpath` is absent) and requires it to lie under the physical repository root's `docs/plans/` or `.claude/plans/`.
- **Messages:** `… not supported (outside the repository): <path>` as specified. **Deviation, stated:** when the path resolves *inside* the repository but outside both plan directories (e.g. `docs/plans` linked to `other/`), the message is `… not supported (resolves outside docs/plans/ and .claude/plans/): <path>`, because "outside the repository" would be false there. The path is rejected either way.
- **Tests (RED first):** new T-4e7 (symlinked subdirectory), T-4e8 (symlinked `docs/plans`), T-4e9 (symlinked `.claude/plans`), T-4e11 (plans dir linked elsewhere inside the repository), T-4e10 (a real subdirectory is still accepted). Revised `test_t6_parse_error_isolated`: the fake `awk` fails only for `index_of`'s program (text `Headings (file order`, present in both versions) on `CONTEXT-publicdigit.md`.
  - **RED evidence:** T-4e7/8/9/11 fail on the accepted `eccfbb8aa` (4 failed, 43 passed). The revised parse-error test fails on `3793e1bad` for the right reason: no "parse error" line, because `index_of | cap || …` hides the failure.
  - **GREEN:** `python3 -m pytest .claude/scripts/tests` gives 148 passed (143 + 5 new). Live output 5,543 B, valid UTF-8.
- **Extra probes (scratchpad):** a symlinked whole `docs/` directory is rejected; a declared path whose directory does not exist still gives "declared plan not found or unreadable".
- **Scope:** only `inject-context.sh` and `test_inject_context.py`, plus this record, the index row and the session log. Not propagated to the seven worktrees: that needs a separate act (the EKS-119 propagation covered the accepted version only).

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
