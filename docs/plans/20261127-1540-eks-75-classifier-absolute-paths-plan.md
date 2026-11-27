# EKS-75: the risk classifier fails open on absolute paths — plan

| Field | Value |
|---|---|
| **Story** | `docs/knowledgeos/backlog/EKS-75-classifier-absolute-paths-fail-open.md` |
| **Authorisation** | Stage 1 (investigation, plan, RED tests) and Stage 2 (the fix) by the Principal DDD Architect, 2026-11-27 |
| **Risk tier** | R2 for this bounded work (the Principal's ruling); the classifier's own risk policy is unchanged |
| **Status** | **DONE** 2026-11-27 (Stage 1 and Stage 2) |

## 1. Objective (business)

The classifier tells an engineer how carefully a change must be handled. The same file must get the same tier however its path is written. Today a high-risk file given as an absolute path is told it is routine-to-light (R1 instead of R3). The AI workflow usually passes absolute paths, so the mechanism can understate risk exactly where it matters.

## 2. Verified defect (HEAD, 2026-11-27)

Command: `python3 scripts/knowledgeos/governance/engineering_path/eks_path.py classify --rules pks/engineering-path/risk_rules.yaml <path>` from the repository root.

| Input | Tier today | Correct |
|---|---|---|
| `app/Models/Vote.php` | R3 | R3 |
| `./app/Models/Vote.php` | R3 | R3 |
| `<repo>/app/Models/Vote.php` (absolute) | **R1** "default (no rule matched)" | R3 |
| `app/../app/Models/Vote.php` | **R1** via `app/**` (`**` matches across `..`) | R3 |
| `/etc/passwd` (outside the repository) | **R1** default | refused |
| `../x/app/Models/Vote.php` (escapes) | **R1** default | refused |

**Root cause:** the `classify` command passes the raw strings to the pure domain function `classify()`. Its only normalisation (`domain/paths.py: normalise`) converts backslashes and strips leading `./`. There is no repository root for `classify` (unlike `rules check` and `principles`, which take `--repo-root`), so nothing makes a path repository-relative, and nothing rejects a path outside the repository. Every unmatched input falls to the default tier: **fail-open**.

**Environment fact that shapes the fix:** this repository is reachable under two home paths that are the same directory (`os.path.samefile` true). A purely lexical comparison would wrongly refuse a valid path given via the other alias, so the inside/outside decision must compare **resolved** paths.

## 3. Correction boundary

- **Adapter layer** (`adapters/cli.py` plus a small path helper in `adapters/`): repository-root knowledge and the filesystem (`realpath`) are infrastructure. The domain stays pure and unchanged.
- **Domain contract, made explicit in the guide:** `classify()` expects repository-relative, normalised paths; producing them is the adapter's job.

## 4. Specified behaviour (Stage 2 target)

1. `classify` accepts `--repo-root` (default: the current directory), like `rules check` and `principles`.
2. **Relative input:** lexically normalised (`a/../b` → `b`, `./`, `\`). If it then escapes the root (begins with `..`) → **refused**. Otherwise it is classified as the normalised path.
3. **Absolute input:** compared with the root after resolving both (`realpath`). Inside → classified as its repository-relative path. Outside → **refused**.
4. A path to a **file that no longer exists** (a deletion in a diff) is classified the same way; existence is never required.
5. **Refusal fails closed:** exit 1; a message names each refused path; **no tier is printed** (neither text nor JSON). One refused path refuses the whole request.
6. Output reports the repository-relative path, so equivalent inputs produce identical results.
7. Unchanged: rules, tiers, calibration, the `rules check` and `principles` commands, the domain.

## 5. Tests (Stage 1: RED, committed as strict `xfail`)

File: `scripts/knowledgeos/governance/engineering_path/tests/test_cli_classify.py`, class `TestRepositoryPathBoundary` (EKS-75). Synthetic repository in `tmp_path`; the default root is set with `monkeypatch.chdir`, so the RED failures show the defect itself, not a missing option.

- Strict `xfail` keeps the shared suite green while proving RED. When Stage 2 makes a test pass, strict mode turns it into a failure, forcing the marker's removal. No existing test is changed.
- Regression guards that pass today (no marker): the relative-path baseline; `./` and backslash forms.

## 6. Stage 2 scope proposed (needs a separate go)

- `adapters/`: a path helper `to_repository_relative(raw, root) -> str | Refusal` (realpath for absolute input, lexical normalisation for relative input) and its use in `_classify`; the `--repo-root` option.
- Remove the `xfail` markers; all EKS tests green; `rules check` 74/74; boundary guards green.
- Developer guide `developer_guide/engineering_path/` (new step file) and a README line in `pks/engineering-path/README.md` for administrators (pass `--repo-root`, or run from the repository root).
- About one commit. No rule, tier or domain change.

## 7. Risks and open questions

- **Symlinked files inside the repository** that point outside it would resolve outside and be refused. Acceptable (fail closed); to be stated in the guide.
- **Case-insensitive filesystems** (Windows/macOS): out of scope; recorded.
- The domain `classify()` still accepts unnormalised strings from any future caller. Observation only; not in scope.

## 8. Progress

- [x] Defect verified and root cause located (§2).
- [x] Correction boundary and behaviour specified (§3–§4).
- [x] RED tests written; evidence in the Stage 1 report.
- [x] Stage 2 go; fix implemented in the adapter layer; markers removed; 100 passed; calibration 74/74; guards 7/7; guide 05.
- **Deviation from §6:** an explicit outside-root `commonpath` check was dropped after a mutation check showed it redundant with the final `..` check.

## Traceability

EKS-73 run 1 (found by both case-2 arms) · EKS-59 (classifier) · EKS-71 (`--repo-root` on `rules check`) · ES-004.2 (plan naming).
