# EKS / PKS / KnowledgeOS: implementation reality, root causes and refactoring feasibility (investigations C and D)

| Field | Value |
|---|---|
| **Kind** | Read-only investigation. **Decides nothing, authorises nothing, creates no story.** Slices in §6 are *candidates* |
| **Commission** | The Principal DDD Architect's *"Additional Commission — Implementation Reality, Gap Analysis and Refactoring Feasibility"* (2026-11-27) |
| **Builds on** | **A + B** (requirements, DDD): [1800] `20261127-1800-eks-pks-knowledgeos-requirements-and-ddd-validation.md`, awaiting DEC-1. Also [1730], [1700] |
| **Author** | Claude Code (Opus 5.5); **not independent** |
| **Labels** | [VERIFIED] · [SOURCE-DECLARED] · [INFERRED] · [UNKNOWN] · [CONFLICT] |

## 0. Disagreements (stated first)

1. **A and B already exist** ([1800]: SR-1…9, FR-1…13, NFR-1…7, MS-1…5; Phase-02 "amend, not re-baseline"). This report does **C and D only**.
2. **C and D rest on unapproved requirements (DEC-1).** Every recommendation names the requirement it depends on, so an amendment visibly changes it.
3. **No external research.** One concrete question surfaced (push vs pull of task knowledge, §5.1). The repository's own evidence answers it.
4. **Corrections to my earlier reports:**
   - The active hooks are **Husky** (`core.hooksPath = .husky/_`), not `git-hooks/`:
     - `pre-commit` **always exits 0**;
     - `post-commit` runs `scripts/observations/git-hooks/post-commit`;
     - `pre-push` runs `scripts/verify.sh`.
   - Two components have **no runtime caller**: `scripts/knowledgeos/governance/commit_rule/` and `scripts/lib/EngineeringKnowledge/Capabilities/` [VERIFIED by caller search].

## 1. The traceability method

Each functional requirement is traced through eight links:

**Requirement → Domain → Bounded context → Contract → Implementation → Integration → Runtime → Agent behaviour → Outcome**

It is classified by its **first broken link**, using the commission's categories.

## 2. Capability-to-implementation traceability

| FR | Domain → context | Contract | Implementation | Integration | Runtime | Agent behaviour | Outcome | **First broken link → category** |
|---|---|---|---|---|---|---|---|---|
| FR-1 identify product and contexts | BC-2/BC-3 ✓ | BC-2 snapshot (declared) | classifier lists paths; **no path → context mapping** | EKS-77 instruction | instructed | unobserved | — | **Contract exists, not implemented** (context identification) |
| **FR-2 governing product knowledge at plan time** | BC-1→BC-2 ✓ | Knowledge Package (PL) declared; **contract unspecified** (freshness, conflicts) | 2 manifests, last changed 2026-06-27; **no resolver** | none | ✗ | rediscovery; D-160 missed 3/3 without delivery (EKS-73) | governing decisions missed | **Modelled but not contracted** |
| FR-3 method knowledge at plan time | BC-1/BC-2 ✓ | `CLAUDE.md` pointers | `CLAUDE.md` + 2 hooks | session start; edit time | ✓ (edit time) | uses process rules ✓ (pilots) | process followed | **Operational but not validated** at *plan* time |
| FR-4 authority and freshness | BC-1 ✓ | status × authority (declared) | knowledge-lint (ids, authority) + CI | **not applied to delivery** | lint in CI only | — | — | **Implemented but not integrated** |
| FR-5 process by risk | BC-3 ✓ (tier not modelled) | classifier rules (PKS) | `engineering_path` ✓ (EKS-59/75) | EKS-77 instruction | ✓ instructed | unobserved | — | **Integrated but not validated** |
| FR-6 step order | BC-3 ✓ | ImplementationPlan (declared) | **none** | — | — | discipline only | RED-first held in the pilots | **Contract exists, not implemented** |
| FR-7 verdicts with provenance | BC-4 ✓ | GateVerdict (declared) | test output; observation JSONL | — | partial | — | — | **Contract exists, not implemented** (ledger) |
| FR-8 gates per change | BC-4 ✓ | Tier 1 | CI workflows; `pre-push` → `verify.sh` | **only on push** | **✗: no push since 2026-11-16 (318 commits)** | — | — | **Integrated but not operational** |
| FR-9 independent challenge | BC-5 ✓ | ER-02 | fresh subagents; external letters | by hand | ✓ | ✓ | defects found (EKS-70, EKS-73 evaluators) | **Operational (manual)** |
| FR-10 measurements as advisories | BC-4/BC-6 ✓ (ER-05, `ConvergenceAssessed`) | "advice must cite grounds" | **LCOM4 ×3**; observer prints only above 20 | `post-commit` (after the change) | runs; not stored | never seen at plan time | — | **Implemented but not integrated** (and NFR-2 violated) |
| FR-11 product knowledge grows with development | **not modelled** | — | `pks/engineering-path/` (risk rules only) | — | — | — | — | **Required but not modelled** |
| FR-12 learning | **not modelled** | — | outcome JSONL (1 row) | — | — | — | — | **Required but not modelled** |
| FR-13 stop and ask | Human Authority ✓ | Phase-02 §7 | `CLAUDE.md`; practice | ✓ | ✓ | ✓ | approvals respected today | **Operational, validated (in this session)** |

## 3. Repository and implementation reality: inventory with disposition

| Component | What it is | Used at runtime? | Context | Disposition | Why |
|---|---|---|---|---|---|
| `scripts/knowledgeos/governance/engineering_path/` (classifier, registry, CLI) | Python, hexagonal, 100 tests | classifier: by instruction (EKS-77); registry: reference | BC-3 (classifier), BC-1 (registry) | **Retain**; **integrate** into the plan-time step (§6 S3) | correct, product-independent, tested |
| `scripts/knowledgeos/governance/commit_rule/` | Python package (domain/application/adapters/tests) | **no caller found** | unknown | **Investigate → retain or retire** | unknown purpose to this author [UNKNOWN] |
| `scripts/observations/` runtime (PHP) + `post-commit` | observation pipeline | ✓ on every commit | BC-4 evidence | **Retain; refactor** (persist the values; deliver through the plan-time step) | operational trigger exists |
| LCOM4: `…/Capabilities/Cohesion/Domain/Lcom4.php`, `scripts/observations/Lcom4Collector.php`, `scripts/observations/lcom4_collector.py` (+ tracked `.pyc`) | three implementations | the PHP collector only | BC-4 | **Simplify to one** (Phase-01 SC-2) | duplication guarantees divergence (Phase-01 §9) |
| `scripts/lib/EngineeringKnowledge/Capabilities/` (Cohesion, Identifier/Reference/Vocabulary integrity) | PHP capability layer | **no runtime caller**; Composer autoload; own tests | BC-1/BC-4 | **Simplify:** merge what overlaps knowledge-lint; retire the rest unless a caller is needed [INFERRED] | built beside the model (RC-1) |
| `knowledge-lint`, `knowledge-graph` (PHP) + CI workflow | BC-1 guard | CI on push; locally on demand | BC-1 | **Retain; integrate** with package resolution (FR-4) | already the designed guard |
| `docs/knowledge/portal/packages/*.yaml` (2) | Knowledge Package manifests | no reader | BC-1 PL | **Repair** (refresh) + **build** a resolver | the designed artefact for FR-2 |
| `.claude/scripts/inject-context.sh` | SessionStart dump of MEMORY + CONTEXT | runs; about 2 KB lands | BC-2 | **Replace** with a short pointer (§5.1: pull, not push) | violates SC-5; defeats delivery |
| `.claude/MEMORY.md` (230 KB), `CONTEXT.md` (584 KB), `CONTEXT-publicdigit.md` (113 KB) | session memory | read by the dump | BC-2 records | **Simplify** (archive the bulk; keep a short current state) | NFR-3 / SC-5 |
| DDD and discipline reminder hooks | Tier-2 tripwires | ✓ (112 deliveries) | BC-3 | **Retain; repair** (per-session marker) | work; mistimed |
| `dev-guide-reminder.sh` | Tier-2 | ✓ | BC-3 | **Repair** (engineering-path alias) | false positives |
| test-presence observer | BC-4 evidence | ✓ | BC-4 | **Repair** (Python tests under `scripts/`) | false "0 tests" |
| `.husky/pre-commit` | design-system lint-staged | ✓, **always exit 0** | — | **Retain** (advisory by design) [INFERRED] | not an EKS gate |
| `.husky/pre-push` → `scripts/verify.sh` | design-system gate | **not run** (no push) | BC-4 | **Retain**; operational fix = push | — |
| CI workflows (8) | BC-4 / BC-1 gates | **idle since 2026-11-16** | BC-4 | **Retain**; operational fix = push | the strongest existing gates |
| Workflow engine (BC-7) | five PHP scripts + contract tests | KnowledgeOS only (until September) | BC-7 | **Retain**, unconnected to product work | decision OG-4 |
| Role skills (4), `kos-*` agents | KnowledgeOS lane | lane only | — | **Retain** (out of scope) | — |
| EKS-77 instruction | BC-3 instruction | new sessions | BC-3 | **Retain; validate** (MS-2) | — |

## 4. Root-cause analysis (cross-cutting; symptoms → causes)

| RC | Root cause | Symptoms it explains | Evidence | Confidence |
|---|---|---|---|---|
| **RC-1** | **Mechanisms were built from capability ideas, not from the owning context's contract** | LCOM4 ×3; capability layer and `commit_rule` without callers; classifier not wired; observation not delivered | §3 caller search; [1730] §18 | high |
| **RC-2** | **No practical owner of knowledge delivery** (BC-1/BC-2 "owned by the platform" = by nobody) | packages stale since June; no resolver; bootstrap a dump | package history; Phase-02 ownership rows | high |
| **RC-3** | **Gates depend on an operational act that stopped** (push) | CI and `pre-push` idle; FR-8 not met | `origin` at 2026-11-16 | high |
| **RC-4** | **Session memory grows append-only** | 930 KB context; truncation; SC-5 violated | file sizes | high |
| **RC-5** | **The design assumes the task is known at session start; in practice it arrives after** | a bootstrap cannot name the task's package; BC-2 "active ticket" feed has no source | tasks arrive as pasted letters mid-session (this session) [VERIFIED]; Phase-02 BC-2/BC-3 C-S feed [SOURCE-DECLARED] | medium-high |
| **RC-6** | **Measures existed (Phase-01 SC) but were never tracked; activity replaced outcome** | stories DONE without capability evidence | Phase-01 §10 vs reports | medium |

RC-5 matters most for design. It is why the **push** model (inject at session start) cannot work as designed. The designed BC-2 contract needs a **pull at plan time**, as EKS-77 already does for the classifier.

## 5. Solution alternatives for material gaps

### 5.1 VG-1 (FR-2/3/4): knowledge at plan time

| | A. Bootstrap injection (Phase-02 literal) | B. Per-context index files read by instruction | **C. Plan-time pull command** |
|---|---|---|---|
| How | SessionStart assembles the package | `CLAUDE.md` says "read `pks/<ctx>.md` before planning" | `npm run engineering-path:context -- <paths>` resolves the touched contexts' package(s): ids → titles, status, authority, paths; flags superseded or missing |
| Domain fit | BC-2 ✓, but RC-5: the task is unknown at start | weak (no freshness, FR-4 ✗) | **BC-1 PL resolved by BC-2 at the moment of need** ✓ |
| Requirement coverage | FR-2 only if the task is known | FR-2 partly; FR-4 ✗ | FR-1 (paths → contexts), FR-2, FR-3, FR-4 |
| Complexity | medium (needs a task source) | lowest | low (one Python command, test-first; reuses manifests and knowledge-lint rules) |
| Risk | delivers the wrong package | stale content unnoticed | depends on the instruction being followed (as EKS-77) |
| Reuse | hook, packages | files | **classifier paths, packages, lint, EKS-77 step** |

**Recommendation:** **C.** It extends the planning step that EKS-77 already put into the instructions: classify paths → resolve knowledge → record both in the plan. SessionStart shrinks to a pointer (VG-7).

### 5.2 VG-5 (FR-10, NFR-2): LCOM4 usable

| | A. Keep the PHP collector (wired), retire the other two | B. Python collector (SR-6), retire both PHP versions |
|---|---|---|
| Fit | the runtime is PHP and on `post-commit` | SR-6 "Python for further development"; the engine is Python |
| Effort | lowest | moderate (rewire the runtime or call Python) |

**Either way:**
- deliver through the plan-time command of 5.1, as an advisory with its grounds (e.g. "`Election`: LCOM4 29; recommendation accepted 2026-08-04; unchanged");
- not through a separate hook.

**Principal decision** (SR-6 vs least change).

### 5.3 VG-4 (FR-5/6, SR-5 "mandatory")

**instruction (now, EKS-77) → validate (MS-2) → advisory commit-time warning (Python, uses the classifier) → blocking only with trusted approval.**

Enforcement before validation would hide non-use.

### 5.4 VG-7 (NFR-3): context size

Archive the bulk of MEMORY and CONTEXT. Keep one short current-state file and one pointer page. There is a precedent: `CONTEXT-ARCHIVE-2026-07-08.md`.

## 6. Candidate implementation sequence (candidates only; each needs Principal approval)

| Slice | Requirement | Context / contract | Gap / root cause | Reuse | Scope | Acceptance | Verification | Measure | Risk |
|---|---|---|---|---|---|---|---|---|---|
| **S0** push (ops) | FR-8 | BC-4 Tier 1 | VG-3 / RC-3 | CI, `pre-push` | **after a branch, remote and concurrent-work check**, the Principal pushes | CI runs on HEAD | CI results | MS-3 | CI may be red after 318 commits (that *is* the information) |
| **S1** baseline | all MS | — | RC-6 | EKS-73 arms; EKS-76 transcript method | record MS-1…5 **before** changes | baseline table | — | MS-1: D-160 0/3 without delivery; MS-2: 0 product classifications before EKS-77; MS-3: 0 CI runs / 318 commits; MS-4: Principal rounds per change; MS-5: LCOM4 ×3, 930 KB | none |
| **S2** package contract + Membership package | FR-2, FR-4 | BC-1 PL | VG-1 / RC-2 | manifests; knowledge-lint | specify the contract ([1800] §15.3); refresh `membership` (decision IDs by reference) | lint passes; every id resolves | lint | — | owner needed (RC-2) |
| **S3** plan-time context command | FR-1…4, SR-3 | BC-1 → BC-2 (pull) | VG-1 / RC-5 | classifier paths, manifests | Python, test-first, in `engineering_path` (product-independent; PKS supplies the manifests); one instruction line added to EKS-77's step | for Membership paths it lists D-160, D-331 with status; flags superseded or missing ids | unit + CLI tests; calibration | **MS-1** (replay case 1 with the command instead of a card) | instruction not followed (watch MS-2) |
| **S4** one LCOM4, delivered | FR-10, NFR-2, SR-4 | BC-4 → BC-3 advisory | VG-5 / RC-1 | the chosen collector | single implementation; values persisted; shown by the S3 command for touched classes, with grounds | one implementation; the advisory appears at plan time | tests | MS-5 | metric over-steering (ground every advisory) |
| **S5** context simplification | NFR-3 | BC-2 records | VG-7 / RC-4 | archive precedent | archive bulk; SessionStart prints a pointer | ≤3 documents to operate (SC-5) | size check | MS-5 | other sessions rely on CONTEXT (coordinate) |
| **S6** functional validation | all | — | — | S1 baseline | the next two product changes in new sessions | MS-1, MS-2, MS-4 improve against the baseline | transcripts, plans | MS-1…4 | small sample |
| later | SR-5 level 2; FR-12; BC-7 | — | — | — | advisory commit check; learning; orchestration | — | — | — | — |

**Retire / simplify candidates:**
- capability-layer parts overlapping knowledge-lint;
- the two surplus LCOM4 implementations;
- the tracked `.pyc`;
- `commit_rule` if no purpose is confirmed.

Each is only after a caller check and the Principal's go.

## 7. Functional validation design (minimum)

- **Representative task:**
  - a **Membership change**, the context with the richest decisions and the known D-160/D-331 trap;
  - plus a replay of PBDIGIT-415 case 1, whose **baseline already exists** (EKS-73: D-160 cited 0/3 without delivery, 3/3 with a hand-made card).
- **The engineering system "functions" for this task when:**
  1. the plan cites the governing decisions (MS-1);
  2. it records and respects the tier (MS-2);
  3. gates run (MS-3);
  4. no Principal correction is needed for missing context (MS-4);
  5. the work stays within the approved scope and verification.
- **No evaluation framework is needed:** plans, transcripts and CI history suffice. That is the method already used in EKS-73 and EKS-76.

## 8. Answers to the twelve questions (§H of the commission)

1. **What is the system supposed to accomplish?** Evidence-bearing engineering under human authority, with the right knowledge at decision time ([1800] §2; FR-1…13).
2. **The correct domain and architecture?** Phase-02's seven contexts, **amended** for product binding, the per-product knowledge lifecycle and learning ([1800] §9). Needs DEC-1/DEC-2.
3. **Capabilities that must exist?** FR-1…13, NFR-1…7.
4. **What exists?** §3: engine, observation, lint, gates, reviews, instructions; much of it unconnected.
5. **What is genuinely missing?** Knowledge delivery at plan time (FR-2/4), executable step order (FR-6), verdict ledger (FR-7), measurement delivery (FR-10), per-product lifecycle (FR-11), learning (FR-12).
6. **What causes the gaps?** RC-1…RC-6, chiefly RC-1, RC-2, RC-5.
7. **What should be reused?** the classifier, packages, knowledge-lint, the observation runtime, CI, the EKS-77 planning step.
8. **What should be refactored?** the observation runtime (persist and deliver); the bootstrap (pointer); session memory (archive).
9. **What should be built?** one Python plan-time context command (S3); a single delivered LCOM4 (S4).
10. **What should be retired or simplified?** the surplus LCOM4 implementations; overlapping capability-layer parts; possibly `commit_rule`; the 930 KB dump.
11. **In what order?** S0 → S1 → S2 → S3 → S4 → S5 → S6 (S0, S1 and S5 independent).
12. **How will we know it functions?** MS-1…MS-5 against the S1 baseline, on real product changes (§7).

## 9. Principal decisions required

1. **DEC-1:** the requirements ([1800] §4–§8). This report's sequence depends on FR-1…4 and FR-10 in particular.
2. **DEC-2:** the amendment ADR ([1800] §25).
3. **DEC-3:** approve, change or reject the candidate sequence S0…S6, or a subset. Each approved slice becomes one story with TDD, a developer guide and a commit.
4. **DEC-4:** which LCOM4 implementation survives (§5.2).
5. **Ops:** the branch check, then the push (S0).

**Recommended next step:** DEC-1, then DEC-3 for **S0 and S1 only**. Both change no code and give every later slice a baseline to be judged against.
