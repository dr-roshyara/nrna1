# S-5 (the thin Organisation import coordinator): canonical-discovery inventory

> **Status:** read-only inventory by Session A, 2026-11-30. **Decides nothing, authorises nothing.** Its purpose is to establish, before any story or plan, what S-5 must do according to the records, what already exists that S-5 composes, what is missing, and which questions only the Principal can answer.
> **Order:** step 4 of D-442 (GB-4 → S-3 → S-6e → **S-5 (thin)** → MEM-12 standing → S-7). GB-4 (D-444), S-3 (D-448) and S-6e (D-454) are accepted and merged. S-5 is **NOT AUTHORISED** (D-442 Q-N4; roadmap FWJ-S5 `BLOCKED_BY_DEPENDENCY`, no story).

## 1. What the records say S-5 is
| Source | What it requires of S-5 |
|---|---|
| Master plan MP:59 | "the Organisation import coordinator: package, snapshot, execution, resumption, report; correspondence per D-392; held rows and their audited resolution; **cites exactly one attesting part, verifies both fingerprints, and refuses conflicting attestations** (D-397, D-398, D-403)" |
| D-442 Q-N1 | **thin**: "one package, one snapshot"; MEM-12 is no longer a prerequisite (Q-N2: correspondence uses S-4's own outcomes, D-440 (1)); S-2b deferred, termless rows stay "no term recorded" (Q-N3) |
| D-387 (A-1) | the attesting part attests one exact package (id, fingerprint, reference date) **with its validation snapshot**; the importer gains no authority; **the executable set is the rows Importable in that snapshot**; execution re-checks each row and may record **fewer, never more or different** rows ("changed since attestation") |
| D-388 (A-2) | row outcomes: Importable · Refused (no known start date, invalid shape, a period) · Importable but projected lapsed · **Held** (same member twice in a package — every such row; correspondence with different facts; contradictory values) · Already recorded; **add-only**; no matching on names or contacts; no merging; **an attested package is never changed** |
| D-392 | correspondence chain row → Organisation person record E → Identity R → Membership; member number = organisation-local attribute; **missing, ambiguous, conflicting or unreliable correspondence is Held**; correspondence resolution is auditable |
| D-413 | a member number belongs to at most one person record for all time; a row whose number was ever held by a different person is **Held** |
| D-414 | Held rows resolved by cause: data problems only by a **new attested package**; correspondence problems by **the founding registrar's audited decision** (challengeable), deciding only which person record, never membership facts. **"The decision-record format is an S-5 plan item."** |
| D-397, D-403 | cite exactly one part (resolution id + part id); refuse conflicting fingerprints; never choose silently; **S-5 must not execute before the by-package read** (GB-4, now built) |
| D-398 (TD-1, TD-2) | **Organisation owns the canonical serialisation and computes both fingerprints; S-5 recomputes and verifies them; "the canonical serialisation is a required S-5 contract item"** (not implemented anywhere yet); reference date = ISO civil date "as of which the Organisation declares the register true" |
| D-439, D-441 (3) | S-4 is called only by S-5 (D-389); the recording date is **caller-supplied**; S-5 adds the guard **"recording date ≤ the organisation's today"** (now possible: S-6e); transaction and malformed-input exceptions escape S-4's handler (**S-5 obligations**); D-387 and D-403 are **S-5 preconditions** |
| D-408 | the first context to import the Governance answer types lists them in `published-language.json` in its own slice |
| Technical contract TC-1 … TC-5, TC-9 (CANDIDATE, decides nothing) | package P and snapshot V owned by Organisation; per-row steps person record → R → contacts → membership with an idempotency key from (P, row); resumable; an Organisation lock or status on (P, V) against concurrent runs; run record (P, V, row outcomes, steps, importer); all in-process through published ports |

## 2. What already exists that S-5 would compose (verified in code, 2026-11-30)
| Element | Where | Notes |
|---|---|---|
| **Membership S-4** `RecordAttestedMembership` + handler | `app/Contexts/Membership/Application/Organisational/RecordAttestedMembership.php`, `…Handler.php` | Fields: tenantId, personRef, memberIdIfNew, factId, effectiveAt, recordingDate, initialTermUntil, initialTermUnlimited, `AttestedCitation`, importer, note, idempotencyKey. Refuses open-ended terms, start after recording date or after the register reference date; decides already-recorded vs held itself (D-440 (1)). **Tripwire:** only its own files and `MembershipServiceProvider` may name the handler (`tests/Architecture/MembershipAttestedRecordingCallerTest.php:18-20`). **Not in `published-language.json`.** |
| `AttestedCitation` | `app/Contexts/Membership/Domain/Organisational/AttestedCitation.php` | resolutionRef, partRef, package, packageFingerprint, snapshot, snapshotFingerprint (`sha256:<64 hex>`), registerReferenceDate (Membership days) |
| Governance authority for S-4 | `AttestedMembershipAuthorityCheck` (published), bound for the S-4 handler only (`MembershipServiceProvider.php:143-145`) | C-2: cited part matches the caller's recomputed fingerprints; `conflicting-attestations` refusal since GB-4 |
| Governance C-1 lookup and GB-4 by-package read | `RegisterAttestationLookup::find(O, resolutionRef, partRef)`; `RegisterPackageAttestations::list(O, package)` | **Neither is listed in `published-language.json`** (D-408: S-5 lists what it imports) |
| **Organisation S-3** person record | `app/Contexts/Organisation/Application/People/` | `RecordPerson(organisation, recordingKey, name, memberNumber, contactEmail, importPackage, importRow)`; idempotent on the recording key and on the import origin (package, row); refuses a member number held by another record; `PersonRecordRepository::findByMemberNumber` / `findByImportOrigin`; R issued after commit (`recorded-reference-pending` when Identity cannot answer). **Tripwire** `OrganisationPersonRecordCallerTest` (exact five handler files) awaits S-5 |
| **Organisation S-6e** today | `OrganisationCalendarQuery::today(TenantId)` | answers once the founding registrar has established the zone (D-454); the calendar commands still have no production caller |
| Governance G-4 recording (S-2a-1) | `PartType::AttestRegisterPackage`, `RegisterAttestation` | how the competent organ's attesting part is recorded |
| Routing | Platform `ResolutionService`, `OrganisationContext`, E-1 / E-2 entry points | S-5 runs routed to one organisation |

## 3. What does NOT exist (gaps S-5 must fill or decide)
1. **No package or snapshot model** in Organisation (TC-1: "Nothing exists yet"): package id, rows with stable row ids, content fingerprint, reference date; snapshot id, validation version, per-row outcomes, counts.
2. **No canonical serialisation** for the package and snapshot fingerprints (D-398: a required S-5 contract item). The only existing canonical serialiser is the Election replay's (`app/Infrastructure/Election/Replay/CanonicalJsonSerializer.php`), another context's.
3. **No validation** (the row-outcome rules of D-388 / D-392 / D-413 applied to rows → a snapshot).
4. **No execution / run record / resumption / lock** (TC-4, TC-5).
5. **No held-row resolution record** (D-414: its format is an S-5 plan item).
6. **No source format and no entry point.** Nothing defines how a register reaches the system (file, form, fixture); there is no command, page or job. Uploads (PI-16) are out of the minimum.
7. **No cross-context wiring** for S-5: Organisation → Membership (S-4's command; TC-9 #3, "application port"), Organisation → Governance (C-1 / GB-4 reads, TC-9 #1); the types are not in published language; the S-3 and S-4 tripwires must deliberately admit S-5's caller.
8. **Contacts from the register** (TC-4 step 3): S-3 can store a contact email; whether S-5 imports contacts is open (S-7 needs addresses, D-354).
9. **Story:** none (roadmap FWJ-S5 "—"). Next free: **PBDIGIT-433**.

## 4. Questions only the Principal can answer (business or architecture), for the scoping gate
- **Q-S5-1 — "thin" scope.** Which of MP:59's parts are in the first S-5? Options: (a) the minimum that makes the journey work for the synthetic pilot: one package + one snapshot, validation, execution, a report; held rows **reported only** (resolution per D-414 deferred to its own slice); no resumption beyond idempotent re-run; (b) (a) plus D-414's registrar resolution record; (c) the full MP:59 row.
- **Q-S5-2 — source of the register.** (a) an in-process, synthetic, test-only submission (as S-6c-1's `FoundingSubmission`), proven end to end, no production entry point (as S-6e); (b) an administrator command for the synthetic pilot (as S-6c-2b would be); (c) a page.
- **Q-S5-3 — canonical serialisation (D-398 TD-1).** Organisation must define it; is a simple, documented canonical JSON (sorted keys, fixed field set, UTF-8, no whitespace) acceptable as the S-5 contract, or does the Principal want a named standard (e.g. RFC 8785 JCS)?
- **Q-S5-4 — contacts.** Import the row's contact email into the person record in S-5 (needed by S-7), or defer to a later slice?
- **Q-S5-5 — validation version and row columns.** The minimum row: member number, name?, start date (effectiveAt), term end (initialTermUntil), contact? — and the version label rule. Partly technical, partly business (which columns the pilot register has).
- **Q-S5-6 — the recording date.** Always the organisation's `today()` at execution (the natural reading of D-441 (3)), or caller-supplied ≤ today?

Technical (plan items, not Principal questions): the run record and lock; per-row idempotency keys from (P, row); the published-language listings (D-408) and the two tripwires; cross-context adapters; tests (isolated harness, multi-tenant, planted faults).

## 5. Risks visible now
- **Scope:** MP:59's full S-5 is large (validation, execution, resumption, held resolution, report). Without a narrow scope it becomes several slices at once.
- **Fingerprint mismatch:** if Organisation's serialisation is not fixed before the Governance attestation is recorded, fingerprints will never verify (D-398).
- **Two tripwires and published-language changes** touch accepted guards; each must be a deliberate, reviewed change.
- **The 15 pre-existing PostgreSQL failures (PBDIGIT-432)** and the default suite's missing Organisation directory will affect S-5's regression evidence unless handled explicitly.

## 6. Recommendation (for the scoping gate; not a decision)
Scope S-5 like S-6e: **Q-S5-1 (a)** and **Q-S5-2 (a)** — the thin coordinator proven end to end for the synthetic pilot with no production entry point; held rows reported, their resolution (D-414) its own later slice. Decide Q-S5-3 … Q-S5-6 at that gate. Then: story PBDIGIT-433, tactical plan, independent review, decisions, test-first implementation.

**Traceability:** D-387, D-388, D-389, D-392, D-397, D-398, D-403, D-408, D-413, D-414, D-439, D-440, D-441, D-442, D-444, D-448, D-454 · MP:59 · technical contract TC-1 … TC-5, TC-9 · roadmap FWJ-S5.
