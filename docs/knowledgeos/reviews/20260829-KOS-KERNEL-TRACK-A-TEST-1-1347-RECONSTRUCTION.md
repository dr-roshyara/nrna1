# Track A · Test 1 — the 13:47 reconstruction test

> **ANALYTICAL TEST · EVIDENCE ONLY · NOT AN ADJUDICATION.** Substitutes for no ruling. Wave 1 is untouched; no ruling field is filled. Result is checkable by re-reading the cited lines.

**Test origin:** `S1-F038` — *"What did we know at 13:47?"*, the corpus's own acceptance question, never run.
**Run:** 2026-08-29, by decision-support engineering (`authorized_to_act: false`).

---

## 1 · What "running" this test can and cannot mean

**KnowledgeOS is not implemented.** There is no system to query. So the test is run in the only form available and the only form that matters at this stage: **against the model as v1.1 specifies it.**

> **Test as run:** *Given only what v1.1 states is retained, can the question "what did we know at 13:47?" be answered for an admitted claim?*

A model that cannot **represent** the answer will not produce one once built. A model that can represent it may still fail in implementation — so this test can **fail decisively** and can only **pass provisionally**.

---

## 2 · Decomposition — what the question actually requires

To answer *"what did we know at 13:47?"* for claim **K** at past instant **T**, five things must be recoverable:

| # | Sub-question | What it needs retained |
|---|---|---|
| **Q1** | did K exist at T? | K's **creation time** |
| **Q2** | what epistemic state did K bear at T? | the **time of each state transition** |
| **Q3** | on what evidence, as at T? | the **time each evidence link was added** |
| **Q4** | on what justification, as at T? | the **time the justification path changed** |
| **Q5** | under whose authority, valid at T? | the authority reference **and its validity at T** |

---

## 3 · Evidence, per sub-question

### Q1 — creation time · **PASS**
§8, `KnowledgeCreated` effect column (l. 266): *"aggregate created; identity assigned; agency recorded; state set; **timestamped**."*
**Creation time is specified as retained.** Q1 is answerable.

### Q2 — transition time · **NOT SPECIFIED**
The other nine events' effect columns do **not** state a time:
- `BeliefRevised` (l. 268) — *"EpistemicState transitioned forward-only; prior state → History"*
- `KnowledgeSuperseded` (l. 272) — *"old state → History; forward-only"*

`History` (l. 216) — *"the forward-only revision log — **every prior state retained**; supersession never overwrites"*. It retains **states** and it is **forward-only**, so the model guarantees **order**. The member row does not specify a per-entry occurrence time.

⚠ **Order is not time.** Forward-only ordering answers *"which state came before which"*. It does not answer *"which state held at 13:47"*. **Q2 is not answerable from what the model states.**

### Q3 — evidence as at T · **NOT SPECIFIED**
`EvidenceAdded` (l. 267) — *"EvidenceLinks extended"*. No time. `EvidenceLinks` (l. 209) carries *"references + acquisition method + reliability conditions"* — **acquisition** method, not **admission** time.
So the current link set is recoverable; **the link set as it stood at T is not.**

### Q4 — justification as at T · **NOT SPECIFIED**
`JustificationPath` (l. 210) is retained as *"the record of reasoning"*, and `BeliefRevised` moves prior state to `History`. Same defect as Q2: the **sequence** is preserved, the **timing** is not stated.

### Q5 — authority valid at T · **NOT SPECIFIED**
`Authority` (l. 211) is a **Reference** — *"held by the Authority context, referenced by the aggregate"*. `INV-KOS-AUTHORITY-001` (l. 248) carries no temporal clause. `TemporalValidity` (l. 214) attaches to **the claim**, not to the grant.
**Q5 is not answerable from the core model.** *(Independently established at `S2-R-F001`; reproduced here by the same route.)*

---

## 4 · Result

| Sub-question | Verdict |
|---|---|
| Q1 existence at T | ✅ **PASS** — creation is timestamped |
| Q2 state at T | ⚠️ **NOT SPECIFIED** |
| Q3 evidence at T | ⚠️ **NOT SPECIFIED** |
| Q4 justification at T | ⚠️ **NOT SPECIFIED** |
| Q5 authority valid at T | ⚠️ **NOT SPECIFIED** |

> ## **RESULT: PARTIAL — 1 of 5.**
> **v1.1 specifies retention of *creation* time and does not specify retention of *transition* time.** Under the model as written, *"what did we know at 13:47?"* is answerable **only for a claim that has not changed since creation**. For any claim that has changed, the model guarantees the **order** of its states and not their **timing** — so the question is answerable up to *sequence*, not to *instant*.

### The differential signal
`KnowledgeCreated` **says** *timestamped*. Nine other events do not. **The model bothered to state it once**, which is evidence that its absence elsewhere is a specification fact rather than a typographical one.

---

## 5 · What this does **not** establish — applied against myself

⚠ **Not specified ≠ absent from the system.** v1.1 is the **core domain model**, not the whole architecture. Transition time may legitimately live in an event envelope, the Port Contract, or infrastructure — all outside the core by design. **This test cannot see there, and does not claim to.**

⚠ **Not a capability gap.** There is no running system, so nothing here demonstrates that KnowledgeOS *fails* at anything. What is demonstrated is narrower and still substantial: **a specification gap in the core model, at exactly the point three independent findings predicted.**

⚠ **It does not license `IMPLEMENT`.** My own standing rule holds: *absence from the inspected layer is not absence from the system.*

---

## 6 · Convergence — three routes, one location

| Route | Finding |
|---|---|
| **Measured** (`S1-F001`) | 0/20 authority grants carry temporal properties |
| **Criterion** (`S1-F034`) | *sufficient state* — what must be retained for a governed decision to remain answerable |
| **Shape** (`S1-F036`-A) | six temporal roles that *"must not be collapsed into one timestamp"* |
| **Test** (here) | the model retains **one** of those roles — creation — and does not specify the rest |

`S1-F036`-A's six roles map onto this result directly: *what was said* ≈ creation ✅; *what was evaluated* ≈ transition time ⚠; *what was valid* ≈ `TemporalValidity`, present but bound to the claim ✅/⚠; *what was observed · became effective · remains disputed* ⚠.

---

## 7 · Effect on the Session-2 implementation cluster

**No verdict is changed.** The six `IMPLEMENTATION QUESTION`s remain questions — but their **missing fact** is now sharper for the temporal subset:

| Was | Now |
|---|---|
| *"do surrounding contexts hold the temporal roles v1.1 does not name?"* | **unchanged — and this is still the question that decides it** |
| *"is there a temporal gap at all?"* | **answered: in the core model as specified, yes — for four of five sub-questions** |

**What would now settle it:** a single answer on whether transition time is retained anywhere in the architecture — event envelope, Port Contract, or infrastructure. That is a **lookup**, not research, and it is the same class as the four denotation questions in the Session-2 synthesis.

---

## 8 · Boundaries

No ruling entered · Wave 1 untouched · Session-2 findings not routed · Wave 2 not opened · second corpus sealed · nothing implemented · no law modified.

**Next Track-A tests, unrun:** the 18-case adversarial suite (`S1-F036`-J) · the representability test (`S1-F027`).
