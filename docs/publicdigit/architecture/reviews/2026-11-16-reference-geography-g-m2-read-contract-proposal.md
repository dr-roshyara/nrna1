# Reference Geography G-M2: backend read contract for the frontend (search, publication history, approval status), PROPOSAL, 2026-11-16

| | |
|---|---|
| **Status** | **PROPOSED, for the Human Arb Chief's approval.** No code. |
| **Author** | Claude (Session A). Not an independent review. |
| **Consumer** | Session B's requirements (PBDIGIT-365): `docs/publicdigit/architecture/reviews/2026-11-16-frontend-consumer-requirements-membership-geography.md` §4, §5, Q-F6, Q-F7 |
| **Backend story** | **PBDIGIT-369** (created with this proposal) |
| **Code state** | `election-flow-updated` at `89190bfdb` |
| **Labels** | EXISTING · RATIFIED · PROPOSED · OPEN · MISSING · BLOCKED |

## A. In plain language

The map explorer (M1) already shows places as officially known at a moment. The frontend now needs three more things:
1. **search** a place by name or code;
2. see **what was published** (the history of changes, in order);
3. see **whether a published change was properly approved** (D-90 status).

**The backend already answers all three questions internally. Only the web routes are missing,** with one exception: a place page cannot yet ask "which publications concern this place?". That needs a small, read-only extension of the published contract, which is your decision (G-Q1).

## B. What exists (EXISTING; verified in code)

| What | Where | Note |
|---|---|---|
| read contract `GeographyReadModel` | `app/Contexts/ReferenceGeography/Application/Published/GeographyReadModel.php` | RATIFIED (G-5 accepted 2026-11-13; M1-1b extension accepted 2026-11-15) |
| `lookup(text, validDate, knowledge, withinUnitId?, scheme?, limit 1..50)` → `LookupMatch[]` | same | "a suggestion only; a lookup never places anyone" (D-79, D-80); **no address parsing (D-83)** |
| `publicationsSince(afterPosition, knowledge, limit 1..500)` → `PublicationEntry[]` | same | gap-free, ordered by position; carries `subjects` (unit ids), `merges`, notice fields; **no person data** |
| `approvalStatus(position, knowledge)` → `?ApprovalHistory` | same | D-90; null for a notice or an unknown position; strings and ints only, never persons |
| M1 routes (`auth`, GET only) | `routes/reference-geography.php`: `/geography`, `/geography/k/{position}`, `/geography/k/{position}/places/{unitId}` | knowledge pinned by `{position}`; `?date=` validated `Y-m-d`; 404 beyond the knowledge |
| M1 controller | `app/Http/Controllers/ReferenceGeography/GeographyExplorerController.php` (+ `ExplorerPageData`) | Inertia pages; maps published types to page props |
| M1 tests | `tests/Feature/Contexts/ReferenceGeography/GeographyExplorerHttpTest.php` (isolated cluster) | 10 tests |

**MISSING:** no route or page serves `lookup`, `publicationsSince` or `approvalStatus`, and **no query answers "publications concerning a place"** (G-Q1).

## C. The proposed contract (PROPOSED)

**General rules**, the same as M1, so no new conventions:
- **Delivery:** Inertia GET pages under `/geography/k/{position}/…`, middleware `web, auth`. **No write route, no JSON API.**
- **As known at:** the knowledge is pinned by `{position}`, and every page carries `knownAt` (cross-cutting need 4). A position beyond the committed knowledge → **404**, as M1.
- **Valid date:** `?date=YYYY-MM-DD` (validated; default today) only where the answer depends on the valid date (search, labels). **Publications are ordered by knowledge time; the valid date doesn't filter them.**
- **Output:** page props built from the published types only (strings, ints, booleans, lists). **No domain object, Eloquent model or table row is exposed.** Labels come from the same display-name logic as M1.
- **Refusals:** Laravel validation errors on the field that caused them (`q`, `date`, `within`, `scheme`, `after`, `limit`). The frontend maps codes to en / de / np and decides nothing.

| # | Route (GET) | Use | Query | Output (page props) | Errors |
|---|---|---|---|---|---|
| **G-M2-1** | `/geography/k/{position}/search` → page `ReferenceGeography/Search` | `lookup` | `q` (required, 1–100 chars), `date`, `within` (uuid) and `scheme` (both or neither), `limit` 1–50 (default 20) | `results[] {unitId, label, quality, matchedOn, matchedValue, detail, partial, mergedInto?, placeUrl}`, best first; `query` echoed; `knownAt`, `validDate` | `q` / `date` / `limit`: validation; half a scope → error on `within`; position beyond the knowledge → 404 |
| **G-M2-2** | `/geography/k/{position}/publications` → page `ReferenceGeography/Publications` | `publicationsSince` | `after` ≥ 0 (default 0), `limit` 1–100 (default 50) | `entries[] {position, recordedAt, kind, noticeKind?, concernsPosition?, correctsPosition?, claimKinds, subjects[] {unitId, label, placeUrl}, merges[], detailUrl?}`; `nextAfter` (the last position, or null when fewer than `limit`); `knownAt` | `after` / `limit`: validation; 404 beyond the knowledge |
| **G-M2-3** | `/geography/k/{position}/publications/{publication}` → page `ReferenceGeography/Publication` | `publicationsSince(publication − 1, k, 1)` + `approvalStatus(publication, k)` | (none) | `entry` (as G-M2-2), `approval {status, knownAt, correctedAt?, events[] {position, event}}` or null (a notice); `knownAt` | `{publication}` > `{position}`, or unknown → 404 |
| **G-M2-4** | the Place page gains `publications[] {position, kind, approvalStatus?, detailUrl}` | **needs G-Q1** | (none) | the publications (revisions and notices) whose `subjects` include the place, up to the knowledge, newest first, at most 20, with "more" linking to G-M2-2 | as the Place page |

**Approval status as text, not colour:** the page props carry the code (`approved`, `approval-defective`, `confirmed`, `corrected`, `finding-closed`); the frontend words it.

**Freshness:** a pinned position never changes, so pages are reproducible. The M1 entry route keeps re-pinning to "now".

## D. Hexagonal DDD assessment

- **Domain:** no change.
  - `lookup` stays a suggestion (D-79); nothing here places a person, assigns a committee or touches Organisation or Membership.
  - Streets are not searched as units (D-83); country profiles are untouched (D-81).
- **Application:** the published `GeographyReadModel` is the only port used.
  - G-M2-1 … 3 need **no contract change**.
  - G-M2-4 needs **one new read method** (G-Q1 A): `publicationsConcerning(unitId, knowledge, limit)`. It is read-only, returns `PublicationEntry[]`, and is served by the PostgreSQL atlas adapter over the publication stream's subjects.
- **Inbound adapter:** a controller beside M1's (or new actions on it). It validates, pins the knowledge and maps to page props. **No business rule in the controller.**
- **Isolation:** Reference Geography is platform-wide reference data with no organisation or person data, so no tenant routing is needed and none leaks.
- **Authorisation:** `auth` (signed-in), as M1. Who may see history and approval is **Q-F6 (OPEN)**.

## E. Decisions for the Human Arb Chief

**G-Q1. How does a place page learn which publications concern it?** (blocks G-M2-4 only)
- **A (recommended): add `publicationsConcerning(unitId, knowledge, limit)` to the published read contract.** Read-only, one indexed query; the same kind of extension as M1-1b, which you approved ("Extend the contract").
- **B: the controller scans the whole feed and filters.** It grows with every publication, and it puts query logic in the web adapter. Not recommended.
- **C: show approval status only on the publication pages** (G-M2-2 / 3), not on the place page. No contract change, but a person reading about a place can't see whether its data was properly approved.

**Q-F6. Who may see publication history and approval status?** (from Session B)
- **A (recommended): every signed-in user, as M1.** It is official reference data with no person data; transparency about approvals supports trust in the atlas.
- **B: stewards and administrators only.** This needs a role check that doesn't exist for Geography yet (P-1 is open), so it would block G-M2-2 … 4.

**Q-F7** (the date picker, frontend only) is Session B's and yours; there is no backend work.

## F. P-1 and P-3: decision context (not decided here; the briefs already exist)

**P-1 Steward appointment** (PBDIGIT-360; readiness §3 P-1):
- **What a steward does** (D-84, D-88, D-89): prepares, assesses and publishes official geography on recorded evidence; structural changes need a second, independent person.
- **Who appoints:** "the platform owner" (D-84; D-84a for matter reviewers). **Who the platform owner is was never decided** (G-3 acceptance item 3). The code refuses everyone (`UnestablishedPlatformOwnerAuthority`).
- **Options:**
  - **A:** a configured person reference (simple; no appointment history);
  - **B (recommended):** an append-only Platform appointment record (audited, transferable; needs a migration under PBDIGIT-359);
  - **C:** a legacy global role (not person-evidenced; not recommended).
- **Blocks:** production steward appointments and production publication. **Does not block G-M2,** which is read-only.

**P-3 Source permissions** (readiness §3 P-3; `docs/publicdigit/reference-geography/evidence/2026-11-14-pbdigit346-g8*/`):

| Source | Terms | Before permission |
|---|---|---|
| CLDR 47 (names) | Unicode License V3 (commercial use and redistribution allowed) | may be loaded once you accept the source |
| UN M49 (regions, country to region) | UN website terms: non-commercial, no derivative works | nothing |
| ISO 3166-1 (countries) | unknown | nothing |
| Nepal (provinces, districts, local levels) | official government publications; documents not obtained | nothing |

**One option not in the earlier package:** CLDR's own region-containment data is under the Unicode licence. But D-85 names UNSD as the competent authority, and D-229 requires competent evidence, so **CLDR would be a secondary source for regions.** It would need your explicit decision and would conflict with D-85 / D-229 as worded.
- **Recommended:** accept CLDR 47 for names now; send the UNSD and ISO requests; obtain the Nepal documents.
- **Blocks:** production data. **Does not block G-M2** (it reads whatever is published; in development, the synthetic test data).

## G. Readiness

| Item | State |
|---|---|
| G-M2-1 search | **READY** on approval (existing contract) |
| G-M2-2 publication history | **READY** on approval; **visibility Q-F6** |
| G-M2-3 publication detail and approval | **READY** on approval; visibility Q-F6 |
| G-M2-4 place → publications | **BLOCKED** by G-Q1 |
| production use | **BLOCKED** by P-1, P-3 and PBDIGIT-359 acceptance (no production data or publication yet) |

**Dependencies:**
- **Session B** builds the pages (PBDIGIT-365) against these props.
- **Organisation, Membership and Governance:** none.

## H. Test plan for implementation (strict TDD; on the isolated cluster, as M1)

- **Feature tests,** RED first, per route:
  - signed-out → login redirect;
  - search: validation (missing `q`, a bad date, half a scope, limit bounds); results best first with labels and place links at the same position and date; a merged place links to the canonical one; position beyond the knowledge → 404;
  - history: paging by `after`; `nextAfter` null on the last page; subjects linked; notices show what they concern or correct;
  - detail: the approval status and events as known at the pinned position (a later finding is invisible at an earlier position); a notice has no approval; an unknown or future publication → 404;
  - **no write route:** every new route answers 405 to POST, PUT and DELETE;
  - **no person data** in any prop.
- **If G-Q1 A:** contract tests for `publicationsConcerning` (only publications whose subjects include the place; up to the knowledge; merges included), plus a PostgreSQL adapter test.
- **Mutation** over the validation and position-pinning conditions.

## H2. Acceptance criteria

1. Three routes (four with G-Q1 A), GET only, `auth`, Inertia props from published types only.
2. "As known at" correct on every page.
3. The tests above are RED then GREEN, with RED evidence kept.
4. M1 tests unchanged and passing; the architecture suite unchanged (the 4 known Election failures stay failures).
5. Guide 34 (web adapter) updated; Session B informed through PBDIGIT-365.
