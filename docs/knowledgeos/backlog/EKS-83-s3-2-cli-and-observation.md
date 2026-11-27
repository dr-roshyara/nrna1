# EKS-83 — S3.2: briefing CLI and observation record

**Raised:** 2026-11-27 · **Source:** S3 draft commission `docs/eks/architecture/brainstorming/20261127-2300-eks-s3-commission-draft.md` (approved with conditions); DEC-1 §7, §10–§12, §14; S2 acceptance (EKS-80, `0f3d8ff48`) · **Class:** S3 slice
**Authorised by:** the Principal's commission "Principal DDD Architect Commission — EKS S3" (2026-11-27), decisions D-S3-1 … D-S3-6. The Principal's words: "I accept the recommendations written in the document".
**Status:** **DONE** 2026-11-28. Awaiting Principal review. **EKS-84, EKS-85, EKS-86 and EKS-87 remain NOT AUTHORISED and unchanged in code.**
- *Superseded:* PLANNED, not authorised; IN PROGRESS (authorised 2026-11-28, including GF-1 and GF-2).

**Risk tier (`npm run engineering-path:classify`): R2 (plan required, EP-01)**, because of `package.json` (a configuration manifest).
- `adapters/{cli,briefing_cli,briefing_output}.py` and the tests are R1; `developer_guide/eks_briefing/02_cli_and_observation.md` is R0.
- **The EP-01 plan is the Principal's commission** (scope, RED/GREEN, acceptance, exclusions, stop condition).

**Design decisions stated at RED:**
1. **Review §6 (b), "which sources the agent opened", is NOT built here; it is deferred to EKS-85.** Nothing in EKS-83 can *observe* an agent opening a source, and a self-report command would record a claim, not an observation (the Principal's caution). Every record carries `"agent_use": "not observed"`.
2. **The npm script does not hard-wire the Membership pilot as a package.** That would present a non-authoritative fixture (D-S3-3) as the product's package while Q1 is open. The script supplies `--schema` and `--observations`; packages are passed with `--package`.
3. **Task text in the observation is stored as SHA-256 and length only** (the story's stop condition: no personal data). The briefing output still echoes the request.
4. **Failures:**
   - usage or boundary errors (exit 2) write no observation;
   - an unwritable observation file fails the invocation (exit 2, no briefing printed), so there is never an unrecorded success;
   - each record is one complete line.
5. **Exit codes follow the existing CLI convention:** 0 briefing · 1 refusal · 2 usage or boundary error.
6. **Strict JSON for the whole output** (GF-3, NF-9): non-finite floats become `{type: float, value}`; dates and datetimes become `{type: date|datetime, value: ISO}`. This is done in the output adapter; the domain is unchanged.

## Purpose
Make the briefing callable, and record every request as evaluation evidence.

## Scope
- CLI adapter (an npm script, e.g. `eks:briefing`) with JSON and Markdown output and defined exit codes; a refusal gives a non-zero exit with candidates.
- One JSONL observation per request: request, resolution, refusal or briefing ID, commit.

## Non-goals
- No hook.
- No L1 change.
- An observation is not evidence of effectiveness.

## Dependencies
- EKS-82.

## Acceptance criteria
- Exit codes and outputs are tested.
- Each call writes exactly one observation line.
- Refusal output names the ambiguity and the candidates.

## Verification and evidence
- Adapter tests (RED → GREEN).

## Stop conditions
- Observation would capture personal data. It must hold no personal data; anonymity invariants apply.

## Documentation
- `developer_guide/eks_briefing/02_cli_and_observation.md`.
- Administrator note for the npm script and the observation file location.

## Rollback or disable
- Remove the npm script. The observation file is append-only and can be ignored.

## Architectural constraints (all S3 slices; D-S3 §6)
- **Python** for new EKS code. **Reuse** the existing structure at `scripts/knowledgeos/governance/engineering_path/`: domain and application without I/O, adapters for I/O, guard tests. No competing structure.
- **Test-first:** RED tests are committed as strict `xfail` (the EKS-75 convention), then GREEN. An expected failure is never reported as validation.
- **Behaviour:**
  - deterministic: the same input at the same commit gives the same output;
  - inspectable: the output names its sources and commit;
  - safe failure: fail closed, never a partial briefing presented as complete.
- **No new registry.** Reuse `docs/knowledge/schema/bounded-contexts.yaml`, the package-manifest form, the classifier and the observation JSONL format.
- **The Membership pilot (rev 3.5) is a non-authoritative test fixture only** (D-S3-3). Its limitations, selected population, hypothetical assumptions and residuals stay visible wherever it is used.
- **K-1:** dual reading (D-S3-2). Never resolved by assumption.
- **LCOM4 implementations are unchanged during S3.0–S3.4** (D-S3-4).
- **`.claude/CLAUDE.md` is unchanged** until S3.4 is separately authorised (D-S3-5). L2 and L3 are not authorised.
- **Documentation:** developer guide `developer_guide/eks_briefing/NN_*.md` for each implementation slice; administrator instructions whenever hooks, settings, scripts or operational configuration change.

## Requirements carried from the S3.1 review §6 (2026-11-27). Planning only; EKS-83 is not authorised

- **(a)** The observation needs a **briefing ID** and the **HEAD commit** (the briefing currently carries only the package's `reviewed_at_commit`), plus the package file path(s): "the output names its sources and commit".
- **(b)** Capture **which items or sources the agent opened** (source reading versus extract consumption; S3.0 §2), so that S3.6 can tell them apart.
- **(c)** The CLI builds `ScopeRequest`s. Malformed input is already refused as `INVALID_REQUEST` (EKS-88); the CLI must pass lists, never bare strings.
- **Output-shape note:** since EKS-88, refusal candidates are `{context, scope}` objects.

## Notes from the EKS-88 review (2026-11-28). Planning only; not authorised

- **NF-9:** the briefing carries every raw value. Unquoted YAML dates or timestamps arrive as date objects, so the CLI's JSON serialisation must handle them, or the package must quote them.
- **NF-12:** the output's `package` section is the raw package record. The context is at `package.scope.context` (and at the top-level `context`); there is no `package.context`.

## Notes from the EKS-89 review (2026-11-28). Planning only; not authorised

- **EF-5:** the request echo describes mappings with `str(k)` keys, which can collide. Acceptable for a description; the CLI should not rely on the echo round-tripping.
- **EF-8:** self-referential or very deeply nested input raises `RecursionError` in `_echo` and `_copy`. The CLI builds requests from arguments, which cannot nest, so it is low risk; handle it at the CLI boundary if needed.

## Notes from the EKS-90 review (2026-11-28). Planning only; not authorised

- **GF-3:** non-finite floats inside **package data** (YAML `.nan` / `.inf`) reach `Briefing.to_dict()`, and strict JSON fails. Together with NF-9 (YAML dates), the output adapter must guarantee strict JSON for the **whole** briefing and refusal output, not only the request echo.
- **Proposed RED carry-overs** (subject to the Principal's authorisation of EKS-83):
  - GF-1: assert the float-echo `value` labels;
  - GF-2: assert the holder order in the multi-holder message.

## Result (2026-11-28)

**Baseline:** `8df23e497`; EKS files and `package.json` clean.

**Commits:**
- RED `c96e117d0`: 24 strict-xfail command tests, plus GF-1/GF-2 regression tests; 203 passed, 24 xfailed.
- GREEN `ac3e858f0`:
  - `adapters/briefing_cli.py` (new), `adapters/briefing_output.py` (new), `adapters/cli.py` (registration);
  - `tests/test_cli_briefing.py` (marker removed);
  - `package.json` (`eks:briefing`, one line);
  - guide `02_cli_and_observation.md` and `00_index.md`;
  - **227 passed**; architecture guards 9 passed.
- Records: this commit.

**Findings:**

| Finding | Disposition |
|---|---|
| GF-1 float-echo labels | **pinned:** `test_non_finite_float_echo_labels_are_exact` (nan, inf, -inf exact) |
| GF-2 holder order | **pinned:** `test_multi_holder_message_names_holders_in_sorted_order` (`"D-3 held by alphabet, beta, not by 'alpha'"`) |
| GF-3 non-finite floats in package data | **fixed in the output adapter:** described; the whole output passes strict JSON |
| NF-9 YAML dates | **fixed:** `{type: date / datetime, value: ISO}`. Source content is not reinterpreted |
| NF-12 context location | **tested:** `result.context == result.package.scope.context` |
| EF-5 mapping-echo collisions | **unreachable through the CLI:** requests are always lists of text (tested). The echo is not relied on to round-trip |
| EF-8 pathological nesting | **controlled:** exit 2, a stderr message, no traceback, no observation (tested with 20 000-deep YAML) |
| Review §6 (a) briefing ID and HEAD commit | **delivered** (envelope and observation) |
| Review §6 (b) sources opened by the agent | **NOT built; deferred to EKS-85.** It is not observable here; `agent_use: "not observed"` |
| Review §6 (c) lists, never bare strings | **delivered and tested** |

**End-to-end** (the real npm script, a scratch observation file):
- the pilot passed explicitly with an absolute Membership path and `--ref D-160` gives exit 0, `briefing membership`, 16 critical items, `K-1 UNRESOLVED`;
- `app/Models/Member.php` gives a Markdown refusal `UNRESOLVED_PATH`, exit 1;
- one observation line per call.

**Recorded mutation run** (scratch copy; `test_cli_briefing.py`, `test_briefing.py` and `test_architecture.py`; targeted, not exhaustive):

| Mutant | File | Exact change (before → after) | Result |
|---|---|---|---|
| CONTROL | — | none | **134 passed** |
| C1 | `briefing_cli.py` | `_append_line(args.observations, record)` → `pass` | killed (6) |
| C2 | `briefing_cli.py` | `sys.stdout.write(output)` inserted before the observation `try:` | killed (13) |
| C3 | `briefing_cli.py` | `AGENT_USE = "not observed"` → `AGENT_USE = "observed"` | killed (1) |
| C4 | `briefing_cli.py` | `"task_text_length": len(text),` → `… len(text), "task_text": text,` | killed (1) |
| C5 | `briefing_cli.py` | `return 1 if isinstance(result, Refusal) else 0` → `return 0` | killed (7) |
| C6 | `briefing_cli.py` | relative path `return raw` → `return posixpath.normpath(raw)` | killed (1) |
| C7 | `briefing_cli.py` | `except RecursionError:` → `except ZeroDivisionError:` | killed (1) |
| O1 | `briefing_output.py` | `if value != value:` (NaN branch) → `if False:` | killed (12) |
| O2 | `briefing_output.py` | `return {"type": "date", "value": value.isoformat()}` → `return value.isoformat()` | killed (1) |
| O3 | `briefing_output.py` | the datetime check moved after the date check | killed (1) |
| O4 | `briefing_output.py` | Markdown notices list removed | killed (1) |

**Architecture impact:**
- Adapters only: two new adapter modules, one registration.
- Domain and application unchanged. No new dependency (stdlib `uuid`, `hashlib`, `subprocess`, `datetime` in adapters; PyYAML as before).
- No product name or location in EKS code (guard passes); the schema and log locations live in `package.json`.

**Documentation:** `developer_guide/eks_briefing/02_cli_and_observation.md` (new, with **administrator instructions**: npm script, log location and handling, change or disable, failure signals) and `00_index.md` (status "callable, not integrated").

**Residual risks:**
- **The observation log's version-control policy** (commit or exclude `briefing.jsonl`) is an administrator or Principal choice; not decided here.
- **`head_commit` is `unknown`** when git is unavailable.
- **No package is wired by default** (Q1 open), so a real agent call needs `--package` until a product package exists.
- **Agent use is not observed** (EKS-85/87).
- **The nits** NF-3, NF-5, NF-6 and EF-5 (inside the domain echo) remain.
- **Targeted mutation only;** this slice is not independently reviewed.

## Independent review (2026-11-28)

`docs/eks/architecture/brainstorming/20261128-0300-eks-83-independent-review.md`: **ACCEPT WITH CHANGES** (fresh-context subagent, not human). The architecture is sound; the recorded mutants reproduced.

**Claims corrected** (HF-1 and HF-2 reproduced by the author):
- "dates, NaN … described, **not converted silently**" does **not** hold for mapping-key collisions or YAML sets: data is lost (HF-1, MAJOR);
- "**no uncontrolled traceback** for expected failures" does **not** hold for invalid YAML dates (exit 1, read as a refusal; HF-2, MAJOR) or non-UTF-8 arguments (HF-3);
- "no personal data" is not strictly true for absolute paths (HF-5).

**Follow-up:** EKS-91 (not authorised). The story stays DONE as delivered, with these corrections.
