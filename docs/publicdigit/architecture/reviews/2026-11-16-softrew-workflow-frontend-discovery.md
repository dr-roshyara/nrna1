# Softrew workflow: frontend discovery (Invitation → Membership → Geographic committee → Member association), 2026-11-16

**Status:** DISCOVERY by the frontend (Session B), for the Principal and Session A. **It decides nothing.**
**Code state:** `election-flow-updated` @ `1825a7c94`.
**Data:** Softrew's local development records, read with a **read-only** script (counts and selects; no write; `.env` not opened). **The browser extension was not connected**, so the page itself was read from its code, not seen.
**Backlog:** PBDIGIT-372. **Builds on:** `2026-11-16-frontend-integration-assessment-address-committee-invitation.md` (J0–J5) and the F0 request (PBDIGIT-365).

## 1. Summary for the Principal (business language)
- **What Softrew can do today, it does through the old (legacy) screens.**
  - **Invite:** you can invite people. Since Session A's fix (PBDIGIT-371), only the invited e-mail's owner can accept.
  - **Accepting an invitation makes that person an *active member at once*, with no member type and no approval.** That contradicts your rules: an invitation is not admission (D-196, P-10), and there is no "pending" or automatic member (D-2).
  - **Join and approve:** people can also apply ("join") choosing *General* or *active*, and an owner or admin approves. That path records the type and the fee.
- **Geographic committees:** today they need two set-up steps that Softrew hasn't done: governance levels and organisation geo units. They also use a fixed list of committee types (central, province, district, ward, …).
- **Assigning members to committees:** the old code decides eligibility from the member's *residence*, which your rule D-80 forbids. A separate data bug (S-6) currently hides that check by accident.
- **The new, rule-conforming model** (Identity invitations, Membership admission by an authorised body, Organisation units and placement, Governance committees and offices) **is not built yet**, except some backend parts with no screens possible.
- **So the central question is yours:** run Softrew now on the old screens, accepting known rule breaks, or wait for the new model, or a mix. See decision **S-1** (§7).

## 2. What Softrew contains (read-only, local data)
| Item | Value |
|---|---|
| Organisation | `SOFTREW`, `type=tenant`, `uses_full_membership=true`, id `01a1ddec-…` |
| Your access | 1 role: **owner** |
| Member types (`membership_types`) | **General** (`general`, fee 0.00 EUR, 30 months, voting rights no) · **active** (`active`, fee 10.00 EUR, 24 months, voting rights no, description "test") |
| Members, applications, invitations, participants | **0** each |
| Committees, committee assignments, committee associations | **0** each |
| Organisation geo units (`geo_administrative_units`) | **0** |
| Governance level definitions | **0** (platform-wide) |

**What the two types are:** each `membership_types` row is a **priced, time-limited membership offer**, with columns `fee_amount`, `fee_currency`, `duration_months`, `requires_approval`, `form_schema` and `grants_voting_rights`. **They are not ranks, roles or committee positions.**
- **How a type is chosen:** a member chooses one when applying (`MembershipApplicationController@store`, field `membership_type_id`); an approver confirms it for public applications; a renewal names one.
- **What it drives:** the fees (`MembershipFee`); the `members` row records the type.
- **The new ledger has no member type at all:** it records periods and terms (D-163); dues "Standing" is unused in release 1 (D-177).

## 3. The Softrew page and navigation (from code)
- `organisations.show` (`/organisations/softrew`) → `Pages/Organisations/Show.vue` with its partials (ActionButtons, MembershipWidget, …).
- **Its links:**
  - **members:** `organisations.members.index`, `organisations.members.invite`, `organisations.members.import`;
  - **membership:** `organisations.membership-types.index`, `organisations.membership.applications.*`, `organisations.membership.participants.*`, `organisations.membership.newsletters.index`;
  - **committees:** `/committees`, `/committees/create`;
  - **elections:** the election pages.
- **The two committee prerequisites are linked only from `Committee/Index`**, not from the organisation page: `organisations.governance.levels.index` (`Admin/GovernanceLevels`) and `organisations.geo.units.index` (`Admin/GeoUnits`).

## 4. The end-to-end journey today (legacy) vs the accepted model
| Step | Today (legacy, works?) | Accepted model (decisions) | Conflict |
|---|---|---|---|
| A. Invite | **Yes:** `organisations.members.invite(.store)`, owner/admin, e-mail + role; 7-day expiry; mail sent synchronously | Identity **claim** that grants nothing (D-196); `manage-claims` authority (Governance) | Partly; no claim UI possible (I-4 not authorised) |
| A2. Accept | **Yes:** `/invitations/{token}`; since PBDIGIT-371 only the verified invited e-mail | Binding only, not admission (P-10) | **Accept = active Member** (D-196, D-2, P-10); **no member type is set** |
| B. Admit | **Yes, two paths:** (1) via invitation (above); (2) apply (`membership.apply`, choose type) → owner/admin approves (`applications.approve`) → Member + fee | Admission by the body a competent committee designates (D-149); basis and term recorded (D-1, D-163); new ledger `AdmitMember` (no route; authority unbound until S3) | Path 2 is the closer one: an explicit decision and a type, but "owner/admin" is not a D-149 designated body |
| C. Member type | **Yes:** chosen at application; approver confirms | **Not in the new model** (no type in the ledger) | **Open:** where member types live in the new model (decision S-2) |
| D. Organisation units | **Legacy only:** `geo/units` (admin, axios JSON) and `governance/levels` | Organisation units, root unit by default (D-114, D-142, D-82); **S4 not started** | Legacy units are not Organisation S4 units |
| E. Geographic committee | **Yes, after D:** `committees.create/store`. Needs `governanceLevel` + `geoUnitId` (both required); type from a fixed list | Governance organ serving a unit that Organisation supplies (D-144; units: D-142; "exactly one unit" is an inference [I], record :88, *citation corrected 2026-11-16*); offices separate; **S3 not started**; legacy committee code **frozen** (D-144) | Building on legacy = building on frozen code |
| F. Associate member | **Yes, in code:** `committees.members.assign` (`committee_assignments`, `role_path`); eligibility by **residence** for geographic committees; and `CommitteeMemberManager` → unguarded `api/v1/governance/...` (PBDIGIT-368 S-4) | **Members belong to the unit, not to the committee** (D-114, PO-DR07-01). "Association" = placement in the served unit by an individual act (D-79), **or** an office appointment (Governance) | **Residence eligibility contradicts D-80**; S-6 data bug; S-4 unguarded |

## 5. Capability matrix
| Capability | Owner | Backend use case | HTTP / Inertia | Frontend | Class |
|---|---|---|---|---|---|
| Invite person | Identity | `IssueClaim` (new; no caller) · legacy controller | legacy only | legacy `Members/Invite.vue` | **PARTIALLY READY** (legacy) / **BLOCKED** (new: I-4) |
| Accept invitation | Identity | `RedeemClaim` (new) · legacy `accept` (secured, PBDIGIT-371) | legacy redirect only | none (redirect) | legacy works **but creates a member** (conflict) |
| Admit member | Membership / Governance | `AdmitMemberHandler` (new; no caller; authority unbound) · legacy approve | legacy only | legacy `Applications/Show.vue` | **PARTIALLY READY** (legacy) / **BLOCKED** (S3) |
| View member register | Membership | legacy `MemberController@index` | legacy `Members/Index` | legacy (Options API, no i18n) | legacy READY / new **NOT IMPLEMENTED** |
| Assign member type | Membership (legacy) | apply, approve, renew | legacy | legacy | legacy READY / new **BLOCKED** (decision S-2) |
| Create organisational unit | Organisation | — (S4) · legacy geo units | legacy `geo/units` JSON | legacy `Admin/GeoUnits` | new **NOT IMPLEMENTED** |
| Place member in unit | Organisation | — (S4) · legacy residence (`members.geography`, page missing) | legacy | none | new **NOT IMPLEMENTED** |
| Create geographic committee | Governance | — (S3) · legacy `CommitteeManagementController` | legacy | legacy `Committee/Create` | new **NOT IMPLEMENTED**; legacy frozen (D-144) |
| View committee / its members | Governance | — (S3) · legacy dashboard (no authorise, S-3) | legacy | legacy | new **NOT IMPLEMENTED** |
| Associate member with committee | Organisation (unit) / Governance (office) | — · legacy assign (residence rule) | legacy | legacy | new **BLOCKED** (S3, S4; decision S-3) |
| Manage committee offices | Governance | — (S3) | — | — | **NOT IMPLEMENTED** |

**READY in the new model: nothing for this journey.**

## 6. DDD assessment: risks
1. **Invitation = admission (legacy):** violates D-196, D-2 and P-10, and creates members without a type.
2. **Residence decides committee eligibility (legacy):** violates D-80 and D-114.
3. **Committee code lives in Membership (legacy):** it should be Governance (D-144, frozen).
4. **"Associate member with committee" isn't a concept in the accepted model.** Members belong to units; committees serve units; offices are Governance. The UI must name the act it really performs.
5. **Member types have no home in the new ledger.** Moving Softrew to the ledger would lose General/Active unless a context owns them.
6. **Open legacy security items** (PBDIGIT-368): S-3 (dashboard), S-4 (unguarded member API, used by `CommitteeMemberManager`), S-5 (global slug binding), S-6 (data mismatch), S-7 (mail, expiry), S-8 (test route). S-1 and S-2 are fixed (PBDIGIT-371).

## 7. Principal decisions
**S-1 (central): how does Softrew run until the new model exists?**
| Option | What it means | Consequence |
|---|---|---|
| **A** Run on the legacy screens now | Invite/apply → approve, committees via geo units and governance levels, assign. The frontend only polishes and fixes legacy screens. | Works soonest, but **breaks D-196 / D-2 / P-10** (invitation = member), **D-80** (residence), **D-144** (frozen code) and **D-160** (legacy store for a release-1 organisation). Data must later be migrated. |
| **B** Wait for the new model | Session A builds S4 (units, placement), S3 (committees, offices, authority), I-4 (claims), the admission route; the frontend builds new screens per contract. | Correct by design; Softrew stays empty until then. |
| **C (recommended)** Legacy **apply → approve** only, no committees yet; new model for everything else | Members join by application with General/active and the owner approves (the explicit-decision path). **No invitation-acceptance membership and no legacy committees.** Session A is asked to prioritise S4 → S3 → I-4 for Softrew. | Softrew gets real members now, by the least-conflicting path; committees wait for the conforming model. **D-149 and D-160 are still deviations (owner as approver; legacy store); they need your explicit interim waiver.** |

**S-2: where do General and Active live in the new model?**
- **A:** Membership classification (a named class on the membership record).
- **B:** a Finance offer (fee and term), with Membership recording only the term.
- **C:** organisation-specific rules data.

I recommend **B for fees and terms**, with a small Membership classification only if the types also carry rights (today `grants_voting_rights` is false for both). Your earlier rule "FeePaid is a Finance fact" points the same way.

**S-3: what does "associate a member with a committee" mean for Softrew?**
- **A:** place the member in the unit the committee serves (D-114, by act).
- **B:** appoint them to an office in the committee (Governance).
- **C:** both, as separate acts.

I recommend **C, shown as two distinct actions**.

**Also confirm:** is "Active Member" the €10 / 24-month offer named `active`, or did you mean an engagement level? The data says the former.

## 8. Implementation sequence (frontend)
- **Before S-1:** no new screen (P-14).
- **If S-1 = C:**
  1. Fix and modernise the legacy **apply → approve** screens test-first: `Organisations/Membership/Apply.vue`, `Applications/Show.vue` (the M1 pattern, i18n). They are **legacy-model** work by your explicit decision.
  2. The rest per new contracts (J1–J5).
- **If S-1 = B:** the frontend waits for Session A's handovers in the order S4 → S3 → I-4 / admission.

## 9. Traceability
D-1, D-2, D-79, D-80, D-82, D-83, D-114, D-142, D-144, D-147, D-149, D-160, D-163, D-177, D-196; P-10, P-14; PO-DR07-01; PBDIGIT-365, 367, 368, 371, 372. Session A handover: `.claude/20261116-session-b-to-session-a-address-committee-invitation-handover.md` §8.
