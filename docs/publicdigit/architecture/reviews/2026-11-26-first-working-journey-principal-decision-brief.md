# First working journey: Principal decision brief (DM-1, DM-4, DM-6, I-6)

| | |
|---|---|
| **Status** | **DECISION BRIEF. It decides nothing.** Recommendations are advisory. No D-number is assigned, and no implementation is authorised |
| **Date / author** | 2026-11-26 · Claude (Opus 5.5), Session C, read-only. Same model family as Session A; **not a human or external review** |
| **Relation to the existing brief** | Session A's `2026-11-26-dm-1-to-dm-8-principal-decision-brief.md` already covers these items. In it, I-6 appears as **DM-10**. DM-7 and DM-8 have since been decided (D-369, D-370). This brief **re-verifies that brief against the sources** for the four open items only. It agrees with most of it and corrects four points (§1). It does not replace it |

## 1. Executive summary

**The first working journey**, as D-351 step 3 defines it, is the smallest end-to-end business result:
1. an organisation is set up;
2. its first officer can sign in;
3. its existing members are recorded;
4. a designated editor sends the first newsletter, at the root unit, to the members in good standing.

**Recommendations:**

| Item | Question in plain words | Recommendation |
|---|---|---|
| **DM-4** | Is bringing in an organisation's own existing member list "joining" (allowed) or "data migration" (excluded by D-160)? | **Joining:** the list is the organisation's starting record. **One guard:** this route must never be used to move a legacy PublicDigit organisation's data; that remains the cutover (D-219 (1)) |
| **DM-1** | How do the first members get into the new membership record? | **An attested import of the organisation's existing register.** The application journey comes later. **Admitting existing members by a new resolution is not a fallback**, because it would record admissions that never happened |
| **I-6** | How does the very first officer (the founding registrar) get access? | **Build the accepted bootstrap claim** (design already accepted: D-200, D-198, D-199), for development and test. Use D-200 (4)'s route: **accept the address-trust risk explicitly for the named pilot organisation only**. The general rule waits for Platform D-7 |
| **DM-6** | Who may issue sign-in codes to other officers and members? | **An office designated by a recorded resolution part**, following the editor pattern (D-361). **The first designation must be able to name the founding registrar**; otherwise nobody else can ever be enabled (§7) |

**Where this brief corrects Session A's brief:**
1. **DM-1's fallback (c) is not neutral** (§3). For existing members it records an untrue admission date and an untrue admitting act.
2. **DM-4 needs the legacy-store guard** (§4).
3. **DM-6 and I-6 are linked by a circular dependency** (§5, §7). There is exactly one bootstrap per organisation, for its whole lifetime (INV-CLM-2). So the first `manage-claims` holder must be the bootstrap-bound registrar.
4. **The "empty audience" risk is on the critical path, not "before consumer".** Under D-346 and D-177 §3, an imported member with no term starts lapsed. Under D-161, lapsed members receive no newsletter. Unless the register carries current terms, or the organisation's filed statutes show that membership does not expire, **the first newsletter reaches nobody** (§3, §10).

**Smallest coherent decision set now: DM-4, DM-1, I-6 (including the pilot risk acceptance) and DM-6.** They can be taken in one interaction.

## 2. Source and evidence basis

| Class | Items |
|---|---|
| **Accepted decisions** (register `docs/publicdigit/reviews/2026-11-08-…-conventions.md`) | D-101, D-113, D-148, D-160, D-161, D-167, D-175, D-177 §3 (via the kernel design), D-181, D-195, D-196, D-198, D-199, D-200, D-219 (1), D-244 (4), D-341 … D-346, D-351, D-354, D-355, D-361, D-367 |
| **Accepted design** | I-TDD-02 rev 12 (D-200): §9 (bootstrap), INV-CLM-2 / -4 / -5, P-B / B-T1 / B-T2, D-7 open item (§17 :669) |
| **Proposals / candidates** (not decisions) | Session A's DM brief and the v2 candidate; PBDIGIT-401, PBDIGIT-402 (`NEEDS_BUSINESS_DECISION`) |
| **Verified implementation facts** | see the next table |
| **Inferences** | marked **[I]** below |

| Verified fact | Where |
|---|---|
| Founding steps 1–5 exist: register, verify counterparty, service grant, provisioning, provision the database, operational. **Step 6 does not exist**: founding documents and contacts into the organisation's database, the registrar's reference, the bootstrap code | `app/Contexts/Platform/Application/FoundOrganisation.php:41-127` |
| Governance can record the founding registrar from the filed statutes and naming decision | `Governance/Application/Organisational/BootstrapFoundingRegistrar*.php` (S3-1b) |
| **Governance cannot yet record anything outside tests**: `RecordingAuthorityPort` has no adapter, so recordings fail closed | `Ports/RecordingAuthorityPort.php` docblock; `GovernanceOrganisationalServiceProvider.php:22` |
| AuthorityCheck knows one act only, `sendNewsletter` | `FunctionalAct.php:25` |
| Identity issues, replaces and revokes ordinary claims (I-2) **only with a Governance `manage-claims` answer**, which Governance cannot produce yet | `Identity/Application/IssueClaim.php:46`; `AuthorityEvidenceCheck.php` |
| Identity has no bootstrap claim code | no `Bootstrap*` in `app/Contexts/Identity` |
| Organisation has no person record or contact profile; its only code is `RootUnitIdentity` | `app/Contexts/Organisation/` |
| Membership's kernel supports attested history, but no use case calls it | `Provenance.php:42`; PBDIGIT-401 [V] |

## 3. DM-1: the first entry route

**The question.** By which business event does the first person enter the new membership record?

**Kept apart throughout:** the account (Identity), the person record (Organisation, D-101), the membership (Membership), and any authority (Governance). None of them implies another.

| | (a) Attested import of the existing register | (b) Application journey | (c) Admission by resolution for each member (D-355) |
|---|---|---|---|
| **What happens** | the organisation hands over its member list; each row is recorded as an **existing** membership with attested provenance | a person applies; a designated body decides | the competent organ passes a resolution that admits people |
| **Initiated by** | the organisation, through whoever attests the register (**DM-2**) | the applicant | the organ |
| **Creates** | a person record and a membership per row; **no account and no authority** | an application, and later a membership | a membership dated from the resolution |
| **Needs** | member number, start date (D-345: no known date → refused), term or the statute basis (D-346), contact details (D-354) | DM-2's counterparts: A-1, B-1, B-2, C-2, Q-207 (all open) | S3-1e (an "admit member" part type) |
| **Authority** | an attesting act (**DM-2**, open) | an admitting body (D-149) | the organ's competence (D-355) |
| **Limits and risks** | lapsed by default without a term (D-346), so **an empty audience**; duplicates (DM-3) | new members only; five open decisions; the largest | **for existing members it is untrue**: it records that the organ admitted them on that date. It also loses seniority, which matters for party offices and candidacy rules |
| **First journey** | **yes**: the people who should receive the newsletter are already members | no: an organisation would start with zero members | only for a genuinely new organisation whose members join now |

**Recommendation: (a).** It is how real parties and associations arrive: they already have members (PBDIGIT-401, [PA] 2026-11-21).
- **Disagreement with Session A's brief:** (c) should not be the fallback for existing members. A record that says "the board admitted X on 26 November 2026", when X joined in 2009, is the kind of false record D-148 ("recorded from evidence") was written to avoid.
- **What (a) depends on, before the import is built:**
  - **DM-2:** who attests the register;
  - **DM-3:** duplicates and bad rows;
  - **DM-5:** Organisation-led orchestration;
  - **the D-346 basis design:** how a statute saying "membership does not expire" is filed and cited.
- **Why the D-346 basis matters here.** In German parties and in BGB §32 associations, membership typically runs until resignation, exclusion or death, and does not expire **[I]**. So the statute basis is the normal path to "in force", not an edge case.

**What it would authorise later:** an EP-01 plan for the import (PBDIGIT-401). Nothing now.

## 4. DM-4: import versus joining (D-160)

**The question.** D-160 says new organisations "start on the ledger from joining (no data migration)". Is an attested import of the organisation's own register a forbidden migration?

**What D-160 is about.** Release 1 serves only organisations whose authoritative store is the ledger. There is no interim adapter over the **legacy PublicDigit store**, and existing (legacy) organisations join after their cutover (C-1 … C-10). D-219 (1) puts that cutover outside Release 1.

| | (a) Starting record at joining (allowed) | (b) Migration (excluded) |
|---|---|---|
| **After the import, the person is** | a member whose **pre-existing** membership is recorded from attested evidence. Not verified, no account, no authority. In force only with a known term or the D-346 basis; otherwise lapsed (reads only) | not in the record at all; only newly admitted members exist |
| **Does the import establish membership?** | **No.** It records an existing one, with its provenance; it is not an admission | — |
| **Evidence or authority** | the attesting act (DM-2) | — |
| **Effect on existing data** | the ledger starts with the organisation's real history, marked "attested" | history is lost |
| **Risk of granting membership by accident** | controlled by DM-2 (who attests), D-345 (no invented dates) and D-346 (no invented terms) | none, but only because nothing is recorded |
| **First journey** | possible | blocked: no audience |

**Recommendation: (a), with one explicit guard.** The import route is for an organisation's **own external register** at joining. **It must not be used to move a legacy PublicDigit organisation's data** (for example, by exporting the legacy store and re-importing it). That is the cutover, which D-160 and D-219 (1) keep out of Release 1.

**Why this is the smallest choice:** it reads D-160 by its stated purpose and changes nothing else.

## 5. DM-6: who holds `manage-claims`

**The question.** D-196 created one act kind, `manage-claims` (issue, replace, revoke a claim code), held by "the office or body the organisation's rules or a designation empower; rules silent → `Undetermined` until a competent body designates". **Which form of designation does Release 1 support?**

| | (a) An office designated by a resolution part (the editor pattern, D-361) | (b) An office named in written rules | (c) The organ decides each issuance |
|---|---|---|---|
| **Who may act** | the person holding the designated "claims officer" term | whoever the statutes name | nobody alone; one resolution per code |
| **Based on** | a recorded resolution part naming person and unit, compared by AuthorityCheck (as D-361 does for editors) | written rules, which cannot be recorded until S3-2 | the organ's competence (D-355 style) |
| **Abuse prevention** | the designation is recorded and challengeable; checked at each act (D-12); a code grants no membership or access (D-196) | same, plus the rules | strongest, but unworkable for hundreds of members |
| **Too broad / too narrow** | narrow: one office, one act kind | depends on S3-2 | far too narrow in practice |
| **First journey** | **yes** | **no** (needs S3-2) | technically possible, but absurd at scale |

**The circular dependency (verified from the accepted design):**
- An ordinary claim needs a `manage-claims` holder (I-2, `IssueClaim.php:46`).
- That holder must **already be signed in and bound**.
- The only binding that needs no `manage-claims` is **the bootstrap claim**, and there is **one per organisation for its whole lifetime** (INV-CLM-2, permanent `BootstrapSlot` marker).
- **So the first `manage-claims` designation must name the founding registrar**, or an office the registrar holds. Under any other answer, no second person can ever be enabled.
- This is compatible with D-148 and D-167: the organisation's own resolution (it may be part of the founding decision, or a board resolution) designates; the registrar only records it from evidence; the record stays challengeable.

**Recommendation: (a)**, stated so that the first designation may name the founding registrar.

**When it is needed.** It is not strictly needed for the very first send:
- D-113 and D-354 reach members through the organisation's contact profile, so **members need no sign-in to receive a newsletter**;
- if the first editor is the founding registrar, the bootstrap alone suffices.

That is acceptable for a small association, but it ties every organisation to a one-person start. **I recommend deciding (a) now.** It is cheap and removes that restriction.

**What it would authorise later:** a Governance item adding `manage-claims` to AuthorityCheck with a "designate claims officer" part type, in an EP-01 plan. Nothing now.

## 6. I-6: the first officer's bootstrap claim

**What is already decided.** The design is accepted (I-TDD-02 rev 12 §9; D-200):
1. the verified counterparty (D-175), acting as messenger, submits the statutes, the founding decision naming the registrar, and the registrar's contact details **straight into the new organisation's database**. The fingerprints must match those taken at application (D-198 B2);
2. provisioning writes the founding records and the registrar's person record;
3. Identity issues the registrar's reference R and **one bootstrap claim** (14 days, D-199). The code is sent once to the registrar's address;
4. the registrar redeems it, and the account is bound to R;
5. Governance records the founding registrar from the filed documents (S3-1b, **built**);
6. the registrar's authority comes from the founding decision, not from the code.

**What is not decided:**
- the **go** (D-244 (4) prohibits I-6 so far);
- **D-200 (4):** "a bootstrap claim is issued only if that [address-trust] risk is explicitly accepted for the organisation being set up, or setup waits"; the general B-T1 / B-T2 choice waits for Platform D-7.

| | (a) Build I-6 as designed; accept the address risk explicitly for the named pilot organisation (D-200 (4)) | (b) Bind the first officer by a test fixture | (c) Treat the verified counterparty as the first officer | (d) Platform staff bind or appoint the first officer |
|---|---|---|---|---|
| **Who establishes the claim** | provisioning, from the organisation's submitted founding decision | a developer | Platform | Platform staff |
| **Basis** | the founding decision (challengeable, D-148); counterparty verification only for whom PublicDigit serves (D-175) | none | commercial verification | none |
| **Circular authority** | avoided: no officer is needed to issue the bootstrap | not exercised | avoided, but by the wrong basis | — |
| **Identity versus authority** | kept apart: the code binds identity only (D-196); authority comes from the recorded founding decision | — | **conflated**: D-175 says the counterparty check "creates no constitutional authority" | **violates** D-1a and D-167 |
| **First journey** | a real journey | proves everything **except** onboarding; usable only as an interim test aid | — | — |

**Recommendation: (a)**, for development and test, together with the go for **Platform founding step 6**, on which it depends.
- **The residual risk to accept for the pilot** (I-TDD-02 §9.5): if the counterparty supplies a wrong address, someone else could be bound as registrar until the organisation challenges it.
- **What contains it:** the redemption is reported to the organisation, and the founding decision can be challenged.
- **What waits:** the general B-T1 / B-T2 decision, until Platform D-7.

**What it would authorise later:** an EP-01 plan for I-6 and provisioning step 6. Nothing now. Production stays under D-200 (5) and PI-17b.

## 7. Dependencies and recommended decision order

```
DM-4 ──► DM-1 (a) ──► needs before building: DM-2, DM-3, DM-5, the D-346 basis design
I-6 (+ pilot risk acceptance) ──► registrar bound ──► DM-6 (a), first designation may name the registrar
                                                         └──► claims officer ──► editor bound
                                                                                      └──► first send (with S-1…S-3 of the S3-1d-4 review)
```

- **Real dependencies:**
  - DM-1 (a) requires DM-4 = (a);
  - DM-6's options are constrained by I-6's one-bootstrap rule.
- **Independent:** the import side (DM-4, DM-1) and the access side (I-6, DM-6) can be decided in either order, and built in parallel.
- **Deferrable without blocking the first send:** DM-6, but only if the first editor is the founding registrar (§5).
- **Not decisions, but on the path** (implementation gaps to plan, verified in §2):
  - the `RecordingAuthorityPort` adapter, without which the registrar can record nothing outside tests;
  - Platform founding step 6;
  - the Organisation person record and contact profile (D-354);
  - `manage-claims` in AuthorityCheck.

## 8. Recommended decisions in plain language

1. **DM-4:** "An organisation that joins PublicDigit may bring its own member list as its starting record. This is not a migration of PublicDigit's old data, and it may not be used for that."
2. **DM-1:** "The first members enter by an attested import of the organisation's existing register. New members apply later through the application journey. We do not re-admit existing members by a new resolution."
3. **I-6:** "Build the accepted founding-registrar access path for development and test. For the named pilot organisation, I accept the stated risk that the registrar's address is as the organisation supplied it."
4. **DM-6:** "Who may issue sign-in codes is designated by a recorded resolution of the organisation, as for the editor. The first designation may name the founding registrar."

## 9. Consequences for the first working journey

If all four are accepted as recommended, the journey becomes buildable as a sequence of separately planned and authorised slices (D-351):
1. provisioning step 6 and I-6: the registrar is bound;
2. the recording-authority adapter, plus `manage-claims` and the designation part type: the registrar records the designations (claims officer, editor) from evidence;
3. the import, after DM-2, DM-3, DM-5 and the D-346 basis: the members exist and are in force;
4. the Organisation contact profile (D-354);
5. Newsletter R1.

**Members never need to sign in for the first send.** Two officers (often one person) do.

## 10. What remains unresolved after these decisions

| Item | Why it still matters | Class |
|---|---|---|
| **DM-2** (who attests the register) | the import's authority basis | Principal decision, before the import is built (Session A's brief §3) |
| **DM-3** (duplicates, bad rows), **DM-5** (orchestration) | the import's acceptance criteria and design | Principal decisions, before the import is built |
| **The D-346 basis design** (filing the statute rule "membership does not expire" and citing it) | **without it, or without terms in the register, the first newsletter has no recipients** | design item; D-346 is decided |
| B-T1 / B-T2 in general | the production rule for the address risk | after Platform D-7 |
| S-1 … S-3 of the S3-1d-4 review (published types, transaction order, retry) | the Newsletter R1 integration | in the R1 plan |
| The application journey (A-1, B-1, B-2, C-2, Q-207) | new members | after the first journey |
| Geography | **not needed for the root-unit journey.** A unit given in the register stays unconfirmed placement information (D-341, D-344) | later (S4) |

## 11. Decision table

| # | Decision | Recommended option | Rejected options (why) | Unblocks (later, each with its own plan and go) |
|---|---|---|---|---|
| DM-4 | import = joining? | **(a) joining**, never for legacy-store data | (b) leaves the first journey with no audience | DM-1 (a) |
| DM-1 | first entry route | **(a) attested import** | (b) zero members at start; (c) untrue for existing members | the import plan, after DM-2, DM-3, DM-5 and the D-346 basis |
| I-6 | first officer | **(a) build the accepted bootstrap path; accept the address risk for the named pilot organisation (D-200 (4))** | (b) proves no onboarding; (c) conflates commercial verification with authority; (d) assigns authority by default | the I-6 and provisioning step 6 plan |
| DM-6 | `manage-claims` holder | **(a) an office designated by a resolution part; the first designation may name the founding registrar** | (b) needs S3-2; (c) unworkable at scale | the `manage-claims` plan |

**Traceability:** D-1a, D-12, D-101, D-113, D-148, D-149, D-160, D-161, D-167, D-175, D-177 §3, D-196, D-198, D-199, D-200, D-219, D-244, D-341 … D-346, D-351, D-354, D-355, D-361, D-367 · I-TDD-02 rev 12 §9, §17, §21 · PBDIGIT-401, PBDIGIT-402 · Session A's DM brief (2026-11-26) · Session C S3-1d-4 review (2026-11-26).
