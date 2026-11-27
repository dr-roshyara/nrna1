# EKS-97 — Guide 04 aligned with the active A′ instruction; safe rollback of the ignored log (AF-1 … AF-4)

- **Raised:** 2026-11-27.
- **Source:** `docs/eks/architecture/brainstorming/20261127-2300-eks-85-activation-independent-review.md` (verdict ACCEPT WITH CHANGES; no BLOCKER or MAJOR).
- **Class:** documentation follow-up to the EKS-85 activation.
- **Status:** **IN PROGRESS: AUTHORISED** 2026-11-27 ("Principal DDD Architect Commission — EKS-97"). EKS-85 activation ACCEPTED in the same decision. **Documentation and operational safety only: no code, no binding change.** *Superseded:* PLANNED · NOT AUTHORISED.
- **Baseline:** `f97f8ede5`. `.claude/CLAUDE.md`, `.claude/settings.json`, `.gitignore` and `developer_guide/eks_briefing/` are unchanged since `a589db3f8` (verified with `git diff`).
- **The local log** (ignored) has grown from 2 records to more: a parallel session has used `npm run eks:briefing`. It is not modified by this slice.
- **Test-first, per the existing convention:** the suite already guards guide wording (`test_guide_index_does_not_claim_every_call_is_recorded`). One doc guard per finding is added RED first. These guards check wording only; they do not verify behaviour.

## Purpose
The developer guide that the active `.claude/CLAUDE.md` instruction points to must say the same thing as that instruction. Its rollback advice must not destroy local evidence.

## Scope (only if authorised)
- **AF-1:** guide 04, "How to use it" step 1, follows A′:
  - production-code paths under **one context's `code_path`**, or `--context <key>`;
  - `--package` is required;
  - tests, docs and scripts are refused;
  - the diagram adds `Write → .claude/plans/*.md`.
- **AF-2:** the rollback instructions:
  - back up `engineering/verification/observations/briefing.jsonl` before any `git revert` of `a589db3f8`, or any checkout of a commit between `70767cec1` and `a589db3f8^`;
  - prefer removing the hook entry and the paragraph by hand.
- **AF-3:** guide 04 explains that production code outside every context's `code_path` is refused (examples: `app/Http/…`, `app/Models/…`, and contexts not in the schema). It must not change the A′ wording: that needs a Principal decision.
- **AF-4:** guide 04's status separates the live-verified route (scratch sessions) from the activated registration (verified outside Claude Code only).

## Non-goals
- No change to `.claude/CLAUDE.md` or `.claude/settings.json`.
- No EKS-96, 84, 86 or 87.
- No schema change.
