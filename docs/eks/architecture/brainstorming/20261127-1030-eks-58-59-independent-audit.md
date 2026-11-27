# Independent audit — EKS-58 (principle registry) and EKS-59 (risk classification)

| Field | Value |
|---|---|
| **Story** | EKS-66 |
| **Commissioning act** | The Principal, 2026-11-27, accepting *"Principal DDD Architect review — EKS implementation in progress"* |
| **Under audit** | `bc58c2bb4` (EKS-58) · `b151b4c24` (EKS-59). Parent of EKS-58: `a1c8e3039` (EKS-57). |
| **Auditor** | AI, in the role the commission names. **The auditor also wrote the audited code.** This independence limit is real and is stated in §0. **The auditor approves nothing.** |
| **Placement** | PENDING (`doc-placement.php` exit 2), at the location already authorised for this work (EKS-57). |
| **Changes made during audit** | **None to code, data, tests, guides or plan.** New files only: this report, backlog items EKS-66…69, and today's session log. |
| **Evidence classes** | FACT · VERIFIED DECISION · ASSUMPTION · PROPOSAL · UNKNOWN · BLOCKER |

---

## 0. Disagreements and corrections first

| # | The review says | Position |
|---|---|---|
| **Y-1** | "Pause … before **EKS-59** continues" | **FACT, premise outdated.** EKS-59 was already implemented and committed (`b151b4c24`, 10:0x) before the review arrived. The Principal's earlier instruction was *"when you finish EKS-59, then stop"*. This audit therefore covers **both** EKS-58 and EKS-59, and the pause applies to **EKS-60 onward**. EKS-59 is **not reverted**: reverting would be an unauthorised change, and its acceptance is simply pending. |
| **Y-2** | "The index apparently contains **duplicate** EKS-58 entries" | **Not confirmed.** FACT: `00_index.md` has exactly one EKS-58 row (line 51). Story, index and plan all say DONE for 58 and 59. **The real record problem is a different one (§13):** DONE is not distinguished from ACCEPTED. |
| **Y-3** | "Inspect the session log" | **FACT: no session log exists for 2026-11-27.** The implementation session ended at the Principal's stop instruction before writing it. That is an End-of-Commission gap, recorded in §13. The log is written with this audit. |
| **Y-4** | "Do not accept an import error as meaningful RED" | **Agreed, and retro-tested.** The recorded RED for the domain modules *was* only `ModuleNotFoundError` (FACT, session transcript). A **meaningful-RED substitute was run**: single-defect mutation testing. 22 injected defects; **20 caught, 2 survived** (§10). Mutation evidence shows the tests *can* fail for the right reason. It does not reconstruct the historical order. |
| **Y-5** | Audit independence | **Limitation, stated.** The same AI wrote and audits the code. Mutation testing and repository checks are mechanical and repeatable by anyone. **Judgments in §7–§9 are not independent**, so a human or a fresh reviewer should spot-check them before acceptance. |
| **Y-6** | "Audit all 97 entries … do not change the registry" | **Agreed.** All 97 rows are given a verdict (§7). **Nothing is changed**; corrections are proposed as EKS-67. |
| **Y-7** | "Preserve the source's original meaning" | **The registry's "source" was the wrong source.** Midway through this audit the Principal supplied the book itself (*97 Things Every Software Architect Should Know*, O'Reilly 2009, PDF, 222 pp.). FACT: EKS-58 rationales were derived from `20261127_0921_architecture_rules.md`, an **AI-written interpretation**, not from the chapters. **10 chapters were checked against the book** in this audit (#3, #19, #20, #46, #63, #71, #73, #94, #95, plus #22 via title). **3 of my own earlier verdicts changed as a result** (§7, marked *book*). Source fidelity for the other 87 rows is **UNKNOWN** until checked (EKS-67). The registry must keep titles and its own short rationale only, **never chapter text** (copyright). |

---

## 1. Executive verdict

| Item | Proposed disposition |
|---|---|
| **EKS-58: code** (domain, application, adapters, tests) | Sound. Pure domain verified; 20/22 mutants killed. **Two security guards are untested.** |
| **EKS-58: registry data and vocabulary** | **Material semantic defects.** `covered` overstates: 15 of 35 "covered" rows rest on PROPOSED/DRAFT documents. 12 NONE rows have a meaningless home. 27 REV rows have a self-referential home. `secondary` is empty in all 97 rows. 9 broken anchors. 1 home mismatch. **4 source-meaning drifts and 1 wrong NONE, verified against the book**. Rationales were derived from an AI summary rather than the book (Y-7). Only **6 of 97** rows pass with no reservation. |
| **EKS-58 overall** | **RETURN FOR CORRECTION** (registry semantics and the two tests; scope proposed as EKS-67). The code structure should **not** be changed. |
| **EKS-59** | **ACCEPTED WITH CONDITIONS** (EKS-69): Principal review of the tier rules (one material gap: deleting an ordinary test that guards R3 behaviour is classified R0), and recording of the guard-widening made inside the feature commit. |
| **EKS-60** | **Should remain paused** until the Principal accepts or returns this audit. |

## 2. Scope and evidence (commands actually executed)

| # | Command | Result |
|---|---|---|
| E1 | `git show --stat bc58c2bb4` / `b151b4c24` | 19 files / +1512 −8 · 13 files / +611 −10 |
| E2 | `python3 -m pytest scripts/knowledgeos/governance/engineering_path/tests -q` (HEAD) | **85 passed** |
| E3 | `python3 -m pytest scripts/knowledgeos/governance/commit_rule/tests -q` | **40 passed** (no regression) |
| E4 | Detached worktree at `bc58c2bb4`, same pytest | **30 passed** (matches the claim) |
| E5 | `git archive bc58c2bb4 scripts/knowledgeos` (partial tree), same pytest | **4 failed / 26 passed**: real-registry tests need the whole repository (§10, finding T-3) |
| E6 | Mutation audit: 22 single-defect mutants in a throwaway worktree at HEAD (script kept in the session scratchpad) | **20 killed / 2 survived** |
| E7 | Registry checks: titles vs source, anchors, home distribution, home status, `secondary` use, dimension use | §7–§9 |
| E8 | Read `scripts/observations/TestPresenceCollector.php`, `.husky/post-commit` | §11 |

**Not executed:** PHP test suites (`php artisan test`). Reason: no PHP was changed by either commit, and Feature tests need a database. **The status of `VoteAnonymityTest` and `TenantIdEnforcementTest`, both cited as "covered" homes, is therefore UNKNOWN**. They exist, but they were not run here.

## 3. Commit and diff verification

- **FACT:** both commits touch only the files their messages list. No product code (`app/`, `routes/`, `database/`) and no governance standard was changed. No hook was added, and `workflow-state.php` is untouched.
- **FACT:** both commits are authored as `Dr. Nab Raj Roshyara`, with a `Co-Authored-By: Claude` trailer. **A trailer is the only thing that distinguishes AI-made commits from human commits.** This matters directly for EKS-62 (trust): commit authorship cannot serve as approval evidence.
- **FACT:** `b151b4c24` (EKS-59) widened the layering guard `tests/test_architecture.py` (`functools` added to the domain allow-list) **inside the feature commit**. The change is justified (`functools` is pure stdlib), but **a guard change bundled into a feature commit is exactly what EKS's own R2 rule ("architecture fitness functions") would flag**. EKS did not apply its own rule to itself. → EKS-69.

## 4. DDD assessment

- **Strategic.** VERIFIED DECISION: EKS is a Supporting Subdomain (`engineering/README.md`, AIP-14). The package is **an engineering-governance tool inside that subdomain**. It is **not** a bounded context, and the folder structure does not make it one. Nothing in the commits claims otherwise.
- **What is "domain" here?**
  - `principles.py` is a **validated knowledge catalogue**: data shape plus consistency rules. It has no behaviour and no lifecycle. It is honest to call it a *validator and a data structure*.
  - `classification.py` holds a genuine **policy** (risk derivation: highest-wins, default tier, contract threshold). That is closer to a domain service.
  - The hexagonal split is justified for the **I/O boundary** (YAML, file system, git, CLI). It does not show rich domain modelling, and none is needed.
- **Aggregate?** No. The registry is a **single consistency boundary for the set-level invariants**: exactly 97 rows, unique ids, no gaps, NONE defined once. **Per-row invariants are independent** (class, home, rationale, dimension). Forcing an Aggregate pattern would be overengineering (lesson 55). PROPOSAL: name it a *catalogue*, not an aggregate.
- **Application layer.** `check_registry` is a thin pass-through (load → validate → parse). It is **marginal** but harmless, and consistent with `commit_rule`. Not worth removing.

## 5. Domain model assessment: the semantic problem

**FACT:** the model has **two dimensions**, `primary` (INV/GATE/HEUR/REV/NONE) and `coverage` (covered/planned/none). **They mix four different things:**

| Concept the review lists | Where it lives today |
|---|---|
| What the **lesson is** (an invariant? a heuristic? a personal practice?) | partly in `primary` |
| What **EKS mechanism** handles it (blocking check, advisory check, process step, review checklist, guidance) | partly in `primary` (GATE = a process step, REV = a review) |
| The **state** of that mechanism (absent, planned, documented, automated advisory, automated blocking) | partly in `coverage` |
| The **authority** of the home (PROPOSED/DRAFT vs adopted) | **nowhere** |
| **Evidence** that it works (exists, executed, verified) | **nowhere** |

Consequences, all verified:
- **INV** is defined as *"enforced by a machine check or a human gate"*. That definition already mixes the lesson's nature with the mechanism. #35 and #52 are INV with **no enforcement at all** (planned).
- **`covered`** applies equally to a blocking hook (#23), an unexecuted test (#37) and a PROPOSED prose rule (#4). **These are not equivalent states.** The review's concern A/C is **confirmed**.
- **`secondary`** is empty in **all 97 rows**: a dimension that carries no information (lesson 18).

**PROPOSAL (minimum accurate model; not implemented). It passes the model-integrity test: each new dimension is orthogonal, necessary and sufficient.**

| Field | Values | Replaces |
|---|---|---|
| `lesson_nature` | invariant · practice · heuristic · review-question · personal | `primary` (nature part) |
| `mechanism` | blocking-check · advisory-check · process-step · review-checklist · guidance · none | `primary` (mechanism part) |
| `mechanism_state` | absent · planned · documented · automated | `coverage` |
| `home_authority` | adopted · proposed · draft · backlog · n/a | **new**, derived from the home's status line, not typed in by hand |
| `basis` | source-stated · inferred | **new**: every rationale today is an AI inference, and nothing says so |

Drop `secondary` until a row needs it. NONE becomes `lesson_nature: personal` (or whatever it truly is) + `mechanism: none`, with `home: n/a`.

## 6. Architecture assessment

| Check | Result |
|---|---|
| Domain independence | **FACT:** verified by `test_architecture.py` (parses imports, forbids `open()`); mutation-checked in EKS-58. |
| Application → domain only | FACT: enforced by the same test. |
| Adapters | `yaml_files.py` (YAML + resolver) and `cli.py` (argparse, printing) have clear responsibilities. |
| Proportionality | Proportionate. **One marginal abstraction** (application layer, §4). No speculative ports. |
| Test architecture | Unit tests and two **integration tests** (real registry, real rules) share one folder. The integration tests need the full repository (E5). Acceptable, but unmarked (T-3). |
| Python choice | VERIFIED DECISION (Principal) and FACT (precedent `commit_rule`). **Gap: PyYAML is an undeclared, unpinned dependency.** There is no requirements file, so CI and other developers have no declaration to install from (S-4). |

## 7. Registry audit: all 97 rows

**Titles: 97/97 identical to the source document (FACT, E7).** Mapping verdicts are the auditor's **judgment** (Y-5).

**Verdict codes:**
- **OK**: defensible.
- **PARTIAL**: the home covers part of the lesson.
- **WEAK**: the home exists but does not govern the lesson.
- **MISMATCH**: the home governs something else.
- **DRIFT**: the lesson's meaning shifted in the mapping.
- **SELF**: the home is the registry itself.
- **PROPOSED**: "covered", but the home is PROPOSED or DRAFT.
- **ANCHOR**: broken `#anchor`.
- **UNSPEC**: "planned", but the target story does not mention this control.
- **NONE-HOME**: NONE row given an irrelevant home.

| # | Title | Class | Home | Coverage | Verdict |
|---|---|---|---|---|---|
| 1 | Don't Put Your Resume Ahead of the Requirements | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 2 | Simplify Essential Complexity; Diminish Accidental Complexity | REV / Simplicity | `data/principles.yaml#review_dimensions` | planned | SELF |
| 3 | Chances Are, Your Biggest Problem Isn't Technical | NONE | `.claude/CLAUDE.md` | none | NONE-HOME (book: NONE ok) |
| 4 | Communication Is King | GATE | `ES-001-Engineering-Constitution.md#ES-001.3` | covered | PROPOSED |
| 5 | Application Architecture Determines Application Performance | REV / Performance | `data/principles.yaml#review_dimensions` | planned | SELF |
| 6 | Seek the Value in Requested Capabilities | GATE | `.claude/CLAUDE.md#the-operating-loop` | covered | ANCHOR |
| 7 | Stand Up! | NONE | `.claude/CLAUDE.md` | none | NONE-HOME |
| 8 | Everything Will Ultimately Fail | REV / Reliability | `data/principles.yaml#review_dimensions` | planned | SELF |
| 9 | You're Negotiating More Often Than You Think | NONE | `.claude/CLAUDE.md` | none | NONE-HOME |
| 10 | Quantify | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 11 | One Line of Working Code Is Worth 500 of Specification | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 12 | There Is No One-Size-Fits-All Solution | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 13 | It's Never Too Early to Think About Performance | REV / Performance | `data/principles.yaml#review_dimensions` | planned | SELF |
| 14 | Architecting Is About Balancing | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 15 | Commit-and-Run Is a Crime | GATE | `EP v1.1 (DRAFT)#EP-02` | covered | PROPOSED |
| 16 | There Can Be More Than One | GATE | `backlog/EKS-60-change-contract-and-file-scope-reconciliati` | planned | OK |
| 17 | Business Drives | GATE | `.claude/CLAUDE.md#the-operating-loop` | covered | ANCHOR |
| 18 | Simplicity Before Generality, Use Before Reuse | REV / Evolution | `data/principles.yaml#review_dimensions` | planned | SELF |
| 19 | Architects Must Be Hands On | GATE | `EP v1.1 (DRAFT)#EP-03` | covered | PROPOSED · DRIFT (book) |
| 20 | Continuously Integrate | GATE | `.github/workflows` | covered | PARTIAL (book: INV fits better) |
| 21 | Avoid Scheduling Failures | HEUR | `EP v1.1 (DRAFT)#EP-01` | covered | PROPOSED · WEAK |
| 22 | Architectural Tradeoffs | GATE | `engineering/architecture/adr` | covered | WEAK |
| 23 | Database As a Fortress | INV | `.claude/scripts/db-safety-check.sh` | covered | PARTIAL |
| 24 | Use Uncertainty As a Driver | HEUR | `backlog/EKS-60-change-contract-and-file-scope-reconciliati` | planned | PARTIAL |
| 25 | Warning: Problems in Mirror May Be Larger Than They Appear | REV / Evidence | `data/principles.yaml#review_dimensions` | planned | SELF |
| 26 | Reuse Is About People and Education, Not Just Architecture | GATE | `.claude/CLAUDE.md#developer-guide--definition-of-done-stan` | covered | OK |
| 27 | There Is No 'I' in Architecture | GATE | `EP v1.1 (DRAFT)#EP-02` | covered | PROPOSED · PARTIAL |
| 28 | Get the 1,000-Foot View | GATE | `.claude/CLAUDE.md#the-operating-loop` | covered | ANCHOR |
| 29 | Try Before Choosing | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 30 | Understand the Business Domain | GATE | `.claude/CLAUDE.md#the-operating-loop` | covered | ANCHOR |
| 31 | Programming Is an Act of Design | REV / Maintainability | `data/principles.yaml#review_dimensions` | planned | SELF |
| 32 | Give Developers Autonomy | HEUR | `data/risk_rules.yaml` | covered | PARTIAL |
| 33 | Time Changes Everything | REV / Evolution | `data/principles.yaml#review_dimensions` | planned | SELF |
| 34 | "Software Architect" Has Only Lowercase a's; Deal with It | NONE | `.claude/CLAUDE.md` | none | NONE-HOME |
| 35 | Scope Is the Enemy of Success | INV | `backlog/EKS-60-change-contract-and-file-scope-reconciliati` | planned | OK (INV/mechanism conflation) |
| 36 | Value Stewardship Over Showmanship | GATE | `.claude/CLAUDE.md#the-operating-loop` | covered | ANCHOR · PARTIAL |
| 37 | Software Architecture Has Ethical Consequences | INV | `tests/Feature/VoteAnonymityTest.php` | covered | PARTIAL (test not run) |
| 38 | Skyscrapers Aren't Scalable | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 39 | Heterogeneity Wins | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 40 | It's All About Performance | REV / Performance | `data/principles.yaml#review_dimensions` | planned | SELF |
| 41 | Engineer in the White Spaces | REV / Boundaries | `data/principles.yaml#review_dimensions` | planned | SELF |
| 42 | Talk the Talk | GATE | `ES-001-Engineering-Constitution.md#ES-001.3` | covered | PROPOSED |
| 43 | Context Is King | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 44 | Dwarves, Elves, Wizards, and Kings | NONE | `.claude/CLAUDE.md` | none | NONE-HOME |
| 45 | Learn from Architects of Buildings | NONE | `.claude/CLAUDE.md` | none | NONE-HOME |
| 46 | Fight Repetition | INV | `ES-005-Repository.md#ES-005.4` | covered | PROPOSED · DRIFT (book) |
| 47 | Welcome to the Real World | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 48 | Don't Control, but Observe | GATE | `ES-006-Engineering-Knowledge-Governance.md` | covered | PROPOSED · PARTIAL |
| 49 | Janus the Architect | GATE | `EP v1.1 (DRAFT)#EP-03` | covered | PROPOSED |
| 50 | Architects' Focus Is on the Boundaries and Interfaces | REV / Boundaries | `data/principles.yaml#review_dimensions` | planned | SELF |
| 51 | Empower Developers | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 52 | Record Your Rationale | INV | `backlog/EKS-60-change-contract-and-file-scope-reconciliati` | planned | OK (INV/mechanism conflation) |
| 53 | Challenge Assumptions—Especially Your Own | GATE | `EP v1.1 (DRAFT)#EP-02` | covered | PROPOSED · PARTIAL |
| 54 | Share Your Knowledge and Experiences | GATE | `.claude/CLAUDE.md#developer-guide--definition-of-done-stan` | covered | OK |
| 55 | Pattern Pathology | REV / Simplicity | `data/principles.yaml#review_dimensions` | planned | SELF |
| 56 | Don't Stretch the Architecture Metaphors | REV / Domain correctness | `data/principles.yaml#review_dimensions` | planned | SELF |
| 57 | Focus on Application Support and Maintenance | REV / Operations | `data/principles.yaml#review_dimensions` | planned | SELF |
| 58 | Prepare to Pick Two | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 59 | Prefer Principles, Axioms, and Analogies to Opinion and Taste | GATE | `backlog/EKS-60-change-contract-and-file-scope-reconciliati` | planned | OK |
| 60 | Start with a Walking Skeleton | GATE | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 61 | It Is All About the Data | REV / Data | `data/principles.yaml#review_dimensions` | planned | SELF |
| 62 | Make Sure the Simple Stuff Is Simple | REV / Simplicity | `data/principles.yaml#review_dimensions` | planned | SELF |
| 63 | Before Anything, an Architect Is a Developer | GATE | `EP v1.1 (DRAFT)#EP-03` | covered | PROPOSED · DRIFT (book) |
| 64 | The ROI Variable | REV / Cost | `data/principles.yaml#review_dimensions` | planned | SELF |
| 65 | Your System Is Legacy; Design for It | REV / Maintainability | `data/principles.yaml#review_dimensions` | planned | SELF |
| 66 | If There Is Only One Solution, Get a Second Opinion | GATE | `backlog/EKS-60-change-contract-and-file-scope-reconciliati` | planned | OK |
| 67 | Understand the Impact of Change | GATE | `.claude/CLAUDE.md#the-operating-loop` | covered | ANCHOR |
| 68 | You Have to Understand Hardware, Too | REV / Operations | `data/principles.yaml#review_dimensions` | planned | SELF |
| 69 | Shortcuts Now Are Paid Back with Interest Later | GATE | `.claude/CLAUDE.md#end-of-commission--mandatory-checklist-p` | covered | PARTIAL |
| 70 | "Perfect" Is the Enemy of "Good Enough" | HEUR | `ES-002-Engineering-Execution.md` | covered | PROPOSED |
| 71 | Avoid "Good Ideas" | GATE | `EP v1.1 (DRAFT)#ER-08` | covered | MISMATCH (book) |
| 72 | Great Content Creates Great Systems | REV / Data | `data/principles.yaml#review_dimensions` | planned | SELF |
| 73 | The Business Versus the Angry Architect | NONE | `.claude/CLAUDE.md` | none | NONE-HOME · class doubtful (book) |
| 74 | Stretch Key Dimensions to See What Breaks | REV / Reliability | `data/principles.yaml#review_dimensions` | planned | SELF |
| 75 | If You Design It, You Should Be Able to Code It | GATE | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 76 | A Rose by Any Other Name Will End Up As a Cabbage | REV / Domain correctness | `data/principles.yaml#review_dimensions` | planned | SELF |
| 77 | Stable Problems Get High-Quality Solutions | HEUR | `.claude/CLAUDE.md#the-operating-loop` | covered | ANCHOR |
| 78 | It Takes Diligence | NONE | `.claude/CLAUDE.md` | none | NONE-HOME |
| 79 | Take Responsibility for Your Decisions | INV | `backlog/EKS-62-trusted-approval-channel.md` | planned | OK (blocked, EKS-62) |
| 80 | Don't Be Clever | REV / Simplicity | `data/principles.yaml#review_dimensions` | planned | SELF |
| 81 | Choose Your Weapons Carefully, Relinquish Them Reluctantly | HEUR | `backlog/EKS-61-warn-only-engineering-path-pilot.md` | planned | UNSPEC |
| 82 | Your Customer Is Not Your Customer | GATE | `.claude/CLAUDE.md#the-operating-loop` | covered | ANCHOR |
| 83 | It Will Never Look Like That | REV / Evidence | `data/principles.yaml#review_dimensions` | planned | SELF |
| 84 | Choose Frameworks That Play Well with Others | HEUR | `.claude/CLAUDE.md#backend-architecture-laravel-with-discip` | covered | PARTIAL |
| 85 | Make a Strong Business Case | GATE | `backlog/EKS-60-change-contract-and-file-scope-reconciliati` | planned | OK |
| 86 | Control the Data, Not Just the Code | INV | `tests/Architecture/TenantIdEnforcementTest.php` | covered | PARTIAL (test not run) |
| 87 | Pay Down Your Technical Debt | GATE | `.claude/CLAUDE.md#end-of-commission--mandatory-checklist-p` | covered | PARTIAL |
| 88 | Don't Be a Problem Solver | HEUR | `.claude/CLAUDE.md#the-operating-loop` | covered | ANCHOR |
| 89 | Build Systems to Be Zuhanden | REV / Usability | `data/principles.yaml#review_dimensions` | planned | SELF |
| 90 | Find and Retain Passionate Problem Solvers | NONE | `.claude/CLAUDE.md` | none | NONE-HOME |
| 91 | Software Doesn't Really Exist | NONE | `.claude/CLAUDE.md` | none | NONE-HOME |
| 92 | Learn a New Language | NONE | `.claude/CLAUDE.md` | none | NONE-HOME |
| 93 | You Can't Future-Proof Solutions | REV / Evolution | `data/principles.yaml#review_dimensions` | planned | SELF |
| 94 | The User Acceptance Problem | GATE | `EP v1.1 (DRAFT)#EP-02` | covered | PROPOSED · DRIFT (book) |
| 95 | The Importance of Consommé | NONE | `.claude/CLAUDE.md` | none | NONE-HOME · class wrong (book) |
| 96 | For the End User, the Interface Is the System | REV / Usability | `data/principles.yaml#review_dimensions` | planned | SELF |
| 97 | Great Software Is Not Built, It Is Grown | GATE | `ES-006-Engineering-Knowledge-Governance.md` | covered | PROPOSED · WEAK |

**Verdict totals:** OK 9 · PARTIAL 13 · WEAK 3 · MISMATCH 1 · DRIFT 4 · SELF 27 · PROPOSED 14 · ANCHOR 9 · UNSPEC 15 · NONE-HOME 12 (one row may carry two codes). Clean OK rows with no reservation: 6

**Notable rows** (*book* = verified against the chapter text):
- **#71** (*Avoid "Good Ideas"*) → `#ER-08` is a **MISMATCH** (*book*). The chapter is about tempting mid-project additions that expand scope and are *"not necessary to meet the business need"*. ER-08 is *"Reviews Record, Implementations Repair"*. **The right home already exists:** Operating Loop phases 8–10, *"No redesign, no opportunistic refactor, no unrelated fixes"*, plus the EKS-60 scope check.
- **#94** (*The User Acceptance Problem*) → EP-02 is **DRIFT** (*book*). The chapter is about end users resisting a new system (fear, cost, change). EP-02 is acceptance of plan conformance, an unrelated concept. Closer homes: `.claude/UI_GUIDELINES.md` and product discovery. Otherwise this is a gap.
- **#19 / #63** → EP-03 is **DRIFT** (*book*). #19: be on the ground with the team, be expert in the trade's tools, demonstrate ability. #63: *"your code is your currency"*; the architect takes intricate coding tasks to keep the developers' trust. EP-03 ("derive answers from code") is a different practice. Better classed as a personal practice (NONE) or a HEUR about the architect's role.
- **#20** (*Continuously Integrate*) → `.github/workflows` is **PARTIAL**, not WEAK (*book*: CI is *"a must for any software project"*). **Correction to EKS-57 §5:** the book supports the original INV classification better than my GATE reclassification.
- **#46** (*Fight Repetition*) → ES-005.4 is **DRIFT** (*book*). The chapter: *"Duplication is evil"*; copy-paste code and repetitive work should be abstracted or automated. ES-005.4 governs duplicated **documents and rules**. **Correction to my own earlier note:** the "warns against premature abstraction" caveat is **not** in this chapter; it came from the AI summary.
- **#22** → `engineering/architecture/adr` is **WEAK**: a directory existing proves nothing about trade-off records.
- **NONE rows contradicted by the book:**
  - **#95** (*Consommé*: *"repeated straining of ideas … clarify our concepts"*; ambiguity causes bugs) reads as a domain-correctness **review** lesson, so NONE looks wrong.
  - **#73** (*listen to the business; "the business is our reason for existence"*) overlaps #17 *Business Drives*, so NONE is doubtful.
  - **#3** (people are the foundation of success): NONE is defensible.

## 8. Classification audit

- **INV/GATE/HEUR/REV/NONE conflate nature and mechanism** (§5). The review's concern B is **confirmed**.
- **Consistency:** applied consistently *within* its own (conflated) definition. 4 rows were reclassified at EKS-57 with recorded reasons.
- **NONE rows checked against the book:**
  - #95 should probably be **REV** (Domain correctness).
  - #73 should probably be **GATE/HEUR** (with #17).
  - #3 stays NONE.
  - These are proposals for EKS-67.
- **NONE semantics: correct.** FACT: the definition says "never means unimportant", it is validated verbatim, and mutant M05 was killed. But **the 12 NONE rows point to `.claude/CLAUDE.md`**, a file that does not mention those lessons. The validator's "home must resolve" rule forced a meaningless home. **That is a validator design defect, not a data typo.**
- **Review dimensions:**
  - **16 dimensions; 4 are never used: Business value, Coupling, Security, Reversibility** (FACT).
  - *Usability* was added by the implementer; the source listed 15.
  - The REV mapping itself is plausible.
  - **No security lesson is mapped to the Security dimension.** The book's 97 do not centre security, so the gap comes from the source, not the mapping. It must not be read as "EKS covers security".

## 9. Coverage semantics audit

| Fact (E7) | Count |
|---|---|
| `covered` rows | 35 |
| … whose home is **PROPOSED** (ES-001/002/005/006) or **DRAFT** (EP v1.1) | **15** |
| … whose home is `.claude/CLAUDE.md` (binding runtime instructions) | 14 (9 of them with the **broken** anchor `#the-operating-loop`) |
| … whose home is a hook, a test, a directory or the rule file | 6 (#23 hook · #37, #86 tests not run here · #20, #22 directories · #32 rule file) |
| `planned` rows | 50: 27 point to the registry itself (SELF), 15 to EKS-61 (which specifies none of them), 7 to EKS-60, 1 to EKS-62 |

**Conclusion:** `covered` currently means only *"a file exists that is related to this lesson"*. **That is the weakest of the review's seven states, and the vocabulary implies far more.** → EKS-67.

## 10. TDD audit

| Area | Purpose | Meaningful RED? | Brittle? | Gaps |
|---|---|---|---|---|
| `test_principles.py` (21 unit) | every validation rule | Historical RED was import-only (Y-4); **mutants M01–M10 all killed** | Low; synthetic fixtures | — |
| real-registry tests (2) | data validity + totals | Historical: `FileNotFoundError` before the data existed, which is meaningful | **Coupled to the whole repository layout** (T-3); totals are pinned and must change with any reclassification (documented) | — |
| `test_cli_principles.py` (5) | exit codes, output, launcher | import-only RED; M22 killed | Asserts on words ("VALID"), acceptable for a CLI | — |
| `test_architecture.py` | layering | Mutation-checked in EKS-58 (temp domain file importing `yaml` → failed) | Allow-list is hand-kept (widened in EKS-59, §3) | Does not cover `adapters` → `application` direction (acceptable) |
| `test_classification.py` (≈50) | glob, tiers, highest-wins, config validation, 20 real paths | import-only RED; **M13–M21 all killed** | real-path table must track rule changes (intended) | — |
| `test_cli_classify.py` (4) | output, JSON, invalid rules | import + assertion RED observed | Low | — |

**Verified defects in the tests:**
- **T-1 (security, verified by mutants M11/M12):** the resolver's `..` and absolute-path guards are **untested**. Removing either leaves all 85 tests green.
- **T-2:** symlinks inside the repository that point outside it are not considered (UNKNOWN whether any exist; low risk).
- **T-3:** integration tests are unmarked and fail on a partial tree (E5).

## 11. Test-presence observer

**FACT** (`scripts/observations/TestPresenceCollector.php`, lines 33–41): only files ending in `.php` are considered. `app/**` counts as production and `tests/**` counts as tests. Blade templates are excluded.

Consequences:
- **Python production code and Python tests are invisible by design**, and so are Vue/JS and everything under `scripts/`. "Production files changed: 0 · test files changed: 0" on both EKS commits is the **correct output of its defined scope**. It is **not** a misclassification.
- The real issue is a **scope decision**: should engineering tooling (`scripts/**`) count as "production behaviour" under the observer? **That is a governance question, not a bug fix** (the observer is an advisory OQ instrument). → EKS-68. **Not changed here.**

## 12. Security assessment

| # | Finding | Class |
|---|---|---|
| S-1 | `yaml.safe_load` is used everywhere, so no arbitrary object construction | FACT, OK |
| S-2 | Registry data is never executed or interpreted as instructions | FACT, OK |
| S-3 | Resolver rejects `..` and absolute paths, but **untested** (T-1) and **symlink-blind** (T-2) | FACT / defect |
| S-4 | PyYAML is undeclared and unpinned (supply chain / reproducibility) | FACT / defect |
| S-5 | `--registry` / `--rules` read any readable path: a local developer tool with no privilege boundary | FACT, acceptable |
| S-6 | **Output overstatement:** `"Principle registry VALID … every home resolves"` can be read as *semantically* valid | FACT / defect. PROPOSAL: "STRUCTURALLY VALID". |
| S-7 | No authority claim is made by any output of EKS-58/59 | FACT, OK |

## 13. Backlog and governance-record integrity

| Check | Result |
|---|---|
| One status per story | FACT: EKS-58 DONE, EKS-59 DONE, single rows |
| Index = story = plan | FACT: consistent |
| **DONE vs ACCEPTED** | **Defect.** Operating Loop phase 11: *"Engineering … never accepts its own work."* The records say DONE ✅ with no acceptance field, so a reader cannot tell that **no human has accepted** 58/59. PROPOSAL: `DONE: implemented · ACCEPTANCE: pending (Principal)`. |
| Acceptance criteria edited during implementation | **FACT:** the EKS-58 NONE criterion was changed by the implementer (disclosed in the story, but **not approved before the change**). EP-01: *"If implementation invalidates the approved plan: STOP … wait for approval."* A minor procedural deviation. |
| Authority records | FACT: the plan header *"Increments 1–3 AUTHORISED (advisory only)"* and EKS-57…61 *"Authorised by: the Principal"* were **written by the AI** from the Principal's chat message. No unintended authority change was found. **The only evidence of the act is the conversation** (relevant to EKS-62). |
| Session log | **Missing** (Y-3), written with this audit |
| Test evidence | Claims "30" (EKS-58) and "85" (EKS-59) **verified** (E2, E4) |

**Not silently reconciled.** Corrections are proposed in EKS-67 and EKS-69.

## 14. Traceability (EKS-58)

Problem *("nobody can tell which lessons EKS already controls …")* → REQ-01/02 → AC → `test_principles.py` → `principles.py` + `principles.yaml` → E2/E4.

- **The chain is complete for structure.**
- **Missing link:** the requirement never asked for **semantic** validity, so the ACs are met *as written* (FACT) while the **problem is only partly solved**. The registry still cannot tell a reader *which lessons EKS controls*, because `covered` does not mean controlled (§9).
- **This is a requirements defect upstream of the code.**

## 15. Verified defects

| ID | Defect | Severity |
|---|---|---|
| D-1 | `coverage` conflates existence, authority, mechanism and evidence; 15 "covered" rows rest on PROPOSED/DRAFT homes | **Major** |
| D-2 | Validator forces a home on NONE rows, producing 12 meaningless homes | Major |
| D-3 | 27 REV rows have a self-referential home; the "home resolves" check proves nothing for them | Major |
| D-4 | `secondary` is empty in 97/97 rows | Minor |
| D-5 | Broken anchor `#the-operating-loop` (9 rows); anchors are unchecked by design | Minor |
| D-6 | #71 home mismatch (ER-08) | Minor |
| D-7 | Meaning drift, **book-verified**: #94, #19, #63, #46; NONE contradicted for #95 (and doubtful for #73); rationales derived from an AI summary, not the book (Y-7) | **Major** (source fidelity) |
| D-8 | Traversal guards untested (T-1) | Major (security test gap) |
| D-9 | PyYAML undeclared (S-4) | Minor |
| D-10 | CLI wording overstates (S-6) | Minor |
| D-11 | DONE ≠ ACCEPTED not represented | Major (governance record) |
| D-12 | EKS-59: deleting an ordinary test that guards R3 behaviour (e.g. `tests/Feature/VoteVerifyTest.php`) is R0; only `*Anonymity*` and `*Tenant*` tests are elevated | **Major** |
| D-13 | EKS-59: guard widened inside a feature commit; EKS did not apply its own R2 rule to itself | Minor (process) |

## 16. Risks

- **Overclaiming spreads.** A reader of `principles summary` ("covered 35") will believe 35 lessons are controlled.
- **EKS exempt from EKS** (the review's §5 principle). D-11 and D-13 are early signs.
- **Auditor = author** (Y-5).

## 17. Recommendations

1. Correct the registry semantics and add the two missing tests (**EKS-67**, TDD). **Keep the code structure.**
2. Decide the observer's scope for engineering tooling (**EKS-68**, governance).
3. Principal review of the tier rules, and a rule that guard changes are separate, R2-classified commits (**EKS-69**).
4. Adopt the rhythm the review recommends: **increment → independent audit → Principal acceptance → next increment.**
5. Have a human, or a fresh session given no prior context, spot-check §7–§9 before accepting (Y-5).

## 18. Required corrections (proposed, not performed)

EKS-67 (D-1…D-10) · EKS-68 (observer scope) · EKS-69 (D-12, D-13) · records: add `ACCEPTANCE: pending` to EKS-58/59 (D-11). **That record change itself awaits the Principal's instruction.**

## 19. Proposed dispositions

- **EKS-58: RETURN FOR CORRECTION** (data and vocabulary; two tests). The code is accepted in structure.
- **EKS-59: ACCEPTED WITH CONDITIONS** (EKS-69).

**These are proposals. The Principal decides.**

## 20. May the next story proceed?

**No.** EKS-60 should stay paused until the Principal accepts or returns this audit. If returned, EKS-67 is the next authorised slice.

---

## Principal decision brief

- **Correct:**
  - Hexagonal split with a verified pure domain.
  - Strong unit tests (20/22 mutants killed).
  - The classifier policy (highest-wins, config-driven, documented globs).
  - Claim boundaries in code.
  - No hooks, no enforcement, no governance edits.
  - Titles faithful to the source.
- **Questionable:**
  - The INV/GATE/HEUR/REV/NONE vocabulary, which conflates nature and mechanism.
  - `covered`.
  - The forced homes for NONE and REV rows.
  - The test tiers for R3-guarding tests.
- **Must be corrected:** D-1, D-2, D-3, D-7 (verify all 97 against the book), D-8, D-11, D-12.
- **Should not be changed:**
  - The package layout.
  - The domain purity guard.
  - The classifier algorithm.
  - The advisory posture.
  - The single-home registry idea.
- **EKS-58:** return for correction. **EKS-59:** accept with conditions. **EKS-60:** stays paused.
