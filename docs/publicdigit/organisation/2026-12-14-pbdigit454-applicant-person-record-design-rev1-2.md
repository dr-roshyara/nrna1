# PBDIGIT-454: the Organisation person record for a person who joins by application (design, Rev 1.2)

**Status:** DRAFT **Rev 1.2**, for re-review. Rev 1.2 is Rev 1.1 (sha256 `d9ad8f268d665f79af2135cd861949023ced943a45764310bdb0db70442e9c65`, `794d4ec0f`) **plus the D-614 annotation below**; the rest of the text is unchanged. **Design only** (D-581 (1)): no slice plan, no tests, no code. This document offers options with a recommendation; **nothing here is decided.**

**Revises** Rev 1.0, `docs/publicdigit/organisation/2026-12-14-pbdigit454-applicant-person-record-design.md` (sha256 `feefa4abf08dd0fa7e6c1468bd29ac6e0543f978a5b327c515f2f7af98f0d8eb`, `6a1526d54`). Rev 1.0 stays byte-exact for the review trail.

**Answers** RV-20261214-06 (REVISE AND RESUBMIT; `docs/publicdigit/reviews/2026-12-14-RV-20261214-06-pbdigit454-person-record-design-review-report.md`, sha256 `d518e934a1c34e66fcacb301373bd3768f08755bbfe63e22c27a4eb7267a5d99`, filed in `674ee8699`).

**Author:** PD-Architect (AST-024). **Date:** 2026-12-14.
- **Owner of the capability:** Organisation (person records and contacts; D-101, D-354, D-389).
- **Other contexts affected:** Identity (references and bindings); Membership (MEM-07, as a consumer only).

**Authority:** D-597. Its literal scope is in question; see RF-2.
**Plan:** `docs/plans/20261214-1059-pd-architect-three-design-revisions-plan.md`.
**Test first:** the acceptance checks (Appendix A) failed before this file existed, and pass now.
**Risk tier:** unchanged, R2 for the paths named in Rev 1.0. Option B′ (§4) touches no Identity path.
**Engineering briefing:** skipped. EKS-85 is suspended for Session A (EKS-127).

> **Recommendation changed.** Rev 1.0 recommended Option A (self-registration with a new Identity self-link). Under the review's verified evidence, **this revision recommends Option B′** (§4): a self-service request recorded by Organisation, then confirmed by an officer through the **existing** claim. Reasons:
> - under A, a duplicate person becomes **irreparable** (F-01);
> - A's main safeguard **cannot be enforced** by Identity (F-03);
> - A needs **five Identity amendments** and a change to a closed list (F-02, F-04).
>
> B′ needs none of these. **Its cost is an officer act before the person can apply**, and whether D-562 allows that is a question for the Principal (RF-1), not a matter settled here.


---

## Rev 1.2 annotation: the Principal's rulings (D-614, register §11.384)

**D-614 (1) (verbatim answer: "Yes, use B′ (Recommended)")**
- **Q-P0 = B′.** RF-1's third part is ruled: an officer step may precede an application.
- **Q-P5:** the officer review is the duplicate safeguard (option (a) with B′).
- **Q-P1 / RF-3 lapse** (they were for A only).
- §4.4's recommendation is therefore the ruled option. §4.2's A column and §5.1 remain as the record of what was compared.

**D-614 (2) ("Yes, with retention rules (Recommended)")**
- **RF-2 = yes** for Organisation records of applicants who are never admitted.
- **Q-P4** (retention) stays essential before production, with DEP-P2.
- The Identity-operation part of RF-2 lapses with A.

**D-614 (3) ("When they use the code (Recommended)")**
- **Q-P3:** the contact counts as verified once a claim delivered to it is redeemed (§5.3).

**RF-1 parts 1 and 2 (not ruled; the Identity steward's advice was not obtained). Is a ruling still needed under B′?**
- **Part 1** ("was D-562 meant to cover a person with no reference in O?"):
  - under B′, the person **holds** an organisation reference, bound by redemption, **before** applying. D-562's literal condition, "any person holding an Identity `PersonRef`", is then met at the moment of applying;
  - **in my view no ruling is still needed for R1.**
- **Part 2** ("does the request count as E1's rejected 'second way to become known'?"):
  - D-614 (1)'s question described the request and the officer step in full, and the Principal chose it. I read that as accepting this way of becoming known;
  - **in my view no further ruling is needed**, provided the re-review agrees with that reading.
- **Both stay as challenge points for the re-review** (§11, points 8 and 9).

**R-M1** goes into MEM-07 part 1's next revision (Rev 2.4), not here.

### Still open, as plain business questions (for PDGE to put to the Principal)

**Business question BQ-1 (Q-P2): may a newcomer type in their own details to ask to join?**
- *Background:* today only an import or an officer can create a person's record in the organisation. Under B′ the newcomer fills in a short request (e-mail, optionally a name), and the organisation stores it as a record until an officer acts.
- *Also asked:* should the record show that **the person supplied the e-mail themselves**? Today the record notes only which kind of entry last set it.
- **Options:**
  - **Yes, limited to join requests, and the record shows the person supplied the e-mail (Recommended):** the person does the typing; the officer only checks and sends the code.
  - **No, an officer types every newcomer's details** (option B): more work per joiner; no self-service form.
  - **Yes, but without showing who supplied the e-mail:** simpler, but the source of the address is lost for later questions.

**Business question BQ-2 (DEP-P6): how does the invitation code reach the newcomer?**
- *Background:* no route exists today to send an ordinary invitation code. Only the founding registrar's code has one: a Platform-owned delivery (`RegistrarCodeDelivery`), which refuses in production until switched on and in development writes to a file for `.test` addresses only (D-429 DD-5).
- **Options:**
  - **Follow the registrar's pattern: a Platform-owned delivery for invitation codes, with the same production lock (Recommended).** It reuses a reviewed pattern. Sending real e-mail is switched on later by its own decision.
  - **The communication part of the platform sends it.** It owns messages, but it would then carry identity secrets (the code), which it does not handle today.
  - **The officer hands the code over by hand in R1** (no building). This is the quickest, but the officer sees the code, and Q-P3's "the code proves the address" no longer holds, because the code did not travel by e-mail.

**RF-4:** not needed under B′. Recommended: no.

**Gate outcome (updated): BLOCKED for a slice plan** until BQ-1 and BQ-2 are ruled and Rev 1.2 is re-reviewed and accepted. **Q-P4 is required before production.**

---

## 00 · The four questions (D-593)

| Question | Answer |
|---|---|
| Which minimum-capability step does this advance? | The join between step 1 (Membership) and step 2 (Newsletter R1) of D-423: a person must be able to apply as an organisation reference, and, once admitted, be reachable by the newsletter. |
| Which decision authorises it? | **D-597** (design only). Whether its scope covers records made **before** admission, and an Identity operation, is **RF-2**. |
| Which dependency does it satisfy? | MEM-07 T0's prerequisite (RV-20261214-03 N-01; referral R-M1); DEP-J1; Newsletter R1 (C-5) for members admitted through MEM-07. |
| What is the evidence of completion? | This design reviewed (D-585) and accepted by the Principal, after the essential questions in §10 are ruled. The story's own evidence (PBDIGIT-454 Q4) belongs to the later slice. |

---

## 1 · Disposition of RV-20261214-06

**Disagreements:** none of substance. I verified each code claim myself (§2). **One nuance (F-05):** a claim issued **in answer to the person's own request** (B′) is not "invitation-only" in the sense E1 rejected, which made an invitation the condition of applying. It is still an officer gate before applying, and the decisions record says the invitation path "may not appear in R1 by accident". So it may appear only **by decision**. That is RF-1.

| Finding | Severity | Disposition | Where |
|---|---|---|---|
| F-01 | CRITICAL | **Accepted, verified.** `redeemOnce` refuses `PersonAlreadyBound` (INV-BND-2); `identity_bindings` is `UNIQUE (organisation_id, person_id)` with an immutability trigger. So option (a)'s remedy is barred. The exposed group is **every unbound imported member**, and R-X2 works per R. Q-P5 is reclassified **essential**; the options are re-derived without a forbidden remedy (§6) and enter the gate. | §4, §6, §10 |
| F-02 | MAJOR | **Accepted, verified.** The full amendment set for A is now listed: INV-BND-3 and INV-ID-4 (I-TDD-02, accepted under D-200); the migration header "WRITTEN only by redemption"; `claim_id NOT NULL`; the `ClaimRedeemed` outbox event and the audit row. | §5.1 (A) |
| F-03 | MAJOR | **Accepted, verified.** `identity_issued_references` holds (ref, organisation, entry, issued_at) and no provenance. Identity cannot tell "R from this registration" from an imported R. Two ways to establish the guard are stated, with the residual trust in the caller. | §5.1 (A) |
| F-04 | MAJOR | **Accepted.** An Identity-derived recording key would extend the closed `PlatformContext` list and put pressure on PR-2. **A and B′ now use an Organisation-generated request key.** No Identity-derived key is needed. The question remains only if someone prefers one (RF-4). | §5.2, §10 |
| F-05 | MAJOR | **Accepted** (with the nuance above). Each option's tension with D-562 and with E1's rationale is now stated even-handedly; neutral referral RF-1. | §4.3, §10 |
| F-06 | MODERATE | **Accepted.** Explicit referral RF-2: records for people never admitted, and (A only) an Identity operation. | §00, §7, §10 |
| F-07 | MODERATE | **Accepted.** The third-party risk of a mistyped or wrong address is stated in Q-P3. | §5.3 |
| F-08 | MINOR | **Accepted.** `IssueBootstrapClaim`, Platform's `IdentityFoundingRegistrar` and the prohibited claim-first registration (I-7, D-244 (4)) are listed. None reaches a newcomer. | §2 |
| F-09 | MINOR | **Accepted.** D-392 (10) is cited, not (3). Imported members' R reaches Membership through the import. | §6, §8 |
| F-10 | MINOR | **Accepted.** `ContactSource` would change meaning, from *which command* to *who supplied*. Listed as an amendment. | §5.3 |
| F-11 | MINOR | **Accepted.** `Bound(R)` with no record carrying R is handled: refuse, report, create nothing. | §5.2 |

---

## 2 · What exists (verified 2026-12-14)

| Piece | What it does | Evidence |
|---|---|---|
| R is minted only by `IssuedReferences::issue(O, E)` | idempotent per (O, E); stored in `identity_issued_references (ref, organisation_id, entry_ref, issued_at)`, immutable; **no record of why R was issued** | migration `610000`; `IssuedReferences.php` |
| Callers of `IssueReference` | Organisation's `IdentityPersonReferences` (records); **Platform's `IdentityFoundingRegistrar`** (the founding registrar's entry, before Organisation adopts it) | RV-06 §5, verified |
| Bindings | the **only** write is `PostgresClaims::redeemOnce`. It refuses a second R of O for one Person (`PersonAlreadyBound`, INV-BND-2), and writes the `ClaimRedeemed` outbox event and the audit row `claim-redeemed` | `PostgresClaims.php:252-268` |
| Binding table | `UNIQUE (organisation_id, person_id)`; `claim_id uuid NOT NULL`; an immutability trigger; header "WRITTEN only by redemption (I-3). Never changed or deleted (INV-BND-3)" | migration `620000:17, :60-86`; `630000` dropped only the foreign key |
| Rules | **INV-BND-2:** a Person is bound to at most one R of O. **INV-BND-3:** created only by redemption, never edited. **INV-ID-4:** an Account is bound only through redemption or claim-first registration. Accepted under **D-200** | I-TDD-02 :203, :213 |
| Claims | `IssueClaim`: an officer with `manage-claims` evidence invites the person recorded as E to bind. **`IssueBootstrapClaim`**: provisioning, founding registrar only, production-locked | A1, D-196, D-363 (1) |
| Claim-first registration | designed (I-7) but **prohibited** (D-244 (4)) | I-TDD-02 :549 |
| `ActingRef` / `BindingResolution` | read only: `Bound(R)` / `NotBound` / `Ambiguous` / `Unavailable` | D-363 (2) |
| `PlatformContext` | a closed enum, one case (`ReferenceGeography`): "adding a context is a decision, not a configuration" | `Identity/Domain/PlatformContext.php` |
| Organisation's S-3 use cases (`RecordPerson`, `SetContactEmail`, …) | no actor-facing caller until S-5 (Q-S3-9 a) | `OrganisationServiceProvider.php:59-60` |
| `ContactSource` | records **which command** last set the contact | Q-S3-7a |
| Retention | a retention and erasure decision is required before any real personal data | S-3 acceptance |

**Answer to "any other route?" (F-08):** none of the routes above reaches a person never recorded in O. A newcomer has no R in O and cannot be bound to one. The central claim stands (RV-06 (a), verified).

---

## 3 · Requirements

PR-1 … PR-9 are unchanged from Rev 1.0 §3. One requirement is added, derived from existing rules:

| ID | Requirement | Source |
|---|---|---|
| PR-10 | **No design may create a state that existing rules make irreparable.** A binding can never be edited or ended (INV-BND-3), and a second binding is refused (INV-BND-2). Any design that can bind a person to the wrong R, or to a second record, must prevent it *before* the binding. | INV-BND-2, INV-BND-3; ending a binding is deferred (I-TDD-02) |

---

## 4 · Options

### 4.1 "After admission" is excluded
Unchanged from Rev 1.0 §4.1, and confirmed by the review: re-keying would need a second membership write path (D-589).

### 4.2 The three options

| | **A: self-registration with a new Identity self-link** | **B: officer-mediated, officer types the record** | **B′ (recommended): self-service request, officer-confirmed claim** |
|---|---|---|---|
| **How** | The person registers and gives a contact. Organisation records them; Identity issues R and **links the signed-in person to R** (new operation). The person then applies as R. | The person asks an officer. The officer records them; Identity issues R. The officer issues a claim and the person redeems it. The person then applies as R. | The person submits a **request to join O's records**, with a contact. Organisation records it (`RecordPerson`, self-service caller) and Identity issues R. **An officer looks at the request against O's own records**, then issues the existing claim for the right entry. The person redeems it and applies as R. |
| **New Identity capability** | **yes** (§5.1): five amendments | none | **none**: claim and redemption unchanged |
| **Duplicate person (an unbound imported member asks again)** | **irreparable** once linked (F-01): no binding can be ended or moved | caught by the officer before any binding | **caught by the officer before any binding**. The officer issues the claim for the **imported** entry; the request record is retired (§6) |
| **Taking over another's record** | rests on a guard Identity cannot enforce alone (F-03) | not possible: the claim is issued by an empowered officer for a named entry | not possible: as B |
| **Officer act before applying** | none | yes, including data entry | **yes**, a confirmation only; the person supplies the data |
| **Claim delivery to the person** | not needed | **needed**: no channel exists for ordinary claims (only the registrar's, D-429 DD-5) | **needed**: as B (DEP-P6) |
| **Records for people never admitted** | yes (RF-2) | yes, made by an officer | yes (RF-2) |

**Option C** (link on admission) stays excluded, as in Rev 1.0.

### 4.3 Each option against D-562 and E1's rationale (F-05)
- **D-562's text:** "Any person holding an Identity `PersonRef` may apply, to a named organisation. There is no invitation path in R1."
- **E1's rationale** (accepted 2026-12-13): it rejected invitation-only because it "adds an invitation mechanism … and a second way to become known to an organisation", and it assumed "a person Identity already knows".

How each option sits against them:
- **A** adds no officer step, which fits "any person … may apply". But **self-registration is itself a new way to become known to an organisation**, the thing E1's rationale counted against invitation-only. A also widens Identity's binding rule.
- **B and B′** use the existing claim, which **is an invitation in Identity's own words** (`IssueClaim`: "invites the person recorded as E to bind"). The decisions record says the invitation path "may not appear in R1 by accident". B′ differs from invitation-only in that the **person** starts it, and anyone may ask. It is still an officer step before applying.
- **Neither option is clean.** D-562, read literally, makes *holding* a `PersonRef` the condition. It does not say whether people with no reference in O were meant to be able to apply. That is **RF-1**, for the Principal, with Identity's steward advising.

### 4.4 Recommendation (changed from Rev 1.0)
**B′ for R1**, because:
- it creates nothing irreparable (PR-10);
- it needs no Identity amendment (F-02 and F-03 disappear);
- it needs no Identity-derived key (F-04 disappears);
- a human sees possible duplicates **before** any binding (F-01).

**Its costs:**
- an officer confirmation before the person can apply;
- a claim-delivery channel (DEP-P6);
- RF-1 must allow an officer step under D-562.

**If RF-1 rules that no officer step may precede an application,** B and B′ are out. A then needs RF-3, RF-4 and an essential Q-P5 answer that the code allows (§6). I would then recommend **deferring A** until Identity can end or merge a binding, not building A with an irreparable duplicate risk.

---

## 5 · Detail

### 5.1 Option A's Identity operation, for comparison only (Q-P1, RF-3)
If A were chosen, the operation "link the signed-in person to their own new organisation reference" would amend **all** of these:
1. **INV-BND-3** ("created only by redemption") and **INV-ID-4** ("bound only through redemption or claim-first registration"), I-TDD-02, accepted under **D-200**;
2. the migration header "WRITTEN only by redemption (I-3)" (`620000:17`);
3. **`identity_bindings.claim_id NOT NULL`**: either the column becomes nullable with a provenance kind ("self-link"), or a synthetic claim is minted. Both change the provenance model;
4. the **event**: redemption writes `ClaimRedeemed`, which feeds Organisation's future consumer (S4). A self-link needs its own event, or reuses that one with a different meaning;
5. the **audit** row.

**The guard "R was issued in this same registration" (F-03).** Identity keeps no provenance for R. Two ways to establish it:
- **(i) one combined Identity operation**, "issue and link", that links **only if this call created R**. This refuses an entry that already had an R, such as an imported record. **Residual trust:** an imported record whose R issuance had failed (S-3 lets a record wait for R) has no R yet. If Organisation passed that entry, the combined call would mint R and link it. The guard would then rest on Organisation passing only self-registration entries, for example from a reserved key namespace. Organisation, not Identity, would hold that contract.
- **(ii) trust in the caller**, stated as such.

Either way, **the safeguard is partly Organisation's assertion, not an Identity invariant.** That is for Q-P1, on Identity's advice.

### 5.2 Option B′ in detail
- **Actor:** the signed-in person, for a named organisation.
- **Steps:**
  1. **Ask `ActingRef` for O:**
     - `Bound(R)` **and a record carries R** → nothing to create; the person may apply;
     - `Bound(R)` **and no record carries R** (F-11), for example the founding registrar before adoption → **refuse** with "your record in this organisation is not ready", report it to the organisation's officers, and **create nothing**;
     - `Ambiguous` / `Unavailable` → refuse.
  2. **`NotBound`:** record a request. `RecordPerson`, with an **Organisation-generated request key** (idempotent per submission, from a client-supplied idempotency token; **no Identity-derived key**, F-04), contact e-mail, optional name, **no member number**, **no import origin**. Then issue R (existing).
  3. **An officer reviews the request** against O's own records, with the same means officers use to look up a person today. **No automatic matching** (D-392 (10)). Then the officer either:
     - (a) finds no existing record → issues the existing claim for the **request's** entry; or
     - (b) finds the person already recorded, for example imported → issues the claim for the **existing** entry, and the request record is retired (§6).
  4. The person **redeems the claim** (existing `RedeemClaim`, page S-6d) and is `Bound(R)`. They may now apply (MEM-07 T0, R-M1).
- **Failure:** any step can be retried; nothing is bound until redemption (PR-7, PR-10).
- **Amendments:** Q-S3-9 (a) gains a self-service caller for `RecordPerson` (Q-P2); `ContactSource` gains a value (§5.3). **No Identity amendment.**

### 5.3 The contact (Q-P3)
- **Source:** typed by the person. Organisation never reads the Account's e-mail.
- **`ContactSource` change of meaning (F-10):** today it records **which command** set the contact. A value such as `self-supplied` would record **who supplied it**. This is a change of meaning to Q-S3-7a, listed for ruling with Q-P2.
- **Verification options:**
  - (i) accept as given in R1;
  - (ii) a confirmation link before the contact counts (needs a delivery channel, owned by Communication);
  - (iii) the Account's verified e-mail, through a new Identity published read.
- **Risk of (i), stated fully (F-07):**
  - a mistyped address makes the member unreachable;
  - a **wrong address**, by mistake or deliberately, sends the organisation's mail to a **third party** who never agreed to it. That bears on PR-8 and on the newsletter's legal basis, still open under D-210 (4) [LQ].
  - Under **B′** the officer's review is a natural point to confirm the contact (for example, by the claim's own delivery), which narrows the risk.
- **Recommendation:**
  - under B′, the contact counts once the person has **redeemed a claim delivered to that address**;
  - under A, (ii).
  - (i) is not recommended once real data exists.

### 5.4 MEM-07 (referral R-M1, unchanged in substance)
- T0 asks `ActingRef` for O and requires `Bound(R)`; `NotBound` means "ask to join the organisation's records first".
- **Add, from RV-03 N-01 and RV-06 F-01:** R-X1 and R-X2 work **per R**, not per human being. Under B′, the officer's review is what keeps one human to one R in O before any binding. Under A, nothing does (§6). This is P-2 in RV-03, for the Principal.

### 5.5 Never-admitted people (Q-P4, RF-2)
Their record stays, carries R and a contact, and is **not** in K-4, so they get no newsletter. Retention and erasure stay with DEP-P2 (PR-8). **Whether D-597 covers creating such records at all is RF-2.**

---

## 6 · Duplicate people (Q-P5, now essential)

**The risk (F-01, verified):**
- In R1, no ordinary claim-delivery channel exists, so **essentially every imported member is unbound**.
- If such a member obtains a second R through self-service, they can apply under it. R-X2 finds no membership for the new R, and the admit act creates **a second membership for the same human**: two K-4 entries, two newsletters.
- Once bound to the second R, **no remedy exists** (INV-BND-2, INV-BND-3; ending and merging bindings are deferred).

**Options, re-derived without a forbidden remedy:**

| | Safeguard | Works under | Against |
|---|---|---|---|
| (a) | **an officer reviews each request before any binding** | B′, B | an officer act per joiner (D-562, RF-1) |
| (b) | refuse self-service when the contact matches an existing record in O | A | an identity-matching rule on e-mail, which **D-392 (10)** forbids; it also discloses that a record exists |
| (c) | report possible matches to officers **before the admission decision**, with Governance's decider able to refuse | A | still a matching mechanism (D-392 (10)); and if the person is already bound to the second R, refusal leaves a dangling bound record (PR-10) |
| (d) | **defer A** until Identity can end or merge a binding | A | delays A; R1 then has no self-service path unless B′ is chosen |
| ~~(e)~~ | ~~accept and repair later by claim~~ | — | **barred** by INV-BND-2 and binding immutability (Rev 1.0's option (a), withdrawn) |

**Recommendation:** (a), which comes with B′. If A is chosen, (d).

---

## 7 · Boundaries checked (B′)

| Boundary | How B′ keeps it |
|---|---|
| D-589: no second admission path | the request and the claim grant nothing; admission is MEM-07 → the existing admit act after Governance's decision |
| D-210, baseline :165 | Membership receives R from Identity (`ActingRef`) for applicants. **Imported members' R reaches Membership through the import** (F-09). Membership never reads Organisation |
| D-389, D-446 | Organisation calls Identity only through its own ports (issue R) |
| Identity owns bindings | the binding is made only by redemption, as today: **no amendment** |
| D-392 (10): no alternative identity matching | the officer's review is a human judgement, not a mechanism |
| PR-2 | no Identity-derived key held by Organisation |

---

## 8 · Dependencies

| ID | Dependency | Owner |
|---|---|---|
| DEP-P1 | (A only) Identity's design and ruling of the §5.1 amendments | Identity / the Principal |
| DEP-P2 | the retention and erasure decision | Organisation / the Principal |
| DEP-P3 | MEM-07's next revision applying R-M1 | PD-Architect |
| DEP-P4 | pages: the person's request page; the officer's review and claim screen | Session B |
| DEP-P5 | K-4 R1 and Newsletter R1 | Organisation / Communication |
| **DEP-P6** | (B and B′) **a delivery channel for ordinary claims**; today only the registrar's exists (D-429 DD-5) | Identity or Communication; to be routed by the Principal |

---

## 9 · Not changed from Rev 1.0
- §1 (business need).
- PR-1 … PR-9.
- §4.1.
- The K-4 reasoning (PR-5).
- The exclusion of option C.

## 10 · Questions and gate outcome

| ID | Question | Options and recommendation | Class |
|---|---|---|---|
| **RF-1** | Was D-562 meant to cover a person with no reference in O? Does a self-service request count as E1's rejected "second way to become known"? May an officer step precede an application? | neutral; Identity's steward advises | **essential** |
| **RF-2** | Does D-597 authorise records for people who may never be admitted, and (A only) an Identity operation? | yes / no | **essential** |
| Q-P0 | A, B or B′ | **B′ recommended** (changed, §4.4); A only after (d) | essential |
| Q-P1 / **RF-3** | (A only) the self-link, with all five amendments (§5.1) and the guard's residual trust | — | essential if A |
| Q-P2 | a self-service caller for `RecordPerson` (amends Q-S3-9 a), and `ContactSource`'s change of meaning (F-10) | yes, limited to the request | essential |
| Q-P3 | the contact's verification | B′: counts once a claim delivered to it is redeemed; A: (ii) | essential |
| Q-P4 | retention of never-admitted people's records | with DEP-P2 | essential before production |
| **Q-P5 / RF-5** | the duplicate safeguard | (a) with B′; (d) if A | **essential** (was optional) |
| **RF-4** | may Organisation hold a key derived from a person-level Identity reference? (extends `PlatformContext`; PR-2) | **not needed** under this revision; recommended no | optional |
| R-M1 | MEM-07 T0 requires `Bound(R)` | referral | essential for MEM-07 |
| DEP-P6 | who builds claim delivery for ordinary claims | to be routed | essential for B or B′ |

**Gate outcome: BLOCKED for a slice plan** until RF-1, RF-2, Q-P0, Q-P2, Q-P3 and Q-P5 are ruled (plus Q-P1/RF-3 if A), and this revision is re-reviewed and accepted.

## 11 · Review requirement (RB-17; D-585 by tier, R2)
- **Artefacts:**
  - this file and Rev 1.0 (both hashes);
  - RV-20261214-06;
  - the code cited in §2: `PostgresClaims.php:240-268`, migrations `610000`, `620000` and `630000`, `IssuedReferences.php`, `PlatformContext.php`, `IssueClaim.php`, `RedeemClaim.php`, `ActingRef.php`;
  - I-TDD-02 :203, :213, :549;
  - D-200, D-244, D-392, D-562, D-597;
  - the E1 recommendation and the decisions record (2026-12-13).
- **Challenge points:**
  1. Is every finding F-01 … F-11 dispositioned truthfully?
  2. Is B′ a genuinely different option, or B relabelled? Is its officer review really not a "matching mechanism" under D-392 (10)?
  3. Is the changed recommendation justified by the evidence, and is §4.3 even-handed?
  4. Is §5.1's amendment list complete?
  5. Is the residual trust in (i) stated correctly?
  6. Does B′ satisfy PR-10?
  7. Is anything settled that belongs to the Principal?

8. (Rev 1.2) Is a ruling on RF-1 part 1 still needed under B′, given that the person holds R before applying?
9. (Rev 1.2) Does D-614 (1) answer RF-1 part 2 (E1's "second way to become known")?

**This design decides nothing, and accepts, approves and authorises nothing.**

## Appendix A · The acceptance checks
Rev 1.1 checks (still required) and the Rev 1.2 checks (written before Rev 1.2).

```python
"""Acceptance checks for PBDIGIT-454 person-record design Rev 1.1 (written BEFORE the revision)."""
import re, sys
try: t = open(sys.argv[1]).read().split("## Appendix A")[0]
except FileNotFoundError: print("FAIL: revision does not exist"); sys.exit(1)
f=[]
def need(c,m):
    if not c: f.append(m)
need("feefa4ab" in t and "d518e934" in t, "cites Rev 1.0 hash and the review hash")
for k in ["F-01","F-02","F-03","F-04","F-05","F-06","F-07","F-08","F-09","F-10","F-11"]:
    need(re.search(rf"^\| {k} \|", t, re.M), f"disposition row {k}")
for k in ["RF-1","RF-2","RF-3","RF-4","RF-5"]:
    need(k in t, f"referral {k} carried")
need("INV-BND-2" in t and "INV-BND-3" in t and "INV-ID-4" in t and "D-200" in t, "F-01/F-02 rule sources named")
need("claim_id" in t and "ClaimRedeemed" in t, "F-02 schema and event consequences named")
need("PersonAlreadyBound" in t, "F-01 code barrier named")
need(re.search(r"Q-P5[^\n]*essential", t), "Q-P5 reclassified essential")
need("PlatformContext" in t and "PR-2" in t, "F-04 named")
need("D-392 (10)" in t, "F-09 citation corrected")
need("third part" in t, "F-07 third-party risk")
need("IssueBootstrapClaim" in t and "IdentityFoundingRegistrar" in t and "claim-first" in t, "F-08 routes listed")
need("Recommendation changed" in t or "recommendation changed" in t, "changed recommendation stated plainly")
need("nothing here is decided" in t.lower() or "decides nothing" in t.lower(), "no decision claimed")
need("## Review requirement" in t or "Review requirement" in t, "review requirement")
print("\n".join("FAIL: "+x for x in f) if f else "PASS: all checks"); sys.exit(1 if f else 0)
```

```python
"""Checks for person-record Rev 1.2 (written BEFORE it): D-614 cited, open items made plain business questions."""
import sys
try: t=open(sys.argv[1]).read().split("## Appendix A")[0]
except FileNotFoundError: print("FAIL: Rev 1.2 does not exist"); sys.exit(1)
f=[]
def need(c,m):
    if not c: f.append(m)
need("D-614" in t and "d9ad8f26" in t, "D-614 and Rev 1.1 hash cited")
need("Business question BQ-1" in t and "Business question BQ-2" in t, "Q-P2 and DEP-P6 as business questions")
need("RegistrarCodeDelivery" in t, "DEP-P6 precedent cited")
need("RF-1 parts 1" in t and "still needed" in t, "RF-1 parts 1-2 assessed")
need("R-M1" in t and "MEM-07" in t, "R-M1 routed to MEM-07")
print("\n".join("FAIL: "+x for x in f) if f else "PASS: all checks"); sys.exit(1 if f else 0)
```
