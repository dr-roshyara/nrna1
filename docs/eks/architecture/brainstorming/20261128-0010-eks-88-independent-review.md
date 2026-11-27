# EKS-88 independent review (the S3.1 review follow-up)

| Field | Value |
|---|---|
| **Kind** | Review report. Advisory; **decides nothing** |
| **Requested by** | the Principal: "ask a subagent for independent review of EKS-88" |
| **Reviewer** | a fresh-context subagent (general-purpose), read-only. It had the earlier review, the story, the commits, the code, the guide and the governing sources (DEC-1 §7.3, S2 contract §2.2–§2.5); **not** the author's conclusions. **Same model family as the author; not a human; not independent verification** |
| **Reviewed at** | RED `70396784c`, GREEN `eff3707af`, records `9f81f8e0f`. Suite at HEAD: **172 passed**; GREEN scratch control: 79 passed (matches the story) |
| **Author's check** | NF-1, NF-2 and NF-4 were reproduced by the author on the real code (§3) |
| **Labels** | [VERIFIED] · [INFERRED] · [UNKNOWN] |

## 1. Verdict

**ACCEPT WITH CHANGES** (reviewer, advisory).
- **No blocker and no major finding.** All eleven earlier findings (RV-1 … RV-11) are fixed or recorded as claimed, and **RV-1 (fidelity) is confirmed fixed**.
- **New findings are minor or nits:**
  - one refusal message that misstates facts (NF-2);
  - a set in the request echo that aliases and breaks serialisation (NF-1);
  - a guide sentence that over-claims (NF-4);
  - untested branches (NF-8);
  - small documentation inconsistencies.

## 2. Disposition of RV-1 … RV-11 (verified by the reviewer)

| RV | Claimed | Verified | Note |
|---|---|---|---|
| RV-1 every field carried | fixed | **yes** | Pilot: every top-level field, the full `scope`, and `extract_note` are carried; the output is JSON-serialisable. Caveats NF-5, NF-6 (nits) |
| RV-2 no aliasing | fixed | **yes for output**; partly elsewhere | NF-3 (internal `fields` are shallowly frozen; nit) |
| RV-3 source errors | fixed | **yes** | The interpretation "other loader exceptions propagate" is a **defensible reading, not a gap**: no briefing results, and DEC-1 §7.3's "informative" requirement concerns scope ambiguity, not programming faults. The story's wording contradicts itself (NF-10) |
| RV-4 request validation | fixed | **mostly** | `None`, dict, set, bare string and non-text are refused. A set breaks the echo (NF-1). `INVALID_REQUEST` is a justified reason, not a new policy |
| RV-5 holder candidates | fixed | **yes, simple case**; combined case inconsistent | NF-2 |
| RV-6 catalogue | fixed | **yes for resolution refusals** | Application-level refusals carry no catalogue (NF-4) |
| RV-7 regression tests | fixed | **yes** | Unmarked at RED (RED: `46 passed, 24 xfailed`); they kill M1–M4 and M6 |
| RV-8 deviations | recorded | **yes** | Not implemented |
| RV-9 provenance | fixed | **yes** | Gaps NF-7 (line 0 or negative accepted) and NF-8 (item `commit` text check untested) |
| RV-10 guide snippet | fixed | **yes** | Runs as written |
| RV-11 path forms | fixed by refusal | **yes** | `./`, `//`, a trailing `/.`, `..`, `\` and a leading `/` are refused; `.hidden` and unicode segments resolve (correct) |

**RED was genuine:** `--runxfail` on `70396784c` gives 24 failed, 46 passed, each marked test failing on its defect. In four of the six `INVALID_REQUEST` cases the immediate failure was the missing enum value. That is acceptable for a new reason; the other two show the real crash.

## 3. New findings

| ID | Severity | Label | Location | Finding | Minimal fix |
|---|---|---|---|---|---|
| **NF-2** | MINOR | [VERIFIED, reproduced] | `domain/briefing.py`, `resolve_scope` reference branch | **The combined case misstates facts, and precedence differs between branches.**<br>• With packages alpha (D-1, D-2) and beta (D-3), `contexts=alpha, refs=(D-3, D-99)` gives `CONFLICTING_SCOPE` with *"reference(s) D-3, D-99 belong to another context's package (beta)"*. That is false for D-99, which no package holds.<br>• Without a context, `refs=(D-3, D-99)` gives `UNRESOLVED_REFERENCE`.<br>Both fail closed, but the message DEC-1 §7.3 requires to be informative is wrong | split the missing refs into "held elsewhere" and "held by no package"; name each correctly; use one precedence in both branches; test it |
| **NF-1** | MINOR | [VERIFIED, reproduced] | `ScopeRequest.to_dict` / `_copy` | `contexts={"alpha"}` is correctly refused, but the echo returns **the same set object** (aliasing), and `json.dumps(refusal.to_dict())` raises `TypeError` (set not serialisable; also unordered) | echo invalid fields as sorted lists or `repr`; add a set case |
| **NF-4** | MINOR | [VERIFIED, reproduced] | `application/briefing.py`; guide | The guide says "**Every** refusal returns the catalogue". In fact:<br>• `SOURCE_UNAVAILABLE` gives `[]`;<br>• "two packages claim context" gives `[{"context": "alpha", "scope": None}]`;<br>• `MISSING_PACKAGE` and `UNRESOLVED_REFERENCE` give subsets, which is reasonable.<br>The claim is the problem | reword ("every resolution refusal"), or pass scopes in application refusals |
| **NF-8** | MINOR | [VERIFIED] | tests | Untested branches. Reviewer mutants **survived**:<br>• P2: schema `code_path.rstrip("/")` removed;<br>• P3: item `commit` coerced with `str()`;<br>• P4: `elsewhere` `any`→`all`;<br>• P7: `label` before `description`;<br>• P9: refs-only `UNRESOLVED_REFERENCE` candidates emptied.<br>The story's "commits must be text in both places" has a test for one place only | 3–5 small tests |
| NF-3 | NIT | [VERIFIED] | `Item.fields`, `Package.fields` | shallow `frozen`: mutating internal `fields` changes later output; the typed attributes and `fields` copies can diverge | read-only mappings, or document it |
| NF-5 | NIT | [VERIFIED] | `Item.to_dict` | `extract` moves to the end of each item; a by-reference `extract: None` is output as `[]` (predates EKS-88) | disclose, or keep it in place |
| NF-6 | NIT | [VERIFIED] | clause parsing | clause keys other than `label` and `text` are dropped silently: RV-1's class of problem at clause level (disclosed in the docstring only) | refuse unknown clause keys, or carry them |
| NF-7 | NIT | [VERIFIED] | provenance | `line` 0 or negative is accepted | require `line >= 1` |
| NF-9 | NIT | [VERIFIED] | carry-all design | unquoted YAML dates arrive as `datetime.date`, and `json.dumps` fails. The pilot has none | record it for EKS-83 (serialisation) |
| NF-10 | NIT | [VERIFIED] | EKS-88 story | its Scope says loader exceptions "never escape"; its interpretation says they propagate | align the wording; Principal to confirm the interpretation |
| NF-11 | NIT | [VERIFIED] | EKS-88 mutation table | mutants are recorded by name only, not as exact replacements. The reviewer reconstructed 5, and all reproduced the recorded counts | record the replacement strings |
| NF-12 | NIT | [INFERRED] | output shape | `package.context` is gone (now `scope.context`); not noted for EKS-83 | add it to the EKS-83 note |

**Author's reproduction (2026-11-28, HEAD code):**
- NF-1: `INVALID_REQUEST`; the echo is the same set object (`True`); `json` fails, "Object of type set is not JSON serializable".
- NF-2:
  - with a context: `CONFLICTING_SCOPE`, "reference(s) D-3, D-99 belong to another context's package (beta)";
  - refs only: `UNRESOLVED_REFERENCE`, "reference D-99 is held by no package".
- NF-4: `SOURCE_UNAVAILABLE` candidates `[]`; "two packages" gives `[{'context': 'alpha', 'scope': None}]`.

## 4. Mutation evidence

**Reviewer probes** (GREEN scratch copy; control 79 passed):

| Probe | Result |
|---|---|
| P1 trailing-slash strip off | killed |
| P2 schema `rstrip` removed | **survived** |
| P3 item `commit` coerced with `str()` | **survived** |
| P4 elsewhere `any`→`all` | **survived** |
| P5 element check `all`→`any` | killed |
| P6 `scopes[n]`→`scopes[0]` | killed |
| P7 `label` before `description` | **survived** |
| P8 package section not copied | killed |
| P9 refs-only candidates `()` | **survived** |
| P10 schema code_path validation off | killed |

**Re-run of recorded mutants** (reconstructed): M1, M2, M3, N5 and N6 were all killed, with exactly the recorded fail counts.

## 5. Checked and sound (reviewer)

- **Architecture:**
  - the domain imports only `dataclasses`, `enum` and `typing`;
  - the application imports only the domain;
  - I/O is in the adapter;
  - the guards pass (9);
  - no product name in production code.
- **Determinism:** a sorted catalogue and sorted candidates; duplicate inputs give identical output.
- **Authority, K-1 and notices:**
  - authority is verbatim;
  - K-1 stays `UNRESOLVED`;
  - `critical` is separate from authority;
  - all four notices are present.
- **Scope:**
  - the pilot, contract and schema are unchanged (last touched at or before `0f3d8ff48`);
  - no CLI, hook, settings, `package.json` or `.claude/CLAUDE.md` change;
  - the EKS-83 and EKS-84 edits are planning notes only.
- **Fail-closed holds in every probe:** no widening, no partial briefing.
- **Guide counts are correct:** 70 briefing tests, 172 in total, a 79-test control, 18 mutants.

## 6. Not verified

- Only 5 of the 18 recorded mutants were re-run.
- The full RED-commit suite was not run (the archive lacked unrelated files); `test_briefing.py` only.
- S2 contract §2.2–§2.5 was not re-read line by line, so whether extra clause keys are permitted (NF-6) is open.
- PostgreSQL: out of scope.

## 7. Recommendation (author, advisory)

**EKS-88 stands as delivered, and RV-1 is confirmed fixed.**

The reviewer's pre-EKS-83 items are **NF-2, NF-1, NF-8 and NF-4**:
- NF-2 is a wrong refusal message, which the agent would act on once the briefing is callable;
- NF-1 is a crash when serialising, which is exactly what the CLI will do;
- NF-8 and NF-4 are cheap.

They are collected in **EKS-89** (created with this report, **not authorised**), with the nits as optional. NF-9 and NF-12 are recorded in EKS-83 as CLI serialisation and output-shape notes.

**Two choices for the Principal:**
- (a) authorise EKS-89, then EKS-83;
- (b) fold EKS-89 into EKS-83's RED stage.

(a) keeps one story per concern and is recommended. Nothing in the code was changed by this review.
