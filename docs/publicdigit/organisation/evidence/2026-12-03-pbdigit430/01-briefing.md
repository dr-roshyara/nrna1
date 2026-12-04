# PBDIGIT-430 — E-5 Organisation briefing (saved unchanged)

- **Command run:** `npm run eks:briefing -- --package docs/knowledge/portal/packages/organisation.yaml --path app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php --task "PBDIGIT-430: isKnown must accept only zone ids that \DateTimeZone constructs" --format markdown`
- **Run in:** worktree `nrna1-pbdigit430`, HEAD `475c2adc0` (the needs-log commit, 2026-12-04T06:17:56Z)
- **Started:** 2026-12-04T06:18:04Z
- **Exit code:** 0 · **stderr:** empty
- **Briefing ID:** `4ce54c9348a24f35a44103536981a3a2`

The full stdout follows verbatim, between the fences (sha256 of the raw stdout: `67b7b8961296a8c7c00cc5da1d8da71ae5f5ab44982aa50ac91d566bcf048bc9`).

~~~~~~~~text

> eks:briefing
> python3 scripts/knowledgeos/governance/engineering_path/eks_path.py briefing --schema docs/knowledge/schema/bounded-contexts.yaml --observations engineering/verification/observations/briefing.jsonl --package docs/knowledge/portal/packages/organisation.yaml --path app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php --task PBDIGIT-430: isKnown must accept only zone ids that \DateTimeZone constructs --format markdown

# Engineering Briefing: organisation

- **Briefing ID:** `4ce54c9348a24f35a44103536981a3a2`
- **Repository commit:** `475c2adc0abe403d4a32b00465b5d2ea79fb0e79`
- **Package sources:** `docs/knowledge/portal/packages/organisation.yaml`
- **Package:** `organisation-governing-knowledge` (PKG-ORGANISATION-GOVERNING-PILOT), status: reviewed; index, not authority; display-only ARB act R-104 in engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md; not approved; act not verified by EKS, reviewed at `ad643b0d2`

## Notices

- Absent from the extract does not mean inapplicable.
- Being marked critical does not make a decision authoritative; each item's authority is as its source states it.
- An extract is a verbatim selection, not the complete decision; read the source for every critical item.
- Conflicts are surfaced, never resolved; their resolution is not this briefing's.

## Resolution

- app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php -> organisation (code_path app/Contexts/Organisation)

## Critical items (30)

### D-75 (ownership or authority rule; prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:672` at `ad643b0d2`

> a different opaque `PersonRef` per organisation, resolvable only by Identity; no cross-organisation disclosure
> Person ≠ Account, no linking or takeover by matching email or name

Authority: as the row states it: Capacity / date: 'direct: "Yes I accept XD-3"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026. The row is marked ARB; its act is `2026-11-09-identity-xd3-arb-act.md` (named in the row).

### D-101 (ownership or authority rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:833` at `ad643b0d2`

> Each organisation owns its affiliation records (a person's association with that organisation, in a capacity: User, Member, Worker, Guest, voter) and its own record of each person (the organisation-local person profile: name, contact details, address as supplied, with its components and resolution).
> They are kept within that organisation and never disclosed to another organisation (XD-3 §2 items 3 to 5).

Authority: as the row states it: Capacity / date: 'direct, 2026-11-10: "B", the answer to the question "A, B or C?" (A adopt INV-AFF-1 as worded; B decide ownership now, mechanism later; C leave it open)'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-102 (ownership or authority rule (Identity); prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:839` at `ad643b0d2`

> Identity is not the permission authority: access to an organisation's workspace follows that organisation's rules; membership is Membership's; belonging is Organisation's;
> Selecting an organisation sets a working context and grants nothing.
> Account creation never creates an affiliation or a Membership (D-100, D-101).

Authority: as the row states it: Capacity / date: 'via paste, accepted: the Principal DDD Architect's notes of 2026-11-10 ("Identity … should not own all authorisation decisions"; "record this as an accepted working architectural direction … not yet a ratified architecture decision"), accepted by the Principal ("I accept the recommendations written in the document"). Recorded with two precisions by the recorder: "e-mail verification" read as login-address verification; "organisation discovery and selection" split into Identity's discovery mechanism and a session working context.'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026. Standing: a provisional working direction, not a ratified decision (D-106 act §2; D-496 (3)); critical here means it must be delivered, not that it is ratified.

### D-103 (prohibition; ownership or authority rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:845` at `ad643b0d2`

> The affiliation capacity "Member" reflects Membership's facts; it never establishes membership.
> An organisation cannot make a person a formal member by recording an affiliation.
> Whether, and since when, a person is a member is stated only by Membership (RAT), which Organisation consumes through the ratified CR-01 contract (C1 `MembershipCoverageResolved`, C2 `CoverageKnownAt`; D-73, D-77).

Authority: as the row states it: Capacity / date: 'via paste, accepted: coherence review 2026-11-10 decision B-2, option (a) "reflection", recommended in the Principal DDD Architect's note of 2026-11-10 ("accept B-1, B-2 option A, B-3 and B-4"), accepted by the Principal ("I accept the recommendations written in the document")'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-148 (ownership or authority rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1004` at `ad643b0d2`

> The registrar records the organisation's current committees and office holders from evidence (e.g. the last congress or election minutes). Every such entry is marked "recorded from evidence" and can be challenged.
> The platform only checks that the documents exist; it creates no authority (D-1a).
> The registrar's recording authority comes from the organisation's decision (V-59), and recording is not deciding (G-6).

Authority: as the row states it: Capacity / date: 'direct, 2026-11-10: "Founding registrar by act (Recommended)"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-233 (ownership or authority rule; prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1631` at `ad643b0d2`

> Platform publishes the organisation-routing contract: `RoutedOrganisation` (application level, Laravel-free) and `RoutedOrganisationConnection` (infrastructure level, a narrowly scoped published integration contract, explicitly allowlisted).
> Organisation-owned contexts consume it through their own Infrastructure adapters only. Platform depends on no business context.

Authority: as the row states it: Capacity / date: 'direct: "I accept the recommendations" (Principal DDD review of task 10 Stage A, recommending D-1 A, D-2 A, D-3 and D-4 as proposed, plus the consistency condition), 2026-11-14'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-239 (ownership or authority rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1679` at `ad643b0d2`

> Membership defines and owns a consumer-side port `OrganisationCalendar`
> Organisation (S4) owns the production implementation, because it owns the organisation's own settings.

Authority: as the row states it: Capacity / date: 'direct: "I accept the recommendations written in the document" (the document: "Q-4 APPROVED: Option A"), 2026-11-15'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-280 (invariant)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1845` at `ad643b0d2`

> The root unit's identity (D-276) is derived from the organisation: `rootUnitId = UUID v5(fixed PublicDigit namespace, organisation id)`.
> Organisation S4 creates its root unit with exactly that id (no temporary id, no remapping).
> One contract test, run against the interim adapter and later against S4's, proves they agree; roots of two organisations never coincide.

Authority: as the row states it: Capacity / date: 'direct, 2026-11-17: "Derived from the org id"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-288 (freeze)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:1889` at `ad643b0d2`

> Production migrations remain locked.
> no production migration and no production deployment;
> the Human Arb Chief alone decides the later signing (D-251, D-254).

Authority: as the row states it: Capacity / date: 'direct, 2026-11-18: "Option B"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-354 (ownership or authority rule; prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2247` at `ad643b0d2`

> The e-mail address a newsletter is delivered to is the contact address in the organisation's own person profile (D-101: name, contact details, owned by Organisation, kept within the organisation).
> Newsletter (Communication) reads it only through a published Organisation interface and never stores a competing master copy (it keeps only what a delivery record needs).
> Unchanged: Identity owns and verifies only the login address (D-102); nothing but account-security notices is sent there (D-179); D-113 (unregistered members are reached through the organisation's profile, not Identity).

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-23: "(a)" (keep the existing model: the organisation's member profile holds the contact address)'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-369 (ownership or authority rule; invariant)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2325` at `ad643b0d2`

> The organisation's time zone is an authoritative fact owned by Organisation (D-239):
> it is never inferred from server configuration, a user's location or an informal override (D-356);
> a change has an effective date, and earlier mappings are preserved (history kept).

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: DM-7 Option A; "timezone must be set in organisation's setting by the organsiation onwer or administrator of the organisation"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-371 (invariant; prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2336` at `ad643b0d2`

> a date with the *existence established* basis is never presented as the founding date;
> the PublicDigit joining date is never used (D-370 unchanged on this point);
> This is a production gate: no production recording before a correction or challenge procedure is decided.

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: D1 "Yes — allow established existence"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-372 (prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2337` at `ad643b0d2`

> the registrar may record a defensible determination, and must declare known conflicting evidence.
> The system does not adjudicate the conflict and conceals no declared conflict.
> No Evidence or Adjudication subsystem is created.

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: D2 "Record with declared conflict"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-373 (prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2338` at `ad643b0d2`

> A statement of a year or period (e.g. "founded during 1998") is not converted into an exact date: not by the software, and not as a recorded determination.
> The registrar may record a date only where reliable evidence establishes that date (for example, a dated document showing existence), with the basis of D-371.
> The software never derives a date.

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: D3 "No automatic date from a period"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-374 (invariant; scope rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2339` at `ad643b0d2`

> The calendar answers only from the moment the organisation's first time zone is established.
> For an instant before that establishment instant, the organisation's local-date answer is a refusal, never a date.
> A historical extension (answers before the establishment instant) is added only when a real consumer requires it, with its own decision.

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: D4 "Timezone only from its establishment instant"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-376 (ownership or authority rule; prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2354` at `ad643b0d2`

> the authority to record calendar facts is an Organisation-owned application port, `CalendarAuthority`

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: U-1 Option A'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-377 (prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2355` at `ad643b0d2`

> EP-01 exposes no application command for changing the time-zone setting (plan v4.1 §4.1, §5):
> the domain change method exists for domain behaviour and tests only;
> changes wait for an organisation administrator office, which must be defined and authorised before production;

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: U-2 Option A'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-378 (scope rule (EP-01 restriction))

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2356` at `ad643b0d2`

> In EP-01, established existence may be recorded only once.
> This is an EP-01 restriction, pending a correction or challenge procedure, not a permanent domain invariant (plan v4.1 §4.2):
> it is guaranteed by the repository port's atomic refusal (`AlreadyRecorded`), not by an earlier read (§4.3);

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: U-3 Option A'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-379 (invariant)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2357` at `ad643b0d2`

> A later time-zone setting, when an authorised change exists, is forward-only and reasoned (plan v4.1 §4.1):
> `effectiveFrom` is not earlier than its recording instant;
> it is strictly after the last setting's `effectiveFrom`;

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: PQ-4 Option A'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-381 (ownership or authority rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2359` at `ad643b0d2`

> the founding registrar (D-148), acting on the organisation's founding decision and evidence, is the authority basis for the initial establishment of the time zone and the recording of established existence;
> a future organisation administrator office may manage later settings, but its definition and permissions are deferred.

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: PQ-1 Option A'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-388 (prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2410` at `ad643b0d2`

> an import only adds memberships for members with none recorded, and never duplicates, changes, ends, re-terms or overwrites a recorded one.
> no matching on names or contacts, and no merging;
> an attested package is never changed.

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: A-2 approved as recommended'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-389 (ownership or authority rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2411` at `ad643b0d2`

> Organisation owns the import process (packages, validation snapshots, per-row status, report), person records and contacts (D-101, D-354).
> The coordinator writes no other context's facts; it uses their published ports.
> No saga, bus or distributed transaction is presumed, and no cross-context atomicity is assumed.

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: A-3 approved as recommended'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-392 (ownership or authority rule; prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2426` at `ad643b0d2`

> The organisation's member number is an organisation-local attribute of Organisation's own person record (D-101), owned by the Organisation context.
> (3) a member number alone never triggers automatic merging of people;
> (4) missing, ambiguous, conflicting or unreliable correspondence is Held for human resolution (D-388);

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-26: PDR-1 Option A accepted, with safeguards 1–10'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-413 (invariant)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2533` at `ad643b0d2`

> Within one organisation, a member number belongs to at most one Organisation person record, for all time: it is never reused as identity.
> A register row whose member number was ever held by a different person record is Held for human resolution (D-392 (4), D-414).
> Unchanged: the member number is still never an identity, a `PersonRef`, a membership id, a matching key or merge authority (D-392).

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-27: DB-2 option A'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-418 (ownership or authority rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2550` at `ad643b0d2`

> An organisation's "now", for its calendar and its "today", is the organisation database's clock:
> not the application server's clock;
> P2's `OrganisationClock` adapter reads it.

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-27: PD-4 option A'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-426 (prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2651` at `ad643b0d2`

> A consumer that needs "today" as a Governance `Day` (Communication for the newsletter send, D-367; Deliberation for forum posting) takes it as `GovernanceDays::dayOf(…)` applied to `OrganisationCalendarQuery::today()`.
> an answer that is not a date (`Unavailable`, `NotEstablished`, `BeforeCalendar`) is treated as undetermined: the act waits or is refused, never defaulted;
> no other conversion (D-356; the guard of I-2).

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-27: "Defer P3b-1 too (Recommended)"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-433 (ownership or authority rule; prohibition)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2694` at `ad643b0d2`

> The founding registrar's local entry E is the fixed, opaque `founding:registrar`, and `IssueReference(O, E)` is idempotent. No name is stored in this slice. The `.test` address is used only to deliver the code and is never stored (D-166, B2). S-3 must adopt this entry rather than create a second one.
> Organisation's Domain and Application import nothing new (D-376).
> The bootstrap binding is never cited as authority (D-391 (5)).

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-27: "Approve all, start S-6c-1 (Recommended)"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-446 (ownership or authority rule; invariant; scope rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2772` at `ad643b0d2`

> (Q-S3-1 a) the member number is an opaque string of 1–64 printable ASCII characters (0x21–0x7E), stored exactly as supplied and compared by exact equality (case and leading zeros significant); empty or out-of-shape = "missing or invalid" (D-414 (i)).
> (Q-S3-7b) S-3 holds synthetic data only (development and test); a retention and erasure decision is required before any real personal data, accounting for the append-only tables.
> (Q-S3-10 a) at most one member number per record; it may be assigned once to a record that has none (if never held by another record) and then never changes or is removed.

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-28: "Approve all, start S-3 (Recommended)"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-447 (clarification of an invariant)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2778` at `ad643b0d2`

> (1) S3I-8 — the founding registrar's record (`founding:registrar`) may be given a member number, assigned once like any record (only if no other record ever held it, D-413; then never changed, D-446 Q-S3-10).

Authority: as the row states it: Capacity / date: 'Principal, 2026-11-28: "Fix all, test-first (Recommended)"; "Allow, assigned once (Recommended)"'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

### D-452 (scope rule; ownership or authority rule)

Source: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md:2808` at `ad643b0d2`

> Q-E2 = (a), a named single-purpose exception: the authority day is the calendar date of `$at` in `Etc/GMT+12` (UTC−12), computed only through `ZoneRules::localDateOf` and converted with `GovernanceDays::dayOf`.
> It applies only to the founding-registrar calendar-authority check, for both calendar acts; it narrowly overrides D-356 and D-426 (1) (and D-239 only as the basis D-426 (1) cites) for that check alone; no hand-written conversion; not a precedent for any other Organisation feature and never a fallback for `today()`.
> D-S2 (a) = (i): operational failures — store failures and the adapter's `ZoneRulesUnusable` — propagate; they are never converted to `false` or `true`.

Authority: as the row states it: Capacity / date: 'The Principal, 2026-11-29: "Approve all as recommended (Recommended)", on the Principal DDD Architect's review of Rev 2 ("I follow the writing"); recorded by Session A'. Each row of the decision record governs at the status it states itself (D-496, the Principal, 2026-12-03, closing K-1); the record's header and §11 status line describe the record as opened on 8–9 November 2026.

## By reference (10)

- D-179: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`
- D-278: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`
- D-335: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`
- D-339: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`
- D-356: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`
- D-375: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`
- D-391: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`
- D-408: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`
- D-416: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`
- D-453: `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`

## Verification references (11)

_Declared by the package; listed, not run. Existence and relevance are not checked._

- `tests/Architecture/OrganisationCalendarAuthorityBindingTest.php`
- `tests/Architecture/OrganisationCalendarCallerTest.php`
- `tests/Architecture/OrganisationCalendarConversionGuardTest.php`
- `tests/Architecture/OrganisationCalendarNoLegacyTimezoneTest.php`
- `tests/Architecture/OrganisationEntryPathsTest.php`
- `tests/Architecture/OrganisationMigrationSetTest.php`
- `tests/Architecture/OrganisationPersonRecordBoundaryTest.php`
- `tests/Architecture/OrganisationPersonRecordCallerTest.php`
- `tests/Architecture/OrganisationProvisioningProcessTest.php`
- `tests/Architecture/OrganisationQueueArchitectureTest.php`
- `tests/Architecture/OrganisationRoutingDefaultConnectionTest.php`

## Conflicts (0)

- (none)

## Gaps (4)

- G-1: The decision record has no structured status or supersession; status_basis and superseded_by cannot be stated as data, and whether gates (e.g. D-371) still stand is not recorded. D-288's production migration lock is recorded as still in force at the source commit (D-454: 'Production remains locked (D-288)'; nothing later lifts it).
- G-2: Conflict detection between decisions is not modelled; conflicts lists only what was found by inspection.
- G-3: Selection by code citation (scope note A.5): decisions binding Organisation but not cited in its code are outside this package (e.g. D-164, D-343, D-370, D-380).
- G-4: Plan-approval rows (D-278, D-335, D-433, D-446, D-452) carry substance that lives in the plans they approve; only the row text is curated.

**Residuals:** residuals are binding content delivered by reference only; the list is non-exhaustive

## EKS contribution record

- **Contribution:** briefing `4ce54c9348a24f35a44103536981a3a2` at repository commit `475c2adc0abe403d4a32b00465b5d2ea79fb0e79`
- **Delivery status:** briefing (prepared and printed)
- **Scope:** context `organisation`; app/Contexts/Organisation/Infrastructure/Calendar/PhpIanaZoneRules.php -> organisation (code_path app/Contexts/Organisation)
- **Supplied:** 30 critical item(s): D-75, D-101, D-102, D-103, D-148, D-233, D-239, D-280, D-288, D-354, D-369, D-371, D-372, D-373, D-374, D-376, D-377, D-378, D-379, D-381, D-388, D-389, D-392, D-413, D-418, D-426, D-433, D-446, D-447, D-452; 10 by reference: D-179, D-278, D-335, D-339, D-356, D-375, D-391, D-408, D-416, D-453; 11 verification reference(s)
- **Sources and authority:** package `organisation-governing-knowledge` (PKG-ORGANISATION-GOVERNING-PILOT), status: reviewed; index, not authority; display-only ARB act R-104 in engineering/architecture/adr/ADR-AIP-LOG-Platform-Rulings.md; not approved; act not verified by EKS. Being marked critical does not make a decision authoritative; each item's authority is as its source states it.
- **Limitations:** 0 conflict(s) and 4 gap(s) (listed above). Absent from the extract does not mean inapplicable.

This records what EKS prepared and printed. It is not evidence that it was read, understood, followed, implemented or effective.
~~~~~~~~
