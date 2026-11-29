# EKS-109 Round 1: system anatomy and registry reconciliation (T-1)

| Field | Value |
|---|---|
| **Status** | **REPORT · READ-ONLY · NOT A DECISION.** No registry, code, hook, settings or architecture change. |
| **Commission** | "Principal Commission — EKS-109 Round 1: System Anatomy and Registry Reconciliation" (2026-11-29). Plan `docs/plans/20261130-0200-system-anatomy-round-1-plan.md`, story EKS-109. |
| **Prepared by** | The EKS session. **Limitation:** it also authored EKS-104, whose assets appear here (§3, row 7). The independent check is T-2. |
| **Evidence base** | HEAD at writing (after `8697b9434`). Working-tree files belonging to other sessions are excluded. |
| **Labels** | **[V]** verified fact from repository evidence · **[D]** classification or status explicitly stated by an authoritative source · **[I]** architectural interpretation · **[G]** gap or discrepancy · **[U]** unresolved. (The labels are local to this commission.) |

## 1. Accepted classification model used [D]
- **ADR-AIP-01** (Accepted, Chief ARB, 2026-07-08): *"The strategic architecture defined in Phases 01 through 03A is accepted as the Baseline v1.0."* The chain is:
  - strategic DDD → engineering domain;
  - capabilities **CAP-01 … CAP-13** (CAP-04 merged into CAP-03; source `engineering/architecture/baseline/Phase-02.5-Certification-Plan.md`);
  - components **CMP-nnn**;
  - assets **AST-nnn**;
  - provider binding.
  - Its rule: *"No further architecture documents unless implementation reveals a genuine architectural gap; such gaps produce amendment proposals."*
- **ADR-AIP-02 / AIP-14 Product Primacy** (Accepted): *"The AI Engineering Platform exists solely to improve delivery of PublicDigit."* Its Platform Cost metric baseline (2026-07-08): **"components 8 · assets 11 · scripts 6 · hook wirings 8 · commands 0 · agents 0"**.
- **The Registry** (`.claude/platform/registry.yaml`):
  - *"Registry-first workflow (ARB strategic rule, 2026-07-08 — BINDING)"*;
  - *"An asset that cannot answer them [the five questions] shall not be registered — and shall not exist."*
  - Runtime moments: `SESSION_START, PRE_ACTION, POST_ARTIFACT, SESSION_END, ON_DEMAND`.
- **R-42** (2026-07-30): *"The Platform Registry's scope does NOT extend to project-side engineering artifacts — it governs AI Engineering Platform assets only … Project scripts, git hooks and CI workflows execute at no AI runtime moment and carry no AIP lineage."*
- **R-101** (2026-11-27): `pks/` is the home of **machine-readable, product-owned Product Knowledge**, with `pks/engineering-path/` as its first sub-area.
- **Scope test applied in this report [I]:** an element is **in registry scope** if it runs at an AI runtime moment (it is wired as a Claude Code hook, loaded into the session, or is an on-demand AI-platform helper). Project-side tools that run at no AI runtime moment are **out of scope** per R-42.

## 2. Registered components [V: registry lines 43–110]

| CMP | Name | Realises | Status (verbatim) | Reconciliation |
|---|---|---|---|---|
| CMP-001 | composition_root | — | adopted | AST-001 (`settings.json`); see row 1 |
| CMP-002 | session_manager | CAP-01, CAP-02 | adopted | AST-002 … 004. CAP-01 delivery fails in practice (row 2) [G] |
| CMP-003 | knowledge_manager | CAP-03 | **deferred** ("no gap evidenced by PB-004") | [I] EKS's briefing and packages are knowledge-delivery mechanisms that **sit outside any registered component** (row 25) |
| CMP-004 | workflow_engine | CAP-05, CAP-06 | adopted | AST-005, 006, 012 … 019. Current up to 2026-08-24 [V] |
| CMP-005 | verification_engine | CAP-07, 08, 09 | under-construction | AST-007 (row 7); AST-010 **planned since 2026-07-08, file absent** [V][G] |
| CMP-006 | review_engine | CAP-11 | **deferred** ("PB-004 reviews are human") | [I] Independent review **is** now performed by commissioned subagents (EKS-104: five gates), with no registered asset [G] |
| CMP-007 | drafting_studio | CAP-10, CAP-12 | adopted-by-reference | AST-011 exists [V] |
| CMP-008 | platform_registry | CAP-13 | active | AST-009, `iteration: 1` [V]; see §5 D-9 |

## 3. Anatomy and reconciliation table

### 3a. Elements wired at AI runtime moments (in registry scope by the R-42 test) [V: `.claude/settings.json`]

| # | Element | Moment | Registered | Reaches | Findings |
|---|---|---|---|---|---|
| 1 | `.claude/settings.json` | composition | **AST-001** adopted (verified 2026-07-08) | config | [G] Note still says the "PlanCreate hook references machine-local …". It was unwired on 2026-07-11 (AST-008 note). Hook commands are now **16** vs the "8 hook wirings" baseline [V] |
| 2 | `.claude/scripts/inject-context.sh` | SESSION_START | **AST-002** adopted (verified 2026-07-08: "governed sources only") | model: **2 KB preview of 968.6 KB** [V, this session] | [G] CAP-01 ("assemble the correct governed state") is registered as adopted but does not deliver in practice. It calls `context-router.py` (row 17) [V: `inject-context.sh:22-24`] |
| 3 | `session-changes-logger.sh` | POST_ARTIFACT | **AST-003** adopted | files | matches [V] |
| 4 | `session-log-reminder.sh` | SESSION_END | **AST-004** adopted | **human only** (`systemMessage`) [D docs] | [I] Registered as CAP-02 support, but cannot inform the model |
| 5 | `discipline-gate-reminder.sh` | PRE_ACTION | **AST-005** adopted | model (`additionalContext`), rate-limited | Blind in worktrees (EKS-103 RC-8) [V] |
| 6 | `dev-guide-reminder.sh` | SESSION_END | **AST-006** adopted | **human only** | same as row 4 |
| 7 | `db-safety-check.sh` (+ `db_safety_check.py`, `.claude/scripts/tests/`) | PRE_ACTION | **AST-007** adopted; **`db_safety_check.py` and the tests are unregistered** | model (exit 2) [V] | [G] **The registry record is stale:**<br>• its verified method says it "blocks … unless testing env" and that the "positional arg assumes CLAUDE_TOOL_INPUT", both removed by EKS-104;<br>• the decision script and the tests were added **without a registry entry**;<br>• **EKS-104 (this session's own work) did not follow the registry-first rule.** |
| 8 | `ddd-principles-reminder.sh` | PRE_ACTION | **AST-014** adopted | model, rate-limited | matches [V] |
| 9 | `project-knowledge-guard.sh` | PRE_ACTION | **unregistered** | model (exit 2) | [G] |
| 10 | `engineering-placement-guard.sh` | PRE_ACTION | **unregistered** | **human only** (exit 1) | [G] |
| 11 | `context-route-reminder.sh` | PRE_ACTION | **unregistered** | model (`additionalContext`) | [G] |
| 12 | `eks_path.py briefing-reminder` (ExitPlanMode, Write) | PRE_ACTION | **unregistered** | model (`additionalContext`) | [G] An EKS asset wired into the AI runtime with no AIP lineage recorded |
| 13 | `claude-code-trigger.sh` (LCOM4 and other advisories) | POST_ARTIFACT | **unregistered** | **human only** (stdout) | [G] |
| 14 | `session-id-log.sh` (start, end) | SESSION_START / END | **unregistered** | none | [G] |
| 15 | `development-status-sync.sh` (+ `.php`) | SESSION_END | **unregistered** | files | [G] |
| 16 | `publicdigit-todo-sync.sh` (+ `.php`) | SESSION_END | **unregistered** | files | [G] |
| 17 | `context-router.py` | SESSION_START (via AST-002) | **unregistered** | inside the AST-002 output | [U] A sub-implementation of AST-002, or its own asset? |
| 18 | `CLAUDE.md` (root, 18.6 KB) | loaded at session start | **unregistered**. `.claude/CLAUDE.md` is **AST-012**, verified 2026-07-08 and last changed 2026-11-27 [V] | **model, in full** [V] | [U] Is the root CLAUDE.md a platform asset or a project artefact? It is the **most effective** delivery channel observed (harness analysis §5) |

**Registered vs wired:** 7 of the 16 hook commands map to registered assets: AST-002, 003, 004, 005, 006, 007, 014. **9 do not** (rows 9–16; `session-id-log` covers two commands) [V].

### 3b. On-demand AI-platform elements

| # | Element | Registered | Findings |
|---|---|---|---|
| 19 | `workflow-state.php`, `session-resolve.php`, `session-bootstrap.php`, `next-actor-orchestration.php`, `activate-commissioned-fresh-session.php` | **AST-015** adopted · **AST-016** adopted (finding V-3 open) · **AST-017** `verify` · **AST-018** `verify` · **AST-019** adopted | Registry current to 2026-08-24 [V]. AST-017 and AST-018 have been at `verify` since 2026-08-22 [G: stalled adoption path] |
| 20 | `operating-model.php` | **no AST id**. Named only inside AST-019's notes ("byte-identical") [V] | [G] |
| 21 | `.claude/platform/OPERATING_INSTRUCTIONS.md` | **AST-013** adopted | matches [V] |
| 22 | `.claude/skills/role-*` (4) | **unregistered** | [G] Baseline "commands 0 · agents 0" [D]. Not invoked in the observed session [V]. EKS-103: bound to the KnowledgeOS lane |
| 23 | `.claude/agents/kos-*` (3) | **unregistered** | [G] They are AI-platform assets by the R-42 test [I] |
| 24 | `.claude/scripts/knowledgeos-ksme`, `.claude/scripts/lib` | — | [U] Not examined (bounded round) |

### 3c. EKS engineering-knowledge elements

| # | Element | Canonical home | Registered | Findings |
|---|---|---|---|---|
| 25 | `scripts/knowledgeos/governance/engineering_path/eks_path.py` (classify, briefing, rules check, principles validate, briefing-reminder) | EKS backlog (EKS-77, EKS-85 …) [V] | **unregistered** | [U] **Scope is unresolved.** Its briefing-reminder runs at an AI moment (row 12); its CLIs run ON_DEMAND, invoked by the agent through npm (`package.json`). R-42 would treat a project tool as out of scope. No ADR places EKS inside, or outside, the AI Engineering Platform [I]. **The key Round 2 question (Q-R2-1).** |
| 26 | `pks/engineering-path/risk_rules.yaml`, `principles.yaml` | R-101: product-owned PKS namespace [D] | out of registry scope [D] | consumed by row 25 |
| 27 | `docs/knowledge/schema/bounded-contexts.yaml` (the context map) | knowledge governance (`docs/knowledge/`) [D] | out of scope | [G] Unchanged since 2026-06-27; 5 of 15 contexts unmapped (EKS-102) [V] |
| 28 | The Membership pilot package (`docs/eks/architecture/brainstorming/20261127-2130-…`) | EKS, **non-authoritative** [D] | out of scope | the only package [V] |
| 29 | `engineering/verification/observations/briefing.jsonl` | EKS observation | out of scope | gitignored (EKS-103 OD-10) [V] |

### 3d. Out of registry scope per R-42 [D]
- `.husky/` pre-commit, post-commit and pre-push hooks;
- `scripts/observations/*` (the observation and LCOM4 pipeline);
- the `package.json` scripts `design-check`, `knowledge-lint`, `docs:placement`, `verify`.

These are project-side tools, governed outside the registry. The known blind spots (worktrees; `.claude/` tooling) are recorded in EKS-103 and EKS-104 [V].

## 4. Existing evidence reused (not re-derived)
- **Harness analysis** (`20261130-0130-…`): channel reachability (the "Reaches" column).
- **EKS-103 §4 and RC-1 / RC-8:** delivery and worktree blindness.
- **EKS-102 §2.4:** knowledge structure and context-map staleness.
- **EKS-104 records:** row 7.
- **EKS baseline 2026-08-01, a reconstruction:** referenced, not re-audited.
- **KOS-AIP04 discovery (PROPOSAL):** referenced; it selects no category.

## 5. Registry drift findings [G]
| # | Drift |
|---|---|
| D-1 | **9 hook commands wired at AI runtime moments are unregistered** (rows 9–16), despite the binding registry-first rule |
| D-2 | **Stale records:** AST-001's note, AST-002's verified claim (the delivery outcome) and AST-007's verified method all predate later changes. Nothing has been re-verified since 2026-07-08. |
| D-3 | **New implementation without registration:** `db_safety_check.py` and the tests (EKS-104), `operating-model.php`, `context-router.py` |
| D-4 | **AST-010 planned on 2026-07-08 and never implemented** (file absent) |
| D-5 | **AST-017 and AST-018 have been at `verify` since 2026-08-22.** There is no record of the independent verification the registry says they await. |
| D-6 | **Skills (4) and agents (3) unregistered.** The baseline said "commands 0 · agents 0". |
| D-7 | **Deferred components now have de facto realisations:** CMP-003 (knowledge delivery, done by EKS briefing and packages) and CMP-006 (review, done by commissioned subagents). Neither is registered. |
| D-8 | **Platform Cost metric drift** against the ADR-AIP-02 baseline, derived from the registry, settings and filesystem [V]:<br>• assets 11 → **18 registered**;<br>• scripts 6 → **25** in `.claude/scripts/` (excluding README, tests, lib, knowledgeos-ksme);<br>• hook wirings 8 → **16** commands;<br>• agents 0 → **3**;<br>• skills: not in the baseline → **4**.<br>AIP-14 says two platform-only iterations in a row trigger ARB review [D]. |
| D-9 | `platform.iteration: 1` in the registry [V], while many later iterations occurred [I] |

## 6. Observations (recorded, not redesigned) [I]
- **O-1:** the most effective delivery channels observed (root CLAUDE.md; commissions to subagents) are the ones the registry does not model. The registered SESSION_START delivery (AST-002) is the one that fails.
- **O-2:** EKS (row 25) behaves like CAP-03 / CMP-003 knowledge delivery and like a CAP-07 classifier, but has **no recorded relationship** to the accepted AIP model. This is the main architectural ambiguity.
- **O-3:** the registry is current for the KnowledgeOS workflow assets (AST-015 … 019), but not for the EKS and PublicDigit-support hooks added since August. **Two engineering tracks evolved under different registration discipline.**

## 7. Questions proposed for Round 2 (and for the Principal) [U]
- **Q-R2-1:** is EKS (`engineering_path`, the briefing, the classifier) part of the AI Engineering Platform (and so under ADR-AIP-01 and the registry) or a project-side tool (R-42)? It runs both as a hook and on demand.
- **Q-R2-2:** are the root CLAUDE.md, the skills and the agents registrable assets?
- **Q-R2-3:** is drift remedied by **registering** (backfill with five-question lineage), by **narrowing scope** (an ARB ruling), or by **retiring** assets with no lineage, which per the registry "shall not exist"? *Not answered here, as commissioned.*
- **Q-R2-4:** do CMP-003 and CMP-006 remain "deferred" now that EKS briefing and commissioned review realise them de facto?
- **Q-R2-5:** does D-8 trigger the AIP-14 over-evolution review?

## 8. Principal decision point (T-3)
1. Accept this T-1 report, after T-2, as the Round 1 baseline?
2. Decide whether to authorise Round 2 (responsibility isolation), and with which of Q-R2-1 … Q-R2-5.
3. **Not decided here:** remedies for D-1 … D-9.

## 9. Confirmation
- Nothing was modified except this report.
- No registry, code, hook, settings or backlog change.
- No Round 2.
