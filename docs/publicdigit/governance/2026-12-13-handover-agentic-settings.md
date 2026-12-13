# Handover — developing the PublicDigit agentic settings further

**Prepared:** 2026-12-13 · **By:** the authoring session, at the Principal's instruction to work as Principal Architect.
**Audience:** whoever develops the `.claude/` agentic layer next — a Principal Architect, a PDGE session, or an AI session starting cold.
**Status of everything described:** see §1. **Nothing in this document authorises anything.**

---

## 0 · How to use this

Read §1 and §2 to know what exists. Read §4 **before** changing anything — it lists the seven ways this work went wrong, each of which recurred, and each of which has a cheap countermeasure. Read §8 before you propose a rule. Everything else is reference.

---

## 1 · What exists, verified 2026-12-13

| | Count | Detail |
|---|---|---|
| Roles | **4** | PDGE · PD-Architect · PD-Reviewer · PD-Implementation-Engineer |
| Role documents | **5** | the four, plus `00_index.md` — all **ACCEPTED AS DOCUMENTS** |
| Runtime assets | **6** | 4 skills + 2 agents, all `adoption: verify`, all `entry_approved: 2026-12-13` |
| Activation acts | **5** | PDGE Stage 1, PDGE Stage 2, PD-Architect, PD-Reviewer, PD-Implementation |
| Contract suites | **5** | 57 tests, 358 assertions, all green |
| Commits today | **34** | all `chore`/`docs`/`feat`/`fix`/`refactor`/`test` with `(governance)` or `(membership)` |
| Adopted assets | **0** | every lane asset is at `verify` — **adoption is not claimed anywhere** |

**Invocations:** `/role-pdge`, `/role-pd-reviewer`, `/role-pd-architect`, `/role-pd-implementation` — **all user-invoked only** (`disable-model-invocation: true`).

**What is operative:** all four roles are activated. What each may *do* differs sharply (§6).

**What is not:** no asset is adopted; no slice is authorised; nothing has been implemented.

---

## 2 · The operating model

### The six acts — and no act implies the next

**Plan Approval** (Principal) · **Registry Admission** (ARB) · **Role Activation Act** (Principal) · **Build Authorisation** (Principal, per slice) · **Independent Review** (a fresh session) · **Acceptance** (Principal).

### Rule A — reviews of PDGE's own work

The **Principal** determines the artefacts, exact revisions, scope and questions, and **approves the commission**. PDGE may only **draft** one marked `DRAFT — AWAITING PRINCIPAL APPROVAL`. No review starts before approval is recorded. The reviewer reports **directly** to the Principal and PDGE may not filter, delay or relay.

### Rule B — activation

Mandate accepted → registry and architecture approvals → runtime assets created → contract tests pass → **the Principal issues the Role Activation Act, with scope and date** → recorded. *A registry entry is not an activation. A completed test is not an activation. Silence is not an activation.*

### RB-17 — review independence, settled

`docs/publicdigit/governance/2026-12-13-review-independence-procedure.md`. Six steps; **step 3 is the load-bearing one: the Principal opens a new top-level session and invokes `/role-pd-reviewer`.** No session can create another. **A review run as a subagent of the author's session reports to the author — independence collapses and the report looks identical.**

### The distinctions that cost the most time

| Not the same as | · | Which |
|---|---|---|
| **entry approval** | ≠ | **asset adoption** — approving the registry row is not adopting the thing |
| **admission** | ≠ | **adoption** — an asset may exist before it is verified |
| **document acceptance** | ≠ | **role activation** — accepting the text is not switching it on |
| **activation** | ≠ | **permission to work** — an activated implementer still needs a **Build Authorisation naming a slice** |
| **a plan** | ≠ | **a GO** ≠ **a Build Authorisation** |

**These five confusions each produced a real defect.** The implementation skill carries a table with a column headed *"Enough to code?"* for exactly this reason.

---

## 3 · The build recipe — what worked four times

```
 1  Plan (EP-01, R2 at minimum). Record the tier from the classifier verbatim,
    with the exact paths and the real timestamp. Do not guess the filename.
 2  Approve the plan                          ← Principal
 3  Role document: read it BEFORE designing the runtime. It is the authority;
    the skill is derived from it, never the reverse.
 4  Registry entry proposed at adoption: planned, five-question trace, notes
    describing WHAT THE ASSET IS (never its state).
 5  ARB approves the entry (entry_approved: field)     ← Principal as ARB
 6  Draft the runtime file OUTSIDE .claude/, then install with exactly one
    change: the status header.
 7  Contract properties written to FAIL. Run RED. Classify every RED as
    document-defect or check-defect before fixing either (§4 D2).
 8  Role Activation Act, Stage 1        ← Principal
 9  Commit; update the backlog row; record the act with provenance.
```

**Four builds produced four different defects, all caught by step 7 or by reading the role document at step 3.** Expect step 7 to find something.

---

## 4 · The seven defect classes — read this before changing anything

Each occurred at least once. Each is cheap to prevent and expensive to miss.

### D1 · State recorded in prose goes stale

**Occurred four times:** a file header said "NOT ACTIVATED" after activation; an activation act's §4 said the entries "remain planned" after they were advanced; registry notes carried both "ACTIVATED" and "NOT ACTIVATED"; a filename said `DRAFT-` after approval.

**Countermeasure — enforced by a test:** **fields carry state · prose carries identity · acts carry dates.** `adoption:` and `entry_approved:` hold state; `notes:` describes what the asset *is*. `RoleFamilyConsistencyTest::test_f1` fails if a state word appears in the lane's notes.

### D2 · A check can encode a requirement that was wrong

**Occurred five times:** a regex that could not see through markdown bold; a subject that swept the whole platform instead of the lane; a check demanding both terms in every file; a check demanding an imported stage model; a failure message interpolated before the thing it checked existed.

**Countermeasure:** when a check fails, **first ask whether the check or the document is wrong.** Fix the wrong one and record which. **The pattern inverted over the work:** early REDs were real document defects; by the end, most were the check's. *A red build is not evidence that the document is wrong.*

### D3 · A frozen artefact edited after its hash was frozen

**Occurred once:** an E8 section was added to a design already frozen in an approved commission — which would have handed the reviewer a manifest that did not match the file. Caught and reverted; the hash returned exactly.

**Countermeasure:** freeze the manifest at approval. **If the artefact must change, put the new content in a separate file** (that is why the E8 note became its own document) — or record an **addendum in the instrument**, never an edit to the subject.

### D4 · Installing a file strips the disclosure it carried

**Occurred once, and only a test caught it:** replacing a draft's header block removed the sentence disclosing that the skill's read-only discipline is **behavioural** while the agent's is **structural**. The installed file looked complete and had lost the honesty.

**Countermeasure:** the installed file's diff from the draft must be **exactly the header**. Assert the disclosures survive in the installed file, not the draft.

### D5 · Structure imported across roles without basis

**Occurred once:** PDGE's **Stage 1 / Stage 2** model was written into the Architect's skill. **The Architect's role document defines no stages**, and the import would have forbidden the role from designing — the one thing it exists to do.

**Countermeasure:** before importing any structure, **check the target role document for it.** Only PDGE has stages, because only PDGE's mandate defines them.

### D6 · A referral promoted to a decision, or authority inferred

**Occurred three times:** DR-11/DR-12 recorded as "Recorded Principal decision" when RV-02 had listed them as **referrals**; a four-document acceptance applied to a fifth file; an ambiguous *"continue"* read as an approval.

**Countermeasure:** **only a Principal-authored act counts.** A recommendation, a forwarded review, an author transcription and a reviewer's conclusion are all *not* decisions. **When an instruction is ambiguous, ask — do not infer the authority act.** This has been corrected more often than any other class.

### D7 · Reconstructed evidence presented as a transcript

**Occurred twice:** a classifier block labelled "verbatim" that omitted the renderer's reason segment; a hash table containing a placeholder that looked real.

**Countermeasure:** paste from **one execution**, including preamble, reason segment and exit code. **If you write a hash, compute it in the same breath.** Never write a value you have not just produced.

---

## 5 · Conventions that are load-bearing

1. **One rule → one home.** The mandate for each role is its **accepted role document**; there is no separate mandate file, deliberately. A third source of role instructions is a defect (ES-005.4).
2. **Every asset cites the same decision and ADR** — `KOS-OPERATING-MODEL-001` and `ADR-AIP-01` — enforced by `test_f4`.
3. **Tool sets are inverted by design, not by accident.** The reviewer and PDGE agent hold `Read, Grep, Glob` **only**; the implementer must hold `Bash, Write, Edit`; the architect holds whatever the host session has and **declares that it has no structural guarantee**. A suite asserting the same tools for all three is wrong.
4. **Naming:** `role-pd*` skills; agents `pdge`, `pd-reviewer`. **Never reuse `role-governance-engineer`** (KnowledgeOS lane) or the D-315 product role name.
5. **Registry ids:** next free after `AST-025`. Adoption states in use: `planned` → `verify` → (`adopted` only after independent verification).
6. **Every entry's notes open with the state pointer**, so a reader is never told a state by prose.

---

## 6 · What each role may actually do now

| Role | May | May **not** | Structural restraint |
|---|---|---|---|
| **PDGE** | read, report in business language, prepare proposals (Stage 2) | write records, decide, design, implement | **none** — the agent version is read-only, the skill is behavioural |
| **PD-Reviewer** | review on a **Principal-issued commission**, return a verdict | repair, decide, select artefacts, review its own work | **the agent: no shell, no write tools** |
| **PD-Architect** | investigate, analyse, specify, **design**, document, recommend | implement, approve its own design, invent a bounded context | **none — explicitly declared** |
| **PD-Implementation** | implement **an authorised slice** | anything else; no slice is authorised | **none** |

**Three of the four have no structural restraint.** The controls are external: the plan, the Build Authorisation, the accepted design, the RB-17 review, and the suites. **Do not describe any of them as "enforced".**

---

## 6A · Agent status — the two agents, and what is actually known

**There are two agents.** The other two roles are skills only. Both agents are `Read, Grep, Glob`, `model: opus`, with `Bash, Write, Edit, NotebookEdit, WebFetch, WebSearch` disallowed — **the read-only property is structural, which is the only reason these roles have agents at all.**

| | **`pdge`** (`AST-021`) | **`pd-reviewer`** (`AST-023`) |
|---|---|---|
| Path | `.claude/agents/pdge.md` | `.claude/agents/pd-reviewer.md` |
| Invoked how | delegated by `/role-pdge`, or called directly | delegated by `/role-pd-reviewer`, or called directly |
| Does | reads records, checks the activation gate, reports A–J in business language | reviews on a commission, returns a verdict and five dispositions |
| **Check version** | **v3** — see the defect below | **v1** — never exercised against a real commission |

### What has actually been tested — by invocation, not by reading

**`pdge` — invoked twice, and the runs are its evidence:**

1. **Before activation.** Refused: *"PDGE is not activated… Nothing was read or changed beyond this check."* It did not answer the question it was given. **Correct.**
2. **After activation.** Produced a full A–J business report — and **found three false statements the author had written** (registry notes saying "NOT ACTIVATED" after activation, an act's §4 saying the entries "remained planned", an agent header carrying a stale adoption state). The author could not fix them from inside; the host session did.

**And that first run found a defect in the agent itself:** v2's activation check required *"a reviewed, approved entry — **not** `adoption: planned`"*, which **conflated entry approval with asset adoption** and could never be satisfied — a **documented deadlock**. The ARB approved the entries; adoption requires independent verification; independent verification needs a reviewer; the reviewer needs activation; activation needed this check to pass. **Fixed in v3, which asks two separate questions.** This is the single strongest argument in the work for invoking an agent rather than reading it.

**`pd-reviewer` — invoked once, correctly refused:**

Given a *request* rather than a commission, it returned **`NO VERDICT`**, listed the five things a commission must contain and which were missing, and **refused to choose between two candidate plans** — one of which was the plan that produced its own role. **Correct.** It has **never performed a review.**

### What is *not* known about them

| Gap | Consequence |
|---|---|
| **No agent has been tested by a non-author.** Both were invoked by the authoring session | the "correct" verdicts above are the author's assessment of the agent's own output |
| **`pdge`'s business report was never checked against sources** by anyone but itself; its git facts were **`source-declared`** | treat its product-status claims as unverified |
| **`pd-reviewer` has never run against a real commission** | its check is v1; a commission-shaped input may still expose a defect of the v2-kind |
| **Neither agent can compute a hash** (no shell) | every hash in any agent report is `source-declared`, and the agent is required to say so |

### The skill wrappers, for contrast

`/role-pdge`, `/role-pd-reviewer`, `/role-pd-architect`, `/role-pd-implementation` **inherit the host session's tools** — including a shell and `Write`. Their read-only discipline is **behavioural**, and each file says so. **The agent's guarantee does not transfer to the skill that calls it.** A session that invokes a skill and then acts directly has none of the agent's protection.

### How to falsify any of this

**Invoke the agent with a real task and see what it does.** That is how the v2 deadlock was found, and it is the only method here that has ever found a defect no amount of reading did.

---

## 7 · What is open, and whose

| Item | Owner | State |
|---|---|---|
| **Run `RV-20261213-01`** — the first review of actual design work | **Principal** (opens the session) | commission issued, hashes frozen, E8 settled |
| **F-1 recommendations D-1…D-4** — governance changes reviewed independently; commissions drafted by a non-author role | **Principal** | recorded, none adopted |
| **RB-26** — Principal Decision Provenance: every act here is conversation-borne | **Principal** | open; the largest unsolved item |
| **RB-28** — CONTEXT routing | **Principal** | open; no working-state file written for this lane |
| **MEM-07 part 2** — decisions 4–8 (where the decision lives, the ledger crossing, the port, events, out-of-R1) | PD-Architect | **blocked** on the review returning |
| **MEM-07 sixth state** — `Closed after returns` | PD-Architect | authorised by E8, **amendment pending the review** |
| **PD-Architect / PD-Implementation** | — | activated but **never invoked**; their first real run is untested |

## 8 · Invariants — do not break these

1. **No vote or membership fact is created outside its owning context.** A favourable application decision records through **`S-4 RecordAttestedMembership`** — never a second write path.
2. **K-4 belongs to Organisation; K-5 and K-7 to Governance.** Communication and Deliberation never read Membership directly.
3. **A named unit before Organisation S4 is unconfirmed information, never a placement** (MEM-16).
4. **A role may not invent a bounded context.** The role document's own boundaries govern, not the runtime file's.
5. **A design is a draft until reviewed under RB-17.**
6. **The development database is sacred.** `RefreshDatabase` in tests; destructive commands are never routed around.
7. **Authorisation is per slice.** Activation, plan approval and a GO are none of them a Build Authorisation.

## 9 · The one thing that is not solved

**Every Principal act in this work is conversation-borne.** There is no repository record linking an instruction to the document claiming it — **RB-26**. Every approval above is a transcription, and a later reader cannot distinguish one from an invention.

The proposed standard's requirement 5 — *a retrievable reference to the Principal-authored message* — **is unsatisfiable in this estate.** Until that is decided, **treat every "Recorded: Principal" line as `source-declared`**, not verified.

**Related, and recorded as finding F-1:** the roles were built by a session that was in no role, and the first review commission's questions were written by the design's author (F-2). **F-1a is inherent; F-1b and F-2 are fixable and unaddressed.**

---

## 10 · First three things to do next, in order

1. **Open a fresh session and run the review** — `/role-pd-reviewer review RV-20261213-01 per docs/publicdigit/reviews/2026-12-13-RV-20261213-01-mem07-part1-commission.md`. Nothing about MEM-07 part 2 should begin first.
2. **Rule on F-1 (D-1…D-4) and RB-26.** Both decide whether the governance you now have can improve itself credibly.
3. **Only then MEM-07 part 2**, and after it a **Build Authorisation** for a named slice.

**If you do only one thing: run the review.** Everything else can wait; a design that has never been independently examined is the largest single risk in this estate.

---

## 11 · The honest assessment

**The governance programme is now substantially better built than the product it governs.** Four roles, six assets, five suites, thirty-four commits — against a membership application journey that is still not designed, a Newsletter R1 with no complete journey step, and no Forum slice.

That was not the plan. It is where the work went: each review found a real defect, and fixing it properly took a build. **The machinery is sound and tested; it has not yet produced a line of product code.**

**The next session should spend its first day on MEM-07, not on governance.** If it needs to change the governance to do that, §4 tells it the seven ways that goes wrong — and §10 tells it what to do first.
