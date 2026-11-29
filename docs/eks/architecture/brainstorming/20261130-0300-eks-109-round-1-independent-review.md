# EKS-109 Round 1 (T-2): independent review of the T-1 system anatomy report

| Field | Value |
|---|---|
| **Status** | **REVIEW · READ-ONLY · RECOMMENDATION ONLY.** It decides nothing. Acceptance belongs to the Principal (T-3). |
| **Report reviewed (T-1)** | `docs/eks/architecture/brainstorming/20261130-0230-eks-109-system-anatomy-round-1.md`, commit `9ab9a822d` (137 lines) |
| **Repository state examined** | HEAD = `9ab9a822d`, branch `election-flow-updated`. Committed content only. Working-tree changes from other sessions were excluded: the untracked `.claude/scripts/session-write-guard.py` and the uncommitted hook block in `.claude/settings.local.json`. |
| **Reviewer role** | Independent read-only reviewer (subagent), commissioned for T-2 with the Principal's amendment. I did not write T-1, EKS-104 or the harness analysis. |
| **Date** | 2026-11-29 |
| **Scope** | The six commission checks plus the amendment's priorities 1–6 and structure A–F. |
| **Limitations** | (1) I could not reproduce the SessionStart delivery observation ("2 KB preview of 968.6 KB") from the repository. It is the T-1 session's self-report about its own harness (n = 1). (2) I did not run any hook. I read them and inspected their output channels statically. (3) I did not examine `.claude/scripts/knowledgeos-ksme/` or `lib/` beyond listing them, and neither did T-1. (4) I opened excluded paths only to check whether they were tracked. I did not read their content. |

---

## Recommendation (D)

**RETURN FOR CORRECTION.**

T-1's core register facts hold:
- 16 hook commands are wired;
- 7 of them map to registered assets and 9 do not;
- AST-010 is absent;
- AST-017 and AST-018 are at `verify`;
- the AST-001 and AST-007 records are stale;
- the skills and agents are unregistered.

The report is still not fit to serve as the Round 1 reconciliation baseline yet, for four reasons:
1. It reconciles against an **outdated accepted model**. It omits ADR-AIP-03 (Accepted 2026-08-17: BC-7, CAP-14) and the accepted context map v2, although its own plan required reading ADR-AIP-03.
2. It presents a **recorded, open governance question as a breached binding rule**. Whether the registry-first rule binds hook wiring is ADR-C3 / OQ-6, and ADR-AIP-03 §5 states it is not decided.
3. It contains **one incorrect drift claim** (D-5, for AST-017) and **interpretations labelled as gaps** (D-7, D-1, CAP-01 "fails").
4. It **omits deliverable columns** that the EKS-109 story and plan require (kind, owner, purpose, inputs and outputs).

The corrections are bounded and need no new research. The table below lists them.

This is a reviewer recommendation, not a Principal decision.

**Finding counts:** BLOCKER 0 · MAJOR 6 · MINOR 12 · NIT 3.

---

## A. What I verified and how
- **Read in full or in the relevant parts:**
  - the T-1 report;
  - `.claude/platform/registry.yaml` (409 lines at HEAD);
  - `.claude/settings.json` and the committed `.claude/settings.local.json`;
  - ADR-AIP-01, ADR-AIP-02 and ADR-AIP-03;
  - ADR-AIP-LOG R-42 and R-101 (and a grep of the whole log for the names of the unregistered hooks);
  - Phase-02.5 §2 (CAP table);
  - `.claude/plans/AIP-iteration-1-construction.md` (Platform Cost ledger);
  - `.claude/scripts/README.md`;
  - the headers and output channels of every hook script;
  - `inject-context.sh` and `context-router.py`;
  - `db-safety-check.sh` and `db_safety_check.py`;
  - the EKS-109 story and plan;
  - the harness analysis `20261130-0130-…`;
  - the Stage-2 bounded-context confirmation (2026-08-17) §OQ/ADR-C list;
  - the AST-017 and AST-018 review records in `docs/knowledgeos/reviews/`.
- **Commands run (all read-only):**
  - `git ls-files`, `git ls-tree`, `git log`, `git show`, `git check-ignore`;
  - `wc`, `grep`, `ls`, `find`;
  - a python JSON key listing.
- **Reconstructions:**
  - the baseline settings, rebuilt from `6b638ef4a` (the last `settings.json` commit before 2026-07-09): 8 hook commands, with `db-safety-check` counted twice and `timestamp-plan` included; scripts directory 6 `.sh` files plus README;
  - the registry entry count at HEAD: 19 `- id: AST` entries;
  - the git history for `.claude/scripts/run-gates.sh`: none on any branch.

---

## B. Verification matrix

| # | Claim (T-1 line) | T-1 conclusion | Independent evidence | Result | Correction |
|---|---|---|---|---|---|
| 1 | 16 hook commands (66, 114) | 16 | `settings.json` at HEAD: PreToolUse 7 (db-safety 1; Write\|Edit 5; ExitPlanMode\|Write 1) + PostToolUse 2 + SessionStart 2 + Stop 4 + SessionEnd 1 = 16 | VERIFIED | — |
| 2 | 7 registered, 9 unregistered (66, 107) | AST-002, 003, 004, 005, 006, 007, 014; rows 9–16 | Path match against the registry confirms all 7. The 9 unregistered are project-knowledge-guard, engineering-placement-guard, context-route-reminder, eks_path briefing-reminder, claude-code-trigger, session-id-log start, session-id-log end, development-status-sync and publicdigit-todo-sync. `session-id-log` is 1 script behind 2 commands, so the count is 9 commands but 8 scripts. T-1 says so (66). | VERIFIED WITH OBSERVATIONS | D-1 should say "9 commands (8 scripts)" |
| 3 | 18 registered assets (114; commit subject "18 AST") | 18 | 19 entries (AST-001 … 019). AST-008 is `deprecated` and AST-010 is `planned`. Baseline "assets 11" counted 001–011 *including* 008 and 010. T-1's own plan says "8 CMP / 19 AST". | INCORRECT | 19 (like-for-like with the baseline); or 18 with the exclusion rule stated |
| 4 | 8 components (28–39) | 8 | CMP-001 … 008, lines 43–110; statuses quoted verbatim and correct | VERIFIED | — |
| 5 | 25 scripts (114) | 25 | 24 tracked top-level files (excluding README, tests, lib, knowledgeos-ksme). The 25th is the **untracked** `session-write-guard.py` from another session, which T-1 line 8 says is excluded. The baseline "6" counted `.sh` only; 24 mixes `.sh`, `.php` and `.py`. | INCORRECT | 24 tracked; state the counting method |
| 6 | 3 agents, 4 skills (76, 114) | 3 / 4 | `.claude/agents/kos-*.md` ×3; `.claude/skills/role-*/SKILL.md` ×4. Not counted: `enabledPlugins: skill-creator@claude-plugins-official` (a project-enabled plugin skill) | VERIFIED WITH OBSERVATIONS | Record the enabled plugin |
| 7 | Platform Cost baseline quote (19) | quoted | ADR-AIP-02:30 ends "**· registry 283 lines**". T-1 drops it without an ellipsis, and D-8 leaves registry lines out (283 → 409 at HEAD). The ledger caveat ("a discussion tool, never a KPI") is not mentioned. | PARTIALLY VERIFIED | Quote it in full; add registry lines; cite the caveat |
| 8 | ADR-AIP-01 quotes and chain (12–18) | [D] | Both quotes match (lines 29 and 55, the first truncated). The chain "CAP → CMP → AST → provider binding" is not stated in ADR-AIP-01, which has no AST ids. It combines Phase-03A and the registry identity rule (registry lines 7–9). | PARTIALLY VERIFIED | Cite the registry header as the source of the CMP/AST identity |
| 9 | Accepted model is CAP-01 … CAP-13 (14) | [D] | **ADR-AIP-03, Accepted 2026-08-17:** BC-7 Governed Session Orchestration recognised; **CAP-14** assigned to BC-7; the CMP-004 placement of AST-015 … (the orchestration mechanism) "stands as a physical placement" only. Context map v2 was accepted 2026-08-17. The T-1 plan §2.1 lists ADR-AIP-03, but T-1 never cites it. | INCORRECT (incomplete model) | Add ADR-AIP-03 and context map v2. Reconcile AST-015 … 019 (registry trace CAP-05 / implementation-guidance) against BC-7 / CAP-14, noting that ADR-AIP-03 authorises no re-registration |
| 10 | R-42 quote (24) | [D] | Matches the log (line 28), with a correct ellipsis | VERIFIED | — |
| 11 | "R-42 scope test" (26) | [I] | R-42 states grounds for *exclusion*: "no AI runtime moment **and** no AIP lineage". T-1 inverts it into an *inclusion* test on runtime moment alone. It is labelled [I] at line 26, but the 3a heading (43) and D-1 (107) use it as settled. | NOT VERIFIED as a governed rule (it is an interpretation) | Keep it as [I] wherever it is used; see F-2 |
| 12 | Registry-first "BINDING" (21, 107) | [D] binding, breached by 9 hooks | Wording verified (registry lines 11–18, a comment that records an ARB rule). **Its scope for hook wiring is an open, recorded question:** Stage-2 2026-08-17 OQ-6 / **ADR-C3** ("binding or advisory for hook wiring; disposition of the 3 unregistered hooks", priority high). **ADR-AIP-03 §5 lists "registry-first scope (ADR-C3)" as not decided.** | PARTIALLY VERIFIED | D-1 → [U] / [G] conditional on ADR-C3; cite the prior finding |
| 13 | R-101 (25) | [D] | Correct. Omitted: R-101 §3, "EKS remains product-independent … PKS supplies product inputs to EKS", which bears directly on row 25 / Q-R2-1 | VERIFIED WITH OBSERVATIONS | Cite §3 at row 25 |
| 14 | AST-001 note stale (47) | [G] | The registry note (line 130) still names the PlanCreate hook. AST-008 notes say it was unwired on 2026-07-11. The `db-safety` command also changed (EKS-104 removed the `$CLAUDE_TOOL_INPUT` argument) after the 2026-07-08 verification. | VERIFIED | Add the EKS-104 command change |
| 15 | AST-002 stale; CAP-01 "does not deliver in practice" (48, 108) | [G] | **Stale: yes, but the stronger evidence is missed.** `inject-context.sh` was changed on 2026-09-30 (`a72528b29`: adds `CONTEXT-publicdigit.md` and calls `context-router.py`) after its 2026-07-08 verification, with no registry update. **"Fails in practice":** rests on one self-reported session. Generated output (≈988 KB from the three files alone: 236,389 + 629,963 + 121,231 bytes) is not the same as delivered output (the harness preview). The registry's verified claim concerns plan resolution and source governance, not delivery size. | PARTIALLY VERIFIED (stale) / NOT VERIFIED (delivery failure: UNVERIFIED, n = 1) | Separate the two. Cite `a72528b29` as the staleness evidence. Mark the delivery claim as a session observation [I], not [V] or [G] |
| 16 | 968.6 KB / 2 KB preview (48) | [V, this session] | Its source is the harness analysis (line 28, "[V]", self-report). It cannot be reproduced from the repository. The size is plausible (the injected files total ≥ 987,583 bytes at HEAD; the session log varies). | NOT VERIFIED (UNVERIFIED) | Relabel as a session observation and cite the harness analysis |
| 17 | AST-007 stale; `db_safety_check.py` and the tests unregistered (53) | [G] | Registry line 217 says "blocks … unless testing env" and "positional arg assumes CLAUDE_TOOL_INPUT". The current hook header (lines 3–8) says "NO testing exemption" and "Arguments … are NOT read". The decision script and the tests are absent from the registry. | VERIFIED | — |
| 18 | AST-010 file absent (36, 110) | [G] | Not present, and not in any commit on any branch. Registered `planned` on 2026-07-08. | VERIFIED | Classification: planned and never implemented. This is not stale documentation. |
| 19 | AST-011 exists (38) | [V] | The file exists | VERIFIED | — |
| 20 | AST-012 verified 2026-07-08, changed 2026-11-27 (64) | [V] | Last change `a589db3f8` (2026-11-27). The record is not re-verified, yet T-1 leaves AST-012 out of the D-2 staleness list. | VERIFIED WITH OBSERVATIONS | Add AST-012 to D-2, or explain why it is left out |
| 21 | AST-013 … 016, 019 statuses (72, 74) | adopted; V-3 open | Matches the registry (016 `finding_open` V-3; 019 adopted 2026-08-24 with RV-F1/F2 open) | VERIFIED | — |
| 22 | AST-017/018 at `verify` since 2026-08-22; "no record of the independent verification" (72, 111) | [G] | At `verify`: yes. **AST-017:** committed `…BOOTSTRAP-001-INDEPENDENT-VERIFICATION.md` (2026-08-22, falsification review) and `…CORRECTION-001-INDEPENDENT-RE-VERIFICATION.md` ("V-1 PASS · V-3 PASS · V-5 PASS") **exist**. What is missing is the governance adoption review: two START-GATE-REFUSAL records. **AST-018:** only a start-gate refusal (`…AST-018-INDEPENDENT-VERIFICATION-START-GATE-REFUSAL-7c2690ae.md`); no verification. | INCORRECT for AST-017; VERIFIED for AST-018 | Reword D-5 |
| 23 | `operating-model.php` has no AST id (73) | [G] | True; it appears only in AST-019's `verified` and `notes`. But it is **L2 of KOS-OPERATING-MODEL-001**, assessed in `2026-08-23-…GOVERNANCE-ADOPTION-REVIEW.md` (line 123: the "three verified layers"). AST-019 records "adopted L1/L2/L3 unchanged". | VERIFIED WITH OBSERVATIONS | Classification: a governance-adopted layer with no AST id. It is not ungoverned. |
| 24 | `context-router.py` unregistered (63) | [U] | True. Added 2026-09-30 and called from `inject-context.sh`:22–24 | VERIFIED | Its addition is also evidence that AST-002 is stale (#15) |
| 25 | Root CLAUDE.md 18.6 KB, unregistered (64) | [U] | 18,644 bytes; no registry entry; AST-012 is `.claude/CLAUDE.md` | VERIFIED | — |
| 26 | Output channels, rows 4–16 | various | Static check: Stop reminders use `systemMessage`. Discipline, ddd and context-route use `additionalContext` + `systemMessage`. The placement guard exits 1; the knowledge guard exits 2. The trigger prints to stdout. `publicdigit-todo-sync` exits 1 with stderr on failure. **`session-id-log` writes a log file** (appends rows), so "none" (row 14) is wrong. `development-status-sync` also prints a reminder. | VERIFIED WITH OBSERVATIONS | Row 14 → "files"; row 15 → "files + human reminder" |
| 27 | Moment mapping Stop → SESSION_END (rows 4, 6, 15, 16) | — | This follows the registry's own convention (AST-004/006 are wired on `Stop`). `Stop` fires per assistant turn, and only `session-id-log end` is on `SessionEnd`. T-1 does not mark the difference. | VERIFIED WITH OBSERVATIONS | Note that it is a mapping convention |
| 28 | `bounded-contexts.yaml` unchanged since 2026-06-27 (85) | [V] | Last commit `faa8d61e2`, 2026-06-27 | VERIFIED | (I did not recount "5 of 15 unmapped"; it is sourced to EKS-102) |
| 29 | `briefing.jsonl` gitignored (87) | [V] | `.gitignore:45`; not tracked | VERIFIED | — |
| 30 | 3d: `scripts/observations/*` out of scope, as it runs at no AI moment (91) | [D] | `claude-code-trigger.sh`:41 runs `scripts/observations/observe.php` from a PostToolUse hook, so it does run at an AI moment through the hook | PARTIALLY VERIFIED | State the indirection; leave the classification [U] |
| 31 | D-7: CMP-003 and CMP-006 "realised de facto" (113) | [G] | CAP-03 is "Knowledge **Capture & Quarantine**" (registering AI output as `authority: generated`; curating packages). It is not knowledge *delivery*; delivery of a "task-relevant knowledge bundle" is CAP-01. CAP-11 (attempt-to-reject reviews) does resemble commissioned subagent review, and the `kos-*` agents (row 23) are the concrete candidates, but T-1 does not connect them. | NOT VERIFIED (interpretation presented as a gap) | Move to §6 as [I]; correct the CAP-03 description |
| 32 | D-2: "Nothing has been re-verified since 2026-07-08" (108) | [G] | Correct for AST-001/002/007. As a general statement it is false: AST-014 (2026-07-26), 015, 016 and 019 carry later verifications. | PARTIALLY VERIFIED | Limit it to the three records |
| 33 | D-9: `platform.iteration: 1` (115) | [V] + [I] | Line 31 confirmed | VERIFIED | — |
| 34 | Read-only, no remedy, no Round 2 (5, 129–137) | — | The commit touches 1 file. §7 poses questions only, and §8 defers remedies. | VERIFIED | — |

---

## C. Independent findings register

### MAJOR

| ID | Finding | Evidence | Correction |
|---|---|---|---|
| **F-1** | **The reconciliation model is outdated.** T-1 §1 presents CAP-01 … 13 and Baseline v1.0 as "the accepted classification model". It omits **ADR-AIP-03 (Accepted)**, which recognised BC-7 and assigned CAP-14, and the accepted context map v2. As a result, AST-015 … 019 are reported as "current" CMP-004 / CAP-05 assets (T-1:35, 72, 120), while the accepted model re-labels them as BC-7 mechanism assets that are only *physically* placed in CMP-004. The plan's method step 1 required reading ADR-AIP-03. | T-1:11–19, 35, 72; ADR-AIP-03 header and lines 89–97; `docs/knowledgeos/reviews/2026-08-17-KOS-ARCH-BASELINE-002-context-map-v2.md` (ACCEPTED 2026-08-17); plan §2.1 | Add ADR-AIP-03 and context map v2 to §1. Record the trace mismatch (registry `capability: CAP-05`, `context: implementation-guidance` against BC-7 / CAP-14) as a **documented difference, not drift**: ADR-AIP-03 expressly authorises "no re-registration of assets". |
| **F-2** | **An open governance question is presented as a breached binding rule.** D-1 says the 9 hooks are unregistered "despite the binding registry-first rule", and the 3a heading puts them "in registry scope by the R-42 test". The question whether the registry-first contract binds hook wiring was **recorded as open on 2026-08-17** (Stage-2 OQ-6: "If yes, the 3 unregistered hooks are violations; if no, the contract's scope needs restating"; ADR-C3, priority high). Accepted ADR-AIP-03 §5 lists it as **not decided**. T-1 neither cites this nor reuses it, although its §4 claims to reuse existing evidence. Runtime location alone does not establish registration duty: some hooks were wired by explicit Principal acts (for example EKS-85 activation `a589db3f8`), and R-42 is an exclusion ruling, not an inclusion rule. | T-1:26, 43, 66, 107, 125; Stage-2 lines 104, 182, 192; ADR-AIP-03 line 73 | Relabel D-1 as **[V]** (9 commands lack an AST id) + **[U]** (whether that is a breach depends on the unresolved ADR-C3). Cite OQ-6 / ADR-C3 and the 2026-08-17 count of 3 unregistered hooks (now 9). Q-R2-3 should reference ADR-C3 rather than present the question as new. |
| **F-3** | **D-5 is incorrect for AST-017.** T-1 says there is "no record of the independent verification" for AST-017/018. For AST-017, a committed independent falsification review and a committed independent re-verification (PASS on V-1, V-3 and V-5) exist. What is missing is the **governance adoption** step (refused at the start gate). The claim holds only for AST-018. | T-1:72, 111; `docs/knowledgeos/reviews/2026-08-22-KOS-SESSION-BOOTSTRAP-001-INDEPENDENT-VERIFICATION.md`; `…CORRECTION-001-INDEPENDENT-RE-VERIFICATION.md`:9; `…GOVERNANCE-ADOPTION-REVIEW-START-GATE-REFUSAL-*.md`; `…AST-018-INDEPENDENT-VERIFICATION-START-GATE-REFUSAL-7c2690ae.md`:10 | D-5 → "AST-017: independently verified, governance adoption not completed (start-gate refusals). AST-018: verification refused at the start gate; no verification on record." |
| **F-4** | **Interpretations are labelled as gaps or facts.** (a) D-7 / O-2 call CMP-003 "knowledge delivery, done by EKS briefing". CAP-03 is capture and quarantine, so the mapping is both mischaracterised and an [I] placed in the [G] list. (b) Row 2 and O-1 state "CAP-01 … does not deliver in practice" as [G], resting on one self-reported session and on generated size rather than delivered content. (c) The CMP-006 "de facto" claim may be reasonable as [I], but it is not a registry gap. | T-1:33–34, 37, 48, 113, 118–119; Phase-02.5 lines 38, 40, 48 | Move D-7 to §6 as [I] and correct the CAP-03 wording. Restate row 2 as "observation (n = 1, self-report, UNVERIFIED): the SessionStart output exceeded the harness preview limit in one session". Keep "generated" and "delivered" apart. |
| **F-5** | **The Round 1 deliverable is incomplete against its own story and plan.** The EKS-109 story (line 44) and plan §2.3 require, for every element: kind (capability / component / asset / mechanism / knowledge artefact), **owner**, **purpose** (quoted from evidence), **inputs and outputs**, reaches-the-model and status. The T-1 tables have no kind, owner, purpose or inputs columns, and "Reaches" stands in for outputs. The plan's enumeration list also names `AGENTS.md` (present at root, not covered) and "`settings.json` hooks **and permissions**" (permissions not covered). | `docs/knowledgeos/backlog/EKS-109-…md`:44; plan §2 steps 2–3; T-1 §3 tables | Add the missing columns. Where evidence cannot settle the owner, mark it [U] rather than leave the column out. Cover `AGENTS.md` and `permissions`. |
| **F-6** | **The inventory is incomplete on `settings.json` non-hook keys and adjacent configuration.** Not inventoried: `permissions.deny` (a second PRE_ACTION guard layer that duplicates the DB-command protection of AST-007, plus read denials); `autoMemoryEnabled: false` (a deliberate companion control to `project-knowledge-guard`, per `.claude/scripts/README.md`); `plansDirectory: ./.claude/plans` (routes harness plans to `.claude/plans`, while ES-004.2 routes governed plans to `docs/plans`); `enabledPlugins` (skill-creator); and the tracked `.claude/settings.local.json` (permissions plus `plansDirectory`, no committed hooks). T-1 row 1 treats `settings.json` only as "config" plus a hook count. | `.claude/settings.json`:133–198; `git show 9ab9a822d:.claude/settings.local.json`; `.claude/scripts/README.md` (knowledge-guard row) | Add these as elements of AST-001 (configuration content) with [V] facts. Classify each as [U] where its registry status is a question, not a gap. |

### MINOR

| ID | Finding | Evidence | Correction |
|---|---|---|---|
| F-7 | The asset count is 18 against 19 actual entries, inconsistent with the baseline method and with the T-1 plan ("19 AST") | registry; plan L-2 | Use 19, or state the exclusion rule |
| F-8 | The script count of 25 includes another session's **untracked** `session-write-guard.py`, contrary to T-1:8. The comparison with the baseline is not like-for-like (the baseline counted only `.sh`) | `git ls-files`; `git status` | 24 tracked; state the method |
| F-9 | The Platform Cost quote is truncated ("· registry 283 lines" dropped); registry lines are not compared (283 → 409); the ledger caveat is omitted | ADR-AIP-02:30; construction plan lines 18–25 | Quote it in full and add the row |
| F-10 | The CMP/AST "chain" is attributed to ADR-AIP-01 [D], which does not state it | ADR-AIP-01 (no AST/CMP ids) | Cite the registry header (lines 7–9, 39–42) |
| F-11 | AST-002 staleness evidence is misplaced. The real evidence is the 2026-09-30 code change (`a72528b29`), not the delivery outcome. Related unrecorded fact: plan resolution only searches `.claude/plans/`, so plans in `docs/plans/` are never injected, and there is no `Plan:` line in CONTEXT.md, so the legacy fallback is used | `inject-context.sh`:30–39; `git show a72528b29` | Cite the change; record the plan-resolution fact as [V] |
| F-12 | D-2 "Nothing has been re-verified since 2026-07-08" is over-general, and AST-012 (changed 2026-11-27, verified 2026-07-08) is missing from the stale list | registry AST-012/014/015/016/019 | Limit the scope and add AST-012 |
| F-13 | `operating-model.php` is presented as plain drift (D-3). It is a governance-reviewed L2 layer of KOS-OPERATING-MODEL-001 without an AST id. | `2026-08-23-KOS-OPERATING-MODEL-001-GOVERNANCE-ADOPTION-REVIEW.md`:123; AST-019 `verified` | Reclassify as [U]: "governed layer, registration status undecided" |
| F-14 | Row 14 says `session-id-log` reaches "none", but it writes a log file. Row 15 omits the human reminder printed by `development-status-sync`. | `session-id-log.sh`:34, 46; `development-status-sync.sh` header | Correct the "Reaches" column |
| F-15 | 3d puts `scripts/observations/*` outside AI moments, but `claude-code-trigger.sh` (row 13) invokes `observe.php` at PostToolUse | `claude-code-trigger.sh`:41 | State the indirection; [U] |
| F-16 | The R-101 §3 EKS/PKS boundary ("EKS remains product-independent") is omitted at row 25, the very row that calls EKS's place "unresolved" | ADR-AIP-LOG line 87 | Cite it. It does not place EKS inside or outside the AIP, so [U] remains correct. |
| F-17 | The 968.6 KB figure is labelled "[V, this session]". It is a self-report that cannot be reproduced from the repository. | harness analysis line 28 | Relabel and cite |
| F-18 | No repository evidence that the plan was approved. The EKS-109 story still reads "PLAN AWAITING PRINCIPAL APPROVAL", and the commission T-1 quotes (line 6) is not in the repository. | EKS-109 story line 6 | Record the approval reference. This is an observation; the approval may exist outside the repository. |

### NIT

| ID | Finding | Correction |
|---|---|---|
| F-19 | The ADR-AIP-01 decision quote (T-1:12) is cut mid-sentence without an ellipsis | Add "… of the PublicDigit AI Engineering Platform" or an ellipsis |
| F-20 | The Stop → SESSION_END mapping is used without noting that it is the registry's convention | One clause |
| F-21 | T-1's own drift ids D-1 … D-9 collide with the existing "D-9: derive the Platform Cost metric" in `docs/knowledgeos/KnowledgeOS_ARB_Decision_Docket.md`, which also already proposes a measurement basis (D-9a). That docket is unreferenced prior evidence for D-8. | Rename the ids (for example RD-n) and cite the docket |

### Classification ambiguities (the evidence does not settle them, so they correctly stay unresolved)
These are not errors in T-1. Each depends on the ownership or scope decisions listed under F, and none should be treated as a violation:
- the root `CLAUDE.md`;
- `context-router.py`;
- the skills and agents;
- `eks_path.py` and its briefing-reminder;
- `operating-model.php`;
- the PublicDigit-support Stop hooks (`development-status-sync`, `publicdigit-todo-sync`).

For each element I keep these attributes distinct: **runtime location** (verified), **responsibility** (partly evidenced), **ownership** (mostly unevidenced), **classification** (open: ADR-C3, ADR-C4, R-42 boundary), **registration** (verified: absent) and **provider binding** (Claude Code hooks, verified).

### Confirmed T-1 findings (verified independently)
- 16 hook commands;
- 7 registered / 9 unregistered;
- stale AST-001 and AST-007;
- `db_safety_check.py` and the tests unregistered;
- AST-010 never implemented;
- AST-017/018 at `verify`;
- 4 skills and 3 agents unregistered;
- `platform.iteration: 1`;
- AST-012 changed after its verification;
- R-42 and R-101 quotations;
- the 3d git-hooks exclusion (R-42 names git hooks explicitly).

---

## E. Round 1 completeness
**The original Round 1 commission is not yet fulfilled.** The drift list and register reconciliation are substantially delivered. The anatomy table lacks the required kind, owner, purpose and input/output attributes (F-5). The inventory misses the configuration content of `settings.json` and `settings.local.json`, and `AGENTS.md` (F-6). The reconciliation runs against an incomplete accepted model (F-1). The read-only boundary was respected (matrix #34).

## F. Round 2 boundary
I designed no Round 2 and answered none of Q-R2-1 … Q-R2-5. They remain **unresolved, for a separate Principal decision**. Two of them have prior governance records that the Principal may wish to see beside them: Q-R2-3 relates to ADR-C3 / OQ-6, and Q-R2-1 and Q-R2-4 relate to ADR-C4 and R-101 §3. I name these for traceability only and do not take a position.

## Independence declaration
- I did not author T-1, EKS-104, the harness analysis or any document cited here.
- I formed each result from the source files listed in §A, not from T-1's assertions.
- I ran only read-only commands. No hook or script was executed.
- I did not read `.env*`, keys, credentials, `storage/**`, `docs/knowledgeos/knowlegeos_manual_theory_20261018/**` or `P3B-HOLDOUT-*`. I did not use other sessions' uncommitted files as evidence. I listed their names only to establish that they are excluded.
- **I created exactly one file, this review. I modified, staged, committed or deleted nothing else, and I ran no state-changing git command.**
