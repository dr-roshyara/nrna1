# EKS-89 — EKS-88 review follow-up: refusal accuracy, request echo, untested branches

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-88, `docs/eks/architecture/brainstorming/20261128-0010-eks-88-independent-review.md` (ACCEPT WITH CHANGES; no blocker or major) · **Class:** S3 slice follow-up
**Status:** **IN PROGRESS: AUTHORISED** 2026-11-28 by "Principal DDD Architect Commission — Authorise EKS-89". EKS-83 remains NOT AUTHORISED.
- **Stage A (RED):** committed.
- *Superseded:* PLANNED, not authorised.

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
