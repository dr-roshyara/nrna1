# EKS operational architecture and functionability diagnosis (EKS-103)

| Field | Value |
|---|---|
| **Status** | **DIAGNOSIS AND PROPOSAL · NOT A DECISION.** "EKS Developer Commission — Operational Architecture and Functionability Diagnosis" (2026-11-29): investigation and proposal only; **implementation authority NOT GRANTED** |
| **Prepared by** | Claude Code (Opus 5.5), the EKS session; not independent. The role audit and the capability inventory were done by two read-only subagents; the author spot-checked the hook delivery mechanisms and `db-safety-check.sh` |
| **Evidence** | repository at HEAD `e8dd82b35` (2026-11-29); EKS-76, EKS-100, EKS-101, EKS-102 records. **No session transcripts** (not granted). The Claude Code hooks reference (code.claude.com/docs/en/hooks) was used for delivery semantics |
| **Labels** | [V] verified · [I] inference · [H] hypothesis · [R] recommendation · [P] Principal decision |
| **Scope** | EKS only. PublicDigit is the environment; **its architecture is not reviewed** |
| **Protected** | EKS-100, EKS-101 and EKS-102 are untouched; no CLAUDE.md, A′, hook or code change |

## 1. Executive diagnosis (Deliverable 1)

**The fundamental problem [I, from §2–§7]:** EKS's capabilities exist, and several run. But EKS has **no model of a PublicDigit engineering task** and **no dependable delivery channel to the model or the reviewer**. Its capabilities are therefore activated by unrecorded instruction-following or by once-per-day reminders, and their outputs often go to channels the model never reads.

Its **roles** are KnowledgeOS-lane personas and workflow-engine strings, **not connected to product work**. Meanwhile the two "roles" that actually operate in PublicDigit were never formalised or supported:
- the Principal deciding;
- fresh sub-agents doing independent review.

**What works [V]:**
- the test-presence observer (691 entries, current);
- the risk classifier (instruction-driven; cited in plans);
- three edit-time reminders that reach the model (`additionalContext`);
- the Membership briefing (narrow);
- the workflow engine and grants (KnowledgeOS lane only; dormant since 2026-09-27);
- the independent-review practice (55 sub-agent review files in October–November; unnamed and unsupported by EKS).

**What does not work [V]:**
1. The **session-start knowledge injection** (about 983 KB) arrives as a **2,000-character preview**. The documented cap is 10,000 characters per hook string, after which output is saved to a file and only a preview reaches the model.
2. The **LCOM4 / observation advisories** after edits go to plain PostToolUse stdout, **which does not reach the model**.
3. The **placement guard** exits 1 with stderr, which reaches **only the user**.
4. The **Stop-hook reminders** (session log, developer guide) use `systemMessage`, which is **user-facing**.
5. The **learning loop** (recommendation → outcome → assessment) ran **once** (2026-08-04).
6. No capability records **consumption** (`agent_use: "not observed"` in every briefing row).
7. **Safety [V/I]:** the **database-safety guard** reads only `$1="$CLAUDE_TOOL_INPUT"`. That variable is **not documented** by Claude Code (input arrives as JSON on stdin). Executed directly with an empty argument and the JSON on stdin, the script **allows** `php artisan migrate:fresh` (exit 0); it blocks only when the command is passed as an argument (exit 2). **The guard protecting "the sacred development database" is very probably inert** (§9, Slice 0).

**Where the most important gap is [I]:** **delivery and task context**, not capability. The chain fails between "executed" and "consumed", and there is no task object to select capabilities by.

**Nature:** primarily an **integration and runtime-delivery** problem, with a **role-operationalisation** gap (the working product roles are informal) and an **observability** gap (no activation or consumption records).

## 2. The actual operational architecture (Deliverable 2) [V unless marked]

```
                         ┌───────────── Claude Code runtime only ─────────────┐
SessionStart ─ inject-context.sh ──► ~983 KB stdout ──► model sees a 2,000-char preview
PreToolUse  ─ discipline / DDD / context-route reminders ──► additionalContext ──► model ✓ (once per day/session)
            ─ briefing-reminder (plans) ──► additionalContext ──► model ✓ (no firing log)
            ─ engineering-placement-guard ──► exit 1 stderr ──► user only ✗
            ─ db-safety-check "$CLAUDE_TOOL_INPUT" ──► $1 empty ──► probably never blocks ✗ (§1.7)
PostToolUse ─ claude-code-trigger → observe.php ──► plain stdout ──► not the model ✗
            ─ session-changes-logger ──► files (for the Stop hooks)
Stop        ─ session-log / dev-guide reminders ──► systemMessage ──► user ✗(model)
            ─ status / TODO sync ──► rewrites product docs silently
                         └────────────────────────────────────────────────────┘
Instruction-only CLIs (any runtime with a shell): classify (no log) · eks:briefing (log) · doc-placement · knowledge-lint
Manual-only CLIs: rules-check · principles · LCOM4/recommendation/outcome/assess/dashboard · link-check · identifier-check · workflow engine
git post-commit (any runtime): test-presence (appends; operating) · observe.php advisories (stdout of `git commit`: reaches the agent only if it commits through Bash)
CI: knowledge-lint/graph (only on docs/knowledge changes; none this month) · design/architecture/deptrac/phpstan gates · NO EKS job (eks_path.py, its tests, observations, doc-placement)
```

| State (the commission's scale) | Examples |
|---|---|
| designed / documented only | C4 platform components; Knowledge Engineer role; capability registry |
| implemented, not integrated | Cohesion capability (tests only); rules-check; principles; link-check / identifier-check |
| executable, instruction-integrated | classify; briefing; doc-placement; workflow engine |
| integrated (hook/CI/git), output reaches the model | three reminders; briefing-reminder; post-commit stdout when committing via Bash |
| integrated, output does **not** reach the model | session injection (preview only); observe trigger; placement guard; Stop reminders |
| regularly operating | test presence; the reminders (once per day); session logger; KnowledgeOS governance (until 2026-09-27) |
| measured for effectiveness | **none** (EKS-100 has started) |

**Proposed but not existing (do not count as capability):** the Review Engine, Session Manager, Knowledge Manager, Drafting Studio, Workbenches (R0081/R0188); the evidence chain (R0187); a capability registry.

## 3. Role operationalisation matrix (Deliverable 3) [V/I]

"Role" means three unconnected things here:
- (a) four `/role-*` skills and three `kos-*` agents (KnowledgeOS lane);
- (b) role strings in the workflow engine (KOS-* items only);
- (c) the six-role vocabulary, adopted with "role ≠ capability ≠ agent ≠ service" (`docs/knowledgeos/reviews/2026-08-19-six-role-operating-model-adoption.md` §2).

| Dimension | Governance | Architecture | Implementation | Verification | Knowledge | Communication |
|---|---|---|---|---|---|---|
| Definition | skill + mandate (proposed) + operating model | skill + mandate (proposed) | skill + mandate (proposed) | skill + agent + mandate | **none adopted** (OWNERS "Knowledge Manager" is a human owner; "Knowledge Engineer" only in an unadopted brainstorm) | operating model §4 (adopted 2026-08-23) + scripts |
| Activation | slash command (human) | slash command | slash command; **self-refuses** (stage-1 pending) | slash command / commissioned subagent | none | none (no hook calls its scripts) |
| Context / knowledge | decision records by hand | decision records, granted files | mandate | commission file list | — | workflow records |
| Capabilities | `workflow-state.php grant` | Claude tools | Claude tools | Read/Grep/Bash/Write | knowledge-lint, eks:briefing (not tied to a role) | operating-model, next-actor, bootstrap scripts |
| Output → delivery → consumer | decision-record notes → Principal | lane reports → Principal | none | PART-B reports → Principal | — | Session Completion Report → human |
| Highest state | **operating in the KnowledgeOS lane** | executable (lane); integrated in 2026-08 KOS items | implemented, **inert** | **operating in the lane**; in PublicDigit operating as an **unnamed practice** (fresh sub-agent + brief) | **documented** | implemented and adopted; **not operating after 2026-08** |
| In PublicDigit | the **Principal directly** | the main session under EP-01 | the main session under EP-01 | ad-hoc review sub-agents (55 files) | — | — |
| Gap location | integration (the lane only) | integration; policy block | activation policy | **definition**: the working practice has no contract, no evidence input and no measure | definition + execution mechanism | activation + integration |
| Effectiveness measure | none | none | none | none | none | none |

**[I] Conclusion:** the gap is **not** in the mandates. It is that **no role is bound to the product's task lifecycle**, and the one product "role" that demonstrably works (independent verification) has **no EKS support** (no context, no evidence input, no output contract, no feedback).

## 4. Capability inventory (Deliverable 4) [V]
| Capability | Trigger | Delivery reaches | Proof of execution | Proof of consumption | Failure point | Lane | Claude-only? |
|---|---|---|---|---|---|---|---|
| Test presence | git post-commit | stream; commit stdout | 691 rows, current | none after 2026-08-04 | consumption / feedback | product | no |
| Risk classifier | instruction | agent stdout | plan citations; no log | plan tier lines | observability | product | no |
| Engineering briefing | instruction + plan reminder | agent stdout + log | 6 rows | plan lines; `agent_use` not observed | applicability (1 package); consumption | product | no |
| Edit-time reminders (discipline, DDD, context route) | PreToolUse | **model** | day/session flags | not observable | frequency (once per day) | product | yes |
| Briefing reminder | PreToolUse on plans | **model** | none (no log) | plans already compliant | observability | product | yes |
| Placement guard | PreToolUse | **user only** | none | none | **delivery** | both | yes |
| Observe trigger (LCOM4 advisories) | PostToolUse | **not the model** | none | none | **delivery** | product | yes |
| Session injection | SessionStart | **2,000-char preview** | every session | none | **delivery (size)** | both | yes |
| Stop reminders | Stop | **user only** | — | — | delivery to the agent | both | yes |
| Status / TODO sync | Stop | files | working-tree changes | — | silent feedback | product | yes |
| doc-placement | instruction | agent stdout | 19 plan mentions | plan placement lines | activation (instruction only) | both | no |
| knowledge-lint / graph | CI (docs/knowledge only), pre-push structural | CI log | CI not triggered this month | none | applicability (portal dormant) | both | no |
| rules-check, principles, link-check, identifier-check | manual | stdout | 0 mentions | none | activation | — | no |
| LCOM4 collector / observer; recommendation → outcome → assessment; dashboard; watch | manual | streams | one loop on 2026-08-04 | one decision | activation / feedback | product | no |
| Cohesion capability (L3–L5) | tests only | — | tests | — | integration | — | no |
| Workflow engine + grants | instruction (CLAUDE.md, AGENTS.md) | stdout / records | 22 KOS items to 2026-09-27 | lane decisions | lane-bound | KnowledgeOS | no |
| Role skills / kos agents | slash / Agent tool | lane files | 2 invocations in 39 sessions (EKS-76) | lane | lane-bound | KnowledgeOS | yes |
| **DB safety guard** | PreToolUse Bash | stderr exit 2 | none | — | **activation (input not read)** | product | yes |

**Discovery:**
- **Claude:** finds EKS through CLAUDE.md prose, three reminder hooks, and a session injection that mostly does not arrive.
- **Other runtimes (Codex via `AGENTS.md`):** told only about `session-bootstrap.php`. Everything else is unreachable except git and CI gates.

## 5. Operational task traces (Deliverable 5) [V, from recorded evidence; no transcripts]

| Step | S-4 (Membership, D-439 → D-441) | GB-4 (Governance, D-443 → D-444) | S-3 (Organisation, D-446 → D-448) |
|---|---|---|---|
| Planning: tier | classify (R2) | classify (R2) | classify |
| Context / knowledge | **briefing ok**; discovery sub-agents (EKS-102) | **refused, MISSING_PACKAGE**; decisions cited by hand | **briefing line reuses a probe's refusal id on a non-existent path** (plan l.7): ritual |
| Role activation | none (main session) | none | none |
| Capability invocation | instruction-driven, unrecorded except the briefing | same | same |
| Review | fresh sub-agent; **caught S4-1 and S4-2 (cited decisions misapplied)** | fresh sub-agent; one finding on D-405 | fresh sub-agent; implementation and test defects plus one undecided question (S3I-8) |
| EKS input to the review | **none** | none | none |
| Human disposition | D-440 / D-441 | D-444 | D-447 / D-448 |
| Feedback to EKS | none | none | none |

**[I] Pattern:**
- EKS participates **only at the plan's first lines** (tier, briefing).
- The **review**, where the errors are actually found, runs with **no EKS input**.
- **Nothing flows back.**

## 6. AI/EKS connectivity diagnosis (Deliverable 6)
| Question | Answer [V/I] |
|---|---|
| How does Claude discover EKS capabilities? | CLAUDE.md prose; three reminder hooks; a session injection that arrives as a 2,000-character preview |
| How are capabilities selected? | **not at all mechanically.** The agent follows the instruction. No task-aware selection exists |
| What triggers them? | instruction (most), hooks (reminders, observe), git (test presence), CI (lint) |
| How is context passed? | CLI arguments chosen by the agent; no task object |
| How is output delivered? | stdout of an agent-run CLI (reliable); `additionalContext` (reliable); plain PostToolUse stdout, exit-1 stderr and Stop `systemMessage` (**do not reach the model**); SessionStart (**truncated to a preview**) |
| Can output be lost or ignored? | yes: four channels above lose it; consumption is never recorded |
| Proof a capability ran | only test presence and briefing write records; classify writes none |
| Proof its output was consumed | **none**, except plan citations |
| Claude-specific | all hooks, skills and agents |
| Usable by other runtimes | all CLIs and git/CI gates, but AGENTS.md advertises only session-bootstrap |
| Are roles connected to tools? | the lane skills are text only. The engine binds role strings, not mandates. Communication has scripts but no trigger |
| Is there an integration architecture? | **no.** Integrations are ad hoc, one per capability, with channel semantics unchecked |

## 7. LCOM4 case study (bounded; EKS-101 untouched)
| Stage | State [V] |
|---|---|
| Methodology and contract | defined (KOS-LCOM4-CONTRACT-001; conformance method ADOPTED) |
| Implementation | three pipelines (A operating code; B experiment; C target design) |
| Canonical status | pending the Principal (EKS-101) |
| Execution | on commit via `observe.php` (A); computed, not persisted |
| Activation | post-commit and the PostToolUse trigger |
| **Delivery** | PostToolUse plain stdout → **not the model**; post-commit stdout → the agent only when it commits through Bash, and only if R1 (> 20) fires |
| Consumption | none recorded |
| Feedback | `outcome-record.php` once (2026-08-04), compared against pre-contract baselines |

**What it demonstrates [I]:** the general failure. A **working computation behind a delivery channel the consumer never reads**, with **no task context** (which classes matter for this slice) and **no consumption record**. Another LCOM4 implementation would not fix it; a working delivery path would.

## 8. Root causes vs symptoms (Deliverable 7)

| Root cause | Evidence | Symptoms it explains |
|---|---|---|
| **RC-1 Channel semantics never checked:** outputs are sent through channels that do not reach the model (oversized SessionStart, PostToolUse stdout, exit-1 stderr, Stop `systemMessage`) | hooks reference; code (`engineering-placement-guard.sh` l.84–85, l.130–131; `claude-code-trigger.sh`); EKS-76 "~2 KB arrives" | LCOM4 not delivered; memory/context not delivered; placement questions unseen |
| **RC-2 No product task model:** EKS knows paths and contexts, not a PublicDigit task (plan, cited decisions, changed files, stage) | plans carry tier and briefing lines; no EKS reader of plans, decision ids or review stage | no capability selection; briefing ritual (S-3); review receives nothing |
| **RC-3 Roles bound to the wrong lane:** role definitions and the workflow engine serve KnowledgeOS; the product's operating roles (Principal, review sub-agent) are informal | §3; 0 PublicDigit role-skill uses; 22 KOS-only work items | "roles do not function"; verification works but unsupported |
| **RC-4 No activation or consumption records** for most capabilities | classify has no log; reminders write flags only; briefing `agent_use` not observed | effectiveness unmeasurable; reminders' value unknown |
| **RC-5 Learning loop without an owner or trigger** | one cycle on 2026-08-04 | feedback absent |
| **RC-6 Integration is Claude-hook-centric; CLI capabilities are under-advertised to other runtimes** | AGENTS.md names only session-bootstrap | other AI runtimes get almost nothing |
| **RC-7 Safety hook input contract wrong** | `db-safety-check.sh` reads `$1`; `CLAUDE_TOOL_INPUT` undocumented; local execution: empty argument → exit 0 | the development database is likely unprotected by the hook |

## 9. Target operational architecture (Deliverable 8): the smallest one [R]

**Five elements, all reusing what exists:**
1. **Task context = the plan file, read, not reinvented.** The plan already holds the risk tier, the briefing line and the cited decision ids. A small EKS reader extracts the task context: plan path, stage, cited `D-` ids, named paths. **No new task store.**
2. **Capabilities = EKS CLI commands with a minimal contract in code:** inputs, output, exit codes, product-supplied paths (R-101). **No registry yet** (R-42; AIP-04 canonical discovery is first).
3. **Delivery through channels that reach the consumer:**
   - (a) agent-run CLI stdout;
   - (b) PreToolUse `additionalContext`;
   - (c) the **review commission text** for sub-agents;
   - (d) SessionStart **under 10,000 characters** (a pointer page, not 983 KB).

   Every other channel is treated as user-only or lost.
4. **Observation per capability run:** one JSONL row (activation, inputs, execution result, output id, delivery channel). **Consumption** is recorded by the consumer **citing the output id** in its artifact (plan or review), and a check counts citations. This covers the eight failure classes.
5. **Runtime neutrality:** CLI first. Hooks are Claude adapters only, and AGENTS.md lists the CLIs.

## 10. Minimal implementation sequence (Deliverable 9) [R; each slice needs its own authority]

| Slice | 0 · DB-safety hook input (urgent, safety) | 1 · Decision evidence at review | 2 · Delivery-channel repair | 3 · Review-commission contract | 4 · Measurement at review |
|---|---|---|---|---|---|
| **Problem** | the guard likely never sees the command | errors are cited-decision misapplication caught at review; review gets no evidence | outputs lost in non-model channels | the working verification practice has no contract | LCOM4 computed, not delivered |
| **Evidence** | §1.7, RC-7 | §5; EKS-102 §4 | RC-1 | §3, §5 | §7 |
| **Capability** | read `tool_input.command` from stdin JSON; **fail closed** if unparsable | `eks:decision-evidence`: cited ids → verbatim rows, `file:line@commit`, header status, citing rows (not interpreted) | session pointer page (< 10k chars); observe advisories via `additionalContext`; placement guard via `additionalContext` | a review-brief template: scope, plan, evidence ids, required citation of evidence ids | `eks:measure` (after D-S3-4): canonical LCOM4 for changed classes, stamped |
| **Trigger** | PreToolUse Bash | the review commission (the reviewer runs it, or the commissioning session attaches it) | existing hooks | review commissioning | the review commission |
| **Inputs** | stdin JSON | plan path; designated record path (product input); HEAD | — | plan, evidence outputs | changed files, contract version |
| **Output** | block with reason | Markdown + JSON artifact with id | model-visible context | brief | observation artifact |
| **Delivery** | exit 2 / `permissionDecision` | CLI stdout to the reviewer; artifact path in the brief | `additionalContext` | commission text | as slice 1 |
| **Consumer** | the agent | the reviewer (and the planning agent) | the agent | the reviewer | the reviewer |
| **Verification** | RED tests with real hook JSON | RED tests on fixture records (verbatim, citing rows, unresolved ids, missing record = exit 2) | RED tests on hook output JSON | review reports cite evidence ids | parity per D-S3-4 |
| **Feedback** | blocked-command log | own observation stream (8 classes) | firing log | citation count | stream |
| **Risk** | false blocks (mitigated by allow rules) | read as authority (mitigated: verbatim only, "records, never decides") | **contaminates EKS-100** (changes what agents see) | ritual citation | score read as verdict |
| **Benefit** | the sacred database protected | errors found before or at review with less discovery effort | existing capabilities start reaching the model | the working role gets a contract | the Principal's LCOM4 gap closed at review |
| **Success criteria** | the hook blocks real `migrate:fresh` input in a test; zero false allows | in ≥ 3 consecutive reviews: artifact produced, cited by the reviewer, delivery recorded; any decision misreading surfaced before acceptance | the model receives the outputs (verified by test fixtures) | review reports cite evidence ids | values delivered with provenance |

**Order [R]:**
- **Slice 0 now** (safety; independent of EKS-100's knowledge delivery).
- **Slice 1 next** (no binding change: the CLI plus the review brief).
- **Slice 3 with slice 1.**
- **Slice 2 only after EKS-100 closes, or as a declared confound** (it changes what agents see).
- **Slice 4 after D-S3-4.**

## 11. Principal decision register (Deliverable 10)
- **PD-1:** accept the diagnosis (RC-1 … RC-7) as the basis for EKS work.
- **PD-2:** **authorise Slice 0 urgently** (the DB-safety hook input fix). It is a hook and settings change, test-first.
- **PD-3:** commission Slice 1 (story and plan first) with Slice 3.
- **PD-4:** timing of Slice 2: after EKS-100, or now as a recorded confound.
- **PD-5:** formalise the product's Verification practice as the first operational role (a contract, not a persona), rather than activating the lane skills in product work.
- **PD-6:** keep Knowledge and Communication as documented-only roles until a slice shows need.
- **PD-7:** AGENTS.md: advertise the EKS CLIs to other runtimes (a binding change; separate approval).
- **PD-8:** transcript access for measuring consumption (if wanted), under the EKS-102 boundaries.

## 12. Explicitly deferred (Deliverable 11)
- A capability registry: only after AIP-04 / R-42 canonical discovery, and after slices show the need.
- MCP, API or service; new agents; six autonomous role agents; the C4 components.
- The workflow engine in product work.
- Kernel extraction.
- L2/L3 enforcement.
- Rewriting A′ (EKS-100 running).
- More knowledge packages (EKS-99 held).
- The learning-loop revival: no owner until a slice produces consumption data.

## 13. Evaluation against the commission's seven questions
1. **Why EKS does not participate reliably:** RC-1, RC-2, RC-4.
2. **Why the roles do not function:** RC-3; the working role is unsupported.
3. **Where the chain fails:** delivery and consumption; task context.
4. **The missing architecture:** a task context read from the plan, model-reaching delivery, and run/consumption observation (§9). **Not a platform.**
5. **Connect before building:** the classifier and briefing (keep); the observe advisories, placement guard and session injection (re-channel); decision evidence (new but small).
6. **Smallest proof:** Slice 1 + 3.
7. **Measurement:** each slice's own eight-class observation, plus EKS-100.

## 14. Limits
- No transcripts, so consumption is inferred from artifacts only.
- Hooks were not executed in Claude Code. The DB-safety conclusion rests on the documentation plus the script's behaviour when executed directly; **confirm with a live test before relying on it either way**.
- The role mandates live in an excluded lane and were read by pointer only.
- The capability inventory was done by a subagent; delivery claims were spot-checked against code.
- Stop-hook `systemMessage` reaching the model is **undocumented**: treated as user-only.

## Sources
- `.claude/settings.json`; `.claude/scripts/*`; `.claude/skills/role-*`; `.claude/agents/kos-*`; `AGENTS.md`; `.codex/`.
- `package.json`; `scripts/knowledgeos/governance/engineering_path/`; `scripts/observations/`; `.husky/`; `.github/workflows/`; `engineering/verification/observations/*.jsonl`.
- `docs/knowledgeos/reviews/2026-08-19-six-role-operating-model-adoption.md`; `docs/knowledgeos/governance/2026-08-22-KOS-OPERATING-MODEL-001-final-operating-model.md`.
- The decision record (D-439 … D-448); the plans and reviews of S-4, GB-4 and S-3.
- EKS-76, EKS-100, EKS-101, EKS-102 records.
- Claude Code hooks reference (code.claude.com/docs/en/hooks).
