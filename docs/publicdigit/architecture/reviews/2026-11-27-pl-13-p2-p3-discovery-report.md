# PL-13 P2/P3 (master plan gate GB-3): discovery report

| | |
|---|---|
| **Status** | **DISCOVERY / DESIGN ONLY — NOT AUTHORISED FOR IMPLEMENTATION.** The report itself decides nothing.<br>**Resolution (2026-11-27):** the Principal decided PD-1 … PD-4 as recommended (options A), **recorded as D-415 … D-418** (register §11.217). D-415 amends one placement clause of D-412.<br>**Correction:** PD-3's options below omitted **D-371** (no established existence → refused). D-417's "waits" was therefore corrected by **D-419** (register §11.218): not recorded → a named refusal; waiting only when undetermined.<br>**The candidate plan is not accepted, and nothing is authorised** |
| **Author** | Session A, 2026-11-27. **Not an independent review** |
| **Commission** | the Principal's "PL-13 P2/P3 discovery (GB-3)" instruction (2026-11-27) |
| **Candidate plan** | `docs/plans/20261127-1139-pl-13-p2-p3-organisation-calendar-store-and-governance-day-plan.md` (CANDIDATE) |
| **Baseline** | `election-flow-updated` at `e6974b628` |
| **Labels** | **DECIDED** (a recorded decision) · **VERIFIED** (read in the repository) · **PROPOSED** (this design) · **PD** (needs a Principal decision) |

## 1. Executive summary
**Where P1 left off.** PL-13 P1 (D-382, D-394) built the organisation calendar's **domain and application**, in memory: a time-zone history, the "established existence" fact, and the published `OrganisationCalendarQuery`. It is not persisted, not bound and not used.

**What P2 and P3 add:**
- **P2 makes it real:** an organisation-database store, real time-zone rules and a system clock.
- **P3 lets Governance use it:**
  - a conversion between calendar dates and Governance `Day` ordinals (D-412);
  - an organisation's "today";
  - the refusal of days before the organisation existed (D-336).

**The main findings:**
1. **P3 contains a tiny, independent part.** The pure, published `CalendarDate` ↔ `Day` conversion needs neither P2 nor a clock, and it is exactly what S-4 needs. **Splitting P3 into P3a (conversion) and P3b (today, boundary, bindings) would unblock S-4 early** (PD-1).
2. **There is a gap no plan covers: nobody can record a calendar fact outside tests.** `CalendarAuthority` has, by decision, no production implementation (D-376), and the founding registrar cannot yet sign in (S-6). Without a recorded time zone there is no "today" (PD-2).
3. **P2's migration needs your signature.** Organisation-database migrations run only from configured paths, and only when listed in the **signed approval manifest** (PBDIGIT-359, D-254). Organisation has **no** Infrastructure or migration path today, so P2 creates the first one. **S-3 will share it**, so P2 should own that skeleton.
4. **A fail-closed choice is needed:** what Governance does when an organisation's existence date has not been recorded (PD-3).

## 2. The capability in business terms
- **The pieces:** every governance act happens on a **day**: an organ decides, a term starts, a member is recorded.
  - Governance counts days as numbers (`Day`; D-412: day 0 = 0001-01-01).
  - The Organisation owns the **calendar**: its time zone, and the date it was founded or first existed (D-239, D-369 … D-374).
- **What "today" means:** an organisation's **"today"** is the date in **its own time zone** at the current instant. It is never the server's date and never UTC (D-239).
- **Why it matters:**
  - **The newsletter** (S-7) asks "who is in force today?" (D-161, D-367).
  - **Membership's attested recording** (S-4) needs the day as a Governance `Day`.
  - **Governance** must refuse to act for days before the organisation existed (D-336).

## 3. Repository findings (VERIFIED)
| # | Finding | Evidence |
|---|---|---|
| F-1 | **The P1 code exists:**<br>• **Domain:** `Instant`, `CalendarDate` (years 1 … 9999, D-375), `ZoneId`, `EvidenceRef`, `OrganisationTimeZone` (an append-only `TimeZoneSetting` list), `EstablishedExistence`;<br>• **Application:** `EstablishTimeZoneHandler`, `RecordEstablishedExistenceHandler`, ports (`OrganisationClock`, `ZoneRules`, `CalendarAuthority`, `OrganisationTimeZoneRepository`, `EstablishedExistenceRepository`), exceptions (`ConcurrentChange`, `AlreadyRecorded`, `CalendarStoreUnavailable`);<br>• **Published:** `OrganisationCalendarQuery` (`localDateAt(O, epochMicros)`, `establishedExistence(O)`), `LocalDateAnswer`, `EstablishedExistenceAnswer`, `ExistenceBasis`, `CalendarRefusal` | `app/Contexts/Organisation/{Domain,Application}/Calendar`, `Application/Published` |
| F-2 | **Organisation has no `Infrastructure/` folder, no migration path, no service provider and no persistence** | `find app/Contexts/Organisation` |
| F-3 | **How organisation-database migrations run:**<br>• from `config/organisation_routing.php` `migration_paths` (today: `database/migrations/organisation`, Membership's and Governance's `Infrastructure/Database/OrganisationMigrations`);<br>• executed by `Platform\Infrastructure\OrganisationMigrations`, through `ApprovedMigrator::assertApprovedFor($paths)`;<br>• **every file must be in the signed manifest `database/migration-approvals/manifest.json`** (PBDIGIT-359, D-254: "prepares the DRAFT manifest for the Human Arb Chief to review and sign. It never signs") | the config; `OrganisationMigrations.php`; `MigrationApproval/*` |
| F-4 | **The PL-13 decisions:**<br>• `CalendarAuthority`: **no implementation under `app/`** (D-376, U-1; guarded by `tests/Architecture/OrganisationCalendarAuthorityAbsenceTest.php`);<br>• no change command (D-377); existence recorded once (D-378); forward-only changes (D-379);<br>• **the founding registrar is the authority basis for establishing the time zone and recording existence** (D-381, PQ-1);<br>• the plan v4.1 slicing §11; P2 and P3 not authorised (D-382) | register |
| F-5 | **Plan v4.1 §11 already scopes them:**<br>• **P2:** PostgreSQL stores on the organisation database (the routed connection Governance's lock uses, D-339); the Organisation migration path plus approval control; the port contracts at persistence level (a version compare-and-set for the time zone, a unique key for existence); the **real `ZoneRules`** (IANA, daylight saving, date line); the published-language baseline.<br>• **P3:** the Governance ports and adapters (the existence boundary as a `Day`; "today"); `CalendarDate → Day` (D-412); **the interim adapter's one new refusal** (D-336); the contract test extended; the provider bindings of the query | plan v4.1 §11 |
| F-6 | **Governance takes every recording day from its caller** (`RecordingRequest::$recordedOn`, an `int` via `Recording::request`). **There is no Governance "today" port.** `InterimRootUnitsAsAt` does **not** refuse days before the organisation's existence (D-336 (2)) | `Recording.php`; `Ports/RecordingRequest.php`; `InterimRootUnitsAsAt.php:22-36` |
| F-7 | **D-336 (3):** the calendar work must "supply the calendar mapping and implement and **verify** the refusal of days before registration (extend `UnitsAsAtContractTestCase` …)". **D-336 (4):** no calendar semantics may be invented in Governance | register |
| F-8 | **Membership's dates:**<br>• they are **days since 1970-01-01** (EP-Q6 = T1; `Membership\Infrastructure\Organisational\DateOrdinal`);<br>• Membership has its **own consumer port** `OrganisationCalendar::localDateAt(TenantId, Instant): TimePoint` (MEM-06, D-239), with no production implementation;<br>• "never the legacy central `organisations.timezone`, never UTC as a substitute" | `Ports/OrganisationCalendar.php` |
| F-9 | **A legacy central `organisations` table exists** (landlord database). **It is not the source of the calendar** (D-239) | `database/migrations/2026_03_05_000001_…`; F-8 |
| F-10 | **The test infrastructure:**<br>• unit: `tests/Unit/Contexts/Organisation/Calendar/**` (P1, with the `CalendarFixtures` and doubles);<br>• `tests/Support/FixedOffsetOrganisationCalendar.php`;<br>• **no** `tests/Feature/Contexts/Organisation/` yet;<br>• the PostgreSQL harness is `scripts/testing/membership-pg.sh` (Podman, an image pinned by digest) | files |
| F-11 | **D-412:** `Day` = days since 0001-01-01, non-negative; offset to 1970-01-01 = 719 162; **the conversion lives in Governance Infrastructure; the Domain imports nothing from Organisation or Membership; no informal conversion (D-356)** | register §11.216 |

## 4. Architecture and dependencies (VERIFIED, plus what P2/P3 must keep)
```
Organisation (owns the calendar)  ──published──▶  OrganisationCalendarQuery (Application/Published)
Governance Infrastructure adapters ──calls──▶ the published query  (P3b)
Governance Domain: Day only; imports nothing from Organisation (D-412, D-336 (4))
Membership (MEM-06, separate) ──its own port──▶ an Organisation adapter later (not P2/P3)
```
- **Ratchet A-1 … A-3:**
  - Organisation and Governance domains stay framework-free;
  - cross-context use only via the **published language**;
  - **the baseline entries for `OrganisationCalendarQuery` and its answer types are added by P3b, the first importer** (plan v4.1 §6; the D-408 pattern).
- **No cross-context table access:** Governance never reads Organisation tables; it asks the published query.

## 5. P2: the Organisation store (PROPOSED unless marked)
- **Facts persisted (DECIDED content):**
  - **the time-zone history:** every `TimeZoneSetting`, append-only, never rewritten (D-369, D-379), plus the aggregate **version**;
  - **established existence:** the date, basis, supporting references, conflict declaration, `recordedBy` and `recordedAt`; **once per organisation** (D-378).
- **Aggregates:** **two** (plan v4.1 §4, C-2): `OrganisationTimeZone` and `EstablishedExistence`. No invariant spans them, and **P2 adds no transaction across them** (plan §6, F-INFERRED note).
- **Tables (PROPOSED):**
  - `org_calendar_time_zones` (the organisation, a version);
  - `org_calendar_time_zone_settings` (the organisation, a sequence, zone id, effective-from µs, reason, recorded-by, recorded-at µs; **append-only**);
  - `org_calendar_established_existence` (**the organisation is the primary key**: the unique key that makes D-378's atomic `add` true; the date as a SQL `date`; the basis; the references as `jsonb` lists; recorded-by; recorded-at).

  **They live in each organisation's own database** (one database per organisation, D-339).
- **Repository adapters (PROPOSED):** `PostgresOrganisationTimeZoneRepository` and `PostgresEstablishedExistenceRepository`, behind `Routed*` wrappers that refuse a non-routed organisation (`NotTheRoutedOrganisation`, the Governance pattern). They implement the **existing port contracts** (F-1):
  - `save(…, expectedVersion)` is a compare-and-set on the version; a conflict raises `ConcurrentChange`;
  - `add()` raises `AlreadyRecorded` on a unique-key violation;
  - a database or connection failure raises `CalendarStoreUnavailable`, never null and never a default.
- **`ZoneRules` (PROPOSED):** `PhpIanaZoneRules`, built on PHP's `DateTimeZone`/`DateTimeImmutable`.
  - `isKnown` checks the zone id against `DateTimeZone::listIdentifiers()`;
  - `localDateAt` gives the local calendar date at an instant, with daylight saving and the date line handled by the IANA rules.
  - **The tz database is PHP's bundled `timezonedb`.** Its version changes with PHP upgrades (risk R-3).
- **`OrganisationClock` (PROPOSED):** a production adapter returning **the organisation database's clock** in µs (`clock_timestamp()`). It is consistent with Governance's knowledge boundary, which also uses the organisation database's clock (`GovernanceKnowledge`). **The alternative, the application server's clock, is PD-4.**
- **The Organisation Infrastructure skeleton (PROPOSED; F-2, F-3):**
  - `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/`, **added to `config/organisation_routing.php` `migration_paths`**;
  - an `OrganisationServiceProvider` binding the repositories, `ZoneRules`, `OrganisationClock` and `OrganisationCalendarQuery`.
  - **`CalendarAuthority` stays unbound** (D-376; the guard stays green).
- **The migration needs the Principal's signature** in the approval manifest (F-3). **That is an administrator step of the P2 implementation, not a design decision.**
- **Lifecycle:** settings are append-only; existence is recorded once (an EP-01 restriction, D-378). There is no deletion and no update path.
- **Source of each fact:**
  - the time zone: the authorised recorder via `EstablishTimeZoneHandler`;
  - existence: via `RecordEstablishedExistenceHandler`.

  In both cases the authority is the founding registrar (D-381), **once an authority adapter exists (PD-2)**.

**What P2 can establish independently:**
- the persistence;
- the real zone rules;
- the clock;
- the Infrastructure skeleton;
- the PostgreSQL proof of the port contracts.

**What it cannot do:** make the commands usable outside tests (PD-2).

## 6. P3: the date ↔ Day conversion and "today" (PROPOSED unless marked)
**P3a, the conversion (independent of P2):**
- **What it is:** a pure, published Governance capability, for example `PublishedLanguage\GovernanceDays`, with `dayOf(int year, int month, int day): int` and `dateOf(int day): array{year, month, day}`. It implements D-412 (0001-01-01 = day 0, non-negative).
- **Where it lives:** in Governance, where D-412 places the arithmetic, and published so that **S-4's Membership adapter** and **Governance's own adapters** use the **one** conversion (D-356: no informal conversions).
  - **It is pure arithmetic:** a proleptic Gregorian days-from-civil integer algorithm, with **no dependency on PHP's `calendar` extension.** It needs no time zone and no clock.
  - **Verified on the development host:** both `gregoriantojd` and `DateTimeImmutable::diff` give 719 162 for 0001-01-01 → 1970-01-01, so tests can cross-check against `DateTimeImmutable`.
  - **Placement:** in the Governance **Application/PublishedLanguage** layer, implemented without a framework (PHP standard library only).
  - D-412 says "Governance Infrastructure"; **publishing it from Application keeps consumers off Infrastructure (A-3).** That is a placement detail for the Principal to confirm within PD-1.
- **Membership's `TimePoint`** (days since 1970) converts by the fixed offset 719 162 **through this capability**, never by an ad-hoc constant in the consumer.

**P3b, "today" and the existence boundary (needs P2):**
- **The Governance port `OrganisationDays`** (Application, PROPOSED):
  - `today(TenantId): Day | Unknown`, the organisation's local date now as a `Day`;
  - `existenceStart(TenantId): Day | NotRecorded | Unknown`.
- **Its adapter** (Governance Infrastructure) calls the published `OrganisationCalendarQuery`:
  - `localDateAt(O, now)`, with "now" from the clock of PD-4;
  - `establishedExistence(O)`;
  - and converts with P3a.

  **Refusals map to `Unknown` or `NotRecorded`, never to a default** (no UTC, no server date).
- **The D-336 refusal:** `InterimRootUnitsAsAt` refuses days **before the existence start**, and is extended with the D-336 contract test. **What happens when existence is not recorded is PD-3.**
- **The bindings:** the published query's provider binding (P2) is consumed. The baseline adds the Organisation published types imported by Governance.
- **Not in P3:**
  - **making Governance commands compute their recording day from "today".** Commands keep the caller-supplied `recordedOn`. Whether they should use or check "today" is a **later consumer decision**, observation O-1;
  - MEM-06, the Membership adapter;
  - S-4;
  - S-7.

**Temporal semantics (DECIDED, D-239, D-369, D-374):**
- "today" is the local date at the instant asked;
- **before the first time-zone setting: `BeforeCalendar`; no setting: `NotEstablished`.** Both become `Unknown` for Governance (fail-closed, D-357, D-167);
- an answer for a future instant is provisional (C-8);
- **history:** settings keep their history; a date answered for an instant is deterministic over the stored history.

**Deterministic tests:**
- injected clocks;
- a fixed-offset zone-rules double (existing), plus real IANA cases in the PostgreSQL and integration tests (daylight saving, the date line);
- P3a tested exhaustively at the boundaries: 0001-01-01 = 0; 1970-01-01 = 719 162; 9999-12-31; leap days; round trips.

## 7. How P2 and P3 relate, and what S-3 must coordinate
| Question | Answer |
|---|---|
| What P2 can establish alone | the persistence, the zone rules, the clock, the Organisation Infrastructure skeleton and migration path |
| What P3 depends on | **P3a: nothing** (D-412 only). **P3b:** P2 (a persisted calendar, the bound query) and P3a |
| What P2 and P3 share | the published `OrganisationCalendarQuery`: P2 binds it, P3b consumes it |
| What S-3 must coordinate with | **the Organisation Infrastructure skeleton:** the `OrganisationMigrations` path, `config/organisation_routing.php`, the provider, the `Routed*` store pattern, the migration naming and the approval manifest |
| What can be done without touching S-3 | P3a entirely; P2's calendar tables and adapters |
| What would conflict if done independently | **two slices each creating the Organisation migration path, the provider or the config entry**; overlapping migration timestamps; two manifests drafted from the same base |
| Minimum safe sequence (PROPOSED) | **P3a → P2 → P3b**, with S-3 after P2 reusing its skeleton. If S-3 must come first, it creates the skeleton and P2 reuses it |
| Trade-offs | **P3a first:** it unblocks S-4's dependency at almost no cost. **P2 before S-3:** the smaller, fully-designed slice sets the shared skeleton. **P3b last:** it waits for P2, and it brings the D-336 refusal, whose behaviour depends on PD-3 |

## 8. Candidate model summary
- **Bounded context:** Organisation owns the calendar; Governance owns `Day` and the conversion.
- **Aggregates:** `OrganisationTimeZone` and `EstablishedExistence` (unchanged).
- **Value objects:** existing ones (F-1); none new in Organisation.
  - **P3a needs no new Governance domain value object:** `Day` exists, and the conversion works on ints.
  - P3b's port answer types (`Unknown` / `NotRecorded`) are application types.
- **Invariants (DECIDED, preserved):**
  - append-only, forward-only settings;
  - existence recorded once;
  - no default zone;
  - no date derived from a period;
  - non-negative `Day`;
  - a 1 … 9999 date range (D-375).
- **Ports:**
  - **existing Organisation ports, implemented:** the repositories, `ZoneRules`, `OrganisationClock`;
  - **new Governance port:** `OrganisationDays` (P3b);
  - **published:** P3a's conversion.
- **Adapters (Infrastructure):**
  - Organisation: `Postgres*Repository`, `Routed*`, `PhpIanaZoneRules`, `OrganisationDatabaseClock`;
  - Governance: `PublishedCalendarOrganisationDays`.
- **Events:** none justified. Nothing consumes calendar changes, and no outbox is needed.

## 9. Candidate acceptance criteria and tests
See the plan §6 and §7. In short:
- **the port contracts on PostgreSQL:** a version conflict, a duplicate `add`, an unavailable store;
- **organisation isolation:** two routed databases; a non-routed organisation is refused;
- **real IANA cases:** a daylight-saving transition, the date line, a date rollover differing from UTC;
- **the P3a arithmetic:** exhaustive boundaries;
- **P3b:**
  - "today" in the organisation's zone;
  - `Unknown` when no zone is set;
  - existence start;
  - the D-336 refusal through `UnitsAsAtContractTestCase`;
- **Architecture:**
  - the ratchet; Governance purity;
  - `CalendarAuthority` still has no implementation;
  - **no use of `organisations.timezone`** (a new guard);
  - the baseline additions only in P3b;
- **A planted fault:** for example, P3a's offset changed by one, which must fail.

## 10. Risks
- **R-1: nobody can record calendar facts outside tests** (PD-2). **The journey cannot get a "today" until that is resolved.**
- **R-2: a migration needs the Principal's manifest signature** (PBDIGIT-359). The implementation pauses for it.
- **R-3: tz data drift.** PHP's bundled IANA data changes with upgrades. Past local dates near a rule change could shift. Mitigation: record the tzdb version in the evidence; a guide note.
- **R-4: the legacy `organisations.timezone` temptation.** Guard it.
- **R-5: shared-skeleton conflicts with S-3** (§7).
- **R-6: the D-336 refusal could block Governance acts until existence is recorded** (PD-3); this interacts with R-1.
- **R-7: the clock source mismatch** (PD-4).

## 11. Principal decisions (plain language)
**Decided on 2026-11-27, all as recommended:**
- **PD-1 → D-415:** split P3; P3a published from Governance Application/PublishedLanguage; amends one clause of D-412.
- **PD-2 → D-416:** the calendar-recording authority is a separate follow-on, planned with S-6.
- **PD-3 → D-417:** fail closed when existence is not recorded (outcome wording corrected by D-419: a named refusal, per D-371).
- **PD-4 → D-418:** the organisation database's clock.

The options as presented are kept below.
**PD-1: Split P3 into P3a (the date ↔ day conversion only) and P3b (today, existence boundary, bindings)?**
- **The question:** the conversion is tiny and needs nothing else, while the rest of P3 needs P2. Should the conversion come first, on its own?
- **Option A: split** (P3a → P2 → P3b). S-4's calendar dependency is satisfied early, and each slice stays small.
- **Option B: keep P3 whole, after P2.** One slice fewer, but S-4 waits for all of P2 and P3.
- **Also to confirm:** P3a is published from Governance **Application/PublishedLanguage** rather than Infrastructure, so consumers never import Infrastructure. **D-412's intent (one conversion in Governance; the Domain untouched) is kept.**
- **Recommendation: A**, including the placement.

**PD-2: Who may record the organisation's time zone and founding/existence date outside tests?**
- **The question:**
  - D-381 says the founding registrar.
  - D-376 says there is no production `CalendarAuthority` in EP-01.
  - The registrar cannot sign in until S-6.
  - **So today nobody can record a calendar fact, and without one there is no "today".**
- **Option A: a separate small slice, after P2,** for a development/test `CalendarAuthority` adapter. It answers "is this actor the founding registrar?" through a **new Governance published query** over the existing `FoundingRegistrar` record (G-1). It is planned together with S-6.
- **Option B: put that adapter into P2.** One slice fewer, but P2 grows a cross-context authority and a new Governance published query, which mixes persistence with authority.
- **Option C: leave the commands unwired for now.** P2 is proven only by tests, and the gap is resolved when S-6 is planned.
- **Consequences:**
  - A and C keep P2 a pure persistence slice.
  - A makes the gap a tracked slice.
  - C defers it silently, which is risky.
- **Recommendation: A** (a tracked follow-on slice, planned with S-6). **This needs a new D-number when decided; D-376 is amended only by that decision.**

**PD-3: What should Governance do for a day when the organisation's existence date is not yet recorded?**
- **The question:** D-336 requires refusing days before the organisation existed. If no existence date has been recorded, the start is unknown.
- **Option A: wait (fail closed).** Governance answers "undetermined", so acts that need units wait until the registrar records the existence date. **This is safe; it imposes the order "record existence first"** in the founding journey.
- **Option B: refuse only when a date is recorded.** Until then the interim behaviour stays (no refusal). This keeps Governance usable early, but **acts may be recorded for days before the organisation existed**, which D-336 intended to prevent.
- **Recommendation: A**, consistent with D-357 and D-167 (never assume), **provided PD-2 gives a way to record existence**.

**PD-4: Whose clock defines "now" for an organisation's "today"?**
- **The question:** "today" is the local date at "now". Which clock gives "now"?
- **Option A: the organisation database's clock,** the same clock as Governance's knowledge boundary τ. It is one consistent time source.
- **Option B: the application server's clock.** Simpler, but it can differ from τ at midnight edges.
- **Recommendation: A** (technical, but it decides which "today" an act at midnight gets).

**Observation O-1 (not a decision now):** Governance commands take their recording day from the caller. Whether they should use, or be checked against, the organisation's "today" belongs to the slice that first wires a real recording command (GB-1 / S-6).

## 12. Scope exclusions
- **Other slices:** S-3, S-4, S-5, S-6, S-7; MEM-06 (Membership's calendar adapter); the `CalendarAuthority` implementation (PD-2).
- **Not built:** a time-zone change command (D-377); correction or challenge; historical "as known at" answers; a UI.
- **Production:** no production migration or deployment.
- **Not used:** `organisations.timezone`; a general calendar or temporal framework.

## 13. Recommended next step
1. ~~The Principal decides PD-1 … PD-4~~ (done: D-415 … D-418).
2. **Next:** an independent review of the candidate plan.
3. **Then:** plan acceptance, and a go for the first slice, P3a.

**Traceability:** D-148, D-167, D-239, D-254, D-336, D-339, D-356, D-357, D-369 … D-382, D-394, D-406, D-408, D-411 … D-414 · PL-13 plan v4.1 §3–§11 · master plan rev 4 GB-3.
