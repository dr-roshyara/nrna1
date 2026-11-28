# Senior DDD Architect review of the adviser's "Workspace verification" (2026-11-28)

| Field | Value |
|---|---|
| Status | **Review by Claude Code acting as Senior DDD Architect**, on the Principal's instruction (verbatim): "Analyse the second review above and reveiw as Senior DDD Architect." **It decides nothing.** Under the working agreement on pasted adviser output, the agreed parts are applied (§4) and the disagreements are written first (§2) |
| Input | The adviser's "Workspace verification — Assisted Intellectual Reading & Strategic DDD Discovery" (ChatGPT; advisory). **Not saved.** Its verdict: "APPROVED FOR THE TRIAL — FROM MY REVIEW", with four precision issues |
| Reviewed against | `README.md`, `READING_PROTOCOL.md`, `reading_index.md` and `workspace_status.md` (this folder), plus the three assessments in `00_workspace_management/` |
| Labels | **[V]** checked in the records · **[I]** interpretation · **[P]** proposal |

## 0. Verdict

**[I] I agree with the adviser's verdict that the workspace can run a first trial reading,** subject to two of the Principal's open decisions (§3).

**I agree with Issue 1, and it goes further than the adviser says.** The status model has an **overloaded dimension** in three places, not one, and one of the adviser's three proposed dimensions should not be held here at all.

**I agree with Issues 3 and 4, and partly with Issue 2.** §4 lists what was changed.

## 1. Where the review is right

| # | Adviser point | Assessment |
|---|---|---|
| R1 | A core of five parts with optional headings; the A–E cycle | **agree**; nothing to change for the trial |
| R2 | The five derivation classes stay fixed for the trial | **agree**. Changing classes before any use would be design without evidence |
| R3 | "Approval is a governance fact. Validation is an epistemic or evidential fact." | **agree.** This is the right sentence. It is already implied in `READING_PROTOCOL.md` §6 ("Agreement does not validate a claim"), but not built into the status model; see D1 |
| R4 | Claude Code maintains the workspace and is never an intellectual authority "merely because it can write and inspect repository files" | **agree** |
| R5 | Add no further infrastructure; improve the method from actual readings | **agree** |
| R6 | The discovery rules (theory is not evidence; reference governed decisions, never copy them; traceability; no personal data; loops back to theory) | **agree** |

## 2. Where I disagree or go further

### D1. Issue 1 is a model-integrity defect, and it appears in three places

The project's model-integrity check asks whether a new attribute is **a new dimension, an overloaded existing dimension, or merely another value**. A new dimension is introduced only if it is **orthogonal, necessary and sufficient** (`.claude/CLAUDE.md`, "Model integrity").

[V] Three of the workspace's lists mix a status into a list of kinds:

| Where | The list | What is mixed in |
|---|---|---|
| README, discovery rule 2 | evidence · observation · interpretation · hypothesis · **validated finding** · unresolved question | "validated finding" is the **evidential status of a hypothesis**, not a kind of statement. "Unresolved question" is a kind |
| README, discovery rule 3 | source influence · analytical application · discovery hypothesis · **validated finding** | the first three are **kinds of link** from theory to discovery; "validated finding" is the **status** of what the link produced |
| README rule 4, protocol §4 | "Validated … only when it cites its evidence **and the Principal's acceptance**" | evidential status and acceptance tied into one value (the adviser's Issue 1) |

[I] **Consequence:** a finding could be marked "validated" because the Principal accepted its documentation, which is exactly the error the adviser names. The same overload in the traceability kinds means a record cannot be a source influence *and* report a validated result.

**[P] The repaired model.** Each dimension has its own values:

| Dimension | Values | Applies to | Who sets it |
|---|---|---|---|
| **Kind of statement** | evidence · observation · interpretation · hypothesis · question | every discovery statement | the author, checked in discussion |
| **Evidential status** | unexamined · supported · contradicted · inconclusive | hypotheses (and derivations) | the examination, with the evidence cited |
| **Record status** (the existing four) | Confirmed · Proposed · Unresolved · Unverified | every saved record | Confirmed only on the Principal's own words |
| **Kind of traceability link** | source influence · analytical application · discovery hypothesis | traceability records | the author |

Each dimension passes the three tests:
- **Orthogonal:** a hypothesis can be supported yet only Proposed. A Confirmed record can document an unexamined hypothesis (the adviser's own example).
- **Necessary:** without evidential status, "supported" has nowhere to go except "Confirmed", which reproduces the defect.
- **Sufficient:** together the four dimensions express every case in the adviser's text.

"**Validated finding**" stays as an ordinary-language name for the combination of a hypothesis that is **supported** in a record that is **Confirmed**. It is not a value of any single dimension.

### D2. The adviser's third dimension, "governance status", must not be held here

[I] The adviser proposes a "governance status: whether the relevant domain governance has accepted a resulting decision".

[V] For a domain governed in this repository, that status lives in the domain's own records: ADR status, the decision log, ARB acts. ES-005.4 says "One rule → one home; everything else points."

[I] A copy kept here would go stale the first time the governed record changed, and there would then be two answers to "is this accepted?".

[P] **A pointer instead of a status.** A discovery record that was proposed to a governed domain carries the line `Proposed to: <governed record path or ID>`. Whatever state that record holds is authoritative. This workspace never records a governance outcome as its own value.

### D3. Issue 2: the lane's labels are already confined to the boundary; the adviser asks for wording, not a change

[V] `READING_PROTOCOL.md` uses the lane's labels in one place only, §5 ("Anything proposed for the lane is first restated in the lane's own labels"). That is a **crossing rule**: it applies when something leaves this workspace. It is not a framework for readings. PT-001 is cited as a lesson ("authorship and agreement are two facts"), not as a method.

[I] So nothing has been imported into the readings. The adviser's concern is still fair, because a reader could take the labels as mandatory.

[P] Make the wording explicit: **"Boundary reference only. The lane's labels are not used in readings here."** Applied.

### D4. Issue 3: proportionality needs a test, not judgement each time

[I] "Proportionate" with no test lets the header be dropped exactly where it matters most.

[P] **Test:** a record needs the full header **if it is saved as Confirmed, or if any other record cites it.** Anything that can be cited needs its provenance. Other working notes carry one line: `Author · date · Proposed`.

### D5. The review is not independent of what it reviews

[V] The adviser is ChatGPT, which this workspace names as the analysing partner. The method it approves is the method it will operate.

[I] The review is still useful, but it is a self-assessment. In the lane's terms it is not an independent review. This matters for the post-trial evaluation the adviser proposes (its §6, step 7). That evaluation should not rest on the operating partner's judgement alone.

[P] **After the trial readings, the protocol's evaluation is put to a reviewer that did not operate it** (for example a fresh Claude session reading only the records), and then to the Principal.

### D6. "Start reading now" skips two open decisions

[V] `workspace_status.md` lists two questions that affect the very first record:
- **which sources** may be read (Q2);
- **whether source files may be stored** in `01_sources/` (Q3).

[I] Without Q3, `SRC001` cannot be saved correctly, and the quotation check (protocol §7) depends on it. Without Q2, the first source could breach the corpus boundary.

[P] **The Principal answers Q2 and Q3 before the first source is registered.** Adopting the trial (Q1) can be said in the same message. The other open questions do not block a first reading.

## 3. Domain-modelling note: what Strategic DDD discovery should test first

[I] The adviser says the first case should test the method. I agree, and add one design point. **The first case should be a domain governed outside this repository,** or a part of PublicDigit with no strategic decision yet:
- a first case inside a heavily governed context (Membership, Election) would mostly exercise the pointer rule (ES-005.4);
- it would not test whether reading-informed discovery produces evidence-backed hypotheses;
- that is the actual question the trial needs to answer.

The choice is the Principal's (status Q6).

## 4. What was changed (agreed parts only)

| Change | File |
|---|---|
| Discovery statements: kind and evidential status split (D1) | `README.md`, discovery rules 2–4 |
| Traceability: three kinds of link; the evidential status is recorded separately (D1) | `README.md`, discovery rule 3 |
| "Validated finding" defined as a combination, not a value (D1) | `README.md`, discovery rule 4 |
| Governance outcome held by pointer, `Proposed to:` (D2) | `README.md`, discovery rule 5 |
| Evidential status added for hypotheses and derivations (D1) | `READING_PROTOCOL.md` §4, §5 |
| Lane labels marked "boundary reference only" (D3) | `READING_PROTOCOL.md` §5 |
| Proportionality test for the provenance header (D4) | `READING_PROTOCOL.md` §6 |
| Independent post-trial evaluation (D5); Q2 and Q3 before the first source (D6) | `workspace_status.md` |

Not changed:
- the five derivation classes;
- the core of five;
- the roles;
- the folder layout.

## 5. Copy-ready, if the Principal adopts it

> "Status has separate dimensions: the kind of statement, its evidential status (unexamined, supported, contradicted, inconclusive), and the record status (my acceptance only in my own words). A governed domain's outcome is a pointer, never a status kept here. 'Validated finding' means a supported hypothesis in a Confirmed record. The full provenance header is required when a record is Confirmed or cited; other notes carry one line. After the trial, a reviewer that did not operate the method evaluates it before I decide."
