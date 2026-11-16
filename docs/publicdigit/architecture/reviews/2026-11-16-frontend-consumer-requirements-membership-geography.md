# Frontend consumer requirements: Membership and Reference Geography (2026-11-16)

**Status:** CONSUMER REQUEST from the frontend to Session A and the Principal. **It is not a contract and decides nothing.** It names what planned screens need. The backend owner designs, proposes and gets acceptance for the contracts that answer it.
**Author:** Session B (frontend only). **Approved for writing by:** the Principal ("A — Approved", F0, 2026-11-16).
**Plan:** `docs/plans/20261116-1012-frontend-membership-geography-plan.md` (phase F0) · **Backlog:** PBDIGIT-365.
**Builds on:**
- the frontend assessment and baseline: `2026-11-16-frontend-architecture-assessment.md`, and `../publicdigit-frontend-architecture-baseline.md` (ACCEPTED; §4 "No contract, no screen");
- the S2 plan `docs/plans/20261115-0510-release-1-build-slice-s2-membership-lifecycle-plan.md` (APPROVED, D-236);
- PBDIGIT-354 and PBDIGIT-355;
- Reference Geography guides 20–23 and 36–38.

**Code state read:** `election-flow-updated` @ `94f1fd024`. Session A's uncommitted S2-6a work was **not** read as a source.

## How to read this document
Every statement carries one of five labels. They must not be mixed:

| Label | Meaning |
|---|---|
| **[EXISTS]** | A backend capability that is in the code today (file cited). |
| **[MISSING-HTTP]** | No route, controller or Inertia page exposes it. |
| **[NEED]** | What the screen must answer or offer. Phrased as a need, **not** as a DTO or endpoint design. |
| **[SESSION-A]** | Work only the backend owner can do. |
| **[PRINCIPAL]** | A decision only the Principal can take. |

**What this document does not do:**
- It invents no refusal code, membership state, endpoint, DTO or authority rule.
- The codes listed below are **existing** backend values, quoted as integration needs.
- The frontend owns only their wording (en / de / np).

---

## 1. Summary for the Principal (business language)
- **Session A's new membership register exists, but no screen can use it yet.** No web address leads to it, and there is no agreed description of what a screen receives.
- Every membership act (admit, renew, suspend, resign, …) is **switched off in production on purpose** until Governance (S3) supplies authority. Scheduled resignations also wait for the Organisation calendar (S4).
- **This document tells Session A what the three planned membership screens and the geography additions need**, so the contracts are designed for real screens rather than guessed by the frontend.
- **One geography improvement needs no backend work:** the explorer pages already accept a date. A date picker could be built now, if you want it before the other geography additions.

---

## 2. Membership: what exists today

**[EXISTS] Domain and use cases** (Session A, PBDIGIT-354, `app/Contexts/Membership/{Domain,Application,Infrastructure}/Organisational/`):
- **Facts** on the `Member` aggregate: Admit, Renew, Suspend, Restore, End, ScheduledResignation, Correct, Void, Annul.
- **Commands:**
  - `AdmitMember`, `RenewMembership`, `SuspendMembership`, `RestoreMembership`;
  - `ResignMembership`, `ScheduleResignation`, `WithdrawScheduledResignation`;
  - `RecordDeath`, `CorrectMembershipRecord`, `VoidMembershipRecord`, `EndMembership`.

  Each command carries `actor` and `idempotencyKey`. Dates are integers (day numbers). Evidence is an `evidenceRef` where required.
- **Outcomes:** `CommandOutcome` is appended, a domain refusal (`RefusalReason`) or an application refusal (`ApplicationRefusal`). `DeclarationOutcome` is the same for scheduled resignations.
- **Published language** (`…/PublishedLanguage/`):
  - **C1 `MembershipCoverageResolved`** (schema v2): `coverage`, `inForce` and `suspended` as lists of `CoverageInterval {from, to|null}`. "For current views only."
  - **C2 `CoverageKnownAt`** (`byMembershipIds`, `byPersonRefs`, at a time τ): answers with items carrying the same three lists, or a refusal `BOUNDARY_NOT_CLOSED | SOURCE_NOT_LEDGER | CROSS_ORGANISATION`. **"A refusal is never 'not a member'"** (`CoverageKnownAtRefusal.php`, K-5).
  - **The S2 plan decided (Q-1 option A):** no separate `MembershipStanding` contract in S2. Standing means the C1/C2 intervals.
- **Scheduled resignations:** `ScheduledResignationStorePort::forMember()` and `find()` read a member's declarations.
- **Authority:** `AuthorityCheckPort::check()` (Governance's port; **unbound in production until S3**). `ownAct` counts only when the actor is the subject (`DecideAndAppend.php`).
- **Acts** (`MembershipAct`):
  - `admit-member`, `record-resignation`, `record-death`, `renew-membership`, `suspend-membership`, `restore-membership`, `correct-membership-record`, `void-membership-record`;
  - `exclude-member` and `annul-membership-act`: **push only from Governance (D-257). Never a UI action.**

**[EXISTS] Codes a screen will have to explain** (quoted, not new):

| Source | Values |
|---|---|
| `ApplicationRefusal` | `not_authorised`, `member_not_found`, `concurrent_modification`, `idempotency_key_conflict`, `valid_time_not_storable`, `record_time_unavailable`, `authority_undetermined`, `own_act_not_applicable`, `declaration_not_found` |
| `RefusalReason` (domain; 45 values at `94f1fd024`) | e.g. `not_in_force`, `period_ended`, `scheduled_resignation_already_pending`, `scheduled_date_not_after_declaration`, `withdrawal_after_effective_date`, `scheduled_resignation_takes_effect_first`, `death_evidence_required`, `correction_evidence_required`, `value_unchanged`, `exclusion_is_push_only`, `renewal_term_required`, `effective_date_after_decision_date`. The full list is in `Domain/Organisational/RefusalReason.php`. |
| `CoverageKnownAtRefusal` | `BOUNDARY_NOT_CLOSED`, `SOURCE_NOT_LEDGER`, `CROSS_ORGANISATION` |
| `EndKind` | `resignation`, `exclusion`, `death`, `legacy` |

**[MISSING-HTTP]** No route, controller or Inertia page uses any of the above (`grep` over `routes/` and `app/Http`: none). The S2 plan says "HTTP stays thin (none planned in S2)".

**[EXISTS, legacy; not the new model]** `organisations.membership.dashboard` renders `Organisations/Membership/Dashboard/Index` with a `memberSelf` block, built from the legacy `Member` model (statuses active, inactive, suspended, archived, expired, ended).
- The frontend assessment says: **don't extend legacy pages into the new model.**
- PBDIGIT-339 fixed its cache leak; that fix is awaiting acceptance.

---

## 3. Membership screens: consumer needs

### M-S1 "My membership" (the member themself)
- **User:** a signed-in person viewing **their own** membership in one organisation.
- **Business questions:**
  - Am I a member, and since when?
  - Until when does my current period run?
  - Is my membership suspended, and for which period?
  - Has it ended, and why (kind)?
  - Have I declared a resignation that hasn't taken effect yet, and from which date?
- **[NEED] Information:**
  - the in-force periods, suspended periods and coverage periods (the C1/C2 intervals, with an open end allowed);
  - an end and its `EndKind`;
  - each pending scheduled resignation (its declaration id, declaration date and effective date) and whether it can still be withdrawn;
  - the organisation's name;
  - **the point in time the answer describes** (as known at), so the page can say what "now" means.
- **[NEED] Acts:**
  - resign now · schedule a resignation for a date · withdraw a pending scheduled resignation;
  - **shown only when the backend says the act is available to this person.** The frontend never derives that from data.
- **[NEED] Refusal and error cases:**
  - every `ApplicationRefusal` and `RefusalReason` value that the three acts can return, as a stable code with field-level errors where an input caused it;
  - **a C2 refusal (`BOUNDARY_NOT_CLOSED`, `SOURCE_NOT_LEDGER`) must reach the page as "cannot be shown at the moment" and must never be rendered as "not a member" (K-5).**
- **[NEED] Privacy and isolation:**
  - only the authenticated person's own data, for the organisation in the URL;
  - never in shared Inertia props, never in a shared cache (PBDIGIT-339);
  - `CROSS_ORGANISATION` must never leak data from another organisation.
- **[NEED] Accessibility:** one `h1`; periods as a list or table with text dates, not colour only; act confirmations in a dialog with focus return; errors in `role="alert"` (baseline A-1 to A-6).
- **[NEED] Navigation:**
  - a GET page per organisation;
  - each act as a form submission that redirects back with a success flash, or with the refusal code in the errors bag (the Inertia 2 pattern in `.claude/CLAUDE.md`);
  - the header link "My membership" will point to this page (it now points to the legacy dashboard).
- **[SESSION-A]:**
  - a read contract for the self-view (whether over C2 or another published query is Session A's design);
  - a GET route and controller;
  - POST routes for the three acts that map to `ResignMembership`, `ScheduleResignation` and `WithdrawScheduledResignation`;
  - how "act available" is expressed (an authority answer, never a frontend rule).
- **[PRINCIPAL]:**
  - when an organisation is switched to the ledger as its source of truth (today `FailClosedMembershipSourceOfTruth` → `SOURCE_NOT_LEDGER`);
  - whether the read-only page may ship before S3 makes the acts possible.
- **Dependencies:** acts need S3 (authority). Scheduling also needs S4 (`OrganisationCalendar`, D-239).
- **Acceptance (frontend side):** the spec covers every listed refusal; no "not a member" text appears for a refusal; there is no cached or shared self data.

### M-S2 Member record (recording authority or administrator)
- **User:** a person whom **Governance** authorises to record membership facts for one organisation.
- **Business questions:**
  - What has been recorded for this member, when, by which act, and on what evidence?
  - What is their standing on a given date?
- **[NEED] Information:**
  - the member's fact history in order: kind, effective date, decision date, `EndKind` for ends, evidence reference where recorded;
  - corrections and voids **linked to the fact they target** (`targetFactId`);
  - the same three interval lists as M-S1;
  - no data of other members.
- **[NEED] Acts:**
  - admit · renew · suspend · restore · record a death · correct a fact · void a fact;
  - each shown only when the backend reports the act as available;
  - inputs follow the commands: effective date, decision date, term `until` or unlimited, evidence reference where required, target fact for correct and void.
  - **Not offered, ever:** exclusion and annulment (push only, D-257; `exclusion_is_push_only`).
- **[NEED] Refusals:** all codes the seven acts can return, plus `concurrent_modification` (the page must reload, not overwrite) and `idempotency_key_conflict`.
- **[NEED] Privacy and isolation:** organisation-scoped; never cached across users; evidence shown as a reference, not as a document, unless a contract says otherwise.
- **[NEED] Accessibility:** history as a table with header cells; a confirmation dialog for every act; no colour-only status.
- **[SESSION-A]:**
  - a member-record read contract, including fact history (**no published read of the fact history exists today**; only intervals and declarations do);
  - GET and POST routes;
  - how the idempotency key is created for a form submission (server or client is Session A's design);
  - how act availability is reported.
- **[PRINCIPAL]:** none beyond S3's acceptance.
- **Dependencies:** S3 (authority) for every act.

### M-S3 Member register (administrator)
- **User:** an authorised administrator of one organisation.
- **Business questions:** Who was a member on date *t*? How many? Find one person.
- **[NEED] Information:**
  - for a chosen date: the members in force (identified by person and membership);
  - their standing on that date (in force or suspended);
  - total count;
  - paging;
  - **the as-known-at point** the list describes.
- **[NEED] Actions:** choose a date, search by name, filter by standing, page. All are GET navigations (`router.get`, `preserveState`). There are no writes on this page; a row links to M-S2.
- **[NEED] Refusals:** the C2 refusals as "cannot be shown at the moment", never as an empty register.
- **[NEED] Privacy and isolation:** one organisation only; names and contact data only as far as the contract allows.
- **[SESSION-A]:**
  - a register read contract and route;
  - how a person's display name reaches the page. Membership holds `personRef`; names belong to Identity, so this may need an Identity read.
- **[PRINCIPAL]:** which personal fields an administrator may see on the register (privacy).

---

## 4. Reference Geography: consumer needs (G-M2, read-only)

**[EXISTS]** `GeographyReadModel` (`app/Contexts/ReferenceGeography/Application/Published/`, G-5 ACCEPTED 2026-11-13):
- `lookup(text, validDate, knowledge, withinUnitId?, scheme?, limit)` → `LookupMatch {unitId, quality: exact|very_high|high|medium|low, score, matchedOn: name|identifier, matchedValue, detail, partial, mergedInto}`. "A suggestion only… a lookup never places anyone" (D-79, D-80).
- `publicationsSince(afterPosition, knowledge, limit)` → `PublicationEntry {position, recordedAt, kind, revisionId, contentVersion, governanceRule, claimKinds, subjects, merges, noticeKind, concernsPosition, correctsPosition}`.
- `approvalStatus(position, knowledge)` → `ApprovalHistory {publication, knownAt, status: approved|approval-defective|confirmed|corrected|finding-closed, correctedAt, events[{position, event: finding|confirmation|closure|correction}]}`.
- `resolve(unitId, knowledge)` → `Resolution {requested, canonical, merged, …}`.
- **[EXISTS] HTTP (M1, already has UI):**
  - `GET /geography`, `/geography/k/{position}` (`ReferenceGeography/Explorer`) and `/geography/k/{position}/places/{unitId}` (`ReferenceGeography/Place`); `web, auth`;
  - **the `date` query is already accepted and validated** (`GeographyExplorerController.php:34,46,58`; error on session key `date`).

| Need | [NEED] what the page must show or do | Status |
|---|---|---|
| **Valid-date picker** | Choose the date the explorer and place pages describe. Today, past and future dates are allowed as the backend permits. A wrong date shows the backend's `date` error. | **[EXISTS]: no backend work needed.** It's a frontend-only addition to M1. **[PRINCIPAL]:** build it now, or with the rest of G-M2. |
| **Place search** | A text field. Results show the place label (as M1 shows labels), match quality as text, what matched (name or identifier, with `detail`), a partial-match note, and a merged-into note that links to the canonical place. Results link to the Place page at the same position and date. | **[MISSING-HTTP] [SESSION-A]:** a GET route over `lookup` at a position and date; optional scope within a unit or scheme. |
| **Publication history** | A list of publications after a position: position, recorded time, kind, the affected places (`subjects`) as links, merges, and the notice kind with the position it concerns or corrects. Paged by position. | **[MISSING-HTTP] [SESSION-A]:** a GET route over `publicationsSince`. **[PRINCIPAL]:** who may see it (all signed-in users, like M1, or fewer). |
| **D-90 approval status** | On the Place page (or per publication), the status as text, not colour only, and its history of events in order. "As known at" stays explicit. | **[MISSING-HTTP] [SESSION-A]:** how a place page learns which publication(s) to ask about. Today `approvalStatus` takes a publication position, not a place. |
| **Merged place** | When a requested place was merged, show the canonical one. | **[EXISTS]** in M1 (`mergedInto` on the place profile); no new need. |

- **Isolation and privacy:** Reference Geography is platform-wide reference data with no member or person data. "Published language: strings and ints only, never persons" (`ApprovalHistory.php`).
- **[NEED] Accessibility:**
  - the search field has a visible label;
  - results are in a list, announced politely when they change;
  - every result is keyboard reachable;
  - the date picker is a native `<input type="date">` with a label.
- **Out of scope ([PRINCIPAL]):** any write UI (revisions, publishing, stewards, candidates, objections, import), until P-1 to P-3 are settled and a write UI is authorised. There is no second Geography model in the frontend; G-M2 extends `types/referenceGeography.ts` and the M1 pages.

---

## 5. Cross-cutting needs (all screens)
1. **Stable codes, frontend wording.** Refusals arrive as the existing code strings above, in the Inertia errors bag (field-level where an input caused them), or as one form-level key. The frontend maps codes to en/de/np texts and never re-decides them.
2. **No frontend business rules.** Whether an act is available, whether a person is a member, and which dates are allowed are answered by the backend. The frontend only renders the answer.
3. **Dates:**
   - the commands use integer day numbers, and the published intervals use `YYYY-MM-DD` strings;
   - **[NEED]** pages receive dates as `YYYY-MM-DD` and send them the same way, unless Session A decides otherwise;
   - the conversion stays in the backend adapter.
4. **As known at:** every read answer names the point in time it describes, as M1 does with `knownAt`.
5. **No shared or cached personal data:** per-request page props only, never global Inertia shared props, never a client store that outlives the page.

## 6. Open questions (for Session A and the Principal)
| # | Question | Owner |
|---|---|---|
| Q-F1 | The self-view's source: over C2 (`byPersonRefs`), or a separate read for one person? | Session A (design), Principal (acceptance) |
| Q-F2 | How is "act available for this person" reported (authority answer, flags)? | Session A after S3, Principal |
| Q-F3 | Fact history for M-S2: no published read exists. Is one wanted in release 1? | Principal |
| Q-F4 | Personal fields on the register (M-S3); names come from Identity. | Principal (privacy), Session A |
| Q-F5 | Idempotency keys for form submissions: who makes them? | Session A |
| Q-F6 | Who may see the publication history and approval status? | Principal |
| Q-F7 | Build the date picker (no backend work) now, or with G-M2? | Principal |
| Q-F8 | When does the first organisation switch to the ledger as its source of truth? | Principal |

## 7. Traceability
- **Plan:** F0 · **backlog:** PBDIGIT-365 · **handover:** `.claude/20261116-session-b-to-session-a-frontend-consumer-requirements-handover.md` · **guide:** `developer_guide/frontend/02_consumer_contract_integration.md`.
- **Decisions referred to:** D-79, D-80, D-90, D-236 (Q-1 A), D-239, D-257; K-5; PBDIGIT-339, 346, 354, 355.
