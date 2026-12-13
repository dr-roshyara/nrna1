# Backlog — four-role runtime registration

**Created:** 2026-12-13 · **Owner of this register:** PDGE-to-be (Role 1) · **Status:** open
**No PBDIGIT story applies.** This is governance and runtime tooling, not product behaviour. Attaching a product story ID would create false traceability, so the register is dated and descriptive instead of numbered. *(CLAUDE.md: "Never attach a product story ID to work that story did not cause.")*

**Target, as recommended and not yet ruled:** **four roles, four skills, one agent** — not four agents. PDGE alone gets an agent, because it is the only role whose read-only duty benefits from a structural tool restriction. See `docs/publicdigit/governance/2026-12-13-pdge-runtime-design-review.md` §6 and §2A.

**Owner key:** **P** = the Principal · **A** = the Principal acting as ARB · **G** = PDGE (this session) · **R** = a fresh independent reviewer · **X** = another lane / shared-platform

---

## Phase 0 · Rulings — everything else waits on these

| ID | Item | Owner | Blocked by | Done when |
|---|---|---|---|---|
| **RB-01** | **A5**: the `trace.decision` reference | **A** | — | ✅ **CLOSED 2026-12-13** — `KOS-OPERATING-MODEL-001`. | the ARB records the value. Recommended: `KOS-OPERATING-MODEL-001` — a real, adopted, authorized decision that already defines the Governance Engineer responsibility. No invented identifier |
| **RB-02** | **A2/A3**: component and capability per asset | **A** | — | ✅ **CLOSED 2026-12-13** — skill `CMP-002`/`CAP-01`/`session-continuity`; agent `CMP-004`/`CAP-06`/`implementation-guidance`. | ruled per **asset**, not per role. Recommended: skill → `CMP-002`/`CAP-01`/`session-continuity`; agent → `CMP-004`/`CAP-06`/`implementation-guidance`, partial capability fit recorded |

---

## Phase 1 · PDGE — five steps from working

| ID | Item | Owner | Blocked by | Done when |
|---|---|---|---|---|
| **RB-03** | Re-add `AST-020`/`AST-021` with the ruled traces | G | RB-01, RB-02 | ✅ **DONE 2026-12-13** — both entries present, YAML parses (21 assets), no invented field. **`AST-020` = skill (`CMP-002`/`CAP-01`); `AST-021` = agent (`CMP-004`/`CAP-06`)** — assigned to match the listing the ARB ruled on. **Not committed: awaits RB-04** |
| **RB-04** | Approve both entries (registry-first step 2) | **A** | ✅ RB-03 done | ✅ **CLOSED 2026-12-13** — *"Approve AST-020 and AST-021"*. Recorded in both entry notes. **Admission is not adoption** |
| **RB-05** | Install the two v2 drafts into `.claude/` | G | ✅ RB-04 | ✅ **DONE 2026-12-13** — both files installed; YAML validates (21 assets); no draft banner; ids corrected in the bodies (`AST-020`=skill, `AST-021`=agent) |
| **RB-06** | Write and run the 24 contract properties | G | ✅ RB-05 | ✅ **DONE 2026-12-13** — `tests/Architecture/PdgeContractTest.php`, 25 tests / 139 assertions, **OK**. First run was **10 RED**: **5 real document gaps** (incl. a disclosure my own installation destroyed) and **5 checks of mine that were wrong** |
| **RB-07** | **Role Activation Act** | **P** | ✅ RB-06 | ✅ **CLOSED 2026-12-13** — *"activate PDGE"*. Recorded in `docs/publicdigit/governance/2026-12-13-role-activation-act-PDGE.md`. **Scope: Stage 1 (read-only)** — derived from the role document's default, not chosen. **PDGE CAN OPERATE IN STAGE 1.** Adoption still not claimed |

---

## Phase 2 · PD-Architect

| ID | Item | Owner | Blocked by | Done when |
|---|---|---|---|---|
| **RB-08** | EP-01 plan | G | ✅ RB-02 | ✅ **PROPOSED 2026-12-13** — `docs/plans/20261213-0640-pd-architect-role-plan.md` (R2). **PLAN APPROVED**; `AST-024` **entries approved 2026-12-13**; skill installed; **A1–A9 OK (9 tests, 37 assertions)**. **Adoption `planned`; not activated** |
| **RB-09** | Independent review of the plan | R | RB-08 | a fresh-session review, commissioned by the Principal (Rule A) |
| **RB-10** | Plan approval | **P** | RB-09 | recorded, as product authority |
| **RB-11** | Runtime design — skill form | G | RB-10 | a skill draft outside `.claude/`, activation checks matching PDGE's |
| **RB-12** | Entry, approval, install, checks | G / **A** | RB-11 | admitted, installed, contract-checked |
| **RB-13** | Role Activation Act | **P** | RB-12 | scope and date recorded |

## Phase 3 · PD-Reviewer — the one with a structural dependency

| ID | Item | Owner | Blocked by | Done when |
|---|---|---|---|---|
| **RB-14** | EP-01 plan | G | ✅ RB-02 | ✅ **PROPOSED 2026-12-13** — `docs/plans/20261213-0623-pd-reviewer-role-plan.md`. **D-1 CLOSED** (CMP-006 lifted); **PLAN APPROVED 2026-12-13**. Still needs **D-2 (RB-17)** before any report is relied on |
| **RB-15** | Independent review of the plan | R | RB-14 | as RB-09 |
| **RB-16** | Plan approval | **P** | RB-15 | ✅ **2026-12-13** — *"approve the plan and build the reviewer"*. **Departure recorded: no independent review of this plan (RB-15) took place** — the PD-Reviewer did not yet exist to conduct it |
| **RB-17** | **Independence mechanism** | ✅ **SETTLED 2026-12-13** | — | a documented procedure by which **the Principal starts a separate top-level session** for reviews. **This session cannot create one.** Rule A is satisfiable only that way — an agent or subagent reports to its caller, which is the author |
| **RB-18** | Entry, approval, install, checks | G / **A** | RB-17 | ✅ **DONE 2026-12-13** — entries approved (*"Approve AST-022 and AST-023"*); both files installed; **8 contract properties OK** (`tests/Architecture/PdReviewerContractTest.php`). **Adoption still `planned`; not activated** |
| **RB-19** | Role Activation Act | **P** | ✅ RB-18 | ✅ **CLOSED 2026-12-13** — *"advance both to verify and activate PD-Reviewer"*. Recorded in `2026-12-13-role-activation-act-PD-reviewer.md`. **PD-Reviewer operates in Stage 1.** ⚠ **No report may be RELIED ON until RB-17** |

## Phase 4 · PD-Implementation-Engineer

| ID | Item | Owner | Blocked by | Done when |
|---|---|---|---|---|
| **RB-20** | EP-01 plan | G | ✅ RB-02 | ✅ **PROPOSED 2026-12-13** — `docs/plans/20261213-0642-pd-implementation-engineer-role-plan.md` (R2). **Awaiting EP-01 approval and D-2 (AST-025 mapping, the weakest trace of the four)** |
| **RB-21** | Independent review of the plan | R | RB-20 | as RB-09 |
| **RB-22** | Plan approval | **P** | RB-21 | as RB-10 |
| **RB-23** | Runtime design — skill with **full tools** | G | RB-22 | a skill draft; **no agent restriction** — this role needs `Write`, `Bash`, tests |
| **RB-24** | Entry, approval, install, checks | G / **A** | RB-23 | admitted, installed, checked |
| **RB-25** | Role Activation Act | **P** | RB-24 | scope and date recorded |

---

## Cross-cutting — do not discover these late

| ID | Item | Owner | Blocked by | Done when |
|---|---|---|---|---|
| **RB-26** | **Evidence standard, requirement 5** — "a retrievable reference to the Principal-authored message" is **unsatisfiable today** | **P** | — | an option chosen (A register · B you author the line · C re-scope and stamp every decision unverifiable). **Until then every approval above is author-transcribed and unverifiable** |
| **RB-27** | **Commit strategy** — **no artefact of this work is in git**; all are untracked | **P** | — | ✅ **CLOSED 2026-12-13** — committed as `08aab5bf1`, 28 files, no secret paths. **The registry change is deliberately NOT committed: it awaits RB-04 approval.** | a decision on who commits, what, and when. Until then the work exists only in the working tree |
| **RB-28** | **P-5 CONTEXT routing** — still undecided, so no working-state file has been written | **P** | — | the routing rule corrected or the file chosen |
| **RB-30** | **Governance finding F-1** — the model has no role for the session that builds or amends the roles; and review commissions are drafted by the work's author | **P** | — | **RECORDED, not actioned** — `docs/publicdigit/governance/2026-12-13-governance-finding-F1-role-less-authoring-session.md`. Four recommendations, none adopted; D-1…D-4 await the Principal |
| **RB-29** | The **eight pre-existing unregistered assets** (3 agents, 5 skills) | **X** | — | each lane inventories and reconciles its own. **Not a blocker for this work** |

---

## Totals and the honest critical path

| | Count |
|---|---|
| Total items | **29** |
| **Owned by the Principal** (P + A) | **14** |
| Owned by PDGE | 9 |
| Owned by a fresh reviewer | 4 |
| Owned by other lanes | 1 |

**Critical path:** RB-01 + RB-02 → RB-03 → **RB-04** → RB-05 → RB-06 → **RB-07**. That is **PDGE working in six steps, three of them yours**, and it does not depend on Phases 2–4.

**The two items most likely to be forgotten** are RB-26 and RB-27. Without RB-26 every approval above is a transcription with no retrievable source; without RB-27, if this machine's working tree is lost, **none of it exists** — there is no git history for any of these files.

**Sequencing note:** Phases 2–4 each begin with a plan that does not exist. They are not parallelisable by me alone; each needs its own review and approval, and RB-17 must be settled before the Reviewer can be honest about its independence.
