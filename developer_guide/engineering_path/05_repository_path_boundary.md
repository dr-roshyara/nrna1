# 05 — The repository path boundary of `classify` (EKS-75)

## Purpose

A risk tier must depend on **which file** changed, not on **how its path is written**. Before EKS-75, `classify` matched the raw string against the rules:

| Input | Before | Now |
|---|---|---|
| `app/Models/Vote.php` | R3 | R3 |
| `<repo>/app/Models/Vote.php` (absolute; what Claude Code usually passes) | **R1** (default, no rule matched) | R3 |
| `<alias-of-repo>/app/Models/Vote.php` (a second path to the same directory) | **R1** | R3 |
| `app/../app/Models/Vote.php` | **R1** (`**` matched across `..`) | R3 |
| `/etc/passwd`, `../x/a.php` | **R1** (default) | **refused** (exit 1, no tier) |

The old behaviour **failed open**: an unrecognised path fell to the default tier and understated risk.

## Where it fits

```
adapters/cli.py            classify command: --repo-root, refusal, output
adapters/repository_paths.py  to_repository_relative(raw, repo_root) -> str | raises PathRefused   ← EKS-75
domain/classification.py   classify(paths, rules)   pure, UNCHANGED: expects repository-relative paths
```

- The fix is in the **adapter layer** because the repository root and the filesystem (`realpath`) are infrastructure.
- **The domain is unchanged** and stays pure (`tests/test_architecture.py`). Its contract is now explicit: `classify()` receives repository-relative, normalised paths; the adapter produces them.
- **Rules, tiers and calibration are unchanged.**

## How it works

```python
def to_repository_relative(raw: str, repo_root: Path) -> str:
    text = raw.replace("\\", "/").strip()
    if not text:
        raise PathRefused("empty path")
    if os.path.isabs(text):
        # Outside the root, relpath starts with "..", which the check below refuses.
        root = os.path.realpath(repo_root)
        relative = os.path.relpath(os.path.realpath(text), root).replace(os.sep, "/")
    else:
        relative = posixpath.normpath(text)
    if relative in (".", "..") or relative.startswith("../"):
        raise PathRefused(...)
    return relative
```

- **Relative input:** lexical normalisation only (`a/../b` → `b`, `./`, `\`). No filesystem access, so the paths `git diff` prints work as before.
- **Absolute input:** both the root and the path are **resolved** (`realpath`) before comparison. This matters on hosts where one repository is reachable under two paths (an alias or a second mount): a lexical comparison would wrongly refuse the alias.
- **Existence is never required:** a deleted file in a diff is classified like any other (`realpath` resolves the existing part of the path).
- **Refusal fails closed** (`adapters/cli.py: _classify`): if **any** path is refused, the command prints the refused paths and **no tier**, and exits 1. In `--json` mode it prints `{"refused": [{"path", "reason"}]}`, with no `"tier"` key. No partial, possibly understated, decision is ever printed.

## How to use it

```bash
npm run engineering-path:classify -- "$PWD/app/Models/Vote.php"          # → R3 (same as the relative path)
python3 $EKS classify --rules $RULES --repo-root /path/to/repo <paths…>  # from another directory
```

`--repo-root` defaults to the current directory, as for `rules check` and `principles validate`.

## Testing

`tests/test_cli_classify.py::TestRepositoryPathBoundary` (11 tests, synthetic repository in `tmp_path`, default root set with `monkeypatch.chdir`):
- regression guards: relative, `./`, backslash forms;
- equivalence: absolute, alias (a symlink to the root), deleted file, internal `..`, explicit `--repo-root`;
- refusal: absolute outside, relative escaping, one refused path in a multi-path JSON request.

**Process evidence (TDD):**
- **Stage 1** committed the 9 boundary tests as `xfail(strict=True)`, RED for the defect itself (`748f6839b`).
- **Stage 2** removed the markers first: **9 failed / 91 passed**. After the fix: **100 passed**. Calibration 74/74; architecture guards 7/7.
- **Mutation checks** (scratch copy, not the repository):
  - `abspath` instead of `realpath`: caught (alias test).
  - no escape refusal: caught.
  - no `normpath`: caught.
  - refusals ignored: caught (3 tests).
  - An explicit outside-root `commonpath` check **survived**, because it was redundant with the final `..` check, so it was removed.

## Pitfalls

- **Symlinked files inside the repository that point outside it** resolve outside and are refused. This is intended (fail closed).
- **Case-insensitive filesystems** (Windows/macOS) are not handled: `App/Models/vote.php` may not match a case-sensitive rule. Out of scope.
- **Run from the repository root, or pass `--repo-root`.** Relative paths are always read as repository-relative (as `git diff` prints them), whatever the current directory. Absolute paths are checked against the root, so from another directory, without `--repo-root`, a correct absolute path would be refused.

## Traceability

Story `EKS-75` · plan `docs/plans/20261127-1540-eks-75-classifier-absolute-paths-plan.md` · found by EKS-73 run 1 (both case-2 arms) · authorised by the Principal DDD Architect (Stage 1 and Stage 2, 2026-11-27) · related EKS-59 (classifier), EKS-71 (`--repo-root` on `rules check`).
