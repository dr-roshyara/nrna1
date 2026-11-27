# EKS-89 — EKS-88 review follow-up: refusal accuracy, request echo, untested branches

**Raised:** 2026-11-28 · **Source:** the independent review of EKS-88, `docs/eks/architecture/brainstorming/20261128-0010-eks-88-independent-review.md` (ACCEPT WITH CHANGES; no blocker or major) · **Class:** S3 slice follow-up
**Status:** PLANNED · **NOT AUTHORISED** (Principal decision pending). Discovered work recorded per the End-of-Commission rule.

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
