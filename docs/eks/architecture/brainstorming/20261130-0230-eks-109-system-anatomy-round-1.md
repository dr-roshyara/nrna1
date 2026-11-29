# EKS-109 Round 1: system anatomy and registry reconciliation (T-1, Revision 2)

| Field | Value |
|---|---|
| **Status** | **REPORT · READ-ONLY · NOT A DECISION · REVISION 2.** No registry, code, hook, settings or architecture change. Round 1 is **not accepted**; acceptance is the Principal's. |
| **Commission** | "Principal Commission — EKS-109 Round 1: System Anatomy and Registry Reconciliation" (2026-11-29) and "Principal Commission — EKS-109 Round 1 T-1 Revision 2 and Focused Independent Re-check" (2026-11-29). Both were pasted into the EKS session; neither is stored in the repository (see C-8, F-18). |
| **Plan / story** | `docs/plans/20261130-0200-system-anatomy-round-1-plan.md`; EKS-109. The plan's approval is the first commission (Principal, 2026-11-29); **no approval record exists in the repository** (the story still reads "awaiting"; story updates were not authorised). |
| **Prepared by** | The EKS session. **Limitation:** it also authored EKS-104 (§3a row 7). Independent checks: T-2 (`…0300…independent-review.md`, commit `8f323694f`) and the focused re-check of this revision. |
| **Evidence base** | Committed repository at the HEAD of writing. **Excluded:** working-tree changes of other sessions, including the untracked `.claude/scripts/session-write-guard.py` and the uncommitted hook block in `.claude/settings.local.json`. |
| **Labels** (local to this commission) | **[V]** verified fact · **[D]** documented by an authoritative source · **[I]** interpretation · **[G]** gap or discrepancy · **[U]** unresolved |

## 0. Revision history and correction map

- **Revision 1:** commit `9ab9a822d`.
- **T-2 recommendation:** RETURN FOR CORRECTION (6 MAJOR, 12 MINOR, 3 NIT).
- **Revision 2:** addresses every finding as follows.

| T-2 | Correction made | Where | Evidence |
|---|---|---|---|
| F-1 | The accepted baseline is completed with ADR-AIP-03 (BC-7, CAP-14), context map v2, the accepted Phase A v1.1 baseline and R-35. AST-015 … 019 are reconciled against BC-7 / CAP-14, recorded as a documented model-versus-registry difference, not drift. | §1, §2, §3b | ADR-AIP-03:5, 47, 95; context map v2:25–80; baseline acceptance `378f6eaaf` |
| F-2 | The "binding rule breached" framing is removed. Hook registration scope is the recorded open question OQ-6 / ADR-C3. The "R-42 scope test" is withdrawn as a scope criterion. Six dimensions are kept apart. | §1.4, §3a, §5 RD-1 | Stage-2:104, 182, 192; ADR-AIP-03:73 |
| F-3 | AST-017: independently verified and re-verified; governance adoption not completed (start-gate refusals). AST-018: verification refused at the start gate. | §3b, §5 RD-5 | the review records named in §3b |
| F-4 | CAP-03 is named "Knowledge Capture & Quarantine". The CMP-003 / CMP-006 "de facto realisation" claims move to §6 as [I]. The CAP-01 delivery claim is restated as an n = 1 session observation. | §2, §3a row 2, §6 | Phase-02.5:38, 40, 48 |
| F-5 | Full anatomy columns added: kind, owner, purpose, inputs, outputs, dependencies, moment / provider, registration, home, status, evidence, finding. `AGENTS.md` and permissions are covered. | §3 | story:44; plan §2 |
| F-6 | `settings.json` configuration (permissions deny / ask / allow, `autoMemoryEnabled`, `plansDirectory`, `enabledPlugins`) and the tracked `settings.local.json` are inventoried. | §3c | `settings.json`; `git show HEAD:.claude/settings.local.json` |
| F-7 | Registered assets: **19** entries (AST-001 … 019, no AST-020), counted like-for-like with the baseline. | §5 RD-8 | registry |
| F-8 | Scripts: **24 tracked** top-level files in `.claude/scripts/`, excluding README, `tests/`, `lib/`, `knowledgeos-ksme/`; any type (`.sh`, `.php`, `.py`). Not like-for-like with the baseline's 6 `.sh` files. | §5 RD-8 | `git ls-files` |
| F-9 | The Platform Cost baseline is quoted in full ("· registry 283 lines"), registry lines are compared (409 now), and the ledger caveat is cited. | §1, §5 RD-8 | ADR-AIP-02:30; construction plan:26 |
| F-10 | The CMP / AST identity chain is sourced to the registry header, not to ADR-AIP-01. | §1 | registry:7–9, 39–42 |
| F-11 | AST-002 staleness evidence is now the code change `a72528b29` (2026-09-30). The plan-resolution facts are recorded. | §3a row 2 | `inject-context.sh:22–39` |
| F-12 | The staleness list is limited to AST-001, 002, 007 and **012**. AST-014 / 015 / 016 / 019 carry later verifications. | §5 RD-2 | registry |
| F-13 | `operating-model.php` is a governance-reviewed layer (L2 of KOS-OPERATING-MODEL-001) without an AST id: [U], not drift. | §3b | adoption review:123 |
| F-14 | `session-id-log` writes a log file. `development-status-sync` also prints a human reminder. | §3a | script headers |
| F-15 | `scripts/observations/` runs indirectly at an AI moment, through `claude-code-trigger.sh` (PostToolUse). Its classification is [U]. | §3d | `claude-code-trigger.sh:41` |
| F-16 | R-101 §3 ("EKS remains product-independent …") is cited at the EKS row; [U] stands. | §3e | ADR-AIP-LOG:87 |
| F-17 | The 968.6 KB figure is relabelled as a session observation. | §3a row 2 | harness analysis:28 |
| F-18 | The approval source is recorded (header). Missing in-repo record: [G]. | header | — |
| F-19 | The ADR-AIP-01 quote is marked as truncated with "…". | §1 | ADR-AIP-01:29 |
| F-20 | The Stop → SESSION_END mapping is noted as the registry's convention. | §3a | registry AST-004 / 006 |
| F-21 | Drift ids renamed **RD-n**; the ARB docket's D-9 / D-9a cited as prior evidence. | §5 | ARB Decision Docket:16, 40 |

**Not addressed:** none. T-2's "classification ambiguities" remain [U] by design.

## 1. Complete accepted baseline used [D]

### 1.1 Accepted records
| Record | Status (verbatim) | What it contributes |
|---|---|---|
| **ADR-AIP-01** | "Accepted (Chief ARB, 2026-07-08)" | *"The strategic architecture defined in Phases 01 through 03A is accepted as the Baseline v1.0 …"* Six bounded contexts (Phase-02); capabilities CAP-01 … 13 (Phase-02.5; CAP-04 merged into CAP-03); seven components (Phase-03A). *"No further architecture documents unless implementation reveals a genuine architectural gap."* |
| **ADR-AIP-02 / AIP-14** | "Accepted (Chief ARB, 2026-07-08)" | *"The AI Engineering Platform exists solely to improve delivery of PublicDigit."* Platform Cost baseline: **"components 8 · assets 11 · scripts 6 · hook wirings 8 · commands 0 · agents 0 · registry 283 lines"**. Ledger caveat: *"a discussion tool, never a KPI"* (`.claude/plans/AIP-iteration-1-construction.md:26`). |
| **ADR-AIP-03** | "ACCEPTED — Option A (PO/ARB, 2026-08-17): BC-7 Governed Session Orchestration is recognized" | **BC-7** (Supporting Subdomain). Consequence (a): **"CAP-14 — Governed Session Orchestration is assigned to BC-7"**. *"CMP-004's contents are re-labelled in the model (mechanism assets belong to BC-7) … Expressly NOT authorized … no re-registration of assets"* (line 47). **§5 does NOT decide:** registry-first scope (ADR-C3), knowledge-system boundary (ADR-C4), BC-4's nature (ADR-C7), composition root / declared Core (ADR-C2), artifact store (ADR-C5). |
| **Context map v2** (`docs/knowledgeos/reviews/2026-08-17-KOS-ARCH-BASELINE-002-context-map-v2.md`) | "ACCEPTED 2026-08-17 — PO/ARB act" | Seven contexts. BC-7 relations R-1 … R-7. R-4: BC-7 ⇄ BC-2 are "Separate Ways — shared component only". R-7: BC-7 ┄ BC-4 is "UNRESOLVED". Carries forward ADR-C3, with "3 unregistered hooks". |
| **Phase A v1.1 baseline** (`docs/publicdigit/reviews/2026-08-15-KOS-ARCH-BASELINE-001-phase-a-current-architecture-baseline.md`) | "ACCEPTED 2026-08-17 as the authoritative reconstructed current-state architecture baseline" (registration `378f6eaaf`) | The measured current state, as of 2026-08-17 |
| **R-35** | "Rename ADOPTED (execution deferred): 'AI Engineering Platform' → 'PublicDigit Engineering Platform'" | Vocabulary only; this report keeps the registry's term |
| **R-42** | *"… scope does NOT extend to project-side engineering artifacts — it governs AI Engineering Platform assets only … Project scripts, git hooks and CI workflows execute at no AI runtime moment and carry no AIP lineage."* | An **exclusion** ruling |
| **R-101** | "ACCEPTED — Principal / Human ARB Chief, 2026-11-27" | `pks/` is product-owned machine-readable Product Knowledge. §3: EKS remains product-independent; PKS supplies product inputs to EKS. |

### 1.2 Bounded contexts and capabilities, as accepted [D]
| BC | Name | Capabilities | Registry `context` / components |
|---|---|---|---|
| BC-1 | Knowledge Governance | CAP-03 Knowledge Capture & Quarantine | `knowledge-governance` / CMP-003 (deferred) |
| BC-2 | Implementation Guidance | CAP-05 Implementation Planning & Progress Derivation; CAP-06 Discipline Gating & Tripwires | `implementation-guidance` / CMP-004 |
| BC-3 | Verification & Evidence | CAP-07 Gate Execution; CAP-08 Traceability & Audit Trail; CAP-09 Constitutional Observation & Escalation | `verification-evidence` / CMP-005 |
| BC-4 | Adversarial Review Support | CAP-11 Adversarial Review Support | `adversarial-review-support` / CMP-006 (deferred) |
| BC-5 | Design & Decision Support (declared platform Core) | CAP-10, CAP-12, CAP-13 | `design-decision-support` / CMP-007, CMP-008 |
| BC-6 | Session Continuity | CAP-01 Context Bootstrap & Rehydration; CAP-02 Session Recording & Archival | `session-continuity` / CMP-002 |
| **BC-7** | **Governed Session Orchestration** (Supporting) | **CAP-14** | **no registry `context` value**: its mechanism assets sit physically in CMP-004 (`implementation-guidance`) |

The CAP → context assignment above follows ADR-AIP-03:99 for CAP-07 / 08 / 09 and CAP-14, and the registry's `realizes` fields for the rest [D].

### 1.3 Identity rule
The CMP-nnn / AST-nnn identity and the registry-first workflow come from the **registry header** (lines 7–19, 39–42) [D], not from ADR-AIP-01. In the registry's own words: *"Registry-first workflow (ARB strategic rule, 2026-07-08 — BINDING)"*.

### 1.4 How scope is treated here (replaces Revision 1's "R-42 scope test")
- R-42 states grounds for **exclusion**: no AI runtime moment **and** no AIP lineage. It does not say that everything running at an AI moment must be registered.
- Whether the registry-first rule binds **hook wiring** is the open question **OQ-6 / ADR-C3**:
  - Stage-2, 2026-08-17: *"If yes, the 3 unregistered hooks are violations; if no, the contract's scope needs restating"*;
  - ADR-AIP-03 §5 lists it as not decided.
- So this report records, for each element and separately:
  1. runtime location (and provider);
  2. responsibility;
  3. ownership;
  4. classification;
  5. registration (present or absent);
  6. governance status.
- **Absent registration is a [V] fact. Whether it is a breach is [U] until ADR-C3 is decided.**

## 2. Registered components reconciled [V: registry lines 43–110]
| CMP | Name | BC (accepted) | Realises | Status (verbatim) | Reconciliation |
|---|---|---|---|---|---|
| CMP-001 | composition_root | none ("the root wires contexts") | — | adopted | AST-001; see §3c. Composition-root ownership is open (ADR-C2) [U] |
| CMP-002 | session_manager | BC-6 | CAP-01, CAP-02 | adopted | AST-002 … 004 |
| CMP-003 | knowledge_manager | BC-1 | CAP-03 | deferred ("no gap evidenced by PB-004") | No registered implementation [V] |
| CMP-004 | workflow_engine | BC-2 (registry) | CAP-05, CAP-06 | adopted | Hosts BC-2 assets (AST-005, 006, 012, 013, 014) **and** the BC-7 mechanism assets (AST-015 … 019). The registry traces the latter as `CAP-05 / implementation-guidance`; the accepted model re-labels them as BC-7 / CAP-14. **This is a documented model-versus-registry difference, explicitly not authorised for re-registration** (ADR-AIP-03:47) [D] |
| CMP-005 | verification_engine | BC-3 | CAP-07, 08, 09 | under-construction | AST-007; AST-010 is planned, with no file in any commit [V] |
| CMP-006 | review_engine | BC-4 | CAP-11 | deferred ("PB-004 reviews are human") | No registered implementation. The BC-4 line is unresolved (ADR-C7) [D] |
| CMP-007 | drafting_studio | BC-5 | CAP-10, CAP-12 | adopted-by-reference | AST-011 exists [V] |
| CMP-008 | platform_registry | BC-5 | CAP-13 | active | AST-009, with `iteration: 1` [V] |

## 3. Anatomy and reconciliation tables

**Column key:**
- **Kind:** asset (registered), mechanism (executing, unregistered), configuration, or knowledge artefact.
- **Owner:** the registry `owner` where registered; otherwise evidence-cited or [U].
- **I/O:** inputs → outputs.
- **Moment / provider:** the registry runtime moment. Stop is mapped to SESSION_END by the registry's own convention (AST-004 / 006); Stop fires per assistant turn [F-20].
- **Reaches:** model (exit 2 stderr, `additionalContext`, a CLI result, a loaded file), human (`systemMessage`, exit 1, stdout), or file. Channel semantics are [D] from the hooks documentation; outputs were verified statically from source.

### 3a. Hook-wired elements (16 hook commands in `.claude/settings.json`) [V]

| # | Element | Kind | Owner | Purpose (source) | I/O | Deps | Moment / provider | Registration | Home | Status | Finding |
|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `inject-context.sh` | asset | Session Continuity (registry) | CAP-01 rehydration (AST-002 trace) | reads MEMORY.md, CONTEXT.md (+ CONTEXT-publicdigit.md), a plan, today's session log → stdout | `context-router.py` (row 17) | SESSION_START / Claude Code | **AST-002** adopted, verified 2026-07-08 | registry | live | **[G] Stale record:** the code changed in `a72528b29` (2026-09-30: adds CONTEXT-publicdigit.md, calls `context-router.py`) with no registry update [V].<br>**[V] Plan resolution:** (1) a `Plan:` line in CONTEXT.md (none present); (2) the first `.claude/plans/*.md` path named in CONTEXT.md (currently `.claude/plans/encapsulated-hopping-hamster.md`, last modified 2026-09-16); (3) the newest `.claude/plans/*.md`. Plans under `docs/plans/` (ES-004.2) are reached only through a `Plan:` line.<br>**Observation (n = 1, self-report, not reproducible from the repository):** in the EKS session this hook's output was 968.6 KB and only a 2 KB preview was shown (harness analysis:28). The injected files total about 988 KB at HEAD (T-2). **Generated ≠ stored ≠ previewed ≠ delivered ≠ applied.** No general CAP-01 failure is inferred. |
| 2 | `session-changes-logger.sh` | asset | Session Continuity | CAP-02 fact log | stdin JSON → `runtime/*-files.log`, state json | — | POST_ARTIFACT | **AST-003** adopted | registry | live | matches |
| 3 | `session-log-reminder.sh` | asset | Session Continuity | CAP-02 staleness reminder | state json → `systemMessage` (human) | AST-003 state | SESSION_END (Stop) | **AST-004** adopted | registry | live | matches. Reaches the human only [D] |
| 4 | `discipline-gate-reminder.sh` | asset | Implementation Guidance | CAP-06 tripwire | stdin JSON → `additionalContext` + `systemMessage` | — | PRE_ACTION | **AST-005** adopted | registry | live | matches. Worktree blindness (EKS-103 RC-8) [V] |
| 5 | `dev-guide-reminder.sh` | asset | Implementation Guidance | CAP-05 Definition-of-Done reminder | git / runtime state → `systemMessage` | — | SESSION_END (Stop) | **AST-006** adopted | registry | live | matches. Human only |
| 6 | `ddd-principles-reminder.sh` | asset | Implementation Guidance | CAP-06 DDD reminder | stdin JSON → `additionalContext` | — | PRE_ACTION | **AST-014** adopted, verified 2026-07-26 | registry | live | matches |
| 7 | `db-safety-check.sh` + `db_safety_check.py` + `.claude/scripts/tests/` | asset + unregistered parts | Verification & Evidence | CAP-09 guard: block destructive DB commands | stdin JSON → exit 2 + stderr (model) / exit 1 / exit 0 | python3 | PRE_ACTION | **AST-007** adopted (verified 2026-07-08). The **decision script and tests have no entry** | registry | live (EKS-104 accepted 2026-11-29) | **[G] Stale record:** line 217 says "blocks … unless testing env" and "positional arg assumes CLAUDE_TOOL_INPUT". The hook now has no testing exemption and reads no argument [V]. **EKS-104 (this session) added parts without a registry entry**; whether that breaches the rule is [U] (ADR-C3). |
| 8 | `project-knowledge-guard.sh` | mechanism | [U] (README: added 2026-07-28) | blocks writes to global `~/.claude` memory and plans (header) | stdin JSON → exit 2 (model) | pairs with `autoMemoryEnabled: false` (§3c) | PRE_ACTION | **none** | — | live | One of Stage-2 M-4's "3 unregistered executing hooks … owned by nothing". Ownership [U] |
| 9 | `engineering-placement-guard.sh` | mechanism | [U] | placement warning | stdin JSON → exit 1 (human) | — | PRE_ACTION | **none** | — | live | Stage-2 M-4. [U] |
| 10 | `context-route-reminder.sh` | mechanism | [U] | CONTEXT routing reminder | stdin JSON → `additionalContext` | — | PRE_ACTION | **none** | — | live | Not in M-4 (added later) [I] |
| 11 | `eks_path.py briefing-reminder` | mechanism | EKS (activation `a589db3f8`, EKS-85, the Principal's choice) [V] | reminds to record the Engineering Briefing line in plans | stdin JSON + `briefing.jsonl` → `additionalContext` + `systemMessage` | `eks_path` (§3e) | PRE_ACTION (ExitPlanMode, Write) | **none** | EKS backlog | live | Wired by an explicit Principal act. Registration duty [U] (ADR-C3) |
| 12 | `claude-code-trigger.sh` | mechanism | [U] | runs the observation pipeline on an edited file ("metrics appear automatically") | stdin JSON → stdout (human) | `scripts/observations/observe.php` (§3d) | POST_ARTIFACT | **none** | — | live | Stage-2 M-4 |
| 13 | `session-id-log.sh` (start; end) | mechanism | [U] | logs session ids | env → **appends to a log file** | — | SESSION_START; SessionEnd | **none** | — | live | 2 commands, 1 script |
| 14 | `development-status-sync.sh` (+ `.php`) | mechanism | PublicDigit status process [I] (MEMORY: Principal, 2026-11-18) | keeps the AUTOMATIC block of DEVELOPMENT-STATUS.md current; reminder (header) | git → file + **human reminder** | `tests/Unit/Tooling/DevelopmentStatusSyncTest.php` | SESSION_END (Stop) | **none** | — | live | [U] |
| 15 | `publicdigit-todo-sync.sh` (+ `.php`) | mechanism | PublicDigit TODO process [I] | TODO sync | git → file; exit 1 + stderr on failure | test (PublicDigitTodoSyncTest) | SESSION_END (Stop) | **none** | — | live | [U] |
| 16 | — (counted above) | | | | | | | | | | **Count:** 16 commands. 7 map to AST-002 / 003 / 004 / 005 / 006 / 007 / 014. **9 commands (8 scripts) have no AST id.** Stage-2 counted 3 on 2026-08-17. |

**Also loaded or called at session start:**

| # | Element | Kind | Owner | Purpose | Moment | Registration | Finding |
|---|---|---|---|---|---|---|---|
| 17 | `context-router.py` | mechanism | [U] | git-history CONTEXT routing suggestion (CLAUDE.md) | SESSION_START, called by AST-002 (`inject-context.sh:22–24`) | **none** | Added 2026-09-30. A sub-implementation of AST-002, or its own asset? [U] |
| 18 | root `CLAUDE.md` (18,644 B) | knowledge / instruction artefact | [U] | project instructions | loaded at session start by Claude Code, in full [D] | **none** (`.claude/CLAUDE.md` is **AST-012**) | Platform asset or project artefact? [U] |
| 19 | `.claude/CLAUDE.md` | asset | Implementation Guidance | standing rules (AST-012, tier 3) | session start | **AST-012** adopted, verified 2026-07-08 | **[G] Stale record:** last changed `a589db3f8` (2026-11-27) [V] |
| 20 | `AGENTS.md` (6 KB) | instruction artefact (non-Claude providers) | [U] | "Codex Operating Contract … a compact pointer layer: it does not create or supersede project engineering truth" | read by Codex agents [D, its own text] | **none** | A provider-binding artefact for another runtime. Registry scope [U] |

### 3b. On-demand AI-platform elements [V]
| # | Element | Kind | Owner | Accepted BC / CAP | Registry trace | Registration and status | Finding |
|---|---|---|---|---|---|---|---|
| 21 | `workflow-state.php` | asset | Implementation Guidance (registry) | **BC-7 / CAP-14** (ADR-AIP-03) | CAP-05 / implementation-guidance | **AST-015** adopted (2026-08-14) | Model-versus-registry difference, documented and not authorised for change [D] |
| 22 | `session-resolve.php` | asset | as above | BC-7 / CAP-14 | CAP-05 | **AST-016** adopted (2026-08-15); finding V-3 open | as above |
| 23 | `session-bootstrap.php` | asset | as above | BC-7 / CAP-14 | CAP-05 | **AST-017** at `verify` | **Independently verified:** `2026-08-22-KOS-SESSION-BOOTSTRAP-001-INDEPENDENT-VERIFICATION.md`, and re-verified by `…CORRECTION-001-INDEPENDENT-RE-VERIFICATION.md` ("V-1 PASS · V-3 PASS · V-5 PASS"). **Governance adoption not completed** (start-gate refusal records). The registry still says `verify` [V] |
| 24 | `next-actor-orchestration.php` | asset | as above | BC-7 / CAP-14 | CAP-05 | **AST-018** at `verify` | **Independent verification refused at the start gate** (`…AST-018-INDEPENDENT-VERIFICATION-START-GATE-REFUSAL-7c2690ae.md`). No verification on record [V] |
| 25 | `activate-commissioned-fresh-session.php` | asset | as above | BC-7 / CAP-14 | CAP-05 | **AST-019** adopted (2026-08-24); RV-F1 / F2 open | as row 21 |
| 26 | `operating-model.php` | governed layer | KOS-OPERATING-MODEL-001 | [U] | — | **no AST id** | L2 of the three verified layers (`2026-08-23-KOS-OPERATING-MODEL-001-GOVERNANCE-ADOPTION-REVIEW.md:123`). AST-019 records "adopted L1/L2/L3 unchanged". **Governance-reviewed, registration undecided** [U]. Not ungoverned. |
| 27 | `.claude/platform/OPERATING_INSTRUCTIONS.md` | asset | Implementation Guidance | BC-2 | CAP-06 | **AST-013** adopted | matches |
| 28 | `.claude/skills/role-*` (4) | mechanism (on-demand instructions) | KnowledgeOS lane [I] (descriptions: "Start this session as the KnowledgeOS … (user-invoked only)") | [U] | — | **none** | The baseline counted "commands 0". Not invoked in the EKS session [V] |
| 29 | `.claude/agents/kos-*` (3) | mechanism (subagent definitions) | KnowledgeOS lane [I] | [U]; BC-4 candidates [I] | — | **none** | The baseline counted "agents 0" |
| 30 | `skill-creator@claude-plugins-official` (`enabledPlugins`) | configuration (third-party plugin) | [U] | — | — | **none** | Project-enabled plugin skill [V] |
| 31 | `knowledgeos-ksme/`, `lib/` | — | — | — | — | — | Not examined (bounded round) [U] |
| 32 | `.claude/scripts/run-gates.sh` | planned asset | Verification & Evidence | BC-3 / CAP-07 | CAP-07 | **AST-010** `planned` (2026-07-08) | **Never implemented:** absent from every commit on every branch [V]. An implementation gap, not stale documentation. |

### 3c. Configuration content of AST-001 (`.claude/settings.json`) and the tracked `settings.local.json` [V]
| Element | Value | Purpose / effect | Finding |
|---|---|---|---|
| `permissions.deny` (23) | The 5 artisan DB prefixes (including `db:seed`, since EKS-104); `rm -rf`, `rm -r`, `chmod`, `chown`, `git push --force`, `git reset --hard`, `git clean`; Read denials (`.env*`, keys, pem, credentials, `storage/**`, P3B-HOLDOUT) | A pre-hook guard layer; **duplicates AST-007's DB protection** by prefix | Not in the registry as a separate asset (part of AST-001) [V]. Its matching is undocumented-in-test (EKS-104 R-7) |
| `permissions.ask` (22), `allow` (9) | allow: edits to CONTEXT, sessions, plans; git status / diff / log / add | Interaction policy | part of AST-001 |
| `autoMemoryEnabled: false` | — | Disables the harness memory; a companion control to `project-knowledge-guard` (`.claude/scripts/README.md`) | Replaces native memory with repository files (harness analysis §3) [I] |
| `plansDirectory: ./.claude/plans` | (also in `settings.local.json`) | Harness plan files go to `.claude/plans`, while ES-004.2 sends governed plans to `docs/plans` | **Two plan homes** [V]. See row 1 for the effect on plan injection |
| `enabledPlugins` | skill-creator | row 30 | — |
| `.claude/settings.local.json` (tracked) | `permissions.allow` (37), `plansDirectory` | Local permission extension; **no committed hooks** (an uncommitted hook block of another session is excluded) | Tracked despite the "local" name [V]. Registry status [U] |
| AST-001 record | note: "PlanCreate hook references machine-local …" | That hook was unwired on 2026-07-11 (AST-008). The db-safety command changed in EKS-104. | **[G] Stale record**, verified 2026-07-08 |

### 3d. Project-side elements (R-42 exclusion grounds) [D / U]
| Element | Moment | Finding |
|---|---|---|
| `.husky/` pre-commit, post-commit, pre-push | git | Out of scope by R-42 ("git hooks") [D]. Blind spots: worktrees, `.claude/` tooling (EKS-103, EKS-104) [V] |
| `scripts/observations/*` | git (post-commit) **and**, indirectly, POST_ARTIFACT through row 12 (`claude-code-trigger.sh:41` runs `observe.php`) | Classification [U]: project tool, or an AI-moment mechanism through its trigger? |
| `package.json` scripts (`design-check`, `knowledge-lint`, `docs:placement`, `verify`, …) | on demand (human or agent) | project tools [D: R-42 grounds] |

### 3e. EKS engineering-knowledge elements [V]
| Element | Kind | Owner | Purpose | I/O | Moment | Registration | Home | Finding |
|---|---|---|---|---|---|---|---|---|
| `scripts/knowledgeos/governance/engineering_path/eks_path.py` (classify, briefing, rules check, principles validate, briefing-reminder) | mechanism (CLI) | EKS backlog (EKS-77, EKS-85 …) | path risk classification; deterministic sourced briefing for explicit inputs ("the task text is not interpreted", `domain/briefing.py:390`) | paths / contexts / references + `pks/` + schema + package → stdout JSON / Markdown; `briefing.jsonl` | ON_DEMAND via npm; PRE_ACTION via row 11 | **none** | EKS backlog; R-101 §3: "EKS remains product-independent … PKS supplies product inputs to EKS" | **Where EKS sits relative to the AI Engineering Platform is [U].** No accepted record places it inside or outside; ADR-C4 (knowledge-system boundary) is open (ADR-AIP-03 §5) |
| `pks/engineering-path/risk_rules.yaml`, `principles.yaml` | knowledge artefact | product (R-101) | classifier and principle inputs | — | — | out of registry scope [D] | `pks/` | consumed by `eks_path` |
| `docs/knowledge/schema/bounded-contexts.yaml` | knowledge artefact | knowledge governance (BC-1 territory) [I] | the context map the briefing reads | — | — | out of scope | `docs/knowledge/` | Last change `faa8d61e2` (2026-06-27). 5 of 15 contexts unmapped (EKS-102) |
| Membership pilot package (`…20261127-2130-…`) | knowledge artefact | EKS | the only knowledge package | — | — | out of scope | EKS brainstorming | non-authoritative [D] |
| `engineering/verification/observations/briefing.jsonl` | evidence stream | EKS | briefing run log | — | — | out of scope | — | gitignored (`.gitignore:45`) [V] |

## 4. Existing evidence reused
- **Stage-2 bounded-context confirmation (2026-08-17):** OQ-6 / ADR-C3, M-4, ADR-C4.
- **ADR-AIP-03.**
- **Context map v2.**
- **The Phase A v1.1 baseline.**
- **The T-2 review:** its reconstructions — baseline settings at `6b638ef4a`; registry entry count; AST-010 history.
- **The harness analysis:** channel semantics, and the session observation, labelled as such.
- **EKS-102 §2.4; EKS-103 RC-1, RC-8; EKS-104 records.**
- **The ARB Decision Docket D-9 / D-9a:** a measurement basis already proposed for the Platform Cost metric.

## 5. Registry reconciliation findings (RD-n)
| # | Category | Finding |
|---|---|---|
| RD-1 | **missing registration: [V] absent / [U] breach** | 9 hook commands (8 scripts) and `context-router.py` have no AST id. Stage-2 OQ-6 recorded 3 such hooks on 2026-08-17; there are now 9. Whether this violates the registry-first rule is **ADR-C3, open**. |
| RD-2 | **stale record** | AST-001 (the note; the db-safety command), AST-002 (code change `a72528b29`), AST-007 (verified method), AST-012 (changed 2026-11-27). All four were last verified 2026-07-08. Later verifications exist for AST-014, 015, 016 and 019. |
| RD-3 | **unregistered addition to a registered asset** | `db_safety_check.py` and the tests (AST-007, EKS-104). Breach [U] (ADR-C3) |
| RD-4 | **implementation gap** | AST-010 planned 2026-07-08, never implemented |
| RD-5 | **stale status** | AST-017: independently verified and re-verified; governance adoption not completed; the registry still says `verify`. AST-018: verification refused at the start gate; none on record. |
| RD-6 | **unresolved classification** | skills (4), agents (3), the enabled plugin, root CLAUDE.md, AGENTS.md, `settings.local.json`, `scripts/observations/` via the trigger |
| RD-7 | **governance-reviewed, no asset id** | `operating-model.php` (L2 of KOS-OPERATING-MODEL-001) |
| RD-8 | **Platform Cost drift** (derived; "a discussion tool, never a KPI") | Against the ADR-AIP-02 baseline:<br>• components 8 → 8;<br>• assets 11 → **19** registered entries (like-for-like: all ids, including deprecated and planned);<br>• scripts 6 (`.sh` only) → **24** tracked files of any type (not like-for-like);<br>• hook wirings 8 → **16** commands;<br>• commands (skills) 0 → **4**, plus 1 plugin;<br>• agents 0 → **3**;<br>• registry 283 → **409** lines.<br>The ARB docket's D-9 already proposes deriving this metric and an AIP-14 check (D-9a: a measurement basis). |
| RD-9 | **stale status** | `platform.iteration: 1` |
| RD-10 | **documented model-versus-registry difference (not drift)** | AST-015 … 019 are traced as CAP-05 / implementation-guidance, while the accepted model places them in BC-7 / CAP-14. Re-registration is expressly not authorised (ADR-AIP-03:47). |

## 6. Observations (interpretations, not gaps) [I]
- **O-1:** In the EKS session, the channels that demonstrably shaped the agent were the root and `.claude/` CLAUDE.md files (loaded in full), CLIs the agent ran, the DB-safety block, and commissions to subagents. This is n = 1 and self-reported.
- **O-2:** Knowledge **delivery** for a task (briefing, packages) is closest to CAP-01's "task-relevant knowledge bundle" language, not to CAP-03 (capture and quarantine). EKS's relationship to the accepted capability model is unrecorded (§3e).
- **O-3:** Independent review by commissioned subagents (EKS-104's gates) resembles CAP-11 (BC-4). The `kos-*` agents are concrete BC-4 candidates. BC-4's nature is open (ADR-C7), and CMP-006 stays `deferred` in the registry.
- **O-4:** Registration discipline is current for the BC-7 assets (to 2026-08-24) but not for the hooks and EKS mechanisms added later.

## 7. Questions for Round 2 and the Principal [U]
(These are not answered here; prior governance records are named.)
- **Q-R2-1:** Is EKS part of the (renamed, R-35) Engineering Platform, or a project-side tool? See ADR-C4 and R-101 §3.
- **Q-R2-2:** Are root CLAUDE.md, AGENTS.md, the skills, the agents and the plugin registrable assets?
- **Q-R2-3:** = **ADR-C3** (open since 2026-08-17): does the registry-first rule bind hook wiring, and what is the disposition of the now 9 unregistered hook commands?
- **Q-R2-4:** Do CMP-003 and CMP-006 stay deferred, given O-2 and O-3? See ADR-C4 and ADR-C7.
- **Q-R2-5:** Does RD-8 trigger the AIP-14 over-evolution review? See docket D-9.

## 8. Principal decision point (T-3)
1. Accept Revision 2 as the Round 1 baseline, after the focused re-check, or return it.
2. Decide separately whether Round 2 is authorised, and with which of Q-R2-1 … 5.
3. RD remedies are not decided here.

## 9. Confirmation
- Only this report changed (rewritten in place as Revision 2).
- No registry, code, hook, settings, story, backlog, CONTEXT or session-log change.
- No Round 2.
