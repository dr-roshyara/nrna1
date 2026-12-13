# MEM-07 — tactical design, part 1: structure (decisions 1–3)

**Status: DRAFT — not reviewed, not approved.** PD-Architect, 2026-12-13.
**Scope, as the Principal set it: decisions 1, 2 and 3 only.** Aggregate boundary · value objects · state transitions.
**Explicitly deferred:** 4 (where the decision lives) · 5 (the ledger path) · 6 (the port to Governance) · 7 (domain events) · 8 (out-of-R1 list). **Nothing below depends on those four being settled.**

---

## Decision 1 · Is the application its own aggregate?

### The options

| | Option | Trade-off |
|---|---|---|
| **A** | **`MembershipApplication` is its own aggregate**, inside the Membership context | its own lifecycle and its own concurrency; the membership aggregate is never touched by a draft |
| B | The application is part of the **Membership aggregate** | one aggregate per person, but draft edits and completeness checks would load and lock the membership — and the membership does not exist yet at draft time |
| C | The application lives in a **new bounded context** | a new context for one workflow, which the role may not invent; and ownership of "membership" would sit in two places |

### Recommendation: A — its own aggregate, in the Membership context

**Three reasons, each from the record rather than from taste:**

1. **The lifecycles are different objects.** The application ends at a decision and an effective date. The membership is a **term over time** with its own states (Admit / Renew / Suspend / Restore / End, `Membership` in the baseline). **An aggregate is a consistency boundary for one lifecycle** — these are two.
2. **They exist at different times.** At draft, **there is no membership** to attach to. Option B would require an aggregate that exists before its own subject does.
3. **C is not available.** The role may not invent a bounded context (`CAP-12`'s exactly-one-owner rule; the six-role adoption's *role ≠ bounded context*). **Membership owns the application because Membership owns admission.**

**What A commits us to, stated plainly:** the application's identifiers and invariants are its own, and **the transition from decided to recorded membership is a boundary crossing** — which is exactly what deferred decision 5 must design. **A makes 5 a real design question instead of a method call on one object.**

---

## Decision 2 · The value objects

### Settled by your decisions E1–E6

| Value object | What it is | Which decision fixes it |
|---|---|---|
| **`ApplicationId`** | the application's own identity | 1 (own aggregate) |
| **`ApplicantRef`** | an Identity `PersonRef` — **a reference, never a copy** of the person | **E1** — the person must already exist |
| **`OrganisationRef`** | the organisation applied to | **E1** — applications are organisation-scoped |
| **`SubmittedDeclaration`** | the applicant's assertion, with the moment it was made | **E3** — part of completeness |
| **`UnconfirmedScope`** | a requested unit or region, **not a placement** | **E3 + the accepted E7 condition** |
| **`RecommendationRecord`** | **who** recommended, **when**, and their note | **E4** — required, one nominated office |
| **`EffectiveDate`** | the date a decided membership begins | **E6** — at decision time; **that date or later, never earlier** |

### The one that carries the whole MEM-16 precedent

**`UnconfirmedScope` must be a distinct type from anything a placement uses.** If a requested unit is stored as an ordinary reference to an Organisation unit, then the distinction between *"the applicant says they belong here"* and *"the organisation has placed them here"* survives only in documentation — and the first query joins them together.

**Recommendation:** `UnconfirmedScope` is a value object that **cannot be used where a placement is expected**, and the type system carries the distinction rather than a comment.

### Deliberately not defined here

- **a decision reference** — its shape depends on **decision 4** (where the decision lives);
- **a rejection reason and its vocabulary** — deferred with the optional questions;
- **anything about withdrawal or expiry** — not in R1 (optional questions O1, O3, undecided).

---

## Decision 3 · The state transitions

**The five states are fixed by the record** (`TODO.md:22`); I am naming the transitions and the actors, not inventing states.

```
        ┌──────────────────────────────────────────────┐
        │                                              │
   ┌────▼─────┐   submit    ┌───────────┐  complete  ┌─────────┐
   │  Draft   │────────────▶│ Submitted │───────────▶│ Complete│
   └──────────┘             └─────┬─────┘            └────┬────┘
                                  │ returned               │ recommend
                                  ▼                        ▼
                            ┌───────────┐           ┌──────────────┐
                            │ Returned  │           │ Recommended  │
                            └─────┬─────┘           └──────┬───────┘
                                  │ resubmit               │ decide
                                  └──────▶ Submitted       ▼
                                                    ┌────────────┐
                                                    │  Decided   │
                                                    └──────┬─────┘
                                              favourable   │
                                                           ▼
                                                    ┌────────────┐
                                                    │ Effective  │
                                                    └────────────┘
```

| Transition | Actor — from your decisions | Reversible? |
|---|---|---|
| Draft → Submitted | **the applicant** (E2: self-service) | no |
| Submitted → Complete | **Membership** applies the completeness rule (E3) | no |
| Submitted → **Returned** | **Membership**, for detail | **yes — the one loop** |
| Returned → Submitted | **the applicant**, after amending | — |
| Complete → Recommended | **the nominated office** (E4) | **no** |
| Recommended → Decided | **Governance** (E5) | no |
| Decided (favourable) → **Effective** | Membership, recording via the ledger | no |

**The design rule, stated so it can be challenged:** **exactly one loop exists — Returned → Submitted.** Every other transition is forward-only. A recommendation cannot be un-made, a decision cannot be un-taken, and an effective date cannot be moved earlier.

### The question this exposed, which your decisions did not answer

**How many times may an application be returned and resubmitted?**

Your E3 fixed *what completeness means*; it did not fix **what happens when the applicant keeps failing it**. Unlimited returns let an application cycle forever and never reach a decision — a queue that cannot drain. A limit (say two returns, then the application closes) is a business rule, and **I will not choose it**.

**This is a new essential question, raised by the tactical design, and it returns to the Principal: E8 — is the Returned → Submitted loop bounded, and if so, what happens when the bound is reached?**

Until it is answered, the loop is modelled as **unbounded**, and that is recorded as a known gap rather than a design choice.

---

## E8 — recommendation (PROPOSED, not decided)

**The question:** how many times may an application be returned and resubmitted?

| Option | Trade-off |
|---|---|
| A · Unbounded | a queue that can never drain; applications cycle forever and never reach a decision |
| **B · A fixed number — two returns — then the application closes** | simple, testable, no configuration; a third failure ends it and the person may start a **new** application |
| C · Time-bounded — the application lapses after N days | adds expiry, which is **O3** (recorded, undecided) and needs a scheduler |
| D · Configurable per organisation | that is **MEM-08**, which *depends on* MEM-07 — it cannot be R1's rule |

**Recommendation: B — two returns, then the application closes.**

**And a structural consequence that must be seen before it is chosen:** B adds a **terminal state**. Today's model has five states and one loop; `Closed after returns` would be a sixth. **That is a change to Decision 3**, and it is the kind the review is being asked to catch — so it is recorded here rather than introduced quietly.

*(Answering E8 is a business rule. This section records a recommendation; the Principal decides.)*

---

## What this part does not settle

| # | Deferred | Consequence |
|---|---|---|
| 4 | Where the decision lives (Governance's record, or the application's) | the `DecisionRef` type stays undefined; **this is the sharpest ownership question left** |
| 5 | How the ledger is reached | Decision 1 makes this a **boundary crossing**, so it needs its own design |
| 6 | The port to `AuthorityCheck` | how "who may decide?" is asked, and what happens when the answer is unavailable |
| 7 | Domain events | what other contexts may learn, and when |
| 8 | Out-of-R1 list | invitation, assisted entry, withdrawal, expiry, fees — **named so they cannot appear by accident** |

## The review requirement for this part

A reviewer should challenge:

1. **Is `MembershipApplication` genuinely a separate aggregate**, or is Decision 1 a convenience that splits an invariant that should be whole?
2. **Is `UnconfirmedScope` actually enforced as a distinct type**, or merely documented?
3. **Are the states exactly the five the record names**, or has a sixth been smuggled in (`Returned` and `Effective` need to be justified as states rather than as transition results)?
4. **Does any transition give Membership a decision** that E5 reserved to Governance?
5. **Is E8 genuinely unanswered by the record**, or is the bound already decided somewhere?

---

## What this document is not

Not reviewed. Not approved. **It settles structure only**, and it raises one new essential question rather than resolving it. The boundary-crossing design (decisions 4–8) does not begin until this part is reviewed and E8 is answered.
