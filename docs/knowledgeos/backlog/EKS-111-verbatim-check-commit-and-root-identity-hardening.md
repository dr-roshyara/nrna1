# EKS-111 — Verbatim check: short-id wording and repository-root identity (follow-up to EKS-110)

- **Raised:** 2026-11-30, from the EKS-110 correction-round-1 focused review (`docs/eks/evaluation/20261130-eks-110-correction-round-1-focused-review.md`), findings **N-1** and **N-2**.
- **Classification (Principal, 2026-11-30):** **non-blocking** for EKS-110. Both fail closed; neither lets an unverified quote through.
- **Status:** **BACKLOG. Not authorised.** Needs a story and plan before any work.
- **Class:** EKS hardening (documentation precision and robustness). R-tier to be classified when planned.

## N-1 (note): short-id wording is too absolute
- The guide (`developer_guide/eks_briefing/05_extract_verification.md`) and the docstring of `adapters/git_source_lines.py` say an ambiguous short id is refused. Two cases differ:
  - **Ambiguous between a commit and a non-commit:** `^{commit}` lets git pick the commit, which is a correct resolution, but not a refusal.
  - **A hex-named ref equal to a real commit's short prefix:** git prefers the ref, so the genuine commit becomes unverifiable (`SOURCE_UNAVAILABLE`).
- **Candidate remedy:** state both cases in the guide. Optionally, prefer or require full 40-character ids in new packages, or resolve object ids explicitly before refs.

## N-2 (low): the work-tree check proves "a" repository, not "this" repository
- `rev-parse --is-inside-work-tree` succeeds for any subdirectory of any repository. A wrong `--repo-root` inside another repository therefore gives `SOURCE_UNAVAILABLE` refusals (exit 1), not exit 2.
- The test `test_f4_a_root_outside_any_git_work_tree_is_verification_unavailable` assumes pytest's `tmp_path` is not inside a work tree. It would fail if `TMPDIR` pointed into a repository.
- **Candidate remedy:** document it, or compare `rev-parse --show-toplevel` with the given root and make the test independent of `TMPDIR`.

## Non-goals
- No reopening of EKS-110's closed findings.
- No change to the briefing's behaviour beyond these two points.
