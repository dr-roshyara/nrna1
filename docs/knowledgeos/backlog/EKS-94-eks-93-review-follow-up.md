# EKS-94 — EKS-93 review follow-up: display-view spoofing (LF-1)

- **Raised:** 2026-11-28.
- **Source:** `docs/eks/architecture/brainstorming/20261128-0600-eks-93-independent-review.md` (ACCEPT WITH CHANGES; LF-1 MAJOR).
- **Class:** S3 slice follow-up.
- **Status:** **DONE · independent review: ACCEPT** (`20261128-0700-eks-94-independent-review.md`; MF-1 and MF-2 MINOR → recorded risks R-94c and R-94d, backlog EKS-95 NOT authorised; MF-3 and MF-4 nits). Principal acceptance pending. *Superseded:* DONE (pending independent review and Principal acceptance) · RED `865edea71` → GREEN `ebd8d9bf1`. *Superseded:* IN PROGRESS: AUTHORISED 2026-11-28 by the Principal ("Authorise EKS-94 with LF-1 and LF-2"). **Scope: LF-1 and LF-2 only.** LF-3, LF-4 and LF-5 stay recorded risks (R-93f, R-93g; LF-5 nit). EKS-84 … EKS-87 remain NOT authorised. *Superseded:* PLANNED, not authorised.
- **Baseline:** `3ff23eeb6`, 277 passed (exit status 0). EKS files clean.
- **Risk tier (`npm run engineering-path:classify`): R1 (EP-01-Light).** Paths assessed: `adapters/briefing_cli.py`, `adapters/briefing_output.py`, `tests/test_cli_briefing.py` (R1); guide `02_cli_and_observation.md` (R0).

**Decisions stated at RED:**
1. **LF-1:** a value is read as a described mapping **only** if its keys are exactly `{"type", "entries"}`, `type == "mapping"`, and every entry is a mapping with exactly the keys `key`, `key_type` and `value`. Anything else is package data and is shown as it is. One ambiguity remains: a package mapping that is itself exactly `{type: mapping, entries: [well-formed entries]}` cannot be told apart from a described one. It predates EKS-93, exists in the JSON description itself, and is recorded as residual R-94a.
2. **LF-2:** the encodability check is **always `strict`**, whatever error mode the stdout has. Output that cannot be represented exactly is a boundary error: exit 2, nothing recorded, and a message telling the caller to set `PYTHONIOENCODING=utf-8`. A non-strict mode on output that *is* exactly encodable (e.g. the POSIX default `surrogateescape`) changes nothing and still succeeds. **This reverses EKS-93's KF-8 decision.** The KF-8 test changes its expectation (from 0 to 2), and that change is stated here.

**RED composition (all strict xfail failures checked to be assertion failures on the defect):**
- **7 defect tests:**
  - LF-1 ×3: a spoofing decision; a spoofing gap; malformed entries read as a described mapping;
  - LF-2 ×4: `ascii` with `replace`, `backslashreplace`, `ignore` or `xmlcharrefreplace` must exit 2 with nothing recorded and nothing written.
- **4 regression tests:**
  - a well-formed described mapping still renders (KF-4 stays fixed);
  - `utf-8` with `replace`, `surrogateescape` or `strict` and exactly encodable output exits 0, and the text arrives unchanged.
- **1 test removed:** EKS-93's `test_lossy_stdout_error_mode_chosen_by_the_caller_is_respected` (its expectation is reversed by decision 2).

## Outcome

**Suite:** 289 passed, exit status 0 (86 command tests); architecture guards 9 passed.

**Real CLI** (observations in the session scratchpad, not the repository log):
- a decision with `type: mapping` + `entries: [{key: id, …, value: D-FAKE}]` renders as `### D-1 (invariant)` with its clause and authority, exit 0;
- `PYTHONIOENCODING=ascii:replace`, `ascii:backslashreplace` and `ascii:ignore` with "Größe ≤ 5": exit 2, the message "cannot be represented exactly … set PYTHONIOENCODING=utf-8", nothing recorded;
- `utf-8:replace`: exit 0, and the text arrives unchanged.

**Recorded mutation run.** Control (unmutated; `test_cli_briefing.py`, `test_briefing.py`, `test_architecture.py`; scratch copy): **196 passed**. A first attempt had a failing control (the pilot file was missing from the scratch copy); its results were discarded, not counted. Final run, **6/6 killed:**

| # | Change | Result |
|---|---|---|
| Z1 | top-level keys: subset instead of exact | killed (2) |
| Z2 | entries well-formedness check removed | killed (2) |
| Z3 | entry keys: subset instead of exact | killed (1) |
| Z4 | `type == "mapping"` check removed | killed (1); **survived the first run** → regression test added at GREEN |
| Z7 | entry `Mapping` check removed (a list `[key, key_type, value]` has the same key set → crash) | killed (1); **survived the first run** → regression test added at GREEN |
| Z6 | LF-2 reverted (stream error mode used) | killed (4) |

**Z5** (an `isinstance(key_type, str)` check) survived and was found to add nothing: without it a numeric `key_type` only changes a label. The check was **removed** from the code instead of being kept untested. It was not part of the stated decision.

**Deviations (disclosed):**
- **Tests added at GREEN:** the two tests for Z4 and Z7 test behaviour that was already correct at GREEN, so they are regression tests, not RED-first.
- **The RED commit message says "277 + 4 passed".** The correct figure is **280 passed**, 7 xfailed (277 − 1 removed + 4). Measured after the commit.

**Residual risks:**
- **R-94a:** a package mapping of exactly the described shape is indistinguishable from a description, in the JSON and in the view. This predates EKS-93. *Narrowed after review:* it holds for well-formed exact shapes, and only for gaps, conflicts and by-reference items; the domain refuses such shapes in critical items, provenance and extracts.
- **R-94c (MF-1):** an exact shape with `key_type: str` and a list or mapping key crashes the Markdown view (exit 3). JSON is unaffected. This predates EKS-94 → EKS-95.
- **R-94d (MF-2):** shapes the encoder never emits (duplicate str keys, a non-str `key_type`) are still accepted, so a duplicate `id` can display the later value → EKS-95.
- **MF-3 (nit):** an unknown codec in `PYTHONIOENCODING` makes the interpreter exit 1 before EKS runs.
- **R-94b:** callers whose stdout is not UTF-8 now get exit 2 even with a lossy mode chosen deliberately. This is intended (exact or nothing).
- **Still recorded, not in scope:** R-93f (LF-3, exit 120 when stderr shares the failed sink); R-93g (LF-4, display-view coverage for provenance, gaps and by-reference items); LF-5 (guide "only").

## Purpose
The Markdown view must never show a critical item under an identity or content that the JSON does not carry.

## Scope (only if authorised; test-first)
- **LF-1:** `_view` and `_non_text_keys` accept only a well-formed described mapping: keys exactly `{type, entries}`, with every entry a mapping that has `key`, `key_type` and `value`. Regression tests with a spoofing decision item and a spoofing gap.
- **Optional, the Principal's choice:**
  - LF-2: accept only the `strict` error mode, or document that a non-strict mode can alter the delivered text and the JSON.
  - LF-3: guard stderr on the failure path.
  - LF-4: tests for provenance, gap and by-reference items with non-string keys.
  - LF-5: guide wording.

## Non-goals
No EKS-84 … EKS-87. No domain or application change. No new dependency.

## Acceptance criteria
- The spoof cases render the true id and clause.
- RED, then GREEN.
- A recorded mutation run.
- An independent review.
