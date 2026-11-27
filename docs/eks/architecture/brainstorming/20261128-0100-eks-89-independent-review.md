# EKS-89 independent review (the EKS-88 review follow-up)

| Field | Value |
|---|---|
| **Kind** | Review report. Advisory; **decides nothing** |
| **Requested by** | the Principal: "ask a subagent for independent review of EKS-89" |
| **Reviewer** | a fresh-context subagent (general-purpose), read-only. It had the EKS-88 review, the EKS-89 story, the three commits, the code, the guide and DEC-1 §7.3; **not** the author's conclusions. **Same model family as the author; not a human; not independent verification** |
| **Reviewed at** | RED `9ae3d750e`, GREEN `f63448ea5`, records `ab40030ea`. Suite: **188 passed**; control 95 (matches the story) |
| **Author's check** | EF-1 (fault R6), EF-3 (fault R4) and EF-2 were reproduced by the author (§3) |

## 1. Verdict

**ACCEPT WITH CHANGES** (reviewer, advisory). **No blocker and no major finding.**
- NF-1, the NF-2 precedence, NF-4, NF-7 and NF-10 are correct in the code.
- Every recorded mutant the reviewer re-ran reproduced its recorded count. RED was genuine.
- **Two EKS-89 claims go further than the tests support:**
  - **P4 is not killed** by its claimed replacement NF-2a (EF-1);
  - **the "deterministic" echo is not tested** (EF-3).

## 2. Per-finding verification

| NF | Claimed | Verified | Evidence (reviewer) |
|---|---|---|---|
| NF-1 echo | fixed | **partly** | Sets, frozensets, mappings, bytes and objects are described; `json.dumps` succeeds; no aliasing; a valid request echoes unchanged; stable across `PYTHONHASHSEED` 1–5. Gaps: EF-2, EF-3, EF-5 |
| NF-2 states and precedence | fixed | **yes in code**; the documentation over-claims (EF-4) | In both branches, held-by-no-package gives `UNRESOLVED_REFERENCE` before reference `CONFLICTING_SCOPE`. Duplicates are removed, holders sorted, input order kept. **DEC-1 §7.3 has no precedence rule; choosing the reported reason is a classification, not a new resolution policy, and the rationale is sound** |
| NF-4 guide | reworded | **yes in the guide**; **no in the module docstring** (EF-6) | |
| NF-8 P2, P3, P7, P9 | fixed | **yes** | each recorded mutant re-run: 1 failed, 94 passed |
| NF-8 P4 | "covered by NF-2a" | **no** | NF-2a mutates the precedence, not the extent of "elsewhere"; P4 analogues survive (EF-1) |
| NF-7 | fixed | **yes** | |
| NF-10 | fixed | **yes** | |
| NF-11 | fixed | **yes** | the recorded strings applied verbatim, and the counts reproduced |

**RED genuineness:** each of the 10 strict-xfail tests at `9ae3d750e` failed on its own defect, and the 6 unmarked regression tests passed. **Legitimate.**

## 3. New findings

| ID | Severity | Label | Location | Finding | Minimal fix |
|---|---|---|---|---|---|
| **EF-1** | MINOR | [VERIFIED, reproduced] | `tests/test_briefing.py`; EKS-89 P4 row | **No test covers a context plus references held by two other packages, or by different other packages.** The surviving faults include **R6**: `if held[r] and not package.holds(r)}` → `if len(held[r]) == 1 and not package.holds(r)}`. Under R6 all 95 tests pass, and `contexts=alpha, refs=(D-3,)` (D-3 held by beta and alphabet) **issues a Briefing with the false trace "reference D-3 -> alpha"**. The real code correctly refuses (`CONFLICTING_SCOPE`). EKS-89's "P4 covered by NF-2a" is **not true** | one test with three packages: assert `CONFLICTING_SCOPE` and candidates `{alpha, alphabet, beta}`, with a context and refs-only |
| **EF-3** | MINOR | [VERIFIED, reproduced] | the NF-1 determinism test | The set-sorting fault R4 survives (95 passed). The test compares two dumps in one process, so set order never varies | assert the exact echo `{"type": "set", "items": ["alpha", "beta"]}` for `{"beta", "alpha"}` |
| **EF-2** | MINOR | [VERIFIED, reproduced] | `_echo` | `float('nan')` and `inf` echo unchanged. `json.dumps` writes `NaN`, which is not valid JSON. With `allow_nan=False`: "Out of range float values are not JSON compliant: nan". Not a regression | describe non-finite floats, or narrow the claim |
| EF-4 | NIT | [VERIFIED] | guide; the comment on the reference branch | "Precedence with or without a context" holds only **among reference refusals**. Context or path `CONFLICTING_SCOPE` and `MISSING_PACKAGE` come first (`contexts=global, refs=D-99` gives `MISSING_PACKAGE`) | say "among reference refusals" |
| EF-5 | NIT | [VERIFIED] | `_echo`, mapping branch | `str(k)` can collide: `{1: "a", "1": "b"}` echoes as `{"1": "b"}` | accept it as a description, or describe the keys with their types |
| EF-6 | NIT | [VERIFIED] | module docstring of `domain/briefing.py` | still says every refusal gives "the catalogue": the NF-4 over-claim, left in the code's claim boundary | reword to match the guide |
| EF-7 | NIT | [VERIFIED] | `_refs_message` | the "not by 'alpha'" wording is untested (fault R2 survives). "held by alphabet, beta, not by 'alpha'" reads as a three-item list | optional: "held by alphabet and beta"; one assertion |
| EF-8 | NIT | [VERIFIED] | `_echo`, `_copy` | a self-referential list, or nesting deeper than about 1000 levels, raises `RecursionError`. It predates EKS-89 | record it for the EKS-83 CLI |

**Author's reproduction (scratch copy, `test_briefing.py` and `test_architecture.py`):**

| Run | Result | Probe outcome |
|---|---|---|
| CONTROL | 95 passed | `Refusal CONFLICTING_SCOPE` |
| R6 | **95 passed (survived)** | `Briefing … ('context alpha (supplied)', 'reference D-3 -> alpha (package decision list)')` |
| R4 | **95 passed (survived)** | |

EF-2: `INVALID_REQUEST`, echo `["alpha", NaN]`; strict JSON fails.

## 4. Reviewer mutation runs (summary)

- **Recorded and re-run, all matching:** P2, P3, P7, P9, NF-2a (1 failed each), NF-7 (2 failed).
- **New faults killed:** R1 (context-branch candidates reduced), R3 (refs-only message omits resolvable refs), R7 (tuples kept).
- **New faults that survived:**
  - R2 (the "not by" wording);
  - R4 (unsorted set);
  - R5 (mapping returned raw);
  - R6 (multi-holder references);
  - two further P4 analogues;
  - R8 (held-nowhere references not deduplicated; low value).

## 5. Checked and sound (reviewer)

- **Scope:** the commits touch only the story's files. No CLI, hook, `.claude/CLAUDE.md`, pilot or contract change. Excluded NFs untouched.
- **Architecture:** domain stdlib-only; guards pass; `_seq` removed with no remaining usages.
- **No earlier test depended on the old messages.**
- **Guide counts are correct** (86 / 188). The refusal table matches the code, apart from EF-4.
- **Symmetry:** the context-branch candidates `(key,)` when nothing is held elsewhere, versus all packages for refs-only, is a defensible asymmetry.

## 6. Not verified

- the message wording against the future EKS-83 CLI;
- `json.dumps` with other arguments;
- 4 of the 10 recorded mutants not re-run;
- the session log and CONTEXT accuracy.

## 7. Recommendation (author, advisory)

**EKS-89 stands as delivered**, with its P4 claim corrected (recorded in EKS-89 with this report).

EF-1 is the one that matters: a regression in multi-holder handling would issue a briefing for the wrong context, and nothing would catch it. EF-3 and EF-2 are cheap.

The three are collected in **EKS-90** (created with this report, **not authorised**), with EF-4, EF-6 and EF-7 as optional documentation or test nits. EF-5 and EF-8 are recorded for EKS-83.

**For the Principal, either:**
- (a) authorise EKS-90 (small: about 3 tests, one `_echo` line, two wording fixes), then EKS-83; or
- (b) accept the EF items as known test gaps and fold EF-1 and EF-3 into EKS-83's RED stage, since EKS-83 will add tests on the same core anyway.

**Recommended: (a).** It keeps one concern per story and costs little. Nothing in the code was changed by this review.
