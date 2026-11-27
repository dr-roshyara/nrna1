# EKS-83 independent review (S3.2: the `briefing` command and observation)

| Field | Value |
|---|---|
| **Kind** | Review report. Advisory; **decides nothing** |
| **Requested by** | the Principal: "ask a subagent for independent review of EKS-83" |
| **Reviewer** | a fresh-context subagent (general-purpose), read-only. Every CLI run wrote to a /tmp observation file; the repository's `briefing.jsonl` was not touched. It had the story, the commits, the code, the guide and the commission's criteria; **not** the author's conclusions. **Same model family as the author; not a human; not independent verification** |
| **Reviewed at** | RED `c96e117d0`, GREEN `ac3e858f0`, records `2b1766020`. Suite **227 passed**; control 134 (matches the story); guards 9 |
| **Author's check** | HF-1 and HF-2 were reproduced by the author with the real command (scratch files); HF-4 confirmed by inspection of the tests |

## 1. Verdict

**ACCEPT WITH CHANGES** (reviewer, advisory).

**What holds:**
- The CLI is a real adapter: no resolution logic, and domain and application untouched.
- The observation ordering and the claim boundary work as stated.
- All six recorded mutants that were re-run reproduced exactly.
- The guide's commands run as written.

**Gaps against the commission's own wording:**
- **HF-1:** the new output adapter **silently loses package data**.
- **HF-2:** some expected bad input still gives a **traceback with exit 1**, the refusal code.
- **HF-4:** the observation's request paths and refs are untested.

**None fails open:** no briefing is ever wrongly delivered. So no BLOCKER.

## 2. Per-finding verification

| Finding | Claim | Result |
|---|---|---|
| GF-1, GF-2 | pinned | **true**; both passed at RED (verified on a `c96e117d0` archive) |
| GF-3 | whole output strict | **true for floats**; other data loss under HF-1 |
| NF-9 | dates described | **true** (tz offsets kept); an *invalid* date crashes (HF-2) |
| NF-12 | tested | **true** |
| EF-5 | unreachable via the CLI | **true for the request echo**; but the new output adapter reintroduces `str(k)` collisions for **package data**, which is reachable (HF-1) |
| EF-8 | controlled | **true.** PyYAML itself raises `RecursionError` (from about 600 levels); a self-referential anchor raises it in `_copy`. Exit 2, stderr only, no observation |
| §6 (a) | id and commit | **true**; `head_commit` uses `--repo-root`; `unknown` outside git |
| §6 (b) | deferred to EKS-85 | **true** |
| §6 (c) | lists | **true** |

**The author's five decisions:**
- **Sound, and the author was entitled to make them:**
  1. deferring "sources opened";
  2. no default package;
  3. the task text as a hash;
  4. the observation written before output;
  5. exit codes 0/1/2.
- **Caveats:**
  - for decision 3, other raw strings remain (HF-5);
  - for decision 4, a stdout failure after the record (HF-6);
  - for decision 5, Python's default exit code for an uncaught exception is 1, the same as a refusal (HF-2, HF-3).

## 3. New findings

| ID | Severity | Label | Location | Finding | Minimal fix |
|---|---|---|---|---|---|
| **HF-1** | **MAJOR** | [VERIFIED, reproduced] | `adapters/briefing_output.py` `to_strict_json_value` | **Package data is lost silently**, against the adapter's own docstring:<br>• **key collisions:** `{1: int-one, "1": str-one}` becomes `{"1": "str-one"}`, so `int-one` is lost; also `True`/`"True"`, `None`/`"None"`, and dates against strings;<br>• **YAML `!!set`:** `{"type": "set"}` with the **contents dropped** (the domain `_echo` already describes set items).<br>Author's reproduction with the real command: `extra: {'1': 'str-one'}`, `tags: {'type': 'set'}`, exit 0 | describe sets with sorted items (as `_echo` does); on a key collision or any non-string key, describe the mapping (e.g. a list of `{key, value}` with typed keys) or fail closed. Test each |
| **HF-2** | **MAJOR** | [VERIFIED, reproduced] | `adapters/package_files.py` (EKS-82 code), reached through the new CLI | **An invalid YAML timestamp** (`recorded_on: 2026-13-45` in a package, or `2026-02-30` in the schema) raises `ValueError`, not `YAMLError`. Result: an uncaught traceback, **exit 1 (read as a refusal)**, empty stdout, no observation. This breaks "no uncontrolled traceback for expected failures" and "stable exit codes". Author's reproduction: exit 1, 0 bytes stdout, `ValueError: month must be in 1..12` | catch `ValueError` around `yaml.safe_load` and turn it into `SourceError` (a `SOURCE_UNAVAILABLE` refusal, with observation). Optionally map unexpected exceptions in the CLI to exit 2 |
| HF-3 | MINOR | [VERIFIED] | `briefing_cli.py` (task hashing, observation write) | A non-UTF-8 argument (`--task $'\xff'`, `--path …$'\xff'…`) becomes a surrogate, causing `UnicodeEncodeError` with **exit 1** and a traceback. The `--path` case leaves a **zero-byte log file** | reject surrogates while building the request (usage error, exit 2) |
| **HF-4** | MINOR | [VERIFIED] | `tests/test_cli_briefing.py` | `request.paths` and `request.refs` in the observation are never asserted by value; mutants replacing them with `[]` survive (P1, P2). The commission requires the request in the record | assert the values |
| HF-5 | MINOR | [VERIFIED] | `briefing_cli.py` | `package_sources`, and absolute `--path` values outside the repository, are recorded raw. Home paths on this machine contain the user's account name, so the admin guide's "no personal data" is not strictly true | make in-repo package paths repository-relative; hash or mark outside paths |
| HF-6 | MINOR | [VERIFIED] | `briefing_cli.py` (stdout write after the record) | If stdout fails after the record (`>/dev/full`, a broken pipe), there is a record with `outcome: briefing` and `delivered: […]` but nothing was delivered (exit 120). The guide defines `delivered` as "what the briefing contained", so this is a wording risk | document it, or rename the field to `contained` |
| HF-7 | MINOR | [INFERRED] | observation provenance | `head_commit` is HEAD, but packages are read from the working tree; no content hash and no dirty-tree flag. So "same commit gives same output" cannot be shown from the record | add a sha256 per package source |
| HF-8 | NIT | [VERIFIED] | Markdown | "Conflicts (1)" followed by "- (none)" when the entries are plain strings (non-mappings are filtered); the same for gaps | render non-mapping entries |
| HF-9 | NIT | [VERIFIED] | `briefing_cli.py` | `except RecursionError` wraps rendering too, so a recursion bug in rendering would be reported as "input too deeply nested" | narrow it to the load and use-case calls |
| HF-10 | NIT | [VERIFIED] | RED; `00_index.md` | RED was genuine but uniform: all 24 tests failed on the fixture `ImportError`. `test_missing_required_source…` would pass against the old code if the fixture did not block it (an unknown subcommand also gives exit 2). `00_index.md` says "every call is recorded", but usage and boundary errors are deliberately not recorded | reword the index; optionally strengthen that test |

**Concurrency** [INFERRED]: each line is a single write in append mode, typically about 600 bytes, so it is atomic in practice. A very large refusal could be split across syscalls. Report only.

## 4. Mutation evidence

**Recorded mutants re-run, exactly** (control 134): C1 (6), C3 (1), C4 (1), C5 (7), C7 (1), O2 (1). **All match.**

**Reviewer probes:**

| Probe | Change | Result |
|---|---|---|
| P1 | observation `paths` → `[]` | **survived** (HF-4) |
| P2 | observation `refs` → `[]` | **survived** (HF-4) |
| P3 | `-inf` labelled `inf` in the output adapter | **survived** (no `-inf` package test) |
| P4 | bytes description without `length` | **survived** (no bytes test) |
| P5 | `git -C repo_root` removed | **survived** (stubbed in tests) |
| P6 | append mode → write mode | killed |
| P7 | absolute path not made relative | killed |

## 5. Checked and sound (reviewer)

- **No logic in the CLI:** no resolution, reference or package logic.
- **Unchanged files:** `git diff 8df23e497 2b1766020` shows no change to `domain/`, `application/`, `package_files.py`, `repository_paths.py` or `.claude/CLAUDE.md`.
- **Guards and dependencies:** the product-independence guard passes; stdlib only.
- **Behaviour:**
  - output is deterministic;
  - record keys are sorted;
  - one record per invocation (briefing, refusal, source refusal);
  - `agent_use` is always "not observed".
- **Inputs:**
  - Windows paths, `""`, `../x`, `/` and `//etc` are refused as `INVALID_PATH`;
  - `--repo-root /nonexistent` gives `head_commit: unknown`;
  - an unreadable schema gives a recorded `SOURCE_UNAVAILABLE` refusal (correct);
  - a second `--observations` overrides the first (argparse: last one wins).
- **Status claim:** "callable, not integrated" holds; nothing in `.claude` or hooks references `eks:briefing`.
- **Guide:** its fields, exit codes and messages match the code.

## 6. Not verified

- concurrent appends under contention;
- Windows and other filesystems;
- 5 of the 11 recorded mutants (C2, C6, O1, O3, O4) not re-run.

## 7. Recommendation (author, advisory)

**EKS-83 stands as delivered**, with its claims qualified:
- "silently describes" does not hold for key collisions and sets (HF-1);
- "no uncontrolled traceback" does not hold for invalid dates and non-UTF-8 arguments (HF-2, HF-3).

**These two MAJOR findings should be fixed before EKS-85 instructs agents to rely on the command:**
- **HF-1:** an agent would receive package data with entries silently missing;
- **HF-2:** an agent would read a crash as a refusal.

They are collected, with HF-3, HF-4, HF-5, HF-9 and the HF-10 wording, in **EKS-91** (created with this report, **not authorised**). HF-6, HF-7 and HF-8 are optional there.

`package_files.py` (HF-2) is EKS-82 adapter code. Fixing it there is a correction of the adapter boundary, not a domain change.

**Recommended order:** EKS-91, then the Principal chooses between EKS-84, EKS-85 and the LCOM4 decision.
