# Project Change and State Synchronisation Protocol (DRAFT, Revision 1)

**Status: DRAFT, NOT IN FORCE.** Drafted by PDGE on 2026-12-14, on the Principal's instruction to analyse the principal reviewer's proposal "one governed, automated project-state management process" and to follow it where PDGE agrees.

- This draft authorises no implementation, no hook change, no CI change and no permission change.
- It takes effect only through a governance act the Principal issues after independent review.
- **Drafted by PDGE (Rule A), so it is not independent:** PDGE coordinates the records this protocol governs.

---

## 0 · Plan (written before the work)

1. **Analyse the proposal** as a DDD architect and full-stack engineer, against the repository, not from memory. Write the disagreements first (§1).
2. **Test first.** For a governance artefact, test-first means two things:
   - (a) **evidence before rules.** Every claim this protocol makes about today's hooks and scripts is checked against the real files, with the command and the observed result (§2). A rule may rely only on a recorded result.
   - (b) **acceptance checks before the document.** A check script was written and run RED before this draft existed, then run GREEN against it: `check_protocol.py`, kept in the PDGE session scratchpad. It checks:
     - the sections exist;
     - the six questions are answered;
     - every evidence item gives its claim, source and result, and is cited;
     - every event row is complete;
     - every stop condition is classed machine-detectable or judgement;
     - the two safety rules are present;
     - every decision cited exists in the register.
3. **Write the protocol** for the parts PDGE agrees with (§3).
4. **Reconcile** with the existing work (§4): PBDIGIT-455 and its plan, the Stage 3c Revision 2 proposal, and the draft review RV-20261214-07. **No parallel solution** (ES-005.4).
5. **Route it** (§5): PD-Architect checks the boundaries, Session A assesses the implementation, PD-Reviewer reviews it independently, and the Principal decides.
6. **Out of scope:** changing any script, hook, workflow, story or permission. Implementation is PBDIGIT-455's, under D-598 and a Build Authorisation (D-579).

## 1 · Analysis: agreement and disagreement

**PDGE agrees with the core of the proposal.**
- One process instead of five manual duties.
- The role that owns the work writes its content.
- Statuses change only from verified events, and **a commit never makes a story DONE.**
- `TODO.md` is fully generated and never drops a story silently.
- Judgement sentences in Development Status are proposed, never invented.
- Automation asks the Principal only when authority or judgement is needed, never for routine upkeep.
- Updates are idempotent and auditable.
- Reconcile with PBDIGIT-455; one review covers both protocol and plan; PDGE goes first.

**PDGE disagrees on six points. Only the agreed parts are carried into §3.**

| # | The proposal says | PDGE's disagreement | Evidence | What §3 does instead |
|---|---|---|---|---|
| X-1 | "Commit completes: record commit ID, work-item ID, test evidence and changed paths **automatically**." | Writing records *after* a commit leaves tracked files modified in a working tree that several sessions share. The next session's commit then sweeps them in. **This already happens today** with the commit-observation hook. | E-5, E-6 | **The automation never writes a tracked file after a commit.** Commit evidence is *derived* by reading git: the work-item ID in the subject (existing rule) and the changed paths. Nothing is written. |
| X-2 | "Automation **determines** whether creating a work item is within an existing instruction"; the gate detects "a new business rule", "a change of scope", "conflicting decisions". | A script cannot tell whether a sentence is a new business rule or a change of scope; that is judgement. Pretending otherwise would let a script quietly decide what needs the Principal. | the register is prose (E-8) | **The stop conditions are split** (§3.6): **M**, machine-detectable, which the automation stops on and reports; **J**, judgement, which the working role detects and PDGE routes to the Principal. The automation never classifies business meaning. |
| X-3 | "Finding detected → **automation creates a story draft** containing the finding, evidence, owner, path position, next actor…" | Automation cannot detect a finding or write its substance. | — | **The discovering role supplies a structured entry; automation only fills the template** and validates it (fields present, the four D-593 questions answered, the ID free). The content and the author stay the role's. |
| X-4 | "A central, event-driven **Project State Coordinator** … with ports for Git, CI, decision registers and document stores." | Agreed as **properties**: one entry point, idempotent, auditable, recoverable, testable with fakes. Not agreed as a **new component** designed now. The methodology is frozen; ES-005.4 says extend, never copy. Three working parts already exist: the backlog library, the TODO generator and the status sync. PBDIGIT-455's plan already extends them. | E-1, E-2, E-3 | The properties become **requirements on the PBDIGIT-455 plan** (§4). Whether they need a coordinator module is **Session A's assessment and PD-Architect's boundary check**, not PDGE's design. |
| X-5 | "Commit is a checkpoint; **checks pass → commit is permitted**." | Today there is no such checkpoint. The pre-commit hook swallows its own failures and always succeeds, and any commit can skip hooks (`--no-verify`). A protocol that assumes a checkpoint would claim a safety that does not exist. | E-4 | The protocol states the gap. **The commit-time check is advisory; CI is the backstop** (EV-4, EV-5). Making hooks blocking is a separate Principal decision (G-10). |
| X-6 | "Decision changes delivery sequence → update **approved roadmap**" (automatically). | Order and scope on the roadmap are Principal decisions (D-423, D-593). Automation may regenerate *views* of the roadmap. It may not rewrite the roadmap's order. | — | **The roadmap order is changed only by an effect of a recorded decision**, applied by the same mechanism as story statuses (EV-9). Otherwise automation only warns about staleness. |

**One correction to the proposal's wording.** "Update Development Status: automation, coordinated by PDGE" is right for facts. Under D-598 (4) PDGE no longer updates stories by hand. PDGE's remaining manual step is to **record each decision with its effect line** (D-598 (1)). That is the single point where human judgement enters the records.

## 2 · Evidence (recorded before the rules; 2026-12-14, at commit `ba5ca1d53`)

| # | Claim | Source and command | Observed result |
|---|---|---|---|
| E-1 | The backlog library exists and classifies stories by their first status line | `.claude/scripts/lib/publicdigit-backlog.php`; a classifier run over all stories | it works. **Before the 2026-12-14 normalisation, 48 stories were classed "other" and missing from TODO**; after it, 2 remain (PBDIGIT-31, 63). The format defect itself is not fixed (PBDIGIT-455 AC-1) |
| E-2 | The TODO generator reports failures visibly | `.claude/scripts/publicdigit-todo-sync.sh` | on a non-zero exit it prints the failure and exits 1 (visible, non-blocking). **Conforms to D-303 (1)** |
| E-3 | The status sync swallows failures | `.claude/scripts/development-status-sync.sh` | `php … 2>/dev/null \|\| true; exit 0`: **every failure is hidden. Violates D-303 (1)** (PBDIGIT-455 slice 455-1) |
| E-4 | There is no commit checkpoint today | `.husky/pre-commit` | runs only the design-system lint, as `npx lint-staged … 2>/dev/null \|\| true`, then `exit 0`. **It never fails.** Its header documents `git commit --no-verify` as a bypass |
| E-5 | A hook writes a tracked file after every commit | `.husky/post-commit` → `scripts/observations/git-hooks/post-commit` → `test-presence-observer.php` | appends a line to `engineering/verification/observations/test-presence.jsonl`, which is **tracked** (`git ls-files`). Right now it shows as modified in the working tree |
| E-6 | That file is swept into unrelated commits | `git log -- engineering/verification/observations/test-presence.jsonl` | it appears in commits about other subjects, e.g. `b66953842` (a KnowledgeOS document commit) and `08dd819f9`. **This is the D-586 hazard, active today.** |
| E-7 | The session-end hooks run in every session, whatever its role | `.claude/settings.json` `hooks.Stop` | four Stop hooks, including both syncs, run for PDGE, PD-Architect, PD-Reviewer, Session A and the KnowledgeOS lanes alike |
| E-8 | Decisions are prose; nothing machine-readable says what a decision changes | the register §11 | rows are free text; a legacy `Effect:` cell exists but names no story (PBDIGIT-455 plan §4 (2)) |
| E-9 | PDGE may today create only one plan file and commit only its own surface | `docs/publicdigit/governance/2026-12-13-role-activation-act-PDGE-stage3b.md`, Amendments 1–2 | one plan file (already used: the role-correction plan); explicit-path commits; never push |

**Finding outside this protocol's scope (E-5, E-6).** The commit-observation hook writes a tracked file after every commit, and other sessions' commits sweep it in. This is a live, standing breach of D-586, independent of PBDIGIT-455.
- PDGE does not open stories by hand (D-598 (4)), and the hook belongs to the engineering harness.
- So **PDGE refers it to the Principal** (G-11 decision 1) and proposes a story owned by Session A: stop writing a tracked file from a hook, or untrack the file.

## 3 · The protocol (the parts PDGE agrees with)

### 3.1 Principles
1. **People and agents do the work. Automation records evidence, keeps the records consistent and asks when authority is needed.** Nobody updates five files from memory.
2. **One source per fact:**
   - decisions: the register;
   - work items: the backlog;
   - order: the roadmap;
   - code and evidence: git and CI.

   Development Status and TODO are **views**, generated except for the hand-written judgement text.
3. **Status changes only from evidence:**
   - a recorded decision's effect;
   - a recorded review outcome;
   - a recorded acceptance.

   **A commit alone never changes a story to DONE**, or to any status.
4. **The automation never writes a tracked file after a commit** (X-1), and never stages or commits (D-586). What it writes at session end is committed by the role that holds the authority, by explicit path.
5. **Failures are visible, never swallowed** (D-303 (1)). Hooks warn; they do not block until the Principal decides otherwise (G-10).
6. **Three separate kinds of act**, never merged:
   - automatic execution (rule-permitted upkeep);
   - human approval (the Principal);
   - independent verification (PD-Reviewer).

### 3.2 Q1 Who writes stories?

| Kind of story | Content written by | Automation | Validation |
|---|---|---|---|
| Domain or design gap | **PD-Architect** | fills the template from the role's structured entry (X-3) and checks the fields and the four D-593 questions | PDGE: completeness, traceability, dependencies, status consistency |
| Technical or implementation gap | **PD-Implementation-Engineer** | same | PDGE |
| Review finding needing work | **PD-Reviewer** reports it. It writes nothing, so the Principal, or PDGE on the Principal's instruction, opens the story, quoting the report | same | PDGE |
| Governance or records gap | **PDGE** | same | PD-Reviewer, on commission |

- **A story enters as PROPOSED.** Only a recorded decision makes it AUTHORISED (D-593).
- PDGE does not author other roles' stories (the proposal's "important" note; PDGE agrees).

### 3.3 Q2 Who commits, and at which checkpoints?
- **Commit-capable roles:** PD-Architect and PD-Implementation-Engineer, within their authorised scopes; PDGE only within its governance act (E-9). **PD-Reviewer never commits.**
- **Every commit:**
  - stages explicit paths only (D-586);
  - the author inspects the staged diff;
  - carries its work-item ID in the subject.
- **Checkpoints:** see the events EV-1 … EV-5 in §3.5.
- **If a commit cannot be made safely,** the role stops and asks the Principal for a handoff. Examples: another session's change is in the file, or the path is outside the role's scope.

### 3.4 Q3 Who updates Development Status? Q4 When? Q5 Who generates TODO, and when?
- **Development Status:**
  - The facts are **generated**: commits, counts, review outcomes, blockers, next actors. Generation runs at session end and on demand.
  - The ordered path is generated from the stories, within markers (PBDIGIT-455 AC-4).
  - **Judgement text**, such as an assessment or a forecast, is written by PDGE as a **proposed** sentence, marked as such, until the Principal or the owning role confirms it. Automation invents no progress.
- **TODO:** **fully generated**, at session end and on demand. **No one edits it.** It shows:
  - authorised work;
  - proposed work awaiting a decision;
  - blocked work and its dependency;
  - the next step and its actor.

  An unreadable story produces a named warning, never a silent omission.
- **When:** the event table §3.5.

### 3.5 Events: what happens, who acts, what the automation does, and when it stops

| # | Event | Actor | Automation (rule-permitted) | Stops and asks when |
|---|---|---|---|---|
| EV-1 | Work begins on a story | the owning role | checks the story is AUTHORISED and that a Build Authorisation names the base commit and allowlist (D-579); warns otherwise | G-1, G-2 |
| EV-2 | A role writes a new story entry | PD-Architect, Session A, or PDGE (§3.2) | fills the template, validates the fields and the four D-593 questions, enters it as PROPOSED | G-3 |
| EV-3 | A decision is recorded with an effect line | PDGE (the only manual step, D-598 (1)) | at session end, applies the effect to the named story's status line (only that line), then regenerates the path and TODO | G-4, G-5, G-6 |
| EV-4 | A commit is made | the commit-capable role | **check only:** warns on a missing work-item ID and on staged paths outside the role's allowlist. **Writes nothing after the commit** (X-1) | G-7, G-10 |
| EV-5 | CI runs on a push or merge request | CI | runs the same consistency checks read-only; reports | G-10 |
| EV-6 | A review report is filed | the Principal starts the review; the report is filed from the reviewer's original | the outcome enters the records only through a decision's effect line, e.g. "REVISE AND RESUBMIT" → the story stays IN PROGRESS | G-8 |
| EV-7 | The Principal accepts a design or an implementation | the Principal; PDGE records it with an effect line | the effect sets DONE (or the next status); the path and TODO are regenerated | G-4 |
| EV-8 | A dependency changes (a story is blocked or unblocked) | the role that finds it reports; PDGE records the decision or the evidence | the effect sets BLOCKED with the blocker cited; the path's blocker column is regenerated | G-9 |
| EV-9 | A decision changes delivery order or scope | the Principal; PDGE records it with an effect on the roadmap row | the roadmap row is changed only by that effect (X-6); the views are regenerated | G-4, G-9 |
| EV-10 | Session end | every session (E-7) | regenerates the views. **It applies effects only in a session whose role holds the authority to commit them** (proposal for Q-455-1). Elsewhere it checks only, and warns | G-7 |

### 3.6 Q6 When must automation stop and ask?

**M** = machine-detectable: the automation stops and reports with the evidence.
**J** = judgement: the working role notices it; PDGE turns it into a decision request with evidence, options, consequences and a recommendation. The automation never classifies J conditions (X-2).

| # | Condition | M/J | Who is asked |
|---|---|---|---|
| G-1 | Work starts on a story that is not AUTHORISED | M | the Principal, through PDGE |
| G-2 | A change touches a path outside the Build Authorisation's allowlist | M | the Principal |
| G-3 | A new story entry is incomplete, or fails the four D-593 questions | M | the authoring role; PDGE |
| G-4 | An effect line is malformed, names a missing story, or sets a status not in the vocabulary | M | PDGE, who corrects the record |
| G-5 | Two effects on the same story conflict, or a story's status disagrees with its latest effect | M | PDGE; the Principal if the decisions themselves conflict |
| G-6 | An effect would change a story's text beyond its status line (the automation refuses it) | M | the Principal |
| G-7 | A file to be written or committed has uncommitted changes from another session | M | the role; the Principal for a handoff |
| G-8 | A review report arrives that is not from the reviewer's original, or whose hash does not match | M | the Principal |
| G-9 | A new business rule, a change of scope, priority or delivery order, a risk acceptance or exception, a change to an approved architecture or contract, or unclear authority | J | the Principal, through PDGE |
| G-10 | A check fails at commit or in CI | M | the committing role. Whether a failure blocks is the Principal's decision (see §6) |
| G-11 | An action outside the acting role's permissions that no allowlist covers (where an allowlist exists, G-2 and G-7 detect it by machine) | J | the Principal |

**Routine upkeep is never put to the Principal:** applying a recorded effect, regenerating a view, or reporting a warning.

## 4 · Reconciliation with existing work (one solution, not two)

- **PBDIGIT-455 and its plan (`bcdb10bab`) are the implementation of this protocol.** No second automation is planned. What this protocol adds to that plan, for Session A to assess:
  - (a) the event table §3.5 and the stop conditions §3.6 as acceptance input, in particular EV-4's "check only" and the EV-10 role restriction;
  - (b) X-1: no post-commit write;
  - (c) X-3: the template filling for new stories, which the plan does not have;
  - (d) the properties of X-4: one entry point, idempotent, auditable, recoverable, testable with fakes.
- **Stage 3c Revision 2** (under review, RV-20261214-04) is **not edited during its review.** On the Principal's decision, the following parts of it would be replaced by this protocol:
  - its §4.1 story template, extended with **path position** and **next actor** (gap G-1 of RV-07);
  - its §5 "PDGE **maintains** the story status line", replaced by §3.4 and EV-3 (gap G-2 of RV-07).

  The RV-04 outcome is folded in when it arrives.
- **The draft review RV-20261214-07 should not be issued as drafted.** The principal reviewer asks for one review of the protocol **and** the plan. PDGE proposes to revise RV-07 to cover both, after PD-Architect's and Session A's inputs (§5).

## 5 · Routing (who acts, in order)

1. **The Principal:** reads this draft and decides the §6 questions that are needed before review.
2. **PD-Architect:** checks the boundaries. Is the automation an engineering-harness concern outside every PublicDigit bounded context? Does any rule leak business ownership into scripts? Read-only on this draft; findings go to the Principal.
3. **PD-Implementation-Engineer (Session A):** assesses the existing scripts and hooks against §3. It revises the PBDIGIT-455 plan to cover §4 (a)–(d), with a strict test-first slice sequence. Planning only (D-598 (2)).
4. **PD-Reviewer:** one independent full review (R3) of the protocol and the revised plan together (the revised RV-07).
5. **The Principal:**
   - approves the protocol as a governance act;
   - accepts the R3 risk;
   - authorises each slice (D-579).

## 6 · Decisions for the Principal

1. **The live commit-hook breach (E-5, E-6):** open a story for Session A to stop the post-commit hook writing a tracked file (or to untrack the file)? PDGE recommends yes, now, separately from PBDIGIT-455, because it is a standing D-586 breach.
2. **Who commits what the automation writes at session end (Q-455-1):** PDGE proposes the role holding the records authority (EV-10), with the other sessions check-only.
3. **Whether commit-time and CI checks may ever block (G-10, Q-455-6):** PDGE proposes report-only first, with a decision on blocking after evidence.
4. **The order of work:** PD-Architect's boundary check and Session A's plan revision first, then one review (revised RV-07). Or review this draft alone first?
5. **Confirm that this protocol, once approved, replaces Stage 3c Rev 2 §4.1 and §5** (G-1, G-2 of RV-07), rather than amending Rev 2 separately.

**Traceability:** D-303 (1), D-423, D-577, D-579, D-581, D-585, D-586, D-593, D-598. PBDIGIT-455 and its plan `bcdb10bab`. Stage 3c Rev 2 `a327c3092` (RV-20261214-04). The draft RV-20261214-07 (PDGE scratchpad). The principal reviewer's proposal, pasted by the Principal on 2026-12-14.
