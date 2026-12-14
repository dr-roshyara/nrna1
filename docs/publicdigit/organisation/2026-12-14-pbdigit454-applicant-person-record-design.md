# PBDIGIT-454: the Organisation person record for a person who joins by application (design)

**Status:** DRAFT for independent review. **Design only** (D-581 (1)): no slice plan, no tests, no code. **The mechanism and the placement are not prescribed before review** (D-597). This document offers options with a recommendation; nothing here is decided.
**Author:** PD-Architect (AST-024). **Date:** 2026-12-14. **Owner of the capability:** Organisation (person records and contacts, D-101, D-354, D-389). **Other contexts affected:** Identity (references and bindings), Membership (MEM-07, as a consumer only).
**Authority:** D-597 ("Design is authorised, Organisation-owned, for creating or linking an Organisation person record (with a usable contact) for members admitted through an application … must not introduce a second membership admission path (D-589) and must not let Membership own Organisation data (D-210, baseline :165)"). Commissioned by PDGE on the Principal's "yes, send the jobs". The Principal's "yes, go ahead with the person-record design" (2026-12-14) starts it after the calendar design (`2d8b3e13a`).
**Risk tier (classifier):** **R2**. Paths assessed: `Organisation/Application/People/RecordPerson.php` (R2), `Organisation/Domain/People/ContactSource.php` (R2), `Identity/Application/ActingRef.php` (R2), `Organisation/Infrastructure/OrganisationServiceProvider.php` (R1). The slice plan reclassifies its own paths.
**Engineering briefing:** skipped. EKS-85 is suspended for Session A (EKS-127); Organisation and Identity have no package.

---

## 00 · The four questions (D-593)

| Question | Answer |
|---|---|
| Which minimum-capability step does this advance? | The join between step 1 (Membership) and step 2 (Newsletter R1) of D-423: a member gained by application must be reachable by the newsletter. |
| Which decision authorises it? | **D-597** (design only). |
| Which dependency does it satisfy? | DEP-J1 of MEM-07 part 1 Rev 2.3 (`fcf8caa2c`), recorded as PBDIGIT-454. Newsletter R1 end to end (C-5) for members admitted through MEM-07. |
| What is the evidence of completion? | This design committed, reviewed (D-585) and accepted by the Principal. The story's own completion evidence (PBDIGIT-454 Q4: an admitted applicant appears in K-4 with a usable contact) belongs to the later slice. |

---

## 0 · Summary

**The finding is larger than PBDIGIT-454 states.** Tracing the chain in the code shows:
- **A newcomer has no Identity reference in the organisation at all.** In this model, a person's organisation reference R is issued **only for an Organisation person record** (`IssueReference(O, E) → R`). A signed-in person is linked to R **only by redeeming a claim**, and a claim is issued only by an empowered officer.
- So a person who has never been recorded in the organisation has **no R there**. `ActingRef` answers `NotBound`.
- MEM-07's applicant **is** an R (D-562: "any person holding an Identity `PersonRef` may apply"; Rev 2.3 §2: applicant = `Organisational\PersonRef`). The admitted member's ledger key is that same R, and K-4 finds members by the R carried on Organisation's person records.

**Consequence:** the person record cannot be created *after* admission. **It must exist, and the person must be linked to it, before the application starts.** The person record is therefore a prerequisite of MEM-07's first step (T0), not only of the newsletter.

**Recommendation (Option A, §4):** a single Organisation-owned self-service step, "register with this organisation":
1. the signed-in person asks to register with a named organisation, giving a contact e-mail;
2. Organisation records the person (S-3's existing `RecordPerson`) and Identity issues R for the record (existing);
3. **Identity links the signed-in person to that R.** This is a new, narrowly bounded Identity operation, the one new capability in this design;
4. the person can then apply (MEM-07 T0) as R. If admitted, K-4 and delivery reach them through the record's R and contact, with no later step.

**It needs rulings** on: the new Identity linking operation (Q-P1, Identity), an actor-facing caller for S-3 (Q-P2, amends Q-S3-9), the contact's source and verification (Q-P3), the retention of records of people never admitted (Q-P4), and a duplicate-person safeguard (Q-P5). It also needs one **referral to MEM-07** (R-M1): T0's guard should require a `Bound` reference.

**What it does not do:**
- **No second admission path** (D-589). Registering grants nothing: no membership, office, vote or access.
- **Membership owns no Organisation data** (D-210). Membership never creates, reads or changes a person record. It only receives R as its applicant key, as today.

---

## 1 · Business need

A person who joins an organisation by applying, and is admitted, must receive the organisation's newsletter like any imported member. The newsletter audience (K-4) is "the organisation's members on the local date, as Membership states standing, **keyed by the references Organisation's person records carry**" (`MembersOfScopeAsAt.php`, docblock items 3–5). Delivery reads the contact from that record (`PersonContactQuery`). A member with no record is invisible to both.

---

## 2 · What exists (Canonical Discovery; read from the code and the register)

| Piece | Where | What it does | Status / decisions |
|---|---|---|---|
| `PersonRecord`: entry E, recording key, optional name, member number, contact e-mail, import origin, and R once issued | `Organisation/Domain/People/PersonRecord.php` | Organisation's own record of a person; E never changes; R set once | S-3 accepted (D-446, D-448) |
| `RecordPerson`, `SetContactEmail`, `IssuePersonReference`, `AssignMemberNumber`, `AdoptFoundingRegistrarEntry` | `Organisation/Application/People/` | create a record (idempotent by recording key); set the contact; retry R | **no actor-facing caller** except S-5 (Q-S3-9 a; caller tripwire `OrganisationPersonRecordCallerTest`) |
| `ContactSource`: `RecordPerson` / `SetContactEmail` | `Domain/People/ContactSource.php` | which command last set the contact | Q-S3-7a |
| Organisation's `PersonReferences` port → Identity's `IssueReference(O, E) → R` | `Infrastructure/People/IdentityPersonReferences.php` | R issued for O's entry E; the same R on every call; on failure the record waits | D-389, D-446 Q-S3-5 |
| `PersonContactQuery` | `Organisation/Application/Published/` | the contact for R: `contact` / `no-contact` / `unknown-person` / `unavailable` | D-354 (a), D-446 |
| K-4 `MembersOfScopeAsAt` | `Organisation/Application/Published/` | members = R carried by person records ∩ Membership coverage on the local date | PBDIGIT-445 (D-536, D-542) |
| Identity `RedeemClaim` | `Identity/Application/RedeemClaim.php` | **"the ONE path that turns a claim code into a binding 'R of O is Person P'"** | I-3 |
| Identity `IssueClaim` | `Identity/Application/IssueClaim.php` | **an empowered officer** invites the person recorded as E to bind; needs Governance `manage-claims` evidence | A1, D-196, D-363 (1) |
| Identity `ActingRef::for(O)` | `Identity/Application/ActingRef.php` | the signed-in person's R in O through their bindings: `Bound(R)` / `NotBound` / `Ambiguous` / `Unavailable`; **never mints a reference or creates a binding** (DD-1) | I-4, D-363 (2) |
| Identity `OrganisationBindings` | `Identity/Application/Ports/` | bindings are "written only by I-3 redemption" | D-363 (2) |
| MEM-07 applicant = `PersonRef` (R) | Rev 2.3 §2, T0 | the application and the admitted membership are keyed by R | D-562 |
| Retention and erasure | register (S-3 acceptance) | "**a retention and erasure decision is required before any real personal data**"; S-3 holds synthetic data only (Q-S3-7b) | open |

**The chain today (import, D-392):** import row → Organisation person record E → Identity issues R → Membership records the membership for R → (later) an officer issues a claim → the person redeems it and is bound to R.
**The applicant journey has no equivalent first step.** That missing first step is this design's subject.

---

## 3 · Requirements (what any option must satisfy)

| ID | Requirement | Source |
|---|---|---|
| PR-1 | Organisation owns the record and the contact; no other context creates, reads or changes them | D-101, D-354, D-389, D-210, baseline :165 |
| PR-2 | Identity alone issues R and alone records a binding; Organisation never resolves R to a person | D-389, D-446 Q-S3-4, context map :373 |
| PR-3 | No second admission path: registering grants nothing; admission remains the existing admit act after a Governance decision | D-589, D-149 |
| PR-4 | A requested scope is never a placement; registering places the person nowhere | D-568, D-583 |
| PR-5 | The member's ledger key (R) is the same R the person record carries, so K-4 finds them with no matching step | K-4 docblock item 3 |
| PR-6 | The contact is usable for delivery: `PersonContactQuery` answers `contact` for R | PBDIGIT-454 Q4 |
| PR-7 | No silent failure: if Identity cannot issue or link, the step is refused or waits; R is never invented | D-446, DD-5 |
| PR-8 | No real personal data before a retention and erasure decision | S-3 acceptance |
| PR-9 | Communication never reads Membership; Membership never reads Organisation | D-214, baseline :165–166 |

---

## 4 · Options: when and how the record is created and linked

### 4.1 Why "after admission" does not work
If the record were created after admission, the person would have applied, and been admitted, under some reference before any R existed in the organisation. No such reference exists (§0). Using another identifier (for example a Platform context reference) as Membership's key would give Membership a key K-4 cannot match (PR-5). It would also need a re-keying step, which is effectively a second admission route (PR-3). **This option is excluded.**

### 4.2 The options

| | **A (recommended): self-registration before applying** | B: officer-mediated registration, using the existing claim | C: register at application start, link on admission |
|---|---|---|---|
| **How** | The signed-in person registers with a named organisation and gives a contact. Organisation records them (`RecordPerson`); Identity issues R (existing) and **links the signed-in person to R** (new, §5.1). They then apply as R. | The person asks to join. An officer records them (actor-facing S-3 caller), and Identity issues R. The officer issues a claim (existing `IssueClaim`), and the person redeems it (existing `RedeemClaim`, page S-6d). Then they apply as R. | Like A, but the link is made only when the admission succeeds. Until then, the application holds R without the person being bound. |
| **New capability** | one Identity operation (self-link to a freshly issued R) and an actor-facing S-3 caller | an actor-facing S-3 caller for officers; a claim-delivery channel to the person (not built for ordinary claims; only the registrar's delivery exists, D-429 DD-5) | as A, plus a deferred-link step |
| **For** | No officer is needed before applying, which keeps D-562's "any person may apply". One step, then the existing paths. The contact is captured once. | No new Identity binding path: binding stays "written only by redemption". | — |
| **Against** | A second way to create a binding, alongside redemption (needs an Identity ruling, Q-P1). | An officer must act **before** the application, a gate D-562 does not have. Two officer acts per joiner. Needs code delivery. | During the application, `ActingRef` cannot find the applicant's R, so they cannot see their own application. More states, for no benefit. **Not recommended.** |

**Recommendation: A.** It is the only option that keeps D-562 (anyone may apply, with no invitation in R1) without adding an officer gate. Its single new capability is narrow and stated in §5.1. **B is the fallback** if the Principal or Identity's steward rules that bindings must stay redemption-only.

---

## 5 · Option A in detail (design level)

### 5.1 The new Identity operation (Q-P1)
**Name (proposed):** "link the signed-in person to their own new organisation reference".
- **Input:** the signed-in session, organisation O, and the entry E that Organisation has just recorded, for which Identity issued R.
- **Guards:**
  - the session is signed in with an active Account;
  - the person has **no** binding in O (`ActingRef` = `NotBound`); `Bound` → use the existing R and create nothing; `Ambiguous` / `Unavailable` → refused;
  - R was issued to O for E and is unbound;
  - **R was issued in this same self-registration**, never an R from an import or another person's record. This is the safeguard that stops anyone claiming an existing record by this route.
- **Effect:** one binding "R of O is Person P", recorded like a redemption's binding and immutable like it.
- **Grants nothing** (as `RedeemClaim`): no membership, office, vote or access.
- **Where it is consumed:** called by Organisation's registration service through an Organisation-owned port and an Infrastructure adapter, the pattern D-446 Q-S3-5 accepted for `IssueReference`.

### 5.2 The Organisation registration step (Q-P2)
- **Actor:** the signed-in person themself, for a named organisation (D-562).
- **Steps:**
  1. ask Identity for the person's R in O (`ActingRef`);
  2. if `Bound(R)` and a record carries R, there is nothing to create; the contact may be set through `SetContactEmail` (Q-P3);
  3. if `NotBound`: `RecordPerson` (a recording key derived from the Identity context reference of the person and O, so a retry is idempotent), then issue R, then the §5.1 link;
  4. on any failure, nothing is linked and the step can be retried (PR-7). The record may wait for R, as S-3 already allows.
- **Fields:** contact e-mail (required for PR-6); name optional (Q-S3-3); **no member number** (assigned by Organisation's own rules, D-392 (2), later); **no import origin**.
- **Amendment needed:** Q-S3-9 (a) says S-3 has no actor-facing caller until S-5. This step adds one, for the self-registration only, so the caller tripwire must be amended by ruling (Q-P2).

### 5.3 The contact (Q-P3)
- **Source:** typed by the person at registration. Organisation never reads the Account's e-mail (DD-2 keeps e-mail out of identity resolution; Organisation has no read of Identity's accounts).
- **Marker:** `ContactSource` gains a value such as `self-registration`, so the record shows who supplied it (Q-S3-7a keeps only the last source).
- **Verification:** an unverified address is usable for a newsletter only if the Principal accepts that. Options:
  - (i) accept it as given in R1;
  - (ii) require a confirmation link before the record counts as having a contact. This needs a delivery channel, which Communication would own;
  - (iii) reuse the Account's verified e-mail, through a new Identity published read. This widens Identity's published language.
  - **Recommendation: (i) for R1**, with the risk stated: a mistyped address makes the member unreachable, not harmed. Revisit with Newsletter R1's own bounce handling.

### 5.4 What MEM-07 changes (referral R-M1; not decided here)
- T0's guard "applicant = `PersonRef`" (D-562) is met by the R that registration produces.
- **Proposed refinement for MEM-07's next revision:** T0 asks `ActingRef` for O and requires `Bound(R)`. `NotBound` means "register first". Nothing else in MEM-07 changes: the admission still uses the existing admit act for R (D-589), and K-4 then includes the person because their record carries R and Membership's coverage now holds for R.
- This is a **referral**, because MEM-07 is under re-review and its rulings D-589 … D-592 must not be altered here.

### 5.5 What happens to a registered person who is never admitted (Q-P4)
- Their record stays. It carries R and a contact, but they are **not in K-4**: K-4 includes only those whose Membership coverage contains the date. So they receive no newsletter.
- **Open:** how long such a record is kept, and whether it is erased when an application is closed or refused. This belongs to the retention and erasure decision S-3's acceptance requires before real data (PR-8). It is essential before production, not before development.

### 5.6 Duplicate people (Q-P5)
- A person imported earlier, with a record but **not yet bound**, could self-register and get a second record and a second R in the same organisation.
- D-392 (3) forbids automatic merging. Possible safeguards:
  - (a) none in R1; officers resolve duplicates later by the existing claim (bind the person to the imported R), and the self-registered record is retired;
  - (b) refuse self-registration when the contact e-mail matches an existing record in O. That is a matching rule on e-mail, which D-392 explicitly does not provide, and it leaks the existence of a record;
  - (c) show nothing and match nothing, but report possible duplicates to officers.
- **Recommendation: (a) in R1.** Imported members join by import, not by application (R-X2 refuses an application from a member anyway). The risk is limited to imported non-members, a small group in the pilot.

---

## 6 · Boundaries checked

| Boundary | How Option A keeps it |
|---|---|
| D-589, no second admission path | Registration creates a record and a binding only. Admission is still MEM-07 → the existing admit act, after Governance's decision. |
| D-210, baseline :165 (Membership owns no Organisation data, never reads Organisation) | Membership receives R from Identity (`ActingRef`), as for every member. It never calls Organisation. |
| D-389, D-446 (Organisation calls Identity only through its own ports) | Both Identity calls (issue, link) go through Organisation-owned ports with Infrastructure adapters. |
| Identity owns bindings | The link is Identity's own operation (§5.1); Organisation only asks for it. |
| D-568, D-583 (scope is not placement) | Registration records no unit; a requested scope stays MEM-07's `UnconfirmedScope`. |
| Communication never reads Membership | Delivery uses K-4 and `PersonContactQuery`, both Organisation's. |

---

## 7 · Dependencies

| ID | Dependency | Owner | Effect |
|---|---|---|---|
| DEP-P1 | Identity's ruling and design of the §5.1 operation | Identity / the Principal | Option A cannot be planned without it. |
| DEP-P2 | The retention and erasure decision for person records (S-3's acceptance condition) | Organisation / the Principal | No real data before it (PR-8). |
| DEP-P3 | MEM-07's next revision applying R-M1 | Membership (PD-Architect) | T0 requires `Bound(R)`. |
| DEP-P4 | A page for the registration step | Platform / frontend (Session B) | The actor-facing entry; design-system rules apply. |
| DEP-P5 | K-4 R1 and Newsletter R1 (PBDIGIT-445, PBDIGIT-446) | Organisation / Communication | Consumers; unchanged. |

---

## 8 · Open questions and gate outcome

| ID | Question | Class | Who answers |
|---|---|---|---|
| Q-P0 | Option A (self-registration, recommended) or B (officer-mediated) | essential | the Principal |
| Q-P1 | Identity's new self-link operation, with §5.1's guards (A only) | essential | the Principal, on Identity's advice |
| Q-P2 | An actor-facing caller for S-3, for self-registration only (amends Q-S3-9 a) | essential | the Principal |
| Q-P3 | The contact's verification in R1: (i) as given (recommended), (ii) a confirmation link, (iii) the Account's verified e-mail | essential | the Principal |
| Q-P4 | Retention of records of people never admitted | essential before production | the Principal (with DEP-P2) |
| Q-P5 | The duplicate safeguard: (a) none in R1 (recommended), (b), (c) | optional | the Principal |
| R-M1 | Referral to MEM-07: T0 requires `Bound(R)` | essential for MEM-07's next revision | the Principal, then PD-Architect |

**Gate outcome: BLOCKED for a slice plan** until Q-P0 … Q-P3 are answered and the design is reviewed and accepted.

---

## 9 · Review requirement (RB-17; D-585 by tier, R2)

**Artefacts:**
- this design, with its SHA-256;
- PBDIGIT-454; MEM-07 Rev 2.3 (`fcf8caa2c`) §2, T0, DEP-J1;
- the register entries D-101, D-196, D-210, D-354, D-363, D-389, D-392, D-446, D-448, D-562, D-568, D-583, D-589, D-597, in operative text;
- the baseline :165–166; context map :373;
- the code, read only: `Organisation/Domain/People/*`, `Organisation/Application/People/*`, `Organisation/Infrastructure/People/*`, `OrganisationServiceProvider.php:35-75`, `Organisation/Application/Published/{MembersOfScopeAsAt,PersonContactQuery}.php`, `Identity/Application/{IssueReference,IssueClaim,RedeemClaim,ActingRef,MyOrganisations}.php`, `Identity/Application/Ports/{IssuedReferences,OrganisationBindings,ContextPersonRefs}.php`.

**Questions for the reviewer to challenge:**
1. **The central claim (§0):** is it true that a person never recorded in O has no R there, and that bindings are created only by redemption? Is there any other existing route?
2. Is §4.1's exclusion of "after admission" sound?
3. Does Option A create a second admission path, or let Membership own or read Organisation data?
4. Are §5.1's guards enough to stop a person taking over an existing record or someone else's R?
5. Is Option B's cost (an officer gate before applying) stated fairly against D-562?
6. Is the contact recommendation (§5.3 (i)) acceptable given PR-8 and the newsletter's purpose?
7. Is R-M1 a referral only, leaving MEM-07's rulings untouched?
8. Are the amendments needed (Q-S3-9, Identity's binding rule) all named, with nothing slipped in silently?
9. Is the duplicate risk (§5.6) stated accurately against D-392?
10. Is the §00 block truthful, and does anything state more than the evidence supports?

**This design accepts, approves and authorises nothing.**
