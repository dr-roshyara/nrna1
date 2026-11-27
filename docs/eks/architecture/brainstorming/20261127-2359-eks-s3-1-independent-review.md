# EKS S3.1 (EKS-82) independent review, with spot-checks of S3.0 (EKS-81) and the S3 stories

| Field | Value |
|---|---|
| **Kind** | Review report. Advisory; **decides nothing** |
| **Requested by** | the Principal, 2026-11-27: "ask a subagent for independent review of what you have done and then write the review report" |
| **Reviewer** | a fresh-context subagent (general-purpose), read-only. It was given the governing sources (DEC-1 §7–§8, S2 contract §2.2–§2.5, the S3 commission, the Principal's EKS-82 constraints) and **not** the author's conclusions. **Same model family as the author; not a human; not independent verification** |
| **Reviewed at** | HEAD `27ca1f058` (EKS-82 GREEN); RED `ee9bd7d02`. Suite: `142 passed` |
| **Author's check of the review** | the load-bearing findings were reproduced by the author on the real code before this report was written (§3) |
| **Labels** | [VERIFIED] · [INFERRED] · [UNKNOWN] |

## 1. Verdict

**ACCEPT WITH CHANGES** (reviewer, advisory).
- No blocker.
- The briefing core resolves scope correctly for every tested case. It is deterministic, its layering is sound in substance, and it is product-independent.
- **One MAJOR finding:** package content is silently dropped while the slice claims to carry it "unchanged".
- The rest are minor: escaping exceptions, test gaps, unrecorded story deviations.

## 2. Findings

| ID | Severity | Label | Location | Finding | Recommended fix |
|---|---|---|---|---|---|
| **RV-1** | **MAJOR** | [VERIFIED] | `domain/briefing.py` `parse_package`, `Briefing.to_dict` | **Package content is silently dropped.** The briefing omits these pilot top-level fields: `product`, `revision`, `owner`, `maintenance`, `critical_rule`, `comparison_basis`, `authoritative_sources`, `conflicts_note`, `gaps_note`. It also omits `scope.paths` and `scope.legacy_note`, and every item's `extract_note`. Effects:<br>• contract §2.3 element 1 (`product`) and element 10 (`owner`) are missing;<br>• `extract_note` holds the qualification "(markdown bold removed)" on "verbatim";<br>• `conflicts_note` qualifies the conflict list;<br>• the fixture's limitations do not stay visible (S3.0 §2; the EKS-82 constraints).<br>The commit message, the story Result and the guide claim "carried unchanged". That holds only for the listed subset, and no test checks for dropped content | carry every remaining field through unchanged, or keep an explicit omission list recorded as a deviation; add a test that every package key is carried or listed |
| RV-2 | MINOR | [VERIFIED] | `to_dict` | **Aliasing:** `to_dict()` returns the same mutable lists and dicts the `Package` holds, so mutating the output mutates the package and the loader's input. `frozen=True` is shallow | copy on parse or in `to_dict` |
| RV-3 | MINOR | [VERIFIED] | `adapters/package_files.py` | **A fail-closed hole:** a non-UTF-8 file raises `UnicodeDecodeError`, which escapes `read_package_file` and `context_map_loader` instead of becoming `SourceError`. `prepare_briefing` also lets non-`SourceError` loader exceptions escape. The docstring claims that anything unreadable becomes a `SourceError` | catch `UnicodeDecodeError` (and `ValueError`) in the adapters |
| RV-4 | MINOR | [VERIFIED] | `ScopeRequest`, `resolve_scope` | **Non-string request fields raise instead of refusing:**<br>• `paths=(5,)` raises `AttributeError`;<br>• a bare string `contexts="alpha"` is iterated letter by letter (`UNKNOWN_CONTEXT 'a'`).<br>Nothing widens, but this becomes live when EKS-83's CLI builds requests | validate types in `ScopeRequest` or at the start of resolution |
| RV-5 | MINOR | [VERIFIED] | `resolve_scope`, references with a context or path | A reference held by **another** package gives `UNRESOLVED_REFERENCE` with only the resolved context as candidate. The holding package is not named (DEC-1 §7.3: "deterministically identifiable candidates"); arguably it is a `CONFLICTING_SCOPE` | name the holding packages; consider the reason |
| RV-6 | MINOR | [VERIFIED] | refusal candidates | Candidates list only contexts with a `code_path`. `global` (code_path null) is accepted when supplied explicitly. DEC-1 §7.3 asks for the catalogue as "name plus one-line scope"; keys alone are returned | list all contexts with their scope line |
| RV-7 | MINOR | [VERIFIED] | `tests/test_briefing.py` | **Untested behaviour:** five of six reviewer mutants survived (§4). The highest risk is the multi-reference union: if it regressed, refs held by two different packages would silently brief one of them. Also untested: `./` paths, trailing slash, duplicate inputs, a `SOURCE_UNAVAILABLE` raised by the package loader | add about five small tests |
| RV-8 | MINOR | [VERIFIED] | EKS-82 story | **Unrecorded deviations:** the scope names "decision **or story** references" and a "process placeholder". Only decision IDs resolve, and there is no process placeholder | record them as deviations, or move them to EKS-84 |
| RV-9 | MINOR | [VERIFIED] | `parse_package` | `reviewed_at_commit` coerces a number to text. YAML 1.1 reads `0123456` as an octal integer, which silently corrupts provenance. Item provenance `commit` refuses non-text, so the two are inconsistent. `provenance.line: true` is accepted, because a bool is an int | refuse non-string commits in both places; reject a bool `line` |
| RV-10 | NIT | [VERIFIED] | guide 01, "How to use it" | the snippet uses an undefined `repo` | add `repo = Path(...)` |
| RV-11 | NIT | [VERIFIED] | path handling | `./app/...` gives `UNRESOLVED_PATH` (`INVALID_PATH` would be clearer). Schema code_paths such as `./src/X` are not normalised and can never match. Both still fail closed | normalise, or refuse at parse time |
| RV-12 | NIT | [INFERRED] | `application/briefing.py` | the ports are untyped callables. Proportionate now; a typed `Protocol` would help before EKS-83 adds a second adapter | optional |
| RV-13 | NIT | [VERIFIED] | `27ca1f058` | the GREEN commit also records the S3.6 evaluation inputs (EKS-87), CONTEXT and the session log, so governance records are mixed into the code commit. Test 40 was added in GREEN, not RED; the guide discloses this | none |

## 3. Author's reproduction of the load-bearing findings [VERIFIED, 2026-11-27, on HEAD code]

| Finding | Reproduction |
|---|---|
| RV-1 | dropped top-level keys of the real pilot: `authoritative_sources, comparison_basis, conflicts_note, critical_rule, gaps_note, maintenance, owner, product, revision`; dropped item key: `extract_note`. `scope` is reduced to `context` |
| RV-2 | `d = briefing.to_dict(); d["conflicts"].append(...)` changes `briefing.package.conflicts`: **True** |
| RV-3 | a `\xff\xfe` file given to `read_package_file` escapes as **`UnicodeDecodeError`**, not `SourceError` |
| RV-7 (mutant M1) | the real code refuses refs held by two packages (`CONFLICTING_SCOPE`), **so this is correct behaviour with no test protecting it**, not a defect |

## 4. Mutation probes

**Reviewer's probes** (copy of HEAD, against `tests/test_briefing.py`):

| Mutant | Result |
|---|---|
| M1 `holders \|= held_by` → `holders = held_by` | **survived** |
| M2 longest prefix → shortest prefix | **survived** (no nested `code_path` in the fixtures) |
| M3 duplicate-decision-ID check disabled | **survived** |
| M4 "package names unknown context" check disabled | **survived** |
| M5 `len(found) > 1` → `> 2` (control) | killed |
| M6 backslash check removed | **survived** (still fails closed, as `UNRESOLVED_PATH`) |

**The author's earlier spot-check, recorded here for reproducibility.** The reviewer noted that "6/6" in the commit could not be reproduced, because the mutants were not recorded. They were, in `domain/briefing.py`:

| Mutant | Result |
|---|---|
| `startswith(code_path + "/")` → `startswith(code_path)` | survived; then killed by the added test 40 |
| `len(found) > 1` → `> 2` | killed |
| `".." not in parts` → `True` | killed |
| `len(holders) > 1` → `> 2` | killed |
| `if missing:` → `if False:` | killed |
| clause cap 1–3 removed | killed |

**The two sets overlap only in M5.** Together they show that the primary refusal paths are covered, and the secondary guards are not.

## 5. Checked and found sound (reviewer, [VERIFIED])

- **The RED stage was genuine.** Rebuilding `ee9bd7d02` gives `100 passed, 39 xfailed`. All 39 failed on `ModuleNotFoundError` under a module-wide strict `xfail`, per the EKS-75 convention.
- **The count of 142 matches the guide:** 40 tests plus 2 guard instances.
- **Determinism:**
  - sets are used only when they hold one element;
  - candidates are sorted;
  - item order follows the package;
  - the trace follows input order.
- **Order of checks and reasons:** consistent with the guide's table, except RV-5.
- **Edge cases that hold:**
  - `src/AlphaX` look-alike refused;
  - trailing slash resolves;
  - case mismatch refused;
  - `..`, absolute and empty paths refused;
  - legacy `app/Models/Member.php` gives `UNRESOLVED_PATH`.
- **K-1 and authority:**
  - authority is copied verbatim;
  - K-1 is passed unchanged (`UNRESOLVED; a separate Principal decision`);
  - `critical` is a separate field;
  - the four notices are present, including the exact required sentence;
  - nothing presents criticality as authority.
- **Architecture:**
  - the domain uses stdlib only and performs no I/O;
  - the application imports only the domain;
  - YAML and file I/O are in the adapter;
  - no product name or path appears in production code.
- **Scope:**
  - the pilot is unchanged since `0f3d8ff48`;
  - no CLI, observation, risk tier, hook, LCOM4, `package.json` or `.claude/CLAUDE.md` change.
- **S3.0 spot-checks:**
  - decision record lines 1–2636 are byte-identical at HEAD, `b84856d63` and `4d165e7d9`;
  - the D-427 (:2657) and D-431 (:2680) quotes are correct;
  - D-209 (:1425) and D-210 (:1433) say "(not executed)";
  - the test citations hold;
  - no test names MI-13;
  - "15 of 16" follows arithmetically.
  - **Borderline NIT:** the report's sentence "The evidence-based set is 15 of 16" comes before its [INFERRED] label and reads slightly stronger than its basis, since the PostgreSQL gates were not run.

## 6. The S3 stories EKS-83 … EKS-87

**Authorisation states match the commission:**
- EKS-83, EKS-84 and EKS-87 are not authorised;
- EKS-85 needs separate L1 authorisation;
- EKS-86 is deferred on the canonical LCOM4 implementation.

**Gaps that will affect EKS-83:**
- **(a)** EKS-83's observation needs a **briefing ID** and a **commit**, and EKS-82 provides neither. `to_dict` carries only the package's `reviewed_at_commit`, and no package file path. That does not meet "the output names its sources and commit".
- **(b)** The S3.0 requirement to capture **which items the agent opened** (source reading versus extract consumption) is not in EKS-83's scope or acceptance criteria.
- **(c)** RV-4 (request validation) becomes live with the CLI.

## 7. Not verified

- The PostgreSQL gate tests (consistent with S3.0's own label).
- The whole of S3.0, beyond the spot-checks above.
- That the Principal's EKS-82 authorisation text exists in a repository file. The reviewer took the constraints as given; the author recorded them in EKS-82's status line.

## 8. Recommendation (author, advisory)

- **EKS-82 can stand as delivered, but its claim must be corrected.**
  - "Carried unchanged" is true only for the fields the briefing carries.
  - RV-1 is a fidelity gap against the S2 contract and the S3.0 visibility requirement. It should be fixed before the briefing is exposed through a CLI (EKS-83).
- **The fixes belong in one follow-up story**, **EKS-88** (created with this report, *not authorised*), done test-first:
  - RV-1 to RV-9;
  - RV-10 to RV-11 as cheap fixes;
  - and EKS-83 should take over 6 (a)–(c) in its scope.
- **The suggested order:**
  1. EKS-88;
  2. EKS-83 (with 6 (a)–(c));
  3. then the rest.
- **This is the Principal's decision.** Nothing has been changed in the code by this review.
