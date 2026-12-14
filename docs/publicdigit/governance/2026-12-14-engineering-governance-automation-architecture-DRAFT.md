# Engineering governance automation around PublicDigit: architecture (DRAFT)

**Status: DRAFT, for review. It authorises nothing and decides nothing.** The Principal decides; PD-Reviewer verifies.
**Status annotation (2026-12-14):** the Principal ruled in the PD-Architect session, verbatim: *"adopt the responsibility map and add the reverse test"*. This answers §6 questions 1 and 3. **Recorded by PDGE as D-607** (register §11.377, `e3d2c3dfc`). The reverse test is specified in §5a. Building it belongs to the PBDIGIT-455 plan and needs a Build Authorisation (D-579).
**Rev 1.1 (2026-12-14, PD-Architect):** this revision closes the principal reviewer's findings 2 and 3, which are advisory (ACCEPT WITH FINDINGS). The closure report is `docs/publicdigit/reviews/2026-12-14-pd-architect-closure-of-principal-reviewer-findings-automation-architecture.md`.
- §3.2 now states the replay/port boundary precisely and adds a dependency diagram.
- Four diagram edges are corrected after an edge-by-edge review (§3.2a).
- §5a is annotated with the plan's fuller specification.
- **Not changed:** the disagreements (§1), the responsibilities (§3.3), the record writers (§3.4) and the workstreams (§3.5).
- **Rev 1.0** was sha256 `e2d85fa8…3a53` (`60a82eb66`), the hash pinned by RV-20261214-07 Amendment 1.
**Author:** PD-Architect (AST-024). **Date:** 2026-12-14.
**Input reviewed:** the principal reviewer's "PublicDigit – Engineering Governance Automation Context Map", recorded as received in `2026-12-14-principal-reviewer-engineering-governance-automation-context-map-INPUT.md` (this folder).
**Instruction (the Principal):**
- *"can you review this architecture and record it in proper place and inform pdge?"*
- *"… If you dont agree, then write your disagreement first and then implement only those parts where you agree. write the plan first and then … strict TDD first strategy."*

**Plan:** `docs/plans/20261214-1026-engineering-governance-automation-architecture-review-plan.md`, written before this document.
**Test first:** the acceptance checks in Appendix A were written and run RED (no document) before this text existed, then run GREEN against it. Passing them proves the document's structure and coverage, **not** that any automation works.
**Checked against:**
- Protocol Revision 4 (`docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT-rev4.md`, `87c68f537`, sha256 `7bac9015…c0c4`);
- the PBDIGIT-455 plan Rev 3.1 (`26feb32dd`), the PBDIGIT-456 plan Rev 1.0 (`aa1a7d7e8`) and the PBDIGIT-452 plan Rev 1.1;
- D-599 … D-606;
- the ratified baseline (D-214, 13 contexts).

---

## 1 · Disagreements (written first)

I agree with the proposal's central principle and with most of its structure (§2). I disagree with, or correct, seven points. **Only the agreed parts are carried into §3.**

| # | The proposal says | My disagreement | Evidence | What §3 does instead |
|---|---|---|---|---|
| DA-1 | "a **DDD context map** for … Engineering Governance Automation", whose "contexts" are roles, records and tools | In DDD, a context map relates **bounded contexts**: models with their own language, and their integration patterns (ACL, conformist, published language). Roles (Principal, PDGE, PD-Architect …) and record stores are **not** bounded contexts. Calling them "contexts" invites exactly the fourteenth-context reading the proposal itself rejects. | D-214 (13 contexts); `docs/publicdigit/architecture/context-map.md` | §3 calls it a **responsibility map** of an engineering harness. **It is not added to the product `context-map.md`.** |
| DA-2 | PD-Architect: "**Domain and architecture authority**"; "**Own** domain requirements, DDD design and architecture" | PD-Architect **authors** designs and **recommends**, with options. It **may not approve, accept or decide** (role document; activation act). Authority stays with the Principal (and the ARB where it applies). | `docs/publicdigit/roles/pd-architect.md`; the skill's "Options, never decisions" | §3.3: PD-Architect writes designs and options with a recommendation; **the Principal decides**. |
| DA-3 | "Delivery Records Automation: Status, blockers, **start records**, next-actor recommendations"; 455 "**maintains** … start records, blockers" | Under D-605 and Protocol Rev 4, **start records are written by the working role** that starts, and **blocker records by PDGE**, each committed by explicit path. The automation **reads and validates** them, and **never writes** a start or blocker record. It writes only status lines, the path markers and `TODO.md`, at the deliberate apply step (plan §4 closed write set). | D-603 (4), D-605 (1), (4); plan Rev 3.1 §4, §5 | §3.4 separates **who writes each record** from **what the automation derives**. |
| DA-4 | "one umbrella capability, **PublicDigit Engineering Governance Automation**", containing 452, 455 and 456 | As a **description of a relationship**, agreed. As a named **capability**, no:<br>• the three items belong to different lanes. 455 is records governance (PDGE's rules, PD-Implementation-Engineer's code). 456 changes a script of the **engineering-observations** lane (KnowledgeOS / EKS; 456 plan F-9). 452 is CI and runtime alignment (D-606);<br>• a harness architecture already exists in planning (`docs/plans/20261208-0959-project-and-common-harness-architecture-plan.md`, EKS lane). A second umbrella would be a parallel (ES-005.4: extend, never copy);<br>• naming it a capability invites an owner, which D-603 (1) and Z-3 deliberately leave open. | 456 plan §2 F-9; D-606; ES-005.4; D-603 (1) | §3.5 lists the three as **related, separate workstreams of the engineering harness**, each with its owner as recorded. There is no umbrella owner and no umbrella authority. |
| DA-5 | Flow step 3: "**Principal records** decision and authorisation" | The Principal **decides**. **PDGE records** the decision verbatim, with its effect line (D-598 (1), §3.3a). Mixing the two hides the one manual step where human judgement enters the records (B-4). | D-598 (1); Protocol Rev 4 §3.3a | §3.6 step 3: "The Principal decides; PDGE records it with provenance and effect". |
| DA-6 | Validation and Safety: "**Enforce** technical rules and **stop unsafe updates**" | Half right. The apply step **refuses its own unsafe writes** (stale state, foreign changes, untabled transitions). But **commit-time and CI checks are warning-only** until the Principal decides otherwise (D-599, G-10). "Enforce" overstates it. | D-599 (2) 8; Protocol Rev 4 §3.1 (5), G-10 | §3.3 states both: **refuse unsafe writes; warn, never block, at commit and in CI.** |
| DA-7 | Backlog: "Own work-item descriptions **and requirements**" | Requirements belong to **design documents and decisions** (for example, MEM-07's tactical design and D-562 … D-597). The backlog holds the work item: its finding, owner, acceptance criteria and status. Saying the backlog owns requirements makes a story's text compete with the design that governs it. | Protocol Rev 4 §3.1 (2) (one authority per kind of fact) | §3.3: the backlog **owns work items**; requirements live in designs and decisions, and the story cites them. |

## 2 · Agreement (carried into §3)
- **The principle:** automation maintains and verifies records and never decides. This is D-600 in other words.
- The automation is **not a fourteenth** bounded context. The product's **13** contexts never depend on it.
- No product database access and no product-code dependency. **Ports and adapters** for git, files, CI and hooks, with core rules testable with fakes.
- Machine-verifiable conditions are automated; judgement stays with the authorised role.
- Strict TDD: RED, GREEN, negative tests and planted faults for every machine-enforceable condition.
- **PBDIGIT-452, 455 and 456 stay separate**: separate plans, risks, review verdicts and Build Authorisations.
- The **permanent maintainer** of shared engineering tooling is an open governance decision, not an invented role.
- Steps 8–10 of the flow: git and CI give evidence, automation checks it, PDGE deliberately applies. The Principal remains the authority.

---

## 3 · The architecture (the agreed parts, as PD-Architect would adopt them)

### 3.1 Principle
**Automation may maintain the truth of the project records, but it must never become the authority that decides what the project should do (D-600).** It records, derives, regenerates, checks and warns. Scope, priority, order, authorisation, acceptance and business rules come only from recorded decisions of those holding the authority.

### 3.2 Placement
- The engineering harness sits **outside** the PublicDigit product. It is **not a fourteenth** bounded context, and it is not drawn on the product context map (`context-map.md` is not added to).
- **Dependency rule, in both directions:**
  - the tooling reads no product code (`app/`) and no product database;
  - **no product code depends on the tooling.**
- **Ports and adapters inside the tooling** (corrected in Rev 1.1, the principal reviewer's finding 2):
  - The **pure replay** `(events, transition table) → (state, warnings)` **does not import or call `RecordsRepository`**, and touches no filesystem, git, process or clock. It receives plain values and returns plain values.
  - An **application service** (the check and apply entry points) obtains the records **through** the `RecordsRepository` port and **passes** them to the replay. It then hands the result to the warning output or, in apply only, to the write step.
  - **Adapters** (git and files for real; in-memory for tests) **implement** the port (plan §7).
  - **Dependency direction:** adapters → port ← application service → pure replay. Nothing points from the replay outward.

```mermaid
flowchart LR
  AD["Git and filesystem adapters (real); in-memory adapter (tests)"] -->|implements| PORT["RecordsRepository port"]
  SVC["Application service: check, apply"] -->|reads records through| PORT
  SVC -->|passes the records to| CORE["Pure replay: (events, transition table) → (state, warnings)"]
  CORE -->|returns| OUT["State and warnings (plain values)"]
  CORE -. "no import, no call" .-x PORT
  CORE -. "no filesystem, git, process or clock" .-x AD
```

*Arrows are code dependencies (who knows whom), except "returns", which is the result. The crossed lines are forbidden dependencies.*

```mermaid
flowchart LR
  subgraph PRODUCT["PublicDigit product — 13 bounded contexts (D-214)"]
    P1["Identity · Organisation · Membership · Governance · Communication · …"]
  end
  subgraph PEOPLE["People and roles (decide, author, verify)"]
    PR["Principal — decides, authorises, accepts"]
    GE["PDGE — records decisions; operates the apply step"]
    AR["PD-Architect — designs and recommends"]
    IE["PD-Implementation-Engineer — plans and builds authorised slices"]
    RV["PD-Reviewer — independent, read-only"]
  end
  subgraph RECORDS["Project records (plain files in git)"]
    REG["Decision register — decisions and order"]
    BL["Backlog — work items"]
    ST["Start records — written by the working role"]
    BK["Blocker records — written by PDGE"]
    VW["Views — path, Development Status blocks, TODO (generated)"]
    DS["Designs and reviews — written by PD-Architect"]
  end
  subgraph HARNESS["Engineering harness — outside the product"]
    CHK["Check (every session, CI): warn only"]
    APP["Apply (deliberate, records role): write views and status lines"]
  end
  GIT["Git and CI — commit, merge (--no-ff) and test evidence"]
  PR -->|"decision, to be recorded"| GE
  GE -->|records verbatim, with effect| REG
  GE --> BK
  IE --> ST
  AR --> DS
  BL -. cites .-> DS
  REG --> CHK
  BL --> CHK
  ST --> CHK
  BK --> CHK
  GIT --> CHK
  CHK -. "same rules, never triggers apply" .-> APP
  GE -->|runs deliberately| APP
  APP --> VW
  RV -. verifies .-> RECORDS
  HARNESS -. "never reads product code or database" .-x PRODUCT
  PRODUCT -. "never depends on" .-x HARNESS
```

*PD-Architect's diagram; the input's diagrams are not reconstructed (see the INPUT file's fidelity note).*

### 3.2a Diagram verification (Rev 1.1; the principal reviewer's finding 3)
- **Rendered (annotation, 2026-12-14, after the Principal ran the install command in this session).**
  - Renderer: `@mermaid-js/mermaid-cli` 11.17.1, installed in a scratch folder only, with the local Chrome.
  - All three diagrams rendered with **no error** (exit 0 each), and the images were inspected.
  - Every arrow direction and every crossed (forbidden) marker appears as listed in the closure report.
  - **One cosmetic point:** in the responsibility map, the lines from the decision register and the start records into "Check" pass behind the "Designs and reviews" box. Read closely, Designs has no arrow to Check. Layout only; no edge is wrong.
  - *Earlier in the same session, the install had been refused by the permission check and was not worked around.*
- **What was checked instead:** every edge of every diagram, listed by a small script (`edges.py`, which parses the Mermaid source; it is not a renderer) and read one by one. The edge list and the verdict on each edge are in the closure report.
- **Corrections from that check:**
  - *Map:* the PD-Architect → Backlog edge contradicted DA-7. Designs are now their own record, and the backlog **cites** them.
  - *Map:* "Principal → PDGE: decides" now reads "decision, to be recorded".
  - *Map:* the unlabelled check → apply edge could suggest that the check triggers apply. It now reads "same rules, never triggers apply".
  - *Flow:* the STOP branch claimed the harness detects "judgement", which it cannot. Removed. A **findings** branch from the reviewer was added, and STOP returns to the Principal's decision.
- **Product context map:** unchanged (`context-map.md` has no commit in this work).

### 3.3 Responsibilities

| Party or record | Responsible for | Must not |
|---|---|---|
| Principal | decide; set priority and order; authorise; accept; accept risk; approve shared hook and configuration changes (D-603 (1)) | hand final authority to automation |
| PDGE | record the Principal's decisions verbatim with effect lines; keep the records rules; coordinate; write blocker records under D-603 (4); run the apply step deliberately (D-603 (2)); explain status and next steps in business language | invent decisions; write an effect not evident from the Principal's words (G-13) |
| PD-Architect | write domain and architecture designs and reviews, with options and a recommendation; confirm design coverage | approve, accept or decide; implement |
| PD-Implementation-Engineer | write test-first plans; implement authorised slices; write start records; maintain the records scripts within authorised scope (D-603 (1)) | change scope or architecture without a decision |
| PD-Reviewer | verify independently and read-only | implement; approve |
| Decision register | decisions, with their verbatim provenance and effect lines; **the only source of delivery order** | hold facts that are not decisions (D-605 (1)); serve as a task log |
| Backlog | work items: finding, owner, acceptance criteria, status, citing the governing designs | own requirements; override decisions |
| Start and blocker records (`docs/publicdigit/records/`) | the working role's declared start; PDGE's evidence-backed blockers (D-605) | be written by the automation |
| Views (path, Development Status markers, TODO) | generated copies; next actor shown as a recommendation | be edited by hand; order anything |
| The harness: check | report staleness, malformed records, untabled transitions, drift; **warning-only** at commit and in CI (D-599, G-10) | block, until the Principal decides |
| The harness: apply | at EV-11 only; **refuse its own unsafe writes** (lock, stale state, foreign change, journal, atomic write) | stage or commit; write after a commit; run from a hook (R-4) |
| Git and CI | evidence: commits, `--no-ff` merges (D-605 (3)), test results | decide acceptance |
| Product contexts | the business truth of PublicDigit | depend on the harness |

### 3.4 Who writes which record, and what is derived

| Record | Written by | The automation |
|---|---|---|
| decision row with effect line | PDGE, from the Principal's words | reads and validates form and provenance link (G-4) |
| story file | the authoring role (X-3 entry; template filled) | validates presence and form (G-3) |
| start record | **the working role** that starts, committed by explicit path | **never writes it**; validates it against the authorisation (G-15) |
| blocker record | **PDGE**, under D-603 (4) | **never writes it**; validates completeness and format |
| merge | the Principal, or on the Principal's authority, `--no-ff` from the start record's branch | derives "merged, slice k"; any other merge is reported, never inferred (G-18) |
| status, slices and blocker lines in a story; path and status blocks; TODO | **the apply step**, run deliberately by PDGE (D-603 (2)) | the only things it writes |

Transitions are **per slice** (D-605 (2)): any ordering between slices comes only from the authorising decision's words.

### 3.5 The three workstreams (related, separate)

| Work item | What it protects | Owning lane | Authority now |
|---|---|---|---|
| **PBDIGIT-455** delivery records | trustworthy, visible progress | records governance: rules by PDGE, code by PD-Implementation-Engineer (D-603 (1)) | plan Rev 3.1; combined R3 review RV-20261214-07 (with 456) |
| **PBDIGIT-456** post-commit tracked write | a clean shared working tree (D-586) | the **engineering-observations** lane owns the script; the hook is shared configuration (Principal's approval, D-603 (1)) | plan Rev 1.0; reviewed with 455 as a **separate** work item |
| **PBDIGIT-452** CI PHP alignment | reliable CI verification; safe merges | CI and runtime; PHP 8.5 chosen (D-606) | plan Rev 1.1; its own R3 review RV-20261214-08 |

Each has its **own plan, risk, review verdict and Build Authorisation** (D-579). Together they are the engineering harness around PublicDigit, which already has a planning record in another lane (`docs/plans/20261208-0959-project-and-common-harness-architecture-plan.md`). This architecture **consults** that plan and creates no parallel umbrella or owner.

### 3.6 The flow

```mermaid
flowchart TD
  A["1 · A need or a gap is found"] --> B["2 · PD-Architect designs; options and a recommendation"]
  B --> C["3 · The Principal decides; PDGE records it, verbatim, with its effect"]
  C --> D["4 · PD-Implementation-Engineer writes a test-first plan"]
  D --> E["5 · PD-Architect confirms design coverage; review by tier"]
  E --> F["6 · The Principal grants a Build Authorisation"]
  F --> G["7 · The engineer writes a start record, then builds RED → GREEN"]
  G --> H["8 · Git and CI give evidence (commits, tests, --no-ff merge)"]
  H --> I["9 · The harness checks the evidence (warning-only)"]
  I --> J["10 · PDGE runs the apply step deliberately; commits by explicit path"]
  J --> K["11 · PD-Reviewer verifies, where required"]
  K --> L["12 · The Principal accepts; authorises the merge"]
  I -->|"missing evidence, unsafe state, conflict"| X["STOP: report; PDGE explains in business language and asks the Principal"]
  K -->|"findings"| X
  X -->|"the Principal decides"| C
```

### 3.7 Rules
1. **Not a fourteenth context;** outside the product; dependency forbidden in both directions.
2. **No product database and no product source reads.** Path names in git queries only (plan AC-19).
3. **Ports and adapters:** a pure core behind `RecordsRepository`; git, files, hooks and CI as adapters.
4. **Authority:** machine-checkable conditions are M; judgement is J and goes to the Principal through PDGE (G-9, G-11, G-13).
5. **Hooks check-only in every session; apply is deliberate** (D-603 (2)). Apply-at-session-end needs R-4 first.
6. **Strict TDD:** RED, GREEN, a negative test per condition, planted faults, in a worktree.

---

## 4 · Review against Protocol Revision 4 and the three plans

| Point | Finding |
|---|---|
| Context boundary | **Consistent.** Rev 4 (header, §3.1 (7)) and plan AC-19 keep the tooling outside the 13 contexts. |
| Dependencies | **One gap.** AC-19 (`RecordsToolingIsolationTest`) tests one direction only: the scripts read no product code. The reverse, that **no product code references the tooling** (`app/` never includes `.claude/scripts`), is stated by Rev 4 §3.1 (7) but **not tested**. Observation G-A1, for Session A's plan and PDGE (§5). |
| Record writers | **Consistent** with D-605 in Rev 4 and the plan. The **input** misplaces start records inside the automation (DA-3). |
| Ownership | **Consistent** with D-603 (1). The maintainer of the shared harness stays **to be confirmed** (Z-3). 456's script belongs to the engineering-observations lane, whose steward Q-456-1 consults. |
| Hexagonal | **Consistent in intent** (plan §7: "git and files sit behind one `RecordsRepository` port"). Rev 1.0 of *this* document said the replay was "behind" the port, which was imprecise; corrected in §3.2 (Rev 1.1). No test yet pins the replay's purity; see the closure report, C-4. |
| Workstreams | **Consistent:** 455 and 456 are separate work items in one combined review (RV-20261214-07); 452 has its own (RV-20261214-08). |
| Communication | The Principal's requirement that a governance engineer explains, in business language, what is to be done and who should act is **PDGE's role** (Stage 3b/3c; protocol §3.4: next actor as a recommendation). Nothing in this architecture moves that to automation. The generated next actor stays advisory (B-6). |

## 5 · Observations for their owners (not acted on here)
- **G-A1:** add a reverse-direction fitness test (no product file references the records tooling) to the PBDIGIT-455 plan, or record why AC-19 suffices. *Owner: Session A (plan); PDGE (records).*
- **G-A2:** when the umbrella view is wanted, take it to the existing harness plan (`20261208-0959`) rather than a new PublicDigit document. *Owner: the Principal, with that plan's lane.*

## 5a · Specification of the reverse-direction fitness test (G-A1; the Principal: "add the reverse test")
*Rev 1.1 annotation:*
- This design-level specification is now **superseded in detail** by the PBDIGIT-455 plan **Rev 3.3 §13.4** (`f790660f0`), which Session A wrote. It adds a tracked-files-only scan, stated exclusions, four detection layers, one RED per layer, non-vacuity counts, a runtime run and limits L-1 … L-5.
- PD-Architect's confirmation of that scope, with four conditions, is in the closure report.
- The list below was incomplete: no exclusions were stated, and the root entry points and build configs were missing. It is kept as written.
A design-level specification for Session A to plan. PD-Architect writes no test code.

- **Rule:** no product code, configuration or build file references the records tooling. The product must run unchanged if `.claude/scripts/` is absent.
- **Proposed home:** in the existing `tests/Architecture/RecordsToolingIsolationTest.php` (slice 455-1, AC-19), as a second test method, so both directions sit in one test. Alternatively a sibling test, at the planner's choice.
- **Scanned (product side):** `app/`, `routes/`, `config/`, `database/`, `bootstrap/`, `resources/`, `composer.json`, `package.json`.
- **Refused:** any occurrence of:
  - `.claude/scripts`;
  - the tooling's file names (`publicdigit-backlog`, `publicdigit-records`, `publicdigit-todo-sync`, `publicdigit-story-new`, `development-status-sync`);
  - its function prefix `publicdigit_backlog_`;
  - and an include or require of any file under `.claude/`.
- **Allowed:** nothing. No current product file matches (verified by search, 2026-12-14), so the allowlist starts empty.
- **TDD:**
  - RED is shown with a planted reference (PF: a scratch product file containing `require '.claude/scripts/lib/publicdigit-backlog.php'`) in a worktree;
  - the base itself is expected to pass as a control, recorded honestly, not presented as RED;
  - one negative test: a product file mentioning `.claude` in a comment that is **not** a script path, for example `.claude/sessions`, stays allowed. This proves the scan targets the tooling, not the word.
- **Acceptance criterion (proposed wording for the plan):** *AC-19b: no product code, configuration or build file references the records tooling (the reverse direction of AC-19).*
- **Tier:** R2, with AC-19's fitness test (slice 455-1, full review).

## 6 · Open questions (with the Principal)
1. Adopt this responsibility map (§3) in place of the input's "context map" framing? *Recommendation: yes (DA-1).* **Ruled 2026-12-14: adopted** (see the status annotation; to be recorded by PDGE).
2. The permanent technical maintainer of the shared harness: **to be confirmed** (Z-3; D-603 (1)). *No recommendation; no role is invented.*
3. G-A1: is a reverse-direction test required? *Recommendation: yes. It is small, and it turns a stated rule into a checked one.* **Ruled 2026-12-14: yes, add it** (specified in §5a; to be recorded by PDGE and planned by Session A).

## 7 · Review requirement
- **Artefacts:** this document and its INPUT file (with hashes); Protocol Rev 4; the plans for 452 (Rev 1.1), 455 (Rev 3.1) and 456 (Rev 1.0); D-598 … D-606; `docs/publicdigit/roles/pd-architect.md`; `docs/publicdigit/architecture/context-map.md`.
- **Challenge points:**
  1. Is each disagreement DA-1 … DA-7 justified by the cited evidence, and is anything agreed silently dropped?
  2. Does §3 introduce any new authority, owner or context?
  3. Is §3.4 exactly D-605?
  4. Is the AC-19 gap (G-A1) real?
  5. Does anything here overstate what exists (the harness is planned, not built)?
- **Route:** RV-20261214-07 Amendment 1 (D-607) added question 19 and pinned Rev 1.0's hash. **Rev 1.1 changes that hash**, so whether the commission is re-pinned is for PDGE and the Principal.

This document accepts, approves and authorises nothing.

## Appendix A · The acceptance checks (written before this document; run from the repository root)
Usage: `python3 -I check_ega.py <this file>`. They judge the body above, not this appendix.

```python
"""Acceptance checks for the Engineering Governance Automation architecture (PD-Architect). Written BEFORE the document."""
import re, sys
p = sys.argv[1]
try: full = open(p).read()
except FileNotFoundError: print("FAIL: document does not exist"); sys.exit(1)
s = full.split("## Appendix A")[0]
fails = []
def need(c, m):
    if not c: fails.append(m)
need("DRAFT" in s and "authorises nothing" in s, "A1 status and no-authority statement")
# Disagreements come first, before the adopted architecture
i_dis = s.find("## 1 · Disagreements"); i_arch = s.find("## 3 · The architecture")
need(i_dis != -1 and i_arch != -1 and i_dis < i_arch, "A2 disagreements must precede the adopted architecture")
for d in ["DA-1","DA-2","DA-3","DA-4","DA-5","DA-6","DA-7"]:
    need(re.search(rf"^\| {d} \|", s, re.M), f"A2 disagreement row {d} missing")
# Not a fourteenth context; not a DDD context map of new contexts
need("not a fourteenth" in s and "13" in s, "A3 not a fourteenth bounded context")
need("context-map.md" in s and "not added" in s, "A3 product context map left untouched")
# Authority: Principal decides; PD-Architect advises; automation decides nothing
need("D-600" in s, "A4 D-600 cited")
need(re.search(r"PD-Architect[^\n]*(recommend|options)", s) and "decides" in s, "A4 PD-Architect advises, Principal decides")
# Record writers per D-605: start records by the working role, blocker records by PDGE, automation never writes them
need("D-605" in s and "start record" in s and "blocker record" in s, "A5 D-605 records")
need(re.search(r"never writes[^\n]*(start|blocker)", s), "A5 automation never writes start or blocker records")
# Deliberate apply (D-603 (2)), warning-only (D-599), per-slice + --no-ff (D-605)
need("D-603 (2)" in s and "check-only" in s, "A6 check-only hooks and deliberate apply")
need("warning-only" in s or "warning only" in s, "A6 warning-only policy")
need("--no-ff" in s and "per slice" in s, "A6 per-slice transitions and merge contract")
# Three separate work items, separate authorisations; lanes stated
for w in ["PBDIGIT-452","PBDIGIT-455","PBDIGIT-456"]: need(w in s, f"A7 {w} missing")
need("separate" in s and "Build Authorisation" in s, "A7 separate authorisations")
need("D-606" in s, "A7 PHP 8.5 decision cited for 452")
need("engineering-observations" in s, "A7 456's owning lane stated")
need("20261208-0959" in s, "A7 existing harness plan consulted (no parallel)")
# Hexagonal: both directions; ports/adapters; no product DB
need("both directions" in s and "AC-19" in s, "A8 dependency rule in both directions, gap vs AC-19 named")
need("RecordsRepository" in s, "A8 existing port cited")
# Diagrams: own Mermaid, labelled; input not reconstructed
need(s.count("```mermaid") >= 2, "A9 two Mermaid diagrams")
need("not reconstructed" in s, "A9 input diagrams not reconstructed")
# Open questions with owner; review requirement
need("to be confirmed" in s and "Z-3" in s, "A10 maintainer stays open")
need("## 7 · Review requirement" in s, "A10 review requirement")
need("## Appendix A" in full and "```python" in full, "A11 checks carried in the document")
print("\n".join("FAIL: "+f for f in fails) if fails else "PASS: all checks"); sys.exit(1 if fails else 0)
```
