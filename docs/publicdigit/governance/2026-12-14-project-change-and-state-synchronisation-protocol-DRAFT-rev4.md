# Project Change and State Synchronisation Protocol (DRAFT, Revision 4)

**Status: DRAFT, NOT IN FORCE.** Revision 4, drafted by PDGE on 2026-12-14 under D-605 (5). **It changes Revision 3 (`573d35810`) only where D-605 requires:** PD-Architect's consistency points C-1 … C-3 (`docs/publicdigit/reviews/2026-12-14-D603-pd-architect-confirmation-rev3-and-plans.md`, `26b9da6f3`) and the records folder. Everything else is Revision 3's text unchanged.

**Revision 3's header follows:**
- It resolves the principal reviewer's findings F-01 … F-07 on Revision 2, and PD-Architect's residual points R-1 … R-3 (`docs/publicdigit/reviews/2026-12-14-D602-pd-architect-confirmation-of-corrections.md`, `bff6486af`). It carries R-4 as a safeguard.
- It authorises no implementation, no hook, CI or shared-configuration change and no new permission. It takes effect only through a governance act the Principal issues after the combined independent R3 review.
- **Drafted by PDGE (Rule A), so it is not independent.**
- **Governing principle (D-600):** *"Automation may maintain the truth of the project records, but it must never become the authority that decides what the project should do."*
- **The business priority is unchanged:** Membership → Newsletter Release 1 → Forum (D-423). This protocol is an enabler of that priority, not a product capability. The records tooling is **not a fourteenth** bounded context.

## Revision history
- **Revision 1:** `3959f2f29`. Preserved unchanged. Assessed in D-599 (not ready) and D-600 (the principle).
- **Revision 2:** `d0e91eab9`, with evidence E-6 corrected in `76e80eb7c`. Preserved unchanged.
  - It incorporated PD-Architect's B-1 … B-6 (D-602).
  - PD-Architect confirmed it with residual points R-1 … R-4.
  - The principal reviewer found F-01 … F-07.
- **Revision 4 (this document), under D-605:**
  - **C-1:** evidence-backed blockers are kept as blocker records in `docs/publicdigit/records/blockers/`. **The decision register holds decisions only.**
  - **C-2:** build transitions are kept per slice. Any **ordering between slices comes only from the authorising decision's** words, never from the table. T-8 is generalised, and T-11b is replaced by a derived story recomputation.
  - **C-3:** merges are visible `--no-ff` merges from the branch named in the start record. Any other merge is reported (G-18) and never inferred.
  - **The folder:** start records go in `docs/publicdigit/records/starts/`, and blocker records in `docs/publicdigit/records/blockers/` (D-605 (4), answering Q-455-14).
  - **For Session A, PD-Architect's notes N-1** (start-record identity: a sequence number, and a `start-` prefix instead of `S-`, which journey steps already use) **and N-2** (the records folder belongs to the records set) are carried into the plan revision.
  - The disposition rows C-1 … C-3 are in §1b.
- **Revision 3:** `573d35810`. Preserved unchanged. Its own history entry follows:
  - **Settled by the Principal (D-603, D-604):** ownership; the deliberate apply step; DONE; the standing rule for evidence-backed blockers; the D-601 wording correction. These are now written as rules, not proposals.
  - **Resolved by drafting:** F-01 … F-07 and R-1 … R-3 (§1b).
  - **Unchanged from Revision 2:** sections not named in §1b, in substance.

---

## 0 · Plan (written before the work)
1. **Analyse** the principal reviewer's two reviews and the Principal's rulings, as a DDD architect and full-stack engineer. Write any disagreement first (§1a).
2. **Ask before writing.** Where a finding needs the Principal's authority, ask first. Done: D-603 (1)–(4) and D-604 were ruled before this revision was written, and the baseline delivery order (Q-455-13) is drafted for the Principal's confirmation.
3. **Test first:**
   - The acceptance checks were written **before** this revision and run RED twice: against no file, and against Revision 2. They were then run GREEN against this revision.
   - **They are carried in Appendix A**, so they are version-controlled with the document and reproducible. This answers the principal reviewer's qualification that the earlier checks lived only in a scratchpad.
   - Passing document checks proves the document's structure and rules. **It does not prove that any automation works** (the principal reviewer's second qualification).
4. **Revise** only what PDGE agrees with (§3).
5. **Route** per D-603 (6).

## 1 · Analysis

### 1a · Agreement and disagreement (Revision 3)
**PDGE agrees with F-01 … F-07 and with the principal reviewer's DDD and TDD assessment.**
- F-01 and F-02 are real contradictions that PDGE introduced in Revision 2. They would have made the automation report false project truth.
- R-1 … R-4 are addressed as the Principal ruled.

**PDGE disagrees with, or qualifies, three things:**

| # | The review says | PDGE's position | What this revision does |
|---|---|---|---|
| Z-1 | Second review: "the next actor is PD-Architect, to confirm PBDIGIT-455 Rev 2.1 and PBDIGIT-456" | **Partly overtaken.** PD-Architect already confirmed Rev 2.1 (`bff6486af`). D-603 (6) then ordered Revision 3 and a plan revision first. A confirmation now would be of documents about to change. | PD-Architect confirms Revision 3, the revised PBDIGIT-455 plan **and** the PBDIGIT-456 plan (not yet confirmed) together, before the combined R3 commission (§5). |
| Z-2 | F-01: "an explicitly recorded start event" | Agreed. **But the form of that record is a technical design, not PDGE's to fix.** PDGE states the requirement and its properties only. | §3.4b requires a **start record** with stated properties. Session A proposes its form; PD-Architect confirms it. |
| Z-3 | "Engineering Enablement" as the technical maintainer of the shared harness | **No role of that name exists in the PublicDigit records** (searched `docs/publicdigit`, `engineering/governance`). PDGE invents no role. | D-603 (1) records the maintainer as **to be confirmed**. §6 asks the Principal to name one. |

### 1b · Disposition of the findings

| Finding | Source | Disposition | Where |
|---|---|---|---|
| F-01 | principal reviewer | **Resolved.** IN PROGRESS is entered only from an explicit **start record** by the authorised role, never from an ordinary commit. What each kind of record proves is stated. | §3.1 (3), §3.4b |
| F-02 | principal reviewer | **Resolved.** Two DONE transitions. T-12a: a work item whose required stages end at design or plan. T-12b: a code work item, which needs **all required slices** accepted **and merged**. No DONE from "build accepted". | §3.4b |
| F-03 | principal reviewer | **Resolved.** Slices are listed on the story (`Slices:`). The story's status follows its **least advanced** required slice. | §3.4c |
| F-04 | principal reviewer | **Resolved.** The authorising decision states `Stages required:`. A missing or unclear statement is refused (G-14). Nothing is assumed. | §3.4c, §3.6 |
| F-05 | principal reviewer | **Resolved** with D-603 (4). Blockers are listed by reference (`Blockers:`). A story leaves BLOCKED only when **every listed blocker** is resolved, and its status is then **recomputed** from the records, not restored. | §3.4d |
| F-06 | principal reviewer | **Resolved as guarantees.** The protocol states the required guarantees; the PBDIGIT-455 plan specifies and tests how they are met. | §3.8 |
| F-07 | principal reviewer | **Resolved as guarantees** (same split). | §3.8 |
| R-1 | PD-Architect | **Resolved** (D-603 (5); the Principal: one authoritative order). The register is the sole authority. **Non-story rows are positioned only by an effect line.** A check (`roadmap-path-drift`) reports any difference between roadmap and path. | §3.4a |
| R-2 | PD-Architect | **Resolved by the Principal's standing rule D-603 (4).** An **evidence-backed blocker** needs no individual decision; a blocker touching order, scope, priority, rules or risk does. | §3.4d |
| R-3 | PD-Architect | **Resolved in the protocol.** G-4 now checks that a provenance entry exists and is linked to the effect. G-8 checks that the recorded fingerprint matches. Neither claims to verify meaning. **Plan §19's stale row is Session A's to correct**, in the plan revision. | §3.6 |
| C-1 | PD-Architect (`26b9da6f3`) | **Resolved, D-605 (1):** blocker records, kept outside the register. The register holds decisions only. | T-13, T-14, §3.4d |
| C-2 | PD-Architect | **Resolved, D-605 (2):** transitions per slice; ordering between slices comes only from the authorising decision's words. | T-8, T-11b |
| C-3 | PD-Architect | **Resolved, D-605 (3):** the `--no-ff` merge contract; G-18 | T-11, §3.6 |
| R-4 | PD-Architect | **Carried** as a mandatory safeguard (D-603 (2)), and named in the R3 commission. | §3.5 EV-10, §3.7 |

## 2 · Evidence
E-1 … E-10 are carried from Revision 2 (E-6 as corrected in `76e80eb7c`).

| # | Claim | Source and command | Observed result |
|---|---|---|---|
| E-6 | (measurement restated, at the principal reviewer's request: time, HEAD and exact output) | `git diff --numstat -- engineering/verification/observations/test-presence.jsonl` | **2026-12-14, before this revision's commit, at HEAD `e8bf30856`:** `2702 0`. Earlier figures (2,699 by Session A; 2,702 by PDGE) are separate measurements of a file that grows with every commit, not one stable value. The live condition: the post-commit hook still appends after every commit, and the file stays modified (PBDIGIT-456) |
| E-11 | **New:** whether a role named "Engineering Enablement" exists | `grep -rni "engineering enablement" docs/publicdigit engineering/governance` | no match (Z-3) |

## 3 · The protocol

### 3.1 Principles
1. **People and agents do the work. Automation records evidence, keeps the records consistent and asks when authority is needed (D-600).**
2. **One authority for order:**
   - The register alone decides delivery order.
   - The roadmap and the path are **derived records** of it.
   - No row, story or non-story, is positioned by hand (R-1).
3. **What each record proves (F-01):**
   - **An ordinary commit** proves only that a change was recorded in git. **An ordinary commit never changes a status.**
   - **A start record** proves that the authorised role declared that it began authorised work on a named stage or slice.
   - **A Principal decision's effect line** proves an authorisation, an acceptance, an order or a closure.
   - **A merge in git** proves that accepted code reached the target branch.

   Only the transitions in §3.4b turn these records into status. Nothing else does.
4. **Nothing is written after a commit**, and the automation never stages or commits (D-586).
5. **Failures are visible**; warning only at first (D-599).
6. **Three separate kinds of act:** automatic execution · human approval · independent verification.
7. **Architecture fitness:**
   - The records tooling never reads product code (`app/`) or product databases, and product code never depends on it.
   - No product-domain rule (membership, elections, newsletters) is encoded in it.
   - It is idempotent, auditable and testable with fakes.

### 3.2 Q1 Who writes stories?
*Carried from Revision 2.* The owning role writes the content. Automation checks presence and form; adequacy is judgement. A story enters as PROPOSED, with no path position.

### 3.3 Q2 Who commits?
*Carried from Revision 2.* No new commit permission is created by this protocol.
- **Q-455-1a** (is D-601 (2) itself the commit permission D-599 (6) requires?) is **open with the Principal** (§6).

### 3.3a Decision-effect integrity
*Carried from Revision 2; R-3 applied.*
- An effect line sits in the same register row as the decision's provenance.
- PDGE writes it only when it is evident from the Principal's words. Otherwise the question goes back to the Principal (G-13).
- Corrections are made by new rows. **Example: D-604 corrects D-601's wording and enlarges nothing.**
- **What a machine can check:** that a provenance entry exists and is linked to the effect. **What it cannot check:** that the words truly authorise the effect. That is what the R3 review samples, and it is a mandatory R3 test (D-603).

### 3.4 Q3–Q5 Development Status, when, and TODO
*Carried from Revision 2.*
- The facts are generated; judgement text is proposed.
- TODO is fully generated.
- Every next actor is a recommendation, not an assignment.
- **The apply step is deliberate (D-603 (2)).**

### 3.4a The delivery path (R-1)
- **The register is the sole authority for order.** The roadmap and the path record it.
- **Stories and non-story rows are positioned only by an effect line.** Example: `Effect: path 1.2a → (ruling) "MEM-07 rulings on P-1 … P-5", after 1.2`. **Non-story rows are positioned only by an effect line**; PDGE places nothing by hand.
- The **baseline order** is one Principal decision recording today's path (Q-455-13). It is drafted for the Principal's confirmation and is not yet recorded.
- **`roadmap-path-drift`** (M): any difference in order between the roadmap and the path is reported. It is never "fixed" by the automation.
- A story that no decision has placed is listed as *not placed on the path*.

### 3.4b Status transitions (F-01, F-02)
**Statuses:** PROPOSED · AUTHORISED · IN PROGRESS · BLOCKED · DONE · CLOSED.

**Qualifiers:** `design` · `plan` · `build, slice k` · `design accepted` · `plan accepted` · `build accepted, slice k` · `merged, slice k`.

**DONE never carries a qualifier** (E-10, D-603 (3)). **A transition not in this table is refused** (G-12).

**Start record (Z-2):** an explicit record made by the authorised role, naming the story, the stage (and slice), and the authorising decision. It is checked against that authorisation. **An ordinary commit naming the story is not a start record.** Session A proposes the start record's form and PD-Architect confirms it.

| # | From → to | Triggering evidence | Record that carries it | Who writes that record |
|---|---|---|---|---|
| T-1 | (none) → PROPOSED | a complete story entry | the backlog file | the authoring role |
| T-2 | PROPOSED → AUTHORISED (design \| plan) | the Principal's authorising decision, **including `Stages required:`** | a register row with an effect line | PDGE |
| T-3 | AUTHORISED (design) → IN PROGRESS (design) | a **start record** for the design stage, matching the authorisation | the start record | the designing role |
| T-4 | IN PROGRESS (design) → IN PROGRESS (design accepted) | the Principal's acceptance of the design | a register row with an effect line | PDGE |
| T-5 | IN PROGRESS (design accepted) → AUTHORISED (plan) | the Principal's decision authorising planning; only if `plan` is a required stage | a register row with an effect line | PDGE |
| T-6 | AUTHORISED (plan) → IN PROGRESS (plan) | a **start record** for the plan stage | the start record | the planning role |
| T-7 | IN PROGRESS (plan) → IN PROGRESS (plan accepted) | the Principal's acceptance of the plan | a register row with an effect line | PDGE |
| T-8 | IN PROGRESS (plan accepted) → AUTHORISED (build, slice k), **for each slice** | a Build Authorisation (D-579) for slice k, naming the base commit and allowlist. **Ordering between slices comes only from the authorising decision's** words; the table imposes none | a register row with an effect line | PDGE |
| T-9 | AUTHORISED (build, slice k) → IN PROGRESS (build, slice k) | a **start record** for slice k, inside its allowlist | the start record | the implementing role |
| T-10 | IN PROGRESS (build, slice k) → IN PROGRESS (build accepted, slice k) | the Principal's acceptance of slice k, after its review | a register row with an effect line | PDGE |
| T-11 | IN PROGRESS (build accepted, slice k) → IN PROGRESS (merged, slice k) | a **visible `--no-ff` merge** of the branch named in slice k's start record into the target branch, made by the Principal or on the Principal's authority. Any other merge is reported (G-18), never inferred | git (derived; nothing written) | the Principal or the authorised role |
| T-11b | any slice's change of state → the story's status **recomputed** as its least advanced required slice | the slice states in `Slices:` | derived (nothing written; shown in the views) | the automation derives |
| T-12a | IN PROGRESS (design accepted \| plan accepted) → DONE | **`Stages required:` ends at that stage**, and the Principal accepts the whole work item | a register row with an effect line | PDGE |
| T-12b | IN PROGRESS (merged, last required slice) → DONE | **all required slices** accepted and merged (`Slices:`), and the Principal accepts the whole work item | a register row with an effect line | PDGE |
| T-13 | any open status → BLOCKED (stage) | an **evidence-backed blocker** under D-603 (4), or a Principal decision where D-603 (4) requires one | a **blocker record** in `docs/publicdigit/records/blockers/`, citing D-603 (4) and the evidence. Where a Principal decision is required, its register row, which the blocker record cites | PDGE |
| T-14 | BLOCKED (stage) → the status **recomputed** from the records | **every listed blocker** resolved, each by its own evidence | each **blocker record** closed with its resolving evidence (and the register row, for a blocker that was a Principal decision) | PDGE |
| T-15 | any open status → CLOSED | the Principal's decision to supersede, withdraw or mark as duplicate, with the reason | a register row with an effect line | PDGE |

- **A review outcome alone changes no status.**
- **Merge evidence (T-11) is the only status-relevant fact taken from git.** It sets a qualifier only, never DONE.
- **Per slice (D-605 (2)):** each slice moves along T-8 → T-9 → T-10 → T-11 on its own evidence. Slices may run in parallel when the Principal's decision allows it. **The ordering between slices comes only from the authorising decision.**
- **The register holds decisions only (D-605 (1)).** Start records and blocker records are working records under `docs/publicdigit/records/`. They are written by the role named in the table, never by the script.

### 3.4c Stages and slices (F-03, F-04)
- **`Stages required:`** is stated in the authorising decision's effect, from the Principal's words. For example: `design` only; `design, plan, build (slices 1–3)`; `plan, build (slice 1)`.
  - Planning without a separate design stage is allowed only when the decision says so.
  - Nothing is assumed in either direction. A missing or unclear statement is refused (G-14), and the question goes to the Principal.
- **`Slices:`** on the story lists each slice and its own state. Example: `Slices: 1 merged (D-…); 2 AUTHORISED (build) (D-…); 3 not authorised`.
- **The story's status follows its least advanced required slice.** An accepted slice 1 never makes the story look complete while slice 2 is open.
- **Status is kept at both levels:** per slice in `Slices:`, and for the story as derived from the least advanced slice.

### 3.4d Blockers (F-05, R-2)
- **`Blockers:`** on the story lists each blocker by reference, with its evidence (e.g. `B-1: PBDIGIT-452 not accepted (evidence: …)`).
- **An evidence-backed blocker** (D-603 (4)) is recorded by PDGE without an individual Principal decision when it meets all of these conditions:
  - it is objectively verifiable;
  - its evidence is traceable;
  - it changes no order, scope, priority, risk acceptance or business rule.

  The automation checks completeness and format only.
- **A Principal decision is required** when a blocker changes order or priority, scope or requirements, or an architectural or business rule; needs a risk or authority decision; or is disputed or ambiguous (G-9).
- **A second blocker** is added to the list; the status stays BLOCKED.
- **Resolving one blocker never unblocks the story while another remains.**
- **When every listed blocker is resolved,** the status is **recomputed** from the current records. It is not restored to the earlier status, because a later decision may have changed the required stages.

### 3.5 Events
*Carried from Revision 2, with these changes:*
- EV-1 (work begins) is now the **start record** (T-3, T-6, T-9).
- EV-8 (a dependency changes) follows §3.4d.
- **EV-10 (session end) is check-only in every session.**
- **EV-11 (the apply step)** is run deliberately by the records role (D-603 (2)).
- **R-4:** apply-at-session-end needs a **proven session-role** mechanism, an identity and authority model, their independent review and a separate Principal decision. It is never introduced as an implementation detail.

### 3.6 Q6 Stop conditions
*G-1 … G-3, G-5 … G-7 and G-9 … G-13 are carried from Revision 2. Changed and new conditions:*

| # | Condition | M/J | Who is asked |
|---|---|---|---|
| G-4 | An effect line is malformed, names a missing story or row, uses a status or qualifier outside the vocabulary, or lacks a linked provenance entry. **(What is checked: a provenance entry exists and is linked to the effect; its meaning is not checked)** | M | PDGE |
| G-8 | A filed review report whose recorded fingerprint does not match the filed file. **(What is checked: the recorded fingerprint matches; authorship is not checked)** | M | the Principal |
| G-14 | **(New, F-04)** An authorising effect lacks `Stages required:`, or names a stage or slice that is unclear | M | the Principal, through PDGE |
| G-15 | **(New, F-01)** A start record that does not match an authorisation (wrong stage, slice, role or allowlist), or work recorded without one | M | the role; the Principal |
| G-16 | **(New, F-03, F-05)** DONE would be set while a required slice is unmerged or a blocker is listed | M (refused) | PDGE |
| G-17 | **(New, R-1)** `roadmap-path-drift`: roadmap and path disagree on order | M | PDGE; the Principal if a decision is needed |
| G-18 | **(New, C-3)** a merge of slice k that is **undetectable** under the `--no-ff` contract (squash, rebase, cherry-pick, or no named branch). The slice stays "build accepted" | M | the Principal |

### 3.7 Ownership (settled, D-603 (1))
- **The records scripts:** PD-Implementation-Engineer implements and maintains them, within authorised scope.
- **The records rules, coordination and traceability:** PDGE.
- **Changes to shared hooks and configuration** (`.claude/settings.json`, `.husky/*`, CI workflows): **approved by the Principal**, who is not their routine maintainer.
- **The technical maintainer of the shared harness:** **to be confirmed** (Z-3; §6).

### 3.8 Reliability guarantees (F-06, F-07)
The protocol requires these guarantees. **The PBDIGIT-455 plan specifies how each is met, and tests each one RED first.**

1. **Exclusive control:** only one apply step runs at a time. A second run waits or refuses, and never interleaves.
2. **Stale state rejected:** the apply step records the HEAD it read. It refuses to write if HEAD or any target file changed in between, or if a target file has another session's uncommitted changes (G-7).
3. **Atomic writes:** each file is written whole (write, then rename). A run that fails part-way leaves either the old or the new content, never a mixture.
4. **Effect identity:** each effect has a stable identity (decision number plus its position in the row).
   - **The apply step is idempotent:** an effect already applied is never applied twice.
   - Duplicates are reported.
5. **Ordering:** effects are applied in decision order. A later effect wins only where the transition table allows it; otherwise it is refused (G-5, G-12).
6. **Partial-failure recovery:**
   - Each run keeps a **journal** of what it intends and what it did, outside the tracked records.
   - A rerun after a partial failure completes or reverts it, and reports which.
7. **Audit:** every applied change names its decision, start record or merge, the run and the time.
8. **No post-commit write; no staging; no commit** (§3.1 (4)).

## 4 · Reconciliation
- **PBDIGIT-455:** Session A revises the plan to Revision 3. In particular it covers:
  - the start record's form (Z-2);
  - `Stages required:`, `Slices:` and `Blockers:`;
  - G-14 … G-17;
  - the guarantees in §3.8 with their tests;
  - plan §19's stale row (R-3);
  - the test list of the principal reviewer's §6: unauthorised transitions; conflicting effects; duplicate application; malformed or missing provenance; two concurrent updates; another session's changes in the tree; partial failure and recovery; generator failure; multiple blockers; unmerged work reported as DONE; multiple slices; access by the tooling to product code or databases.
- **PBDIGIT-456 stays separate** (D-603 (6)). Nothing in this revision authorises its hook change.
- **Stage 3c Revision 2** is reconciled after RV-20261214-04 reports (D-599 (4)).

## 5 · Routing (D-603 (6))
1. **Session A:** revises the PBDIGIT-455 plan to Revision 3 (planning only).
2. **PD-Architect:** confirms Revision 3, the revised 455 plan and the 456 plan (read-only; Z-1).
3. **PDGE:** prepares one combined R3 commission (RV-20261214-07, revised), covering PBDIGIT-455 and PBDIGIT-456 as **separate work items with separate authorisations**. It includes R-4, effect-line sampling, the story and slice completion semantics, event reliability, shared-working-tree safety, DDD boundaries and the TDD plan.
4. **PD-Reviewer:** the independent R3 review.
5. **The Principal:** the final governance decision; separate Build Authorisations per slice.

## 6 · Decisions still with the Principal
0. **Settled since Revision 3: D-605** (C-1 … C-3; the records folder, Q-455-14).
1. **The baseline delivery order (Q-455-13):** PDGE has drafted it from today's path; the Principal confirms its text before it is recorded.
2. **Q-455-1a:** is D-601 (2) the commit permission D-599 (6) requires, or is a separate governance act needed?
3. **The technical maintainer of the shared harness** (Z-3).
4. Session A's **Q-455-9, 11 and 12** (duplicate IDs; the records set excluded from git-derived facts; the `Allowlist:` format), and the PBDIGIT-456 questions Q-456-1 … 3.

**Traceability:** D-303 (1), D-423, D-579, D-585, D-586, D-593, D-598 … D-605. PD-Architect's confirmation `26b9da6f3`; Revision 3 `573d35810`. The boundary review `0a36f7e0e`; the confirmation `bff6486af`; Revision 1 `3959f2f29`; Revision 2 `d0e91eab9` / `76e80eb7c`; the PBDIGIT-455 plan Rev 2.1 `c36cbf0fa`; the PBDIGIT-456 plan `aa1a7d7e8`.

## Appendix A · The acceptance checks (written before this revision; run from the repository root)
Usage: `python3 check_rev4.py <this file>`. These checks also re-run Revision 3's checks, extracted from Revision 3's own appendix. They judge the body above, not this appendix.

```python
"""Acceptance checks for protocol Revision 4 (D-605: C-1 … C-3, the records folder). Written BEFORE Revision 4.
It also re-runs Revision 3's own embedded checks, extracted from Revision 3's Appendix A."""
import re, sys, hashlib, subprocess, tempfile
p = sys.argv[1]; G = "docs/publicdigit/governance/2026-12-14-project-change-and-state-synchronisation-protocol-DRAFT"
fails = []
def need(c, m):
    if not c: fails.append(m)
need(hashlib.sha256(open(G+"-rev3.md",'rb').read()).hexdigest().startswith("a4925189"), "Revision 3 changed")
try: s = open(p).read()
except FileNotFoundError: print("FAIL: Revision 4 does not exist"); sys.exit(1)
r3 = open(G+"-rev3.md").read(); code = r3.split("```python\n",1)[1].split("\n```",1)[0]
with tempfile.NamedTemporaryFile("w", suffix=".py", delete=False) as t: t.write(code)
r = subprocess.run([sys.executable, t.name, p], capture_output=True, text=True)
need(r.returncode == 0, "Revision 3's checks fail on Revision 4: " + r.stdout.strip())
body = s.split("## Appendix A")[0]
def cells(row): return [x.strip() for x in re.split(r"(?<!\\)\|", row)]
rows = {t: cells(r) for t, r in re.findall(r"^\| (T-\d+[a-z]?) \|([^\n]*)", body, re.M)}
need("D-605" in body and "573d35810" in body, "history must cite D-605 and Revision 3")
for c in ["C-1","C-2","C-3"]:
    need(re.search(rf"^\| {c} \|", body, re.M), f"no disposition row for {c}")
# C-1 blockers are records, not register rows
need("T-13" in rows and "blocker record" in rows["T-13"][2], "C-1 T-13 must be carried by a blocker record")
need("T-14" in rows and "blocker record" in rows["T-14"][2], "C-1 T-14 must be carried by blocker records")
need("docs/publicdigit/records/blockers/" in body and "holds decisions only" in body, "C-1 folder or register rule missing")
# C-2 per slice: no transition makes a slice's authorisation depend on an earlier slice's merge
for t, c in rows.items():
    frm, to = c[0].split("→")[0], c[0].split("→")[-1]
    need(not ("merged" in frm and "AUTHORISED (build" in to), f"C-2 {t} chains slice authorisation to an earlier merge")
need("ordering between slices comes only from the authorising decision" in body, "C-2 ordering rule missing")
need("per slice" in body, "C-2 per-slice statement missing")
# C-3 merge contract
need("--no-ff" in body and re.search(r"^\| G-18 \|[^\n]*undetectable", body, re.M), "C-3 merge contract or G-18 missing")
need("T-11" in rows and "--no-ff" in rows["T-11"][1], "C-3 T-11 evidence must name the merge contract")
# folder and notes
need("docs/publicdigit/records/starts/" in body, "start-record folder missing")
need("N-1" in body and "N-2" in body, "PD-Architect's notes for Session A not carried")
need("## Appendix A · The acceptance checks" in s and "```python" in s, "checks not embedded")
print("\n".join("FAIL: "+f for f in fails) if fails else "PASS: all Revision 4 checks"); sys.exit(1 if fails else 0)
```
