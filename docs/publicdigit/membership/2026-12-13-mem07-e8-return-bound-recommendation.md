# MEM-07 — E8: how many times may an application be returned?

**Status: ✅ DECIDED — the Principal, 2026-12-13, verbatim: *"E8 = B, two returns"*.**
**Decision:** an application may be returned **twice**; after the second return the application **closes**, and the person may start a new application. **`Closed after returns` becomes a sixth state** in Decision 3.
**The recommendation below is preserved as it was written, before the decision.**

---

**Status as written: RECOMMENDATION — PROPOSED, not decided.** The Principal's instruction was *"answer E8"* without stating an answer, so this records **my recommendation**, not a Principal decision. **Nothing in the design adopts it as though chosen.**

**Why it is a separate document:** the tactical design part 1 is a **frozen artefact** under commission `RV-20261213-01` (hash `c49dfa74…`). Adding a section to it would have changed the hash the reviewer must verify. **I did that, caught it, and reverted it** — this file exists so E8 can be discussed without touching a frozen artefact.

---

## The question

`Returned → Submitted` is the one loop in the state model. **How many times may it go round?**

Your **E3** fixed *what completeness means*. It did not fix **what happens when an applicant keeps failing it**.

## The options

| Option | Trade-off |
|---|---|
| **A · Unbounded** | a queue that can never drain: an application cycles forever and never reaches a decision. Its author never learns, and the organisation's queue never closes |
| **B · A fixed number — two returns — then the application closes** | simple, testable, no configuration; a third failure ends it and the person may start a **new** application |
| **C · Time-bounded** — the application lapses after N days | adds expiry, which is **O3** (recorded, undecided), and needs a scheduler to run it |
| **D · Configurable per organisation** | that is **MEM-08**, which *depends on* MEM-07 — it cannot be MEM-07's rule without reversing a recorded dependency |

## Recommendation: B — two returns, then the application closes

**Why B rather than the others:**

- **D is not available** — it reverses the MEM-08 dependency, exactly the cost flagged when E3 was decided.
- **C adds a timer** — a scheduled job to expire applications, and O3 (expiry) is undecided. It would smuggle an undecided rule in through the back door.
- **A is a real operational failure**, not a policy preference: a return loop with no bound means an application can exist forever without ever being decided. **Nobody learns anything, and the queue never empties.**
- **B is one number, easily tested**, and it fails *closed*: after two returns the application ends, and the applicant may start again with a fresh application — which is a better outcome than an eternal loop, not a punishment.

## The consequence you should see before choosing

**B adds a sixth state.** The model has five states and one loop. `Closed after returns` would be the sixth — **a change to Decision 3**, which the review is currently examining.

**Two ways to avoid a sixth state, both worse:**

- Let a returned application sit in `Returned` permanently — a dead state that still looks live, and the queue still never drains.
- Reuse `Decided` for a closure — a decision was never taken, so that name would be false.

**So the honest answer is B *with* a sixth state**, not B without one. If a five-state model matters more than a bounded loop, **A is the alternative**, and its cost is a queue that cannot drain.

## What this does not change

- It does not alter E1–E7.
- It does not unblock part 2. **Part 2 still waits for the review of part 1 and for E8 to be decided.**
- It does not touch the frozen design, the commission, or any of the four frozen hashes.

## What the Principal is deciding

One line, either: **"E8 = B, two returns"** — and Decision 3 gains a terminal state, which the review will see; or **"E8 = A, unbounded"** — and the design records the draining risk as accepted.
