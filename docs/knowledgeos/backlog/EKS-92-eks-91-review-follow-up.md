# EKS-92 — EKS-91 review follow-up: surrogates in package content, consistent failure classification

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-91, `docs/eks/architecture/brainstorming/20261128-0400-eks-91-independent-review.md` (ACCEPT WITH CHANGES; JF-1 MAJOR) · **Class:** S3 slice follow-up
**Status:** **DONE** 2026-11-28. Independent review (commission §9): **ACCEPT WITH CHANGES, KF-1 MAJOR** (plus KF-4 MAJOR, pre-existing). Stopped and reported; follow-up EKS-93 not authorised. **EKS-84 … EKS-87 remain NOT AUTHORISED.**
- *Superseded:* PLANNED, not authorised; IN PROGRESS (authorised 2026-11-28).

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

## Result (2026-11-28)

**Baseline:** `285d6b19d` (another session's commits since EKS-91); EKS files clean.

**Commits:**
- RED `bdce5ab81`: 15 strict-xfail defect tests, plus unmarked regression tests; 249 passed, 15 xfailed.
- GREEN `028675d73`:
  - `adapters/package_files.py`, `adapters/briefing_cli.py`, `adapters/briefing_output.py`;
  - `tests/test_cli_briefing.py`;
  - guides `00_index.md` and `02_cli_and_observation.md`;
  - **264 passed**; architecture guards 9 passed.
- Records: this commit.

**Disposition:**

| Finding | Disposition |
|---|---|
| **JF-1 (MAJOR)** | **fixed in two layers:**<br>• (a) both loaders reject lone surrogates (keys and values, recursively) as `SourceError`, i.e. a recorded `SOURCE_UNAVAILABLE` refusal;<br>• (b) an explicit delivery boundary: the output is encoded for the real stdout (failure → exit 2, nothing recorded), then `event: "prepared"` is recorded, then the output is written and flushed (failure → `event: "output_failed"` appended, exit 2).<br>Non-file failures while recording exit 3. Schema v2: `delivered` renamed `contained`. **Real CLI:** the JF-1 package gives a recorded `SOURCE_UNAVAILABLE` (exit 1); output to `/dev/full` gives exit 2 with the log `[prepared, output_failed]` |
| JF-2 | **fixed:** relative request paths containing `..` become `masked-relative:<sha16>`; relative `--package` paths are resolved against the working directory, then made repository-relative or `outside-repository:<sha16>` |
| JF-3 | **fixed:** the Markdown view shows a scalar `gaps` or `conflicts` as one entry; it also lists non-mapping entries instead of "(none)" |
| JF-4 | **covered:** UTF-8 tests for `--schema`, `--observations`, `--repo-root` and `--package`. They passed at RED (regression; no defect claimed) |
| JF-6 | **wording fixed:** R-91a (only the output adapter cannot recover; the reading adapter could detect it, not built) |
| JF-7 | **wording fixed:** "pseudonymous" in the code and guide |
| EKS-91 story wording ("before GREEN") | already corrected in the EKS-91 review commit `52b8a5f1f`; verified |
| JF-8 | **included** as supporting JF-1: the exit-3 tests assert the traceback |
| JF-5 | **excluded** (commission) |

**Recorded mutation run** (scratch copy with the guide; `test_cli_briefing.py`, `test_briefing.py` and `test_architecture.py`; targeted, not exhaustive):

| Mutant | File | Exact change (before → after) | Result |
|---|---|---|---|
| CONTROL | — | none | **171 passed** |
| X1 | `package_files.py` | `_reject_lone_surrogates(data, str(p))` + `return data` → `return data` | killed (3) |
| X2 | `package_files.py` | the schema `_reject_lone_surrogates(...)` line removed | killed (1) |
| X3 | `package_files.py` | `any(_has_lone_surrogate(k) or _has_lone_surrogate(v) for k, v in value.items())` → `any(_has_lone_surrogate(v) for v in value.values())` | killed (1) |
| X4 | `briefing_cli.py` | `output.encode(encoding)` → `output.encode("utf-8")` | killed (1) |
| X5 | `briefing_cli.py` | the `_record_output_failed(...)` call removed | killed (1) |
| X6 | `briefing_cli.py` | non-file log failure `return _internal_error()` → `return 2` | killed (1) |
| X7 | `briefing_cli.py` | `return _pseudonym("masked-relative", raw) if ".." in raw.split("/") else raw` → `return raw` | killed (1) |
| X8 | `briefing_cli.py` | `absolute = raw if raw.startswith("/") else os.path.join(os.getcwd(), raw)` → `absolute = raw` | killed (1) |
| X9 | `briefing_output.py` | `_entries` body → `return value` | killed (3) |
| X10 | `briefing_cli.py` | `"event": "prepared",` → `"event": "delivered",` | killed (6) |
| X11 | `briefing_cli.py` | `contained={"critical"` → `delivered={"critical"` | killed (1) |

**Architecture impact:**
- Adapters only; domain and application unchanged; no new dependency (stdlib `os`).
- The observation schema moves to **v2** (no repository log existed, so nothing is migrated).
- `_append_line` now takes pre-encoded bytes.

**Remaining risks:**
- **Not transactional:** a disk filling between "prepared" and "output_failed" leaves "prepared" alone (stated on stderr and in the guide).
- **Downstream receipt is never observable.**
- **The pseudonymous markers can be matched by guessing.**
- R-91a, JF-5, HF-6 … HF-8 remain.
- The mutation run is a targeted sample.

## Independent review (2026-11-28, commission §9)

`docs/eks/architecture/brainstorming/20261128-0500-eks-92-independent-review.md`: **ACCEPT WITH CHANGES** (fresh-context subagent, not human).

**Verified:** JF-1 (a)/(c), JF-2, JF-4, JF-6, JF-7, JF-8; RED genuine; the `prepared`/`contained` meanings truthful; the recorded mutants reproduced.

**Correction of this story's evidence (KF-1, reproduced by the author):**
- "output to `/dev/full` gives exit 2" holds only for a **large** output, which fails in `write`.
- A **small** output (e.g. a refusal) is buffered: `flush()` fails and is recorded as `output_failed`, then the interpreter's shutdown flush fails again, giving **exit 120** ("Exception ignored").
- The log is truthful in both cases; **the exit code is not the documented 2**.

**KF-2 (reproduced):** a closed stdout gives `AttributeError`, a traceback and **exit 1**, with the log holding `prepared` and no `output_failed`.

**KF-3:** the guide's "proven by the absence of `output_failed`" over-claims.

**KF-4 (MAJOR, pre-existing since EKS-91):** the Markdown view drops content of described mappings, including a critical extract, silently.

**Per §9: stopped; no corrective slice started.** Recorded as EKS-93 (not authorised).
