# EKS-92 — EKS-91 review follow-up: surrogates in package content, consistent failure classification

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-91, `docs/eks/architecture/brainstorming/20261128-0400-eks-91-independent-review.md` (ACCEPT WITH CHANGES; JF-1 MAJOR) · **Class:** S3 slice follow-up
**Status:** **IN PROGRESS: AUTHORISED** 2026-11-28 by the Principal ("Authorise EKS-92"; "Principal DDD Architect Commission — AUTHORISE EKS-92"). JF-5 excluded; JF-8 only as supporting JF-1. EKS-84 … EKS-87 remain NOT AUTHORISED.
- **Stage B (RED):** committed.
- *Superseded:* PLANNED, not authorised.

**Risk tier (`npm run engineering-path:classify`): R1 (EP-01-Light).**
- **Paths assessed:** `adapters/{briefing_cli,briefing_output,package_files}.py`, `tests/test_cli_briefing.py` (R1); guide `02_cli_and_observation.md` (R0).

**Delivery and observation semantics (defined at RED, per commission §3):**

| Boundary | Behaviour |
|---|---|
| preparation | `prepare_briefing` gives a Briefing or a Refusal |
| serialisation | strict JSON or Markdown text |
| encoding | the text is encoded for the **actual stdout encoding**; failure → **exit 2, no observation** |
| observation | ONE line, `event: "prepared"`, written **after** encoding and **immediately before** output is attempted. It means "prepared and about to be written", **never** "received". The field `delivered` is renamed **`contained`** (the items the prepared result contained); schema **`eks.briefing.observation/v2`** |
| output write | `sys.stdout.write` plus flush. On failure: a SECOND line `event: "output_failed"` (same `briefing_id`), exit 2. The append-only log adds the truth rather than retracting |

- **Not transactional:** if appending `output_failed` also fails, stderr says so, and the guide states it.
- **Stdout success does not prove that a consumer received or read anything.**
- **Exit classes:**
  - source content defects (lone surrogates, invalid values) → recorded `SOURCE_UNAVAILABLE` (exit 1);
  - encode, output or log *file* failures → exit 2;
  - serialisation errors and non-file log failures → exit 3 (traceback);
  - `KeyboardInterrupt` and `SystemExit` unaffected.

**JF-2 decisions:**
- relative `--package` paths are resolved against the working directory, then made repository-relative or masked;
- relative request paths with a `..` segment are recorded as `masked-relative:<sha256[:16]>` (pseudonymous, not anonymous).

**RED composition:**
- **15 strict-xfail defect tests:**
  - JF-1 ×7 (content field, `knowledge_id`, schema key, decision id, non-encodable stdout, output write failure, non-file log error);
  - semantics ×2 (two EKS-83 tests updated to v2, `event` and `contained`);
  - JF-2 ×3;
  - JF-3 ×3.
- **Unmarked regression tests:**
  - serialisation failure → exit 3, which was found already passing at RED, so the marker was removed instead of claiming a defect;
  - JF-8 traceback shown;
  - a successful call writes one line;
  - JF-4 ×4 (UTF-8 for `--schema`, `--observations`, `--repo-root`, `--package`).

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
