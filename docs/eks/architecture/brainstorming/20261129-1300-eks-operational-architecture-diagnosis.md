# EKS operational architecture and functionability diagnosis (EKS-103)

| Field | Value |
|---|---|
| **Status** | **DIAGNOSIS AND PROPOSAL · REVISION 2 · NOT A DECISION.** Revision 1 (`d9d247f2f`) answered "EKS Developer Commission — Operational Architecture and Functionability Diagnosis". **Revision 2** adds what the Principal's review of the EKS-103 plan requires (2026-11-29):
• the lane comparison in the Principal's dimensions (§15);
• a five-way classification of architectural elements (§16);
• the full Slice 1 design (§17);
• an eight-class observation model (§18);
• a failing-test specification (§19);
• transcript evidence (§20);
• the author's disagreement on Slice 0 (§21);
• an independent review (recorded separately).
**Implementation authority NOT GRANTED.**
**Revision 2.1 (2026-11-29): evidence corrections per Gate 1 PD-1. Read §22 first.** It corrects §1.7, §2, §4, §5, §8, §20 and §21 where they overstate. §17–§19 are superseded by `20261129-1800-eks-103-slice-1-revision-3-design.md`. |
| **Prepared by** | Claude Code (Opus 5.5), the EKS session; not independent. The role audit and the capability inventory were done by two read-only subagents; the author spot-checked the hook delivery mechanisms and `db-safety-check.sh` |
| **Evidence** | repository at HEAD `e8dd82b35` (2026-11-29); EKS-76, EKS-100, EKS-101, EKS-102 records. **No session transcripts** (not granted). *Superseded: the Principal later granted read-only transcript access with conditions (EKS-103 story, decision register). §20 uses it. See §22 C-4.* The Claude Code hooks reference (code.claude.com/docs/en/hooks) was used for delivery semantics |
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
| **RC-8 (revision 2, [I]) Edit-time capabilities are bound to the main checkout, while product code is written in worktrees** | §20: 10 PreToolUse deliveries against 1,757 writes | reminders almost never fire during product development |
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

---

# Revision 2 (2026-11-29): additions required by the Principal's review of the EKS-103 plan

## 15. Lane comparison (the Principal's dimensions) [V unless marked]

| Dimension | KnowledgeOS research lane | PublicDigit product lane |
|---|---|---|
| Primary purpose | research, theory extraction, knowledge governance, EKS development | operational product engineering |
| Role activation (actual) | `/role-*` skills and `kos-*` agents invoked by the human; workflow-engine REGISTERs (architecture 32, verification 29, implementation 11, governance 3) on 22 KOS-* items; **no activity after 2026-09-27**. The theory-extraction workspace runs a different, document-defined role split (Principal / ChatGPT / RPA, its `Rules.md` Rule 9) | no role construct. The main session plans and implements under EP-01; the **Principal decides** (decision rows); **fresh sub-agents review** (55 review files, Oct–Nov) |
| Capability execution (actual) | workflow engine, grants (144), placement resolver, write guard (session-specific) | classifier (instruction), briefing (6 runs), test presence (every commit), reminders (once per day or session); observation advisories not delivered |
| Workflow integration | the engine is the lifecycle (START needs a handoff and a human act; closure by governance), when used | plan → Principal approval row → implementation → independent review → acceptance row; **not modelled by any EKS mechanism** |
| Evidence delivery | lane reports → decision record → Principal | EKS outputs reach the **planning** agent only (CLI stdout); the **reviewer receives no EKS input** (§5; §20) |
| Feedback | decision-record dispositions; ChatGPT challenge rounds (theory workspace) | review findings → Principal rows → fixes; **nothing flows back into EKS** |
| Operational effectiveness | not measured | not measured (EKS-100 started) |

**[I] Neither lane is "more mature" in general.** Each operates the mechanism it actually uses:
- **the research lane:** document-defined roles and, until September, the workflow engine;
- **the product lane:** plans, decision rows and independent review.

EKS's governance mechanisms were built for, and only connected to, the first.

## 16. Architectural elements: five-way classification (the Principal's scale)

| Element of the target (§9) | Classification | Evidence | Why an existing mechanism does / does not suffice |
|---|---|---|---|
| Task context | **exists, not operationally connected** | plans carry tier, briefing line and cited `D-` ids (S-4 plan: 28 distinct ids) | **reuse the plan;** only a reader is missing. A new task store is **not justified** |
| Capability contract | **exists partially / inconsistently** | each EKS CLI has its own argument and exit-code conventions (briefing: 0/1/2/3; classify: printed tier) | **reuse:** state the contract per command in code and tests. A registry is **not justified** (R-42; AIP-04 discovery first) |
| Decision evidence retrieval | **missing and demonstrated to be necessary** | `--ref` resolves only package-held ids (EKS-102 §2.3); review receives nothing; S4-1 / S4-2 caught only after implementation | the briefing cannot serve it without packages (EKS-99 held). A **small new command** is the minimum |
| Delivery to the planning agent | **exists and works operationally** | CLI stdout; `additionalContext` (3 reminders) | reuse |
| Delivery to the reviewer | **missing; necessary** | reviews are sub-agents briefed by text; no EKS artifact in any brief (§20) | **reuse the review brief as the channel:** a brief template line, no hook, no new mechanism |
| Session-start knowledge | **exists, not operationally connected** (truncated to a 2,000-character preview) | hooks reference cap; EKS-76 | reuse the hook with < 10k characters (Slice 2; EKS-100 timing) |
| Post-edit observation delivery | **exists, not operationally connected** (PostToolUse plain stdout) | hooks reference; `claude-code-trigger.sh` | reuse the hook with `additionalContext` (Slice 2) |
| Run observation | **exists partially** (briefing and test presence log; classify does not) | `briefing.jsonl`, `test-presence.jsonl` | reuse the JSONL observation convention |
| Consumption evidence | **missing; necessary** to measure anything | `agent_use: "not observed"` everywhere | the cheapest form is **citation of an output id in the consumer's artifact**, counted from the repository. No new infrastructure |
| Role runtime for Verification | **exists as an unnamed practice** | 55 review files; briefs vary | reuse the practice; add a **brief contract** (Slice 3) |
| Role runtime for Knowledge / Communication | **not justified by evidence** (now) | no product need observed | defer |
| Capability registry; MCP/API; orchestration engine; new agents | **not justified by evidence** | — | — |

## 17. Vertical Slice 1: "Decision evidence delivered to the independent review" (design only)

**Trigger (a defined engineering event):** a PublicDigit slice enters **independent review**, i.e. the commissioning session writes the review brief. The brief instructs the reviewer to run the capability (or the commissioning session runs it and attaches the artifact path). **No hook.**

**Input (already present in the work):**
- **The plan path:** the decision references are the `D-<n>[a-z]?` tokens cited in the plan.
- **The designated decision record path(s):** a **product input** (R-101: PKS supplies, EKS stays product-independent). EKS hard-codes none.
- **The commit:** HEAD by default.

**Capability (read-only, deterministic):** `eks_path.py decision-evidence` (Python EKS, hexagonal: the domain parses rows; the adapter reads files at a commit).
1. Extract the cited ids from the plan; **list them with the plan lines** where they occur.
2. For each id, locate **table rows whose first cell is exactly that id** in the designated record(s).
3. Emit the row **verbatim** (no paraphrase, no normalisation beyond what the record contains), with `file:line@commit`, the **record's header status line** verbatim, and the row's own capacity/date cell verbatim.
4. **Later references:** rows **after** it whose text cites the id, **listed with their ids and lines, and with a flag when their text contains amend/supersede/replace/withdraw/revoke/defer wording**. This is a *wording match*, explicitly **not** a supersession claim.
5. **Classify each id's resolution** (below). Never judge compliance.

**Resolution outcomes (the Principal's failure distinctions):**

| Outcome | Condition | Output |
|---|---|---|
| `RESOLVED` | exactly one matching row | verbatim row + provenance |
| `NOT_FOUND` | no matching row in any designated record | the id, plan lines, "not found in <records>" |
| `SOURCE_UNAVAILABLE` | a designated record is missing or unreadable at the commit | which record, why; **exit 2** for the run |
| `AMBIGUOUS` | more than one matching row (in one or across records) | all candidates, verbatim, no choice |
| `LATER_REFERENCES` | resolved, and later rows cite it with amend-type wording | the row plus the later rows' ids and lines; the label says "later references with amend-type wording; supersession not determined" |
| `CONFLICT_SIGNAL` | the plan cites two ids where one later row's amend-type wording names the other | both rows and the linking row, verbatim; "possible conflict; not adjudicated" |

`CONFLICT_SIGNAL` is the smallest mechanical approximation of the D-388/D-439 case. **[H]** Whether it fires usefully must be shown on real plans, so it can be dropped if it is noise.

**Output:**
- a **Markdown** artifact for the reviewer;
- **JSON** with the same content;
- an **evidence id** (hash of plan path + cited ids + commit + record paths).

**Delivery:**
- the reviewer's tool output (if the reviewer runs it); or
- the artifact path written into the brief by the commissioning session.

**Both channels reach the consumer** (CLI stdout; the brief text).

**Consumer:** the independent reviewer (and the planning agent, if run at plan time).

**Feedback:**
- one **observation row** per run (§18);
- **consumption = the review report cites the evidence id**, which a counting command checks from the repository (no transcripts needed).

**Authority boundary:** the capability **records, never decides**. It never says "the plan complies" or "D-x is superseded"; amend-type wording is shown, not interpreted (R0188; EKS-102 C-3).

## 18. Eight-class observation model (for Slice 1; independent of EKS-102's taxonomy)

| # | Class | Observable evidence | Classification rule | Cannot be inferred | Example | Ambiguity with |
|---|---|---|---|---|---|---|
| O-1 | **not activated** | a review report exists for a slice whose plan cites `D-` ids, but no observation row for that plan and commit | review exists ∧ no run row | why (forgotten, judged unnecessary) | GB-4-like review without a run | O-2 if a run exists for another plan |
| O-2 | **activated incorrectly** | a run row whose plan path ≠ the reviewed plan, or a commit unrelated to the reviewed branch | row present ∧ inputs mismatch the review | intent | run on an old plan revision | O-3 |
| O-3 | **incomplete context** | the run's cited-id set ≠ the ids in the plan at the review commit | set difference ≠ ∅ | whether the missing ids mattered | the plan was revised after the run | O-2 |
| O-4 | **execution failure** | exit 2/3, or any `SOURCE_UNAVAILABLE` outcome | exit code or outcome | — | the record moved | — |
| O-5 | **unusable artifact** | the run succeeded but the artifact is empty for ids that exist, or has outcomes contradicted by a check | per-outcome verification fails | usability to a human | parser misses suffixed ids | O-4 |
| O-6 | **wrong or no delivery** | no evidence id in the review brief, and the reviewer did not run it | brief lacks the id ∧ no reviewer-side run | — | artifact produced but not passed | O-7 |
| O-7 | **delivered but not consumed** | the evidence id is in the brief, but the review report cites neither the id nor any of its rows | delivered ∧ no citation | **whether the reviewer read it**: **delivery ≠ consumption**; absence of citation ≠ non-reading | — | O-8 |
| O-8 | **consumed without value** | the report cites the evidence id, **and** a decision-misapplication finding on a cited id is **later** confirmed (acceptance-row fix) that the review missed | citation ∧ later-confirmed miss | that the evidence caused anything (correlation only) | — | — |

**Success** is the absence of O-1 … O-8, with the report citing the evidence id. **Value** (beyond the model) is judged by the Principal (EKS-100 P-columns).

**Measurement limits:**
- citation is a proxy for consumption;
- "value" is not provable from artifacts;
- small n.

## 19. Failing-test specification (RED first; to be refined against the code when authorised)

| # | Test (fails today: no command exists) | Fixture | Expectation |
|---|---|---|---|
| T-1 | an unresolvable reference | plan cites `D-999`; the record lacks it | `NOT_FOUND`, with plan lines |
| T-2 | source unavailable | the designated record path is absent at the commit | `SOURCE_UNAVAILABLE`; exit 2; no partial "resolved" output |
| T-3 | ambiguous status | the record header reads "PROPOSED … not ratified" | header status shown **verbatim**; no derived status word |
| T-4 | later amend-type references | a row cites `D-388` with "amends"/"refines" wording | `LATER_REFERENCES`, listing the row id and line; **no** "superseded" claim |
| T-5 | conflict signal | plan cites `D-1` and `D-2`; a later row says "D-2 refines D-1" | `CONFLICT_SIGNAL` with all three rows verbatim; "not adjudicated" |
| T-6 | incomplete evidence | plan cites `D-1`, `D-1a` (suffixed) and `D-84a` | all three handled; suffixed ids not truncated to `D-1` / `D-84` |
| T-7 | duplicate rows | two rows with first cell `D-5` | `AMBIGUOUS`, both rows, no choice |
| T-8 | verbatim fidelity | a row with Markdown, `<br>` and quotes | artifact text byte-equal to the source cell(s) |
| T-9 | traceability | any resolved id | `file:line@commit` present, and `git show <commit>:<file>` line equals the emitted row |
| T-10 | delivery and consumption observation | a run writes one observation row; the consumption checker reports `delivered` only when the id is in a given brief, and `consumed` only when cited in a given report | delivery is never counted as consumption |
| T-11 | product independence | no PublicDigit path or record name in EKS code; the record path is an input | architecture guard test |
| T-12 | false-positive guard | `D-` tokens in code spans (e.g. `PD-1`, `GD-2`, `TDD-3`) | not treated as decision ids |
| T-13 | determinism | the same inputs at the same commit | identical artifact and evidence id |

The architecture guards follow the existing EKS conventions (domain stdlib-only, application without I/O, adapters do I/O; `tests/test_architecture.py`).

## 20. Transcript evidence (read-only; the Principal's conditions applied)

**Method:**
- A read-only subagent streamed 16 session transcripts from 2026-11-20 onward. The EKS investigation session was excluded.
- Two **product** sessions were analysed in depth (`1956815c`: 526 MB, 66 subagents; `7d2eabfc`: 46 MB). Three KnowledgeOS sessions were analysed for role and workflow counts only.
- Privacy: engineering excerpts only, of 30 words or fewer, and no personal data.
- EKS-102's findings and EKS-100 were not touched.

| Capability / role | Observed activations | Delivered to the model (observed) | Consumption (observed) |
|---|---|---|---|
| Risk classifier | **28** (product, all from 2026-11-27) | yes (CLI output) | **yes:** tiers cited in plans and evidence (14 of 20 plans since 11-20) |
| `eks:briefing` | **4** (2 succeeded, 2 refused) | yes | 6 plan lines; **reviewers: 0** |
| Briefing-reminder hook | 3 | yes (additional context) | refusal reported afterwards (**inferred**; it was already in the command output) |
| Discipline-gate / DDD reminders | 4 / 3 | yes | **none observed** (0 mentions) |
| Context-route reminder | 0 | — | — |
| Observe trigger (PostToolUse) | **77** | **not observed** (plain hook output) | unattributable |
| Session-start injection | 23 deliveries (analysed sessions) | **2 KB preview of 0.9–1 MB; full file opened 0 times** | none |
| Stop reminders | about 874 | user-facing | unattributable |
| `doc-placement.php` | 12 | yes | unclear |
| bootstrap / workflow-state / next-actor / observe / operating-model / lint / graph / LCOM4 / rules / principles | **0** | — | — |
| `/role-*` skills | **0** | — | — |
| `kos-*` agents | 51, **KnowledgeOS lane only** | yes | lane only |
| Product independent reviewers | about 30 review subagents | **EKS input in briefs: 0 of 47** subagent briefs | **reports citing EKS output: 0** |
| Knowledge discovery | about 13 + 9 discovery or inventory subagents | — | vs 4 briefing calls |
| DB-safety hook | **0 outputs; 0 destructive commands issued** in the window | — | **never put to the test.** Transcripts can neither confirm nor refute inertness (blocks from another hook are visible, so a block would have been seen) |

**New findings:**
- **[V]** **Hooks were nearly silent against the write volume:** 10 PreToolUse deliveries against **1,757 writes** (206 new `app/`/`tests/` files) in `1956815c`.
  - **[I] Likely cause: development happens in git worktrees outside the project folder** (e.g. `nrna1-s3`, `nrna1-gb4`), which path-based hook matchers and script checks do not see.
  - **If confirmed, this is a further activation root cause (RC-8): the edit-time capabilities are bound to the main checkout, not to where product code is written.**
- **[V]** The **classifier is the one capability with clear observed consumption.** It is instruction-carried, fast, returns an answer, and is cited. This supports the §9 principle that a capability is used when it answers a need at the point of work.
- **[V]** **Review receives no EKS input.** 0 of 47 briefs, and 0 reports citing EKS output. This confirms the Slice 1 gap directly.
- **[V]** **Context compaction** (8 post-compaction starts in `1956815c`) breaks continuity. The agent's own claim "every attempt was refused" was wrong because the earlier successful briefings were lost to compaction. **Agent self-reports are not evidence of EKS use** (as EKS-100 already assumes).

**Limitations:**
- 2 product sessions, one dominant.
- EKS tooling existed only from 2026-11-27 (about 1.5 days of briefing evidence).
- Silent successful hooks leave no record.
- Regex counts.
- Worktree effects are inferred.
- Reviewer reads of plan files were not traced.

## 21. Disagreement: Slice 0 (DB-safety hook) should not wait for Gate 2

**The Principal's register says** "Production changes: not authorised" and "EKS-103 implementation: not authorised". **I disagree on one item.**
- **The DB-safety hook (RC-7) is not an EKS feature.** It is an existing safeguard for the development database, which the project calls sacred, and it is very probably inert today (§1.7).
- **Waiting for Gate 2 leaves the database unguarded** for the whole of EKS-103 and EKS-101.
- **[R] A separate, immediate Principal decision on Slice 0 only:**
  - read the hook input from stdin;
  - fail closed if it cannot be parsed;
  - test-first, with a live check;
  - no EKS-100 effect (it changes no knowledge delivery).
- **If the Principal prefers to wait,** the interim mitigation is behavioural: no destructive artisan command is run in any session. That is already a standing rule in CLAUDE.md.

**Agreed without reservation:**
- EKS-101's LV fixes and P-1 … P-6 are **not** handled in parallel: file separation is not decision separation (my earlier proposal was wrong).
- No EKS-103 implementation before Gate 1.

---

# Revision 2.1 (2026-11-29): evidence corrections (Gate 1, PD-1)

## 22. Corrigendum (the earlier text stays as history; where they differ, this section governs)

The Principal accepted the diagnosis at Gate 1 (PD-1), **subject to these evidence corrections**. They follow the independent review (`20261129-1500-eks-103-independent-review.md`).

| # | Where | Was | Corrected statement | Label | Review |
|---|---|---|---|---|---|
| C-1 | §1.7, RC-7, §21 ("unguarded"; "only interim protection is behavioural") | The database was unguarded. | **The hook layer was inert; the permission layer was partial.** `permissions.deny` blocked the artisan `migrate:fresh*`, `migrate:refresh*`, `db:wipe*` and `migrate --seed*` prefixes. It did **not** block `db:seed`, env-prefixed, wrapped or sail forms, or other runtimes. Its handling of compound commands is Claude Code–internal and was not tested. **Status since EKS-104 (`9530854c8`):** the hook reads stdin; `db:seed` is in the deny list; 57 tests; a live block was observed. | [V] (settings, tests, live block); deny-list matching internals [D] | OD-1 |
| C-2 | §1 list, §4 row "Test presence" ("691 rows, current"; "works") | Test presence works and is current. | **Withdrawn.** Test presence observed **3 of the last 40 product-code commits**. All 37 misses were side-branch (worktree) commits; 40/40 recent main-branch commits were observed. The worktree copies of the stream stay at 58 rows. "691" is the uncommitted working-tree count, fed mainly by docs and KnowledgeOS commits (the committed copy has 58). **RC-8 is therefore [V] at git level** (test presence; `observe.php` post-commit). The worktree *cause* is a strong inference [I]. | [V] git level; [I] cause | OD-2, OD-15 |
| C-3 | RC-8, §20 ("10 deliveries vs 1,757 writes") | Hooks were nearly silent against write volume. | **The denominator was wrong.** The discipline and DDD reminders fire at most once per calendar day (shared across sessions), and context-route once per session. The fair measure is *days fired vs days with eligible writes*; it has not been computed. **Mechanism [V] from code:** the scripts `cd` to the main checkout and strip `getcwd()`, so absolute worktree paths never match `^app/`. **Magnitude [I].** | mechanism [V]; magnitude [I] | OD-3 |
| C-4 | Header "Evidence"; §14 "No transcripts"; PD-8 | No transcripts were used. | Transcript access was **granted with conditions** by the Principal's plan review (recorded in the EKS-103 story's decision register). §20 uses 16 transcripts under those conditions. PD-8 is **moot**. The header and §14 statements are history. | [V] | OD-4 |
| C-5 | §1 items 2–4, RC-1, and `CLAUDE_TOOL_INPUT` being undocumented | Labelled [V]. | **Relabelled [D] (documentation-based)**: PostToolUse stdout does not reach the model, exit-1 stderr is user-only, and `systemMessage` is user-facing. Item 1 (SessionStart preview) stays [V] through the §20 transcript observation. **The stdin contract is now [V] live** (EKS-104: the hook reading stdin blocked a real call in this session; exit-2 stderr reached the model). The rest still awaits a harmless live channel probe, which is the first RED step of Slice 2. | [D] / [V] as stated | OD-9 |
| C-6 | §8 RC table | Root causes listed independently; "never checked" | RC-1, RC-7 and RC-8 share **one root**: hook and git adapters were never tested against the runtime's real input, output and working-directory behaviour. "Never checked" is too strong: exit-2 semantics were fixed on 2026-07-12, and the sibling hooks read stdin. §2 omitted `project-knowledge-guard.sh` (exit 2, which reaches the model) and the `session-id-log` hooks. | [V] | OD-11 |
| C-7 | §5 S-3 row ("ritual") | The S-3 briefing line was ritual. | **[I], not [V].** The cited refusal (`UNRESOLVED_PATH`) is genuine, and the plan explains how it shaped the plan. "Probe" and "ritual" are interpretation. | [I] | OD-14 |
| C-8 | Header evidence commit `e8dd82b35` | It was the evidence base. | That commit is stale for revision 2. Revision 2 = `29b3f9c2a`; this corrigendum = the commit that adds it. The observation streams are uncommitted or gitignored, so counts from them are **working-tree observations**, not commit-pinned evidence. | [V] | OD-10, OD-15 |
| C-9 | §16 "decision evidence retrieval … demonstrated necessary" | It was demonstrated necessary. | **[H].** The S-4 review found S4-1 and S4-2 without EKS. Necessity is argued on determinism, provenance and temporal pinning, against a reuse-first alternative (A0). See the Slice 1 revision 3 design, §1. | [H] | OD-8 |
| C-10 | §17–§19 | The Slice 1 design | **Superseded** by `20261129-1800-eks-103-slice-1-revision-3-design.md` (it addresses OD-5, 6, 7, 10, 12 and 13). | — | PD-3 |
| C-11 | §3 / §20 units | Mixed units | 30 reviewers, 47 briefs and 55 review files are different units: subagents, commission texts and saved reports. Ratios are only meaningful within one unit. | [V] | OD-17 |

**New observation from EKS-104 (PKS observation, not a finding).** The test-presence post-commit observer reported "production files changed: 0 · test files changed: 0" for the EKS-104 commits. Those commits changed a hook script and its tests under `.claude/scripts/`. The observer's classification excludes `.claude/` tooling, so tooling tests are invisible to it. One occurrence; not promoted.
