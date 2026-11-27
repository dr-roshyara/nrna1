# EKS-89 — EKS-88 review follow-up: refusal accuracy, request echo, untested branches

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-88, `docs/eks/architecture/brainstorming/20261128-0010-eks-88-independent-review.md` (ACCEPT WITH CHANGES; no blocker or major) · **Class:** S3 slice follow-up
**Status:** **DONE** 2026-11-28. Awaiting Principal review. **EKS-83 was NOT implemented and remains NOT AUTHORISED.**
- *Superseded:* PLANNED, not authorised; IN PROGRESS (authorised 2026-11-28 by "Principal DDD Architect Commission — Authorise EKS-89").

**Risk tier (`npm run engineering-path:classify`): R1 (EP-01-Light).**
- **Paths assessed:** `engineering_path/domain/briefing.py`, `tests/test_briefing.py` (R1); `developer_guide/eks_briefing/01_briefing_core.md` (R0).

**Decisions stated at RED:**
- **NF-2 precedence, the same in both branches:** a reference held by **no** package wins (`UNRESOLVED_REFERENCE`).
  - Reason: under DEC-1 §7.3 a reference that resolves nowhere cannot be fixed by choosing any context, so a context disagreement is secondary.
  - The message names every reference with its true state: "held by no package" or "held by <context>".
  - With a context, the candidates are the resolved context plus the holders of the references held elsewhere.
  - This aligns the context branch with the refs-only branch's existing behaviour. No new resolution policy.
- **NF-1 echo:** invalid request values are echoed as a deterministic description, e.g. `{"type": "set", "items": [...sorted]}`, or `{"type": "<name>"}` for unknown objects.
  - The request stays refused (`INVALID_REQUEST`); the echo never makes it valid.
  - Valid requests echo unchanged.

## Purpose
Make every refusal state the facts correctly, and make the refusal output serialisable for every input, before the briefing is exposed through the EKS-83 CLI.

## Scope (test-first; RED then GREEN)

**NF-2 (MINOR):** in the reference branch, split missing references into "held by another package" and "held by no package".
- Name each set correctly in the message.
- Apply one precedence in both branches (with a context or path, and refs-only); the precedence is to be stated and justified against DEC-1 §7.3.
- Test the combined case.

**NF-1 (MINOR):** the request echo never aliases, and is always JSON-serialisable and deterministic for invalid inputs (sets, other non-list values). Add a set case to the parametrised test.

**NF-8 (MINOR):** tests that kill the reviewer's survivors:
- P2: schema `code_path` trailing slash;
- P3: item `commit` must be text;
- P4: elsewhere `any` versus `all`;
- P7: `description` before `label`;
- P9: refs-only `UNRESOLVED_REFERENCE` candidates.

**NF-4 (MINOR):** correct the guide's "every refusal returns the catalogue", or pass scopes in the application-level refusals. Choose the smaller change.

**Optional nits:**
- NF-3: read-only internal `fields`;
- NF-5: disclose the `extract` position and `None`→`[]`;
- NF-6: unknown clause keys, refused or carried. This depends on S2 contract §2.5; decide against it;
- NF-7: `line >= 1`;
- NF-10: align the EKS-88 story wording on RV-3;
- NF-11: record exact mutant replacement strings.

## Non-goals
- No CLI, observation, hooks, LCOM4, `.claude/CLAUDE.md`, pilot or contract changes.
- No feature expansion.
- NF-9 (YAML dates) and NF-12 (`package.context` → `scope.context`) are recorded for EKS-83, not done here.

## Acceptance criteria
- NF-1, NF-2, NF-4 and NF-8 are resolved.
- The reviewer's surviving probes P2, P3, P4, P7 and P9 are killed, in a recorded mutation run with exact replacement strings and an unmutated control.
- The full suite passes.
- The guide is updated.

## Dependencies
- Principal authorisation. Recommended before EKS-83.

## Rollback
- Revert the commits. The core is not wired.

## Result (2026-11-28)

**Commits:**
- RED `9ae3d750e`: 10 strict-xfail defect tests, plus 6 unmarked regression tests; 178 passed, 10 xfailed.
- GREEN `f63448ea5`: `domain/briefing.py`, `tests/test_briefing.py`, the guide; **188 passed**.
- Records: this commit.

**Disposition:**

| Finding | Disposition |
|---|---|
| NF-2 reference states conflated | **fixed.** Every reference is named with its true state: "held by no package", or "held by X, not by 'ctx'". One precedence in both branches: held-by-no-package wins (`UNRESOLVED_REFERENCE`); otherwise held elsewhere gives `CONFLICTING_SCOPE`. Every held-nowhere reference is named, not only the first. Justified against DEC-1 §7.3 (stated at RED) |
| NF-1 echo | **fixed.** `_echo` replaces `_seq`: text and lists of text echo as themselves; sets and frozensets become `{type, items: sorted}`, mappings `{type, items}`, unknown objects `{type}` (no `repr`, which may carry a memory address). JSON-safe, deterministic, no aliasing. The request stays refused |
| NF-4 guide over-claim | **fixed, by rewording** (the smaller change). The guide now states which refusals carry the full catalogue, which a subset, and that application-level refusals carry none |
| NF-8 untested branches | **fixed.** Tests for P2 (schema trailing slash), P3 (item commit text), P7 (description over label), P9 (refs-only candidates). P4's code was replaced by the NF-2 rewrite and is covered by mutant NF-2a. All were regression tests (the behaviour was already correct), so none was marked RED |
| NF-7 line below 1 | **fixed.** `line < 1` → `MALFORMED_PACKAGE` |
| NF-10 EKS-88 wording | **fixed** in EKS-88 (the Scope line now states the interpretation) |
| NF-11 exact mutants | **fixed.** Exact changes below |
| NF-3, NF-5, NF-6 | **not undertaken** (excluded by the commission) |
| NF-9, NF-12 | **left to EKS-83** (already noted there) |

**Recorded mutation run.** Scratch copy; `tests/test_briefing.py` and `tests/test_architecture.py`; all in `domain/briefing.py`.

| Mutant | Exact change (before → after) | Result |
|---|---|---|
| CONTROL | none | **95 passed** |
| P2 | `code_path = code_path.rstrip("/")` → `code_path = code_path` | killed (1 failed) |
| P3 | `_text(prov, "commit", where)` (in `Provenance(...)`) → `str(prov.get("commit"))` | killed (1) |
| P7 | `spec.get("description") or spec.get("label")` → `spec.get("label") or spec.get("description")` | killed (1) |
| P9 | refs-only `UNRESOLVED_REFERENCE` candidates `tuple(sorted(packages))` → `()` | killed (1) |
| NF-2a | context branch `if nowhere:` → `if nowhere and not elsewhere:` | killed (1) |
| NF-2b | `for ref, holders in elsewhere.items():` → `for ref, holders in {}.items():` | killed (3) |
| NF-2c | `nowhere = [... if not held[r]]` → `nowhere = [... if not held[r]][:1]` | killed (1) |
| NF-1a | set branch `return {"type": ..., "items": sorted(...)}` → `return value` | killed (4) |
| NF-1b | `return {"type": type(value).__name__}` → `return value` | killed (1) |
| NF-7 | `or isinstance(line, bool) or line < 1:` → `or isinstance(line, bool):` | killed (2) |

A targeted sample of 10 mutants, not exhaustive. The script that ran it is kept in the session scratchpad, outside the repository.

**Architecture impact:**
- No new module, dependency, port or abstraction. The domain still uses stdlib only, and the guards pass.
- Added: `_echo`, `_refs_message` (private). Removed: `_seq`.

**Changed output (relevant to EKS-83):**
- refusal messages for references are now per-reference sentences joined by `; `;
- invalid request fields are echoed as descriptions.

**Documentation:** `developer_guide/eks_briefing/01_briefing_core.md` updated. **No administrator instructions:** no hook, setting, script or configuration changed.

**Deviations:** none.

**Remaining risks:**
- NF-3, NF-5 and NF-6 remain (nits);
- NF-9 (YAML dates) and NF-12 must be handled in EKS-83;
- the EKS-89 changes are not independently reviewed.

## Independent review (2026-11-28)

`docs/eks/architecture/brainstorming/20261128-0100-eks-89-independent-review.md`: **ACCEPT WITH CHANGES** (fresh-context subagent, not human).

**Correction of this story's claims:**
- **"P4 … is covered by mutant NF-2a" is NOT true** (EF-1, reproduced). NF-2a mutates the precedence, not the extent of "elsewhere". The acceptance criterion "P4 killed" is **unmet**.
  - Fault R6 survives and would issue a briefing for the wrong context when a reference is held by two other packages.
- **"Deterministic" echo:** true in the code, but **untested** (EF-3, fault R4 survives).
- **"JSON-serialisable" echo:** holds only for Python's lenient JSON dialect; NaN and infinity are not strict JSON (EF-2).

**Follow-up:** EKS-90 (not authorised). The story stays DONE as delivered, with these corrections.

**Resolved by EKS-90 (2026-11-28):** the P4 gap is now closed. R6 and both P4 analogues are killed (EKS-90 mutation table). The set-echo determinism is tested directly, and the NaN/inf echo is strict JSON.
