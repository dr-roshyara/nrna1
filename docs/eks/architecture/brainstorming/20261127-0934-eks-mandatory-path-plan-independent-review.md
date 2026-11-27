# Independent review — EKS Mandatory Engineering Path plan (rev 1)

| Field | Value |
|---|---|
| **Story** | EKS-57 (Increment 0: architecture and enforcement validation) |
| **Reviewed artifact** | [`20261127-0924-eks-architecture-harness-mandatory-path-plan.md`](20261127-0924-eks-architecture-harness-mandatory-path-plan.md), rev 1 |
| **Commissioning act** | The Principal, 2026-11-27, accepting the *Principal DDD Architect Review* recommendations: *"I accept the recommendations written in the document … Implementation is allowed only with the strict TDD first approach."* |
| **Reviewer role** | Senior DDD architect · requirements engineer (AI). **Advisory. This review approves nothing and authorises nothing.** |
| **Evidence classes** | **FACT** (verified in the repository, with path) · **DECISION** (a recorded governance decision) · **ASSUMPTION** · **PROPOSAL** · **UNKNOWN** · **BLOCKER** |
| **Placement** | `php scripts/doc-placement.php --scope=cross-product --maturity=research` → **exit 2, PENDING** (rule `cross-product-research`, ref ADR:OQ-2). The document is kept beside the plan as the Principal instructed. **Placement is recorded as PENDING and escalated to Governance.** |

---

## 0. Disagreements first (as the Principal instructed)

I accept the Principal DDD Architect Review in substance: the reframing, Problem A ≠ Problem B, the four kinds of scope, *presence of rationale ≠ quality of rationale*, the hook count as an implementation decision, governance prerequisites, trust model, primary + secondary mapping, measurement before enforcement and the revised increments 0–5. **I disagree, or refine, in six places:**

| # | The review says | My position | Why |
|---|---|---|---|
| **X-1** | *"Do not implement anything."* (instruction to Claude) | **Partly disagree.** The Principal has since authorised implementation under TDD. I read the authorisation as covering only the increments the accepted review itself calls *controlled implementation* or *pilot*: **increments 1, 2 and 3, all advisory.** **Increment 4 (blocking) stays unauthorised**, as the accepted review requires. | Recommendation ≠ approval ≠ authorisation (ES-001.3). The Principal's act authorises; the review defines the boundary. I honour both. |
| **X-2** | Revised plan with **24 sections** | **Disagree.** A 24-section plan is accidental complexity (lessons 2, 18, 35). I revise the existing plan **in place (rev 2)** and add only the missing substance: scope dimensions, trust model, metrics, traceability and governance dependencies. | Plans are living documents (`.claude/CLAUDE.md` → Plans). |
| **X-3** | **12 metrics** (AI correction rate, review time, clarification count, …) | **Partly disagree.** Only metrics computable **deterministically from repository records** are implemented. The others are **UNKNOWN until a recording mechanism exists**. Estimating them would produce numbers stronger than the evidence. | `.claude/CLAUDE.md` final rule: *"the strongest statement made must never exceed the strength of the available evidence"*; ES-003.2 score-stop. |
| **X-4** | Increment 2: *"integrate change contracts with existing plans and state machine"* | **Disagree for this run.** `workflow-state.php` states in its own header: *"Increment 2 is not authorized: no lock, no lease, no hook, no enforcement."* Adding a new consumer workflow needs its boundary owner. Contract status is **recorded and validated for shape only**: no transition log and no second engine. Integration becomes its own blocked story (EKS-63). | FACT: `.claude/scripts/workflow-state.php` lines 1–15. ES-005.4 forbids a second engine, so the only safe choice is *no engine yet*. |
| **X-5** | Enforcement points: **hooks + CI** | **Refine.** Discovery found a third point that rev 1 missed: **git hooks via Husky are active** (`git config core.hooksPath` = `.husky/_`, and `.husky/pre-push` is already a "HARD gate"). Git hooks bind **human developers and every AI provider**, while Claude hooks bind only Claude. The pilot uses **CI (warn-only) + the CLI**, and adds **no new Claude Code hook**. Pre-push wiring is an administrator opt-in, documented and not activated unilaterally (the same posture as the existing `commit_rule` adapter). | FACT: `.husky/pre-push`; FACT: `scripts/knowledgeos/governance/commit_rule/adapters/git/commit_msg_hook.py` (opt-in env var `KOS_ENFORCE_COMMIT_RULE`). Respects STANDARDS_INDEX "ZERO new hooks" for the whole pilot. |
| **X-6** | (not addressed) Agents and skills | **Refine.** The accepted increments drop the reviewer agents from rev 1. I agree: **no new agents** until evidence. One **skill** is kept (`engineering-path`) because the pilot needs a provider-side procedure to *run* the CLI. It holds pointers only. | Lesson 18 (use before reuse); ES-006 (evidence before promotion). |

**Python ("use Python for further development"): checked and agreed, with one condition.**
- **FACT:** Python 3.13.2, pytest 9.1.1 and PyYAML 6.0.3 are available locally.
- **FACT:** a hexagonal Python precedent already exists at `scripts/knowledgeos/governance/commit_rule/` (domain / application / adapters / tests, git + claude adapters, opt-in enforcement).
- **FACT:** the existing EKS runtime tools are **PHP** (`workflow-state.php`, `session-bootstrap.php`, `doc-placement.php`, `knowledge-lint.php`).
- **Condition:** new EKS path tooling is written in Python, in the existing package root `scripts/knowledgeos/governance/`, **and existing PHP tools are consumed through adapters, never rewritten** (ES-005.4). Rewriting `workflow-state.php` in Python would create the second engine that X-4 forbids.

---

## 1. Executive verdict

**Strategic direction: ACCEPTED** (as the Principal recorded). **Rev 1 implementation readiness: NOT READY.** Rev 1 contained **5 factual errors and 4 over-strong claims** (section 3).

**Rev 2 + stories EKS-58…61 are READY for advisory implementation.** Stories EKS-62…65 are **BLOCKED** on governance or on trust design.

## 2. Existing EKS architecture, verified from source

| Capability | Verified artifact | Class |
|---|---|---|
| Standards | `engineering/governance/ES-001…ES-006`, `STANDARDS_INDEX.md` (status **PROPOSED**, awaiting ARB) | FACT |
| Process | `docs/implementation/Implementation_Process_v1.1_Draft.md` (EP-01/02/03, EP-01-Light, ER-08) · `engineering/governance/Engineering_Execution_Protocol.md` | FACT |
| Runtime adapter (Claude) | `.claude/settings.json`: **15 hook entries, 14 distinct scripts**. **2 block** (`db-safety-check.sh`, `project-knowledge-guard.sh`, exit 2). The rest are advisory. | FACT |
| Human-in-the-loop gating | `permissions.ask` covers `Edit(engineering/governance/*)` and `Edit(engineering/architecture/adr/*.md)`: the user must approve each edit | FACT |
| Git enforcement | `.husky/pre-commit` (advisory), `.husky/pre-push` (hard design gate), `core.hooksPath=.husky/_` | FACT |
| CI | GitHub Actions (`origin` = github.com). 8 workflows; only `knowledge-lint.yml` is warn-only | FACT |
| State machine | `.claude/scripts/workflow-state.php`: append-only, fold, refused transitions; Increment 2 (hook/enforcement) **not authorised** | FACT + DECISION |
| Python governance tooling | `scripts/knowledgeos/governance/commit_rule/` (hexagonal, opt-in enforcement, explicit epistemic boundary: *conformance ≠ authorisation*) | FACT |
| EKS backlog | `docs/knowledgeos/backlog/EKS-nn` (highest before this review: EKS-56) | FACT |
| Doc placement | `docs/eks/` is **not a registered root**; cross-product research → **PENDING** | FACT |
| EKS ↔ PKS ↔ KnowledgeOS | Identity **UNRESOLVED** in governance (U-02 / X-01) | DECISION (deliberately open) |

**DDD reading** (answers to review §3.1, at the strength the evidence allows):
- EKS is a **Supporting Subdomain**. FACT: `engineering/README.md`, *"The Election System is the Core Domain; this platform is a Supporting Subdomain (AIP-14)."*
- Whether Standards, Verification, Governance and Runtime are separate bounded contexts is **UNKNOWN**. No context map in the repository decides it, so I do not decide it either.
- **The change contract is modelled as a workflow artifact, not a domain aggregate.** It records a request for and a grant of change. It carries no business invariant of the governed product. This is a **PROPOSAL** (it answers review §3.1, row 5).
- The Claude runtime is an **adapter**. FACT: ES-005.1, *"the mount … is never the architecture"*.

## 3. Rev 1 claims checked

| Rev 1 claim | Verdict | Evidence / correction |
|---|---|---|
| "EKS already contains ~70 % of the AEH" | **OVER-STRONG** | No measurement exists. Replace with the element-by-element table in rev 1 §2, which *is* evidenced. |
| "nine hooks" | **FACT ERROR** | 15 entries / 14 scripts. |
| "Only `db-safety-check` and `project-knowledge-guard` block" | **CORRECT** | `publicdigit-todo-sync.sh` mentions exit 2 only in a comment ("never used"). |
| PBDIGIT-355 and S-2a-2 rev 2→6 show late defect discovery | **ASSUMPTION** | It is an inference from commit subjects. It is kept only as a hypothesis to be measured (EKS-61 `report`). |
| "9 of 11 invariants enforced" (later corrected to 4 of 10) | **PARTLY WRONG** | #20 is **partial**: CI workflows block, but only on their own paths. No general CI test gate was verified. #37/#86 are **verified**: `tests/Feature/VoteAnonymityTest.php`, `tests/Architecture/TenantIdEnforcementTest.php`, `MembershipLedgerIsolationTest.php`. #23 is verified (`db-safety-check.sh`). |
| "One new hook closes #35 and #52" | **OVER-STRONG** (as the review found) | A path check enforces **file scope only**. A schema enforces **presence and structure of rationale only**. Restated in rev 2 §5. |
| REQ-09: the hook blocks Bash write commands | **INFEASIBLE as stated** | Parsing arbitrary shell for write intent is not deterministic. **The reliable place to reconcile is the diff** (git hook or CI), not the tool call. |
| Plan placed in `docs/eks/…` | **UNRULED** | `doc-placement.php` exit 2. Recorded as PENDING. |
| Increment 4 needs `workflow-state.php` | **BLOCKER** (confirmed) | Its own boundary forbids enforcement use. Tracked as EKS-63. |
| Trusted approval (OQ-3) | **BLOCKER** (confirmed, sharpened) | See section 6. |

## 4. Requirements-engineering assessment

Rev 1's REQ list lacked a **traceability chain** (principle → problem → requirement → acceptance → test → evidence) and mixed Problem A with Problem B. Rev 2 fixes this:
- Problem A requirements (**reasoning quality**) are delivered as *guidance*: the principle registry and the skill. **None of them claims enforcement.**
- Problem B requirements (**governance**) are delivered as *deterministic checks*. **Each one states its claim boundary**: what it proves and what it never proves.

The traceability matrix lives in rev 2 §7, and each REQ is bound to a story and to a test module.

## 5. Principle mapping audit

- **Arithmetic:** 97 rows = 10 + 30 + 18 + 27 + 12. **Correct.**
- **Consistency:** 4 reclassifications are proposed:

| # | Rev 1 | Proposed | Reason |
|---|---|---|---|
| 20 Continuously integrate | INV | **GATE** | Integration frequency is a practice. CI *existence* is the invariant, and that is already covered by the 8 workflows. |
| 71 Avoid "good ideas" | INV | **GATE** | ER-08 and "discovered work becomes a backlog item" are process steps, not machine invariants. |
| 88 Don't be a problem solver | INV | **HEUR** | Its EKS form ("ask, do not infer") is judgment. |
| 11 Working code over specification | GATE | **HEUR** | Not every change needs a skeleton. It guides choice of approach. |

  Result: **INV 7 · GATE 31 · HEUR 20 · REV 27 · NONE 12 = 97.** These are proposals inside the registry (EKS-58), and the ARB may overrule them.
- **NONE semantics** (adopted from the review): *"Not assigned a formal enforcement mechanism in the current EKS control model; remains part of architectural practice and professional judgment."* **NONE never means unimportant.** The registry requires this statement for every NONE row.
- **Secondary mappings:** the registry has `secondary: []` per row. There is one primary class per row, and **97 canonical rows**.

## 6. Enforcement feasibility and trust (Problem B)

| Control | Where it can be enforced deterministically | What it can never prove |
|---|---|---|
| Risk tier derivation | CLI / CI / git hook (path rules) | Whether the *behaviour* change is architectural (functional scope) |
| Contract present for R2/R3 | CI / git hook (commit trailer `Change-Contract:`) | That the contract was honestly authored |
| File scope | CI / git hook (diff ⊆ allowed globs, ∩ prohibited = ∅) | Functional, domain and operational scope |
| Rationale structure | schema (drivers ≥ 1, decision refs resolve, ≥ 2 alternatives or `constrained_by`) | Rationale quality, which is a matter for human review |
| Approval / authorisation **genuineness** | **Nothing in the repository today** | — |

**Trust (BLOCKER, EKS-62).** Any approval written into a file in the working tree can be written by an AI session running as the same OS user.
- **FACT:** `permissions.ask` rules are a precedent for human-in-the-loop edits. But they cover the Edit tool only, not `Bash(echo … >)`, and not other providers.
- **Candidates for investigation (PROPOSAL, not decided):**
  - (a) GitHub-side approval: a protected-branch PR review by a different account, read by CI.
  - (b) A signed approval commit, verified in CI against an allow-list of human keys that are not available to the agent.
  - (c) An approval register outside the repository.
- **Until EKS-62 is decided, the pilot reports approval fields as "declared, unverified" and never as "authorised".**

## 7. Governance conflicts (prerequisites, not tasks)

| ID | Conflict | Effect on this run |
|---|---|---|
| D-1 | Methodology frozen (2026-08-01) | The Principal's act of 2026-11-27 authorises the advisory pilot. **A formal freeze exception for blocking still needs recording** (EKS-65). |
| D-2 | STANDARDS_INDEX: "ZERO new hooks" | Honoured: **no new Claude hook** in increments 1–3. |
| OQ-4 | `workflow-state.php` boundary | Honoured: not consumed (X-4). EKS-63. |
| OQ-3 | Trust | Honoured: approval reported as *declared, unverified*. EKS-62. |
| ES text | EP-03 step 0, tier vocabulary | Not edited (`permissions.ask` + ARB authority). EKS-65. |

## 8. Required plan revisions (applied in rev 2)

1. Reframe: *EKS Development Path Enforcement and Architectural Governance Evolution*.
2. Separate Problem A from Problem B, and give every requirement a claim boundary.
3. Four scope dimensions. Only **file scope** is checked by machine.
4. Rationale: presence and structure only.
5. Remove "exactly one hook". Enforcement points are CI + git hook + CLI. The hook count is an implementation decision.
6. Python package in `scripts/knowledgeos/governance/engineering_path/`, following the `commit_rule` precedent.
7. Deterministic metrics only (X-3).
8. Stories EKS-57…65, with blocked items explicit.

## 9. Recommended next phase and readiness verdict

| Story | Increment | Verdict |
|---|---|---|
| EKS-58 Principle registry + validator | 1 | **READY** (TDD) |
| EKS-59 Task / risk classifier | 2 | **READY** (TDD) |
| EKS-60 Change contract + file-scope reconciliation | 2 | **READY** (TDD) |
| EKS-61 Warn-only pilot: CLI `check`/`report`, CI (warn), skill, admin guide | 3 | **READY** (TDD) |
| EKS-62 Trusted approval model | — | **BLOCKED**: Principal decision on the trust channel |
| EKS-63 workflow-state integration | — | **BLOCKED**: KOS-AI-ORCH-001 boundary amendment |
| EKS-64 Blocking enforcement | 4 | **BLOCKED**: EKS-62, EKS-63, D-2, pilot evidence |
| EKS-65 Standards text (EP-03 step 0, tiers, freeze exception record) | — | **BLOCKED**: ARB |

**Implementation-readiness verdict: READY FOR ADVISORY IMPLEMENTATION (EKS-58…61) · NOT READY FOR ENFORCEMENT.**
