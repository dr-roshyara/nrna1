# Softrew governance: root unit, Highest Committee and offices. Frontend readiness and decision package (2026-11-16)

**Status:** READINESS DESIGN by the frontend (Session B). **No screen is implemented; this decides nothing beyond the recorded Principal decisions.**
**Code state:** `election-flow-updated` @ `1693ef0ab`. Session A's uncommitted Membership work was not read as a source.
**Backlog:** PBDIGIT-378. **Builds on:** PBDIGIT-372 (Softrew discovery), PBDIGIT-375 (readiness audit), the handover `.claude/20261116-session-b-to-session-a-address-committee-invitation-handover.md` (§9 added).

## 1. Business summary
Before Softrew can manage members and its organisational areas, it needs **a body with authority**:
1. **the root unit** (the whole of Softrew), which is Organisation's;
2. **the Highest Committee** serving it, with **office holders** (Governance);
3. that committee **decides who admits members** (D-149).

Only then can members be invited and admitted. Lower units (provinces, districts), their committees and the placement of members come later (Organisation S4).

**Being Softrew's owner gives no Governance authority in the new model:** S3-1 "uses no legacy owner/admin role as authority" (D-269), and authority is never assumed (D-149, D-167).

**Today none of this exists in the backend.** There is no Organisation context, no Governance committee, offices or tenure, and no route.

## 2. Decisions (verified in the register at `1693ef0ab`)
| Ref | Exact meaning (quoted or close) | Use here |
|---|---|---|
| D-114 | root unit = "the top unit, whose organ is the Highest Committee"; "An organisation may start with only its root unit" | no provinces needed first |
| D-142 | "Organisation owns organisational structure and person-to-unit belonging" | the root unit is Organisation's |
| D-144 | "Governance owns committees (organs), their positions, appointments and terms of office"; "**Organisation supplies the unit a committee serves (D-106, D-142)**" | the committee ↔ unit link; Governance consumes the unit |
| record :88 [I] | "A committee belongs to exactly one unit" | **an inference, not ratified;** the UI must not hard-code it |
| D-149 | "nobody may approve membership applications until a competent committee decides … which body or office admits members" | screen 4 |
| D-269 | Governance S3-1 (organs/committees, functional offices, appointments, tenure, AuthorityCheck by the actual office holder) in parallel with S2; "no Organisation S4 … is authorised by this"; "no legacy owner/admin role as authority" | scope gate |

**Citation correction (done in this step):** four places in Session B documents cited "serving one unit (D-142)". They now cite D-144 for the committee ↔ unit link, D-142 for unit ownership, and mark "exactly one" as an inference. The meaning is unchanged. Files:
- `…/2026-11-16-frontend-integration-assessment-address-committee-invitation.md` (§2.2 row);
- `…/2026-11-16-softrew-workflow-frontend-discovery.md` (§4 row E);
- `…/2026-11-16-frontend-integration-readiness-audit.md` (§5 row 4);
- the handover §2 item 2.

## 3. Root-unit decision package
**Problem in plain language:** the Highest Committee must serve the root unit, which Organisation owns. Organisation (S4) isn't authorised or built, but Governance S3-1 is allowed to start.

| | A. Organisation id as a temporary root-unit reference | B. Minimal Organisation root unit first | C. Contract first; creation deferred |
|---|---|---|---|
| **Business meaning** | The committee "serves Softrew" via the organisation's id | Softrew gets a real root unit; the committee serves it | Governance is designed to serve an Organisation-supplied unit; **no committee can be created until that unit exists** |
| **Ownership** | Governance holds a value it doesn't own; the line between unit and organisation blurs | clean (D-142, D-144) | clean |
| **Consequence** | a migration later (references from organisation id to unit id); a risk of two ideas of "root" | needs a separately authorised, narrow S4 slice (D-269 excludes S4) | Governance S3-1 design and tests can proceed; **the frontend can build nothing actionable until B** |
| **Minimum backend contract** | the committee keyed by organisation | Organisation: "root unit of organisation O" (create on organisation creation or on demand; read) | a Governance port "unit served", bound to Organisation later |

**Principal decision (recorded): C now, then B when the narrow S4 slice is authorised.**

## 4. Frontend readiness: the four screens (design only)
Common to all four:
- `PublicDigitLayout`, one `h1`, en/de/np texts in `locales/pages/governance/` and `locales/pages/organisation/`;
- URLs and "act available" flags **from props**; Inertia `useForm` for writes;
- refusal codes shown as words; an unknown code shown as received;
- organisation-scoped (404/403 across organisations); no personal data beyond what the contract sends;
- tests on the M1/G-M2 pattern: synthetic props copied from the backend's HTTP tests, `data-*` hooks, RED → GREEN;
- `npm run quality:ratchet` stays green; browser check at 375/768/1280 px.

### Screen 1: Softrew root unit (Organisation)
- **Journey:** the owner or a member opens "Structure" and sees "Softrew (whole organisation)". It is never shown as a country or an official place.
- **Contract needed (B):** a read of the root unit {id, name, created at}, plus the URLs to its committees. Later, lower units.
- **States:** a root unit exists; not yet created ("the organisation's structure is not set up", with an act only if the backend offers it); refused.
- **Tests:** no Reference Geography wording or link; an empty state; isolation.

### Screen 2: Highest Committee (Governance)
- **Journey:** under the root unit, see the Highest Committee: name, status (established, ended), the unit it serves. "Establish committee" appears only if the backend reports the act as available.
- **Contract needed (S3-1 and B):** the committee read {id, name, status, served unit ref, established on}; an establish act (route, fields, refusals); "act available".
- **States:** none yet; established; ended; refused (codes from Governance, e.g. not authorised).
- **Tests:** the button appears only from the flag; refusal texts; one `h1`; no owner-role logic in Vue.

### Screen 3: offices and holders (Governance)
- **Journey:** the committee page lists its offices (e.g. chair, secretary) with the current holder and tenure ("from … until …"), and history. "Appoint" and "End tenure" appear only when offered.
- **Contract needed (S3-1):** offices {id, title}; tenures {holder display name, from, until, status}; appoint and end acts with refusals; "act available".
- **States:** vacant office; filled; ended tenure; future tenure; refused.
- **Tests:** a vacant office is shown as vacant, never as "you"; dates as text; **no inference of authority from membership or identity**.

### Screen 4: who admits members (Governance)
- **Journey:** "Membership admission" shows the body or office designated by a committee sitting (D-149), or **"Not yet designated: no one may admit members"**.
- **Contract needed (S3-1):** a read of the designated admitting body or office, plus the decision reference (sitting, date).
- **States:** not designated (an explicit text, not empty); designated; superseded.
- **Tests:** "not designated" never shows an admit button; the owner sees no admit act without designation.

**Not designed here:** member invitation and admission screens (Identity I-4; Membership), lower units and placement (S4), Forum and Newsletter.

## 5. Contract readiness matrix (at `1693ef0ab`)
| Contract | Status | Evidence |
|---|---|---|
| Organisation root unit: create / read | **missing** | no `app/Contexts/Organisation` |
| Highest Committee: establish / read | **missing** | Governance has only the stub `Domain/Committee/Committee.php` |
| Committee ↔ unit served | **missing** | — |
| Offices, appointments, tenure | **missing** | no Tenure/OfficeHolder code |
| AuthorityCheck ("act available") | **missing** | `AuthorityCheckPort` (Membership) unbound |
| Admission authority designation | **missing** | — |
| Invitation (I-4), admission | **missing HTTP** | PBDIGIT-375 rows 7–8 |

**READY: none.** The next frontend work depends on Session A's S3-1 handover (screens 2–4 design) and the Principal's later authorisation of B (screen 1, and actual creation).

## 6. Traceability
D-114, D-142, D-144, D-149, D-167, D-269; record :88 [I]; PBDIGIT-372, 375, 377, 378.
