# EKS-85 — S3.4: agent integration at L1 (instruction; optional non-blocking reminder)

**Raised:** 2026-11-27 · **Source:** S3 draft commission `docs/eks/architecture/brainstorming/20261127-2300-eks-s3-commission-draft.md` (approved with conditions); DEC-1 §7, §10–§12, §14; S2 acceptance (EKS-80, `0f3d8ff48`) · **Class:** S3 slice
**Authorised by:** the Principal's commission "Principal DDD Architect Commission — EKS S3" (2026-11-27), decisions D-S3-1 … D-S3-6. The Principal's words: "I accept the recommendations written in the document".
**Status:** **DONE · ACTIVE AT L1 (2026-11-27)**: A′ is in `.claude/CLAUDE.md`, and B (with `.claude/plans/*.md`) is in `.claude/settings.json`. The local briefing log is git-ignored. **Activation review: ACCEPT WITH CHANGES** (`20261127-2300-eks-85-activation-independent-review.md`; no BLOCKER or MAJOR; AF-1 … AF-4 → EKS-97, NOT authorised). **ACCEPTED by the Principal (2026-11-27)**, with the stated qualification: acceptance is not a claim of complete operational validation. The residuals (ExitPlanMode unverified, the repository registration not live-executed, L1 only) stay documented. *Superseded:* **DONE (built and tested; NOT ACTIVE until the Principal approves the CLAUDE.md text and the hook registration)** · RED `c816ed2f0` → GREEN `70767cec1`; **independent review: ACCEPT WITH CHANGES** (`20261128-0800-eks-85-independent-review.md`). **NF85-1 MAJOR on PROPOSAL A** (as written, it produces refusals for real Membership work, because tests and docs paths lie under no context): **stopped and reported** (§9). The reviewer's PROPOSAL A′ awaits the Principal. Minor findings are recorded as risks; EKS-96 is NOT authorised. *Superseded:* IN PROGRESS: AUTHORISED 2026-11-28 by the Principal ("Authorise EKS-85, waive the EKS-84 dependency"; "Principal DDD Architect Commission — AUTHORISE EKS-85").
- **Dependency waiver:** EKS-84 is **waived as a prerequisite for sequencing only**. EKS-84 stays planned and NOT authorised; its scope is unchanged. EKS-85 does not touch the classifier or risk tiers.
- **Approval gate (D-S3-5):** the exact `.claude/CLAUDE.md` text is presented to the Principal **before** it is written.
- **Not authorised:** L2, L3, EKS-86, EKS-87.
- *Superseded:* PLANNED · NOT AUTHORISED.

**Baseline:** `6a878f553`; EKS files, `.claude/CLAUDE.md` and `.claude/settings.json` are clean (unrelated files of other sessions are modified). The repository observation log `engineering/verification/observations/briefing.jsonl` does not exist yet: the briefing has never been used outside tests.

**Risk tier (`npm run engineering-path:classify`): R2 (EP-01 plan required).**
- **Paths assessed:**
  - `.claude/CLAUDE.md` and `.claude/settings.json` (R2, the AI runtime binding: **gate only, not changed in this slice**);
  - `scripts/knowledgeos/governance/engineering_path/**` new domain, application and adapter modules plus tests (R1);
  - `developer_guide/eks_briefing/04_agent_integration.md` (R0).
- **The plan** is this story, together with the Principal's commission (the convention of the S3 slices).

**Clarifications stated before implementation (agreed with the commission's intent):**
1. **The hook is built only as a real check, not a generic nudge.** At plan submission (plan-mode exit, or writing a plan file matching a product-supplied glob), it reports:
   - a missing briefing reference;
   - a skip without a reason;
   - a `briefing_id` absent from the observation log (an invented reference);
   - a referenced refusal.

   It is silent when the reference is in order, always exits 0, and reads the log without writing it. It states that a reference shows a briefing was *prepared*, not read.
2. **The hook registration in `.claude/settings.json` is presented at the same gate as the `CLAUDE.md` text.** Both are classified R2 (runtime binding), and registration affects every concurrent session. It is built and tested here, **not activated**.
3. **The logic lives in EKS, product-independent:**
   - domain `plan_briefing.py`: parses the plan's `Engineering briefing:` line;
   - application `plan_briefing.py`: derives the reminders;
   - adapter `briefing_reminder.py`: hook input and output.

   The briefing's own domain and application contract is unchanged. **The reminder subcommand never exits 2**, because Claude Code treats exit 2 from a PreToolUse hook as a block. This includes argument errors.

**Plan line convention (what the instruction will ask for):**
- `Engineering briefing: <briefing_id> (<outcome>; scope: <the --path/--context/--ref used>)`;
- or `Engineering briefing: skipped — <reason>`.

A briefing id is the CLI's 32-hex `briefing_id`.

**RED composition** (`tests/test_briefing_reminder.py`; checked: every xfail fails on an ImportError of the missing modules or on the missing `briefing-reminder` subcommand, exit 2):
- **37 strict-xfail cases:**
  - domain ×15: reference forms, several references, skip with a reason, incomplete lines, missing;
  - application ×7: missing, incomplete, silent when recorded or skipped, unknown id, referenced refusal, each reference checked;
  - hook adapter via real subprocesses ×15: remind and exit 0; silent; invented id; refusal; plan-file glob; other tools and files ignored; `EKS_BRIEFING_HOOK=off`; unexpected input ×5; bad arguments ×3 never exit 2; missing log.
- **2 unmarked tests:**
  - the hook never writes the observation log (already true at RED; a property, not a manufactured RED);
  - other CLI usage errors still exit 2 (regression).

## Outcome

**Suite:** 330 passed, exit status 0 (39 in `test_briefing_reminder.py`); architecture guards 11 passed (they now cover the new domain and application modules).

**What exists:**
- `domain/plan_briefing.py`, `application/plan_briefing.py`, `adapters/briefing_reminder.py`;
- `briefing-reminder` registered in `adapters/cli.py`, where this command alone maps its argument errors to exit 0;
- guide `04_agent_integration.md`, with the administrator instructions and **PROPOSAL A** (CLAUDE.md text) and **PROPOSAL B** (settings.json registration).

**Not changed:** `.claude/CLAUDE.md`, `.claude/settings.json`, the briefing domain and application, the classifier, LCOM4 and the pilot.

**Controlled dry run** (real command; the repository log; the **non-authoritative** Membership pilot, disclosed as such):
- `npm run eks:briefing -- --package <pilot> --path app/Contexts/Membership/Domain/Application` gave a briefing (`25df4384…`): 16 critical items, 6 gaps, 1 conflict, package status "draft-validation-instance (NOT authoritative)".
- `--path app/Contexts/Election/X.php` gave a refusal `UNRESOLVED_PATH` (`7a6b1a6f…`), the truthful result for a scope no package covers.
- Both are recorded in `engineering/verification/observations/briefing.jsonl` (the first real records; committed as evidence). The records hold a hash of the task text and repository-relative paths only.
- **The hook, run as proposal B would run it, on five plan variants:**
  - recorded briefing: silent;
  - referenced refusal: reminder naming `UNRESOLVED_PATH`;
  - invented id: reminder;
  - missing line: reminder;
  - skip with a reason: silent;
  - `EKS_BRIEFING_HOOK=off`: silent;
  - misconfigured arguments: exit 0;
  - the log was unchanged by the hook (sha256 compared).
- **What the dry run does not show:** that an agent follows the instruction. The instruction is not active yet, and L1 cannot observe it in any case.

**Recorded mutation run.** Control: unmutated, 237 tests (`test_briefing_reminder.py`, `test_cli_briefing.py`, `test_briefing.py`, `test_architecture.py`; scratch copy). **10/10 killed:**

| # | Change | Killed by |
|---|---|---|
| M1 | a skip without a reason counts as SKIPPED | 6 |
| M2 | list markers and bold no longer tolerated | 3 |
| M3 | UNKNOWN_ID check removed | 4 |
| M4 | referenced refusal not reported | 2 |
| M5 | `EKS_BRIEFING_HOOK=off` ignored | 1 |
| M6 | internal error exits 2 (would block) | 1 |
| M7 | every written file treated as a plan | 1 |
| M8 | consumption note dropped | 1 |
| M9 | bad arguments exit 2 (would block) | 3 |
| M10 | only non-prepared records counted | 2 |

**Deviations (disclosed):**
- **One RED-marked test already passed at RED** ("never writes the log": nothing ran). Its marker was removed **before** the RED commit, and it is reported as an unmarked property test.
- **The first dry-run attempt left the glob unquoted,** so the shell expanded it. The hook exited 0 but checked nothing. It was rerun quoted. Guide 04 and proposal B quote the glob.

**Residual risks:**
- **R-85a:** the plan text is read from `ExitPlanMode`'s `tool_input.plan`. If a Claude Code version carries it elsewhere, the hook stays silent (it never blocks).
- **R-85b:** an `Edit` to a plan file is not checked, only a whole `Write`.
- **R-85c:** a referenced refusal is reminded even when the plan already reports it (redundant).
- **R-85d:** a recorded id shows that a briefing was prepared in this log. It does not show that the briefing fits the plan's scope, or that it was read.
- **R-85d (widened, NF85-5):** besides scope, the check is trivially satisfiable: ids in the committed log are public, anyone can append a "prepared" line, and any skip reason silences it.
- **R-85f (NF85-3):** `UNKNOWN_ID` over-claims when the log is missing, unreadable, or in another worktree.
- **R-85g (NF85-4):** numbered-list, heading, quote and table forms of the line are not recognised.
- **Activation decisions (NF85-6, NF85-8):** live verification of R-85a; whether `.claude/plans/*.md` is in scope; whether the tracked `briefing.jsonl` is committed per story or ignored by git.
- **R-85e (the PKS gap):** only the non-authoritative Membership pilot exists, so for every other context the instructed agent will receive refusals until real packages exist (Q1 unresolved).

## Activation commission, Stage 1: live payload verification (2026-11-27)

**Commission:** "Principal DDD Architect Commission — EKS-85 Activation". It approves A′, approves B conditionally on a live payload check, includes `.claude/plans/*.md`, ignores the local log, and defers EKS-96. **Stage 2 runs only if Stage 1 confirms the contract.**

**Method:**
- Two disposable, non-interactive Claude Code sessions (CLI 2.1.332, `claude -p --permission-mode plan --setting-sources project --model haiku`).
- Each ran in a scratch directory outside the repository, with its own `.claude/settings.json`; the repository's settings were not loaded or changed.
- Only minimal facts were recorded: event, tool, key names, types, lengths, and whether markers were present. No raw payload was stored.
- Cost: about USD 0.13 in total.

**Run 1 (capture hook):**
- Plan mode saved the plan with **`Write`** to `.claude/plans/<generated-name>.md`.
- Payload keys: `cwd, effort, hook_event_name, permission_mode, prompt_id, session_id, tool_input, tool_name, tool_use_id, transcript_path`; `tool_input` keys: `content, file_path`.
- `tool_input.content` held the plan, including the briefing line.
- The reminder received the real payload, exited 0, and stayed silent: correct for a skip with a reason.

**Run 2 (the actual proposal B command, with the `.claude/plans/*.md` glob added):**
- The plan, without a briefing line, was saved with `Write`. The hook fired, and the **model reported the reminder text verbatim** ("PreToolUse:Write hook … This plan names no Engineering Briefing …").
- The plan file **was written**, so the hook did not block. No log file was created, so the hook did not write one.

**Not confirmed:** `ExitPlanMode` is **not available in a non-interactive session**. The model reported that it was absent and that ToolSearch found nothing. So the assumed `ExitPlanMode.tool_input.plan` contract (R-85a) **could not be verified** this way.

**Gate result: NOT PASSED as worded.**
- The commission's contract names `tool_input.plan` on ExitPlanMode, and that is unconfirmed. Per §3 and §9 (1): **STOPPED.**
- `.claude/CLAUDE.md`, `.claude/settings.json` and `.gitignore` are unchanged.
- The plan-file route, which the Principal required (`.claude/plans/*.md`), **is confirmed live end to end.**

**Smallest corrective action (proposed, not taken), one of:**
- **(a)** The Principal runs a 2-minute *interactive* disposable session with the capture hook, which confirms or refutes `ExitPlanMode.tool_input.plan`. Then Stage 2.
- **(b)** The Principal accepts the confirmed `Write → .claude/plans/*.md` route as the live contract. Stage 2 activates with it; ExitPlanMode coverage stays as unverified best effort (silent if the shape differs, never blocking; R-85a stays open).

## Activation commission, Stage 2 (2026-11-27; Principal choice (b))

**Decision:** the live-confirmed `Write → .claude/plans/*.md` route is the operational contract. `ExitPlanMode` coverage stays best effort and unverified (R-85a). EKS-96 is deferred.

**Changes (one activation commit):**
- `.claude/CLAUDE.md` +8 lines: A′ verbatim from the review, dated 2026-11-27, directly after the EKS-77 paragraph. No other line changed.
- `.claude/settings.json` +9 lines: one new PreToolUse entry (`ExitPlanMode|Write`, globs `docs/plans/*-plan.md` and `.claude/plans/*.md`, `|| true`). **No existing line removed** (the diff contains additions only). The JSON is valid.
- `.gitignore` +3 lines: `/engineering/verification/observations/briefing.jsonl` only. The other observation files are still not ignored (checked: assessments, decisions, lcom4, test-presence).
- **The log is untracked** with `git rm --cached` (**Principal answer: "Untrack, keep history"**).
  - **Why:** an ignore rule has no effect on a tracked file, and the EKS-85 dry-run commit had made it tracked. This was a discrepancy the commission did not foresee, so it was raised as a question before acting.
  - **Kept:** the local file (2 records) and history (`70767cec1`).
- **Guides:**
  - `eks_briefing/04` (status ACTIVE; administrator instructions; active text; pitfalls widened);
  - `eks_briefing/00`;
  - a pointer row in `knowledgeos/00_index.md`.

**Verification: test evidence.** Suite 330 passed (exit 0); architecture guards 11 passed.

**Verification: active registration.** The command was extracted from `settings.json` and run with `bash -c` as Claude Code would run it:

| Case | Result |
|---|---|
| 1. missing line (`.claude/plans`) | reminder |
| 2. unknown id | reminder |
| 3. referenced refusal | reminder (`UNRESOLVED_PATH`) |
| 4. recorded valid reference | silent |
| 5. `EKS_BRIEFING_HOOK=off` | silent |
| 6. wrong project directory + garbage input | rc 0 |
| 8. `docs/plans/*-plan.md` route | reminder |
| unrelated `Write` | silent |
| ExitPlanMode (simulated) | reminder |

- **All runs exited 0.** The log was unchanged (sha256).
- **`git check-ignore -v`:** `.gitignore:45:/engineering/verification/observations/briefing.jsonl`.

**Verification: live operational evidence.** This is Stage 1 only: the `Write → .claude/plans` route, in disposable sessions. **The activated repository registration was not exercised in a live session within this commission.** The table above runs the identical command outside Claude Code.

## Purpose
The agent obtains and applies a briefing at planning, extending the EKS-77 planning step (DEC-1 §10, L1).

## Scope
- The L1 instruction text: what input the agent supplies, and how a refusal is handled.
- Optionally, a non-blocking reminder hook with an off switch (`EKS_BRIEFING_HOOK=off`).
- A skipped briefing becomes visible in the plan.

## Non-goals
- No L2 checks.
- No L3 blocking.
- No context-size work.

## Dependencies
- EKS-82 … EKS-84 reviewed.
- Separate Principal authorisation of the instruction text.

## Acceptance criteria
- The instruction names the input and the refusal handling.
- The hook (if any) never blocks and is switchable.
- A dry run shows the agent can obtain a briefing for a Membership task.

## Verification and evidence
- Hook script test; a recorded dry run.

## Stop conditions
- The instruction cannot be stated without implying enforcement.

## Documentation
- `developer_guide/eks_briefing/04_agent_integration.md`.
- **Administrator instructions:** hook and settings change, disable switch, rollback.

## Rollback or disable
- Revert the instruction commit; switch the hook off.

## Architectural constraints (all S3 slices; D-S3 §6)
- **Python** for new EKS code. **Reuse** the existing structure at `scripts/knowledgeos/governance/engineering_path/`: domain and application without I/O, adapters for I/O, guard tests. No competing structure.
- **Test-first:** RED tests are committed as strict `xfail` (the EKS-75 convention), then GREEN. An expected failure is never reported as validation.
- **Behaviour:**
  - deterministic: the same input at the same commit gives the same output;
  - inspectable: the output names its sources and commit;
  - safe failure: fail closed, never a partial briefing presented as complete.
- **No new registry.** Reuse `docs/knowledge/schema/bounded-contexts.yaml`, the package-manifest form, the classifier and the observation JSONL format.
- **The Membership pilot (rev 3.5) is a non-authoritative test fixture only** (D-S3-3). Its limitations, selected population, hypothetical assumptions and residuals stay visible wherever it is used.
- **K-1:** dual reading (D-S3-2). Never resolved by assumption.
- **LCOM4 implementations are unchanged during S3.0–S3.4** (D-S3-4).
- **`.claude/CLAUDE.md` is unchanged** until S3.4 is separately authorised (D-S3-5). L2 and L3 are not authorised.
- **Documentation:** developer guide `developer_guide/eks_briefing/NN_*.md` for each implementation slice; administrator instructions whenever hooks, settings, scripts or operational configuration change.

## Carried from EKS-83 (2026-11-28). Planning only; not authorised

- **Review §6 (b), "which items or sources the agent opened" (source reading versus extract consumption, S3.0 §2), was deliberately NOT built in EKS-83.** The CLI cannot observe it, and a self-report command would record a claim, not an observation.
- If EKS-85 instruments agent use, it must state how the fact is observed. Until then, every observation carries `agent_use: "not observed"`.
- **The command is `npm run eks:briefing`** (guide `developer_guide/eks_briefing/02`). It needs `--package` until a product package location (Q1) exists. The `briefing_id` in its output is what a plan should quote.
