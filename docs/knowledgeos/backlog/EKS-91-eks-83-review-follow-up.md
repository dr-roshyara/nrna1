# EKS-91 — EKS-83 review follow-up: no silent data loss in output, no tracebacks for bad input

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-83, `docs/eks/architecture/brainstorming/20261128-0300-eks-83-independent-review.md` (ACCEPT WITH CHANGES; HF-1 and HF-2 MAJOR) · **Class:** S3 slice follow-up
**Status:** **IN PROGRESS: AUTHORISED** 2026-11-28 by "Principal DDD Architect Commission — Authorise EKS-91" (HF-1, HF-2, HF-3, HF-4, HF-5, HF-9, HF-10; HF-6/7/8 excluded). EKS-84 … EKS-87 remain NOT AUTHORISED.
- **Stage A (RED):** committed.
- *Superseded:* PLANNED, not authorised.

**Risk tier (`npm run engineering-path:classify`): R1 (EP-01-Light).**
- **Paths assessed:** `adapters/{briefing_cli,briefing_output,package_files}.py`, `tests/test_cli_briefing.py` (R1); guides `00_index.md`, `02_cli_and_observation.md` (R0).
- **No `package.json` change** this time.

**Decisions stated at RED:**
1. **HF-1 representation:**
   - sets become `{type: set, items: sorted}`;
   - a mapping with only string keys keeps its plain JSON shape;
   - a mapping with **any non-string key** becomes `{type: mapping, entries: [{key, key_type, value}...]}` in source order.
   - Nothing is lost or rejected; only those rare mappings change shape. This is the smallest faithful option.
2. **Unexpected internal failures exit with a new code, 3:** a stderr `internal error` message plus the traceback (nothing swallowed), and no observation.
   - So an unexpected failure is never the refusal code 1, and is distinct from usage or boundary errors (2).
   - The commission's "operational errors must not be misrepresented as refusals" is the basis.
3. **HF-2:** an invalid YAML date (a `ValueError` from `safe_load`), in a package or the schema, becomes `SourceError`, i.e. a **recorded** `SOURCE_UNAVAILABLE` refusal (exit 1). This is the existing mechanism, as the commission directs.

**RED composition:**
- 14 strict-xfail defect tests (HF-1 ×3, HF-2 ×3, HF-3 ×4, HF-5 ×2, HF-9 ×1, HF-10 ×1);
- 3 unmarked regression tests:
  - HF-4 recorded values (the behaviour was correct; the gap was test-only);
  - string-keyed mappings unchanged;
  - the exact float and bytes descriptions (review probes P3, P4).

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
