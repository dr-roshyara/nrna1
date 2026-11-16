# Frontend integration-readiness audit: four contexts and the Softrew workflow (2026-11-16)

**Status:** AUDIT by the frontend (Session B), for the Principal and Session A. Documentation only; **it decides nothing.**
**Code state:** `election-flow-updated` @ `d67b2dfe6`, re-checked against Session A's later `1cb6c33df`. **That commit's four-context status baseline (PBDIGIT-373) agrees with this audit:** Forum needs Governance T-1 and Newsletter needs Organisation K-4/T-2/T-4, so the approved order is S3 → S4 → S5 Forum → S6 Newsletter. **It is the backend's source of truth; this audit is the frontend's view of it.** Session A's open decision **Q-G-A** (working order) is the Principal's.
**Backlog:** PBDIGIT-375 (this audit), PBDIGIT-376 (frontend toolchain finding).
**Builds on:**
- the Softrew discovery `2026-11-16-softrew-workflow-frontend-discovery.md` (PBDIGIT-372);
- the Session A reply `.claude/20261116-session-a-to-session-b-address-journey-reply.md` (`54eb9d48a`);
- the handover `.claude/20261116-session-b-to-session-a-address-committee-invitation-handover.md` §8.

## 1. Summary for the Principal (business language)
- **Geography is the only new-model area users can use in the frontend:** search, the explorer, place pages, publication history, one publication with its approval status, and a place's publications. It is tested, but only with synthetic data and component tests. It has **not** been seen in a signed-in browser.
- **Membership, Forum, Newsletter and the Softrew workflow** have no new-model backend the frontend could use. **Session A's current authorised work** (Membership D-262 / S2-6b) **does not include** Organisation S4, Governance S3 or Identity I-4. Starting them is your priority decision.
- **New finding:** the project's **TypeScript check and lint commands don't work** (a tool version mismatch). No frontend code, old or new, is currently type-checked or linted (PBDIGIT-376).

## 2. Principal decisions recorded
The Principal: "I accept the recommendations written in the document":
- **S-1 B:** wait for the new model; no legacy exception for Softrew.
- **S-3 C:** unit placement and office appointment are two separate acts.
- **S-2 stays OPEN:** the recommendation was to separate price/payment (Finance), admission and period (Membership) and any rights-bearing category (explicit owner), and let Session A examine it during Membership discovery.

## 3. Geography frontend verification (PBDIGIT-370)
| Check | Result (re-run at `d67b2dfe6`) |
|---|---|
| Commits present | `99d70312a` (F4.2), `d1f7f6778` (F4.3), `1825a7c94` (F4.4); F4.1 `34c23449f` |
| Backend contract unchanged since `2ca91c381` | yes (no later commit touches the G-M2 routes, controller or page data) |
| Fixtures equal the backend's asserted shapes | **yes**: Search result keys = `test_search_finds_…` key list; history entry keys = `test_history_pages_…` key list; Place `publications[]` items, `publicationsMore` and `publicationsUrl` = `test_a_place_lists_its_publications_…` |
| Place page with the exact backend shape, filled and empty | **already covered** by `PlacePublications.spec.js` ("lists them …", "says when no publication concerns the place"). **No duplicate test added.** |
| "Defaults may hide a missing prop" | A frontend test cannot detect that the backend omits a prop. **The guard is the backend HTTP test, which asserts all three props are present.** The frontend defaults only keep the M1 page renderable. |
| Geography specs plus the locale guard | **62/62 pass** |
| Full suite | **410 pass / 4 fail / 3 skipped.** The 4 failures are the known Election baseline (6 files); none are new |
| Design check / build | 91 (baseline 91) / succeeds |
| TypeScript check / lint | **not runnable** (PBDIGIT-376) |
| Browser | synthetic preview at 375/768/1280 px (earlier); **no signed-in browser check** (the extension wasn't connected) |

**Status:** implementation Done. **Not** Principal-accepted. **Not** production-authorised (P-1, P-3, PBDIGIT-359).

## 4. Four-context frontend inventory
| Context | Capability | Owner | Backend contract | Frontend | Status |
|---|---|---|---|---|---|
| Reference Geography | explorer, place (M1) | Reference Geography | `geography.entry/explorer/place` | `Explorer.vue`, `Place.vue` | **implemented and committed** |
| | search, history, publication, a place's publications (G-M2) | Reference Geography | `geography.search/publications/publication`, `place` props (`2ca91c381`, guide 38) | `Search.vue`, `Publications.vue`, `Publication.vue`, Place section | **implemented and committed** |
| | date picker | — | none needed (`?date=` exists) | — | **blocked: Principal (Q-F7)** |
| | write UI (revisions, stewards, import) | Reference Geography | none | — | **blocked: Principal (P-1 … P-3)** |
| Membership (new ledger) | self view, member record, register (M-S1 … M-S3) | Membership | none (F0 request PBDIGIT-365) | — | **blocked: Session A contract** |
| | admission | Membership with Governance authority | `AdmitMemberHandler`, no caller or route | — | **blocked: Session A (S3)** |
| | General / Active | open (S-2) | none in the ledger | — | **blocked: Principal (S-2)** |
| Membership (legacy) | members, types, applications, fees, invitations, participants | legacy | legacy routes | legacy pages | **legacy; not extended** (S-1 B) |
| Forum | anything | Forum (S5) | none; **no backend context exists** | none | **designed in the blueprint, not implemented** |
| Newsletter (new) | audience snapshot, consent, opt-out, delivery | Newsletter (S6) | none; no backend context | none | **designed (D-210, D-213), not implemented** |
| Newsletter (legacy) | create, edit, show, list; unsubscribe | legacy | `OrganisationNewsletterController` | `Organisations/Membership/Newsletter/*`, `Newsletter/Unsubscribed` | **legacy; not extended** |

## 5. Softrew consumer-readiness matrix
"Available" = a committed, new-model HTTP/Inertia contract. **Legacy routes do not count** (S-1 B).

| # | Capability | Available contract | Missing contract | Frontend page or parts | Reads / writes | Permissions and errors to show | Tests needed | Depends on |
|---|---|---|---|---|---|---|---|---|
| 1 | Organisation units | none (no `app/Contexts/Organisation`) | a unit tree read; create unit; root unit (D-114) | units page, unit tree | read the tree; create, rename | "act available" from the backend; organisation 404/403; validation per field | tree rendering, empty (root only), validation, isolation | S4 |
| 2 | Placement | none | place a member in a unit **by act** (D-79); members-of-unit read; history | unit members list; "place member" dialog | read members of a unit; write placement | authority (D-172); refusal codes | placement act ≠ address; refusals | S4, 1 |
| 3 | Person profile and address | none | profile read; address update (D-101, D-81 country profile) | person page, address form | read; update address | who may read or change; isolation | form per country profile, field errors, no unit effect | S4; P-1, P-2 |
| 4 | Governance committees | none (stub `Governance/Domain/Committee/Committee.php` only) | committee (organ) serving a unit Organisation supplies (D-144; units D-142; "exactly one" is an inference [I], *citation corrected 2026-11-16*); create, read | committee list per unit; create committee | read; create | Governance AuthorityCheck | committee ↔ unit display; refusals | S3, 1 |
| 5 | Offices and holders | none | offices; appoint, end; holders as of a date | committee page offices section | read; appoint, end | authority; refusals | appointment ≠ placement (S-3 C) | S3 |
| 6 | Authority checks | `AuthorityCheckPort` (Membership), **unbound** | an "act available" answer in page props | every action button | read only | — | button shown only when offered | S3 |
| 7 | Invitation (claim) | `IssueClaim` / `RevokeClaim` / `RedeemClaim`, **no route**; production refuses (`NoActingRefYet`) | issue, revoke, redeem; claim status; delivery | invite form, claim status, redemption page | write issue/revoke; redeem; read status | `manage-claims` authority (D-196); expiry (D-199) | redemption shows "bound", never "member" (P-10) | I-4 (not authorised, D-244) |
| 8 | Membership admission | `AdmitMemberHandler`, no caller | admission route (application or Admit with `declarationRef`); designated body (D-149) | an admission dialog on the member record | write | authority; `admission_basis_missing`, `admission_term_required`, … | refusal texts; no pending state (D-2) | S3, 7 |
| 9 | Member register | none (legacy `MemberController@index` doesn't count) | register read (F0 M-S3) | register page | read, filter, page | privacy of fields (Q-F4) | C2 refusal ≠ empty register (K-5) | Session A; Q-F4 |
| 10 | General / Active | none in the ledger | depends on S-2 | type display and choice | — | — | — | **Principal S-2** |

**READY for frontend implementation: none of the ten.**

## 6. Feedback to Session A (actual files)
- **No Organisation context:** `app/Contexts/` has no `Organisation` folder (rows 1–3).
- **Governance:** only `app/Contexts/Governance/Domain/Committee/Committee.php` (id, tenant, member list); no unit relation, offices or AuthorityCheck adapter (rows 4–6).
- **Identity:** `app/Contexts/Identity/Application/IssueClaim.php`, `RevokeClaim.php`, `RedeemClaim.php` exist. `routes/` has no claim route. `IdentityServiceProvider.php:45` binds `NoActingRefYet` (row 7).
- **Membership:** `app/Contexts/Membership/Application/Organisational/AdmitMemberHandler.php` has no caller; `AuthorityCheckPort` is unbound (rows 6, 8). The F0 read requests (PBDIGIT-365 M-S1 … M-S3) are unanswered (row 9).
- **Your reply (`54eb9d48a`) says S4, S3 and I-4 are not in your authorised work.** The frontend's next new-model step therefore depends on the Principal scheduling one of them.

## 7. Frontend architecture assessment
- **Boundaries held so far:** Geography is read-only, has no personal data, and isn't connected to address, unit or committee. Codes are shown as words, never derived. URLs come from props or committed route names.
- **Risk: legacy screens remain reachable** (members, invitations, committees, newsletter). Under S-1 B they are not extended; PBDIGIT-368 S-3 … S-8 stay with Session A.
- **Risk: no type or lint gate** (PBDIGIT-376). TypeScript errors in `.vue`/`.ts` files are only caught by tests and the build.

## 8. Traceability
PBDIGIT-365, 367, 368, 370, 371, 372, 373 (Session A baseline), 375, 376 · D-2, D-79, D-80, D-101, D-114, D-142, D-144, D-149, D-172, D-196, D-199, D-244 · P-10, P-14 · K-5.
