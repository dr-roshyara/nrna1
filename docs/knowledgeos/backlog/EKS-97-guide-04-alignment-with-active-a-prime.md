# EKS-97 — Guide 04 aligned with the active A′ instruction; safe rollback of the ignored log (AF-1 … AF-4)

- **Raised:** 2026-11-27.
- **Source:** `docs/eks/architecture/brainstorming/20261127-2300-eks-85-activation-independent-review.md` (verdict ACCEPT WITH CHANGES; no BLOCKER or MAJOR).
- **Class:** documentation follow-up to the EKS-85 activation.
- **Status:** **DONE** · RED `0b11a9951` → GREEN `2014feb92` · **independent review: ACCEPT WITH CHANGES** (`20261127-2330-eks-97-independent-review.md`; no BLOCKER or MAJOR; GF97-1 … GF97-5 → EKS-98, NOT authorised). **ACCEPTED by the Principal (2026-11-27)**, with the residual operational limits retained (registered hook not live-executed here; ExitPlanMode unverified; L1 only). *Superseded:* IN PROGRESS: AUTHORISED 2026-11-27 ("Principal DDD Architect Commission — EKS-97"). EKS-85 activation ACCEPTED in the same decision. **Documentation and operational safety only: no code, no binding change.** *Superseded:* PLANNED · NOT AUTHORISED.
- **Baseline:** `f97f8ede5`. `.claude/CLAUDE.md`, `.claude/settings.json`, `.gitignore` and `developer_guide/eks_briefing/` are unchanged since `a589db3f8` (verified with `git diff`).
- **The local log** (ignored) has grown from 2 records to more: a parallel session has used `npm run eks:briefing`. It is not modified by this slice.
- **Test-first, per the existing convention:** the suite already guards guide wording (`test_guide_index_does_not_claim_every_call_is_recorded`). One doc guard per finding is added RED first. These guards check wording only; they do not verify behaviour.

## Outcome

**Disposition:**
- **AF-1 (closed):** the "How to use it" section follows the active A′ and declares the CLAUDE.md instruction authoritative:
  - production-code paths under one context's `code_path`, or `--context`;
  - tests, docs and scripts left out and never used to pick a context;
  - one context per briefing;
  - `--package` required;
  - the pilot non-authoritative;
  - exit 1 = refusal, exit 2/3 = error → skip;
  - read the governing source of critical items;
  - the plain-line form.

  The diagram and the manual command add `.claude/plans/*.md`.
- **AF-2 (closed):** a safe rollback procedure:
  - back up the local log first;
  - remove the two bindings by hand;
  - commit, and check the log is still there;
  - if a revert or checkout is unavoidable, back up and restore.

  The guide states that `git revert` of `a589db3f8`, a checkout of `70767cec1`…`a589db3f8^`, or a merge from a tracking branch silently replaces the ignored log. It separates the historical records (in history) from the local operational records (only in the local file).
- **AF-3 (closed as documentation):** production code outside every `code_path` (`app/Http`, `app/Models`, `resources/js`, `routes`, `database`, unlisted `app/Contexts/*`) is refused on purpose. The safe responses are: narrow and say what is not covered; use `--context` only when the governing record assigns the work; or record the refusal and ask. **No mapping, classifier or schema change.**
- **AF-4 (closed):** the status box has an evidence table: disposable live sessions · command-level tests · unit/subprocess/mutation tests and guards · **the registered hook in a live repository session: not executed as part of the verification** · ExitPlanMode unverified. It also records the Principal's acceptance qualification.

**Test-first:**
- 4 doc guards were committed RED (`0b11a9951`, 4 strict xfail, each failing on the old wording) and are GREEN now.
- **They check wording, not behaviour.**

**Verification:**
- 334 passed (exit 0); architecture guards 11; `npm run knowledge-lint`: all 37 governed documents pass.
- `git diff a589db3f8` is empty for `.claude/CLAUDE.md`, `.claude/settings.json`, `.gitignore` and the EKS `domain`, `application` and `adapters` packages: **bindings and code unchanged.**
- **The local briefing log is preserved:** 4 records. Not modified. Two of them are a parallel session's own Membership briefings (21:46Z, 21:54Z), the first operational use. That shows a briefing was prepared, not read.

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
