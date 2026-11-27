# EKS-92 — EKS-91 review follow-up: surrogates in package content, consistent failure classification

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-91, `docs/eks/architecture/brainstorming/20261128-0400-eks-91-independent-review.md` (ACCEPT WITH CHANGES; JF-1 MAJOR) · **Class:** S3 slice follow-up
**Status:** PLANNED · **NOT AUTHORISED.**
- Recorded per the End-of-Commission rule.
- Per the EKS-91 commission §9, a MAJOR finding is reported and **not** fixed without a separate Principal decision.

## Purpose
No expected bad package or schema content may end in a traceback with the refusal exit code, or leave an observation of a briefing that was never delivered.

## Scope (test-first)

**JF-1 (MAJOR):**
- lone surrogates from YAML escapes (`"\udcff"`) in package or schema content become `SourceError`, i.e. a recorded `SOURCE_UNAVAILABLE` refusal;
- the output is encoded **before** the observation is written, so a failed delivery is never recorded as delivered;
- any non-`OSError` failure of the observation or output write is classified as exit 3;
- tests for a content field, a `knowledge_id` or decision `id`, and a schema context key;
- optionally, the non-UTF-8 stdout locale variant.

**JF-2 (MINOR):**
- relative paths containing `..` are masked in the log;
- `--package` relative paths are resolved against the working directory before relativising;
- or the documentation is narrowed.

**JF-3 (MINOR):** the Markdown view tolerates non-list `gaps` and `conflicts` (no exit 3 for expected input).

**JF-4 (MINOR):** the HF-3 tests cover `--schema`, `--observations`, `--repo-root` and `--package` (kills N8, N9).

**Documentation nits:**
- JF-6: R-91a wording;
- JF-7: "pseudonymous" instead of "non-reversible";
- the EKS-91 story wording "before GREEN".

**Optional:**
- JF-5: an `!!omap`/`!!pairs` type tag;
- JF-8: assert the traceback on exit 3.

## Non-goals
- No EKS-84 … EKS-87.
- No hooks, `.claude/CLAUDE.md`, pilot, contract or LCOM4 changes.
- No domain change.

## Acceptance criteria
- JF-1 resolved, with no traceback and no false observation for any probe in the review.
- JF-2, JF-3 and JF-4 resolved or recorded as deviations.
- A recorded mutation run with a control and exact changes.
- Suite green; guide 02 updated.

## Dependencies
- Principal authorisation. Recommended before EKS-85.
