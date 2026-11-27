# EKS-91 — EKS-83 review follow-up: no silent data loss in output, no tracebacks for bad input

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-83, `docs/eks/architecture/brainstorming/20261128-0300-eks-83-independent-review.md` (ACCEPT WITH CHANGES; HF-1 and HF-2 MAJOR) · **Class:** S3 slice follow-up
**Status:** PLANNED · **NOT AUTHORISED** (Principal decision pending). Discovered work recorded per the End-of-Commission rule.

## Purpose
Before agents are instructed to use the command (EKS-85):
- the output must never silently lose package data;
- expected bad input must never end in a traceback with the refusal exit code.

## Scope (test-first; RED then GREEN)

**HF-1 (MAJOR), `adapters/briefing_output.py`:**
- describe YAML sets with their sorted items (as the domain `_echo` does);
- a mapping with non-string keys, or keys that collide after `str()`, is described (e.g. a list of `{key, value}` with typed keys) or fails closed (exit 2), never overwritten. The choice is stated at RED;
- tests for each.

**HF-2 (MAJOR), `adapters/package_files.py`:**
- an invalid YAML timestamp (a `ValueError` from `safe_load`) becomes `SourceError`, i.e. a `SOURCE_UNAVAILABLE` refusal with an observation;
- the same in the schema loader;
- optionally, the CLI maps any unexpected exception to exit 2 with a message, never the refusal code 1;
- tests.

**HF-3 (MINOR):** non-UTF-8 (surrogate) arguments give a usage error (exit 2), no traceback, and no zero-byte log file. Test it.

**HF-4 (MINOR):** assert the observation's `request.paths` and `request.refs` by value (kills probes P1 and P2).

**HF-5 (MINOR):**
- in-repository `--package` paths are recorded repository-relative;
- absolute paths outside the repository are recorded as a marker or hash, not raw;
- align the admin guide's "no personal data" claim.

**HF-9 (NIT):** narrow `except RecursionError` to the load and use-case calls.

**HF-10 (NIT):** correct "every call is recorded" in `developer_guide/eks_briefing/00_index.md`.

**Optional:**
- HF-6: document or rename `delivered`;
- HF-7: a package content sha256 in the observation;
- HF-8: Markdown for non-mapping conflicts and gaps;
- the P3 and P4 output-adapter tests (`-inf` label, bytes length).

## Non-goals
- No EKS-84 … EKS-87.
- No hooks, `.claude/CLAUDE.md`, pilot, contract or LCOM4 changes.
- No domain change.

## Acceptance criteria
- HF-1 … HF-5, HF-9 and HF-10 resolved, or recorded as deviations with a reason.
- Probes P1 and P2 (and P3, P4 if taken) killed, in a recorded mutation run with a control and exact changes.
- No traceback for any probe in the review.
- Full suite passes. Guide 02 and the index updated.

## Dependencies
- Principal authorisation. Recommended before EKS-85.
