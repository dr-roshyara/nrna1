# Project Change and State Synchronisation Protocol (DRAFT, Revision 2)

**Status: DRAFT, NOT IN FORCE.** Revision 2, drafted by PDGE on 2026-12-14 under D-602. It incorporates PD-Architect's boundary findings B-1 … B-6 (`docs/publicdigit/reviews/2026-12-14-D599-pd-architect-protocol-boundary-review.md`, `0a36f7e0e`).
- This draft authorises no implementation, no hook change, no CI change and no permission change.
- It takes effect only through a governance act the Principal issues after the independent review (RV-20261214-07, to be revised).
- **Drafted by PDGE (Rule A), so it is not independent:** PDGE coordinates the records this protocol governs.
- **The governing principle (D-600):** *"Automation may maintain the truth of the project records, but it must never become the authority that decides what the project should do."*

## Revision history
- **Revision 1:** commit `3959f2f29`, `docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT.md`, sha256 `311aed36…454b`. **Preserved unchanged.**
  - D-599: the Principal found it a good foundation but not ready for approval.
  - D-600: the governing principle.
  - D-601: PBDIGIT-456 split off; the records role alone commits session-end updates.
- **Revision 2 (this document):** incorporates B-1 … B-6 (D-602). *Correction after commit `d0e91eab9`:* E-6 and X-1 restated (the sweeping happened in August 2026, not today), on Session A's finding in the PBDIGIT-456 plan (`aa1a7d7e8`). The changes are listed in the disposition table, §1b. Sections not named there are carried from Revision 1 unchanged in substance.

---

## 0 · Plan (written before the work)

1. **Analyse the boundary review** as a DDD architect and full-stack engineer, against the repository. Write any disagreement first (§1a).
2. **Test first:**
   - (a) **Evidence before rules.** The new evidence item, E-10, tests the real classifier with the proposed status qualifiers **before** the transition rules rely on them.
   - (b) **Acceptance checks before the document.** A check script, `check_rev2.py` in the PDGE session scratchpad, was written and run RED before this revision existed, then run GREEN. It runs all the Revision 1 checks and adds checks for each of B-1 … B-6. It also confirms that Revision 1 is unchanged.
3. **Revise** for the parts PDGE agrees with (§3).
4. **Route** per D-602 (2): Session A revises the plan → PD-Architect confirms → PD-Reviewer (R3) → the Principal.
5. **Out of scope:** changing any script, hook, workflow, story or permission.

## 1 · Analysis: agreement and disagreement

### 1a · On the boundary review (Revision 2)
**PDGE agrees with all six findings in substance.** B-1, B-2 and B-4 close the three places where automation could have become an authority (D-600).

**PDGE adds three qualifications. None rejects a finding.**

| # | Finding says | PDGE's qualification | What §3 does |
|---|---|---|---|
| Y-1 | B-3: "name the owner" of the records scripts and of the shared hook configuration | **PDGE cannot name owners;** that assigns responsibility, which is the Principal's to decide. | §3.7 **proposes** the two owners and refers them to the Principal (§6 question 1). |
| Y-2 | B-3: make EV-10 check-only everywhere until a session can prove its role | Agreed. **But this changes what "automatic" means for D-598 and D-601:** the *apply* step becomes an explicit command run by the records role, not a side effect of every session ending. The computation is still automatic; the trigger is deliberate. That is the safe reading of D-601 (2), but the Principal should confirm it. | EV-10 is check-only in every session; a new event EV-11 is the explicit apply step (§6 question 2). |
| Y-3 | B-2: stage qualifiers on AUTHORISED and DONE | Agreed for AUTHORISED, IN PROGRESS and BLOCKED. **Not on DONE:** evidence E-10 shows the classifier counts `DONE (design)` as *done*, so it would vanish from the to-do list while nothing is built. | **DONE never carries a qualifier.** A stage acceptance is recorded as `IN PROGRESS (design accepted)` and similar; DONE means the whole story is accepted. |

### 1 · Analysis (Revision 1, carried): the original proposal
**PDGE agreed with the core:**
- one process;
- owners write content;
- statuses only from evidence, and a commit never makes a story DONE;
- TODO fully generated;
- judgement text proposed, not invented;
- the Principal asked only when authority is needed;
- idempotent and auditable;
- one solution with PBDIGIT-455.

**It disagreed on six points:**

| # | The proposal said | PDGE's disagreement | Evidence | What §3 does instead |
|---|---|---|---|---|
| X-1 | record evidence automatically when a commit completes | writing after a commit leaves tracked files for the next session's commit to sweep in (a standing hazard; it happened in August, E-6) | E-5, E-6 | **the automation never writes a tracked file after a commit**; commit evidence is derived by reading git |
| X-2 | automation determines when a business rule or scope change needs the Principal | a script cannot judge business meaning | E-8 | stop conditions split into M (machine-detectable) and J (judgement, routed by PDGE) |
| X-3 | automation drafts stories from findings | content belongs to the discovering role | — | the role supplies an entry; automation fills the template and checks presence and form |
| X-4 | a central coordinator component | properties agreed, a new component not designed by PDGE | E-1, E-2, E-3 | the properties become requirements on the PBDIGIT-455 plan |
| X-5 | commits are a checked checkpoint | no such checkpoint exists today | E-4 | the commit-time check is advisory; CI is the backstop; blocking is a Principal decision |
| X-6 | automation updates the approved roadmap | order is the Principal's | — | order changes only through an effect of a recorded decision (strengthened by B-1) |

### 1b · Disposition of the boundary findings

| Finding | Severity | Disposition | Where |
|---|---|---|---|
| B-1 | MAJOR | **Adopted.** The order is decided only in the register. The roadmap and path record it, and change only through an effect line. The generator copies the recorded order and fills in only status, blockers and next actor. A story's path position is set only by an effect line. Rows that are not stories are kept inside their own markers. | §3.1 (2), §3.4a |
| B-2 | MAJOR | **Adopted with Y-3.** A full transition table T-1 … T-14; a qualifier vocabulary; untabled transitions refused (new condition G-12). | §3.4b |
| B-3 | MODERATE | **Adopted with Y-1 and Y-2.** Two owners proposed; changes to the shared configuration cleared with the Principal; EV-10 check-only; the explicit apply step EV-11; an architecture fitness rule. | §3.5, §3.7 |
| B-4 | MODERATE (mandatory before independent review, D-602) | **Adopted.** Every effect line sits in the same register row as the verbatim provenance. An effect not evident from those words is a J condition (G-13). The R3 review samples effect lines. | §3.3a, §3.6 |
| B-5 | MODERATE | **Adopted.** G-1, G-2 and G-3 and EV-1 and EV-2 are reworded as presence-and-form checks; adequacy is judgement. G-2 is limited to Build Authorisation allowlists. | §3.5, §3.6 |
| B-6 | MINOR | **Adopted.** Every generated next actor is labelled a recommendation, not an assignment. | §3.4 |

## 2 · Evidence

**E-1 … E-9 were recorded at `ba5ca1d53` and are carried unchanged from Revision 1.** PD-Architect confirmed E-7 independently.

| # | Claim | Source and command | Observed result |
|---|---|---|---|
| E-1 | The backlog library classifies stories by their first status line | `.claude/scripts/lib/publicdigit-backlog.php` | it works; 48 stories were invisible before normalisation, 2 remain; the format defect is not fixed (PBDIGIT-455 AC-1) |
| E-2 | The TODO generator reports failures visibly | `.claude/scripts/publicdigit-todo-sync.sh` | non-zero exit → message and exit 1; conforms to D-303 (1) |
| E-3 | The status sync swallows failures | `.claude/scripts/development-status-sync.sh` | `2>/dev/null \|\| true; exit 0`; violates D-303 (1) |
| E-4 | There is no commit checkpoint today | `.husky/pre-commit` | lint only, `\|\| true`, `exit 0`; never fails; `--no-verify` documented |
| E-5 | A hook writes a tracked file after every commit | `.husky/post-commit` → `test-presence-observer.php` | appends to the tracked `engineering/verification/observations/test-presence.jsonl` (now PBDIGIT-456, D-601 (1)) |
| E-6 | That file is swept into unrelated commits | `git log -- …/test-presence.jsonl`; `git diff --numstat` | **Corrected 2026-12-14 (Session A's finding, verified by PDGE):** the sweeping commits `b66953842` and `08dd819f9` date from **2026-08-04, and there are none since.** Revision 1's "active today" over-claimed. **What is live today:** the file stays permanently modified (2,702 uncommitted lines), so every broad commit would sweep it in, and no tree is ever clean. That is a standing D-586 **hazard**, not a recurring breach |
| E-7 | Session-end hooks run in every session | `.claude/settings.json` `hooks.Stop` | four Stop hooks in every lane (confirmed by PD-Architect) |
| E-8 | Decisions are prose | the register §11 | no machine-readable effect exists yet |
| E-9 | PDGE's current surface | the Stage 3b act, Amendments 1–2 | one plan file (used); explicit-path commits; never push |
| E-10 | **New (Revision 2, run before the rules):** how the real classifier treats stage qualifiers | `publicdigit_backlog_class()` from `.claude/scripts/lib/publicdigit-backlog.php`, run with eight sample status lines (2026-12-14) | `AUTHORISED (design)`, `AUTHORISED (build)`, `IN PROGRESS (design accepted)`, `IN PROGRESS (build accepted, not merged)` and `BLOCKED (plan)` → **open**. `DONE · accepted`, `CLOSED · superseded` → **done**. **`DONE (design)` → done**, so a qualified DONE would hide unbuilt work (Y-3). |

## 3 · The protocol

### 3.1 Principles
1. **People and agents do the work. Automation records evidence, keeps the records consistent and asks when authority is needed (D-600).**
2. **One authority per kind of fact (B-1):**
   - **The order is decided only in the register**, by the Principal's recorded decisions (D-423 and later).
   - **Decisions:** the register.
   - **Work items:** the backlog.
   - **Recorded order:** the roadmap and the path, which record the register's order and change only through a decision's effect line.
   - **Code and evidence:** git and CI.
   - Development Status and TODO are **views**: generated, apart from judgement text and the non-story rows (§3.4a).
3. **Status changes only along the transition table (§3.4b)**, from the evidence named there. **A commit alone never changes a story to DONE**, or to any status.
4. **The automation never writes a tracked file after a commit** (X-1), and never stages or commits (D-586).
5. **Failures are visible, never swallowed** (D-303 (1)). Warning only at first (D-599 (2) 8).
6. **Three separate kinds of act:** automatic execution · human approval · independent verification.
7. **Architecture fitness (B-3, PD-Architect's answer 6):**
   - The records tooling lives outside all 13 product contexts. It **never reads product code** (`app/`) or product databases, and product code never depends on it.
   - It is idempotent, auditable and testable with fakes.
   - An architecture check enforcing this is required in the PBDIGIT-455 plan.

### 3.2 Q1 Who writes stories?
*Carried from Revision 1, with B-5 applied.*

| Kind of story | Content written by | Automation | Validation |
|---|---|---|---|
| Domain or design gap | **PD-Architect** | fills the template from the role's entry; checks that every field is **present and well-formed** (each D-593 answer present; each cited D-number exists) | PDGE: completeness, traceability, dependencies. **The adequacy of the answers is judgement** |
| Technical or implementation gap | **PD-Implementation-Engineer** | same | PDGE |
| Review finding needing work | **PD-Reviewer** reports it and writes nothing; the Principal, or PDGE on instruction, opens the story, quoting the report | same | PDGE |
| Governance or records gap | **PDGE** | same | PD-Reviewer, on commission |

**A story enters as PROPOSED.** Its path position is empty until a decision's effect sets it (B-1).

### 3.3 Q2 Who commits, and at which checkpoints?
*Carried from Revision 1.*
- **Commit-capable roles:** PD-Architect and PD-Implementation-Engineer within their authorised scopes; PDGE only within its governance act. **PD-Reviewer never commits.**
- **Every commit:**
  - stages explicit paths only (D-586);
  - the author inspects the staged diff;
  - carries its work-item ID in the subject.
- **If a commit cannot be made safely, the role stops and asks the Principal for a handoff.**
- **No new commit permission** is created by this protocol (D-599 (6)).

### 3.3a Decision-effect integrity (B-4)
1. **An effect line sits in the same register row as the decision's verbatim provenance** (the Principal's own words). An effect line anywhere else is refused (G-4).
2. **PDGE writes the effect only when it is evident from those words.** For example, "planning authorised now" → `AUTHORISED (plan)`.
   - If the effect is **not evident from** the verbatim provenance, or needs interpretation, PDGE does not write it. It returns the question to the Principal (G-13, J).
3. **When PDGE records an effect on PDGE's own governance work**, the row says so. This is the R-a risk of Stage 3c §9.
4. **The independent R3 review samples effect lines against their verbatim provenance** (a requirement on RV-20261214-07).
5. **A correction** to an effect line is made by a new decision row citing the corrected one. A recorded row is never rewritten.

### 3.4 Q3 Who updates Development Status? Q4 When? Q5 Who generates TODO, and when?
- **Development Status:** the facts are generated: commits, counts, review outcomes, blockers. Judgement text is written by PDGE as a **proposed** sentence until confirmed.
- **TODO:** fully generated; nobody edits it; it never omits an unreadable story silently.
- **Next actor (B-6):** every generated "next step and actor" is labelled ***recommended next actor: a recommendation, not an assignment*** (the Session Completion protocol). Only the Principal or a governance act assigns work.
- **When:**
  - the check runs in every session at session end;
  - the generation and apply run when the records role runs the explicit step EV-11 (Y-2);
  - CI runs the same checks.

### 3.4a The delivery path: recorded order, generated facts (B-1)
- **The path's order** is the register's order, recorded in the roadmap and in the path.
  - Each row's position changes only through a decision's effect line naming that row, e.g. `Effect: path 1.7 → PBDIGIT-454, after 1.6`.
  - **A story's path position is set only by an effect line**, never by the story's author.
- **The generator copies the recorded order** and fills in only status, blockers and the recommended next actor from each story. It never sorts, ranks or reorders.
- **Rows that are not stories** (re-reviews, rulings) **stay hand-maintained** inside their own markers (`AUTO-PATH-STEPS:BEGIN/END`, distinct from the generated story rows). PDGE changes them only from a recorded event: a filed review, or a recorded ruling.
- **A story that no decision has placed** is listed separately as *"not placed on the path"*. It is never given a position by default.

### 3.4b Status transitions (B-2)
**Statuses:** PROPOSED · AUTHORISED · IN PROGRESS · BLOCKED · DONE · CLOSED.

**Qualifiers:** `design` · `plan` · `build` · `design accepted` · `plan accepted` · `build accepted` · `merged`. They appear in parentheses after AUTHORISED, IN PROGRESS or BLOCKED.

**DONE never carries a qualifier** (E-10, Y-3). DONE means the whole story is accepted by the Principal and, where code is involved, merged. Stage acceptances use `IN PROGRESS (… accepted)`.

**A transition not in the table is refused** and reported (G-12, M).

| # | From → to | Triggering evidence | Record that carries it | Who writes that record |
|---|---|---|---|---|
| T-1 | (none) → PROPOSED | a role's complete story entry | the backlog file | the authoring role (§3.2) |
| T-2 | PROPOSED → AUTHORISED (design \| plan) | the Principal's decision authorising design or planning | a register row with an effect line (§3.3a) | PDGE |
| T-3 | AUTHORISED (design) → IN PROGRESS (design) | the design document's first commit naming the story | git (derived; nothing written) | the designing role commits; the automation derives |
| T-4 | IN PROGRESS (design) → IN PROGRESS (design accepted) | the Principal's recorded acceptance of the design | a register row with an effect line | PDGE |
| T-5 | IN PROGRESS (design accepted) or PROPOSED → AUTHORISED (plan) | the Principal's decision authorising planning | a register row with an effect line | PDGE |
| T-6 | AUTHORISED (plan) → IN PROGRESS (plan) | the plan's first commit naming the story | git (derived) | the planning role commits; the automation derives |
| T-7 | IN PROGRESS (plan) → IN PROGRESS (plan accepted) | the Principal's recorded acceptance of the plan | a register row with an effect line | PDGE |
| T-8 | IN PROGRESS (plan accepted) → AUTHORISED (build) | a Build Authorisation (D-579) naming the slice, base commit and allowlist | a register row with an effect line | PDGE |
| T-9 | AUTHORISED (build) → IN PROGRESS (build) | the first commit naming the story inside the allowlist | git (derived) | the implementing role commits; the automation derives |
| T-10 | IN PROGRESS (build) → IN PROGRESS (build accepted) | the Principal's recorded acceptance of the slice (after review) | a register row with an effect line | PDGE |
| T-11 | IN PROGRESS (build accepted) → IN PROGRESS (merged) | the merge recorded in git, made by the Principal or on the Principal's authority | git (derived) | the Principal or the authorised role; the automation derives |
| T-12 | IN PROGRESS (… accepted \| merged) → DONE | the Principal's recorded acceptance that the **whole story** is complete | a register row with an effect line | PDGE |
| T-13 | any open status → BLOCKED (stage) | a recorded blocker: a decision, or a review outcome naming the dependency | a register row with an effect line citing the blocker | PDGE |
| T-14 | BLOCKED (stage) → the status before it | a recorded event removing the blocker | a register row with an effect line | PDGE |
| T-15 | any open status → CLOSED | the Principal's decision to supersede, withdraw or mark as duplicate, citing the reason | a register row with an effect line | PDGE |

**Notes:**
- A review outcome alone (for example REVISE AND RESUBMIT) changes no status. It enters only through a decision row (T-13 if it blocks).
- **Derived transitions** (T-3, T-6, T-9, T-11) are computed from git when the views are generated. Nothing is written after a commit (X-1).

### 3.5 Events

| # | Event | Actor | Automation (rule-permitted) | Stops and asks when |
|---|---|---|---|---|
| EV-1 | Work begins on a story | the owning role | checks that the story's status is AUTHORISED for that stage, and that the Build Authorisation's fields (base commit, allowlist) are **present and well-formed**. Their adequacy is judgement | G-1, G-2 |
| EV-2 | A role writes a new story entry | the authoring role (§3.2) | fills the template; checks the fields are present and well-formed; enters it as PROPOSED (T-1) | G-3 |
| EV-3 | A decision is recorded with an effect line | PDGE, under §3.3a | none until EV-11; at the next check, effects not yet applied are reported | G-4, G-5, G-6, G-13 |
| EV-4 | A commit is made | the commit-capable role | **check only:** warns on a missing work-item ID and on staged paths outside a Build Authorisation allowlist. **Writes nothing after the commit** | G-2, G-7, G-10 |
| EV-5 | CI runs | CI | the same checks, read-only; reports | G-10 |
| EV-6 | A review report is filed | the Principal starts the review; it is filed from the original | none: a review outcome changes no status except through a decision row | G-8 |
| EV-7 | The Principal accepts a design, a plan, a slice or a whole story | the Principal; PDGE records it with an effect line | applied at EV-11 along T-4, T-7, T-10 or T-12 | G-12, G-13 |
| EV-8 | A dependency changes | the role that finds it reports; PDGE records it | applied at EV-11 along T-13 or T-14 | G-9 |
| EV-9 | A decision changes delivery order or scope | the Principal; PDGE records it with an effect on the path row | applied at EV-11; the path's order changes only here (B-1) | G-9, G-13 |
| EV-10 | Session end, in **every** session | all (E-7) | **check-only in every session** (B-3, Y-2): reports staleness, effects not yet applied, untabled transitions and unreadable stories. **Writes nothing** | G-7 |
| EV-11 | **The records role runs the apply step explicitly** | the records role (today PDGE, D-601 (2)) | applies recorded effects to status lines and path rows; derives T-3, T-6, T-9 and T-11 from git; regenerates the path and TODO; reports what changed. The role then commits by explicit path | G-4 … G-7, G-12, G-13 |

### 3.6 Q6 When must automation stop and ask?
**M** = machine-detectable: the automation stops and reports with the evidence.
**J** = judgement: the working role notices it, and PDGE turns it into a decision request with evidence, options, consequences and a recommendation.

| # | Condition | M/J | Who is asked |
|---|---|---|---|
| G-1 | Work starts on a story whose status is not AUTHORISED for that stage | M | the Principal, through PDGE |
| G-2 | A change touches a path outside a **Build Authorisation's** allowlist (no role-level allowlist exists; B-5) | M | the Principal |
| G-3 | A new story entry lacks a field, a D-593 answer is absent, or a cited decision does not exist (presence and form only; adequacy is judgement) | M | the authoring role; PDGE |
| G-4 | An effect line is malformed, names a missing story or row, sets a status or qualifier not in the vocabulary, or sits outside a row with verbatim provenance | M | PDGE |
| G-5 | Two effects on the same story or row conflict, or a status disagrees with its latest effect | M | PDGE; the Principal if the decisions conflict |
| G-6 | An effect would change a story's text beyond its status line, or a path row beyond its position (the automation refuses it) | M | the Principal |
| G-7 | A file to be written or committed has uncommitted changes from another session | M | the role; the Principal for a handoff |
| G-8 | A review report is not from the reviewer's original, or its hash does not match | M | the Principal |
| G-9 | A new business rule; a change of scope, priority or delivery order; a risk acceptance or exception; a change to an approved architecture or contract; unclear authority | J | the Principal, through PDGE |
| G-10 | A check fails at commit or in CI | M | the committing role; blocking is decided separately (warning only first) |
| G-11 | An action outside the acting role's permissions that no Build Authorisation allowlist covers | J | the Principal |
| G-12 | **(New, B-2)** A status change not in the transition table §3.4b | M | PDGE; the Principal if a new transition is needed |
| G-13 | **(New, B-4)** An effect that is not evident from the verbatim provenance in its row, or that needs interpretation | J | the Principal |

**Routine upkeep is never put to the Principal:** applying a recorded effect, deriving a git fact, regenerating a view, or reporting a warning.

### 3.7 Ownership of the harness (B-3, proposed under Y-1)
- **Owner of the PublicDigit records scripts** (`.claude/scripts/lib/publicdigit-backlog.php`, `publicdigit-todo-sync.*`, `development-status-sync.*`, and the planned `publicdigit-records-sync.*`):
  - **proposed: PD-Implementation-Engineer** for code;
  - PDGE as the records role for their rules (this protocol).
- **Owner of the shared hook configuration** (`.claude/settings.json` hooks, `.husky/*`, CI workflows):
  - **proposed: the Principal, as owner.** These files serve every lane, KnowledgeOS included, so any change is cleared with the Principal before planning, and the other lanes are informed.
  - The EKS harness plan (`docs/plans/20261208-0959-project-and-common-harness-architecture-plan.md`) is consulted, not overridden.
- **Until a session can prove its role, no hook applies effects** (EV-10). The apply step is EV-11, run deliberately.

## 4 · Reconciliation with existing work (one solution, not two)
- **PBDIGIT-455 and its plan implement this protocol.** Under D-602 (2), the revised plan addresses:
  - the event and status model (§3.4b, §3.5);
  - effect-line provenance (§3.3a);
  - shared-working-tree safety (X-1, EV-10, G-7);
  - ownership (§3.7);
  - test requirements, including negative tests for every G condition, E-10 as a regression, and the architecture fitness rule.
- **PBDIGIT-456** (the post-commit hook) stays separate (D-599 (3), D-601 (1)).
- **Stage 3c Revision 2** is not edited during RV-20261214-04. After that report, PDGE reconciles it. This protocol is intended to replace Stage 3c's story template and its "PDGE maintains the status line" provision (D-599 (4)).
- **RV-20261214-07** is revised once Session A's plan and PD-Architect's confirmation are in. It must sample effect lines against their provenance (§3.3a (4)).

## 5 · Routing (D-602 (2))
1. **Session A:** revises the PBDIGIT-455 plan (planning only).
2. **PD-Architect:** confirms the corrections in this revision and the plan (read-only).
3. **PD-Reviewer:** the independent R3 review of the revised protocol and plan together (RV-20261214-07, revised).
4. **The Principal:** approves the protocol by a governance act, accepts the risks, and authorises slices (D-579).

## 6 · Decisions for the Principal
1. **Ownership (Y-1):**
   - the records scripts: PD-Implementation-Engineer for code, PDGE for the rules;
   - the shared hook configuration: the Principal, with changes cleared before planning.

   Confirm or change.
2. **The apply step (Y-2):** confirm that session-end hooks only check, and that updates are applied when the records role runs the apply step deliberately. This is how D-601 (2) is read until sessions can prove their role.
3. **The qualifier rule (Y-3):** confirm that DONE means the whole story is accepted, and that stage acceptances show as "in progress (… accepted)".

*(Revision 1's questions 1–5 are settled: D-599 and D-601.)*

**Traceability:** D-303 (1), D-423, D-579, D-581, D-585, D-586, D-593, D-598, D-599, D-600, D-601, D-602. The boundary review `0a36f7e0e`; Revision 1 `3959f2f29`; PBDIGIT-455, plan `bcdb10bab`; PBDIGIT-456; Stage 3c Rev 2 `a327c3092` (RV-20261214-04).
