# PL-13 P2/P3: the Organisation calendar store, the date ↔ Day conversion and "today" (implementation plan)

## 1. Status
**CANDIDATE — NOT ACCEPTED — IMPLEMENTATION NOT AUTHORISED.** No slice (P3a, P2, P3b) is authorised, started or accepted.

| Rev | Date | Change |
|---|---|---|
| 1 | 2026-11-27 | first candidate, from the discovery report |
| 2 | 2026-11-27 | **addresses independent-review findings F-1 … F-12** (`docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-candidate-plan-independent-review.md`, verdict REVISE). **F-1 option (a)**, as authorised by the Principal, is adopted. D-371 ↔ D-417 reconciled by **D-419**. Resolution table: §14 (`f6b473023`) |
| **2.1** | 2026-11-27 | **corrects a conflict with D-356 and D-336 (3)** (found by Session A; Rev 2 at `f6b473023`).<br>• **The error:** Rev 2 placed the pre-existence refusal in `RecordingPipeline` and left `UnitsAsAt` and its contract test unchanged. **D-356 places that refusal in the interim `UnitsAsAt`**, and D-336 (3) requires `UnitsAsAtContractTestCase` to be extended.<br>• **The correction:** the existence start is still resolved **before the lock** (F-1 option (a), D-339), by the two handlers, and is **passed in memory as an explicit argument** to `UnitsAsAt::asAt`. The adapter applies the refusal and returns a typed `UnitsAnswer` (F-2). The contract test is extended.<br>• `RecordingPipeline` is no longer changed. No decision is changed. Go: the Principal, 2026-11-27 |

**Basis:**
- the discovery report `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-discovery-report.md`;
- PL-13 plan v4.1 §11 (D-382);
- the master plan rev 4 gate GB-3 (D-411).

**Decisions:**
- **D-415:** P3 split into P3a and P3b; P3a in Governance Application/PublishedLanguage (amends D-412's placement clause only).
- **D-416:** the calendar-recording authority is a separate follow-on, planned with S-6.
- **D-417:** fail closed when existence is not recorded; its outcome wording is corrected by **D-419**:
  - not recorded, or a day before existence → a **named refusal**;
  - **waiting** only when the answer cannot be determined.
- **D-418:** the organisation database's clock.

**Still needed before any go:**
1. a second independent review of this Rev 2.1;
2. plan acceptance;
3. **a separate go per slice.**

## 2. Objective
- **P3a:** one published, pure conversion between calendar dates and Governance `Day` (D-412).
- **P2:**
  - persist the organisation calendar (P1's two aggregates) in each organisation's own database, with real IANA zone rules and the organisation database's clock (D-418), behind the existing ports;
  - add Organisation's published "today".
- **P3b:**
  - give Governance the organisation's "today" and its existence start as `Day`s;
  - **deliver D-336's restriction in the interim `UnitsAsAt`, as D-356 requires:** days before the existence start are refused, and so is an organisation with no recorded existence (D-371, D-419). This happens **without any Organisation I/O inside the decision lock** (D-339).

## 3. Scope by slice (each needs its own go; proposed order P3a → P2 → P3b)

### P3a: the conversion (Governance)
**In scope:**
- `GovernanceDays::dayOf(int $y, int $m, int $d): int` and `dateOf(int $day): array{0:int,1:int,2:int}`;
- pure integer days-from-civil arithmetic: no `DateTime*`, no `calendar` extension, nothing forbidden by `GovernanceOrganisationalPurityTest`;
- D-412: 0001-01-01 = 0; non-negative; years 1 … 9999 (D-375);
- the guard of I-2 (§5).

**Files (proposed):**
- `app/Contexts/Governance/Application/Organisational/PublishedLanguage/GovernanceDays.php`;
- `tests/Unit/Contexts/Governance/Application/Organisational/PublishedLanguage/GovernanceDaysTest.php`, whose `DateTimeImmutable` cross-check is allowed because it lives under `tests/`;
- `tests/Architecture/GovernanceDayConversionGuardTest.php`;
- `tests/Architecture/baselines/published-language.json`, only if the A-3 ratchet requires an entry for the new published type;
- guide `developer_guide/governance/24_…`.

**`GovernanceOrganisationalPurityTest` constrains this file**, because it scans `Application/Organisational/**`.

### P2: the Organisation calendar store (Organisation)
**The Organisation Infrastructure skeleton** (created by P2; S-3 later adds to the same migration path; no order between P2 and S-3 is decided):
- `app/Contexts/Organisation/Infrastructure/Database/OrganisationMigrations/`, added to `config/organisation_routing.php` `migration_paths`;
- `app/Contexts/Organisation/Infrastructure/OrganisationServiceProvider.php`, registered in `config/app.php` next to the Governance providers. **Development and test only (D-288),** stated in its docblock as the Governance provider does.

**One migration (`…_500100_create_organisation_calendar`):**
- **`org_calendar_time_zones`** (organisation PK, version).
- **`org_calendar_time_zone_settings`** (organisation, sequence, zone_id, effective_from_us, reason, recorded_by, recorded_at_us):
  - `UNIQUE(organisation, sequence)`;
  - **a `BEFORE UPDATE OR DELETE` trigger that raises** (the append-only precedent of the Governance and Membership organisation migrations);
  - a check, in the insert path and the repository, that `effective_from_us` strictly increases per organisation.
- **`org_calendar_established_existence`** (organisation PK, date, basis, supporting_refs jsonb, conflict jsonb, recorded_by, recorded_at_us):
  - the same append-only trigger.
- **Each table's `organisation` column** is constrained to the organisation database's own identity (`organisation_identity`, which the organisation migration set already provides). The exact form follows the existing organisation-migration precedent. A row for another organisation then cannot be written even by mistake (F-9).

**Adapters:**
- `PostgresOrganisationTimeZoneRepository` and `PostgresEstablishedExistenceRepository`, through Platform's published `RoutedOrganisationConnection` (`NotTheRoutedOrganisation` for any other organisation);
- `PhpIanaZoneRules`;
- `OrganisationDatabaseClock`: reads `clock_timestamp()` on the routed connection, as `GovernanceDecisionLogCloser` does. Any failure → `CalendarStoreUnavailable`.

**The published "today" (additive change to P1's published contract, named here):** `OrganisationCalendarQuery::today(TenantId): LocalDateAnswer`.
- It reads `OrganisationClock` **once** and answers like `localDateAt`.
- Its constructor gains `OrganisationClock`.
- Organisation owns its calendar *and* its clock (D-418), so no other context reads an organisation clock of its own.

**P1 application changes, named and in scope:**
- `EstablishTimeZoneHandler` and `RecordEstablishedExistenceHandler` read `$this->clock->now()` **inside** their `CalendarStoreUnavailable` handling, so that a database-clock failure becomes `Unavailable` (F-6b);
- `OrganisationCalendarQuery::localDateAt` maps a zone that is no longer known to `ZoneRules` (for example after a tzdb upgrade) to `CalendarRefusal::Unavailable` (F-6c; see §6);
- `OrganisationClock`'s docblock is corrected to D-418: "the organisation database's clock", not "the application's clock".

**Bindings:**
- the two repositories, `ZoneRules`, `OrganisationClock` and `OrganisationCalendarQuery`;
- **`CalendarAuthority` is NOT bound** (D-376, D-416).

**Files:**
- `app/Contexts/Organisation/Infrastructure/**`;
- the P1 files named above;
- `config/organisation_routing.php` (one line) and `config/app.php` (one line);
- `database/migration-approvals/manifest.json`: an **unsigned draft entry** only (§8);
- `tests/Feature/Contexts/Organisation/Calendar/**` and `tests/Unit/Contexts/Organisation/Calendar/**`;
- guide `developer_guide/organisation/03_…`.

### P3b: Governance's existence gate and "today" (Governance)
**The Governance port** `Application/Organisational/Ports/OrganisationDays`:
- `today(TenantId): DayAnswer`;
- `existenceStart(TenantId): ExistenceStartAnswer`.

The answers are Governance-owned types: `Day`, plus `Recorded(Day)` / `NotRecorded` / `Undetermined`.

**Its Infrastructure adapter** `Infrastructure/Organisational/PublishedCalendarOrganisationDays`:
- calls Organisation's published `OrganisationCalendarQuery` (`today`, `establishedExistence`) and converts dates only through `GovernanceDays`;
- **reads no clock of its own** (F-3).

**The existence start: resolved before the lock, refused in `UnitsAsAt` (F-1 option (a); D-336, D-339, D-356, D-371, D-419; Rev 2.1).**

*Step 1, before the lock* (in the two handlers that read units):
- `EstablishOrganHandler` and `AttachUnitHandler` gain the `OrganisationDays` port;
- each calls `existenceStart($organisation)` **once, before `pipeline->run(...)`**, so with no lock held and no transaction open;
- the resulting `ExistenceStart` (`Recorded(Day)` / `NotRecorded` / `Undetermined`) is captured by the decision closure.

**No other handler reads `UnitsAsAt`, so no other handler changes. `RecordingPipeline` is not changed.**

*Step 2, inside the lock: the restriction lives in `UnitsAsAt`, as D-356 says.*
- **The port changes:** `UnitsAsAt::asAt(TenantId $organisation, Day $day, ExistenceStart $existence): UnitsAnswer`.
- **The existence start is an explicit, in-memory argument.** It is not hidden shared state, and the adapter performs no I/O to obtain it.
- **`UnitsAnswer` (new, Governance Application `Ports`)** is one of:
  - `active(ActiveUnits)`;
  - `beforeExistence()`: the day is before `Recorded(start)`;
  - `existenceNotEstablished()`: `NotRecorded`;
  - `undetermined(string)`: `Undetermined`.

  **F-2: an empty `ActiveUnits` never stands for "undetermined" or "refused".**
- **`InterimRootUnitsAsAt`:**
  - it keeps its routed-identity check (D-339);
  - **it applies the restriction from the argument:** `day < start` → `beforeExistence`; `NotRecorded` → `existenceNotEstablished`; `Undetermined` → `undetermined`; otherwise `active` with the root unit, as today;
  - its D-336 "limitation" docblock is replaced by the delivered rule.
- **The handlers' closures map the answer:**
  - `beforeExistence` → `ApplicationRefusal::BeforeEstablishedExistence`;
  - `existenceNotEstablished` → `ApplicationRefusal::ExistenceNotEstablished`;
  - `undetermined` → `GovernanceOutcome::waiting(...)`. The pipeline already accepts a `GovernanceOutcome` from the closure and rolls back because nothing is committed;
  - `active` → the domain call as today (`Organ::establish` / `attach` receive the `ActiveUnits`).

**Why this is safe:**
- **(D-378)** existence is recorded at most once in EP-01, by an atomic `add`, and never changed. A start read before the lock is therefore the start that holds under the lock.
- If existence is recorded between the read and the lock, the act is refused or waits, which is fail-closed. It is never recorded on a guessed start.
- A failed read happens outside any transaction, so it cannot abort the decision transaction.
- **Inside the lock only in-memory values are read** (the routed identity and the passed `ExistenceStart`), which the lock rule permits (`GovernanceUnitOfWork` docblock).

**Contract (D-336 (3)):**
- `UnitsAsAtContractTestCase` is extended, with new hooks: `anExistenceStartFor(organisation)`, `aDayBefore(start)`, and the `NotRecorded` / `Undetermined` cases;
- **every adapter passes it:** `InterimRootUnitsAsAt`, `InMemoryUnitsAsAt` (updated) via `InMemoryUnitsAsAtContractTest`, and later Organisation S4's adapter;
- the existing five contract tests are kept, called with a `Recorded(start)` on or before their active day.

**New `ApplicationRefusal` cases:**
- `ExistenceNotEstablished` (D-371, D-419);
- `BeforeEstablishedExistence` (D-336).

**Test doubles:**
- the new `tests/…/Doubles/InMemoryOrganisationDays` (recorded / not recorded / undetermined / throws);
- the updated `InMemoryUnitsAsAt`.

**The provider binding:** `OrganisationDays` → the adapter, in `GovernanceOrganisationalServiceProvider` (development and test only, D-288).

**The published-language baseline:** entries for `OrganisationCalendarQuery`, `LocalDateAnswer`, `EstablishedExistenceAnswer` and `CalendarRefusal`, as imported by Governance **Infrastructure only**.

**Files:**
- `app/Contexts/Governance/Application/Organisational/{ApplicationRefusal, EstablishOrganHandler, AttachUnitHandler}.php`;
- `…/Ports/{OrganisationDays, ExistenceStart, DayAnswer, UnitsAsAt, UnitsAnswer}.php`;
- `app/Contexts/Governance/Infrastructure/Organisational/{PublishedCalendarOrganisationDays, InterimRootUnitsAsAt, GovernanceOrganisationalServiceProvider}.php`;
- `tests/Unit/Contexts/Governance/Application/Organisational/Ports/{UnitsAsAtContractTestCase, InMemoryUnitsAsAtContractTest}.php`;
- `tests/…/Doubles/{InMemoryUnitsAsAt, InMemoryOrganisationDays}.php`;
- `tests/Unit/Contexts/Governance/Infrastructure/Organisational/InterimRootUnitsAsAtTest.php`;
- `CommandTestCase` and the other existing handler tests that construct the two handlers or call `asAt` (an exact list at RED time);
- `tests/Architecture/baselines/published-language.json`;
- tests (§7);
- guide `developer_guide/governance/25_…`.

## 4. Exclusions
- **Other slices:** S-3, S-4, S-5, S-6, S-7; MEM-06.
- **Authority:** any `CalendarAuthority` implementation (D-376; D-416: a separate follow-on, planned with S-6).
- **Not built:**
  - a time-zone change command (D-377);
  - correction or challenge of existence (D-378);
  - historical "as known at" answers;
  - **commands computing their recording day from "today"** (O-1);
  - a UI.
- **Not used:** `organisations.timezone`; any event or outbox for calendar facts.
- **Not changed:**
  - `RecordingPipeline` (Rev 2.1);
  - the decision-lock rule (D-339; option (b) of F-1 is not adopted);
  - the master plan;
  - the D-393 slice ids;
  - Membership's `DateOrdinal` and `StorableValidTime`.
- **Production:**
  - no production migration or deployment;
  - **no production recording of calendar facts before a correction or challenge procedure exists (D-371, D-378: a production gate)**;
  - no manifest signature.

## 5. Invariants
| Id | Invariant | Source |
|---|---|---|
| I-1 | `dayOf(0001-01-01) = 0` and `dayOf(1970-01-01) = 719 162`. `dateOf(dayOf(d)) = d` for every valid d. Days are non-negative. Years outside 1 … 9999, or invalid dates, are refused (`InvalidArgumentException`) | D-412, D-375 |
| I-2 | **One conversion for Governance `Day`.** No `app/` file other than `GovernanceDays` contains the 0001-01-01 offset (`719162`, after removing numeric separators) or `gregoriantojd` / `cal_to_jd` / `jdto*`. **Allowlist, with reasons:** Membership's `DateOrdinal` and `StorableValidTime` (decided Membership representation, EP-Q6 = T1, days since 1970; not Governance `Day`). Consumers that need a `Day` call `GovernanceDays`; they never hard-code the offset | D-356, D-412 |
| I-3 | Time-zone settings are append-only and forward-only: `UNIQUE(organisation, sequence)`; `effective_from` strictly increases; UPDATE or DELETE is refused by the database; a stale version → `ConcurrentChange` | D-369, D-379, plan v4.1 §4.3 |
| I-4 | Existence is recorded at most once per organisation (primary key); a second `add` → `AlreadyRecorded`; UPDATE or DELETE is refused by the database | D-378 |
| I-5 | Any store, connection **or clock** failure → `CalendarStoreUnavailable` inside Organisation, and `Unavailable` at its boundary. It is distinct from "none" and from a conflict, and nothing partial is written | plan v4.1 F-4 |
| I-6 | Each organisation's calendar lives only in its own database. A non-routed organisation → `NotTheRoutedOrganisation`, which propagates (§6) | D-339 |
| I-7 | The local date comes from the IANA rules of the organisation's zone. **No default zone, no UTC substitute, no `organisations.timezone`** | D-239 |
| I-8 | "today" and the existence start are answered only from the published query. No setting / before the calendar / unavailable → undetermined; existence not recorded → `NotRecorded`; never a default | D-357, D-167 |
| I-9 | **`UnitsAsAt` refuses days before the existence start** (D-356: in the interim adapter; every adapter, by contract). **A Governance act that needs units:** a day before the recorded start → `BeforeEstablishedExistence`; existence not recorded → `ExistenceNotEstablished`; undetermined → waiting; **on or after the start → proceeds** | D-336, D-356, D-371, D-419 |
| I-10 | `CalendarAuthority` has no implementation in `app/` | D-376, D-416 |
| I-11 | The Governance and Organisation domains stay framework-free. **Governance imports Organisation's published types only, and only in Infrastructure.** P3a lives in Governance Application/PublishedLanguage, never in Infrastructure | A-1 … A-3, D-412, D-415 |
| I-12 | **The organisation's "now" is its database's clock.** `OrganisationDatabaseClock` is the only production `OrganisationClock`, and Governance reads no clock for "today" | D-418 |
| I-13 | **No Organisation I/O inside the Governance decision lock.** The existence read happens in the handler before `pipeline->run`. Inside `decide()` only in-memory values are read: the routed identity and the passed `ExistenceStart` | D-339, F-1 |

## 6. Failure semantics (F-6): exception → outcome, one test per row
**A. Organisation (P2)**

| Operation | Condition | Outcome |
|---|---|---|
| repositories `find` / `save` / `add` | the connection or query fails | `CalendarStoreUnavailable`; nothing written |
| repositories | organisation ≠ the routed one | `NotTheRoutedOrganisation` propagates (Platform's published exception, as in every existing routed adapter); nothing written |
| `OrganisationDatabaseClock::now` | the clock query fails | `CalendarStoreUnavailable` |
| `EstablishTimeZoneHandler`, `RecordEstablishedExistenceHandler` | the clock fails | `CalendarCommandOutcome::Unavailable`; nothing written |
| `localDateAt`, `today` | the store or clock is unavailable | `refused(Unavailable)` |
| `localDateAt`, `today` | no zone established / before the calendar | `refused(NotEstablished)` / `refused(BeforeCalendar)` |
| `localDateAt`, `today` | the stored zone is no longer known to `ZoneRules` (tzdb removal) | `refused(Unavailable)`; no fallback zone |
| `localDateAt`, `today` | the resulting year is outside 1 … 9999 | `refused(Unavailable)`; `InvalidCalendarValue` is never thrown to a caller |
| `establishedExistence` | unavailable / none | `refused(Unavailable)` / `refused(NotEstablished)` |

**B. Governance (P3b)**

| `ExistenceStart` (read before the lock) and day | `UnitsAsAt` answer (inside the lock) | Command outcome |
|---|---|---|
| `Recorded(s)`, day ≥ s | `active(units)` | the domain decides, as today |
| `Recorded(s)`, day < s | `beforeExistence` | `refused(BeforeEstablishedExistence)` |
| `NotRecorded` (the query answered `NotEstablished`) | `existenceNotEstablished` | `refused(ExistenceNotEstablished)` |
| `Undetermined` (`Unavailable`) | `undetermined` | `waiting(...)`; rolled back, nothing recorded |

| Other condition | Outcome |
|---|---|
| `OrganisationDays` (before the lock) throws `NotTheRoutedOrganisation` | propagates; no transaction is open, so nothing is recorded |
| `InterimRootUnitsAsAt` (inside the lock): organisation ≠ routed | `NotTheRoutedOrganisation` propagates and the transaction rolls back (unchanged behaviour) |
| a stored date that `GovernanceDays` rejects (cannot occur with valid data; defensive) | `Undetermined` → waiting |
| `today`: a date | `Day` via `GovernanceDays` |
| `today`: `Unavailable` / `NotEstablished` / `BeforeCalendar` | `Undetermined` |

## 7. Test-first plan (per slice; RED is recorded before each GREEN and honestly classified)

### P3a (unit)
1. `dayOf(1,1,1) = 0`.
2. `dayOf(1970,1,1) = 719 162`.
3. Leap days: 2000-02-29 and 2024-02-29 valid; 1900-02-29 invalid.
4. 9999-12-31 is the maximum; year 0 and year 10000 are refused.
5. Round trips over a sampled range, cross-checked against `DateTimeImmutable::diff` in the test only.
6. A negative day is refused by `dateOf`.
7. **The I-2 guard:**
   - it scans `app/**/*.php` with numeric separators removed, and fails on `719162`, `gregoriantojd`, `cal_to_jd` or `jdto` outside `GovernanceDays` and the allowlist;
   - **self-test:** a fixture string containing `719_162` is detected.
   - **Blind spots, stated in the test and the guide:** an offset computed at runtime, or a conversion through `DateTime` arithmetic, is not detectable textually. Review covers those.
8. **A planted fault:** offset + 1 fails tests 1, 2 and 5.

### P2 (unit + PostgreSQL in the isolated harness)
1. **`PhpIanaZoneRules`:**
   - a known and an unknown id;
   - a daylight-saving transition (`Europe/Berlin`);
   - the date line (`Pacific/Kiritimati` vs `Pacific/Pago_Pago`);
   - a local date different from UTC.
2. **The P1 port-contract tests, re-run against the PostgreSQL adapters:** a stale version, a duplicate `add`, create-when-exists.
3. **I-3, I-4 (append-only):**
   - an `UPDATE` and a `DELETE` on each table are refused by the database;
   - a duplicate `(organisation, sequence)` is refused;
   - a non-increasing `effective_from` is refused.
4. **I-5 (unavailable):**
   - a revoked grant or a closed connection → `CalendarStoreUnavailable`, and nothing is written;
   - a clock failure in each handler → `Unavailable`, and nothing is written.
5. A round trip of both aggregates; settings order preserved; `jsonb` references compared by value.
6. **I-6 (isolation, strengthened):**
   - routed to B, `find`, `save` and `add` for A each throw `NotTheRoutedOrganisation`, and B's tables are unchanged;
   - a direct insert of a row for another organisation is refused by the identity constraint;
   - unrouted → refused.
7. **The query end to end on PostgreSQL:**
   - `localDateAt`, `today` and `establishedExistence` per §6 table A, one test per row;
   - **zone no longer known → `Unavailable`; year out of range → `Unavailable`.**
8. **I-12 (the clock):**
   - `OrganisationDatabaseClock` returns the database's `clock_timestamp()`; the test compares it with a value read on the same connection;
   - **a planted fault** substitutes PHP's `microtime` and is detected by a harness session whose clock differs from the application's. **The mechanism is fixed at RED time and recorded in the evidence.**
   - `today` is shown to use the bound clock (a double clock moved across local midnight changes the answer).
9. **Architecture:**
   - `CalendarAuthority` absence still green;
   - no `organisations.timezone` read in `app/Contexts/Organisation` **or** in Governance's P3b adapter;
   - the ratchet.
10. **A planted fault:** remove the version check → the concurrency test fails.

### P3b (unit + PostgreSQL)
1. **`OrganisationDays.today`:** a zone set → the local date as a `Day` via `GovernanceDays`; no zone / before the calendar / unavailable → `Undetermined`.
2. **`existenceStart`:**
   - recorded → `Recorded(Day)`;
   - not recorded → `NotRecorded`;
   - **store unavailable → `Undetermined`**;
   - **organisation not routed → `NotTheRoutedOrganisation` propagates** (also for `today`).
3. **`UnitsAsAt` contract (D-336 (3), D-356), extended and run against `InterimRootUnitsAsAt` and `InMemoryUnitsAsAt`:**
   - **the boundary:** day = start → `active`; day = start − 1 → `beforeExistence`;
   - `NotRecorded` → `existenceNotEstablished`;
   - `Undetermined` → `undetermined`;
   - **never an empty `active` in place of these** (F-2);
   - the existing five cases still hold.
4. **The handlers, `EstablishOrganHandler` and `AttachUnitHandler`,** each row of §6 table B:
   - start day recorded;
   - start − 1 → `BeforeEstablishedExistence`;
   - not recorded → `ExistenceNotEstablished`;
   - undetermined → waiting;
   - **nothing is recorded in any refused or waiting case.**
5. **I-13 (lock discipline):**
   - the `OrganisationDays` double records whether `GovernanceUnitOfWork::decide` was open when it was called, using the existing tripwire style of `InterimRootUnitsAsAtTest`; the test fails if any call happens inside the lock;
   - **a planted fault** moves the `existenceStart` call into the decision closure → the test fails.
6. **The other handlers** do not depend on `OrganisationDays` (their constructors are unchanged).
7. **PostgreSQL end to end** with the real adapters: an act on the start day is recorded; on the day before it is refused; a missing existence is refused.
8. **The `OrganisationDays` contract test** runs against the in-memory double and the real adapter.
9. **The baseline:**
   - the Organisation published types listed;
   - the A-3 ratchet green;
   - **Governance's Domain and Application import nothing from Organisation.**
10. **A planted fault:** `<=` instead of `<` in `InterimRootUnitsAsAt`'s boundary → test 3's start-day case fails.

## 8. Migration implications (F-5: corrected)
**The actual state, verified 2026-11-27:**
- `database/migration-approvals/manifest.json` is an **unsigned draft** (267 entries; no signature file; D-288 (B));
- the gate is skipped in `local` and `testing` (`UNPROTECTED_ENVIRONMENTS`);
- Membership's 10 organisation migrations are listed, but **Governance's 4 (`400100` … `400400`) are not**. That gap is recorded as **PBDIGIT-414** and is outside this plan.

**P2's migration:**
- it is named `…_500100_…` (no clash with `…_300x00` or `…_400x00`);
- it runs in the isolated PostgreSQL harness during RED/GREEN, **with no signature required there**;
- **once the schema is final** (at the slice's VERIFY), its unsigned draft entry is added to the manifest (`platform:migrations:manifest`);
- **signing belongs to the Human Arb Chief alone** (D-254, D-288), and is required before the migration runs against any **protected** database. Session A never signs and never marks a protected database.

**Environments:** development and test only.

## 9. Dependencies and coordination (F-11: corrected)
- **P3a:** none.
- **P2:**
  - none beyond P1;
  - **no order between P2 and S-3 is decided** (the master plan says so); whichever comes second reuses the skeleton that exists.
- **P3b:** P2 and P3a.
- **The master plan (D-411)** lists S-4's dependency as "PL-13 P3 delivered", and this plan does not change that.
  - **Proposed annotation, for the Principal (not made, not decided):** "S-4 needs P3a for the `TimePoint` ↔ `Day` bridge; S-4's D-205 (1) upper bound also needs a recording 'today' for Membership, which belongs to MEM-06 / S-4."
  - **P3a alone therefore does not fully unblock S-4.**
- **S-7** needs P3b.
- **Real calendar recording** needs the D-416 follow-on (planned with S-6).
- **How S-4 will bridge** (for its own plan): Membership `TimePoint` (days since 1970) → a calendar date via Membership's own `DateOrdinal` → `GovernanceDays::dayOf`. Never by adding a hard-coded offset.

## 10. Risks
| Risk | Mitigation |
|---|---|
| R-1 (no recorder) | accepted for now; the D-416 follow-on, planned with S-6 |
| R-2 (the manifest signature) | §8: a draft entry at VERIFY; the Human Arb Chief signs before any protected run |
| R-3 (tz data drift) | §6: a vanished zone → `Unavailable`; tzdb version in the evidence; a guide note |
| R-4 (`organisations.timezone`) | the guard, widened to the P3b adapter |
| R-5 (S-3 skeleton clash) | whichever comes second reuses the skeleton; no order assumed |
| R-6 (Governance acts refused until existence is recorded) | accepted (D-371, D-419); recording existence is an early founding step, with D-416 |
| R-7 (the clock) | decided (D-418); I-12 tests |
| R-8 (a start read before the lock goes stale) | impossible under D-378 (record once); if a correction procedure is ever decided, the read-before-the-lock design must be re-examined, and that is recorded in the guide |
| R-9 (the I-2 guard's textual blind spots) | stated in the test and the guide; review covers them |
| R-10 (the `UnitsAsAt` signature change touches every caller and test double) | the callers are exactly the two handlers (verified by `grep` at RED time); the contract test binds every adapter, including S4's later one |
| R-11 (a caller passes a fabricated `ExistenceStart`) | only `OrganisationDays` constructs `Recorded`; the handler tests prove the value comes from the port; review |

## 11. Evidence per slice
The master plan §7 standard:
- a worktree;
- RED/GREEN files;
- the PostgreSQL harness record (pinned image);
- the guards;
- a planted fault;
- SHA256SUMS;
- the reproducible tested-diff hash (`tested-diff-hash.sh` pattern);
- a developer guide;
- an independent review;
- separately authorised commit, merge and acceptance;
- post-merge main-tree verification.

## 12. Administrator instructions (only when implemented)
**P2 only.** For the Human Arb Chief, before any protected-database run (none is planned):
1. `php artisan platform:migrations:manifest` drafts the entry, which Session A prepares;
2. `php artisan platform:migrations:sign --key=<absolute path of the secret key file, outside the repository>` — **the Human Arb Chief only**;
3. `php artisan platform:migrations:check` verifies it.

**Development and test organisation databases only.** No production step.

## 13. Progress
- [x] Discovery (2026-11-27)
- [x] PD-1 … PD-4 decided (2026-11-27; D-415 … D-418); D-417's outcome corrected by D-419
- [x] Independent plan review (2026-11-27): **REVISE**, with 1 blocker (F-1, Organisation I/O inside the decision lock) — `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-candidate-plan-independent-review.md`
- [x] Rev 2 addressing F-1 … F-12 (`f6b473023`; §14)
- [x] Rev 2.1: the D-356 / D-336 (3) correction (this revision)
- [x] Second independent review of Rev 2.1 (2026-11-27): **ACCEPT WITH CHANGES**, no blocker; N-1 and N-2 MAJOR — `docs/publicdigit/architecture/reviews/2026-11-27-pl-13-p2-p3-rev-2-1-second-independent-review.md`
- [ ] Rev 2.2 addressing N-1 … N-8 (needs a go)
- [ ] Plan accepted
- [ ] Per-slice go (P3a, P2, P3b: each separately)

## 14. Review findings → Rev 2 resolution
| Finding | Resolution | Where |
|---|---|---|
| F-1 (blocker) | **Option (a):** the existence start is read by the two handlers before `pipeline->run`, and so before the lock; safe under D-378; lock rule unchanged; tripwire test and planted fault. *(Rev 2.1: in the handlers, not `RecordingPipeline`)* | §3 P3b, I-13, §7 P3b-5 |
| F-2 | **Rev 2.1:** `UnitsAsAt::asAt` takes the in-memory `ExistenceStart` and returns a typed `UnitsAnswer` (active / beforeExistence / existenceNotEstablished / undetermined). Named refusals `ExistenceNotEstablished` and `BeforeEstablishedExistence`; waiting only for undetermined (D-419). `InMemoryUnitsAsAt`, `UnitsAsAtContractTestCase` and `InMemoryUnitsAsAtContractTest` are updated; new double `InMemoryOrganisationDays` | §3 P3b, §6 B, I-9, §7 P3b-3 |
| D-356 / D-336 (3) (Rev 2.1, Session A's finding) | The refusal lives in the interim `UnitsAsAt`, as D-356 says, and the contract test is extended for every adapter, as D-336 (3) says | §3 P3b, I-9, §7 P3b-3 |
| F-3 | Organisation's published `today()` (an additive contract change, named) reads `OrganisationDatabaseClock` (`clock_timestamp()`). Governance reads no clock. Docblock corrected. Clock tests and a planted fault | §3 P2, I-12, §7 P2-8 |
| F-4 | I-2 scoped to Governance `Day`; a normalised guard with a self-test; allowlist `DateOrdinal`, `StorableValidTime`; blind spots stated; S-4 bridge described | I-2, §7 P3a-7, §9 |
| F-5 | The real manifest state; the Human Arb Chief signs; signature before protected runs only; the Governance gap → PBDIGIT-414 | §8, §12 |
| F-6 | Exception → outcome tables A and B, one test per row; P1 handler change named and scoped | §6, §3 P2 |
| F-7 | `UNIQUE(organisation, sequence)`; append-only triggers; strictly increasing `effective_from`; tests | §3 P2, I-3, §7 P2-3 |
| F-8 | Existence unavailable → undetermined; not routed for `today` and `existenceStart`; start day and start − 1 | §7 P3b-2, P3b-3 |
| F-9 | `find`/`save`/`add` refused for A while routed to B; an identity constraint on the `organisation` columns | §3 P2, §7 P2-6 |
| F-10 | `config/app.php`, D-288 gating, the purity test, the doubles, the baseline and routing config are listed | §3 |
| F-11 | No dependency asserted beyond the master plan; the annotation is only a proposal; P3a does not fully unblock S-4 | §9 |
| F-12 | Guard widened to the P3b adapter; the D-371 production gate cited; "P2 before S-3" removed | §4, §7 P2-9, §9 |

**Traceability:** D-239, D-254, D-288, D-336, D-339, D-356, D-357, D-369 … D-382, D-394, D-411, D-412, D-415 … D-419 · PL-13 plan v4.1 · the discovery report 2026-11-27 · the independent review 2026-11-27 · master plan rev 4 GB-3 · PBDIGIT-414 · supersedes Rev 1 (`ed608198f`) and Rev 2 (`f6b473023`) of this file (same path).
