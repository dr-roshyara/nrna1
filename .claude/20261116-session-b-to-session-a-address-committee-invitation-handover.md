# Handover: Session B → Session A, Address → Committee → Invitation discovery, and backend security findings (2026-11-16)

**From:** Session B (frontend only). **To:** Session A (backend). **Origin:** the Principal's new priority "Address → Committee → Invite a person as a member", discovery step.
**Status:** information and consumer needs. **It creates no authority, assigns no work and decides nothing.** Line references are at `c3ce3053d`; your uncommitted edits to the discovery record may shift them.

## 1. Read first
`docs/publicdigit/architecture/reviews/2026-11-16-frontend-integration-assessment-address-committee-invitation.md` (PBDIGIT-367).
- **In short:** the accepted decisions separate the three steps. The address belongs to Organisation (D-101), the committee to Governance (D-144), and the invitation to Identity's claim (D-196) followed by a Membership admission (D-2, D-149).
- **Address never decides unit or committee** (D-79, D-80, D-114, D-147).
- **No new-model backend exists for any of them** (S3, S4, I-4).

## 2. Consumer needs, when the Principal schedules them (§4 of the assessment)
1. **Organisation S4:** person profile and address as supplied (D-101, country profile D-81); units; placement by act; unit served.
2. **Governance S3:** committee (organ), offices and holders as of a date; AuthorityCheck answers usable as "act available".
3. **Identity I-4:** HTTP for issuing, revoking and redeeming a claim; claim status; code delivery.
4. **Membership:** an application or Admit naming the declaration, after the Principal decides REC-INV (P-10).

## 3. Legacy backend security findings (PBDIGIT-368), for your assessment, not fixed by Session B
| # | Finding | Evidence |
|---|---|---|
| S-1 | **Any verified user can review (approve or reject) committee membership applications.** `ReviewMembershipApplicationRequest::authorize()` returns `auth()->check() && hasVerifiedEmail()`; the same goes for apply. Against D-149. | `app/Contexts/Membership/Infrastructure/Http/Requests/Desktop/ReviewMembershipApplicationRequest.php:11-14`; route `committee.membership.review` |
| S-2 | **Accepting an organisation invitation never checks that the signed-in user owns the invited e-mail.** Whoever holds the link becomes an **active legacy Member** (for every role, including admin and commission). | `app/Http/Controllers/Organisation/OrganisationMemberInvitationController.php:110-237`; already in PBDIGIT-266 :61 |
| S-3 | `committee.dashboard` has no `authorize`. | `CommitteeDashboardController@show` |
| S-4 | `api/v1/governance/committees/{id}/members` (store) has no authorisation; the D-144 gap. | `routes/api_v1.php:49-56` |
| S-5 | The `{committee}` slug is bound globally, but slugs are unique only per organisation; the committee route group lacks `ensure.organisation`. | `routes/committee/committeeRoutes.php:26` |
| S-6 | Data mismatches: committee `store` writes `operational_geo`, while eligibility reads `geo_unit_id`; `update` ignores `geo_reference` and uses unimported `GeoReferenceBuilder`/`GeoReference`; residence is read from `users.residence_geo_unit_id` via `User::find(memberId)`, but written to `members.residence_geo_unit_id`. | `CommitteeManagementController.php:110,142-194`; `SessionMemberGeoPathProvider.php:25-31` |
| S-7 | Organisation invitation mail is sent synchronously after the row is saved (an SMTP failure leaves a pending row); `expired` is never written; the cancel step also cancels pending **participant** invitations for the same e-mail. | controller :77-94 |

## 3a. Addendum (2026-11-16, re-check at `89190bfdb`)
- **S-8:** a `test-membership` route in `routes/api/governance.php:29` and `routes/governance-api.php:30`, called by `Components/CommitteeMemberManager.vue:541-542` (on `Committee/Dashboard`).
- **Frontend exposure:** S-3 and S-4 are reachable from `Committee/Dashboard`; S-2 is reached by invitations sent from `Organisations/Members/Invite.vue`.
- **Principal decisions recorded:** P-10 A (accepting an invitation is not admission), P-14 A, P-0 A.

## 4. Not requested
- No change to the frozen legacy committee code beyond your own security judgement (D-144).
- No Reference Geography route before a later release uses it (D-147).

## 5. G-M2 handover checklist: what Session B needs to consume it (2026-11-16, third check)
Session B will not build from the proposal alone (Principal instruction). When G-M2-1 … G-M2-4 are committed, the handover should state, per page:
1. **Route:** name, URI and method. Session B prefers URLs **passed in props**, as M1 does with `url` and `latestUrl`, so the page needs no Ziggy name.
2. **Inertia component name and exact props:** field names, types, nullability, list ordering, and how `knownAt` / `validDate` / `language` are shared with M1's `common()`.
3. **Pagination:** the cursor or `afterPosition` and limit parameter, and how "next" is expressed in the props.
4. **Validation and errors:** search text rules (minimum and maximum length); session error keys (as `date` today); 404 for an unknown position, publication or place; the 503 boundary case.
5. **Semantics:** that nothing after the pinned position is ever shown; the `LookupMatch.quality` values; the `ApprovalHistory.status` and `event` values as strings (Session B maps them to en/de/np text).
6. **Tests:** the `GeographyPublicationsHttpTest` (or equivalent) names that pin these props. Session B mirrors them in `types/referenceGeography.ts`.

## 6. F4 preflight (2026-11-16, HEAD `f5fd0281e`): G-M2 is ready in content, not yet committed
- **Read (draft, uncommitted):** `.claude/20261116-session-a-to-session-b-g-m2-read-contract-handover.md` and guide 38. **They answer the §5 checklist:** routes, pages, exact props with examples, URLs in props, paging, the validation error fields, 404s, `quality` / `status` / `event` values.
- **Blocking F4:**
  1. **Commit the G-M2 HTTP layer, the test and the handover.** Today `routes/reference-geography.php`, `GeographyExplorerController.php`, `ExplorerPageData.php`, `GeographyPublicationsHttpTest.php`, guide 38 and the handover are uncommitted. By the Principal's instruction, Session B builds only on committed code.
- **Non-blocking clarification:**
  2. **The 503 boundary case.** M1's `/geography` can answer 503 while the boundary is closing. Do the new routes share it, and how should a page show it? Guide 38 doesn't say.
- **Session B starts F4.1 (search)** as soon as item 1 is committed. It will verify props against the committed `GeographyPublicationsHttpTest`, not the draft.

## 7. J1 handover request: organisation-local person profile and address (2026-11-16, readiness J0 at `79a81fd66`)
**Status at `79a81fd66`:** NOT IMPLEMENTED. There is no `app/Contexts/Organisation`, no person profile, no address use case, route or test. Under the Principal's instruction, Session B writes **no address code** until the items below are committed and handed over. Ownership: **Organisation** (D-101, D-111). Address is not Identity data (D-102).

**What the frontend needs, so the screen can be built without guessing** (the shapes are Session A's to design; these are needs):
1. **Domain:** the organisation-local person profile holding the address **"as supplied, with its components and resolution"** (D-101), with components per the country's dated profile (D-81). Streets are components, not units (D-83).
2. **Use cases:**
   - read one person's profile and address;
   - update the address (actor recorded).
   - Plus, to reach a person at all: list or find the organisation's people records (D-111).
3. **HTTP / Inertia:**
   - a GET page for one person in one organisation, and the list or find page;
   - a write route for the address.
   - The props should include the person's organisation-local reference (which one: `LocalEntryRef` / `OrganisationPersonRef`, D-113?) and the address.
   - **For the form:** the country's component definitions (order, label key or text, required, format hint).
   - The URLs for each action, as M1 and G-M2 pass them.
   - The acts available to this viewer, if any are restricted.
4. **Validation:** an error key per component and for the country; the backend owns every format rule (no frontend copy).
5. **Authorisation:** who may read and who may change a profile before Governance S3 exists. Cross-organisation access must give 404/403, **proven by a test**.
6. **Tests to hand over:** props shape, validation keys, organisation isolation, and no effect on unit or committee (D-79, D-80, D-114).
7. **Open Principal decisions that shape the contract:**
   - **P-1:** one contact address, or several types;
   - **P-2:** is an address required before an invitation.

   Recommendations are in the assessment §5. Without P-1 the form's shape is undefined.

**Not requested:** any Reference Geography resolution of an address (D-147 defers it); any link from address to unit or committee.

## 8. Softrew workflow: backend needs (2026-11-16, at `1825a7c94`; discovery `docs/publicdigit/architecture/reviews/2026-11-16-softrew-workflow-frontend-discovery.md`)
The Principal wants Softrew to work end to end: invite → admit (General or Active) → geographic committees → members with committees. **Nothing in the new model is reachable yet.** Consumer needs, in the Principal's journey order (the shapes are yours to design; this invents nothing):
1. **Organisation S4:**
   - units (root by default, D-114; organisation-defined, D-82);
   - placement of a member in a unit by an individual act (D-79);
   - read: the units and the members of a unit;
   - organisation-scoped, with an isolation test.
2. **Governance S3:**
   - a committee (organ) serving a unit that Organisation supplies (D-144; units D-142). "Exactly one unit" is an inference [I] (record :88), not ratified. *(Citation corrected 2026-11-16.)*
   - offices and holders;
   - AuthorityCheck answers the frontend can render as "act available";
   - read: committees per unit with their offices.
3. **Identity I-4:** issue, revoke and redeem a claim over HTTP; claim status; delivery. **Redemption binds only** (D-196, P-10).
4. **Membership:** an admission route (application or Admit naming the declaration) with the designated authority (D-149); a member-register read.
   - **Member types (General / Active)** have no home in the ledger. **The Principal decides S-2 first.**

**Pending Principal decisions that shape these contracts:**
- **S-1:** run on legacy now / wait / mix (C recommended);
- **S-2:** where member types live;
- **S-3:** "associate with committee" = unit placement and/or office (both, as separate acts, recommended).

**Legacy items to weigh if S-1 keeps any legacy path:** PBDIGIT-368 S-3 … S-8. Notably S-4 (the unguarded member API used by `CommitteeMemberManager`) and S-6 (committee `store` writes `operational_geo`, eligibility reads `geo_unit_id`).

## 9. Softrew governance: what the first screens need from Governance S3-1 (2026-11-16, at `1693ef0ab`)
**Principal decision on the root unit: C now** (S3-1 is designed against an Organisation-supplied unit, D-144; no committee is created until it exists), **then B** (a minimal Organisation root unit) when that narrow S4 slice is authorised. D-269 excludes S4.

**Consumer needs** (the shapes are yours; full screen specs in `docs/publicdigit/architecture/reviews/2026-11-16-softrew-governance-frontend-readiness.md` §4):
1. **Highest Committee:** read {id, name, status, served-unit reference, established on}; an establish act with refusal codes; an "act available" flag from AuthorityCheck.
2. **Offices and tenure:** offices {id, title}; tenures {holder display name, from, until, status}; appoint and end acts with refusals; "act available".
3. **Admission authority (D-149):** a read of the designated admitting body or office and its decision reference, or an explicit "not designated".
4. **No legacy owner/admin role as authority** (D-269). The frontend shows acts only when your props say so.

**Please state in the S3-1 handover** how the served-unit reference looks before Organisation exists (option C), so the screens can show "structure not set up" correctly.
