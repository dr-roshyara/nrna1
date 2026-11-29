# EKS and the Claude Code harness: how they actually relate (analysis for brainstorming)

| Field | Value |
|---|---|
| **Status** | **ANALYSIS · FOR BRAINSTORMING · NOT A DECISION.** Nothing is changed. |
| **Prepared by** | The EKS session (Claude Code, Opus 5.5) at the Principal's request, which proposed six steps: native harness → integration points → native vs EKS → execution flow → effectiveness → target. |
| **Limitation** | **The author is the agent being analysed.** Observations from this session are first-hand [V], but they are also self-report. Statements about Claude Code's native behaviour are **[D]** (vendor documentation and the harness's own descriptions to the model), not tested per version. Claude Code is version 2.1.332 (Gate 1.9). |
| **Evidence commit** | HEAD at writing (after `dc3908b73`) |
| **Labels** | [V] verified (repository files or this session's observation) · [D] documented · [I] inference · [H] hypothesis · [R] recommendation |

## 1. What Claude Code already provides natively [D unless marked]
| Native mechanism | What it does | Used here? |
|---|---|---|
| **CLAUDE.md files** (user `~/.claude/CLAUDE.md`, project `CLAUDE.md`, `.claude/CLAUDE.md`) | Loaded **in full** into the model's context at session start, as instructions | **Yes. [V]** All three reached this session as instructions: about 18.6 KB + 39.5 KB, plus the user file. |
| **Auto memory** | The agent saves and recalls project notes | **Disabled** (`autoMemoryEnabled: false`) [V]. Replaced by repository files. |
| **Plan mode / `plansDirectory`** | A read-only planning phase and its plan files | `plansDirectory: ./.claude/plans` [V] (31 files). The project rule ES-004.2 says `docs/plans/` (103 files) [V]. **Two plan homes.** |
| **Permissions** (`allow`/`deny`, modes) | Gates tool calls before hooks | **Yes:** 23 deny rules, 9 allow rules [V]. The database deny list is native. |
| **Hooks** (SessionStart, PreToolUse, PostToolUse, Stop, SessionEnd …) | Scripts at lifecycle events. **Only some output channels reach the model:** exit 2 stderr (PreToolUse), `additionalContext`. **Others reach only the user:** `systemMessage`, exit 1 stderr, PostToolUse plain stdout. SessionStart text over 10,000 characters is saved to a file, with only a 2,000-character preview. | **Heavily:** 16 hook commands [V] (§2) |
| **Subagents** (the Agent tool; `.claude/agents/*.md`) | Fresh agents with their own context; the commission text is their only input | **Yes:** 3 KnowledgeOS reviewer agents defined [V]. Every EKS-104 verifier was a general-purpose agent with a written commission [V]. |
| **Skills** (`.claude/skills/*`) | Instructions loaded **on demand** when invoked or matched | 4 role skills exist [V]. **None was invoked in this session** [V]. EKS-103: the roles are bound to the KnowledgeOS lane. |
| **Worktrees** | Isolated checkouts for parallel work | Used for product slices. EKS hooks are blind there (EKS-103 RC-8) [V]. |
| **Tool use** (Bash, Read, Edit …) | The agent runs CLIs and reads files when it decides to | This is the channel the EKS CLIs depend on |
| **Context compaction** | Summarises long sessions | Happened in this session [V]. Hook-injected text is re-injected after compaction (SessionStart:compact) [V]. |

## 2. EKS integration points [V: `.claude/settings.json`, `package.json`, `.husky/`]
| Event | Hook / mechanism | Output channel | Reaches the model? |
|---|---|---|---|
| SessionStart | `inject-context.sh`: MEMORY.md (236 KB) + CONTEXT.md (630 KB) + plan + session log | plain stdout | **Only a 2 KB preview.** This session: **968.6 KB**, saved to a file [V] |
| SessionStart / End | `session-id-log.sh` | none | n/a |
| PreToolUse Bash, PowerShell | `db-safety-check.sh` (EKS-104) | exit 2 + stderr | **Yes.** It blocked this session several times [V] |
| PreToolUse Write, Edit | `project-knowledge-guard.sh` | exit 2 | yes (when it fires) [D/I] |
| PreToolUse Write, Edit | `discipline-gate-reminder.sh`, `ddd-principles-reminder.sh`, `context-route-reminder.sh` | `additionalContext` + `systemMessage`; at most once per day or per session; only for `app/` and `tests/` paths | **Yes, if it fires.** Not seen in this session [V]. Rate-limited, and blind in worktrees (EKS-103 C-3) [V] |
| PreToolUse Write, Edit | `engineering-placement-guard.sh` | exit 1 | **No: user only** [D] |
| PreToolUse ExitPlanMode, Write | `eks_path.py briefing-reminder` | `additionalContext` + `systemMessage` | Yes, if it fires. Not observed in this session [I] |
| PostToolUse Write, Edit | `session-changes-logger.sh`, `claude-code-trigger.sh` (LCOM4 and other advisories) | files; plain stdout | **No** [D] (EKS-103 RC-1) |
| Stop | `session-log-reminder`, `dev-guide-reminder`, `development-status-sync`, `publicdigit-todo-sync` | `systemMessage` / files | **No: user only** [D] |
| Git (husky) pre-commit / post-commit | design gate; test-presence observer | terminal / JSONL | Indirectly, as command output. Post-commit misses worktree commits (RC-8) and `.claude/` tooling (EKS-104) [V] |
| Instruction-only (L1) | CLAUDE.md asks for: `engineering-path:classify`, `eks:briefing`, EP-01 plans, session logs, CONTEXT routing … | the model reads it | **Yes**, as text. Executed only when the agent chooses to [V] |
| CLIs | `eks_path.py` (classify, briefing, rules, principles), `knowledge-lint`, `design-check`, `doc-placement.php` | stdout of a Bash call | **Yes, when run** [V] |

## 3. Native vs EKS: add, duplicate, override, interfere
| Relation | Case | Assessment |
|---|---|---|
| **Adds** (works) | The CLI tools (classifier, briefing, placement); the DB-safety hook; the deny list; commission-based independent review | Reaches the model; it was used and had effect this session [V] |
| **Overrides a working native mechanism with a broken one** | Auto memory is disabled and replaced by **MEMORY + CONTEXT injected at SessionStart**, which arrives as a **2 KB preview of 968 KB** [V]. The native CLAUDE.md channel, by contrast, delivered its 58 KB in full [V]. | **The most consequential finding.** The project's chosen memory channel does not reach the model; the native one it sits beside does. |
| **Duplicates** | Plans: native `plansDirectory` (`.claude/plans`) vs ES-004.2's `docs/plans` [V]. Session state: native compaction and auto memory vs CONTEXT, session logs and MEMORY. | Two homes for one concept. The agent must remember which one governs. |
| **Speaks into channels the model cannot hear** | Stop reminders (`systemMessage`); PostToolUse advisories (plain stdout); the placement guard (exit 1) [D] | The output is produced, but only the human sees it. |
| **Interferes** (by design, with a cost) | DB-safety text matching blocks harmless commands that mention a pattern; this happened 4 times in this session [V]. Five PreToolUse hooks run on every Write or Edit (latency). | Accepted (EKS-104); it makes the agent detour through files. |
| **Unused native capability** | **Skills** (on-demand loading) and **subagent commissions as a standard briefing channel** | **[I]** These match the Principal's "retrieve when relevant" better than injection. They are candidates, not conclusions. |

## 4. Actual execution flow of a session [V from this session unless marked]
1. **Start.**
   - The three CLAUDE.md files load in full: **these instructions shaped every step of this session**, including plans, story-first work, session logs and commit format.
   - SessionStart injection: 968.6 KB → file plus a 2 KB preview, so **MEMORY and CONTEXT were not read unless I read them explicitly**.
2. **Understanding the task.** The input was the Principal's pasted text. Knowledge came from **my own reads and greps** of the repository: the roadmap, the decision record, earlier reports. No EKS mechanism selected it for me.
3. **Planning.**
   - Plans were written to `docs/plans/` because CLAUDE.md says so.
   - The classifier was run because CLAUDE.md says so; this is the one EKS capability used routinely.
   - The briefing was **not** run for any product path, because this session's work was EKS, not product.
4. **Executing tools.**
   - Every Bash call passed through `db-safety-check`, and every Write or Edit through five PreToolUse hooks.
   - **Visible effect on me:** only the DB-safety blocks.
5. **Verification.**
   - The tests I wrote, then **independent subagents with written commissions**: Gates 1.5, 1.7, 1.9, G19-2 and 2.0.
   - **This is where most defects were found:** the exemption leaks, the stdin read and the entry-point layers.
   - The subagents received EKS knowledge **only through the commission text I wrote**.
6. **End.** The Stop hooks' reminders reach the user, not me [D]. I updated the records because CLAUDE.md's checklist says so.

## 5. Architectural effectiveness (this session as evidence; n = 1, self-report)
**What actually shaped the agent's architectural behaviour [V / I]:**
- **Natural-language rules in CLAUDE.md:** process, scope discipline, evidence labels.
- **The Principal's pasted reviews.**
- **Repository documents I chose to read.**
- **Commission texts given to subagents.**
- **One hard guard:** DB-safety.

**What did not reach me or change my behaviour:**
- the SessionStart memory injection;
- the Stop reminders;
- the PostToolUse advisories;
- the rate-limited reminders (not triggered).

**Assessment [I].** In this harness, EKS's **effective** part is:
1. text the model reads at start (CLAUDE.md);
2. CLIs the model chooses to run;
3. hard blocks;
4. commissions written for subagents.

Its **ineffective** part is mostly automated delivery through channels the model cannot hear, plus an overflowing memory injection. The investment has gone into controls and observation; the guidance that works is plain text in the places the model reads.

## 6. Target relationship: options to brainstorm (none decided) [R/H]
| # | Option | Native mechanism it reuses | Note |
|---|---|---|---|
| T-1 | **Claude Code is the runtime; EKS supplies knowledge and CLIs; PKS supplies product facts.** Keep the EKS core runtime-neutral: CLI first, thin Claude adapters (EKS-103 RC-6), with AGENTS.md for other runtimes. | — | The principle the others follow |
| T-2 | **A small start index instead of the 968 KB injection.** A short CONTEXT summary plus pointers, under the 10,000-character cap. | SessionStart; CLAUDE.md | EKS-103 Slice 2 / RC-1. Must stay **separate from the EKS-108 experiment** (Y-7) |
| T-3 | **Task knowledge through the commission.** The EAC or briefing is written into the implementer's or reviewer's commission. | Subagents | The only channel shown to work (EKS-104). It is what EKS-108 tests. |
| T-4 | **On-demand architecture skills,** for example one per bounded context, loaded when the task touches it. | Skills | **[H]** Matches "retrieve when relevant". Needs EKS-108 evidence about *which* knowledge helps before anyone authors it. |
| T-5 | **Hooks only for hard invariants and precise reminders.** Exit 2 for safety; `additionalContext` for a reminder that must reach the model; drop or re-channel what only the human sees. | Hooks | Re-channelling is EKS-103 Slice 2 |
| T-6 | **One plan home.** Align `plansDirectory` with ES-004.2, or document the split. | Plan mode | A small governance decision |
| T-7 | **Do not build** an MCP server, registry or assembler now | — | Consistent with "intelligence before infrastructure" |

## 7. Questions for the Principal's brainstorm
1. Is T-1 (Claude Code = runtime, EKS = knowledge + CLIs + few guards) the relationship we want?
2. Does the overflowing memory injection (§3, second row) get fixed **before** or **after** EKS-108? Fixing it first would change the baseline of the experiment.
3. Should skills (T-4) be the eventual home of task-relevant architecture knowledge, once EKS-108 shows what is needed?
4. Should the hooks that speak only to the user be kept for the human, or moved to model-reaching channels?

## Traceability
- `.claude/settings.json` hooks and permissions; `package.json` scripts; `.husky/`.
- EKS-103 (RC-1, RC-6, RC-8; Slice 2); EKS-104; EKS-108 (Y-7).
- `20261127-0924-eks-architecture-harness-mandatory-path-plan.md` (rev 3: increments deferred; blocking not authorised).
- This session's observations: the SessionStart 968.6 KB preview; the DB-safety blocks; no reminders seen.
