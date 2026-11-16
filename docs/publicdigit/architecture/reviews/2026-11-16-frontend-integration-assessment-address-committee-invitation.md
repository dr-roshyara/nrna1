# Frontend integration assessment: Address → Committee → Invite a person as a member (2026-11-16)

**Status:** DISCOVERY AND ASSESSMENT by the frontend, for the Principal and Session A. **It decides nothing**; recommendations are not decisions.
**Author:** Session B (frontend only), on the Principal's new priority of 2026-11-16.
**Code state read:** `election-flow-updated` @ `c3ce3053d`, read-only.
**Backlog:** PBDIGIT-367 (this discovery) · PBDIGIT-368 (backend security findings, handed over).
**Labels:**
- **[EXISTS]** verified in code;
- **[MISSING-HTTP]** code without a route or page;
- **[NEED]** a frontend need;
- **[SESSION-A]** backend work;
- **[PRINCIPAL]** a decision;
- **[DECIDED]** settled by an accepted decision.

## 1. Summary for the Principal (business language)
1. **The three steps are three different owners.**
   - The **address** belongs to the organisation's own record of the person (Organisation context, D-101).
   - The **committee** belongs to Governance (D-144). It serves an organisation unit, and the units belong to Organisation (D-142).
   - The **invitation** starts with Identity (a "claim" that grants nothing, D-196). It becomes membership only through an admission in Membership, decided by someone Governance authorises (D-149).
2. **Your accepted decisions already settle the most important question: an address never decides the committee or membership.**
   - D-80: *"An address in District X does not associate the person with the unit or committee of District X."*
   - D-79: an address may only make a **suggestion** that a responsible person confirms.
   - D-147: release 1 places members **by individual act**; *"the use of Reference Geography comes in a later release."*

   So the journey "resolve the address, then the committee follows" is **not allowed in release 1** unless you change these decisions.
3. **None of the three has a new-model backend a screen could use.**
   - Organisation (S4: people records, addresses, units, placement) and Governance (S3: committees, authority) **have not started**.
   - Identity's invitation code exists but is switched off (I-4 not authorised), and Membership's admission is switched off until S3.
4. **The old (legacy) screens exist, but they contradict your decisions and contain security defects.**
   - The old invitation **makes anyone holding the link an active member**, without checking it is the invited person.
   - Any verified user can **approve committee applications**.
   - The old committee eligibility is **computed from the residence** (against D-80).

   These are backend defects, handed to Session A (PBDIGIT-368).
5. **This affects F1-1, which you approved earlier** (the missing "member geography" page). That page's own texts say the residence *"determines committee eligibility"*, the D-80 conflict. **I recommend pausing F1-1** until you decide (decision P-0 below).

## 2. Findings per capability

### 2.1 Address
| Finding | Label | Evidence |
|---|---|---|
| Address ownership: the **organisation-local person profile** (*"name, contact details, address as supplied, with its components and resolution"*), inside Organisation. Membership does not own it. | [DECIDED] D-101, D-111 | discovery record :831, :866 |
| Identity verifies only the login address; contact addresses are not Identity's. | [DECIDED] D-102 | :837 |
| Streets are address components, not geography units; there is no global street register. Organisation-defined areas (tole, neighbourhood) are the organisation's own. | [DECIDED] D-83, D-82 | :720, :712 |
| Addresses and committees read each country's **dated level profile** (what level 5 or 6 means per country). | [DECIDED] D-81 | :706 |
| **The organisation-local person profile does not exist in code** (no table, model or route). | [SESSION-A] | no hits for a person profile |
| **Legacy address stores, not the D-101 model:**<br>- `users.{country,state,city,street,housenumber,postalcode}` (platform user; written by `UserController::update`; page `User/EditProfile`);<br>- `organisations.address` (validated nowhere; **never saved** by the routed `store`);<br>- `application_data.city/country` (public join). | [EXISTS] legacy | `UserController.php:369-450`; `OrganisationController.php:287-338` |
| **Legacy residence:**<br>- `members.residence_geo_unit_id` (legacy `geo_administrative_units`), written by `MemberGeographyController@update` (`manageCommittee`);<br>- **a second, unwritten copy** `users.residence_geo_unit_id` is the one read by `SessionMemberGeoPathProvider` (two sources of truth). | [EXISTS] legacy, defect | `MemberGeographyController.php:38-92`; `SessionMemberGeoPathProvider.php:25-31` |
| Reference Geography `lookup()` exists (*"No address parsing (D-83)"*, *"a lookup never places anyone"*) and has **no route**. | [MISSING-HTTP] | `GeographyReadModel.php:50-58`; `LookupMatch.php:8-9` |
| **Country conventions:** Nepal province, district, local level, ward exists only in the legacy geography; Germany only as an organisation-address PLZ check (DE/AT/CH). | [EXISTS] legacy | `GeographicStructure.php:15-21`; `StoreOrganisationRequest.php:46-71` |

**[NEED] A future address screen needs:**
- the person profile's address **as supplied** (country first, then that country's components from the D-81 profile);
- an optional **suggestion** of an official place (Reference Geography `unitId` with its as-known-at position), clearly marked as a suggestion;
- no effect on unit or committee.

### 2.2 Committee
| Finding | Label | Evidence |
|---|---|---|
| **Governance owns committees** (organs, positions, appointments, terms). The legacy Membership committee code is **frozen as a behavioural reference**. | [DECIDED] D-144 | :974 |
| A committee serves an **organisation unit** that Organisation supplies. **[DECIDED] D-144:** "Organisation supplies the unit a committee serves (D-106, D-142)". Units and person-to-unit belonging are Organisation's (D-142). Committees relate to the unit tree only through a `JurisdictionAssignment`. "**Exactly one** unit per committee" is an **inference [I]** in the record (:88), not ratified. *(Citation corrected 2026-11-16; this row previously gave D-142 alone and "one unit".)* | [DECIDED] D-144, D-142, PO-DR07-01; [I] one unit | :974, :965; record :88, :233, :281 |
| Members belong to the **unit**, not the committee; every member is in the root unit by default; *"an address alone never moves anyone."* | [DECIDED] D-114 | :884 |
| PublicDigit never assigns authority by default (D-167). Nobody approves applications until a competent committee decides who admits (D-149). | [DECIDED] | :1124, :1010 |
| **No new Governance or Organisation model in code.** The Governance context has only a stub `Committee` (id, tenant, member list). S3 and S4 have not started. | [SESSION-A] | `app/Contexts/Governance/Domain/Committee/Committee.php` |
| **Legacy committee screens exist:** `Committee/{Index,Create,Edit,Dashboard}` and `CommitteeMemberManager`. Eligibility is a **path prefix of the member's residence**, which is against D-80. | [EXISTS] legacy | `CommitteeEligibilityPolicy.php:36-50`; `NearbyCommitteesQueryService.php:36-52` |
| **Legacy defects:**<br>- committee application **review** is open to any verified user;<br>- the dashboard has no `authorize`;<br>- `api/v1/governance/committees/*/members` is unguarded;<br>- the `{committee}` slug is bound globally;<br>- `store` writes `operational_geo` while eligibility reads `geo_unit_id`;<br>- `update` ignores `geo_reference` and uses unimported classes. | [SESSION-A] PBDIGIT-368 | `ReviewMembershipApplicationRequest.php:11-14` and the committee report |

**[NEED] A future committee screen needs:**
- the organisation's units (S4);
- each committee's unit served and its office holders as of a date (S3);
- for a person: their **unit** (by act) and, from it, the committees serving that unit, returned by the backend.

The frontend computes no jurisdiction.

### 2.3 Invite a person as a member
| Finding | Label | Evidence |
|---|---|---|
| **Identity "claim" = the designed invitation:** *"invites the person recorded as E to bind their login to O's record. The claim grants NOTHING."* It is valid 14 days by default, 30 at most. | [DECIDED] D-196, D-199; [EXISTS] code | `IssueClaim.php:15-20` |
| An organisation can record a person who isn't registered (an opaque `PersonRef`). E-mail matching must never replace binding. | [DECIDED] D-113, D-160 | :878, :1068 |
| **No pending member:** an application stays outside Membership; approval records Admit with the application as `declarationRef`. | [DECIDED] D-2 | slice1b review :291 |
| Every admission records a basis and a term. | [DECIDED] D-1, D-163 | |
| **Is accepting an invitation itself the admission (REC-INV)?** | **[PRINCIPAL] OPEN** | e0a2 gate :216 |
| Identity claim and redemption: no route; production refuses (`NoActingRefYet`); I-3 not accepted, I-4 not authorised (D-244). | [MISSING-HTTP] blocked | `IdentityServiceProvider.php:45-50` |
| Ledger `AdmitMember`: no caller and no route; authority unbound until S3. | [MISSING-HTTP] blocked | `AdmitMemberHandler.php` |
| **Legacy invitation** (`Organisations/Members/Invite.vue`, `OrganisationMemberInvitationController`):<br>- acceptance makes an **active legacy Member** for every role, even admin and commission;<br>- **it never checks that the person accepting owns the invited e-mail**;<br>- no declaration or consent is recorded;<br>- an ended membership is returned unchanged (F-4);<br>- it overwrites `users.organisation_id`;<br>- mail is sent synchronously;<br>- `expired` is never set;<br>- there is no resend. | [EXISTS] legacy, conflicts with D-1, D-2, D-113, D-160 | controller :110-237; PBDIGIT-266 :61 |

**[NEED] A future invitation journey needs:**
1. Identity's "record person and issue claim" outcome, with the claim's expiry and status;
2. the invitee's redemption page (binding only);
3. a separate admission step in Membership: an application, or an Admit naming the acceptance as its declaration, depending on REC-INV;
4. the authorised admitting body (D-149);
5. outcome states kept apart: **invited ≠ bound ≠ applied ≠ admitted ≠ in force**.

## 3. The user journey, as the decisions allow it (release 1)
| Step | Owner | Backend contract needed | Frontend page or part | Refusals and permissions | Privacy and isolation | Status |
|---|---|---|---|---|---|---|
| 1. Record the person | Organisation (D-101) | person-profile create/read | `PersonForm`/`PersonSummary` (future) | the organisation's authorised staff | the organisation's own record; never platform-wide | S4, not started |
| 2. Address as supplied | Organisation (D-101) | address with country-specific components (D-81) | `AddressForm`/`AddressSummary` (future) | validation by the backend; country profile | the organisation only | S4 |
| 3. Official-place suggestion (optional) | Reference Geography (lookup) | GET over `lookup()` | `PlaceSuggestion` (future; extends M1 types) | none; "suggestion only" | no person data reaches Geography | [MISSING-HTTP]; **D-147 defers its use** |
| 4. Place in a unit | Organisation (D-79, D-114) | placement by individual act | `UnitPlacement` (future) | placement competence (D-172) | the organisation only | S4 |
| 5. Committees serving that unit | Governance (D-144) | committee and office-holder read, as of a date | `CommitteeSummary` (future) | none (read) | the organisation only | S3 |
| 6. Invite (claim) | Identity (D-196) | issue claim; claim status | `InvitationForm`/`InvitationStatus` (future) | `manage-claims` authority (Governance) | claim code shown once; never e-mail matching | I-4 not authorised; S3 |
| 7. Accept (redeem → bind) | Identity | redeem | redemption page (future) | the code plus a verified login address | binding is not a merge | I-4 |
| 8. Admission | Membership (D-2, D-149) | application or Admit with `declarationRef` | an `ActConfirm` dialog on the record (F3 M-S2) | Governance authority; `admission_basis_missing`, `admission_term_required`, … | the organisation only | S3; REC-INV open |
| 9. Outcome | Membership | C2 / self-view (F0 M-S1) | M-S1 | K-5: a refusal is never "not a member" | own data only | F0 request |

**Note:** under D-79, D-80 and D-147, steps 2–3 and steps 4–5 are **not connected** in release 1. An address never selects a unit or a committee.

## 4. Missing contracts (for Session A, when scheduled)
1. **Organisation (S4):** person profile and address (D-101); units; placement by act; unit-served for committees.
2. **Governance (S3):** committee (organ), offices and holders as of a date; AuthorityCheck answers usable for "act available".
3. **Identity (I-4):** HTTP for issuing, replacing, revoking and redeeming a claim; claim status read; claim-code delivery.
4. **Membership:** an application or Admit route that names the declaration (after REC-INV); the F0 M-S1 and M-S2 reads.
5. **Reference Geography:** a GET over `lookup()` (only once a later release uses it, D-147).

## 5. Principal decision register
Decisions already settled by accepted records are marked **[DECIDED]**; they are listed so they are not reopened by accident.

| # | Question | Status | Options and consequences | Recommendation |
|---|---|---|---|---|
| **P-0** | **F1-1** (the legacy "member geography" page) builds a screen whose purpose is residence-based committee eligibility, against D-80. | **OPEN** | **A** pause F1-1 until S4 replaces the mechanism (no screen for a non-conforming rule). **B** build it as a plain "residence recorded" screen and drop the eligibility texts (it would still feed the legacy eligibility rule in the backend). **C** build as approved. | **A** |
| P-1 | Which address types in release 1? | [DECIDED] owner (D-101); types **OPEN** | **A** one contact address per person profile. **B** several (home, postal). More types add more forms and more rules. | **A**, extend later |
| P-2 | Is an address required before inviting? | **OPEN** | **A** not required (Identity needs only the person record and a delivery channel). **B** required. B blocks diaspora and incomplete records. | **A** |
| P-3 | Must the address resolve to an official place? | [DECIDED] for release 1: no (D-147); later "suggestion only" (D-79) | | keep |
| P-4 | Which address decides the committee? | [DECIDED]: **none** (D-80, D-114) | | keep |
| P-5 | Several committees for one area; one committee for several areas | [DECIDED] a committee serves **one** unit; several committees per unit (wings) are structure. Details OPEN (O-16, V-21) | | Governance S3 design |
| P-6 | Is committee selection manual or by the backend? | [DECIDED] for belonging: the unit, by act (D-79). Committee **membership** is an office or appointment (Governance, D-144) | | keep |
| P-7 | No committee matches | [DECIDED] the member stays in the root unit (D-114); authority waits (D-167) | | keep |
| P-8 | A person in several committees | [DECIDED] several mandates are allowed (V-15); restrictions are the organisation's rules | | keep |
| P-9 | Invite someone not registered | [DECIDED] yes, via an organisation-recorded person and a claim (D-113, D-196) | | keep |
| **P-10** | Does accepting an invitation **admit** (REC-INV)? | **OPEN** | **A** acceptance = the person's declaration; an authorised body still admits (Admit with `declarationRef` = acceptance). **B** acceptance admits directly. **C** acceptance creates an application. A keeps D-1, D-2 and D-149 and gives a clear audit trail; B needs a pre-authorised admitting act per organisation; C adds a step. | **A** |
| P-11 | Who admits? | [DECIDED] the body designated by a competent committee; never inferred (D-149) | | keep |
| P-12 | Invitee already a member of this organisation | **OPEN** (F-4: the legacy code silently returns an ended membership) | **A** refuse with an explicit message; renewal or re-admission is a separate act. **B** silently accept. | **A** |
| P-13 | Expired or declined invitation | partly [DECIDED] (claims expire after 14/30 days, D-199; revocable) | **A** expired or declined claims end; the organisation may issue a new claim. | **A** |
| **P-14** | **What may the frontend build before S3/S4/I-4?** | **OPEN** | **A** nothing new; only legacy security fixes go to Session A. **B** fix the legacy invitation and committee screens (they would still run on a model D-160 retires). **C** prototypes on synthetic data with **no** backend link, for design review only. | **A**, plus C on request |

## 6. Traceability
Decisions D-1, D-2, D-79–D-83, D-101, D-102, D-111, D-113, D-114, D-142, D-144, D-147, D-149, D-160, D-163, D-167, D-196, D-199, D-224, D-244; REC-INV; F-4. PBDIGIT-266, 349, 354, 365, 367, 368. Frontend baseline §4. Consumer requirements 2026-11-16 (F0).

## 7. Principal decisions and readiness re-check (2026-11-16, later the same day)
**Decisions.** The Principal: "I accept the recommendations written in the document" (the review recommending P-0, P-10 and P-14):
- **P-0 DECIDED: A.** F1-1 is paused. It is not resumed or changed without a new decision.
- **P-10 DECIDED: A.** Accepting an invitation is the person's declaration or binding; **it does not admit**. Admission stays a separate act by an authorised body (D-2, D-149).
- **P-14 DECIDED: A.** No new feature screens for these flows before their backend contracts exist; no invented APIs or mock production workflows.
- **Still OPEN** (the review asked only to "review" them): P-1, P-2, P-12, P-13.

**Readiness at `89190bfdb`.** Since `c3ce3053d` the only backend commit is `710694b63`: documents only (S2-6a close-out, D-260 … D-262, Geography §10). There is no new route, controller or context.

| Backend capability | Domain / application | HTTP contract | Authorisation | Frontend readiness |
|---|---|---|---|---|
| Organisation person profile and address (D-101) | Missing (no `app/Contexts/Organisation`) | Missing | Missing | **Blocked** (S4) |
| Organisation units and placement by act (D-79, D-114) | Missing | Missing | Missing | **Blocked** (S4) |
| Governance committee (organ), offices, AuthorityCheck (D-144) | Missing (stub only) | Missing | Missing (port unbound) | **Blocked** (S3) |
| Identity claim: issue, revoke, redeem (D-196) | Verified (I-1 … I-3) | Missing | Production refuses (`NoActingRefYet`) | **Blocked** (I-4 not authorised) |
| Membership admission (`AdmitMember`) | Verified | Missing | Missing (unbound until S3) | **Blocked** (S3) |
| Membership S2-6a (Governance push applied) | Verified | **None, and none needed**: an internal Governance → Membership relay with no user workflow | n/a | **No frontend consumer** (nothing to build) |
| Reference Geography G-M2 reads | Verified (read model) | Missing; Session A records it "MISSING, waits for the Principal to schedule" (consolidation §10, :234) | n/a | **Blocked** (scheduling) |

**Step B result: no capability in the journey qualifies.** Per the prompt, no work is manufactured.

**Frontend exposure of the PBDIGIT-368 findings (re-checked):**
- **S-1 (committee review):** no Vue file calls `committee.membership.review` or `apply`, so the frontend doesn't expose it. The route itself stays open (backend).
- **S-2 (invitation accept):** `Pages/Organisations/Members/Invite.vue` **sends** invitations (`useForm` POST); acceptance is a server redirect with no page. The unsafe step is backend-only, but every invitation this page sends leads to it.
- **S-3:** `Committee/Dashboard` is linked from `Committee/Edit.vue` and `Components/Committee/CommitteeList.vue`.
- **S-4:** `Components/CommitteeMemberManager.vue` (used by `Committee/Dashboard.vue:95`) **calls the unguarded** `/governance/committees/{id}/members` (GET, POST, DELETE at :377, :455, :485). It also fetches `/organisations/{slug}/api/governance/test-membership` (:541-542), which looks like a test or debug endpoint.
- **A frontend-only check would not make these safe** and isn't added (prompt §7). They go back to Session A.

## 8. Readiness matrix, third check (2026-11-16, HEAD `333dc509f`)
Since the second check, Session A committed `2756ad84c` (D-263 … D-265: the G-M2 contract approved, G-Q1 A, Q-F6 A) and `333dc509f` (G-M2-a: `publicationsConcerning` in the read model). **The G-M2 HTTP layer is in progress and uncommitted** (`routes/reference-geography.php`, `GeographyExplorerController.php`, `ExplorerPageData.php`, `GeographyPublicationsHttpTest.php`). It is not read as a contract until it is committed and handed over.

| Capability | Domain logic | Use case | HTTP contract | Authorisation | Frontend |
|---|---|---|---|---|---|
| Organisation person profile | missing (no `app/Contexts/Organisation`) | missing | missing | missing | **blocked** (S4) |
| Address read and update (D-101) | missing | missing | missing | missing | **blocked** (S4; P-1, P-2 open) |
| Organisation units and placement | missing | missing | missing | missing | **blocked** (S4) |
| Geography reference: search, history, detail, a place's publications (G-M2) | verified (`GeographyReadModel`; `publicationsConcerning` since `333dc509f`) | verified | **approved (D-263); implementation in progress, uncommitted** | `auth`, all signed-in users (D-265) | **wait for Session A's commit and handover** |
| Governance committees | stub only (`Governance/Domain/Committee/Committee.php`) | missing | missing | `AuthorityCheckPort` unbound | **blocked** (S3) |
| Committee detail and permitted operations | missing | missing | missing | missing | **blocked** (S3) |
| Identity invitation: issue, revoke, redeem | verified (I-1 … I-3) | verified (`IssueClaim`, `RevokeClaim`, `RedeemClaim`) | missing (no route) | production refuses (`NoActingRefYet`, `IdentityServiceProvider.php:45`) | **blocked** (I-4 not authorised) |
| Membership admission | verified (`Member::decideAdmit`) | verified (`AdmitMemberHandler`, no caller) | missing | unbound until S3 | **blocked** (S3) |

**First capability ready for frontend consumption: none.**
- Address (step 1 of the journey) is blocked by S4.
- G-M2 (step 2) will be the first one ready, as soon as its HTTP layer is committed and handed over. The consumer checklist is in the Session A handover §5.
- Committee and invitation screens are not started (P-14).
