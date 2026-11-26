# First working journey: technical contract (TC-1 … TC-10)

| | |
|---|---|
| **Status** | **TECHNICAL CONTRACT CANDIDATE. Decides nothing, allocates no number, authorises no implementation.**<br>**Rev 2 (2026-11-26):**<br>• PDR-1 decided as **D-392** (TC-2 updated);<br>• G-4 and G-5 separated (TC-7);<br>• the provenance extension restricted to one typed basis reference (TC-5) |
| **Author** | Session A, read-only. **Not an independent review** |
| **Decision basis** | D-383 … D-391 (register §11.205 / §11.206); D-351, D-356; plan for execution: `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md` |
| **Labels** | **VERIFIED** (code read) · **ICC** (implementation contract candidate) · **PDR** (Principal decision required) · **NOT AUTHORISED** |

**Two corrections to the commissioning prompt:**
- **(1) Positioning.** PublicDigit is a **digitalisation platform for organisations and political parties**, with voting as one option (D-80, D-147, positioning 2026-11-16). It is not a "geography-based governance platform".
- **(2) DM status.** DM-1 … DM-8 are not all recorded:
  - DM-1, DM-4, DM-7 and DM-8 are recorded (D-384, D-383, D-369, D-370);
  - DM-2, DM-3 and DM-5 are answered by D-387 … D-389;
  - DM-6 and I-6 are recorded in principle (D-385, D-386);
  - **DM-9 is open.**

## A. Repository findings (VERIFIED unless marked)
| # | Finding | Evidence |
|---|---|---|
| F-1 | **One Member per person per organisation**, enforced by the database and by the handler | ledger migration `2026_11_14_300100_create_org_membership_ledger.php:32` `unique(['organisation_id','person_ref'])`; `AdmitMemberHandler::created` (INV-M, atomic create, a lost race continues with the winner) |
| F-2 | `MemberRepositoryPort::findByHolder(tenant, PersonRef)` exists | `Ports/MemberRepositoryPort.php:30` |
| F-3 | **`AdmitMemberHandler` re-admits an existing Member** (re-entry, a new period). **It must not be used for the import** (D-388) | `AdmitMemberHandler.php` ("uses the person's existing Member (re-entry), or creates one") |
| F-4 | The kernel accepts an **attested** admission **without a term** ("no term recorded") | `Member::decideAdmit`: attested and rule provenance are bases in themselves; `initialTermUntil` may be null; `AdmitMember` refuses a null term (attested only) |
| F-5 | **A `Provenance` has exactly one kind** (decision, rule or attested) | `Provenance.php`; `decideAdmit` comment "exactly one recognised basis" |
| F-6 | Command idempotency exists: `IdempotencyKey` + fingerprint through `DecideAndAppend` | `AdmitMemberHandler.php` |
| F-7 | `MembershipAct` has no act for attested recording (`admit-member`, `renew`, `suspend`, …) | `Ports/MembershipAct.php` |
| F-8 | Membership's `AuthorityCheckPort`: only `InterimRoleAuthority` ("not bound") and `PushedPartAuthority` | `InterimRoleAuthority.php` docblock |
| F-9 | **Identity `IssueReference::issue(O, LocalEntryRef E) → R`**, idempotent on (O, E) (INV-REF-2); E is opaque to Identity and called in-process by the organisation's application layer | `Identity/Application/IssueReference.php`, `Domain/LocalEntryRef.php` |
| F-10 | Governance part types: `CreateOffice`, `Appoint`, `EndTerm`, `DesignateEditor`, `DesignateModerator` | `Domain/Organisational/PartType.php` |
| F-11 | `RecordingPipeline` throws if a recording command has no `RecordingAuthorityPort`. `RecordingRequest` = (organisation, recorder `PersonRef`, recording-authority `PositionId`, recordedOn `Day`, act, idempotency key) | `RecordingPipeline.php:41`, `Ports/RecordingRequest.php` |
| F-12 | `FoundingRegistrar` record (office, holder, from-Day, statutesRef, namingDecisionRef); `FiledDocuments::isFiled` | Governance domain and ports |
| F-13 | `FunctionalAct::sendNewsletter(series, unit)`; `DesignateEditor` with D-361 fields | Governance S3-1d |
| F-14 | **Organisation has no persistence, person record or contacts**; PL-13 P1 is on a branch only | `app/Contexts/Organisation/` (only `RootUnitIdentity`) |
| F-15 | **No Newsletter or Communication context in `app/Contexts`** (the legacy newsletter lives outside the contexts) | `ls app/Contexts` |
| F-16 | Membership stores **no organisation member number** | `Member.php:19-23` |

## B. Technical contracts

### TC-1: package and attestation (D-387)
- **New (ICC):**
  - a **package** P owned by **Organisation** (D-389): package id, content fingerprint, reference date, rows with a row id stable within P;
  - a **validation snapshot** V: id, validation version, per-row outcome, counts, projection date;
  - the **executable set** = rows Importable in V.
- **The attesting resolution part** is Governance's, a new part type **G-4**, citing (P id, fingerprint, reference date, V id). Governance stores only the citation, not the rows.
- **Enforcing "never more or different":** the execution step accepts only a (P, V) pair whose attesting part exists. It iterates **only V's Importable row ids** and re-checks each.
- **No cryptography beyond a content hash. Nothing exists yet** (F-14).

### TC-2: correspondence between a row and a recorded membership (PDR-1)
The existing chain (F-1, F-2, F-9) gives a clean mechanism:

```
row → Organisation person record E → Identity R = IssueReference(O, E) → Membership findByHolder(O, R)
```

The same E always gives the same R, and one R has at most one Member. **The open question is only how a row finds its E.**

| Option | How it works | Risks | Repository fit |
|---|---|---|---|
| **(a)** The organisation's **member number is an attribute of Organisation's person record** (unique per organisation). A row with a known number reuses that E | needs the member number on every row; a wrong number joins two people (the organisation's own data) | duplicates across packages are detected; **the member number is an Organisation-local identifier, not a Membership identity** (consistent with D-388) | Organisation person record not built (F-14) |
| (b) **No automatic correspondence.** Each row creates a new E; a supplemental package must **name** the earlier row (P, row id) it replaces | no new identifier | a person imported twice by mistake gets **two memberships** (only detectable by humans) | fits; weaker protection |
| (c) (a), and a row **without** a member number is **Refused** | strict | registers without numbers cannot be imported | as (a) |

**Recommendation: (a)**, with rows lacking a member number **Held** (not refused). It reuses F-1, F-2 and F-9 and adds one Organisation attribute.

**This decides what counts as "the same member" in practice, so it is a PDR.**

**DECIDED (2026-11-26): D-392 = option (a), with safeguards 1–10.** The contract that follows from it (ICC unless stated):

| Concept | Owner | What it is | What it is not |
|---|---|---|---|
| **member number** | Organisation | an organisation-local attribute of the Organisation person record | not a `PersonRef`, not a Membership id, not a global key, not merge authority |
| **Organisation person record E** | Organisation | the organisation's record of a person (D-101), the `LocalEntryRef` given to Identity | not an identity proof |
| **`PersonRef` R** | Identity | `IssueReference(O, E)`, idempotent on (O, E) | not chosen by Organisation |
| **membership** | Membership | the Member for R (one per organisation, F-1) | never changed by the import |

**Per row, during validation (stage 1):**

| The row's member number | The organisation's person records | Outcome |
|---|---|---|
| present, valid shape | **no** person record holds it | a new E will be created → Importable (subject to the other outcome rules) |
| present | **exactly one** person record holds it, and that E's R has **no** Member | Importable: it reuses E. *Whether reuse needs other matching details is part of the policy below* |
| present | exactly one person record holds it, and its R **has** a Member | Already recorded (identical facts) or Held (different facts) (D-388) |
| present | the same number appears twice in the package | **Held**, every such row (D-388) |
| missing or unusable | — | **Held** (D-392 (4)); not refused |
| any number | the policy cannot establish reliable correspondence (for example, the number is marked as reused) | **Held** |

**Rules:**
- **No merging.** Holding a row never joins two person records, and no step ever combines two Es.
- **A number in valid syntax is not therefore trusted** (D-392 (9)).

**Still open (D-392 "not decided"):**
- **the uniqueness and reuse policy:** whether a number can be reused after a member leaves; whether a number is unique for all time or only among current records; what other details, if any, must agree before reuse;
- **who resolves held rows, and how**;
- the persistence.

**Where these are business rules, they go to the Principal before S-3 or S-5 is built.**

**Audit (D-392 (8)):** every correspondence outcome, and every human resolution of a held row (who, when, and the resulting E or a new package), is recorded in Organisation's run record (TC-5).

### TC-3: add-only safety (D-388)
- **A new Membership use case**, `RecordAttestedMembership`, separate from `AdmitMember` (F-3):
  - **if `findByHolder(O, R)` returns a Member → refuse ("already recorded")**, never append;
  - otherwise create the Member (atomic per (O, R), F-1) and append an attested Admit.
- **Concurrency:** two runs for the same R race on `create`. **The loser must refuse, not continue with the winner** (the opposite of `AdmitMemberHandler`'s rule). The database unique key (F-1) already guarantees one Member.
- **No reconciliation engine.** "Identical facts" for the Already-recorded outcome is computed by Organisation's validation, from Membership's **published read contract** (MEM-12 / M-S1 candidate). Until that exists, every already-recorded row is reported as Held.

### TC-4: idempotency and resumption (D-389)
- **Per row and step:**
  1. person record (Organisation; idempotent on (P, row) → E);
  2. R (Identity; idempotent on (O, E), F-9);
  3. contacts (Organisation; idempotent on E);
  4. the membership (Membership; `IdempotencyKey` derived from (P, row), F-6).
- **A resumed run repeats each step safely.** The row's authoritative completion is **Membership's** fact (step 4), discoverable by re-sending the same key.
- **A second run of the same (P, V)** gives "already recorded" for every completed row (TC-3).
- **Concurrent runs of the same package:** an Organisation-level lock or status on (P, V) (ICC).
- **No saga or bus.**

### TC-5: provenance and audit
| Fact | Owner | Contents |
|---|---|---|
| package, snapshot, per-row status, run record | Organisation | P, V, row outcomes, steps, the importer |
| attestation (and determination, TC-6) | Governance | the resolution part citing (P, fingerprint, d, V) |
| attested Admit | Membership | `Provenance::attested(source = "P/row", importer, note)` |

- **Gap (F-5):** a single provenance cannot also carry the D-390 determination reference.
- **ICC:** extend attested provenance with **one optional, typed basis reference**: the identity of a G-5 determination, nothing else. It is a small kernel change, rather than adding a second fact.
  - It is **not** a list of references and **not** a free-form evidence field.
  - The determination's evidence stays in Governance (TC-7). Membership stores only the reference it relies on, so the fact remains readable: "attested from P/row, open-ended because of determination X".
- **No platform-wide audit redesign.**

### TC-6: standing and PL-13 (D-390, D-356)
**The four things are kept apart (D-387 / D-390):**
- register truth (reference date d);
- the recorded fact (the attested Admit, open-ended only with a determination reference);
- current standing (Membership resolution at "today");
- eligibility at send time (D-161).

**PL-13 dependencies:**

| Need | PL-13 slice | Status |
|---|---|---|
| "today" for the projection and for standing | P2 (Organisation store), **P3** (`OrganisationToday`) | **not authorised**; **P1 acceptance pending** |
| Governance `Day` for real recordings (F-11 `recordedOn`) | **P3** | not authorised |
| Membership `OrganisationCalendar` | MEM-06 | separate |

- **Contract planning and the unit-level slices S-1 … S-4 can proceed with caller-supplied days in tests.**
- **Any runtime recording, projection or send needs P1 acceptance, then P2 and P3.**

### TC-7: G-1, the recording adapter (D-148, D-391)
- **Owner:** Governance; Infrastructure adapter implementing `RecordingAuthorityPort` (F-11).
- **Answer:** authorised only if:
  - (i) a `FoundingRegistrar` record exists for O whose office is `recordingAuthority` and whose holder is `recorder`, from a day ≤ `recordedOn` (F-12);
  - (ii) its statutes and naming decision are filed (`isFiled`);
  - (iii) the act is a recording act.
- **Otherwise refused, with evidence. Governance-internal only:** no cross-context call, and the bootstrap is never consulted (D-391 (5)).
- **D-391 safeguards in the recording command itself (ICC):** the resolution part cites the filed resolution document (`isFiled`, fingerprint); the recording emits a notice event (safeguard 4). The notice's delivery is a later consumer.
- **G-2/G-3** (claims officer, `manage-claims`): **only needed if someone other than the registrar must sign in** (D-386).
- **G-4** (attest package) and **G-5** (standing determination) need G-1. **They are two separate resolution part types (rev 2):**

| | **G-4 attest register package** | **G-5 standing determination** |
|---|---|---|
| **Meaning** | the organ declares that package P, as validated in V, is its true register as of date d (D-387) | the organ determines that, under a filed statute clause, membership of a stated cohort does not expire (D-390) |
| **Evidence** | P's fingerprint, reference date and V | the filed statutes document (fingerprint) and the clause |
| **Scope** | one package | an explicit cohort (rows of P, D-390) |
| **Lifecycle** | used once, at execution | cited by every covered membership; outlives the import |
| **Authority** | the organ's competence (D-355) | the organ's competence (D-355) |

  - **They may be parts of the same resolution, but they are never one part.** Each is checked, recorded and challengeable on its own.
  - A package may be attested without any determination, in which case termless rows are lapsed.
  - **A determination cites the attested package's rows**, so it needs G-4 for its cohort.

### TC-8: Organisation person record and contacts (D-101, D-354)
**Minimum (ICC):** an Organisation person record E with:
- name;
- contact e-mail (D-354, the newsletter address);
- the member number (if PDR-1 (a));
- the import origin (P, row).

E is the `LocalEntryRef` given to Identity. Plus a published read for Newsletter: the contact for R.

**This needs Organisation persistence:** the same migration-path and approval-control prerequisites as PL-13 P2 (`config/organisation_routing.php`). **No profile features beyond these fields.**

### TC-9: integration map (all in-process, through published ports)
| # | From → to | Owner of the fact | Operation | Mechanism | Failure |
|---|---|---|---|---|---|
| 1 | Organisation → Governance | Governance | read the attesting part (P, V) | published query (new) | refuse the run |
| 2 | Organisation → Identity | Identity | `IssueReference(O, E)` | existing (F-9) | the row waits (resumable) |
| 3 | Organisation → Membership | Membership | `RecordAttestedMembership` (new) | application port | the row waits; resend the same key |
| 4 | Organisation → Membership | Membership | standing read (MEM-12) for the projection and "identical" | published read (missing) | projection unavailable; the rows are Held |
| 5 | Governance → Organisation | Organisation | "today" / `Day` | PL-13 P3 | refuse |
| 6 | Newsletter → Membership / Organisation / Governance | each | audience, contact, `sendNewsletter` check | published reads | do not send |

**No table access across contexts; no new event infrastructure.**

### TC-10: Newsletter R1 prerequisites (D-351 step 3)
- **Mandatory:**
  - a Newsletter (Communication) context: **not present** (F-15); its own EP-01 plan, honouring D-367;
  - the editor designated (`DesignateEditor`, exists) **and bound** (I-6 if the editor is the registrar);
  - `sendNewsletter` AuthorityCheck (exists);
  - **an in-force audience** (import S-3 … S-5, determination G-5, Membership read contract MEM-12);
  - contacts (TC-8);
  - "today" (PL-13 P3).
- **Conditional:** G-2/G-3 (other officers); MEM-06 (scheduled resignations).
- **Later:** S4, R2, the Forum.
- **Production-only:** PI gates, B-T1/B-T2, production migrations.

## C. Principal decision gates
- ~~**PDR-1 (TC-2).**~~ **Decided: D-392**, option (a) with safeguards.
- **Follow-on business rules, before S-3 or S-5 is built (TC-2 "still open"):**
  - the member number's uniqueness and reuse policy;
  - who resolves held rows.
- **Already open, not new:**
  - **C-1:** the pilot and its risk, before I-6;
  - **PL-13 P1 acceptance:** the database gate, R-2, R-3;
  - goes for each slice.

**Derived, not new decisions:**
- the new act kind `record-attested-membership` follows from D-384 (attested recording ≠ admission), so `admit-member` must not be reused;
- the provenance extension (TC-5) is technical.

## D. Execution plan
See `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`.

**Traceability:** D-101, D-148, D-161, D-345, D-346, D-351, D-354, D-356, D-361, D-367, D-383 … D-391 · F-1 … F-16 (code paths above).
