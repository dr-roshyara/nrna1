# EKS-91 independent review (the EKS-83 review follow-up)

| Field | Value |
|---|---|
| **Kind** | Review report, requested by the EKS-91 commission §9. Advisory; **decides nothing** |
| **Reviewer** | a fresh-context subagent (general-purpose), read-only. All CLI runs used /tmp observation files; the repository was not modified. **Same model family as the author; not a human; not independent verification** |
| **Reviewed at** | RED `ac448b60f`, GREEN `82b478fd8`, records `c56042b3a`. Suite **244 passed**; control 151 (matches the story) |
| **Author's check** | **JF-1 was reproduced by the author** with the real command (scratch files) |

## 1. Verdict

**ACCEPT WITH CHANGES** (reviewer, advisory). **One MAJOR finding (JF-1).**
- Every HF disposition holds against the real CLI.
- RED was genuine, and the RED correction (`true` to `null`) is legitimate and accurately disclosed.
- The recorded mutants re-run reproduce exactly.

**Per the EKS-91 commission §9, a MAJOR finding means: stop and report.** No further corrective slice was started. The finding is recorded as **EKS-92** (planned, **not authorised**).

## 2. Per-finding verification

| HF | Claimed | Verified | Evidence |
|---|---|---|---|
| HF-1 | sets with items; typed entries for non-string keys | **yes** | sets, `1`/`"1"`/`null`, nested mappings, date keys, big-integer keys and `!!set {1, "1"}` are all correct |
| HF-2 | invalid values become a recorded `SOURCE_UNAVAILABLE` | **yes** | package `2026-13-45` and schema `2026-02-30` give exit 1 with one observation. `!!float abc`, `!!int abc`, hour 25 and a +99:00 offset are covered by the same branch. Unhashable keys, bad merge keys, non-ASCII `!!binary` and a set of sets surface as YAML errors and are also refused cleanly. No `TypeError` escapes |
| HF-3 | non-UTF-8 argv gives exit 2, no traceback, no log file | **yes for argv** (all seven options) | surrogates in **file content** are not covered (JF-1) |
| HF-4 | asserted by value | **yes** | |
| HF-5 | in-repo relative; absolute outside masked | **partly** | relative escapes are recorded raw (JF-2) |
| HF-9 | narrowed | **yes** | |
| HF-10 | corrected | **yes** | |

**The author's decisions:**
1. **Typed entries:** sound, the smallest faithful option. Side effect: `!!omap` and `!!pairs` lose their type tag (JF-5, nit).
2. **Exit 3 via one top-level `except Exception`:** acceptable.
   - It prints the traceback, so nothing is swallowed.
   - `KeyboardInterrupt` and `SystemExit` pass through.
   - But it is **not applied consistently**: the observation write catches only `OSError`, and the stdout write is outside the guard (JF-1).
   - Markdown mode can reach exit 3 on expected input (JF-3).
3. **Invalid YAML values as `SOURCE_UNAVAILABLE`:** right.

## 3. New findings

| ID | Severity | Label | Location | Finding | Minimal fix |
|---|---|---|---|---|---|
| **JF-1** | **MAJOR** | [VERIFIED, reproduced] | `briefing_cli.py` (observation write, stdout write); `package_files.py` (both loaders) | **A lone surrogate written as a YAML escape in package or schema content** (e.g. `note: "a\udcff"`) survives `safe_load`, unlike surrogates in argv, which HF-3 covers.<br>• **In an ordinary field:** the observation **is appended** (outcome `briefing`, a `delivered` list), then the stdout write raises `UnicodeEncodeError`: traceback, **exit 1**, nothing printed. **The log records a briefing that was never delivered**, and the exit code reads as a refusal.<br>• **In `knowledge_id`, a decision `id` or a schema context key:** the observation write raises `UnicodeEncodeError` (not `OSError`): traceback, exit 1, no file (encoding before opening works).<br>**Author's reproduction:** exit 1, 0 bytes stdout, 1 log line with `outcome: briefing`, `UnicodeEncodeError: … surrogates not allowed`.<br>This contradicts EKS-91's claim "an unexpected failure is never the refusal code 1" and the commission's "no traceback … with the refusal code" | in both loaders, reject loaded data containing lone surrogates as `SourceError` (consistent with decision 3); and/or encode the output inside the guarded block before the observation is written, mapping non-`OSError` write failures to exit 3. Test both the content and the key variants |
| JF-2 | MINOR | [VERIFIED] | `briefing_cli.py` `_observed_path`; guide 02; the module docstring | **Relative paths are recorded as given:**<br>• `../../home/someuser/x.php` is recorded raw;<br>• `--package ../outside/q.yaml` is recorded raw;<br>• with a working directory other than `--repo-root`, a relative package path is relative to the working directory, not the repository.<br>"No raw local filesystem locations" and "repository-relative" over-claim | mask relative paths containing `..`; resolve `--package` against the working directory before relativising; or narrow the documentation |
| JF-3 | MINOR | [VERIFIED] | `briefing_output.py` `render_markdown` | `--format markdown` with `gaps: 3` or `conflicts: 5` (not lists) gives **exit 3** (`TypeError: object of type 'int' has no len()`). JSON mode gives exit 0. Expected bad input is classified as a bug. Adjacent to the excluded HF-8, but distinct | treat non-list values in the Markdown view; or validate at load |
| JF-4 | MINOR | [VERIFIED] | HF-3 tests | only `--task`, `--path`, `--context` and `--ref` are tested. Removing the checks for `--schema`, `--observations` and `--repo-root` (N8), or for `--package` (N9), **survives** | add these options to the test parameters |
| JF-5 | NIT | [VERIFIED] | output adapter | `!!omap` and `!!pairs` become plain lists of pairs, so the type tag is lost (no data loss) | document it, or tag them |
| JF-6 | NIT | [VERIFIED] | guide 02 Pitfalls (R-91a) | "no adapter can recover it" is true only of the *output* adapter. The *reading* adapter could detect the `1`/`true`/`1.0` merges, and plain duplicate keys, with a `SafeLoader` subclass | reword, or a follow-up |
| JF-7 | NIT | [INFERRED] | `_observed_path` | "non-reversible marker" over-claims: an unsalted `sha256[:16]` of home paths can be attacked with a dictionary, and it is linkable across records. "Pseudonymous" is accurate | reword |
| JF-8 | — | [VERIFIED] | exit-3 test | does not assert that the traceback appears; mutant N6 (`print_exc` removed) survives | optional assertion |

## 4. Mutation evidence

**Recorded mutants re-run** (control 151): M1 (2), M2 (2), M4 (1), M5 (4), M8 (1), M10 (2). **All match the story.**

**Reviewer probes:**
- **Killed:**
  - N1: set items unsorted;
  - N2: `key_type` dropped;
  - N3: `str(k)` keys;
  - N4: in-repo absolute path recorded raw;
  - N5: inner RecursionError catch removed;
  - N7: package `ValueError` catch removed;
  - N10: `package_sources` not relativised.
- **Survived:**
  - N6: no traceback printed (JF-8);
  - N8: schema, observations and repo-root unchecked (JF-4);
  - N9: package unchecked (JF-4).

## 5. Checked and sound (reviewer)

- **Suite and guards:** 244 passed; guards pass.
- **Unchanged:** no change to `domain/`, `application/`, `package.json` or `.claude/CLAUDE.md`. No product names or `/home` paths in the code.
- **Scope:** only the three adapters, the test file and two guides were touched (the PBDIGIT files in the range are another session's `c13c5fefd`).
- **Behaviour:**
  - output is deterministic;
  - encoding before opening prevents empty or partial files;
  - guide 02's exit-3 and `SOURCE_UNAVAILABLE` rows match the behaviour;
  - the changed EKS-83 expectation still asserts an exact value (not weakened).
- **Wording nit:** the story says the RED correction landed "before GREEN"; it landed **in** the GREEN commit.

## 6. Not verified

- a non-UTF-8 stdout locale (`PYTHONIOENCODING=ascii`), which may be another JF-1 variant;
- concurrent appends;
- the full EKS-83 suite at the RED commit outside the reviewer's extract.

## 7. Author's recommendation (advisory; per commission §9, no corrective work was started)

- **EKS-91 stands as delivered for HF-1 … HF-10**, all verified.
- **JF-1 is a real MAJOR,** in the same class as HF-2: expected bad content gives a traceback and the refusal code. It is worse in one respect: **an observation recording a delivery that never happened.**
- **It should be fixed before EKS-85** makes agents rely on the command.
- The minimal fix is small: reject lone surrogates in loaded data as a source failure, and encode the output before the observation is written.
- Recorded as **EKS-92** (planned, not authorised), together with the minor findings JF-2, JF-3 and JF-4, and the documentation nits JF-6 and JF-7.
- **The decision is the Principal's.**
