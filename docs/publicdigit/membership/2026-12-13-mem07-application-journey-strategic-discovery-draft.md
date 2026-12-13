# MEM-07 — membership application journey · strategic discovery DRAFT

**Status: DRAFT — a design in discovery. NOT a design. NOT reviewed. NOT approved.**
**Prepared under the PD-Architect role** (accepted 2026-12-13; activated 2026-12-13), by a session in which the Principal asked for the design.
**Role boundary honoured:** this document hands over **options and questions**, not decisions. Every reserved question is marked for the Principal.

> **✅ GATE NO LONGER BLOCKED — the seven essential questions were answered by the Principal on 2026-12-13** (*"accept the recommendations"*): `2026-12-13-mem07-principal-decisions.md`. **The tactical design is now authorised; implementation is not.**
>
> *The paragraph below is the state at discovery and is preserved as history.*
>
> **THE GATE OUTCOME WAS `BLOCKED`.** Seven **essential** business questions are unanswered (§6). They are not omissions — they are the business decisions the record itself flags as `NEEDS_BUSINESS_DECISION`. **This role may not answer them.** Until they are answered, the tactical design cannot begin and no plan can be honest.

---

## 1 · The business outcome, as the record states it

> `docs/publicdigit/DEVELOPMENT-STATUS.md:207` — *"a person applies, the organisation decides, the membership is recorded authoritatively."*

That is the acceptance criterion. Not "there is a form". The chain completes only when the **authoritative** membership exists.

**Story:** `PBDIGIT-402`. **Status:** `NEEDS_BUSINESS_DECISION`.

---

## 2 · What the record already fixes — verified, not assumed

| Fact | Source | Consequence for this design |
|---|---|---|
| The journey's states are **draft → submit → completeness → recommendation → decision → effective date** | `TODO.md:22` | I do not invent a state model; I work with the one recorded |
| **Membership owns the steps; Governance owns the authority** | `TODO.md:22` | Two contexts, one journey — the split is the design |
| Dependencies: `GOV-*`, `ORG-*`, `ID-04` | `TODO.md:22` | Identity must issue a `PersonRef` before a person can apply |
| **"Not covered: acquisition by application"** — S-4 covers attested recording, S-5 covers import | `DEVELOPMENT-STATUS.md:148` | The journey is genuinely unbuilt, not a rework |
| **"Must not duplicate S-4, S-5 or PBDIGIT-445"** | `DEVELOPMENT-STATUS.md:150` | **A favourable decision must record through the existing `RecordAttestedMembership`** — not a second write path to the ledger |
| **MEM-16 precedent:** a supplied unit is *"unconfirmed placement information, never a placement"* until an explicit act | `TODO.md:24` | The same discipline applies if an application names a unit before Organisation S4 exists |
| **D-351** places Newsletter R1 before Organisation S4 | `implementation-roadmap.md:52` | Where MEM-07 sits in the order is **not yet decided** (§6, E7) |
| Membership standing reaches other contexts **through K-4**, never by a direct read | baseline `:166` | The journey's outcome becomes visible only through the published contract |

---

## 3 · What this design must not do

1. **Not a new ledger.** The authoritative record is the existing `RecordAttestedMembership` (S-4). The application produces an **intent and an authority**, then invokes it.
2. **Not a second identity model.** `PersonRef` comes from Identity; an applicant is not a new kind of person.
3. **Not a placement.** If the application names a unit or region before Organisation S4, that is **unconfirmed information**, on MEM-16's precedent.
4. **Not a decision-maker.** The journey **routes** to Governance's `AuthorityCheck`; it does not judge who may decide.

---

## 4 · The flow, as far as the record permits

```
  applicant                    Membership                       Governance
     │                             │                                 │
  1  draft ─────────────────────▶  (owned by the applicant)          │
  2  submit ────────────────────▶  received                          │
  3  completeness ──────────────▶  complete / returned for detail    │
  4  recommendation ────────────▶  recommendation recorded ─────────▶ routed for decision
  5  decision ──────────────────◀──────────────────────────────────  AuthorityCheck + decision
  6  effective date ────────────▶  RecordAttestedMembership (S-4)   │
```

**What is deliberately blank:** who may perform step 3 and step 4; whether step 4 is mandatory; who holds the authority in step 5; what the effective date is anchored to. **Those are the business questions, and they are not mine to fill.**

**One architectural observation I will defend:** steps 1–4 are **Membership's**; step 5 is **Governance's**; step 6 is **the existing S-4 call**. Any design that lets Membership decide, or Governance write the ledger, has crossed the ownership line that the whole context model rests on.

---

## 5 · Ownership and contracts

| Element | Owner | Contract |
|---|---|---|
| Application lifecycle (draft … completeness) | **Membership** | internal to the context |
| Recommendation | **Membership**, recording *who* recommended | |
| **Decision** | **Governance** | `AuthorityCheck` (K-5) |
| Person identity | **Identity** | `PersonRef` |
| Belonging / unit, if named | **Organisation** | K-4 — and **unconfirmed** until a placement act |
| The authoritative membership | **Membership** | via S-4, the only write path |
| Visibility to other contexts | **Organisation** | K-4 |

---

## 6 · The essential questions — these block

**Each is a business rule. This role records them and names who must answer: the Principal.**

| # | Question | Why it blocks |
|---|---|---|
| **E1** | **Who may apply** — anyone with an Identity `PersonRef`, only by invitation, or only within an organisation's scope? | determines the entry condition of the whole journey and the `ID-04` dependency |
| **E2** | **Self-service or assisted** — does the applicant submit the application themselves, or does an administrator enter it? | decides whether this is a person-facing route at all, which is the story's premise |
| **E3** | **What makes an application complete** — which fields are required before it can be considered? | step 3 has no rule; without it "completeness" is a screen, not a state |
| **E4** | **Who recommends, and is a recommendation required** before a decision? | the record lists both steps; whether 4 is mandatory changes the lifecycle |
| **E5** | **Who holds the decision authority**, and under which Governance rule? | `AuthorityCheck` needs a competent office; without it step 5 has no owner |
| **E6** | **What is the effective date anchored to** — decision date, a nominated start, or the applicant's request? | determines whether backdating or future dating is possible, which is a membership-integrity question |
| **E7** | **Where does MEM-07 sit in the delivery order** relative to D-351 (Newsletter R1 before Organisation S4)? | an application that names a unit before S4 relies on MEM-16-style unconfirmed information; the Principal must accept that or sequence differently |

## 7 · The optional questions — recorded, not blocking

| # | Question | Why it does not block |
|---|---|---|
| O1 | Can an applicant withdraw, and at which states? | affects a path, not the core chain |
| O2 | Can a rejected applicant reapply, and after what interval? | policy on repetition |
| O3 | Does an application expire if not decided? | operational hygiene |
| O4 | Are attachments or supporting evidence required? | storage and review burden, not lifecycle |
| O5 | Notifications at each transition? | Communication's concern, and it has no R1 journey step yet |
| O6 | Is there a fee? | Finance; MEM-17 is separately `NEEDS_BUSINESS_DECISION` |

---

## 8 · What happens once the essentials are answered

| Step | Work | Owner |
|---|---|---|
| 1 | The Principal answers **E1–E7** | **Principal** |
| 2 | Tactical design: aggregate boundaries, states, the S-4 invocation, the `AuthorityCheck` call | PD-Architect |
| 3 | **Independent review under RB-17** — this document and the tactical design | PD-Reviewer, fresh session |
| 4 | EP-01 plan; admission entries; activation is already done | PDGE + Principal |
| 5 | **Build Authorisation** for the slice | **Principal** |
| 6 | Implementation, test-first | PD-Implementation-Engineer |

**Nothing at step 2 is authorised until step 1 is answered.** A tactical design built on invented rules is the most expensive kind of rework: it looks finished.

---

## 9 · This design's own review requirement

Per the role's mandate, this document names what a reviewer should challenge:

1. **Does it duplicate S-4, S-5 or PBDIGIT-445?** — the record's explicit prohibition.
2. **Does it place decision authority in Membership?** — the ownership line §4 rests on.
3. **Does it treat a named unit as a placement** before Organisation S4?
4. **Are E1–E7 genuinely business decisions**, or are any of them derivable from the record? *An unnecessary question wastes the Principal's time as surely as an invented answer wastes the build.*
5. **Is anything in §4 presented as settled that the record does not settle?**

---

## 10 · What this document is not

Not a tactical design. Not a plan. Not approved, not reviewed. **It answers nothing and decides nothing.** Its whole value is that it **separates what the record already determines from the seven things only the Principal can decide** — so the next conversation is about the business, not about the code.
