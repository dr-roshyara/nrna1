# EKS-85 Activation — Independent Review

- **Reviewer:** a fresh-context subagent, read-only. It is the same model family as the author, not a human reviewer, and it ran no live Claude Code session.
- **Range:** `a589db3f8` (activation), with `4c0cf48ba` (Stage 1 evidence).
- **Probes:** under `/tmp/eks85-activation-review/`. The repository log's sha256 was unchanged before and after all probes.
- **Verdict:** **ACCEPT WITH CHANGES.** There is **no BLOCKER or MAJOR finding**. The bindings are correct: the `.claude/CLAUDE.md` text, `.claude/settings.json` and `.gitignore`. The changes concern documentation only.
- **Stage 2 commission §3 step 6:** minor findings are recorded in a bounded follow-up story **without authorising it** (EKS-97). Nothing was fixed in this commission.

## Findings

| ID | Severity | Finding | Disposition |
|---|---|---|---|
| AF-1 | MINOR | Guide 04's "How to use it" step 1 still uses PROPOSAL A's wording ("files you will change"), which caused NF85-1. Its diagram omits the live-verified `.claude/plans/*.md` route. A′ points to this guide, so the guide and the active instruction disagree. **The active CLAUDE.md text (A′) governs.** | EKS-97, NOT authorised |
| AF-2 | MINOR | Git treats ignored files as expendable. `git revert` of the untrack commit, or checking out a commit between `70767cec1` and `a589db3f8^`, **silently overwrites or deletes the local log** (reproduced in synthetic repositories). Exposure: only those local commits of this branch track the file; `main`, the other worktrees' branches and `origin/election-flow-updated` do not. Guide 04's rollback line ("or revert the activation commit") is the realistic trigger. | EKS-97 (guide warning). **Until then: back up `briefing.jsonl` before any revert or checkout of those commits; roll back by removing the hook entry and the paragraph by hand** |
| AF-3 | MINOR | A variant of NF85-1: production paths outside every context's `code_path` are refused. Examples: `app/Http/Controllers/Membership` and `app/Models/Member.php` give `UNRESOLVED_PATH`; `app/Contexts/{Election, Identity, Organisation, Platform, ReferenceGeography}`, `resources/js`, `routes` and `database` have no schema entry. A′ step 3 makes this safe (ask, invent nothing) but adds friction. | EKS-97 (clarify in guide 04). **Changing the A′ wording needs a new Principal decision** |
| AF-4 | NIT | Guide 04's status says "Live-verified route" without saying that the *activated repository registration* was not exercised live (the story does say it). | EKS-97 |
| AF-5 | NIT | The Stage 2 session entry went into `2026-11-28.md` under a 2026-11-27 heading. The story's verification table skips case 7 (the `.claude/plans` route is case 1). | **Applied now:** this review's session entry goes into `.claude/sessions/2026-11-27.md`. The table gap is recorded |
| AF-6 | NIT | fnmatch's `*` crosses `/`. A relative `.claude/plans/../X` matches (not reachable: Write uses absolute paths). Whether the matcher is anchored (e.g. `TodoWrite`) is unverified, and the adapter would ignore it anyway. Writes to the historical `.claude/plans/WP-*.md` files get reminders. | Recorded; no action required |

## Verified correct (by the reviewer)
- **A′:** identical to the review's text except for the date. It is placed directly after the EKS-77 paragraph, with +8 lines and no other change, and makes no enforcement claim.
- **NF85-1 reproduced with the CLI:**
  - a Membership production path, or `--context membership`, gives a briefing;
  - Membership plus a tests path gives `UNRESOLVED_PATH`;
  - no `--package` gives `MISSING_PACKAGE`;
  - mixed contexts give `CONFLICTING_SCOPE`;
  - other contexts give `MISSING_PACKAGE`.
- **Registration:** valid JSON, additions only, existing hooks byte-identical, the command exactly as commissioned, globs quoted, `|| true`. `plansDirectory` is `./.claude/plans`.
- **The registered command** (run with `bash -c` and `sh -c`) exits 0 in every case:
  - the reminder cases: missing line, unknown id, refusal (`UNRESOLVED_PATH`), the `docs/plans` route, aliased paths, simulated ExitPlanMode;
  - the silent cases: a valid id, a skip with a reason, `off`/`OFF`/` Off `, an unrelated Write, an Edit, TodoWrite, garbage or empty input;
  - the failure cases: a wrong or unset project directory, a project directory containing `$(…)` (no injection), no python3 on PATH, closed stdout, 50 MB of content (0.49 s).

  It never emits a permission decision, and the log was unchanged.
- **`.gitignore`:** narrow (sibling files and the directory are not ignored). The file is deleted from the tree, the local file is present, and the history blobs match the local file.
- **Scope:** 11 files, no code change, nothing from EKS-84/86/87/96, no L2/L3.
- **Tests:** 330 passed and 11 architecture guards passed, both with exit 0.

## Residual risks
- **R-85a:** the ExitPlanMode payload is unverified live; the failure mode is silence.
- **The activated repository registration was not exercised in a live session.** The evidence is the Stage 1 route in a scratch directory plus the identical command run outside Claude Code.
- **python3 must be on the user's PATH.** Without it, the hook is a silent no-op.
- **L1 limits:** NF85-5 (easy to satisfy); EKS-96 is deferred.
- **Sessions started before `a589db3f8`** do not have A′ in context until they restart.
- **R-85f:** each worktree has its own log.

## Author's observation (not evidence of use)
A parallel PublicDigit session's entry in `.claude/sessions/2026-11-27.md` states: "The new CLAUDE.md rule applies: the plan carries an `Engineering b[riefing]` …". This shows that the instruction is **visible** to a session started after activation. It does not show that a briefing was obtained, read or applied (L1; `agent_use: "not observed"`).
