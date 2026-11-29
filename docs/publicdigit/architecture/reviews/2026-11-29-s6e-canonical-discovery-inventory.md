# S-6e canonical-discovery inventory (read-only; nothing edited, staged or committed)

> **Date:** 2026-11-29 · read-only subagent commissioned by Session A (evidence, not a decision) · for the S-6e gate (D-442, D-448 (5)); S-6e belongs to **PBDIGIT-419** (S-6 plan `docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-authority-plan.md`).
> **Consequence recorded by Session A:** the implementer's hypothesis ("S-6e = the organisation's today, for S-5's guard") is **only partly right** — `today()` already exists (D-424, D-426 (2)); S-6e is the **calendar-recording authority (S-6e-1) plus the registrar's recording page (S-6e-2)**. The scope gate is returned to the Principal before any story or plan is written.


Abbreviations: **REG** = `docs/publicdigit/reviews/2026-11-08-organisation-strategic-discovery-record-structure-mandates-conventions.md`. **S6P** = `docs/plans/20261127-1730-s6-founding-registrar-bootstrap-and-calendar-authority-plan.md`. **PL13** = `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md`. **GATE** = `docs/plans/20261128-0818-next-minimum-path-step-gate-plan.md`. **MP** = `docs/plans/20261126-2036-first-working-journey-minimal-execution-plan.md`.

## A. What S-6e is, according to the records

- **Rev 1 definition.** "S-6e | D-416, `CalendarAuthority`: its adapter and binding; the absence guard replaced by a 'bound only to the decided adapter' guard | Organisation (+ the Q-1 answer) | S-6c, Q-1" (S6P:81). Also: "When an organisation has a 'today': after S-6e" (S6P:87).
- **Rev 2 split into two slices.**
  - **S-6e-1:** the Governance published query `FoundingRegistrarQuery`, the Organisation adapter, the `CalendarAuthority` binding, and the absence test replaced by an "exactly this one implementation" guard (S6P:234).
  - **S-6e-2:** "A minimal signed-in page where the founding registrar establishes the time zone and records the established existence … **after it, `OrganisationCalendarQuery::today()` answers**" (S6P:235).
  - Order S-6e-1 → S-6e-2 (S6P:239).
- **What is decided.**
  - D-433 approved Q-1 = A: a new Governance published query `FoundingRegistrarQuery` ("is this `PersonRef` the organisation's recorded founding registrar on this day, with its documents filed?"), plus an adapter in Organisation Infrastructure. The `ActorId` carries R from the HTTP edge. D-433 states that "This is the discovery and approval D-416 requires" (REG:2692).
  - The same decision left S-6e-1 and S-6e-2 "Not yet authorised … each needing its own go" (REG:2692).
  - D-442 Q-N1 places "S-6e (the organisation's 'today', D-416)" between S-3 and S-5 (REG:2746).
  - D-448 says "The next step on the minimum path is S-6e's gate" (REG:2782).
- **What D-416 itself says.** The authority to record calendar facts outside tests is a separate follow-on capability, planned with S-6. No `CalendarAuthority` implementation exists until that capability is authorised. "until it exists, no calendar fact can be recorded outside tests, so no organisation has a 'today'" (REG:2546).

**Verdict on the hypothesis: partly right.**
- **Right:** S-5 needs S-6e for its guard. D-439 T-1 says "S-6e is not a prerequisite of S-4 … when S-6e lands, the caller (S-5) adds 'recording date ≤ the organisation's today'" (REG:2728). D-441 (3) repeats it (REG:2740). GATE:23 says "Yes, before S-5 executes".
- **Imprecise:** S-6e is not "the organisation's today" as a new capability. `today()` already exists (accepted with P2, D-424, REG:2624).
- **What S-6e actually is:** the calendar-recording authority (S-6e-1) plus the page where the founding registrar records the time zone and the established existence (S-6e-2). The "today" is a consequence of S-6e, not its content.
- **Other consumers:** S-5 is not the only one. S-7 also needs "in good standing today" (GATE:23), and the newsletter and forum depend on it too (S6P:11, 241).

## B. What already exists, and what is not wired

**Exists (accepted and merged):**
- **`OrganisationCalendarQuery`** (`app/Contexts/Organisation/Application/Published/OrganisationCalendarQuery.php`):
  - `today(TenantId): LocalDateAnswer` (lines 58-75), plus `localDateAt` and `establishedExistence` (lines 40, 93).
  - It autowires; it is not explicitly bound (`app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php:28`).
- **Answer types:**
  - `LocalDateAnswer` is `date(y,m,d)` or `refused(CalendarRefusal)` (`Published/LocalDateAnswer.php:15-28`). A future instant's answer is "provisional" (line 9).
  - `CalendarRefusal` = `NotEstablished`, `BeforeCalendar`, `Unavailable` (`Published/CalendarRefusal.php:17-21`).
- **Calendar commands and handlers (P1):**
  - `EstablishTimeZone(organisation, actor, zoneId)` (`Application/Calendar/EstablishTimeZone.php`).
  - `RecordEstablishedExistence(…year, month, day, basis, supportingRefs, conflictDeclaration, conflictingRefs)` (`RecordEstablishedExistence.php:17-34`).
  - Both handlers ask `CalendarAuthority::mayRecord` after one clock read and before any repository access (`EstablishTimeZoneHandler.php:35-44`; `RecordEstablishedExistenceHandler.php:35-45`).
- **The authority port:** `Ports/CalendarAuthority.php:18-21`, `mayRecord(TenantId, ActorId, CalendarAct): bool`. **It takes no day.** `CalendarAct` has two values: `EstablishTimeZone` and `RecordEstablishedExistence`.
- **Bindings for the store (P2):** routed time-zone and existence repositories, `PhpIanaZoneRules` and `OrganisationDatabaseClock` (D-418), in `OrganisationServiceProvider.php:42-45`.
- **`GovernanceDays`:** `dayOf(y,m,d): int` and `dateOf(int): array` (`app/Contexts/Governance/Application/Organisational/PublishedLanguage/GovernanceDays.php:33,56`). Day 0 = 0001-01-01; 1970-01-01 = 719 162 (lines 11-12).
- **Founding-registrar rule in Governance:**
  - `FoundingRegistrarRecordingAuthority` (`app/Contexts/Governance/Infrastructure/Organisational/FoundingRegistrarRecordingAuthority.php:44-74`): holder, office, day not before `from`, documents filed.
  - It is bound as `RecordingAuthorityPort` (`GovernanceOrganisationalServiceProvider.php:47`).
  - `FoundingRegistrar` holds `Day $from` (`FoundingRegistrar.php:21`).
- **Identity's sign-in pieces:** S-6a (D-430) and S-6d (D-435). A-2 is met for the synthetic pilot in test only (D-437, REG:2716).

**Not wired, or absent:**
- **`CalendarAuthority` is not bound.** The provider says so (`OrganisationServiceProvider.php:30-31`), and `tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php:28-46` fails if any class under `app/` implements it.
- **`FoundingRegistrarQuery` does not exist.** A grep over `app/` returns nothing.
- **Nothing calls `today()` in `app/`.** The only `GovernanceDays` callers are Membership's S-4 adapter (`GovernanceAttestedMembershipAuthority.php:65`) and Platform's `GovernanceFoundingRecords.php:52`.
- **No page or command invokes the calendar commands** (S6P:186, F8).

**What `today()` returns for an organisation with no recorded time zone:** `LocalDateAnswer::refused(CalendarRefusal::NotEstablished)`.
- This follows from `OrganisationCalendarQuery.php:65-67`: `$stored === null` leads to `NotEstablished`, and the clock is never read.
- A store failure gives `Unavailable` (lines 62-63).
- A non-routed organisation raises `NotTheRoutedOrganisation` (doc line 27; PL13:107).
- Because nothing outside tests can record a time zone, **every real (non-test) organisation today gets `NotEstablished`.** D-426 (1) requires consumers to treat that as undetermined: wait or refuse, never default (REG:2649).

## C. The missing pieces

**What S-5 needs:**
- For the guard "recording date ≤ the organisation's today", `today()` must return a date for the organisation being imported (D-439 T-1, D-441 (3)).
- The organisation therefore needs a recorded time zone.
- S-5 does **not** need the established-existence record for this guard. The records name no S-5 dependency on existence: P3b-2 and the existence boundary are deferred (D-425 (2), D-426 (3)).

**What S-6e is defined to deliver:**
- S-6e-1: the published query, the adapter, the binding and the replacement guard.
- S-6e-2: a signed-in Inertia page that records both the time zone and the established existence (S6P:234-235).

**Gaps between the two:**
1. S-6e delivers more than S-5's guard needs: the existence record, and a human-facing page.
2. In tests, S-5's guard can already get a date. P1 test doubles exist, including `StubCalendarAuthority` (`developer_guide/organisation/02_pl13_p1_organisation_calendar.md:71`). S-6e is needed only for a non-test organisation. GATE:23 words it "before S-5 **executes**".
3. **There is no live synthetic pilot outside tests.** S-6c-2b, the founding command, is deferred "until Membership work needs a live synthetic pilot by hand" (D-436 (2), REG:2710). So S-6e-2's page would have no founded organisation to act on outside tests unless S-6c-2b is also revived. No record links S-6e to S-6c-2b.
4. **The registrar check needs a day, but the port carries none.**
   - The approved query is checked "on this day" (D-433 Q-1; S6P:219 gives `isFoundingRegistrar(TenantId, string $personRef, int $day)`).
   - `CalendarAuthority::mayRecord` has no day, and at `EstablishTimeZone` time the organisation has no "today" by definition.
   - No decision says which day the adapter supplies: the database clock converted in UTC (forbidden by D-239 and D-418?), the registrar's `from`, or something else.
5. **The type of the comparison is undecided.** No record says whether S-5's guard compares calendar dates (`LocalDateAnswer` Y/M/D) or Governance `Day`s through `GovernanceDays::dayOf` (D-426 (1)).

## D. Ownership and authority

- **Owner:** Organisation owns `CalendarAuthority` and the calendar facts (D-376, REG:2352; S6P:81).
- **Contexts touched:**
  - Governance: it provides the new published query and a `published-language.json` entry (D-433 Q-1; S6P:193-194). D-416 requires any new Governance query to have its own approval, which D-433 gave.
  - Identity: `SessionActorRefs` supplies R at the HTTP edge (D-433 Q-1, Q-6).
  - The HTTP layer, for the S-6e-2 page.
  - GATE:29 says S-6e touches "Organisation calendar + Governance".
- **Who may record:**
  - The founding registrar is "the authority basis for the initial establishment of the time zone and the recording of established existence". A later administrator office is deferred (D-381, REG:2357).
  - The check runs on Governance's founding-registrar record. "The bootstrap binding is never cited as authority" (D-391 (5), cited in D-433).
  - Organisation's Domain and Application import nothing new (D-433; D-376).

## E. Open questions for the Principal, and contradictions

**Questions no decision answers:**
1. On which day does `CalendarAuthority`'s adapter ask `FoundingRegistrarQuery`, given that `mayRecord` has no day and no organisation "today" exists before the time zone is established? (§C gap 4.)
2. Does S-5 need all of S-6e (S-6e-1 and S-6e-2, including established existence)? Or would S-6e-1 plus a way to record only the time zone be enough? That way could be the page, or the deferred S-6c-2b command.
3. Since no live synthetic pilot exists outside tests (D-436 (2)), must S-6c-2b be revived with S-6e? Or is S-6e, like S-6c-2a, to be proven only by an end-to-end test?
4. Should S-5 compare `today()` as a calendar date, or as a `Day` via `GovernanceDays`?
5. Alternatively, should S-5 derive the recording date from `today()` rather than accept it from the caller? That would remove the need for the guard. D-439 T-1 fixes the caller-supplied date for S-4 only.
6. Does `D-438 Q-M4`'s challenge "against the minimum target when it is planned" (REG:2722) apply to S-6e's gate, including dropping S-6e-2's existence recording?

**Contradictions and stale records:**
- **MP** is stale:
  - It lists S-4 as "NOT AUTHORISED" and GB-3 and GB-4 as "NOT AUTHORISED" (MP:58, 69-70), although D-441, D-426 and D-444 settled them.
  - Its S-6 row omits D-416 and the calendar entirely (MP:60).
  - It has no S-6e row, and S-5 still depends on MEM-12 (MP:59), which D-442 Q-N2 amended.
- **The roadmap FWJ-S6 row** (`docs/publicdigit/implementation-roadmap.md:252`) contradicts itself on S-6d: "ACCEPTED (D-435)" and "authorised, not started". It still says S-6e "needs Q-1", although Q-1 was decided by D-433. The FWJ-S5 row (line 251) still lists FWJ-GB5 and does not list S-6e.
- **`docs/publicdigit/DEVELOPMENT-STATUS.md:121,129`** says Q-1 is pending. **`.claude/CONTEXT-publicdigit.md:17`** says "Next: the GB-1 independent review", which is stale.
- **S6P §14.7** (S6P:272-276) lists only S-6c-2 as the next action, and no S-6e-1 or S-6e-2 detail beyond the table.
- **PL13:9** says "P3b-1 … Authorised", while PL13:12 and D-426 defer it. The plan records both (the amendment is noted), so this is not a live conflict.

## F. Signs that S-6e is unnecessary, already done, or different from the hypothesis

- **Already done:** the "today" code itself. D-426 (2) states "the calendar CODE the minimum target needs is complete. What still prevents any real organisation from having a 'today' is the calendar-recording authority (D-416)" (REG:2649).
- **What S-6e really is:** an **authority and recording** slice, not a "today" slice.
- **Possibly not needed for S-5's development and test:** S-5's guard can be built and tested against `today()` with test doubles now. S-6e matters for a non-test organisation, and none exists outside tests (D-436 (2)).
- **Materially different:** S-6e as defined also records established existence and builds a UI page (S6P:235). The minimum target does not need existence for S-5 (D-425 (2)). Narrowing it would take a Principal decision.
- **Touching S-6e requires replacing a guard:** S-6e must replace `OrganisationCalendarAuthorityAbsenceTest`, never delete it (S6P:158, R-4). The tripwire `tests/Architecture/MembershipAttestedRecordingCallerTest.php:9-14` expects S-5 to be added there "with the 'recording date ≤ today' guard".

Nothing is authorised for S-6e. Its last explicit non-authorisation is D-448 (5) (REG:2782).
