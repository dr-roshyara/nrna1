# EKS-61 — Warn-only pilot of the mandatory engineering path (CLI, CI, skill, admin guide)

**Raised:** 2026-11-27 · **Source:** plan rev 2 REQ-08…11 · DD-8…DD-10 · review X-3, X-5
**Status:** BACKLOG · **Class:** engineering capability (advisory, Problem B + A)
**Authorised by:** the Principal, 2026-11-27 (warning-only pilot; **no blocking**)

## The problem, in business terms

The accepted recommendation is to **measure before enforcing**: run the path in warning mode, see what it would have caught and what it would have wrongly flagged, and only then decide on blocking. The warning has to reach **every** contributor (human or any AI provider), not only Claude.

## What is asked

- CLI `check --base <ref> [--head <ref>]`: classify the diff; if the tier is R2/R3, find the contract through the commit trailer `Change-Contract: <path>`; validate it; reconcile file scope; print an advisory verdict. **Exit 0** unless `EKS_PATH_ENFORCE=1` (switch exists, defaults off).
- CLI `report --base <ref>`: per-commit tier and contract coverage as JSON (deterministic metrics only; no scores).
- GitHub Actions workflow, **warn-only** (`continue-on-error: true`), on pull requests and pushes.
- Skill `engineering-path`: the procedure, with pointers to EP-01/02/03, the registry and the CLI. No copied rule text.
- **Administrator instructions:** install, the CI job, optional pre-push opt-in, the switch to enforcement (reserved for EKS-64).
- **No new Claude Code hook** (STANDARDS_INDEX "ZERO new hooks").

## Acceptance criteria

- [ ] RED tests first: `check` with no R2/R3 change; R2 without contract; R2 with invalid contract; R2 with valid in-scope contract; out-of-scope path; enforcement switch on/off exit codes; `report` JSON shape. The git adapter is tested against a temporary repository.
- [ ] Workflow YAML parses and is warn-only (test).
- [ ] The baseline `report` has been run once on this repository, with the result recorded in the session log.
- [ ] Developer guide + administrator instructions written.

## Claim boundary

Advisory. A green `check` means *"record format and file scope are consistent"*. **It never means "authorised".**
