# EKS-91 — EKS-83 review follow-up: no silent data loss in output, no tracebacks for bad input

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-83, `docs/eks/architecture/brainstorming/20261128-0300-eks-83-independent-review.md` (ACCEPT WITH CHANGES; HF-1 and HF-2 MAJOR) · **Class:** S3 slice follow-up
**Status:** **DONE** 2026-11-28. Independent review (commission §9): **ACCEPT WITH CHANGES, one MAJOR (JF-1)**. Stopped and reported per §9; follow-up EKS-92 not authorised. **EKS-84 … EKS-87 remain NOT AUTHORISED.**
- *Superseded:* PLANNED, not authorised; IN PROGRESS (authorised 2026-11-28).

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

## Result (2026-11-28)

**Baseline:** `77a8c283c`; EKS files clean.

**Commits:**
- RED `ac448b60f`: 14 strict-xfail defect tests, plus 3 regression tests; 230 passed, 14 xfailed.
- GREEN `82b478fd8`:
  - `adapters/briefing_output.py`, `adapters/package_files.py`, `adapters/briefing_cli.py`;
  - `tests/test_cli_briefing.py`;
  - guides `00_index.md` and `02_cli_and_observation.md`;
  - **244 passed**; architecture guards 9 passed.
- Records: this commit.

**Disposition:**

| Finding | Disposition |
|---|---|
| **HF-1** silent data loss | **fixed:** sets become `{type: set, items: sorted}`; mappings with any non-string key become `{type: mapping, entries: [{key, key_type, value}]}` in source order; string-keyed mappings are unchanged. Tests: set, `1`/`"1"`/`null` keys, a direct adapter test |
| **HF-2** invalid YAML timestamps | **fixed at both boundaries:** `ValueError` from `safe_load` becomes `SourceError` in `read_package_file` and the schema loader, i.e. a **recorded** `SOURCE_UNAVAILABLE` refusal (exit 1). **Also:** unexpected exceptions exit **3** (`internal error` plus traceback, no observation), never the refusal code |
| **HF-3** non-UTF-8 arguments | **fixed:** usage error (exit 2), no traceback, no log file. Also, the log line is now encoded before the file is opened (defensive) |
| **HF-4** recorded request values | **pinned:** paths, refs and contexts asserted by value. The review's P1 and P2 are killed (M6, M7) |
| **HF-5** raw absolute paths | **fixed:** recorded paths and package sources are repository-relative; outside paths become `outside-repository:<sha256[:16]>`. The admin guide is aligned. The EKS-83 test that asserted the raw path was updated to the corrected behaviour |
| **HF-9** broad RecursionError catch | **fixed:** "too deeply nested" (exit 2) only around loading and the use case; elsewhere a RecursionError is an internal error (exit 3) |
| **HF-10** guide claim | **fixed:** the index states that briefings and refusals are recorded, and that exits 2 and 3 are not |
| HF-6, HF-7, HF-8 | **excluded** by the commission; untouched |

**RED correction (disclosed):** the HF-1 collision test first used `true` as a third key. In Python `True == 1`, so **PyYAML's `safe_load` itself merges `1:` and `true:`** before any adapter sees them. That loss is outside the adapter's reach (**residual R-91a**, documented in guide 02 Pitfalls). The test now uses `null`, and its strict-xfail RED status was unchanged by the correction.

**Recorded mutation run** (scratch copy with the guide; `test_cli_briefing.py`, `test_briefing.py` and `test_architecture.py`; targeted, not exhaustive):

| Mutant | File | Exact change (before → after) | Result |
|---|---|---|---|
| CONTROL | — | none | **151 passed** |
| M1 set contents discarded | `briefing_output.py` | set branch `return {"type": "set", "items": sorted(...)}` → `return {"type": "set"}` | killed (2) |
| M2 colliding keys overwritten | `briefing_output.py` | `if all(isinstance(k, str) for k in value):` → `if True:` | killed (2) |
| M3 invalid package timestamp uncaught | `package_files.py` | `except ValueError as exc:` (read_package_file) → `except KeyError as exc:` | killed (1) |
| M4 invalid schema timestamp uncaught | `package_files.py` | `except (OSError, yaml.YAMLError, ValueError)` → `except (OSError, yaml.YAMLError, UnicodeDecodeError)` | killed (1) |
| M5 non-UTF-8 not rejected | `briefing_cli.py` | `if bad:` → `if False:` | killed (4) |
| M6 observation paths omitted | `briefing_cli.py` | `"paths": [_observed_path(p, repo_root) for p in request.paths],` → `"paths": [],` | killed (2) |
| M7 observation refs omitted | `briefing_cli.py` | `"refs": list(request.refs),` → `"refs": [],` | killed (1) |
| M8 outside path recorded raw | `briefing_cli.py` | `return "outside-repository:" + …` → `return raw` | killed (1) |
| M9 RecursionError catch broadened | `briefing_cli.py` | an outer `except RecursionError: … return 2` inserted before `except Exception:` | killed (1) |
| M10 unexpected error as refusal | `briefing_cli.py` | `return 3` → `return 1` | killed (2) |
| M11 guide claim not corrected | `00_index.md` | "Every **briefing and refusal** is recorded" → "every call is recorded" | killed (1) |

**Architecture impact:**
- Adapters only; domain and application unchanged; no new dependency (stdlib `traceback`).
- **One top-level `except Exception`** in the CLI: it reports (message plus traceback) and gives exit 3. It does not swallow, and it is justified by the commission's "operational errors must not be misrepresented as refusals".
- **Exit code 3 is new** and documented.

**Documentation:** guide 02 (design decisions, observation fields, testing, pitfalls including R-91a, administrator failure-signal table) and the index status line. **No `package.json` change.**

**Residual risks:**
- R-91a: PyYAML merges `1`/`true`/`1.0` keys;
- HF-6, HF-7, HF-8 open (excluded);
- the domain's request-echo `str(k)` (EF-5) is unreachable through the CLI;
- targeted mutation only;
- **independent review pending.**

## Independent review (2026-11-28, commission §9)

`docs/eks/architecture/brainstorming/20261128-0400-eks-91-independent-review.md`: **ACCEPT WITH CHANGES** (fresh-context subagent, not human).

**HF-1 … HF-10 all verified;** the recorded mutants reproduced; RED genuine; the RED correction legitimate.

**JF-1 (MAJOR, reproduced by the author):** a lone surrogate from a YAML escape in package or schema **content** gives a traceback with **exit 1**. In one variant an observation of a **briefing never delivered** is appended. This story's claim "an unexpected failure is never the refusal code 1" **does not hold for content surrogates**.

**Minor:** JF-2 (relative paths with `..` recorded raw), JF-3 (Markdown exit 3 on non-list gaps), JF-4 (HF-3 options untested).

**Wording correction:** the RED correction landed **in** the GREEN commit `82b478fd8`, not before it.

**Per §9: stopped; no further corrective slice started.** The findings are recorded as EKS-92 (not authorised).
