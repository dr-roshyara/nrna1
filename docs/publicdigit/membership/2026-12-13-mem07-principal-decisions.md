# MEM-07 — the Principal's decisions on E1 … E7

**Status: DECIDED — the Principal, 2026-12-13, verbatim: *"accept the recommendations"*.**
This closes the discovery gate. **It authorises the tactical design; it does not authorise implementation.**

---

## 1 · The act

| Requirement | Record |
|---|---|
| **Issuer** | **the Principal**, as product authority |
| **Exact wording (verbatim)** | ***"accept the recommendations"*** |
| **Date** | **2026-12-13** |
| **Scope** | the seven essential business questions for MEM-07, as answered in `2026-12-13-mem07-essential-questions-recommendations.md` |
| **Source** | `PRINCIPAL INSTRUCTION — SOURCE IDENTIFIED IN CONVERSATION; REPOSITORY PROVENANCE LINK NOT ESTABLISHED` |

---

## 2 · The seven decisions

| # | Decision | Basis it now rests on |
|---|---|---|
| **E1** | Any person holding an Identity `PersonRef` may apply, **to a named organisation** | tenancy; `S-4` needs a person to attest |
| **E2** | **Self-service** — the applicant submits the application themselves | the record's own words: *"a person applies"* |
| **E3** | **Complete = the minimum the ledger and the decision need**: person reference · organisation · requested scope (recorded **unconfirmed**) · the applicant's declaration | the floor `S-4` and a decider require; configuration is MEM-08's |
| **E4** | A **recommendation is required**, recorded with *who* recommended and when; for R1 **one nominated office** per organisation | *recommendation* is a recorded state; a configurable chain is MEM-08 |
| **E5** | **Governance decides**, via `AuthorityCheck` (K-5); for R1 **a single named competence** — the organisation's admission authority | authority belongs to Governance; Membership must not decide admission |
| **E6** | The **effective date is set at decision time — that date or later, never earlier** | history is never invented (MEM-16; D-177 §3) |
| **E7** | MEM-07 sits **after Governance S3-1e and Membership completion, before Newsletter R1** | the minimum capability is Membership → Newsletter; Governance S3 is already sequenced ahead |

---

## 3 · The condition that came with E7 — accepted with it

**E7 = A carries an explicit condition, and accepting the recommendation accepts it.** Recorded here so it is not discovered later:

> **The application may name a unit or region before Organisation S4 exists, and that is recorded as UNCONFIRMED information — never a placement** — on the MEM-16 precedent (a supplied unit is *"unconfirmed placement information, never a placement"*).

**This is not a new decision.** It is the pre-existing precedent applied to a new case, and it is now the accepted basis for R1 running before Organisation S4.

---

## 4 · What is now authorised — and what is not

**Authorised:** the **tactical design** of MEM-07 (aggregate boundaries, states, the `RecordAttestedMembership` invocation, the `AuthorityCheck` call, the unconfirmed-scope handling).

**Not authorised:**
- implementation, or any `app/**` change;
- a Build Authorisation — none exists, and the tactical design does not create one;
- **any change to D-351**. E7 places MEM-07 in the order, but **the order is a recorded decision I may not edit**; amending it is a separate Principal act;
- **MEM-08 or MEM-10** — both depend on MEM-07 and neither has been decided;
- a decision-register entry — **no D-number has been created**, and whether these seven should be registered there is a Principal decision (§6).

---

## 5 · What the tactical design must now respect

1. **No new ledger.** A favourable decision records through **`S-4 RecordAttestedMembership`** — not a second write path.
2. **No second identity model.** `PersonRef` from Identity; an applicant is not a new kind of person.
3. **No placement.** A named unit is unconfirmed until a placement act.
4. **No decision by Membership.** Step 5 routes to Governance's `AuthorityCheck`.
5. **The five states are fixed:** draft → submit → completeness → recommendation → decision → effective date.
6. **The invitation path does not exist** (E1 rejected it), and **the assisted path does not exist** (E2 rejected it). Neither may appear in R1 by accident.

---

## 6 · Two things the Principal may still want to decide

| # | Question | Why it is not mine |
|---|---|---|
| **P-1** | **Should these seven decisions be registered as a D-number?** `D-557` is next free. The register is the estate's durable home for decisions; these currently live only in this document. | registering a decision is a Principal act, and DR-9 previously forbade creating one for the *governance* work — this is different work, so the ruling does not automatically extend |
| **P-2** | **Amend D-351** to place MEM-07 in the order, or leave the order untouched and treat E7 as sequencing guidance? | D-351 is a recorded decision; editing it is not an architect's act |

---

## 7 · Provenance and limits

1. **Conversation-borne**; no repository record links the instruction to this document — **RB-26 unchanged**, and it now applies to **product** decisions as well as governance ones.
2. **The decision rests on recommendations whose labels you accepted.** E3, E4 (the *who*), E5 (the competence) and E7 are **judgement**; if the tactical design reveals that one of them does not survive contact with the model, **it returns to the Principal rather than being quietly adjusted**.
3. **This document decides nothing further.** It records what was decided and what follows.
