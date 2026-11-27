# EKS-75 — The risk classifier fails open on absolute paths

**Raised:** 2026-11-27 · **Source:** EKS-73 run 1 (both case-2 arms found it independently at `b151b4c24`); **re-verified at HEAD 2026-11-27** · **Class:** engineering-path correctness defect
**Status:** **DONE** 2026-11-27 (Stage 1 plan + RED; Stage 2 fix, both authorised by the Principal DDD Architect) · risk tier R2

## Finding (verified at HEAD)

`npm run engineering-path:classify` / `eks_path.py classify` matches rules against the path exactly as given. An **absolute** path matches no rule and falls to the default tier:

```
python3 scripts/knowledgeos/governance/engineering_path/eks_path.py classify --rules pks/engineering-path/risk_rules.yaml "$PWD/app/Models/Vote.php"
→ R1  …/app/Models/Vote.php  ← default (no rule matched)      (relative path: R3)
```

Claude Code usually works with absolute paths, so an AI-run classification can **understate** the tier with no warning (fail-open on the highest-risk files).

## Acceptance (when authorised; TDD)

- RED first: an absolute path under the repository root classifies exactly as its relative form; a path outside the root, or containing `..`, is refused (exit 1) instead of defaulting.
- GREEN in the adapter layer only (the domain stays pure); boundary guards unchanged; `rules check` still passes.
- Developer guide `developer_guide/engineering_path/` updated.

**Traceability:** EKS-73 run 1 report §6 · related EKS-59, EKS-71.

## Stage 1 (authorised 2026-11-27; done)

- **Plan:** `docs/plans/20261127-1540-eks-75-classifier-absolute-paths-plan.md` (verified defect, root cause, correction boundary, specified behaviour, Stage 2 scope).
- **Verified at HEAD, beyond the absolute path:** `app/../app/Models/Vote.php` → R1 (`**` matches across `..`); `/etc/passwd` and `../x/...` → R1 default instead of refused. The repository is reachable under two home paths that are one directory, so the fix must compare resolved paths.
- **Root cause:** `classify` has no repository root; `normalise` only handles `\` and `./`; unmatched input falls to the default tier (fail-open).
- **RED tests** (`tests/test_cli_classify.py::TestRepositoryPathBoundary`): 9 tests marked `xfail(strict=True)` + 2 regression guards (pass today). With `--runxfail`, all 9 fail for the defect (R1/R0 instead of R3; exit 0 instead of a refusal; `--repo-root` missing).
- **Unchanged and green:** suite 91 passed / 9 xfailed; `rules check` 74/74; architecture guards 7/7. No implementation, rule or policy changed.
- [x] Stage 2 go (2026-11-27).

## Stage 2 (authorised 2026-11-27; done)

- **Fix (adapter layer only):** `adapters/repository_paths.py` (`to_repository_relative`, `PathRefused`) and `adapters/cli.py` (`classify --repo-root`, fail-closed refusal in text and JSON). Domain, rules, tiers and calibration unchanged.
- **TDD:** markers removed first → 9 failed / 91 passed (RED); after the fix → 100 passed (GREEN).
- **Mutation checks:** 4 of 5 caught; the surviving one exposed a redundant check, which was removed.
- **Verification:** `rules check` 74/74; architecture guards 7/7; real-path check: relative, absolute, aliased and `..` forms of `app/Models/Vote.php` all R3; `/etc/passwd`, `../x/a.php` refused.
- **Docs:** `developer_guide/engineering_path/05_repository_path_boundary.md` (new), guide 02 exit codes, `00_index.md`; administrator note in `pks/engineering-path/README.md`.
