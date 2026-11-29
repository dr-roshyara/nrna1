# EKS-109 Round 1: system anatomy and registry reconciliation (T-1, Revision 3)

| Field | Value |
|---|---|
| **Status** | **REPORT · READ-ONLY · NOT A DECISION · REVISION 3.** No registry, code, hook, settings or architecture change. Round 1 **awaits the Principal's acceptance**. |
| **Commissions** | All pasted into the EKS session, none stored in the repository: <br>• "Principal Commission — EKS-109 Round 1: System Anatomy and Registry Reconciliation" (2026-11-29)<br>• "… T-1 Revision 2 and Focused Independent Re-check" (2026-11-29)<br>• "… T-1 Revision 3 (Bounded Corrections, No Further Review)" (2026-11-29) |
| **Plan / story** | `docs/plans/20261130-0200-system-anatomy-round-1-plan.md`; EKS-109. The plan was approved by the first commission. **No approval record exists in the repository** [G]; updates to the story were not authorised. |
| **Prepared by** | The EKS session. **Limitation:** it also authored EKS-104 (§3a row 7). Independent checks: T-2 (`…0300…independent-review.md`, `8f323694f`); focused re-check of Revision 2 (`…0330…focused-recheck.md`, `932eaf7aa`). **Revision 3 is not re-reviewed** (by commission). |
| **Evidence base** | Committed repository at HEAD when this revision was written. **Excluded:** other sessions' working-tree changes, such as the untracked `.claude/scripts/session-write-guard.py` and the uncommitted hook block in `.claude/settings.local.json`. |
| **Labels** (local) | **[V]** verified fact · **[D]** documented by an authoritative source · **[I]** interpretation · **[G]** gap or discrepancy · **[U]** unresolved · **[O]** session observation (self-report by the EKS session, n = 1, not reproducible from the repository) |

## 0. Revision history and correction maps
- **Revision 1:** `9ab9a822d`. T-2 recommended RETURN FOR CORRECTION.
- **Revision 2:** `51ee59561`. It addressed F-1 … F-21; the map is kept below. The focused re-check recommended ACCEPT WITH REMAINING CORRECTIONS (RC-1 MAJOR, RC-2 … RC-4 MINOR, N-1 … N-7 NIT).
- **Revision 3:** this document.

### 0.1 Revision 3 corrections (focused re-check findings)
| Finding | Correction | Where | Evidence |
|---|---|---|---|
| **RC-1** | Added the four omitted accepted records: the BASELINE-002 acceptance, Capability Map v2, Architecture Landscape v2, and the BASELINE-003 acceptance with the BC-7 domain model.<br>§1.2 is now sourced to Capability Map v2.<br>**BC-7 / CAP-14 placement is [D] only for AST-015 and AST-016; it is [I] for AST-017, 018 and 019.** RD-10 and O-4 are corrected accordingly. | §1.1, §1.2, §2, §3b, §5 RD-10, §6 O-4 | Capability Map v2:28 (CAP-14 row: "`workflow-state.php` (AST-015) · `session-resolve.php` (AST-016)"); BC-7 domain model proposal (AST-015/016 named, AST-017 … 019 not); BASELINE-002 acceptance:27 |
| **RC-2** | AST-017 history restated: first independent verdict RETURN FOR CORRECTION; CORRECTION-001 re-verification passed only the commissioned targets V-1, V-3 and V-5; governance adoption review refused at the start gate twice. | §3b row 23, §5 RD-5 | `…BOOTSTRAP-001-independent-verification-registration.md:6`; `…CORRECTION-001-INDEPENDENT-RE-VERIFICATION.md:9`; `…GOVERNANCE-ADOPTION-REVIEW-START-GATE-REFUSAL-b51dba91.md`, `…-d31ea60f.md` |
| **RC-3** | Restored the **"Reaches the model?"** column; added a separate **Evidence** column; completed purpose, I/O, status, reach and evidence for rows 17–32 and §3e. Owner now reads "component owner (CMP)" for registered assets. | §3 | as cited per row |
| **RC-4** | Every element now uses one of the story's five kinds: capability, component, asset, mechanism, knowledge artefact. The Revision 2 extensions are mapped (§3 key). Unmappable cases are [U]. Skills ≈ baseline "commands" is labelled [I]. | §3 key, §5 RD-8 | EKS-109 story deliverable 1 |
| N-1 | "About 988 KB" corrected: it is **only** MEMORY.md (236,389 B), CONTEXT.md (629,963 B) and CONTEXT-publicdigit.md (121,231 B) = 987,583 B. The plan, the session log and the `context-router.py` output come on top. | §3a row 1 | `wc -c` at HEAD |
| N-2 | Session self-reports are labelled **[O]** consistently: row 1, row 28 (skills not invoked) and O-1. | §3a, §3b, §6 | — |
| N-3 | Registered rows show the **component** owner; row 11's governance ownership is [I]. | §3 | registry lines 42–106 (assets carry no `owner` field) |
| N-4 | `Bash(*P3B-HOLDOUT*)` is listed as a Bash denial, not a Read denial. | §3c | `settings.json` deny list |
| N-5 | Capability Map v2's name "Knowledge curation … not built" is cited next to Phase-02.5's "Knowledge Capture & Quarantine". The **CAP-10 discrepancy** is noted: Phase-02.5:47 assigns it to Implementation Guidance, while Phase-03A:28, the registry (CMP-007) and Capability Map v2:25 assign it to BC-5. | §1.2 | as cited |
| N-6 | CAP-14 citation corrected to ADR-AIP-03:95 (line 99 concerns CAP-07/08/09). | §1.2 | ADR-AIP-03:95, 99 |
| N-7 | Added ADR-AIP-03 consequence (b): "expressly deferred to: ADR-AIP-04 discovery". ADR-AIP-04 remains a **PROPOSAL**. | §1.1 | ADR-AIP-03:101; `2026-08-18-KOS-AIP04-DISCOVERY-001-…-proposal.md` |

**Not corrected:** none.

### 0.2 Revision 2 corrections (T-2 findings), kept as history
| T-2 | Correction (Revision 2) |
|---|---|
| F-1 | ADR-AIP-03, context map v2, Phase A v1.1, R-35 added *(completed in Revision 3 by RC-1)* |
| F-2 | "Binding rule breached" framing removed; hook registration scope = open OQ-6 / ADR-C3; "R-42 scope test" withdrawn; six dimensions kept apart |
| F-3 | AST-017 / AST-018 distinguished *(nuanced in Revision 3 by RC-2)* |
| F-4 | CAP-03 renamed; CMP-003/006 claims moved to §6 [I]; CAP-01 claim made an observation |
| F-5 | Anatomy columns added; AGENTS.md and permissions covered *(completed in Revision 3 by RC-3)* |
| F-6 | settings.json configuration and tracked settings.local.json inventoried |
| F-7 … F-21 | Counts (19 AST; 24 tracked scripts); full Platform Cost quote plus caveat; CMP/AST identity sourced to the registry; AST-002 staleness via `a72528b29`; AST-012 added to the stale list; `operating-model.php` [U]; `session-id-log` writes a file; `scripts/observations` indirection; R-101 §3; plan-approval statement; ADR quote ellipsis; Stop → SESSION_END convention; RD-n ids; docket D-9 cited |

## 1. Complete accepted baseline used [D]

### 1.1 Accepted records
| Record | Status (verbatim) | Contribution |
|---|---|---|
| **ADR-AIP-01** | "Accepted (Chief ARB, 2026-07-08)" | *"The strategic architecture defined in Phases 01 through 03A is accepted as the Baseline v1.0 …"* Six bounded contexts (Phase-02), capabilities CAP-01 … 13 (Phase-02.5; CAP-04 merged into CAP-03), seven components (Phase-03A). *"No further architecture documents unless implementation reveals a genuine architectural gap."* **Its six-context table is amended by the BASELINE-002 acceptance** (row below). |
| **ADR-AIP-02 / AIP-14** | "Accepted (Chief ARB, 2026-07-08)" | *"The AI Engineering Platform exists solely to improve delivery of PublicDigit."* Platform Cost baseline: **"components 8 · assets 11 · scripts 6 · hook wirings 8 · commands 0 · agents 0 · registry 283 lines"**. Ledger caveat: *"a discussion tool, never a KPI"* (`.claude/plans/AIP-iteration-1-construction.md:26`). |
| **ADR-AIP-03** | "ACCEPTED — Option A (PO/ARB, 2026-08-17): BC-7 Governed Session Orchestration is recognized" | BC-7 is a Supporting Subdomain.<br>**Consequence (a):** "CAP-14 — Governed Session Orchestration is assigned to BC-7" (line 95).<br>**Consequence (b):** role-model ownership "expressly deferred to: ADR-AIP-04 discovery" (line 101). **ADR-AIP-04 is a PROPOSAL** (`2026-08-18-KOS-AIP04-DISCOVERY-001-adr-aip-04-capability-discovery-proposal.md`).<br>*"CMP-004's contents are re-labelled in the model (mechanism assets belong to BC-7) … Expressly NOT authorized … no re-registration of assets"* (line 47).<br>**§5 does NOT decide:** ADR-C2 (composition root / declared Core), ADR-C3 (registry-first scope), ADR-C4 (knowledge-system boundary), ADR-C5 (artifact store), ADR-C7 (BC-4's nature). |
| **KOS-ARCH-BASELINE-002 acceptance** (`docs/knowledgeos/reviews/2026-08-17-KOS-ARCH-BASELINE-002-acceptance-registration.md`) | PO/ARB act, 2026-08-17 | Accepts **Architecture Landscape v2 · Context Map v2 · Capability Map v2** together. *"ADR-AIP-01's frozen six-context table is hereby amended — by this acceptance"* (line 27). |
| **Capability Map v2** (`…BASELINE-002-capability-map-v2.md`) | accepted with BASELINE-002 | **The CAP-01 … 14 table, each capability with one owner.** CAP-03 is named "Knowledge curation … **not built**" (line 20). CAP-05 is "**convention only**" (line 22). The **CAP-14 row** lists the realisation **"`workflow-state.php` (AST-015) · `session-resolve.php` (AST-016)"** (line 28). Capability Identity Invariant: *"one capability identifier = one semantic owner"* (line 12). |
| **Architecture Landscape v2** (`…BASELINE-002-architecture-landscape-v2.md`) | "ACCEPTED 2026-08-17 — PO/ARB act" | the boundary analysis behind the map |
| **Context Map v2** (`…BASELINE-002-context-map-v2.md`) | "ACCEPTED 2026-08-17 — PO/ARB act" | Seven contexts and relations R-1 … R-7. R-4: BC-7 ⇄ BC-2 are "Separate Ways — shared component only". R-7: BC-7 ┄ BC-4 is "UNRESOLVED". Carries ADR-C3 forward with "3 unregistered hooks". |
| **KOS-ARCH-BASELINE-003 acceptance** (`…BASELINE-003-acceptance-registration.md`) and the **BC-7 domain model** (`…BASELINE-003-bc7-domain-model-proposal.md`, refined in `…-domain-model-refinement.md`) | "BC-7 Domain Model ACCEPTED as refined" | The tactical model of BC-7. **It names AST-015 and AST-016; it names none of AST-017 … 019**, which were registered later (2026-08-22 and 24) [V] |
| **Phase A v1.1 baseline** (`docs/publicdigit/reviews/2026-08-15-KOS-ARCH-BASELINE-001-phase-a-current-architecture-baseline.md`) | "ACCEPTED 2026-08-17 as the authoritative reconstructed current-state architecture baseline" (`378f6eaaf`) | measured current state as of 2026-08-15 / 17 |
| **R-35** | "Rename ADOPTED (execution deferred): 'AI Engineering Platform' → 'PublicDigit Engineering Platform'" | vocabulary only |
| **R-42** | *"… scope does NOT extend to project-side engineering artifacts … Project scripts, git hooks and CI workflows execute at no AI runtime moment and carry no AIP lineage."* | an **exclusion** ruling |
| **R-101** | "ACCEPTED — Principal / Human ARB Chief, 2026-11-27" | `pks/` is product-owned. §3: EKS remains product-independent; PKS supplies product inputs to EKS. |

The re-check found that no ruling dated 2026-07-09 … 2026-11-27 other than these alters the BC/CAP model [D, re-check item 1].

### 1.2 Bounded contexts and capabilities, as accepted [D: Capability Map v2:20–28]
| BC | Name | Capabilities | Registry `context` / components |
|---|---|---|---|
| BC-1 | Knowledge Governance | CAP-03: "Knowledge Capture & Quarantine" (Phase-02.5:40) = "Knowledge curation … not built" (Capability Map v2:20) | `knowledge-governance` / CMP-003 (deferred) |
| BC-2 | Implementation Guidance | CAP-05 Implementation Planning & Progress Derivation ("convention only"); CAP-06 Discipline Gating & Tripwires | `implementation-guidance` / CMP-004 |
| BC-3 | Verification & Evidence | CAP-07, CAP-08, CAP-09 (ADR-AIP-03:99) | `verification-evidence` / CMP-005 |
| BC-4 | Adversarial Review Support | CAP-11 (ADR-C7 open) | `adversarial-review-support` / CMP-006 (deferred) |
| BC-5 | Design & Decision Support (declared platform Core) | CAP-10 / 12 (Capability Map v2:25); CAP-13 (ADR-C2 open) | `design-decision-support` / CMP-007, CMP-008 |
| BC-6 | Session Continuity | CAP-01, CAP-02 | `session-continuity` / CMP-002 |
| **BC-7** | **Governed Session Orchestration** (Supporting) | **CAP-14** (ADR-AIP-03:95), realised by **AST-015 and AST-016** (Capability Map v2:28) | **no registry `context` value**; its assets sit physically in CMP-004 |

**Discrepancy noted, not resolved [G]:** Phase-02.5:47 assigns **CAP-10** to *Implementation Guidance*, while Phase-03A:28, the registry (CMP-007 `realizes`) and Capability Map v2:25 assign it to BC-5. This report uses the later accepted map.

### 1.3 Identity rule
The CMP-nnn / AST-nnn identity and the registry-first workflow come from the **registry header** (lines 7–19, 39–42) [D]: *"Registry-first workflow (ARB strategic rule, 2026-07-08 — BINDING)"*.

### 1.4 How scope is treated
- R-42 gives grounds for **exclusion**: no AI runtime moment **and** no AIP lineage. It does not say that everything running at an AI moment must be registered.
- Whether the registry-first rule binds **hook wiring** is the open question **OQ-6 / ADR-C3**. Stage-2 (2026-08-17) put it this way: *"If yes, the 3 unregistered hooks are violations; if no, the contract's scope needs restating."* ADR-AIP-03 §5 lists it as not decided.
- This report therefore keeps six attributes apart:
  1. runtime location (and provider);
  2. responsibility;
  3. ownership;
  4. classification;
  5. registration;
  6. governance status.
- **Absent registration is a [V] fact. Whether it is a breach stays [U] until ADR-C3 is decided.**

## 2. Registered components reconciled [V: registry lines 43–110]
| CMP | Name | Accepted BC | Realises | Status (verbatim) | Reconciliation |
|---|---|---|---|---|---|
| CMP-001 | composition_root | none ("the root wires contexts") | — | adopted | AST-001; §3c. Ownership open (ADR-C2) [U] |
| CMP-002 | session_manager | BC-6 | CAP-01, 02 | adopted | AST-002 … 004 |
| CMP-003 | knowledge_manager | BC-1 | CAP-03 | deferred | no registered implementation; "not built" (Capability Map v2:20) [D] |
| CMP-004 | workflow_engine | BC-2 (registry) | CAP-05, 06 | adopted | Hosts BC-2 assets (AST-005, 006, 012, 013, 014) and the orchestration assets AST-015 … 019, all traced `CAP-05 / implementation-guidance`.<br>**[D]** the accepted model puts **AST-015 and AST-016** in BC-7 / CAP-14 (Capability Map v2:28) without re-registration (ADR-AIP-03:47).<br>**[I]** AST-017, 018 and 019 appear to belong to the same orchestration mechanism: they delegate to AST-015 (registry notes). **No accepted record places them there.** |
| CMP-005 | verification_engine | BC-3 | CAP-07, 08, 09 | under-construction | AST-007; AST-010 planned and never implemented [V] |
| CMP-006 | review_engine | BC-4 | CAP-11 | deferred | no registered implementation; ADR-C7 open [D] |
| CMP-007 | drafting_studio | BC-5 | CAP-10, 12 | adopted-by-reference | AST-011 exists [V] |
| CMP-008 | platform_registry | BC-5 | CAP-13 | active | AST-009; `iteration: 1` [V] |

## 3. Anatomy and reconciliation tables

### Key
- **Kind:** one of the story's five kinds: **capability · component · asset · mechanism · knowledge artefact**. Revision 2's extended values are mapped as follows [I]:

  | Revision 2 value | Five-kind mapping |
  |---|---|
  | "configuration" | the content of **asset** AST-001 (no separate kind) |
  | "governed layer" (`operating-model.php`) | **mechanism**; registration [U] |
  | "planned asset" | **asset** (status `planned`) |
  | "instruction artefact" (root CLAUDE.md, AGENTS.md) | **knowledge artefact** |
  | "evidence stream" (`briefing.jsonl`) | **knowledge artefact** [I] (it is run evidence; a better fit is [U]) |
  | the plugin | **mechanism** [I] |

- **Owner:** for registered assets, the **component owner** (assets carry no `owner` field). Otherwise the owner cited from evidence, or [I] / [U].
- **Moment:** the registry runtime moments. Stop → SESSION_END follows the registry's own convention (AST-004/006); Stop fires per assistant turn.
- **Reaches the model?:**
  - *yes* — exit-2 stderr, `additionalContext`, a CLI result the agent reads, or a file loaded at session start;
  - *human only* — `systemMessage`, exit 1, or plain stdout of PostToolUse/Stop;
  - *no* — file only.

  Channel semantics are [D] (Claude Code hooks documentation); each script's channel was verified statically [V].

### 3a. Hook-wired elements (16 hook commands in `.claude/settings.json`) [V]
| # | Element | Kind | Owner | Purpose | Inputs → Outputs | Deps | Moment / provider | Registration | Home | Status | Reaches the model? | Evidence | Finding |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| 1 | `inject-context.sh` | asset | Session Continuity (CMP-002) | CAP-01 rehydration | MEMORY.md + CONTEXT.md + CONTEXT-publicdigit.md + one plan + today's session log + router output → stdout | `context-router.py` | SESSION_START / Claude Code | **AST-002** adopted, verified 2026-07-08 | registry | live | yes (session-start text; harness size cap applies [D]) | `inject-context.sh:22–39`; `a72528b29` | **[G] stale record:** code changed 2026-09-30 (`a72528b29`) with no registry update.<br>**[V] plan resolution:** (1) a `Plan:` line in CONTEXT.md — none present; (2) the first `.claude/plans/*.md` path named in CONTEXT.md — now `.claude/plans/encapsulated-hopping-hamster.md`, modified 2026-09-16; (3) the newest `.claude/plans/*.md`. `docs/plans/` plans are reached only through a `Plan:` line.<br>**[V] size:** the three MEMORY/CONTEXT files alone total 987,583 B; plan, log and router output come on top.<br>**[O]** 968.6 KB generated, 2 KB preview shown (harness analysis:28).<br>Generated ≠ stored ≠ previewed ≠ delivered ≠ applied. No general CAP-01 failure is inferred. |
| 2 | `session-changes-logger.sh` | asset | Session Continuity (CMP-002) | CAP-02 fact log | stdin JSON → `runtime/*-files.log`, state json | — | POST_ARTIFACT | **AST-003** adopted | registry | live | no | registry AST-003 | matches |
| 3 | `session-log-reminder.sh` | asset | Session Continuity (CMP-002) | CAP-02 staleness reminder | state json → `systemMessage` | AST-003 state | SESSION_END (Stop) | **AST-004** adopted | registry | live | human only | script; registry | matches |
| 4 | `discipline-gate-reminder.sh` | asset | Implementation Guidance (CMP-004) | CAP-06 tripwire | stdin JSON → `additionalContext` + `systemMessage` | — | PRE_ACTION | **AST-005** adopted | registry | live | yes (rate-limited) | script:62–65 | matches; worktree-blind (EKS-103 RC-8) |
| 5 | `dev-guide-reminder.sh` | asset | Implementation Guidance (CMP-004) | CAP-05 Definition-of-Done reminder | git / runtime → `systemMessage` | — | SESSION_END (Stop) | **AST-006** adopted | registry | live | human only | script:81 | matches |
| 6 | `ddd-principles-reminder.sh` | asset | Implementation Guidance (CMP-004) | CAP-06 DDD reminder | stdin JSON → `additionalContext` | — | PRE_ACTION | **AST-014** adopted, verified 2026-07-26 | registry | live | yes (rate-limited) | script:61–64 | matches |
| 7 | `db-safety-check.sh` + `db_safety_check.py` + `.claude/scripts/tests/` | asset (+ unregistered parts) | Verification & Evidence (CMP-005) | CAP-09 guard: block destructive DB commands | stdin JSON → exit 2 + stderr / exit 1 / exit 0 | python3 | PRE_ACTION | **AST-007** adopted (2026-07-08); decision script and tests **none** | registry | live (EKS-104 accepted 2026-11-29) | yes (block reason) | registry:217; script header:3–8 | **[G] stale record** (testing exemption and argv wording). EKS-104 (this session) added unregistered parts; breach [U] (ADR-C3) |
| 8 | `project-knowledge-guard.sh` | mechanism | [U] | blocks writes to global `~/.claude` memory / plans | stdin JSON → exit 2 | `autoMemoryEnabled: false` | PRE_ACTION | **none** | — | live | yes (block reason) | header; README:16 | Stage-2 M-4: "owned by nothing" |
| 9 | `engineering-placement-guard.sh` | mechanism | [U] | placement warning | stdin JSON → exit 1 | — | PRE_ACTION | **none** | — | live | human only | script:85, 131 | Stage-2 M-4 |
| 10 | `context-route-reminder.sh` | mechanism | [U] | CONTEXT-routing reminder | stdin JSON → `additionalContext` | — | PRE_ACTION | **none** | — | live | yes (once per session) | script:53–56 | added after Stage-2 [I] |
| 11 | `eks_path.py briefing-reminder` | mechanism | EKS [I] (wired by EKS-85 activation `a589db3f8`, the Principal's choice) | reminds to record the Engineering Briefing line in plans | stdin JSON + `briefing.jsonl` → `additionalContext` + `systemMessage` | `eks_path` | PRE_ACTION (ExitPlanMode, Write) | **none** | EKS backlog | live | yes (if it fires) | `briefing_reminder.py:12–58` | registration duty [U] (ADR-C3) |
| 12 | `claude-code-trigger.sh` | mechanism | [U] | runs the observation pipeline on an edited file | stdin JSON → stdout | `scripts/observations/observe.php` | POST_ARTIFACT | **none** | — | live | human only | script:1–10, 41 | Stage-2 M-4 |
| 13 | `session-id-log.sh` (start; end) | mechanism | [U] | logs session ids | env → appends to a log file | — | SESSION_START; SessionEnd | **none** | — | live | no | script:34, 46 | 2 commands, 1 script |
| 14 | `development-status-sync.sh` (+ `.php`) | mechanism | PublicDigit status process [I] | keeps DEVELOPMENT-STATUS.md's AUTOMATIC block current; reminder | git → file + reminder | `DevelopmentStatusSyncTest.php` | SESSION_END (Stop) | **none** | — | live | human only | header:1–4 | [U] |
| 15 | `publicdigit-todo-sync.sh` (+ `.php`) | mechanism | PublicDigit TODO process [I] | TODO sync | git → file; exit 1 + stderr on failure | `PublicDigitTodoSyncTest.php` | SESSION_END (Stop) | **none** | — | live | human only | script | [U] |
| — | **Count** | | | | | | | | | | | `settings.json` | **16 commands.** 7 map to AST-002 / 003 / 004 / 005 / 006 / 007 / 014. **9 commands (8 scripts) have no AST id.** Stage-2 counted 3 on 2026-08-17. |

### 3a′. Loaded or called at session start [V]
| # | Element | Kind | Owner | Purpose | Inputs → Outputs | Moment / provider | Registration | Home | Status | Reaches the model? | Evidence | Finding |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| 17 | `context-router.py` | mechanism | [U] | "suggests which CONTEXT*.md file is relevant to the current session, based on which parts of the repo recent work has actually touched" | git history → stdout inside the AST-002 output | SESSION_START, via `inject-context.sh:22–24` | **none** | — | live (since 2026-09-30) | yes, as part of row 1 | header:1–5 | sub-implementation of AST-002, or its own asset? [U] |
| 18 | root `CLAUDE.md` (18,644 B) | knowledge artefact | [U] | project instructions | — → loaded into context | session start / Claude Code [D] | **none** | repository root | live | yes, in full [D] | file | platform asset or project artefact? [U] |
| 19 | `.claude/CLAUDE.md` | asset | Implementation Guidance (CMP-004) | standing rules (tier 3) | — → loaded | session start | **AST-012** adopted, verified 2026-07-08 | registry | live | yes, in full [D] | registry:269–283; `a589db3f8` | **[G] stale record:** changed 2026-11-27 |
| 20 | `AGENTS.md` (6 KB) | knowledge artefact | [U] | "Codex Operating Contract … a compact pointer layer: it does not create or supersede project engineering truth" | — → read by Codex | another provider's session start [D, its own text] | **none** | repository root | live (2026-08-22) | n/a for Claude Code | file:1–5 | provider binding for another runtime; scope [U] |

### 3b. On-demand AI-platform elements [V]
| # | Element | Kind | Owner | Purpose (registry notes) | Inputs → Outputs | Deps | Accepted BC / CAP | Registration and status | Reaches the model? | Evidence | Finding |
|---|---|---|---|---|---|---|---|---|---|---|---|
| 21 | `workflow-state.php` | asset | Implementation Guidance (CMP-004) | "authoritative per-work-item workflow state record (… append-only, state = fold)" | CLI args → JSON stdout; appends to `.claude/runtime/workflow/<item>.json` | — | **[D] BC-7 / CAP-14** (Capability Map v2:28) | **AST-015** adopted 2026-08-14 | yes, when run by the agent | registry:335–349 | registry trace CAP-05: documented difference (ADR-AIP-03:47) |
| 22 | `session-resolve.php` | asset | Implementation Guidance (CMP-004) | "read-only Session Assignment Resolver" | CLI → verdict JSON | AST-015 (subprocess) | **[D] BC-7 / CAP-14** | **AST-016** adopted 2026-08-15; V-3 open | yes, when run | registry:351–366 | as row 21 |
| 23 | `session-bootstrap.php` | asset | Implementation Guidance (CMP-004) | "read-only Session Bootstrap & Responsibility Resolution" | CLI → report JSON | AST-015 | **[I]** BC-7 (not named by any accepted record) | **AST-017** `verify` | yes, when run | registry:368–379; review records listed in §0.1 | **History:**<br>• first independent verification: **RETURN FOR CORRECTION**;<br>• CORRECTION-001 re-verification passed **only the commissioned targets V-1, V-3, V-5**;<br>• governance adoption review **refused at the start gate twice** (b51dba91, d31ea60f).<br>No adoption record; the registry still says `verify`. |
| 24 | `next-actor-orchestration.php` | asset | Implementation Guidance (CMP-004) | "Next-Actor Orchestration / Business-Language Handoff" | CLI → JSON; `appoint` writes via AST-015 | AST-015 | **[I]** BC-7 | **AST-018** `verify` | yes, when run | registry:381–392; `…AST-018-INDEPENDENT-VERIFICATION-START-GATE-REFUSAL-7c2690ae.md` | independent verification refused at the start gate; none on record |
| 25 | `activate-commissioned-fresh-session.php` | asset | Implementation Guidance (CMP-004) | "ActivateCommissionedFreshSession … constrained fresh-session self-binding" | CLI → JSON; writes via AST-015 | AST-015, 017, 018 | **[I]** BC-7 | **AST-019** adopted 2026-08-24; RV-F1 / F2 open | yes, when run | registry:394–409 | — |
| 26 | `operating-model.php` | mechanism | KOS-OPERATING-MODEL-001 | the "human-facing operating layer … rendered over AST-017/AST-018 by a thin, read-only presenter" (developer guide index 05) | CLI → report | AST-017, 018 | [U] | **no AST id**; governance-reviewed as L2 | yes, when run | `2026-08-23-KOS-OPERATING-MODEL-001-GOVERNANCE-ADOPTION-REVIEW.md:123` | governed, registration undecided [U] |
| 27 | `.claude/platform/OPERATING_INSTRUCTIONS.md` | asset | Implementation Guidance (CMP-004) | operating doctrine for the AI engineer | — → loaded at session start | — | BC-2 | **AST-013** adopted | yes [D] | registry:285–300 | matches |
| 28 | `.claude/skills/role-*` (4) | mechanism | KnowledgeOS lane [I] | "Start this session as the KnowledgeOS … (user-invoked only)" | user invocation → instructions loaded | — | [U]; role-model ownership deferred to ADR-AIP-04 (a proposal) | **none** | yes, when invoked [D] | `SKILL.md` descriptions | **[O]** not invoked in the EKS session |
| 29 | `.claude/agents/kos-*` (3) | mechanism | KnowledgeOS lane [I] | lane-reviewer: "Independent reviewer for the KnowledgeOS manual-theory lane"; theory-reviewer: "Independent, read-only research reviewer …"; verification-auditor: "audit run of the existing EKS implementation …" | commission → report | — | [U]; BC-4 candidates [I] (ADR-C7 open) | **none** | yes, to the commissioning agent | agent `description:` lines | — |
| 30 | `skill-creator@claude-plugins-official` | mechanism [I] | [U] | a third-party plugin skill | — | — | [U] | **none** | yes, when used [D] | `settings.json` `enabledPlugins` | — |
| 31 | `knowledgeos-ksme/`, `lib/` | [U] | [U] | not examined (bounded) | — | — | — | — | — | — | [U] |
| 32 | `.claude/scripts/run-gates.sh` | asset (planned) | Verification & Evidence (CMP-005) | "first implementation of the Verification Engine's gate execution" | — | — | BC-3 / CAP-07 | **AST-010** `planned` (2026-07-08) | n/a | registry:256–267; no file in any commit (T-2) | implementation gap |

### 3c. Configuration content of AST-001 (`.claude/settings.json`) and the tracked `settings.local.json` [V]
| Element | Kind | Value | Effect | Reaches the model? | Finding |
|---|---|---|---|---|---|
| `permissions.deny` (23) | asset content (AST-001) | **Bash:** the 5 artisan DB prefixes (including `db:seed`); `rm -rf`, `rm -r`, `chmod`, `chown`, `git push --force`, `git reset --hard`, `git clean`; **`Bash(*P3B-HOLDOUT*)`**. **Read:** `.env*`, keys, pem, credentials, `storage/**`, P3B-HOLDOUT paths | a pre-hook guard layer; **duplicates AST-007's DB protection** by prefix | yes (a denied call is reported) [D] | part of AST-001; matching untested (EKS-104 R-7) |
| `permissions.ask` (22), `allow` (9) | asset content | allow: edits to CONTEXT, sessions, plans; git status / diff / log / add | interaction policy | indirectly | — |
| `autoMemoryEnabled: false` | asset content | — | disables harness memory; companion to row 8 (`.claude/scripts/README.md`) | — | replaces native memory with repository files [I] |
| `plansDirectory: ./.claude/plans` | asset content | also in `settings.local.json` | harness plans go to `.claude/plans`; ES-004.2 sends governed plans to `docs/plans` | — | **two plan homes** [V]; see row 1 |
| `enabledPlugins` | asset content | skill-creator | row 30 | — | — |
| `.claude/settings.local.json` (tracked) | [U] | `permissions.allow` (37), `plansDirectory`; **no committed hooks** | local permission extension | indirectly | tracked despite the "local" name; registry status [U] |
| AST-001 record | asset | note names the "PlanCreate hook … machine-local" | that hook was unwired on 2026-07-11 (AST-008); the db-safety command also changed in EKS-104 | — | **[G] stale record** (verified 2026-07-08) |

### 3d. Project-side elements (R-42 exclusion grounds) [D / U]
| Element | Kind | Moment | Reaches the model? | Finding |
|---|---|---|---|---|
| `.husky/` pre-commit, post-commit, pre-push | mechanism | git | indirectly (command output) | out of scope by R-42 ("git hooks") [D]; blind to worktrees and `.claude/` tooling [V] |
| `scripts/observations/*` | mechanism | git (post-commit) **and** POST_ARTIFACT via row 12 (`claude-code-trigger.sh:41`) | human only (via row 12) | classification [U] |
| `package.json` scripts (`design-check`, `knowledge-lint`, `docs:placement`, `verify`, …) | mechanism | on demand | yes, when the agent runs them | project tools [D: R-42 grounds] |

### 3e. EKS engineering-knowledge elements [V]
| Element | Kind | Owner | Purpose | Inputs → Outputs | Deps | Moment | Registration | Home | Status | Reaches the model? | Evidence | Finding |
|---|---|---|---|---|---|---|---|---|---|---|---|---|
| `scripts/knowledgeos/governance/engineering_path/eks_path.py` (classify, briefing, rules check, principles validate, briefing-reminder) | mechanism | EKS (EKS-77, EKS-85 …) [V] | path risk classification; deterministic sourced briefing for explicit inputs ("the task text is not interpreted", `domain/briefing.py:390`) | paths / contexts / references → stdout JSON / Markdown; `briefing.jsonl` | `pks/engineering-path/*`, `bounded-contexts.yaml`, the package | ON_DEMAND via npm; PRE_ACTION via row 11 | **none** | EKS backlog | live | yes, when run | `package.json:28–31`; R-101 §3 | **where EKS sits relative to the platform is [U]**; ADR-C4 is open (ADR-AIP-03 §5) |
| `pks/engineering-path/risk_rules.yaml`, `principles.yaml` | knowledge artefact | product (R-101) [D] | classifier and principle inputs | read by `eks_path` | — | — | out of registry scope [D] | `pks/` | live | via `eks_path` output | R-101 | — |
| `docs/knowledge/schema/bounded-contexts.yaml` | knowledge artefact | knowledge governance (BC-1 territory) [I] | the context map the briefing reads | read by `eks_path` | — | — | out of scope | `docs/knowledge/` | **stale** | via the briefing | `faa8d61e2` (2026-06-27); EKS-102 §2.4 | 5 of 15 contexts unmapped |
| Membership pilot package (`…20261127-2130-…`) | knowledge artefact | EKS | the only knowledge package | read by `eks_path` | — | — | out of scope | EKS brainstorming | non-authoritative [D] | via the briefing | file header | — |
| `engineering/verification/observations/briefing.jsonl` | knowledge artefact [I] (run evidence) | EKS | briefing run log | appended by `eks_path` | — | — | out of scope | — | gitignored | no | `.gitignore:45` | — |

## 4. Existing evidence reused
- **Stage-2 bounded-context confirmation (2026-08-17):** OQ-6 / ADR-C3, M-4, ADR-C4.
- **Accepted architecture records:** ADR-AIP-03; the BASELINE-002 acceptance with Capability Map v2, Landscape v2 and Context Map v2; the BASELINE-003 acceptance with the BC-7 domain model; Phase A v1.1.
- **Review evidence:** T-2 (its reconstructions) and the focused re-check (its record checks).
- **The harness analysis:** channel semantics, plus the [O] observation.
- **Earlier EKS work:** EKS-102 §2.4; EKS-103 RC-1, RC-8; the EKS-104 records.
- **The ARB Decision Docket:** D-9 / D-9a.

## 5. Registry reconciliation findings (RD-n)
| # | Category | Finding |
|---|---|---|
| RD-1 | missing registration: [V] absent / [U] breach | 9 hook commands (8 scripts) and `context-router.py` have no AST id. OQ-6 recorded 3 on 2026-08-17; **ADR-C3 is open.** |
| RD-2 | stale record | AST-001 (note; db-safety command), AST-002 (`a72528b29`), AST-007 (verified method), AST-012 (changed 2026-11-27). All four were last verified 2026-07-08. AST-014, 015, 016 and 019 carry later verifications. |
| RD-3 | unregistered addition to a registered asset | `db_safety_check.py` + tests (AST-007, EKS-104); breach [U] (ADR-C3) |
| RD-4 | implementation gap | AST-010 planned 2026-07-08, never implemented |
| RD-5 | stale status | **AST-017:** first independent verdict RETURN FOR CORRECTION; CORRECTION-001 re-verification passed only V-1, V-3, V-5; adoption review refused at the start gate twice; the registry says `verify`. **AST-018:** verification refused at the start gate; none on record. |
| RD-6 | unresolved classification | skills (4), agents (3), plugin, root CLAUDE.md, AGENTS.md, `settings.local.json`, `scripts/observations/` via the trigger. Role-model ownership is deferred to ADR-AIP-04, which is a proposal. |
| RD-7 | governance-reviewed, no asset id | `operating-model.php` (L2 of KOS-OPERATING-MODEL-001) |
| RD-8 | Platform Cost drift (derived; "a discussion tool, never a KPI") | Against the ADR-AIP-02 baseline:<br>• components 8 → 8<br>• assets 11 → **19** registered entries (all ids, including deprecated and planned)<br>• scripts 6 (`.sh` only) → **24** tracked files of any type (not like-for-like)<br>• hook wirings 8 → **16** commands<br>• commands 0 → **4 skills + 1 plugin**, treating skills as the baseline's "commands" [I]<br>• agents 0 → **3**<br>• registry 283 → **409** lines<br>The ARB docket's D-9 / D-9a already proposes deriving this metric. |
| RD-9 | stale status | `platform.iteration: 1` |
| RD-10 | documented model-versus-registry difference / interpretation | **[D]:** AST-015 and AST-016 are traced CAP-05 / implementation-guidance in the registry, while the accepted model puts them in BC-7 / CAP-14 (Capability Map v2:28). Re-registration is expressly not authorised (ADR-AIP-03:47).<br>**[I]:** AST-017, 018 and 019 (registered 2026-08-22 and 24, traced CAP-05) are plausibly part of the same mechanism. **No accepted record places them in BC-7.** |

## 6. Observations (interpretations, not gaps) [I]
- **O-1 [O]:** in the EKS session, the channels that demonstrably shaped the agent were the CLAUDE.md files (loaded in full), CLIs the agent ran, the DB-safety block, and commissions to subagents.
- **O-2:** knowledge **delivery** for a task (briefing, packages) is closest to CAP-01's "task-relevant knowledge bundle" language, not CAP-03. CAP-03 is "capture & quarantine" / "curation … not built". EKS's relation to the accepted capability model is unrecorded (§3e).
- **O-3:** independent review by commissioned subagents (EKS-104's gates) resembles CAP-11 (BC-4). The `kos-*` agents are concrete candidates. ADR-C7 is open, and CMP-006 remains `deferred`.
- **O-4:** registration discipline is current up to 2026-08-24 for the orchestration assets (AST-015 … 019; BC-7 documented for 015/016 only). It is not current for the hooks and EKS mechanisms added later.

## 7. Questions for Round 2 and the Principal [U]
These are not answered here; the prior governance records are named.
- **Q-R2-1:** is EKS part of the (renamed, R-35) Engineering Platform, or a project-side tool? See ADR-C4 and R-101 §3.
- **Q-R2-2:** are root CLAUDE.md, AGENTS.md, the skills, the agents and the plugin registrable assets? See ADR-AIP-04, a proposal, for role-model ownership.
- **Q-R2-3 = ADR-C3** (open since 2026-08-17): does registry-first bind hook wiring, and what is the disposition of the now 9 unregistered commands?
- **Q-R2-4:** do CMP-003 and CMP-006 stay deferred, given O-2 and O-3? See ADR-C4 and ADR-C7.
- **Q-R2-5:** does RD-8 trigger the AIP-14 over-evolution review? See docket D-9.
- **Q-R2-6 (new, from RC-1):** should AST-017, 018 and 019 be recognised as BC-7 / CAP-14 mechanism assets by an accepted act? Today only AST-015 and AST-016 are.

## 8. Principal decision point (T-3)
1. Accept Revision 3 as the Round 1 baseline, or return it. **No further review was commissioned.**
2. Decide separately whether Round 2 is authorised, and with which of Q-R2-1 … 6.
3. RD remedies are not decided here.

## 9. Confirmation
- Only this report changed (rewritten in place as Revision 3).
- The focused re-check report is unchanged.
- No registry, code, hook, settings, story, backlog, CONTEXT or session-log change.
- No Round 2.
