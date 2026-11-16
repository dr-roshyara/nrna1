# Reference Geography: strategic and tactical consolidation (2026-11-16)

| | |
|---|---|
| **Commission** | Principal directive of 2026-11-16, "Geography strategic discovery and tactical design" |
| **Author** | Claude (Session A). **A consolidation of what is accepted and built, not a new design; decides nothing.** |
| **Why not a new design** | Geography's strategic baseline and tactical design (v3.11) are **ratified (D-93)**; the standalone tactical completion is **accepted (D-226)**; G-0 … G-8 are implemented and largely accepted. The earlier Principal review: "Geography strategic and tactical design should not be restarted … the next Geography work should address the remaining source-data, authority, migration and publication prerequisites". The canonical-discovery rule forbids a second design. **This document maps each item the directive asks for onto those texts and the code, and lists only real gaps.** |
| **Code state** | `election-flow-updated` at `737a23b07` |
| **Labels** | **[ACC]** accepted decision or text · **[IMP]** implemented (code + tests) · **[PROP]** proposed here · **[OPEN]** open, needs the Principal or a prerequisite |

## 1. Business purpose (plain language) [ACC]

**Reference Geography is PublicDigit's trusted atlas** (tactical completion §1, D-226):
- which official places exist;
- how they are officially arranged (in a country's own schemes);
- how that changed over time, on what evidence, and who approved each change.

**Guarantees:**
- **Nothing is overwritten:** changes are revisions, published at gap-free positions.
- **"What was valid on date t, as PublicDigit knew it at τ?"** always gets a complete answer or a refusal, never a guess.
- **Important (structural) changes need two different people** (D-84, D-88, D-89), checked by Identity's person references (D-225).
- **It decides nothing about people:** no membership, belonging, entitlement or sovereignty (v3.11 §1).

**Why it is a separate bounded context:** official geography is **platform-level reference knowledge** with its own authority (stewards, evidence, publication governance), shared by every organisation. Organisation records may *refer to* it but never change it (D-31, baseline §4a, D-147).

## 2. Ownership: what Geography owns and does not own

| Thing | Owner | Source |
|---|---|---|
| level 1: the five UN M49 regions (statistical groupings) | Reference Geography | D-85, D-231 |
| level 2: neutral "country or area" entries; PublicDigit-owned identity; ISO / M49 codes as external identifiers | Reference Geography | D-86, D-91, D-92 |
| official sub-country units (provinces, districts, municipalities, wards, or the country's equivalents) **per the country's own scheme** | Reference Geography, **only with a competent official instrument** | D-82, D-227, D-229, v3.11 §13 (`CountryScheme` from PROFILE_* claims) |
| display names | **CLDR** in the user's language; official names kept as alternatives | D-87, D-231, D-232 |
| **streets** | **not Geography units; address components where relevant; no global street register** | **D-83** |
| **organisation-defined local areas** (toles, settlements, neighbourhoods, street-based areas) | **the organisation (Organisation context)**, as organisation-owned facts | **D-82** (option C), D-83 |
| **committees and their jurisdictions; members' unit placement; area allocation** | **Organisation / Governance**, never Geography | D-147, D-79, D-114 (release 1 places by individual act; area allocation rules (§51) and use of Reference Geography come later) |
| who is a member, rights, belonging | Membership / Organisation | v3.11 §1 |
| identity of people (stewards, approvers) | Identity (opaque `ContextPersonRef`) | D-225 (IG-1 … IG-6) |
| the legacy `App\Contexts\Geography` (15 readers) | legacy, untouched; cutover = Organisation integration, later release | D-226 §2, D-147 |

**Country variation [ACC]:** no universal tree.
- Each country has its own scheme(s) and profile claims (v3.11 §13).
- Several schemes may exist (`childrenInAnySchemeOf`, M1-1b).
- "One meaning per position" is enforced (G-6, guide 08).

## 3. Ubiquitous language (from the accepted texts)

| Term | Meaning | Source |
|---|---|---|
| **Reference unit** (`ReferenceUnitId`) | an opaque, minted-once identity of an official place | v3.11 §2, I-3 |
| **Claim** | an insert-only statement about a unit (23 kinds), in a **slot**, valid over `[from, to)`, with a **basis** (instrument, correction, …) | v3.11 §3, D-228 |
| **Revision** | a prepared, assessed and approved set of claims; publishing gives it a **position** | v3.11 §16 |
| **Position / knowledge time τ** | the gap-free sequence of publications; "as known at τ" | v3.11 §6 |
| **Steward / matter reviewer / second person** | who may assess, approve and publish | D-84, D-84a, D-88, D-89 |
| **Structural vs non-structural change** | admission and existence (structural, two persons) vs grouping (one steward) | D-91, D-92 |
| **Belief** | published / disputed / reconciled | v3.11 §4 |
| **Candidate, Objection** | operational submissions; effect on knowledge only through a revision | v3.11 §15–16 |
| **Governance notice (D-90)** | a published finding that an approval was substantively defective | D-90, G-6c |

## 4. Context map [ACC]

```mermaid
flowchart LR
  ID[Identity] -- "IG-1..IG-6: ContextPersonRef, ActingPerson (D-225)" --> RG[Reference Geography]
  PL[Platform] -- "Platform Owner authority (UNRESOLVED)" --> RG
  RG -- "published read model / PlaceLookup / publication feed (G-5)" --> ORG[Organisation]
  RG -- "read-only explorer (M1, Session B)" --> UI[Web UI]
  ORG -. "K-9 resolve(ref, p): later release (D-147)" .-> RG
```

- **Upstream of Geography:** Identity (person references, D-225); Platform (the Platform Owner who appoints stewards, D-84; **unresolved**, §7).
- **Downstream:**
  - Organisation, later release (K-9; coverage references `(ReferenceUnitId, knownAtPosition, valid period, basis)`, M-TDD-01 §9);
  - the read-only explorer (PBDIGIT-355).
- **Published language:**
  - the published read model (`PlacesAt`, `PlaceLookup`, `HierarchyAt`, `BeliefOf`, `DisplayName`, `PositionAt`);
  - the publication feed and domain events `RevisionPublished`, `GovernanceNoticePublished`, `CandidateDecided`, `ObjectionDecided` (central outbox).
- **Translation boundary:** consumers store a reference with `knownAtPosition`. They **never** copy Geography's claims as their own truth, so a later revision cannot silently change an organisation's record (it raises `CoverageReviewNeeded`, scenario 15 of M-TDD-01).
- **Guarded [IMP]:** `ReferenceGeography` imports nothing from Geography (legacy), Organisation, Membership, Governance or Identity internals; no other context reads `refgeo_*` (architecture tests, `ReferenceGeographyNoBypass`, `ReferenceGeographyDomainPurity`).

## 5. Tactical model (accepted, D-226 §3; implemented G-1 … G-7)

| Element | Kind | Invariants | Code / guide |
|---|---|---|---|
| `Revision` | **aggregate** | draft → submitted (frozen content version) → approved → published / stale / withdrawn; approvals bound to (revision, version, roster version); re-preparation voids assessments and approvals | G-2a … G-2d, guides 02–09 |
| `StewardRoster` | **aggregate** | appointments over time; `secondStewardEverAppointed` latches (D-89); matter reviewers, conflicts, identity notices | G-3, guides 11–12, 15 |
| `Candidate`, `Objection` | **aggregates** | their lifecycles; knowledge changes only through a revision | G-6a/b, guides 24–25 |
| `Claim`, `SlotKey`, `ValidInterval`, `Basis`, `ReferenceUnitId`, `Belief`, `GovernanceNotice`, `PublicationEntry` | value objects | insert-only; the key starts with the kind; I-1 … I-4 | G-1, guide 01 |
| `SlotHistory`, `IdentifierInvariants`, `RevisionValidator`, `PublicationGovernance`, `Reconciliation` | domain services (justified: they span claims, slots or the roster) | §3, §5, §8, §12 | G-1 … G-3 |
| `PublicationLedger` (one lock, gap-free positions, `CloseThroughTime`) | outbound port + PostgreSQL adapter | the only write path to published knowledge (PO-2) | G-4e, guide 17 |
| Application services | `RevisionService`, `StewardRosterService`, `CandidateService`, `ObjectionService`, `PublishRevision`, `ConfirmPublication`, `ImportEvidencedDataset` | DTO commands; ports only | G-4f, G-6, G-8 |
| Ports | `RevisionRepository`, `StewardRosterStore`, `RosterReader`, `CandidateRepository`, `ObjectionRepository`, `PublicationLedger`, `LockedLedger`, `PublishedClaims`, `PublishedAtlasSource`, `GeographyReadSource`, `EvidenceFiles`, `ActingPerson`, **`PlatformOwnerAuthority`**, `TimeBoundary`, `PublicationChanges`, `PublicationRecord` | — | `app/Contexts/ReferenceGeography/Application/Ports/` |

**Persistence [ACC/IMP]:**
- central database, `refgeo_*` tables;
- insert-only; guard triggers (database guide 02);
- one publication lock;
- PO-1 … PO-8 proof obligations, executed per slice, G-4 concurrency matrix (guide 19).

**Publication, versioning, history, corrections, retirement [ACC/IMP]:**
- **Publishing:** gap-free positions; knowledge time τ.
- **Endings and corrections:** an ending is a `none` claim on an instrument; a correction is a `none` claim with a correction basis; succession has kinds (D-228).
- **Evidence and governance:** cumulative evidence (D-229); D-90 notices for defective approvals (G-6c).
- **Reproducibility:** any answer "at t as known at τ" is reproducible.

## 6. Hexagonal assessment

- **Dependency direction holds:**
  - the domain is pure PHP with no clock (domain purity test);
  - the application layer has ports and DTOs;
  - infrastructure is PostgreSQL;
  - the HTTP read adapter (M1) uses only the published read model.
- **Risks:**
  - the legacy `App\Contexts\Geography` coexists, with 15 readers. Mixing the two models would be the main architectural hazard; guarded by tests, and the cutover is a later release;
  - the first feed consumer must prove its checkpoint atomicity (G-6c condition **C3**, open);
  - a large dependency on unresolved platform authority (§7).

## 7. What remains: production prerequisites (not design)

| # | Item | Status | Owner of the decision / work |
|---|---|---|---|
| P-1 | **Platform Owner authority** (D-84: "the platform owner appoints Geography stewards"): who it is and how it is established in Platform | **[OPEN]** since G-3 (accepted with "Platform Owner authority unresolved"); code fails closed (`PlatformOwnerRequired`) | the Principal; Platform context |
| P-2 | **an enforced migration-approval control** before any production migration (the G-4 condition; also gates Membership's migrations) | **[OPEN]**; not built | the Principal; Platform / operations |
| P-3 | **G-8 data sources:** CLDR 47 ready (Unicode License V3); **UN M49 terms restrict commercial and derivative use (decision)**; ISO 3166-1 terms unknown, unreachable; Nepal sources unreachable. The request drafts are prepared (`docs/publicdigit/reference-geography/evidence/2026-11-14-pbdigit346-g8-source-route/`) | **[OPEN]**, waiting on the Principal (send requests, decide M49) | the Principal |
| P-4 | **G-6c C3:** the first feed consumer proves that its last processed position is stored atomically with its effect | **[OPEN]**, obligation on the first consumer | the consumer's story |
| P-5 | **Organisation integration** (K-9; coverage references; the legacy readers' cutover; area allocation rules §51) | **later release** (D-147) | — |

**Nothing in §§1–6 needs redesign.** The importer exists (G-8) and is tested on synthetic data. It publishes nothing by itself: publication goes only through `PublishRevision` under D-84 governance.

## 8. Decisions for the Principal

**Q-G-A. The working order of domains (formal record).**
- **The conflict:** the directives of 2026-11-16 give two orders after Membership:
  - (A) Governance → Organisation → Forum → Newsletter → Geography production prerequisites;
  - (B) Geography → Forum → Newsletter, with Governance and Organisation as dependencies.
- **Today's directive works to (B).** Nothing in the decision register records either.
- **Recommendation:** record the order you want as one decision, so later sessions don't follow the superseded directive.
- **Note on the dependencies:** (B) reaches Forum and Newsletter, which need AuthorityCheck (Governance S3, K-5) and `MembersOfScopeAsAt` (Organisation, K-4) to run in production. Their design can proceed in either order; their production cannot precede S3 / S4.

**Q-G-B. Which Geography prerequisite first.**
- **Recommended order:**
  1. **P-3 sources** (only you can send the requests or decide M49; CLDR names could be loaded first, being licence-clear);
  2. **P-1 Platform Owner authority** (a Platform design question; without it nothing can be published in production);
  3. **P-2 the migration-approval control** (shared with Membership);
  4. **P-4 C3** with the first consumer.
- **Alternative:** design P-1 / P-2 first, while the source requests are pending.

## 9. Implementation readiness

| Area | Readiness |
|---|---|
| domain, application, persistence, read model, feed, governance, CLDR, importer | **built and accepted** (G-2 … G-6c with conditions, G-5 accepted, G-7, G-8 importer) |
| production publication | **blocked** by P-1, P-2, P-3 (fail-closed in code) |
| Organisation consumption | later release (D-147); the first consumer carries C3 |

**No Geography code is proposed in this step.**

**Traceability:** D-82 … D-93, D-147, D-224 … D-232; v3.11; D-226 tactical completion; PBDIGIT-346; PBDIGIT-355 (M1, Session B).

## 10. Discovery package index and gap fill (later on 2026-11-16, third Geography directive)

**Why an index, not a new package:** the directive asks for a strategic discovery and tactical design, "avoiding duplicate or competing documents". They exist:
- the ratified design (v3.11, **D-93**);
- the accepted tactical completion (**D-226**);
- this consolidation;
- the readiness assessment (`2026-11-16-reference-geography-production-readiness.md`, with its §10 addendum).

This section maps every requested item to its source with the requested labels, and fills only the real gaps.

**Labels:**
- **EXISTING:** documented or implemented;
- **RATIFIED:** an accepted decision;
- **PROPOSED:** a recommendation awaiting approval;
- **OPEN:** needs a decision;
- **MISSING:** a capability not built;
- **BLOCKED:** waiting on a decision or an upstream context.

### 10.1 Where each requested item is

| Requested | Source | Label |
|---|---|---|
| current-state assessment | readiness §2, §10; this §5, §7 | EXISTING |
| purpose, scope, vision | this §1; v3.11 §1 | RATIFIED (D-93) |
| ubiquitous language | this §3; v3.11 §2–§4 | RATIFIED |
| bounded context, ownership | this §2 | RATIFIED (D-82, D-83, D-85 … D-87, D-147) |
| context map, upstream / downstream, Published Language | this §4 | RATIFIED; Organisation integration K-9 **BLOCKED** (later release, D-147) |
| tactical design (aggregates, VOs, services, ports, adapters, transactions) | this §5; D-226 §3–§4 | RATIFIED / EXISTING |
| temporal rules (valid time t, knowledge time τ, never partial) | v3.11 §3, §5; D-228 | RATIFIED / EXISTING |
| changes: endings, corrections, succession (splits, mergers), renaming | D-228 (endings, corrections, succession kinds); names are claims in their slot | RATIFIED / EXISTING |
| publication authority, approval, D-90 | D-84, D-84a, D-88 … D-92, D-230 | RATIFIED / EXISTING; **who appoints stewards (P-1) OPEN** |
| sources, coverage | D-82, D-86, D-87, D-227, D-229, D-232 | RATIFIED; **source permissions (P-3) BLOCKED** on the Principal |
| implementation readiness | readiness §2, §4, §9, §10 | EXISTING |

### 10.2 Gaps filled here

**(a) Subdomain classification** (PROPOSED: classification only, nothing changes)
- **Reference Geography is a SUPPORTING subdomain** for PublicDigit. It is not core, because the core is organisational democracy (Membership, Governance, Elections), and not generic, because its evidence, steward and history rules are PublicDigit's own (D-84 ff.).
- **Display names (CLDR, D-87) are a GENERIC capability** consumed from Unicode.

**(b) Actors and authority** (RATIFIED unless marked)

| Actor | Authority | Source |
|---|---|---|
| Platform Owner | appoints stewards and matter reviewers; never decides a matter | D-84, D-84a; **who: OPEN (P-1, PBDIGIT-360)** |
| Steward | prepares, assesses and publishes on recorded evidence; structural changes need a second person | D-84, D-88, D-89 |
| Second person / matter reviewer | approves structural changes; decides judgment matters | D-88, D-84a, D-230 |
| Organisation, member, public | submit **candidates** and **objections**; they change knowledge only through a revision | v3.11 §15–16 |
| Identity | says whether two references are the same natural person | D-225 |

**(c) Business processes and events** (EXISTING):
1. propose → assess → (approve) → publish a revision (`RevisionPublished`);
2. a D-90 finding → confirmation (`GovernanceNoticePublished`);
3. a candidate decided (`CandidateDecided`);
4. an objection decided (`ObjectionDecided`);
5. close through τ.

**(d) Address vs official unit vs assignment** (RATIFIED):
- **A person's residential or postal address is not a geographical unit.** Streets are address components (**D-83**).
- **An address may produce a suggestion, never a belonging** (**D-79**).
- **Placement in a unit is an individual act** by the organisation's rules (**D-79**), with the root unit as default (**D-114**).
- **Addresses and committees read the same dated country profile** (**D-81**): no universal level scheme, levels 3–10 are positions in each country's profile.

**(e) Committees and organisation areas** (RATIFIED):
- **Committees and organisation-defined areas belong to Organisation / Governance, never to Reference Geography** (**D-82**, **D-147**).
- **They may only reference official units** (coverage reference, this §4).
- **In release 1 the reference is not even used** (D-147: placement by individual act; area allocation rules §51 deferred).

**(f) Integration requirements**

| Consumer | Requirement | Label |
|---|---|---|
| Organisation (later release) | keep `(ReferenceUnitId, knownAtPosition, valid period, basis)`; resolve `resolve(ref, p)` (K-9); review signals from the feed; C3 checkpoint atomicity | RATIFIED design; **BLOCKED** (D-147); C3 **MISSING** (no consumer) |
| Membership | **none in release 1.** Membership's units come from Organisation (D-114), never from Geography directly | RATIFIED (D-147) |
| Frontend G-M2 (Session B handover, PBDIGIT-365) | GET routes over `lookup` and `publicationsSince`; a way for a place page to find the publication(s) whose approval status to show | **MISSING**, read-only; waits for the Principal to schedule it (not part of this directive) |

### 10.3 Open decision register (Geography)

| # | Question | Recommendation | Blocks |
|---|---|---|---|
| P-1 | who is the Platform Owner, and how is that recorded (PBDIGIT-360) | B: an append-only Platform appointment record | production steward appointments and publication |
| P-3 | sources: send the M49 / ISO requests, Nepal documents, accept CLDR 47, Germany's Länder yes / no | CLDR 47 now; send the requests | production data |
| G-M2 | schedule the frontend read routes (PBDIGIT-365) | after PBDIGIT-359 acceptance; read-only, small | the explorer's history and status screens |

**No other open Geography decision was found.** P-2 is implemented and awaiting your acceptance (PBDIGIT-359); P-4 / P-5 are a later release.

### 10.4 Readiness

**Design:** complete and ratified. **Development:** complete. **Production:** blocked only by P-1, P-2 acceptance and P-3.

**No Geography code is proposed in this step.** The smallest next Geography step is the G-M2 read routes, when scheduled.

## 11. G-M2 against the ratified model (gap analysis; later on 2026-11-16, fourth Geography directive)

**Why only this:** §§1–10 answer the commission's discovery and tactical questions. What was not yet written down is whether the **implemented** G-M2 read capability (D-263 … D-265; `2756ad84c`, `333dc509f`, `2ca91c381`; guide 38 `g_m2`) stays inside the ratified model. Checked against the code at `d67b2dfe6`.

### 11.1 What G-M2 guarantees

| Question | Answer in the code | Model rule kept |
|---|---|---|
| what the read model exposes | `GeographyReadModel`: `lookup` (search), `publicationsSince` (history), `publicationsConcerning` (a place's publications, D-264), `approvalStatus` (D-90), plus the M1 hierarchy queries and `resolve` (K-9) | one published contract; the controller never scans the feed (D-264) |
| temporal meaning | every page is **pinned to a knowledge position** (`/geography/k/{position}/…`); the valid date is a separate parameter | valid time t and knowledge time τ kept apart (v3.11 §3, §5) |
| unavailable knowledge | `KnowledgeNotAvailable` → refused, never a partial answer | "never partial" (v3.11 §5) |
| publication status | the D-90 approval history **as known at that position**: approval, defects, confirmations | D-88 … D-90; no later knowledge leaks into an earlier page |
| "concerns" | the place is a **subject** of the publication (as the feed's `subjects`); trigram index for candidates, `SlotKey::subject()` decides | D-264; adversarial names tested |
| unpublished information | never shown: only published revisions are read | insert-only publication ledger (G-4e) |
| who may read | every signed-in user (D-265); no person data in the responses (D-263) | stewards' identities stay with Identity (D-225) |
| writes | none | read side only (CQRS light) |
| downstream use | only the explorer pages (Session B, F4); **no context consumes it yet** | Organisation's use is a later release (D-147) |

### 11.2 Gaps found

| # | Gap | Kind | Action |
|---|---|---|---|
| GM-1 | a place's list does **not** show changes to its children (a containment concerns the child) | product semantics, consistent with D-264 | **Q-23** in the four-context baseline (recommendation: no change now) |
| GM-2 | no context consumes the read model; the C3 checkpoint obligation (P-4) is untested | later release (D-147) | none now |
| GM-3 | §7 row P-2 ("not built"), §10.2 (f) and §10.3 row G-M2 ("MISSING") are **stale**: P-2 is implemented (PBDIGIT-359, awaiting acceptance) and G-M2 is implemented | documentation | superseded here (those rows are history; not edited) |
| GM-4 | two guides carry number 38 (`38_g_m2_…`, `38_production_…`) | documentation | PBDIGIT-374; not renamed, because handovers link them |

**No contract change is proposed.** G-M2 stays inside the ratified model; GM-1 is a product question, not a defect.

### 11.3 Gate

**Recommendation (Q-22 in the four-context baseline):** record that **Geography design is complete**. Remaining Geography work is production readiness only: P-1 (PBDIGIT-360), PBDIGIT-359 acceptance, P-3.

### 11.4 Decided (2026-11-16)

**D-267:** the design gate is **closed** (§11.3's recommendation adopted). **D-268:** GM-1 stays as it is (no child-change list). Current production-gate status:

| Gate | Implemented | Accepted | Production-authorised |
|---|---|---|---|
| P-1 Platform Owner | no (port fails closed; PBDIGIT-360 awaits a decision) | — | no |
| P-2 migration approval | **yes, tested** (PBDIGIT-359) | **no** | no |
| P-3 sources | importer yes (G-8, synthetic data) | sources not accepted | no |
| P-4 checkpoint at first consumer | no consumer | — | no |
| P-5 Organisation integration | later release (D-147) | — | no |
